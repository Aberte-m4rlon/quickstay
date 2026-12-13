@extends('layouts.workspace')

@section('sidebar-links')
    @php
        $linkCls = fn ($active) => $active
            ? 'flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold bg-forest-700 text-white shadow-sm'
            : 'flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-forest-200 hover:bg-forest-900 hover:text-white transition';
        $ownerUnread = \App\Models\Message::where('receiver_id', auth()->id())->where('is_read', false)->count();
    @endphp

    <a href="{{ route('owner.dashboard') }}" class="{{ $linkCls(request()->routeIs('owner.dashboard')) }}" @if(request()->routeIs('owner.dashboard')) aria-current="page" @endif>
        <span class="flex items-center gap-3">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5.5v-6h-5v6H4a1 1 0 01-1-1v-9.5z" />
            </svg>
            <span>My Properties</span>
        </span>
    </a>

    <a href="{{ route('owner.properties.create') }}" class="{{ $linkCls(request()->routeIs('owner.properties.create')) }}" @if(request()->routeIs('owner.properties.create')) aria-current="page" @endif>
        <span class="flex items-center gap-3">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span>Add Property</span>
        </span>
    </a>

    <a href="{{ route('owner.messages.index') }}" class="{{ $linkCls(request()->routeIs('owner.messages.*')) }}" @if(request()->routeIs('owner.messages.*')) aria-current="page" @endif>
        <span class="flex items-center gap-3">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
            </svg>
            <span>Messages</span>
        </span>
        @if($ownerUnread > 0)
            <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-amber-400 text-forest-950">{{ $ownerUnread }}</span>
        @endif
    </a>

    <a href="{{ route('owner.profile.edit') }}" class="{{ $linkCls(request()->routeIs('owner.profile.*')) }}" @if(request()->routeIs('owner.profile.*')) aria-current="page" @endif>
        <span class="flex items-center gap-3">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A11.963 11.963 0 0112 15c2.21 0 4.27.597 6.121 1.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <span>Host Profile</span>
        </span>
    </a>
@endsection
