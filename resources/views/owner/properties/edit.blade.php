@extends('layouts.owner')

@section('title', 'Edit ' . $property->title . ' — QuickStay')
@section('page-title', 'Edit Property')

@section('content')
    <div class="max-w-3xl space-y-6">
        <div class="flex items-center justify-between">
            <a href="{{ route('owner.dashboard') }}" class="text-sm font-semibold text-forest-700 hover:text-forest-900">← Back to Portfolio</a>
        </div>

        <div class="qs-card p-6 sm:p-8 space-y-6">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-forest-900">Edit Listing Details</h1>
                    <p class="text-sm text-slate-600 mt-1">Update pricing, availability, amenities, or cover image.</p>
                </div>
                <x-status-badge :type="$property->is_verified ? 'verified' : 'pending'" />
            </div>

            @php
                $amenityOptions = ['Wi-Fi 200Mbps', 'Air Conditioning', 'En-suite Bath', 'Work Desk', 'Kitchenette', 'Laundry Area', '24/7 Security', 'CCTV', 'Balcony', 'Study Lounge'];
                $selectedAmenities = old('amenities', is_array($property->amenities) ? $property->amenities : []);
            @endphp

            <form method="POST" action="{{ route('owner.properties.update', $property->id) }}" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label for="title" class="block text-sm font-semibold text-forest-900 mb-1.5">Property Title</label>
                        <input id="title" type="text" name="title" value="{{ old('title', $property->title) }}" required
                            class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-forest-900">
                    </div>

                    <div>
                        <label for="property_type" class="block text-sm font-semibold text-forest-900 mb-1.5">Property Type</label>
                        <select id="property_type" name="property_type" class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-forest-900">
                            @foreach(['Studio', 'Co-Living Suite', 'Apartment', 'Loft', 'Dormitory', 'Private Room'] as $type)
                                <option value="{{ $type }}" @selected(old('property_type', $property->property_type) === $type)>{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="city" class="block text-sm font-semibold text-forest-900 mb-1.5">City</label>
                        <input id="city" type="text" name="city" value="{{ old('city', $property->city) }}"
                            class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-forest-900">
                    </div>
                </div>

                <div>
                    <label for="address" class="block text-sm font-semibold text-forest-900 mb-1.5">Address</label>
                    <input id="address" type="text" name="address" value="{{ old('address', $property->address) }}" required
                        class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-forest-900">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                    <div class="sm:col-span-2">
                        <label for="price" class="block text-sm font-semibold text-forest-900 mb-1.5">Monthly Rate (₱)</label>
                        <input id="price" type="number" name="price" step="0.01" min="0" value="{{ old('price', $property->price) }}" required
                            class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-mono text-forest-900">
                    </div>

                    <div>
                        <label for="capacity" class="block text-sm font-semibold text-forest-900 mb-1.5">Capacity</label>
                        <input id="capacity" type="number" name="capacity" min="1" value="{{ old('capacity', $property->capacity ?? 1) }}"
                            class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-forest-900">
                    </div>

                    <div>
                        <label for="available_rooms" class="block text-sm font-semibold text-forest-900 mb-1.5">Open Slots</label>
                        <input id="available_rooms" type="number" name="available_rooms" min="0" value="{{ old('available_rooms', $property->available_rooms ?? 0) }}"
                            class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-forest-900">
                    </div>
                </div>

                <div>
                    <label for="status" class="block text-sm font-semibold text-forest-900 mb-1.5">Availability Status</label>
                    <select id="status" name="status" required class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-forest-900">
                        <option value="available" @selected(old('status', $property->status) === 'available')>Available</option>
                        <option value="partial" @selected(old('status', $property->status) === 'partial')>Partial Slots</option>
                        <option value="full" @selected(old('status', $property->status) === 'full')>Full</option>
                    </select>
                </div>

                <fieldset>
                    <legend class="block text-sm font-semibold text-forest-900 mb-2">Included Amenities</legend>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                        @foreach($amenityOptions as $amenity)
                            <label class="flex items-center gap-2 px-3 py-2 rounded-xl border border-slate-200 bg-ivory-100 text-xs font-medium text-forest-900 cursor-pointer hover:bg-forest-50 has-[:checked]:border-forest-600 has-[:checked]:bg-forest-50 transition active:scale-95">
                                <input type="checkbox" name="amenities[]" value="{{ $amenity }}" @checked(in_array($amenity, $selectedAmenities)) class="rounded border-slate-300 text-forest-700 focus:ring-forest-600">
                                <span>{{ $amenity }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <div>
                    <label for="description" class="block text-sm font-semibold text-forest-900 mb-1.5">Description</label>
                    <textarea id="description" name="description" rows="4" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-forest-900">{{ old('description', $property->description) }}</textarea>
                </div>

                <div>
                    <label for="rules" class="block text-sm font-semibold text-forest-900 mb-1.5">House Rules</label>
                    <textarea id="rules" name="rules" rows="2" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-forest-900">{{ old('rules', $property->rules) }}</textarea>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center gap-4 p-4 rounded-2xl bg-ivory-100 border border-ivory-200">
                    <img id="editCoverPreview" src="{{ $property->display_image }}" alt="{{ $property->title }}" class="w-28 h-20 rounded-xl object-cover border border-slate-200 shrink-0 shadow-sm">
                    <div class="flex-1">
                        <label for="image" class="block text-sm font-semibold text-forest-900 mb-1">Replace Cover Photo (optional)</label>
                        <input id="image" type="file" name="image" accept="image/*" data-image-preview-input="editCoverPreview" class="text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-forest-700 file:text-white">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                    <a href="{{ route('owner.dashboard') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-700 hover:bg-slate-50">Cancel</a>
                    <button type="submit" class="qs-shine px-6 py-2.5 rounded-xl bg-forest-700 hover:bg-forest-800 text-white text-sm font-semibold shadow-sm transition active:scale-95">
                        Update Property
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
