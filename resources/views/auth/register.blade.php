<x-guest-layout title="Create Account — QuickStay">
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-12">
        {{-- Left Visual Panel --}}
        <div class="hidden lg:flex lg:col-span-5 bg-forest-950 text-white p-12 flex-col justify-between relative overflow-hidden qs-spotlight">
            <div class="absolute inset-0">
                <img src="/images/properties/villa-cebu.jpg" alt="" class="w-full h-full object-cover opacity-30">
                <div class="absolute inset-0 bg-gradient-to-t from-forest-950 via-forest-950/80 to-forest-950/60"></div>
                <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-moss-500/20 blur-3xl qs-orb-slow"></div>
            </div>

            <div class="relative z-10 qs-hero-anim" style="--qs-delay: 0ms">
                <a href="{{ route('home') }}"><x-brand-logo :dark="true" size="lg" /></a>
            </div>

            <div class="relative z-10 space-y-6 qs-hero-anim" style="--qs-delay: 80ms">
                <h1 class="text-4xl font-extrabold leading-tight">
                    Start your QuickStay journey in under two minutes.
                </h1>
                <p class="text-forest-100/85 text-base leading-relaxed">
                    Whether you're searching for a secure student dorm near campus or listing boutique apartments for young professionals, QuickStay keeps every conversation and verification transparent.
                </p>

                <ul class="space-y-3 text-sm text-forest-100">
                    <li class="flex items-center gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-moss-600/30 text-moss-400 flex items-center justify-center text-xs font-bold">✓</span>
                        <span>Direct messaging between renters & property owners</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-moss-600/30 text-moss-400 flex items-center justify-center text-xs font-bold">✓</span>
                        <span>Government ID review for every property host</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-moss-600/30 text-moss-400 flex items-center justify-center text-xs font-bold">✓</span>
                        <span>Live availability badges & verified resident ratings</span>
                    </li>
                </ul>
            </div>

            <div class="relative z-10 text-xs text-forest-200/70">
                © {{ date('Y') }} QuickStay
            </div>
        </div>

        {{-- Right Registration Form --}}
        <div class="lg:col-span-7 flex items-center justify-center p-5 sm:p-10 lg:p-12 bg-ivory-100">
            <div class="w-full max-w-xl qs-hero-anim" style="--qs-delay: 40ms">
                <div class="lg:hidden mb-5 flex items-center justify-between">
                    <a href="{{ route('home') }}"><x-brand-logo /></a>
                    <span class="px-2.5 py-1 rounded-full bg-forest-50 border border-forest-200 text-[11px] font-semibold text-forest-700">Free Signup</span>
                </div>

                <div class="qs-card p-6 sm:p-9 space-y-6">
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-bold text-forest-900">Create your account</h1>
                        <p class="text-sm text-slate-600 mt-1">Choose whether you are looking for a stay or hosting properties.</p>
                    </div>

                    @if ($errors->any())
                        <div role="alert" class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-sm">
                            <ul class="list-disc list-inside space-y-0.5">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @php
                        $defaultRole = old('role', request('role') === 'owner' ? 'owner' : 'renter');
                    @endphp

                    <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" class="space-y-5">
                        @csrf

                        {{-- Interactive Role Picker Cards --}}
                        <fieldset>
                            <legend class="block text-sm font-semibold text-forest-900 mb-2">I want to join as</legend>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <label class="relative flex items-start gap-3 p-4 rounded-2xl border-2 cursor-pointer transition bg-white hover:border-forest-400 has-[:checked]:border-forest-700 has-[:checked]:bg-forest-50 has-[:checked]:shadow-sm active:scale-[0.98]">
                                    <input type="radio" name="role" value="renter" class="mt-1 text-forest-700 focus:ring-forest-600" @checked($defaultRole === 'renter') required>
                                    <span>
                                        <span class="block font-bold text-sm text-forest-900">Renter</span>
                                        <span class="block text-xs text-slate-600 mt-0.5">Unlock exact addresses, chat hosts & rate stays.</span>
                                    </span>
                                </label>

                                <label class="relative flex items-start gap-3 p-4 rounded-2xl border-2 cursor-pointer transition bg-white hover:border-forest-400 has-[:checked]:border-forest-700 has-[:checked]:bg-forest-50 has-[:checked]:shadow-sm active:scale-[0.98]">
                                    <input type="radio" name="role" value="owner" class="mt-1 text-forest-700 focus:ring-forest-600" @checked($defaultRole === 'owner') required>
                                    <span>
                                        <span class="block font-bold text-sm text-forest-900">Property Owner</span>
                                        <span class="block text-xs text-slate-600 mt-0.5">Publish listings, track slots & reply to renters.</span>
                                    </span>
                                </label>
                            </div>
                        </fieldset>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="name" class="block text-sm font-semibold text-forest-900 mb-1.5">Full Name</label>
                                <input id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name" placeholder="Juan Dela Cruz"
                                    class="w-full min-h-[46px] px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-forest-900 focus:border-forest-600 focus:ring-forest-600">
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-semibold text-forest-900 mb-1.5">Email Address</label>
                                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" autocorrect="off" autocapitalize="none" spellcheck="false" placeholder="juan@example.com"
                                    class="w-full min-h-[46px] px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-forest-900 focus:border-forest-600 focus:ring-forest-600">
                            </div>
                        </div>

                        {{-- Owner-only ID & Phone Verification Fields --}}
                        <div id="owner-fields" class="{{ $defaultRole === 'owner' ? 'grid' : 'hidden' }} grid-cols-1 sm:grid-cols-2 gap-4 p-4 rounded-2xl bg-ivory-100 border border-ivory-200 transition">
                            <div>
                                <label for="phone" class="block text-sm font-semibold text-forest-900 mb-1.5">Contact Phone</label>
                                <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" placeholder="+63 917 000 0000"
                                    class="w-full min-h-[46px] px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-forest-900 focus:border-forest-600 focus:ring-forest-600">
                            </div>

                            <div>
                                <label for="valid_id" class="block text-sm font-semibold text-forest-900 mb-1.5">Government ID (JPG, PNG, PDF)</label>
                                <input id="valid_id" name="valid_id" type="file" accept="image/*,.pdf"
                                    class="w-full min-h-[46px] px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs text-slate-700 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-forest-50 file:text-forest-800 hover:file:bg-forest-100">
                                <div id="validIdMeta" class="text-[11px] font-semibold text-forest-700 mt-1 hidden"></div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-1.5">
                                    <label for="reg-password" class="block text-sm font-semibold text-forest-900">Password</label>
                                    <span id="pwStrengthLabel" class="text-[11px] font-bold text-slate-500">Min. 8 chars</span>
                                </div>
                                <div class="relative">
                                    <input id="reg-password" name="password" type="password" required minlength="8" autocomplete="new-password" placeholder="Min. 8 characters"
                                        class="w-full min-h-[46px] px-4 pr-16 py-2.5 rounded-xl border border-slate-300 bg-white text-forest-900 focus:border-forest-600 focus:ring-forest-600">
                                    <button type="button" data-toggle-password="reg-password" aria-pressed="false" aria-label="Show password"
                                        class="absolute right-2 top-1/2 -translate-y-1/2 px-2.5 py-1 rounded-lg text-xs font-semibold text-slate-600 hover:text-forest-900">
                                        <span data-toggle-label>Show</span>
                                    </button>
                                </div>
                                <div class="grid grid-cols-4 gap-1 mt-1.5" aria-hidden="true">
                                    <span data-pw-bar="1" class="h-1 rounded-full bg-slate-200 transition-colors"></span>
                                    <span data-pw-bar="2" class="h-1 rounded-full bg-slate-200 transition-colors"></span>
                                    <span data-pw-bar="3" class="h-1 rounded-full bg-slate-200 transition-colors"></span>
                                    <span data-pw-bar="4" class="h-1 rounded-full bg-slate-200 transition-colors"></span>
                                </div>
                            </div>

                            <div>
                                <div class="flex items-center justify-between gap-2 mb-1.5">
                                    <label for="password_confirmation" class="block text-sm font-semibold text-forest-900">Confirm Password</label>
                                    <span id="pwMatchLabel" class="text-[11px] font-semibold text-slate-400"></span>
                                </div>
                                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" placeholder="Repeat password"
                                    class="w-full min-h-[46px] px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-forest-900 focus:border-forest-600 focus:ring-forest-600">
                            </div>
                        </div>

                        <div class="pt-2 flex flex-col sm:flex-row items-center justify-between gap-4">
                            <a href="{{ route('login') }}" class="text-sm font-semibold text-forest-700 hover:text-forest-900 hover:underline">
                                Already registered? Sign in
                            </a>
                            <button type="submit" class="qs-shine w-full sm:w-auto min-h-[48px] px-7 py-3 rounded-xl bg-forest-700 hover:bg-forest-800 text-white font-semibold text-sm shadow-sm transition active:scale-[0.98]">
                                Create Account
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const roleInputs = document.querySelectorAll('input[name="role"]');
            const ownerFields = document.getElementById('owner-fields');
            const phoneInput = document.getElementById('phone');
            const idInput = document.getElementById('valid_id');
            const idMeta = document.getElementById('validIdMeta');

            function syncRoleFields() {
                const selected = document.querySelector('input[name="role"]:checked')?.value;
                const isOwner = selected === 'owner';
                ownerFields.classList.toggle('hidden', !isOwner);
                ownerFields.classList.toggle('grid', isOwner);
                if (phoneInput) phoneInput.required = isOwner;
                if (idInput) idInput.required = isOwner;
            }

            roleInputs.forEach((input) => input.addEventListener('change', syncRoleFields));
            syncRoleFields();

            idInput?.addEventListener('change', () => {
                const file = idInput.files?.[0];
                if (file && idMeta) {
                    const kb = Math.max(1, Math.round(file.size / 1024));
                    idMeta.textContent = `✓ Attached: ${file.name} (${kb} KB)`;
                    idMeta.classList.remove('hidden');
                }
            });

            const pw = document.getElementById('reg-password');
            const pwConfirm = document.getElementById('password_confirmation');
            const pwLabel = document.getElementById('pwStrengthLabel');
            const pwMatch = document.getElementById('pwMatchLabel');
            const bars = document.querySelectorAll('[data-pw-bar]');

            function updatePwFeedback() {
                const val = pw?.value || '';
                let score = 0;
                if (val.length >= 6) score += 1;
                if (val.length >= 8) score += 1;
                if (/[A-Z]/.test(val) && /[0-9]/.test(val)) score += 1;
                if (/[^A-Za-z0-9]/.test(val) && val.length >= 10) score += 1;

                const colors = ['bg-rose-500', 'bg-amber-500', 'bg-emerald-500', 'bg-forest-700'];
                const labels = ['Too short', 'Fair', 'Good', 'Strong'];
                bars.forEach((bar, i) => {
                    bar.className = 'h-1 rounded-full transition-colors ' + (i < score ? colors[Math.max(0, score - 1)] : 'bg-slate-200');
                });
                if (pwLabel) {
                    pwLabel.textContent = val.length === 0 ? 'Min. 8 chars' : labels[Math.max(0, score - 1)];
                }
                if (pwMatch && pwConfirm) {
                    if (!pwConfirm.value) {
                        pwMatch.textContent = '';
                    } else if (pwConfirm.value === val) {
                        pwMatch.textContent = '✓ Match';
                        pwMatch.className = 'text-[11px] font-bold text-emerald-700';
                    } else {
                        pwMatch.textContent = 'Mismatch';
                        pwMatch.className = 'text-[11px] font-bold text-rose-600';
                    }
                }
            }
            pw?.addEventListener('input', updatePwFeedback);
            pwConfirm?.addEventListener('input', updatePwFeedback);
        });
    </script>
</x-guest-layout>
