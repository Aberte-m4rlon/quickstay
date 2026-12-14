<x-guest-layout title="Forgot Password — MindoroStay">
    <div class="min-h-[82vh] flex items-center justify-center p-5 sm:p-6 bg-ivory-100">
        <div class="w-full max-w-md space-y-6 qs-hero-anim" style="--qs-delay: 20ms">
            <div class="hidden lg:block text-center">
                <a href="{{ route('home') }}" class="inline-block rounded-lg"><x-brand-logo size="lg" /></a>
            </div>

            <div class="qs-card qs-spotlight p-6 sm:p-8 space-y-5">
                <div>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-cream-100 border border-beige-200 text-[11px] font-bold uppercase tracking-wider text-gold-700 mb-2">
                        <x-icon name="key-round" class="w-3.5 h-3.5" />
                        <span>Account Recovery</span>
                    </span>
                    <h1 class="font-display text-2xl font-extrabold text-charcoal-900">Reset your password</h1>
                    <p class="text-sm text-taupe-500 mt-1">
                        Enter your account email and we will send you a password reset link.
                    </p>
                </div>

                @if (session('status'))
                    <div role="status" class="p-3.5 rounded-xl bg-success-50 border border-success-200 text-success-800 text-sm font-medium">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="email" class="block text-sm font-semibold text-charcoal-900 mb-1.5">Email address</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" placeholder="you@example.com"
                            class="w-full min-h-[46px] px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-2">
                        <a href="{{ route('login') }}" class="text-sm font-semibold text-charcoal-800 hover:text-gold-700 hover:underline min-h-[40px] inline-flex items-center gap-1.5">
                            <x-icon name="arrow-left" class="w-4 h-4 text-gold-600" />
                            <span>Back to Sign In</span>
                        </a>
                        <button type="submit" class="qs-shine qs-btn-gold min-h-[44px] px-5 py-2.5 rounded-full text-sm shadow-sm">
                            Send Reset Link
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
