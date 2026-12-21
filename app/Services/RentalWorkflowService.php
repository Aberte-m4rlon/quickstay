<?php

namespace App\Services;

use App\Models\Bedspace;
use App\Models\DepositLedger;
use App\Models\Inquiry;
use App\Models\Property;
use App\Models\RentalApplication;
use App\Models\RentalContract;
use App\Models\RentInvoice;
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
                if ($bedspace && ($bedspace->status === 'occupied' || $bedspace->active_tenant_id !== null || $bedspace->status === 'maintenance')) {
                    throw ValidationException::withMessages([
                        'bedspace_id' => 'Cannot approve into an already occupied or under-maintenance bedspace.',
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
            } elseif ($application->room_id) {
                $bedspace = Bedspace::where('room_id', $application->room_id)
                    ->where('status', 'available')
                    ->whereNull('active_tenant_id')
                    ->lockForUpdate()
                    ->orderBy('id')
                    ->first();

                if (!$bedspace) {
                    throw ValidationException::withMessages([
                        'bedspace_id' => 'Selected room currently has no open bedspaces available to approve this application.',
                    ]);
                }
            } elseif ($application->property->rooms()->exists()) {
                $bedspace = Bedspace::where('property_id', $application->property_id)
                    ->where('status', 'available')
                    ->whereNull('active_tenant_id')
                    ->lockForUpdate()
                    ->orderBy('id')
                    ->first();

                if (!$bedspace) {
                    throw ValidationException::withMessages([
                        'bedspace_id' => 'This boarding house currently has no open bedspaces available to approve.',
                    ]);
                }
            }

            $roomIdForRes = $application->room_id ?: $bedspace?->room_id;

            $application->update([
                'room_id' => $roomIdForRes,
                'bedspace_id' => $bedspace?->id ?? $application->bedspace_id,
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
            if ($createReservation && $roomIdForRes) {
                $existingRes = Reservation::where('application_id', $application->id)->first();
                if (!$existingRes) {
                    $resCode = 'RES-' . now()->format('Ym') . '-' . str_pad((string) (Reservation::max('id') + 1), 4, '0', STR_PAD_LEFT);
                    Reservation::create([
                        'reservation_code' => $resCode,
                        'property_id' => $application->property_id,
                        'room_id' => $roomIdForRes,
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
            $monthlyRent = round((float) ($terms['monthly_rent'] ?? $bedspace?->monthly_rate ?? $room->monthly_rate), 2);
            $securityDeposit = round((float) ($terms['security_deposit'] ?? ($room->deposit_amount ?: $monthlyRent)), 2);
            $advancePayment = round((float) ($terms['advance_payment'] ?? ($room->advance_amount ?: $monthlyRent)), 2);
            $dueDay = max(1, min(28, (int) ($terms['due_day'] ?? $property->due_day_of_month ?? 5)));

            $nextTenantSeq = (int) TenantRecord::max('id') + 1;
            $tenantCode = 'TNT-' . now()->format('Y') . '-' . str_pad((string) $nextTenantSeq, 4, '0', STR_PAD_LEFT);

            $tenantRecord = TenantRecord::create([
                'tenant_code' => $tenantCode,
                'user_id' => $tenantUser->id,
                'property_id' => $property->id,
                'owner_id' => $property->owner_id,
                'room_id' => $room->id,
                'bedspace_id' => $bedspace?->id,
                'status' => 'active',
                'monthly_rent' => $monthlyRent,
                'security_deposit' => $securityDeposit,
                'advance_payment' => $advancePayment,
                'advance_balance' => $advancePayment,
                'due_day' => $dueDay,
                'move_in_date' => $startDate->toDateString(),
                'expected_move_out_date' => $endDate->toDateString(),
                'emergency_contact' => $terms['emergency_contact'] ?? $tenantUser->emergency_contact,
                'emergency_contact_name' => $terms['emergency_contact_name'] ?? null,
                'emergency_contact_phone' => $terms['emergency_contact_phone'] ?? $terms['emergency_contact'] ?? $tenantUser->emergency_contact,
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
                'security_deposit' => $securityDeposit,
                'advance_payment' => $advancePayment,
                'due_day' => $dueDay,
                'billing_frequency' => $terms['billing_frequency'] ?? 'monthly',
                'late_fee_permitted' => (bool) ($terms['late_fee_permitted'] ?? false),
                'late_fee_amount' => (float) ($terms['late_fee_amount'] ?? 0),
                'utilities_terms' => $terms['utilities_terms'] ?? $property->utilities_policy,
                'house_rules_snapshot' => $property->rules,
                'additional_agreements' => $terms['additional_agreements'] ?? null,
                'status' => 'active',
                'signed_at' => now(),
            ]);

            if ($securityDeposit > 0) {
                DepositLedger::create([
                    'contract_id' => $contract->id,
                    'tenant_record_id' => $tenantRecord->id,
                    'tenant_user_id' => $tenantUser->id,
                    'owner_id' => $property->owner_id,
                    'property_id' => $property->id,
                    'entry_type' => 'security_deposit_held',
                    'amount' => $securityDeposit,
                    'description' => 'Initial security deposit recorded for contract ' . $contractNumber,
                    'recorded_by' => $owner->id,
                ]);
            }

            if ($advancePayment > 0) {
                DepositLedger::create([
                    'contract_id' => $contract->id,
                    'tenant_record_id' => $tenantRecord->id,
                    'tenant_user_id' => $tenantUser->id,
                    'owner_id' => $property->owner_id,
                    'property_id' => $property->id,
                    'entry_type' => 'advance_received',
                    'amount' => $advancePayment,
                    'description' => 'Initial advance rent recorded for contract ' . $contractNumber,
                    'recorded_by' => $owner->id,
                ]);
            }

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

    public function renewContract(RentalContract $contract, User $actor, array $terms): RentalContract
    {
        if ($contract->owner_id !== $actor->id && !$actor->isAdmin()) {
            abort(403, 'Unauthorized.');
        }

        return DB::transaction(function () use ($contract, $actor, $terms) {
            $contract = RentalContract::where('id', $contract->id)->lockForUpdate()->firstOrFail();

            $newStart = Carbon::parse($terms['start_date'] ?? ($contract->end_date ? $contract->end_date->copy()->addDay() : now()));
            $newEnd = Carbon::parse($terms['end_date'] ?? $newStart->copy()->addMonths(6));
            $monthlyRent = round((float) ($terms['monthly_rent'] ?? $contract->monthly_rent), 2);
            $newNumber = 'CTR-' . now()->format('Y') . '-' . str_pad((string) (RentalContract::max('id') + 1), 4, '0', STR_PAD_LEFT);

            $contract->update([
                'status' => 'ended',
                'ended_at' => now(),
                'amended_at' => now(),
            ]);

            $renewed = RentalContract::create([
                'contract_number' => $newNumber,
                'property_id' => $contract->property_id,
                'room_id' => $contract->room_id,
                'bedspace_id' => $contract->bedspace_id,
                'tenant_user_id' => $contract->tenant_user_id,
                'owner_id' => $contract->owner_id,
                'tenant_record_id' => $contract->tenant_record_id,
                'parent_contract_id' => $contract->id,
                'start_date' => $newStart->toDateString(),
                'end_date' => $newEnd->toDateString(),
                'monthly_rent' => $monthlyRent,
                'security_deposit' => (float) ($terms['security_deposit'] ?? $contract->security_deposit),
                'advance_payment' => (float) ($terms['advance_payment'] ?? $contract->advance_payment),
                'due_day' => (int) ($terms['due_day'] ?? $contract->due_day),
                'billing_frequency' => $terms['billing_frequency'] ?? $contract->billing_frequency ?? 'monthly',
                'late_fee_permitted' => (bool) ($terms['late_fee_permitted'] ?? $contract->late_fee_permitted),
                'late_fee_amount' => (float) ($terms['late_fee_amount'] ?? $contract->late_fee_amount ?? 0),
                'utilities_terms' => $terms['utilities_terms'] ?? $contract->utilities_terms,
                'house_rules_snapshot' => $contract->house_rules_snapshot,
                'additional_agreements' => $terms['additional_agreements'] ?? $contract->additional_agreements,
                'renewal_count' => ((int) $contract->renewal_count) + 1,
                'status' => 'active',
                'signed_at' => now(),
            ]);

            if ($contract->tenant_record_id) {
                TenantRecord::where('id', $contract->tenant_record_id)->update([
                    'monthly_rent' => $monthlyRent,
                    'expected_move_out_date' => $newEnd->toDateString(),
                    'status' => 'active',
                ]);
            }

            NotificationService::notify(
                $contract->tenant_user_id,
                'contract',
                'Rental Contract Renewed (' . $renewed->contract_number . ')',
                'Your stay at ' . ($contract->property?->title ?? 'your boarding house') . ' has been renewed through ' . $newEnd->format('M j, Y') . '.',
                '/tenant/contract'
            );

            AuditLogService::record($actor, 'contract.renewed', 'RentalContract', $renewed->id, [
                'previous_contract_id' => $contract->id,
                'monthly_rent' => $monthlyRent,
                'end_date' => $newEnd->toDateString(),
            ]);

            return $renewed;
        });
    }

    public function processMoveOut(RentalContract $contract, User $actor, ?string $notes = null, array $settlement = []): RentalContract
    {
        if ($contract->owner_id !== $actor->id && !$actor->isAdmin()) {
            abort(403, 'Unauthorized.');
        }

        return DB::transaction(function () use ($contract, $actor, $notes, $settlement) {
            $contract = RentalContract::where('id', $contract->id)->lockForUpdate()->firstOrFail();

            if (in_array($contract->status, ['ended', 'terminated'], true)) {
                return $contract;
            }

            // Calculate final unpaid balances & transparent deposit settlement
            $finalCharges = round((float) ($settlement['final_charges'] ?? 0), 2);
            $deductions = round((float) ($settlement['deposit_deductions'] ?? 0), 2);
            $deductionReason = trim((string) ($settlement['deduction_reason'] ?? $notes ?? 'End of tenancy inspection & utility reconciliation'));
            $settlementDate = Carbon::parse($settlement['move_out_date'] ?? now()->toDateString());

            $unpaidBalance = (float) RentInvoice::where('contract_id', $contract->id)
                ->whereNull('carried_into_invoice_id')
                ->whereNotIn('status', ['paid', 'cancelled', 'refunded'])
                ->get()
                ->sum->remainingBalance();

            $depositHeld = (float) $contract->security_deposit;

            if ($finalCharges > 0) {
                app(BillingService::class)->createCustomInvoice($contract, $actor, [
                    'billing_period' => 'Final Move-Out Settlement (' . $settlementDate->format('M d, Y') . ')',
                    'due_date' => $settlementDate->toDateString(),
                    'rent_amount' => 0,
                    'other_charges' => $finalCharges,
                    'notes' => 'Final move-out charges: ' . $deductionReason,
                ]);
                $unpaidBalance = round($unpaidBalance + $finalCharges, 2);
            }

            $appliedDeduction = min($depositHeld, max(0, $deductions));
            if ($appliedDeduction > 0) {
                DepositLedger::create([
                    'contract_id' => $contract->id,
                    'tenant_record_id' => $contract->tenant_record_id,
                    'tenant_user_id' => $contract->tenant_user_id,
                    'owner_id' => $contract->owner_id,
                    'property_id' => $contract->property_id,
                    'entry_type' => 'move_out_deduction',
                    'amount' => $appliedDeduction,
                    'description' => 'Security deposit deduction: ' . $deductionReason,
                    'recorded_by' => $actor->id,
                ]);
            }

            $refundableDeposit = isset($settlement['refund_amount'])
                ? min(max(0, round((float) $settlement['refund_amount'], 2)), max(0, round($depositHeld - $appliedDeduction, 2)))
                : max(0, round($depositHeld - $appliedDeduction, 2));

            if ($refundableDeposit > 0 && !empty($settlement['record_refund'])) {
                DepositLedger::create([
                    'contract_id' => $contract->id,
                    'tenant_record_id' => $contract->tenant_record_id,
                    'tenant_user_id' => $contract->tenant_user_id,
                    'owner_id' => $contract->owner_id,
                    'property_id' => $contract->property_id,
                    'entry_type' => 'deposit_refunded',
                    'amount' => $refundableDeposit,
                    'description' => 'Security deposit refunded upon move-out completion',
                    'recorded_by' => $actor->id,
                ]);
            }

            $settlementSummary = sprintf(
                'Moved out %s. Deposit Held: P%s | Deductions: P%s | Refundable: P%s | Remaining Unpaid Balance: P%s. %s',
                $settlementDate->format('M d, Y'),
                number_format($depositHeld, 2),
                number_format($appliedDeduction, 2),
                number_format($refundableDeposit, 2),
                number_format($unpaidBalance, 2),
                $notes ?: ''
            );

            $contract->update([
                'status' => 'ended',
                'ended_at' => now(),
                'move_out_reason' => $notes ?: ($contract->move_out_reason ?: 'Move-out completed by owner.'),
                'move_out_settlement_notes' => trim($settlementSummary),
            ]);

            if ($contract->tenant_record_id) {
                TenantRecord::where('id', $contract->tenant_record_id)->update([
                    'status' => 'moved_out',
                    'move_out_date' => $settlementDate->toDateString(),
                    'actual_move_out_date' => $settlementDate->toDateString(),
                    'notes' => trim(($contract->tenantRecord?->notes ?? '') . "\nMove-out: " . $settlementSummary),
                ]);
            }

            // Release bedspace ONLY after financial settlement & contract closure succeed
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
                'Move-Out Settlement Completed',
                'Your rental contract ' . $contract->contract_number . ' at ' . ($contract->property?->title ?? 'boarding house') . ' is closed cleanly. ' . trim($settlementSummary),
                '/tenant/contract'
            );

            AuditLogService::record($actor, 'rental.move_out_completed', 'RentalContract', $contract->id, [
                'bedspace_id' => $contract->bedspace_id,
                'deposit_held' => $depositHeld,
                'deductions' => $appliedDeduction,
                'refundable_deposit' => $refundableDeposit,
                'final_charges' => $finalCharges,
                'notes' => $notes,
            ]);

            return $contract;
        });
    }
}
