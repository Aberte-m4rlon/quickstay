@extends('layouts.renter')

@section('title', 'Explore Boarding Houses — QuickStay')
@section('page-title', 'Mindoro Boarding Houses')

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
                    <h1 class="hidden lg:block font-display text-xl sm:text-2xl font-extrabold text-charcoal-900">Find your Mindoro boarding house</h1>
                    <p class="text-xs sm:text-sm text-taupe-500 mt-0.5">Browse {{ $properties->count() }} verified boarding houses across Oriental &amp; Occidental Mindoro.</p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" data-saved-filter aria-pressed="{{ request()->boolean('saved') ? 'true' : 'false' }}"
                        class="shrink-0 inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full border text-xs font-semibold transition active:scale-95 whitespace-nowrap {{ request()->boolean('saved') ? 'bg-charcoal-900 text-ivory-100 border-charcoal-900' : 'border-beige-200 bg-white hover:bg-danger-50 text-charcoal-900' }}">
                        <x-icon name="heart" class="w-3.5 h-3.5 text-danger-600" />
                        <span>Saved (<span data-saved-count>{{ count(auth()->user()->favoriteIds()) }}</span>)</span>
                    </button>
                    <a href="{{ route('renter.dashboard', ['province' => 'Oriental Mindoro']) }}"
                        class="shrink-0 px-3.5 py-2 rounded-full border text-xs font-semibold transition active:scale-95 {{ request('province') === 'Oriental Mindoro' ? 'bg-charcoal-900 text-ivory-100 border-charcoal-900' : 'bg-white border-beige-200 text-charcoal-900 hover:bg-cream-100' }}">
                        Oriental Mindoro
                    </a>
                    <a href="{{ route('renter.dashboard', ['province' => 'Occidental Mindoro']) }}"
                        class="shrink-0 px-3.5 py-2 rounded-full border text-xs font-semibold transition active:scale-95 {{ request('province') === 'Occidental Mindoro' ? 'bg-charcoal-900 text-ivory-100 border-charcoal-900' : 'bg-white border-beige-200 text-charcoal-900 hover:bg-cream-100' }}">
                        Occidental Mindoro
                    </a>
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
                    <div class="lg:col-span-3">
                        <label for="renter-search" class="block text-xs font-semibold text-taupe-600 mb-1">Municipality, Barangay, or Title</label>
                        <input
                            id="renter-search"
                            type="search"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Calapan, San Jose, Victoria..."
                            class="w-full min-h-[44px] px-3.5 py-2 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500"
                        >
                    </div>

                    <div class="lg:col-span-2">
                        <label for="renter-province" class="block text-xs font-semibold text-taupe-600 mb-1">Province</label>
                        <select id="renter-province" name="province" class="w-full min-h-[44px] px-3 py-2 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                            <option value="all">All Mindoro</option>
                            <option value="Oriental Mindoro" @selected(request('province') === 'Oriental Mindoro')>Oriental Mindoro</option>
                            <option value="Occidental Mindoro" @selected(request('province') === 'Occidental Mindoro')>Occidental Mindoro</option>
                        </select>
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
                            <option value="reserved" @selected(request('status') === 'reserved')>Reserved</option>
                            <option value="full" @selected(request('status') === 'full')>Full</option>
                        </select>
                    </div>

                    <div class="lg:col-span-1">
                        <label for="renter-max-price" class="block text-xs font-semibold text-taupe-600 mb-1">Max Budget</label>
                        <input
                            id="renter-max-price"
                            type="number"
                            name="max_price"
                            min="500"
                            step="250"
                            value="{{ request('max_price') }}"
                            placeholder="4000"
                            class="w-full min-h-[44px] px-3 py-2 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500"
                        >
                    </div>

                    <div class="lg:col-span-2 flex items-end gap-2">
                        <button type="submit" class="qs-shine qs-btn-gold w-full min-h-[44px] px-4 py-2 rounded-full text-sm shadow-sm">
                            Apply
                        </button>
                        @if(request()->hasAny(['search', 'province', 'type', 'status', 'max_price', 'sort', 'wifi', 'ac', 'furnished']))
                            <a href="{{ route('renter.dashboard') }}" class="min-h-[44px] px-3.5 py-2 rounded-full border border-beige-200 text-xs font-semibold text-charcoal-800 hover:bg-cream-100 inline-flex items-center">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </search>
        </section>

        {{-- Interactive Mindoro Map --}}
        <section id="renter-map">
            <x-boarding-map
                :properties="$properties"
                map-id="renterMindoroMap"
                title="Mindoro Boarding House Map"
                subtitle="Inspect exact pins across matching boarding houses in Oriental & Occidental Mindoro."
                height-class="h-[340px] sm:h-[400px]"
            />
        </section>

        {{-- Featured Stays Accessible Scroll-Snap Carousel --}}
        @if($featuredProperties->isNotEmpty() && !request('search') && !request()->boolean('saved'))
            <section data-carousel data-reveal aria-roledescription="carousel" aria-label="Featured verified boarding houses" class="space-y-4">
                <div class="flex items-center justify-between gap-4">
                    <div class="flex items-start gap-3">
                        <span class="w-1 h-7 rounded-full bg-gold-500 mt-1 shrink-0" aria-hidden="true"></span>
                        <div>
                            <h2 class="font-display text-xl font-extrabold text-charcoal-900">Featured &amp; Top-Rated Boarding Houses</h2>
                            <p class="text-xs sm:text-sm text-taupe-500">Handpicked Mindoro boarding houses with high boarder ratings.</p>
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
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                <h2 class="font-display text-xl font-extrabold text-charcoal-900">
                    {{ request()->boolean('saved') ? 'My Saved Favorites' : 'All Verified Properties' }} (<span data-filter-count="renter-cards">{{ $properties->count() }}</span>)
                </h2>
                <div class="flex flex-wrap items-center gap-2.5">
                    @if($properties->isNotEmpty())
                        <div class="relative w-full sm:w-56">
                            <x-icon name="search" class="w-3.5 h-3.5 text-taupe-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                            <input type="search" data-filter-search="renter-cards" placeholder="Quick filter cards..."
                                class="w-full min-h-[38px] pl-8 pr-3 py-1.5 rounded-full border border-beige-200 bg-white text-xs text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                        </div>
                    @endif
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
            </div>

            <div data-filter-empty="renter-cards" class="hidden qs-card p-8 text-center text-sm text-taupe-500">
                No loaded boarding houses match that quick keyword.
            </div>

            <div id="emptySavedFilterState" class="hidden qs-card p-8 text-center space-y-2">
                <div class="w-11 h-11 rounded-2xl bg-danger-50 border border-danger-200 text-danger-600 flex items-center justify-center mx-auto">
                    <x-icon name="heart" class="w-5 h-5" />
                </div>
                <h3 class="text-base font-bold text-charcoal-900">No saved favorites yet</h3>
                <p class="text-xs sm:text-sm text-taupe-500">Tap the heart icon on any property card to bookmark it for quick comparison.</p>
            </div>

            @if($properties->isNotEmpty())
                <div data-filter-list="renter-cards" class="qs-feed-grid grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4 md:gap-6">
                    @foreach($properties as $idx => $property)
                        @php
                            $cAvg = $property->relationLoaded('feedbacks') ? round((float) ($property->feedbacks->avg('rating') ?? 0), 1) : 0;
                            $cPayload = [
                                'id' => $property->id,
                                'title' => $property->title,
                                'city' => ($property->barangay ? 'Brgy. ' . $property->barangay . ', ' : '') . ($property->city ?: 'Mindoro'),
                                'price' => (float) $property->price,
                                'type' => $property->property_type ?: 'Boarding House',
                                'status' => ucfirst((string) $property->status),
                                'verified' => (bool) $property->is_verified,
                                'deposit' => (float) ($property->deposit_amount ?? $property->price),
                                'advance' => (int) ($property->advance_months ?? 1),
                                'curfew' => $property->curfew_time ?: '10:30 PM',
                                'rating' => $cAvg > 0 ? number_format($cAvg, 1) . ' / 5' : 'New',
                                'image' => $property->display_image,
                                'url' => route('renter.properties.show', $property->id),
                            ];
                        @endphp
                        <div data-renter-property-item
                             data-property-id="{{ $property->id }}"
                             data-filter-item="renter-cards"
                             data-filter-tags="{{ strtolower((string) $property->status) }}"
                             data-reveal data-reveal-delay="{{ ($idx % 3) * 70 }}"
                             class="flex flex-col gap-2">
                            <div class="flex-1">
                                <x-property-card :property="$property" :adaptive="true" />
                            </div>
                            <div class="flex items-center justify-between px-1">
                                <button type="button"
                                    data-compare-toggle="{{ $property->id }}"
                                    data-compare-json="{{ json_encode($cPayload) }}"
                                    aria-pressed="false"
                                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full border border-beige-200 bg-white hover:bg-cream-100 text-[11px] font-semibold text-charcoal-800 transition active:scale-95">
                                    <x-icon name="sliders-horizontal" class="w-3 h-3 text-gold-600" />
                                    <span data-compare-label>Compare Stay</span>
                                </button>
                                <span class="text-[11px] text-taupe-500 font-medium">{{ $property->curfew_time ?: 'Flexible / 10:30 PM' }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @elseif(request()->boolean('saved'))
                <div class="qs-card p-10 text-center space-y-3">
                    <div class="w-11 h-11 rounded-2xl bg-danger-50 border border-danger-200 text-danger-600 flex items-center justify-center mx-auto">
                        <x-icon name="heart" class="w-5 h-5" />
                    </div>
                    <h3 class="text-lg font-bold text-charcoal-900">No saved favorites yet</h3>
                    <p class="text-sm text-taupe-500">Bookmark any Mindoro boarding house with the heart button to compare stays here.</p>
                    <a href="{{ route('renter.dashboard') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full qs-btn-gold text-xs">
                        <span>Browse All Boarding Houses</span>
                    </a>
                </div>
            @else
                <div class="qs-card p-10 text-center space-y-2">
                    <h3 class="text-lg font-bold text-charcoal-900">No properties matched your filters</h3>
                    <p class="text-sm text-taupe-500">Try broadening your price ceiling or location keywords.</p>
                </div>
            @endif
        </section>

        {{-- Floating Interactive Compare Stays Bar --}}
        <div class="fixed bottom-[4.5rem] lg:bottom-5 inset-x-0 z-40 px-3 sm:px-6 lg:pr-20 pointer-events-none flex justify-center">
            <div id="qsCompareTray" hidden class="pointer-events-auto w-full max-w-xl rounded-2xl bg-charcoal-900 text-ivory-100 border border-gold-500/50 shadow-elevated px-3.5 sm:px-4 py-2.5 sm:py-3 flex flex-wrap items-center justify-between gap-2.5 sm:gap-3">
                <div class="flex items-center gap-2.5 min-w-0 flex-1">
                    <span class="w-8 h-8 rounded-xl bg-gold-500 text-charcoal-900 font-bold text-xs flex items-center justify-center shrink-0" data-compare-count>0</span>
                    <div class="min-w-0">
                        <div class="text-xs font-bold text-white leading-tight">Compare Boarding Houses</div>
                        <div class="text-[11px] text-ivory-200/75 truncate" data-compare-names>Select 2–3 stays side-by-side</div>
                    </div>
                </div>
                <div class="flex items-center gap-2 shrink-0 ml-auto">
                    <button type="button" data-compare-clear class="px-3 py-1.5 rounded-full border border-charcoal-700 hover:bg-charcoal-800 text-xs font-semibold text-ivory-200 transition">Clear</button>
                    <button type="button" data-open-dialog="compareStaysModal" data-compare-open class="qs-shine qs-btn-gold px-4 py-1.5 rounded-full text-xs font-bold disabled:bg-charcoal-700 disabled:text-ivory-200/80 disabled:opacity-100 whitespace-nowrap" disabled>
                        Compare Now
                    </button>
                </div>
            </div>
        </div>

        {{-- Side-by-Side Comparison Modal --}}
        <dialog id="compareStaysModal" class="qs-dialog qs-dialog-lg" closedby="any" aria-labelledby="compareStaysTitle">
            <div class="p-5 sm:p-6 space-y-4">
                <div class="flex items-start justify-between gap-3 border-b border-beige-100 pb-3">
                    <div>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-cream-100 text-gold-700 border border-beige-200">Side-by-Side Comparison</span>
                        <h2 id="compareStaysTitle" class="font-display text-lg sm:text-xl font-extrabold text-charcoal-900 mt-1">Compare Mindoro Boarding Houses</h2>
                    </div>
                    <button type="button" data-close-dialog aria-label="Close comparison" class="w-9 h-9 rounded-full bg-cream-100 hover:bg-cream-200 text-charcoal-800 border border-beige-200 flex items-center justify-center shrink-0">
                        <x-icon name="x" class="w-4 h-4" />
                    </button>
                </div>
                <div id="qsCompareBody" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 max-h-[68vh] overflow-y-auto pr-1"></div>
            </div>
        </dialog>

        {{-- My Sent Inquiries --}}
        <section id="renter-inquiries" class="space-y-4">
            <div class="flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <h2 class="font-display text-xl font-extrabold text-charcoal-900">My Viewing &amp; Booking Inquiries</h2>
                    <p class="text-xs sm:text-sm text-taupe-500">Track host responses, move-in dates, and open direct chat threads.</p>
                </div>
                @if(($respondedInquiriesCount ?? 0) > 0)
                    <span class="px-3 py-1 rounded-full bg-success-50 border border-success-200 text-success-700 text-xs font-bold whitespace-nowrap shrink-0">
                        {{ $respondedInquiriesCount }} Updated
                    </span>
                @endif
            </div>

            @if($myInquiries->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($myInquiries as $inq)
                        <div class="qs-card p-4 sm:p-5 flex flex-col justify-between gap-3">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <a href="{{ route('renter.properties.show', $inq->property_id) }}" class="font-bold text-sm text-charcoal-900 hover:text-gold-700 transition block truncate">
                                        {{ $inq->property->title ?? 'Property Listing' }}
                                    </a>
                                    <p class="text-xs text-taupe-500 mt-0.5">
                                        Sent {{ $inq->created_at?->diffForHumans() }}
                                        @if($inq->preferred_move_in)
                                            &bull; Move-in: {{ $inq->preferred_move_in->format('M j, Y') }}
                                        @endif
                                        @if(($inq->occupants ?? 1) > 1)
                                            &bull; {{ $inq->occupants }} boarders
                                        @endif
                                    </p>
                                </div>
                                <div class="flex flex-wrap items-center gap-1.5 shrink-0">
                                    <x-status-badge :type="$inq->status" />
                                    @if(($inq->decision ?? 'pending') !== 'pending')
                                        <x-status-badge :type="$inq->decision" />
                                    @endif
                                </div>
                            </div>

                            <p class="text-sm text-charcoal-800 bg-ivory-100 rounded-xl p-3 border border-beige-200">{{ $inq->message }}</p>

                            @if(!empty($inq->host_notes))
                                <div class="text-xs text-charcoal-900 bg-gold-50 border border-gold-200 rounded-xl p-3">
                                    <span class="font-bold text-gold-700 uppercase tracking-wider text-[10px] block mb-0.5">Host Reply Note</span>
                                    <span>{{ $inq->host_notes }}</span>
                                </div>
                            @endif

                            <div class="flex flex-wrap items-center justify-between gap-2 pt-1 border-t border-beige-100">
                                <a href="{{ route('renter.messages.chat', $inq->property_id) }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-gold-700 hover:underline">
                                    <x-icon name="message-circle" class="w-3.5 h-3.5" />
                                    <span>Message Host</span>
                                </a>
                                <button
                                    type="button"
                                    data-open-dialog="confirmActionModal"
                                    data-form-action="{{ route('renter.inquiries.destroy', $inq->id) }}"
                                    data-dialog-title="Cancel this inquiry?"
                                    data-dialog-subtitle="This withdraws your viewing inquiry for {{ $inq->property->title ?? 'this boarding house' }}."
                                    class="px-3 py-1 rounded-full border border-beige-200 bg-white hover:bg-danger-50 text-xs font-semibold text-taupe-600 hover:text-danger-700 transition"
                                >
                                    Cancel Inquiry
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="qs-card p-6 text-sm text-taupe-500">
                    No viewing inquiries sent yet. Tap <strong>Inquire</strong> on any boarding house card to request an ocular visit.
                </div>
            @endif
        </section>
    </div>

    {{-- Quick Inquiry Modal (<dialog>) --}}
    <x-inquire-modal />
@endsection
