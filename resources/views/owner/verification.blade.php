@extends('layouts.owner')

@section('title', 'Owner Identity & Business Verification — QuickStay')
@section('page-title', 'Owner Verification')

@section('content')
<div class="max-w-3xl space-y-6">
    <div class="qs-card p-6 space-y-3">
        <div class="flex items-center justify-between gap-3 flex-wrap">
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-taupe-500">Verification Status</div>
                <h2 class="font-display text-xl font-extrabold text-charcoal-900 mt-1">{{ $owner->name }}</h2>
            </div>
            <x-status-badge :type="$owner->is_verified ? 'verified' : ($verification?->status ?? 'pending')" />
        </div>
        @if($verification?->rejection_reason)
            <div class="p-3.5 rounded-xl bg-danger-50 border border-danger-200 text-xs text-danger-800">
                <strong>Admin Note:</strong> {{ $verification->rejection_reason }}
            </div>
        @endif
    </div>

    <form method="POST" action="{{ route('owner.verification.submit') }}" enctype="multipart/form-data" class="qs-card p-6 sm:p-8 space-y-4">
        @csrf
        <h3 class="font-bold text-base text-charcoal-900">Submit / Update Landlord Verification Credentials</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Boarding House / Trade Name</label>
                <input type="text" name="business_name" required value="{{ old('business_name', $verification?->business_name ?? ($owner->name . ' Boarding House')) }}" class="qs-input">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Government ID Type</label>
                <select name="government_id_type" class="qs-input" required>
                    @foreach(['PhilSys National ID', 'Driver\'s License', 'Passport', 'UMID', 'PRC / Postal ID'] as $idType)
                        <option value="{{ $idType }}" @selected(($verification?->government_id_type ?? '') === $idType)>{{ $idType }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">ID Reference Number</label>
                <input type="text" name="government_id_number" required value="{{ old('government_id_number', $verification?->government_id_number) }}" placeholder="e.g. UMID-0012-4490" class="qs-input">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Upload Valid ID / Clearance (Image)</label>
                <input type="file" name="document" accept="image/*" data-image-optimize data-max-dimension="1600" data-max-kb="650" class="qs-input text-xs">
            </div>
        </div>
        <div>
            <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Mindoro Boarding House Address</label>
            <input type="text" name="business_address" required value="{{ old('business_address', $verification?->business_address ?? $owner->address) }}" class="qs-input">
        </div>
        <button type="submit" class="qs-btn-gold px-6 py-2.5 rounded-full text-sm">Submit Verification Documents</button>
    </form>
</div>
@endsection
