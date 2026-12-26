@extends('layouts.admin')

@section('title', 'Payment Monitoring — QuickStay Admin')
@section('page-title', 'Payment Monitoring')

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 sm:gap-4">
        <div class="qs-card p-4 sm:p-5 min-w-0">
            <div class="text-[10px] sm:text-xs font-bold uppercase text-taupe-500">Verified Cash</div>
            <div class="font-display text-lg sm:text-2xl font-extrabold font-mono text-success-700 mt-1 whitespace-nowrap tabular-nums">₱{{ number_format($totals['verified'], 2) }}</div>
        </div>
        <div class="qs-card p-4 sm:p-5 min-w-0">
            <div class="text-[10px] sm:text-xs font-bold uppercase text-taupe-500">Pending Review</div>
            <div class="font-display text-lg sm:text-2xl font-extrabold font-mono text-gold-700 mt-1 whitespace-nowrap tabular-nums">₱{{ number_format($totals['pending'], 2) }}</div>
        </div>
        <div class="col-span-2 sm:col-span-1 qs-card p-4 sm:p-5 min-w-0 flex sm:block items-center justify-between gap-2">
            <div class="text-[10px] sm:text-xs font-bold uppercase text-taupe-500">Platform Overdue Rent</div>
            <div class="font-display text-lg sm:text-2xl font-extrabold font-mono text-danger-700 sm:mt-1 whitespace-nowrap tabular-nums">₱{{ number_format($totals['overdue'], 2) }}</div>
        </div>
    </div>

    <section class="qs-card p-5 sm:p-6 space-y-4">
        <h2 class="font-display text-lg font-bold text-charcoal-900">Payment Transactions Ledger</h2>
        <div class="space-y-2.5">
            @forelse($payments as $pay)
                <div class="p-4 rounded-2xl bg-ivory-100 border border-beige-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                    <div>
                        <span class="font-mono font-bold text-charcoal-900">{{ $pay->receipt_number }}</span>
                        &bull; <strong>{{ $pay->tenant?->name }}</strong> &rarr; {{ $pay->owner?->name }} ({{ $pay->property?->title }})
                        <div class="text-taupe-500 mt-0.5">
                            Method: {{ strtoupper($pay->method) }} {{ $pay->is_manual ? '(Manual Record)' : '' }}
                            &bull; Ref: {{ $pay->reference_number ?: 'N/A' }}
                            &bull; {{ ($pay->paid_at ?? $pay->created_at)->format('M j, Y g:i A') }}
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="font-mono font-bold text-sm text-charcoal-900">₱{{ number_format($pay->amount, 2) }}</span>
                        <x-status-badge :type="$pay->status === 'verified' ? 'paid' : ($pay->status === 'rejected' ? 'rejected' : 'pending')" />
                    </div>
                </div>
            @empty
                <p class="text-sm text-taupe-500">No payments logged yet.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection
