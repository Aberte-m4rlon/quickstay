@extends('layouts.app')

@section('title', 'Page Not Found — QuickStay')

@section('content')
<div class="max-w-xl mx-auto px-4 py-16 sm:py-20 text-center qs-hero-anim">
    <div class="qs-card qs-spotlight p-8 sm:p-10 space-y-5">
        <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-900 font-mono text-sm font-bold">
            <span class="qs-beacon bg-amber-500" aria-hidden="true"></span>
            <span>404 • Not Found</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold text-forest-900">We couldn't find that page</h1>
        <p class="text-sm text-slate-600 leading-relaxed">The stay listing or link you requested may have moved, expired, or requires verification access.</p>
        <div class="pt-3 flex flex-col sm:flex-row justify-center gap-3">
            <a href="{{ route('home') }}#featured-scroll" class="qs-shine px-5 py-2.5 rounded-xl bg-forest-700 hover:bg-forest-800 text-white text-sm font-semibold transition active:scale-95">
                Scroll Verified Stays
            </a>
            <button type="button" onclick="history.back()" class="px-5 py-2.5 rounded-xl border border-slate-200 hover:bg-ivory-100 text-forest-900 text-sm font-semibold transition active:scale-95">
                Go Back
            </button>
        </div>
    </div>
</div>
@endsection
