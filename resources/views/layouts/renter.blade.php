@extends('layouts.workspace')

@section('sidebar-links')
    @php
        $linkCls = fn ($active) => $active
            ? 'flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold bg-white text-charcoal-900 border border-gold-300 shadow-sm'
            : 'flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-charcoal-700 hover:bg-white/70 hover:text-charcoal-900 transition';
        $renterUnread = \App\Models\Message::where('receiver_id', auth()->id())->where('is_read', false)->count();
    @endphp

    <a href="{{ route('renter.dashboard') }}" class="{{ $linkCls(request()->routeIs('renter.dashboard') || request()->routeIs('renter.properties.*')) }}" @if(request()->routeIs('renter.dashboard') || request()->routeIs('renter.properties.*')) aria-current="page" @endif>
        <span class="flex items-center gap-3">
            <x-icon name="search" class="w-4 h-4 {{ (request()->routeIs('renter.dashboard') || request()->routeIs('renter.properties.*')) ? 'text-gold-600' : 'text-taupe-500' }}" />
            <span>Explore Stays</span>
        </span>
    </a>

    <a href="{{ route('renter.dashboard', ['saved' => 1]) }}" class="{{ $linkCls(request()->query('saved') === '1') }}">
        <span class="flex items-center gap-3">
            <x-icon name="heart" class="w-4 h-4 text-gold-600" />
            <span>Saved Favorites</span>
        </span>
        <span data-saved-count class="px-2 py-0.5 rounded-full text-xs font-bold bg-cream-100 text-charcoal-800 border border-beige-200">0</span>
    </a>

    <a href="{{ route('renter.messages.index') }}" class="{{ $linkCls(request()->routeIs('renter.messages.*') || request()->routeIs('messages.*')) }}" @if(request()->routeIs('renter.messages.*') || request()->routeIs('messages.*')) aria-current="page" @endif>
        <span class="flex items-center gap-3">
            <x-icon name="message-circle" class="w-4 h-4 {{ (request()->routeIs('renter.messages.*') || request()->routeIs('messages.*')) ? 'text-gold-600' : 'text-taupe-500' }}" />
            <span>Messages</span>
        </span>
        @if($renterUnread > 0)
            <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-gold-400 text-charcoal-900">{{ $renterUnread }}</span>
        @endif
    </a>

    <a href="{{ route('renter.profile.edit') }}" class="{{ $linkCls(request()->routeIs('renter.profile.*')) }}" @if(request()->routeIs('renter.profile.*')) aria-current="page" @endif>
        <span class="flex items-center gap-3">
            <x-icon name="user" class="w-4 h-4 {{ request()->routeIs('renter.profile.*') ? 'text-gold-600' : 'text-taupe-500' }}" />
            <span>My Profile</span>
        </span>
    </a>
@endsection

@section('mobile-dock')
    @php
        $renterUnread = \App\Models\Message::where('receiver_id', auth()->id())->where('is_read', false)->count();
    @endphp
    <nav data-mobile-dock aria-label="Renter bottom navigation" class="lg:hidden qs-mobile-dock grid grid-cols-5 gap-1">
        <a href="{{ route('home') }}" class="qs-dock-item" data-active="false">
            <x-icon name="home" class="w-5 h-5" />
            <span>Home</span>
        </a>
        <a href="{{ route('renter.dashboard') }}" class="qs-dock-item" data-active="{{ (request()->routeIs('renter.dashboard') && request()->query('saved') !== '1' || request()->routeIs('renter.properties.*')) ? 'true' : 'false' }}" @if(request()->routeIs('renter.dashboard') || request()->routeIs('renter.properties.*')) aria-current="page" @endif>
            <x-icon name="search" class="w-5 h-5" />
            <span>Search</span>
        </a>
        <a href="{{ route('renter.dashboard', ['saved' => 1]) }}" class="qs-dock-item" data-active="{{ request()->query('saved') === '1' ? 'true' : 'false' }}">
            <x-icon name="heart" class="w-5 h-5" />
            <span>Favorites</span>
        </a>
        <a href="{{ route('renter.messages.index') }}" class="qs-dock-item relative" data-active="{{ (request()->routeIs('renter.messages.*') || request()->routeIs('messages.*')) ? 'true' : 'false' }}" @if(request()->routeIs('renter.messages.*')) aria-current="page" @endif>
            <x-icon name="bell" class="w-5 h-5" />
            <span>Inbox</span>
            @if($renterUnread > 0)
                <span class="absolute top-1 right-3 px-1.5 min-w-[16px] h-4 rounded-full bg-gold-500 text-charcoal-900 text-[10px] font-bold flex items-center justify-center">{{ $renterUnread }}</span>
            @endif
        </a>
        <a href="{{ route('renter.profile.edit') }}" class="qs-dock-item" data-active="{{ request()->routeIs('renter.profile.*') ? 'true' : 'false' }}" @if(request()->routeIs('renter.profile.*')) aria-current="page" @endif>
            <x-icon name="user" class="w-5 h-5" />
            <span>Account</span>
        </a>
    </nav>
@endsection
