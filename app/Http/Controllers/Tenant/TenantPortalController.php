<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Bedspace;
use App\Models\MaintenanceRequest;
use App\Models\Payment;
use App\Models\Property;
use App\Models\RentalApplication;
use App\Models\RentalContract;
use App\Models\RentInvoice;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\SupportTicket;
use App\Models\User;
use App\Services\AuditLogService;
use App\Services\BillingService;
use App\Services\NotificationService;
use App\Services\RentalWorkflowService;
use App\Services\SupabaseStorageService;
use Illuminate\Http\Request;

class TenantPortalController extends Controller
{
    public function __construct(
        private RentalWorkflowService $workflow,
        private BillingService $billing
    ) {}

    public function dashboard()
    {
        $user = auth()->user();

        $activeContract = RentalContract::where('tenant_user_id', $user->id)
            ->whereIn('status', ['active', 'pending_renewal'])
            ->with([
                'property:id,owner_id,title,city,barangay,address,image_url',
                'property.owner:id,name,phone,contact_number',
                'room:id,room_number,room_type',
                'bedspace:id,bed_code',
            ])
            ->latest()
            ->first();

        $applicationsCount = RentalApplication::where('tenant_id', $user->id)
            ->whereIn('status', ['pending', 'approved'])
            ->count();

        $openInvoices = RentInvoice::where('tenant_user_id', $user->id)
            ->whereNull('carried_into_invoice_id')
            ->whereIn('status', ['unpaid', 'partially_paid', 'pending', 'overdue'])
            ->with(['property:id,title', 'room:id,room_number', 'bedspace:id,bed_code'])
            ->orderBy('due_date')
            ->get();

        $outstandingTotal = $openInvoices->sum(fn (RentInvoice $inv) => $inv->remainingBalance());
        $nextInvoice = $openInvoices->first();

        $recentApplications = RentalApplication::where('tenant_id', $user->id)
            ->with(['property:id,title,city', 'room:id,room_number', 'bedspace:id,bed_code'])
            ->latest()
            ->take(4)
            ->get();

        $recentPayments = Payment::where('tenant_user_id', $user->id)
            ->with(['invoice:id,invoice_number,total_amount,status', 'property:id,title'])
            ->latest()
            ->take(4)
            ->get();

        $notifications = $user->appNotifications()->take(5)->get();
        $savedCount = count($user->favoriteIds());

        return view('tenant.dashboard', compact(
            'user',
            'activeContract',
            'applicationsCount',
            'openInvoices',
            'outstandingTotal',
            'nextInvoice',
            'recentApplications',
            'recentPayments',
            'notifications',
            'savedCount'
        ));
    }

    public function saved()
    {
        $user = auth()->user();
        $properties = $user->favoriteProperties()
            ->with(['owner:id,name,is_verified', 'feedbacks', 'rooms.bedspaces'])
            ->get();

        return view('tenant.saved', compact('properties', 'user'));
    }

    public function applications(Request $request)
    {
        $status = $request->string('status', 'all')->toString();
        $applications = RentalApplication::where('tenant_id', auth()->id())
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->with(['property.owner', 'room', 'bedspace', 'reservation'])
            ->latest()
            ->get();

        return view('tenant.applications', compact('applications', 'status'));
    }

    public function showApplication($id)
    {
        $application = RentalApplication::where('tenant_id', auth()->id())
            ->with(['property.owner', 'room', 'bedspace', 'reservation', 'contract'])
            ->findOrFail($id);

        return view('tenant.application_show', compact('application'));
    }

    public function apply(Request $request, $propertyId)
    {
        $property = Property::published()->findOrFail($propertyId);

        $data = $request->validate([
            'room_id' => ['nullable', 'exists:rooms,id'],
            'bedspace_id' => ['nullable', 'exists:bedspaces,id'],
            'requested_move_in' => ['required', 'date', 'after_or_equal:today'],
            'duration_months' => ['required', 'integer', 'min:1', 'max:36'],
            'occupants_count' => ['nullable', 'integer', 'min:1', 'max:10'],
            'applicant_phone' => ['required', 'string', 'max:30'],
            'emergency_contact' => ['nullable', 'string', 'max:160'],
            'occupation_or_school' => ['nullable', 'string', 'max:160'],
            'message' => ['nullable', 'string', 'max:1000'],
        ]);

        $application = $this->workflow->submitApplication(auth()->user(), $property, $data);

        return redirect()->route('tenant.applications.show', $application->id)
            ->with('success', 'Application ' . $application->application_number . ' submitted to ' . ($property->owner->name ?? 'the landlord') . '.');
    }

    public function withdrawApplication($id)
    {
        $application = RentalApplication::where('tenant_id', auth()->id())->findOrFail($id);
        $this->workflow->withdrawApplication($application, auth()->user());

        return back()->with('success', 'Application withdrawn cleanly.');
    }

