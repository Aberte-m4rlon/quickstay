@extends('layouts.owner')

@section('title', 'Payment History — QuickStay')
@section('page-title', 'Payment Collection & Transaction History')

@section('topbar-actions')
    <a href="{{ route('owner.payments.history', array_merge(request()->query(), ['export' => 'csv'])) }}" class="qs-btn-cream px-4 py-2 rounded-full text-xs inline-flex items-center gap-1.5">
        <x-icon name="download" class="w-3.5 h-3.5 text-gold-600" />
        <span>Export CSV</span>
    </a>
@endsection

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4">
        <div class="qs-card p-4 sm:p-5 min-w-0">
            <div class="text-[10px] sm:text-[11px] font-bold uppercase text-taupe-500">Confirmed Collected</div>
            <div class="font-mono text-lg sm:text-2xl font-extrabold text-success-700 mt-1 whitespace-nowrap tabular-nums">₱{{ number_format($summary['confirmed'], 2) }}</div>
        </div>
        <div class="qs-card p-4 sm:p-5 min-w-0">
            <div class="text-[10px] sm:text-[11px] font-bold uppercase text-taupe-500">Pending Review</div>
            <div class="font-mono text-lg sm:text-2xl font-extrabold text-gold-700 mt-1 whitespace-nowrap tabular-nums">₱{{ number_format($summary['pending'], 2) }}</div>
        </div>
        <div class="qs-card p-4 sm:p-5 min-w-0">
            <div class="text-[10px] sm:text-[11px] font-bold uppercase text-taupe-500">Refunded / Reversed</div>
            <div class="font-mono text-lg sm:text-2xl font-extrabold text-charcoal-900 mt-1 whitespace-nowrap tabular-nums">₱{{ number_format($summary['refunded'], 2) }}</div>
        </div>
        <div class="qs-card p-4 sm:p-5 min-w-0">
            <div class="text-[10px] sm:text-[11px] font-bold uppercase text-taupe-500">Total Transactions</div>
            <div class="font-mono text-lg sm:text-2xl font-extrabold text-charcoal-900 mt-1 tabular-nums">{{ $summary['count'] }}</div>
        </div>
    </div>

    <form method="GET" action="{{ route('owner.payments.history') }}" class="qs-card p-4 sm:p-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
        <div>
            <label class="block text-[11px] font-bold uppercase text-taupe-500 mb-1">Search</label>
            <input type="text" name="q" value="{{ $search }}" placeholder="Receipt, ref, tenant..." class="qs-input text-xs">
        </div>
        <div>
            <label class="block text-[11px] font-bold uppercase text-taupe-500 mb-1">Boarding House</label>
            <select name="property_id" class="qs-input text-xs">
                <option value="">All Houses</option>
                @foreach($properties as $prop)
                    <option value="{{ $prop->id }}" @selected((int) $propertyId === $prop->id)>{{ $prop->title }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-[11px] font-bold uppercase text-taupe-500 mb-1">Status</label>
            <select name="status" class="qs-input text-xs">
                <option value="all" @selected($status === 'all')>All Statuses</option>
                <option value="verified" @selected($status === 'verified')>Confirmed</option>
                <option value="pending" @selected($status === 'pending')>Pending Verification</option>
                <option value="rejected" @selected($status === 'rejected')>Rejected</option>
                <option value="refunded" @selected($status === 'refunded')>Refunded / Reversed</option>
            </select>
        </div>
        <div>
            <label class="block text-[11px] font-bold uppercase text-taupe-500 mb-1">Method</label>
            <select name="method" class="qs-input text-xs">
                <option value="all" @selected($method === 'all')>All Methods</option>
                <option value="cash" @selected($method === 'cash')>Cash</option>
                <option value="gcash" @selected($method === 'gcash')>GCash</option>
                <option value="maya" @selected($method === 'maya')>Maya</option>
                <option value="bank_transfer" @selected($method === 'bank_transfer')>Bank Transfer</option>
            </select>
        </div>
        <div>
            <label class="block text-[11px] font-bold uppercase text-taupe-500 mb-1">From &ndash; To</label>
            <div class="flex gap-1.5">
                <input type="date" name="date_from" value="{{ $dateFrom }}" class="qs-input text-[11px]">
                <input type="date" name="date_to" value="{{ $dateTo }}" class="qs-input text-[11px]">
            </div>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="qs-btn-dark flex-1 py-2.5 rounded-xl text-xs font-bold">Filter</button>
            <a href="{{ route('owner.payments.history') }}" class="qs-btn-cream px-3 py-2.5 rounded-xl text-xs font-semibold">Reset</a>
        </div>
    </form>

    <div class="qs-table-wrap shadow-soft">
        <table class="qs-table qs-table-responsive text-sm">
            <thead>
                <tr>
                    <th>Receipt #</th>
                    <th>Tenant &amp; House</th>
                    <th>Invoice</th>
                    <th>Method &amp; Ref</th>
                    <th>Amount</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th class="text-right">Receipt</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $pay)
                    <tr>
                        <th scope="row" class="text-left font-mono text-xs font-bold">{{ $pay->receipt_number }}</th>
                        <td data-label="Tenant">
                            <div class="font-bold">{{ $pay->tenant?->name }}</div>
                            <div class="text-xs text-taupe-500">{{ $pay->property?->title }}</div>
                        </td>
                        <td data-label="Invoice" class="font-mono text-xs">
                            @if($pay->invoice)
                                <a href="{{ route('owner.invoices.show', $pay->invoice->id) }}" class="underline hover:text-gold-700">{{ $pay->invoice->invoice_number }}</a>
                            @else
                                Direct
                            @endif
                        </td>
                        <td data-label="Method" class="text-xs">{{ strtoupper($pay->method) }} {{ $pay->reference_number ? '• ' . $pay->reference_number : '' }}</td>
                        <td data-label="Amount" class="font-mono font-bold">₱{{ number_format((float) $pay->amount, 2) }}</td>
                        <td data-label="Date" class="text-xs whitespace-nowrap">{{ ($pay->paid_at ?? $pay->created_at)?->format('M j, Y g:i A') }}</td>
                        <td data-label="Status"><x-status-badge :type="$pay->status" /></td>
                        <td data-label="Receipt" class="text-right">
                            <a href="{{ route('owner.receipts.show', $pay->id) }}" target="_blank" class="qs-btn-cream px-3 py-1 rounded-full text-xs">View / Print</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center py-10 text-taupe-500">No payment transactions match your filters.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $payments->links() }}</div>
</div>
@endsection
