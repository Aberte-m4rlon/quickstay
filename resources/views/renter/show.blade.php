@extends(auth()->check() && auth()->user()->role === 'renter' ? 'layouts.renter' : 'layouts.app')

@section('title', $property->title . ' — QuickStay')
@section('page-title', $property->title)

@php
    $isGuest = !auth()->check();
    $avg = round((float) ($property->feedbacks->avg('rating') ?? 0), 1);
    $totalReviews = $property->feedbacks->count();
    $amenities = is_array($property->amenities) ? $property->amenities : [];
    $visibleAmenities = $isGuest ? array_slice($amenities, 0, 3) : $amenities;
    $lockedAmenitiesCount = $isGuest ? max(0, count($amenities) - 3) : 0;

    $gallery = $property->images->pluck('url')->filter()->values();
    if ($gallery->isEmpty()) {
        $gallery = collect([$property->display_image]);
    } elseif (!$gallery->contains($property->display_image)) {
        $gallery->prepend($property->display_image);
    }
    $isWrapperPublic = !(auth()->check() && auth()->user()->role === 'renter');

    $ownerFullName = trim((string) ($property->owner->name ?? 'Property Owner'));
    $ownerParts = preg_split('/\s+/', $ownerFullName);
    $ownerDisplayName = $isGuest && count($ownerParts) > 1
        ? $ownerParts[0] . ' ' . mb_substr(end($ownerParts), 0, 1) . '.'
        : $ownerFullName;
    $locationLabel = $isGuest
        ? (($property->city ?: 'Metro Area') . ' District • Sign in to reveal exact street address')
        : $property->address;
@endphp

