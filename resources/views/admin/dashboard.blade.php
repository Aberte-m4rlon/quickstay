@extends('layouts.admin')

@section('title', 'Admin Overview — QuickStay')
@section('page-title', 'Platform Operations & Moderation')

@section('content')
    <div class="space-y-8">
        {{-- Summary KPI Grid --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div data-reveal data-reveal-delay="0" class="qs-card qs-card-hover p-5 border-t-4 border-emerald-600">
                <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Verified Properties</div>
                <div class="text-3xl font-extrabold font-mono text-forest-900 mt-1" data-count-to="{{ $verified ?? 0 }}">{{ $verified ?? 0 }}</div>
                <div class="text-xs text-emerald-700 font-medium mt-1">Live on marketplace</div>
            </div>

            <div data-reveal data-reveal-delay="60" class="qs-card qs-card-hover p-5 border-t-4 border-amber-500">
                <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Pending Approval</div>
                <div class="text-3xl font-extrabold font-mono text-amber-800 mt-1" data-count-to="{{ $pending ?? 0 }}">{{ $pending ?? 0 }}</div>
                <div class="text-xs text-amber-700 font-medium mt-1">Awaiting review</div>
            </div>

            <div data-reveal data-reveal-delay="120" class="qs-card qs-card-hover p-5 border-t-4 border-forest-700">
                <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Registered Owners</div>
                <div class="text-3xl font-extrabold font-mono text-forest-900 mt-1" data-count-to="{{ $owners ?? 0 }}">{{ $owners ?? 0 }}</div>
                <div class="text-xs text-slate-500 font-medium mt-1">{{ $pendingOwners ?? 0 }} pending ID check</div>
            </div>

            <div data-reveal data-reveal-delay="180" class="qs-card qs-card-hover p-5 border-t-4 border-sky-600">
                <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Renters & Rating</div>
                <div class="text-3xl font-extrabold font-mono text-forest-900 mt-1" data-count-to="{{ $renters ?? 0 }}">{{ $renters ?? 0 }}</div>
                <div class="text-xs text-amber-700 font-medium mt-1">{{ number_format($averageRating ?? 0, 1) }}★ avg ({{ $totalFeedbacks ?? 0 }} reviews)</div>
            </div>
        </div>

        {{-- Filter & Search Bar --}}
        <section data-reveal class="qs-card p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.dashboard') }}" class="shrink-0 whitespace-nowrap px-3.5 py-2 rounded-xl text-xs font-semibold border transition active:scale-95 {{ !request('verification') ? 'bg-forest-800 text-white border-forest-800' : 'bg-white text-forest-900 border-slate-200 hover:bg-forest-50' }}">
                    All Properties
                </a>
                <a href="{{ route('admin.dashboard', ['verification' => 'pending']) }}" class="shrink-0 whitespace-nowrap px-3.5 py-2 rounded-xl text-xs font-semibold border transition active:scale-95 {{ request('verification') === 'pending' ? 'bg-amber-600 text-white border-amber-600' : 'bg-white text-amber-900 border-amber-200 hover:bg-amber-50' }}">
                    Pending Review ({{ $pending ?? 0 }})
                </a>
                <a href="{{ route('admin.dashboard', ['verification' => 'verified']) }}" class="shrink-0 whitespace-nowrap px-3.5 py-2 rounded-xl text-xs font-semibold border transition active:scale-95 {{ request('verification') === 'verified' ? 'bg-forest-800 text-white border-forest-800' : 'bg-white text-forest-900 border-slate-200 hover:bg-forest-50' }}">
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
                        class="flex-1 min-h-[40px] px-3.5 py-1.5 rounded-xl border border-slate-300 bg-white text-sm text-forest-900">
                    <button type="submit" class="qs-shine shrink-0 whitespace-nowrap min-h-[40px] px-4 py-1.5 rounded-xl bg-forest-700 hover:bg-forest-800 text-white text-xs font-semibold active:scale-95 transition">Search</button>
                </form>
            </search>
        </section>

        {{-- Properties Moderation Table --}}
        <section class="space-y-3">
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-bold text-forest-900">All Properties ({{ $properties->count() }})</h1>
                <span class="text-xs text-slate-500">Total Inquiries: {{ $totalInquiries ?? 0 }}</span>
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
                                $feedbacks = $property->feedbacks ?? collect();
                                $avgRating = round((float) ($feedbacks->avg('rating') ?? 0), 1);
                                $totalFb = $feedbacks->count();
                            @endphp
                            <tr>
                                <th scope="row" class="font-normal text-left">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $property->display_image }}" alt="{{ $property->title }}" class="w-12 h-9 rounded-lg object-cover border border-slate-200 shrink-0">
                                        <div class="min-w-0 max-w-[14rem]">
                                            <div class="font-bold text-forest-900 leading-snug truncate">{{ $property->title }}</div>
                                            <div class="text-xs text-slate-500 truncate">{{ $property->address }}</div>
                                        </div>
                                    </div>
                                </th>
                                <td data-label="Owner">
                                    <div class="font-medium text-forest-900 whitespace-nowrap">{{ $property->owner->name ?? 'Unknown' }}</div>
                                    <div class="text-xs text-slate-500 whitespace-nowrap">{{ $property->owner?->is_verified ? 'ID Verified' : 'ID Pending' }}</div>
                                </td>
                                <td data-label="Status" class="whitespace-nowrap">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <x-status-badge :type="$property->status" />
                                        <x-status-badge :type="$property->is_verified ? 'verified' : 'pending'" />
                                    </div>
                                </td>
                                <td data-label="Rate &amp; Rating" class="whitespace-nowrap">
                                    <div class="font-mono font-bold text-forest-900">₱{{ number_format($property->price, 0) }}/mo</div>
                                    <div class="text-xs mt-0.5">
                                        @if($totalFb > 0)
                                            <span class="font-semibold text-amber-700">★ {{ number_format($avgRating, 1) }}</span>
                                            <span class="text-slate-500">({{ $totalFb }})</span>
                                        @else
                                            <span class="text-slate-400">No ratings</span>
                                        @endif
                                    </div>
                                </td>
                                <td data-label="Moderation" class="text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        @if(!$property->is_verified)
                                            <form action="{{ route('admin.properties.approve', $property->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-forest-700 hover:bg-forest-800 text-white text-xs font-semibold shadow-sm">
                                                    Approve
                                                </button>
                                            </form>
                                        @else
                                            <form action="{{ route('admin.properties.reject', $property->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="px-3 py-1.5 rounded-lg border border-amber-200 bg-amber-50 hover:bg-amber-100 text-amber-900 text-xs font-semibold">
                                                    Unverify
                                                </button>
                                            </form>
                                        @endif

                                        <button
                                            type="button"
                                            data-open-dialog="confirmActionModal"
                                            data-form-action="{{ route('admin.properties.destroy', $property->id) }}"
                                            data-dialog-title="Remove {{ $property->title }}?"
                                            data-dialog-subtitle="This permanently deletes the listing from Supabase."
                                            class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 border border-rose-200 text-rose-800 text-xs font-semibold"
                                        >
                                            Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-10 text-slate-500">No properties match your filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
