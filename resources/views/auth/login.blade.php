<x-guest-layout title="Sign In — QuickStay">
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-12">
        {{-- Left Visual Showcase --}}
        <div class="hidden lg:flex lg:col-span-6 bg-forest-950 text-white p-12 flex-col justify-between relative overflow-hidden qs-spotlight">
            <div class="absolute inset-0">
                <img src="/images/properties/studio-bgc.jpg" alt="" class="w-full h-full object-cover opacity-30">
                <div class="absolute inset-0 bg-gradient-to-t from-forest-950 via-forest-950/80 to-forest-950/60"></div>
                <div class="absolute -bottom-24 -left-24 w-96 h-96 rounded-full bg-moss-500/20 blur-3xl qs-orb-slow"></div>
            </div>

            <div class="relative z-10 qs-hero-anim" style="--qs-delay: 0ms">
                <a href="{{ route('home') }}">
                    <x-brand-logo :dark="true" size="lg" />
                </a>
            </div>

            <div class="relative z-10 max-w-lg space-y-6 qs-hero-anim" style="--qs-delay: 80ms">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-xs font-semibold text-moss-400">
                    <span class="qs-beacon bg-moss-400" aria-hidden="true"></span>
                    <span>Trusted Boarding & Co-Living Platform</span>
                </div>
                <h1 class="text-4xl font-extrabold leading-tight">
                    Welcome back to your stay workspace.
                </h1>
                <p class="text-forest-100/85 text-base leading-relaxed">
                    Sign in to unlock exact unit addresses, compare verified stays, reply to renter inquiries, or review new host submissions.
                </p>

                <div class="qs-levitate p-4 rounded-2xl bg-forest-900/90 border border-forest-700/70 backdrop-blur-md">
                    <div class="flex items-center justify-between text-xs text-moss-400 font-semibold uppercase tracking-wider mb-2">
                        <span>Featured Listing</span>
                        <span>5.0 ★ Verified</span>
                    </div>
                    <div class="font-bold text-white">Uptown Parkview Sunlit Studio — BGC</div>
                    <div class="text-sm text-forest-200 mt-0.5">₱18,500/mo • 200Mbps Fiber • Keyless Access</div>
                </div>
            </div>

            <div class="relative z-10 text-xs text-forest-200/70">
                © {{ date('Y') }} QuickStay • Verified Urban Living
            </div>
        </div>

        {{-- Right Sign-In Form --}}
        <div class="lg:col-span-6 flex items-center justify-center p-5 sm:p-10 lg:p-14 bg-ivory-100">
            <div class="w-full max-w-md space-y-6 qs-hero-anim" style="--qs-delay: 40ms">
                <div class="lg:hidden flex items-center justify-between">
                    <a href="{{ route('home') }}"><x-brand-logo /></a>
                    <span class="px-2.5 py-1 rounded-full bg-forest-50 border border-forest-200 text-[11px] font-semibold text-forest-700">Member Access</span>
                </div>

                <div class="qs-card p-6 sm:p-9 space-y-6">
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-bold text-forest-900">Sign In</h1>
                        <p class="text-sm text-slate-600 mt-1">Enter your credentials or tap a quick demo role below.</p>
                    </div>

                    @if (session('status'))
                        <div role="status" class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm font-medium">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div role="alert" class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-sm">
                            <span class="font-semibold">Sign in failed:</span> {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" class="space-y-4">
                        @csrf

                        <div>
                            <label for="email" class="block text-sm font-semibold text-forest-900 mb-1.5">Email address</label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                autocomplete="email"
                                autocorrect="off"
                                autocapitalize="none"
                                spellcheck="false"
                                placeholder="you@example.com"
                                class="w-full min-h-[46px] px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-forest-900 placeholder:text-slate-400 focus:border-forest-600 focus:ring-forest-600 transition"
                            >
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label for="password" class="block text-sm font-semibold text-forest-900">Password</label>
                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}" class="text-xs font-semibold text-forest-700 hover:text-forest-900 hover:underline">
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
                                    placeholder="••••••••"
                                    class="w-full min-h-[46px] px-4 pr-16 py-2.5 rounded-xl border border-slate-300 bg-white text-forest-900 placeholder:text-slate-400 focus:border-forest-600 focus:ring-forest-600 transition"
                                >
                                <button
                                    type="button"
                                    data-toggle-password="password"
                                    aria-pressed="false"
                                    aria-label="Show password"
                                    class="absolute right-2 top-1/2 -translate-y-1/2 px-2.5 py-1 rounded-lg text-xs font-semibold text-slate-600 hover:text-forest-900 hover:bg-ivory-100 active:scale-95 transition"
                                >
                                    <span data-toggle-label>Show</span>
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-1">
                            <label for="remember_me" class="inline-flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
                                <input id="remember_me" type="checkbox" name="remember" class="rounded border-slate-300 text-forest-700 focus:ring-forest-600">
                                <span>Remember me</span>
                            </label>
                        </div>

                        <button type="submit" class="qs-shine w-full min-h-[48px] py-3 px-4 rounded-xl bg-forest-700 hover:bg-forest-800 text-white font-semibold text-sm shadow-sm transition active:scale-[0.98]">
                            Sign In to QuickStay
                        </button>
                    </form>

                    {{-- Interactive Role Switcher Demo Helper --}}
                    <div class="pt-4 border-t border-slate-100 space-y-2.5">
                        <div class="flex items-center justify-between gap-2 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            <span>Quick Demo Accounts</span>
                            <code class="font-mono text-forest-800 bg-ivory-100 px-2 py-0.5 rounded">pw: secret</code>
                        </div>
                        <div class="grid grid-cols-3 gap-2">
                            <button type="button" data-demo-email="renter@example.com" data-demo-label="Renter Hub unlocked" class="demo-fill-btn px-3 py-2.5 rounded-xl border border-slate-200 bg-ivory-100 hover:bg-forest-50 hover:border-forest-300 text-xs font-semibold text-forest-900 transition active:scale-95">
                                Renter
                            </button>
                            <button type="button" data-demo-email="owner@example.com" data-demo-label="Host Portfolio unlocked" class="demo-fill-btn px-3 py-2.5 rounded-xl border border-slate-200 bg-ivory-100 hover:bg-forest-50 hover:border-forest-300 text-xs font-semibold text-forest-900 transition active:scale-95">
                                Owner
                            </button>
                            <button type="button" data-demo-email="admin@example.com" data-demo-label="Admin Desk unlocked" class="demo-fill-btn px-3 py-2.5 rounded-xl border border-slate-200 bg-ivory-100 hover:bg-forest-50 hover:border-forest-300 text-xs font-semibold text-forest-900 transition active:scale-95">
                                Admin
                            </button>
                        </div>
                        <p id="demoRoleStatus" class="hidden text-xs font-semibold text-forest-700 bg-forest-50 border border-forest-200 rounded-xl px-3 py-2"></p>
                    </div>

                    <p class="text-center text-sm text-slate-600">
                        Don't have an account?
                        <a href="{{ route('register') }}" class="font-semibold text-forest-700 hover:text-forest-900 hover:underline">Create an account</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('.demo-fill-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.demo-fill-btn').forEach((b) => b.classList.remove('ring-2', 'ring-forest-600', 'bg-forest-50'));
                btn.classList.add('ring-2', 'ring-forest-600', 'bg-forest-50');
                document.getElementById('email').value = btn.getAttribute('data-demo-email');
                document.getElementById('password').value = 'secret';
                const statusEl = document.getElementById('demoRoleStatus');
                if (statusEl) {
                    statusEl.textContent = `✓ ${btn.getAttribute('data-demo-label')} — press Sign In to continue.`;
                    statusEl.classList.remove('hidden');
                }
                if (typeof window.qsToast === 'function') {
                    window.qsToast(`${btn.textContent.trim()} credentials ready`);
                }
            });
        });
    </script>
</x-guest-layout>
