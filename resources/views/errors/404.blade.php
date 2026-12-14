@extends('layouts.app')

@section('title', 'Page Not Found — MindoroStay')

@section('content')
<div class="max-w-xl mx-auto px-4 py-16 sm:py-20 text-center qs-hero-anim">
    <div class="qs-card qs-spotlight p-8 sm:p-10 space-y-5">
        <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-gold-50 border border-gold-200 text-charcoal-900 font-mono text-sm font-bold">
            <span class="qs-beacon bg-gold-500" aria-hidden="true"></span>
            <span>404 &bull; Not Found</span>
        </div>
        <h1 class="font-display text-2xl sm:text-3xl font-extrabold text-charcoal-900">We couldn't find that page</h1>
        <p class="text-sm text-taupe-500 leading-relaxed">The boarding house listing or link you requested may have moved, expired, or requires verification access.</p>
        <div class="pt-3 flex flex-col sm:flex-row justify-center gap-3">
            <a href="{{ route('home') }}#mindoro-map" class="qs-shine qs-btn-gold px-5 py-2.5 rounded-full text-sm inline-flex items-center justify-center gap-2">
                <x-icon name="map" class="w-4 h-4" />
                <span>Explore Mindoro Map</span>
            </a>
            <button type="button" onclick="history.back()" class="qs-btn-cream px-5 py-2.5 rounded-full text-sm">
                Go Back
            </button>
        </div>
    </div>
</div>
@endsection
