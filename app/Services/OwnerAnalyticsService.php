<?php

namespace App\Services;

use App\Models\AppNotification;
use App\Models\Bedspace;
use App\Models\BillingSetting;
use App\Models\DepositLedger;
use App\Models\Expense;
use App\Models\InvoiceItem;
use App\Models\MaintenanceRequest;
use App\Models\Payment;
use App\Models\PaymentAdjustment;
use App\Models\Property;
use App\Models\RentalContract;
use App\Models\RentInvoice;
use App\Models\Room;
use App\Models\TenantRecord;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class OwnerAnalyticsService
{
    public const TZ = 'Asia/Manila';

    public function buildDashboardMetrics(User $owner, array $filters = []): array
    {
        $nowManila = Carbon::now(self::TZ);
        $propertyId = !empty($filters['property_id']) ? (int) $filters['property_id'] : null;
        $month = !empty($filters['month']) ? (int) $filters['month'] : (int) $nowManila->format('n');
        $year = !empty($filters['year']) ? (int) $filters['year'] : (int) $nowManila->format('Y');
        $paymentStatus = (string) ($filters['payment_status'] ?? 'all');

        $properties = Property::where('owner_id', $owner->id)
            ->with(['rooms', 'bedspaces', 'feedbacks'])
            ->latest()
            ->get();

        $selectedPeriodStart = Carbon::createFromDate($year, $month, 1, self::TZ)->startOfMonth();
        $selectedPeriodEnd = $selectedPeriodStart->copy()->endOfMonth();

        // Inventory metrics (already eager-loaded on $properties)
        $scopedProperties = $propertyId
            ? $properties->where('id', $propertyId)
            : $properties;

        $totalRooms = $scopedProperties->sum(fn (Property $p) => $p->rooms->count());
        $beds = $scopedProperties->flatMap->bedspaces;
        $totalBeds = $beds->count();
        $occupiedBeds = $beds->where('status', 'occupied')->count();
        $reservedBeds = $beds->where('status', 'reserved')->count();
        $availableBeds = $beds->where('status', 'available')->whereNull('active_tenant_id')->count();
        $maintenanceBeds = $beds->where('status', 'maintenance')->count();
        $occupancyRate = $totalBeds > 0 ? round(($occupiedBeds / $totalBeds) * 100, 1) : 0.0;

        $activeTenantsCount = TenantRecord::where('owner_id', $owner->id)
            ->when($propertyId, fn ($q) => $q->where('property_id', $propertyId))
            ->whereIn('status', ['active', 'overdue', 'notice_given'])
            ->count();

        // Contract expected recurring rent
        $expectedContractRent = (float) RentalContract::where('owner_id', $owner->id)
            ->when($propertyId, fn ($q) => $q->where('property_id', $propertyId))
            ->whereIn('status', ['active', 'pending_renewal'])
            ->sum('monthly_rent');

        // Batch all owner invoices once (selected period, open balances, 6-month billing trend, and per-property outstanding)
        $allOwnerInvoices = RentInvoice::where('owner_id', $owner->id)
            ->with(['tenant', 'property', 'room', 'bedspace', 'payments'])
            ->orderBy('due_date')
            ->get();

        $scopedInvoices = $propertyId
            ? $allOwnerInvoices->where('property_id', $propertyId)
            : $allOwnerInvoices;

        $periodInvoices = $scopedInvoices
            ->where('billing_month', $month)
            ->where('billing_year', $year)
            ->where('status', '!=', 'cancelled');

        $expectedBilled = $periodInvoices->isNotEmpty()
            ? (float) $periodInvoices->sum(fn ($i) => max(0, (float) $i->total_amount - (float) $i->previous_balance))
            : $expectedContractRent;

        // Batch confirmed collected payments across 6-month trend + pending verification once (never count pending)
        $trendStart = $selectedPeriodStart->copy()->subMonths(5)->startOfMonth();
        $selectedUtcStartTs = $selectedPeriodStart->copy()->utc()->timestamp;
        $selectedUtcEndTs = $selectedPeriodEnd->copy()->utc()->timestamp;

        $ownerPayments = Payment::where('owner_id', $owner->id)
            ->when($propertyId, fn ($q) => $q->where('property_id', $propertyId))
            ->where(function ($q) use ($trendStart, $selectedPeriodEnd) {
                $q->where('status', 'pending')
                    ->orWhere(function ($q2) use ($trendStart, $selectedPeriodEnd) {
                        $q2->where('status', 'verified')
                            ->whereBetween('paid_at', [$trendStart->copy()->utc(), $selectedPeriodEnd->copy()->utc()]);
                    });
            })
            ->get(['id', 'property_id', 'amount', 'status', 'paid_at']);

        $verifiedPayments = $ownerPayments->where('status', 'verified')->filter(fn ($p) => $p->paid_at !== null);
        $collectedPayments = (float) $verifiedPayments
            ->filter(function ($p) use ($selectedUtcStartTs, $selectedUtcEndTs) {
                $ts = $p->paid_at instanceof \DateTimeInterface
                    ? $p->paid_at->getTimestamp()
                    : Carbon::parse((string) $p->paid_at)->getTimestamp();
                return $ts >= $selectedUtcStartTs && $ts <= $selectedUtcEndTs;
            })
            ->sum('amount');

        $pendingVerificationAmount = (float) $ownerPayments->where('status', 'pending')->sum('amount');

        // Outstanding & overdue across active non-carried invoices (optionally filtered by status)
        $openInvoices = $scopedInvoices
            ->filter(fn ($inv) => $inv->carried_into_invoice_id === null && !in_array($inv->status, ['cancelled', 'refunded', 'draft'], true))
            ->when($paymentStatus !== 'all', fn ($col) => $col->where('status', $paymentStatus))
            ->values();

        $outstandingBalance = round((float) $openInvoices->where('status', '!=', 'paid')->sum->remainingBalance(), 2);
        $overdueAmount = round((float) $openInvoices->filter(fn ($inv) => $inv->isEffectivelyOverdue())->sum->remainingBalance(), 2);
        $overdueCount = $openInvoices->filter(fn ($inv) => $inv->isEffectivelyOverdue())->count();

        // Batch operating expenses across the full 6-month trend + selected month breakdown once
        $windowExpenses = Expense::where('owner_id', $owner->id)
            ->when($propertyId, fn ($q) => $q->where('property_id', $propertyId))
            ->whereBetween('expense_date', [$trendStart->toDateString(), $selectedPeriodEnd->toDateString()])
            ->get(['id', 'property_id', 'category', 'amount', 'expense_date'])
            ->map(function ($exp) {
                $exp->_date_str = $exp->expense_date instanceof \DateTimeInterface
                    ? $exp->expense_date->format('Y-m-d')
                    : substr((string) $exp->expense_date, 0, 10);
                return $exp;
            });

        $selStartStr = $selectedPeriodStart->toDateString();
        $selEndStr = $selectedPeriodEnd->toDateString();
        $selectedExpenses = $windowExpenses->filter(fn ($e) => $e->_date_str >= $selStartStr && $e->_date_str <= $selEndStr);

        $monthlyExpenses = round((float) $selectedExpenses->sum('amount'), 2);
        $netRentalIncome = round($collectedPayments - $monthlyExpenses, 2);

        // 6-month trend chart series ending on selected month/year (computed purely from batched collections)
        $trendLabels = [];
        $trendCollected = [];
        $trendExpenses = [];
        $trendExpected = [];

        for ($i = 5; $i >= 0; $i--) {
            $cursor = $selectedPeriodStart->copy()->subMonths($i);
            $cStart = $cursor->copy()->startOfMonth();
            $cEnd = $cursor->copy()->endOfMonth();
            $cStartTs = $cStart->copy()->utc()->timestamp;
            $cEndTs = $cEnd->copy()->utc()->timestamp;
            $cStartStr = $cStart->toDateString();
            $cEndStr = $cEnd->toDateString();
            $cMonth = (int) $cursor->format('n');
            $cYear = (int) $cursor->format('Y');

            $trendLabels[] = $cursor->format('M Y');

            $colSum = (float) $verifiedPayments
                ->filter(function ($p) use ($cStartTs, $cEndTs) {
                    $ts = $p->paid_at instanceof \DateTimeInterface
                        ? $p->paid_at->getTimestamp()
                        : Carbon::parse((string) $p->paid_at)->getTimestamp();
                    return $ts >= $cStartTs && $ts <= $cEndTs;
                })
                ->sum('amount');

            $expSum = (float) $windowExpenses
                ->filter(fn ($e) => $e->_date_str >= $cStartStr && $e->_date_str <= $cEndStr)
                ->sum('amount');

            $billedSum = (float) $scopedInvoices
                ->where('billing_month', $cMonth)
                ->where('billing_year', $cYear)
                ->where('status', '!=', 'cancelled')
                ->sum('total_amount');

            $trendCollected[] = round($colSum, 2);
            $trendExpenses[] = round($expSum, 2);
            $trendExpected[] = round($billedSum > 0 ? $billedSum : $expectedContractRent, 2);
        }

        // Outstanding balance by boarding house
        $openInvoicesByProperty = $allOwnerInvoices
            ->filter(fn ($inv) => $inv->carried_into_invoice_id === null && !in_array($inv->status, ['paid', 'cancelled', 'refunded', 'draft'], true))
            ->groupBy('property_id');

        $outstandingByHouse = $properties->map(function (Property $p) use ($openInvoicesByProperty) {
            $bal = (float) ($openInvoicesByProperty->get($p->id)?->sum->remainingBalance() ?? 0);
            return [
                'label' => $p->title,
                'value' => round($bal, 2),
            ];
        })->sortByDesc('value')->values()->take(6)->all();

        // Expense breakdown by category for selected month
        $expenseByCategory = $selectedExpenses
            ->groupBy(fn ($row) => (string) $row->category)
            ->map(fn (Collection $rows, string $cat) => ['label' => ucfirst($cat), 'value' => round((float) $rows->sum('amount'), 2)])
            ->sortByDesc('value')
            ->values()
            ->all();

        return [
            'properties' => $properties,
            'filters' => [
                'property_id' => $propertyId,
                'month' => $month,
                'year' => $year,
                'payment_status' => $paymentStatus,
                'period_label' => $selectedPeriodStart->format('F Y'),
            ],
            'stats' => [
                'total_houses' => $properties->count(),
                'total_rooms' => $totalRooms,
                'total_bedspaces' => $totalBeds,
                'occupied_bedspaces' => $occupiedBeds,
                'available_bedspaces' => $availableBeds,
                'reserved_bedspaces' => $reservedBeds,
                'maintenance_bedspaces' => $maintenanceBeds,
                'occupancy_rate' => $occupancyRate,
                'active_tenants' => $activeTenantsCount,
                'expected_monthly_rent' => round($expectedBilled, 2),
                'collected_payments' => round($collectedPayments, 2),
                'pending_verification' => round($pendingVerificationAmount, 2),
                'outstanding_balances' => $outstandingBalance,
                'overdue_payments' => $overdueAmount,
                'overdue_count' => $overdueCount,
                'monthly_expenses' => $monthlyExpenses,
                'net_rental_income' => $netRentalIncome,
            ],
            'charts' => [
                'trend' => [
                    'labels' => $trendLabels,
                    'collected' => $trendCollected,
                    'expenses' => $trendExpenses,
                    'expected' => $trendExpected,
                ],
                'occupancy' => [
                    ['label' => 'Occupied', 'value' => $occupiedBeds, 'color' => '#242321'],
                    ['label' => 'Available', 'value' => $availableBeds, 'color' => '#16A34A'],
                    ['label' => 'Reserved', 'value' => $reservedBeds, 'color' => '#C99642'],
                    ['label' => 'Maintenance', 'value' => $maintenanceBeds, 'color' => '#9E978E'],
                ],
                'outstanding_by_house' => $outstandingByHouse,
                'expense_categories' => $expenseByCategory,
            ],
            'open_invoices' => $openInvoices->take(10),
        ];
    }

    public function getOutstandingBalances(User $owner, array $filters = []): Collection
    {
        $propertyId = !empty($filters['property_id']) ? (int) $filters['property_id'] : null;
        $statusFilter = (string) ($filters['status'] ?? 'all');
        $sort = (string) ($filters['sort'] ?? 'highest_balance');
        $search = trim((string) ($filters['q'] ?? ''));

        $graceCache = [];

        $invoices = RentInvoice::where('owner_id', $owner->id)
            ->when($propertyId, fn ($q) => $q->where('property_id', $propertyId))
            ->whereNull('carried_into_invoice_id')
            ->whereNotIn('status', ['cancelled', 'refunded', 'draft'])
            ->with(['tenant', 'tenantRecord', 'property', 'room', 'bedspace', 'payments'])
            ->get()
            ->map(function (RentInvoice $inv) use (&$graceCache) {
                $propKey = (int) ($inv->property_id ?? 0);
                if (!isset($graceCache[$propKey])) {
                    $graceCache[$propKey] = (int) BillingSetting::resolveForOwner($inv->owner_id, $propKey)->grace_period_days;
                }
                $grace = $graceCache[$propKey];
                $remaining = $inv->remainingBalance();
                $overdueDays = $inv->overdueDays($grace);
                $pendingSum = (float) $inv->payments->where('status', 'pending')->sum('amount');

                return (object) [
                    'invoice' => $inv,
                    'tenant' => $inv->tenant,
                    'tenant_name' => $inv->tenant?->name ?? 'Tenant',
                    'tenant_record_id' => $inv->tenant_record_id,
                    'property' => $inv->property,
                    'room' => $inv->room,
                    'bedspace' => $inv->bedspace,
                    'total_amount' => (float) $inv->total_amount,
                    'paid_amount' => (float) $inv->paid_amount,
                    'remaining_balance' => $remaining,
                    'pending_verification_amount' => $pendingSum,
                    'due_date' => $inv->due_date,
                    'overdue_days' => $overdueDays,
                    'effective_status' => $inv->status,
                ];
            });

        if ($statusFilter !== 'all') {
            $invoices = $invoices->filter(function ($row) use ($statusFilter) {
                return match ($statusFilter) {
                    'unpaid' => in_array($row->effective_status, ['unpaid', 'pending'], true) && $row->paid_amount <= 0,
                    'partially_paid' => $row->effective_status === 'partially_paid' || ($row->paid_amount > 0 && $row->remaining_balance > 0),
                    'overdue' => $row->effective_status === 'overdue' || $row->overdue_days > 0,
                    'paid' => $row->effective_status === 'paid' || $row->remaining_balance <= 0,
                    default => true,
                };
            });
        } else {
            // By default exclude fully paid archived invoices when reviewing all outstanding balances? No, keep non-paid + allow Paid filter cleanly; show unpaid/partial/overdue first
            $invoices = $invoices->filter(fn ($row) => $row->remaining_balance > 0 || $row->effective_status === 'pending');
        }

        if ($search !== '') {
            $needle = mb_strtolower($search);
            $invoices = $invoices->filter(function ($row) use ($needle) {
                return str_contains(mb_strtolower($row->tenant?->name ?? ''), $needle)
                    || str_contains(mb_strtolower($row->property?->title ?? ''), $needle)
                    || str_contains(mb_strtolower($row->invoice->invoice_number), $needle);
            });
        }

        return match ($sort) {
            'oldest_unpaid' => $invoices->sortBy(fn ($r) => $r->due_date?->timestamp ?? PHP_INT_MAX)->values(),
            'nearest_due' => $invoices->sortBy(fn ($r) => abs(($r->due_date?->timestamp ?? time()) - time()))->values(),
            'tenant_name' => $invoices->sortBy(fn ($r) => mb_strtolower($r->tenant?->name ?? ''))->values(),
            default => $invoices->sortByDesc('remaining_balance')->values(),
        };
    }

    public function getTenantProfileBundle(User $owner, TenantRecord $record): array
    {
        $record->load(['user', 'property', 'room', 'bedspace']);

        $contracts = RentalContract::where('owner_id', $owner->id)
            ->where(function ($q) use ($record) {
                $q->where('tenant_record_id', $record->id)
                    ->orWhere(function ($q2) use ($record) {
                        $q2->where('tenant_user_id', $record->user_id)->where('property_id', $record->property_id);
                    });
            })
            ->with(['property', 'room', 'bedspace', 'depositLedgers'])
            ->latest()
            ->get();

        $activeContract = $contracts->firstWhere('status', 'active')
            ?? $contracts->firstWhere('status', 'pending_renewal')
            ?? $contracts->first();

        $invoices = RentInvoice::where('owner_id', $owner->id)
            ->where('tenant_user_id', $record->user_id)
            ->when($record->property_id, fn ($q) => $q->where('property_id', $record->property_id))
            ->with(['items', 'payments', 'allocations', 'adjustments'])
            ->latest('due_date')
            ->get();

        $payments = Payment::where('owner_id', $owner->id)
            ->where('tenant_user_id', $record->user_id)
            ->when($record->property_id, fn ($q) => $q->where('property_id', $record->property_id))
            ->with(['invoice', 'events', 'allocations'])
            ->latest()
            ->get();

        $adjustments = PaymentAdjustment::where('owner_id', $owner->id)
            ->where('tenant_user_id', $record->user_id)
            ->with(['invoice', 'adjuster'])
            ->latest()
            ->get();

        $depositLedgers = DepositLedger::where('owner_id', $owner->id)
            ->where('tenant_user_id', $record->user_id)
            ->when($record->property_id, fn ($q) => $q->where('property_id', $record->property_id))
            ->latest()
            ->get();

        $notifications = AppNotification::where('user_id', $record->user_id)
            ->latest()
            ->take(25)
            ->get();

        $maintenanceRequests = MaintenanceRequest::where('owner_id', $owner->id)
            ->where('tenant_user_id', $record->user_id)
            ->latest()
            ->get();

        $extraCharges = InvoiceItem::whereIn('invoice_id', $invoices->pluck('id'))
            ->whereNotIn('category', ['rent', 'previous_balance'])
            ->with('invoice')
            ->latest()
            ->get();

        $openInvoices = $invoices->whereNull('carried_into_invoice_id')->whereNotIn('status', ['cancelled', 'refunded', 'draft']);
        $totalDue = round((float) $openInvoices->sum('total_amount'), 2);
        $totalPaidConfirmed = round((float) $payments->where('status', 'verified')->sum('amount'), 2);
        $totalRemaining = round((float) $openInvoices->where('status', '!=', 'paid')->sum->remainingBalance(), 2);
        $pendingProofSum = round((float) $payments->where('status', 'pending')->sum('amount'), 2);

        return compact(
            'record',
            'contracts',
            'activeContract',
            'invoices',
            'payments',
            'adjustments',
            'depositLedgers',
            'notifications',
            'maintenanceRequests',
            'extraCharges',
            'totalDue',
            'totalPaidConfirmed',
            'totalRemaining',
            'pendingProofSum'
        );
    }

    public function buildFinancialReport(User $owner, array $filters = []): array
    {
        $nowManila = Carbon::now(self::TZ);
        $dateFrom = Carbon::parse($filters['date_from'] ?? $nowManila->copy()->startOfYear()->toDateString(), self::TZ)->startOfDay();
        $dateTo = Carbon::parse($filters['date_to'] ?? $nowManila->copy()->endOfMonth()->toDateString(), self::TZ)->endOfDay();
        $propertyId = !empty($filters['property_id']) ? (int) $filters['property_id'] : null;
        $tenantId = !empty($filters['tenant_id']) ? (int) $filters['tenant_id'] : null;
        $paymentStatus = (string) ($filters['payment_status'] ?? 'all');
        $expenseCategory = (string) ($filters['expense_category'] ?? 'all');

        $invoices = RentInvoice::where('owner_id', $owner->id)
            ->when($propertyId, fn ($q) => $q->where('property_id', $propertyId))
            ->when($tenantId, fn ($q) => $q->where('tenant_user_id', $tenantId))
            ->when($paymentStatus !== 'all', fn ($q) => $q->where('status', $paymentStatus))
            ->whereBetween('due_date', [$dateFrom->toDateString(), $dateTo->toDateString()])
            ->where('status', '!=', 'cancelled')
            ->with(['tenant', 'property', 'room', 'bedspace'])
            ->latest('due_date')
            ->get();

        $payments = Payment::where('owner_id', $owner->id)
            ->when($propertyId, fn ($q) => $q->where('property_id', $propertyId))
            ->when($tenantId, fn ($q) => $q->where('tenant_user_id', $tenantId))
            ->when($paymentStatus !== 'all' && in_array($paymentStatus, ['pending', 'verified', 'rejected', 'refunded'], true), fn ($q) => $q->where('status', $paymentStatus))
            ->whereBetween('created_at', [$dateFrom->copy()->utc(), $dateTo->copy()->utc()])
            ->with(['tenant', 'property', 'invoice'])
            ->latest()
            ->get();

        $expenses = Expense::where('owner_id', $owner->id)
            ->when($propertyId, fn ($q) => $q->where('property_id', $propertyId))
            ->when($expenseCategory !== 'all', fn ($q) => $q->where('category', $expenseCategory))
            ->whereBetween('expense_date', [$dateFrom->toDateString(), $dateTo->toDateString()])
            ->with('property')
            ->latest('expense_date')
            ->get();

        $expectedRent = round((float) $invoices->sum(fn ($i) => max(0, (float) $i->total_amount - (float) $i->previous_balance)), 2);
        $confirmedCollected = round((float) $payments->where('status', 'verified')->sum('amount'), 2);
        $pendingCollections = round((float) $payments->where('status', 'pending')->sum('amount'), 2);
        $outstandingReceivables = round((float) $invoices->whereNull('carried_into_invoice_id')->whereNotIn('status', ['paid', 'cancelled', 'refunded'])->sum->remainingBalance(), 2);
        $overdueReceivables = round((float) $invoices->whereNull('carried_into_invoice_id')->filter(fn ($i) => $i->isEffectivelyOverdue())->sum->remainingBalance(), 2);
        $totalExpenses = round((float) $expenses->sum('amount'), 2);
        $netCashIncome = round($confirmedCollected - $totalExpenses, 2);

        $monthlySummary = collect();
        $cursor = $dateFrom->copy()->startOfMonth();
        while ($cursor->lte($dateTo)) {
            $mStart = $cursor->copy()->startOfMonth();
            $mEnd = $cursor->copy()->endOfMonth();
            $mCollected = (float) $payments->where('status', 'verified')
                ->filter(fn ($p) => ($p->paid_at ?? $p->created_at)?->between($mStart, $mEnd))
                ->sum('amount');
            $mExpenses = (float) $expenses->filter(fn ($e) => $e->expense_date?->between($mStart, $mEnd))->sum('amount');
            $mBilled = (float) $invoices->filter(fn ($inv) => $inv->billing_month === (int) $cursor->format('n') && $inv->billing_year === (int) $cursor->format('Y'))
                ->sum('total_amount');

            if ($mCollected > 0 || $mExpenses > 0 || $mBilled > 0) {
                $monthlySummary->push([
                    'period' => $cursor->format('F Y'),
                    'expected' => round($mBilled, 2),
                    'collected' => round($mCollected, 2),
                    'expenses' => round($mExpenses, 2),
                    'net' => round($mCollected - $mExpenses, 2),
                ]);
            }
            $cursor->addMonth();
        }

        return [
            'filters' => [
                'date_from' => $dateFrom->toDateString(),
                'date_to' => $dateTo->toDateString(),
                'property_id' => $propertyId,
                'tenant_id' => $tenantId,
                'payment_status' => $paymentStatus,
                'expense_category' => $expenseCategory,
            ],
            'summary' => compact(
                'expectedRent',
                'confirmedCollected',
                'pendingCollections',
                'outstandingReceivables',
                'overdueReceivables',
                'totalExpenses',
                'netCashIncome'
            ),
            'monthlySummary' => $monthlySummary,
            'invoices' => $invoices,
            'payments' => $payments,
            'expenses' => $expenses,
        ];
    }

    public function buildOccupancyReport(User $owner, ?int $propertyId = null): array
    {
        $houses = Property::where('owner_id', $owner->id)
            ->when($propertyId, fn ($q) => $q->where('id', $propertyId))
            ->with(['rooms.bedspaces.activeTenant'])
            ->get();

        $totalBeds = 0;
        $occupied = 0;
        $reserved = 0;
        $available = 0;
        $maintenance = 0;

        $houseRows = $houses->map(function (Property $p) use (&$totalBeds, &$occupied, &$reserved, &$available, &$maintenance) {
            $beds = $p->bedspaces;
            $t = $beds->count();
            $o = $beds->where('status', 'occupied')->count();
            $r = $beds->where('status', 'reserved')->count();
            $a = $beds->where('status', 'available')->whereNull('active_tenant_id')->count();
            $m = $beds->where('status', 'maintenance')->count();

            $totalBeds += $t;
            $occupied += $o;
            $reserved += $r;
            $available += $a;
            $maintenance += $m;

            return [
                'property' => $p,
                'rooms_count' => $p->rooms->count(),
                'total_beds' => $t,
                'occupied' => $o,
                'reserved' => $r,
                'available' => $a,
                'maintenance' => $m,
                'rate' => $t > 0 ? round(($o / $t) * 100, 1) : 0.0,
                'potential_monthly_rev' => round((float) $beds->sum('monthly_rate'), 2),
                'occupied_monthly_rev' => round((float) $beds->where('status', 'occupied')->sum('monthly_rate'), 2),
            ];
        });

        $tenantHistory = TenantRecord::where('owner_id', $owner->id)
            ->when($propertyId, fn ($q) => $q->where('property_id', $propertyId))
            ->with(['user', 'property', 'room', 'bedspace'])
            ->latest('move_in_date')
            ->get();

        return [
            'houses' => $houses,
            'houseRows' => $houseRows,
            'totals' => [
                'total_beds' => $totalBeds,
                'occupied' => $occupied,
                'reserved' => $reserved,
                'available' => $available,
                'maintenance' => $maintenance,
                'occupancy_rate' => $totalBeds > 0 ? round(($occupied / $totalBeds) * 100, 1) : 0.0,
            ],
            'tenantHistory' => $tenantHistory,
        ];
    }
}
