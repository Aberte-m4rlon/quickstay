@extends('layouts.app')

@section('title', 'QuickStay — Verified Boarding Houses, Studios & Co-Living in the Philippines')

@section('content')
    @php
        $isGuest = !auth()->check();
    @endphp

    {{-- Hero Editorial Section --}}
    <section class="relative overflow-hidden bg-forest-950 text-white">
        <div class="absolute inset-0 pointer-events-none opacity-25">
            <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-moss-500 blur-3xl"></div>
            <div class="absolute -bottom-32 -left-24 w-96 h-96 rounded-full bg-forest-600 blur-3xl"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16 relative">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <div class="lg:col-span-7 space-y-5">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-forest-900 border border-forest-700 text-xs font-semibold text-moss-400">
                        <span class="w-2 h-2 rounded-full bg-moss-400" aria-hidden="true"></span>
                        <span>ID-Verified Hosts • Real Resident Ratings • Direct Chat</span>
                    </div>

                    <h1 class="font-extrabold tracking-tight leading-[1.08]" style="font-size: clamp(2rem, 1.35rem + 2.6vw, 3.4rem);">
                        Find a verified stay that feels like home from day one.
                    </h1>

                    <p class="text-base sm:text-lg text-forest-100/85 max-w-2xl leading-relaxed">
                        Scroll curated studios, university lofts, private dorm pods, and boutique co-living suites across BGC, Makati, Katipunan, Ortigas, Taft, and Cebu.
                    </p>

                    {{-- Search Form --}}
                    <search>
                        <form action="{{ route('home') }}#listings" method="GET" class="bg-white p-2 sm:p-2.5 rounded-2xl shadow-elevated grid grid-cols-1 sm:grid-cols-12 gap-2 text-forest-900">
                            <div class="sm:col-span-5 flex items-center px-3">
                                <label for="home-search" class="visually-hidden">Search city, neighborhood, or stay name</label>
                                <svg class="w-5 h-5 text-forest-600 mr-2.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
                                </svg>
                                <input
                                    id="home-search"
                                    type="search"
                                    name="search"
                                    value="{{ request('search') }}"
                                    placeholder="BGC, Makati, Katipunan, Cebu..."
                                    class="w-full border-0 focus:ring-0 text-sm sm:text-base py-2.5 bg-transparent placeholder:text-slate-400"
                                >
                            </div>

                            <div class="sm:col-span-4 border-t sm:border-t-0 sm:border-l border-slate-200 px-3 flex items-center">
                                <label for="home-type" class="visually-hidden">Stay type</label>
                                <select id="home-type" name="type" class="w-full border-0 focus:ring-0 text-sm font-medium bg-transparent py-2.5 text-forest-900">
                                    <option value="all">All Stay Types</option>
                                    @foreach($propertyTypes as $ptype)
                                        <option value="{{ $ptype }}" @selected(request('type') === $ptype)>{{ $ptype }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="sm:col-span-3">
                                <button type="submit" class="w-full h-full min-h-[46px] px-5 py-2.5 rounded-xl bg-forest-700 hover:bg-forest-800 text-white font-semibold text-sm transition shadow-sm">
                                    Search Stays
                                </button>
                            </div>
                        </form>
                    </search>

                    <div class="flex flex-wrap items-center gap-3 text-xs text-forest-200">
                        <a href="#featured-scroll" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-forest-900 hover:bg-forest-800 border border-forest-700 text-white font-semibold transition">
                            <span>Scroll Properties</span>
                            <svg class="w-4 h-4 text-moss-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </a>

                        @if($isGuest)
                            <button type="button"
                                data-open-dialog="guestAuthModal"
                                data-dialog-title="Unlock Budget Filters & Instant Chat"
                                data-dialog-subtitle="Guests can browse & scroll stay previews. Sign in to unlock max-budget filtering, exact unit addresses, resident reviews, and direct owner messaging."
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-forest-900/60 hover:bg-forest-900 border border-forest-700/80 text-forest-100 font-medium transition">
                                <span>Budget & Map Filters 🔒</span>
                            </button>
                        @else
                            <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-moss-600/20 hover:bg-moss-600/30 border border-moss-500/40 text-moss-400 font-semibold transition">
                                <span>Open Full Member Search →</span>
                            </a>
                        @endif
                    </div>

                    {{-- Metrics Row --}}
                    <dl class="grid grid-cols-2 sm:grid-cols-4 gap-3.5 pt-2">
                        <div class="px-4 py-3 rounded-2xl bg-forest-900/75 border border-forest-800">
                            <dt class="text-xs text-forest-200/80">Verified Listings</dt>
                            <dd class="text-2xl font-bold font-mono text-white mt-0.5">{{ $stats['verified_stays'] }}</dd>
                        </div>
                        <div class="px-4 py-3 rounded-2xl bg-forest-900/75 border border-forest-800">
                            <dt class="text-xs text-forest-200/80">Active Cities</dt>
                            <dd class="text-2xl font-bold font-mono text-white mt-0.5">{{ max(1, $stats['cities']) }}</dd>
                        </div>
                        <div class="px-4 py-3 rounded-2xl bg-forest-900/75 border border-forest-800">
                            <dt class="text-xs text-forest-200/80">Avg Rating</dt>
                            <dd class="text-2xl font-bold font-mono text-amber-300 mt-0.5">{{ number_format($stats['avg_rating'], 1) }}★</dd>
                        </div>
                        <div class="px-4 py-3 rounded-2xl bg-forest-900/75 border border-forest-800">
                            <dt class="text-xs text-forest-200/80">Verified Hosts</dt>
                            <dd class="text-2xl font-bold font-mono text-white mt-0.5">{{ $stats['verified_owners'] }}</dd>
                        </div>
                    </dl>
                </div>

                {{-- Hero Visual Collage --}}
                <div class="lg:col-span-5 grid grid-cols-2 gap-4">
                    <div class="space-y-4">
                        <a href="#featured-scroll" class="block rounded-2xl overflow-hidden border border-white/15 shadow-elevated aspect-[4/3] bg-forest-900 group">
                            <img src="/images/properties/studio-bgc.jpg" alt="Sunlit BGC Studio Apartment" fetchpriority="high" width="640" height="480" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        </a>
                        <div class="rounded-2xl p-4 bg-forest-900/90 border border-forest-700/70">
                            <div class="text-xs uppercase tracking-wider text-moss-400 font-semibold">Starting at</div>
                            <div class="text-xl font-bold font-mono text-white mt-0.5">₱5,800<span class="text-xs font-normal text-forest-200"> /month</span></div>
                            <p class="text-xs text-forest-200/80 mt-1">Transparent monthly rates & verified hosts</p>
                        </div>
                    </div>
                    <div class="space-y-4 pt-6">
                        <a href="#featured-scroll" class="block rounded-2xl overflow-hidden border border-white/15 shadow-elevated aspect-[4/5] bg-forest-900 group">
                            <img src="/images/properties/coliving-makati.jpg" alt="Salcedo Botanical Co-Living Suite" width="640" height="800" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Scrollable City Strip + Horizontally Scrollable Properties Carousel --}}
    <section id="featured-scroll" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-6 space-y-6">
        @if($isGuest)
            <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-sm">
                <div class="flex items-start sm:items-center gap-3 text-sm text-amber-950">
                    <span class="px-2.5 py-1 rounded-full bg-amber-200/80 text-amber-950 font-bold text-xs uppercase tracking-wide shrink-0">
                        Guest Preview
                    </span>
                    <span>
                        Scroll and preview verified stays freely. <strong>Exact street addresses, full galleries, housemates, reviews & direct host chat</strong> require sign-in.
                    </span>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl bg-forest-700 hover:bg-forest-800 text-white text-xs font-semibold transition">
                        Sign In
                    </a>
                    <a href="{{ route('register') }}" class="px-4 py-2 rounded-xl bg-white border border-amber-300 hover:bg-amber-100 text-amber-950 text-xs font-semibold transition">
                        Join Free
                    </a>
                </div>
            </div>
        @endif

        {{-- Horizontally Scrollable Quick City Filter Pills --}}
        @if($cities->isNotEmpty())
            <div class="space-y-2">
                <div class="flex items-center justify-between text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <span>Filter by City</span>
                    <span class="sm:hidden">Swipe →</span>
                </div>
                <div class="qs-pill-scroll" role="navigation" aria-label="Filter verified stays by city">
                    <a href="{{ route('home', array_filter(['type' => request('type'), 'status' => request('status')])) }}#featured-scroll"
                       class="shrink-0 px-4 py-2 rounded-full text-xs font-semibold border transition {{ !request('city') || request('city') === 'all' ? 'bg-forest-800 text-white border-forest-800 shadow-sm' : 'bg-white text-forest-800 border-slate-200 hover:bg-forest-50' }}">
                        All Cities ({{ $stats['verified_stays'] }})
                    </a>
                    @foreach($cities as $cityName)
                        <a href="{{ route('home', array_filter(['city' => $cityName, 'type' => request('type'), 'status' => request('status')])) }}#featured-scroll"
                           class="shrink-0 px-4 py-2 rounded-full text-xs font-semibold border transition {{ request('city') === $cityName ? 'bg-forest-800 text-white border-forest-800 shadow-sm' : 'bg-white text-forest-800 border-slate-200 hover:bg-forest-50' }}">
                            {{ $cityName }}
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Horizontal Scroll-Snap Properties Carousel --}}
        @if($carouselProperties->isNotEmpty())
            <div data-carousel aria-roledescription="carousel" aria-label="Scrollable verified properties showcase" class="space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                    <div>
                        <div class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-forest-600">
                            <span>Interactive Property Showcase</span>
                            <span class="px-2 py-0.5 rounded-full bg-forest-50 border border-forest-100 text-forest-800">{{ $carouselProperties->count() }} {{ Str::plural('stay', $carouselProperties->count()) }}</span>
                        </div>
                        <h2 class="text-2xl sm:text-3xl font-bold text-forest-900 mt-1">
                            {{ $hasActiveFilter ? 'Matching Verified Stays' : 'Scroll Featured Verified Stays' }}
                        </h2>
                        <p class="text-sm text-slate-600 mt-0.5">
                            Drag, swipe, or use the arrows to scroll through properties sideways.
                        </p>
                    </div>

                    <div class="flex items-center gap-2.5 self-start sm:self-auto">
                        <span class="text-xs font-mono font-semibold text-slate-500 mr-1" data-carousel-counter>
                            1 / {{ $carouselProperties->count() }}
                        </span>
                        <button type="button" data-direction="previous" aria-label="Scroll to previous property" class="w-11 h-11 rounded-full border border-slate-200 bg-white hover:bg-forest-50 text-forest-900 flex items-center justify-center shadow-sm transition">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                            </svg>
                        </button>
                        <button type="button" data-direction="next" aria-label="Scroll to next property" class="w-11 h-11 rounded-full border border-slate-200 bg-white hover:bg-forest-50 text-forest-900 flex items-center justify-center shadow-sm transition">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="relative">
                    <div class="qs-carousel-track" tabindex="0" role="group" aria-label="Scrollable verified property cards">
                        @foreach($carouselProperties as $idx => $carouselProp)
                            <div role="group" aria-roledescription="slide" aria-label="{{ $idx + 1 }} of {{ $carouselProperties->count() }}" class="qs-carousel-slide">
                                <x-property-card :property="$carouselProp" />
                            </div>
                        @endforeach
                    </div>
                </div>

                <p class="visually-hidden" role="status" aria-live="polite" data-carousel-status></p>
                <nav class="qs-carousel-markers flex items-center justify-center gap-1 flex-wrap" aria-label="Choose a verified stay slide"></nav>
            </div>
        @endif
    </section>

    {{-- Listings Grid (Curated Guest Preview vs Full Member Catalog) --}}
    <section id="listings" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
            <div>
                <h2 class="text-2xl sm:text-3xl font-bold text-forest-900">
                    {{ $isGuest ? 'Verified Stays Preview' : 'All Verified Stays' }}
                </h2>
                <p class="text-sm sm:text-base text-slate-600 mt-1">
                    @if($isGuest && $lockedPropertiesCount > 0)
                        Showing {{ $visibleProperties->count() }} of {{ $properties->count() }} verified properties in Guest Preview.
                    @else
                        Showing {{ $visibleProperties->count() }} {{ Str::plural('property', $visibleProperties->count()) }} curated and verified by QuickStay.
                    @endif
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('home') }}#listings" class="px-3.5 py-2 rounded-xl text-xs font-semibold border transition {{ !request('status') && (!request('type') || request('type') === 'all') && (!request('city') || request('city') === 'all') ? 'bg-forest-800 text-white border-forest-800' : 'bg-white text-forest-800 border-slate-200 hover:bg-forest-50' }}">
                    All Stays
                </a>
                <a href="{{ route('home', array_filter(['status' => 'available', 'city' => request('city'), 'type' => request('type')])) }}#listings" class="px-3.5 py-2 rounded-xl text-xs font-semibold border transition {{ request('status') === 'available' ? 'bg-forest-800 text-white border-forest-800' : 'bg-white text-forest-800 border-slate-200 hover:bg-forest-50' }}">
                    Available Only
                </a>
                <a href="{{ route('home', array_filter(['status' => 'partial', 'city' => request('city'), 'type' => request('type')])) }}#listings" class="px-3.5 py-2 rounded-xl text-xs font-semibold border transition {{ request('status') === 'partial' ? 'bg-forest-800 text-white border-forest-800' : 'bg-white text-forest-800 border-slate-200 hover:bg-forest-50' }}">
                    Partial Slots
                </a>

                @if($isGuest)
                    <button type="button"
                        data-open-dialog="guestAuthModal"
                        data-dialog-title="Unlock Price & Sort Filters"
                        data-dialog-subtitle="Create a free QuickStay account to filter properties by max monthly budget, sort by lowest rent, and book viewings directly."
                        class="px-3.5 py-2 rounded-xl text-xs font-semibold border border-dashed border-forest-300 bg-ivory-100 text-forest-800 hover:bg-forest-50 transition">
                        Max Budget Filter 🔒
                    </button>
                @else
                    <a href="{{ route('home', array_filter(['max_price' => 15000, 'city' => request('city'), 'type' => request('type'), 'status' => request('status')])) }}#listings" class="px-3.5 py-2 rounded-xl text-xs font-semibold border transition {{ (string) request('max_price') === '15000' ? 'bg-forest-800 text-white border-forest-800' : 'bg-white text-forest-800 border-slate-200 hover:bg-forest-50' }}">
                        Under ₱15,000
                    </a>
                @endif
            </div>
        </div>

        @if($visibleProperties->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($visibleProperties as $property)
                    <x-property-card :property="$property" />
                @endforeach
            </div>

            @if($isGuest)
                <div class="mt-8 rounded-3xl bg-forest-950 text-white p-6 sm:p-8 shadow-elevated flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                    <div class="space-y-2 max-w-2xl">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-forest-900 border border-forest-700 text-xs font-semibold text-moss-400">
                            🔒 Member Features Locked in Guest Mode
                        </span>
                        <h3 class="text-xl sm:text-2xl font-bold">
                            @if($lockedPropertiesCount > 0)
                                Unlock {{ $lockedPropertiesCount }} more verified {{ Str::plural('stay', $lockedPropertiesCount) }} & full booking tools
                            @else
                                Unlock exact street addresses, full reviews & direct owner chat
                            @endif
                        </h3>
                        <p class="text-sm text-forest-100/80 leading-relaxed">
                            Sign in or create a free QuickStay account to reveal exact unit addresses, inspect complete room galleries, view house rules & housemates, submit resident ratings, and message verified hosts directly.
                        </p>
                    </div>
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 shrink-0">
                        <a href="{{ route('login') }}" class="min-h-[46px] px-6 py-2.5 rounded-xl bg-moss-500 hover:bg-moss-400 text-forest-950 text-sm font-bold flex items-center justify-center transition shadow-sm">
                            Sign In to Unlock
                        </a>
                        <a href="{{ route('register') }}" class="min-h-[46px] px-6 py-2.5 rounded-xl bg-forest-800 hover:bg-forest-700 border border-forest-600 text-white text-sm font-semibold flex items-center justify-center transition">
                            Create Free Account
                        </a>
                    </div>
                </div>
            @endif
        @else
            <div class="qs-card p-10 text-center">
                <h3 class="text-lg font-bold text-forest-900">No matching verified stays found</h3>
                <p class="text-sm text-slate-600 mt-1">Try clearing your search filters to explore all listings.</p>
                <a href="{{ route('home') }}#listings" class="mt-4 inline-flex items-center px-5 py-2.5 rounded-xl bg-forest-700 text-white text-sm font-semibold hover:bg-forest-800">
                    Reset Filters
                </a>
            </div>
        @endif
    </section>

    {{-- Guest Preview vs Member Access + How It Works --}}
    <section id="how-it-works" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-8 space-y-8">
        <div class="bg-white border border-slate-200/80 rounded-3xl p-7 sm:p-10 shadow-soft">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
                <div class="max-w-2xl">
                    <div class="text-xs font-bold uppercase tracking-wider text-forest-600">How QuickStay Works</div>
                    <h2 class="text-2xl sm:text-3xl font-bold text-forest-900 mt-1">Designed for safe, stress-free boarding</h2>
                </div>
                @guest
                    <a href="{{ route('register') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-forest-700 hover:text-forest-900">
                        <span>Join free in 60 seconds →</span>
                    </a>
                @endguest
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="p-6 rounded-2xl bg-ivory-100 border border-ivory-200">
                    <div class="w-10 h-10 rounded-xl bg-forest-700 text-white font-bold flex items-center justify-center mb-4 font-mono">01</div>
                    <h3 class="font-bold text-lg text-forest-900">Scroll & Compare Spaces</h3>
                    <p class="text-sm text-slate-600 mt-2">Scroll verified studios, lofts, dorm pods, and co-living suites by city, stay type, monthly rate, and live status.</p>
                </div>
                <div class="p-6 rounded-2xl bg-ivory-100 border border-ivory-200">
                    <div class="w-10 h-10 rounded-xl bg-forest-700 text-white font-bold flex items-center justify-center mb-4 font-mono">02</div>
                    <h3 class="font-bold text-lg text-forest-900">Sign In to Message Hosts</h3>
                    <p class="text-sm text-slate-600 mt-2">Protecting resident privacy: exact addresses, housemates, and direct owner chat unlock once you sign in.</p>
                </div>
                <div class="p-6 rounded-2xl bg-ivory-100 border border-ivory-200">
                    <div class="w-10 h-10 rounded-xl bg-forest-700 text-white font-bold flex items-center justify-center mb-4 font-mono">03</div>
                    <h3 class="font-bold text-lg text-forest-900">Read & Rate Transparently</h3>
                    <p class="text-sm text-slate-600 mt-2">Verified members inspect full resident reviews on Wi-Fi speed, lease rules, and host responsiveness.</p>
                </div>
            </div>
        </div>
    </section>

    @if($isGuest)
        <x-guest-auth-modal />
    @endif
@endsection
