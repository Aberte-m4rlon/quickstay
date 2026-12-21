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

        {{-- Right Actions Stack: Collect Payment, Add Charge/Discount, Record Adjustment --}}
        <div class="lg:col-span-5 space-y-4">
            <div class="qs-card p-6 space-y-4 border-gold-200 bg-cream-50/70">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-taupe-500">Statement Controls</p>
                        <h3 class="font-display text-lg font-extrabold text-charcoal-900 mt-0.5">Collect &amp; Manage Statement</h3>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-mono font-bold {{ $rem > 0 ? 'bg-amber-100 text-amber-800 border border-amber-200' : 'bg-emerald-100 text-emerald-800 border border-emerald-200' }}">
                        {{ $rem > 0 ? 'Due ₱' . number_format((float) $rem, 2) : 'Settled' }}
                    </span>
                </div>

                @if($invoice->carried_into_invoice_id)
                    <div class="p-3 rounded-xl bg-cream-100 border border-beige-200 text-xs text-taupe-600">
                        This balance was rolled forward into <a href="{{ route('owner.invoices.show', $invoice->carried_into_invoice_id) }}" class="font-bold text-gold-700 underline">the newer statement</a>. Collect or adjust payments there.
                    </div>
                @endif

                @if($rem > 0 && !$invoice->carried_into_invoice_id && !in_array($invoice->status, ['cancelled', 'refunded'], true))
                    <button type="button"
                        data-open-dialog="ownerCollectPaymentModal"
                        data-dialog-action="{{ route('owner.invoices.manual_payment', $invoice->id) }}"
                        data-dialog-badge="{{ $invoice->invoice_number }}"
                        data-dialog-title="Record Payment · {{ $invoice->tenant?->name ?? 'Tenant' }}"
                        data-dialog-subtitle="Remaining balance: ₱{{ number_format((float) $rem, 2) }} · Full or partial installment"
                        data-dialog-values="{{ json_encode(["amount" => round((float) $rem, 2)]) }}"
                        data-dialog-max="{{ json_encode(["amount" => round((float) $rem, 2)]) }}"
                        class="qs-shine qs-btn-gold w-full py-3 rounded-full text-sm font-bold inline-flex items-center justify-center gap-2">
                        <x-icon name="wallet" class="w-4 h-4" />
                        <span>Record Payment (₱{{ number_format((float) $rem, 2) }})</span>
                    </button>
                @endif

                @if(!$invoice->carried_into_invoice_id && !in_array($invoice->status, ['cancelled', 'refunded'], true))
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <button type="button" data-open-dialog="ownerAddItemModal" class="qs-btn-dark py-2.5 px-3.5 rounded-xl text-xs font-bold inline-flex items-center justify-center gap-1.5">
                            <x-icon name="plus-circle" class="w-3.5 h-3.5 text-gold-400" />
                            <span>Add Charge / Discount</span>
                        </button>
                        <button type="button" data-open-dialog="ownerAdjustmentModal" class="qs-btn-cream py-2.5 px-3.5 rounded-xl text-xs font-bold inline-flex items-center justify-center gap-1.5">
                            <x-icon name="scale" class="w-3.5 h-3.5 text-gold-600" />
                            <span>Adjustment / Refund</span>
                        </button>
                    </div>
                @endif

                <div class="pt-3 border-t border-beige-200 flex flex-wrap items-center gap-2">
                    @if($rem > 0 && !$invoice->carried_into_invoice_id)
                        <button type="button"
                            data-open-dialog="confirmActionModal"
                            data-dialog-action="{{ route('owner.invoices.remind', $invoice->id) }}"
                            data-dialog-method="POST"
                            data-dialog-badge="Payment Reminder"
                            data-dialog-title="Send payment reminder to {{ $invoice->tenant?->name ?? 'tenant' }}?"
                            data-dialog-subtitle="This dispatches an in-app notification and email reminder for {{ $invoice->invoice_number }} (₱{{ number_format((float) $rem, 2) }} remaining)."
                            data-dialog-confirm-label="Send Reminder"
                            data-dialog-confirm-variant="gold"
                            class="px-3.5 py-2 rounded-full border border-beige-200 bg-white hover:bg-cream-100 text-xs font-bold inline-flex items-center gap-1.5">
                            <x-icon name="bell-ring" class="w-3.5 h-3.5 text-gold-600" />
                            <span>Send Reminder</span>
                        </button>
                    @endif
                    <a href="{{ route('owner.invoices.print', $invoice->id) }}" target="_blank" class="px-3.5 py-2 rounded-full border border-beige-200 bg-white hover:bg-cream-100 text-xs font-bold inline-flex items-center gap-1.5">
                        <x-icon name="printer" class="w-3.5 h-3.5 text-taupe-600" />
                        <span>Print / PDF</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <x-owner-collect-payment-modal :defaultAction="route('owner.invoices.manual_payment', $invoice->id)" />

    <dialog id="ownerAddItemModal" class="qs-dialog" closedby="any" aria-labelledby="ownerAddItemTitle" @if(old('_modal') === 'ownerAddItemModal' && $errors->any()) data-auto-open-dialog="true" @endif>
        <div class="p-6 sm:p-7 space-y-5">
            <div class="flex items-start justify-between gap-3">
                <div class="flex items-start gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-xl bg-gold-50 border border-gold-200 text-gold-600 flex items-center justify-center shrink-0">
                        <x-icon name="plus-circle" class="w-5 h-5" />
                    </div>
                    <div class="min-w-0">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-cream-100 text-gold-700 border border-beige-200">{{ $invoice->invoice_number }}</span>
                        <h2 id="ownerAddItemTitle" class="font-display text-lg sm:text-xl font-extrabold text-charcoal-900 mt-1">Add Utility / Fee / Discount</h2>
                        <p class="text-xs text-taupe-500 mt-0.5">Immediately updates invoice subtotal and tenant balance.</p>
                    </div>
                </div>
                <button type="button" data-close-dialog aria-label="Close add item modal" class="w-9 h-9 rounded-full bg-cream-100 hover:bg-cream-200 text-charcoal-800 border border-beige-200 flex items-center justify-center shrink-0">
                    <x-icon name="x" class="w-4 h-4" />
                </button>
            </div>

            @if(old('_modal') === 'ownerAddItemModal' && $errors->any())
                <div role="alert" class="p-3 rounded-xl bg-danger-50 border border-danger-200 text-danger-800 text-xs">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('owner.invoices.items.store', $invoice->id) }}" class="space-y-4">
                @csrf
                <input type="hidden" name="_modal" value="ownerAddItemModal">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label for="oai-cat" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Category</label>
                        <select id="oai-cat" name="category" class="qs-input">
                            <option value="electricity" @selected(old('category') === 'electricity')>Electricity</option>
                            <option value="water" @selected(old('category') === 'water')>Water</option>
                            <option value="wifi" @selected(old('category') === 'wifi')>Internet / Wi-Fi</option>
                            <option value="maintenance" @selected(old('category') === 'maintenance')>Maintenance</option>
                            <option value="other" @selected(old('category') === 'other')>Other Charge</option>
                            <option value="discount" @selected(old('category') === 'discount')>Discount</option>
                        </select>
                    </div>
                    <div>
                        <label for="oai-amt" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Amount (₱)</label>
                        <input id="oai-amt" type="number" name="unit_price" step="0.01" min="0.01" value="{{ old('unit_price') }}" placeholder="0.00" required class="qs-input font-mono">
                    </div>
                </div>
                <div>
                    <label for="oai-desc" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Line Description</label>
                    <input id="oai-desc" type="text" name="description" value="{{ old('description') }}" required placeholder="e.g. Sub-meter water allocation for March" class="qs-input">
                </div>
                <div class="flex items-center justify-end gap-3 pt-2 border-t border-beige-100">
                    <button type="button" data-close-dialog class="px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm font-semibold text-charcoal-800 hover:bg-cream-100 min-h-[42px]">Cancel</button>
                    <button type="submit" class="qs-btn-dark px-5 py-2.5 rounded-xl text-sm font-bold shadow-sm min-h-[42px]">Add Line Item</button>
                </div>
            </form>
        </div>
    </dialog>

    <dialog id="ownerAdjustmentModal" class="qs-dialog" closedby="any" aria-labelledby="ownerAdjustmentTitle" @if(old('_modal') === 'ownerAdjustmentModal' && $errors->any()) data-auto-open-dialog="true" @endif>
        <div class="p-6 sm:p-7 space-y-5">
            <div class="flex items-start justify-between gap-3">
                <div class="flex items-start gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-xl bg-cream-100 border border-beige-200 text-charcoal-800 flex items-center justify-center shrink-0">
                        <x-icon name="scale" class="w-5 h-5" />
                    </div>
                    <div class="min-w-0">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-cream-100 text-gold-700 border border-beige-200">Audit Adjustment</span>
                        <h2 id="ownerAdjustmentTitle" class="font-display text-lg sm:text-xl font-extrabold text-charcoal-900 mt-1">Adjustment / Refund Ledger</h2>
                        <p class="text-xs text-taupe-500 mt-0.5">Preserves an immutable accounting trail for corrections and refunds.</p>
                    </div>
                </div>
                <button type="button" data-close-dialog aria-label="Close adjustment modal" class="w-9 h-9 rounded-full bg-cream-100 hover:bg-cream-200 text-charcoal-800 border border-beige-200 flex items-center justify-center shrink-0">
                    <x-icon name="x" class="w-4 h-4" />
                </button>
            </div>

            @if(old('_modal') === 'ownerAdjustmentModal' && $errors->any())
                <div role="alert" class="p-3 rounded-xl bg-danger-50 border border-danger-200 text-danger-800 text-xs">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('owner.invoices.adjustments.store', $invoice->id) }}" class="space-y-4">
                @csrf
                <input type="hidden" name="_modal" value="ownerAdjustmentModal">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label for="oadj-type" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Adjustment Type</label>
                        <select id="oadj-type" name="adjustment_type" class="qs-input">
                            <option value="credit_memo" @selected(old('adjustment_type') === 'credit_memo')>Credit Memo</option>
                            <option value="late_fee_waiver" @selected(old('adjustment_type') === 'late_fee_waiver')>Late Fee Waiver</option>
                            <option value="write_off" @selected(old('adjustment_type') === 'write_off')>Write-Off</option>
                            <option value="refund" @selected(old('adjustment_type') === 'refund')>Refund Verified Payment</option>
                            <option value="reversal" @selected(old('adjustment_type') === 'reversal')>Reversal</option>
                        </select>
                    </div>
                    <div>
                        <label for="oadj-amt" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Amount (₱)</label>
                        <input id="oadj-amt" type="number" name="amount" step="0.01" min="0.01" value="{{ old('amount') }}" placeholder="0.00" required class="qs-input font-mono">
                    </div>
                </div>
                @if($invoice->payments->where('status', 'verified')->isNotEmpty())
                    <div>
                        <label for="oadj-pay" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Target Payment (Optional)</label>
                        <select id="oadj-pay" name="payment_id" class="qs-input">
                            <option value="">No specific payment (Credit Adjustment)</option>
                            @foreach($invoice->payments->where('status', 'verified') as $vp)
                                <option value="{{ $vp->id }}" @selected((int) old('payment_id') === $vp->id)>{{ $vp->receipt_number }} (₱{{ number_format($vp->amount, 2) }})</option>
                            @endforeach
                        </select>
                    </div>
                @endif
                <div>
                    <label for="oadj-reason" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Audit Reason (Mandatory)</label>
                    <textarea id="oadj-reason" name="reason" rows="2" required placeholder="Explain reason for refund, credit memo, or reversal..." class="qs-input text-sm">{{ old('reason') }}</textarea>
                </div>
                <div class="flex items-center justify-end gap-3 pt-2 border-t border-beige-100">
                    <button type="button" data-close-dialog class="px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm font-semibold text-charcoal-800 hover:bg-cream-100 min-h-[42px]">Cancel</button>
                    <button type="submit" class="qs-btn-dark px-5 py-2.5 rounded-xl text-sm font-bold shadow-sm min-h-[42px]">Log Adjustment</button>
                </div>
            </form>
        </div>
    </dialog>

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
