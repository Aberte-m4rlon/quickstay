<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\Bedspace;
use App\Models\BillingSetting;
use App\Models\Expense;
use App\Models\Payment;
use App\Models\Property;
use App\Models\RentalContract;
use App\Models\RentInvoice;
use App\Models\Room;
use App\Models\SupportTicket;
use App\Models\TenantRecord;
use App\Models\User;
use App\Services\AuditLogService;
use App\Services\BillingService;
use App\Services\NotificationService;
use App\Services\OwnerAnalyticsService;
use App\Services\RentalWorkflowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OwnerBillingPortalController extends Controller
{
    public function propertiesIndex(Request $request)
    {
        $owner = auth()->user();
        $properties = Property::where('owner_id', $owner->id)
            ->with(['rooms', 'bedspaces', 'feedbacks'])
            ->latest()
            ->get();

        return view('owner.properties.index', compact('properties'));
    }

    public function balances(Request $request, OwnerAnalyticsService $analytics)
    {
        $owner = auth()->user();
        $filters = [
            'property_id' => $request->input('property_id'),
            'status' => $request->string('status', 'all')->toString(),
            'sort' => $request->string('sort', 'highest_balance')->toString(),
            'q' => $request->string('q')->trim()->toString(),
        ];

        $rows = $analytics->getOutstandingBalances($owner, $filters);
        $properties = Property::where('owner_id', $owner->id)->orderBy('title')->get();

        $summary = [
            'total_outstanding' => round((float) $rows->sum('remaining_balance'), 2),
            'total_overdue' => round((float) $rows->filter(fn ($r) => $r->effective_status === 'overdue' || $r->overdue_days > 0)->sum('remaining_balance'), 2),
            'partial_count' => $rows->filter(fn ($r) => $r->paid_amount > 0 && $r->remaining_balance > 0)->count(),
            'overdue_count' => $rows->filter(fn ($r) => $r->effective_status === 'overdue' || $r->overdue_days > 0)->count(),
        ];

        return view('owner.balances.index', compact('rows', 'properties', 'filters', 'summary'));
    }

    public function tenantCreate()
    {
        $owner = auth()->user();
        $properties = Property::where('owner_id', $owner->id)
            ->with(['rooms.bedspaces' => fn ($q) => $q->where('status', 'available')->whereNull('active_tenant_id')])
            ->orderBy('title')
            ->get();

        $existingSeekers = User::whereIn('role', ['renter', 'tenant'])->orderBy('name')->get(['id', 'name', 'email', 'phone']);

        return view('owner.tenants.create', compact('properties', 'existingSeekers'));
    }

    public function tenantStore(Request $request, RentalWorkflowService $workflow)
    {
        $owner = auth()->user();
        $mode = $request->string('account_mode', 'existing')->toString();

        $rules = [
            'account_mode' => ['required', 'in:existing,new'],
            'property_id' => ['required', 'integer'],
            'room_id' => ['required', 'integer'],
            'bedspace_id' => ['nullable', 'integer'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'monthly_rent' => ['required', 'numeric', 'min:0'],
            'security_deposit' => ['nullable', 'numeric', 'min:0'],
            'advance_payment' => ['nullable', 'numeric', 'min:0'],
            'due_day' => ['required', 'integer', 'min:1', 'max:28'],
            'emergency_contact_name' => ['nullable', 'string', 'max:150'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:60'],
            'school_or_workplace' => ['nullable', 'string', 'max:180'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];

        if ($mode === 'new') {
            $rules['new_name'] = ['required', 'string', 'max:150'];
            $rules['new_email'] = ['required', 'email', 'max:255', 'unique:users,email'];
            $rules['new_phone'] = ['required', 'string', 'max:40'];
        } else {
            $rules['tenant_user_id'] = ['required', 'exists:users,id'];
        }

        $data = $request->validate($rules);

        $property = Property::where('owner_id', $owner->id)->findOrFail($data['property_id']);
        $room = Room::where('property_id', $property->id)->findOrFail($data['room_id']);
        $bedspace = !empty($data['bedspace_id'])
            ? Bedspace::where('room_id', $room->id)->findOrFail($data['bedspace_id'])
            : null;

        if ($mode === 'new') {
            $tenantUser = User::create([
                'name' => $data['new_name'],
                'email' => strtolower($data['new_email']),
                'phone' => $data['new_phone'],
                'contact_number' => $data['new_phone'],
                'password' => Hash::make(Str::random(24)),
                'role' => 'renter',
                'is_verified' => false,
                'account_status' => 'active',
                'emergency_contact' => trim(($data['emergency_contact_name'] ?? '') . ' ' . ($data['emergency_contact_phone'] ?? '')),
                'school_or_workplace' => $data['school_or_workplace'] ?? null,
            ]);
        } else {
            $tenantUser = User::findOrFail($data['tenant_user_id']);
        }

        $contract = $workflow->assignTenantAndActivateContract($property, $room, $bedspace, $tenantUser, $owner, [
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'monthly_rent' => $data['monthly_rent'],
            'security_deposit' => $data['security_deposit'] ?? $data['monthly_rent'],
            'advance_payment' => $data['advance_payment'] ?? $data['monthly_rent'],
            'due_day' => $data['due_day'],
            'emergency_contact_name' => $data['emergency_contact_name'] ?? null,
            'emergency_contact_phone' => $data['emergency_contact_phone'] ?? null,
            'school_or_workplace' => $data['school_or_workplace'] ?? $tenantUser->school_or_workplace,
            'notes' => $data['notes'] ?? null,
        ]);

        return redirect()
            ->route('owner.tenants.show', $contract->tenant_record_id)
            ->with('success', $tenantUser->name . ' assigned to ' . $room->room_number . ' and contract ' . $contract->contract_number . ' activated.');
    }

    public function tenantShow(Request $request, $id, OwnerAnalyticsService $analytics)
    {
        $owner = auth()->user();
        $record = TenantRecord::where('owner_id', $owner->id)->findOrFail($id);
        $tab = $request->string('tab', 'overview')->toString();
        $validTabs = ['overview', 'rental', 'billing', 'payments', 'contract', 'charges', 'notifications'];
        if (!in_array($tab, $validTabs, true)) {
            $tab = 'overview';
        }

        $bundle = $analytics->getTenantProfileBundle($owner, $record);
        $properties = Property::where('owner_id', $owner->id)->with(['rooms.bedspaces'])->orderBy('title')->get();

        return view('owner.tenants.show', array_merge($bundle, [
            'activeTab' => $tab,
            'properties' => $properties,
        ]));
    }

    public function tenantUpdate(Request $request, $id)
    {
        $owner = auth()->user();
        $record = TenantRecord::where('owner_id', $owner->id)->with('user')->findOrFail($id);

        $data = $request->validate([
            'status' => ['required', 'in:pending,active,overdue,inactive,notice_given,moved_out'],
            'phone' => ['nullable', 'string', 'max:50'],
            'emergency_contact_name' => ['nullable', 'string', 'max:150'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:60'],
            'school_or_workplace' => ['nullable', 'string', 'max:180'],
            'monthly_rent' => ['nullable', 'numeric', 'min:0'],
            'due_day' => ['nullable', 'integer', 'min:1', 'max:28'],
            'billing_notes' => ['nullable', 'string', 'max:1200'],
            'notes' => ['nullable', 'string', 'max:1200'],
        ]);

        $record->update([
            'status' => $data['status'],
            'emergency_contact_name' => $data['emergency_contact_name'] ?? $record->emergency_contact_name,
            'emergency_contact_phone' => $data['emergency_contact_phone'] ?? $record->emergency_contact_phone,
            'emergency_contact' => trim(($data['emergency_contact_name'] ?? '') . ' ' . ($data['emergency_contact_phone'] ?? '')) ?: $record->emergency_contact,
            'school_or_workplace' => $data['school_or_workplace'] ?? $record->school_or_workplace,
            'monthly_rent' => $data['monthly_rent'] ?? $record->monthly_rent,
            'due_day' => $data['due_day'] ?? $record->due_day,
            'billing_notes' => $data['billing_notes'] ?? $record->billing_notes,
            'notes' => $data['notes'] ?? $record->notes,
        ]);

        if (!empty($data['phone']) && $record->user) {
            $record->user->update([
                'phone' => $data['phone'],
                'contact_number' => $data['phone'],
            ]);
        }

        AuditLogService::record($owner, 'tenant.updated', 'TenantRecord', $record->id, ['status' => $data['status']]);

        return back()->with('success', 'Tenant profile updated cleanly.');
    }

    public function invoiceShow($id)
    {
        $owner = auth()->user();
        $invoice = RentInvoice::where('owner_id', $owner->id)
            ->with(['tenant', 'tenantRecord', 'property', 'room', 'bedspace', 'contract', 'items', 'payments.events', 'adjustments.adjuster'])
            ->findOrFail($id);

        $setting = BillingSetting::resolveForOwner($owner->id, $invoice->property_id);

        return view('owner.billing.invoice_show', compact('invoice', 'setting'));
    }

    public function invoicePrint($id)
    {
        $owner = auth()->user();
        $invoice = RentInvoice::where('owner_id', $owner->id)
            ->with(['tenant', 'tenantRecord', 'owner', 'property', 'room', 'bedspace', 'contract', 'items', 'payments'])
            ->findOrFail($id);

        $setting = BillingSetting::resolveForOwner($owner->id, $invoice->property_id);

        return view('documents.invoice_print', compact('invoice', 'setting'));
    }

    public function addInvoiceItem(Request $request, $id, BillingService $billing)
    {
        $owner = auth()->user();
        $invoice = RentInvoice::where('owner_id', $owner->id)->findOrFail($id);

        $data = $request->validate([
            'category' => ['required', 'in:electricity,water,wifi,maintenance,other,late_fee,discount,advance_credit'],
            'description' => ['required', 'string', 'max:200'],
            'quantity' => ['nullable', 'numeric', 'min:1'],
            'unit_price' => ['required', 'numeric', 'min:0.01'],
            'is_recurring' => ['nullable', 'boolean'],
        ]);

        $billing->addInvoiceItem($invoice, $owner, $data);

        return back()->with('success', 'Charge / adjustment item added to invoice ' . $invoice->invoice_number . '.');
    }

    public function recordAdjustment(Request $request, $id, BillingService $billing)
    {
        $owner = auth()->user();
        $invoice = RentInvoice::where('owner_id', $owner->id)->findOrFail($id);

        $data = $request->validate([
            'adjustment_type' => ['required', 'in:reversal,refund,credit_memo,discount,write_off,late_fee_waiver,correction'],
            'payment_id' => ['nullable', 'integer'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'reason' => ['required', 'string', 'max:500'],
        ]);

        $billing->recordPaymentAdjustment($invoice, $owner, $data);

        return back()->with('success', 'Accounting adjustment recorded on audit trail.');
    }

    public function receiptShow($paymentId)
    {
        $owner = auth()->user();
        $payment = Payment::where('owner_id', $owner->id)
            ->with(['tenant', 'owner', 'property', 'invoice.room', 'invoice.bedspace', 'contract', 'verifier', 'events'])
            ->findOrFail($paymentId);

        return view('documents.receipt_print', compact('payment'));
    }

    public function paymentHistory(Request $request)
    {
        $owner = auth()->user();
        $propertyId = $request->input('property_id');
        $status = $request->string('status', 'all')->toString();
        $method = $request->string('method', 'all')->toString();
        $search = $request->string('q')->trim()->toString();
        $dateFrom = $request->input('date_from');
        $dateTo = $request->input('date_to');

        $query = Payment::where('owner_id', $owner->id)
            ->when($propertyId, fn ($q) => $q->where('property_id', $propertyId))
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->when($method !== 'all', fn ($q) => $q->where('method', $method))
            ->when($dateFrom, fn ($q) => $q->whereDate('created_at', '>=', $dateFrom))
            ->when($dateTo, fn ($q) => $q->whereDate('created_at', '<=', $dateTo))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('receipt_number', 'like', "%{$search}%")
                        ->orWhere('reference_number', 'like', "%{$search}%")
                        ->orWhereHas('tenant', fn ($t) => $t->where('name', 'like', "%{$search}%"));
                });
            })
            ->with(['tenant', 'property', 'invoice', 'verifier'])
            ->latest();

        if ($request->string('export')->toString() === 'csv') {
            $rows = $query->get();
            return $this->streamCsv('quickstay-payments-' . now()->format('Y-m-d') . '.csv', [
                'Receipt Number',
                'Tenant',
                'Boarding House',
                'Invoice',
                'Amount (PHP)',
                'Method',
                'Reference Number',
                'Status',
                'Paid Date',
                'Verified By',
            ], $rows->map(fn ($p) => [
                $p->receipt_number,
                $p->tenant?->name ?? 'N/A',
                $p->property?->title ?? 'N/A',
                $p->invoice?->invoice_number ?? 'Direct',
                number_format((float) $p->amount, 2, '.', ''),
                strtoupper((string) $p->method),
                $p->reference_number ?? '',
                ucfirst((string) $p->status),
                ($p->paid_at ?? $p->created_at)?->format('Y-m-d H:i') ?? '',
                $p->verifier?->name ?? 'Pending',
            ])->all());
        }

        $payments = $query->paginate(30)->withQueryString();
        $properties = Property::where('owner_id', $owner->id)->orderBy('title')->get();

        $summary = [
            'confirmed' => (float) Payment::where('owner_id', $owner->id)->where('status', 'verified')->sum('amount'),
            'pending' => (float) Payment::where('owner_id', $owner->id)->where('status', 'pending')->sum('amount'),
            'refunded' => (float) Payment::where('owner_id', $owner->id)->where('status', 'refunded')->sum('amount'),
            'count' => Payment::where('owner_id', $owner->id)->count(),
        ];

        return view('owner.payments.history', compact('payments', 'properties', 'summary', 'propertyId', 'status', 'method', 'search', 'dateFrom', 'dateTo'));
    }

    public function contractShow($id)
    {
        $owner = auth()->user();
        $contract = RentalContract::where('owner_id', $owner->id)
            ->with(['tenant', 'owner', 'property', 'room', 'bedspace', 'depositLedgers', 'invoices'])
            ->findOrFail($id);

        return view('documents.contract_print', compact('contract'));
    }

    public function renewContract(Request $request, $id, RentalWorkflowService $workflow)
    {
        $owner = auth()->user();
        $contract = RentalContract::where('owner_id', $owner->id)->findOrFail($id);

        $data = $request->validate([
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'monthly_rent' => ['required', 'numeric', 'min:0'],
            'due_day' => ['required', 'integer', 'min:1', 'max:28'],
            'additional_agreements' => ['nullable', 'string', 'max:1500'],
        ]);

        $renewed = $workflow->renewContract($contract, $owner, $data);

        return back()->with('success', 'Contract renewed cleanly as ' . $renewed->contract_number . '.');
    }

    public function moveOutSettlement(Request $request, $id, RentalWorkflowService $workflow)
    {
        $owner = auth()->user();
        $contract = RentalContract::where('owner_id', $owner->id)->findOrFail($id);

        $data = $request->validate([
            'move_out_date' => ['required', 'date'],
            'final_charges' => ['nullable', 'numeric', 'min:0'],
            'deposit_deductions' => ['nullable', 'numeric', 'min:0'],
            'deduction_reason' => ['nullable', 'string', 'max:500'],
            'refund_amount' => ['nullable', 'numeric', 'min:0'],
            'record_refund' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $workflow->processMoveOut($contract, $owner, $data['notes'] ?? null, [
            'move_out_date' => $data['move_out_date'],
            'final_charges' => $data['final_charges'] ?? 0,
            'deposit_deductions' => $data['deposit_deductions'] ?? 0,
            'deduction_reason' => $data['deduction_reason'] ?? null,
            'refund_amount' => $data['refund_amount'] ?? null,
            'record_refund' => $request->boolean('record_refund'),
        ]);

        return back()->with('success', 'Tenant move-out settlement finalized and bedspace availability restored.');
    }

    public function sendTenantReminder(Request $request, $recordId)
    {
        $owner = auth()->user();
        $record = TenantRecord::where('owner_id', $owner->id)->with(['user', 'property'])->findOrFail($recordId);

        $openInvoice = RentInvoice::where('owner_id', $owner->id)
            ->where('tenant_user_id', $record->user_id)
            ->whereNull('carried_into_invoice_id')
            ->whereNotIn('status', ['paid', 'cancelled', 'refunded'])
            ->orderBy('due_date')
            ->first();

        if (!$openInvoice || !$record->user) {
            return back()->withErrors(['reminder' => 'No open unpaid invoice found for this tenant.']);
        }

        $setting = BillingSetting::resolveForOwner($owner->id, $record->property_id);
        $res = NotificationService::dispatchBillingNotice(
            recipient: $record->user,
            type: 'invoice',
            title: 'Payment Reminder: ' . $openInvoice->invoice_number,
            body: 'Friendly reminder regarding statement ' . $openInvoice->invoice_number . ' for ' . ($record->property?->title ?? 'your room') . '. Remaining balance: P' . number_format($openInvoice->remainingBalance(), 2) . '.',
            actionUrl: '/tenant/payments',
            summaryRows: [
                'Tenant' => $record->user->name,
                'Invoice Number' => $openInvoice->invoice_number,
                'Total Amount Due' => 'P' . number_format($openInvoice->total_amount, 2),
                'Remaining Balance' => 'P' . number_format($openInvoice->remainingBalance(), 2),
                'Due Date' => ($openInvoice->due_date?->format('M d, Y') ?? 'See Portal') . ' (PHT)',
            ],
            paymentInstructions: $setting->payment_instructions,
            sendInApp: true,
            sendEmail: (bool) $setting->send_email_reminders
        );

        $openInvoice->update(['reminder_sent_at' => now(), 'reminded_at' => now()]);

        return back()->with('success', 'Payment reminder recorded' . ($res['email_sent'] ? ' and sent via email.' : ' in Tenant Portal.'));
    }

    public function exportFinancialReport(Request $request, OwnerAnalyticsService $analytics)
    {
        $owner = auth()->user();
        $report = $analytics->buildFinancialReport($owner, $request->all());
        $format = $request->string('format', 'csv')->toString();

        if ($format === 'print') {
            return view('documents.financial_report_print', compact('report', 'owner'));
        }

        $rows = [];
        foreach ($report['invoices'] as $inv) {
            $rows[] = [
                'Invoice',
                $inv->invoice_number,
                $inv->property?->title ?? '',
                $inv->tenant?->name ?? '',
                $inv->billing_period,
                number_format((float) $inv->total_amount, 2, '.', ''),
                number_format((float) $inv->paid_amount, 2, '.', ''),
                number_format((float) $inv->remainingBalance(), 2, '.', ''),
                ucfirst((string) $inv->status),
                $inv->due_date?->format('Y-m-d') ?? '',
            ];
        }
        foreach ($report['expenses'] as $exp) {
            $rows[] = [
                'Expense',
                $exp->expense_number ?? ('EXP-' . $exp->id),
                $exp->property?->title ?? '',
                $exp->category,
                $exp->title,
                number_format((float) $exp->amount, 2, '.', ''),
                '0.00',
                '0.00',
                strtoupper((string) $exp->payment_method),
                $exp->expense_date?->format('Y-m-d') ?? '',
            ];
        }

        return $this->streamCsv('quickstay-financial-report-' . now()->format('Y-m-d') . '.csv', [
            'Record Type',
            'Reference',
            'Boarding House',
            'Tenant / Category',
            'Period / Description',
            'Total / Expense (PHP)',
            'Confirmed Paid (PHP)',
            'Remaining Balance (PHP)',
            'Status / Method',
            'Date',
        ], $rows);
    }

    public function occupancyReports(Request $request, OwnerAnalyticsService $analytics)
    {
        $owner = auth()->user();
        $propertyId = $request->input('property_id') ? (int) $request->input('property_id') : null;
        $report = $analytics->buildOccupancyReport($owner, $propertyId);

        if ($request->string('export')->toString() === 'csv') {
            return $this->streamCsv('quickstay-occupancy-report-' . now()->format('Y-m-d') . '.csv', [
                'Boarding House',
                'Total Rooms',
                'Total Bedspaces',
                'Occupied',
                'Reserved',
                'Available',
                'Maintenance',
                'Occupancy Rate (%)',
                'Active Monthly Revenue (PHP)',
            ], $report['houseRows']->map(fn ($r) => [
                $r['property']->title,
                $r['rooms_count'],
                $r['total_beds'],
                $r['occupied'],
                $r['reserved'],
                $r['available'],
                $r['maintenance'],
                $r['rate'],
                number_format((float) $r['occupied_monthly_rev'], 2, '.', ''),
            ])->all());
        }

        return view('owner.reports.occupancy', array_merge($report, compact('propertyId')));
    }

    public function updateBillingSettings(Request $request)
    {
        $owner = auth()->user();
        $data = $request->validate([
            'property_id' => ['nullable', 'integer'],
            'billing_day' => ['required', 'integer', 'min:1', 'max:28'],
            'due_day' => ['required', 'integer', 'min:1', 'max:28'],
            'grace_period_days' => ['required', 'integer', 'min:0', 'max:30'],
            'late_fee_enabled' => ['nullable', 'boolean'],
            'late_fee_type' => ['required', 'in:fixed,percent'],
            'late_fee_value' => ['nullable', 'numeric', 'min:0'],
            'default_electricity_fee' => ['nullable', 'numeric', 'min:0'],
            'default_water_fee' => ['nullable', 'numeric', 'min:0'],
            'default_wifi_fee' => ['nullable', 'numeric', 'min:0'],
            'auto_generate_invoices' => ['nullable', 'boolean'],
            'auto_apply_advance' => ['nullable', 'boolean'],
            'send_in_app_reminders' => ['nullable', 'boolean'],
            'send_email_reminders' => ['nullable', 'boolean'],
            'reminder_days_before' => ['required', 'integer', 'min:1', 'max:14'],
            'overdue_reminder_frequency_days' => ['required', 'integer', 'min:1', 'max:14'],
            'reservation_expiry_hours' => ['required', 'integer', 'min:12', 'max:168'],
            'gcash_number' => ['nullable', 'string', 'max:50'],
            'gcash_name' => ['nullable', 'string', 'max:120'],
            'maya_number' => ['nullable', 'string', 'max:50'],
            'bank_details' => ['nullable', 'string', 'max:500'],
            'payment_instructions' => ['nullable', 'string', 'max:1200'],
        ]);

        $propertyId = !empty($data['property_id'])
            ? Property::where('owner_id', $owner->id)->findOrFail($data['property_id'])->id
            : null;

        BillingSetting::updateOrCreate(
            ['owner_id' => $owner->id, 'property_id' => $propertyId],
            [
                'billing_day' => $data['billing_day'],
                'due_day' => $data['due_day'],
                'grace_period_days' => $data['grace_period_days'],
                'late_fee_enabled' => $request->boolean('late_fee_enabled'),
                'late_fee_type' => $data['late_fee_type'],
                'late_fee_value' => (float) ($data['late_fee_value'] ?? 0),
                'default_electricity_fee' => (float) ($data['default_electricity_fee'] ?? 0),
                'default_water_fee' => (float) ($data['default_water_fee'] ?? 0),
                'default_wifi_fee' => (float) ($data['default_wifi_fee'] ?? 0),
                'auto_generate_invoices' => $request->boolean('auto_generate_invoices'),
                'auto_apply_advance' => $request->boolean('auto_apply_advance'),
                'send_in_app_reminders' => $request->boolean('send_in_app_reminders'),
                'send_email_reminders' => $request->boolean('send_email_reminders'),
                'reminder_days_before' => $data['reminder_days_before'],
                'overdue_reminder_frequency_days' => $data['overdue_reminder_frequency_days'],
                'reservation_expiry_hours' => $data['reservation_expiry_hours'],
                'gcash_number' => $data['gcash_number'] ?? null,
                'gcash_name' => $data['gcash_name'] ?? null,
                'maya_number' => $data['maya_number'] ?? null,
                'bank_details' => $data['bank_details'] ?? null,
                'payment_instructions' => $data['payment_instructions'] ?? null,
            ]
        );

        AuditLogService::record($owner, 'billing.settings_updated', 'BillingSetting', $propertyId);

        return back()->with('success', 'Billing schedule, late fee policy, and automated reminder preferences saved.');
    }

    public function notificationsIndex()
    {
        $owner = auth()->user();
        $notifications = AppNotification::where('user_id', $owner->id)->latest()->paginate(25);

        return view('owner.notifications.index', compact('notifications'));
    }

    public function supportIndex()
    {
        $owner = auth()->user();
        $properties = Property::where('owner_id', $owner->id)->orderBy('title')->get();
        $tickets = SupportTicket::where('user_id', $owner->id)->with('property')->latest()->get();

        return view('owner.support.index', compact('properties', 'tickets'));
    }

    public function supportStore(Request $request)
    {
        $owner = auth()->user();
        $data = $request->validate([
            'property_id' => ['nullable', 'integer'],
            'category' => ['required', 'string', 'max:50'],
            'subject' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'max:2000'],
            'priority' => ['required', 'in:low,medium,high,urgent'],
        ]);

        $ticket = SupportTicket::create([
            'ticket_number' => 'TKT-' . now()->format('Ym') . '-' . str_pad((string) (SupportTicket::max('id') + 1), 4, '0', STR_PAD_LEFT),
            'user_id' => $owner->id,
            'property_id' => !empty($data['property_id']) ? Property::where('owner_id', $owner->id)->find($data['property_id'])?->id : null,
            'category' => $data['category'],
            'subject' => $data['subject'],
            'description' => $data['description'],
            'priority' => $data['priority'],
            'status' => 'open',
        ]);

        AuditLogService::record($owner, 'owner.support_ticket_created', 'SupportTicket', $ticket->id);

        return back()->with('success', 'Support ticket ' . $ticket->ticket_number . ' submitted to QuickStay Admin Team.');
    }

    protected function streamCsv(string $filename, array $headers, array $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($headers, $rows) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM for crisp Peso sign compatibility in Excel
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, $headers);
            foreach ($rows as $row) {
                fputcsv($out, $row);
            }
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
