@extends(auth()->check() && auth()->user()->role === 'renter' ? 'layouts.renter' : 'layouts.app')

@section('title', $property->title . ' — MindoroStay')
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
    $cityLabel = $property->city ?: 'Calapan City';
    $locationLabel = $isGuest
        ? ($cityLabel . ', Oriental Mindoro • Sign in to reveal exact street address')
        : $property->address;
    $muniFallback = config("oriental_mindoro.municipalities.{$cityLabel}", ['lat' => 13.4149, 'lng' => 121.1788]);
    $pinLat = $property->latitude ?: $muniFallback['lat'];
    $pinLng = $property->longitude ?: $muniFallback['lng'];
@endphp

@section('content')
<div class="{{ $isWrapperPublic ? 'max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8' : '' }} space-y-6 sm:space-y-8">
    @if($isGuest)
        <div data-reveal class="p-4 rounded-2xl bg-cream-100 border border-beige-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-start sm:items-center gap-3 text-xs sm:text-sm text-charcoal-800">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-gold-100 border border-gold-300 text-charcoal-900 font-bold text-[11px] uppercase tracking-wider shrink-0">
                    <x-icon name="eye" class="w-3.5 h-3.5 text-gold-700" />
                    <span>Guest Preview</span>
                </span>
                <span>You have limited preview access. Sign in to unlock the exact street pin &amp; directions, full photo gallery, co-boarders, resident reviews, and direct landlord chat.</span>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('login') }}" class="flex-1 sm:flex-none text-center px-4 py-2 rounded-full qs-btn-dark text-xs whitespace-nowrap">
                    Sign In
                </a>
                <a href="{{ route('register') }}" class="flex-1 sm:flex-none text-center px-4 py-2 rounded-full qs-btn-gold text-xs whitespace-nowrap">
                    Join Free
                </a>
            </div>
        </div>
    @endif

    {{-- Top Navigation & Actions Row --}}
    <div class="flex flex-wrap items-center justify-between gap-3 qs-hero-anim" style="--qs-delay: 0ms">
        <a href="{{ auth()->check() && auth()->user()->role === 'renter' ? route('renter.dashboard') : route('home') . '#listings' }}"
           class="group inline-flex items-center gap-2 text-sm font-semibold text-charcoal-800 hover:text-gold-700 transition">
            <x-icon name="arrow-left" class="w-4 h-4 text-gold-600 group-hover:-translate-x-0.5 transition-transform" />
            <span>Back to boarding houses</span>
        </a>

        <div class="flex flex-wrap items-center gap-2">
            <button type="button"
                data-copy-link="{{ route('stays.show', $property->id) }}"
                class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-white border border-beige-200 hover:bg-cream-100 text-xs font-semibold text-charcoal-900 shadow-sm transition active:scale-95">
                <x-icon name="share-2" class="w-3.5 h-3.5 text-gold-600" />
                <span data-copy-label>Share</span>
            </button>

            @auth
                <button type="button"
                    data-favorite-btn="{{ $property->id }}"
                    data-stay-title="{{ $property->title }}"
                    aria-pressed="false"
                    class="qs-heart-btn inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-white border border-beige-200 hover:bg-danger-50 text-xs font-semibold text-charcoal-900 shadow-sm transition active:scale-95">
                    <x-icon name="heart" class="w-3.5 h-3.5" />
                    <span>Save</span>
                </button>
            @endauth

            <x-status-badge :type="$property->status" />
            <x-status-badge :type="$property->is_verified ? 'verified' : 'pending'" />
        </div>
    </div>

    {{-- Photo Gallery with Click-to-Enlarge Lightbox --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-3.5 sm:gap-4 qs-hero-anim" style="--qs-delay: 60ms">
        <div class="lg:col-span-8 rounded-2xl sm:rounded-3xl overflow-hidden bg-cream-200 aspect-[16/10] border border-beige-200 shadow-soft relative group">
            <img id="mainPropertyPhoto" src="{{ $property->display_image }}" alt="{{ $property->title }}" fetchpriority="high" class="w-full h-full object-cover">

            <button
                type="button"
                data-main-zoom-trigger
                data-open-dialog="imagePreviewModal"
                data-dialog-image="{{ $property->display_image }}"
                data-dialog-title="{{ $property->title }}"
                aria-label="Enlarge property photo"
                class="absolute top-3 right-3 px-3 py-1.5 rounded-full bg-white/95 hover:bg-white text-charcoal-900 border border-beige-200 text-xs font-semibold inline-flex items-center gap-1.5 shadow-sm opacity-90 hover:opacity-100 transition"
            >
                <x-icon name="camera" class="w-3.5 h-3.5 text-gold-600" />
                <span>View Photo</span>
            </button>

            <div class="lg:hidden absolute bottom-3 right-3 px-3.5 py-1.5 rounded-full bg-charcoal-950/90 text-ivory-100 font-mono font-bold text-sm shadow">
                ₱{{ number_format($property->price, 0) }}<span class="text-xs font-sans font-normal text-ivory-200/80">/mo</span>
            </div>
        </div>

        <div class="lg:col-span-4 grid grid-cols-2 lg:grid-cols-1 gap-3.5 sm:gap-4">
            @foreach($gallery->take(2) as $gIdx => $photoUrl)
                @if($isGuest && $gIdx > 0)
                    <button type="button"
                        data-open-dialog="guestAuthModal"
                        data-dialog-title="Sign in to view full gallery"
                        data-dialog-subtitle="Create a free MindoroStay account to inspect every room photo for {{ $property->title }}."
                        class="relative rounded-2xl overflow-hidden border border-dashed border-gold-400 aspect-[16/10] bg-charcoal-900 text-left group active:scale-[0.98] transition">
                        <img src="{{ $photoUrl }}" alt="" class="w-full h-full object-cover opacity-40 blur-[2px] group-hover:scale-105 transition duration-500">
                        <span class="absolute inset-0 flex flex-col items-center justify-center p-3 text-center text-white bg-charcoal-950/50">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white text-charcoal-900 text-xs font-bold shadow">
                                <x-icon name="lock" class="w-3.5 h-3.5 text-gold-600" />
                                <span>Sign in for gallery</span>
                            </span>
                        </span>
                    </button>
                @else
                    <button type="button" data-swap-photo="{{ $photoUrl }}" class="qs-shine rounded-2xl overflow-hidden border border-beige-200 hover:border-gold-500 focus-visible:border-gold-500 aspect-[16/10] bg-cream-200 transition text-left active:scale-[0.98]">
                        <img src="{{ $photoUrl }}" alt="{{ $property->title }} photo {{ $gIdx + 1 }}" class="w-full h-full object-cover">
                    </button>
                @endif
            @endforeach
        </div>
    </div>

    {{-- Two-Column Detail + Booking Card --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 items-start">
        <div class="lg:col-span-8 space-y-6 min-w-0">
            <div data-reveal class="qs-card p-5 sm:p-8 space-y-6">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-gold-50 border border-gold-200 text-gold-700 text-xs font-bold mb-2">
                            {{ $property->property_type ?? 'Boarding House' }}
                        </span>
                        <h1 class="font-display text-2xl sm:text-3xl font-extrabold text-charcoal-900">{{ $property->title }}</h1>
                        <p class="text-sm text-taupe-500 mt-1 flex items-center gap-1.5">
                            <x-icon name="map-pin" class="w-4 h-4 text-gold-600" />
                            <span>{{ $locationLabel }}</span>
                        </p>
                    </div>

                    <div class="px-4 py-2.5 rounded-2xl bg-gold-50 border border-gold-200 text-right">
                        <div class="flex items-center gap-1.5 font-bold text-charcoal-900">
                            <x-icon name="star" class="w-4 h-4 text-gold-500 fill-gold-400" />
                            <span>{{ $avg > 0 ? number_format($avg, 1) : 'New' }}</span>
                            <span class="text-xs font-medium text-taupe-500">({{ $totalReviews }} {{ Str::plural('review', $totalReviews) }})</span>
                        </div>
                    </div>
                </div>

                {{-- Capacity Metrics --}}
                <dl class="grid grid-cols-3 gap-2.5 sm:gap-4 pt-4 border-t border-beige-100">
                    <div class="p-3 sm:p-4 rounded-xl bg-ivory-100 border border-beige-200 min-w-0">
                        <dt class="text-[10px] sm:text-xs font-bold text-taupe-500 uppercase truncate">Monthly Rate</dt>
                        <dd class="text-sm sm:text-lg font-extrabold font-mono text-charcoal-900 mt-0.5 truncate">₱{{ number_format($property->price, 0) }}</dd>
                    </div>
                    <div class="p-3 sm:p-4 rounded-xl bg-ivory-100 border border-beige-200 min-w-0">
                        <dt class="text-[10px] sm:text-xs font-bold text-taupe-500 uppercase truncate">Room Capacity</dt>
                        <dd class="text-sm sm:text-lg font-extrabold font-mono text-charcoal-900 mt-0.5 truncate">{{ $property->capacity ?? 1 }} {{ Str::plural('boarder', $property->capacity ?? 1) }}</dd>
                    </div>
                    <div class="p-3 sm:p-4 rounded-xl bg-ivory-100 border border-beige-200 min-w-0">
                        <dt class="text-[10px] sm:text-xs font-bold text-taupe-500 uppercase truncate">Open Slots</dt>
                        <dd class="text-xs sm:text-lg font-extrabold font-mono text-charcoal-900 mt-0.5 truncate flex items-center gap-1">
                            @if($isGuest)
                                <x-icon name="lock" class="w-3.5 h-3.5 text-gold-600" />
                                <span>Members</span>
                            @else
                                <span>{{ ($property->available_rooms ?? 0) . ' open' }}</span>
                            @endif
                        </dd>
                    </div>
                </dl>

                <div class="space-y-2 pt-2">
                    <h2 class="font-display text-lg font-bold text-charcoal-900">About this boarding house</h2>
                    <p class="text-sm sm:text-base text-charcoal-700 leading-relaxed {{ $isGuest ? 'qs-teaser-fade' : '' }}">
                        {{ $isGuest
                            ? Str::limit($property->description ?: 'Clean, verified boarding house accommodation listed on MindoroStay.', 165)
                            : ($property->description ?: 'Clean, verified boarding house accommodation listed on MindoroStay.') }}
                    </p>
                </div>

                @if(count($visibleAmenities) > 0)
                    <div class="space-y-3 pt-2">
                        <h2 class="font-display text-lg font-bold text-charcoal-900">{{ $isGuest ? 'Included Amenities (Preview)' : 'Included Amenities' }}</h2>
                        <ul class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                            @foreach($visibleAmenities as $item)
                                <li class="flex items-center gap-2 px-3.5 py-2.5 rounded-xl bg-ivory-100 border border-beige-200 text-xs sm:text-sm font-medium text-charcoal-900 transition hover:border-gold-400">
                                    <x-icon name="check" class="w-4 h-4 text-success-600" />
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                            @if($isGuest && $lockedAmenitiesCount > 0)
                                <li>
                                    <button type="button"
                                        data-open-dialog="guestAuthModal"
                                        data-dialog-title="Unlock all amenities"
                                        data-dialog-subtitle="Sign in to view all {{ count($amenities) }} included boarding house amenities."
                                        class="w-full h-full flex items-center justify-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-cream-100 hover:bg-cream-200 border border-dashed border-gold-400 text-xs font-semibold text-charcoal-900 transition">
                                        <x-icon name="lock" class="w-3.5 h-3.5 text-gold-600" />
                                        <span>+{{ $lockedAmenitiesCount }} more</span>
                                    </button>
                                </li>
                            @endif
                        </ul>
                    </div>
                @endif

                {{-- Interactive Oriental Mindoro Location Map Card --}}
                <div class="space-y-3 pt-4 border-t border-beige-100">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <h2 class="font-display text-lg font-bold text-charcoal-900 flex items-center gap-2">
                                <x-icon name="map" class="w-5 h-5 text-gold-600" />
                                <span>Boarding House Location — {{ $cityLabel }}, Oriental Mindoro</span>
                            </h2>
                            <p class="text-xs text-taupe-500 mt-0.5">
                                @if($isGuest)
                                    Showing approximate barangay zone for privacy. Sign in to reveal the exact pin and directions.
                                @else
                                    {{ $property->address }} ({{ number_format((float) $pinLat, 4) }}, {{ number_format((float) $pinLng, 4) }})
                                @endif
                            </p>
                        </div>

                        @if(!$isGuest)
                            <a
                                href="https://www.google.com/maps/search/?api=1&query={{ $pinLat }},{{ $pinLng }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="qs-btn-cream px-4 py-2 rounded-full text-xs inline-flex items-center gap-1.5 shrink-0 self-start sm:self-auto"
                            >
                                <x-icon name="navigation" class="w-3.5 h-3.5 text-gold-600" />
                                <span>Open Google Maps</span>
                            </a>
                        @endif
                    </div>

                    <div class="qs-map-shell h-64 sm:h-72">
                        <div
                            id="propertyDetailMap"
                            data-mindoro-map="detail"
                            data-lat="{{ $pinLat }}"
                            data-lng="{{ $pinLng }}"
                            data-title="{{ $property->title }}"
                            data-city="{{ $cityLabel }}"
                            data-address="{{ $isGuest ? ($cityLabel . ', Oriental Mindoro') : $property->address }}"
                            data-guest="{{ $isGuest ? 'true' : 'false' }}"
                            role="region"
                            aria-label="Boarding house location map in {{ $cityLabel }}, Oriental Mindoro"
                            class="qs-map-canvas"
                        ></div>
                    </div>
                </div>

                @if($isGuest)
                    <div class="p-5 rounded-2xl bg-cream-100 border border-dashed border-gold-400 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <div class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-gold-700">
                                <x-icon name="lock" class="w-3.5 h-3.5" />
                                <span>Members-Only Details</span>
                            </div>
                            <h2 class="text-base font-bold text-charcoal-900 mt-1">Curfew Rules, Exact Address Pin &amp; Co-Boarders</h2>
                            <p class="text-xs text-taupe-600 mt-1">For boarder safety, full house rules and current co-boarder profiles require free sign-in.</p>
                        </div>
                        <a href="{{ route('login') }}" class="qs-btn-gold px-5 py-2.5 rounded-full text-xs shrink-0 text-center">
                            Sign In to View
                        </a>
                    </div>
                @else
                    @if(!empty($property->rules))
                        <div class="p-4 rounded-2xl bg-gold-50/70 border border-gold-200 space-y-1">
                            <h2 class="text-sm font-bold text-charcoal-900 flex items-center gap-1.5">
                                <x-icon name="file-text" class="w-4 h-4 text-gold-600" />
                                <span>House Rules &amp; Boarding Terms</span>
                            </h2>
                            <p class="text-sm text-charcoal-800">{{ $property->rules }}</p>
                        </div>
                    @endif

                    @if($property->roommates->isNotEmpty())
                        <div class="space-y-3 pt-2">
                            <h2 class="font-display text-lg font-bold text-charcoal-900">Current Housemates</h2>
                            <div class="flex flex-wrap gap-2.5">
                                @foreach($property->roommates as $mate)
                                    <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full bg-success-50 border border-success-200 text-sm">
                                        <span class="w-2 h-2 rounded-full bg-success-600" aria-hidden="true"></span>
                                        <span class="font-semibold text-charcoal-900">{{ $mate->name }}</span>
                                        <span class="text-xs text-success-700">&bull; {{ $mate->status }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endif
            </div>

            {{-- Feedbacks & Reviews --}}
            <section data-reveal class="qs-card p-5 sm:p-8 space-y-6">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="font-display text-xl font-bold text-charcoal-900">Resident Reviews ({{ $totalReviews }})</h2>
                    @if($avg > 0)
                        <span class="inline-flex items-center gap-1 text-sm font-bold text-charcoal-900 px-3 py-1 rounded-full bg-gold-50 border border-gold-200">
                            <x-icon name="star" class="w-4 h-4 text-gold-500 fill-gold-400" />
                            <span>{{ number_format($avg, 1) }} / 5.0</span>
                        </span>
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
                        <article class="p-4 rounded-2xl bg-ivory-100 border border-beige-200 space-y-2">
                            <div class="flex items-center justify-between gap-3">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-9 h-9 rounded-full bg-charcoal-900 text-ivory-100 text-xs font-bold flex items-center justify-center">
                                        {{ $teaserReview->user?->initials ?? 'R' }}
                                    </div>
                                    <div>
                                        <div class="font-semibold text-sm text-charcoal-900">{{ $rShortName }} <span class="text-xs font-normal text-taupe-500">&bull; Verified Resident</span></div>
                                        <div class="text-xs text-taupe-500">Preview excerpt</div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-0.5 text-gold-500" aria-label="{{ $teaserReview->rating }} out of 5 stars">
                                    @for($i = 1; $i <= 5; $i++)
                                        <x-icon name="star" class="w-4 h-4 {{ $i <= $teaserReview->rating ? 'text-gold-500 fill-gold-400' : 'text-beige-300' }}" />
                                    @endfor
                                </div>
                            </div>
                            <p class="text-sm text-charcoal-700 leading-relaxed">{{ Str::limit($teaserReview->comment, 100) }}</p>
                        </article>
                    @endif

                    <div class="p-5 rounded-2xl bg-cream-100 border border-beige-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <div class="font-bold text-sm text-charcoal-900 flex items-center gap-1.5">
                                <x-icon name="lock" class="w-4 h-4 text-gold-600" />
                                <span>Read all {{ $totalReviews }} resident reviews &amp; leave feedback</span>
                            </div>
                            <p class="text-xs text-taupe-600 mt-0.5">Sign in with a free MindoroStay account to read unredacted boarder reviews and submit ratings.</p>
                        </div>
                        <a href="{{ route('login') }}" class="qs-btn-gold px-4 py-2.5 rounded-full text-xs shrink-0 text-center">
                            Sign In to Unlock Reviews
                        </a>
                    </div>
                @else
                    <div class="space-y-4">
                        @forelse($property->feedbacks as $f)
                            <article class="p-4 rounded-2xl bg-ivory-100 border border-beige-200 space-y-2">
                                <div class="flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-9 h-9 rounded-full bg-charcoal-900 text-ivory-100 text-xs font-bold flex items-center justify-center">
                                            {{ $f->user?->initials ?? 'R' }}
                                        </div>
                                        <div>
                                            <div class="font-semibold text-sm text-charcoal-900">{{ $f->user->name ?? 'Verified Resident' }}</div>
                                            <div class="text-xs text-taupe-500">{{ $f->created_at?->diffForHumans() }}</div>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-0.5" aria-label="{{ $f->rating }} out of 5 stars">
                                        @for($i = 1; $i <= 5; $i++)
                                            <x-icon name="star" class="w-4 h-4 {{ $i <= $f->rating ? 'text-gold-500 fill-gold-400' : 'text-beige-300' }}" />
                                        @endfor
                                    </div>
                                </div>
                                <p class="text-sm text-charcoal-700 leading-relaxed">{{ $f->comment }}</p>
                            </article>
                        @empty
                            <p class="text-sm text-taupe-500 italic">No resident feedback posted yet. Be the first to share your experience!</p>
                        @endforelse
                    </div>

                    <div class="pt-6 border-t border-beige-200">
                        <h3 class="font-display text-lg font-bold text-charcoal-900 mb-3">Leave Feedback</h3>
                        <form action="{{ route('property.feedback.store', $property->id) }}" method="POST" class="space-y-4">
                            @csrf
                            <fieldset>
                                <div class="flex items-center justify-between gap-2 mb-1.5">
                                    <legend class="block text-sm font-semibold text-charcoal-900">Your Rating</legend>
                                    <span data-rating-mood class="text-xs font-semibold text-gold-700"></span>
                                </div>
                                <div class="qs-stars-input">
                                    @for($i = 5; $i >= 1; $i--)
                                        <input type="radio" id="star-{{ $i }}" name="rating" value="{{ $i }}" required>
                                        <label for="star-{{ $i }}" aria-label="{{ $i }} {{ Str::plural('star', $i) }}">
                                            <x-icon name="star" class="w-6 h-6" />
                                        </label>
                                    @endfor
                                </div>
                            </fieldset>

                            <div>
                                <label for="feedback-comment" class="block text-sm font-semibold text-charcoal-900 mb-1.5">Your Review</label>
                                <textarea id="feedback-comment" name="comment" rows="3" required placeholder="Share what stood out about the space, Wi-Fi, and host..."
                                    class="w-full rounded-xl border border-beige-200 bg-white px-4 py-3 text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500"></textarea>
                            </div>

                            <button type="submit" class="qs-shine qs-btn-gold px-6 py-2.5 rounded-full text-sm shadow-sm min-h-[44px]">
                                Submit Feedback
                            </button>
                        </form>
                    </div>
                @endif
            </section>
        </div>

        {{-- Right Sticky Booking & Host Sidebar --}}
        <aside id="stayBookingCard" data-reveal class="lg:col-span-4 space-y-6 lg:sticky lg:top-24 min-w-0">
            <div class="qs-card p-6 space-y-5">
                <div class="flex items-baseline justify-between border-b border-beige-100 pb-4">
                    <div>
                        <div class="text-xs font-bold uppercase tracking-wider text-taupe-500">Monthly Rent</div>
                        <div class="text-3xl font-extrabold font-mono text-charcoal-900">₱{{ number_format($property->price, 0) }}</div>
                    </div>
                    <x-status-badge :type="$property->status" />
                </div>

                {{-- Interactive Move-In Cashout Estimator --}}
                <div x-data="{ term: 2, utils: false, base: {{ (int) round($property->price) }} }"
                     class="p-4 rounded-2xl bg-ivory-100 border border-beige-200 space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-gold-700">Move-In Estimator</span>
                        <span class="font-mono text-sm font-extrabold text-charcoal-900" x-text="'₱' + (base * term + (utils ? 1500 : 0)).toLocaleString()"></span>
                    </div>
                    <div class="grid grid-cols-3 gap-1.5 text-[11px] font-semibold">
                        <button type="button" @click="term = 1" :class="term === 1 ? 'bg-charcoal-900 text-ivory-100 border-charcoal-900' : 'bg-white text-charcoal-800 border-beige-200 hover:bg-cream-100'" class="px-2 py-1.5 rounded-lg border transition active:scale-95">1 Adv</button>
                        <button type="button" @click="term = 2" :class="term === 2 ? 'bg-charcoal-900 text-ivory-100 border-charcoal-900' : 'bg-white text-charcoal-800 border-beige-200 hover:bg-cream-100'" class="px-2 py-1.5 rounded-lg border transition active:scale-95">1 Adv + 1 Dep</button>
                        <button type="button" @click="term = 3" :class="term === 3 ? 'bg-charcoal-900 text-ivory-100 border-charcoal-900' : 'bg-white text-charcoal-800 border-beige-200 hover:bg-cream-100'" class="px-2 py-1.5 rounded-lg border transition active:scale-95">1 Adv + 2 Dep</button>
                    </div>
                    <label class="flex items-center justify-between gap-2 text-xs text-charcoal-700 cursor-pointer pt-0.5">
                        <span>Est. water &amp; electricity share</span>
                        <input type="checkbox" x-model="utils" class="rounded border-beige-300 text-gold-600 focus:ring-gold-500">
                    </label>
                </div>

                {{-- Host Summary --}}
                <div class="flex items-center gap-3 p-3.5 rounded-2xl bg-ivory-100 border border-beige-200">
                    <div class="w-11 h-11 rounded-full bg-charcoal-900 text-gold-400 font-bold flex items-center justify-center shrink-0">
                        {{ $property->owner?->initials ?? 'H' }}
                    </div>
                    <div class="min-w-0">
                        <div class="font-bold text-sm text-charcoal-900 truncate">{{ $ownerDisplayName }}</div>
                        <div class="text-xs flex items-center gap-1 {{ $property->owner?->is_verified ? 'text-success-700 font-semibold' : 'text-taupe-500' }}">
                            @if($property->owner?->is_verified)
                                <x-icon name="shield-check" class="w-3.5 h-3.5 text-success-600" />
                                <span>ID-Verified Host</span>
                            @else
                                <span>Registered Host</span>
                            @endif
                        </div>
                    </div>
                </div>

                @auth
                    @if(auth()->user()->role === 'renter')
                        <a href="{{ route('renter.messages.chat', $property->id) }}"
                           class="qs-shine qs-btn-dark w-full min-h-[46px] px-5 py-3 rounded-full text-sm flex items-center justify-center gap-2 shadow-sm">
                            <x-icon name="message-circle" class="w-4 h-4 text-gold-400" />
                            <span>Message Owner Directly</span>
                        </a>

                        <form action="{{ route('renter.inquiries.store', $property->id) }}" method="POST" class="space-y-3 pt-3 border-t border-beige-100">
                            @csrf
                            <label for="sidebar-inquiry" class="block text-sm font-semibold text-charcoal-900">Send Viewing Inquiry</label>
                            <textarea id="sidebar-inquiry" name="message" rows="3" required placeholder="Share your target move-in date or questions..."
                                class="w-full rounded-xl border border-beige-200 bg-white px-3.5 py-2.5 text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500"></textarea>
                            <button type="submit" class="qs-shine qs-btn-gold w-full min-h-[44px] px-4 py-2.5 rounded-full text-sm flex items-center justify-center gap-2">
                                <x-icon name="send" class="w-4 h-4" />
                                <span>Send Booking Inquiry</span>
                            </button>
                        </form>
                    @elseif(auth()->user()->role === 'owner' && auth()->id() === $property->owner_id)
                        <div class="space-y-2.5 pt-2">
                            <a href="{{ route('owner.properties.edit', $property->id) }}" class="qs-shine qs-btn-gold w-full min-h-[46px] px-5 py-3 rounded-full text-sm flex items-center justify-center gap-2 shadow-sm">
                                <x-icon name="pencil" class="w-4 h-4" />
                                <span>Edit This Listing</span>
                            </a>
                            <a href="{{ route('owner.dashboard') }}" class="qs-btn-cream w-full min-h-[44px] px-5 py-2.5 rounded-full text-sm flex items-center justify-center">
                                Back to Host Portfolio
                            </a>
                        </div>
                    @elseif(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="qs-shine qs-btn-gold w-full min-h-[46px] px-5 py-3 rounded-full text-sm flex items-center justify-center shadow-sm">
                            Open Admin Moderation
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}" class="qs-shine qs-btn-gold w-full min-h-[46px] px-5 py-3 rounded-full text-sm flex items-center justify-center shadow-sm">
                            Open My Dashboard
                        </a>
                    @endif
                @else
                    <div class="space-y-3 pt-2">
                        <div class="p-3.5 rounded-2xl bg-cream-100 border border-beige-200 text-xs text-taupe-600 space-y-1">
                            <div class="font-bold text-charcoal-900 flex items-center gap-1.5">
                                <x-icon name="lock" class="w-3.5 h-3.5 text-gold-600" />
                                <span>Actions locked in Guest Mode</span>
                            </div>
                            <div>Direct host messaging, viewing inquiries, &amp; full inspection require an account.</div>
                        </div>
                        <a href="{{ route('login') }}" class="qs-shine qs-btn-gold w-full min-h-[46px] px-5 py-3 rounded-full text-sm flex items-center justify-center shadow-sm">
                            Sign In to Inquire &amp; Chat
                        </a>
                        <a href="{{ route('register') }}" class="qs-btn-cream w-full min-h-[44px] px-5 py-2.5 rounded-full text-sm flex items-center justify-center">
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
<x-image-preview-modal />
@endsection

@if($isWrapperPublic)
@section('mobile-dock')
    <nav data-mobile-dock aria-label="Stay bottom navigation" class="md:hidden qs-mobile-dock flex items-center justify-between gap-2.5 px-3 py-2">
        <a href="{{ route('home') }}#listings" class="qs-dock-item px-2.5 shrink-0" aria-label="Back to stays">
            <x-icon name="arrow-left" class="w-5 h-5" />
            <span>Stays</span>
        </a>
        <div class="min-w-0 flex-1 pl-1">
            <div class="text-[10px] uppercase tracking-wider text-taupe-500 font-bold">Monthly Rate</div>
            <div class="text-sm font-extrabold font-mono text-charcoal-900 truncate">₱{{ number_format($property->price, 0) }}<span class="text-xs font-sans font-normal text-taupe-500">/mo</span></div>
        </div>
        @if($isGuest)
            <a href="{{ route('login') }}" class="px-3.5 py-2 rounded-full qs-btn-dark text-xs whitespace-nowrap">
                Sign In
            </a>
            <button type="button"
                data-open-dialog="guestAuthModal"
                data-dialog-title="Unlock Host Chat & Booking"
                data-dialog-subtitle="Sign in to message {{ $ownerDisplayName }}, inspect the full gallery & rules, and reserve {{ $property->title }}."
                class="qs-shine qs-btn-gold min-h-[40px] px-3.5 py-2 rounded-full text-xs whitespace-nowrap inline-flex items-center gap-1">
                <x-icon name="lock" class="w-3.5 h-3.5" />
                <span>Unlock</span>
            </button>
        @elseif(auth()->check() && auth()->user()->role === 'owner' && auth()->id() === $property->owner_id)
            <a href="{{ route('owner.properties.edit', $property->id) }}" class="qs-shine qs-btn-gold min-h-[40px] px-4 py-2 rounded-full text-xs flex items-center justify-center whitespace-nowrap">
                Edit Listing
            </a>
        @else
            <a href="{{ route('dashboard') }}" class="qs-shine qs-btn-gold min-h-[40px] px-4 py-2 rounded-full text-xs flex items-center justify-center whitespace-nowrap">
                My Dashboard
            </a>
        @endif
    </nav>
@endsection
@endif
