@extends('layouts.app')

@section('title', 'QuickStay — Verified Boarding Houses, Studios & Co-Living in the Philippines')

@section('content')
    {{-- Hero Editorial Section --}}
    <section class="relative overflow-hidden bg-forest-950 text-white">
        <div class="absolute inset-0 pointer-events-none opacity-25">
            <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-moss-500 blur-3xl"></div>
            <div class="absolute -bottom-32 -left-24 w-96 h-96 rounded-full bg-forest-600 blur-3xl"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20 relative">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <div class="lg:col-span-7 space-y-6">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-forest-900 border border-forest-700 text-xs font-semibold text-moss-400">
                        <span class="w-2 h-2 rounded-full bg-moss-400" aria-hidden="true"></span>
                        <span>ID-Verified Hosts • Real Resident Ratings • Direct Chat</span>
                    </div>

                    <h1 class="font-extrabold tracking-tight leading-[1.08]" style="font-size: clamp(2rem, 1.35rem + 2.6vw, 3.5rem);">
                        Find a verified stay that feels like home from day one.
                    </h1>

                    <p class="text-base sm:text-lg text-forest-100/85 max-w-2xl leading-relaxed">
                        Browse sunlit studios, university lofts, private dorm pods, and boutique co-living suites across BGC, Makati, Katipunan, Ortigas, Taft, and Cebu—backed by transparent monthly rates and direct owner messaging.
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

                    {{-- Metrics Row --}}
                    <dl class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-3">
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
                        <div class="rounded-2xl overflow-hidden border border-white/15 shadow-elevated aspect-[4/3] bg-forest-900">
                            <img src="/images/properties/studio-bgc.jpg" alt="Sunlit BGC Studio Apartment" fetchpriority="high" width="640" height="480" class="w-full h-full object-cover">
                        </div>
                        <div class="rounded-2xl p-4 bg-forest-900/90 border border-forest-700/70">
                            <div class="text-xs uppercase tracking-wider text-moss-400 font-semibold">Starting at</div>
                            <div class="text-xl font-bold font-mono text-white mt-0.5">₱5,800<span class="text-xs font-normal text-forest-200"> /month</span></div>
                            <p class="text-xs text-forest-200/80 mt-1">All-transparent monthly pricing & verified amenities</p>
                        </div>
                    </div>
                    <div class="space-y-4 pt-6">
                        <div class="rounded-2xl overflow-hidden border border-white/15 shadow-elevated aspect-[4/5] bg-forest-900">
                            <img src="/images/properties/coliving-makati.jpg" alt="Salcedo Botanical Co-Living Suite" width="640" height="800" class="w-full h-full object-cover">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Listings Grid --}}
    <section id="listings" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
            <div>
                <h2 class="text-2xl sm:text-3xl font-bold text-forest-900">Verified Stays Available Now</h2>
                <p class="text-sm sm:text-base text-slate-600 mt-1">
                    Showing {{ $properties->count() }} {{ Str::plural('property', $properties->count()) }} curated and verified by QuickStay.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('home') }}#listings" class="px-3.5 py-2 rounded-xl text-xs font-semibold border transition {{ !request('status') && (!request('type') || request('type') === 'all') ? 'bg-forest-800 text-white border-forest-800' : 'bg-white text-forest-800 border-slate-200 hover:bg-forest-50' }}">
                    All Stays
                </a>
                <a href="{{ route('home', ['status' => 'available']) }}#listings" class="px-3.5 py-2 rounded-xl text-xs font-semibold border transition {{ request('status') === 'available' ? 'bg-forest-800 text-white border-forest-800' : 'bg-white text-forest-800 border-slate-200 hover:bg-forest-50' }}">
                    Available Only
                </a>
                <a href="{{ route('home', ['status' => 'partial']) }}#listings" class="px-3.5 py-2 rounded-xl text-xs font-semibold border transition {{ request('status') === 'partial' ? 'bg-forest-800 text-white border-forest-800' : 'bg-white text-forest-800 border-slate-200 hover:bg-forest-50' }}">
                    Partial Slots
                </a>
            </div>
        </div>

        @if($properties->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($properties as $property)
                    <x-property-card :property="$property" :show-inquire="false" />
                @endforeach
            </div>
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

    {{-- How It Works --}}
    <section id="how-it-works" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-8">
        <div class="bg-white border border-slate-200/80 rounded-3xl p-8 sm:p-10 shadow-soft">
            <div class="max-w-2xl mb-8">
                <div class="text-xs font-bold uppercase tracking-wider text-forest-600">How QuickStay Works</div>
                <h2 class="text-2xl sm:text-3xl font-bold text-forest-900 mt-1">Designed for safe, stress-free boarding</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="p-6 rounded-2xl bg-ivory-100 border border-ivory-200">
                    <div class="w-10 h-10 rounded-xl bg-forest-700 text-white font-bold flex items-center justify-center mb-4 font-mono">01</div>
                    <h3 class="font-bold text-lg text-forest-900">Compare Real Spaces</h3>
                    <p class="text-sm text-slate-600 mt-2">Filter verified studios, lofts, dorm pods, and co-living suites by monthly price, city, and live availability.</p>
                </div>
                <div class="p-6 rounded-2xl bg-ivory-100 border border-ivory-200">
                    <div class="w-10 h-10 rounded-xl bg-forest-700 text-white font-bold flex items-center justify-center mb-4 font-mono">02</div>
                    <h3 class="font-bold text-lg text-forest-900">Message Verified Hosts</h3>
                    <p class="text-sm text-slate-600 mt-2">Every owner submits ID verification for platform approval. Send inquiries or chat directly with zero middleman fees.</p>
                </div>
                <div class="p-6 rounded-2xl bg-ivory-100 border border-ivory-200">
                    <div class="w-10 h-10 rounded-xl bg-forest-700 text-white font-bold flex items-center justify-center mb-4 font-mono">03</div>
                    <h3 class="font-bold text-lg text-forest-900">Rate & Review Transparently</h3>
                    <p class="text-sm text-slate-600 mt-2">Read verified resident feedback on Wi-Fi reliability, house rules, and neighborhood quietness before moving in.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
