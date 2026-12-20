@props(['property', 'detailRoute' => null, 'showInquire' => true, 'guestLimited' => null, 'adaptive' => false])

@php
    $isGuest = is_null($guestLimited) ? !auth()->check() : (bool) $guestLimited;
    $isFavorited = !$isGuest && auth()->check() && auth()->user()->hasFavorited((int) $property->id);
    $favoriteToggleUrl = !$isGuest && auth()->check() ? route('favorites.toggle', $property->id) : '';
    $detailUrl = $detailRoute ?? (auth()->check() && auth()->user()->isTenant()
        ? route('renter.properties.show', $property->id)
        : route('stays.show', $property->id));
    $attrs = $property->getAttributes();
    $avg = array_key_exists('feedbacks_avg_rating', $attrs)
        ? round((float) ($attrs['feedbacks_avg_rating'] ?? 0), 1)
        : ($property->relationLoaded('feedbacks') ? round((float) ($property->feedbacks->avg('rating') ?? 0), 1) : 0.0);
    $reviewCount = array_key_exists('feedbacks_count', $attrs)
        ? (int) ($attrs['feedbacks_count'] ?? 0)
        : ($property->relationLoaded('feedbacks') ? $property->feedbacks->count() : 0);
    $allAmenities = is_array($property->amenities) ? $property->amenities : [];
    $amenityLimit = $isGuest ? 2 : 3;
    $amenities = array_slice($allAmenities, 0, $amenityLimit);
    $extraAmenitiesCount = max(0, count($allAmenities) - $amenityLimit);
    $displayLocation = $isGuest
        ? (($property->barangay ? 'Brgy. ' . $property->barangay . ', ' : '') . ($property->city ?: 'Mindoro') . ' • Street unlocked on login')
        : ($property->address ?: (($property->barangay ? 'Brgy. ' . $property->barangay . ', ' : '') . $property->city . ', ' . ($property->province ?: 'Oriental Mindoro')));
@endphp

