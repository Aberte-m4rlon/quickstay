@extends('layouts.admin')

@section('title', 'Rental Monitoring — QuickStay Admin')
@section('page-title', 'Rental Monitoring')

@section('content')
<div class="space-y-6">
    <section class="qs-card p-5 sm:p-6 space-y-3">
        <h2 class="font-display text-lg font-bold text-charcoal-900">Active &amp; Historical Contracts ({{ $contracts->count() }})</h2>
        <div class="space-y-2.5">
            @forelse($contracts as $ctr)
                <div class="p-4 rounded-2xl bg-ivory-100 border border-beige-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                    <div>
                        <span class="font-mono font-bold text-gold-700">{{ $ctr->contract_number }}</span>
                        <span class="font-bold text-charcoal-900 ml-1">{{ $ctr->tenant?->name }}</span>
                        &rarr; {{ $ctr->property?->title }} ({{ $ctr->room?->room_number }} {{ $ctr->bedspace ? '• ' . $ctr->bedspace->bed_code : '' }})
                        <div class="text-taupe-500 mt-0.5">Owner: {{ $ctr->owner?->name }} &bull; ₱{{ number_format($ctr->monthly_rent, 0) }}/mo &bull; {{ $ctr->start_date->format('M j, Y') }} to {{ $ctr->end_date->format('M j, Y') }}</div>
                    </div>
                    <x-status-badge :type="$ctr->status" />
                </div>
            @empty
                <p class="text-sm text-taupe-500">No contracts yet.</p>
            @endforelse
        </div>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <section class="qs-card p-5 space-y-3">
            <h3 class="font-bold text-base text-charcoal-900">Recent Applications</h3>
            @forelse($applications as $app)
                <div class="p-3.5 rounded-xl bg-ivory-100 border border-beige-200 flex items-center justify-between gap-2 text-xs">
                    <div class="min-w-0">
                        <div class="font-bold text-charcoal-900 truncate">{{ $app->application_number }} &bull; {{ $app->tenant?->name }}</div>
                        <div class="text-taupe-500 truncate">{{ $app->property?->title }} ({{ $app->room?->room_number }})</div>
                    </div>
                    <x-status-badge :type="$app->status === 'approved' ? 'confirmed' : $app->status" />
                </div>
            @empty
                <p class="text-sm text-taupe-500">No applications logged.</p>
            @endforelse
        </section>

        <section class="qs-card p-5 space-y-3">
            <h3 class="font-bold text-base text-charcoal-900">Recent Reservations</h3>
            @forelse($reservations as $res)
                <div class="p-3.5 rounded-xl bg-ivory-100 border border-beige-200 flex items-center justify-between gap-2 text-xs">
                    <div class="min-w-0">
                        <div class="font-bold text-charcoal-900 truncate">{{ $res->reservation_code }} &bull; {{ $res->tenant?->name }}</div>
                        <div class="text-taupe-500 truncate">{{ $res->property?->title }} ({{ $res->bedspace?->bed_code }})</div>
                    </div>
                    <x-status-badge :type="$res->status" />
                </div>
            @empty
                <p class="text-sm text-taupe-500">No reservations logged.</p>
            @endforelse
        </section>
    </div>
</div>
@endsection
