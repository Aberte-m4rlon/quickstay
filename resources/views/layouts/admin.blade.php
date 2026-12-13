@extends('layouts.workspace')

@section('sidebar-links')
    @php
        $linkCls = fn ($active) => $active
            ? 'flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold bg-white text-charcoal-900 border border-gold-300 shadow-sm'
            : 'flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-charcoal-700 hover:bg-white/70 hover:text-charcoal-900 transition';
    @endphp

    <a href="{{ route('admin.dashboard') }}" class="{{ $linkCls(request()->routeIs('admin.dashboard') || request()->routeIs('admin.properties')) }}" @if(request()->routeIs('admin.dashboard') || request()->routeIs('admin.properties')) aria-current="page" @endif>
        <x-icon name="layout-dashboard" class="w-4 h-4 {{ (request()->routeIs('admin.dashboard') || request()->routeIs('admin.properties')) ? 'text-gold-600' : 'text-taupe-500' }}" />
        <span>Overview &amp; Properties</span>
    </a>

    <a href="{{ route('admin.users') }}" class="{{ $linkCls(request()->routeIs('admin.users')) }}" @if(request()->routeIs('admin.users')) aria-current="page" @endif>
        <x-icon name="users" class="w-4 h-4 {{ request()->routeIs('admin.users') ? 'text-gold-600' : 'text-taupe-500' }}" />
        <span>Users &amp; Verification</span>
    </a>

    <a href="{{ route('admin.feedbacks') }}" class="{{ $linkCls(request()->routeIs('admin.feedbacks')) }}" @if(request()->routeIs('admin.feedbacks')) aria-current="page" @endif>
        <x-icon name="star" class="w-4 h-4 {{ request()->routeIs('admin.feedbacks') ? 'text-gold-600' : 'text-taupe-500' }}" />
        <span>Reviews &amp; Feedback</span>
    </a>

    <a href="{{ route('admin.info') }}" class="{{ $linkCls(request()->routeIs('admin.info')) }}" @if(request()->routeIs('admin.info')) aria-current="page" @endif>
        <x-icon name="database" class="w-4 h-4 {{ request()->routeIs('admin.info') ? 'text-gold-600' : 'text-taupe-500' }}" />
        <span>System &amp; Supabase</span>
    </a>

    <a href="{{ route('admin.profile') }}" class="{{ $linkCls(request()->routeIs('admin.profile')) }}" @if(request()->routeIs('admin.profile')) aria-current="page" @endif>
        <x-icon name="user" class="w-4 h-4 {{ request()->routeIs('admin.profile') ? 'text-gold-600' : 'text-taupe-500' }}" />
        <span>Profile</span>
    </a>

    <a href="{{ route('admin.settings') }}" class="{{ $linkCls(request()->routeIs('admin.settings')) }}" @if(request()->routeIs('admin.settings')) aria-current="page" @endif>
        <x-icon name="settings" class="w-4 h-4 {{ request()->routeIs('admin.settings') ? 'text-gold-600' : 'text-taupe-500' }}" />
        <span>Account Settings</span>
    </a>
@endsection

@section('mobile-dock')
    <nav data-mobile-dock aria-label="Admin bottom navigation" class="lg:hidden qs-mobile-dock grid grid-cols-5 gap-1">
        <a href="{{ route('admin.dashboard') }}" class="qs-dock-item" data-active="{{ (request()->routeIs('admin.dashboard') || request()->routeIs('admin.properties')) ? 'true' : 'false' }}" @if(request()->routeIs('admin.dashboard') || request()->routeIs('admin.properties')) aria-current="page" @endif>
            <x-icon name="layout-dashboard" class="w-5 h-5" />
            <span>Overview</span>
        </a>
        <a href="{{ route('admin.users') }}" class="qs-dock-item" data-active="{{ request()->routeIs('admin.users') ? 'true' : 'false' }}" @if(request()->routeIs('admin.users')) aria-current="page" @endif>
            <x-icon name="users" class="w-5 h-5" />
            <span>Users</span>
        </a>
        <a href="{{ route('admin.feedbacks') }}" class="qs-dock-item" data-active="{{ request()->routeIs('admin.feedbacks') ? 'true' : 'false' }}" @if(request()->routeIs('admin.feedbacks')) aria-current="page" @endif>
            <x-icon name="star" class="w-5 h-5" />
            <span>Reviews</span>
        </a>
        <a href="{{ route('admin.info') }}" class="qs-dock-item" data-active="{{ request()->routeIs('admin.info') ? 'true' : 'false' }}" @if(request()->routeIs('admin.info')) aria-current="page" @endif>
            <x-icon name="database" class="w-5 h-5" />
            <span>System</span>
        </a>
        <a href="{{ route('admin.settings') }}" class="qs-dock-item" data-active="{{ (request()->routeIs('admin.settings') || request()->routeIs('admin.profile')) ? 'true' : 'false' }}" @if(request()->routeIs('admin.settings') || request()->routeIs('admin.profile')) aria-current="page" @endif>
            <x-icon name="settings" class="w-5 h-5" />
            <span>Settings</span>
        </a>
    </nav>
@endsection
