@extends('layouts.workspace')

@php
    $navUser = auth()->user();
    $ownerPropertyIds = \App\Models\Property::where('owner_id', $navUser->id)->pluck('id');
    $ownerUnreadCount = \App\Models\Message::whereIn('property_id', $ownerPropertyIds)
        ->where('receiver_id', $navUser->id)
        ->where('is_read', false)
        ->count();
    $pendingAppsCount = \App\Models\RentalApplication::whereIn('property_id', $ownerPropertyIds)->where('status', 'pending')->count();
    $linkCls = fn(bool $active) => $active
        ? 'flex items-center justify-between gap-2.5 px-3.5 py-2 rounded-xl bg-gold-500 text-charcoal-900 font-bold text-sm shadow-sm transition'
        : 'flex items-center justify-between gap-2.5 px-3.5 py-2 rounded-xl text-charcoal-800 hover:bg-white hover:shadow-sm font-medium text-sm transition';
@endphp

@section('sidebar-links')
    <a href="{{ route('owner.dashboard') }}" class="{{ $linkCls(request()->routeIs('owner.dashboard') || request()->routeIs('owner.properties.edit')) }}" @if(request()->routeIs('owner.dashboard') || request()->routeIs('owner.properties.edit')) aria-current="page" @endif>
        <span class="flex items-center gap-2.5"><x-icon name="layout-dashboard" class="w-4 h-4" /><span>Owner Dashboard</span></span>
    </a>
    <a href="{{ route('owner.properties.create') }}" class="{{ $linkCls(request()->routeIs('owner.properties.create')) }}" @if(request()->routeIs('owner.properties.create')) aria-current="page" @endif>
        <span class="flex items-center gap-2.5"><x-icon name="plus" class="w-4 h-4" /><span>Add Boarding House</span></span>
    </a>
    <a href="{{ route('owner.rooms.index') }}" class="{{ $linkCls(request()->routeIs('owner.rooms.*')) }}" @if(request()->routeIs('owner.rooms.*')) aria-current="page" @endif>
        <span class="flex items-center gap-2.5"><x-icon name="bed-double" class="w-4 h-4" /><span>Rooms &amp; Bedspaces</span></span>
    </a>
    <a href="{{ route('owner.applications.index') }}" class="{{ $linkCls(request()->routeIs('owner.applications.*')) }}" @if(request()->routeIs('owner.applications.*')) aria-current="page" @endif>
        <span class="flex items-center gap-2.5"><x-icon name="clipboard-check" class="w-4 h-4" /><span>Applications</span></span>
        @if($pendingAppsCount > 0)
            <span class="inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-full text-[11px] font-bold bg-charcoal-900 text-gold-400">{{ $pendingAppsCount }}</span>
        @endif
    </a>
    <a href="{{ route('owner.reservations.index') }}" class="{{ $linkCls(request()->routeIs('owner.reservations.*')) }}" @if(request()->routeIs('owner.reservations.*')) aria-current="page" @endif>
        <span class="flex items-center gap-2.5"><x-icon name="calendar" class="w-4 h-4" /><span>Reservations</span></span>
    </a>
    <a href="{{ route('owner.tenants.index') }}" class="{{ $linkCls(request()->routeIs('owner.tenants.*')) }}" @if(request()->routeIs('owner.tenants.*')) aria-current="page" @endif>
        <span class="flex items-center gap-2.5"><x-icon name="users" class="w-4 h-4" /><span>Tenants</span></span>
    </a>
    <a href="{{ route('owner.contracts.index') }}" class="{{ $linkCls(request()->routeIs('owner.contracts.*')) }}" @if(request()->routeIs('owner.contracts.*')) aria-current="page" @endif>
        <span class="flex items-center gap-2.5"><x-icon name="file-text" class="w-4 h-4" /><span>Contracts</span></span>
    </a>
    <a href="{{ route('owner.billing.index') }}" class="{{ $linkCls(request()->routeIs('owner.billing.*')) }}" @if(request()->routeIs('owner.billing.*')) aria-current="page" @endif>
        <span class="flex items-center gap-2.5"><x-icon name="wallet" class="w-4 h-4" /><span>Rent Collection</span></span>
    </a>
    <a href="{{ route('owner.expenses.index') }}" class="{{ $linkCls(request()->routeIs('owner.expenses.*')) }}" @if(request()->routeIs('owner.expenses.*')) aria-current="page" @endif>
        <span class="flex items-center gap-2.5"><x-icon name="receipt" class="w-4 h-4" /><span>Expenses</span></span>
    </a>
    <a href="{{ route('owner.maintenance.index') }}" class="{{ $linkCls(request()->routeIs('owner.maintenance.*')) }}" @if(request()->routeIs('owner.maintenance.*')) aria-current="page" @endif>
        <span class="flex items-center gap-2.5"><x-icon name="wrench" class="w-4 h-4" /><span>Maintenance</span></span>
    </a>
    <a href="{{ route('owner.reports.index') }}" class="{{ $linkCls(request()->routeIs('owner.reports.*')) }}" @if(request()->routeIs('owner.reports.*')) aria-current="page" @endif>
        <span class="flex items-center gap-2.5"><x-icon name="bar-chart-3" class="w-4 h-4" /><span>Reports</span></span>
    </a>
    <a href="{{ route('owner.messages.index') }}" class="{{ $linkCls(request()->routeIs('owner.messages.*')) }}" @if(request()->routeIs('owner.messages.*')) aria-current="page" @endif>
        <span class="flex items-center gap-2.5"><x-icon name="message-square" class="w-4 h-4" /><span>Messages</span></span>
        @if($ownerUnreadCount > 0)
            <span class="inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-full text-[11px] font-bold bg-charcoal-900 text-gold-400">{{ $ownerUnreadCount }}</span>
        @endif
    </a>
    <a href="{{ route('owner.verification') }}" class="{{ $linkCls(request()->routeIs('owner.verification')) }}" @if(request()->routeIs('owner.verification')) aria-current="page" @endif>
        <span class="flex items-center gap-2.5"><x-icon name="shield-check" class="w-4 h-4" /><span>Owner Verification</span></span>
    </a>
    <a href="{{ route('owner.settings') }}" class="{{ $linkCls(request()->routeIs('owner.settings') || request()->routeIs('owner.profile.*')) }}" @if(request()->routeIs('owner.settings') || request()->routeIs('owner.profile.*')) aria-current="page" @endif>
        <span class="flex items-center gap-2.5"><x-icon name="settings" class="w-4 h-4" /><span>Settings &amp; Profile</span></span>
    </a>
