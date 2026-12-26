@extends('layouts.owner')

@section('title', 'Financial Reports — QuickStay')
@section('page-title', 'Financial Reports & Cashflow P&L')

@section('topbar-actions')
    <div class="flex items-center gap-2">
        <a href="{{ route('owner.reports.occupancy') }}" class="qs-btn-cream px-3.5 py-2 rounded-full text-xs inline-flex items-center gap-1.5">
            <x-icon name="trending-up" class="w-3.5 h-3.5 text-gold-600" /><span>Occupancy Report</span>
        </a>
        <a href="{{ route('owner.reports.export', array_merge(request()->query(), ['format' => 'csv'])) }}" class="qs-btn-cream px-3.5 py-2 rounded-full text-xs inline-flex items-center gap-1.5">
            <x-icon name="download" class="w-3.5 h-3.5 text-gold-600" /><span>Export CSV</span>
        </a>
        <a href="{{ route('owner.reports.export', array_merge(request()->query(), ['format' => 'print'])) }}" target="_blank" class="qs-btn-dark px-3.5 py-2 rounded-full text-xs inline-flex items-center gap-1.5">
            <x-icon name="printer" class="w-3.5 h-3.5 text-gold-400" /><span>Print / PDF</span>
        </a>
    </div>
@endsection

@section('content')
@php
    $rep = $report['summary'] ?? [];
    $f = $report['filters'] ?? [];
