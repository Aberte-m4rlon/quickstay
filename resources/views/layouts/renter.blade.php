@extends('layouts.workspace')

@php
    $navUser = auth()->user();
    $renterUnreadCount = \App\Models\Message::where('receiver_id', $navUser->id)
        ->where('is_read', false)
        ->count();
    $savedTotalCount = count($navUser->favoriteIds());
    $linkCls = fn(bool $active) => $active
        ? 'flex items-center justify-between gap-2.5 px-3.5 py-2 rounded-xl bg-gold-500 text-charcoal-900 font-bold text-sm shadow-sm transition'
        : 'flex items-center justify-between gap-2.5 px-3.5 py-2 rounded-xl text-charcoal-800 hover:bg-white hover:shadow-sm font-medium text-sm transition';
@endphp

@section('sidebar-links')
    <a href="{{ route('tenant.dashboard') }}" class="{{ $linkCls(request()->routeIs('tenant.dashboard')) }}" @if(request()->routeIs('tenant.dashboard')) aria-current="page" @endif>
        <span class="flex items-center gap-2.5"><x-icon name="layout-dashboard" class="w-4 h-4" /><span>Tenant Dashboard</span></span>
    </a>
    <a href="{{ route('renter.dashboard') }}" class="{{ $linkCls((request()->routeIs('renter.dashboard') && request()->query('saved') !== '1') || request()->routeIs('renter.properties.*')) }}" @if((request()->routeIs('renter.dashboard') && request()->query('saved') !== '1') || request()->routeIs('renter.properties.*')) aria-current="page" @endif>
        <span class="flex items-center gap-2.5"><x-icon name="search" class="w-4 h-4" /><span>Browse &amp; Map</span></span>
    </a>
    <a href="{{ route('tenant.saved') }}" class="{{ $linkCls(request()->routeIs('tenant.saved') || request()->query('saved') === '1') }}" @if(request()->routeIs('tenant.saved') || request()->query('saved') === '1') aria-current="page" @endif>
        <span class="flex items-center gap-2.5"><x-icon name="heart" class="w-4 h-4" /><span>Saved Listings</span></span>
        <span data-saved-count class="inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-full text-[11px] font-bold bg-charcoal-900 text-gold-400">{{ $savedTotalCount }}</span>
    </a>
    <a href="{{ route('tenant.applications') }}" class="{{ $linkCls(request()->routeIs('tenant.applications*')) }}" @if(request()->routeIs('tenant.applications*')) aria-current="page" @endif>
        <span class="flex items-center gap-2.5"><x-icon name="clipboard-check" class="w-4 h-4" /><span>Applications</span></span>
    </a>
    <a href="{{ route('tenant.reservations') }}" class="{{ $linkCls(request()->routeIs('tenant.reservations*')) }}" @if(request()->routeIs('tenant.reservations*')) aria-current="page" @endif>
        <span class="flex items-center gap-2.5"><x-icon name="calendar" class="w-4 h-4" /><span>Reservations</span></span>
    </a>
    <a href="{{ route('tenant.contract') }}" class="{{ $linkCls(request()->routeIs('tenant.contract*')) }}" @if(request()->routeIs('tenant.contract*')) aria-current="page" @endif>
        <span class="flex items-center gap-2.5"><x-icon name="file-text" class="w-4 h-4" /><span>Active Stay &amp; Contract</span></span>
    </a>
    <a href="{{ route('tenant.payments') }}" class="{{ $linkCls(request()->routeIs('tenant.payments*') || request()->routeIs('tenant.invoices.*')) }}" @if(request()->routeIs('tenant.payments*') || request()->routeIs('tenant.invoices.*')) aria-current="page" @endif>
        <span class="flex items-center gap-2.5"><x-icon name="wallet" class="w-4 h-4" /><span>Invoices &amp; Rent</span></span>
    </a>
    <a href="{{ route('tenant.maintenance') }}" class="{{ $linkCls(request()->routeIs('tenant.maintenance*')) }}" @if(request()->routeIs('tenant.maintenance*')) aria-current="page" @endif>
        <span class="flex items-center gap-2.5"><x-icon name="wrench" class="w-4 h-4" /><span>Maintenance</span></span>
    </a>
    <a href="{{ route('renter.messages.index') }}" class="{{ $linkCls(request()->routeIs('renter.messages.*') || request()->routeIs('messages.*')) }}" @if(request()->routeIs('renter.messages.*') || request()->routeIs('messages.*')) aria-current="page" @endif>
        <span class="flex items-center gap-2.5"><x-icon name="message-square" class="w-4 h-4" /><span>Messages</span></span>
        @if($renterUnreadCount > 0)
            <span class="inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-full text-[11px] font-bold bg-charcoal-900 text-gold-400">{{ $renterUnreadCount }}</span>
        @endif
    </a>
    <a href="{{ route('notifications.index') }}" class="{{ $linkCls(request()->routeIs('notifications.*')) }}" @if(request()->routeIs('notifications.*')) aria-current="page" @endif>
        <span class="flex items-center gap-2.5"><x-icon name="bell" class="w-4 h-4" /><span>Notifications</span></span>
    </a>
    <a href="{{ route('tenant.support') }}" class="{{ $linkCls(request()->routeIs('tenant.support*')) }}" @if(request()->routeIs('tenant.support*')) aria-current="page" @endif>
        <span class="flex items-center gap-2.5"><x-icon name="headphones" class="w-4 h-4" /><span>Support</span></span>
    </a>
    <a href="{{ route('renter.profile.edit') }}" class="{{ $linkCls(request()->routeIs('renter.profile.*') || request()->routeIs('tenant.settings*')) }}" @if(request()->routeIs('renter.profile.*') || request()->routeIs('tenant.settings*')) aria-current="page" @endif>
        <span class="flex items-center gap-2.5"><x-icon name="user" class="w-4 h-4" /><span>Profile &amp; Settings</span></span>
    </a>