@endsection

@section('mobile-dock')
    <nav data-mobile-dock aria-label="Owner mobile navigation" class="lg:hidden qs-mobile-dock grid grid-cols-5 gap-1">
        <a href="{{ route('owner.dashboard') }}" class="qs-dock-item" data-active="{{ request()->routeIs('owner.dashboard') ? 'true' : 'false' }}" @if(request()->routeIs('owner.dashboard')) aria-current="page" @endif>
            <x-icon name="home" class="w-5 h-5" />
            <span>Home</span>
        </a>
        <a href="{{ route('owner.rooms.index') }}" class="qs-dock-item" data-active="{{ request()->routeIs('owner.rooms.*') ? 'true' : 'false' }}" @if(request()->routeIs('owner.rooms.*')) aria-current="page" @endif>
            <x-icon name="bed-double" class="w-5 h-5" />
            <span>Rooms</span>
        </a>
        <a href="{{ route('owner.tenants.index') }}" class="qs-dock-item" data-active="{{ request()->routeIs('owner.tenants.*') || request()->routeIs('owner.applications.*') ? 'true' : 'false' }}" @if(request()->routeIs('owner.tenants.*') || request()->routeIs('owner.applications.*')) aria-current="page" @endif>
            <x-icon name="users" class="w-5 h-5" />
            <span>Tenants</span>
        </a>
        <a href="{{ route('owner.billing.index') }}" class="qs-dock-item" data-active="{{ request()->routeIs('owner.billing.*') ? 'true' : 'false' }}" @if(request()->routeIs('owner.billing.*')) aria-current="page" @endif>
            <x-icon name="wallet" class="w-5 h-5" />
            <span>Payments</span>
        </a>
        <a href="{{ route('owner.profile.edit') }}" class="qs-dock-item" data-active="{{ request()->routeIs('owner.profile.*') || request()->routeIs('owner.settings') ? 'true' : 'false' }}" @if(request()->routeIs('owner.profile.*') || request()->routeIs('owner.settings')) aria-current="page" @endif>
            <x-icon name="user" class="w-5 h-5" />
            <span>Account</span>
        </a>
    </nav>
@endsection
