@extends('layouts.workspace')

@section('sidebar-links')
    @php
        $linkCls = fn ($active) => $active
            ? 'flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold bg-white text-charcoal-900 border border-gold-300 shadow-sm'
            : 'flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-charcoal-700 hover:bg-white/70 hover:text-charcoal-900 transition';
        $ownerUnread = \App\Models\Message::where('receiver_id', auth()->id())->where('is_read', false)->count();
    @endphp

    <a href="{{ route('owner.dashboard') }}" class="{{ $linkCls(request()->routeIs('owner.dashboard')) }}" @if(request()->routeIs('owner.dashboard')) aria-current="page" @endif>
        <span class="flex items-center gap-3">
            <x-icon name="building-2" class="w-4 h-4 {{ request()->routeIs('owner.dashboard') ? 'text-gold-600' : 'text-taupe-500' }}" />
            <span>My Boarding Houses</span>
        </span>
    </a>

    <a href="{{ route('owner.properties.create') }}" class="{{ $linkCls(request()->routeIs('owner.properties.create')) }}" @if(request()->routeIs('owner.properties.create')) aria-current="page" @endif>
        <span class="flex items-center gap-3">
            <x-icon name="plus" class="w-4 h-4 {{ request()->routeIs('owner.properties.create') ? 'text-gold-600' : 'text-taupe-500' }}" />
            <span>Add Boarding House</span>
        </span>
    </a>

    <a href="{{ route('owner.dashboard') }}#owner-inquiries" class="{{ $linkCls(false) }}">
        <span class="flex items-center gap-3">
            <x-icon name="calendar" class="w-4 h-4 text-taupe-500" />
            <span>Inquiries</span>
        </span>
    </a>

    <a href="{{ route('owner.messages.index') }}" class="{{ $linkCls(request()->routeIs('owner.messages.*')) }}" @if(request()->routeIs('owner.messages.*')) aria-current="page" @endif>
        <span class="flex items-center gap-3">
            <x-icon name="message-circle" class="w-4 h-4 {{ request()->routeIs('owner.messages.*') ? 'text-gold-600' : 'text-taupe-500' }}" />
            <span>Messages</span>
        </span>
        @if($ownerUnread > 0)
            <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-gold-400 text-charcoal-900">{{ $ownerUnread }}</span>
        @endif
    </a>

    <a href="{{ route('owner.profile.edit') }}" class="{{ $linkCls(request()->routeIs('owner.profile.*')) }}" @if(request()->routeIs('owner.profile.*')) aria-current="page" @endif>
        <span class="flex items-center gap-3">
            <x-icon name="user" class="w-4 h-4 {{ request()->routeIs('owner.profile.*') ? 'text-gold-600' : 'text-taupe-500' }}" />
            <span>Host Profile</span>
        </span>
    </a>
@endsection

@section('mobile-dock')
    @php
        $ownerUnread = \App\Models\Message::where('receiver_id', auth()->id())->where('is_read', false)->count();
    @endphp
    <nav data-mobile-dock aria-label="Owner bottom navigation" class="lg:hidden qs-mobile-dock grid grid-cols-5 gap-1">
        <a href="{{ route('owner.dashboard') }}" class="qs-dock-item" data-active="{{ request()->routeIs('owner.dashboard') ? 'true' : 'false' }}" @if(request()->routeIs('owner.dashboard')) aria-current="page" @endif>
            <x-icon name="building-2" class="w-5 h-5" />
            <span>Listings</span>
        </a>
        <a href="{{ route('owner.properties.create') }}" class="qs-dock-item" data-active="{{ request()->routeIs('owner.properties.create') ? 'true' : 'false' }}" @if(request()->routeIs('owner.properties.create')) aria-current="page" @endif>
            <x-icon name="plus" class="w-5 h-5 text-gold-600" />
            <span>Add House</span>
        </a>
        <a href="{{ route('owner.dashboard') }}#owner-inquiries" class="qs-dock-item" data-active="false">
            <x-icon name="calendar" class="w-5 h-5" />
            <span>Inquiries</span>
        </a>
        <a href="{{ route('owner.messages.index') }}" class="qs-dock-item relative" data-active="{{ request()->routeIs('owner.messages.*') ? 'true' : 'false' }}" @if(request()->routeIs('owner.messages.*')) aria-current="page" @endif>
            <x-icon name="message-circle" class="w-5 h-5" />
            <span>Inbox</span>
            @if($ownerUnread > 0)
                <span class="absolute top-1 right-3 px-1.5 min-w-[16px] h-4 rounded-full bg-gold-500 text-charcoal-900 text-[10px] font-bold flex items-center justify-center">{{ $ownerUnread }}</span>
            @endif
        </a>
        <a href="{{ route('owner.profile.edit') }}" class="qs-dock-item" data-active="{{ request()->routeIs('owner.profile.*') ? 'true' : 'false' }}" @if(request()->routeIs('owner.profile.*')) aria-current="page" @endif>
            <x-icon name="user" class="w-5 h-5" />
            <span>Account</span>
        </a>
    </nav>
@endsection
