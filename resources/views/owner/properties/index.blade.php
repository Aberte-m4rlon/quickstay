@extends('layouts.owner')

@section('title', 'My Boarding Houses — QuickStay')
@section('page-title', 'My Boarding Houses')

@section('topbar-actions')
    <a href="{{ route('owner.properties.create') }}" class="qs-shine qs-btn-gold inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs sm:text-sm shadow-sm min-h-[40px]">
        <x-icon name="plus" class="w-4 h-4" />
        <span>Add Boarding House</span>
    </a>
@endsection

@section('content')
<div class="space-y-6">
    @if($properties->isEmpty())
        <div class="qs-card p-10 text-center space-y-3">
            <x-icon name="building-2" class="w-10 h-10 text-gold-600 mx-auto" />
            <h2 class="font-display text-lg font-extrabold text-charcoal-900">No Boarding Houses Listed Yet</h2>
            <p class="text-sm text-taupe-500 max-w-md mx-auto">Add your Oriental or Occidental Mindoro boarding house to configure rooms, bedspaces, contracts, and automated rent billing.</p>
            <a href="{{ route('owner.properties.create') }}" class="qs-btn-gold inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-xs font-bold">
                <x-icon name="plus" class="w-4 h-4" />
                <span>Add Your First Boarding House</span>
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
            @foreach($properties as $house)
                @php
                    $totalBeds = $house->bedspaces->count();
                    $occBeds = $house->bedspaces->where('status', 'occupied')->count();
                    $availBeds = $house->bedspaces->where('status', 'available')->whereNull('active_tenant_id')->count();
                @endphp
                <article class="qs-card overflow-hidden flex flex-col justify-between">
                    <div>
                        <div class="relative h-44 bg-cream-100">
                            <img src="{{ $house->display_image }}" alt="{{ $house->title }}" class="w-full h-full object-cover">
                            <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
                                <x-status-badge :type="$house->is_verified ? 'verified' : 'pending'" />
                                <x-status-badge :type="$house->status" />
                            </div>
                        </div>
                        <div class="p-5 space-y-3">
                            <div>
                                <div class="text-[11px] font-bold uppercase tracking-wider text-gold-700">{{ $house->city }}, {{ $house->province ?: 'Oriental Mindoro' }}</div>
                                <h2 class="font-display text-lg font-extrabold text-charcoal-900 mt-0.5 leading-snug">{{ $house->title }}</h2>
                                <p class="text-xs text-taupe-500 mt-0.5 line-clamp-2">{{ $house->address }}</p>
                            </div>
                            <div class="grid grid-cols-3 gap-2 pt-2 border-t border-beige-100 text-center text-xs">
                                <div class="p-2 rounded-xl bg-ivory-100">
                                    <div class="text-taupe-500">Rooms</div>
                                    <div class="font-mono font-bold text-charcoal-900">{{ $house->rooms->count() }}</div>
                                </div>
                                <div class="p-2 rounded-xl bg-ivory-100">
                                    <div class="text-taupe-500">Occupied</div>
                                    <div class="font-mono font-bold text-charcoal-900">{{ $occBeds }}/{{ $totalBeds }}</div>
                                </div>
                                <div class="p-2 rounded-xl bg-ivory-100">
                                    <div class="text-taupe-500">From</div>
                                    <div class="font-mono font-bold text-gold-700">₱{{ number_format((float) $house->price, 0) }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="px-5 py-3.5 bg-cream-50 border-t border-beige-100 flex flex-wrap items-center justify-between gap-2 text-xs">
                        <a href="{{ route('owner.rooms.index', ['property_id' => $house->id]) }}" class="font-semibold text-charcoal-900 hover:text-gold-700 inline-flex items-center gap-1">
                            <x-icon name="bed-double" class="w-3.5 h-3.5 text-gold-600" />
                            <span>{{ $availBeds }} Open Beds</span>
                        </a>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('stays.show', $house->id) }}" class="px-3 py-1.5 rounded-full border border-beige-200 bg-white font-semibold text-charcoal-800 hover:bg-cream-100">View</a>
                            <a href="{{ route('owner.properties.edit', $house->id) }}" class="qs-btn-gold px-3.5 py-1.5 rounded-full font-bold">Manage</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>
@endsection
