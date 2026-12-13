@extends('layouts.app')

@section('title', 'QuickStay — Verified Boarding Houses, Studios & Co-Living in the Philippines')

@section('content')
    @php
        $isGuest = !auth()->check();
    @endphp

    {{-- Adaptive Hero: Rounded Mobile App Sheet (< md) vs Desktop Split Editorial Bento (>= md) --}}
    <section class="relative overflow-hidden bg-forest-950 text-white rounded-b-[2rem] md:rounded-none shadow-elevated md:shadow-none qs-spotlight">
        {{-- Ambient Motion Orbs + Desktop Architectural Grid --}}
        <div class="absolute inset-0 pointer-events-none">
            <div class="hidden md:block absolute inset-0 qs-hero-grid-bg opacity-35"></div>
            <div class="absolute -top-24 -right-24 w-80 md:w-[28rem] h-80 md:h-[28rem] rounded-full bg-moss-500/25 blur-3xl qs-orb-slow"></div>
            <div class="absolute -bottom-28 -left-24 w-72 md:w-[26rem] h-72 md:h-[26rem] rounded-full bg-forest-500/30 blur-3xl qs-orb-reverse"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-7 pb-8 sm:py-12 lg:py-16 relative">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 lg:gap-12 items-center">
                <div class="lg:col-span-7 space-y-4 sm:space-y-5">
                    {{-- Mobile App Eyebrow (< md) --}}
                    <div class="flex md:hidden items-center justify-between gap-2 qs-hero-anim" style="--qs-delay: 0ms">
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-forest-900/90 border border-forest-700 text-[11px] font-semibold text-moss-400">
                            <span class="qs-beacon bg-moss-400" aria-hidden="true"></span>
                            <span>Metro Manila & Cebu Stays</span>
                        </span>
                        <span class="text-[11px] font-mono text-forest-200/80">{{ $stats['verified_stays'] }} live stays</span>
                    </div>

                    {{-- Desktop Editorial Eyebrow (>= md) --}}
                    <div class="hidden md:inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full bg-forest-900/90 border border-forest-700 text-xs font-semibold text-moss-400 qs-hero-anim" style="--qs-delay: 0ms">
                        <span class="qs-beacon bg-moss-400" aria-hidden="true"></span>
                        <span>ID-Verified Hosts • Real Resident Ratings • Direct Chat</span>
                    </div>

                    <h1 class="font-extrabold tracking-tight leading-[1.07] qs-hero-anim" style="--qs-delay: 70ms; font-size: clamp(1.85rem, 1.3rem + 2.4vw, 3.45rem);">
                        Find a verified stay that feels like home from day one.
                    </h1>

                    {{-- Mobile Concise Copy vs Desktop Editorial Copy --}}
                    <p class="md:hidden text-sm text-forest-100/85 leading-relaxed qs-hero-anim" style="--qs-delay: 120ms">
                        Swipe verified studios, dorm pods, and co-living suites. Preview rates freely; sign in to chat & book.
                    </p>
                    <p class="hidden md:block text-base sm:text-lg text-forest-100/85 max-w-2xl leading-relaxed qs-hero-anim" style="--qs-delay: 120ms">
                        Scroll curated studios, university lofts, private dorm pods, and boutique co-living suites across BGC, Makati, Katipunan, Ortigas, Taft, and Cebu.
                    </p>

                    {{-- Search Form: Compact App Capsule on Mobile, Split Command Bar on Desktop --}}
                    <div class="qs-hero-anim" style="--qs-delay: 180ms">
                        <search>
                            <form action="{{ route('home') }}#listings" method="GET" class="bg-white p-1.5 sm:p-2.5 rounded-2xl shadow-elevated grid grid-cols-1 sm:grid-cols-12 gap-1.5 sm:gap-2 text-forest-900 ring-1 ring-white/10 focus-within:ring-2 focus-within:ring-moss-400 transition">
                                <div class="sm:col-span-5 flex items-center px-3">
                                    <label for="home-search" class="visually-hidden">Search city, neighborhood, or stay name</label>
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-forest-600 mr-2.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
                                    </svg>
                                    <input
                                        id="home-search"
                                        type="search"
                                        name="search"
                                        value="{{ request('search') }}"
                                        placeholder="BGC, Makati, Katipunan, Cebu..."
                                        class="w-full border-0 focus:ring-0 text-sm sm:text-base py-2 sm:py-2.5 bg-transparent placeholder:text-slate-400"
                                    >
                                </div>

                                <div class="sm:col-span-4 border-t sm:border-t-0 sm:border-l border-slate-200 px-3 flex items-center">
                                    <label for="home-type" class="visually-hidden">Stay type</label>
                                    <select id="home-type" name="type" class="w-full border-0 focus:ring-0 text-sm font-medium bg-transparent py-2 sm:py-2.5 text-forest-900">
                                        <option value="all">All Stay Types</option>
                                        @foreach($propertyTypes as $ptype)
                                            <option value="{{ $ptype }}" @selected(request('type') === $ptype)>{{ $ptype }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="sm:col-span-3">
                                    <button type="submit" class="qs-shine w-full h-full min-h-[44px] sm:min-h-[46px] px-5 py-2.5 rounded-xl bg-forest-700 hover:bg-forest-800 text-white font-semibold text-sm transition shadow-sm active:scale-[0.98]">
                                        Search Stays
                                    </button>
                                </div>
                            </form>
                        </search>
                    </div>

                    {{-- Mobile-Only Instant Peek Strip inside Hero (< md) --}}
                    @if($carouselProperties->isNotEmpty())
                        <div class="md:hidden pt-1 qs-hero-anim" style="--qs-delay: 240ms">
                            <div class="flex items-center justify-between text-[11px] font-semibold uppercase tracking-wider text-forest-200/80 mb-1.5">
                                <span>Quick Peek Nearby</span>
                                <a href="#featured-scroll" class="text-moss-400">Open Deck →</a>
                            </div>
                            <div class="qs-pill-scroll gap-2.5 pb-1">
                                @foreach($carouselProperties->take(5) as $peek)
                                    <a href="{{ auth()->check() && auth()->user()->role === 'renter' ? route('renter.properties.show', $peek->id) : route('stays.show', $peek->id) }}"
                                       class="shrink-0 w-44 flex items-center gap-2.5 p-2 rounded-2xl bg-forest-900/90 border border-forest-700/80 hover:border-moss-400/70 transition active:scale-95">
                                        <img src="{{ $peek->display_image }}" alt="{{ $peek->title }}" width="88" height="88" class="w-12 h-12 rounded-xl object-cover shrink-0 bg-forest-800">
                                        <div class="min-w-0">
                                            <div class="text-xs font-bold text-white truncate">{{ $peek->title }}</div>
                                            <div class="text-[11px] text-forest-200/80 truncate">{{ $peek->city ?? 'Metro' }}</div>
                                            <div class="text-xs font-mono font-bold text-moss-400 mt-0.5">₱{{ number_format($peek->price, 0) }}</div>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Hero Quick Action Pills --}}
                    <div class="flex flex-wrap items-center gap-2.5 sm:gap-3 text-xs text-forest-200 qs-hero-anim" style="--qs-delay: 260ms">
                        <a href="#featured-scroll" class="group inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-forest-900 hover:bg-forest-800 border border-forest-700 text-white font-semibold transition active:scale-95">
                            <span>Scroll Properties</span>
                            <svg class="w-4 h-4 text-moss-400 transition-transform group-hover:translate-y-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </a>

                        @if($isGuest)
                            <button type="button"
                                data-open-dialog="guestAuthModal"
                                data-dialog-title="Unlock Budget Filters & Instant Chat"
                                data-dialog-subtitle="Guests can browse & scroll stay previews. Sign in to unlock max-budget filtering, exact unit addresses, resident reviews, and direct owner messaging."
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-forest-900/70 hover:bg-forest-900 border border-forest-700/80 text-forest-100 font-medium transition active:scale-95">
                                <span>Budget & Map Filters 🔒</span>
                            </button>
                        @else
                            <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-moss-600/20 hover:bg-moss-600/30 border border-moss-500/40 text-moss-400 font-semibold transition">
                                <span>Open Full Member Search →</span>
                            </a>
                        @endif
                    </div>

                    {{-- Mobile Single-Row Compact Stat Ribbon (< md) vs Desktop 4-Card Bento Metrics (>= md) --}}
                    <div class="md:hidden grid grid-cols-4 gap-2 pt-1 qs-hero-anim" style="--qs-delay: 310ms">
                        <div class="px-2.5 py-2 rounded-xl bg-forest-900/80 border border-forest-800 text-center">
                            <div class="text-base font-bold font-mono text-white" data-count-to="{{ $stats['verified_stays'] }}">{{ $stats['verified_stays'] }}</div>
                            <div class="text-[10px] text-forest-200/80 truncate">Stays</div>
                        </div>
                        <div class="px-2.5 py-2 rounded-xl bg-forest-900/80 border border-forest-800 text-center">
                            <div class="text-base font-bold font-mono text-white" data-count-to="{{ max(1, $stats['cities']) }}">{{ max(1, $stats['cities']) }}</div>
                            <div class="text-[10px] text-forest-200/80 truncate">Cities</div>
                        </div>
                        <div class="px-2.5 py-2 rounded-xl bg-forest-900/80 border border-forest-800 text-center">
                            <div class="text-base font-bold font-mono text-amber-300" data-count-to="{{ number_format($stats['avg_rating'], 1) }}" data-decimals="1" data-suffix="★">{{ number_format($stats['avg_rating'], 1) }}★</div>
                            <div class="text-[10px] text-forest-200/80 truncate">Rating</div>
                        </div>
                        <div class="px-2.5 py-2 rounded-xl bg-forest-900/80 border border-forest-800 text-center">
                            <div class="text-base font-bold font-mono text-white" data-count-to="{{ $stats['verified_owners'] }}">{{ $stats['verified_owners'] }}</div>
                            <div class="text-[10px] text-forest-200/80 truncate">Hosts</div>
                        </div>
                    </div>

                    <dl class="hidden md:grid grid-cols-4 gap-3.5 pt-2 qs-hero-anim" style="--qs-delay: 300ms">
                        <div class="px-4 py-3 rounded-2xl bg-forest-900/75 border border-forest-800 hover:border-forest-600 transition">
                            <dt class="text-xs text-forest-200/80">Verified Listings</dt>
                            <dd class="text-2xl font-bold font-mono text-white mt-0.5" data-count-to="{{ $stats['verified_stays'] }}">{{ $stats['verified_stays'] }}</dd>
                        </div>
                        <div class="px-4 py-3 rounded-2xl bg-forest-900/75 border border-forest-800 hover:border-forest-600 transition">
                            <dt class="text-xs text-forest-200/80">Active Cities</dt>
                            <dd class="text-2xl font-bold font-mono text-white mt-0.5" data-count-to="{{ max(1, $stats['cities']) }}">{{ max(1, $stats['cities']) }}</dd>
                        </div>
                        <div class="px-4 py-3 rounded-2xl bg-forest-900/75 border border-forest-800 hover:border-forest-600 transition">
                            <dt class="text-xs text-forest-200/80">Avg Rating</dt>
                            <dd class="text-2xl font-bold font-mono text-amber-300 mt-0.5" data-count-to="{{ number_format($stats['avg_rating'], 1) }}" data-decimals="1" data-suffix="★">{{ number_format($stats['avg_rating'], 1) }}★</dd>
                        </div>
                        <div class="px-4 py-3 rounded-2xl bg-forest-900/75 border border-forest-800 hover:border-forest-600 transition">
                            <dt class="text-xs text-forest-200/80">Verified Hosts</dt>
                            <dd class="text-2xl font-bold font-mono text-white mt-0.5" data-count-to="{{ $stats['verified_owners'] }}">{{ $stats['verified_owners'] }}</dd>
                        </div>
                    </dl>
                </div>

                {{-- Desktop-Only Layered Animated Visual Collage (>= md/lg) --}}
                <div class="hidden md:grid lg:col-span-5 grid-cols-2 gap-4 qs-hero-anim" style="--qs-delay: 220ms">
                    <div class="space-y-4">
                        <a href="#featured-scroll" class="qs-shine block rounded-2xl overflow-hidden border border-white/15 shadow-elevated aspect-[4/3] bg-forest-900 group">
                            <img src="/images/properties/studio-bgc.jpg" alt="Sunlit BGC Studio Apartment" fetchpriority="high" width="640" height="480" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        </a>
                        <div class="qs-levitate rounded-2xl p-4 bg-forest-900/95 border border-moss-500/35 shadow-elevated">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs uppercase tracking-wider text-moss-400 font-semibold">Starting at</span>
                                <span class="qs-beacon bg-moss-400" aria-hidden="true"></span>
                            </div>
                            <div class="text-xl font-bold font-mono text-white mt-0.5">₱5,800<span class="text-xs font-normal text-forest-200"> /month</span></div>
                            <p class="text-xs text-forest-200/80 mt-1">Transparent monthly rates & verified hosts</p>
                        </div>
                    </div>
                    <div class="space-y-4 pt-6">
                        <a href="#featured-scroll" class="qs-shine block rounded-2xl overflow-hidden border border-white/15 shadow-elevated aspect-[4/5] bg-forest-900 group">
                            <img src="/images/properties/coliving-makati.jpg" alt="Salcedo Botanical Co-Living Suite" width="640" height="800" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        </a>
                        <div class="qs-levitate-delayed rounded-2xl px-4 py-3 bg-white/10 backdrop-blur-md border border-white/15 flex items-center gap-2.5">
                            <span class="text-amber-300 text-base" aria-hidden="true">★</span>
                            <div class="text-xs leading-tight">
                                <div class="font-bold text-white">{{ number_format($stats['avg_rating'], 1) }} Real Resident Score</div>
                                <div class="text-forest-200/80">Moderated stays & leases</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Scrollable City Strip + Horizontally Scrollable Properties Carousel --}}
    <section id="featured-scroll" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 sm:pt-12 pb-6 space-y-5 sm:space-y-6">
        @if($isGuest)
            <div data-reveal class="p-3.5 sm:p-4 rounded-2xl bg-amber-50 border border-amber-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-sm">
                <div class="flex items-start sm:items-center gap-2.5 sm:gap-3 text-xs sm:text-sm text-amber-950">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-200/85 text-amber-950 font-bold text-[11px] sm:text-xs uppercase tracking-wide shrink-0">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-700" aria-hidden="true"></span>
                        Guest Preview
                    </span>
                    <span>
                        Scroll and preview verified stays freely. <strong>Exact street addresses, full galleries, housemates, reviews & direct host chat</strong> require sign-in.
                    </span>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <a href="{{ route('login') }}" class="flex-1 sm:flex-none text-center px-4 py-2 rounded-xl bg-forest-700 hover:bg-forest-800 text-white text-xs font-semibold transition active:scale-95">
                        Sign In
                    </a>
                    <a href="{{ route('register') }}" class="flex-1 sm:flex-none text-center px-4 py-2 rounded-xl bg-white border border-amber-300 hover:bg-amber-100 text-amber-950 text-xs font-semibold transition active:scale-95">
                        Join Free
                    </a>
                </div>
            </div>
        @endif

        {{-- Horizontally Scrollable Quick City Filter Pills --}}
        @if($cities->isNotEmpty())
            <div data-reveal class="space-y-2">
                <div class="flex items-center justify-between text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <span>Filter by City</span>
                    <span class="sm:hidden">Swipe →</span>
                </div>
                <div class="qs-pill-scroll" role="navigation" aria-label="Filter verified stays by city">
                    <a href="{{ route('home', array_filter(['type' => request('type'), 'status' => request('status')])) }}#featured-scroll"
                       class="shrink-0 px-4 py-2 rounded-full text-xs font-semibold border transition active:scale-95 {{ !request('city') || request('city') === 'all' ? 'bg-forest-800 text-white border-forest-800 shadow-sm' : 'bg-white text-forest-800 border-slate-200 hover:bg-forest-50' }}">
                        All Cities ({{ $stats['verified_stays'] }})
                    </a>
                    @foreach($cities as $cityName)
                        <a href="{{ route('home', array_filter(['city' => $cityName, 'type' => request('type'), 'status' => request('status')])) }}#featured-scroll"
                           class="shrink-0 px-4 py-2 rounded-full text-xs font-semibold border transition active:scale-95 {{ request('city') === $cityName ? 'bg-forest-800 text-white border-forest-800 shadow-sm' : 'bg-white text-forest-800 border-slate-200 hover:bg-forest-50' }}">
                            {{ $cityName }}
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Horizontal Scroll-Snap Properties Carousel --}}
        @if($carouselProperties->isNotEmpty())
            <div data-carousel data-reveal aria-roledescription="carousel" aria-label="Scrollable verified properties showcase" class="space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                    <div>
                        <div class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-forest-600">
                            <span class="md:hidden">Swipe Stay Deck</span>
                            <span class="hidden md:inline">Interactive Property Showcase</span>
                            <span class="px-2 py-0.5 rounded-full bg-forest-50 border border-forest-100 text-forest-800">{{ $carouselProperties->count() }} {{ Str::plural('stay', $carouselProperties->count()) }}</span>
                        </div>
                        <h2 class="text-xl sm:text-3xl font-bold text-forest-900 mt-1">
                            {{ $hasActiveFilter ? 'Matching Verified Stays' : 'Scroll Featured Verified Stays' }}
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-600 mt-0.5">
                            <span class="md:hidden">Swipe left or right through the cards below.</span>
                            <span class="hidden md:inline">Drag, swipe, or use the arrows to scroll through properties sideways.</span>
                        </p>
                    </div>

                    <div class="flex items-center gap-2.5 self-start sm:self-auto">
                        <span class="text-xs font-mono font-semibold text-slate-500 mr-1" data-carousel-counter>
                            1 / {{ $carouselProperties->count() }}
                        </span>
                        <button type="button" data-direction="previous" aria-label="Scroll to previous property" class="w-10 h-10 sm:w-11 sm:h-11 rounded-full border border-slate-200 bg-white hover:bg-forest-50 text-forest-900 flex items-center justify-center shadow-sm transition active:scale-90 group">
                            <svg class="w-5 h-5 group-hover:-translate-x-0.5 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                            </svg>
                        </button>
                        <button type="button" data-direction="next" aria-label="Scroll to next property" class="w-10 h-10 sm:w-11 sm:h-11 rounded-full border border-slate-200 bg-white hover:bg-forest-50 text-forest-900 flex items-center justify-center shadow-sm transition active:scale-90 group">
                            <svg class="w-5 h-5 group-hover:translate-x-0.5 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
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

    {{-- Directory: Mobile Horizontal Compact Feed (< md) vs Desktop Multi-Col Bento Grid (>= md) --}}
    <section id="listings" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
        <div data-reveal class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6 sm:mb-8">
            <div>
                <span class="md:hidden inline-flex items-center px-2.5 py-0.5 rounded-full bg-forest-50 text-forest-700 text-[11px] font-bold uppercase tracking-wider mb-1">
                    Compact Feed View
                </span>
                <h2 class="text-xl sm:text-3xl font-bold text-forest-900">
                    {{ $isGuest ? 'Verified Stays Preview' : 'All Verified Stays' }}
                </h2>
                <p class="text-xs sm:text-base text-slate-600 mt-1">
                    @if($isGuest && $lockedPropertiesCount > 0)
                        Showing {{ $visibleProperties->count() }} of {{ $properties->count() }} verified properties in Guest Preview.
                    @else
                        Showing {{ $visibleProperties->count() }} {{ Str::plural('property', $visibleProperties->count()) }} curated and verified by QuickStay.
                    @endif
                </p>
            </div>

            <div class="qs-pill-scroll md:flex-wrap md:overflow-visible items-center gap-2">
                <a href="{{ route('home') }}#listings" class="shrink-0 px-3.5 py-2 rounded-xl text-xs font-semibold border transition active:scale-95 {{ !request('status') && (!request('type') || request('type') === 'all') && (!request('city') || request('city') === 'all') ? 'bg-forest-800 text-white border-forest-800 shadow-sm' : 'bg-white text-forest-800 border-slate-200 hover:bg-forest-50' }}">
                    All Stays
                </a>
                <a href="{{ route('home', array_filter(['status' => 'available', 'city' => request('city'), 'type' => request('type')])) }}#listings" class="shrink-0 px-3.5 py-2 rounded-xl text-xs font-semibold border transition active:scale-95 {{ request('status') === 'available' ? 'bg-forest-800 text-white border-forest-800 shadow-sm' : 'bg-white text-forest-800 border-slate-200 hover:bg-forest-50' }}">
                    Available Only
                </a>
                <a href="{{ route('home', array_filter(['status' => 'partial', 'city' => request('city'), 'type' => request('type')])) }}#listings" class="shrink-0 px-3.5 py-2 rounded-xl text-xs font-semibold border transition active:scale-95 {{ request('status') === 'partial' ? 'bg-forest-800 text-white border-forest-800 shadow-sm' : 'bg-white text-forest-800 border-slate-200 hover:bg-forest-50' }}">
                    Partial Slots
                </a>

                @if($isGuest)
                    <button type="button"
                        data-open-dialog="guestAuthModal"
                        data-dialog-title="Unlock Price & Sort Filters"
                        data-dialog-subtitle="Create a free QuickStay account to filter properties by max monthly budget, sort by lowest rent, and book viewings directly."
                        class="shrink-0 px-3.5 py-2 rounded-xl text-xs font-semibold border border-dashed border-forest-300 bg-ivory-100 text-forest-800 hover:bg-forest-50 transition active:scale-95">
                        Max Budget Filter 🔒
                    </button>
                @else
                    <a href="{{ route('home', array_filter(['max_price' => 15000, 'city' => request('city'), 'type' => request('type'), 'status' => request('status')])) }}#listings" class="shrink-0 px-3.5 py-2 rounded-xl text-xs font-semibold border transition active:scale-95 {{ (string) request('max_price') === '15000' ? 'bg-forest-800 text-white border-forest-800 shadow-sm' : 'bg-white text-forest-800 border-slate-200 hover:bg-forest-50' }}">
                        Under ₱15,000
                    </a>
                @endif
            </div>
        </div>

        @if($visibleProperties->isNotEmpty())
            <div class="qs-feed-grid grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3.5 md:gap-6">
                @foreach($visibleProperties as $idx => $property)
                    <div data-reveal data-reveal-delay="{{ ($idx % 3) * 80 }}">
                        <x-property-card :property="$property" :adaptive="true" />
                    </div>
                @endforeach
            </div>

            @if($isGuest)
                <div data-reveal="scale" class="mt-8 rounded-3xl bg-forest-950 text-white p-6 sm:p-8 shadow-elevated flex flex-col lg:flex-row lg:items-center justify-between gap-6 relative overflow-hidden qs-spotlight">
                    <div class="absolute -right-12 -top-12 w-48 h-48 rounded-full bg-moss-500/20 blur-2xl pointer-events-none"></div>
                    <div class="space-y-2 max-w-2xl relative">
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
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 shrink-0 relative">
                        <a href="{{ route('login') }}" class="qs-shine min-h-[46px] px-6 py-2.5 rounded-xl bg-moss-500 hover:bg-moss-400 text-forest-950 text-sm font-bold flex items-center justify-center transition shadow-sm active:scale-95">
                            Sign In to Unlock
                        </a>
                        <a href="{{ route('register') }}" class="min-h-[46px] px-6 py-2.5 rounded-xl bg-forest-800 hover:bg-forest-700 border border-forest-600 text-white text-sm font-semibold flex items-center justify-center transition active:scale-95">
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

    {{-- Adaptive "How It Works": Mobile Horizontal Swipe Steps (< md) vs Desktop Connected Timeline (>= md) + Interactive FAQ --}}
    <section id="how-it-works" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-8 space-y-6 sm:space-y-8">
        <div data-reveal class="bg-white border border-slate-200/80 rounded-3xl p-5 sm:p-10 shadow-soft">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-3 sm:gap-4 mb-6 sm:mb-8">
                <div class="max-w-2xl">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-forest-600">How QuickStay Works</span>
                        <span class="md:hidden text-[11px] font-semibold text-slate-500">Swipe steps →</span>
                    </div>
                    <h2 class="text-xl sm:text-3xl font-bold text-forest-900 mt-1">Designed for safe, stress-free boarding</h2>
                </div>
                @guest
                    <a href="{{ route('register') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-forest-700 hover:text-forest-900">
                        <span>Join free in 60 seconds →</span>
                    </a>
                @endguest
            </div>

            <div class="relative">
                {{-- Desktop-Only Horizontal Progress Connector Line (>= md) --}}
                <div class="hidden md:block absolute top-11 left-[14%] right-[14%] h-0.5 bg-gradient-to-r from-forest-200 via-moss-500/50 to-forest-200 pointer-events-none" aria-hidden="true"></div>

                <div class="qs-steps-track md:grid md:grid-cols-3 md:gap-6 relative">
                    <div data-reveal data-reveal-delay="0" class="qs-step-card p-5 sm:p-6 rounded-2xl bg-ivory-100 border border-ivory-200 hover:border-forest-300 hover:shadow-soft transition">
                        <div class="w-10 h-10 rounded-xl bg-forest-700 text-white font-bold flex items-center justify-center mb-4 font-mono shadow-sm relative z-10">01</div>
                        <h3 class="font-bold text-base sm:text-lg text-forest-900">Scroll & Compare Spaces</h3>
                        <p class="text-xs sm:text-sm text-slate-600 mt-2">Scroll verified studios, lofts, dorm pods, and co-living suites by city, stay type, monthly rate, and live status.</p>
                    </div>
                    <div data-reveal data-reveal-delay="90" class="qs-step-card p-5 sm:p-6 rounded-2xl bg-ivory-100 border border-ivory-200 hover:border-forest-300 hover:shadow-soft transition">
                        <div class="w-10 h-10 rounded-xl bg-forest-700 text-white font-bold flex items-center justify-center mb-4 font-mono shadow-sm relative z-10">02</div>
                        <h3 class="font-bold text-base sm:text-lg text-forest-900">Sign In to Message Hosts</h3>
                        <p class="text-xs sm:text-sm text-slate-600 mt-2">Protecting resident privacy: exact addresses, housemates, and direct owner chat unlock once you sign in.</p>
                    </div>
                    <div data-reveal data-reveal-delay="180" class="qs-step-card p-5 sm:p-6 rounded-2xl bg-ivory-100 border border-ivory-200 hover:border-forest-300 hover:shadow-soft transition">
                        <div class="w-10 h-10 rounded-xl bg-forest-700 text-white font-bold flex items-center justify-center mb-4 font-mono shadow-sm relative z-10">03</div>
                        <h3 class="font-bold text-base sm:text-lg text-forest-900">Read & Rate Transparently</h3>
                        <p class="text-xs sm:text-sm text-slate-600 mt-2">Verified members inspect full resident reviews on Wi-Fi speed, lease rules, and host responsiveness.</p>
                    </div>
                </div>
            </div>

            {{-- Interactive Quick Answers Accordion --}}
            <div class="mt-8 pt-6 border-t border-slate-100 grid grid-cols-1 md:grid-cols-3 gap-3">
                <details class="qs-accordion">
                    <summary>
                        <span>What can guests see without signing in?</span>
                        <svg class="w-4 h-4 text-forest-700 qs-accordion-icon shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </summary>
                    <p class="px-4 pb-4 text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Guests can browse the interactive stay carousel, filter by city or stay type, check monthly rates, and preview up to 4 verified cards. Exact addresses, full photos, housemates, and chat unlock on login.
                    </p>
                </details>

                <details class="qs-accordion">
                    <summary>
                        <span>How does QuickStay verify property owners?</span>
                        <svg class="w-4 h-4 text-forest-700 qs-accordion-icon shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </summary>
                    <p class="px-4 pb-4 text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Every host uploads a valid government ID and contact number during onboarding. Admins inspect both IDs and property listings before a Verified badge appears live.
                    </p>
                </details>

                <details class="qs-accordion">
                    <summary>
                        <span>Are there booking fees to message hosts?</span>
                        <svg class="w-4 h-4 text-forest-700 qs-accordion-icon shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </summary>
                    <p class="px-4 pb-4 text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Zero platform fees for renters. Creating a renter account is free and unlocks direct inbox messaging and viewing inquiry requests with verified hosts.
                    </p>
                </details>
            </div>
        </div>
    </section>

    @if($isGuest)
        <x-guest-auth-modal />
    @elseif(auth()->check() && auth()->user()->role === 'renter')
        <x-inquire-modal />
    @endif
