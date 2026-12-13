@extends('layouts.renter')

@section('title', 'Explore Stays — QuickStay Renter')
@section('page-title', 'Explore Verified Stays')

@section('topbar-actions')
    <a href="{{ route('renter.messages.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-forest-50 text-sm font-semibold text-forest-800 transition">
        <span>Inbox</span>
        @if(($unreadMessagesCount ?? 0) > 0)
            <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-amber-400 text-forest-950">{{ $unreadMessagesCount }}</span>
        @endif
    </a>
@endsection

@section('content')
    <div class="space-y-8">
        {{-- Search & Interactive Multi-Facet Filter Bar --}}
        <section data-reveal class="qs-card p-5 sm:p-6 space-y-4">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-2">
                <div>
                    <h1 class="text-xl sm:text-2xl font-bold text-forest-900">Find your next boarding stay</h1>
                    <p class="text-xs sm:text-sm text-slate-600">Browse {{ $properties->count() }} verified listings with live availability and direct owner chat.</p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" data-saved-filter aria-pressed="false"
                        class="shrink-0 inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full border border-slate-200 bg-white hover:bg-rose-50 text-xs font-semibold text-forest-800 transition active:scale-95 whitespace-nowrap">
                        <span aria-hidden="true">♥</span>
                        <span>Saved (<span data-saved-count>0</span>)</span>
                    </button>
                    <a href="{{ route('renter.dashboard', ['status' => 'available']) }}"
                        class="shrink-0 px-3.5 py-2 rounded-full border text-xs font-semibold transition active:scale-95 {{ request('status') === 'available' ? 'bg-forest-800 text-white border-forest-800' : 'bg-white border-slate-200 text-forest-800 hover:bg-forest-50' }}">
                        Available Now
                    </a>
                    <a href="{{ route('renter.dashboard', ['max_price' => 12000]) }}"
                        class="shrink-0 px-3.5 py-2 rounded-full border text-xs font-semibold transition active:scale-95 {{ (string) request('max_price') === '12000' ? 'bg-forest-800 text-white border-forest-800' : 'bg-white border-slate-200 text-forest-800 hover:bg-forest-50' }}">
                        Under ₱12k
                    </a>
                </div>
            </div>

            <search>
                <form method="GET" action="{{ route('renter.dashboard') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">
                    <div class="lg:col-span-4">
                        <label for="renter-search" class="block text-xs font-semibold text-slate-600 mb-1">Location or Title</label>
                        <input
                            id="renter-search"
                            type="search"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Search BGC, Makati, Katipunan..."
                            class="w-full min-h-[44px] px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-sm text-forest-900 focus:border-forest-600 focus:ring-forest-600"
                        >
                    </div>

                    <div class="lg:col-span-2">
                        <label for="renter-type" class="block text-xs font-semibold text-slate-600 mb-1">Property Type</label>
                        <select id="renter-type" name="type" class="w-full min-h-[44px] px-3 py-2 rounded-xl border border-slate-300 bg-white text-sm text-forest-900 focus:border-forest-600 focus:ring-forest-600">
                            <option value="all">All Types</option>
                            @foreach($propertyTypes as $ptype)
                                <option value="{{ $ptype }}" @selected(request('type') === $ptype)>{{ $ptype }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="lg:col-span-2">
                        <label for="renter-status" class="block text-xs font-semibold text-slate-600 mb-1">Availability</label>
                        <select id="renter-status" name="status" class="w-full min-h-[44px] px-3 py-2 rounded-xl border border-slate-300 bg-white text-sm text-forest-900 focus:border-forest-600 focus:ring-forest-600">
                            <option value="">Any Status</option>
                            <option value="available" @selected(request('status') === 'available')>Available</option>
                            <option value="partial" @selected(request('status') === 'partial')>Partial Slots</option>
                            <option value="full" @selected(request('status') === 'full')>Full</option>
                        </select>
                    </div>

                    <div class="lg:col-span-2">
                        <label for="renter-max-price" class="block text-xs font-semibold text-slate-600 mb-1">Max Budget (₱/mo)</label>
                        <input
                            id="renter-max-price"
                            type="number"
                            name="max_price"
                            min="1000"
                            step="500"
                            value="{{ request('max_price') }}"
                            placeholder="e.g. 15000"
                            class="w-full min-h-[44px] px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-sm text-forest-900 focus:border-forest-600 focus:ring-forest-600"
                        >
                    </div>

                    <div class="lg:col-span-2 flex items-end gap-2">
                        <button type="submit" class="qs-shine w-full min-h-[44px] px-4 py-2 rounded-xl bg-forest-700 hover:bg-forest-800 text-white text-sm font-semibold shadow-sm transition active:scale-95">
                            Apply
                        </button>
                        @if(request()->hasAny(['search', 'type', 'status', 'max_price', 'sort']))
                            <a href="{{ route('renter.dashboard') }}" class="min-h-[44px] px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50 inline-flex items-center">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </search>
        </section>

        {{-- Featured Stays Accessible Scroll-Snap Carousel --}}
        @if($featuredProperties->isNotEmpty() && !request('search'))
            <section data-carousel data-reveal aria-roledescription="carousel" aria-label="Featured verified properties" class="space-y-4">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-bold text-forest-900">Featured & Top-Rated Stays</h2>
                        <p class="text-sm text-slate-600">Handpicked verified boarding spaces with high resident ratings.</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" data-direction="previous" aria-label="Previous slide" class="w-10 h-10 rounded-full border border-slate-200 bg-white hover:bg-forest-50 text-forest-900 flex items-center justify-center shadow-sm transition active:scale-90">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                            </svg>
                        </button>
                        <button type="button" data-direction="next" aria-label="Next slide" class="w-10 h-10 rounded-full border border-slate-200 bg-white hover:bg-forest-50 text-forest-900 flex items-center justify-center shadow-sm transition active:scale-90">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="qs-carousel-track" tabindex="0" role="group" aria-label="Featured slides">
                    @foreach($featuredProperties as $idx => $featured)
                        <div role="group" aria-roledescription="slide" aria-label="{{ $idx + 1 }} of {{ $featuredProperties->count() }}" class="qs-carousel-slide">
                            <x-property-card :property="$featured" />
                        </div>
                    @endforeach
                </div>

                <p class="visually-hidden" role="status" aria-live="polite" data-carousel-status></p>
                <nav class="qs-carousel-markers flex items-center justify-center gap-1" aria-label="Choose a featured stay slide"></nav>
            </section>
        @endif

        {{-- All Properties Grid (Adaptive Mobile Compact List / Desktop Bento Grid) --}}
        <section class="space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <h2 class="text-xl font-bold text-forest-900">All Verified Properties ({{ $properties->count() }})</h2>
                <form method="GET" action="{{ route('renter.dashboard') }}" class="flex items-center gap-2">
                    @foreach(request()->except('sort') as $k => $v)
                        <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                    @endforeach
                    <label for="renter-sort" class="text-xs font-semibold text-slate-600">Sort by:</label>
                    <select id="renter-sort" name="sort" class="min-h-[38px] px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-xs font-semibold text-forest-900">
                        <option value="featured" @selected(request('sort', 'featured') === 'featured')>Featured</option>
                        <option value="price_asc" @selected(request('sort') === 'price_asc')>Price: Low to High</option>
                        <option value="price_desc" @selected(request('sort') === 'price_desc')>Price: High to Low</option>
                        <option value="newest" @selected(request('sort') === 'newest')>Newest</option>
                    </select>
                    <button type="submit" class="px-3 py-1.5 rounded-xl bg-forest-50 border border-forest-200 text-xs font-semibold text-forest-800 hover:bg-forest-100 active:scale-95 transition">Go</button>
                </form>
            </div>

            @if($properties->isNotEmpty())
                <div class="qs-feed-grid grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4 md:gap-6">
                    @foreach($properties as $idx => $property)
                        <div data-renter-property-item data-property-id="{{ $property->id }}" data-reveal data-reveal-delay="{{ ($idx % 3) * 70 }}">
                            <x-property-card :property="$property" :adaptive="true" />
                        </div>
                    @endforeach
                </div>
            @else
                <div class="qs-card p-10 text-center">
                    <h3 class="text-lg font-bold text-forest-900">No properties matched your filters</h3>
                    <p class="text-sm text-slate-600 mt-1">Try broadening your price ceiling or location keywords.</p>
                </div>
            @endif
        </section>

        {{-- My Inquiries Activity Section --}}
        @if($myInquiries->isNotEmpty())
            <section class="space-y-4">
                <h2 class="text-xl font-bold text-forest-900">My Sent Inquiries</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($myInquiries as $inq)
                        <div class="qs-card p-4 flex flex-col justify-between gap-3">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <a href="{{ route('renter.properties.show', $inq->property_id) }}" class="font-bold text-sm text-forest-900 hover:text-forest-600">
                                        {{ $inq->property->title ?? 'Property Listing' }}
                                    </a>
                                    <p class="text-xs text-slate-500 mt-0.5">{{ $inq->created_at->diffForHumans() }}</p>
                                </div>
                                <x-status-badge :type="$inq->status" />
                            </div>
                            <p class="text-sm text-slate-700 bg-ivory-100 rounded-xl p-3 border border-ivory-200">{{ $inq->message }}</p>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    {{-- Quick Inquiry Modal (<dialog>) --}}
    <dialog id="inquireModal" class="qs-dialog" closedby="any" aria-labelledby="inquireModalTitle">
        <div class="p-6 sm:p-7">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h1 id="inquireModalTitle" data-dialog-title-target class="text-xl font-bold text-forest-900">Send Inquiry</h1>
                    <p data-dialog-subtitle-target class="text-xs font-medium text-forest-600 mt-1"></p>
                </div>
                <button type="button" data-close-dialog aria-label="Close modal" class="w-9 h-9 rounded-xl bg-ivory-100 hover:bg-ivory-200 text-forest-900 flex items-center justify-center">✕</button>
            </div>

            <form method="POST" action="" class="mt-5 space-y-4">
                @csrf
                <div>
                    <label for="inquiry-message" class="block text-sm font-semibold text-forest-900 mb-1.5">Your Message to the Owner</label>
                    <textarea
                        id="inquiry-message"
                        name="message"
                        rows="4"
                        required
                        autofocus
                        placeholder="Hi! I'm interested in viewing this unit and checking move-in availability..."
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-forest-900 focus:border-forest-600 focus:ring-forest-600"
                    ></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="button" data-close-dialog class="px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-700 hover:bg-slate-50 min-h-[42px]">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-forest-700 hover:bg-forest-800 text-white text-sm font-semibold shadow-sm min-h-[42px]">
                        Send Inquiry
                    </button>
                </div>
            </form>
        </div>
    </dialog>
@endsection