@section('content')
<div class="{{ $isWrapperPublic ? 'max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8' : '' }} space-y-6 sm:space-y-8">
    @if($isGuest)
        <div data-reveal class="p-3.5 sm:p-4 rounded-2xl bg-amber-50 border border-amber-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-start sm:items-center gap-2.5 sm:gap-3 text-xs sm:text-sm text-amber-950">
                <span class="px-2.5 py-1 rounded-full bg-amber-200/80 text-amber-950 font-bold text-[11px] sm:text-xs uppercase tracking-wide shrink-0">
                    Guest Preview
                </span>
                <span>You have limited preview access. Sign in to unlock the exact street address, full photo gallery, housemates, resident reviews, and direct owner chat.</span>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('login') }}" class="flex-1 sm:flex-none text-center px-4 py-2 rounded-xl bg-forest-700 hover:bg-forest-800 text-white text-xs font-semibold transition active:scale-95">
                    Sign In
                </a>
                <a href="{{ route('register') }}" class="flex-1 sm:flex-none text-center px-4 py-2 rounded-xl bg-white border border-amber-300 hover:bg-amber-100 text-amber-950 text-xs font-semibold transition active:scale-95">
                    Register
                </a>
            </div>
        </div>
    @endif

    {{-- Breadcrumb / Back + Interactive Actions --}}
    <div class="flex flex-wrap items-center justify-between gap-3 qs-hero-anim" style="--qs-delay: 0ms">
        <a href="{{ auth()->check() && auth()->user()->role === 'renter' ? route('renter.dashboard') : route('home') }}"
           class="group inline-flex items-center gap-2 text-sm font-semibold text-forest-700 hover:text-forest-900">
            <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            <span>Back to listings</span>
        </a>

        <div class="flex flex-wrap items-center gap-2">
            <button type="button"
                data-copy-link="{{ route('stays.show', $property->id) }}"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white border border-slate-200 hover:border-forest-300 text-xs font-semibold text-forest-800 shadow-sm transition active:scale-95">
                <svg class="w-3.5 h-3.5 text-forest-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
                </svg>
                <span data-copy-label>Share</span>
            </button>

            @auth
                <button type="button"
                    data-favorite-btn="{{ $property->id }}"
                    data-stay-title="{{ $property->title }}"
                    aria-pressed="false"
                    class="qs-heart-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white border border-slate-200 hover:border-rose-200 text-xs font-semibold text-forest-800 shadow-sm transition active:scale-95">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                    </svg>
                    <span>Save</span>
                </button>
            @endauth

            <x-status-badge :type="$property->status" />
            <x-status-badge :type="$property->is_verified ? 'verified' : 'pending'" />
        </div>
    </div>

    {{-- Adaptive Photo Showcase --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-3.5 sm:gap-4 qs-hero-anim" style="--qs-delay: 70ms">
        <div class="lg:col-span-8 rounded-2xl sm:rounded-3xl overflow-hidden bg-ivory-200 aspect-[16/10] border border-slate-200 shadow-soft relative">
            <img id="mainPropertyPhoto" src="{{ $property->display_image }}" alt="{{ $property->title }}" fetchpriority="high" class="w-full h-full object-cover">
            {{-- Mobile Price Overlay Pill (< lg) --}}
            <div class="lg:hidden absolute bottom-3 right-3 px-3 py-1.5 rounded-xl bg-forest-950/90 backdrop-blur-md text-white font-mono font-bold text-sm shadow">
                ₱{{ number_format($property->price, 0) }}<span class="text-xs font-normal text-forest-200">/mo</span>
            </div>
        </div>
        <div class="lg:col-span-4 grid grid-cols-2 lg:grid-cols-1 gap-3.5 sm:gap-4">
            @foreach($gallery->take(2) as $gIdx => $photoUrl)
                @if($isGuest && $gIdx > 0)
                    <button type="button"
                        data-open-dialog="guestAuthModal"
                        data-dialog-title="Sign in to view full gallery"
                        data-dialog-subtitle="Create a free QuickStay account to inspect every room photo for {{ $property->title }}."
                        class="relative rounded-2xl overflow-hidden border-2 border-dashed border-forest-300 aspect-[16/10] bg-forest-950 text-left group active:scale-[0.98] transition">
                        <img src="{{ $photoUrl }}" alt="" class="w-full h-full object-cover opacity-40 blur-[2px] group-hover:scale-105 transition duration-500">
                        <span class="absolute inset-0 flex flex-col items-center justify-center p-3 text-center text-white bg-forest-950/50">
                            <span class="px-3 py-1 rounded-full bg-white/95 text-forest-900 text-xs font-bold shadow">
                                🔒 Sign in for full gallery
                            </span>
                        </span>
                    </button>
                @else
                    <button type="button" data-swap-photo="{{ $photoUrl }}" class="qs-shine rounded-2xl overflow-hidden border-2 border-transparent hover:border-forest-600 focus-visible:border-forest-700 aspect-[16/10] bg-ivory-200 transition text-left active:scale-[0.98]">
                        <img src="{{ $photoUrl }}" alt="{{ $property->title }} photo {{ $gIdx + 1 }}" class="w-full h-full object-cover">
                    </button>
                @endif
            @endforeach
        </div>
    </div>

    {{-- Two-Column Detail + Action Sidebar --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 items-start">
        {{-- Main Details --}}
        <div class="lg:col-span-8 space-y-6 min-w-0">
            <div data-reveal class="qs-card p-5 sm:p-8 space-y-5">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-forest-50 text-forest-800 text-xs font-semibold mb-2">
                            {{ $property->property_type ?? 'Apartment' }}
                        </span>
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-forest-900">{{ $property->title }}</h1>
                        <p class="text-sm text-slate-600 mt-1 flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-forest-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-6-5.33-6-10a6 6 0 1112 0c0 4.67-6 10-6 10z" />
                                <circle cx="12" cy="11" r="2.2" />
                            </svg>
                            <span>{{ $locationLabel }}</span>
                        </p>
                    </div>

                    <div class="px-4 py-2.5 rounded-2xl bg-amber-50 border border-amber-200 text-right">
                        <div class="flex items-center gap-1.5 font-bold text-amber-900">
                            <span class="text-amber-500 text-lg" aria-hidden="true">★</span>
                            <span>{{ $avg > 0 ? number_format($avg, 1) : 'New' }}</span>
                            <span class="text-xs font-normal text-amber-800">({{ $totalReviews }} {{ Str::plural('review', $totalReviews) }})</span>
                        </div>
                    </div>
                </div>

                {{-- Capacity Metrics --}}
                <dl class="grid grid-cols-3 gap-2 sm:gap-4 pt-4 border-t border-slate-100">
                    <div class="p-2.5 sm:p-3.5 rounded-xl bg-ivory-100 min-w-0">
                        <dt class="text-[10px] sm:text-xs font-semibold text-slate-500 uppercase truncate">Monthly Rate</dt>
                        <dd class="text-sm sm:text-lg font-bold font-mono text-forest-900 mt-0.5 truncate">₱{{ number_format($property->price, 0) }}</dd>
                    </div>
                    <div class="p-2.5 sm:p-3.5 rounded-xl bg-ivory-100 min-w-0">
                        <dt class="text-[10px] sm:text-xs font-semibold text-slate-500 uppercase truncate">Capacity</dt>
                        <dd class="text-sm sm:text-lg font-bold font-mono text-forest-900 mt-0.5 truncate">{{ $property->capacity ?? 1 }} {{ Str::plural('guest', $property->capacity ?? 1) }}</dd>
                    </div>
                    <div class="p-2.5 sm:p-3.5 rounded-xl bg-ivory-100 min-w-0">
                        <dt class="text-[10px] sm:text-xs font-semibold text-slate-500 uppercase truncate">Open Units</dt>
                        <dd class="text-xs sm:text-lg font-bold font-mono text-forest-900 mt-0.5 truncate">{{ $isGuest ? 'Members 🔒' : (($property->available_rooms ?? 0) . ' open') }}</dd>
                    </div>
                </dl>

                <div class="space-y-2 pt-2">
                    <h2 class="text-lg font-bold text-forest-900">About this stay</h2>
                    <p class="text-sm sm:text-base text-slate-700 leading-relaxed {{ $isGuest ? 'qs-teaser-fade' : '' }}">
                        {{ $isGuest
                            ? Str::limit($property->description ?: 'Clean, comfortable urban accommodation listed on QuickStay.', 165)
                            : ($property->description ?: 'Clean, comfortable urban accommodation listed on QuickStay.') }}
                    </p>
                </div>

                @if(count($visibleAmenities) > 0)
                    <div class="space-y-3 pt-2">
                        <h2 class="text-lg font-bold text-forest-900">{{ $isGuest ? 'Included Amenities (Preview)' : 'Included Amenities' }}</h2>
                        <ul class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                            @foreach($visibleAmenities as $item)
                                <li class="flex items-center gap-2 px-3 sm:px-3.5 py-2.5 rounded-xl bg-ivory-100 border border-ivory-200 text-xs sm:text-sm font-medium text-forest-900 transition hover:-translate-y-0.5 hover:border-forest-300">
                                    <svg class="w-4 h-4 text-forest-600 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                    </svg>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                            @if($isGuest && $lockedAmenitiesCount > 0)
                                <li>
                                    <button type="button"
                                        data-open-dialog="guestAuthModal"
                                        data-dialog-title="Unlock all amenities"
                                        data-dialog-subtitle="Sign in to view all {{ count($amenities) }} included amenities and full unit specs."
                                        class="w-full h-full flex items-center justify-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-slate-100 hover:bg-forest-50 border border-dashed border-slate-300 text-xs font-semibold text-forest-800 transition active:scale-95">
                                        <span>+{{ $lockedAmenitiesCount }} more 🔒</span>
                                    </button>
                                </li>
                            @endif
                        </ul>
                    </div>
                @endif

                @if($isGuest)
                    <div class="p-5 rounded-2xl bg-ivory-100 border border-dashed border-forest-300 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <div class="text-xs font-bold uppercase tracking-wider text-forest-700">Members-Only Details 🔒</div>
                            <h2 class="text-base font-bold text-forest-900 mt-0.5">House Rules, Exact Address & Housemate Roster</h2>
                            <p class="text-xs text-slate-600 mt-1">For resident privacy and host safety, full lease terms and current roommate profiles require sign-in.</p>
                        </div>
                        <a href="{{ route('login') }}" class="px-4 py-2.5 rounded-xl bg-forest-700 hover:bg-forest-800 text-white text-xs font-semibold shrink-0 text-center transition active:scale-95">
                            Sign In to View
                        </a>
                    </div>
                @else
                    @if(!empty($property->rules))
                        <div class="p-4 rounded-2xl bg-amber-50/70 border border-amber-200/80 space-y-1">
                            <h2 class="text-sm font-bold text-amber-950">House Rules & Lease Terms</h2>
                            <p class="text-sm text-amber-900">{{ $property->rules }}</p>
                        </div>
                    @endif

                    @if($property->roommates->isNotEmpty())
                        <div class="space-y-3 pt-2">
                            <h2 class="text-lg font-bold text-forest-900">Current Housemates</h2>
                            <div class="flex flex-wrap gap-2.5">
                                @foreach($property->roommates as $mate)
                                    <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-forest-50 border border-forest-100 text-sm">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500" aria-hidden="true"></span>
                                        <span class="font-medium text-forest-900">{{ $mate->name }}</span>
                                        <span class="text-xs text-forest-700">• {{ $mate->status }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endif
            </div>

            {{-- Feedbacks & Reviews --}}
            <section data-reveal class="qs-card p-5 sm:p-8 space-y-6">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-bold text-forest-900">Resident Reviews ({{ $totalReviews }})</h2>
                    @if($avg > 0)
                        <span class="text-sm font-bold text-amber-700">{{ number_format($avg, 1) }} / 5.0 average</span>
                    @endif
                </div>

                @if($isGuest)
                    @php
                        $teaserReview = $property->feedbacks->first();
                    @endphp
                    @if($teaserReview)
                        @php
                            $rNameParts = preg_split('/\s+/', trim((string) ($teaserReview->user->name ?? 'Resident')));
                            $rShortName = $rNameParts[0] . (count($rNameParts) > 1 ? ' ' . mb_substr(end($rNameParts), 0, 1) . '.' : '');
                        @endphp
                        <article class="p-4 rounded-2xl bg-ivory-100 border border-ivory-200 space-y-2">
                            <div class="flex items-center justify-between gap-3">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-9 h-9 rounded-full bg-forest-700 text-white text-xs font-bold flex items-center justify-center">
                                        {{ $teaserReview->user?->initials ?? 'R' }}
                                    </div>
                                    <div>
                                        <div class="font-semibold text-sm text-forest-900">{{ $rShortName }} <span class="text-xs font-normal text-slate-500">• Verified Resident</span></div>
                                        <div class="text-xs text-slate-500">Preview excerpt</div>
                                    </div>
                                </div>
                                <div class="text-amber-500 text-sm font-bold" aria-label="{{ $teaserReview->rating }} out of 5 stars">
                                    @for($i = 1; $i <= 5; $i++)
                                        <span>{{ $i <= $teaserReview->rating ? '★' : '☆' }}</span>
                                    @endfor
                                </div>
                            </div>
                            <p class="text-sm text-slate-700 leading-relaxed">{{ Str::limit($teaserReview->comment, 100) }}</p>
                        </article>
                    @endif

                    <div class="p-5 rounded-2xl bg-forest-50 border border-forest-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <div class="font-bold text-sm text-forest-900">Read all {{ $totalReviews }} resident reviews & leave feedback 🔒</div>
                            <p class="text-xs text-slate-600 mt-0.5">Sign in with a free QuickStay account to read unredacted resident experiences and submit ratings.</p>
                        </div>
                        <a href="{{ route('login') }}" class="px-4 py-2.5 rounded-xl bg-forest-700 hover:bg-forest-800 text-white text-xs font-semibold shrink-0 text-center transition active:scale-95">
                            Sign In to Unlock Reviews
                        </a>
                    </div>
                @else
                    <div class="space-y-4">
                        @forelse($property->feedbacks as $f)
                            <article class="p-4 rounded-2xl bg-ivory-100 border border-ivory-200 space-y-2">
                                <div class="flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-9 h-9 rounded-full bg-forest-700 text-white text-xs font-bold flex items-center justify-center">
                                            {{ $f->user?->initials ?? 'R' }}
                                        </div>
                                        <div>
                                            <div class="font-semibold text-sm text-forest-900">{{ $f->user->name ?? 'Verified Resident' }}</div>
                                            <div class="text-xs text-slate-500">{{ $f->created_at?->diffForHumans() }}</div>
                                        </div>
                                    </div>
                                    <div class="text-amber-500 text-sm font-bold" aria-label="{{ $f->rating }} out of 5 stars">
                                        @for($i = 1; $i <= 5; $i++)
                                            <span>{{ $i <= $f->rating ? '★' : '☆' }}</span>
                                        @endfor
                                    </div>
                                </div>
                                <p class="text-sm text-slate-700 leading-relaxed">{{ $f->comment }}</p>
                            </article>
                        @empty
                            <p class="text-sm text-slate-500 italic">No resident feedback posted yet. Be the first to share your experience!</p>
                        @endforelse
                    </div>

                    <div class="pt-6 border-t border-slate-200">
                        <h3 class="text-lg font-bold text-forest-900 mb-3">Leave Feedback</h3>
                        <form action="{{ route('property.feedback.store', $property->id) }}" method="POST" class="space-y-4">
                            @csrf
                            <fieldset>
                                <div class="flex items-center justify-between gap-2 mb-1.5">
                                    <legend class="block text-sm font-semibold text-forest-900">Your Rating</legend>
                                    <span data-rating-mood class="text-xs font-semibold text-amber-700"></span>
                                </div>
                                <div class="qs-stars-input">
                                    @for($i = 5; $i >= 1; $i--)
                                        <input type="radio" id="star-{{ $i }}" name="rating" value="{{ $i }}" required>
                                        <label for="star-{{ $i }}" aria-label="{{ $i }} {{ Str::plural('star', $i) }}">★</label>
                                    @endfor
                                </div>
                            </fieldset>

                            <div>
                                <label for="feedback-comment" class="block text-sm font-semibold text-forest-900 mb-1.5">Your Review</label>
                                <textarea id="feedback-comment" name="comment" rows="3" required placeholder="Share what stood out about the space, Wi-Fi, and host..."
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-forest-900 focus:border-forest-600 focus:ring-forest-600"></textarea>
                            </div>

                            <button type="submit" class="qs-shine px-6 py-2.5 rounded-xl bg-forest-700 hover:bg-forest-800 text-white text-sm font-semibold shadow-sm transition min-h-[44px] active:scale-95">
                                Submit Feedback
                            </button>
                        </form>
                    </div>
                @endif
            </section>
        </div>

        {{-- Right Sticky Booking & Host Card (Desktop Sticky, Inline on Mobile) --}}
        <aside id="stayBookingCard" data-reveal class="lg:col-span-4 space-y-6 lg:sticky lg:top-24 min-w-0">
            <div class="qs-card p-6 space-y-5">
                <div class="flex items-baseline justify-between border-b border-slate-100 pb-4">
                    <div>
                        <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Monthly Rent</div>
                        <div class="text-3xl font-extrabold font-mono text-forest-900">₱{{ number_format($property->price, 0) }}</div>
                    </div>
                    <x-status-badge :type="$property->status" />
                </div>

                {{-- Interactive Move-In Cashout Estimator --}}
                <div x-data="{ term: 2, utils: false, base: {{ (int) round($property->price) }} }"
                     class="p-3.5 rounded-2xl bg-ivory-100 border border-ivory-200 space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-forest-700">Move-In Estimator</span>
                        <span class="font-mono text-sm font-extrabold text-forest-900" x-text="'₱' + (base * term + (utils ? 1500 : 0)).toLocaleString()"></span>
                    </div>
                    <div class="grid grid-cols-3 gap-1.5 text-[11px] font-semibold">
                        <button type="button" @click="term = 1" :class="term === 1 ? 'bg-forest-800 text-white border-forest-800' : 'bg-white text-forest-800 border-slate-200 hover:bg-forest-50'" class="px-2 py-1.5 rounded-lg border transition active:scale-95">1 Adv</button>
                        <button type="button" @click="term = 2" :class="term === 2 ? 'bg-forest-800 text-white border-forest-800' : 'bg-white text-forest-800 border-slate-200 hover:bg-forest-50'" class="px-2 py-1.5 rounded-lg border transition active:scale-95">1 Adv + 1 Dep</button>
                        <button type="button" @click="term = 3" :class="term === 3 ? 'bg-forest-800 text-white border-forest-800' : 'bg-white text-forest-800 border-slate-200 hover:bg-forest-50'" class="px-2 py-1.5 rounded-lg border transition active:scale-95">1 Adv + 2 Dep</button>
                    </div>
                    <label class="flex items-center justify-between gap-2 text-xs text-slate-700 cursor-pointer pt-0.5">
                        <span>Est. water & electricity share</span>
                        <input type="checkbox" x-model="utils" class="rounded border-slate-300 text-forest-700 focus:ring-forest-600">
                    </label>
                </div>

                {{-- Host Summary --}}
                <div class="flex items-center gap-3 p-3.5 rounded-2xl bg-ivory-100 border border-ivory-200">
                    <div class="w-11 h-11 rounded-full bg-forest-800 text-white font-bold flex items-center justify-center shrink-0">
                        {{ $property->owner?->initials ?? 'H' }}
                    </div>
                    <div class="min-w-0">
                        <div class="font-bold text-sm text-forest-900 truncate">{{ $ownerDisplayName }}</div>
                        <div class="text-xs text-forest-700 flex items-center gap-1">
                            @if($property->owner?->is_verified)
                                <span>✓ ID-Verified Host</span>
                            @else
                                <span>Registered Host</span>
                            @endif
                        </div>
                    </div>
                </div>

                @auth
                    @if(auth()->user()->role === 'renter')
                        <a href="{{ route('renter.messages.chat', $property->id) }}"
                           class="qs-shine w-full min-h-[46px] px-5 py-3 rounded-xl bg-forest-700 hover:bg-forest-800 text-white text-sm font-semibold flex items-center justify-center gap-2 shadow-sm transition active:scale-95">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                            <span>Message Owner Directly</span>
                        </a>

                        <form action="{{ route('renter.inquiries.store', $property->id) }}" method="POST" class="space-y-3 pt-3 border-t border-slate-100">
                            @csrf
                            <label for="sidebar-inquiry" class="block text-sm font-semibold text-forest-900">Send Viewing Inquiry</label>
                            <textarea id="sidebar-inquiry" name="message" rows="3" required placeholder="Share your target move-in date or questions..."
                                class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-forest-900 focus:border-forest-600 focus:ring-forest-600"></textarea>
                            <button type="submit" class="w-full min-h-[44px] px-4 py-2.5 rounded-xl bg-ivory-200 hover:bg-forest-100 text-forest-900 text-sm font-semibold transition active:scale-95">
                                Send Booking Inquiry
                            </button>
                        </form>
                    @elseif(auth()->user()->role === 'owner' && auth()->id() === $property->owner_id)
                        <div class="space-y-2.5 pt-2">
                            <a href="{{ route('owner.properties.edit', $property->id) }}" class="qs-shine w-full min-h-[46px] px-5 py-3 rounded-xl bg-forest-700 hover:bg-forest-800 text-white text-sm font-semibold flex items-center justify-center shadow-sm transition active:scale-95">
                                Edit This Listing
                            </a>
                            <a href="{{ route('owner.dashboard') }}" class="w-full min-h-[44px] px-5 py-2.5 rounded-xl border border-slate-300 hover:bg-ivory-100 text-forest-900 text-sm font-semibold flex items-center justify-center transition">
                                Back to Host Portfolio
                            </a>
                        </div>
                    @elseif(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="qs-shine w-full min-h-[46px] px-5 py-3 rounded-xl bg-forest-700 hover:bg-forest-800 text-white text-sm font-semibold flex items-center justify-center shadow-sm transition active:scale-95">
                            Open Admin Moderation
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}" class="qs-shine w-full min-h-[46px] px-5 py-3 rounded-xl bg-forest-700 hover:bg-forest-800 text-white text-sm font-semibold flex items-center justify-center shadow-sm transition active:scale-95">
                            Open My Dashboard
                        </a>
                    @endif
                @else
                    <div class="space-y-3 pt-2">
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-600 space-y-1">
                            <div class="font-semibold text-forest-900">🔒 Actions locked in Guest Mode:</div>
                            <div>Direct host messaging, viewing inquiries, & real-time slot reservations require an account.</div>
                        </div>
                        <a href="{{ route('login') }}" class="qs-shine w-full min-h-[46px] px-5 py-3 rounded-xl bg-forest-700 hover:bg-forest-800 text-white text-sm font-semibold flex items-center justify-center shadow-sm transition active:scale-95">
                            Sign In to Inquire & Chat
                        </a>
                        <a href="{{ route('register') }}" class="w-full min-h-[44px] px-5 py-2.5 rounded-xl border border-slate-300 hover:bg-ivory-100 text-forest-900 text-sm font-semibold flex items-center justify-center transition active:scale-95">
                            Create Free Renter Account
                        </a>
                    </div>
                @endauth
            </div>
        </aside>
    </div>
</div>

@if($isGuest)
    <x-guest-auth-modal />
@endif
@endsection

@if($isWrapperPublic)
@section('mobile-dock')
    {{-- Mobile-Only Bottom Navigation + Action Dock (< md/lg) --}}
    <nav data-mobile-dock aria-label="Stay bottom navigation" class="md:hidden qs-mobile-dock flex items-center justify-between gap-2.5 px-3 py-2">
        <a href="{{ route('home') }}#listings" class="qs-dock-item px-2.5 shrink-0" aria-label="Back to stays">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            <span>Stays</span>
        </a>
        <div class="min-w-0 flex-1 pl-1">
            <div class="text-[10px] uppercase tracking-wider text-forest-200/80 font-semibold">Monthly Rate</div>
            <div class="text-sm sm:text-base font-extrabold font-mono text-white truncate">₱{{ number_format($property->price, 0) }}<span class="text-xs font-normal text-forest-200">/mo</span></div>
        </div>
        @if($isGuest)
            <a href="{{ route('login') }}" class="px-3 py-2 rounded-xl bg-forest-800 text-white text-xs font-semibold whitespace-nowrap active:scale-95 transition">
                Sign In
            </a>
            <button type="button"
                data-open-dialog="guestAuthModal"
                data-dialog-title="Unlock Host Chat & Booking"
                data-dialog-subtitle="Sign in to message {{ $ownerDisplayName }}, inspect the full gallery & rules, and reserve {{ $property->title }}."
                class="qs-shine min-h-[40px] px-3.5 py-2 rounded-xl bg-moss-500 text-forest-950 text-xs font-bold whitespace-nowrap active:scale-95 transition">
                Unlock 🔒
            </button>
        @elseif(auth()->check() && auth()->user()->role === 'owner' && auth()->id() === $property->owner_id)
            <a href="{{ route('owner.properties.edit', $property->id) }}" class="qs-shine min-h-[42px] px-4 py-2 rounded-xl bg-moss-500 text-forest-950 text-xs font-bold flex items-center justify-center whitespace-nowrap active:scale-95 transition">
                Edit Listing
            </a>
        @else
            <a href="{{ route('dashboard') }}" class="qs-shine min-h-[42px] px-4 py-2 rounded-xl bg-moss-500 text-forest-950 text-xs font-bold flex items-center justify-center whitespace-nowrap active:scale-95 transition">
                My Dashboard
            </a>
        @endif
    </nav>
@endsection
@endif

