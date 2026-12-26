@extends('layouts.admin')

@section('title', 'Admin Overview — QuickStay')
@section('page-title', 'Platform Operations & Moderation')

@section('content')
    <div class="space-y-8">
        {{-- Summary KPI Grid --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div data-reveal data-reveal-delay="0" class="qs-card qs-card-hover p-5 flex items-start justify-between gap-3">
                <div>
                    <div class="text-xs font-bold uppercase tracking-wider text-taupe-500">Verified Properties</div>
                    <div class="text-3xl font-extrabold font-mono text-charcoal-900 mt-1" data-count-to="{{ $verified ?? 0 }}">{{ $verified ?? 0 }}</div>
                    <div class="text-xs text-success-700 font-semibold mt-1">Live on marketplace</div>
                </div>
                <span class="w-9 h-9 rounded-xl bg-success-50 border border-success-200 text-success-700 flex items-center justify-center shrink-0">
                    <x-icon name="shield-check" class="w-4 h-4" />
                </span>
            </div>

            <div data-reveal data-reveal-delay="60" class="qs-card qs-card-hover p-5 flex items-start justify-between gap-3">
                <div>
                    <div class="text-xs font-bold uppercase tracking-wider text-taupe-500">Pending Approval</div>
                    <div class="text-3xl font-extrabold font-mono text-charcoal-900 mt-1" data-count-to="{{ $pending ?? 0 }}">{{ $pending ?? 0 }}</div>
                    <div class="text-xs text-gold-700 font-semibold mt-1">Awaiting review</div>
                </div>
                <span class="w-9 h-9 rounded-xl bg-gold-50 border border-gold-200 text-gold-700 flex items-center justify-center shrink-0">
                    <x-icon name="clock" class="w-4 h-4" />
                </span>
            </div>

            <div data-reveal data-reveal-delay="120" class="qs-card qs-card-hover p-5 flex items-start justify-between gap-3">
                <div>
                    <div class="text-xs font-bold uppercase tracking-wider text-taupe-500">Registered Owners</div>
                    <div class="text-3xl font-extrabold font-mono text-charcoal-900 mt-1" data-count-to="{{ $owners ?? 0 }}">{{ $owners ?? 0 }}</div>
                    <div class="text-xs text-taupe-500 font-medium mt-1">{{ $pendingOwners ?? 0 }} pending ID check</div>
                </div>
                <span class="w-9 h-9 rounded-xl bg-cream-100 border border-beige-200 text-charcoal-900 flex items-center justify-center shrink-0">
                    <x-icon name="users" class="w-4 h-4 text-gold-600" />
                </span>
            </div>

            <div data-reveal data-reveal-delay="180" class="qs-card qs-card-hover p-5 flex items-start justify-between gap-3">
                <div>
                    <div class="text-xs font-bold uppercase tracking-wider text-taupe-500">Renters &amp; Rating</div>
                    <div class="text-3xl font-extrabold font-mono text-charcoal-900 mt-1" data-count-to="{{ $renters ?? 0 }}">{{ $renters ?? 0 }}</div>
                    <div class="text-xs text-gold-700 font-semibold mt-1 inline-flex items-center gap-1">
                        <x-icon name="star" class="w-3.5 h-3.5 text-gold-500 fill-gold-400" />
                        <span>{{ number_format($averageRating ?? 0, 1) }} avg ({{ $totalFeedbacks ?? 0 }} reviews)</span>
                    </div>
                </div>
                <span class="w-9 h-9 rounded-xl bg-gold-50 border border-gold-200 text-gold-600 flex items-center justify-center shrink-0">
                    <x-icon name="star" class="w-4 h-4 fill-gold-400" />
                </span>
            </div>
        </div>

        {{-- Governance & Operations Quick-Nav Strip --}}
        <section class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
            <a href="{{ route('admin.rentals.index') }}" class="qs-card qs-card-hover p-3.5 hover:border-gold-400 transition flex items-center gap-2.5">
                <x-icon name="clipboard-check" class="w-4 h-4 text-gold-600 shrink-0" />
                <span class="text-xs font-bold text-charcoal-900 truncate">Rentals</span>
            </a>
            <a href="{{ route('admin.payments.index') }}" class="qs-card qs-card-hover p-3.5 hover:border-gold-400 transition flex items-center gap-2.5">
                <x-icon name="receipt" class="w-4 h-4 text-gold-600 shrink-0" />
                <span class="text-xs font-bold text-charcoal-900 truncate">Payments</span>
            </a>
            <a href="{{ route('admin.complaints.index') }}" class="qs-card qs-card-hover p-3.5 hover:border-gold-400 transition flex items-center gap-2.5">
                <x-icon name="shield-alert" class="w-4 h-4 text-gold-600 shrink-0" />
                <span class="text-xs font-bold text-charcoal-900 truncate">Complaints</span>
            </a>
            <a href="{{ route('admin.analytics.index') }}" class="qs-card qs-card-hover p-3.5 hover:border-gold-400 transition flex items-center gap-2.5">
                <x-icon name="bar-chart-3" class="w-4 h-4 text-gold-600 shrink-0" />
                <span class="text-xs font-bold text-charcoal-900 truncate">Analytics</span>
            </a>
            @if(auth()->user()->isSuperAdmin())
                <a href="{{ route('admin.roles.index') }}" class="qs-card qs-card-hover p-3.5 hover:border-gold-400 transition flex items-center gap-2.5">
                    <x-icon name="lock" class="w-4 h-4 text-gold-600 shrink-0" />
                    <span class="text-xs font-bold text-charcoal-900 truncate">Roles &amp; Admins</span>
                </a>
                <a href="{{ route('admin.audit_logs') }}" class="qs-card qs-card-hover p-3.5 hover:border-gold-400 transition flex items-center gap-2.5">
                    <x-icon name="layers" class="w-4 h-4 text-gold-600 shrink-0" />
                    <span class="text-xs font-bold text-charcoal-900 truncate">Audit Logs</span>
                </a>
            @endif
        </section>

        {{-- Filter & Search Bar --}}
        <section data-reveal class="qs-card p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.dashboard') }}" class="shrink-0 whitespace-nowrap px-3.5 py-2 rounded-full text-xs font-semibold border transition active:scale-95 {{ !request('verification') ? 'bg-charcoal-900 text-ivory-100 border-charcoal-900' : 'bg-white text-charcoal-900 border-beige-200 hover:bg-cream-100' }}">
                    All Properties
                </a>
                <a href="{{ route('admin.dashboard', ['verification' => 'pending']) }}" class="shrink-0 whitespace-nowrap px-3.5 py-2 rounded-full text-xs font-semibold border transition active:scale-95 {{ request('verification') === 'pending' ? 'bg-gold-500 text-charcoal-900 border-gold-600' : 'bg-white text-charcoal-900 border-beige-200 hover:bg-gold-50' }}">
                    Pending Review ({{ $pending ?? 0 }})
                </a>
                <a href="{{ route('admin.dashboard', ['verification' => 'verified']) }}" class="shrink-0 whitespace-nowrap px-3.5 py-2 rounded-full text-xs font-semibold border transition active:scale-95 {{ request('verification') === 'verified' ? 'bg-charcoal-900 text-ivory-100 border-charcoal-900' : 'bg-white text-charcoal-900 border-beige-200 hover:bg-cream-100' }}">
                    Verified ({{ $verified ?? 0 }})
                </a>
            </div>

            <search>
                <form method="GET" action="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                    @if(request('verification'))
                        <input type="hidden" name="verification" value="{{ request('verification') }}">
                    @endif
                    <label for="admin-prop-search" class="visually-hidden">Search properties</label>
                    <input id="admin-prop-search" type="search" name="search" value="{{ request('search') }}" placeholder="Search title, city, address..."
                        class="min-w-0 flex-1 min-h-[40px] px-3.5 py-1.5 rounded-full border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                    <button type="submit" class="qs-shine qs-btn-gold shrink-0 whitespace-nowrap min-h-[40px] px-4 py-1.5 rounded-full text-xs">Search</button>
                </form>
            </search>
        </section>

        {{-- Properties Moderation Table --}}
        <section class="space-y-3">
            <div class="flex items-center justify-between">
                <h1 class="font-display text-xl font-extrabold text-charcoal-900">All Properties ({{ $properties->count() }})</h1>
                <span class="text-xs font-medium text-taupe-500">Total Inquiries: {{ $totalInquiries ?? 0 }}</span>
            </div>

            <div tabindex="0" role="region" aria-label="All properties moderation table" class="qs-table-wrap shadow-soft">
                <table class="qs-table qs-table-responsive text-sm">
                    <thead>
                        <tr>
                            <th scope="col">Listing</th>
                            <th scope="col">Owner</th>
                            <th scope="col">Status</th>
                            <th scope="col">Rate &amp; Rating</th>
                            <th scope="col" class="text-right">Moderation</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($properties as $property)
                            @php
                                $attrs = $property->getAttributes();
                                $feedbacks = $property->relationLoaded('feedbacks') ? $property->feedbacks : collect();
                                $avgRating = array_key_exists('feedbacks_avg_rating', $attrs)
                                    ? round((float) ($attrs['feedbacks_avg_rating'] ?? 0), 1)
                                    : round((float) ($feedbacks->avg('rating') ?? 0), 1);
                                $totalFb = array_key_exists('feedbacks_count', $attrs)
                                    ? (int) ($attrs['feedbacks_count'] ?? 0)
                                    : $feedbacks->count();
                            @endphp
                            <tr>
                                <th scope="row" class="font-normal text-left">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $property->display_image }}" alt="{{ $property->title }}" loading="lazy" decoding="async" class="w-12 h-9 rounded-lg object-cover border border-beige-200 shrink-0">
                                        <div class="min-w-0 max-w-[14rem]">
                                            <div class="font-bold text-charcoal-900 leading-snug truncate">{{ $property->title }}</div>
                                            <div class="text-xs text-taupe-500 truncate">{{ $property->address }}</div>
                                        </div>
                                    </div>
                                </th>
                                <td data-label="Owner">
                                    <div class="text-right min-w-0">
                                        <div class="font-semibold text-charcoal-900">{{ $property->owner->name ?? 'Unknown' }}</div>
                                        <div class="text-xs text-taupe-500">{{ $property->owner?->is_verified ? 'ID Verified' : 'ID Pending' }}</div>
                                    </div>
                                </td>
                                <td data-label="Status">
                                    <div class="flex flex-wrap items-center justify-end gap-1.5">
                                        <x-status-badge :type="$property->status" />
                                        <x-status-badge :type="$property->is_verified ? 'verified' : 'pending'" />
                                    </div>
                                </td>
                                <td data-label="Rate & Rating">
                                    <div class="text-right min-w-0">
                                        <div class="font-mono font-bold text-charcoal-900">₱{{ number_format($property->price, 0) }}/mo</div>
                                        <div class="text-xs mt-0.5">
                                            @if($totalFb > 0)
                                                <span class="inline-flex items-center gap-1 font-semibold text-charcoal-900">
                                                    <x-icon name="star" class="w-3.5 h-3.5 text-gold-500 fill-gold-400" />
                                                    <span>{{ number_format($avgRating, 1) }}</span>
                                                </span>
                                                <span class="text-taupe-500">({{ $totalFb }})</span>
                                            @else
                                                <span class="text-taupe-400">No ratings</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td data-label="Moderation" class="text-right">
                                    <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                        <a href="{{ route('stays.show', $property->id) }}" class="px-3 py-1.5 rounded-full border border-beige-200 bg-white hover:bg-cream-100 text-charcoal-900 text-xs font-semibold">
                                            Inspect
                                        </a>

                                        @if(!$property->is_verified)
                                            <form action="{{ route('admin.properties.approve', $property->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="qs-btn-gold px-3 py-1.5 rounded-full text-xs shadow-sm">
                                                    Approve
                                                </button>
                                            </form>
                                        @else
                                            <form action="{{ route('admin.properties.feature', $property->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="px-3 py-1.5 rounded-full border text-xs font-semibold transition {{ $property->is_featured ? 'bg-gold-100 border-gold-400 text-charcoal-900' : 'bg-white border-beige-200 text-taupe-600 hover:bg-cream-100' }}">
                                                    {{ $property->is_featured ? 'Featured' : 'Feature' }}
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.properties.reject', $property->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="px-3 py-1.5 rounded-full border border-beige-200 bg-cream-100 hover:bg-cream-200 text-charcoal-900 text-xs font-semibold">
                                                    Unverify
                                                </button>
                                            </form>
                                        @endif

                                        <button
                                            type="button"
                                            data-open-dialog="confirmActionModal"
                                            data-form-action="{{ route('admin.properties.destroy', $property->id) }}"
                                            data-dialog-title="Remove {{ $property->title }}?"
                                            data-dialog-subtitle="This permanently deletes the listing from the database."
                                            class="px-3 py-1.5 rounded-full bg-danger-50 hover:bg-danger-100 border border-danger-200 text-danger-700 text-xs font-semibold"
                                        >
                                            Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-10 text-taupe-500">No properties match your filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
