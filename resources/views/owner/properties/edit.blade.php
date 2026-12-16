@extends('layouts.owner')

@section('title', 'Edit ' . $property->title . ' — QuickStay')
@section('page-title', 'Edit Boarding House')

@section('content')
    @php
        $amenityOptions = array_values(array_unique(array_merge(config('oriental_mindoro.amenities', []), array_column(\App\Support\Mindoro::amenitiesCatalog(), 'name'))));
        $boardingTypes = array_values(array_unique(array_merge(config('oriental_mindoro.boarding_types', ['Single Room', 'Bedspacer', 'Shared Room', 'Female-Only Boarding', 'Male-Only Boarding', 'Studio Boarding']), array_keys(\App\Support\Mindoro::roomTypes()))));
        $allMunicipalities = \App\Support\Mindoro::municipalities();
        $municipalities = array_keys($allMunicipalities);
        $selectedAmenities = old('amenities', is_array($property->amenities) ? $property->amenities : []);
        $currentCity = old('city', $property->city ?: 'Calapan City');
        $muniFallback = $allMunicipalities[$currentCity] ?? ['lat' => 13.4149, 'lng' => 121.1788];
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
                        <label for="city" class="block text-sm font-semibold text-charcoal-900 mb-1.5">Municipality / City (Oriental &amp; Occidental Mindoro)</label>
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

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="province" class="block text-sm font-semibold text-charcoal-900 mb-1.5">Mindoro Province</label>
                        <select id="province" name="province" class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                            <option value="Oriental Mindoro" @selected(old('province', $property->province ?: 'Oriental Mindoro') === 'Oriental Mindoro')>Oriental Mindoro</option>
                            <option value="Occidental Mindoro" @selected(old('province', $property->province) === 'Occidental Mindoro')>Occidental Mindoro</option>
                        </select>
                    </div>
                    <div>
                        <label for="barangay" class="block text-sm font-semibold text-charcoal-900 mb-1.5">Barangay</label>
                        <input id="barangay" type="text" name="barangay" value="{{ old('barangay', $property->barangay) }}" placeholder="e.g. Barangay Ibaba East"
                            class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                    </div>
                </div>

                <div>
                    <label for="address" class="block text-sm font-semibold text-charcoal-900 mb-1.5">Full Street &amp; Barangay Address</label>
                    <input id="address" type="text" name="address" value="{{ old('address', $property->address) }}" required
                        class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                </div>

                {{-- Interactive Mindoro Location Pin Picker --}}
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
                        <option value="reserved" @selected(old('status', $property->status) === 'reserved')>Reserved</option>
                        <option value="full" @selected(old('status', $property->status) === 'full')>Full</option>
                        <option value="maintenance" @selected(old('status', $property->status) === 'maintenance')>Under Maintenance</option>
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                    <div>
                        <label for="deposit_amount" class="block text-xs font-semibold text-charcoal-900 mb-1">Security Deposit (₱)</label>
                        <input id="deposit_amount" type="number" name="deposit_amount" min="0" step="100" value="{{ old('deposit_amount', $property->deposit_amount ?? $property->price) }}"
                            class="w-full min-h-[42px] px-3 py-2 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                    </div>
                    <div>
                        <label for="advance_months" class="block text-xs font-semibold text-charcoal-900 mb-1">Advance Months</label>
                        <input id="advance_months" type="number" name="advance_months" min="0" max="12" value="{{ old('advance_months', $property->advance_months ?? 1) }}"
                            class="w-full min-h-[42px] px-3 py-2 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                    </div>
                    <div>
                        <label for="gender_policy" class="block text-xs font-semibold text-charcoal-900 mb-1">Gender Policy</label>
                        <select id="gender_policy" name="gender_policy" class="w-full min-h-[42px] px-3 py-2 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                            @foreach(\App\Support\Mindoro::genderPolicies() as $gp => $gpDesc)
                                <option value="{{ $gp }}" @selected(old('gender_policy', $property->gender_policy) === $gp)>{{ $gp }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="curfew_time" class="block text-xs font-semibold text-charcoal-900 mb-1">Curfew Policy</label>
                        <input id="curfew_time" type="text" name="curfew_time" value="{{ old('curfew_time', $property->curfew_time ?? '10:30 PM') }}"
                            class="w-full min-h-[42px] px-3 py-2 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="electricity_policy" class="block text-xs font-semibold text-charcoal-900 mb-1">Electricity Policy</label>
                        <input id="electricity_policy" type="text" name="electricity_policy" value="{{ old('electricity_policy', $property->electricity_policy) }}"
                            class="w-full min-h-[42px] px-3 py-2 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                    </div>
                    <div>
                        <label for="water_policy" class="block text-xs font-semibold text-charcoal-900 mb-1">Water Policy</label>
                        <input id="water_policy" type="text" name="water_policy" value="{{ old('water_policy', $property->water_policy) }}"
                            class="w-full min-h-[42px] px-3 py-2 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                    </div>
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

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="flex flex-col sm:flex-row sm:items-center gap-4 p-4 rounded-2xl bg-ivory-100 border border-beige-200">
                        <img id="editCoverPreview" src="{{ $property->display_image }}" alt="{{ $property->title }}" class="w-24 h-16 rounded-xl object-cover border border-beige-200 shrink-0 shadow-sm">
                        <div class="flex-1 min-w-0">
                            <label for="image" class="block text-sm font-semibold text-charcoal-900 mb-1">Replace Cover Photo</label>
                            <input id="image" type="file" name="image" accept="image/*"
                                data-image-preview-input="editCoverPreview"
                                data-image-optimize
                                data-image-status="editCoverUploadStatus"
                                data-max-dimension="1600"
                                data-max-kb="680"
                                class="w-full text-xs text-taupe-600 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-gold-500 file:text-charcoal-900 hover:file:bg-gold-400">
                            <p id="editCoverUploadStatus" class="mt-1 text-[11px] font-medium text-taupe-500 hidden"></p>
                            <x-input-error :messages="$errors->get('image')" class="mt-1" />
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-ivory-100 border border-beige-200 flex flex-col justify-center">
                        <label for="gallery" class="block text-sm font-semibold text-charcoal-900 mb-1">Add Room Gallery Photos (max 6)</label>
                        <input id="gallery" type="file" name="gallery[]" accept="image/*" multiple
                            data-image-optimize
                            data-image-status="editGalleryUploadStatus"
                            data-gallery-preview="editGalleryPreviewGrid"
                            data-max-files="6"
                            data-max-dimension="1400"
                            data-max-kb="420"
                            class="w-full text-xs text-taupe-600 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-cream-200 file:text-charcoal-900 hover:file:bg-gold-200">
                        <p id="editGalleryUploadStatus" class="mt-1 text-[11px] font-medium text-taupe-500 hidden"></p>
                        <div id="editGalleryPreviewGrid" class="hidden mt-2 grid grid-cols-3 gap-2"></div>
                        <x-input-error :messages="$errors->get('gallery')" class="mt-1" />
                        <x-input-error :messages="$errors->get('gallery.*')" class="mt-1" />
                    </div>
                </div>

                @if($errors->any())
                    <div class="px-4 py-3 rounded-xl bg-danger-50 border border-danger-200 text-xs text-danger-800 flex items-start gap-2">
                        <x-icon name="alert-circle" class="w-4 h-4 text-danger-600 shrink-0 mt-0.5" />
                        <span>Some fields need attention. Please check the highlighted errors above before saving.</span>
                    </div>
                @endif

                <div class="flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-beige-100">
                    <a href="{{ route('owner.rooms.index', ['property_id' => $property->id]) }}" class="qs-btn-cream px-4 py-2 rounded-full text-xs font-semibold inline-flex items-center gap-1.5">
                        <x-icon name="bed-double" class="w-3.5 h-3.5 text-gold-600" />
                        <span>Manage Rooms &amp; Bedspaces</span>
                    </a>
                    <div class="flex items-center gap-3">
                        <a href="{{ route('owner.dashboard') }}" class="qs-btn-cream px-5 py-2.5 rounded-full text-sm">Cancel</a>
                        <button type="submit" class="qs-shine qs-btn-gold px-6 py-2.5 rounded-full text-sm shadow-sm">
                            Update Boarding House
                        </button>
                    </div>
                </div>
            </form>
        </div>

        {{-- Existing Room Gallery Manager --}}
        <section class="qs-card p-6 sm:p-8 space-y-4">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="font-display text-lg font-extrabold text-charcoal-900">Uploaded Room Gallery ({{ $property->images->count() }})</h2>
                    <p class="text-xs text-taupe-500 mt-0.5">Inspect and remove individual photos from this boarding house gallery.</p>
                </div>
            </div>

            @if($property->images->isNotEmpty())
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                    @foreach($property->images as $img)
                        <div class="rounded-2xl overflow-hidden border border-beige-200 bg-ivory-100 flex flex-col">
                            <img src="{{ $img->url }}" alt="Gallery photo" class="w-full h-24 object-cover">
                            <form method="POST" action="{{ route('owner.properties.images.destroy', [$property->id, $img->id]) }}" class="p-2 flex justify-end bg-white border-t border-beige-100">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-2.5 py-1 rounded-full bg-danger-50 hover:bg-danger-100 border border-danger-200 text-danger-700 text-[11px] font-semibold">
                                    Remove
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-xs text-taupe-500 italic">No extra gallery photos yet. Upload photos using "Add Room Gallery Photos" above.</p>
            @endif
        </section>

        {{-- Current Housemates Manager --}}
        <section class="qs-card p-6 sm:p-8 space-y-4">
            <div>
                <h2 class="font-display text-lg font-extrabold text-charcoal-900">Current Housemates ({{ $property->roommates->count() }})</h2>
                <p class="text-xs text-taupe-500 mt-0.5">Optional member-only boarder roster shown to signed-in renters considering shared rooms.</p>
            </div>

            <form method="POST" action="{{ route('owner.properties.roommates.store', $property->id) }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                @csrf
                <div class="sm:col-span-6">
                    <label for="mate-name" class="visually-hidden">Housemate display label</label>
                    <input id="mate-name" type="text" name="name" required placeholder="e.g. Ana R. (BSBA Sophomore)"
                        class="w-full min-h-[42px] px-3.5 py-2 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                </div>
                <div class="sm:col-span-3">
                    <label for="mate-status" class="visually-hidden">Status</label>
                    <input id="mate-status" type="text" name="status" value="Active" placeholder="Active"
                        class="w-full min-h-[42px] px-3.5 py-2 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                </div>
                <div class="sm:col-span-3">
                    <button type="submit" class="qs-shine qs-btn-gold w-full min-h-[42px] px-4 py-2 rounded-full text-xs sm:text-sm">
                        Add Housemate
                    </button>
                </div>
            </form>

            @if($property->roommates->isNotEmpty())
                <div class="flex flex-wrap gap-2.5 pt-2">
                    @foreach($property->roommates as $mate)
                        <div class="inline-flex items-center gap-2 pl-3.5 pr-1.5 py-1.5 rounded-full bg-success-50 border border-success-200 text-xs">
                            <span class="font-semibold text-charcoal-900">{{ $mate->name }}</span>
                            <span class="text-success-700">&bull; {{ $mate->status }}</span>
                            <form method="POST" action="{{ route('owner.properties.roommates.destroy', [$property->id, $mate->id]) }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" aria-label="Remove {{ $mate->name }}" class="w-6 h-6 rounded-full bg-white hover:bg-danger-50 text-danger-600 border border-beige-200 flex items-center justify-center transition">
                                    <x-icon name="x" class="w-3 h-3" />
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
@endsection
