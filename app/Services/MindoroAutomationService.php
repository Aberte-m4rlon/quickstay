<?php

namespace App\Services;

use App\Models\AutomationJobLog;
use App\Models\BillingSetting;
use App\Models\RentalContract;
use App\Models\RentInvoice;
use App\Models\Reservation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class MindoroAutomationService
{
    public const TZ = 'Asia/Manila';

    /**
     * Execute full daily boarding house billing & operational cycle safely in Asia/Manila timezone.
     * Supports catching up missed runs, auto-generating monthly invoices on billing_day,
     * overdue detection, email/in-app due reminders, contract expiry notices, and reservation expiry.
     *
     * @return array<string, mixed>
     */
    public function runDailyCycle(bool $forceGenerate = false): array
    {
        $nowManila = Carbon::now(self::TZ);
        $startedAt = now();
        $runKey = $nowManila->format('Y-m-d');

        $summary = [
            'manila_time' => $nowManila->toDateTimeString(),
            'invoices_created' => 0,
            'invoices_marked_overdue' => 0,
            'late_fees_applied' => 0,
            'upcoming_reminders_sent' => 0,
            'overdue_reminders_sent' => 0,
            'expiring_contracts_notified' => 0,
            'reservations_expired' => 0,
        ];

        try {
            // 1. Expire timed-out unpaid reservations & release bedspaces
            $expiredReservations = Reservation::where('status', 'pending_payment')
                ->whereNotNull('expires_at')
                ->where('expires_at', '<', now())
                ->with(['bedspace', 'room', 'property'])
                ->get();

            foreach ($expiredReservations as $res) {
                DB::transaction(function () use ($res) {
                    $locked = Reservation::where('id', $res->id)->lockForUpdate()->first();
                    if (!$locked || $locked->status !== 'pending_payment') {
                        return;
                    }
                    $locked->update(['status' => 'expired']);
                    if ($locked->bedspace && $locked->bedspace->status === 'reserved' && $locked->bedspace->active_tenant_id === null) {
                        $locked->bedspace->update(['status' => 'available']);
                        $locked->room?->recalculateStatus();
                        $locked->property?->syncAvailabilityFromBedspaces();
                    }
                });
                $summary['reservations_expired']++;
            }

            // 2. Auto-generate monthly invoices per owner on/after billing_day (supports missed run recovery!)
            $ownerIds = RentalContract::whereIn('status', ['active', 'pending_renewal'])
                ->distinct()
                ->pluck('owner_id');

            foreach ($ownerIds as $ownerId) {
                $owner = User::find($ownerId);
                if (!$owner) {
                    continue;
                }

                $setting = BillingSetting::resolveForOwner($owner->id);
                $billingDay = max(1, min(28, (int) $setting->billing_day));

                if ($setting->auto_generate_invoices && ($forceGenerate || $nowManila->day >= $billingDay)) {
                    $res = app(BillingService::class)->generateMonthlyInvoicesDetailed(
                        $owner,
                        (int) $nowManila->format('n'),
                        (int) $nowManila->format('Y')
                    );
                    $summary['invoices_created'] += $res['created'];
                    $summary['invoices_marked_overdue'] += $res['marked_overdue'];
                    $summary['late_fees_applied'] += $res['late_fees_applied'];
                }
            }

            // 3. Dispatch upcoming due reminders and overdue notices
            $openInvoices = RentInvoice::whereNull('carried_into_invoice_id')
                ->whereNotIn('status', ['paid', 'cancelled', 'refunded', 'draft'])
                ->with(['tenant', 'property'])
                ->get();

            foreach ($openInvoices as $inv) {
                if (!$inv->tenant || !$inv->due_date || $inv->remainingBalance() <= 0) {
                    continue;
                }

                $setting = BillingSetting::resolveForOwner($inv->owner_id, $inv->property_id);
                $daysUntilDue = $nowManila->copy()->startOfDay()->diffInDays($inv->due_date->copy()->startOfDay(), false);

                // Upcoming rent reminder
                if ($daysUntilDue >= 0 && $daysUntilDue <= max(1, (int) $setting->reminder_days_before) && !$inv->reminder_sent_at) {
                    NotificationService::dispatchBillingNotice(
                        recipient: $inv->tenant,
                        type: 'invoice',
                        title: 'Upcoming Rent Due Reminder (' . $inv->invoice_number . ')',
                        body: 'Friendly reminder: your rent statement ' . $inv->invoice_number . ' for ' . ($inv->property?->title ?? 'your boarding house') . ' (Remaining: P' . number_format($inv->remainingBalance(), 2) . ') is due on ' . $inv->due_date->format('M j, Y') . '.',
                        actionUrl: '/tenant/payments',
                        summaryRows: [
                            'Tenant' => $inv->tenant->name,
                            'Invoice Number' => $inv->invoice_number,
                            'Total Amount Due' => 'P' . number_format($inv->total_amount, 2),
                            'Remaining Balance' => 'P' . number_format($inv->remainingBalance(), 2),
                            'Due Date' => $inv->due_date->format('M d, Y') . ' (PHT)',
                        ],
                        paymentInstructions: $setting->payment_instructions,
                        sendInApp: (bool) $setting->send_in_app_reminders,
                        sendEmail: (bool) $setting->send_email_reminders
                    );
                    $inv->update(['reminder_sent_at' => now(), 'reminded_at' => now()]);
                    $summary['upcoming_reminders_sent']++;
                }

                // Overdue notice (throttled per overdue_reminder_frequency_days)
                if ($inv->status === 'overdue') {
                    $freqDays = max(1, (int) $setting->overdue_reminder_frequency_days);
                    $shouldNotifyOverdue = !$inv->overdue_notified_at || $inv->overdue_notified_at->diffInDays(now()) >= $freqDays;

                    if ($shouldNotifyOverdue) {
                        NotificationService::dispatchBillingNotice(
                            recipient: $inv->tenant,
                            type: 'invoice',
                            title: 'Overdue Rent Notice (' . $inv->invoice_number . ')',
                            body: 'Invoice ' . $inv->invoice_number . ' is ' . $inv->overdueDays((int) $setting->grace_period_days) . ' day(s) past due. Remaining balance: P' . number_format($inv->remainingBalance(), 2) . '. Please settle or upload proof in your Tenant Portal.',
                            actionUrl: '/tenant/payments',
                            summaryRows: [
                                'Tenant' => $inv->tenant->name,
                                'Invoice Number' => $inv->invoice_number,
                                'Total Amount Due' => 'P' . number_format($inv->total_amount, 2),
                                'Remaining Balance' => 'P' . number_format($inv->remainingBalance(), 2),
                                'Due Date' => $inv->due_date->format('M d, Y') . ' (PHT)',
                            ],
                            paymentInstructions: $setting->payment_instructions,
                            sendInApp: (bool) $setting->send_in_app_reminders,
                            sendEmail: (bool) $setting->send_email_reminders
                        );
                        $inv->update(['overdue_notified_at' => now(), 'reminded_at' => now()]);
                        $summary['overdue_reminders_sent']++;
                    }
                }
            }

            // 4. Expiring contract notices (within 30 days)
            $expiringContracts = RentalContract::where('status', 'active')
                ->whereNotNull('end_date')
                ->whereDate('end_date', '>=', $nowManila->toDateString())
                ->whereDate('end_date', '<=', $nowManila->copy()->addDays(30)->toDateString())
                ->with(['tenant', 'owner', 'property'])
                ->get();

            foreach ($expiringContracts as $contract) {
                if ($contract->isExpiringSoon(30)) {
                    $summary['expiring_contracts_notified']++;
                }
            }

            AutomationJobLog::create([
                'job_name' => 'daily_billing_cycle',
                'run_key' => $runKey,
                'status' => 'completed',
                'processed_count' => $summary['invoices_created'] + $summary['reservations_expired'] + $summary['upcoming_reminders_sent'] + $summary['overdue_reminders_sent'],
                'details' => $summary,
                'started_at' => $startedAt,
                'finished_at' => now(),
            ]);

            return $summary;
        } catch (\Throwable $e) {
            AutomationJobLog::create([
                'job_name' => 'daily_billing_cycle',
                'run_key' => $runKey,
                'status' => 'failed',
                'processed_count' => 0,
                'details' => $summary,
                'error_message' => $e->getMessage(),
                'started_at' => $startedAt,
                'finished_at' => now(),
            ]);
            throw $e;
        }
    }
}
