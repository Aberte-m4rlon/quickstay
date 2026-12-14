@extends('layouts.admin')

@section('title', 'Admin Profile — MindoroStay')
@section('page-title', 'Admin Profile')

@section('content')
    <div class="max-w-2xl space-y-5">
        {{-- Account Navigation Tabs --}}
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.profile') }}" class="px-4 py-2 rounded-full text-xs font-bold bg-charcoal-900 text-ivory-100">
                Profile Overview
            </a>
            <a href="{{ route('admin.settings') }}" class="px-4 py-2 rounded-full text-xs font-semibold border border-beige-200 bg-white text-charcoal-900 hover:bg-cream-100">
                Account Settings
            </a>
        </div>

        <div class="qs-card p-6 sm:p-8 space-y-6">
            <div class="flex items-center gap-4">
                @if($user->avatar_url)
                    <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-16 h-16 rounded-full object-cover border-2 border-white shadow shrink-0">
                @else
                    <div class="w-16 h-16 rounded-full bg-charcoal-900 text-gold-400 text-xl font-bold flex items-center justify-center shadow shrink-0">
                        {{ $user->initials }}
                    </div>
                @endif
                <div class="min-w-0">
                    <h1 class="font-display text-2xl font-extrabold text-charcoal-900 truncate">{{ $user->name }}</h1>
                    <p class="text-sm text-taupe-500 truncate">{{ $user->email }}</p>
                </div>
            </div>

            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4 border-t border-beige-100">
                <div class="p-4 rounded-xl bg-ivory-100 border border-beige-200">
                    <dt class="text-xs font-bold uppercase text-taupe-500">Role</dt>
                    <dd class="text-base font-bold text-charcoal-900 capitalize mt-0.5">{{ $user->role ?? 'admin' }}</dd>
                </div>
                <div class="p-4 rounded-xl bg-ivory-100 border border-beige-200">
                    <dt class="text-xs font-bold uppercase text-taupe-500">Phone</dt>
                    <dd class="text-base font-bold text-charcoal-900 mt-0.5">{{ $user->phone ?: 'Not set' }}</dd>
                </div>
                <div class="sm:col-span-2 p-4 rounded-xl bg-ivory-100 border border-beige-200">
                    <dt class="text-xs font-bold uppercase text-taupe-500">Office / Address</dt>
                    <dd class="text-base font-semibold text-charcoal-900 mt-0.5">{{ $user->address ?: 'Not set' }}</dd>
                </div>
            </dl>

            <div class="flex justify-end pt-2 border-t border-beige-100">
                <a href="{{ route('admin.settings') }}" class="qs-shine qs-btn-gold inline-flex items-center justify-center min-h-[44px] px-6 py-2.5 rounded-full text-sm shadow-sm">
                    Edit Account Settings
                </a>
            </div>
        </div>
    </div>
@endsection
