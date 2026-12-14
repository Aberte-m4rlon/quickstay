@extends('layouts.app')

@section('title', 'Dashboard — MindoroStay')

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="qs-card p-6 sm:p-8 space-y-4">
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-cream-100 border border-beige-200 text-xs font-bold uppercase tracking-wider text-gold-700">
                Account Active
            </span>
            <h1 class="font-display text-2xl font-extrabold text-charcoal-900">Welcome to MindoroStay</h1>
            <p class="text-sm text-taupe-500">You're signed in. Open your role workspace below.</p>
            <div class="pt-2">
                <a href="{{ route('dashboard') }}" class="qs-btn-gold inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-sm">
                    <span>Open Workspace</span>
                    <x-icon name="arrow-right" class="w-4 h-4" />
                </a>
            </div>
        </div>
    </div>
@endsection
