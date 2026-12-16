@props([
    'latitude' => 13.4149,
    'longitude' => 121.1788,
    'mapId' => 'ownerLocationPickerMap',
])

@php
    $municipalities = \App\Support\Mindoro::municipalities();
    $latVal = old('latitude', $latitude ?: 13.4149);
    $lngVal = old('longitude', $longitude ?: 121.1788);
@endphp

<div data-mindoro-map-wrap class="p-4 sm:p-5 rounded-2xl bg-ivory-100 border border-beige-200 space-y-3">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <div>
            <div class="text-sm font-bold text-charcoal-900 flex items-center gap-1.5">
                <x-icon name="map-pin" class="w-4 h-4 text-gold-600" />
                <span>Pin Exact Location in Mindoro</span>
            </div>
            <p class="text-xs text-taupe-500 mt-0.5">Select your Oriental or Occidental Mindoro municipality above or click/drag the pin directly onto your boarding house street.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <button type="button" data-picker-geolocate class="qs-btn-cream px-3 py-1 rounded-full text-xs inline-flex items-center gap-1.5">
                <x-icon name="locate-fixed" class="w-3.5 h-3.5 text-gold-600" />
                <span>Use My GPS</span>
            </button>
            <span data-coords-readout class="font-mono text-xs font-semibold px-3 py-1 rounded-full bg-white border border-beige-200 text-charcoal-900 shrink-0">
                {{ number_format((float) $latVal, 6) }}, {{ number_format((float) $lngVal, 6) }}
            </span>
        </div>
    </div>

    <div class="qs-map-shell h-64 sm:h-72">
        <div
            id="{{ $mapId }}"
            data-mindoro-map="picker"
            data-lat-input="latitude"
            data-lng-input="longitude"
            role="region"
            aria-label="Pin picker map for Mindoro boarding house location"
            class="qs-map-canvas"
        ></div>
    </div>

    <div class="grid grid-cols-2 gap-3">
        <div>
            <label for="latitude" class="block text-xs font-semibold text-taupe-600 mb-1">Latitude</label>
            <input id="latitude" type="number" step="any" name="latitude" value="{{ $latVal }}" required
                class="w-full min-h-[40px] px-3 py-2 rounded-xl border border-beige-200 bg-white text-xs font-mono text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
            <x-input-error :messages="$errors->get('latitude')" class="mt-1" />
        </div>
        <div>
            <label for="longitude" class="block text-xs font-semibold text-taupe-600 mb-1">Longitude</label>
            <input id="longitude" type="number" step="any" name="longitude" value="{{ $lngVal }}" required
                class="w-full min-h-[40px] px-3 py-2 rounded-xl border border-beige-200 bg-white text-xs font-mono text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
            <x-input-error :messages="$errors->get('longitude')" class="mt-1" />
        </div>
    </div>

    <script type="application/json" id="orientalMindoroCoords">@json($municipalities)</script>
</div>
