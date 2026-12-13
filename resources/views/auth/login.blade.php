<x-guest-layout title="Sign In — QuickStay">
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-12">
        {{-- Left Visual Showcase --}}
        <div class="hidden lg:flex lg:col-span-6 bg-forest-950 text-white p-12 flex-col justify-between relative overflow-hidden">
            <div class="absolute inset-0">
                <img src="/images/properties/studio-bgc.jpg" alt="" class="w-full h-full object-cover opacity-30">
                <div class="absolute inset-0 bg-gradient-to-t from-forest-950 via-forest-950/80 to-forest-950/60"></div>
            </div>

            <div class="relative z-10">
                <a href="{{ route('home') }}">
                    <x-brand-logo :dark="true" size="lg" />
                </a>
            </div>

            <div class="relative z-10 max-w-lg space-y-6">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-xs font-semibold text-moss-400">
                    Trusted Boarding & Co-Living Platform
                </div>
                <h1 class="text-4xl font-extrabold leading-tight">
                    Welcome back to your stay workspace.
                </h1>
                <p class="text-forest-100/85 text-base leading-relaxed">
                    Sign in to browse verified boarding residences, reply to renter inquiries, manage unit availability, or review new owner submissions.
                </p>

                <div class="p-4 rounded-2xl bg-forest-900/85 border border-forest-700/60 backdrop-blur-md">
                    <div class="flex items-center justify-between text-xs text-moss-400 font-semibold uppercase tracking-wider mb-2">
                        <span>Featured Listing</span>
                        <span>4.9 ★ Verified</span>
                    </div>
                    <div class="font-bold text-white">Uptown Parkview Sunlit Studio — BGC</div>
                    <div class="text-sm text-forest-200 mt-0.5">₱18,500/mo • 200Mbps Fiber • Keyless Access</div>
                </div>
            </div>

            <div class="relative z-10 text-xs text-forest-200/70">
                © {{ date('Y') }} QuickStay • Powered by Supabase PostgreSQL
            </div>
        </div>

        {{-- Right Sign-In Form --}}
        <div class="lg:col-span-6 flex items-center justify-center p-6 sm:p-10 lg:p-14 bg-ivory-100">
            <div class="w-full max-w-md space-y-7">
                <div class="lg:hidden">
                    <a href="{{ route('home') }}"><x-brand-logo /></a>
                </div>

                <div class="qs-card p-7 sm:p-9 space-y-6">
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-bold text-forest-900">Sign In</h1>
                        <p class="text-sm text-slate-600 mt-1">Enter your credentials to continue to your dashboard.</p>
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
                                class="w-full min-h-[46px] px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-forest-900 placeholder:text-slate-400 focus:border-forest-600 focus:ring-forest-600"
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
                                    class="w-full min-h-[46px] px-4 pr-16 py-2.5 rounded-xl border border-slate-300 bg-white text-forest-900 placeholder:text-slate-400 focus:border-forest-600 focus:ring-forest-600"
                                >
                                <button
                                    type="button"
                                    data-toggle-password="password"
                                    aria-pressed="false"
                                    aria-label="Show password"
                                    class="absolute right-2 top-1/2 -translate-y-1/2 px-2.5 py-1 rounded-lg text-xs font-semibold text-slate-600 hover:text-forest-900 hover:bg-ivory-100"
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

                        <button type="submit" class="w-full min-h-[48px] py-3 px-4 rounded-xl bg-forest-700 hover:bg-forest-800 text-white font-semibold text-sm shadow-sm transition">
                            Sign In to QuickStay
                        </button>
                    </form>

                    {{-- Quick Demo Role Fillers --}}
                    <div class="pt-4 border-t border-slate-100">
                        <div class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2.5">Quick Demo Accounts (password: <code class="font-mono text-forest-800">secret</code>)</div>
                        <div class="grid grid-cols-3 gap-2">
                            <button type="button" data-demo-email="renter@example.com" class="demo-fill-btn px-3 py-2 rounded-xl border border-slate-200 bg-ivory-100 hover:bg-forest-50 hover:border-forest-300 text-xs font-semibold text-forest-900 transition">
                                Renter
                            </button>
                            <button type="button" data-demo-email="owner@example.com" class="demo-fill-btn px-3 py-2 rounded-xl border border-slate-200 bg-ivory-100 hover:bg-forest-50 hover:border-forest-300 text-xs font-semibold text-forest-900 transition">
                                Owner
                            </button>
                            <button type="button" data-demo-email="admin@example.com" class="demo-fill-btn px-3 py-2 rounded-xl border border-slate-200 bg-ivory-100 hover:bg-forest-50 hover:border-forest-300 text-xs font-semibold text-forest-900 transition">
                                Admin
                            </button>
                        </div>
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
                document.getElementById('email').value = btn.getAttribute('data-demo-email');
                document.getElementById('password').value = 'secret';
                document.getElementById('email').focus();
            });
        });
    </script>
</x-guest-layout>
