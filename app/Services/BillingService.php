<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\PaymentEvent;
use App\Models\RentalContract;
use App\Models\RentInvoice;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BillingService
{
    public function generateMonthlyInvoicesForOwner(User $owner, int $month, int $year, ?int $propertyId = null): int
    {
        return DB::transaction(function () use ($owner, $month, $year, $propertyId) {
            // First mark past-due unpaid invoices as overdue
            $overdueCount = RentInvoice::where('owner_id', $owner->id)
                ->where('status', 'unpaid')
                ->whereDate('due_date', '<', now()->toDateString())
                ->update(['status' => 'overdue']);

            $contracts = RentalContract::where('owner_id', $owner->id)
                ->where('status', 'active')
                ->when($propertyId, fn ($q) => $q->where('property_id', $propertyId))
                ->with(['property', 'room', 'bedspace'])
                ->get();

            $created = 0;
            $periodLabel = Carbon::createFromDate($year, $month, 1)->format('F Y');

            foreach ($contracts as $contract) {
                $exists = RentInvoice::where('contract_id', $contract->id)
                    ->where('billing_month', $month)
                    ->where('billing_year', $year)
                    ->exists();

                if ($exists) {
                    continue;
                }

                $dueDay = min(28, max(1, (int) $contract->due_day));
                $dueDate = Carbon::createFromDate($year, $month, $dueDay);
                $invoiceNumber = 'INV-' . $dueDate->format('Ym') . '-' . str_pad((string) (RentInvoice::max('id') + 1), 4, '0', STR_PAD_LEFT);
                $status = $dueDate->isPast() ? 'overdue' : 'unpaid';

                $invoice = RentInvoice::create([
                    'invoice_number' => $invoiceNumber,
                    'contract_id' => $contract->id,
                    'property_id' => $contract->property_id,
                    'room_id' => $contract->room_id,
                    'bedspace_id' => $contract->bedspace_id,
                    'tenant_user_id' => $contract->tenant_user_id,
                    'owner_id' => $contract->owner_id,
                    'billing_period' => $periodLabel,
                    'billing_month' => $month,
                    'billing_year' => $year,
                    'due_date' => $dueDate->toDateString(),
                    'rent_amount' => $contract->monthly_rent,
                    'utilities_amount' => 0,
                    'other_charges' => 0,
                    'credits_amount' => 0,
                    'late_fee' => 0,
                    'total_amount' => $contract->monthly_rent,
                    'paid_amount' => 0,
                    'status' => $status,
                    'notes' => 'Auto-generated monthly billing using agreed contract rate.',
                ]);

                NotificationService::notify(
                    $contract->tenant_user_id,
                    'invoice',
                    'Monthly Rent Invoice Ready (' . $periodLabel . ')',
                    'Invoice ' . $invoice->invoice_number . ' for P' . number_format($invoice->total_amount, 2) . ' is due on ' . $dueDate->format('M j, Y') . '.',
                    '/tenant/payments'
                );

                $created++;
            }

            AuditLogService::record($owner, 'billing.monthly_invoices_generated', 'RentInvoice', null, [
                'month' => $month,
                'year' => $year,
                'created' => $created,
                'marked_overdue' => $overdueCount,
            ]);

            return $created;
        });
    }

    public function createCustomInvoice(RentalContract $contract, User $owner, array $data): RentInvoice
    {
        if ($contract->owner_id !== $owner->id && !$owner->isAdmin()) {
            abort(403, 'Unauthorized.');
        }

        return DB::transaction(function () use ($contract, $owner, $data) {
            $dueDate = Carbon::parse($data['due_date'] ?? now()->addDays(5)->toDateString());
            $rent = (float) ($data['rent_amount'] ?? $contract->monthly_rent);
            $utils = (float) ($data['utilities_amount'] ?? 0);
            $other = (float) ($data['other_charges'] ?? 0);
            $credits = (float) ($data['credits_amount'] ?? 0);
            $late = (float) ($data['late_fee'] ?? 0);
            $total = max(0, round($rent + $utils + $other + $late - $credits, 2));

            $invoiceNumber = 'INV-' . $dueDate->format('Ym') . '-' . str_pad((string) (RentInvoice::max('id') + 1), 4, '0', STR_PAD_LEFT);

            $invoice = RentInvoice::create([
                'invoice_number' => $invoiceNumber,
                'contract_id' => $contract->id,
                'property_id' => $contract->property_id,
                'room_id' => $contract->room_id,
                'bedspace_id' => $contract->bedspace_id,
                'tenant_user_id' => $contract->tenant_user_id,
                'owner_id' => $contract->owner_id,
                'billing_period' => $data['billing_period'] ?? $dueDate->format('F Y'),
                'billing_month' => (int) $dueDate->format('n'),
                'billing_year' => (int) $dueDate->format('Y'),
                'due_date' => $dueDate->toDateString(),
                'rent_amount' => $rent,
                'utilities_amount' => $utils,
                'other_charges' => $other,
                'credits_amount' => $credits,
                'late_fee' => $late,
                'total_amount' => $total,
                'paid_amount' => 0,
                'status' => $dueDate->isPast() ? 'overdue' : 'unpaid',
                'notes' => $data['notes'] ?? null,
            ]);

            NotificationService::notify(
                $contract->tenant_user_id,
                'invoice',
                'New Rent Statement (' . $invoice->billing_period . ')',
                'Statement ' . $invoice->invoice_number . ' for P' . number_format($total, 2) . ' issued.',
                '/tenant/payments'
            );

            AuditLogService::record($owner, 'billing.invoice_created', 'RentInvoice', $invoice->id, [
                'total_amount' => $total,
            ]);

            return $invoice;
        });
    }

    public function submitTenantPayment(RentInvoice $invoice, User $tenant, array $data): Payment
    {
        if ($invoice->tenant_user_id !== $tenant->id) {
            abort(403, 'Unauthorized.');
        }

        $amount = (float) ($data['amount'] ?? $invoice->remainingBalance());
        if ($amount <= 0) {
            throw ValidationException::withMessages(['amount' => 'Payment amount must be greater than zero.']);
        }

        return DB::transaction(function () use ($invoice, $tenant, $data, $amount) {
            $invoice = RentInvoice::where('id', $invoice->id)->lockForUpdate()->firstOrFail();

            $receiptNumber = 'RCPT-' . now()->format('Ym') . '-' . str_pad((string) (Payment::max('id') + 1), 4, '0', STR_PAD_LEFT);

            // IMPORTANT: Never auto-mark invoice paid without owner verification or payment confirmation
            $payment = Payment::create([
                'receipt_number' => $receiptNumber,
                'invoice_id' => $invoice->id,
                'contract_id' => $invoice->contract_id,
                'tenant_user_id' => $tenant->id,
                'owner_id' => $invoice->owner_id,
                'property_id' => $invoice->property_id,
                'amount' => $amount,
                'method' => $data['method'] ?? 'gcash',
                'payment_type' => $data['payment_type'] ?? 'monthly_rent',
                'reference_number' => $data['reference_number'] ?? null,
                'status' => 'pending',
                'is_manual' => false,
                'paid_at' => now(),
                'notes' => $data['notes'] ?? null,
                'proof_url' => $data['proof_url'] ?? null,
            ]);

            PaymentEvent::create([
                'payment_id' => $payment->id,
                'event_type' => 'submitted',
                'actor_id' => $tenant->id,
                'payload' => ['method' => $payment->method, 'reference' => $payment->reference_number, 'amount' => $amount],
                'notes' => 'Tenant submitted payment proof awaiting owner verification.',
                'created_at' => now(),
            ]);

            if ($invoice->status !== 'paid') {
                $invoice->update(['status' => 'pending']);
            }

            NotificationService::notify(
                $invoice->owner_id,
                'payment',
                'Tenant Payment Awaiting Verification',
                $tenant->name . ' submitted P' . number_format($amount, 2) . ' via ' . strtoupper($payment->method) . ' for ' . $invoice->invoice_number . '.',
                '/owner/rent-collection'
            );

            AuditLogService::record($tenant, 'payment.submitted', 'Payment', $payment->id, [
                'invoice_id' => $invoice->id,
                'amount' => $amount,
                'method' => $payment->method,
            ]);

            return $payment;
        });
    }

    public function verifyPayment(Payment $payment, User $actor, bool $approve = true, ?string $notes = null): Payment
    {
        if ($payment->owner_id !== $actor->id && !$actor->isAdmin()) {
            abort(403, 'Unauthorized.');
        }

        return DB::transaction(function () use ($payment, $actor, $approve, $notes) {
            $payment = Payment::where('id', $payment->id)->lockForUpdate()->firstOrFail();
            if ($payment->status !== 'pending') {
                throw ValidationException::withMessages(['status' => 'Payment was already processed.']);
            }

            $invoice = $payment->invoice_id
                ? RentInvoice::where('id', $payment->invoice_id)->lockForUpdate()->first()
                : null;

            if (!$approve) {
                $payment->update([
                    'status' => 'rejected',
                    'verified_by' => $actor->id,
                    'verified_at' => now(),
                    'notes' => $notes ?: $payment->notes,
                ]);

                PaymentEvent::create([
                    'payment_id' => $payment->id,
                    'event_type' => 'rejected',
                    'actor_id' => $actor->id,
                    'notes' => $notes ?: 'Payment confirmation rejected.',
                    'created_at' => now(),
                ]);

                if ($invoice && $invoice->status !== 'paid') {
                    $invoice->update([
                        'status' => ($invoice->due_date && $invoice->due_date->isPast()) ? 'overdue' : 'unpaid',
                    ]);
                }

                NotificationService::notify(
                    $payment->tenant_user_id,
                    'payment',
                    'Payment Not Confirmed',
                    'Payment ' . $payment->receipt_number . ' could not be verified' . ($notes ? ': ' . $notes : '. Please re-check your reference number.'),
                    '/tenant/payments'
                );

                AuditLogService::record($actor, 'payment.rejected', 'Payment', $payment->id, ['reason' => $notes]);
                return $payment;
            }

            $payment->update([
                'status' => 'verified',
                'verified_by' => $actor->id,
                'verified_at' => now(),
                'notes' => $notes ?: $payment->notes,
            ]);

            PaymentEvent::create([
                'payment_id' => $payment->id,
                'event_type' => 'verified',
                'actor_id' => $actor->id,
                'payload' => ['amount' => $payment->amount],
                'notes' => $notes ?: 'Payment verified and reconciled against invoice.',
                'created_at' => now(),
            ]);

            if ($invoice) {
                $newPaid = round($invoice->paid_amount + $payment->amount, 2);
                $invoice->update([
                    'paid_amount' => $newPaid,
                    'status' => $newPaid >= $invoice->total_amount ? 'paid' : ($invoice->due_date?->isPast() ? 'overdue' : 'unpaid'),
                ]);
            }

            NotificationService::notify(
                $payment->tenant_user_id,
                'payment',
                'Payment Confirmed & Receipt Issued',
                'Receipt ' . $payment->receipt_number . ' (P' . number_format($payment->amount, 2) . ') has been verified.',
                '/tenant/payments'
            );

            AuditLogService::record($actor, 'payment.verified', 'Payment', $payment->id, [
                'invoice_id' => $invoice?->id,
                'amount' => $payment->amount,
            ]);

            return $payment;
        });
    }

    public function recordManualPayment(RentInvoice $invoice, User $owner, array $data): Payment
    {
        if ($invoice->owner_id !== $owner->id && !$owner->isAdmin()) {
            abort(403, 'Unauthorized.');
        }

        $amount = (float) ($data['amount'] ?? $invoice->remainingBalance());
        if ($amount <= 0) {
            throw ValidationException::withMessages(['amount' => 'Payment amount must be positive.']);
        }

        return DB::transaction(function () use ($invoice, $owner, $data, $amount) {
            $invoice = RentInvoice::where('id', $invoice->id)->lockForUpdate()->firstOrFail();

            $receiptNumber = 'RCPT-' . now()->format('Ym') . '-' . str_pad((string) (Payment::max('id') + 1), 4, '0', STR_PAD_LEFT);

            $payment = Payment::create([
                'receipt_number' => $receiptNumber,
                'invoice_id' => $invoice->id,
                'contract_id' => $invoice->contract_id,
                'tenant_user_id' => $invoice->tenant_user_id,
                'owner_id' => $invoice->owner_id,
                'property_id' => $invoice->property_id,
                'amount' => $amount,
                'method' => $data['method'] ?? 'cash',
                'payment_type' => $data['payment_type'] ?? 'monthly_rent',
                'reference_number' => $data['reference_number'] ?? 'MANUAL-' . now()->format('His'),
                'status' => 'verified',
                'is_manual' => true,
                'paid_at' => Carbon::parse($data['paid_at'] ?? now()),
                'verified_by' => $owner->id,
                'verified_at' => now(),
                'notes' => $data['notes'] ?? 'Authorized manual payment recorded by owner.',
            ]);

            PaymentEvent::create([
                'payment_id' => $payment->id,
                'event_type' => 'manual_recorded',
                'actor_id' => $owner->id,
                'payload' => ['amount' => $amount, 'method' => $payment->method],
                'notes' => 'Authorized manual payment logged directly by ' . $owner->name . '.',
                'created_at' => now(),
            ]);

            $newPaid = round($invoice->paid_amount + $amount, 2);
            $invoice->update([
                'paid_amount' => $newPaid,
                'status' => $newPaid >= $invoice->total_amount ? 'paid' : ($invoice->due_date?->isPast() ? 'overdue' : 'unpaid'),
            ]);

            NotificationService::notify(
                $invoice->tenant_user_id,
                'payment',
                'Rent Payment Recorded',
                'Owner recorded your P' . number_format($amount, 2) . ' payment for ' . $invoice->invoice_number . ' (Receipt ' . $payment->receipt_number . ').',
                '/tenant/payments'
            );

            AuditLogService::record($owner, 'payment.manual_recorded', 'Payment', $payment->id, [
                'invoice_id' => $invoice->id,
                'amount' => $amount,
                'method' => $payment->method,
            ]);

            return $payment;
        });
    }
}