    public function reservations()
    {
        $reservations = Reservation::where('tenant_id', auth()->id())
            ->with(['property.owner', 'room', 'bedspace', 'application'])
            ->latest()
            ->get();

        return view('tenant.reservations', compact('reservations'));
    }

    public function reserve(Request $request, $propertyId)
    {
        $property = Property::published()->findOrFail($propertyId);
        $data = $request->validate([
            'room_id' => ['required', 'exists:rooms,id'],
            'bedspace_id' => ['nullable', 'exists:bedspaces,id'],
            'reserved_from' => ['required', 'date', 'after_or_equal:today'],
            'duration_months' => ['required', 'integer', 'min:1', 'max:24'],
            'message' => ['nullable', 'string', 'max:1000'],
        ]);

        // Submitting an application on the chosen room/bedspace handles reservation cleanly upon owner approval
        $application = $this->workflow->submitApplication(auth()->user(), $property, [
            'room_id' => $data['room_id'],
            'bedspace_id' => $data['bedspace_id'] ?? null,
            'requested_move_in' => $data['reserved_from'],
            'duration_months' => $data['duration_months'],
            'applicant_phone' => auth()->user()->phone ?? auth()->user()->contact_number ?? 'Not provided',
            'message' => $data['message'] ?? 'Requested direct unit reservation starting ' . $data['reserved_from'],
        ]);

        return redirect()->route('tenant.applications.show', $application->id)
            ->with('success', 'Reservation request (' . $application->application_number . ') submitted for owner approval.');
    }

    public function cancelReservation(Request $request, $id)
    {
        $reservation = Reservation::where('tenant_id', auth()->id())->findOrFail($id);
        $data = $request->validate([
            'cancellation_reason' => ['nullable', 'string', 'max:500'],
        ]);

        $this->workflow->cancelReservation($reservation, auth()->user(), $data['cancellation_reason'] ?? null);

        return back()->with('success', 'Reservation cancelled and unit slot released.');
    }

    public function contract()
    {
        $user = auth()->user();
        $activeContract = RentalContract::where('tenant_user_id', $user->id)
            ->whereIn('status', ['active', 'pending_renewal'])
            ->with(['property.owner', 'room', 'bedspace', 'tenantRecord', 'invoices'])
            ->latest()
            ->first();

        $pastContracts = RentalContract::where('tenant_user_id', $user->id)
            ->whereIn('status', ['ended', 'terminated'])
            ->with(['property', 'room', 'bedspace'])
            ->latest()
            ->get();

        return view('tenant.contract', compact('activeContract', 'pastContracts', 'user'));
    }

    public function requestRenewal($id)
    {
        $contract = RentalContract::where('tenant_user_id', auth()->id())->where('status', 'active')->findOrFail($id);
        $contract->update([
            'status' => 'pending_renewal',
            'renewal_requested_at' => now(),
        ]);

        NotificationService::notify(
            $contract->owner_id,
            'reservation',
            'Contract Renewal Requested',
            auth()->user()->name . ' requested renewal for ' . $contract->contract_number . '.',
            '/owner/contracts'
        );

        AuditLogService::record(auth()->user(), 'contract.renewal_requested', 'RentalContract', $contract->id);

        return back()->with('success', 'Contract renewal request sent to the boarding house owner.');
    }

    public function submitMoveOutNotice(Request $request, $id)
    {
        $contract = RentalContract::where('tenant_user_id', auth()->id())
            ->whereIn('status', ['active', 'pending_renewal'])
            ->findOrFail($id);

        $data = $request->validate([
            'move_out_reason' => ['required', 'string', 'max:500'],
        ]);

        $contract->update([
            'move_out_notice_at' => now(),
            'move_out_reason' => $data['move_out_reason'],
        ]);

        if ($contract->tenantRecord) {
            $contract->tenantRecord->update(['status' => 'notice_given']);
        }

        NotificationService::notify(
            $contract->owner_id,
            'system',
            'Move-Out Notice Submitted',
            auth()->user()->name . ' submitted move-out notice for ' . $contract->contract_number . '.',
            '/owner/tenants'
        );

        AuditLogService::record(auth()->user(), 'rental.move_out_notice_submitted', 'RentalContract', $contract->id);

        return back()->with('success', 'Move-out notice recorded and forwarded to your landlord.');
    }

