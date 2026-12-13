<x-guest-layout title="Forgot Password — QuickStay">
    <div class="min-h-screen flex items-center justify-center p-5 sm:p-6 bg-ivory-100">
        <div class="w-full max-w-md space-y-6 qs-hero-anim" style="--qs-delay: 20ms">
            <div class="text-center">
                <a href="{{ route('home') }}" class="inline-block rounded-lg"><x-brand-logo size="lg" /></a>
            </div>

            <div class="qs-card qs-spotlight p-6 sm:p-8 space-y-5">
                <div>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-forest-50 border border-forest-200 text-[11px] font-semibold text-forest-700 mb-2">
                        Account Recovery
                    </span>
                    <h1 class="text-2xl font-bold text-forest-900">Reset your password</h1>
                    <p class="text-sm text-slate-600 mt-1">
                        Enter your account email and we will send you a password reset link.
                    </p>
                </div>

                @if (session('status'))
                    <div role="status" class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm font-medium">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="email" class="block text-sm font-semibold text-forest-900 mb-1.5">Email address</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" placeholder="you@example.com"
                            class="w-full min-h-[46px] px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-forest-900 focus:border-forest-600 focus:ring-forest-600">
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-2">
                        <a href="{{ route('login') }}" class="text-sm font-semibold text-forest-700 hover:text-forest-900 hover:underline min-h-[40px] inline-flex items-center">← Back to Sign In</a>
                        <button type="submit" class="qs-shine min-h-[44px] px-5 py-2.5 rounded-xl bg-forest-700 hover:bg-forest-800 text-white text-sm font-semibold shadow-sm transition active:scale-95">
                            Send Reset Link
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
