<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Bedspace;
use App\Models\BillingSetting;
use App\Models\Expense;
use App\Models\MaintenanceRequest;
use App\Models\OwnerVerification;
use App\Models\Payment;
use App\Models\Property;
use App\Models\RentalApplication;
use App\Models\RentalContract;
use App\Models\RentInvoice;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\TenantRecord;
use App\Models\User;
use App\Models\VerificationDocument;
use App\Services\AuditLogService;
use App\Services\BillingService;
use App\Services\NotificationService;
use App\Services\OwnerAnalyticsService;
use App\Services\RentalWorkflowService;
use App\Services\SupabaseStorageService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class OwnerManagementController extends Controller
{
    public function __construct(
        private RentalWorkflowService $workflow,
        private BillingService $billing
    ) {}

    public function rooms(Request $request)
    {
        $owner = auth()->user();
        $propertyId = $request->integer('property_id') ?: null;

        $properties = Property::where('owner_id', $owner->id)
            ->with(['rooms.bedspaces.activeTenant'])
            ->orderBy('title')
            ->get();

        $selectedProperty = $propertyId
            ? $properties->firstWhere('id', $propertyId)
            : $properties->first();

        return view('owner.rooms.index', compact('properties', 'selectedProperty'));
    }

    public function storeRoom(Request $request, $propertyId)
    {
        $property = Property::where('owner_id', auth()->id())->findOrFail($propertyId);

        $data = $request->validate([
            'room_number' => ['required', 'string', 'max:50'],
            'room_type' => ['required', 'in:private_room,shared_room,dormitory,bedspace_room'],
            'capacity' => ['required', 'integer', 'min:1', 'max:20'],
            'monthly_rate' => ['required', 'numeric', 'min:300'],
            'deposit_amount' => ['nullable', 'numeric', 'min:0'],
            'advance_amount' => ['nullable', 'numeric', 'min:0'],
            'floor_label' => ['nullable', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:1000'],
            'auto_create_beds' => ['nullable', 'boolean'],
        ]);

        $room = Room::create([
            'property_id' => $property->id,
            'room_number' => $data['room_number'],
            'room_type' => $data['room_type'],
            'capacity' => (int) $data['capacity'],
            'monthly_rate' => (float) $data['monthly_rate'],
            'deposit_amount' => (float) ($data['deposit_amount'] ?? $data['monthly_rate']),
            'advance_amount' => (float) ($data['advance_amount'] ?? $data['monthly_rate']),
            'status' => 'available',
            'floor_label' => $data['floor_label'] ?? null,
            'description' => $data['description'] ?? null,
        ]);

        if ($request->boolean('auto_create_beds', true)) {
            $letters = range('A', 'Z');
            for ($i = 0; $i < $room->capacity; $i++) {
                $suffix = $letters[$i] ?? (string) ($i + 1);
                Bedspace::create([
                    'room_id' => $room->id,
                    'property_id' => $property->id,
                    'bed_code' => $room->room_type === 'private_room'
                        ? $room->room_number . '-Unit'
                        : 'Bed ' . $suffix,
                    'monthly_rate' => $room->monthly_rate,
                    'status' => 'available',
                ]);
            }
        }

        $property->syncAvailabilityFromBedspaces();
        AuditLogService::record(auth()->user(), 'room.created', 'Room', $room->id, ['property_id' => $property->id]);

        return back()->with('success', $room->room_number . ' created with ' . $room->bedspaces()->count() . ' bedspace slot(s).');
    }

    public function updateRoom(Request $request, $roomId)
    {
        $room = Room::whereHas('property', fn ($q) => $q->where('owner_id', auth()->id()))->findOrFail($roomId);

        $data = $request->validate([
            'room_number' => ['required', 'string', 'max:50'],
            'room_type' => ['required', 'in:private_room,shared_room,dormitory,bedspace_room'],
            'capacity' => ['required', 'integer', 'min:1', 'max:20'],
            'monthly_rate' => ['required', 'numeric', 'min:300'],
            'status' => ['required', 'in:available,occupied,reserved,maintenance'],
            'floor_label' => ['nullable', 'string', 'max:60'],
        ]);

        $existingBedsCount = $room->bedspaces()->count();
        if ($data['capacity'] < $existingBedsCount) {
            return back()->withErrors([
                'capacity' => 'Capacity cannot be lower than existing bedspaces (' . $existingBedsCount . '). Remove unoccupied bedspaces first.',
            ])->withInput();
        }

        $prevStatus = $room->status;
        $room->update($data);

        if ($data['status'] === 'maintenance') {
            $room->bedspaces()
                ->where('status', 'available')
                ->whereNull('active_tenant_id')
                ->update(['status' => 'maintenance']);
        } elseif ($prevStatus === 'maintenance' && $data['status'] === 'available') {
            $room->bedspaces()
                ->where('status', 'maintenance')
                ->whereNull('active_tenant_id')
                ->update(['status' => 'available']);
            $room->recalculateStatus();
        } else {
            $room->recalculateStatus();
        }

        $room->property->syncAvailabilityFromBedspaces();
        AuditLogService::record(auth()->user(), 'room.updated', 'Room', $room->id);

        return back()->with('success', $room->room_number . ' updated.');
    }

    public function destroyRoom($roomId)
    {
        $room = Room::whereHas('property', fn ($q) => $q->where('owner_id', auth()->id()))->findOrFail($roomId);
        if ($room->bedspaces()->where(fn ($q) => $q->where('status', 'occupied')->orWhereNotNull('active_tenant_id'))->exists()) {
            return back()->withErrors(['room' => 'Cannot remove a room with active occupied tenants. Complete move-out first.']);
        }

        $property = $room->property;
        $room->delete();
        if ($property->bedspaces()->exists()) {
            $property->syncAvailabilityFromBedspaces();
        } else {
            $property->update(['available_rooms' => 0, 'status' => 'full']);
            \Illuminate\Support\Facades\Cache::forget('qs_home_public_v2');
            \Illuminate\Support\Facades\Cache::forget('qs_about_stats_v1');
        }

        return back()->with('success', 'Room deleted.');
    }

    public function storeBedspace(Request $request, $roomId)
    {
        $room = Room::whereHas('property', fn ($q) => $q->where('owner_id', auth()->id()))->findOrFail($roomId);

        if ($room->bedspaces()->count() >= $room->capacity) {
            return back()->withErrors(['bed_code' => 'Room already reached configured capacity (' . $room->capacity . ' bedspaces). Increase room capacity first.']);
        }

        $data = $request->validate([
            'bed_code' => ['required', 'string', 'max:50'],
            'monthly_rate' => ['required', 'numeric', 'min:300'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $bed = Bedspace::create([
            'room_id' => $room->id,
            'property_id' => $room->property_id,
            'bed_code' => $data['bed_code'],
            'monthly_rate' => (float) $data['monthly_rate'],
            'status' => 'available',
            'notes' => $data['notes'] ?? null,
        ]);

        $room->recalculateStatus();
        $room->property->syncAvailabilityFromBedspaces();

        return back()->with('success', 'Bedspace ' . $bed->bed_code . ' added.');
    }

    public function updateBedspaceStatus(Request $request, $bedspaceId)
    {
        $bed = Bedspace::whereHas('property', fn ($q) => $q->where('owner_id', auth()->id()))->findOrFail($bedspaceId);

        $data = $request->validate([
            'status' => ['required', 'in:available,reserved,maintenance'],
            'monthly_rate' => ['nullable', 'numeric', 'min:300'],
        ]);

        if ($bed->active_tenant_id !== null) {
            return back()->withErrors(['bedspace' => 'Bedspace is currently assigned to a tenant. Use Move-Out workflow to release it.']);
        }

        $bed->update([
            'status' => $data['status'],
            'monthly_rate' => $data['monthly_rate'] ?? $bed->monthly_rate,
        ]);

        $bed->room->recalculateStatus();
        $bed->property->syncAvailabilityFromBedspaces();

        return back()->with('success', $bed->bed_code . ' updated to ' . $data['status'] . '.');
    }

    public function destroyBedspace($bedspaceId)
    {
        $bed = Bedspace::whereHas('property', fn ($q) => $q->where('owner_id', auth()->id()))->findOrFail($bedspaceId);
        if ($bed->status === 'occupied' || $bed->active_tenant_id !== null) {
            return back()->withErrors(['bedspace' => 'Cannot delete an occupied bedspace.']);
        }

        $room = $bed->room;
        $property = $bed->property;
        $bed->delete();
        $room->recalculateStatus();
        $property->syncAvailabilityFromBedspaces();

        return back()->with('success', 'Bedspace removed.');
    }

    public function applications(Request $request)
    {
        $owner = auth()->user();
        $status = $request->string('status', 'all')->toString();

        $applications = RentalApplication::whereHas('property', fn ($q) => $q->where('owner_id', $owner->id))
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->with(['tenant', 'property', 'room', 'bedspace', 'reservation'])
            ->latest()
            ->get();

        return view('owner.applications.index', compact('applications', 'status'));
    }

    public function reviewApplication(Request $request, $id)
    {
        $application = RentalApplication::whereHas('property', fn ($q) => $q->where('owner_id', auth()->id()))
            ->findOrFail($id);

        $data = $request->validate([
            'decision' => ['required', 'in:approved,rejected'],
            'decision_reason' => ['nullable', 'string', 'max:500'],
        ]);

        $this->workflow->reviewApplication(
            $application,
            auth()->user(),
            $data['decision'],
            $data['decision_reason'] ?? null,
            true
        );

        return back()->with('success', 'Application ' . $application->application_number . ' marked ' . $data['decision'] . '.');
    }

    public function reservations()
    {
        $reservations = Reservation::whereHas('property', fn ($q) => $q->where('owner_id', auth()->id()))
            ->with(['tenant', 'property', 'room', 'bedspace', 'application'])
            ->latest()
            ->get();

        return view('owner.reservations.index', compact('reservations'));
    }

    public function confirmReservation($id)
    {
        $reservation = Reservation::whereHas('property', fn ($q) => $q->where('owner_id', auth()->id()))->findOrFail($id);
        $this->workflow->confirmReservation($reservation, auth()->user());

        return back()->with('success', 'Reservation ' . $reservation->reservation_code . ' confirmed.');
    }

    public function cancelReservation(Request $request, $id)
    {
        $reservation = Reservation::whereHas('property', fn ($q) => $q->where('owner_id', auth()->id()))->findOrFail($id);
        $data = $request->validate(['cancellation_reason' => ['nullable', 'string', 'max:500']]);
        $this->workflow->cancelReservation($reservation, auth()->user(), $data['cancellation_reason'] ?? null);

        return back()->with('success', 'Reservation cancelled.');
    }

    public function tenants(Request $request)
    {
        $owner = auth()->user();
        $search = $request->string('q')->trim()->toString();

        $contracts = RentalContract::where('owner_id', $owner->id)
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->whereHas('tenant', fn ($t) => $t->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"))
                        ->orWhereHas('room', fn ($r) => $r->where('room_number', 'like', "%{$search}%"));
                });
            })
            ->with(['tenant', 'property', 'room', 'bedspace', 'invoices', 'tenantRecord'])
            ->latest()
            ->get();

        $records = TenantRecord::where('owner_id', $owner->id)
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('tenant_code', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"))
                        ->orWhereHas('room', fn ($r) => $r->where('room_number', 'like', "%{$search}%"));
                });
            })
            ->with(['user', 'property', 'room', 'bedspace'])
            ->latest()
            ->get();

        $properties = Property::where('owner_id', $owner->id)
            ->with(['rooms.bedspaces' => fn ($q) => $q->whereIn('status', ['available', 'reserved'])])
            ->get();

        $candidateTenants = User::whereIn('role', ['renter', 'tenant'])->orderBy('name')->get(['id', 'name', 'email', 'phone']);
        $approvedApps = RentalApplication::whereHas('property', fn ($q) => $q->where('owner_id', $owner->id))
            ->where('status', 'approved')
            ->with(['tenant', 'property', 'room', 'bedspace'])
            ->get();

        return view('owner.tenants.index', compact('records', 'contracts', 'properties', 'candidateTenants', 'approvedApps', 'search'));
    }

    public function assignTenant(Request $request)
    {
        $owner = auth()->user();
        $data = $request->validate([
            'property_id' => ['required', 'exists:properties,id'],
            'room_id' => ['required', 'exists:rooms,id'],
            'bedspace_id' => ['nullable', 'exists:bedspaces,id'],
            'tenant_user_id' => ['required', 'exists:users,id'],
            'application_id' => ['nullable', 'exists:rental_applications,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'monthly_rent' => ['required', 'numeric', 'min:300'],
            'security_deposit' => ['nullable', 'numeric', 'min:0'],
            'advance_payment' => ['nullable', 'numeric', 'min:0'],
            'due_day' => ['nullable', 'integer', 'min:1', 'max:28'],
        ]);

        $property = Property::where('owner_id', $owner->id)->findOrFail($data['property_id']);
        $room = Room::where('property_id', $property->id)->findOrFail($data['room_id']);
        $bedspace = !empty($data['bedspace_id'])
            ? Bedspace::where('property_id', $property->id)->where('room_id', $room->id)->findOrFail($data['bedspace_id'])
            : null;
        $tenantUser = User::findOrFail($data['tenant_user_id']);

        $contract = $this->workflow->assignTenantAndActivateContract($property, $room, $bedspace, $tenantUser, $owner, $data);

        return back()->with('success', 'Tenant assigned cleanly. Contract ' . $contract->contract_number . ' is active.');
    }

    public function moveOutContract(Request $request, $contractId)
    {
        $contract = RentalContract::where('owner_id', auth()->id())->findOrFail($contractId);
        $data = $request->validate(['notes' => ['nullable', 'string', 'max:500']]);
        $this->workflow->processMoveOut($contract, auth()->user(), $data['notes'] ?? null);

        return back()->with('success', 'Move-out completed for ' . $contract->contract_number . '. Bedspace availability restored.');
    }

    public function contracts(Request $request)
    {
        $statusFilter = $request->string('status', 'all')->toString();
        $contracts = RentalContract::where('owner_id', auth()->id())
            ->when($statusFilter !== 'all', fn ($q) => $q->where('status', $statusFilter))
            ->with(['tenant', 'property', 'room', 'bedspace', 'depositLedgers'])
            ->latest()
            ->get();

        return view('owner.contracts.index', compact('contracts', 'statusFilter'));
    }

    public function rentCollection(Request $request)
    {
        $owner = auth()->user();
        $manilaNow = Carbon::now('Asia/Manila');
        $month = $request->integer('month') ?: (int) $manilaNow->format('n');
        $year = $request->integer('year') ?: (int) $manilaNow->format('Y');
        $propertyId = $request->integer('property_id') ?: null;
        $statusFilter = $request->string('status', 'all')->toString();
        $search = $request->string('q')->trim()->toString();

        // Sync overdue status across unpaid & partially_paid non-carried invoices
        $openCheck = RentInvoice::where('owner_id', $owner->id)
            ->whereNull('carried_into_invoice_id')
            ->whereIn('status', ['unpaid', 'partially_paid'])
            ->get();
        foreach ($openCheck as $chk) {
            $grace = (int) BillingSetting::resolveForOwner($owner->id, $chk->property_id)->grace_period_days;
            if ($chk->overdueDays($grace) > 0) {
                $chk->update(['status' => 'overdue']);
            }
        }

        $invoices = RentInvoice::where('owner_id', $owner->id)
            ->when($propertyId, fn ($q) => $q->where('property_id', $propertyId))
            ->when($request->filled('month'), fn ($q) => $q->where('billing_month', $month))
            ->when($request->filled('year'), fn ($q) => $q->where('billing_year', $year))
            ->when($statusFilter !== 'all', fn ($q) => $q->where('status', $statusFilter))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('invoice_number', 'like', "%{$search}%")
                        ->orWhereHas('tenant', fn ($t) => $t->where('name', 'like', "%{$search}%"));
                });
            })
            ->with(['tenant', 'tenantRecord', 'property', 'room', 'bedspace', 'payments', 'items'])
            ->orderByDesc('due_date')
            ->get();

        $pendingPayments = Payment::where('owner_id', $owner->id)
            ->where('status', 'pending')
            ->with(['tenant', 'invoice', 'property'])
            ->latest()
            ->get();

        $properties = Property::where('owner_id', $owner->id)->orderBy('title')->get(['id', 'title']);
        $activeContracts = RentalContract::where('owner_id', $owner->id)
            ->whereIn('status', ['active', 'pending_renewal'])
            ->with(['tenant', 'property', 'room', 'bedspace'])
            ->get();

        $collectedTotal = Payment::where('owner_id', $owner->id)->where('status', 'verified')->sum('amount');
        $outstandingTotal = $invoices->whereNull('carried_into_invoice_id')
            ->whereIn('status', ['unpaid', 'partially_paid', 'pending', 'overdue'])
            ->sum(fn (RentInvoice $i) => $i->remainingBalance());
        $overdueTotal = $invoices->whereNull('carried_into_invoice_id')
            ->where('status', 'overdue')
            ->sum(fn (RentInvoice $i) => $i->remainingBalance());

        return view('owner.billing.index', compact(
            'invoices',
            'pendingPayments',
            'properties',
            'activeContracts',
            'month',
            'year',
            'propertyId',
            'statusFilter',
            'search',
            'collectedTotal',
            'outstandingTotal',
            'overdueTotal'
        ));
    }

    public function generateMonthlyInvoices(Request $request)
    {
        $data = $request->validate([
            'month' => ['required', 'integer', 'min:1', 'max:12'],
            'year' => ['required', 'integer', 'min:2024', 'max:2035'],
            'property_id' => ['nullable', 'exists:properties,id'],
        ]);

        $count = $this->billing->generateMonthlyInvoicesForOwner(
            auth()->user(),
            (int) $data['month'],
            (int) $data['year'],
            $data['property_id'] ?? null
        );

        return back()->with('success', "Generated {$count} new monthly rent invoice(s) from active contracts.");
    }

    public function storeInvoice(Request $request)
    {
        $data = $request->validate([
            'contract_id' => ['required', 'exists:rental_contracts,id'],
            'billing_period' => ['required', 'string', 'max:80'],
            'due_date' => ['required', 'date'],
            'previous_balance' => ['nullable', 'numeric', 'min:0'],
            'rent_amount' => ['required', 'numeric', 'min:0'],
            'electricity_charge' => ['nullable', 'numeric', 'min:0'],
            'water_charge' => ['nullable', 'numeric', 'min:0'],
            'wifi_charge' => ['nullable', 'numeric', 'min:0'],
            'maintenance_charge' => ['nullable', 'numeric', 'min:0'],
            'utilities_amount' => ['nullable', 'numeric', 'min:0'],
            'other_charges' => ['nullable', 'numeric', 'min:0'],
            'discount_amount' => ['nullable', 'numeric', 'min:0'],
            'credits_amount' => ['nullable', 'numeric', 'min:0'],
            'late_fee' => ['nullable', 'numeric', 'min:0'],
            'as_draft' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $contract = RentalContract::where('owner_id', auth()->id())->findOrFail($data['contract_id']);
        $invoice = $this->billing->createCustomInvoice($contract, auth()->user(), $data);

        return back()->with('success', 'Invoice ' . $invoice->invoice_number . ' issued.');
    }

    public function recordManualPayment(Request $request, $invoiceId, SupabaseStorageService $storage)
    {
        $invoice = RentInvoice::where('owner_id', auth()->id())->findOrFail($invoiceId);

        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
            'method' => ['required', 'in:cash,gcash,maya,bank_transfer,card'],
            'payment_type' => ['nullable', 'in:monthly_rent,deposit,advance,reservation,utilities'],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'paid_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:500'],
            'proof' => ['nullable', 'image', 'max:4096'],
        ]);

        if ($request->hasFile('proof')) {
            $data['proof_url'] = $storage->upload($request->file('proof'), 'payment-proofs');
        }

        $payment = $this->billing->recordManualPayment($invoice, auth()->user(), $data);

        return back()->with('success', 'Manual payment recorded (' . $payment->receipt_number . ').');
    }

    public function verifyPayment(Request $request, $paymentId)
    {
        $payment = Payment::where('owner_id', auth()->id())->findOrFail($paymentId);
        $approve = $request->input('action', 'approve') === 'approve';
        $this->billing->verifyPayment($payment, auth()->user(), $approve, $request->input('notes'));

        return back()->with('success', $approve ? 'Payment verified and reconciled.' : 'Payment rejected.');
    }

    public function sendInvoiceReminder($invoiceId)
    {
        $invoice = RentInvoice::where('owner_id', auth()->id())->with(['tenant', 'property'])->findOrFail($invoiceId);
        $invoice->update(['reminded_at' => now(), 'reminder_sent_at' => now()]);

        if ($invoice->tenant) {
            $setting = BillingSetting::resolveForOwner(auth()->id(), $invoice->property_id);
            $res = NotificationService::dispatchBillingNotice(
                recipient: $invoice->tenant,
                type: 'invoice',
                title: 'Rent Payment Reminder: ' . $invoice->invoice_number,
                body: 'Friendly reminder: Remaining balance of P' . number_format($invoice->remainingBalance(), 2) . ' for ' . $invoice->billing_period . ' was due ' . ($invoice->due_date?->format('M j, Y') ?? 'soon') . '.',
                actionUrl: '/tenant/payments',
                summaryRows: [
                    'Tenant' => $invoice->tenant->name,
                    'Invoice Number' => $invoice->invoice_number,
                    'Total Amount Due' => 'P' . number_format((float) $invoice->total_amount, 2),
                    'Remaining Balance' => 'P' . number_format($invoice->remainingBalance(), 2),
                    'Due Date' => ($invoice->due_date?->format('M d, Y') ?? 'N/A') . ' (PHT)',
                ],
                paymentInstructions: $setting->payment_instructions,
                sendInApp: (bool) $setting->send_in_app_reminders,
                sendEmail: (bool) $setting->send_email_reminders
            );

            return back()->with('success', 'Payment reminder recorded' . ($res['email_sent'] ? ' and delivered via email.' : ' cleanly.'));
        }

        return back()->with('success', 'Payment reminder notification sent to tenant.');
    }

    public function expenses(Request $request)
    {
        $owner = auth()->user();
        $properties = Property::where('owner_id', $owner->id)->orderBy('title')->get(['id', 'title']);
        $propertyId = $request->integer('property_id') ?: null;
        $categoryFilter = $request->string('category', 'all')->toString();
        $dateFrom = $request->input('date_from');
        $dateTo = $request->input('date_to');

        $expenses = Expense::where('owner_id', $owner->id)
            ->when($propertyId, fn ($q) => $q->where('property_id', $propertyId))
            ->when($categoryFilter !== 'all', fn ($q) => $q->where('category', $categoryFilter))
            ->when($dateFrom, fn ($q) => $q->whereDate('expense_date', '>=', $dateFrom))
            ->when($dateTo, fn ($q) => $q->whereDate('expense_date', '<=', $dateTo))
            ->with(['property', 'maintenanceRequest'])
            ->latest('expense_date')
            ->get();

        $manilaNow = Carbon::now('Asia/Manila');
        $allOwnerExpenses = Expense::where('owner_id', $owner->id)
            ->when($propertyId, fn ($q) => $q->where('property_id', $propertyId))
            ->get();

        $dailyTotal = (float) $allOwnerExpenses->filter(fn ($e) => $e->expense_date?->isSameDay($manilaNow))->sum('amount');
        $monthlyTotal = (float) $allOwnerExpenses->filter(fn ($e) => $e->expense_date && $e->expense_date->month === $manilaNow->month && $e->expense_date->year === $manilaNow->year)->sum('amount');
        $annualTotal = (float) $allOwnerExpenses->filter(fn ($e) => $e->expense_date && $e->expense_date->year === $manilaNow->year)->sum('amount');
        $confirmedIncomeMonth = (float) Payment::where('owner_id', $owner->id)
            ->when($propertyId, fn ($q) => $q->where('property_id', $propertyId))
            ->where('status', 'verified')
            ->whereMonth('paid_at', $manilaNow->month)
            ->whereYear('paid_at', $manilaNow->year)
            ->sum('amount');

        $categorySummary = $expenses->groupBy('category')
            ->map(fn ($group, $cat) => ['label' => ucfirst((string) $cat), 'value' => round((float) $group->sum('amount'), 2)])
            ->sortByDesc('value')
            ->values()
            ->all();

        return view('owner.expenses.index', compact(
            'expenses',
            'properties',
            'propertyId',
            'categoryFilter',
            'dateFrom',
            'dateTo',
            'dailyTotal',
            'monthlyTotal',
            'annualTotal',
            'confirmedIncomeMonth',
            'categorySummary'
        ));
    }

    public function storeExpense(Request $request, SupabaseStorageService $storage)
    {
        $owner = auth()->user();
        $data = $request->validate([
            'property_id' => ['required', 'exists:properties,id'],
            'category' => ['required', 'in:utilities,electricity,water,internet,repairs,maintenance,cleaning,supplies,improvements,tax,other'],
            'title' => ['required', 'string', 'max:160'],
            'amount' => ['required', 'numeric', 'min:1'],
            'expense_date' => ['required', 'date'],
            'payment_method' => ['nullable', 'in:cash,gcash,maya,bank_transfer,card'],
            'vendor_name' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'receipt' => ['nullable', 'image', 'max:4096'],
        ]);

        Property::where('owner_id', $owner->id)->findOrFail($data['property_id']);
        $receiptUrl = $request->hasFile('receipt')
            ? $storage->upload($request->file('receipt'), 'expense-receipts')
            : null;

        $expNumber = 'EXP-' . date('Ym') . '-' . str_pad((string) (Expense::max('id') + 1), 4, '0', STR_PAD_LEFT);

        $expense = Expense::create([
            'expense_number' => $expNumber,
            'property_id' => $data['property_id'],
            'owner_id' => $owner->id,
            'category' => $data['category'],
            'title' => $data['title'],
            'amount' => (float) $data['amount'],
            'expense_date' => $data['expense_date'],
            'payment_method' => $data['payment_method'] ?? 'cash',
            'vendor_name' => $data['vendor_name'] ?? null,
            'description' => $data['description'] ?? null,
            'notes' => $data['notes'] ?? null,
            'receipt_url' => $receiptUrl,
        ]);

        AuditLogService::record($owner, 'expense.recorded', 'Expense', $expense->id, [
            'amount' => $expense->amount,
            'category' => $expense->category,
        ]);

        return back()->with('success', 'Property expense recorded (' . $expNumber . ').');
    }

    public function destroyExpense($id)
    {
        $expense = Expense::where('owner_id', auth()->id())->findOrFail($id);
        $expense->delete();

        return back()->with('success', 'Expense deleted.');
    }

    public function maintenance(Request $request)
    {
        $statusFilter = $request->string('status', 'all')->toString();
        $requests = MaintenanceRequest::where('owner_id', auth()->id())
            ->when($statusFilter !== 'all', fn ($q) => $q->where('status', $statusFilter))
            ->with(['property', 'room', 'bedspace', 'tenant', 'expense'])
            ->latest()
            ->get();

        return view('owner.maintenance.index', compact('requests', 'statusFilter'));
    }

    public function updateMaintenance(Request $request, $id)
    {
        $owner = auth()->user();
        $item = MaintenanceRequest::where('owner_id', $owner->id)->findOrFail($id);
        $data = $request->validate([
            'status' => ['required', 'in:pending,open,approved,in_progress,completed,resolved,rejected,closed'],
            'cost' => ['nullable', 'numeric', 'min:0'],
            'resolution_notes' => ['nullable', 'string', 'max:1000'],
            'record_as_expense' => ['nullable', 'boolean'],
        ]);

        $updates = [
            'status' => $data['status'],
            'cost' => $data['cost'] ?? $item->cost,
            'resolution_notes' => $data['resolution_notes'] ?? $item->resolution_notes,
        ];

        if ($data['status'] === 'approved' && !$item->approved_at) {
            $updates['approved_at'] = now();
        }
        if ($data['status'] === 'in_progress' && !$item->started_at) {
            $updates['started_at'] = now();
        }
        if (in_array($data['status'], ['resolved', 'completed', 'closed'], true)) {
            $updates['resolved_at'] = now();
        } else {
            $updates['resolved_at'] = null;
        }

        if ($request->boolean('record_as_expense') && ((float) ($updates['cost'] ?? 0)) > 0 && !$item->expense_id) {
            $expNumber = 'EXP-' . date('Ym') . '-' . str_pad((string) (Expense::max('id') + 1), 4, '0', STR_PAD_LEFT);
            $expense = Expense::create([
                'expense_number' => $expNumber,
                'property_id' => $item->property_id,
                'owner_id' => $owner->id,
                'category' => 'repairs',
                'title' => 'Maintenance Repair: ' . $item->title,
                'amount' => (float) $updates['cost'],
                'expense_date' => now()->toDateString(),
                'payment_method' => 'cash',
                'maintenance_request_id' => $item->id,
                'description' => $updates['resolution_notes'] ?? $item->description,
            ]);
            $updates['expense_id'] = $expense->id;
        }

        $item->update($updates);

        if ($item->tenant_user_id) {
            NotificationService::notify(
                $item->tenant_user_id,
                'system',
                'Maintenance Update: ' . $item->title,
                'Status updated to ' . ucfirst(str_replace('_', ' ', $data['status'])) . '.',
                '/tenant/maintenance'
            );
        }

        AuditLogService::record($owner, 'maintenance.updated', 'MaintenanceRequest', $item->id, ['status' => $data['status']]);

        return back()->with('success', 'Maintenance request updated.');
    }

    public function reports(Request $request, OwnerAnalyticsService $analytics)
    {
        $owner = auth()->user();
        $properties = Property::where('owner_id', $owner->id)->with(['rooms', 'bedspaces'])->get();

        $totalBeds = $properties->sum(fn (Property $p) => $p->bedspaces->count());
        $occupiedBeds = $properties->sum(fn (Property $p) => $p->bedspaces->where('status', 'occupied')->count());
        $reservedBeds = $properties->sum(fn (Property $p) => $p->bedspaces->where('status', 'reserved')->count());
        $availableBeds = $properties->sum(fn (Property $p) => $p->bedspaces->where('status', 'available')->count());

        $report = $analytics->buildFinancialReport($owner, $request->all());
        $totalCollected = $report['summary']['confirmedCollected'];
        $totalExpenses = $report['summary']['totalExpenses'];
        $outstandingRent = $report['summary']['outstandingReceivables'];
        $recentPayments = $report['payments']->take(10);
        $tenants = TenantRecord::where('owner_id', $owner->id)->with('user')->get();

        return view('owner.reports.index', compact(
            'properties',
            'tenants',
            'totalBeds',
            'occupiedBeds',
            'reservedBeds',
            'availableBeds',
            'totalCollected',
            'totalExpenses',
            'outstandingRent',
            'recentPayments',
            'report'
        ));
    }

    public function verification()
    {
        $owner = auth()->user();
        $verification = OwnerVerification::where('user_id', $owner->id)->with('documents')->latest()->first();

        return view('owner.verification', compact('owner', 'verification'));
    }

    public function submitVerification(Request $request, SupabaseStorageService $storage)
    {
        $owner = auth()->user();
        $data = $request->validate([
            'business_name' => ['required', 'string', 'max:160'],
            'business_address' => ['required', 'string', 'max:255'],
            'government_id_type' => ['required', 'string', 'max:80'],
            'government_id_number' => ['required', 'string', 'max:80'],
            'document' => ['nullable', 'image', 'max:4096'],
        ]);

        $verification = OwnerVerification::updateOrCreate(
            ['user_id' => $owner->id],
            [
                'business_name' => $data['business_name'],
                'business_address' => $data['business_address'],
                'government_id_type' => $data['government_id_type'],
                'government_id_number' => $data['government_id_number'],
                'status' => 'under_review',
            ]
        );

        if ($request->hasFile('document')) {
            $path = $storage->upload($request->file('document'), 'valid-ids');
            VerificationDocument::create([
                'owner_verification_id' => $verification->id,
                'user_id' => $owner->id,
                'document_type' => 'government_id',
                'file_path' => $path,
                'original_name' => $request->file('document')->getClientOriginalName(),
                'status' => 'pending',
            ]);
            $owner->update(['valid_id' => $path]);
        }

        foreach (User::whereIn('role', ['admin', 'super_admin'])->get() as $adm) {
            NotificationService::notify(
                $adm->id,
                'verification',
                'Owner Verification Submitted',
                $owner->name . ' (' . $data['business_name'] . ') submitted verification documents.',
                '/admin/users?role=pending_owners'
            );
        }

        AuditLogService::record($owner, 'owner.verification_submitted', 'OwnerVerification', $verification->id);

        return back()->with('success', 'Verification submission queued for admin inspection.');
    }

    public function settings(Request $request)
    {
        $owner = auth()->user();
        $properties = Property::where('owner_id', $owner->id)->orderBy('title')->get(['id', 'title']);
        $selectedPropertyId = $request->integer('property_id') ?: null;
        $billingSetting = BillingSetting::resolveForOwner($owner->id, $selectedPropertyId);

        return view('owner.settings', compact('owner', 'properties', 'selectedPropertyId', 'billingSetting'));
    }
}