    public function payments()
    {
        $user = auth()->user();

        // Automatically refresh overdue labels for tenant view using Asia/Manila dates
        $openCheck = RentInvoice::where('tenant_user_id', $user->id)
            ->whereNull('carried_into_invoice_id')
            ->whereIn('status', ['unpaid', 'partially_paid'])
            ->get();
        foreach ($openCheck as $chk) {
            $grace = (int) \App\Models\BillingSetting::resolveForOwner($chk->owner_id, $chk->property_id)->grace_period_days;
            if ($chk->overdueDays($grace) > 0) {
                $chk->update(['status' => 'overdue']);
            }
        }

        $invoices = RentInvoice::where('tenant_user_id', $user->id)
            ->with(['property', 'room', 'bedspace', 'payments', 'items', 'adjustments'])
            ->orderByDesc('due_date')
            ->get();

        $payments = Payment::where('tenant_user_id', $user->id)
            ->with(['invoice', 'property', 'events', 'verifier'])
            ->latest()
            ->get();

        $openNonCarried = $invoices->whereNull('carried_into_invoice_id')
            ->whereIn('status', ['unpaid', 'partially_paid', 'pending', 'overdue']);

        $outstandingBalance = $openNonCarried->sum(fn (RentInvoice $inv) => $inv->remainingBalance());
        $overdueAmount = $openNonCarried->where('status', 'overdue')->sum(fn (RentInvoice $inv) => $inv->remainingBalance());
        $nextDueInvoice = $openNonCarried->sortBy('due_date')->first();

        $paymentInstructionsMap = [];
        foreach ($invoices as $inv) {
            $k = (int) $inv->owner_id . ':' . (int) $inv->property_id;
            if (!isset($paymentInstructionsMap[$k])) {
                $setting = \App\Models\BillingSetting::resolveForOwner($inv->owner_id, $inv->property_id);
                $parts = [];
                if (!empty($setting->gcash_number)) {
                    $parts[] = 'GCash: ' . $setting->gcash_number . ($setting->gcash_name ? ' (' . $setting->gcash_name . ')' : '');
                }
                if (!empty($setting->payment_instructions)) {
                    $parts[] = $setting->payment_instructions;
                }
                $paymentInstructionsMap[$k] = implode(' — ', $parts);
            }
        }

        return view('tenant.payments', compact('invoices', 'payments', 'outstandingBalance', 'overdueAmount', 'nextDueInvoice', 'user', 'paymentInstructionsMap'));
    }

    public function payInvoice(Request $request, $invoiceId, SupabaseStorageService $storage)
    {
        $invoice = RentInvoice::where('tenant_user_id', auth()->id())->findOrFail($invoiceId);

        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
            'method' => ['required', 'in:gcash,maya,bank_transfer,cash,card'],
            'reference_number' => ['nullable', 'required_unless:method,cash', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:500'],
            'proof' => ['nullable', 'image', 'max:4096'],
        ]);

        if (empty($data['reference_number'])) {
            $data['reference_number'] = 'CASH-' . now('Asia/Manila')->format('YmdHis');
        }

        if ($request->hasFile('proof')) {
            $data['proof_url'] = $storage->upload($request->file('proof'), 'payment-proofs');
        }

        $payment = $this->billing->submitTenantPayment($invoice, auth()->user(), $data);

