@extends('layouts.owner')

@section('title', 'Owner Dashboard — QuickStay')
@section('page-title', 'Property Portfolio')

@section('topbar-actions')
    <a href="{{ route('owner.properties.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-forest-700 hover:bg-forest-800 text-white text-sm font-semibold shadow-sm transition min-h-[40px]">
        <span>+ Add Property</span>
    </a>
@endsection

@section('content')
    <div class="space-y-8">
        {{-- Host Verification Status Banner --}}
        @if(!auth()->user()->is_verified)
            <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-950 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="text-sm">
                    <span class="font-bold">Host Verification Pending:</span>
                    Your submitted ID is currently in the admin verification queue. You can still draft listings while waiting.
                </div>
                <x-status-badge type="pending" />
            </div>
        @endif

        {{-- KPI Cards --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div data-reveal data-reveal-delay="0" class="qs-card qs-card-hover p-5 border-t-4 border-emerald-600">
                <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Available</div>
                <div class="text-3xl font-extrabold font-mono text-forest-900 mt-1" data-count-to="{{ $available ?? 0 }}">{{ $available ?? 0 }}</div>
                <div class="text-xs text-emerald-700 font-medium mt-1">Ready for move-in</div>
            </div>

            <div data-reveal data-reveal-delay="60" class="qs-card qs-card-hover p-5 border-t-4 border-amber-500">
                <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Partial Slots</div>
                <div class="text-3xl font-extrabold font-mono text-forest-900 mt-1" data-count-to="{{ $partial ?? 0 }}">{{ $partial ?? 0 }}</div>
                <div class="text-xs text-amber-700 font-medium mt-1">Shared / room openings</div>
            </div>

            <div data-reveal data-reveal-delay="120" class="qs-card qs-card-hover p-5 border-t-4 border-rose-500">
                <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Full</div>
                <div class="text-3xl font-extrabold font-mono text-forest-900 mt-1" data-count-to="{{ $full ?? 0 }}">{{ $full ?? 0 }}</div>
                <div class="text-xs text-slate-500 font-medium mt-1">Waitlist / occupied</div>
            </div>

            <div data-reveal data-reveal-delay="180" class="qs-card qs-card-hover p-5 border-t-4 border-forest-700">
                <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Unread / Inquiries</div>
                <div class="text-3xl font-extrabold font-mono text-forest-900 mt-1" data-count-to="{{ ($unreadMessages ?? 0) + ($newInquiriesCount ?? 0) }}">{{ ($unreadMessages ?? 0) + ($newInquiriesCount ?? 0) }}</div>
                <div class="text-xs text-forest-700 font-medium mt-1">{{ $unreadMessages ?? 0 }} unread chats • {{ $newInquiriesCount ?? 0 }} new inquiries</div>
            </div>
        </div>

        {{-- My Properties Table + Instant Filter Tabs --}}
        <section data-reveal class="space-y-3">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h1 class="text-xl font-bold text-forest-900">My Listed Properties (<span data-filter-count="owner-props">{{ $properties->count() }}</span>)</h1>
                    <p class="text-sm text-slate-600">Manage monthly pricing, availability slots, and listing details.</p>
                </div>
                <span class="text-xs font-semibold text-forest-700 bg-forest-50 border border-forest-200 px-3 py-1 rounded-full self-start sm:self-auto">
                    {{ $verifiedCount ?? 0 }} Verified on Marketplace
                </span>
            </div>

            @if($properties->isNotEmpty())
                <div data-filter-group="owner-props" class="flex flex-wrap items-center gap-2" role="group" aria-label="Filter listed properties">
                    <button type="button" data-filter-value="all" aria-pressed="true" class="shrink-0 whitespace-nowrap px-3.5 py-1.5 rounded-full text-xs font-semibold border bg-forest-800 text-white border-forest-800 transition active:scale-95">All ({{ $properties->count() }})</button>
                    <button type="button" data-filter-value="available" aria-pressed="false" class="shrink-0 whitespace-nowrap px-3.5 py-1.5 rounded-full text-xs font-semibold border bg-white text-forest-800 border-slate-200 hover:bg-forest-50 transition active:scale-95">Available ({{ $available ?? 0 }})</button>
                    <button type="button" data-filter-value="partial" aria-pressed="false" class="shrink-0 whitespace-nowrap px-3.5 py-1.5 rounded-full text-xs font-semibold border bg-white text-forest-800 border-slate-200 hover:bg-forest-50 transition active:scale-95">Partial ({{ $partial ?? 0 }})</button>
                    <button type="button" data-filter-value="full" aria-pressed="false" class="shrink-0 whitespace-nowrap px-3.5 py-1.5 rounded-full text-xs font-semibold border bg-white text-forest-800 border-slate-200 hover:bg-forest-50 transition active:scale-95">Full ({{ $full ?? 0 }})</button>
                    <button type="button" data-filter-value="pending" aria-pressed="false" class="shrink-0 whitespace-nowrap px-3.5 py-1.5 rounded-full text-xs font-semibold border bg-white text-forest-800 border-slate-200 hover:bg-forest-50 transition active:scale-95">Pending Verification</button>
                </div>
            @endif

            <div tabindex="0" role="region" aria-label="My properties table" class="qs-table-wrap shadow-soft">
                <table class="qs-table qs-table-responsive text-sm">
                    <thead>
                        <tr>
                            <th scope="col">Property</th>
                            <th scope="col">Type & Rate</th>
                            <th scope="col">Availability</th>
                            <th scope="col">Verification</th>
                            <th scope="col">Rating</th>
                            <th scope="col" class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($properties as $p)
                            @php
                                $avg = round((float) ($p->feedbacks->avg('rating') ?? 0), 1);
                                $fbCount = $p->feedbacks->count();
                                $filterTags = strtolower($p->status) . ' ' . ($p->is_verified ? 'verified' : 'pending');
                            @endphp
                            <tr data-filter-item="owner-props" data-filter-tags="{{ $filterTags }}">
                                <th scope="row" class="font-normal text-left">
                                    <div class="flex items-center gap-2.5">
                                        <img src="{{ $p->display_image }}" alt="{{ $p->title }}" class="w-12 h-9 rounded-lg object-cover border border-slate-200 shrink-0">
                                        <div class="min-w-0 max-w-[12.5rem]">
                                            <div class="font-bold text-forest-900 leading-snug truncate">{{ $p->title }}</div>
                                            <div class="text-xs text-slate-500 truncate">{{ $p->address }}</div>
                                        </div>
                                    </div>
                                </th>
                                <td data-label="Type & Rate" class="whitespace-nowrap">
                                    <div class="font-mono font-bold text-forest-900">₱{{ number_format($p->price, 0) }}/mo</div>
                                    <div class="text-xs text-slate-500">{{ $p->property_type ?? 'Apartment' }}</div>
                                </td>
                                <td data-label="Availability" class="whitespace-nowrap">
                                    <form action="{{ route('owner.properties.status', $p->id) }}" method="POST" class="inline-flex items-center gap-1">
                                        @csrf
                                        <label for="status-{{ $p->id }}" class="visually-hidden">Availability status for {{ $p->title }}</label>
                                        <select id="status-{{ $p->id }}" name="status" class="text-xs font-semibold rounded-lg border-slate-300 py-1 px-2 bg-white text-forest-900">
                                            <option value="available" @selected($p->status === 'available')>Available</option>
                                            <option value="partial" @selected($p->status === 'partial')>Partial</option>
                                            <option value="full" @selected($p->status === 'full')>Full</option>
                                        </select>
                                        <button type="submit" class="px-2 py-1 rounded-lg bg-forest-50 hover:bg-forest-100 border border-forest-200 text-xs font-semibold text-forest-800">
                                            Save
                                        </button>
                                    </form>
                                </td>
                                <td data-label="Verification" class="whitespace-nowrap">
                                    <x-status-badge :type="$p->is_verified ? 'verified' : 'pending'" />
                                </td>
                                <td data-label="Rating" class="whitespace-nowrap">
                                    @if($fbCount > 0)
                                        <span class="font-semibold text-amber-700">★ {{ number_format($avg, 1) }}</span>
                                        <span class="text-xs text-slate-500">({{ $fbCount }})</span>
                                    @else
                                        <span class="text-xs text-slate-400">No ratings</span>
                                    @endif
                                </td>
                                <td data-label="Actions" class="text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('stays.show', $p->id) }}" class="px-2.5 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                            Preview
                                        </a>
                                        <a href="{{ route('owner.properties.edit', $p->id) }}" class="px-2.5 py-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 border border-amber-200 text-xs font-semibold text-amber-900">
                                            Edit
                                        </a>
                                        <button
                                            type="button"
                                            data-open-dialog="confirmActionModal"
                                            data-form-action="{{ route('owner.properties.destroy', $p->id) }}"
                                            data-dialog-title="Delete {{ $p->title }}?"
                                            data-dialog-subtitle="This permanently removes the listing, its reviews, and its inquiries."
                                            class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 border border-rose-200 text-xs font-semibold text-rose-800"
                                        >
                                            Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-12 text-slate-500">
                                    You haven't listed a property yet. <a href="{{ route('owner.properties.create') }}" class="font-semibold text-forest-700 underline">Create your first listing</a>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Incoming Renter Inquiries --}}
        <section class="space-y-3">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-bold text-forest-900">Recent Booking Inquiries</h2>
                <a href="{{ route('owner.messages.index') }}" class="text-sm font-semibold text-forest-700 hover:underline">Open Messages →</a>
            </div>

            @if($inquiries->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($inquiries as $inq)
                        <div class="qs-card p-5 space-y-3">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <div class="font-bold text-sm text-forest-900">{{ $inq->user->name ?? 'Renter' }}</div>
                                    <div class="text-xs text-forest-700 font-medium">{{ $inq->property->title ?? 'Property' }} • {{ $inq->created_at?->diffForHumans() }}</div>
                                </div>
                                <x-status-badge :type="$inq->status" />
                            </div>
                            <p class="text-sm text-slate-700 bg-ivory-100 rounded-xl p-3 border border-ivory-200">{{ $inq->message }}</p>
                            <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                                <form action="{{ route('owner.inquiries.status', $inq->id) }}" method="POST" class="inline-flex items-center gap-2">
                                    @csrf
                                    <label for="inq-status-{{ $inq->id }}" class="visually-hidden">Inquiry status</label>
                                    <select id="inq-status-{{ $inq->id }}" name="status" class="text-xs rounded-lg border-slate-300 py-1 px-2">
                                        <option value="new" @selected($inq->status === 'new')>New</option>
                                        <option value="read" @selected($inq->status === 'read')>Viewed</option>
                                        <option value="responded" @selected($inq->status === 'responded')>Responded</option>
                                    </select>
                                    <button type="submit" class="px-2.5 py-1 rounded-lg bg-forest-50 border border-forest-200 text-xs font-semibold text-forest-800 hover:bg-forest-100">Update</button>
                                </form>
                                <a href="{{ route('owner.messages.index', ['user' => $inq->user_id]) }}" class="text-xs font-semibold text-forest-700 hover:underline">
                                    Reply in Chat →
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="qs-card p-6 text-sm text-slate-500">No inquiries received yet.</div>
            @endif
        </section>
    </div>
@endsection