@endphp
<div class="space-y-6">
    {{-- Report Filters --}}
    <form method="GET" action="{{ route('owner.reports.index') }}" class="qs-card p-4 sm:p-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
        <div>
            <label class="block text-[10px] font-bold uppercase text-taupe-500 mb-1">From Date</label>
            <input type="date" name="date_from" value="{{ $f['date_from'] ?? now('Asia/Manila')->startOfYear()->toDateString() }}" class="qs-input text-xs">
        </div>
        <div>
            <label class="block text-[10px] font-bold uppercase text-taupe-500 mb-1">To Date</label>
            <input type="date" name="date_to" value="{{ $f['date_to'] ?? now('Asia/Manila')->endOfMonth()->toDateString() }}" class="qs-input text-xs">
        </div>
        <div>
            <label class="block text-[10px] font-bold uppercase text-taupe-500 mb-1">Boarding House</label>
            <select name="property_id" class="qs-input text-xs">
                <option value="">All Houses</option>
                @foreach($properties as $prop)
                    <option value="{{ $prop->id }}" @selected((int) ($f['property_id'] ?? 0) === $prop->id)>{{ $prop->title }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-[10px] font-bold uppercase text-taupe-500 mb-1">Tenant</label>
            <select name="tenant_id" class="qs-input text-xs">
                <option value="">All Tenants</option>
                @foreach($tenants ?? [] as $tr)
                    <option value="{{ $tr->user_id }}" @selected((int) ($f['tenant_id'] ?? 0) === (int) $tr->user_id)>{{ $tr->user?->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-[10px] font-bold uppercase text-taupe-500 mb-1">Payment Status</label>
            <select name="payment_status" class="qs-input text-xs">
                <option value="all" @selected(($f['payment_status'] ?? 'all') === 'all')>All Statuses</option>
                <option value="verified" @selected(($f['payment_status'] ?? '') === 'verified')>Confirmed</option>
                <option value="pending" @selected(($f['payment_status'] ?? '') === 'pending')>Pending</option>
                <option value="partially_paid" @selected(($f['payment_status'] ?? '') === 'partially_paid')>Partially Paid</option>
                <option value="overdue" @selected(($f['payment_status'] ?? '') === 'overdue')>Overdue</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="qs-btn-dark flex-1 py-2.5 rounded-xl text-xs font-bold">Run Report</button>
        </div>
    </form>

    {{-- Clear Separation of Accounting Categories --}}
    @php $netCashRep = (float) ($rep['netCashIncome'] ?? 0); @endphp
    <div class="grid grid-cols-2 lg:grid-cols-6 gap-3 sm:gap-3.5">
        <div class="qs-card p-3.5 sm:p-4 min-w-0">
            <div class="text-[10px] font-bold uppercase text-taupe-500">Expected Rent</div>
            <div class="font-mono text-base sm:text-lg font-extrabold text-charcoal-900 mt-1 whitespace-nowrap tabular-nums">₱{{ number_format((float) ($rep['expectedRent'] ?? 0), 2) }}</div>
            <div class="text-[10px] text-taupe-500">Billed charges</div>
        </div>
        <div class="qs-card p-3.5 sm:p-4 min-w-0">
            <div class="text-[10px] font-bold uppercase text-success-700">Collected Cash</div>
            <div class="font-mono text-base sm:text-lg font-extrabold text-success-700 mt-1 whitespace-nowrap tabular-nums">₱{{ number_format((float) ($rep['confirmedCollected'] ?? $totalCollected), 2) }}</div>
            <div class="text-[10px] text-taupe-500">Verified only</div>
        </div>
        <div class="qs-card p-3.5 sm:p-4 min-w-0">
            <div class="text-[10px] font-bold uppercase text-gold-700">Pending Proofs</div>
            <div class="font-mono text-base sm:text-lg font-extrabold text-gold-700 mt-1 whitespace-nowrap tabular-nums">₱{{ number_format((float) ($rep['pendingCollections'] ?? 0), 2) }}</div>
            <div class="text-[10px] text-taupe-500">Unverified review</div>
        </div>
        <div class="qs-card p-3.5 sm:p-4 min-w-0">
            <div class="text-[10px] font-bold uppercase text-danger-600">Outstanding</div>
            <div class="font-mono text-base sm:text-lg font-extrabold text-danger-600 mt-1 whitespace-nowrap tabular-nums">₱{{ number_format((float) ($rep['outstandingReceivables'] ?? $outstandingRent), 2) }}</div>
            <div class="text-[10px] text-danger-700">Overdue: ₱{{ number_format((float) ($rep['overdueReceivables'] ?? 0), 0) }}</div>
        </div>
        <div class="qs-card p-3.5 sm:p-4 min-w-0">
            <div class="text-[10px] font-bold uppercase text-taupe-500">Expenses</div>
            <div class="font-mono text-base sm:text-lg font-extrabold text-charcoal-900 mt-1 whitespace-nowrap tabular-nums">₱{{ number_format((float) ($rep['totalExpenses'] ?? $totalExpenses), 2) }}</div>
            <div class="text-[10px] text-taupe-500">Operating costs</div>
        </div>
        <div class="qs-card p-3.5 sm:p-4 bg-charcoal-900 text-ivory-100 border-charcoal-800 min-w-0">
            <div class="text-[10px] font-bold uppercase text-gold-400">Net Cash</div>
            <div class="font-mono text-base sm:text-lg font-extrabold text-ivory-100 mt-1 whitespace-nowrap tabular-nums">{{ $netCashRep < 0 ? '-₱' . number_format(abs($netCashRep), 2) : '₱' . number_format($netCashRep, 2) }}</div>
            <div class="text-[10px] text-ivory-200/75">Cash minus exp.</div>
        </div>
    </div>

    {{-- Monthly Summary Table --}}
    <div class="qs-table-wrap shadow-soft">
        <table class="qs-table qs-table-responsive text-sm">
            <thead>
                <tr><th>Month</th><th>Expected Billed</th><th>Confirmed Collections</th><th>Operating Expenses</th><th>Net Cash Collection</th></tr>
            </thead>
            <tbody>
                @forelse($report['monthlySummary'] ?? [] as $mRow)
                    <tr>
                        <th scope="row" class="text-left font-bold">{{ $mRow['period'] }}</th>
                        <td class="font-mono">₱{{ number_format($mRow['expected'], 2) }}</td>
                        <td class="font-mono text-success-700 font-bold">₱{{ number_format($mRow['collected'], 2) }}</td>
                        <td class="font-mono">₱{{ number_format($mRow['expenses'], 2) }}</td>
                        <td class="font-mono font-extrabold {{ $mRow['net'] >= 0 ? 'text-charcoal-900' : 'text-danger-600' }}">₱{{ number_format($mRow['net'], 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center py-8 text-taupe-500">No monthly cashflow activity found inside selected date range.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Recent Confirmed & Pending Payments --}}
    <section class="qs-card p-6 space-y-3">
        <div class="flex items-center justify-between">
            <h2 class="font-display text-base font-extrabold text-charcoal-900">Recent Payment Transactions in Period</h2>
            <a href="{{ route('owner.payments.history') }}" class="text-xs font-bold text-gold-700 hover:underline">Full Transaction Ledger &rarr;</a>
        </div>
        <div class="qs-table-wrap">
            <table class="qs-table text-xs">
                <thead><tr><th>Receipt #</th><th>Tenant</th><th>Boarding House</th><th>Amount</th><th>Status</th><th>Date</th></tr></thead>
                <tbody>
                    @forelse($recentPayments as $rp)
                        <tr>
                            <td class="font-mono font-bold">{{ $rp->receipt_number }}</td>
                            <td>{{ $rp->tenant?->name }}</td>
                            <td>{{ $rp->property?->title }}</td>
                            <td class="font-mono font-bold">₱{{ number_format((float) $rp->amount, 2) }}</td>
                            <td><x-status-badge :type="$rp->status" /></td>
                            <td>{{ ($rp->paid_at ?? $rp->created_at)?->format('M j, Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-6 text-taupe-500">No transactions yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
