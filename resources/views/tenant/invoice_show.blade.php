@extends('layouts.renter')

@section('title', 'Invoice ' . $invoice->invoice_number . ' — QuickStay')
@section('page-title', 'Rent Statement: ' . $invoice->invoice_number)

@section('topbar-actions')
    <div class="flex items-center gap-2">
        <a href="{{ route('tenant.invoices.print', $invoice->id) }}" target="_blank" class="qs-btn-cream px-4 py-2 rounded-full text-xs inline-flex items-center gap-1.5">
            <x-icon name="printer" class="w-3.5 h-3.5 text-gold-600" /><span>Print / Save PDF</span>
        </a>
        <a href="{{ route('tenant.payments') }}" class="qs-btn-dark px-4 py-2 rounded-full text-xs inline-flex items-center gap-1.5">
            <x-icon name="arrow-left" class="w-3.5 h-3.5" /><span>All Invoices</span>
        </a>
    </div>
@endsection

@section('content')
@php $rem = $invoice->remainingBalance(); @endphp
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <section class="lg:col-span-7 qs-card p-6 space-y-5">
        <div class="flex flex-wrap items-start justify-between gap-3 border-b border-beige-100 pb-4">
            <div>
                <div class="flex items-center gap-2">
                    <span class="font-mono text-sm font-bold text-gold-700">{{ $invoice->invoice_number }}</span>
                    <x-status-badge :type="$invoice->status" />
                </div>
                <h2 class="font-display text-xl font-extrabold text-charcoal-900 mt-1">{{ $invoice->property?->title }}</h2>
                <div class="text-xs text-taupe-500">{{ $invoice->room?->room_number }} {{ $invoice->bedspace ? '• ' . $invoice->bedspace->bed_code : '' }} &bull; Due {{ $invoice->due_date?->format('M j, Y') }} (PHT)</div>
            </div>
            <div class="text-right">
                <div class="text-[11px] uppercase font-bold text-taupe-500">Remaining Due</div>
                <div class="font-mono text-2xl font-extrabold {{ $rem > 0 ? 'text-danger-600' : 'text-success-700' }}">₱{{ number_format($rem, 2) }}</div>
            </div>
        </div>

        <div class="space-y-2">
            <div class="text-xs font-bold uppercase tracking-wider text-taupe-500">Itemized Charges</div>
            @forelse($invoice->items as $item)
                <div class="flex items-center justify-between text-sm py-2 border-b border-beige-100">
                    <div>
                        <div class="font-semibold text-charcoal-900">{{ $item->description }}</div>
                        <div class="text-[11px] text-taupe-500">{{ $item->categoryLabel() }}</div>
                    </div>
                    <span class="font-mono font-bold">{{ in_array($item->category, ['discount', 'advance_credit']) ? '-' : '' }}₱{{ number_format((float) $item->amount, 2) }}</span>
                </div>
            @empty
                <div class="text-xs text-taupe-500">Monthly Rent: ₱{{ number_format((float) $invoice->rent_amount, 2) }}</div>
            @endforelse
        </div>

        <dl class="p-4 rounded-2xl bg-ivory-100 border border-beige-200 space-y-2 text-sm">
            <div class="flex justify-between"><dt class="text-taupe-600">Total Amount Due</dt><dd class="font-mono font-bold">₱{{ number_format((float) $invoice->total_amount, 2) }}</dd></div>
            <div class="flex justify-between text-success-700"><dt>Confirmed Paid</dt><dd class="font-mono font-bold">-₱{{ number_format((float) $invoice->paid_amount, 2) }}</dd></div>
            <div class="flex justify-between pt-2 border-t border-beige-200 font-extrabold text-base"><dt>Remaining Balance</dt><dd class="font-mono">₱{{ number_format($rem, 2) }}</dd></div>
        </dl>
    </section>

    <div class="lg:col-span-5 space-y-5">
        @if($rem > 0 && $invoice->status !== 'cancelled')
            <form method="POST" action="{{ route('tenant.invoices.pay', $invoice->id) }}" enctype="multipart/form-data" class="qs-card p-6 space-y-4">
                @csrf
                <h3 class="font-display text-lg font-extrabold text-charcoal-900">Submit Payment Proof</h3>
                @if(!empty($setting?->payment_instructions))
                    <div class="p-3.5 rounded-xl bg-cream-50 border border-gold-200 text-xs text-charcoal-800">
                        <strong class="block text-gold-700 uppercase text-[10px] mb-1">Owner Payment Instructions</strong>
                        {!! nl2br(e($setting->payment_instructions)) !!}
                    </div>
                @endif
                <div>
                    <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Amount Paid (₱)</label>
                    <input type="number" name="amount" step="0.01" min="1" max="{{ $rem }}" value="{{ $rem }}" required class="qs-input font-mono">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Method</label>
                        <select name="method" class="qs-input text-xs">
                            <option value="gcash">GCash</option>
                            <option value="maya">Maya</option>
                            <option value="bank_transfer">Bank Transfer</option>
                            <option value="cash">Cash Deposit</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Reference #</label>
                        <input type="text" name="reference_number" required placeholder="Ref No." class="qs-input text-xs">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Receipt Screenshot</label>
                    <input type="file" name="proof" accept="image/*" data-image-optimize data-max-dimension="1400" data-max-kb="550" class="text-xs w-full text-taupe-600">
                </div>
                <input type="text" name="notes" placeholder="Optional note for landlord..." class="qs-input text-xs">
                <button type="submit" class="qs-btn-gold w-full py-2.5 rounded-full text-xs font-bold">Submit Proof for Owner Verification</button>
            </form>
        @endif

        <div class="qs-card p-5 space-y-3">
            <h3 class="font-bold text-sm text-charcoal-900">Submitted Payments &amp; Receipts</h3>
            @forelse($invoice->payments as $pay)
                <div class="p-3 rounded-xl bg-ivory-100 border border-beige-200 flex items-center justify-between text-xs">
                    <div>
                        <div class="font-mono font-bold">{{ $pay->receipt_number }} &bull; ₱{{ number_format((float) $pay->amount, 2) }}</div>
                        <div class="text-taupe-500">{{ strtoupper($pay->method) }} {{ $pay->reference_number ? '• ' . $pay->reference_number : '' }}</div>
                    </div>
                    <div class="flex items-center gap-2">
                        <x-status-badge :type="$pay->status" />
                        <a href="{{ route('tenant.receipts.show', $pay->id) }}" target="_blank" class="underline font-bold text-gold-700">Receipt</a>
                    </div>
                </div>
            @empty
                <p class="text-xs text-taupe-500">No payments submitted for this statement yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