<article class="qs-card qs-card-hover qs-spotlight overflow-hidden flex flex-col h-full min-w-0 {{ $adaptive ? 'qs-card-adaptive' : '' }}">
    <div class="qs-card-media qs-shine block relative aspect-[16/10] bg-cream-200 overflow-hidden group">
        <img
            src="{{ $property->display_image }}"
            alt="{{ $property->title }}"
            width="640"
            height="400"
            loading="lazy"
            decoding="async"
            draggable="false"
            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
        >
        <div class="absolute inset-0 bg-gradient-to-t from-charcoal-950/60 via-transparent to-transparent pointer-events-none"></div>

        {{-- Top Badges --}}
        <div class="absolute top-2.5 left-2.5 right-12 sm:top-3 sm:left-3 sm:right-14 flex flex-wrap items-center gap-1.5 pointer-events-none">
            @if($property->is_verified)
                <x-status-badge type="verified" class="qs-card-verified-tag shadow-sm" />
            @endif
            <x-status-badge :type="$property->status" class="shadow-sm bg-white/95" />
        </div>

        {{-- Favorite Heart Control (Lucide Icon, DB Persisted) --}}
        @if($isGuest)
            <button
                type="button"
                data-open-dialog="guestAuthModal"
                data-dialog-title="Sign in to save favorite boarding houses"
                data-dialog-subtitle="Create a free QuickStay account to bookmark {{ $property->title }}, compare monthly rates, and message verified hosts directly."
                aria-label="Save {{ $property->title }} (requires sign in)"
                class="qs-heart-btn {{ $adaptive ? 'hidden md:inline-flex' : 'inline-flex' }} items-center justify-center absolute top-2.5 right-2.5 sm:top-3 sm:right-3 w-8 h-8 rounded-full bg-white/95 hover:bg-white text-charcoal-800 border border-beige-200 shadow-sm transition active:scale-90"
            >
                <x-icon name="heart" class="w-4 h-4" />
            </button>
        @else
            <button
                type="button"
                data-favorite-btn="{{ $property->id }}"
                data-favorite-url="{{ $favoriteToggleUrl }}"
                data-favorited="{{ $isFavorited ? 'true' : 'false' }}"
                data-stay-title="{{ $property->title }}"
                aria-pressed="{{ $isFavorited ? 'true' : 'false' }}"
                aria-label="Save {{ $property->title }} to favorites"
                class="qs-heart-btn {{ $adaptive ? 'hidden md:inline-flex' : 'inline-flex' }} items-center justify-center absolute top-2.5 right-2.5 sm:top-3 sm:right-3 w-8 h-8 rounded-full bg-white/95 hover:bg-white text-charcoal-800 border border-beige-200 shadow-sm transition active:scale-90"
            >
                <x-icon name="heart" class="w-4 h-4" />
            </button>
        @endif

        {{-- Bottom Image Metadata --}}
        <div class="absolute bottom-2.5 left-2.5 right-2.5 sm:bottom-3 sm:left-3 sm:right-3 flex items-end justify-between gap-2 pointer-events-none">
            <span class="qs-card-type-pill inline-flex items-center px-2.5 py-1 rounded-lg bg-charcoal-950/80 text-ivory-100 text-[11px] font-semibold">
                {{ $property->property_type ?? 'Boarding House' }}
            </span>
        </div>
    </div>

    <div class="qs-card-body p-4 sm:p-5 flex-1 flex flex-col justify-between gap-3.5 min-w-0">
        <div class="min-w-0">
            <div class="flex items-start justify-between gap-2 min-w-0">
                <h3 class="qs-card-title font-display font-bold text-base sm:text-[1.0625rem] text-charcoal-900 leading-snug min-w-0">
                    <a href="{{ $detailUrl }}" class="qs-card-link hover:text-gold-600 transition-colors line-clamp-1">
                        {{ $property->title }}
                    </a>
                </h3>
                <div class="inline-flex items-center gap-1 shrink-0 px-2 py-0.5 rounded-full bg-gold-50 border border-gold-200 text-xs font-bold text-charcoal-900" aria-label="Rated {{ $avg > 0 ? $avg . ' out of 5' : 'New' }}">
                    <x-icon name="star" class="w-3.5 h-3.5 text-gold-500 fill-gold-400" />
                    <span>{{ $avg > 0 ? number_format($avg, 1) : 'New' }}</span>
                    @if($reviewCount > 0)
                        <span class="hidden sm:inline text-taupe-500 font-medium">({{ $reviewCount }})</span>
                    @endif
                </div>
            </div>

            <p class="text-xs sm:text-sm text-taupe-500 mt-1 flex items-center gap-1.5 min-w-0">
                <x-icon name="map-pin" class="w-3.5 h-3.5 text-gold-600" />
                <span class="truncate">{{ $displayLocation }}</span>
            </p>

            @if(count($amenities) > 0)
                <ul class="qs-card-amenities flex flex-wrap gap-1.5 mt-3" aria-label="Key amenities">
                    @foreach($amenities as $amenity)
                        <li class="px-2.5 py-0.5 rounded-full bg-ivory-100 border border-beige-200 text-[11px] font-medium text-charcoal-800">
                            {{ $amenity }}
                        </li>
                    @endforeach
                    @if($isGuest && $extraAmenitiesCount > 0)
                        <li class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-cream-100 border border-beige-200 text-[11px] font-medium text-taupe-600">
                            <x-icon name="lock" class="w-3 h-3 text-taupe-500" />
                            <span>+{{ $extraAmenitiesCount }} more</span>
                        </li>
                    @endif
                </ul>
            @endif
        </div>

        <div class="qs-card-footer pt-3 border-t border-beige-100 flex flex-wrap items-center justify-between gap-2">
            <div class="shrink-0">
                <div class="font-mono font-extrabold text-base sm:text-lg text-charcoal-900 leading-none whitespace-nowrap">
                    ₱{{ number_format($property->price, 0) }}<span class="text-xs font-sans font-normal text-taupe-500"> /mo</span>
                </div>
            </div>

            <div class="flex items-center gap-1.5 shrink-0 ml-auto">
                @if($adaptive && !$isGuest)
                    <button
                        type="button"
                        data-favorite-btn="{{ $property->id }}"
                        data-favorite-url="{{ $favoriteToggleUrl }}"
                        data-favorited="{{ $isFavorited ? 'true' : 'false' }}"
                        data-stay-title="{{ $property->title }}"
                        aria-pressed="{{ $isFavorited ? 'true' : 'false' }}"
                        aria-label="Save {{ $property->title }} to favorites"
                        class="qs-heart-btn md:hidden inline-flex items-center justify-center w-9 h-9 rounded-full bg-white hover:bg-danger-50 text-charcoal-800 border border-beige-200 shadow-sm transition active:scale-90"
                    >
                        <x-icon name="heart" class="w-4 h-4" />
                    </button>
                @endif

                @if($showInquire && auth()->check() && auth()->user()->isTenant())
                    <button
                        type="button"
                        data-open-dialog="inquireModal"
                        data-form-action="{{ route('renter.inquiries.store', $property->id) }}"
                        data-dialog-title="Inquire about {{ $property->title }}"
                        data-dialog-subtitle="Host: {{ $property->owner->name ?? 'Property Owner' }} • ₱{{ number_format($property->price, 0) }}/mo"
                        class="qs-shine qs-btn-gold inline-flex items-center justify-center px-3 py-1.5 rounded-full text-xs shadow-sm min-h-[34px] whitespace-nowrap"
                    >
                        Inquire
                    </button>
                @endif

                <span aria-hidden="true" class="qs-btn-cream inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-xs min-h-[34px] whitespace-nowrap">
                    <span>{{ $isGuest ? 'View Details' : 'Details' }}</span>
                    <x-icon name="arrow-right" class="w-3.5 h-3.5 text-gold-600 transition-transform" />
                </span>
            </div>
        </div>
    </div>
</article>
