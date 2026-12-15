@extends('layouts.owner')

@section('title', 'Financial & Occupancy Reports — QuickStay')
@section('page-title', 'Reports & Analytics')

@section('content')
<div class="space-y-6">
    @php
        $occRate = $totalBeds > 0 ? round(($occupiedBeds / $totalBeds) * 100, 1) : 0;
        $netCashflow = $totalCollected - $totalExpenses;
    @endphp

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="qs-card qs-card-hover p-5">
            <div class="text-xs font-bold uppercase text-taupe-500">Occupancy Rate</div>
            <div class="font-display text-2xl font-extrabold font-mono text-charcoal-900 mt-1" data-count-to="{{ $occRate }}" data-decimals="1" data-suffix="%">{{ $occRate }}%</div>
            <div class="text-xs text-taupe-500">{{ $occupiedBeds }} / {{ $totalBeds }} bedspaces occupied</div>
        </div>
        <div class="qs-card qs-card-hover p-5">
            <div class="text-xs font-bold uppercase text-taupe-500">Verified Income</div>
            <div class="font-display text-2xl font-extrabold font-mono text-success-700 mt-1" data-count-to="{{ (float) $totalCollected }}" data-prefix="₱" data-decimals="2" data-format="comma">₱{{ number_format($totalCollected, 2) }}</div>
        </div>
        <div class="qs-card qs-card-hover p-5">
            <div class="text-xs font-bold uppercase text-taupe-500">Logged Expenses</div>
            <div class="font-display text-2xl font-extrabold font-mono text-danger-700 mt-1" data-count-to="{{ (float) $totalExpenses }}" data-prefix="₱" data-decimals="2" data-format="comma">₱{{ number_format($totalExpenses, 2) }}</div>
        </div>
        <div class="qs-card qs-card-hover p-5">
            <div class="text-xs font-bold uppercase text-taupe-500">Net Position</div>
            <div class="font-display text-2xl font-extrabold font-mono {{ $netCashflow >= 0 ? 'text-success-700' : 'text-danger-700' }} mt-1" data-count-to="{{ (float) $netCashflow }}" data-prefix="₱" data-decimals="2" data-format="comma">₱{{ number_format($netCashflow, 2) }}</div>
            <div class="text-xs text-taupe-500">Outstanding rent: ₱{{ number_format($outstandingRent, 2) }}</div>
        </div>
    </div>

    <section class="qs-card p-5 sm:p-6 space-y-4">
        <h2 class="font-display text-lg font-bold text-charcoal-900">Property Bedspace Utilization</h2>
        <div class="space-y-3">
            @foreach($properties as $prop)
                @php
                    $bTotal = $prop->bedspaces->count();
                    $bOcc = $prop->bedspaces->where('status', 'occupied')->count();
                    $bRes = $prop->bedspaces->where('status', 'reserved')->count();
                    $bAvail = $prop->bedspaces->where('status', 'available')->count();
                    $pct = $bTotal > 0 ? round(($bOcc / $bTotal) * 100) : 0;
                @endphp
                <div class="p-4 rounded-2xl bg-ivory-100 border border-beige-200 space-y-2">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="font-bold text-sm text-charcoal-900">{{ $prop->title }} ({{ $prop->city }})</span>
                        <span class="text-xs font-mono font-bold text-charcoal-800">{{ $pct }}% Occupied</span>
                    </div>
                    <div class="w-full h-2.5 rounded-full bg-beige-200 overflow-hidden">
                        <div class="qs-bar-fill h-full bg-gold-500 rounded-full" style="width: {{ $pct }}%"></div>
                    </div>
                    <div class="text-xs text-taupe-600 flex flex-wrap gap-4">
                        <span>Rooms: {{ $prop->rooms->count() }}</span>
                        <span>Occupied: {{ $bOcc }}</span>
                        <span>Reserved: {{ $bRes }}</span>
                        <span>Available: {{ $bAvail }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</div>
@endsection
