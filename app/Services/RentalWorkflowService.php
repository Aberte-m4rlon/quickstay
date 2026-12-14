<?php

namespace App\Services;

use App\Models\Bedspace;
use App\Models\Inquiry;
use App\Models\Property;
use App\Models\RentalApplication;
use App\Models\RentalContract;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\TenantRecord;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RentalWorkflowService
{
    public function submitApplication(User $tenant, Property $property, array $data): RentalApplication
    {
        if (!$property->is_verified || ($property->publication_status && $property->publication_status !== 'published')) {
            throw ValidationException::withMessages([
                'property' => 'This boarding house is not currently published for applications.',
            ]);
        }

        return DB::transaction(function () use ($tenant, $property, $data) {
            $room = null;
            $bedspace = null;

            if (!empty($data['bedspace_id'])) {
                $bedspace = Bedspace::where('property_id', $property->id)
                    ->where('id', $data['bedspace_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if (!$bedspace->isAvailableForBooking()) {
                    throw ValidationException::withMessages([
                        'bedspace_id' => 'Selected bedspace is no longer available.',
                    ]);
                }

                $room = $bedspace->room()->lockForUpdate()->first();
            } elseif (!empty($data['room_id'])) {
                $room = Room::where('property_id', $property->id)
                    ->where('id', $data['room_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if (in_array($room->status, ['occupied', 'maintenance'], true)) {
                    throw ValidationException::withMessages([
                        'room_id' => 'Selected room is currently unavailable.',
                    ]);
                }
            }

            $duplicate = RentalApplication::where('tenant_id', $tenant->id)
                ->where('property_id', $property->id)
                ->where('room_id', $room?->id)
                ->where('bedspace_id', $bedspace?->id)
                ->where('status', 'pending')
                ->exists();

            if ($duplicate) {
                throw ValidationException::withMessages([
                    'message' => 'You already have a pending application for this unit.',
                ]);
            }

            $inquiry = Inquiry::create([
                'property_id' => $property->id,
                'user_id' => $tenant->id,
                'message' => $data['message'] ?? 'Application for room/bedspace accommodation.',
                'preferred_move_in' => $data['requested_move_in'] ?? null,
                'occupants' => (int) ($data['occupants_count'] ?? 1),
                'contact_number' => $data['applicant_phone'] ?? $tenant->phone ?? $tenant->contact_number,
                'status' => 'new',
                'decision' => 'pending',
            ]);

            $appNumber = 'APP-' . now()->format('Ym') . '-' . str_pad((string) (RentalApplication::max('id') + 1), 4, '0', STR_PAD_LEFT);

            $application = RentalApplication::create([
                'application_number' => $appNumber,
                'property_id' => $property->id,
                'room_id' => $room?->id,
                'bedspace_id' => $bedspace?->id,
                'tenant_id' => $tenant->id,
                'inquiry_id' => $inquiry->id,
                'requested_move_in' => $data['requested_move_in'] ?? now()->addDays(7)->toDateString(),
                'duration_months' => (int) ($data['duration_months'] ?? 6),
                'occupants_count' => (int) ($data['occupants_count'] ?? 1),
                'applicant_phone' => $data['applicant_phone'] ?? $tenant->phone ?? $tenant->contact_number,
                'emergency_contact' => $data['emergency_contact'] ?? $tenant->emergency_contact,
                'occupation_or_school' => $data['occupation_or_school'] ?? $tenant->school_or_workplace,
                'message' => $data['message'] ?? null,
                'status' => 'pending',
            ]);

            NotificationService::notify(
                $property->owner_id,
                'application',
                'New Rental Application Received',
                $tenant->name . ' applied at ' . $property->title . ($bedspace ? ' (' . $bedspace->bed_code . ')' : '') . '.',
                '/owner/applications'
            );

            AuditLogService::record($tenant, 'application.submitted', 'RentalApplication', $application->id, [
                'property_id' => $property->id,
                'room_id' => $room?->id,
                'bedspace_id' => $bedspace?->id,
            ]);

            return $application;
        });
    }

    public function reviewApplication(
        RentalApplication $application,
        User $owner,
        string $decision,
        ?string $reason = null,
        bool $createReservation = true
    ): RentalApplication {
        if ($application->property->owner_id !== $owner->id && !$owner->isAdmin()) {
            abort(403, 'Unauthorized.');
        }

        if (!in_array($decision, ['approved', 'rejected'], true)) {
            throw ValidationException::withMessages(['decision' => 'Invalid review decision.']);
        }

        return DB::transaction(function () use ($application, $owner, $decision, $reason, $createReservation) {
            $application = RentalApplication::where('id', $application->id)->lockForUpdate()->firstOrFail();
            if (!in_array($application->status, ['pending', 'approved'], true)) {
                throw ValidationException::withMessages([
                    'status' => 'This application has already been processed (' . $application->status . ').',
                ]);
            }

            if ($decision === 'rejected') {
                $application->update([
                    'status' => 'rejected',
                    'decision_reason' => $reason ?: 'Application declined by boarding house owner.',
                    'reviewed_by' => $owner->id,
                    'reviewed_at' => now(),
                ]);

                if ($application->inquiry_id) {
                    Inquiry::where('id', $application->inquiry_id)->update([
                        'decision' => 'declined',
                        'status' => 'responded',
                        'host_notes' => $reason,
                        'responded_at' => now(),
                    ]);
                }

                NotificationService::notify(
                    $application->tenant_id,
                    'application',
                    'Application Update: Declined',
                    'Your application for ' . $application->property->title . ' was declined' . ($reason ? ': ' . $reason : '.'),
                    '/tenant/applications'
                );

                AuditLogService::record($owner, 'application.rejected', 'RentalApplication', $application->id, [
                    'reason' => $reason,
                ]);

                return $application;
            }

            // Approval branch
            $bedspace = null;
            if ($application->bedspace_id) {
                $bedspace = Bedspace::where('id', $application->bedspace_id)->lockForUpdate()->first();
                if ($bedspace && $bedspace->status === 'occupied') {
                    throw ValidationException::withMessages([
                        'bedspace_id' => 'Cannot approve into an already occupied bedspace.',
                    ]);
                }
                if ($bedspace && $bedspace->status === 'reserved') {
                    $otherReservation = Reservation::where('bedspace_id', $bedspace->id)
                        ->whereIn('status', ['pending_payment', 'confirmed'])
                        ->where('tenant_id', '!=', $application->tenant_id)
                        ->exists();
                    if ($otherReservation) {
                        throw ValidationException::withMessages([
                            'bedspace_id' => 'Selected bedspace already holds another active reservation.',
                        ]);
                    }
                }
            }

            $application->update([
                'status' => 'approved',
                'decision_reason' => $reason ?: 'Approved for onboarding and reservation hold.',
                'reviewed_by' => $owner->id,
                'reviewed_at' => now(),
            ]);

            if ($application->inquiry_id) {
                Inquiry::where('id', $application->inquiry_id)->update([
                    'decision' => 'approved',
                    'status' => 'responded',
                    'host_notes' => $reason ?: 'Approved by owner.',
                    'responded_at' => now(),
                ]);
            }

            // Create reservation hold if requested and a room exists
            if ($createReservation && $application->room_id) {
                $existingRes = Reservation::where('application_id', $application->id)->first();
                if (!$existingRes) {
                    $resCode = 'RES-' . now()->format('Ym') . '-' . str_pad((string) (Reservation::max('id') + 1), 4, '0', STR_PAD_LEFT);
                    Reservation::create([
                        'reservation_code' => $resCode,
                        'property_id' => $application->property_id,
                        'room_id' => $application->room_id,
                        'bedspace_id' => $bedspace?->id,
                        'tenant_id' => $application->tenant_id,
                        'application_id' => $application->id,
                        'reserved_from' => $application->requested_move_in ?: now()->toDateString(),
                        'reserved_until' => Carbon::parse($application->requested_move_in ?: now())->addMonths(max(1, (int) $application->duration_months))->toDateString(),
                        'expires_at' => now()->addHours(48),
                        'reservation_fee' => round(($bedspace?->monthly_rate ?? $application->room?->monthly_rate ?? $application->property->price) * 0.5, 2),
                        'payment_status' => 'unpaid',
                        'status' => 'pending_payment',
                    ]);

                    if ($bedspace && $bedspace->status === 'available') {
                        $bedspace->update(['status' => 'reserved']);
                        $bedspace->room?->recalculateStatus();
                        $application->property->syncAvailabilityFromBedspaces();
                    }
                }
            }

            NotificationService::notify(
                $application->tenant_id,
                'application',
                'Application Approved!',
                'Great news! Your application at ' . $application->property->title . ' was approved. Review your reservation hold to finalize move-in.',
                '/tenant/reservations'
            );

            AuditLogService::record($owner, 'application.approved', 'RentalApplication', $application->id, [
                'reason' => $reason,
            ]);

            return $application;
        });
    }

    public function withdrawApplication(RentalApplication $application, User $tenant): RentalApplication
    {
        if ($application->tenant_id !== $tenant->id) {
            abort(403, 'Unauthorized.');
        }

        if (!in_array($application->status, ['pending', 'approved'], true)) {
            throw ValidationException::withMessages(['status' => 'Only active applications can be withdrawn.']);
        }

        return DB::transaction(function () use ($application, $tenant) {
            $application->update(['status' => 'withdrawn']);
            $res = $application->reservation()->whereIn('status', ['pending_payment', 'confirmed'])->first();
            if ($res) {
                $this->cancelReservation($res, $tenant, 'Tenant withdrew application.');
            }
            AuditLogService::record($tenant, 'application.withdrawn', 'RentalApplication', $application->id);
            return $application;
        });
    }

    public function cancelReservation(Reservation $reservation, User $actor, ?string $reason = null): Reservation
    {
        $isAllowed = $reservation->tenant_id === $actor->id
            || $reservation->property->owner_id === $actor->id
            || $actor->isAdmin();

        if (!$isAllowed) {
            abort(403, 'Unauthorized.');
        }

        return DB::transaction(function () use ($reservation, $actor, $reason) {
            $reservation = Reservation::where('id', $reservation->id)->lockForUpdate()->firstOrFail();
            if (in_array($reservation->status, ['cancelled', 'converted', 'expired'], true)) {
                return $reservation;
            }

            $reservation->update([
                'status' => 'cancelled',
                'cancellation_reason' => $reason ?: 'Cancelled by user.',
            ]);

            if ($reservation->bedspace_id) {
                $bed = Bedspace::where('id', $reservation->bedspace_id)->lockForUpdate()->first();
                if ($bed && $bed->status === 'reserved' && $bed->active_tenant_id === null) {
                    $bed->update(['status' => 'available']);
                    $bed->room?->recalculateStatus();
                    $reservation->property->syncAvailabilityFromBedspaces();
                }
            }

            NotificationService::notify(
                $actor->id === $reservation->tenant_id ? $reservation->property->owner_id : $reservation->tenant_id,
                'reservation',
                'Reservation Cancelled',
                'Reservation ' . $reservation->reservation_code . ' at ' . $reservation->property->title . ' has been cancelled.',
                $actor->id === $reservation->tenant_id ? '/owner/reservations' : '/tenant/reservations'
            );

            AuditLogService::record($actor, 'reservation.cancelled', 'Reservation', $reservation->id, [
                'reason' => $reason,
            ]);

            return $reservation;
        });
    }

    public function confirmReservation(Reservation $reservation, User $owner): Reservation
    {
        if ($reservation->property->owner_id !== $owner->id && !$owner->isAdmin()) {
            abort(403, 'Unauthorized.');
        }

        return DB::transaction(function () use ($reservation, $owner) {
            $reservation = Reservation::where('id', $reservation->id)->lockForUpdate()->firstOrFail();

            if ($reservation->bedspace_id) {
                $bed = Bedspace::where('id', $reservation->bedspace_id)->lockForUpdate()->first();
                if ($bed && $bed->status === 'occupied') {
                    throw ValidationException::withMessages([
                        'bedspace' => 'Cannot confirm reservation: bedspace is already occupied.',
                    ]);
                }
                if ($bed) {
                    $bed->update(['status' => 'reserved']);
                    $bed->room?->recalculateStatus();
                }
            }

            $reservation->update([
                'status' => 'confirmed',
                'payment_status' => 'paid',
                'confirmed_at' => now(),
            ]);

            $reservation->property->syncAvailabilityFromBedspaces();

            NotificationService::notify(
                $reservation->tenant_id,
                'reservation',
                'Reservation Confirmed',
                'Your reservation ' . $reservation->reservation_code . ' is confirmed! Ready for move-in & contract signing.',
                '/tenant/reservations'
            );

            AuditLogService::record($owner, 'reservation.confirmed', 'Reservation', $reservation->id);

            return $reservation;
        });
    }

    public function assignTenantAndActivateContract(
        Property $property,
        Room $room,
        ?Bedspace $bedspace,
        User $tenantUser,
        User $owner,
        array $terms
    ): RentalContract {
        if ($property->owner_id !== $owner->id && !$owner->isAdmin()) {
            abort(403, 'Unauthorized.');
        }

        return DB::transaction(function () use ($property, $room, $bedspace, $tenantUser, $owner, $terms) {
            $room = Room::where('property_id', $property->id)->where('id', $room->id)->lockForUpdate()->firstOrFail();

            if ($bedspace) {
                $bedspace = Bedspace::where('property_id', $property->id)
                    ->where('room_id', $room->id)
                    ->where('id', $bedspace->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($bedspace->status === 'occupied' || ($bedspace->active_tenant_id !== null && $bedspace->active_tenant_id !== $tenantUser->id)) {
                    throw ValidationException::withMessages([
                        'bedspace_id' => 'This bedspace already has an active tenant.',
                    ]);
                }

                if ($bedspace->status === 'maintenance') {
                    throw ValidationException::withMessages([
                        'bedspace_id' => 'Cannot assign a tenant to a bedspace under maintenance.',
                    ]);
                }

                if ($bedspace->status === 'reserved') {
                    $conflictingReservation = Reservation::where('bedspace_id', $bedspace->id)
                        ->whereIn('status', ['pending_payment', 'confirmed'])
                        ->where('tenant_id', '!=', $tenantUser->id)
                        ->exists();
                    if ($conflictingReservation) {
                        throw ValidationException::withMessages([
                            'bedspace_id' => 'Bedspace is currently reserved by another applicant.',
                        ]);
                    }
                }
            } else {
                // Auto-pick first available bedspace if room has bedspaces
                $bedspace = $room->bedspaces()->where('status', 'available')->whereNull('active_tenant_id')->lockForUpdate()->first();
            }

            // Check single-bedspace occupancy invariant per tenant
            if (Bedspace::where('active_tenant_id', $tenantUser->id)->exists()) {
                throw ValidationException::withMessages([
                    'tenant_user_id' => 'This user already holds an active occupied bedspace. Complete move-out before reassigning.',
                ]);
            }

            // Check room capacity
            $currentOccupants = $room->bedspaces()->where('status', 'occupied')->count();
            if ($currentOccupants >= $room->capacity) {
                throw ValidationException::withMessages([
                    'room_id' => 'Room capacity (' . $room->capacity . ') is already full.',
                ]);
            }

            $startDate = Carbon::parse($terms['start_date'] ?? now()->toDateString());
            $endDate = Carbon::parse($terms['end_date'] ?? $startDate->copy()->addMonths(6)->toDateString());
            $monthlyRent = (float) ($terms['monthly_rent'] ?? $bedspace?->monthly_rate ?? $room->monthly_rate);

            $tenantRecord = TenantRecord::create([
                'user_id' => $tenantUser->id,
                'property_id' => $property->id,
                'owner_id' => $property->owner_id,
                'room_id' => $room->id,
                'bedspace_id' => $bedspace?->id,
                'status' => 'active',
                'move_in_date' => $startDate->toDateString(),
                'expected_move_out_date' => $endDate->toDateString(),
                'emergency_contact' => $terms['emergency_contact'] ?? $tenantUser->emergency_contact,
                'school_or_workplace' => $terms['school_or_workplace'] ?? $tenantUser->school_or_workplace,
                'notes' => $terms['notes'] ?? null,
            ]);

            $contractNumber = 'CTR-' . now()->format('Y') . '-' . str_pad((string) (RentalContract::max('id') + 1), 4, '0', STR_PAD_LEFT);
            $contract = RentalContract::create([
                'contract_number' => $contractNumber,
                'property_id' => $property->id,
                'room_id' => $room->id,
                'bedspace_id' => $bedspace?->id,
                'tenant_user_id' => $tenantUser->id,
                'owner_id' => $property->owner_id,
                'tenant_record_id' => $tenantRecord->id,
                'application_id' => $terms['application_id'] ?? null,
                'start_date' => $startDate->toDateString(),
                'end_date' => $endDate->toDateString(),
                'monthly_rent' => $monthlyRent,
                'security_deposit' => (float) ($terms['security_deposit'] ?? $room->deposit_amount ?: $monthlyRent),
                'advance_payment' => (float) ($terms['advance_payment'] ?? $room->advance_amount ?: $monthlyRent),
                'due_day' => (int) ($terms['due_day'] ?? $property->due_day_of_month ?? 5),
                'utilities_terms' => $terms['utilities_terms'] ?? $property->utilities_policy,
                'house_rules_snapshot' => $property->rules,
                'status' => 'active',
                'signed_at' => now(),
            ]);

            if ($bedspace) {
                $bedspace->update([
                    'status' => 'occupied',
                    'active_tenant_id' => $tenantUser->id,
                    'occupied_at' => now(),
                ]);
            }

            if (!empty($terms['application_id'])) {
                RentalApplication::where('id', $terms['application_id'])->update(['status' => 'converted']);
            }
            if (!empty($terms['reservation_id'])) {
                Reservation::where('id', $terms['reservation_id'])->update(['status' => 'converted']);
            } elseif ($bedspace) {
                Reservation::where('bedspace_id', $bedspace->id)
                    ->where('tenant_id', $tenantUser->id)
                    ->whereIn('status', ['pending_payment', 'confirmed'])
                    ->update(['status' => 'converted']);
            }

            $room->recalculateStatus();
            $property->syncAvailabilityFromBedspaces();

            NotificationService::notify(
                $tenantUser->id,
                'reservation',
                'Rental Contract Activated',
                'Welcome to ' . $property->title . '! Your lease (' . $contract->contract_number . ') for ' . $room->room_number . ($bedspace ? ' - ' . $bedspace->bed_code : '') . ' is now active.',
                '/tenant/contract'
            );

            AuditLogService::record($owner, 'contract.activated', 'RentalContract', $contract->id, [
                'tenant_user_id' => $tenantUser->id,
                'room_id' => $room->id,
                'bedspace_id' => $bedspace?->id,
            ]);

            return $contract;
        });
    }

    public function processMoveOut(RentalContract $contract, User $actor, ?string $notes = null): RentalContract
    {
        if ($contract->owner_id !== $actor->id && !$actor->isAdmin()) {
            abort(403, 'Unauthorized.');
        }

        return DB::transaction(function () use ($contract, $actor, $notes) {
            $contract = RentalContract::where('id', $contract->id)->lockForUpdate()->firstOrFail();

            if ($contract->status === 'ended') {
                return $contract;
            }

            $contract->update([
                'status' => 'ended',
                'ended_at' => now(),
                'move_out_reason' => $notes ?: ($contract->move_out_reason ?: 'Move-out completed by owner.'),
            ]);

            if ($contract->tenant_record_id) {
                TenantRecord::where('id', $contract->tenant_record_id)->update([
                    'status' => 'moved_out',
                    'actual_move_out_date' => now()->toDateString(),
                    'notes' => $notes ? trim(($contract->tenantRecord?->notes ?? '') . "\nMove-out: " . $notes) : $contract->tenantRecord?->notes,
                ]);
            }

            if ($contract->bedspace_id) {
                $bed = Bedspace::where('id', $contract->bedspace_id)->lockForUpdate()->first();
                if ($bed && $bed->active_tenant_id === $contract->tenant_user_id) {
                    $bed->update([
                        'status' => 'available',
                        'active_tenant_id' => null,
                        'occupied_at' => null,
                    ]);
                    $bed->room?->recalculateStatus();
                }
            }

            $contract->property?->syncAvailabilityFromBedspaces();

            NotificationService::notify(
                $contract->tenant_user_id,
                'system',
                'Move-Out Completed',
                'Your rental contract ' . $contract->contract_number . ' at ' . ($contract->property?->title ?? 'boarding house') . ' has been closed cleanly.',
                '/tenant/contract'
            );

            AuditLogService::record($actor, 'rental.move_out_completed', 'RentalContract', $contract->id, [
                'bedspace_id' => $contract->bedspace_id,
                'notes' => $notes,
            ]);

            return $contract;
        });
    }
}
