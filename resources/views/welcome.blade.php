@extends('layouts.app')

@section('title', 'QuickStay — Verified Boarding Houses Across Mindoro')

@section('content')
    @php
        $isGuest = !auth()->check();
    @endphp

    {{-- Panoramic Luxury Hero with Integrated Boarding House Search --}}
    <section class="relative bg-charcoal-950 text-ivory-100">
        <div class="relative min-h-[29rem] sm:min-h-[34rem] lg:min-h-[36rem] flex items-center overflow-hidden">
            {{-- Background Panoramic Residence Photograph --}}
            <img
                src="/images/hero-luxury-stay.png"
                alt="Sunlit QuickStay boarding residence interior in Mindoro"
                width="1024"
                height="576"
                fetchpriority="high"
                decoding="sync"
                class="qs-hero-parallax absolute inset-0 w-full h-full object-cover object-center"
            >
            {{-- Refined Gradient Scrim for Crisp Typography --}}
            <div class="absolute inset-0 bg-gradient-to-r from-charcoal-950/90 via-charcoal-950/65 to-charcoal-950/25"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-charcoal-950/75 via-transparent to-charcoal-950/35"></div>

            <div class="relative z-10 max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 pt-7 pb-14 sm:pt-12 sm:pb-24 lg:py-20">
                <div class="max-w-2xl space-y-4 sm:space-y-5">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-charcoal-900/80 border border-gold-400/40 text-[11px] sm:text-xs font-semibold text-gold-300 qs-hero-anim" style="--qs-delay: 0ms">
                        <span class="qs-beacon bg-gold-400 shrink-0" aria-hidden="true"></span>
                        <span>Verified Boarding Houses &bull; ID-Checked Owners &bull; Mindoro</span>
                    </div>

                    <h1 class="font-display font-extrabold tracking-tight leading-[1.08] text-white qs-hero-anim" style="--qs-delay: 70ms; font-size: clamp(1.85rem, 1.3rem + 2.6vw, 3.55rem);">
                        Find a verified boarding house that feels like <span class="text-gold-400">home</span> in Mindoro.
                    </h1>

                    <p class="text-sm sm:text-base lg:text-lg text-ivory-200/90 max-w-xl leading-relaxed qs-hero-anim" style="--qs-delay: 130ms">
                        Discover verified private rooms, shared student dormitories, and bedspaces across Calapan City, San Jose, Pinamalayan, Victoria, Mamburao, and Sablayan.
                    </p>

                    {{-- Trust Highlight Badges --}}
                    <div class="flex flex-wrap items-center gap-3 sm:gap-5 pt-1 text-xs sm:text-sm font-medium text-ivory-100 qs-hero-anim" style="--qs-delay: 180ms">
                        <span class="inline-flex items-center gap-2">
                            <span class="w-7 h-7 rounded-lg bg-gold-500/20 border border-gold-400/40 flex items-center justify-center text-gold-400">
                                <x-icon name="shield-check" class="w-4 h-4" />
                            </span>
                            <span>Verified Boarding Houses</span>
                        </span>
                        <span class="inline-flex items-center gap-2">
                            <span class="w-7 h-7 rounded-lg bg-gold-500/20 border border-gold-400/40 flex items-center justify-center text-gold-400">
                                <x-icon name="bed-double" class="w-4 h-4" />
                            </span>
                            <span>Real-Time Bedspace Slots</span>
                        </span>
                        <span class="inline-flex items-center gap-2">
                            <span class="w-7 h-7 rounded-lg bg-gold-500/20 border border-gold-400/40 flex items-center justify-center text-gold-400">
                                <x-icon name="handshake" class="w-4 h-4" />
                            </span>
                            <span>Trusted Local Landlords</span>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Floating Integrated Pill Search Bar (Overlaps Bottom Edge on Desktop, Responsive Card on Mobile) --}}
        <div class="relative z-20 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 sm:-mt-10 pb-4 qs-hero-anim" style="--qs-delay: 230ms">
            <search>
                <form action="{{ route('home') }}#listings" method="GET"
                    class="bg-white p-3 sm:p-2.5 rounded-2xl sm:rounded-full shadow-elevated border border-beige-200 grid grid-cols-1 md:grid-cols-12 gap-2 sm:gap-1 items-center text-charcoal-900">
                    {{-- Municipality / Keyword --}}
                    <div class="qs-search-segment md:col-span-4 flex items-center gap-3 px-3.5 py-2 rounded-xl md:rounded-full hover:bg-ivory-100 transition">
                        <span class="qs-seg-icon w-9 h-9 rounded-full bg-cream-100 text-charcoal-800 flex items-center justify-center shrink-0">
                            <x-icon name="map-pin" class="w-4 h-4 text-gold-600" />
                        </span>
                        <div class="min-w-0 flex-1">
                            <label for="home-search" class="block text-[11px] font-bold uppercase tracking-wider text-charcoal-900">Municipality or Area</label>
                            <input
                                id="home-search"
                                type="search"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Calapan, San Jose, Galera..."
                                class="w-full p-0 border-0 focus:ring-0 text-sm text-charcoal-900 placeholder:text-taupe-400 bg-transparent"
                            >
                        </div>
                    </div>

                    {{-- Boarding Type --}}
                    <div class="qs-search-segment md:col-span-3 flex items-center gap-3 px-3.5 py-2 border-t md:border-t-0 md:border-l border-beige-200 rounded-xl md:rounded-none hover:bg-ivory-100 transition">
                        <span class="qs-seg-icon w-9 h-9 rounded-full bg-cream-100 text-charcoal-800 flex items-center justify-center shrink-0">
                            <x-icon name="bed-double" class="w-4 h-4 text-gold-600" />
                        </span>
                        <div class="min-w-0 flex-1">
                            <label for="home-type" class="block text-[11px] font-bold uppercase tracking-wider text-charcoal-900">Room Type</label>
                            <select id="home-type" name="type" class="w-full p-0 pr-6 border-0 focus:ring-0 text-sm font-medium text-charcoal-800 bg-transparent">
                                <option value="all">Any Boarding Type</option>
                                @foreach($propertyTypes as $ptype)
                                    <option value="{{ $ptype }}" @selected(request('type') === $ptype)>{{ $ptype }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Monthly Budget --}}
                    <div class="qs-search-segment md:col-span-3 flex items-center gap-3 px-3.5 py-2 border-t md:border-t-0 md:border-l border-beige-200 rounded-xl md:rounded-none hover:bg-ivory-100 transition">
                        <span class="qs-seg-icon w-9 h-9 rounded-full bg-cream-100 text-charcoal-800 flex items-center justify-center shrink-0">
                            <x-icon name="wallet" class="w-4 h-4 text-gold-600" />
                        </span>
                        <div class="min-w-0 flex-1">
                            <label for="home-budget" class="block text-[11px] font-bold uppercase tracking-wider text-charcoal-900">Monthly Budget</label>
                            <select id="home-budget" name="max_price" class="w-full p-0 pr-6 border-0 focus:ring-0 text-sm font-medium text-charcoal-800 bg-transparent">
                                <option value="">Any Budget</option>
                                <option value="2500" @selected((string) request('max_price') === '2500')>Under ₱2,500/mo</option>
                                <option value="3500" @selected((string) request('max_price') === '3500')>Under ₱3,500/mo</option>
                                <option value="5000" @selected((string) request('max_price') === '5000')>Under ₱5,000/mo</option>
                                <option value="8000" @selected((string) request('max_price') === '8000')>Under ₱8,000/mo</option>
                            </select>
                        </div>
                    </div>

                    {{-- Submit --}}
                    <div class="md:col-span-2 pt-1 md:pt-0">
                        <button type="submit" class="qs-shine qs-btn-gold w-full min-h-[48px] px-5 py-3 rounded-xl md:rounded-full text-sm inline-flex items-center justify-center gap-2 shadow-gold">
                            <x-icon name="search" class="w-4 h-4" />
                            <span>Find Rooms</span>
                        </button>
                    </div>
                </form>
            </search>
        </div>
    </section>

    {{-- Real Database Trust Strip --}}
    <section aria-label="Mindoro verified metrics" class="bg-ivory-100 border-b border-beige-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
            <dl data-reveal class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                <div class="qs-kpi-tile flex items-center gap-3.5 p-3.5 sm:p-4 rounded-2xl bg-white border border-beige-200 shadow-sm">
                    <span class="qs-kpi-icon w-11 h-11 rounded-xl bg-cream-100 border border-beige-200 flex items-center justify-center text-gold-600 shrink-0">
                        <x-icon name="building-2" class="w-5 h-5" />
                    </span>
                    <div>
                        <dd class="text-xl sm:text-2xl font-extrabold font-mono text-charcoal-900" data-count-to="{{ $stats['verified_stays'] }}">{{ $stats['verified_stays'] }}</dd>
                        <dt class="text-xs font-medium text-taupe-500">Boarding Houses</dt>
                    </div>
                </div>

                <div class="qs-kpi-tile flex items-center gap-3.5 p-3.5 sm:p-4 rounded-2xl bg-white border border-beige-200 shadow-sm">
                    <span class="qs-kpi-icon w-11 h-11 rounded-xl bg-cream-100 border border-beige-200 flex items-center justify-center text-gold-600 shrink-0">
                        <x-icon name="bed-double" class="w-5 h-5" />
                    </span>
                    <div>
                        <dd class="text-xl sm:text-2xl font-extrabold font-mono text-charcoal-900" data-count-to="{{ $stats['available_bedspaces'] ?? $stats['verified_owners'] }}">{{ $stats['available_bedspaces'] ?? $stats['verified_owners'] }}</dd>
                        <dt class="text-xs font-medium text-taupe-500">Open Bedspaces</dt>
                    </div>
                </div>

                <div class="qs-kpi-tile flex items-center gap-3.5 p-3.5 sm:p-4 rounded-2xl bg-white border border-beige-200 shadow-sm">
                    <span class="qs-kpi-icon w-11 h-11 rounded-xl bg-cream-100 border border-beige-200 flex items-center justify-center text-gold-600 shrink-0">
                        <x-icon name="map-pin" class="w-5 h-5" />
                    </span>
                    <div>
                        <dd class="text-xl sm:text-2xl font-extrabold font-mono text-charcoal-900" data-count-to="{{ $stats['cities'] }}">{{ $stats['cities'] }}</dd>
                        <dt class="text-xs font-medium text-taupe-500">Oriental Mindoro Towns</dt>
                    </div>
                </div>

                <div class="qs-kpi-tile flex items-center gap-3.5 p-3.5 sm:p-4 rounded-2xl bg-white border border-beige-200 shadow-sm">
                    <span class="qs-kpi-icon w-11 h-11 rounded-xl bg-cream-100 border border-beige-200 flex items-center justify-center text-gold-600 shrink-0">
                        <x-icon name="star" class="w-5 h-5 fill-gold-400" />
                    </span>
                    <div>
                        @if($stats['total_reviews'] > 0)
                            <dd class="text-xl sm:text-2xl font-extrabold font-mono text-charcoal-900">{{ number_format($stats['avg_rating'], 1) }}<span class="text-xs font-sans font-semibold text-taupe-500"> / 5</span></dd>
                        @else
                            <dd class="text-xl sm:text-2xl font-extrabold font-mono text-charcoal-900">New</dd>
                        @endif
                        <dt class="text-xs font-medium text-taupe-500">Average Rating ({{ $stats['total_reviews'] }} reviews)</dt>
                    </div>
                </div>
            </dl>
        </div>
    </section>

    {{-- Interactive Oriental Mindoro Property Locations Map --}}
    <section id="mindoro-map" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 sm:pt-10 pb-2">
        <x-boarding-map
            :properties="$properties"
            map-id="landingMindoroMap"
            title="Boarding House Map — Oriental Mindoro"
            subtitle="Explore verified boarding houses across Calapan City, Victoria, Puerto Galera, Naujan, Pinamalayan, Socorro, and Roxas. Click any price pin for details."
        />
    </section>

    {{-- Featured Stays Horizontal Carousel + Municipality Filter Strip --}}
    <section id="featured-scroll" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 sm:pt-10 pb-6 space-y-6">
        @if($isGuest)
            <div data-reveal class="p-4 sm:p-5 rounded-2xl bg-cream-100 border border-beige-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-sm">
                <div class="flex items-start sm:items-center gap-3 text-xs sm:text-sm text-charcoal-800">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-gold-100 border border-gold-300 text-charcoal-900 font-bold text-[11px] uppercase tracking-wider shrink-0">
                        <x-icon name="eye" class="w-3.5 h-3.5 text-gold-700" />
                        <span>Guest Preview</span>
                    </span>
                    <span>
                        Scroll and locate Oriental Mindoro boarding houses freely. <strong class="font-semibold text-charcoal-900">Exact street addresses, full photo galleries, co-boarders, reviews, and direct landlord chat</strong> unlock after sign-in.
                    </span>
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

        {{-- Horizontally Scrollable Oriental Mindoro Municipality Quick Filter Pills --}}
        @if($cities->isNotEmpty())
            <div data-reveal class="space-y-2">
                <div class="flex items-center justify-between text-xs font-bold uppercase tracking-wider text-taupe-500">
                    <span>Explore by Oriental Mindoro Municipality</span>
                    <span class="sm:hidden">Swipe</span>
                </div>
                <div class="qs-pill-scroll" role="navigation" aria-label="Filter verified boarding houses by municipality">
                    <a href="{{ route('home', array_filter(['type' => request('type'), 'status' => request('status'), 'max_price' => request('max_price')])) }}#featured-scroll"
                       class="shrink-0 px-4 py-2 rounded-full text-xs font-semibold border transition active:scale-95 {{ !request('city') || request('city') === 'all' ? 'bg-charcoal-900 text-ivory-100 border-charcoal-900 shadow-sm' : 'bg-white text-charcoal-800 border-beige-200 hover:bg-cream-100' }}">
                        All Towns ({{ $stats['verified_stays'] }})
                    </a>
                    @foreach($cities as $cityName)
                        <a href="{{ route('home', array_filter(['city' => $cityName, 'type' => request('type'), 'status' => request('status'), 'max_price' => request('max_price')])) }}#featured-scroll"
                           class="shrink-0 px-4 py-2 rounded-full text-xs font-semibold border transition active:scale-95 {{ request('city') === $cityName ? 'bg-charcoal-900 text-ivory-100 border-charcoal-900 shadow-sm' : 'bg-white text-charcoal-800 border-beige-200 hover:bg-cream-100' }}">
                            {{ $cityName }}
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Carousel Section --}}
        @if($carouselProperties->isNotEmpty())
            <div data-carousel data-reveal aria-roledescription="carousel" aria-label="Scrollable verified boarding houses showcase" class="qs-wide-carousel space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                    <div class="flex items-start gap-3">
                        <span class="w-1 h-8 rounded-full bg-gold-500 mt-1 shrink-0" aria-hidden="true"></span>
                        <div>
                            <h2 class="font-display text-xl sm:text-3xl font-extrabold text-charcoal-900">
                                {{ $hasActiveFilter ? 'Matching Boarding Houses' : 'Scroll Featured Boarding Houses' }}
                            </h2>
                            <p class="text-xs sm:text-sm text-taupe-500 mt-0.5">
                                Handpicked Oriental Mindoro boarding houses checked for safety, clean utilities, and accessible campus routes.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 self-start sm:self-auto">
                        <span class="text-xs font-mono font-semibold text-taupe-500 mr-1" data-carousel-counter>
                            1 / {{ $carouselProperties->count() }}
                        </span>
                        <button type="button" data-direction="previous" aria-label="Previous boarding house" class="w-10 h-10 rounded-full border border-beige-200 bg-white hover:bg-cream-100 text-charcoal-900 flex items-center justify-center shadow-sm transition active:scale-90">
                            <x-icon name="chevron-left" class="w-5 h-5" />
                        </button>
                        <button type="button" data-direction="next" aria-label="Next boarding house" class="w-10 h-10 rounded-full border border-beige-200 bg-white hover:bg-cream-100 text-charcoal-900 flex items-center justify-center shadow-sm transition active:scale-90">
                            <x-icon name="chevron-right" class="w-5 h-5" />
                        </button>
                        <a href="#listings" class="hidden sm:inline-flex items-center gap-1.5 ml-2 px-4 py-2 rounded-full border border-beige-200 bg-white hover:bg-cream-100 text-xs font-semibold text-charcoal-900 shadow-sm transition">
                            <span>View All Boarding Houses</span>
                            <x-icon name="arrow-right" class="w-3.5 h-3.5 text-gold-600" />
                        </a>
                    </div>
                </div>

                <div class="qs-carousel-track" tabindex="0" role="group" aria-label="Scrollable verified boarding house cards">
                    @foreach($carouselProperties as $idx => $carouselProp)
                        <div role="group" aria-roledescription="slide" aria-label="{{ $idx + 1 }} of {{ $carouselProperties->count() }}" class="qs-carousel-slide">
                            <x-property-card :property="$carouselProp" />
                        </div>
                    @endforeach
                </div>

                <p class="visually-hidden" role="status" aria-live="polite" data-carousel-status></p>
                <nav class="qs-carousel-markers flex items-center justify-center gap-1 flex-wrap" aria-label="Choose a featured boarding house slide"></nav>
            </div>
        @endif
    </section>

    {{-- Verified Boarding Directory Grid --}}
    <section id="listings" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 space-y-6">
        <div data-reveal class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div class="flex items-start gap-3">
                <span class="w-1 h-8 rounded-full bg-gold-500 mt-1 shrink-0" aria-hidden="true"></span>
                <div>
                    <h2 class="font-display text-xl sm:text-3xl font-extrabold text-charcoal-900">
                        {{ $isGuest ? 'Oriental Mindoro Boarding Preview' : 'All Verified Boarding Houses' }}
                    </h2>
                    <p class="text-xs sm:text-sm text-taupe-500 mt-1">
                        @if($isGuest && $lockedPropertiesCount > 0)
                            Showing {{ $visibleProperties->count() }} of {{ $properties->count() }} verified boarding houses in Guest Preview.
                        @else
                            Showing {{ $visibleProperties->count() }} verified {{ Str::plural('boarding house', $visibleProperties->count()) }} in Oriental Mindoro.
                        @endif
                    </p>
                </div>
            </div>

            {{-- Filter Chips --}}
            <div class="qs-pill-scroll md:flex-wrap md:overflow-visible items-center gap-2">
                <a href="{{ route('home') }}#listings" class="shrink-0 px-3.5 py-2 rounded-full text-xs font-semibold border transition active:scale-95 {{ !request('status') && (!request('type') || request('type') === 'all') && (!request('city') || request('city') === 'all') && !request('max_price') ? 'bg-charcoal-900 text-ivory-100 border-charcoal-900 shadow-sm' : 'bg-white text-charcoal-800 border-beige-200 hover:bg-cream-100' }}">
                    All Rooms
                </a>
                <a href="{{ route('home', array_filter(['status' => 'available', 'city' => request('city'), 'type' => request('type'), 'max_price' => request('max_price')])) }}#listings" class="shrink-0 px-3.5 py-2 rounded-full text-xs font-semibold border transition active:scale-95 {{ request('status') === 'available' ? 'bg-charcoal-900 text-ivory-100 border-charcoal-900 shadow-sm' : 'bg-white text-charcoal-800 border-beige-200 hover:bg-cream-100' }}">
                    Available Now
                </a>
                <a href="{{ route('home', array_filter(['status' => 'partial', 'city' => request('city'), 'type' => request('type'), 'max_price' => request('max_price')])) }}#listings" class="shrink-0 px-3.5 py-2 rounded-full text-xs font-semibold border transition active:scale-95 {{ request('status') === 'partial' ? 'bg-charcoal-900 text-ivory-100 border-charcoal-900 shadow-sm' : 'bg-white text-charcoal-800 border-beige-200 hover:bg-cream-100' }}">
                    Bedspaces Left
                </a>
                @foreach($propertyTypes->take(4) as $ptype)
                    <a href="{{ route('home', array_filter(['type' => $ptype, 'city' => request('city'), 'status' => request('status'), 'max_price' => request('max_price')])) }}#listings"
                       class="shrink-0 px-3.5 py-2 rounded-full text-xs font-semibold border transition active:scale-95 {{ request('type') === $ptype ? 'bg-gold-500 text-charcoal-900 border-gold-600 shadow-sm' : 'bg-white text-charcoal-800 border-beige-200 hover:bg-cream-100' }}">
                        {{ $ptype }}
                    </a>
                @endforeach
            </div>
        </div>

        @if($visibleProperties->isNotEmpty())
            <div class="qs-feed-grid grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
                @foreach($visibleProperties as $idx => $property)
                    <div data-reveal data-reveal-delay="{{ ($idx % 3) * 70 }}">
                        <x-property-card :property="$property" :adaptive="true" />
                    </div>
                @endforeach
            </div>

            @if($isGuest)
                <div data-reveal="scale" class="mt-8 rounded-3xl bg-charcoal-900 text-ivory-100 p-6 sm:p-8 shadow-elevated flex flex-col lg:flex-row lg:items-center justify-between gap-6 border border-charcoal-700">
                    <div class="space-y-2 max-w-2xl">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-charcoal-800 border border-gold-500/40 text-xs font-semibold text-gold-400">
                            <x-icon name="lock" class="w-3.5 h-3.5" />
                            <span>Member Access Required for Full Directory</span>
                        </span>
                        <h3 class="font-display text-xl sm:text-2xl font-bold text-white">
                            @if($lockedPropertiesCount > 0)
                                Unlock {{ $lockedPropertiesCount }} more verified boarding {{ Str::plural('house', $lockedPropertiesCount) }} across Oriental Mindoro
                            @else
                                Unlock exact street addresses, map directions &amp; direct host chat
                            @endif
                        </h3>
                        <p class="text-sm text-ivory-200/80 leading-relaxed">
                            Create a free QuickStay account to reveal exact street pins, view full photo galleries, check curfew rules &amp; co-boarders, and message landlords directly.
                        </p>
                    </div>
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 shrink-0">
                        <a href="{{ route('login') }}" class="qs-shine qs-btn-gold min-h-[46px] px-6 py-2.5 rounded-full text-sm flex items-center justify-center gap-2">
                            <span>Sign In to Unlock</span>
                            <x-icon name="arrow-right" class="w-4 h-4" />
                        </a>
                        <a href="{{ route('register') }}" class="min-h-[46px] px-6 py-2.5 rounded-full bg-charcoal-800 hover:bg-charcoal-700 border border-charcoal-700 text-ivory-100 text-sm font-semibold flex items-center justify-center transition">
                            Join Free
                        </a>
                    </div>
                </div>
            @endif
        @else
            <div class="qs-card p-10 text-center space-y-3">
                <div class="w-12 h-12 rounded-2xl bg-cream-100 border border-beige-200 text-gold-600 flex items-center justify-center mx-auto">
                    <x-icon name="search" class="w-5 h-5" />
                </div>
                <h3 class="text-lg font-bold text-charcoal-900">No matching Oriental Mindoro boarding houses found</h3>
                <p class="text-sm text-taupe-500 max-w-md mx-auto">Try widening your monthly budget or clearing town filters to view available rooms across the province.</p>
                <a href="{{ route('home') }}#listings" class="mt-2 inline-flex items-center gap-2 px-5 py-2.5 rounded-full qs-btn-gold text-sm">
                    <x-icon name="rotate-ccw" class="w-4 h-4" />
                    <span>Reset Filters</span>
                </a>
            </div>
        @endif
    </section>

    {{-- Dark Charcoal Panoramic Banner: How QuickStay Works --}}
    <section id="how-it-works" tabindex="-1" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div data-reveal class="rounded-3xl bg-charcoal-900 text-ivory-100 overflow-hidden shadow-elevated border border-charcoal-800">
            <div class="grid grid-cols-1 lg:grid-cols-12 items-center">
                <div class="lg:col-span-4 relative min-h-[13rem] h-full hidden sm:block">
                    <img src="/images/properties/coliving-makati.jpg" alt="Sunlit QuickStay common study and dining area" width="1280" height="720" decoding="async" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-r from-transparent to-charcoal-900/95"></div>
                </div>

                <div class="lg:col-span-8 p-6 sm:p-8 lg:p-10 space-y-6">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-gold-400">Simple Process</span>
                            <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-white mt-1">How QuickStay works?</h2>
                            <p class="text-xs sm:text-sm text-ivory-200/75 mt-1">Find your Oriental Mindoro boarding house in 3 easy steps.</p>
                        </div>
                        <a href="{{ auth()->check() ? route('dashboard') : route('register') }}" class="qs-shine qs-btn-gold inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-xs sm:text-sm shrink-0 self-start sm:self-auto">
                            <span>Explore More</span>
                            <x-icon name="arrow-right" class="w-4 h-4" />
                        </a>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2 border-t border-charcoal-800">
                        <div class="qs-kpi-tile p-2 -m-2 rounded-2xl border border-transparent hover:border-charcoal-700 hover:bg-charcoal-800/50 flex items-start gap-3">
                            <span class="qs-kpi-icon w-8 h-8 rounded-full bg-gold-500 text-charcoal-900 font-bold text-sm flex items-center justify-center shrink-0">1</span>
                            <div>
                                <div class="font-bold text-sm text-white flex items-center gap-1.5">
                                    <x-icon name="map-pin" class="w-4 h-4 text-gold-400" />
                                    <span>Locate on Mindoro Map</span>
                                </div>
                                <p class="text-xs text-ivory-200/75 mt-1 leading-relaxed">Filter boarding houses by municipality, campus proximity, room type, and monthly budget.</p>
                            </div>
                        </div>

                        <div class="qs-kpi-tile p-2 -m-2 rounded-2xl border border-transparent hover:border-charcoal-700 hover:bg-charcoal-800/50 flex items-start gap-3">
                            <span class="qs-kpi-icon w-8 h-8 rounded-full bg-gold-500 text-charcoal-900 font-bold text-sm flex items-center justify-center shrink-0">2</span>
                            <div>
                                <div class="font-bold text-sm text-white flex items-center gap-1.5">
                                    <x-icon name="message-circle" class="w-4 h-4 text-gold-400" />
                                    <span>Chat Verified Landlords</span>
                                </div>
                                <p class="text-xs text-ivory-200/75 mt-1 leading-relaxed">Message ID-checked boarding house owners to schedule an ocular visit or ask utility inclusions.</p>
                            </div>
                        </div>

                        <div class="qs-kpi-tile p-2 -m-2 rounded-2xl border border-transparent hover:border-charcoal-700 hover:bg-charcoal-800/50 flex items-start gap-3">
                            <span class="qs-kpi-icon w-8 h-8 rounded-full bg-gold-500 text-charcoal-900 font-bold text-sm flex items-center justify-center shrink-0">3</span>
                            <div>
                                <div class="font-bold text-sm text-white flex items-center gap-1.5">
                                    <x-icon name="shield-check" class="w-4 h-4 text-gold-400" />
                                    <span>Move In Confidently</span>
                                </div>
                                <p class="text-xs text-ivory-200/75 mt-1 leading-relaxed">Review curfew rules, drinking water/Wi-Fi perks, and verified boarder feedback before settling in.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Why Choose QuickStay / About Section + FAQ --}}
    <section id="about" tabindex="-1" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-10">
        <div data-reveal class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-5 space-y-4">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-gold-50 border border-gold-200 text-xs font-bold uppercase tracking-wider text-gold-700">
                    Why Choose QuickStay
                </span>
                <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-charcoal-900">
                    Trusted by boarders &amp; landlords across Mindoro.
                </h2>
                <p class="text-sm sm:text-base text-taupe-500 leading-relaxed">
                    Whether you are studying at DWCC, MinSU, or OMSC, or working in Calapan, San Jose, Pinamalayan, Mamburao, Sablayan, Puerto Galera, or Roxas, QuickStay verifies owner IDs and tracks live room and bedspace availability before listings publish.
                </p>
                <div class="pt-1">
                    <a href="{{ route('boarding-houses.index') }}" class="qs-btn-cream inline-flex items-center gap-2 px-4 py-2.5 rounded-full text-xs sm:text-sm font-semibold">
                        <x-icon name="sliders-horizontal" class="w-4 h-4 text-gold-600" />
                        <span>Browse All Mindoro Filters</span>
                    </a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                    <div class="qs-kpi-tile p-4 rounded-2xl bg-white border border-beige-200 space-y-1.5">
                        <x-icon name="badge-check" class="qs-kpi-icon w-5 h-5 text-gold-600 inline-block" />
                        <div class="font-bold text-sm text-charcoal-900">Verified Landlords</div>
                        <p class="text-xs text-taupe-500">Every owner government ID and boarding house listing is inspected before going live.</p>
                    </div>
                    <div class="qs-kpi-tile p-4 rounded-2xl bg-white border border-beige-200 space-y-1.5">
                        <x-icon name="lock" class="qs-kpi-icon w-5 h-5 text-gold-600 inline-block" />
                        <div class="font-bold text-sm text-charcoal-900">Boarder Privacy</div>
                        <p class="text-xs text-taupe-500">Exact house pins, contracts, and co-boarders unlock only for signed-in accounts.</p>
                    </div>
                </div>
            </div>

            {{-- Frequently Asked Questions Accordion --}}
            <section id="faq" aria-label="Frequently asked questions" class="lg:col-span-7 space-y-3">
                <div class="mb-4 flex items-end justify-between gap-2">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-gold-700">Frequently Asked Questions</span>
                        <h3 class="font-display text-xl sm:text-2xl font-bold text-charcoal-900 mt-1">Common boarding house questions</h3>
                    </div>
                    <a href="{{ route('faq') }}" class="text-xs font-bold text-gold-700 hover:underline whitespace-nowrap">All FAQs &rarr;</a>
                </div>

                <details class="qs-accordion" open>
                    <summary>
                        <span>Can I browse Oriental &amp; Occidental Mindoro boarding houses on the map before signing in?</span>
                        <x-icon name="chevron-down" class="w-4 h-4 text-gold-600 qs-accordion-icon" />
                    </summary>
                    <p class="px-4 pb-4 text-xs sm:text-sm text-taupe-600 leading-relaxed">
                        Yes! Visitors can freely browse towns across Oriental and Occidental Mindoro (Calapan City, San Jose, Victoria, Pinamalayan, Mamburao, Sablayan, Roxas, Puerto Galera) and compare monthly room/bedspace prices. Exact street pins, room applications, and landlord chat unlock upon free sign-in.
                    </p>
                </details>

                <details class="qs-accordion">
                    <summary>
                        <span>How does QuickStay verify boarding house landlords?</span>
                        <x-icon name="chevron-down" class="w-4 h-4 text-gold-600 qs-accordion-icon" />
                    </summary>
                    <p class="px-4 pb-4 text-xs sm:text-sm text-taupe-600 leading-relaxed">
                        Every landlord submits a valid government ID and local mobile number during sign-up. QuickStay administrators verify identity records and pinned boarding house details before granting Verified status.
                    </p>
                </details>

                <details class="qs-accordion">
                    <summary>
                        <span>Are there booking fees for students or boarders?</span>
                        <x-icon name="chevron-down" class="w-4 h-4 text-gold-600 qs-accordion-icon" />
                    </summary>
                    <p class="px-4 pb-4 text-xs sm:text-sm text-taupe-600 leading-relaxed">
                        Zero finder fees for boarders. Signing up is completely free and lets you save favorites, apply for rooms or bedspaces, track invoices, and chat landlords directly.
                    </p>
                </details>
            </section>
        </div>
    </section>

    {{-- Contact & Host CTA Card --}}
    <section id="contact" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
        <div data-reveal="scale" class="rounded-3xl bg-cream-100 border border-beige-200 p-6 sm:p-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2 max-w-xl">
                <span class="text-xs font-bold uppercase tracking-wider text-gold-700">Own a boarding house in Mindoro?</span>
                <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-charcoal-900">List your rooms &amp; bedspaces on QuickStay Mindoro</h2>
                <p class="text-sm text-taupe-600">
                    Questions about listing verification or tenant billing? Reach us at <a href="mailto:hello@quickstay.ph" class="font-semibold text-charcoal-900 underline decoration-gold-500">hello@quickstay.ph</a> or open our <a href="{{ route('contact') }}" class="font-semibold text-gold-700 underline">support form</a>.
                </p>
            </div>
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 shrink-0">
                @auth
                    <a href="{{ route('dashboard') }}" class="qs-shine qs-btn-gold min-h-[46px] px-6 py-2.5 rounded-full text-sm inline-flex items-center justify-center gap-2">
                        <span>Go to My Dashboard</span>
                        <x-icon name="arrow-right" class="w-4 h-4" />
                    </a>
                @else
                    <a href="{{ route('register') }}?role=owner" class="qs-shine qs-btn-gold min-h-[46px] px-6 py-2.5 rounded-full text-sm inline-flex items-center justify-center gap-2">
                        <x-icon name="building-2" class="w-4 h-4" />
                        <span>List Boarding House</span>
                    </a>
                    <a href="{{ route('login') }}" class="qs-btn-dark min-h-[46px] px-6 py-2.5 rounded-full text-sm inline-flex items-center justify-center">
                        Sign In
                    </a>
                @endauth
            </div>
        </div>
    </section>

    @if($isGuest)
        <x-guest-auth-modal />
    @elseif(auth()->check() && auth()->user()->isTenant())
        <x-inquire-modal />
    @endif
@endsection
