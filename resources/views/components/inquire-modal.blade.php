<dialog id="inquireModal" class="qs-dialog" closedby="any" aria-labelledby="inquireModalTitle">
    <div class="p-6 sm:p-7">
        <div class="flex items-start justify-between gap-3">
            <div>
                <h1 id="inquireModalTitle" data-dialog-title-target class="text-xl font-bold text-forest-900">Send Inquiry</h1>
                <p data-dialog-subtitle-target class="text-xs font-medium text-forest-600 mt-1"></p>
            </div>
            <button type="button" data-close-dialog aria-label="Close modal" class="w-9 h-9 rounded-xl bg-ivory-100 hover:bg-ivory-200 text-forest-900 flex items-center justify-center transition">✕</button>
        </div>

        <form method="POST" action="" class="mt-5 space-y-4">
            @csrf
            <div>
                <label for="inquiry-message" class="block text-sm font-semibold text-forest-900 mb-1.5">Your Message to the Owner</label>
                <textarea
                    id="inquiry-message"
                    name="message"
                    rows="4"
                    required
                    autofocus
                    placeholder="Hi! I'm interested in viewing this unit and checking move-in availability..."
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-forest-900 focus:border-forest-600 focus:ring-forest-600"
                ></textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="button" data-close-dialog class="px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-700 hover:bg-slate-50 min-h-[44px] transition active:scale-95">
                    Cancel
                </button>
                <button type="submit" class="qs-shine px-5 py-2.5 rounded-xl bg-forest-700 hover:bg-forest-800 text-white text-sm font-semibold shadow-sm min-h-[44px] transition active:scale-95">
                    Send Inquiry
                </button>
            </div>
        </form>
    </div>
</dialog>
