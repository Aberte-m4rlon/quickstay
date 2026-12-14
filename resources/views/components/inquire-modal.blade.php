<dialog id="inquireModal" class="qs-dialog" closedby="any" aria-labelledby="inquireModalTitle">
    <div class="p-6 sm:p-7">
        <div class="flex items-start justify-between gap-3">
            <div class="flex items-start gap-3 min-w-0">
                <div class="w-10 h-10 rounded-xl bg-gold-50 border border-gold-200 text-gold-600 flex items-center justify-center shrink-0">
                    <x-icon name="calendar" class="w-5 h-5" />
                </div>
                <div class="min-w-0">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-cream-100 text-gold-700 border border-beige-200">
                        Viewing &amp; Booking Inquiry
                    </span>
                    <h1 id="inquireModalTitle" data-dialog-title-target class="text-lg sm:text-xl font-bold text-charcoal-900 mt-1">Send Inquiry</h1>
                    <p data-dialog-subtitle-target class="text-xs font-medium text-taupe-500 mt-0.5"></p>
                </div>
            </div>
            <button type="button" data-close-dialog aria-label="Close modal" class="w-9 h-9 rounded-full bg-cream-100 hover:bg-cream-200 text-charcoal-800 border border-beige-200 flex items-center justify-center shrink-0 transition">
                <x-icon name="x" class="w-4 h-4" />
            </button>
        </div>

        <form method="POST" action="" class="mt-5 space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label for="inquiry-move-in" class="block text-xs font-semibold text-charcoal-900 mb-1">Target Move-In</label>
                    <input
                        id="inquiry-move-in"
                        type="date"
                        name="preferred_move_in"
                        min="{{ now()->toDateString() }}"
                        class="w-full min-h-[42px] px-3 py-2 rounded-xl border border-beige-200 bg-ivory-50 text-xs sm:text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500"
                    >
                </div>
                <div>
                    <label for="inquiry-occupants" class="block text-xs font-semibold text-charcoal-900 mb-1">Boarders</label>
                    <input
                        id="inquiry-occupants"
                        type="number"
                        name="occupants"
                        inputmode="numeric"
                        min="1"
                        max="20"
                        value="1"
                        class="w-full min-h-[42px] px-3 py-2 rounded-xl border border-beige-200 bg-ivory-50 text-xs sm:text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500"
                    >
                </div>
                <div>
                    <label for="inquiry-phone" class="block text-xs font-semibold text-charcoal-900 mb-1">Mobile / SMS</label>
                    <input
                        id="inquiry-phone"
                        type="tel"
                        name="contact_number"
                        autocomplete="tel"
                        value="{{ auth()->user()?->phone ?? auth()->user()?->contact_number }}"
                        placeholder="+63 9XX..."
                        class="w-full min-h-[42px] px-3 py-2 rounded-xl border border-beige-200 bg-ivory-50 text-xs sm:text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500"
                    >
                </div>
            </div>

            <div>
                <label for="inquiry-message" class="block text-sm font-semibold text-charcoal-900 mb-1.5">Your Message to the Owner</label>
                <textarea
                    id="inquiry-message"
                    name="message"
                    rows="4"
                    required
                    autofocus
                    placeholder="Hi! I'm interested in viewing this boarding house and confirming open bedspaces or single rooms..."
                    class="w-full rounded-xl border border-beige-200 bg-ivory-50 px-4 py-3 text-sm text-charcoal-900 placeholder:text-taupe-400 focus:border-gold-500 focus:ring-gold-500 transition"
                ></textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2 border-t border-beige-100">
                <button type="button" data-close-dialog class="px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm font-semibold text-charcoal-800 hover:bg-cream-100 min-h-[44px] transition active:scale-95">
                    Cancel
                </button>
                <button type="submit" class="qs-shine qs-btn-gold inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm shadow-sm min-h-[44px]">
                    <x-icon name="send" class="w-4 h-4" />
                    <span>Send Inquiry</span>
                </button>
            </div>
        </form>
    </div>
</dialog>
