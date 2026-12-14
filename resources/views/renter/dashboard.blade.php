@extends('layouts.renter')

@section('title', 'Explore Boarding Houses — MindoroStay')
@section('page-title', 'Oriental Mindoro Boarding Houses')

@section('topbar-actions')
    <a href="{{ route('renter.messages.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full border border-beige-200 bg-white hover:bg-cream-100 text-xs sm:text-sm font-semibold text-charcoal-900 transition shadow-sm">
        <x-icon name="message-circle" class="w-4 h-4 text-gold-600" />
        <span>Inbox</span>
        @if(($unreadMessagesCount ?? 0) > 0)
            <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-gold-400 text-charcoal-900">{{ $unreadMessagesCount }}</span>
        @endif
    </a>
@endsection

@section('content')
    <div class="space-y-8">
        {{-- Search & Interactive Multi-Facet Filter Bar --}}
        <section id="renter-search-panel" data-reveal class="qs-card p-5 sm:p-6 space-y-5">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                <div>
                    <h1 class="font-display text-xl sm:text-2xl font-extrabold text-charcoal-900">Find your Oriental Mindoro boarding house</h1>
                    <p class="text-xs sm:text-sm text-taupe-500 mt-0.5">Browse {{ $properties->count() }} verified boarding houses with live slots, map pins, and direct landlord chat.</p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" data-saved-filter aria-pressed="false"
                        class="shrink-0 inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full border border-beige-200 bg-white hover:bg-danger-50 text-xs font-semibold text-charcoal-900 transition active:scale-95 whitespace-nowrap">
                        <x-icon name="heart" class="w-3.5 h-3.5 text-danger-600" />
                        <span>Saved (<span data-saved-count>0</span>)</span>
                    </button>
                    <a href="{{ route('renter.dashboard', ['status' => 'available']) }}"
                        class="shrink-0 px-3.5 py-2 rounded-full border text-xs font-semibold transition active:scale-95 {{ request('status') === 'available' ? 'bg-charcoal-900 text-ivory-100 border-charcoal-900' : 'bg-white border-beige-200 text-charcoal-900 hover:bg-cream-100' }}">
                        Available Now
                    </a>
                    <a href="{{ route('renter.dashboard', ['max_price' => 3500]) }}"
                        class="shrink-0 px-3.5 py-2 rounded-full border text-xs font-semibold transition active:scale-95 {{ (string) request('max_price') === '3500' ? 'bg-charcoal-900 text-ivory-100 border-charcoal-900' : 'bg-white border-beige-200 text-charcoal-900 hover:bg-cream-100' }}">
                        Under ₱3,500
                    </a>
                </div>
            </div>

            <search>
                <form method="GET" action="{{ route('renter.dashboard') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">
                    <div class="lg:col-span-4">
                        <label for="renter-search" class="block text-xs font-semibold text-taupe-600 mb-1">Municipality, Street, or Title</label>
                        <input
                            id="renter-search"
                            type="search"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Search Calapan, Victoria, Pinamalayan..."
                            class="w-full min-h-[44px] px-3.5 py-2 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500"
                        >
                    </div>

                    <div class="lg:col-span-2">
                        <label for="renter-type" class="block text-xs font-semibold text-taupe-600 mb-1">Room Type</label>
                        <select id="renter-type" name="type" class="w-full min-h-[44px] px-3 py-2 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                            <option value="all">All Types</option>
                            @foreach($propertyTypes as $ptype)
                                <option value="{{ $ptype }}" @selected(request('type') === $ptype)>{{ $ptype }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="lg:col-span-2">
                        <label for="renter-status" class="block text-xs font-semibold text-taupe-600 mb-1">Availability</label>
                        <select id="renter-status" name="status" class="w-full min-h-[44px] px-3 py-2 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                            <option value="">Any Status</option>
                            <option value="available" @selected(request('status') === 'available')>Available</option>
                            <option value="partial" @selected(request('status') === 'partial')>Partial Slots</option>
                            <option value="full" @selected(request('status') === 'full')>Full</option>
                        </select>
                    </div>

                    <div class="lg:col-span-2">
                        <label for="renter-max-price" class="block text-xs font-semibold text-taupe-600 mb-1">Max Budget (₱/mo)</label>
                        <input
                            id="renter-max-price"
                            type="number"
                            name="max_price"
                            min="500"
                            step="250"
                            value="{{ request('max_price') }}"
                            placeholder="e.g. 4000"
                            class="w-full min-h-[44px] px-3.5 py-2 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500"
                        >
                    </div>

                    <div class="lg:col-span-2 flex items-end gap-2">
                        <button type="submit" class="qs-shine qs-btn-gold w-full min-h-[44px] px-4 py-2 rounded-full text-sm shadow-sm">
                            Apply
                        </button>
                        @if(request()->hasAny(['search', 'type', 'status', 'max_price', 'sort']))
                            <a href="{{ route('renter.dashboard') }}" class="min-h-[44px] px-3.5 py-2 rounded-full border border-beige-200 text-xs font-semibold text-charcoal-800 hover:bg-cream-100 inline-flex items-center">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </search>
        </section>

        {{-- Interactive Oriental Mindoro Map --}}
        <section id="renter-map">
            <x-boarding-map
                :properties="$properties"
                map-id="renterMindoroMap"
                title="Oriental Mindoro Boarding House Map"
                subtitle="Inspect exact pins across matching boarding houses in Oriental Mindoro and view street coordinates."
                height-class="h-[340px] sm:h-[400px]"
            />
        </section>

        {{-- Featured Stays Accessible Scroll-Snap Carousel --}}
        @if($featuredProperties->isNotEmpty() && !request('search'))
            <section data-carousel data-reveal aria-roledescription="carousel" aria-label="Featured verified boarding houses" class="space-y-4">
                <div class="flex items-center justify-between gap-4">
                    <div class="flex items-start gap-3">
                        <span class="w-1 h-7 rounded-full bg-gold-500 mt-1 shrink-0" aria-hidden="true"></span>
                        <div>
                            <h2 class="font-display text-xl font-extrabold text-charcoal-900">Featured &amp; Top-Rated Boarding Houses</h2>
                            <p class="text-xs sm:text-sm text-taupe-500">Handpicked Oriental Mindoro boarding houses with high boarder ratings.</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" data-direction="previous" aria-label="Previous slide" class="w-10 h-10 rounded-full border border-beige-200 bg-white hover:bg-cream-100 text-charcoal-900 flex items-center justify-center shadow-sm transition active:scale-90">
                            <x-icon name="chevron-left" class="w-5 h-5" />
                        </button>
                        <button type="button" data-direction="next" aria-label="Next slide" class="w-10 h-10 rounded-full border border-beige-200 bg-white hover:bg-cream-100 text-charcoal-900 flex items-center justify-center shadow-sm transition active:scale-90">
                            <x-icon name="chevron-right" class="w-5 h-5" />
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

        {{-- All Properties Grid --}}
        <section id="renterDirectorySection" class="space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <h2 class="font-display text-xl font-extrabold text-charcoal-900">All Verified Properties ({{ $properties->count() }})</h2>
                <form method="GET" action="{{ route('renter.dashboard') }}" class="flex items-center gap-2">
                    @foreach(request()->except('sort') as $k => $v)
                        <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                    @endforeach
                    <label for="renter-sort" class="text-xs font-semibold text-taupe-500">Sort by:</label>
                    <select id="renter-sort" name="sort" class="min-h-[38px] px-3 py-1.5 rounded-full border border-beige-200 bg-white text-xs font-semibold text-charcoal-900">
                        <option value="featured" @selected(request('sort', 'featured') === 'featured')>Featured</option>
                        <option value="price_asc" @selected(request('sort') === 'price_asc')>Price: Low to High</option>
                        <option value="price_desc" @selected(request('sort') === 'price_desc')>Price: High to Low</option>
                        <option value="newest" @selected(request('sort') === 'newest')>Newest</option>
                    </select>
                    <button type="submit" class="qs-btn-cream px-3.5 py-1.5 rounded-full text-xs">Go</button>
                </form>
            </div>

            <div id="emptySavedFilterState" class="hidden qs-card p-8 text-center space-y-2">
                <div class="w-11 h-11 rounded-2xl bg-danger-50 border border-danger-200 text-danger-600 flex items-center justify-center mx-auto">
                    <x-icon name="heart" class="w-5 h-5" />
                </div>
                <h3 class="text-base font-bold text-charcoal-900">No saved favorites yet</h3>
                <p class="text-xs sm:text-sm text-taupe-500">Tap the heart icon on any property card to bookmark it for quick comparison.</p>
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
                <div class="qs-card p-10 text-center space-y-2">
                    <h3 class="text-lg font-bold text-charcoal-900">No properties matched your filters</h3>
                    <p class="text-sm text-taupe-500">Try broadening your price ceiling or location keywords.</p>
                </div>
            @endif
        </section>

        {{-- My Sent Inquiries --}}
        @if($myInquiries->isNotEmpty())
            <section class="space-y-4">
                <h2 class="font-display text-xl font-extrabold text-charcoal-900">My Sent Inquiries</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($myInquiries as $inq)
                        <div class="qs-card p-4 sm:p-5 flex flex-col justify-between gap-3">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <a href="{{ route('renter.properties.show', $inq->property_id) }}" class="font-bold text-sm text-charcoal-900 hover:text-gold-700 transition">
                                        {{ $inq->property->title ?? 'Property Listing' }}
                                    </a>
                                    <p class="text-xs text-taupe-500 mt-0.5">{{ $inq->created_at->diffForHumans() }}</p>
                                </div>
                                <x-status-badge :type="$inq->status" />
                            </div>
                            <p class="text-sm text-charcoal-800 bg-ivory-100 rounded-xl p-3 border border-beige-200">{{ $inq->message }}</p>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    {{-- Quick Inquiry Modal (<dialog>) --}}
    <x-inquire-modal />
@endsection
