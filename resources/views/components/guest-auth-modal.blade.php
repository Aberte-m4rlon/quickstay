<dialog id="guestAuthModal" class="qs-dialog" closedby="any" aria-labelledby="guestAuthModalTitle">
    <div class="p-6 sm:p-7 space-y-5">
        <div class="flex items-start justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-11 h-11 rounded-2xl bg-gold-50 border border-gold-200 text-gold-600 flex items-center justify-center shrink-0">
                    <x-icon name="lock" class="w-5 h-5" />
                </div>
                <div class="min-w-0">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-cream-100 text-gold-700 border border-beige-200">
                        Member Feature
                    </span>
                    <h2 id="guestAuthModalTitle" data-dialog-title-target class="text-xl font-bold text-charcoal-900 mt-1">
                        Sign in to unlock full access
                    </h2>
                </div>
            </div>
            <button type="button" data-close-dialog aria-label="Close modal" class="w-9 h-9 rounded-full bg-cream-100 hover:bg-cream-200 text-charcoal-800 border border-beige-200 flex items-center justify-center shrink-0 transition">
                <x-icon name="x" class="w-4 h-4" />
            </button>
        </div>

        <p data-dialog-subtitle-target class="text-sm text-taupe-600 leading-relaxed">
            Guests can browse and scroll verified stay previews. Sign in or create a free account to unlock exact street addresses, full photo galleries, resident reviews, current housemates, and direct owner chat.
        </p>

        <ul class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs font-medium text-charcoal-900 bg-ivory-100 border border-beige-200 rounded-2xl p-4">
            <li class="flex items-center gap-2">
                <x-icon name="check-circle-2" class="w-4 h-4 text-success-600" />
                <span>Message verified property owners</span>
            </li>
            <li class="flex items-center gap-2">
                <x-icon name="check-circle-2" class="w-4 h-4 text-success-600" />
                <span>Send viewing &amp; booking inquiries</span>
            </li>
            <li class="flex items-center gap-2">
                <x-icon name="check-circle-2" class="w-4 h-4 text-success-600" />
                <span>See exact street address &amp; rules</span>
            </li>
            <li class="flex items-center gap-2">
                <x-icon name="check-circle-2" class="w-4 h-4 text-success-600" />
                <span>Read &amp; write verified reviews</span>
            </li>
        </ul>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-1">
            <a href="{{ route('login') }}" class="flex-1 min-h-[46px] px-5 py-2.5 rounded-xl qs-btn-gold qs-shine text-sm flex items-center justify-center gap-2 shadow-sm">
                <x-icon name="log-in" class="w-4 h-4" />
                <span>Sign In to Unlock</span>
            </a>
            <a href="{{ route('register') }}" class="flex-1 min-h-[46px] px-5 py-2.5 rounded-xl qs-btn-cream text-sm flex items-center justify-center gap-2">
                <x-icon name="user-plus" class="w-4 h-4" />
                <span>Create Free Account</span>
            </a>
        </div>
    </div>
</dialog>
