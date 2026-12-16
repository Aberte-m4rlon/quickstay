@extends('layouts.owner')

@section('title', 'Add Boarding House — QuickStay Host')
@section('page-title', 'Add New Boarding House')

@section('content')
    @php
        $amenityOptions = array_values(array_unique(array_merge(config('oriental_mindoro.amenities', []), array_column(\App\Support\Mindoro::amenitiesCatalog(), 'name'))));
        $boardingTypes = array_values(array_unique(array_merge(config('oriental_mindoro.boarding_types', ['Single Room', 'Bedspacer', 'Shared Room', 'Female-Only Boarding', 'Male-Only Boarding', 'Studio Boarding']), array_keys(\App\Support\Mindoro::roomTypes()))));
        $municipalities = array_keys(\App\Support\Mindoro::municipalities());
    @endphp

    <div
        x-data="{
            title: @js(old('title', 'Ibaba East Scholar Boarding')),
            type: @js(old('property_type', 'Single Room')),
            city: @js(old('city', 'Calapan City')),
            price: @js(old('price', 3000)),
            status: @js(old('status', 'available'))
        }"
        class="space-y-6"
    >
        <div class="flex items-center justify-between">
            <a href="{{ route('owner.dashboard') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-charcoal-800 hover:text-gold-700">
                <x-icon name="arrow-left" class="w-4 h-4 text-gold-600" />
                <span>Back to Portfolio</span>
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-7 qs-card p-6 sm:p-8 space-y-6">
                <div>
                    <h1 class="font-display text-2xl font-extrabold text-charcoal-900">List a Boarding House in Oriental Mindoro</h1>
                    <p class="text-sm text-taupe-500 mt-1">Select your municipality, pin your exact street location on the map, and share room rates cleanly.</p>
                </div>

                <form action="{{ route('owner.properties.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label for="title" class="block text-sm font-semibold text-charcoal-900 mb-1.5">Boarding House Title</label>
                            <input id="title" type="text" name="title" x-model="title" value="{{ old('title') }}" required placeholder="e.g., Ibaba East Scholar's Boarding House"
                                class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                        </div>

                        <div>
                            <label for="property_type" class="block text-sm font-semibold text-charcoal-900 mb-1.5">Boarding Type</label>
                            <select id="property_type" name="property_type" x-model="type" class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                                @foreach($boardingTypes as $ptype)
                                    <option value="{{ $ptype }}" @selected(old('property_type') === $ptype)>{{ $ptype }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="city" class="block text-sm font-semibold text-charcoal-900 mb-1.5">Municipality / City (Oriental &amp; Occidental Mindoro)</label>
                            <select id="city" name="city" x-model="city" data-map-city-select class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                                @foreach($municipalities as $muni)
                                    <option value="{{ $muni }}" @selected(old('city', 'Calapan City') === $muni)>{{ $muni }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="province" class="block text-sm font-semibold text-charcoal-900 mb-1.5">Mindoro Province</label>
                            <select id="province" name="province" class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                                <option value="">Auto-detect from Municipality</option>
                                <option value="Oriental Mindoro" @selected(old('province') === 'Oriental Mindoro')>Oriental Mindoro</option>
                                <option value="Occidental Mindoro" @selected(old('province') === 'Occidental Mindoro')>Occidental Mindoro</option>
                            </select>
                        </div>
                        <div>
                            <label for="barangay" class="block text-sm font-semibold text-charcoal-900 mb-1.5">Barangay</label>
                            <input id="barangay" type="text" name="barangay" value="{{ old('barangay') }}" placeholder="e.g. Barangay Ibaba East / San Roque"
                                class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                        </div>
                    </div>

                    <div>
                        <label for="address" class="block text-sm font-semibold text-charcoal-900 mb-1.5">Full Street &amp; Barangay Address</label>
                        <input id="address" type="text" name="address" value="{{ old('address') }}" required placeholder="Street, Barangay, Municipality, Mindoro"
                            class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                    </div>

                    {{-- Interactive Oriental Mindoro Location Pin Picker --}}
                    <x-location-picker-map />

                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                        <div class="sm:col-span-2">
                            <label for="price" class="block text-sm font-semibold text-charcoal-900 mb-1.5">Monthly Rate (₱)</label>
                            <input id="price" type="number" name="price" x-model.number="price" step="0.01" min="0" value="{{ old('price') }}" required placeholder="3000"
                                class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm font-mono text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                        </div>

                        <div>
                            <label for="capacity" class="block text-sm font-semibold text-charcoal-900 mb-1.5">Capacity</label>
                            <input id="capacity" type="number" name="capacity" min="1" value="{{ old('capacity', 4) }}"
                                class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                        </div>

                        <div>
                            <label for="available_rooms" class="block text-sm font-semibold text-charcoal-900 mb-1.5">Open Slots</label>
                            <input id="available_rooms" type="number" name="available_rooms" min="0" value="{{ old('available_rooms', 2) }}"
                                class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                        </div>
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-semibold text-charcoal-900 mb-1.5">Availability Status</label>
                        <select id="status" name="status" x-model="status" required class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                            <option value="available" @selected(old('status') === 'available')>Available</option>
                            <option value="partial" @selected(old('status') === 'partial')>Partial Slots</option>
                            <option value="full" @selected(old('status') === 'full')>Full</option>
                        </select>
                    </div>

                    <fieldset>
                        <legend class="block text-sm font-semibold text-charcoal-900 mb-2">Included Boarding Amenities</legend>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                            @foreach($amenityOptions as $amenity)
                                <label class="flex items-center gap-2 px-3 py-2 rounded-xl border border-beige-200 bg-ivory-100 text-xs font-medium text-charcoal-900 cursor-pointer hover:bg-cream-100 has-[:checked]:border-gold-500 has-[:checked]:bg-gold-50 transition active:scale-95">
                                    <input type="checkbox" name="amenities[]" value="{{ $amenity }}" @checked(in_array($amenity, old('amenities', []))) class="rounded border-beige-300 text-gold-600 focus:ring-gold-500">
                                    <span>{{ $amenity }}</span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>

                    <div>
                        <label for="description" class="block text-sm font-semibold text-charcoal-900 mb-1.5">Description</label>
                        <textarea id="description" name="description" rows="4" placeholder="Mention nearby schools (DWCC, MinSU, etc.), jeepney route, curfew policy, and utility setup..."
                            class="w-full px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">{{ old('description') }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 pt-1">
                        <div>
                            <label for="deposit_amount" class="block text-xs font-semibold text-charcoal-900 mb-1">Security Deposit (₱)</label>
                            <input id="deposit_amount" type="number" name="deposit_amount" min="0" step="100" value="{{ old('deposit_amount', 3000) }}"
                                class="w-full min-h-[42px] px-3 py-2 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                        </div>
                        <div>
                            <label for="advance_months" class="block text-xs font-semibold text-charcoal-900 mb-1">Advance Months</label>
                            <input id="advance_months" type="number" name="advance_months" min="0" max="12" value="{{ old('advance_months', 1) }}"
                                class="w-full min-h-[42px] px-3 py-2 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                        </div>
                        <div>
                            <label for="gender_policy" class="block text-xs font-semibold text-charcoal-900 mb-1">Gender Policy</label>
                            <select id="gender_policy" name="gender_policy" class="w-full min-h-[42px] px-3 py-2 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                                @foreach(\App\Support\Mindoro::genderPolicies() as $gp => $gpDesc)
                                    <option value="{{ $gp }}" @selected(old('gender_policy') === $gp)>{{ $gp }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="curfew_time" class="block text-xs font-semibold text-charcoal-900 mb-1">Curfew Policy</label>
                            <input id="curfew_time" type="text" name="curfew_time" value="{{ old('curfew_time', '10:30 PM') }}" placeholder="e.g. 10:30 PM or None"
                                class="w-full min-h-[42px] px-3 py-2 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="electricity_policy" class="block text-xs font-semibold text-charcoal-900 mb-1">Electricity Policy</label>
                            <input id="electricity_policy" type="text" name="electricity_policy" value="{{ old('electricity_policy', 'Sub-metered per room at Meralco / ORMECO rate') }}"
                                class="w-full min-h-[42px] px-3 py-2 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                        </div>
                        <div>
                            <label for="water_policy" class="block text-xs font-semibold text-charcoal-900 mb-1">Water Policy</label>
                            <input id="water_policy" type="text" name="water_policy" value="{{ old('water_policy', 'Included in monthly rent') }}"
                                class="w-full min-h-[42px] px-3 py-2 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                        </div>
                    </div>

                    <div>
                        <label for="rules" class="block text-sm font-semibold text-charcoal-900 mb-1.5">House Rules &amp; Visitor Terms (optional)</label>
                        <textarea id="rules" name="rules" rows="2" placeholder="Curfew hours, visitor rules, quiet hours, utility share policy..."
                            class="w-full px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">{{ old('rules') }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="image" class="block text-sm font-semibold text-charcoal-900 mb-1.5">Cover Photo (JPG, PNG, WEBP)</label>
                            <input id="image" type="file" name="image" accept="image/*"
                                data-image-preview-input="createLivePreviewImg"
                                data-image-optimize
                                data-image-status="createCoverUploadStatus"
                                data-max-dimension="1600"
                                data-max-kb="680"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-beige-200 bg-ivory-100 text-xs text-taupe-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-gold-500 file:text-charcoal-900 hover:file:bg-gold-400">
                            <p class="mt-1 text-[11px] text-taupe-500">Large phone photos are automatically resized &amp; optimized before upload.</p>
                            <p id="createCoverUploadStatus" class="mt-1 text-[11px] font-medium text-taupe-500 hidden"></p>
                            <x-input-error :messages="$errors->get('image')" class="mt-1.5" />
                        </div>

                        <div>
                            <label for="gallery" class="block text-sm font-semibold text-charcoal-900 mb-1.5">Room Gallery Photos (optional, max 6)</label>
                            <input id="gallery" type="file" name="gallery[]" accept="image/*" multiple
                                data-image-optimize
                                data-image-status="createGalleryUploadStatus"
                                data-gallery-preview="createGalleryPreviewGrid"
                                data-max-files="6"
                                data-max-dimension="1400"
                                data-max-kb="420"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-beige-200 bg-ivory-100 text-xs text-taupe-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-cream-200 file:text-charcoal-900 hover:file:bg-gold-200">
                            <p id="createGalleryUploadStatus" class="mt-1 text-[11px] font-medium text-taupe-500 hidden"></p>
                            <div id="createGalleryPreviewGrid" class="hidden mt-2 grid grid-cols-3 gap-2"></div>
                            <x-input-error :messages="$errors->get('gallery')" class="mt-1.5" />
                            <x-input-error :messages="$errors->get('gallery.*')" class="mt-1" />
                        </div>
                    </div>

                    @if($errors->any())
                        <div class="px-4 py-3 rounded-xl bg-danger-50 border border-danger-200 text-xs text-danger-800 flex items-start gap-2">
                            <x-icon name="alert-circle" class="w-4 h-4 text-danger-600 shrink-0 mt-0.5" />
                            <span>Some fields need attention. Please check the highlighted errors above before submitting.</span>
                        </div>
                    @endif

                    <div class="flex flex-wrap items-center justify-end gap-3 pt-3 border-t border-beige-100">
                        <a href="{{ route('owner.dashboard') }}" class="qs-btn-cream px-5 py-2.5 rounded-full text-sm">Cancel</a>
                        <button type="submit" name="save_draft" value="1" class="qs-btn-cream px-5 py-2.5 rounded-full text-sm">
                            Save as Draft
                        </button>
                        <button type="submit" class="qs-shine qs-btn-gold px-6 py-2.5 rounded-full text-sm shadow-sm">
                            Publish Boarding House
                        </button>
                    </div>
                </form>
            </div>

            {{-- Live Marketplace Card Preview --}}
            <aside class="lg:col-span-5 lg:sticky lg:top-24 space-y-3">
                <div class="flex items-center justify-between text-xs font-bold uppercase tracking-wider text-gold-700">
                    <span>Live Card Preview</span>
                    <span class="px-2.5 py-0.5 rounded-full bg-gold-50 border border-gold-200 text-charcoal-900">Updates Live</span>
                </div>
                <div class="qs-card overflow-hidden shadow-elevated">
                    <div class="relative aspect-[16/10] bg-charcoal-900">
                        <img id="createLivePreviewImg" src="/images/properties/studio-bgc.jpg" alt="Listing cover preview" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-charcoal-950/60 via-transparent to-transparent"></div>
                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-white/95 text-xs font-semibold text-charcoal-900 shadow-sm capitalize" x-text="status"></span>
                        <div class="absolute bottom-3 left-3 right-3 flex items-end justify-between text-white">
                            <span class="px-2.5 py-1 rounded-lg bg-charcoal-950/80 text-xs font-medium" x-text="type || 'Single Room'"></span>
                            <span class="font-mono font-bold text-base bg-white text-charcoal-900 px-3 py-1 rounded-full shadow" x-text="'₱' + Number(price || 0).toLocaleString() + '/mo'"></span>
                        </div>
                    </div>
                    <div class="p-5 space-y-2">
                        <h2 class="font-bold text-lg text-charcoal-900" x-text="title || 'Your Boarding House Title'"></h2>
                        <p class="text-sm text-taupe-500" x-text="(city || 'Calapan City') + ', Mindoro • Exact street unlocked for members'"></p>
                    </div>
                </div>
            </aside>
        </div>
    </div>
@endsection