@endsection

@section('mobile-dock')
    <nav data-mobile-dock aria-label="Tenant mobile navigation" class="lg:hidden qs-mobile-dock grid grid-cols-5 gap-1">
        <a href="{{ route('tenant.dashboard') }}" class="qs-dock-item" data-active="{{ request()->routeIs('tenant.dashboard') ? 'true' : 'false' }}" @if(request()->routeIs('tenant.dashboard')) aria-current="page" @endif>
            <x-icon name="home" class="w-5 h-5" />
            <span>Home</span>
        </a>
        <a href="{{ route('renter.dashboard') }}" class="qs-dock-item" data-active="{{ request()->routeIs('renter.dashboard') || request()->routeIs('renter.properties.*') ? 'true' : 'false' }}" @if(request()->routeIs('renter.dashboard') || request()->routeIs('renter.properties.*')) aria-current="page" @endif>
            <x-icon name="search" class="w-5 h-5" />
            <span>Search</span>
        </a>
        <a href="{{ route('tenant.contract') }}" class="qs-dock-item" data-active="{{ request()->routeIs('tenant.contract*') || request()->routeIs('tenant.payments*') ? 'true' : 'false' }}" @if(request()->routeIs('tenant.contract*') || request()->routeIs('tenant.payments*')) aria-current="page" @endif>
            <x-icon name="file-text" class="w-5 h-5" />
            <span>Rental</span>
        </a>
        <a href="{{ route('renter.messages.index') }}" class="qs-dock-item relative" data-active="{{ (request()->routeIs('renter.messages.*') || request()->routeIs('messages.*')) ? 'true' : 'false' }}" @if(request()->routeIs('renter.messages.*') || request()->routeIs('messages.*')) aria-current="page" @endif>
            <x-icon name="message-square" class="w-5 h-5" />
            <span>Messages</span>
            @if($renterUnreadCount > 0)
                <span class="absolute top-1.5 right-3 w-2 h-2 rounded-full bg-gold-500"></span>
            @endif
        </a>
        <a href="{{ route('renter.profile.edit') }}" class="qs-dock-item" data-active="{{ request()->routeIs('renter.profile.*') ? 'true' : 'false' }}" @if(request()->routeIs('renter.profile.*')) aria-current="page" @endif>
            <x-icon name="user" class="w-5 h-5" />
            <span>Profile</span>
        </a>
    </nav>
@endsection
