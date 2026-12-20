@props([
    'properties',
    'title' => 'Mindoro Boarding House Map',
    'subtitle' => 'Tap any pin on the map across Oriental & Occidental Mindoro to preview rates and open beds.',
    'heightClass' => 'h-[360px] sm:h-[440px] lg:h-[500px]',
    'mapId' => 'mindoroExploreMap',
])

@php
    $isGuest = !auth()->check();
    $municipalities = \App\Support\Mindoro::municipalities();

    $mapMarkers = $properties->map(function ($p) use ($isGuest, $municipalities) {
        $fallback = $municipalities[$p->city] ?? ['lat' => 13.4149, 'lng' => 121.1788, 'province' => 'Oriental Mindoro'];
        $lat = $p->latitude ? (float) $p->latitude : (float) $fallback['lat'];
        $lng = $p->longitude ? (float) $p->longitude : (float) $fallback['lng'];
        $prov = $p->province ?: ($fallback['province'] ?? 'Oriental Mindoro');

        $detailUrl = auth()->check() && auth()->user()->isTenant()
            ? route('renter.properties.show', $p->id)
            : route('stays.show', $p->id);

        return [
            'id' => $p->id,
            'title' => $p->title,
            'type' => $p->property_type ?: 'Boarding House',
            'city' => $p->city ?: 'Calapan City',
            'province' => $prov,
            'location_label' => $isGuest
                ? (($p->barangay ? 'Brgy. ' . $p->barangay . ', ' : '') . ($p->city ?: 'Mindoro') . ', ' . $prov . ' • Street unlocked on login')
                : ($p->address ?: ($p->city . ', ' . $prov)),
            'price' => (float) $p->price,
            'status' => $p->status,
            'lat' => $lat,
            'lng' => $lng,
            'image' => $p->display_image,
            'url' => $detailUrl,
            'rating' => array_key_exists('feedbacks_avg_rating', $p->getAttributes())
                ? round((float) ($p->getAttribute('feedbacks_avg_rating') ?? 0), 1)
                : ($p->relationLoaded('feedbacks') ? round((float) ($p->feedbacks->avg('rating') ?? 0), 1) : 0),
            'is_guest' => $isGuest,
        ];
    })->values();

    $activeCities = $mapMarkers->pluck('city')->filter()->unique()->values();
@endphp

<div data-mindoro-map-wrap data-reveal class="qs-card p-4 sm:p-6 space-y-4">
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
        <div class="flex items-start gap-3">
            <span class="w-10 h-10 rounded-xl bg-charcoal-900 text-gold-400 border border-gold-500/40 flex items-center justify-center shrink-0">
                <x-icon name="map" class="w-5 h-5" />
            </span>
            <div>
                <div class="text-[11px] font-bold uppercase tracking-wider text-gold-700">Oriental &amp; Occidental Mindoro &bull; Philippines</div>
                <h2 class="font-display text-lg sm:text-2xl font-extrabold text-charcoal-900">{{ $title }}</h2>
                <p class="text-xs sm:text-sm text-taupe-500 mt-0.5">{{ $subtitle }}</p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-3 text-xs font-semibold text-charcoal-800">
            <span class="inline-flex items-center gap-1.5">
                <span class="w-2.5 h-2.5 rounded-full bg-success-600" aria-hidden="true"></span>
                <span>Available</span>
            </span>
            <span class="inline-flex items-center gap-1.5">
                <span class="w-2.5 h-2.5 rounded-full bg-gold-500" aria-hidden="true"></span>
                <span>Partial Slots</span>
            </span>
            <span class="inline-flex items-center gap-1.5">
                <span class="w-2.5 h-2.5 rounded-full bg-danger-600" aria-hidden="true"></span>
                <span>Full</span>
            </span>
            <button type="button" data-map-geolocate class="qs-btn-gold px-3.5 py-1.5 rounded-full text-xs inline-flex items-center gap-1.5 ml-1">
                <x-icon name="compass" class="w-3.5 h-3.5" />
                <span>Near Me</span>
            </button>
            <button type="button" data-map-reset class="qs-btn-cream px-3.5 py-1.5 rounded-full text-xs inline-flex items-center gap-1.5">
                <x-icon name="locate-fixed" class="w-3.5 h-3.5 text-gold-600" />
                <span>Reset View</span>
            </button>
        </div>
    </div>

    {{-- Municipality Quick-Fly Toolbar --}}
    @if($activeCities->isNotEmpty())
        <div class="qs-pill-scroll" role="group" aria-label="Jump to Oriental Mindoro municipality">
            <button type="button"
                data-map-focus-city="all"
                aria-pressed="true"
                class="shrink-0 whitespace-nowrap px-3.5 py-1.5 rounded-full text-xs font-semibold border bg-charcoal-900 text-ivory-100 border-charcoal-900 transition active:scale-95">
                All Towns ({{ $mapMarkers->count() }})
            </button>
            @foreach($activeCities as $town)
                @php
                    $townCenter = $municipalities[$town] ?? ['lat' => 13.0650, 'lng' => 121.3000];
                @endphp
                <button type="button"
                    data-map-focus-city="{{ $town }}"
                    data-city-lat="{{ $townCenter['lat'] }}"
                    data-city-lng="{{ $townCenter['lng'] }}"
                    aria-pressed="false"
                    class="shrink-0 whitespace-nowrap px-3.5 py-1.5 rounded-full text-xs font-semibold border bg-white text-charcoal-800 border-beige-200 hover:bg-cream-100 transition active:scale-95">
                    {{ $town }}
                </button>
            @endforeach
        </div>
    @endif

    {{-- Leaflet Map Canvas --}}
    <div class="qs-map-shell {{ $heightClass }}">
        <div
            id="{{ $mapId }}"
            data-mindoro-map="explore"
            data-map-source="{{ $mapId }}Data"
            role="region"
            aria-label="Interactive map of Oriental Mindoro boarding houses"
            class="qs-map-canvas"
        ></div>
    </div>

    {{-- Mobile-Friendly Active Pin Quick Preview Strip --}}
    <div data-map-selected class="hidden rounded-2xl bg-ivory-100 border border-beige-200 p-3 sm:p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex items-center gap-3 min-w-0">
            <img data-map-selected-img src="/images/properties/studio-bgc.jpg" alt="" class="w-16 h-12 sm:w-20 sm:h-14 rounded-xl object-cover border border-beige-200 shrink-0">
            <div class="min-w-0">
                <div class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-wider text-gold-700">
                    <span data-map-selected-type>Boarding House</span>
                    <span>&bull;</span>
                    <span data-map-selected-price class="font-mono text-charcoal-900"></span>
                </div>
                <div data-map-selected-title class="font-bold text-sm text-charcoal-900 truncate mt-0.5"></div>
                <div data-map-selected-loc class="text-xs text-taupe-500 truncate"></div>
            </div>
        </div>
        <a data-map-selected-link href="#" class="qs-shine qs-btn-gold px-4 py-2 rounded-full text-xs whitespace-nowrap inline-flex items-center justify-center gap-1.5 shrink-0">
            <span>View Details</span>
            <x-icon name="arrow-right" class="w-3.5 h-3.5" />
        </a>
    </div>

    <script type="application/json" id="{{ $mapId }}Data">@json($mapMarkers)</script>
</div>
