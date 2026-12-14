@extends('layouts.renter')

@section('title', 'Saved Listings — QuickStay')
@section('page-title', 'Saved Boarding Houses')

@section('content')
<div class="space-y-6">
    @if($properties->isEmpty())
        <div class="qs-card p-10 text-center space-y-3">
            <x-icon name="heart" class="w-8 h-8 text-gold-600 mx-auto" />
            <h2 class="text-lg font-bold text-charcoal-900">No saved boarding houses yet</h2>
            <p class="text-sm text-taupe-500">Tap the heart icon on any Mindoro boarding house to bookmark and compare rooms later.</p>
            <div>
                <a href="{{ route('renter.dashboard') }}" class="qs-btn-gold px-5 py-2.5 rounded-full text-sm inline-flex items-center gap-2">
                    <span>Explore Listings</span>
                </a>
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($properties as $property)
                <x-property-card :property="$property" :guestLimited="false" />
            @endforeach
        </div>
    @endif
</div>
@endsection
