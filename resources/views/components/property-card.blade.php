@props(['property', 'detailRoute' => null, 'showInquire' => true, 'guestLimited' => null, 'adaptive' => false])

@php
    $isGuest = is_null($guestLimited) ? !auth()->check() : (bool) $guestLimited;
    $detailUrl = $detailRoute ?? (auth()->check() && auth()->user()->role === 'renter'
        ? route('renter.properties.show', $property->id)
        : route('stays.show', $property->id));
    $avg = round((float) ($property->feedbacks->avg('rating') ?? 0), 1);
    $reviewCount = $property->feedbacks->count();
    $allAmenities = is_array($property->amenities) ? $property->amenities : [];
    $amenityLimit = $isGuest ? 2 : 3;
    $amenities = array_slice($allAmenities, 0, $amenityLimit);
    $extraAmenitiesCount = max(0, count($allAmenities) - $amenityLimit);
    $displayLocation = $isGuest
        ? (($property->city ?: 'Metro Area') . ' • Street unlocked on login')
        : $property->address;
@endphp

<article class="qs-card qs-card-hover overflow-hidden flex flex-col h-full min-w-0 {{ $adaptive ? 'qs-card-adaptive' : '' }}">
    <div class="qs-card-media qs-shine block relative aspect-[16/10] bg-ivory-200 overflow-hidden group">
        <a href="{{ $detailUrl }}" class="block w-full h-full">
            <img
                src="{{ $property->display_image }}"
                alt="{{ $property->title }}"
                width="640"
                height="400"
                draggable="false"
                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
            >
        </a>
        <div class="absolute inset-0 bg-gradient-to-t from-forest-950/65 via-transparent to-transparent pointer-events-none"></div>

        <div class="absolute top-2.5 left-2.5 sm:top-3 sm:left-3 flex flex-wrap items-center gap-1.5 pointer-events-none">
            <x-status-badge :type="$property->status" class="shadow-sm backdrop-blur-sm bg-white/95" />
            @if($property->is_verified)
                <span class="qs-card-verified-tag inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-forest-900/90 text-white shadow-sm">
                    <svg class="w-3.5 h-3.5 text-moss-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    Verified
                </span>
            @endif
        </div>

        {{-- Interactive Save Heart Control (Desktop & Carousel Wide Cards) --}}
        @if($isGuest)
            <button
                type="button"
                data-open-dialog="guestAuthModal"
                data-dialog-title="Sign in to save favorite stays"
                data-dialog-subtitle="Create a free QuickStay account to bookmark {{ $property->title }}, compare monthly costs, and message hosts directly."
                aria-label="Save {{ $property->title }} (requires sign in)"
                class="qs-heart-btn {{ $adaptive ? 'hidden md:inline-flex' : 'inline-flex' }} items-center justify-center absolute top-3 right-3 w-8 h-8 rounded-full bg-white/90 hover:bg-white text-forest-800 border border-white/60 shadow-sm transition active:scale-90"
            >
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                </svg>
            </button>
        @else
            <button
                type="button"
                data-favorite-btn="{{ $property->id }}"
                data-stay-title="{{ $property->title }}"
                aria-pressed="false"
                aria-label="Save {{ $property->title }} to favorites"
                class="qs-heart-btn {{ $adaptive ? 'hidden md:inline-flex' : 'inline-flex' }} items-center justify-center absolute top-3 right-3 w-8 h-8 rounded-full bg-white/90 hover:bg-white text-forest-800 border border-white/60 shadow-sm transition active:scale-90"
            >
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                </svg>
            </button>
        @endif

        <div class="absolute bottom-2.5 left-2.5 right-2.5 sm:bottom-3 sm:left-3 sm:right-3 flex items-end justify-between gap-2 text-white pointer-events-none">
            <span class="qs-card-type-pill inline-flex items-center px-2.5 py-1 rounded-lg bg-forest-950/75 backdrop-blur-md text-xs font-medium">
                {{ $property->property_type ?? 'Apartment' }}
            </span>
            <span class="qs-card-price-pill font-mono font-bold text-base bg-white text-forest-900 px-3 py-1 rounded-lg shadow">
                ₱{{ number_format($property->price, 0) }}<span class="text-xs font-normal text-slate-600">/mo</span>
            </span>
        </div>
    </div>

    <div class="qs-card-body p-5 flex-1 flex flex-col justify-between gap-4 min-w-0">
        <div class="min-w-0">
            <div class="flex items-start justify-between gap-2 min-w-0">
                <h3 class="qs-card-title font-bold text-lg text-forest-900 leading-snug min-w-0">
                    <a href="{{ $detailUrl }}" class="hover:text-forest-600 transition-colors">
                        {{ $property->title }}
                    </a>
                </h3>
                <div class="inline-flex items-center gap-1 shrink-0 px-2 py-0.5 rounded-md bg-amber-50 border border-amber-200 text-xs font-semibold text-amber-900" aria-label="Rated {{ $avg > 0 ? $avg . ' out of 5' : 'New' }}">
                    <span class="text-amber-500" aria-hidden="true">★</span>
                    <span>{{ $avg > 0 ? number_format($avg, 1) : 'New' }}</span>
                    @if($reviewCount > 0)
                        <span class="hidden sm:inline text-amber-700/75 font-normal">({{ $reviewCount }})</span>
                    @endif
                </div>
            </div>

            <p class="text-xs sm:text-sm text-slate-600 mt-1 flex items-center gap-1.5 min-w-0">
                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-forest-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-6-5.33-6-10a6 6 0 1112 0c0 4.67-6 10-6 10z" />
                    <circle cx="12" cy="11" r="2.2" />
                </svg>
                <span class="truncate">{{ $displayLocation }}</span>
            </p>

            @if(count($amenities) > 0)
                <ul class="qs-card-amenities flex flex-wrap gap-1.5 mt-3" aria-label="Key amenities">
                    @foreach($amenities as $amenity)
                        <li class="px-2.5 py-0.5 rounded-md bg-ivory-100 border border-ivory-200 text-xs font-medium text-forest-800">
                            {{ $amenity }}
                        </li>
                    @endforeach
                    @if($isGuest && $extraAmenitiesCount > 0)
                        <li class="px-2.5 py-0.5 rounded-md bg-slate-100 border border-slate-200 text-xs font-medium text-slate-600">
                            +{{ $extraAmenitiesCount }} more 🔒
                        </li>
                    @endif
                </ul>
            @endif
        </div>

        <div class="qs-card-footer pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
            <a href="{{ $detailUrl }}" class="group/link inline-flex items-center gap-1 text-xs sm:text-sm font-semibold text-forest-700 hover:text-forest-900 min-h-[36px] px-1.5 -ml-1.5 rounded-lg whitespace-nowrap">
                <span>{{ $isGuest ? 'Preview Stay' : 'View Details' }}</span>
                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 group-hover/link:translate-x-1 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </a>

            <div class="flex items-center gap-1.5 shrink-0">
                @if($adaptive && !$isGuest)
                    <button
                        type="button"
                        data-favorite-btn="{{ $property->id }}"
                        data-stay-title="{{ $property->title }}"
                        aria-pressed="false"
                        aria-label="Save {{ $property->title }} to favorites"
                        class="qs-heart-btn md:hidden inline-flex items-center justify-center w-9 h-9 rounded-xl bg-white hover:bg-rose-50 text-forest-800 border border-slate-200 shadow-sm transition active:scale-90"
                    >
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                    </button>
                @endif

                @if($showInquire && auth()->check() && auth()->user()->role === 'renter')
                    <button
                        type="button"
                        data-open-dialog="inquireModal"
                        data-form-action="{{ route('renter.inquiries.store', $property->id) }}"
                        data-dialog-title="Inquire about {{ $property->title }}"
                        data-dialog-subtitle="Host: {{ $property->owner->name ?? 'Property Owner' }} • ₱{{ number_format($property->price, 0) }}/mo"
                        class="qs-shine inline-flex items-center justify-center px-3 sm:px-4 py-2 rounded-xl bg-forest-700 hover:bg-forest-800 text-white text-xs sm:text-sm font-semibold shadow-sm transition min-h-[38px] sm:min-h-[40px] whitespace-nowrap active:scale-95"
                    >
                        Inquire
                    </button>
                @elseif($isGuest)
                    <button
                        type="button"
                        data-open-dialog="guestAuthModal"
                        data-dialog-title="Sign in to book or message host"
                        data-dialog-subtitle="Create a free QuickStay account to send viewing inquiries, message the verified host directly, and unlock the exact street address for {{ $property->title }}."
                        class="inline-flex items-center justify-center gap-1 px-2.5 sm:px-3.5 py-1.5 sm:py-2 rounded-xl bg-forest-50 hover:bg-forest-100 text-forest-800 border border-forest-200 text-[11px] sm:text-xs font-semibold transition min-h-[36px] sm:min-h-[38px] whitespace-nowrap active:scale-95"
                    >
                        <svg class="w-3.5 h-3.5 text-forest-700 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <rect x="5" y="11" width="14" height="10" rx="2" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 11V7a4 4 0 118 0v4" />
                        </svg>
                        <span>Book / Chat</span>
                    </button>
                @endif
            </div>
        </div>
    </div>
</article>
