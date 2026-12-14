<x-guest-layout title="Confirm Password — MindoroStay">
    <div class="min-h-[82vh] flex items-center justify-center p-5 sm:p-6 bg-ivory-100">
        <div class="w-full max-w-md space-y-6 qs-hero-anim" style="--qs-delay: 20ms">
            <div class="hidden lg:block text-center">
                <a href="{{ route('home') }}" class="inline-block rounded-lg"><x-brand-logo size="lg" /></a>
            </div>

            <div class="qs-card qs-spotlight p-6 sm:p-8 space-y-5">
                <div>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-gold-50 border border-gold-200 text-[11px] font-bold uppercase tracking-wider text-gold-700 mb-2">
                        <x-icon name="shield" class="w-3.5 h-3.5" />
                        <span>Security Check</span>
                    </span>
                    <h1 class="font-display text-2xl font-extrabold text-charcoal-900">Confirm your password</h1>
                    <p class="text-sm text-taupe-500 mt-1">
                        This is a secure area. Please confirm your current password before continuing.
                    </p>
                </div>

                <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="confirm-pw-input" class="block text-sm font-semibold text-charcoal-900 mb-1.5">Password</label>
                        <div class="relative">
                            <input id="confirm-pw-input" type="password" name="password" required autofocus autocomplete="current-password"
                                class="w-full min-h-[46px] px-4 pr-12 py-2.5 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                            <button type="button" data-toggle-password="confirm-pw-input" aria-pressed="false" aria-label="Show password"
                                class="absolute right-2.5 top-1/2 -translate-y-1/2 w-8 h-8 rounded-lg flex items-center justify-center text-taupe-500 hover:text-charcoal-900 hover:bg-cream-100">
                                <span data-eye-open><x-icon name="eye" class="w-4 h-4" /></span>
                                <span data-eye-closed class="hidden"><x-icon name="eye-off" class="w-4 h-4" /></span>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <button type="submit" class="qs-shine qs-btn-gold w-full min-h-[46px] px-5 py-2.5 rounded-full text-sm shadow-sm">
                        Confirm &amp; Continue
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
