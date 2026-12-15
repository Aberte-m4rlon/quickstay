@extends('layouts.renter')

@section('title', 'Rent Invoices & Payment History — QuickStay')
@section('page-title', 'Invoices & Rent Payments')

@section('content')
<div class="space-y-6">
    {{-- Billing Summary Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="qs-card qs-card-hover p-5 space-y-1">
            <div class="text-xs font-bold uppercase tracking-wider text-taupe-500">Outstanding Balance</div>
            <div class="font-display text-2xl font-extrabold font-mono {{ $outstandingBalance > 0 ? 'text-danger-700' : 'text-success-700' }}" data-count-to="{{ (float) $outstandingBalance }}" data-prefix="₱" data-decimals="2" data-format="comma">
                ₱{{ number_format($outstandingBalance, 2) }}
            </div>
        </div>
        <div class="qs-card qs-card-hover p-5 space-y-1">
            <div class="text-xs font-bold uppercase tracking-wider text-taupe-500">Next Due Date</div>
            <div class="font-display text-xl font-extrabold text-charcoal-900">
                {{ $nextDueInvoice ? $nextDueInvoice->due_date->format('M j, Y') : 'All Caught Up' }}
            </div>
        </div>
        <div class="qs-card qs-card-hover p-5 space-y-1">
            <div class="text-xs font-bold uppercase tracking-wider text-taupe-500">Confirmed Receipts</div>
            @php $verifiedPaymentCount = $payments->where('status', 'verified')->count(); @endphp
            <div class="font-display text-2xl font-extrabold font-mono text-charcoal-900" data-count-to="{{ $verifiedPaymentCount }}" data-format="comma">
                {{ $verifiedPaymentCount }}
            </div>
        </div>
    </div>

    {{-- Monthly Rent Invoices --}}
    <section class="qs-card p-5 sm:p-6 space-y-4">
        <h2 class="font-display text-lg font-bold text-charcoal-900">Monthly Rent Invoices</h2>

        @forelse($invoices as $inv)
            @php
                $bal = $inv->remainingBalance();
            @endphp
            <div class="p-4 rounded-2xl bg-ivory-100 border border-beige-200 space-y-3">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="font-mono text-xs font-bold text-gold-700">{{ $inv->invoice_number }}</span>
                            <x-status-badge :type="$inv->status" />
                            <span class="text-xs text-taupe-500">{{ $inv->billing_period }}</span>
                        </div>
                        <div class="font-bold text-sm text-charcoal-900">{{ $inv->property?->title }} ({{ $inv->room?->room_number }} {{ $inv->bedspace ? '• ' . $inv->bedspace->bed_code : '' }})</div>
                        <div class="text-xs text-taupe-600">
                            Rent ₱{{ number_format($inv->rent_amount, 2) }} + Utilities ₱{{ number_format($inv->utilities_amount, 2) }}
                            @if($inv->late_fee > 0) + Late Fee ₱{{ number_format($inv->late_fee, 2) }} @endif
                            &bull; Due {{ $inv->due_date->format('M j, Y') }}
                        </div>
                    </div>

                    <div class="flex items-center justify-between md:justify-end gap-4">
                        <div class="text-right">
                            <div class="font-mono text-base font-extrabold text-charcoal-900">₱{{ number_format($inv->total_amount, 2) }}</div>
                            <div class="text-[11px] text-taupe-500">Remaining: ₱{{ number_format($bal, 2) }}</div>
                        </div>

                        @if($bal > 0 && in_array($inv->status, ['unpaid', 'overdue', 'pending'], true))
                            <button type="button"
                                onclick="document.getElementById('payBox-{{ $inv->id }}').classList.toggle('hidden')"
                                class="qs-btn-gold px-4 py-2 rounded-full text-xs whitespace-nowrap">
                                Pay Now
                            </button>
                        @endif
                    </div>
                </div>

                @if($bal > 0 && in_array($inv->status, ['unpaid', 'overdue', 'pending'], true))
                    <form id="payBox-{{ $inv->id }}" method="POST" action="{{ route('tenant.invoices.pay', $inv->id) }}" enctype="multipart/form-data" class="hidden p-4 rounded-xl bg-white border border-beige-200 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                        @csrf
                        <div>
                            <label class="block text-[11px] font-bold uppercase text-taupe-500 mb-1">Amount (₱)</label>
                            <input type="number" name="amount" step="0.01" min="1" max="{{ $bal }}" value="{{ $bal }}" required class="qs-input">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold uppercase text-taupe-500 mb-1">Method</label>
                            <select name="method" class="qs-input" required>
                                <option value="gcash">GCash</option>
                                <option value="maya">Maya</option>
                                <option value="bank_transfer">Bank Transfer</option>
                                <option value="cash">Cash (Handover)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold uppercase text-taupe-500 mb-1">Reference #</label>
                            <input type="text" name="reference_number" required placeholder="e.g. GC-9023112" class="qs-input">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold uppercase text-taupe-500 mb-1">Notes</label>
                            <input type="text" name="notes" placeholder="Optional note" class="qs-input">
                        </div>
                        <div class="flex items-end">
                            <button type="submit" class="qs-btn-dark w-full py-2.5 rounded-xl text-xs font-bold">Submit Proof</button>
                        </div>
                    </form>
                @endif
            </div>
        @empty
            <p class="text-sm text-taupe-500">No rent invoices issued yet.</p>
        @endforelse
    </section>

    {{-- Payment History & Official Receipts --}}
    <section class="qs-card p-5 sm:p-6 space-y-4">
        <h2 class="font-display text-lg font-bold text-charcoal-900">Payment History &amp; Receipts</h2>
        @forelse($payments as $pay)
            <div class="p-4 rounded-2xl bg-ivory-100 border border-beige-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-sm">
                <div class="space-y-1">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="font-mono text-xs font-bold text-charcoal-900">{{ $pay->receipt_number }}</span>
                        <x-status-badge :type="$pay->status === 'verified' ? 'paid' : ($pay->status === 'rejected' ? 'rejected' : 'pending')" />
                        <span class="text-xs uppercase font-bold text-taupe-500">{{ $pay->method }}</span>
                    </div>
                    <div class="text-xs text-taupe-600">
                        {{ $pay->property?->title }} &bull; Ref: {{ $pay->reference_number ?: 'N/A' }}
                        &bull; {{ ($pay->paid_at ?? $pay->created_at)->format('M j, Y g:i A') }}
                    </div>
                </div>
                <div class="font-mono text-base font-extrabold text-charcoal-900">
                    ₱{{ number_format((float) $pay->amount, 2) }}
                </div>
            </div>
        @empty
            <p class="text-sm text-taupe-500">No payment transactions recorded yet.</p>
        @endforelse
    </section>
</div>
@endsection
