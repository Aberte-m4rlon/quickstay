@extends('layouts.admin')

@section('title', 'Admin Profile — QuickStay')
@section('page-title', 'Admin Profile')

@section('content')
    <div class="max-w-2xl">
        <div class="qs-card p-6 sm:p-8 space-y-6">
            <div class="flex items-center gap-4">
                @if($user->avatar_url)
                    <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-16 h-16 rounded-full object-cover border-2 border-white shadow shrink-0">
                @else
                    <div class="w-16 h-16 rounded-full bg-forest-800 text-white text-xl font-bold flex items-center justify-center shadow shrink-0">
                        {{ $user->initials }}
                    </div>
                @endif
                <div class="min-w-0">
                    <h1 class="text-2xl font-bold text-forest-900 truncate">{{ $user->name }}</h1>
                    <p class="text-sm text-slate-600 truncate">{{ $user->email }}</p>
                </div>
            </div>

            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4 border-t border-slate-100">
                <div class="p-4 rounded-xl bg-ivory-100">
                    <dt class="text-xs font-semibold uppercase text-slate-500">Role</dt>
                    <dd class="text-base font-bold text-forest-900 capitalize mt-0.5">{{ $user->role ?? 'admin' }}</dd>
                </div>
                <div class="p-4 rounded-xl bg-ivory-100">
                    <dt class="text-xs font-semibold uppercase text-slate-500">Phone</dt>
                    <dd class="text-base font-bold text-forest-900 mt-0.5">{{ $user->phone ?: 'Not set' }}</dd>
                </div>
                <div class="sm:col-span-2 p-4 rounded-xl bg-ivory-100">
                    <dt class="text-xs font-semibold uppercase text-slate-500">Office / Address</dt>
                    <dd class="text-base font-semibold text-forest-900 mt-0.5">{{ $user->address ?: 'Not set' }}</dd>
                </div>
            </dl>

            <div class="flex justify-end pt-2">
                <a href="{{ route('admin.settings') }}" class="qs-shine inline-flex items-center justify-center min-h-[44px] px-6 py-2.5 rounded-xl bg-forest-700 hover:bg-forest-800 text-white text-sm font-semibold shadow-sm transition active:scale-95">
                    Edit Account Settings
                </a>
            </div>
        </div>
    </div>
@endsection
