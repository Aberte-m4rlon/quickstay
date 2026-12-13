@extends('layouts.owner')

@section('title', 'Add Property — QuickStay Owner')
@section('page-title', 'Add New Property')

@section('content')
    @php
        $amenityOptions = ['Wi-Fi 200Mbps', 'Air Conditioning', 'En-suite Bath', 'Work Desk', 'Kitchenette', 'Laundry Area', '24/7 Security', 'CCTV', 'Balcony', 'Study Lounge'];
    @endphp

    <div
        x-data="{
            title: @js(old('title', 'Sunlit Studio Suite')),
            type: @js(old('property_type', 'Studio')),
            city: @js(old('city', 'Makati')),
            price: @js(old('price', 12500)),
            status: @js(old('status', 'available'))
        }"
        class="space-y-6"
    >
        <div class="flex items-center justify-between">
            <a href="{{ route('owner.dashboard') }}" class="text-sm font-semibold text-forest-700 hover:text-forest-900">← Back to Portfolio</a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-7 qs-card p-6 sm:p-8 space-y-6">
                <div>
                    <h1 class="text-2xl font-bold text-forest-900">List a New Property</h1>
                    <p class="text-sm text-slate-600 mt-1">Provide clear details and high-quality photos so renters can evaluate your stay confidently.</p>
                </div>

                <form action="{{ route('owner.properties.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label for="title" class="block text-sm font-semibold text-forest-900 mb-1.5">Property Title</label>
                            <input id="title" type="text" name="title" x-model="title" value="{{ old('title') }}" required placeholder="e.g., Uptown Parkview Sunlit Studio"
                                class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-forest-900 focus:border-forest-600 focus:ring-forest-600">
                        </div>

                        <div>
                            <label for="property_type" class="block text-sm font-semibold text-forest-900 mb-1.5">Property Type</label>
                            <select id="property_type" name="property_type" x-model="type" class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-forest-900">
                                @foreach(['Studio', 'Co-Living Suite', 'Apartment', 'Loft', 'Dormitory', 'Private Room'] as $ptype)
                                    <option value="{{ $ptype }}" @selected(old('property_type') === $ptype)>{{ $ptype }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="city" class="block text-sm font-semibold text-forest-900 mb-1.5">City / District</label>
                            <input id="city" type="text" name="city" x-model="city" value="{{ old('city') }}" placeholder="e.g., Taguig, Makati, Quezon City"
                                class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-forest-900">
                        </div>
                    </div>

                    <div>
                        <label for="address" class="block text-sm font-semibold text-forest-900 mb-1.5">Full Street Address</label>
                        <input id="address" type="text" name="address" value="{{ old('address') }}" required placeholder="Street, Barangay, City"
                            class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-forest-900">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                        <div class="sm:col-span-2">
                            <label for="price" class="block text-sm font-semibold text-forest-900 mb-1.5">Monthly Rate (₱)</label>
                            <input id="price" type="number" name="price" x-model.number="price" step="0.01" min="0" value="{{ old('price') }}" required placeholder="12500"
                                class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-mono text-forest-900">
                        </div>

                        <div>
                            <label for="capacity" class="block text-sm font-semibold text-forest-900 mb-1.5">Capacity</label>
                            <input id="capacity" type="number" name="capacity" min="1" value="{{ old('capacity', 2) }}"
                                class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-forest-900">
                        </div>

                        <div>
                            <label for="available_rooms" class="block text-sm font-semibold text-forest-900 mb-1.5">Open Slots</label>
                            <input id="available_rooms" type="number" name="available_rooms" min="0" value="{{ old('available_rooms', 1) }}"
                                class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-forest-900">
                        </div>
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-semibold text-forest-900 mb-1.5">Availability Status</label>
                        <select id="status" name="status" x-model="status" required class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-forest-900">
                            <option value="available" @selected(old('status') === 'available')>Available</option>
                            <option value="partial" @selected(old('status') === 'partial')>Partial Slots</option>
                            <option value="full" @selected(old('status') === 'full')>Full</option>
                        </select>
                    </div>

                    <fieldset>
                        <legend class="block text-sm font-semibold text-forest-900 mb-2">Included Amenities</legend>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                            @foreach($amenityOptions as $amenity)
                                <label class="flex items-center gap-2 px-3 py-2 rounded-xl border border-slate-200 bg-ivory-100 text-xs font-medium text-forest-900 cursor-pointer hover:bg-forest-50 has-[:checked]:border-forest-600 has-[:checked]:bg-forest-50 transition active:scale-95">
                                    <input type="checkbox" name="amenities[]" value="{{ $amenity }}" @checked(in_array($amenity, old('amenities', []))) class="rounded border-slate-300 text-forest-700 focus:ring-forest-600">
                                    <span>{{ $amenity }}</span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>

                    <div>
                        <label for="description" class="block text-sm font-semibold text-forest-900 mb-1.5">Description</label>
                        <textarea id="description" name="description" rows="4" placeholder="Describe natural lighting, nearby transit, inclusions..."
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-forest-900">{{ old('description') }}</textarea>
                    </div>

                    <div>
                        <label for="rules" class="block text-sm font-semibold text-forest-900 mb-1.5">House Rules & Terms (optional)</label>
                        <textarea id="rules" name="rules" rows="2" placeholder="Quiet hours, visitor policy, minimum stay..."
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-forest-900">{{ old('rules') }}</textarea>
                    </div>

                    <div>
                        <label for="image" class="block text-sm font-semibold text-forest-900 mb-1.5">Cover Photo (JPG, PNG, WEBP)</label>
                        <input id="image" type="file" name="image" accept="image/*" data-image-preview-input="createLivePreviewImg"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-ivory-100 text-xs text-slate-700 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-forest-700 file:text-white hover:file:bg-forest-800">
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                        <a href="{{ route('owner.dashboard') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-700 hover:bg-slate-50">Cancel</a>
                        <button type="submit" class="qs-shine px-6 py-2.5 rounded-xl bg-forest-700 hover:bg-forest-800 text-white text-sm font-semibold shadow-sm transition active:scale-95">
                            Publish Property
                        </button>
                    </div>
                </form>
            </div>

            {{-- Live Marketplace Card Preview --}}
            <aside class="lg:col-span-5 lg:sticky lg:top-24 space-y-3">
                <div class="flex items-center justify-between text-xs font-bold uppercase tracking-wider text-forest-700">
                    <span>Live Card Preview</span>
                    <span class="px-2 py-0.5 rounded-full bg-forest-50 border border-forest-200 text-forest-800">Updates Live</span>
                </div>
                <div class="qs-card overflow-hidden shadow-elevated">
                    <div class="relative aspect-[16/10] bg-forest-900">
                        <img id="createLivePreviewImg" src="/images/properties/studio-bgc.jpg" alt="Listing cover preview" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-forest-950/65 via-transparent to-transparent"></div>
                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-white/95 text-xs font-semibold text-forest-900 shadow-sm capitalize" x-text="status"></span>
                        <div class="absolute bottom-3 left-3 right-3 flex items-end justify-between text-white">
                            <span class="px-2.5 py-1 rounded-lg bg-forest-950/75 text-xs font-medium" x-text="type || 'Studio'"></span>
                            <span class="font-mono font-bold text-base bg-white text-forest-900 px-3 py-1 rounded-lg shadow" x-text="'₱' + Number(price || 0).toLocaleString() + '/mo'"></span>
                        </div>
                    </div>
                    <div class="p-5 space-y-2">
                        <h2 class="font-bold text-lg text-forest-900" x-text="title || 'Your Stay Title'"></h2>
                        <p class="text-sm text-slate-600" x-text="(city || 'City') + ' • Exact street unlocked for members'"></p>
                    </div>
                </div>
            </aside>
        </div>
    </div>
@endsection
