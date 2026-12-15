@extends('layouts.owner')

@section('title', 'Invoice ' . $invoice->invoice_number . ' — QuickStay')
@section('page-title', 'Statement: ' . $invoice->invoice_number)

@section('topbar-actions')
    <div class="flex items-center gap-2">
        <a href="{{ route('owner.invoices.print', $invoice->id) }}" target="_blank" class="qs-btn-cream px-4 py-2 rounded-full text-xs inline-flex items-center gap-1.5">
            <x-icon name="printer" class="w-3.5 h-3.5 text-gold-600" /><span>Print / Save PDF</span>
        </a>
        <a href="{{ route('owner.billing.index') }}" class="qs-btn-dark px-4 py-2 rounded-full text-xs inline-flex items-center gap-1.5">
            <x-icon name="arrow-left" class="w-3.5 h-3.5" /><span>All Invoices</span>
        </a>
    </div>
@endsection

@section('content')
@php
    $rem = $invoice->remainingBalance();
@endphp
<div class="space-y-6">
    {{-- Invoice Header Summary + Formula Card --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <section class="lg:col-span-7 qs-card p-6 space-y-5">
            <div class="flex flex-wrap items-start justify-between gap-3 border-b border-beige-100 pb-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="font-mono text-sm font-bold text-gold-700">{{ $invoice->invoice_number }}</span>
                        <x-status-badge :type="$invoice->status" />
                    </div>
                    <h2 class="font-display text-xl font-extrabold text-charcoal-900 mt-1">{{ $invoice->tenant?->name }}</h2>
                    <div class="text-xs text-taupe-500">
                        {{ $invoice->property?->title }} &bull; {{ $invoice->room?->room_number }} {{ $invoice->bedspace ? '• ' . $invoice->bedspace->bed_code : '' }}
                        &bull; Due {{ $invoice->due_date?->format('M j, Y') }} (PHT)
                    </div>
                </div>
                @if($invoice->tenant_record_id)
                    <a href="{{ route('owner.tenants.show', ['id' => $invoice->tenant_record_id, 'tab' => 'billing']) }}" class="qs-btn-cream px-3.5 py-1.5 rounded-full text-xs">Tenant Profile</a>
                @endif
            </div>

            {{-- Itemized Breakdown --}}
            <div class="space-y-2">
                <div class="text-xs font-bold uppercase tracking-wider text-taupe-500">Itemized Statement Breakdown</div>
                @forelse($invoice->items as $item)
                    <div class="flex items-center justify-between text-sm py-2 border-b border-beige-100">
                        <div>
                            <div class="font-semibold text-charcoal-900">{{ $item->description }}</div>
                            <div class="text-[11px] text-taupe-500">{{ $item->categoryLabel() }} @if($item->quantity != 1) ({{ $item->quantity }} x ₱{{ number_format($item->unit_price, 2) }}) @endif</div>
                        </div>
                        <span class="font-mono font-bold {{ in_array($item->category, ['discount', 'advance_credit']) ? 'text-success-700' : 'text-charcoal-900' }}">
                            {{ in_array($item->category, ['discount', 'advance_credit']) ? '-' : '' }}₱{{ number_format((float) $item->amount, 2) }}
                        </span>
                    </div>
                @empty
                    <div class="text-xs text-taupe-500 py-2">Rent: ₱{{ number_format((float) $invoice->rent_amount, 2) }} | Utilities: ₱{{ number_format((float) $invoice->utilities_amount, 2) }}</div>
                @endforelse
            </div>

            {{-- Totals Formula --}}
            <dl class="p-4 rounded-2xl bg-ivory-100 border border-beige-200 space-y-2 text-sm">
                <div class="flex justify-between"><dt class="text-taupe-600">Previous Balance Carried Forward</dt><dd class="font-mono font-semibold">₱{{ number_format((float) $invoice->previous_balance, 2) }}</dd></div>
                <div class="flex justify-between"><dt class="text-taupe-600">Subtotal Charges</dt><dd class="font-mono font-semibold">₱{{ number_format((float) ($invoice->subtotal ?: $invoice->total_amount), 2) }}</dd></div>
                @if((float) $invoice->discount_amount + (float) $invoice->credits_amount > 0)
                    <div class="flex justify-between text-success-700"><dt>Discounts &amp; Adjustments</dt><dd class="font-mono font-semibold">-₱{{ number_format((float) $invoice->discount_amount + (float) $invoice->credits_amount, 2) }}</dd></div>
                @endif
                @if((float) $invoice->advance_applied > 0)
                    <div class="flex justify-between text-success-700"><dt>Advance Rent Applied</dt><dd class="font-mono font-semibold">-₱{{ number_format((float) $invoice->advance_applied, 2) }}</dd></div>
                @endif
                <div class="flex justify-between pt-2 border-t border-beige-200 font-bold text-charcoal-900">
                    <dt>Total Amount Due</dt>
                    <dd class="font-mono">₱{{ number_format((float) $invoice->total_amount, 2) }}</dd>
                </div>
                <div class="flex justify-between text-success-700 font-bold">
                    <dt>Confirmed Payments</dt>
                    <dd class="font-mono">-₱{{ number_format((float) $invoice->paid_amount, 2) }}</dd>
                </div>
                <div class="flex justify-between pt-2 border-t border-beige-200 text-base font-extrabold {{ $rem > 0 ? 'text-danger-600' : 'text-success-700' }}">
                    <dt>Remaining Balance</dt>
                    <dd class="font-mono">₱{{ number_format($rem, 2) }}</dd>
                </div>
            </dl>
        </section>

        {{-- Right Actions Stack: Collect Manual Payment, Add Charge/Discount, Record Adjustment --}}
        <div class="lg:col-span-5 space-y-5">
            @if($rem > 0 && $invoice->status !== 'cancelled')
                <form method="POST" action="{{ route('owner.invoices.manual_payment', $invoice->id) }}" enctype="multipart/form-data" class="qs-card p-6 space-y-3 border-gold-300">
                    @csrf
                    <h3 class="font-display text-base font-extrabold text-charcoal-900">Record Payment (Full or Partial)</h3>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Amount (₱)</label>
                            <input type="number" name="amount" step="0.01" min="1" max="{{ $rem }}" value="{{ $rem }}" required class="qs-input text-xs font-mono">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Method</label>
                            <select name="method" class="qs-input text-xs">
                                <option value="cash">Cash</option>
                                <option value="gcash">GCash</option>
                                <option value="maya">Maya</option>
                                <option value="bank_transfer">Bank Transfer</option>
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Reference #</label>
                            <input type="text" name="reference_number" placeholder="Optional ref #" class="qs-input text-xs">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Date Paid</label>
                            <input type="date" name="paid_at" value="{{ now()->toDateString() }}" class="qs-input text-xs">
                        </div>
                    </div>
                    <input type="text" name="notes" placeholder="Payment remarks (e.g. Partial payment installment)..." class="qs-input text-xs">
                    <button type="submit" class="qs-btn-gold w-full py-2.5 rounded-full text-xs font-bold">Record Confirmed Payment &amp; Issue Receipt</button>
                </form>
            @endif

            @if($invoice->status !== 'cancelled')
                <form method="POST" action="{{ route('owner.invoices.items.store', $invoice->id) }}" class="qs-card p-5 space-y-3">
                    @csrf
                    <h3 class="font-bold text-sm text-charcoal-900">Add One-Time Utility / Fee / Discount</h3>
                    <div class="grid grid-cols-2 gap-2.5">
                        <select name="category" class="qs-input text-xs">
                            <option value="electricity">Electricity</option>
                            <option value="water">Water</option>
                            <option value="wifi">Internet / Wi-Fi</option>
                            <option value="maintenance">Maintenance</option>
                            <option value="other">Other Charge</option>
                            <option value="discount">Discount</option>
                        </select>
                        <input type="number" name="unit_price" step="0.01" min="0.01" placeholder="Amount ₱" required class="qs-input text-xs font-mono">
                    </div>
                    <div class="flex gap-2">
                        <input type="text" name="description" required placeholder="Description (e.g. Water meter)" class="qs-input text-xs flex-1">
                        <button type="submit" class="qs-btn-dark px-4 py-2 rounded-xl text-xs font-bold">Add Line</button>
                    </div>
                </form>

                <form method="POST" action="{{ route('owner.invoices.adjustments.store', $invoice->id) }}" class="qs-card p-5 space-y-3">
                    @csrf
                    <h3 class="font-bold text-sm text-charcoal-900">Accounting Adjustment / Refund Ledger</h3>
                    <div class="grid grid-cols-2 gap-2.5">
                        <select name="adjustment_type" class="qs-input text-xs">
                            <option value="credit_memo">Credit Memo</option>
                            <option value="late_fee_waiver">Late Fee Waiver</option>
                            <option value="write_off">Write-Off</option>
                            <option value="refund">Refund Verified Payment</option>
                            <option value="reversal">Reversal</option>
                        </select>
                        <input type="number" name="amount" step="0.01" min="0.01" placeholder="Amount ₱" required class="qs-input text-xs font-mono">
                    </div>
                    @if($invoice->payments->where('status', 'verified')->isNotEmpty())
                        <select name="payment_id" class="qs-input text-xs">
                            <option value="">No specific payment (Credit Adjustment)</option>
                            @foreach($invoice->payments->where('status', 'verified') as $vp)
                                <option value="{{ $vp->id }}">{{ $vp->receipt_number }} (₱{{ number_format($vp->amount, 2) }})</option>
                            @endforeach
                        </select>
                    @endif
                    <div class="flex gap-2">
                        <input type="text" name="reason" required placeholder="Audit reason (mandatory)..." class="qs-input text-xs flex-1">
                        <button type="submit" class="qs-btn-cream px-4 py-2 rounded-xl text-xs font-bold">Log Adjustment</button>
                    </div>
                </form>
            @endif
        </div>
    </div>

    {{-- Associated Payment Transactions --}}
    <section class="qs-card p-6 space-y-4">
        <h3 class="font-display text-lg font-extrabold text-charcoal-900">Payments Applied to This Statement</h3>
        <div class="qs-table-wrap">
            <table class="qs-table text-sm">
                <thead>
                    <tr><th>Receipt #</th><th>Date</th><th>Method &amp; Ref</th><th>Amount</th><th>Status</th><th class="text-right">Receipt</th></tr>
                </thead>
                <tbody>
                    @forelse($invoice->payments as $pay)
                        <tr>
                            <td class="font-mono text-xs font-bold">{{ $pay->receipt_number }}</td>
                            <td class="text-xs">{{ ($pay->paid_at ?? $pay->created_at)?->format('M j, Y g:i A') }}</td>
                            <td class="text-xs">{{ strtoupper($pay->method) }} {{ $pay->reference_number ? '• ' . $pay->reference_number : '' }}</td>
                            <td class="font-mono font-bold">₱{{ number_format((float) $pay->amount, 2) }}</td>
                            <td><x-status-badge :type="$pay->status" /></td>
                            <td class="text-right"><a href="{{ route('owner.receipts.show', $pay->id) }}" target="_blank" class="qs-btn-cream px-3 py-1 rounded-full text-xs">Official Receipt</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-6 text-xs text-taupe-500">No payments submitted against this invoice yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
