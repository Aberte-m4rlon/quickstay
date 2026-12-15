@extends('layouts.owner')

@section('title', 'Rooms & Bedspace Management — QuickStay')
@section('page-title', 'Rooms & Bedspaces')

@section('content')
<div class="space-y-6">
    @if($properties->isEmpty())
        <div class="qs-card p-10 text-center space-y-3">
            <x-icon name="building-2" class="w-8 h-8 text-gold-600 mx-auto" />
            <h2 class="text-lg font-bold text-charcoal-900">Add a boarding house first</h2>
            <p class="text-sm text-taupe-500">Create your first Mindoro boarding house listing to manage individual rooms and bedspaces.</p>
            <a href="{{ route('owner.properties.create') }}" class="qs-btn-gold inline-flex px-5 py-2.5 rounded-full text-sm">Add Boarding House</a>
        </div>
    @else
        {{-- Boarding House Selector Tabs --}}
        <div class="flex flex-wrap items-center gap-2">
            @foreach($properties as $prop)
                <a href="{{ route('owner.rooms.index', ['property_id' => $prop->id]) }}"
                   class="px-4 py-2 rounded-full text-xs font-semibold border transition {{ $selectedProperty && $selectedProperty->id === $prop->id ? 'bg-charcoal-900 text-gold-400 border-charcoal-900' : 'bg-white text-charcoal-800 border-beige-200 hover:bg-cream-100' }}">
                    {{ $prop->title }}
                </a>
            @endforeach
        </div>

        @if($selectedProperty)
            @php
                $beds = $selectedProperty->rooms->flatMap->bedspaces;
                $totalRooms = $selectedProperty->rooms->count();
                $availBeds = $beds->where('status', 'available')->whereNull('active_tenant_id')->count();
                $occBeds = $beds->where('status', 'occupied')->count();
                $resBeds = $beds->where('status', 'reserved')->count();
                $maintBeds = $beds->where('status', 'maintenance')->count();
            @endphp

            {{-- Summary Strip --}}
            <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
                <div class="qs-card qs-card-hover p-4"><div class="text-[11px] uppercase font-bold text-taupe-500">Total Rooms</div><div class="font-mono text-2xl font-extrabold text-charcoal-900 mt-1" data-count-to="{{ $totalRooms }}" data-format="comma">{{ $totalRooms }}</div></div>
                <div class="qs-card qs-card-hover p-4"><div class="text-[11px] uppercase font-bold text-success-700">Available Beds</div><div class="font-mono text-2xl font-extrabold text-success-700 mt-1" data-count-to="{{ $availBeds }}" data-format="comma">{{ $availBeds }}</div></div>
                <div class="qs-card qs-card-hover p-4"><div class="text-[11px] uppercase font-bold text-charcoal-800">Occupied Beds</div><div class="font-mono text-2xl font-extrabold text-charcoal-900 mt-1" data-count-to="{{ $occBeds }}" data-format="comma">{{ $occBeds }}</div></div>
                <div class="qs-card qs-card-hover p-4"><div class="text-[11px] uppercase font-bold text-gold-700">Reserved Beds</div><div class="font-mono text-2xl font-extrabold text-gold-700 mt-1" data-count-to="{{ $resBeds }}" data-format="comma">{{ $resBeds }}</div></div>
                <div class="qs-card qs-card-hover p-4 col-span-2 sm:col-span-1"><div class="text-[11px] uppercase font-bold text-taupe-500">Maintenance</div><div class="font-mono text-2xl font-extrabold text-taupe-600 mt-1" data-count-to="{{ $maintBeds }}" data-format="comma">{{ $maintBeds }}</div></div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                {{-- Add Room Form --}}
                <form method="POST" action="{{ route('owner.rooms.store', $selectedProperty->id) }}" class="lg:col-span-4 qs-card p-5 space-y-3.5">
                    @csrf
                    <h2 class="font-bold text-base text-charcoal-900 flex items-center gap-2">
                        <x-icon name="plus" class="w-4 h-4 text-gold-600" />
                        <span>Add Room to {{ Str::limit($selectedProperty->title, 26) }}</span>
                    </h2>
                    <div>
                        <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Room Number / Name</label>
                        <input type="text" name="room_number" required placeholder="e.g. Room 202" class="qs-input">
                    </div>
                    <div class="grid grid-cols-2 gap-2.5">
                        <div>
                            <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Room Type</label>
                            <select name="room_type" class="qs-input">
                                <option value="private_room">Private Room</option>
                                <option value="shared_room" selected>Shared Room</option>
                                <option value="bedspace_room">Bedspace Room</option>
                                <option value="dormitory">Dormitory</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Capacity (Beds)</label>
                            <input type="number" name="capacity" min="1" max="20" value="4" required class="qs-input">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2.5">
                        <div>
                            <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Monthly Rate (₱)</label>
                            <input type="number" name="monthly_rate" min="300" step="50" value="{{ (int) $selectedProperty->price }}" required class="qs-input">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Security Deposit (₱)</label>
                            <input type="number" name="deposit_amount" min="0" step="50" value="{{ (int) ($selectedProperty->deposit_amount ?? $selectedProperty->price) }}" class="qs-input">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Floor Label</label>
                        <input type="text" name="floor_label" placeholder="e.g. Ground Floor / 2nd Floor" class="qs-input">
                    </div>
                    <label class="inline-flex items-center gap-2 text-xs text-charcoal-800 cursor-pointer">
                        <input type="checkbox" name="auto_create_beds" value="1" checked class="rounded border-beige-300 text-gold-600 focus:ring-gold-500">
                        <span>Auto-generate individual bedspaces (Bed A, Bed B...)</span>
                    </label>
                    <button type="submit" class="qs-btn-gold w-full py-2.5 rounded-full text-sm">Create Room &amp; Bedspaces</button>
                </form>

                {{-- Rooms & Individual Bedspaces List --}}
                <div class="lg:col-span-8 space-y-4">
                    @foreach($selectedProperty->rooms as $room)
                        <section class="qs-card p-5 space-y-4">
                            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-beige-100 pb-3">
                                <div>
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <h3 class="font-display text-lg font-bold text-charcoal-900">{{ $room->room_number }}</h3>
                                        <span class="px-2.5 py-0.5 rounded-full bg-cream-100 border border-beige-200 text-xs font-semibold text-charcoal-800">{{ $room->roomTypeLabel() }}</span>
                                        <x-status-badge :type="$room->status" />
                                    </div>
                                    <p class="text-xs text-taupe-500 mt-0.5">
                                        Capacity: {{ $room->capacity }} &bull; Occupancy: {{ $room->activeOccupantsCount() }} / {{ $room->capacity }}
                                        &bull; Rate: ₱{{ number_format((float) $room->monthly_rate, 0) }}/mo
                                    </p>
                                </div>

                                <form method="POST" action="{{ route('owner.rooms.destroy', $room->id) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-full border border-danger-200 text-danger-700 hover:bg-danger-50 text-xs font-semibold">Delete Room</button>
                                </form>
                            </div>

                            {{-- Individual Bedspaces Grid --}}
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                @foreach($room->bedspaces as $bed)
                                    <div class="p-3.5 rounded-2xl bg-ivory-100 border border-beige-200 space-y-2.5">
                                        <div class="flex items-center justify-between gap-2">
                                            <div>
                                                <div class="font-bold text-sm text-charcoal-900">{{ $bed->bed_code }}</div>
                                                <div class="text-xs font-mono text-taupe-600">₱{{ number_format((float) $bed->monthly_rate, 0) }}/mo</div>
                                            </div>
                                            <x-status-badge :type="$bed->status" />
                                        </div>

                                        @if($bed->activeTenant)
                                            <div class="text-xs px-2.5 py-1.5 rounded-xl bg-white border border-beige-200 flex items-center justify-between">
                                                <span class="font-semibold text-charcoal-900 truncate">Tenant: {{ $bed->activeTenant->name }}</span>
                                                <a href="{{ route('owner.tenants.index') }}" class="text-gold-700 font-bold shrink-0">View</a>
                                            </div>
                                        @else
                                            <form method="POST" action="{{ route('owner.bedspaces.status', $bed->id) }}" class="flex items-center gap-1.5">
                                                @csrf
                                                <select name="status" class="qs-input py-1 text-xs flex-1">
                                                    <option value="available" @selected($bed->status === 'available')>Available</option>
                                                    <option value="reserved" @selected($bed->status === 'reserved')>Reserved</option>
                                                    <option value="maintenance" @selected($bed->status === 'maintenance')>Maintenance</option>
                                                </select>
                                                <button type="submit" class="qs-btn-cream px-3 py-1.5 rounded-xl text-xs">Save</button>
                                            </form>
                                        @endif
                                    </div>
                                @endforeach
                            </div>

                            @if($room->bedspaces->count() < $room->capacity)
                                <form method="POST" action="{{ route('owner.bedspaces.store', $room->id) }}" class="flex flex-wrap items-center gap-2 pt-2 border-t border-beige-100">
                                    @csrf
                                    <input type="text" name="bed_code" required placeholder="New Bed Code (e.g. Bed E)" class="qs-input w-40 text-xs">
                                    <input type="number" name="monthly_rate" value="{{ (int) $room->monthly_rate }}" required min="300" class="qs-input w-28 text-xs">
                                    <button type="submit" class="qs-btn-dark px-4 py-2 rounded-full text-xs">+ Add Bedspace</button>
                                </form>
                            @endif
                        </section>
                    @endforeach
                </div>
            </div>
        @endif
    @endif
</div>
@endsection
