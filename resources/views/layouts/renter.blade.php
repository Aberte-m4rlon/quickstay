@extends('layouts.workspace')

@section('sidebar-links')
    @php
        $linkCls = fn ($active) => $active
            ? 'flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold bg-forest-700 text-white shadow-sm'
            : 'flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-forest-200 hover:bg-forest-900 hover:text-white transition';
        $renterUnread = \App\Models\Message::where('receiver_id', auth()->id())->where('is_read', false)->count();
    @endphp

    <a href="{{ route('renter.dashboard') }}" class="{{ $linkCls(request()->routeIs('renter.dashboard') || request()->routeIs('renter.properties.*')) }}" @if(request()->routeIs('renter.dashboard')) aria-current="page" @endif>
        <span class="flex items-center gap-3">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
            </svg>
            <span>Explore Stays</span>
        </span>
    </a>

    <a href="{{ route('renter.messages.index') }}" class="{{ $linkCls(request()->routeIs('renter.messages.*') || request()->routeIs('messages.*')) }}" @if(request()->routeIs('renter.messages.*')) aria-current="page" @endif>
        <span class="flex items-center gap-3">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
            </svg>
            <span>Messages</span>
        </span>
        @if($renterUnread > 0)
            <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-amber-400 text-forest-950">{{ $renterUnread }}</span>
        @endif
    </a>

    <a href="{{ route('renter.profile.edit') }}" class="{{ $linkCls(request()->routeIs('renter.profile.*')) }}" @if(request()->routeIs('renter.profile.*')) aria-current="page" @endif>
        <span class="flex items-center gap-3">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A11.963 11.963 0 0112 15c2.21 0 4.27.597 6.121 1.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <span>My Profile</span>
        </span>
    </a>
@endsection
