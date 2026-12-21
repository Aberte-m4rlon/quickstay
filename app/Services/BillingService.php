<?php

namespace App\Services;

use App\Models\BillingSetting;
use App\Models\DepositLedger;
use App\Models\InvoiceItem;
use App\Models\Payment;
use App\Models\PaymentAdjustment;
use App\Models\PaymentAllocation;
use App\Models\PaymentEvent;
use App\Models\RentalContract;
use App\Models\RentInvoice;
use App\Models\TenantRecord;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BillingService
{
    public const TZ = 'Asia/Manila';

    public function generateMonthlyInvoicesForOwner(User $owner, int $month, int $year, ?int $propertyId = null): int
    {
        $summary = $this->generateMonthlyInvoicesDetailed($owner, $month, $year, $propertyId);

        return $summary['created'];
    }

    /**
     * Generate monthly invoices cleanly with carry-forward balances, recurring utility charges,
     * optional authorized late fees, overdue detection, and duplicate-prevention.
     *
     * @return array{created: int, skipped: int, marked_overdue: int, late_fees_applied: int}
     */
    public function generateMonthlyInvoicesDetailed(User $owner, int $month, int $year, ?int $propertyId = null): array
    {
        return DB::transaction(function () use ($owner, $month, $year, $propertyId) {
            $todayManila = Carbon::now(self::TZ)->startOfDay();

            // 1. Mark eligible overdue invoices & apply authorized late fees if owner + contract permit it
            $openInvoices = RentInvoice::where('owner_id', $owner->id)
                ->when($propertyId, fn ($q) => $q->where('property_id', $propertyId))
                ->whereNull('carried_into_invoice_id')
                ->whereNotIn('status', ['paid', 'cancelled', 'refunded', 'draft'])
                ->with('contract')
                ->lockForUpdate()
                ->get();

            $markedOverdue = 0;
            $lateFeesApplied = 0;

            foreach ($openInvoices as $inv) {
                $settings = BillingSetting::resolveForOwner($owner->id, $inv->property_id);
                $grace = max(0, (int) $settings->grace_period_days);
                if ($inv->due_date && $inv->remainingBalance() > 0 && $inv->due_date->copy()->addDays($grace)->endOfDay()->lt($todayManila)) {
                    $wasOverdue = $inv->status === 'overdue';
                    if (!$wasOverdue) {
                        $inv->status = 'overdue';
                        $markedOverdue++;
                    }

                    if ($settings->late_fee_enabled
                        && $inv->contract?->late_fee_permitted
                        && (float) $inv->late_fee <= 0
                    ) {
                        $feeAmount = $settings->late_fee_type === 'percent'
                            ? round(((float) $inv->rent_amount * (float) $settings->late_fee_value) / 100, 2)
                            : round((float) $inv->late_fee_value, 2);

                        if ($feeAmount <= 0 && (float) $inv->contract->late_fee_amount > 0) {
                            $feeAmount = (float) $inv->contract->late_fee_amount;
                        }

                        if ($feeAmount > 0) {
                            $inv->late_fee = $feeAmount;
                            $inv->subtotal = round((float) $inv->subtotal + $feeAmount, 2);
                            $inv->total_amount = round((float) $inv->total_amount + $feeAmount, 2);
                            $inv->remaining_balance = max(0, round($inv->total_amount - (float) $inv->paid_amount, 2));

                            InvoiceItem::create([
                                'invoice_id' => $inv->id,
                                'category' => 'late_fee',
                                'description' => 'Authorized Late Payment Fee',
                                'quantity' => 1,
                                'unit_price' => $feeAmount,
                                'amount' => $feeAmount,
                                'is_recurring' => false,
                            ]);
                            $lateFeesApplied++;
                        }
                    }

                    $inv->save();
                }
            }

            // 2. Generate new billing statements for active contracts
            $contracts = RentalContract::where('owner_id', $owner->id)
                ->whereIn('status', ['active', 'pending_renewal'])
                ->when($propertyId, fn ($q) => $q->where('property_id', $propertyId))
                ->with(['property', 'room', 'bedspace', 'tenant', 'tenantRecord'])
                ->get();

            $created = 0;
            $skipped = 0;
            $periodStart = Carbon::createFromDate($year, $month, 1, self::TZ)->startOfMonth();
            $periodEnd = $periodStart->copy()->endOfMonth();
            $periodLabel = $periodStart->format('F Y');
            $targetYm = ($year * 100) + $month;

            foreach ($contracts as $contract) {
                $exists = RentInvoice::where('contract_id', $contract->id)
                    ->where('billing_month', $month)
                    ->where('billing_year', $year)
                    ->where('status', '!=', 'cancelled')
                    ->exists();

                if ($exists) {
                    $skipped++;
                    continue;
                }

                $settings = BillingSetting::resolveForOwner($owner->id, $contract->property_id);
                $dueDay = min(28, max(1, (int) ($contract->due_day ?: $settings->due_day)));
                $dueDate = Carbon::createFromDate($year, $month, $dueDay, self::TZ);

                // Carry forward valid unpaid balances from earlier months without double-counting
                $priorOpenInvoices = RentInvoice::where('contract_id', $contract->id)
                    ->whereNull('carried_into_invoice_id')
                    ->whereNotIn('status', ['paid', 'cancelled', 'refunded', 'draft'])
                    ->whereRaw('((billing_year * 100) + billing_month) < ?', [$targetYm])
                    ->lockForUpdate()
                    ->get();

                $previousBalance = 0.0;
                foreach ($priorOpenInvoices as $prior) {
                    $this->recalculateInvoice($prior, (int) $settings->grace_period_days);
                    if ($prior->remainingBalance() > 0) {
                        $previousBalance = round($previousBalance + $prior->remainingBalance(), 2);
                    }
                }

                $rentAmount = round((float) $contract->monthly_rent, 2);
                $elec = $contract->property?->electricity_included ? 0.0 : round((float) $settings->default_electricity_fee, 2);
                $water = $contract->property?->water_included ? 0.0 : round((float) $settings->default_water_fee, 2);
                $wifi = round((float) $settings->default_wifi_fee, 2);
                $utilitiesTotal = round($elec + $water + $wifi, 2);
                $subtotal = round($previousBalance + $rentAmount + $utilitiesTotal, 2);

                // Apply tenant advance balance ONLY when configured
                $advanceApplied = 0.0;
                $tenantRecord = $contract->tenantRecord;
                if ($settings->auto_apply_advance && $tenantRecord && (float) $tenantRecord->advance_balance > 0 && $subtotal > 0) {
                    $advanceApplied = round(min((float) $tenantRecord->advance_balance, $subtotal), 2);
                }

                $totalAmount = max(0, round($subtotal - $advanceApplied, 2));
                $grace = max(0, (int) $settings->grace_period_days);
                $status = $totalAmount <= 0
                    ? 'paid'
                    : ($dueDate->copy()->addDays($grace)->endOfDay()->lt($todayManila) ? 'overdue' : 'unpaid');

                $invoiceNumber = $this->nextInvoiceNumber($dueDate);

                $invoice = RentInvoice::create([
                    'invoice_number' => $invoiceNumber,
                    'contract_id' => $contract->id,
                    'tenant_record_id' => $contract->tenant_record_id,
                    'property_id' => $contract->property_id,
                    'room_id' => $contract->room_id,
                    'bedspace_id' => $contract->bedspace_id,
                    'tenant_user_id' => $contract->tenant_user_id,
                    'owner_id' => $contract->owner_id,
                    'billing_period' => $periodLabel,
                    'billing_period_start' => $periodStart->toDateString(),
                    'billing_period_end' => $periodEnd->toDateString(),
                    'billing_month' => $month,
                    'billing_year' => $year,
                    'due_date' => $dueDate->toDateString(),
                    'previous_balance' => $previousBalance,
                    'rent_amount' => $rentAmount,
                    'electricity_charge' => $elec,
                    'water_charge' => $water,
                    'wifi_charge' => $wifi,
                    'maintenance_charge' => 0,
                    'utilities_amount' => $utilitiesTotal,
                    'other_charges' => 0,
                    'discount_amount' => 0,
                    'advance_applied' => $advanceApplied,
                    'credits_amount' => 0,
                    'late_fee' => 0,
                    'subtotal' => $subtotal,
                    'total_amount' => $totalAmount,
                    'paid_amount' => 0,
                    'remaining_balance' => $totalAmount,
                    'status' => $status,
                    'is_auto_generated' => true,
                    'issued_at' => Carbon::now(self::TZ),
                    'notes' => 'Auto-generated monthly billing using agreed contract rate.',
                ]);

                $this->syncDefaultInvoiceItems($invoice, true);

                // Link carried-forward prior invoices so Tenant Outstanding Balance stays exact
                foreach ($priorOpenInvoices as $prior) {
                    $prior->update(['carried_into_invoice_id' => $invoice->id]);
                }

                if ($advanceApplied > 0 && $tenantRecord) {
                    $tenantRecord->update([
                        'advance_balance' => max(0, round((float) $tenantRecord->advance_balance - $advanceApplied, 2)),
                    ]);

                    DepositLedger::create([
                        'contract_id' => $contract->id,
                        'tenant_record_id' => $tenantRecord->id,
                        'tenant_user_id' => $contract->tenant_user_id,
                        'owner_id' => $owner->id,
                        'property_id' => $contract->property_id,
                        'entry_type' => 'advance_applied',
                        'amount' => $advanceApplied,
                        'description' => 'Advance payment applied to ' . $invoice->invoice_number . ' (' . $periodLabel . ')',
                        'reference_invoice_id' => $invoice->id,
                        'recorded_by' => $owner->id,
                    ]);
                }

                if ($contract->tenant) {
                    NotificationService::dispatchBillingNotice(
                        recipient: $contract->tenant,
                        type: 'invoice',
                        title: 'Monthly Rent Invoice Ready (' . $periodLabel . ')',
                        body: 'Invoice ' . $invoice->invoice_number . ' for P' . number_format($invoice->total_amount, 2) . ' is due on ' . $dueDate->format('M j, Y') . '.',
                        actionUrl: '/tenant/payments',
                        summaryRows: [
                            'Tenant' => $contract->tenant->name,
                            'Invoice Number' => $invoice->invoice_number,
                            'Billing Period' => $periodLabel,
                            'Amount Due' => 'P' . number_format($invoice->total_amount, 2),
                            'Remaining Balance' => 'P' . number_format($invoice->remaining_balance, 2),
                            'Due Date' => $dueDate->format('M d, Y') . ' (PHT)',
                        ],
                        paymentInstructions: $settings->payment_instructions,
                        sendInApp: (bool) $settings->send_in_app_reminders,
                        sendEmail: (bool) $settings->send_email_reminders
                    );
                }

                $created++;
            }

            AuditLogService::record($owner, 'billing.monthly_invoices_generated', 'RentInvoice', null, [
                'month' => $month,
                'year' => $year,
                'created' => $created,
                'skipped' => $skipped,
                'marked_overdue' => $markedOverdue,
                'late_fees_applied' => $lateFeesApplied,
            ]);

            return [
                'created' => $created,
                'skipped' => $skipped,
                'marked_overdue' => $markedOverdue,
                'late_fees_applied' => $lateFeesApplied,
            ];
        });
    }

    public function createCustomInvoice(RentalContract $contract, User $owner, array $data): RentInvoice
    {
        if ($contract->owner_id !== $owner->id && !$owner->isAdmin()) {
            abort(403, 'Unauthorized.');
        }

        return DB::transaction(function () use ($contract, $owner, $data) {
            $dueDate = Carbon::parse($data['due_date'] ?? Carbon::now(self::TZ)->addDays(5)->toDateString(), self::TZ);
            $periodStart = Carbon::parse($data['billing_period_start'] ?? $dueDate->copy()->startOfMonth()->toDateString(), self::TZ);
            $periodEnd = Carbon::parse($data['billing_period_end'] ?? $dueDate->copy()->endOfMonth()->toDateString(), self::TZ);

            $prev = round((float) ($data['previous_balance'] ?? 0), 2);
            $rent = round((float) ($data['rent_amount'] ?? $contract->monthly_rent), 2);
            $elec = round((float) ($data['electricity_charge'] ?? 0), 2);
            $water = round((float) ($data['water_charge'] ?? 0), 2);
            $wifi = round((float) ($data['wifi_charge'] ?? 0), 2);
            $maint = round((float) ($data['maintenance_charge'] ?? 0), 2);
            $utilsInput = round((float) ($data['utilities_amount'] ?? 0), 2);
            $utilsTotal = ($elec + $water + $wifi) > 0 ? round($elec + $water + $wifi + $utilsInput, 2) : $utilsInput;
            $other = round((float) ($data['other_charges'] ?? 0), 2);
            $discount = round((float) ($data['discount_amount'] ?? 0), 2);
            $credits = round((float) ($data['credits_amount'] ?? 0), 2);
            $advanceApplied = round((float) ($data['advance_applied'] ?? 0), 2);
            $late = round((float) ($data['late_fee'] ?? 0), 2);

            $subtotal = round($prev + $rent + $utilsTotal + $maint + $other + $late, 2);
            $total = max(0, round($subtotal - $discount - $credits - $advanceApplied, 2));

            $isDraft = !empty($data['as_draft']);
            $todayManila = Carbon::now(self::TZ)->startOfDay();
            $status = $isDraft
                ? 'draft'
                : ($total <= 0 ? 'paid' : ($dueDate->copy()->endOfDay()->lt($todayManila) ? 'overdue' : 'unpaid'));

            $invoiceNumber = $this->nextInvoiceNumber($dueDate);

            // Enforce duplicate check when generating a custom invoice for a specific monthly period
            $month = (int) ($data['billing_month'] ?? $dueDate->format('n'));
            $year = (int) ($data['billing_year'] ?? $dueDate->format('Y'));

            $invoice = RentInvoice::create([
                'invoice_number' => $invoiceNumber,
                'contract_id' => $contract->id,
                'tenant_record_id' => $contract->tenant_record_id,
                'property_id' => $contract->property_id,
                'room_id' => $contract->room_id,
                'bedspace_id' => $contract->bedspace_id,
                'tenant_user_id' => $contract->tenant_user_id,
                'owner_id' => $contract->owner_id,
                'billing_period' => $data['billing_period'] ?? $dueDate->format('F Y'),
                'billing_period_start' => $periodStart->toDateString(),
                'billing_period_end' => $periodEnd->toDateString(),
                'billing_month' => $month,
                'billing_year' => $year,
                'due_date' => $dueDate->toDateString(),
                'previous_balance' => $prev,
                'rent_amount' => $rent,
                'electricity_charge' => $elec,
                'water_charge' => $water,
                'wifi_charge' => $wifi,
                'maintenance_charge' => $maint,
                'utilities_amount' => $utilsTotal,
                'other_charges' => $other,
                'discount_amount' => $discount,
                'advance_applied' => $advanceApplied,
                'credits_amount' => $credits,
                'late_fee' => $late,
                'subtotal' => $subtotal,
                'total_amount' => $total,
                'paid_amount' => 0,
                'remaining_balance' => $total,
                'status' => $status,
                'is_auto_generated' => false,
                'issued_at' => $isDraft ? null : Carbon::now(self::TZ),
                'notes' => $data['notes'] ?? null,
            ]);

            $this->syncDefaultInvoiceItems($invoice, false);

            if (!$isDraft) {
                NotificationService::notify(
                    $contract->tenant_user_id,
                    'invoice',
                    'New Rent Statement (' . $invoice->billing_period . ')',
                    'Statement ' . $invoice->invoice_number . ' for P' . number_format($total, 2) . ' issued.',
                    '/tenant/payments'
                );
            }

            AuditLogService::record($owner, 'billing.invoice_created', 'RentInvoice', $invoice->id, [
                'total_amount' => $total,
                'status' => $status,
            ]);

            return $invoice;
        });
    }

    /**
     * Add an itemized charge or discount to an existing non-cancelled invoice and recalculate totals.
     */
    public function addInvoiceItem(RentInvoice $invoice, User $actor, array $data): InvoiceItem
    {
        if ($invoice->owner_id !== $actor->id && !$actor->isAdmin()) {
            abort(403, 'Unauthorized.');
        }

        return DB::transaction(function () use ($invoice, $actor, $data) {
            $invoice = RentInvoice::where('id', $invoice->id)->lockForUpdate()->firstOrFail();
            if ($invoice->carried_into_invoice_id) {
                throw ValidationException::withMessages(['invoice' => 'Cannot modify an invoice whose balance was carried forward into a newer statement.']);
            }
            if (in_array($invoice->status, ['cancelled', 'refunded'], true)) {
                throw ValidationException::withMessages(['invoice' => 'Cannot add line items to a cancelled or refunded invoice.']);
            }

            $qty = max(1, (float) ($data['quantity'] ?? 1));
            $unitPrice = round((float) ($data['unit_price'] ?? $data['amount'] ?? 0), 2);
            $amount = round($qty * $unitPrice, 2);
            $category = (string) ($data['category'] ?? 'other');

            if ($amount <= 0) {
                throw ValidationException::withMessages(['amount' => 'Line item amount must be greater than zero.']);
            }

            $item = InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'category' => $category,
                'description' => (string) ($data['description'] ?? ucfirst(str_replace('_', ' ', $category))),
                'quantity' => $qty,
                'unit_price' => $unitPrice,
                'amount' => $amount,
                'is_recurring' => (bool) ($data['is_recurring'] ?? false),
            ]);

            match ($category) {
                'electricity' => $invoice->electricity_charge = round((float) $invoice->electricity_charge + $amount, 2),
                'water' => $invoice->water_charge = round((float) $invoice->water_charge + $amount, 2),
                'wifi' => $invoice->wifi_charge = round((float) $invoice->wifi_charge + $amount, 2),
                'maintenance' => $invoice->maintenance_charge = round((float) $invoice->maintenance_charge + $amount, 2),
                'late_fee' => $invoice->late_fee = round((float) $invoice->late_fee + $amount, 2),
                'discount' => $invoice->discount_amount = round((float) $invoice->discount_amount + $amount, 2),
                'advance_credit' => $invoice->advance_applied = round((float) $invoice->advance_applied + $amount, 2),
                'rent' => $invoice->rent_amount = round((float) $invoice->rent_amount + $amount, 2),
                default => $invoice->other_charges = round((float) $invoice->other_charges + $amount, 2),
            };

            if (in_array($category, ['electricity', 'water', 'wifi'], true)) {
                $invoice->utilities_amount = round((float) $invoice->utilities_amount + $amount, 2);
            }

            $invoice->subtotal = round(
                (float) $invoice->previous_balance
                + (float) $invoice->rent_amount
                + (float) $invoice->utilities_amount
                + (float) $invoice->maintenance_charge
                + (float) $invoice->other_charges
                + (float) $invoice->late_fee,
                2
            );
            $invoice->total_amount = max(
                0,
                round($invoice->subtotal - (float) $invoice->discount_amount - (float) $invoice->credits_amount - (float) $invoice->advance_applied, 2)
            );
            $invoice->save();

            $this->recalculateInvoice($invoice);

            AuditLogService::record($actor, 'billing.invoice_item_added', 'RentInvoice', $invoice->id, [
                'category' => $category,
                'amount' => $amount,
                'description' => $item->description,
            ]);

            return $item;
        });
    }

    public function submitTenantPayment(RentInvoice $invoice, User $tenant, array $data): Payment
    {
        if ($invoice->tenant_user_id !== $tenant->id) {
            abort(403, 'Unauthorized.');
        }

        $amount = round((float) ($data['amount'] ?? $invoice->remainingBalance()), 2);
        if ($amount <= 0) {
            throw ValidationException::withMessages(['amount' => 'Payment amount must be greater than zero.']);
        }

        return DB::transaction(function () use ($invoice, $tenant, $data, $amount) {
            $invoice = RentInvoice::where('id', $invoice->id)->lockForUpdate()->firstOrFail();

            if ($invoice->carried_into_invoice_id) {
                throw ValidationException::withMessages(['amount' => 'This balance was carried forward into a newer monthly statement. Please submit payment on your latest active invoice.']);
            }
            if (in_array($invoice->status, ['paid', 'cancelled', 'refunded'], true) || $invoice->remainingBalance() <= 0) {
                throw ValidationException::withMessages(['amount' => 'This invoice has already been settled or closed.']);
            }
            if ($amount > ($invoice->remainingBalance() + 0.01)) {
                throw ValidationException::withMessages([
                    'amount' => 'Payment amount exceeds remaining invoice balance of P' . number_format($invoice->remainingBalance(), 2) . '.',
                ]);
            }

            if (!empty($data['idempotency_key'])) {
                $existing = Payment::where('idempotency_key', $data['idempotency_key'])->first();
                if ($existing) {
                    return $existing;
                }
            }

            $receiptNumber = $this->nextReceiptNumber();

            // Pending screenshots NEVER reduce confirmed balances or remaining_balance.
            $payment = Payment::create([
                'receipt_number' => $receiptNumber,
                'invoice_id' => $invoice->id,
                'contract_id' => $invoice->contract_id,
                'tenant_record_id' => $invoice->tenant_record_id,
                'tenant_user_id' => $tenant->id,
                'owner_id' => $invoice->owner_id,
                'property_id' => $invoice->property_id,
                'amount' => $amount,
                'allocated_amount' => 0,
                'method' => $data['method'] ?? 'gcash',
                'payment_type' => $data['payment_type'] ?? 'monthly_rent',
                'reference_number' => $data['reference_number'] ?? null,
                'idempotency_key' => $data['idempotency_key'] ?? null,
                'status' => 'pending',
                'is_manual' => false,
                'paid_at' => Carbon::now(self::TZ),
                'recorded_by' => $tenant->id,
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

            $setting = BillingSetting::resolveForOwner($invoice->owner_id, $invoice->property_id);
            $this->recalculateInvoice($invoice, (int) $setting->grace_period_days);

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
                    'rejected_reason' => $notes ?: 'Payment confirmation rejected.',
                    'notes' => $notes ?: $payment->notes,
                ]);

                PaymentEvent::create([
                    'payment_id' => $payment->id,
                    'event_type' => 'rejected',
                    'actor_id' => $actor->id,
                    'notes' => $notes ?: 'Payment confirmation rejected.',
                    'created_at' => now(),
                ]);

                if ($invoice) {
                    $settings = BillingSetting::resolveForOwner($invoice->owner_id, $invoice->property_id);
                    $this->recalculateInvoice($invoice, (int) $settings->grace_period_days);
                }

                if ($payment->tenant) {
                    $settings = BillingSetting::resolveForOwner($payment->owner_id, $payment->property_id);
                    NotificationService::dispatchBillingNotice(
                        recipient: $payment->tenant,
                        type: 'payment',
                        title: 'Payment Not Confirmed (' . $payment->receipt_number . ')',
                        body: 'Payment ' . $payment->receipt_number . ' could not be verified' . ($notes ? ': ' . $notes : '. Please verify your reference number.'),
                        actionUrl: '/tenant/payments',
                        summaryRows: [
                            'Receipt Reference' => $payment->receipt_number,
                            'Submitted Amount' => 'P' . number_format($payment->amount, 2),
                            'Invoice' => $invoice?->invoice_number ?? 'N/A',
                        ],
                        sendInApp: (bool) $settings->send_in_app_reminders,
                        sendEmail: (bool) $settings->send_email_reminders
                    );
                }

                AuditLogService::record($actor, 'payment.rejected', 'Payment', $payment->id, ['reason' => $notes]);

                return $payment;
            }

            if ($invoice) {
                if ($invoice->carried_into_invoice_id) {
                    throw ValidationException::withMessages([
                        'status' => 'This invoice balance was carried forward into a newer statement. Reject this proof and record payment on the latest invoice.',
                    ]);
                }
                if (in_array($invoice->status, ['paid', 'cancelled', 'refunded'], true) || $invoice->remainingBalance() <= 0) {
                    throw ValidationException::withMessages([
                        'status' => 'This invoice has already been settled or closed; approving another payment would over-credit the balance.',
                    ]);
                }
                if ((float) $payment->amount > ($invoice->remainingBalance() + 0.01)) {
                    throw ValidationException::withMessages([
                        'status' => 'Payment amount (P' . number_format((float) $payment->amount, 2) . ') exceeds the remaining balance of P' . number_format($invoice->remainingBalance(), 2) . '. Reject this duplicate proof instead.',
                    ]);
                }
            }

            $payment->update([
                'status' => 'verified',
                'allocated_amount' => $payment->amount,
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
                PaymentAllocation::updateOrCreate(
                    ['payment_id' => $payment->id, 'invoice_id' => $invoice->id],
                    ['allocated_amount' => $payment->amount, 'notes' => $notes ?: 'Verified tenant submission']
                );
                $settings = BillingSetting::resolveForOwner($invoice->owner_id, $invoice->property_id);
                $this->recalculateInvoice($invoice, (int) $settings->grace_period_days);
            }

            if ($payment->tenant) {
                $settings = BillingSetting::resolveForOwner($payment->owner_id, $payment->property_id);
                NotificationService::dispatchBillingNotice(
                    recipient: $payment->tenant,
                    type: 'payment',
                    title: 'Payment Confirmed & Receipt Issued (' . $payment->receipt_number . ')',
                    body: 'Receipt ' . $payment->receipt_number . ' (P' . number_format($payment->amount, 2) . ') has been verified and applied to ' . ($invoice?->invoice_number ?? 'your account') . '.',
                    actionUrl: '/tenant/payments',
                    summaryRows: [
                        'Receipt Number' => $payment->receipt_number,
                        'Amount Confirmed' => 'P' . number_format($payment->amount, 2),
                        'Remaining Balance' => 'P' . number_format($invoice?->remainingBalance() ?? 0, 2),
                        'Method' => strtoupper($payment->method),
                    ],
                    sendInApp: (bool) $settings->send_in_app_reminders,
                    sendEmail: (bool) $settings->send_email_reminders
                );
            }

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

        $amount = round((float) ($data['amount'] ?? $invoice->remainingBalance()), 2);
        if ($amount <= 0) {
            throw ValidationException::withMessages(['amount' => 'Payment amount must be positive.']);
        }

        return DB::transaction(function () use ($invoice, $owner, $data, $amount) {
            $invoice = RentInvoice::where('id', $invoice->id)->lockForUpdate()->firstOrFail();

            if ($invoice->carried_into_invoice_id) {
                throw ValidationException::withMessages(['amount' => 'This invoice balance was carried forward into a newer statement. Please record payment on the active invoice.']);
            }
            if ($invoice->remainingBalance() <= 0 || in_array($invoice->status, ['paid', 'cancelled', 'refunded'], true)) {
                throw ValidationException::withMessages(['amount' => 'This invoice has already been settled or closed.']);
            }
            if ($amount > ($invoice->remainingBalance() + 0.01)) {
                throw ValidationException::withMessages([
                    'amount' => 'Payment exceeds remaining balance (P' . number_format($invoice->remainingBalance(), 2) . ').',
                ]);
            }

            if (!empty($data['idempotency_key'])) {
                $existing = Payment::where('idempotency_key', $data['idempotency_key'])->first();
                if ($existing) {
                    return $existing;
                }
            }

            $receiptNumber = $this->nextReceiptNumber();

            $payment = Payment::create([
                'receipt_number' => $receiptNumber,
                'invoice_id' => $invoice->id,
                'contract_id' => $invoice->contract_id,
                'tenant_record_id' => $invoice->tenant_record_id,
                'tenant_user_id' => $invoice->tenant_user_id,
                'owner_id' => $invoice->owner_id,
                'property_id' => $invoice->property_id,
                'amount' => $amount,
                'allocated_amount' => $amount,
                'method' => $data['method'] ?? 'cash',
                'payment_type' => $data['payment_type'] ?? 'monthly_rent',
                'reference_number' => $data['reference_number'] ?? 'MANUAL-' . Carbon::now(self::TZ)->format('His'),
                'idempotency_key' => $data['idempotency_key'] ?? null,
                'status' => 'verified',
                'is_manual' => true,
                'paid_at' => Carbon::parse($data['paid_at'] ?? Carbon::now(self::TZ)),
                'verified_by' => $owner->id,
                'verified_at' => now(),
                'recorded_by' => $owner->id,
                'notes' => $data['notes'] ?? 'Authorized manual payment recorded by owner.',
                'proof_url' => $data['proof_url'] ?? null,
            ]);

            PaymentEvent::create([
                'payment_id' => $payment->id,
                'event_type' => 'manual_recorded',
                'actor_id' => $owner->id,
                'payload' => ['amount' => $amount, 'method' => $payment->method],
                'notes' => 'Authorized manual payment logged directly by ' . $owner->name . '.',
                'created_at' => now(),
            ]);

            PaymentAllocation::create([
                'payment_id' => $payment->id,
                'invoice_id' => $invoice->id,
                'allocated_amount' => $amount,
                'notes' => 'Direct manual payment allocation',
            ]);

            $settings = BillingSetting::resolveForOwner($invoice->owner_id, $invoice->property_id);
            $this->recalculateInvoice($invoice, (int) $settings->grace_period_days);

            if ($invoice->tenant) {
                NotificationService::dispatchBillingNotice(
                    recipient: $invoice->tenant,
                    type: 'payment',
                    title: 'Rent Payment Recorded (' . $payment->receipt_number . ')',
                    body: 'Owner recorded your P' . number_format($amount, 2) . ' payment for ' . $invoice->invoice_number . '. Remaining balance: P' . number_format($invoice->remainingBalance(), 2) . '.',
                    actionUrl: '/tenant/payments',
                    summaryRows: [
                        'Receipt Number' => $payment->receipt_number,
                        'Amount Paid' => 'P' . number_format($amount, 2),
                        'Remaining Balance' => 'P' . number_format($invoice->remainingBalance(), 2),
                    ],
                    sendInApp: (bool) $settings->send_in_app_reminders,
                    sendEmail: (bool) $settings->send_email_reminders
                );
            }

            AuditLogService::record($owner, 'payment.manual_recorded', 'Payment', $payment->id, [
                'invoice_id' => $invoice->id,
                'amount' => $amount,
                'method' => $payment->method,
            ]);

            return $payment;
        });
    }

    /**
     * Record a refund, reversal, credit memo, or discount adjustment cleanly without deleting transactions.
     */
    public function recordPaymentAdjustment(RentInvoice $invoice, User $actor, array $data): PaymentAdjustment
    {
        if ($invoice->owner_id !== $actor->id && !$actor->isAdmin()) {
            abort(403, 'Unauthorized.');
        }

        return DB::transaction(function () use ($invoice, $actor, $data) {
            $invoice = RentInvoice::where('id', $invoice->id)->lockForUpdate()->firstOrFail();
            $type = (string) ($data['adjustment_type'] ?? 'credit_memo');
            $amount = round((float) ($data['amount'] ?? 0), 2);
            $reason = trim((string) ($data['reason'] ?? 'Authorized accounting adjustment.'));

            $payment = null;
            if (!empty($data['payment_id'])) {
                $payment = Payment::where('id', $data['payment_id'])
                    ->where('invoice_id', $invoice->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (in_array($type, ['reversal', 'refund'], true)) {
                    if ($payment->status !== 'verified') {
                        throw ValidationException::withMessages(['payment_id' => 'Only verified payments can be refunded or reversed.']);
                    }
                    $amount = $amount > 0 ? min($amount, (float) $payment->amount) : (float) $payment->amount;
                    $payment->update([
                        'status' => 'refunded',
                        'refunded_at' => now(),
                        'notes' => trim(($payment->notes ?? '') . "\n[" . strtoupper($type) . '] ' . $reason),
                    ]);

                    PaymentEvent::create([
                        'payment_id' => $payment->id,
                        'event_type' => $type,
                        'actor_id' => $actor->id,
                        'payload' => ['amount' => $amount, 'reason' => $reason],
                        'notes' => $reason,
                        'created_at' => now(),
                    ]);
                }
            }

            if ($amount <= 0) {
                throw ValidationException::withMessages(['amount' => 'Adjustment amount must be greater than zero.']);
            }

            $adjustment = PaymentAdjustment::create([
                'payment_id' => $payment?->id,
                'invoice_id' => $invoice->id,
                'property_id' => $invoice->property_id,
                'tenant_user_id' => $invoice->tenant_user_id,
                'owner_id' => $invoice->owner_id,
                'adjustment_type' => $type,
                'amount' => $amount,
                'reason' => $reason,
                'adjusted_by' => $actor->id,
            ]);

            if (in_array($type, ['credit_memo', 'discount', 'write_off', 'late_fee_waiver'], true)) {
                $invoice->credits_amount = round((float) $invoice->credits_amount + $amount, 2);
                $invoice->total_amount = max(
                    0,
                    round((float) $invoice->subtotal - (float) $invoice->discount_amount - (float) $invoice->credits_amount - (float) $invoice->advance_applied, 2)
                );
                $invoice->save();
            }

            $settings = BillingSetting::resolveForOwner($invoice->owner_id, $invoice->property_id);
            $this->recalculateInvoice($invoice, (int) $settings->grace_period_days);

            AuditLogService::record($actor, 'billing.adjustment_recorded', 'PaymentAdjustment', $adjustment->id, [
                'invoice_id' => $invoice->id,
                'type' => $type,
                'amount' => $amount,
                'reason' => $reason,
            ]);

            return $adjustment;
        });
    }

    /**
     * Recompute paid_amount, remaining_balance, and invoice status strictly from confirmed allocations.
     */
    public function recalculateInvoice(RentInvoice $invoice, int $graceDays = 0): RentInvoice
    {
        if (in_array($invoice->status, ['cancelled', 'draft'], true)) {
            return $invoice;
        }

        // Backfill missing allocation records for legacy verified payments
        $verifiedPayments = Payment::where('invoice_id', $invoice->id)
            ->where('status', 'verified')
            ->get();

        foreach ($verifiedPayments as $vp) {
            PaymentAllocation::firstOrCreate(
                ['payment_id' => $vp->id, 'invoice_id' => $invoice->id],
                ['allocated_amount' => (float) $vp->amount, 'notes' => 'Reconciled verified payment']
            );
        }

        $confirmedPaid = (float) PaymentAllocation::join('payments', 'payments.id', '=', 'payment_allocations.payment_id')
            ->where('payment_allocations.invoice_id', $invoice->id)
            ->where('payments.status', 'verified')
            ->sum('payment_allocations.allocated_amount');

        $confirmedPaid = round($confirmedPaid, 2);
        $totalAmount = round((float) $invoice->total_amount, 2);
        $remaining = max(0, round($totalAmount - $confirmedPaid, 2));

        $hasPendingProof = Payment::where('invoice_id', $invoice->id)
            ->where('status', 'pending')
            ->exists();

        $todayManila = Carbon::now(self::TZ)->startOfDay();
        $isPastDue = $invoice->due_date
            && $invoice->due_date->copy()->addDays(max(0, $graceDays))->endOfDay()->lt($todayManila);

        if ($remaining <= 0) {
            $status = 'paid';
        } elseif ($isPastDue) {
            $status = 'overdue';
        } elseif ($hasPendingProof && $confirmedPaid <= 0) {
            $status = 'pending';
        } elseif ($confirmedPaid > 0) {
            $status = 'partially_paid';
        } else {
            $status = 'unpaid';
        }

        $invoice->update([
            'paid_amount' => $confirmedPaid,
            'remaining_balance' => $remaining,
            'status' => $status,
        ]);

        // Keep TenantRecord status synced cleanly when overdue
        if ($invoice->tenant_record_id && !$invoice->carried_into_invoice_id) {
            $tenantRec = TenantRecord::find($invoice->tenant_record_id);
            if ($tenantRec && in_array($tenantRec->status, ['active', 'overdue'], true)) {
                $hasAnyOverdue = RentInvoice::where('tenant_user_id', $tenantRec->user_id)
                    ->where('property_id', $tenantRec->property_id)
                    ->whereNull('carried_into_invoice_id')
                    ->where('status', 'overdue')
                    ->exists();
                $nextTenantStatus = $hasAnyOverdue ? 'overdue' : 'active';
                if ($tenantRec->status !== $nextTenantStatus) {
                    $tenantRec->update(['status' => $nextTenantStatus]);
                }
            }
        }

        return $invoice->fresh();
    }

    protected function syncDefaultInvoiceItems(RentInvoice $invoice, bool $recurringUtilities): void
    {
        if ((float) $invoice->previous_balance > 0) {
            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'category' => 'previous_balance',
                'description' => 'Previous Unpaid Balance Carried Forward',
                'quantity' => 1,
                'unit_price' => $invoice->previous_balance,
                'amount' => $invoice->previous_balance,
                'is_recurring' => false,
            ]);
        }

        if ((float) $invoice->rent_amount > 0) {
            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'category' => 'rent',
                'description' => 'Monthly Room / Bedspace Rent (' . $invoice->billing_period . ')',
                'quantity' => 1,
                'unit_price' => $invoice->rent_amount,
                'amount' => $invoice->rent_amount,
                'is_recurring' => true,
            ]);
        }

        if ((float) $invoice->electricity_charge > 0) {
            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'category' => 'electricity',
                'description' => 'Electricity Charge',
                'quantity' => 1,
                'unit_price' => $invoice->electricity_charge,
                'amount' => $invoice->electricity_charge,
                'is_recurring' => $recurringUtilities,
            ]);
        }

        if ((float) $invoice->water_charge > 0) {
            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'category' => 'water',
                'description' => 'Water Charge',
                'quantity' => 1,
                'unit_price' => $invoice->water_charge,
                'amount' => $invoice->water_charge,
                'is_recurring' => $recurringUtilities,
            ]);
        }

        if ((float) $invoice->wifi_charge > 0) {
            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'category' => 'wifi',
                'description' => 'Internet / Wi-Fi Share',
                'quantity' => 1,
                'unit_price' => $invoice->wifi_charge,
                'amount' => $invoice->wifi_charge,
                'is_recurring' => $recurringUtilities,
            ]);
        }

        if ((float) $invoice->utilities_amount > 0 && ((float) $invoice->electricity_charge + (float) $invoice->water_charge + (float) $invoice->wifi_charge) <= 0) {
            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'category' => 'other',
                'description' => 'Shared Utilities Charge',
                'quantity' => 1,
                'unit_price' => $invoice->utilities_amount,
                'amount' => $invoice->utilities_amount,
                'is_recurring' => $recurringUtilities,
            ]);
        }

        if ((float) $invoice->maintenance_charge > 0) {
            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'category' => 'maintenance',
                'description' => 'Maintenance & Repair Charge',
                'quantity' => 1,
                'unit_price' => $invoice->maintenance_charge,
                'amount' => $invoice->maintenance_charge,
                'is_recurring' => false,
            ]);
        }

        if ((float) $invoice->other_charges > 0) {
            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'category' => 'other',
                'description' => 'Additional Boarding House Charge',
                'quantity' => 1,
                'unit_price' => $invoice->other_charges,
                'amount' => $invoice->other_charges,
                'is_recurring' => false,
            ]);
        }

        if ((float) $invoice->late_fee > 0) {
            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'category' => 'late_fee',
                'description' => 'Late Payment Fee',
                'quantity' => 1,
                'unit_price' => $invoice->late_fee,
                'amount' => $invoice->late_fee,
                'is_recurring' => false,
            ]);
        }
    }

    protected function nextInvoiceNumber(Carbon $date): string
    {
        $seq = (int) RentInvoice::max('id') + 1;
        $candidate = 'INV-' . $date->format('Ym') . '-' . str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
        while (RentInvoice::where('invoice_number', $candidate)->exists()) {
            $seq++;
            $candidate = 'INV-' . $date->format('Ym') . '-' . str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
        }

        return $candidate;
    }

    protected function nextReceiptNumber(): string
    {
        $seq = (int) Payment::max('id') + 1;
        $datePrefix = Carbon::now(self::TZ)->format('Ym');
        $candidate = 'RCPT-' . $datePrefix . '-' . str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
        while (Payment::where('receipt_number', $candidate)->exists()) {
            $seq++;
            $candidate = 'RCPT-' . $datePrefix . '-' . str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
        }

        return $candidate;
    }
}