        return back()->with('success', 'Payment proof (' . $payment->receipt_number . ') submitted. The owner will verify and issue your confirmed receipt.');
    }

    public function invoiceShow($id)
    {
        $invoice = RentInvoice::where('tenant_user_id', auth()->id())
            ->with(['tenant', 'owner', 'property', 'room', 'bedspace', 'contract', 'items', 'payments', 'adjustments'])
            ->findOrFail($id);

        $setting = \App\Models\BillingSetting::resolveForOwner($invoice->owner_id, $invoice->property_id);

        return view('tenant.invoice_show', compact('invoice', 'setting'));
    }

    public function invoicePrint($id)
    {
        $invoice = RentInvoice::where('tenant_user_id', auth()->id())
            ->with(['tenant', 'tenantRecord', 'owner', 'property', 'room', 'bedspace', 'contract', 'items', 'payments'])
            ->findOrFail($id);

        $setting = \App\Models\BillingSetting::resolveForOwner($invoice->owner_id, $invoice->property_id);

        return view('documents.invoice_print', compact('invoice', 'setting'));
    }

    public function receiptShow($paymentId)
    {
        $payment = Payment::where('tenant_user_id', auth()->id())
            ->with(['tenant', 'owner', 'property', 'invoice.room', 'invoice.bedspace', 'contract', 'verifier', 'events'])
            ->findOrFail($paymentId);

        return view('documents.receipt_print', compact('payment'));
    }

    public function contractPrint($id)
    {
        $contract = RentalContract::where('tenant_user_id', auth()->id())
            ->with(['tenant', 'owner', 'property', 'room', 'bedspace', 'depositLedgers', 'invoices'])
            ->findOrFail($id);

        return view('documents.contract_print', compact('contract'));
    }

    public function maintenance()
    {
        $user = auth()->user();
        $activeContract = RentalContract::where('tenant_user_id', $user->id)
            ->whereIn('status', ['active', 'pending_renewal'])
            ->with(['property', 'room', 'bedspace'])
            ->latest()
            ->first();

        $requests = MaintenanceRequest::where('tenant_user_id', $user->id)
            ->with(['property', 'room', 'bedspace'])
            ->latest()
            ->get();

        return view('tenant.maintenance', compact('activeContract', 'requests'));
    }

    public function storeMaintenance(Request $request, SupabaseStorageService $storage)
    {
        $user = auth()->user();
        $activeContract = RentalContract::where('tenant_user_id', $user->id)
            ->whereIn('status', ['active', 'pending_renewal'])
            ->firstOrFail();

        $data = $request->validate([
            'category' => ['nullable', 'in:plumbing,electrical,appliance,furniture,internet,security,cleaning,general'],
            'title' => ['required', 'string', 'max:160'],
            'description' => ['required', 'string', 'max:1500'],
            'priority' => ['required', 'in:low,medium,high,urgent'],
            'photo' => ['nullable', 'image', 'max:4096'],
        ]);

        $photoUrl = $request->hasFile('photo')
            ? $storage->upload($request->file('photo'), 'maintenance-photos')
            : null;

        $ticket = MaintenanceRequest::create([
            'property_id' => $activeContract->property_id,
            'room_id' => $activeContract->room_id,
            'bedspace_id' => $activeContract->bedspace_id,
            'tenant_user_id' => $user->id,
            'owner_id' => $activeContract->owner_id,
            'category' => $data['category'] ?? 'general',
            'title' => $data['title'],
            'description' => $data['description'],
            'photo_url' => $photoUrl,
            'priority' => $data['priority'],
            'status' => 'pending',
        ]);

        NotificationService::notify(
            $activeContract->owner_id,
            'system',
            'Maintenance Request (' . strtoupper($data['priority']) . ')',
            $user->name . ' reported: ' . $data['title'],
            '/owner/maintenance'
        );

        AuditLogService::record($user, 'maintenance.created', 'MaintenanceRequest', $ticket->id);

        return back()->with('success', 'Maintenance request sent to your landlord.');
    }

    public function support()
    {
        $user = auth()->user();
        $tickets = SupportTicket::where('user_id', $user->id)->with('property')->latest()->get();
        $properties = Property::published()->orderBy('title')->get(['id', 'title', 'city']);

        return view('tenant.support', compact('tickets', 'properties'));
    }

    public function storeSupport(Request $request)
    {
        $data = $request->validate([
            'category' => ['required', 'in:general,listing_report,complaint,payment_issue,safety,account'],
            'property_id' => ['nullable', 'exists:properties,id'],
            'subject' => ['required', 'string', 'max:160'],
            'description' => ['required', 'string', 'max:2000'],
        ]);

        $ticketNumber = 'TKT-' . now()->format('Ym') . '-' . str_pad((string) (SupportTicket::max('id') + 1), 4, '0', STR_PAD_LEFT);
        $ticket = SupportTicket::create([
            'ticket_number' => $ticketNumber,
            'user_id' => auth()->id(),
            'property_id' => $data['property_id'] ?? null,
            'category' => $data['category'],
            'subject' => $data['subject'],
            'description' => $data['description'],
            'priority' => in_array($data['category'], ['safety', 'payment_issue'], true) ? 'high' : 'medium',
            'status' => 'open',
        ]);

        foreach (User::whereIn('role', ['admin', 'super_admin'])->get() as $adm) {
            NotificationService::notify($adm->id, 'support', 'New Support Ticket ' . $ticketNumber, $data['subject'], '/admin/complaints');
        }

        AuditLogService::record(auth()->user(), 'support.ticket_created', 'SupportTicket', $ticket->id);

        return back()->with('success', 'Ticket ' . $ticketNumber . ' created cleanly.');
    }

    public function settings()
    {
        $user = auth()->user();
        return view('tenant.settings', compact('user'));
    }

    public function updateSettings(Request $request)
    {
        $user = auth()->user();
        $data = $request->validate([
            'phone' => ['nullable', 'string', 'max:30'],
            'emergency_contact' => ['nullable', 'string', 'max:160'],
            'school_or_workplace' => ['nullable', 'string', 'max:160'],
            'address' => ['nullable', 'string', 'max:255'],
        ]);

        $user->update([
            'phone' => $data['phone'] ?? $user->phone,
            'contact_number' => $data['phone'] ?? $user->contact_number,
            'emergency_contact' => $data['emergency_contact'] ?? $user->emergency_contact,
            'school_or_workplace' => $data['school_or_workplace'] ?? $user->school_or_workplace,
            'address' => $data['address'] ?? $user->address,
        ]);

        return back()->with('success', 'Tenant account settings saved.');
    }
}
