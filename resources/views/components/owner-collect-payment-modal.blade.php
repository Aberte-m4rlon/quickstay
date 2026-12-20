@props(['defaultAction' => ''])

<dialog id="ownerCollectPaymentModal" class="qs-dialog" closedby="any" aria-labelledby="ownerCollectModalTitle" @if(old('_modal') === 'ownerCollectPaymentModal' && $errors->any()) data-auto-open-dialog="true" @endif>
    <div class="p-6 sm:p-7 space-y-5">
        <div class="flex items-start justify-between gap-3">
            <div class="flex items-start gap-3 min-w-0">
                <div class="w-10 h-10 rounded-xl bg-gold-50 border border-gold-200 text-gold-600 flex items-center justify-center shrink-0">
                    <x-icon name="wallet" class="w-5 h-5" />
                </div>
                <div class="min-w-0">
                    <span data-dialog-badge-target class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-cream-100 text-gold-700 border border-beige-200">Collect Payment</span>
                    <h2 id="ownerCollectModalTitle" data-dialog-title-target class="font-display text-lg sm:text-xl font-extrabold text-charcoal-900 mt-1">Record Confirmed Payment</h2>
                    <p data-dialog-subtitle-target class="text-xs text-taupe-500 mt-0.5">Full or partial payment will immediately issue an official receipt and update balance.</p>
                </div>
            </div>
            <button type="button" data-close-dialog aria-label="Close payment modal" class="w-9 h-9 rounded-full bg-cream-100 hover:bg-cream-200 text-charcoal-800 border border-beige-200 flex items-center justify-center shrink-0">
                <x-icon name="x" class="w-4 h-4" />
            </button>
        </div>

        @if(old('_modal') === 'ownerCollectPaymentModal' && $errors->any())
            <div role="alert" class="p-3 rounded-xl bg-danger-50 border border-danger-200 text-danger-800 text-xs">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ old('_form_action', $defaultAction) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <input type="hidden" name="_modal" value="ownerCollectPaymentModal">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="oc-amount" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Amount Collected (₱)</label>
                    <input id="oc-amount" type="number" name="amount" step="0.01" min="1" value="{{ old('amount') }}" required class="qs-input font-mono">
                </div>
                <div>
                    <label for="oc-method" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Method</label>
                    <select id="oc-method" name="method" class="qs-input">
                        <option value="cash" @selected(old('method') === 'cash')>Cash</option>
                        <option value="gcash" @selected(old('method') === 'gcash')>GCash</option>
                        <option value="maya" @selected(old('method') === 'maya')>Maya</option>
                        <option value="bank_transfer" @selected(old('method') === 'bank_transfer')>Bank Transfer</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="oc-ref" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Reference # (Optional)</label>
                    <input id="oc-ref" type="text" name="reference_number" value="{{ old('reference_number') }}" placeholder="Receipt / Ref #" class="qs-input text-xs">
                </div>
                <div>
                    <label for="oc-date" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Date Paid</label>
                    <input id="oc-date" type="date" name="paid_at" value="{{ old('paid_at', now()->toDateString()) }}" class="qs-input text-xs">
                </div>
            </div>

            <div>
                <label for="oc-notes" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Remarks</label>
                <input id="oc-notes" type="text" name="notes" value="{{ old('notes') }}" placeholder="e.g. Partial payment installment or cash on hand" class="qs-input text-xs">
            </div>

            <div class="flex items-center justify-end gap-3 pt-2 border-t border-beige-100">
                <button type="button" data-close-dialog class="px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm font-semibold text-charcoal-800 hover:bg-cream-100 min-h-[42px]">Cancel</button>
                <button type="submit" class="qs-shine qs-btn-gold px-5 py-2.5 rounded-xl text-sm font-bold shadow-sm min-h-[42px]">Confirm Payment &amp; Issue Receipt</button>
            </div>
        </form>
    </div>
</dialog>
