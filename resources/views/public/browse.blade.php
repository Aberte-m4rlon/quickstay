@extends('layouts.app')

@section('title', 'Browse Boarding Houses Across Mindoro — QuickStay')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 space-y-6">
    {{-- Page Heading --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-cream-100 border border-beige-200 text-xs font-bold uppercase tracking-wider text-gold-700">
                <x-icon name="map-pin" class="w-3.5 h-3.5" />
                <span>Oriental &amp; Occidental Mindoro</span>
            </span>
            <h1 class="font-display text-2xl sm:text-3xl font-extrabold text-charcoal-900 mt-2">
                Find Verified Boarding Houses &amp; Bedspaces
            </h1>
            <p class="text-sm text-taupe-500 mt-1">
                Filter private rooms, shared student dormitories, and bedspaces across all Mindoro municipalities.
            </p>
        </div>

        <div class="text-xs sm:text-sm font-semibold text-charcoal-800 bg-white border border-beige-200 px-4 py-2 rounded-full shadow-sm self-start md:self-auto">
            {{ $properties->total() }} {{ Str::plural('boarding house', $properties->total()) }} available
        </div>
    </div>

    {{-- Comprehensive Mindoro Search & Filter Panel --}}
    <form method="GET" action="{{ route('boarding-houses.index') }}" class="qs-card p-5 sm:p-6 space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
            <div class="lg:col-span-2">
                <label for="f-q" class="block text-[11px] font-bold uppercase tracking-wider text-taupe-500 mb-1">Keyword or Landmark</label>
                <input id="f-q" type="text" name="q" value="{{ $search }}" placeholder="e.g. DWCC, OMSC, Calapan, Sabang..." class="qs-input">
            </div>

            <div>
                <label for="f-prov" class="block text-[11px] font-bold uppercase tracking-wider text-taupe-500 mb-1">Province</label>
                <select id="f-prov" name="province" class="qs-input">
                    <option value="">All Mindoro</option>
                    @foreach($provinces as $prov)
                        <option value="{{ $prov }}" @selected($province === $prov)>{{ $prov }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="f-city" class="block text-[11px] font-bold uppercase tracking-wider text-taupe-500 mb-1">Municipality / City</label>
                <select id="f-city" name="city" class="qs-input">
                    <option value="">All Municipalities</option>
                    @foreach($municipalities as $muniName => $muniInfo)
                        <option value="{{ $muniName }}" @selected($city === $muniName)>{{ $muniName }} ({{ $muniInfo['province'] }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="f-brgy" class="block text-[11px] font-bold uppercase tracking-wider text-taupe-500 mb-1">Barangay</label>
                <input id="f-brgy" type="text" name="barangay" value="{{ $barangay }}" placeholder="e.g. Poblacion, Ibaba East" class="qs-input">
            </div>

            <div>
                <label for="f-type" class="block text-[11px] font-bold uppercase tracking-wider text-taupe-500 mb-1">Accommodation Type</label>
                <select id="f-type" name="property_type" class="qs-input">
                    <option value="">All Room Types</option>
                    @foreach(['Private Room', 'Shared Room', 'Bedspace', 'Dormitory'] as $rt)
                        <option value="{{ $rt }}" @selected($roomType === $rt)>{{ $rt }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        @php
            $hasAdvancedFilters = filled($minPrice) || filled($maxPrice) || filled($gender) || filled($curfew) || filled($moveIn) || ($sort ?? 'recommended') !== 'recommended'
                || request()->boolean('wifi') || request()->boolean('electricity_included') || request()->boolean('water_included')
                || request()->boolean('aircon') || request()->boolean('furnished') || request()->boolean('available_only');
        @endphp

        <div class="md:hidden pt-1">
            <button type="button"
                data-toggle-target="browseMoreFilters"
                aria-expanded="{{ $hasAdvancedFilters ? 'true' : 'false' }}"
                aria-controls="browseMoreFilters"
                class="w-full flex items-center justify-between gap-2 px-4 py-2.5 rounded-xl bg-ivory-100 border border-beige-200 text-xs font-bold text-charcoal-900">
                <span class="inline-flex items-center gap-2">
                    <x-icon name="sliders-horizontal" class="w-4 h-4 text-gold-600" />
                    <span>Budget, Curfew &amp; Amenity Filters</span>
                </span>
                <x-icon name="chevron-down" data-toggle-chevron class="w-4 h-4 text-taupe-500 transition-transform {{ $hasAdvancedFilters ? 'rotate-180' : '' }}" />
            </button>
        </div>

        <div id="browseMoreFilters" class="{{ $hasAdvancedFilters ? '' : 'hidden md:block' }} space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 pt-1">
                <div>
                    <label for="f-min" class="block text-[11px] font-bold uppercase tracking-wider text-taupe-500 mb-1">Min Budget (₱)</label>
                    <input id="f-min" type="number" name="min_price" value="{{ $minPrice }}" min="500" step="100" placeholder="1500" class="qs-input">
                </div>

                <div>
                    <label for="f-max" class="block text-[11px] font-bold uppercase tracking-wider text-taupe-500 mb-1">Max Budget (₱)</label>
                    <input id="f-max" type="number" name="max_price" value="{{ $maxPrice }}" min="500" step="100" placeholder="5000" class="qs-input">
                </div>

                <div>
                    <label for="f-gender" class="block text-[11px] font-bold uppercase tracking-wider text-taupe-500 mb-1">Gender Policy</label>
                    <select id="f-gender" name="gender_policy" class="qs-input">
                        <option value="">Any Policy</option>
                        @foreach(array_keys(\App\Support\Mindoro::genderPolicies()) as $gp)
                            <option value="{{ $gp }}" @selected($gender === $gp)>{{ $gp }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="f-curfew" class="block text-[11px] font-bold uppercase tracking-wider text-taupe-500 mb-1">Curfew Policy</label>
                    <select id="f-curfew" name="curfew" class="qs-input">
                        <option value="">Any Curfew</option>
                        <option value="flexible" @selected($curfew === 'flexible')>Flexible / No Curfew</option>
                        <option value="with_curfew" @selected($curfew === 'with_curfew')>With Gate Curfew</option>
                    </select>
                </div>

                <div>
                    <label for="f-movein" class="block text-[11px] font-bold uppercase tracking-wider text-taupe-500 mb-1">Target Move-In</label>
                    <input id="f-movein" type="date" name="move_in" value="{{ $moveIn }}" min="{{ now()->toDateString() }}" class="qs-input">
                </div>

                <div>
                    <label for="f-sort" class="block text-[11px] font-bold uppercase tracking-wider text-taupe-500 mb-1">Sort By</label>
                    <select id="f-sort" name="sort" class="qs-input">
                        <option value="recommended" @selected($sort === 'recommended')>Recommended</option>
                        <option value="price_asc" @selected($sort === 'price_asc')>Price: Lowest First</option>
                        <option value="price_desc" @selected($sort === 'price_desc')>Price: Highest First</option>
                        <option value="recent" @selected($sort === 'recent')>Recently Added</option>
                    </select>
                </div>
            </div>

            {{-- Amenity & Availability Checkboxes --}}
            <div class="pt-3 border-t border-beige-100">
                <div class="grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-x-4 gap-y-2.5 text-xs sm:text-sm text-charcoal-800">
                    <label class="inline-flex items-center gap-1.5 cursor-pointer">
                        <input type="checkbox" name="wifi" value="1" @checked(request()->boolean('wifi')) class="rounded border-beige-300 text-gold-600 focus:ring-gold-500">
                        <span>Wi-Fi</span>
                    </label>
                    <label class="inline-flex items-center gap-1.5 cursor-pointer">
                        <input type="checkbox" name="electricity_included" value="1" @checked(request()->boolean('electricity_included')) class="rounded border-beige-300 text-gold-600 focus:ring-gold-500">
                        <span>Electricity Included</span>
                    </label>
                    <label class="inline-flex items-center gap-1.5 cursor-pointer">
                        <input type="checkbox" name="water_included" value="1" @checked(request()->boolean('water_included')) class="rounded border-beige-300 text-gold-600 focus:ring-gold-500">
                        <span>Water Included</span>
                    </label>
                    <label class="inline-flex items-center gap-1.5 cursor-pointer">
                        <input type="checkbox" name="aircon" value="1" @checked(request()->boolean('aircon')) class="rounded border-beige-300 text-gold-600 focus:ring-gold-500">
                        <span>Air Conditioning</span>
                    </label>
                    <label class="inline-flex items-center gap-1.5 cursor-pointer">
                        <input type="checkbox" name="furnished" value="1" @checked(request()->boolean('furnished')) class="rounded border-beige-300 text-gold-600 focus:ring-gold-500">
                        <span>Furnished</span>
                    </label>
                    <label class="inline-flex items-center gap-1.5 cursor-pointer">
                        <input type="checkbox" name="available_only" value="1" @checked(request()->boolean('available_only')) class="rounded border-beige-300 text-gold-600 focus:ring-gold-500">
                        <span>Available Beds Only</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="pt-3 border-t border-beige-100 flex flex-col sm:flex-row sm:items-center justify-end gap-2.5">
            <div class="grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-2.5 w-full sm:w-auto">
                <a href="{{ route('boarding-houses.index') }}" class="qs-btn-cream justify-center whitespace-nowrap px-4 py-2.5 rounded-full text-xs sm:text-sm inline-flex items-center gap-1.5">
                    <x-icon name="rotate-ccw" class="w-3.5 h-3.5 shrink-0" />
                    <span>Reset</span>
                </a>
                <button type="submit" class="qs-shine qs-btn-gold justify-center whitespace-nowrap px-5 py-2.5 rounded-full text-xs sm:text-sm inline-flex items-center gap-2 shadow-sm">
                    <x-icon name="search" class="w-4 h-4 shrink-0" />
                    <span>Search <span class="hidden sm:inline">Boarding Houses</span><span class="sm:hidden">Stays</span></span>
                </button>
            </div>
        </div>
    </form>

    {{-- Interactive Map + Results --}}
    <x-boarding-map
        mapId="browseMindoroMap"
        mode="browse"
        :properties="$properties->getCollection()"
        :isGuest="!auth()->check()"
    />

    @if($properties->isEmpty())
        <div class="qs-card p-10 text-center space-y-3">
            <div class="w-12 h-12 mx-auto rounded-2xl bg-cream-100 border border-beige-200 flex items-center justify-center text-gold-600">
                <x-icon name="search" class="w-6 h-6" />
            </div>
            <h2 class="text-lg font-bold text-charcoal-900">No matching boarding houses found</h2>
            <p class="text-sm text-taupe-500 max-w-md mx-auto">
                Try clearing some utility filters or broadening your budget across Oriental and Occidental Mindoro.
            </p>
            <div>
                <a href="{{ route('boarding-houses.index') }}" class="qs-btn-dark inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-sm">
                    <span>Show All Verified Listings</span>
                </a>
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($properties as $property)
                <div data-reveal data-reveal-delay="{{ ($loop->index % 3) * 60 }}">
                    <x-property-card
                        :property="$property"
                        :isGuest="!auth()->check()"
                        :favorited="in_array($property->id, $favoriteIds, true)"
                    />
                </div>
            @endforeach
        </div>

        <div class="pt-4">
            {{ $properties->links() }}
        </div>
    @endif
</div>

<x-guest-auth-modal />
@endsection
