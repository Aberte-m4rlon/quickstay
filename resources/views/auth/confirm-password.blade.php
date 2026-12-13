<x-guest-layout title="Confirm Password — QuickStay">
    <div class="min-h-screen flex items-center justify-center p-5 sm:p-6 bg-ivory-100">
        <div class="w-full max-w-md space-y-6 qs-hero-anim" style="--qs-delay: 20ms">
            <div class="text-center">
                <a href="{{ route('home') }}" class="inline-block rounded-lg"><x-brand-logo size="lg" /></a>
            </div>

            <div class="qs-card qs-spotlight p-6 sm:p-8 space-y-5">
                <div>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-50 border border-amber-200 text-[11px] font-semibold text-amber-800 mb-2">
                        Security Check
                    </span>
                    <h1 class="text-2xl font-bold text-forest-900">Confirm your password</h1>
                    <p class="text-sm text-slate-600 mt-1">
                        This is a secure area. Please confirm your current password before continuing.
                    </p>
                </div>

                <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="confirm-pw-input" class="block text-sm font-semibold text-forest-900 mb-1.5">Password</label>
                        <div class="relative">
                            <input id="confirm-pw-input" type="password" name="password" required autofocus autocomplete="current-password"
                                class="w-full min-h-[46px] px-4 pr-16 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-forest-900 focus:border-forest-600 focus:ring-forest-600">
                            <button type="button" data-toggle-password="confirm-pw-input" aria-pressed="false" aria-label="Show password"
                                class="absolute right-2 top-1/2 -translate-y-1/2 px-2.5 py-1 rounded-lg text-xs font-semibold text-slate-600 hover:text-forest-900">
                                <span data-toggle-label>Show</span>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <button type="submit" class="qs-shine w-full min-h-[46px] px-5 py-2.5 rounded-xl bg-forest-700 hover:bg-forest-800 text-white text-sm font-semibold shadow-sm transition active:scale-[0.98]">
                        Confirm &amp; Continue
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
