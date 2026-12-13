<dialog id="guestAuthModal" class="qs-dialog" closedby="any" aria-labelledby="guestAuthModalTitle">
    <div class="p-6 sm:p-7 space-y-5">
        <div class="flex items-start justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-2xl bg-amber-50 border border-amber-200 text-amber-700 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <rect x="5" y="11" width="14" height="10" rx="2" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 11V7a4 4 0 118 0v4" />
                    </svg>
                </div>
                <div>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-forest-50 text-forest-700">
                        Member Feature
                    </span>
                    <h2 id="guestAuthModalTitle" data-dialog-title-target class="text-xl font-bold text-forest-900 mt-1">
                        Sign in to unlock full access
                    </h2>
                </div>
            </div>
            <button type="button" data-close-dialog aria-label="Close modal" class="w-9 h-9 rounded-full hover:bg-slate-100 text-slate-500 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <p data-dialog-subtitle-target class="text-sm text-slate-600 leading-relaxed">
            Guests can browse and scroll verified stay previews. Sign in or create a free account to unlock exact street addresses, full photo galleries, resident reviews, current housemates, and direct owner chat.
        </p>

        <ul class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs font-medium text-forest-900 bg-ivory-100 border border-ivory-200 rounded-2xl p-4">
            <li class="flex items-center gap-2">
                <span class="text-forest-600 font-bold">✓</span>
                <span>Message verified property owners</span>
            </li>
            <li class="flex items-center gap-2">
                <span class="text-forest-600 font-bold">✓</span>
                <span>Send viewing & booking inquiries</span>
            </li>
            <li class="flex items-center gap-2">
                <span class="text-forest-600 font-bold">✓</span>
                <span>See exact street address & rules</span>
            </li>
            <li class="flex items-center gap-2">
                <span class="text-forest-600 font-bold">✓</span>
                <span>Read & write verified reviews</span>
            </li>
        </ul>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-1">
            <a href="{{ route('login') }}" class="flex-1 min-h-[46px] px-5 py-2.5 rounded-xl bg-forest-700 hover:bg-forest-800 text-white text-sm font-semibold flex items-center justify-center shadow-sm transition">
                Sign In to Unlock
            </a>
            <a href="{{ route('register') }}" class="flex-1 min-h-[46px] px-5 py-2.5 rounded-xl border border-slate-300 hover:bg-ivory-100 text-forest-900 text-sm font-semibold flex items-center justify-center transition">
                Create Free Account
            </a>
        </div>
    </div>
</dialog>
