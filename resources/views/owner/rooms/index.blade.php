@extends('layouts.owner')

@section('title', 'Rooms & Bedspace Management — QuickStay')
@section('page-title', 'Rooms & Bedspaces')

@section('topbar-actions')
    @if(isset($selectedProperty) && $selectedProperty)
        <button type="button" data-open-dialog="addRoomModal" class="qs-shine qs-btn-gold px-4 py-2 rounded-full text-xs inline-flex items-center gap-1.5 shadow-sm">
            <x-icon name="plus" class="w-3.5 h-3.5" />
            <span>Add Room</span>
        </button>
    @endif
@endsection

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
        {{-- Boarding House Selector Tabs + Add Room Button --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="qs-pill-scroll gap-2 sm:flex-wrap pb-1 sm:pb-0">
                @foreach($properties as $prop)
                    <a href="{{ route('owner.rooms.index', ['property_id' => $prop->id]) }}"
                       class="px-4 py-2 rounded-full text-xs font-semibold border whitespace-nowrap shrink-0 transition {{ $selectedProperty && $selectedProperty->id === $prop->id ? 'bg-charcoal-900 text-gold-400 border-charcoal-900' : 'bg-white text-charcoal-800 border-beige-200 hover:bg-cream-100' }}">
                        {{ $prop->title }}
                    </a>
                @endforeach
            </div>
            @if($selectedProperty)
                <button type="button" data-open-dialog="addRoomModal" class="qs-shine qs-btn-gold px-4 py-2.5 sm:py-2 rounded-full text-xs font-bold inline-flex items-center justify-center gap-1.5 shadow-sm shrink-0 w-full sm:w-auto">
                    <x-icon name="plus" class="w-3.5 h-3.5 shrink-0" />
                    <span class="sm:hidden">Add Room &bull; {{ Str::limit($selectedProperty->title, 18) }}</span>
                    <span class="hidden sm:inline">Add Room to {{ Str::limit($selectedProperty->title, 22) }}</span>
                </button>
            @endif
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
                <div class="qs-card qs-card-hover p-4 col-span-2 sm:col-span-1 flex sm:block items-center justify-between gap-3"><div class="text-[11px] uppercase font-bold text-taupe-500">Maintenance</div><div class="font-mono text-xl sm:text-2xl font-extrabold text-taupe-600 sm:mt-1 tabular-nums" data-count-to="{{ $maintBeds }}" data-format="comma">{{ $maintBeds }}</div></div>
            </div>

            {{-- Interactive Room Status Filter Pills & Instant Search --}}
            @if($selectedProperty->rooms->isNotEmpty())
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                    <div data-filter-group="owner-rooms" class="flex flex-wrap items-center gap-2" role="group" aria-label="Filter rooms by availability">
                        <button type="button" data-filter-value="all" aria-pressed="true" class="shrink-0 whitespace-nowrap px-3.5 py-1.5 rounded-full text-xs font-semibold border bg-charcoal-900 text-ivory-100 border-charcoal-900 transition active:scale-95">
                            All Rooms (<span data-filter-count="owner-rooms">{{ $totalRooms }}</span>)
                        </button>
                        <button type="button" data-filter-value="open" aria-pressed="false" class="shrink-0 whitespace-nowrap px-3.5 py-1.5 rounded-full text-xs font-semibold border bg-white text-charcoal-900 border-beige-200 hover:bg-cream-100 transition active:scale-95">
                            Has Open Beds
                        </button>
                        <button type="button" data-filter-value="full" aria-pressed="false" class="shrink-0 whitespace-nowrap px-3.5 py-1.5 rounded-full text-xs font-semibold border bg-white text-charcoal-900 border-beige-200 hover:bg-cream-100 transition active:scale-95">
                            Occupied / Full
                        </button>
                        <button type="button" data-filter-value="maintenance" aria-pressed="false" class="shrink-0 whitespace-nowrap px-3.5 py-1.5 rounded-full text-xs font-semibold border bg-white text-charcoal-900 border-beige-200 hover:bg-cream-100 transition active:scale-95">
                            Maintenance
                        </button>
                    </div>
                    <div class="relative w-full md:w-64">
                        <x-icon name="search" class="w-3.5 h-3.5 text-taupe-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                        <input type="search" data-filter-search="owner-rooms" placeholder="Search room, rate, or tenant..."
                            class="w-full min-h-[36px] pl-8 pr-3 py-1.5 rounded-full border border-beige-200 bg-white text-xs text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                    </div>
                </div>

                <div data-filter-empty="owner-rooms" class="hidden qs-card p-8 text-center text-sm text-taupe-500">
                    No rooms or bedspaces match that filter.
                </div>
            @endif

            {{-- Full-Width Rooms & Bedspaces Grid --}}
            <div data-filter-list="owner-rooms" class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                @forelse($selectedProperty->rooms as $room)
                    @php
                        $rmAvailCount = $room->bedspaces->where('status', 'available')->whereNull('active_tenant_id')->count();
                        $rmTags = strtolower($room->status) . ' ' . ($rmAvailCount > 0 ? 'open' : 'full');
                    @endphp
                    <section data-filter-item="owner-rooms" data-filter-tags="{{ $rmTags }}" x-data="{ openBeds: true }" class="qs-card p-5 space-y-4">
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

                            <div class="flex flex-wrap items-center gap-1.5">
                                <button type="button" @click="openBeds = !openBeds" class="px-2.5 py-1.5 rounded-full border border-beige-200 bg-white hover:bg-cream-100 text-xs font-semibold text-charcoal-700 inline-flex items-center gap-1 transition active:scale-95">
                                    <span x-text="openBeds ? 'Hide Beds' : 'Show Beds'"></span>
                                </button>
                                <button type="button"
                                    data-open-dialog="editRoomModal"
                                    data-form-action="{{ route('owner.rooms.update', $room->id) }}"
                                    data-dialog-badge="{{ $room->room_number }}"
                                    data-dialog-title="Edit {{ $room->room_number }}"
                                    data-dialog-subtitle="Update room capacity, monthly rate, floor label, or availability status."
                                    data-dialog-values="{{ json_encode([
                                        'room_number' => $room->room_number,
                                        'room_type' => $room->room_type,
                                        'capacity' => (int) $room->capacity,
                                        'monthly_rate' => round((float) $room->monthly_rate, 2),
                                        'status' => $room->status,
                                        'floor_label' => $room->floor_label ?? '',
                                    ]) }}"
                                    class="qs-btn-cream px-3 py-1.5 rounded-full text-xs font-semibold">
                                    Edit
                                </button>
                                @if($room->bedspaces->count() < $room->capacity)
                                    <button type="button"
                                        data-open-dialog="addBedspaceModal"
                                        data-form-action="{{ route('owner.bedspaces.store', $room->id) }}"
                                        data-dialog-badge="{{ $room->room_number }}"
                                        data-dialog-title="Add Bedspace to {{ $room->room_number }}"
                                        data-dialog-subtitle="Remaining capacity: {{ $room->capacity - $room->bedspaces->count() }} bed(s)"
                                        data-dialog-values="{{ json_encode(["monthly_rate" => (int) $room->monthly_rate]) }}"
                                        class="qs-btn-dark px-3 py-1.5 rounded-full text-xs font-semibold">
                                        + Add Bedspace
                                    </button>
                                @endif
                                <button type="button"
                                    data-open-dialog="confirmActionModal"
                                    data-form-action="{{ route('owner.rooms.destroy', $room->id) }}"
                                    data-dialog-method="DELETE"
                                    data-dialog-badge="{{ $room->room_number }}"
                                    data-dialog-title="Delete {{ $room->room_number }}?"
                                    data-dialog-subtitle="Removes this room and its unoccupied bedspaces from {{ $selectedProperty->title }}."
                                    class="px-3 py-1.5 rounded-full border border-danger-200 text-danger-700 hover:bg-danger-50 text-xs font-semibold">
                                    Delete
                                </button>
                            </div>
                        </div>

                        {{-- Individual Bedspaces Grid --}}
                        <div x-show="openBeds" x-transition.opacity.duration.200ms class="grid grid-cols-1 sm:grid-cols-2 gap-3">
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
                                        <div class="flex items-center gap-1.5">
                                            <form method="POST" action="{{ route('owner.bedspaces.status', $bed->id) }}" class="flex items-center gap-1.5 flex-1 min-w-0">
                                                @csrf
                                                <select name="status" class="qs-input py-1 text-xs flex-1 min-w-0">
                                                    <option value="available" @selected($bed->status === 'available')>Available</option>
                                                    <option value="reserved" @selected($bed->status === 'reserved')>Reserved</option>
                                                    <option value="maintenance" @selected($bed->status === 'maintenance')>Maintenance</option>
                                                </select>
                                                <button type="submit" class="qs-btn-cream px-3 py-1.5 rounded-xl text-xs shrink-0">Save</button>
                                            </form>
                                            <button type="button"
                                                data-open-dialog="confirmActionModal"
                                                data-form-action="{{ route('owner.bedspaces.destroy', $bed->id) }}"
                                                data-dialog-method="DELETE"
                                                data-dialog-badge="{{ $bed->bed_code }}"
                                                data-dialog-title="Remove {{ $bed->bed_code }}?"
                                                data-dialog-subtitle="Removes this unoccupied bedspace slot from {{ $room->room_number }}."
                                                aria-label="Remove {{ $bed->bed_code }}"
                                                class="px-2.5 py-1.5 rounded-xl border border-danger-200 text-danger-700 hover:bg-danger-50 text-xs font-semibold shrink-0">
                                                <x-icon name="trash-2" class="w-3.5 h-3.5" />
                                            </button>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </section>
                @empty
                    <div class="lg:col-span-2 qs-card p-10 text-center space-y-3">
                        <x-icon name="bed-double" class="w-8 h-8 text-gold-600 mx-auto" />
                        <div class="text-sm text-taupe-500">No rooms added for {{ $selectedProperty->title }} yet.</div>
                        <button type="button" data-open-dialog="addRoomModal" class="qs-btn-gold inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full text-xs font-bold">
                            <x-icon name="plus" class="w-4 h-4" />
                            <span>Create First Room</span>
                        </button>
                    </div>
                @endforelse
            </div>

            {{-- Add Room Modal --}}
            <dialog id="addRoomModal" class="qs-dialog" closedby="any" aria-labelledby="addRoomModalTitle" @if(old('_modal') === 'addRoomModal' && $errors->any()) data-auto-open-dialog="true" @endif>
                <div class="p-6 sm:p-7 space-y-5">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-start gap-3 min-w-0">
                            <div class="w-10 h-10 rounded-xl bg-gold-50 border border-gold-200 text-gold-600 flex items-center justify-center shrink-0">
                                <x-icon name="bed-double" class="w-5 h-5" />
                            </div>
                            <div>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-cream-100 text-gold-700 border border-beige-200">{{ Str::limit($selectedProperty->title, 28) }}</span>
                                <h2 id="addRoomModalTitle" class="font-display text-lg font-extrabold text-charcoal-900 mt-1">Add Room &amp; Bedspaces</h2>
                            </div>
                        </div>
                        <button type="button" data-close-dialog aria-label="Close modal" class="w-9 h-9 rounded-full bg-cream-100 hover:bg-cream-200 text-charcoal-800 border border-beige-200 flex items-center justify-center shrink-0">
                            <x-icon name="x" class="w-4 h-4" />
                        </button>
                    </div>

                    <form method="POST" action="{{ route('owner.rooms.store', $selectedProperty->id) }}" class="space-y-3.5">
                        @csrf
                        <input type="hidden" name="_modal" value="addRoomModal">
                        <div>
                            <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Room Number / Name</label>
                            <input type="text" name="room_number" value="{{ old('room_number') }}" required placeholder="e.g. Room 202" class="qs-input">
                        </div>
                        <div class="grid grid-cols-2 gap-3">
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
                        <div class="grid grid-cols-2 gap-3">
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
                        <div class="flex items-center justify-end gap-3 pt-2 border-t border-beige-100">
                            <button type="button" data-close-dialog class="px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm font-semibold text-charcoal-800">Cancel</button>
                            <button type="submit" class="qs-shine qs-btn-gold px-5 py-2.5 rounded-xl text-sm font-bold shadow-sm">Create Room</button>
                        </div>
                    </form>
                </div>
            </dialog>

            {{-- Add Bedspace Modal --}}
            <dialog id="addBedspaceModal" class="qs-dialog" closedby="any" aria-labelledby="addBedModalTitle">
                <div class="p-6 space-y-4">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <span data-dialog-badge-target class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-cream-100 text-gold-700 border border-beige-200"></span>
                            <h2 id="addBedModalTitle" data-dialog-title-target class="font-display text-lg font-extrabold text-charcoal-900 mt-1">Add Bedspace</h2>
                            <p data-dialog-subtitle-target class="text-xs text-taupe-500 mt-0.5"></p>
                        </div>
                        <button type="button" data-close-dialog aria-label="Close modal" class="w-9 h-9 rounded-full bg-cream-100 hover:bg-cream-200 text-charcoal-800 border border-beige-200 flex items-center justify-center shrink-0">
                            <x-icon name="x" class="w-4 h-4" />
                        </button>
                    </div>
                    <form method="POST" action="" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Bed Code</label>
                            <input type="text" name="bed_code" required placeholder="e.g. Bed E" class="qs-input">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Monthly Rate (₱)</label>
                            <input type="number" name="monthly_rate" min="300" step="50" required class="qs-input font-mono">
                        </div>
                        <div class="flex items-center justify-end gap-3 pt-2 border-t border-beige-100">
                            <button type="button" data-close-dialog class="px-4 py-2 rounded-xl border border-beige-200 bg-white text-xs font-semibold text-charcoal-800">Cancel</button>
                            <button type="submit" class="qs-shine qs-btn-gold px-5 py-2 rounded-xl text-xs font-bold">Add Bedspace</button>
                        </div>
                    </form>
                </div>
            </dialog>

            {{-- Edit Room Modal --}}
            <dialog id="editRoomModal" class="qs-dialog" closedby="any" aria-labelledby="editRoomModalTitle" @if(old('_modal') === 'editRoomModal' && $errors->any()) data-auto-open-dialog="true" @endif>
                <div class="p-6 space-y-4">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <span data-dialog-badge-target class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-cream-100 text-gold-700 border border-beige-200"></span>
                            <h2 id="editRoomModalTitle" data-dialog-title-target class="font-display text-lg font-extrabold text-charcoal-900 mt-1">Edit Room</h2>
                            <p data-dialog-subtitle-target class="text-xs text-taupe-500 mt-0.5"></p>
                        </div>
                        <button type="button" data-close-dialog aria-label="Close edit room modal" class="w-9 h-9 rounded-full bg-cream-100 hover:bg-cream-200 text-charcoal-800 border border-beige-200 flex items-center justify-center shrink-0">
                            <x-icon name="x" class="w-4 h-4" />
                        </button>
                    </div>
                    @if(old('_modal') === 'editRoomModal' && $errors->any())
                        <div role="alert" class="p-3 rounded-xl bg-danger-50 border border-danger-200 text-danger-800 text-xs">{{ $errors->first() }}</div>
                    @endif
                    <form method="POST" action="{{ old('_form_action', '') }}" class="space-y-3.5">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="_modal" value="editRoomModal">
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="edit-room-num" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Room Name / #</label>
                                <input id="edit-room-num" type="text" name="room_number" value="{{ old('room_number') }}" required class="qs-input">
                            </div>
                            <div>
                                <label for="edit-room-type" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Room Type</label>
                                <select id="edit-room-type" name="room_type" class="qs-input">
                                    <option value="private_room" @selected(old('room_type') === 'private_room')>Private Room</option>
                                    <option value="shared_room" @selected(old('room_type') === 'shared_room')>Shared Room</option>
                                    <option value="bedspace_room" @selected(old('room_type') === 'bedspace_room')>Bedspace Room</option>
                                    <option value="dormitory" @selected(old('room_type') === 'dormitory')>Dormitory</option>
                                </select>
                            </div>
                            <div>
                                <label for="edit-room-cap" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Max Capacity</label>
                                <input id="edit-room-cap" type="number" name="capacity" min="1" max="20" value="{{ old('capacity', 1) }}" required class="qs-input font-mono">
                            </div>
                            <div>
                                <label for="edit-room-rate" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Monthly Rate (₱)</label>
                                <input id="edit-room-rate" type="number" name="monthly_rate" min="300" step="50" value="{{ old('monthly_rate') }}" required class="qs-input font-mono">
                            </div>
                            <div>
                                <label for="edit-room-status" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Room Status</label>
                                <select id="edit-room-status" name="status" class="qs-input">
                                    <option value="available" @selected(old('status') === 'available')>Available</option>
                                    <option value="occupied" @selected(old('status') === 'occupied')>Occupied</option>
                                    <option value="reserved" @selected(old('status') === 'reserved')>Reserved</option>
                                    <option value="maintenance" @selected(old('status') === 'maintenance')>Under Maintenance</option>
                                </select>
                            </div>
                            <div>
                                <label for="edit-room-floor" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Floor Label</label>
                                <input id="edit-room-floor" type="text" name="floor_label" value="{{ old('floor_label') }}" placeholder="e.g. Second Floor" class="qs-input">
                            </div>
                        </div>
                        <div class="flex items-center justify-end gap-3 pt-2 border-t border-beige-100">
                            <button type="button" data-close-dialog class="px-4 py-2 rounded-xl border border-beige-200 bg-white text-xs font-semibold text-charcoal-800">Cancel</button>
                            <button type="submit" class="qs-shine qs-btn-gold px-5 py-2 rounded-xl text-xs font-bold">Save Room Changes</button>
                        </div>
                    </form>
                </div>
            </dialog>
        @endif
    @endif
</div>
@endsection
