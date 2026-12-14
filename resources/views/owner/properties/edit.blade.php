@extends('layouts.owner')

@section('title', 'Edit ' . $property->title . ' — MindoroStay')
@section('page-title', 'Edit Boarding House')

@section('content')
    @php
        $amenityOptions = config('oriental_mindoro.amenities', []);
        $boardingTypes = config('oriental_mindoro.boarding_types', ['Single Room', 'Bedspacer', 'Shared Room', 'Female-Only Boarding', 'Male-Only Boarding', 'Studio Boarding']);
        $municipalities = array_keys(config('oriental_mindoro.municipalities', ['Calapan City' => []]));
        $selectedAmenities = old('amenities', is_array($property->amenities) ? $property->amenities : []);
        $currentCity = old('city', $property->city ?: 'Calapan City');
        $muniFallback = config("oriental_mindoro.municipalities.{$currentCity}", ['lat' => 13.4149, 'lng' => 121.1788]);
    @endphp

    <div class="max-w-3xl space-y-6">
        <div class="flex items-center justify-between">
            <a href="{{ route('owner.dashboard') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-charcoal-800 hover:text-gold-700">
                <x-icon name="arrow-left" class="w-4 h-4 text-gold-600" />
                <span>Back to Portfolio</span>
            </a>
        </div>

        <div class="qs-card p-6 sm:p-8 space-y-6">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h1 class="font-display text-2xl font-extrabold text-charcoal-900">Edit Boarding House Details</h1>
                    <p class="text-sm text-taupe-500 mt-1">Update pricing, map pin coordinates, open slots, amenities, or cover photo.</p>
                </div>
                <x-status-badge :type="$property->is_verified ? 'verified' : 'pending'" />
            </div>

            <form method="POST" action="{{ route('owner.properties.update', $property->id) }}" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label for="title" class="block text-sm font-semibold text-charcoal-900 mb-1.5">Boarding House Title</label>
                        <input id="title" type="text" name="title" value="{{ old('title', $property->title) }}" required
                            class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                    </div>

                    <div>
                        <label for="property_type" class="block text-sm font-semibold text-charcoal-900 mb-1.5">Boarding Type</label>
                        <select id="property_type" name="property_type" class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                            @foreach($boardingTypes as $type)
                                <option value="{{ $type }}" @selected(old('property_type', $property->property_type) === $type)>{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="city" class="block text-sm font-semibold text-charcoal-900 mb-1.5">Municipality / City (Oriental Mindoro)</label>
                        <select id="city" name="city" data-map-city-select class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                            @foreach($municipalities as $muni)
                                <option value="{{ $muni }}" @selected($currentCity === $muni)>{{ $muni }}</option>
                            @endforeach
                            @if(!in_array($currentCity, $municipalities, true))
                                <option value="{{ $currentCity }}" selected>{{ $currentCity }}</option>
                            @endif
                        </select>
                    </div>
                </div>

                <div>
                    <label for="address" class="block text-sm font-semibold text-charcoal-900 mb-1.5">Full Street &amp; Barangay Address</label>
                    <input id="address" type="text" name="address" value="{{ old('address', $property->address) }}" required
                        class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                </div>

                {{-- Interactive Oriental Mindoro Location Pin Picker --}}
                <x-location-picker-map
                    :latitude="$property->latitude ?? $muniFallback['lat']"
                    :longitude="$property->longitude ?? $muniFallback['lng']"
                />

                <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                    <div class="sm:col-span-2">
                        <label for="price" class="block text-sm font-semibold text-charcoal-900 mb-1.5">Monthly Rate (₱)</label>
                        <input id="price" type="number" name="price" step="0.01" min="0" value="{{ old('price', $property->price) }}" required
                            class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm font-mono text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                    </div>

                    <div>
                        <label for="capacity" class="block text-sm font-semibold text-charcoal-900 mb-1.5">Capacity</label>
                        <input id="capacity" type="number" name="capacity" min="1" value="{{ old('capacity', $property->capacity ?? 1) }}"
                            class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                    </div>

                    <div>
                        <label for="available_rooms" class="block text-sm font-semibold text-charcoal-900 mb-1.5">Open Slots</label>
                        <input id="available_rooms" type="number" name="available_rooms" min="0" value="{{ old('available_rooms', $property->available_rooms ?? 0) }}"
                            class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                    </div>
                </div>

                <div>
                    <label for="status" class="block text-sm font-semibold text-charcoal-900 mb-1.5">Availability Status</label>
                    <select id="status" name="status" required class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                        <option value="available" @selected(old('status', $property->status) === 'available')>Available</option>
                        <option value="partial" @selected(old('status', $property->status) === 'partial')>Partial Slots</option>
                        <option value="full" @selected(old('status', $property->status) === 'full')>Full</option>
                    </select>
                </div>

                <fieldset>
                    <legend class="block text-sm font-semibold text-charcoal-900 mb-2">Included Boarding Amenities</legend>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                        @foreach($amenityOptions as $amenity)
                            <label class="flex items-center gap-2 px-3 py-2 rounded-xl border border-beige-200 bg-ivory-100 text-xs font-medium text-charcoal-900 cursor-pointer hover:bg-cream-100 has-[:checked]:border-gold-500 has-[:checked]:bg-gold-50 transition active:scale-95">
                                <input type="checkbox" name="amenities[]" value="{{ $amenity }}" @checked(in_array($amenity, $selectedAmenities)) class="rounded border-beige-300 text-gold-600 focus:ring-gold-500">
                                <span>{{ $amenity }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <div>
                    <label for="description" class="block text-sm font-semibold text-charcoal-900 mb-1.5">Description</label>
                    <textarea id="description" name="description" rows="4" class="w-full px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">{{ old('description', $property->description) }}</textarea>
                </div>

                <div>
                    <label for="rules" class="block text-sm font-semibold text-charcoal-900 mb-1.5">House Rules</label>
                    <textarea id="rules" name="rules" rows="2" class="w-full px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">{{ old('rules', $property->rules) }}</textarea>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center gap-4 p-4 rounded-2xl bg-ivory-100 border border-beige-200">
                    <img id="editCoverPreview" src="{{ $property->display_image }}" alt="{{ $property->title }}" class="w-28 h-20 rounded-xl object-cover border border-beige-200 shrink-0 shadow-sm">
                    <div class="flex-1">
                        <label for="image" class="block text-sm font-semibold text-charcoal-900 mb-1">Replace Cover Photo (optional)</label>
                        <input id="image" type="file" name="image" accept="image/*" data-image-preview-input="editCoverPreview" class="text-xs text-taupe-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-gold-500 file:text-charcoal-900 hover:file:bg-gold-400">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-beige-100">
                    <a href="{{ route('owner.dashboard') }}" class="qs-btn-cream px-5 py-2.5 rounded-full text-sm">Cancel</a>
                    <button type="submit" class="qs-shine qs-btn-gold px-6 py-2.5 rounded-full text-sm shadow-sm">
                        Update Boarding House
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
