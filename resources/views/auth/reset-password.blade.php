<x-guest-layout title="Set New Password — QuickStay">
    <div class="min-h-screen flex items-center justify-center p-5 sm:p-6 bg-ivory-100">
        <div class="w-full max-w-md space-y-6 qs-hero-anim" style="--qs-delay: 20ms">
            <div class="text-center">
                <a href="{{ route('home') }}" class="inline-block rounded-lg"><x-brand-logo size="lg" /></a>
            </div>

            <div class="qs-card qs-spotlight p-6 sm:p-8 space-y-5" x-data="{ pw: '', confirm: '' }">
                <div>
                    <h1 class="text-2xl font-bold text-forest-900">Choose a new password</h1>
                    <p class="text-sm text-slate-600 mt-1">Enter your email and set a strong new password below.</p>
                </div>

                <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="token" value="{{ $request->route('token') }}">

                    <div>
                        <label for="email" class="block text-sm font-semibold text-forest-900 mb-1.5">Email Address</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username"
                            class="w-full min-h-[46px] px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-forest-900 focus:border-forest-600 focus:ring-forest-600">
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div>
                        <label for="reset-password" class="block text-sm font-semibold text-forest-900 mb-1.5">New Password</label>
                        <div class="relative">
                            <input id="reset-password" type="password" name="password" x-model="pw" required autocomplete="new-password"
                                class="w-full min-h-[46px] px-4 pr-16 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-forest-900 focus:border-forest-600 focus:ring-forest-600">
                            <button type="button" data-toggle-password="reset-password" aria-pressed="false" aria-label="Show password"
                                class="absolute right-2 top-1/2 -translate-y-1/2 px-2.5 py-1 rounded-lg text-xs font-semibold text-slate-600 hover:text-forest-900">
                                <span data-toggle-label>Show</span>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div>
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <label for="password_confirmation" class="block text-sm font-semibold text-forest-900">Confirm Password</label>
                            <span x-show="pw.length > 0 && confirm.length > 0" x-cloak class="text-xs font-semibold"
                                  :class="pw === confirm ? 'text-emerald-700' : 'text-rose-600'"
                                  x-text="pw === confirm ? '✓ Match' : 'Mismatch'"></span>
                        </div>
                        <input id="password_confirmation" type="password" name="password_confirmation" x-model="confirm" required autocomplete="new-password"
                            class="w-full min-h-[46px] px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-forest-900 focus:border-forest-600 focus:ring-forest-600">
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>

                    <button type="submit" class="qs-shine w-full min-h-[46px] py-2.5 px-5 rounded-xl bg-forest-700 hover:bg-forest-800 text-white text-sm font-semibold shadow-sm transition active:scale-[0.98]">
                        Reset Password
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
