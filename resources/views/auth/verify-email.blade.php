<x-guest-layout title="Verify Email — MindoroStay">
    <div class="min-h-[82vh] flex items-center justify-center p-5 sm:p-6 bg-ivory-100">
        <div class="w-full max-w-md space-y-6 qs-hero-anim" style="--qs-delay: 20ms">
            <div class="hidden lg:block text-center">
                <a href="{{ route('home') }}" class="inline-block rounded-lg"><x-brand-logo size="lg" /></a>
            </div>

            <div class="qs-card qs-spotlight p-6 sm:p-8 space-y-5">
                <div>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-cream-100 border border-beige-200 text-[11px] font-bold uppercase tracking-wider text-gold-700 mb-2">
                        <x-icon name="mail" class="w-3.5 h-3.5" />
                        <span>Email Confirmation</span>
                    </span>
                    <h1 class="font-display text-2xl font-extrabold text-charcoal-900">Verify your email address</h1>
                    <p class="text-sm text-taupe-500 mt-1.5 leading-relaxed">
                        Thanks for signing up! Click the verification link sent to your inbox, or request a new link below.
                    </p>
                </div>

                @if (session('status') == 'verification-link-sent')
                    <div role="status" class="p-3.5 rounded-xl bg-success-50 border border-success-200 text-success-800 text-sm font-medium">
                        A new verification link has been sent to the email address you provided during registration.
                    </div>
                @endif

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-2">
                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf
                        <button type="submit" class="qs-shine qs-btn-gold w-full sm:w-auto min-h-[44px] px-5 py-2.5 rounded-full text-sm shadow-sm">
                            Resend Verification Email
                        </button>
                    </form>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="qs-btn-cream w-full sm:w-auto min-h-[44px] px-4 py-2.5 rounded-full text-sm">
                            Sign Out
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
