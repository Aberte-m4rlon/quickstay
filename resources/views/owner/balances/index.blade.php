@extends('layouts.owner')

@section('title', 'Outstanding Balances — QuickStay')
@section('page-title', 'Tenant Outstanding Balances')

@section('topbar-actions')
    <div class="flex items-center gap-2">
        <a href="{{ route('owner.billing.index') }}" class="qs-btn-cream px-4 py-2 rounded-full text-xs inline-flex items-center gap-1.5">
            <x-icon name="receipt" class="w-3.5 h-3.5 text-gold-600" />
            <span>Invoices &amp; Collection</span>
        </a>
        <a href="{{ route('owner.payments.history') }}" class="qs-btn-dark px-4 py-2 rounded-full text-xs inline-flex items-center gap-1.5">
            <x-icon name="check-circle-2" class="w-3.5 h-3.5 text-gold-400" />
            <span>Payment History</span>
        </a>
    </div>
@endsection

@section('content')
<div class="space-y-6">
    {{-- Summary Strip --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <div class="qs-card p-4 sm:p-5 min-w-0">
            <div class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-taupe-500">Total Outstanding</div>
            <div class="font-mono text-lg sm:text-2xl font-extrabold text-danger-600 mt-1 whitespace-nowrap tabular-nums">₱{{ number_format((float) $summary['total_outstanding'], 2) }}</div>
            <div class="text-[11px] sm:text-xs text-taupe-500 mt-0.5">Derived from allocations</div>
        </div>
        <div class="qs-card p-4 sm:p-5 min-w-0">
            <div class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-taupe-500">Overdue Balance</div>
            <div class="font-mono text-lg sm:text-2xl font-extrabold text-charcoal-900 mt-1 whitespace-nowrap tabular-nums">₱{{ number_format((float) $summary['total_overdue'], 2) }}</div>
            <div class="text-[11px] sm:text-xs text-danger-700 font-semibold mt-0.5">{{ $summary['overdue_count'] }} account(s) past grace</div>
        </div>
        <div class="qs-card p-4 sm:p-5 min-w-0">
            <div class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-taupe-500">Partial Invoices</div>
            <div class="font-mono text-lg sm:text-2xl font-extrabold text-gold-700 mt-1 tabular-nums">{{ $summary['partial_count'] }}</div>
            <div class="text-[11px] sm:text-xs text-taupe-500 mt-0.5">Open accounts</div>
        </div>
        <div class="qs-card p-4 sm:p-5 min-w-0">
            <div class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-taupe-500">Accounts Tracked</div>
            <div class="font-mono text-lg sm:text-2xl font-extrabold text-charcoal-900 mt-1 tabular-nums">{{ $rows->count() }}</div>
            <div class="text-[11px] sm:text-xs text-taupe-500 mt-0.5">Sorted by urgency</div>
        </div>
    </div>

    {{-- Filters & Sorting --}}
    <form method="GET" action="{{ route('owner.balances.index') }}" class="qs-card p-4 sm:p-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
        <div>
            <label class="block text-[11px] font-bold uppercase text-taupe-500 mb-1">Search Tenant / Invoice</label>
            <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Tenant name, house, or INV..." class="qs-input text-xs">
        </div>
        <div>
            <label class="block text-[11px] font-bold uppercase text-taupe-500 mb-1">Boarding House</label>
            <select name="property_id" class="qs-input text-xs">
                <option value="">All Houses</option>
                @foreach($properties as $prop)
                    <option value="{{ $prop->id }}" @selected((int) ($filters['property_id'] ?? 0) === $prop->id)>{{ $prop->title }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-[11px] font-bold uppercase text-taupe-500 mb-1">Balance Filter</label>
            <select name="status" class="qs-input text-xs">
                <option value="all" @selected(($filters['status'] ?? 'all') === 'all')>All Open Balances</option>
                <option value="unpaid" @selected(($filters['status'] ?? '') === 'unpaid')>Unpaid</option>
                <option value="partially_paid" @selected(($filters['status'] ?? '') === 'partially_paid')>Partially Paid</option>
                <option value="overdue" @selected(($filters['status'] ?? '') === 'overdue')>Overdue</option>
                <option value="paid" @selected(($filters['status'] ?? '') === 'paid')>Fully Paid</option>
            </select>
        </div>
        <div>
            <label class="block text-[11px] font-bold uppercase text-taupe-500 mb-1">Sort By</label>
            <select name="sort" class="qs-input text-xs">
                <option value="highest_balance" @selected(($filters['sort'] ?? 'highest_balance') === 'highest_balance')>Highest Outstanding Balance</option>
                <option value="oldest_unpaid" @selected(($filters['sort'] ?? '') === 'oldest_unpaid')>Oldest Unpaid Invoice</option>
                <option value="nearest_due" @selected(($filters['sort'] ?? '') === 'nearest_due')>Nearest Due Date</option>
                <option value="tenant_name" @selected(($filters['sort'] ?? '') === 'tenant_name')>Tenant Name (A-Z)</option>
            </select>
        </div>
        <div class="flex items-center gap-2">
            <button type="submit" class="qs-btn-dark flex-1 py-2.5 rounded-xl text-xs font-bold">Filter</button>
            <a href="{{ route('owner.balances.index') }}" class="qs-btn-cream px-3 py-2.5 rounded-xl text-xs font-semibold">Reset</a>
        </div>
    </form>

    {{-- Instant Quick-Filter Pills & Live Search --}}
    @if($rows->isNotEmpty())
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
            <div data-filter-group="owner-balances" class="flex flex-wrap items-center gap-2" role="group" aria-label="Quick filter ledger rows">
                <button type="button" data-filter-value="all" aria-pressed="true" class="shrink-0 whitespace-nowrap px-3.5 py-1.5 rounded-full text-xs font-semibold border bg-charcoal-900 text-ivory-100 border-charcoal-900 transition active:scale-95">
                    All (<span data-filter-count="owner-balances">{{ $rows->count() }}</span>)
                </button>
                <button type="button" data-filter-value="overdue" aria-pressed="false" class="shrink-0 whitespace-nowrap px-3.5 py-1.5 rounded-full text-xs font-semibold border bg-white text-charcoal-900 border-beige-200 hover:bg-cream-100 transition active:scale-95">Overdue</button>
                <button type="button" data-filter-value="partially_paid" aria-pressed="false" class="shrink-0 whitespace-nowrap px-3.5 py-1.5 rounded-full text-xs font-semibold border bg-white text-charcoal-900 border-beige-200 hover:bg-cream-100 transition active:scale-95">Partially Paid</button>
                <button type="button" data-filter-value="unpaid" aria-pressed="false" class="shrink-0 whitespace-nowrap px-3.5 py-1.5 rounded-full text-xs font-semibold border bg-white text-charcoal-900 border-beige-200 hover:bg-cream-100 transition active:scale-95">Unpaid</button>
                <button type="button" data-filter-value="paid" aria-pressed="false" class="shrink-0 whitespace-nowrap px-3.5 py-1.5 rounded-full text-xs font-semibold border bg-white text-charcoal-900 border-beige-200 hover:bg-cream-100 transition active:scale-95">Settled</button>
            </div>
            <div class="relative w-full md:w-64">
                <x-icon name="search" class="w-3.5 h-3.5 text-taupe-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                <input type="search" data-filter-search="owner-balances" placeholder="Filter visible rows..."
                    class="w-full min-h-[36px] pl-8 pr-3 py-1.5 rounded-full border border-beige-200 bg-white text-xs text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
            </div>
        </div>
        <div data-filter-empty="owner-balances" class="hidden qs-card p-8 text-center text-sm text-taupe-500">
            No balance ledger rows match this filter.
        </div>
    @endif

    {{-- Balances Table --}}
    <div data-filter-list="owner-balances" class="qs-table-wrap shadow-soft">
        <table class="qs-table qs-table-responsive text-sm" data-sortable-table>
            <thead>
                <tr>
                    <th>Tenant</th>
                    <th>Boarding House &amp; Unit</th>
                    <th>Total Due</th>
                    <th>Paid (Confirmed)</th>
                    <th>Remaining Balance</th>
                    <th>Due Date</th>
                    <th>Overdue Days</th>
                    <th>Status</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rows as $row)
                    <tr data-filter-item="owner-balances" data-filter-tags="{{ strtolower((string) $row->effective_status) }}">
                        <th scope="row" class="text-left font-normal">
                            @if($row->tenant_record_id)
                                <a href="{{ route('owner.tenants.show', ['id' => $row->tenant_record_id, 'tab' => 'billing']) }}" class="font-bold text-charcoal-900 hover:text-gold-700 underline">
                                    {{ $row->tenant?->name ?? 'Tenant' }}
                                </a>
                            @else
                                <span class="font-bold text-charcoal-900">{{ $row->tenant?->name ?? 'Tenant' }}</span>
                            @endif
                            <div class="font-mono text-[11px] text-taupe-500">{{ $row->invoice->invoice_number }}</div>
                        </th>
                        <td data-label="Unit">
                            <div class="text-right min-w-0">
                                <div class="font-semibold text-xs text-charcoal-900">{{ $row->property?->title }}</div>
                                <div class="text-xs text-taupe-500">{{ $row->room?->room_number }} {{ $row->bedspace ? '• ' . $row->bedspace->bed_code : '' }}</div>
                            </div>
                        </td>
                        <td data-label="Total Due" class="font-mono font-bold">₱{{ number_format($row->total_amount, 2) }}</td>
                        <td data-label="Paid" class="font-mono text-success-700 font-bold">
                            ₱{{ number_format($row->paid_amount, 2) }}
                            @if($row->pending_verification_amount > 0)
                                <span class="block text-[10px] text-gold-700 font-sans">+₱{{ number_format($row->pending_verification_amount, 0) }} pending</span>
                            @endif
                        </td>
                        <td data-label="Remaining" class="font-mono font-extrabold {{ $row->remaining_balance > 0 ? 'text-danger-600' : 'text-success-700' }}">
                            ₱{{ number_format($row->remaining_balance, 2) }}
                        </td>
                        <td data-label="Due Date" class="text-xs whitespace-nowrap">{{ $row->due_date?->format('M j, Y') }}</td>
                        <td data-label="Overdue">
                            @if($row->overdue_days > 0)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-danger-50 text-danger-700 border border-danger-200 text-xs font-bold">{{ $row->overdue_days }}d</span>
                            @else
                                <span class="text-xs text-taupe-400">&mdash;</span>
                            @endif
                        </td>
                        <td data-label="Status">
                            <x-status-badge :type="$row->effective_status" />
                        </td>
                        <td data-label="Actions" class="text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                @if(($row->remaining_balance ?? 0) > 0)
                                    <button type="button"
                                        data-open-dialog="ownerCollectPaymentModal"
                                        data-dialog-action="{{ route('owner.invoices.manual_payment', $row->invoice->id) }}"
                                        data-dialog-badge="{{ $row->invoice->invoice_number ?? ('INV #' . $row->invoice->id) }}"
                                        data-dialog-title="Record Payment · {{ $row->tenant_name ?? ($row->tenant->full_name ?? 'Tenant') }}"
                                        data-dialog-subtitle="Remaining balance: ₱{{ number_format((float) $row->remaining_balance, 2) }}"
                                        data-dialog-values="{{ json_encode(["amount" => round((float) $row->remaining_balance, 2)]) }}"
                                        data-dialog-max="{{ json_encode(["amount" => round((float) $row->remaining_balance, 2)]) }}"
                                        class="qs-btn-gold px-3 py-1.5 rounded-full text-xs">
                                        Collect Pay
                                    </button>
                                @endif
                                <a href="{{ route('owner.invoices.show', $row->invoice->id) }}" class="qs-btn-cream px-3 py-1.5 rounded-full text-xs">View</a>
                                @if($row->tenant_record_id)
                                    <a href="{{ route('owner.tenants.show', ['id' => $row->tenant_record_id, 'tab' => 'billing']) }}" class="qs-btn-cream px-2.5 py-1.5 rounded-full text-xs">Profile</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-10 text-taupe-500">All matching tenant accounts are settled!</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<x-owner-collect-payment-modal />
@endsection
