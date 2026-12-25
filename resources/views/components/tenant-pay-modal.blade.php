@props(['defaultAction' => '', 'defaultInstructions' => ''])

<dialog id="tenantPayInvoiceModal" class="qs-dialog" closedby="any" aria-labelledby="tenantPayModalTitle" @if(old('_modal') === 'tenantPayInvoiceModal' && $errors->any()) data-auto-open-dialog="true" @endif>
    <div class="p-6 sm:p-7 space-y-5">
        <div class="flex items-start justify-between gap-3">
            <div class="flex items-start gap-3 min-w-0">
                <div class="w-10 h-10 rounded-xl bg-gold-50 border border-gold-200 text-gold-600 flex items-center justify-center shrink-0">
                    <x-icon name="wallet" class="w-5 h-5" />
                </div>
                <div class="min-w-0">
                    <span data-dialog-badge-target class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-cream-100 text-gold-700 border border-beige-200 {{ old('_modal') === 'tenantPayInvoiceModal' ? '' : 'hidden' }}">
                        {{ old('_invoice_label', 'Rent Statement') }}
                    </span>
                    <h2 id="tenantPayModalTitle" data-dialog-title-target class="font-display text-lg sm:text-xl font-extrabold text-charcoal-900 mt-1">
                        Submit Rent Payment Proof
                    </h2>
                    <p data-dialog-subtitle-target class="text-xs text-taupe-500 mt-0.5">
                        Upload your GCash, Maya, bank transfer, or cash receipt for landlord verification.
                    </p>
                </div>
            </div>
            <button type="button" data-close-dialog aria-label="Close payment modal" class="w-9 h-9 rounded-full bg-cream-100 hover:bg-cream-200 text-charcoal-800 border border-beige-200 flex items-center justify-center shrink-0 transition">
                <x-icon name="x" class="w-4 h-4" />
            </button>
        </div>

        <div data-dialog-notes-target class="{{ $defaultInstructions ? '' : 'hidden' }} p-3.5 rounded-xl bg-cream-50 border border-gold-200 text-xs text-charcoal-800 whitespace-pre-line">{{ $defaultInstructions }}</div>

        @if(old('_modal') === 'tenantPayInvoiceModal' && $errors->any())
            <div role="alert" class="p-3 rounded-xl bg-danger-50 border border-danger-200 text-danger-800 text-xs">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ old('_form_action', $defaultAction) }}" enctype="multipart/form-data" class="space-y-4" x-data="{ method: '{{ old('method', 'gcash') }}', setAmount(v) { const el = document.getElementById('modal-pay-amount'); if (el) { const max = parseFloat(el.getAttribute('max') || '0'); const val = max > 0 ? Math.min(max, v) : v; el.value = val.toFixed(2); el.dispatchEvent(new Event('input', { bubbles: true })); } }, setFraction(f) { const el = document.getElementById('modal-pay-amount'); if (!el) return; const max = parseFloat(el.getAttribute('max') || el.value || '0'); if (max > 0) { el.value = (Math.round(max * f * 100) / 100).toFixed(2); el.dispatchEvent(new Event('input', { bubbles: true })); } } }">
            @csrf
            <input type="hidden" name="_modal" value="tenantPayInvoiceModal">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-1">
                        <label for="modal-pay-amount" class="block text-xs font-bold uppercase text-taupe-500">Amount Paid (₱)</label>
                        <div class="flex items-center gap-1">
                            <button type="button" @click="setFraction(1)" class="px-2 py-0.5 rounded-full bg-cream-100 hover:bg-gold-100 border border-beige-200 text-[10px] font-bold text-charcoal-900 transition active:scale-95">Full</button>
                            <button type="button" @click="setFraction(0.5)" class="px-2 py-0.5 rounded-full bg-cream-100 hover:bg-gold-100 border border-beige-200 text-[10px] font-bold text-charcoal-900 transition active:scale-95">50%</button>
                            <button type="button" @click="setAmount(1000)" class="px-2 py-0.5 rounded-full bg-cream-100 hover:bg-gold-100 border border-beige-200 text-[10px] font-bold text-charcoal-900 transition active:scale-95">₱1k</button>
                        </div>
                    </div>
                    <input id="modal-pay-amount" type="number" name="amount" step="0.01" min="1" value="{{ old('amount') }}" required class="qs-input font-mono">
                </div>
                <div>
                    <label for="modal-pay-method" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Payment Method</label>
                    <select id="modal-pay-method" name="method" x-model="method" class="qs-input">
                        <option value="gcash" @selected(old('method') === 'gcash')>GCash</option>
                        <option value="maya" @selected(old('method') === 'maya')>Maya</option>
                        <option value="bank_transfer" @selected(old('method') === 'bank_transfer')>Bank Transfer</option>
                        <option value="cash" @selected(old('method') === 'cash')>Cash Deposit / Caretaker Desk</option>
                    </select>
                </div>
            </div>

            <div class="p-2.5 rounded-xl bg-ivory-100 border border-beige-200 text-[11px] text-taupe-600 flex items-center gap-2">
                <x-icon name="info" class="w-3.5 h-3.5 text-gold-600 shrink-0" />
                <span x-show="method === 'gcash'">Enter the 13-digit GCash Ref # from your receipt SMS/app so the owner can confirm faster.</span>
                <span x-show="method === 'maya'" x-cloak>Enter your Maya Reference ID and attach the confirmation screenshot below.</span>
                <span x-show="method === 'bank_transfer'" x-cloak>Include InstaPay/PESONet transaction reference number and sender bank name.</span>
                <span x-show="method === 'cash'" x-cloak>Hand payment to your landlord/caretaker; upload signed cash acknowledgment slip if available.</span>
            </div>

            <div>
                <label for="modal-pay-ref" class="block text-xs font-bold uppercase text-taupe-500 mb-1">
                    Reference / Transaction Number
                    <span x-show="method === 'cash'" class="text-taupe-400 font-normal normal-case">(Optional for Cash)</span>
                </label>
                <input id="modal-pay-ref" type="text" name="reference_number" value="{{ old('reference_number') }}" :required="method !== 'cash'" placeholder="e.g. GCash Ref # 8029104832 or Cash receipt note" class="qs-input">
            </div>

            <div>
                <label for="modal-pay-proof" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Receipt Screenshot / Photo</label>
                <input id="modal-pay-proof" type="file" name="proof" accept="image/*"
                    data-image-optimize
                    data-image-status="tenantModalPayStatus"
                    data-max-dimension="1400"
                    data-max-kb="550"
                    class="w-full px-3 py-2 rounded-xl border border-beige-200 bg-ivory-100 text-xs text-taupe-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-gold-500 file:text-charcoal-900 hover:file:bg-gold-400">
                <p id="tenantModalPayStatus" class="mt-1 text-[11px] font-medium text-taupe-500 hidden"></p>
            </div>

            <div>
                <label for="modal-pay-notes" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Notes for Owner (Optional)</label>
                <input id="modal-pay-notes" type="text" name="notes" value="{{ old('notes') }}" placeholder="Optional note or installment remark..." class="qs-input text-xs">
            </div>

            <div class="flex items-center justify-end gap-3 pt-2 border-t border-beige-100">
                <button type="button" data-close-dialog class="px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm font-semibold text-charcoal-800 hover:bg-cream-100 min-h-[44px]">
                    Cancel
                </button>
                <button type="submit" class="qs-shine qs-btn-gold inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-bold shadow-sm min-h-[44px]">
                    <x-icon name="check-circle-2" class="w-4 h-4" />
                    <span>Submit Payment Proof</span>
                </button>
            </div>
        </form>
    </div>
</dialog>
