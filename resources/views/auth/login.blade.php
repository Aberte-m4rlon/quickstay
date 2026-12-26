<x-guest-layout title="Sign In — QuickStay">
    <div class="lg:min-h-screen grid grid-cols-1 lg:grid-cols-12">
        {{-- Left Visual Showcase --}}
        <div class="hidden lg:flex lg:col-span-6 bg-charcoal-950 text-ivory-100 p-12 flex-col justify-between relative overflow-hidden">
            <div class="absolute inset-0">
                <img src="/images/hero-luxury-stay.png" alt="QuickStay Boarding Residence" class="w-full h-full object-cover opacity-35">
                <div class="absolute inset-0 bg-gradient-to-t from-charcoal-950 via-charcoal-950/75 to-charcoal-950/55"></div>
            </div>

            <div class="relative z-10 qs-hero-anim" style="--qs-delay: 0ms">
                <a href="{{ route('home') }}">
                    <x-brand-logo :dark="true" size="lg" />
                </a>
            </div>

            <div class="relative z-10 max-w-lg space-y-6 qs-hero-anim" style="--qs-delay: 80ms">
                <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-charcoal-900/90 border border-gold-400/40 text-xs font-semibold text-gold-300">
                    <span class="qs-beacon bg-gold-400 shrink-0" aria-hidden="true"></span>
                    <span>Oriental Mindoro Boarding House Platform</span>
                </div>
                <h1 class="font-display text-4xl font-extrabold leading-tight text-white">
                    Welcome back to your <span class="text-gold-400">QuickStay</span> account.
                </h1>
                <p class="text-ivory-200/85 text-base leading-relaxed">
                    Sign in to reveal exact boarding house map pins &amp; street directions, inspect full photo galleries, chat landlords, or moderate new host submissions.
                </p>

                <div class="p-4 rounded-2xl bg-charcoal-900/90 border border-gold-500/30 shadow-elevated">
                    <div class="flex items-center justify-between text-xs text-gold-400 font-semibold uppercase tracking-wider mb-1.5">
                        <span class="inline-flex items-center gap-1.5">
                            <x-icon name="shield-check" class="w-3.5 h-3.5" />
                            <span>Featured Boarding House</span>
                        </span>
                        <span class="inline-flex items-center gap-1">
                            <x-icon name="star" class="w-3.5 h-3.5 fill-gold-400" />
                            <span>Verified</span>
                        </span>
                    </div>
                    <div class="font-bold text-white">Ibaba East Scholar&rsquo;s Boarding House — Calapan City</div>
                    <div class="text-sm text-ivory-200/80 mt-0.5">₱3,800/mo &bull; Free Wi-Fi &bull; Near DWCC &amp; Market</div>
                </div>
            </div>

            <div class="relative z-10 text-xs text-taupe-400">
                &copy; {{ date('Y') }} QuickStay &bull; Oriental Mindoro Boarding Houses
            </div>
        </div>

        {{-- Right Sign-In Form --}}
        <div class="lg:col-span-6 flex items-start lg:items-center justify-center p-4 py-6 sm:p-10 lg:p-14 bg-ivory-100">
            <div class="w-full max-w-md space-y-6 qs-hero-anim" style="--qs-delay: 40ms">
                <div class="qs-card qs-spotlight p-6 sm:p-9 space-y-6">
                    <div>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-cream-100 border border-beige-200 text-[11px] font-bold uppercase tracking-wider text-gold-700 mb-2">
                            Member Access
                        </span>
                        <h1 class="font-display text-2xl sm:text-3xl font-extrabold text-charcoal-900">Sign In</h1>
                        <p class="text-sm text-taupe-500 mt-1">
                            @if(!app()->environment('production'))
                                Enter your credentials or select a local test role below.
                            @else
                                Enter your email and password to access your QuickStay account.
                            @endif
                        </p>
                    </div>

                    @if (session('status'))
                        <div role="status" class="p-3.5 rounded-xl bg-success-50 border border-success-200 text-success-800 text-sm font-medium flex items-center gap-2">
                            <x-icon name="check-circle-2" class="w-4 h-4 text-success-600" />
                            <span>{{ session('status') }}</span>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div role="alert" class="p-3.5 rounded-xl bg-danger-50 border border-danger-200 text-danger-800 text-sm flex items-start gap-2">
                            <x-icon name="alert-circle" class="w-4 h-4 text-danger-600 mt-0.5" />
                            <span><strong class="font-semibold">Sign in failed:</strong> {{ $errors->first() }}</span>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" class="space-y-4">
                        @csrf

                        <div>
                            <label for="email" class="block text-sm font-semibold text-charcoal-900 mb-1.5">Email address</label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                autocomplete="username"
                                enterkeyhint="next"
                                autocorrect="off"
                                autocapitalize="none"
                                spellcheck="false"
                                placeholder="you@example.com"
                                class="w-full min-h-[46px] px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-charcoal-900 placeholder:text-taupe-400 focus:border-gold-500 focus:ring-gold-500 transition"
                            >
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label for="password" class="block text-sm font-semibold text-charcoal-900">Password</label>
                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}" class="text-xs font-semibold text-gold-700 hover:text-charcoal-900 hover:underline">
                                        Forgot password?
                                    </a>
                                @endif
                            </div>
                            <div class="relative">
                                <input
                                    id="password"
                                    name="password"
                                    type="password"
                                    required
                                    autocomplete="current-password"
                                    enterkeyhint="done"
                                    placeholder="••••••••"
                                    class="w-full min-h-[46px] px-4 pr-12 py-2.5 rounded-xl border border-beige-200 bg-white text-charcoal-900 placeholder:text-taupe-400 focus:border-gold-500 focus:ring-gold-500 transition"
                                >
                                <button
                                    type="button"
                                    data-toggle-password="password"
                                    aria-pressed="false"
                                    aria-label="Show password"
                                    class="absolute right-2.5 top-1/2 -translate-y-1/2 w-8 h-8 rounded-lg flex items-center justify-center text-taupe-500 hover:text-charcoal-900 hover:bg-cream-100 transition"
                                >
                                    <span data-eye-open><x-icon name="eye" class="w-4 h-4" /></span>
                                    <span data-eye-closed class="hidden"><x-icon name="eye-off" class="w-4 h-4" /></span>
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-1">
                            <label for="remember_me" class="inline-flex items-center gap-2 text-sm text-charcoal-700 cursor-pointer">
                                <input id="remember_me" type="checkbox" name="remember" class="rounded border-beige-300 text-gold-600 focus:ring-gold-500">
                                <span>Remember me</span>
                            </label>
                        </div>

                        <button type="submit" class="qs-shine qs-btn-gold w-full min-h-[48px] py-3 px-4 rounded-full text-sm shadow-sm flex items-center justify-center gap-2">
                            <span>Sign In to QuickStay</span>
                            <x-icon name="arrow-right" class="w-4 h-4" />
                        </button>
                    </form>

                    @if(!app()->environment('production'))
                        {{-- Local Dev Role Helper (Hidden in Production) --}}
                        <div class="pt-4 border-t border-beige-100 space-y-2.5">
                            <div class="flex items-center justify-between gap-2 text-xs font-bold uppercase tracking-wider text-taupe-500">
                                <span>Local Test Accounts</span>
                                <code class="font-mono text-charcoal-900 bg-cream-100 border border-beige-200 px-2 py-0.5 rounded">pw: secret</code>
                            </div>
                            <div class="grid grid-cols-3 gap-2">
                                <button type="button" data-demo-email="renter@example.com" data-demo-label="Renter Hub ready" class="demo-fill-btn px-3 py-2.5 rounded-xl border border-beige-200 bg-ivory-100 hover:bg-cream-100 text-xs font-semibold text-charcoal-900 transition active:scale-95">
                                    Renter
                                </button>
                                <button type="button" data-demo-email="owner@example.com" data-demo-label="Host Portfolio ready" class="demo-fill-btn px-3 py-2.5 rounded-xl border border-beige-200 bg-ivory-100 hover:bg-cream-100 text-xs font-semibold text-charcoal-900 transition active:scale-95">
                                    Owner
                                </button>
                                <button type="button" data-demo-email="admin@example.com" data-demo-label="Admin Desk ready" class="demo-fill-btn px-3 py-2.5 rounded-xl border border-beige-200 bg-ivory-100 hover:bg-cream-100 text-xs font-semibold text-charcoal-900 transition active:scale-95">
                                    Admin
                                </button>
                            </div>
                            <p id="demoRoleStatus" class="hidden text-xs font-semibold text-success-700 bg-success-50 border border-success-200 rounded-xl px-3 py-2"></p>
                        </div>
                    @endif

                    <p class="text-center text-sm text-taupe-500">
                        Don't have an account?
                        <a href="{{ route('register') }}" class="font-bold text-charcoal-900 hover:text-gold-700 underline decoration-gold-400 whitespace-nowrap">Create a free account</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    @if(!app()->environment('production'))
        <script>
            document.querySelectorAll('.demo-fill-btn').forEach((btn) => {
                btn.addEventListener('click', () => {
                    document.querySelectorAll('.demo-fill-btn').forEach((b) => b.classList.remove('ring-2', 'ring-gold-500', 'bg-gold-50'));
                    btn.classList.add('ring-2', 'ring-gold-500', 'bg-gold-50');
                    document.getElementById('email').value = btn.getAttribute('data-demo-email');
                    document.getElementById('password').value = 'secret';
                    const statusEl = document.getElementById('demoRoleStatus');
                    if (statusEl) {
                        statusEl.textContent = `${btn.getAttribute('data-demo-label')} — press Sign In to continue.`;
                        statusEl.classList.remove('hidden');
                    }
                    if (typeof window.qsToast === 'function') {
                        window.qsToast(`${btn.textContent.trim()} credentials loaded`);
                    }
                });
            });
        </script>
    @endif
</x-guest-layout>
