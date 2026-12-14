@extends('layouts.renter')

@section('title', 'Tenant Account Settings — QuickStay')
@section('page-title', 'Tenant Settings')

@section('content')
<div class="max-w-2xl space-y-6">
    <form method="POST" action="{{ route('tenant.settings.update') }}" class="qs-card p-6 sm:p-8 space-y-4">
        @csrf
        @method('PATCH')
        <h2 class="font-bold text-lg text-charcoal-900">Emergency Contact &amp; School / Work Details</h2>
        <p class="text-xs text-taupe-500">Used automatically when submitting Mindoro boarding house applications.</p>

        <div>
            <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Mobile Number</label>
            <input type="text" name="phone" value="{{ old('phone', $user->phone ?: $user->contact_number) }}" class="qs-input">
        </div>
        <div>
            <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">School or Workplace in Mindoro</label>
            <input type="text" name="school_or_workplace" value="{{ old('school_or_workplace', $user->school_or_workplace) }}" placeholder="e.g. DWCC Calapan / OMSC San Jose / Provincial Capitol" class="qs-input">
        </div>
        <div>
            <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Emergency Guardian Contact</label>
            <input type="text" name="emergency_contact" value="{{ old('emergency_contact', $user->emergency_contact) }}" placeholder="Name & phone number" class="qs-input">
        </div>
        <div>
            <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Home Hometown Address</label>
            <input type="text" name="address" value="{{ old('address', $user->address) }}" class="qs-input">
        </div>

        <button type="submit" class="qs-btn-gold px-6 py-2.5 rounded-full text-sm">Save Tenant Settings</button>
    </form>
</div>
@endsection
