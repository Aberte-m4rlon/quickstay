@extends('layouts.app')

@section('title', 'Page Not Found — QuickStay')

@section('content')
<div class="max-w-xl mx-auto px-4 py-20 text-center">
    <div class="qs-card p-10 space-y-4">
        <div class="inline-flex px-3 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-900 font-mono text-sm font-bold">404</div>
        <h1 class="text-3xl font-bold text-forest-900">We couldn't find that page</h1>
        <p class="text-sm text-slate-600">The stay listing or link you requested may have moved or been removed.</p>
        <div class="pt-3 flex justify-center gap-3">
            <a href="{{ route('home') }}" class="px-5 py-2.5 rounded-xl bg-forest-700 hover:bg-forest-800 text-white text-sm font-semibold transition">
                Back to Explore
            </a>
        </div>
    </div>
</div>
@endsection
