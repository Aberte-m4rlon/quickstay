<x-guest-layout title="Create Account — QuickStay">
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-12">
        {{-- Left Visual Showcase --}}
        <div class="hidden lg:flex lg:col-span-5 bg-charcoal-950 text-ivory-100 p-12 flex-col justify-between relative overflow-hidden">
            <div class="absolute inset-0">
                <img src="/images/properties/villa-cebu.jpg" alt="QuickStay Verified Boarding House" class="w-full h-full object-cover opacity-30">
                <div class="absolute inset-0 bg-gradient-to-t from-charcoal-950 via-charcoal-950/80 to-charcoal-950/55"></div>
            </div>

            <div class="relative z-10 qs-hero-anim" style="--qs-delay: 0ms">
                <a href="{{ route('home') }}"><x-brand-logo :dark="true" size="lg" /></a>
            </div>

            <div class="relative z-10 space-y-6 qs-hero-anim" style="--qs-delay: 80ms">
                <h1 class="font-display text-4xl font-extrabold leading-tight text-white">
                    Start your QuickStay search in under two minutes.
                </h1>
                <p class="text-ivory-200/85 text-base leading-relaxed">
                    Whether you're searching for a verified student bedspacer near campus in Calapan or Victoria, or pinning your boarding house on the Oriental Mindoro map, every step stays transparent.
                </p>

                <ul class="space-y-3 text-sm text-ivory-100">
                    <li class="flex items-center gap-2.5">
                        <span class="w-6 h-6 rounded-full bg-gold-500/20 text-gold-400 flex items-center justify-center shrink-0">
                            <x-icon name="check" class="w-3.5 h-3.5" />
                        </span>
                        <span>Direct messaging between boarders &amp; verified landlords</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <span class="w-6 h-6 rounded-full bg-gold-500/20 text-gold-400 flex items-center justify-center shrink-0">
                            <x-icon name="check" class="w-3.5 h-3.5" />
                        </span>
                        <span>Government ID review for every boarding house host</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <span class="w-6 h-6 rounded-full bg-gold-500/20 text-gold-400 flex items-center justify-center shrink-0">
                            <x-icon name="check" class="w-3.5 h-3.5" />
                        </span>
                        <span>Exact Oriental Mindoro map pins &amp; verified reviews</span>
                    </li>
                </ul>
            </div>

            <div class="relative z-10 text-xs text-taupe-400">
                &copy; {{ date('Y') }} QuickStay &bull; Oriental Mindoro Boarding Houses
            </div>
        </div>

        {{-- Right Registration Form --}}
        <div class="lg:col-span-7 flex items-center justify-center p-5 sm:p-10 lg:p-12 bg-ivory-100">
            <div class="w-full max-w-xl qs-hero-anim" style="--qs-delay: 40ms">
                <div class="qs-card qs-spotlight p-6 sm:p-9 space-y-6">
                    <div>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-cream-100 border border-beige-200 text-[11px] font-bold uppercase tracking-wider text-gold-700 mb-2">
                            Free Registration
                        </span>
                        <h1 class="font-display text-2xl sm:text-3xl font-extrabold text-charcoal-900">Create your account</h1>
                        <p class="text-sm text-taupe-500 mt-1">Choose whether you are looking for a stay or hosting properties.</p>
                    </div>

                    @if ($errors->any())
                        <div role="alert" class="p-3.5 rounded-xl bg-danger-50 border border-danger-200 text-danger-800 text-sm">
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
                            <legend class="block text-sm font-semibold text-charcoal-900 mb-2">I want to join as</legend>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <label class="relative flex items-start gap-3 p-4 rounded-2xl border-2 border-beige-200 cursor-pointer transition bg-white hover:border-gold-400 has-[:checked]:border-gold-500 has-[:checked]:bg-gold-50/70 has-[:checked]:shadow-sm active:scale-[0.98]">
                                    <input type="radio" name="role" value="renter" class="mt-1 text-gold-600 focus:ring-gold-500" @checked($defaultRole === 'renter') required>
                                    <span>
                                        <span class="block font-bold text-sm text-charcoal-900">Renter</span>
                                        <span class="block text-xs text-taupe-500 mt-0.5">Unlock exact addresses, chat hosts &amp; rate stays.</span>
                                    </span>
                                </label>

                                <label class="relative flex items-start gap-3 p-4 rounded-2xl border-2 border-beige-200 cursor-pointer transition bg-white hover:border-gold-400 has-[:checked]:border-gold-500 has-[:checked]:bg-gold-50/70 has-[:checked]:shadow-sm active:scale-[0.98]">
                                    <input type="radio" name="role" value="owner" class="mt-1 text-gold-600 focus:ring-gold-500" @checked($defaultRole === 'owner') required>
                                    <span>
                                        <span class="block font-bold text-sm text-charcoal-900">Property Owner</span>
                                        <span class="block text-xs text-taupe-500 mt-0.5">Publish listings, track slots &amp; reply to renters.</span>
                                    </span>
                                </label>
                            </div>
                        </fieldset>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="name" class="block text-sm font-semibold text-charcoal-900 mb-1.5">Full Name</label>
                                <input id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name" placeholder="Juan Dela Cruz"
                                    class="w-full min-h-[46px] px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-semibold text-charcoal-900 mb-1.5">Email Address</label>
                                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" autocorrect="off" autocapitalize="none" spellcheck="false" placeholder="juan@example.com"
                                    class="w-full min-h-[46px] px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                            </div>
                        </div>

                        {{-- Owner-only ID & Phone Verification Fields --}}
                        <div id="owner-fields" class="{{ $defaultRole === 'owner' ? 'grid' : 'hidden' }} grid-cols-1 sm:grid-cols-2 gap-4 p-4 rounded-2xl bg-ivory-100 border border-beige-200 transition">
                            <div>
                                <label for="phone" class="block text-sm font-semibold text-charcoal-900 mb-1.5">Contact Phone</label>
                                <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" placeholder="+63 917 000 0000"
                                    class="w-full min-h-[46px] px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                            </div>

                            <div>
                                <label for="valid_id" class="block text-sm font-semibold text-charcoal-900 mb-1.5">Government ID (JPG, PNG, PDF)</label>
                                <input id="valid_id" name="valid_id" type="file" accept="image/*,.pdf"
                                    class="w-full min-h-[46px] px-3 py-2 rounded-xl border border-beige-200 bg-white text-xs text-taupe-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-gold-100 file:text-charcoal-900 hover:file:bg-gold-200">
                                <div id="validIdMeta" class="text-[11px] font-semibold text-success-700 mt-1 hidden"></div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-1.5">
                                    <label for="reg-password" class="block text-sm font-semibold text-charcoal-900">Password</label>
                                    <span id="pwStrengthLabel" class="text-[11px] font-bold text-taupe-500">Min. 8 chars</span>
                                </div>
                                <div class="relative">
                                    <input id="reg-password" name="password" type="password" required minlength="8" autocomplete="new-password" enterkeyhint="next" aria-describedby="pwStrengthLabel" placeholder="Min. 8 characters"
                                        class="w-full min-h-[46px] px-4 pr-12 py-2.5 rounded-xl border border-beige-200 bg-white text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                                    <button type="button" data-toggle-password="reg-password" aria-pressed="false" aria-label="Show password"
                                        class="absolute right-2.5 top-1/2 -translate-y-1/2 w-8 h-8 rounded-lg flex items-center justify-center text-taupe-500 hover:text-charcoal-900 hover:bg-cream-100 transition">
                                        <span data-eye-open><x-icon name="eye" class="w-4 h-4" /></span>
                                        <span data-eye-closed class="hidden"><x-icon name="eye-off" class="w-4 h-4" /></span>
                                    </button>
                                </div>
                                <div class="grid grid-cols-4 gap-1 mt-1.5" aria-hidden="true">
                                    <span data-pw-bar="1" class="h-1 rounded-full bg-beige-200 transition-colors"></span>
                                    <span data-pw-bar="2" class="h-1 rounded-full bg-beige-200 transition-colors"></span>
                                    <span data-pw-bar="3" class="h-1 rounded-full bg-beige-200 transition-colors"></span>
                                    <span data-pw-bar="4" class="h-1 rounded-full bg-beige-200 transition-colors"></span>
                                </div>
                            </div>

                            <div>
                                <div class="flex items-center justify-between gap-2 mb-1.5">
                                    <label for="password_confirmation" class="block text-sm font-semibold text-charcoal-900">Confirm Password</label>
                                    <span id="pwMatchLabel" aria-live="polite" class="text-[11px] font-semibold text-taupe-500"></span>
                                </div>
                                <div class="relative">
                                    <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" enterkeyhint="done" aria-describedby="pwMatchLabel" placeholder="Repeat password"
                                        class="w-full min-h-[46px] px-4 pr-12 py-2.5 rounded-xl border border-beige-200 bg-white text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                                    <button type="button" data-toggle-password="password_confirmation" aria-pressed="false" aria-label="Show confirm password"
                                        class="absolute right-2.5 top-1/2 -translate-y-1/2 w-8 h-8 rounded-lg flex items-center justify-center text-taupe-500 hover:text-charcoal-900 hover:bg-cream-100 transition">
                                        <span data-eye-open><x-icon name="eye" class="w-4 h-4" /></span>
                                        <span data-eye-closed class="hidden"><x-icon name="eye-off" class="w-4 h-4" /></span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="pt-2 flex flex-col sm:flex-row items-center justify-between gap-4">
                            <a href="{{ route('login') }}" class="text-sm font-semibold text-charcoal-800 hover:text-gold-700 underline decoration-gold-400">
                                Already registered? Sign in
                            </a>
                            <button type="submit" class="qs-shine qs-btn-gold w-full sm:w-auto min-h-[48px] px-7 py-3 rounded-full text-sm shadow-sm flex items-center justify-center gap-2">
                                <span>Create Account</span>
                                <x-icon name="arrow-right" class="w-4 h-4" />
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
                    idMeta.textContent = `Attached: ${file.name} (${kb} KB)`;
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

                const colors = ['bg-danger-600', 'bg-gold-400', 'bg-gold-500', 'bg-success-600'];
                const labels = ['Too short', 'Fair', 'Good', 'Strong'];
                bars.forEach((bar, i) => {
                    bar.className = 'h-1 rounded-full transition-colors ' + (i < score ? colors[Math.max(0, score - 1)] : 'bg-beige-200');
                });
                if (pwLabel) {
                    pwLabel.textContent = val.length === 0 ? 'Min. 8 chars' : labels[Math.max(0, score - 1)];
                }
                if (pwMatch && pwConfirm) {
                    if (!pwConfirm.value) {
                        pwMatch.textContent = '';
                    } else if (pwConfirm.value === val) {
                        pwMatch.textContent = 'Passwords match';
                        pwMatch.className = 'text-[11px] font-bold text-success-700';
                    } else {
                        pwMatch.textContent = 'Mismatch';
                        pwMatch.className = 'text-[11px] font-bold text-danger-600';
                    }
                }
            }
            pw?.addEventListener('input', updatePwFeedback);
            pwConfirm?.addEventListener('input', updatePwFeedback);
        });
    </script>
</x-guest-layout>
