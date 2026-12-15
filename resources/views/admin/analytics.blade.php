@extends('layouts.admin')

@section('title', 'Mindoro Analytics — QuickStay Admin')
@section('page-title', 'Platform Analytics')

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="qs-card qs-card-hover p-5"><div class="text-xs font-bold uppercase text-taupe-500">Total Accounts</div><div class="font-mono text-2xl font-extrabold text-charcoal-900 mt-1" data-count-to="{{ $metrics['users'] }}" data-format="comma">{{ $metrics['users'] }}</div><div class="text-xs text-taupe-500">{{ $metrics['tenants'] }} Tenants &bull; {{ $metrics['owners'] }} Owners</div></div>
        <div class="qs-card qs-card-hover p-5"><div class="text-xs font-bold uppercase text-taupe-500">Published Houses</div><div class="font-mono text-2xl font-extrabold text-charcoal-900 mt-1" data-count-to="{{ $metrics['publishedHouses'] }}" data-format="comma">{{ $metrics['publishedHouses'] }}</div></div>
        <div class="qs-card qs-card-hover p-5"><div class="text-xs font-bold uppercase text-taupe-500">Bedspaces Tracked</div><div class="font-mono text-2xl font-extrabold text-charcoal-900 mt-1" data-count-to="{{ $metrics['totalBedspaces'] }}" data-format="comma">{{ $metrics['totalBedspaces'] }}</div><div class="text-xs text-taupe-500">{{ $metrics['occupiedBedspaces'] }} Occupied &bull; {{ $metrics['reservedBedspaces'] }} Reserved</div></div>
        <div class="qs-card qs-card-hover p-5"><div class="text-xs font-bold uppercase text-taupe-500">Active Contracts</div><div class="font-mono text-2xl font-extrabold text-success-700 mt-1" data-count-to="{{ $metrics['activeContracts'] }}" data-format="comma">{{ $metrics['activeContracts'] }}</div></div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <section class="qs-card p-6 space-y-4">
            <h2 class="font-display text-lg font-bold text-charcoal-900">Coverage by Mindoro Province</h2>
            <div class="space-y-3">
                @foreach($byProvince as $row)
                    <div class="p-4 rounded-2xl bg-ivory-100 border border-beige-200 flex items-center justify-between">
                        <div>
                            <div class="font-bold text-sm text-charcoal-900">{{ $row->province }}</div>
                            <div class="text-xs text-taupe-500">{{ $row->total }} boarding house(s)</div>
                        </div>
                        <span class="font-mono font-bold text-sm text-gold-700">{{ (int) $row->available_slots }} open beds</span>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="qs-card p-6 space-y-4">
            <h2 class="font-display text-lg font-bold text-charcoal-900">Distribution by Municipality</h2>
            <div class="space-y-2.5 max-h-80 overflow-y-auto pr-1">
                @foreach($byMunicipality as $m)
                    <div class="p-3 rounded-xl bg-ivory-100 border border-beige-200 flex items-center justify-between text-xs">
                        <div>
                            <span class="font-bold text-charcoal-900">{{ $m->city }}</span>
                            <span class="text-taupe-500">({{ $m->province ?: 'Oriental Mindoro' }})</span>
                        </div>
                        <span class="font-mono font-semibold text-charcoal-800">{{ $m->houses }} houses &bull; {{ (int) $m->open_beds }} open</span>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
</div>
@endsection
