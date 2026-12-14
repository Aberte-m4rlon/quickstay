@extends('layouts.owner')

@section('title', 'Rent Collection & Invoices — QuickStay')
@section('page-title', 'Rent Collection')

@section('content')
<div class="space-y-6">
    {{-- Collection Summary --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="qs-card p-5">
            <div class="text-xs font-bold uppercase tracking-wider text-taupe-500">Collected Rent (Verified)</div>
            <div class="font-display text-2xl font-extrabold font-mono text-success-700 mt-1">₱{{ number_format($collectedTotal, 2) }}</div>
        </div>
        <div class="qs-card p-5">
            <div class="text-xs font-bold uppercase tracking-wider text-taupe-500">Outstanding Receivables</div>
            <div class="font-display text-2xl font-extrabold font-mono text-charcoal-900 mt-1">₱{{ number_format($outstandingTotal, 2) }}</div>
        </div>
        <div class="qs-card p-5">
            <div class="text-xs font-bold uppercase tracking-wider text-taupe-500">Overdue Exposure</div>
            <div class="font-display text-2xl font-extrabold font-mono {{ $overdueTotal > 0 ? 'text-danger-700' : 'text-charcoal-900' }} mt-1">₱{{ number_format($overdueTotal, 2) }}</div>
        </div>
    </div>

    {{-- Generate Monthly Invoices + Period Filter --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
        <form method="POST" action="{{ route('owner.invoices.generate') }}" class="lg:col-span-6 qs-card p-5 space-y-3">
            @csrf
            <h2 class="font-bold text-sm text-charcoal-900 flex items-center gap-2">
                <x-icon name="receipt" class="w-4 h-4 text-gold-600" />
                <span>Generate Monthly Invoices from Active Contracts</span>
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                <select name="month" class="qs-input text-xs">
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" @selected($m === (int) $month)>{{ \Carbon\Carbon::createFromDate(null, $m, 1)->format('F') }}</option>
                    @endfor
                </select>
                <input type="number" name="year" value="{{ $year }}" min="2024" max="2035" class="qs-input text-xs">
                <button type="submit" class="qs-btn-gold py-2.5 rounded-xl text-xs font-bold">Generate Invoices</button>
            </div>
        </form>

        <form method="GET" action="{{ route('owner.billing.index') }}" class="lg:col-span-6 qs-card p-5 space-y-3">
            <h2 class="font-bold text-sm text-charcoal-900">Filter Invoices</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                <select name="property_id" class="qs-input text-xs">
                    <option value="">All Boarding Houses</option>
                    @foreach($properties as $prop)
                        <option value="{{ $prop->id }}" @selected((int) $propertyId === $prop->id)>{{ $prop->title }}</option>
                    @endforeach
                </select>
                <select name="month" class="qs-input text-xs">
                    <option value="">All Months</option>
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" @selected(request('month') == $m)>{{ \Carbon\Carbon::createFromDate(null, $m, 1)->format('F') }}</option>
                    @endfor
                </select>
                <button type="submit" class="qs-btn-dark py-2.5 rounded-xl text-xs font-bold">Apply Filter</button>
            </div>
        </form>
    </div>

    {{-- Pending Tenant Proof Verification Queue --}}
    @if($pendingPayments->isNotEmpty())
        <section class="qs-card p-5 sm:p-6 space-y-3 border-gold-300 bg-gold-50/30">
            <h2 class="font-display text-base font-bold text-charcoal-900 flex items-center gap-2">
                <x-icon name="clock" class="w-4 h-4 text-gold-600" />
                <span>Pending Tenant Payment Proofs ({{ $pendingPayments->count() }})</span>
            </h2>
            <div class="space-y-3">
                @foreach($pendingPayments as $pay)
                    <div class="p-4 rounded-2xl bg-white border border-beige-200 flex flex-col md:flex-row md:items-center justify-between gap-3">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="font-mono text-xs font-bold text-gold-700">{{ $pay->receipt_number }}</span>
                                <span class="font-bold text-sm text-charcoal-900">{{ $pay->tenant?->name }}</span>
                                <span class="font-mono font-bold text-sm text-charcoal-900">₱{{ number_format($pay->amount, 2) }}</span>
                            </div>
                            <div class="text-xs text-taupe-600">
                                Method: <strong>{{ strtoupper($pay->method) }}</strong> &bull; Ref: <strong>{{ $pay->reference_number ?: 'N/A' }}</strong>
                                &bull; Invoice {{ $pay->invoice?->invoice_number }} ({{ $pay->property?->title }})
                            </div>
                        </div>

                        <form method="POST" action="{{ route('owner.payments.verify', $pay->id) }}" class="flex items-center gap-2 shrink-0">
                            @csrf
                            <button type="submit" name="action" value="approve" class="qs-btn-gold px-4 py-2 rounded-full text-xs font-bold">Confirm Payment</button>
                            <button type="submit" name="action" value="reject" class="px-4 py-2 rounded-full border border-danger-200 bg-danger-50 text-danger-700 text-xs font-semibold">Reject</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Invoices & Manual Payment Recording --}}
    <section class="qs-card p-5 sm:p-6 space-y-4">
        <h2 class="font-display text-lg font-bold text-charcoal-900">Rent Invoices Ledger</h2>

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
                            <span class="text-xs font-semibold text-charcoal-800">{{ $inv->billing_period }}</span>
                        </div>
                        <div class="font-bold text-sm text-charcoal-900">{{ $inv->tenant?->name }} &bull; {{ $inv->property?->title }} ({{ $inv->room?->room_number }} {{ $inv->bedspace ? '• ' . $inv->bedspace->bed_code : '' }})</div>
                        <div class="text-xs text-taupe-500">Due: {{ $inv->due_date->format('M j, Y') }} &bull; Paid: ₱{{ number_format($inv->paid_amount, 2) }} / ₱{{ number_format($inv->total_amount, 2) }}</div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        @if($bal > 0)
                            <button type="button" onclick="document.getElementById('manualPay-{{ $inv->id }}').classList.toggle('hidden')" class="qs-btn-gold px-4 py-2 rounded-full text-xs">
                                Record Manual Payment
                            </button>
                            <form method="POST" action="{{ route('owner.invoices.remind', $inv->id) }}">
                                @csrf
                                <button type="submit" class="qs-btn-cream px-3.5 py-2 rounded-full text-xs">Send Reminder</button>
                            </form>
                        @else
                            <span class="text-xs font-bold text-success-700">Settled in Full</span>
                        @endif
                    </div>
                </div>

                @if($bal > 0)
                    <form id="manualPay-{{ $inv->id }}" method="POST" action="{{ route('owner.invoices.manual_payment', $inv->id) }}" class="hidden p-4 rounded-xl bg-white border border-beige-200 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2.5">
                        @csrf
                        <div>
                            <label class="block text-[11px] font-bold uppercase text-taupe-500 mb-1">Amount (₱)</label>
                            <input type="number" name="amount" step="0.01" min="1" value="{{ $bal }}" required class="qs-input text-xs">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold uppercase text-taupe-500 mb-1">Method</label>
                            <select name="method" class="qs-input text-xs">
                                <option value="cash">Cash</option>
                                <option value="gcash">GCash</option>
                                <option value="maya">Maya</option>
                                <option value="bank_transfer">Bank Transfer</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold uppercase text-taupe-500 mb-1">Receipt / Ref #</label>
                            <input type="text" name="reference_number" placeholder="Optional reference" class="qs-input text-xs">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold uppercase text-taupe-500 mb-1">Notes</label>
                            <input type="text" name="notes" placeholder="Received in person" class="qs-input text-xs">
                        </div>
                        <div class="flex items-end">
                            <button type="submit" class="qs-btn-dark w-full py-2.5 rounded-xl text-xs font-bold">Save &amp; Mark Paid</button>
                        </div>
                    </form>
                @endif
            </div>
        @empty
            <p class="text-sm text-taupe-500">No invoices generated yet.</p>
        @endforelse
    </section>
</div>
@endsection