@endsection

@section('mobile-dock')
    {{-- Mobile-Only Floating Bottom Navigation Bar (< md) --}}
    <nav data-mobile-dock aria-label="Quick mobile navigation" class="md:hidden qs-mobile-dock grid grid-cols-5 gap-1">
        <a href="#featured-scroll" data-dock-section="featured-scroll" data-active="true" class="qs-dock-item">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                <rect x="3" y="5" width="14" height="14" rx="2.5" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 8v8" />
            </svg>
            <span>Swipe</span>
        </a>
        <a href="#listings" data-dock-section="listings" data-active="false" class="qs-dock-item">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h10" />
            </svg>
            <span>Stays</span>
        </a>
        <a href="#how-it-works" data-dock-section="how-it-works" data-active="false" class="qs-dock-item">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                <circle cx="12" cy="12" r="9" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 16v-4m0-4h.01" />
            </svg>
            <span>Guide</span>
        </a>
        @auth
            <a href="{{ route('dashboard') }}" class="qs-dock-item col-span-2 bg-moss-600/30 text-white">
                <svg class="w-5 h-5 text-moss-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                <span>My Dashboard</span>
            </a>
        @else
            <a href="{{ route('login') }}" class="qs-dock-item text-white">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M15 12H3" />
                </svg>
                <span>Sign In</span>
            </a>
            <a href="{{ route('register') }}" class="qs-dock-item text-moss-400">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2m8.5-11a4 4 0 11-8 0 4 4 0 018 0zm11 1v6m-3-3h6" />
                </svg>
                <span>Join</span>
            </a>
        @endauth
    </nav>
@endsection
