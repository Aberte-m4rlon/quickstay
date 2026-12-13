@props(['property', 'detailRoute' => null, 'showInquire' => true])

@php
    $detailUrl = $detailRoute ?? (auth()->check() && auth()->user()->role === 'renter'
        ? route('renter.properties.show', $property->id)
        : route('stays.show', $property->id));
    $avg = round((float) ($property->feedbacks->avg('rating') ?? 0), 1);
    $reviewCount = $property->feedbacks->count();
    $amenities = is_array($property->amenities) ? array_slice($property->amenities, 0, 3) : [];
@endphp

<article class="qs-card qs-card-hover overflow-hidden flex flex-col h-full">
    <a href="{{ $detailUrl }}" class="block relative aspect-[16/10] bg-ivory-200 overflow-hidden group">
        <img
            src="{{ $property->display_image }}"
            alt="{{ $property->title }}"
            width="640"
            height="400"
            loading="lazy"
            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
        >
        <div class="absolute inset-0 bg-gradient-to-t from-forest-950/60 via-transparent to-transparent pointer-events-none"></div>

        <div class="absolute top-3 left-3 flex flex-wrap items-center gap-1.5">
            <x-status-badge :type="$property->status" class="shadow-sm backdrop-blur-sm bg-white/95" />
            @if($property->is_verified)
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-forest-900/90 text-white shadow-sm">
                    <svg class="w-3.5 h-3.5 text-moss-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    Verified
                </span>
            @endif
        </div>

        <div class="absolute bottom-3 left-3 right-3 flex items-end justify-between gap-2 text-white">
            <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-forest-950/75 backdrop-blur-md text-xs font-medium">
                {{ $property->property_type ?? 'Apartment' }}
            </span>
            <span class="font-mono font-bold text-base bg-white text-forest-900 px-3 py-1 rounded-lg shadow">
                ₱{{ number_format($property->price, 0) }}<span class="text-xs font-normal text-slate-600">/mo</span>
            </span>
        </div>
    </a>

    <div class="p-5 flex-1 flex flex-col justify-between gap-4">
        <div>
            <div class="flex items-start justify-between gap-2">
                <h3 class="font-bold text-lg text-forest-900 leading-snug">
                    <a href="{{ $detailUrl }}" class="hover:text-forest-600 transition-colors">
                        {{ $property->title }}
                    </a>
                </h3>
                <div class="inline-flex items-center gap-1 shrink-0 px-2 py-0.5 rounded-md bg-amber-50 border border-amber-200 text-xs font-semibold text-amber-900" aria-label="Rated {{ $avg > 0 ? $avg . ' out of 5' : 'New' }}">
                    <span class="text-amber-500" aria-hidden="true">★</span>
                    <span>{{ $avg > 0 ? number_format($avg, 1) : 'New' }}</span>
                    @if($reviewCount > 0)
                        <span class="text-amber-700/75 font-normal">({{ $reviewCount }})</span>
                    @endif
                </div>
            </div>

            <p class="text-sm text-slate-600 mt-1 flex items-center gap-1.5">
                <svg class="w-4 h-4 text-forest-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-6-5.33-6-10a6 6 0 1112 0c0 4.67-6 10-6 10z" />
                    <circle cx="12" cy="11" r="2.2" />
                </svg>
                <span class="truncate">{{ $property->address }}</span>
            </p>

            @if(count($amenities) > 0)
                <ul class="flex flex-wrap gap-1.5 mt-3" aria-label="Key amenities">
                    @foreach($amenities as $amenity)
                        <li class="px-2.5 py-0.5 rounded-md bg-ivory-100 border border-ivory-200 text-xs font-medium text-forest-800">
                            {{ $amenity }}
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
            <a href="{{ $detailUrl }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-forest-700 hover:text-forest-900 min-h-[36px] px-2 -ml-2 rounded-lg">
                <span>View Details</span>
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </a>

            @if($showInquire && auth()->check() && auth()->user()->role === 'renter')
                <button
                    type="button"
                    data-open-dialog="inquireModal"
                    data-form-action="{{ route('renter.inquiries.store', $property->id) }}"
                    data-dialog-title="Inquire about {{ $property->title }}"
                    data-dialog-subtitle="Host: {{ $property->owner->name ?? 'Property Owner' }} • ₱{{ number_format($property->price, 0) }}/mo"
                    class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-forest-700 hover:bg-forest-800 text-white text-sm font-semibold shadow-sm transition min-h-[40px]"
                >
                    Inquire
                </button>
            @elseif($showInquire && !auth()->check())
                <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-forest-50 hover:bg-forest-100 text-forest-800 border border-forest-200 text-sm font-semibold transition min-h-[40px]">
                    Sign in to Book
                </a>
            @endif
        </div>
    </div>
</article>
