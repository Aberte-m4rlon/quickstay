@extends('layouts.workspace')

@section('sidebar-links')
    @php
        $linkCls = fn ($active) => $active
            ? 'flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold bg-forest-700 text-white shadow-sm'
            : 'flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-forest-200 hover:bg-forest-900 hover:text-white transition';
    @endphp

    <a href="{{ route('admin.dashboard') }}" class="{{ $linkCls(request()->routeIs('admin.dashboard') || request()->routeIs('admin.properties')) }}" @if(request()->routeIs('admin.dashboard') || request()->routeIs('admin.properties')) aria-current="page" @endif>
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v5a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm10 0a1 1 0 011-1h4a1 1 0 011 1v3a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zm10-2a1 1 0 011-1h4a1 1 0 011 1v6a1 1 0 01-1 1h-4a1 1 0 01-1-1v-6z" />
        </svg>
        <span>Overview & Properties</span>
    </a>

    <a href="{{ route('admin.users') }}" class="{{ $linkCls(request()->routeIs('admin.users')) }}" @if(request()->routeIs('admin.users')) aria-current="page" @endif>
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
        </svg>
        <span>Users & Verification</span>
    </a>

    <a href="{{ route('admin.feedbacks') }}" class="{{ $linkCls(request()->routeIs('admin.feedbacks')) }}" @if(request()->routeIs('admin.feedbacks')) aria-current="page" @endif>
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
        </svg>
        <span>Reviews & Feedback</span>
    </a>

    <a href="{{ route('admin.info') }}" class="{{ $linkCls(request()->routeIs('admin.info')) }}" @if(request()->routeIs('admin.info')) aria-current="page" @endif>
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4" />
        </svg>
        <span>System & Supabase</span>
    </a>

    <a href="{{ route('admin.profile') }}" class="{{ $linkCls(request()->routeIs('admin.profile')) }}" @if(request()->routeIs('admin.profile')) aria-current="page" @endif>
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A11.963 11.963 0 0112 15c2.21 0 4.27.597 6.121 1.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
        </svg>
        <span>Profile</span>
    </a>

    <a href="{{ route('admin.settings') }}" class="{{ $linkCls(request()->routeIs('admin.settings')) }}" @if(request()->routeIs('admin.settings')) aria-current="page" @endif>
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
            <circle cx="12" cy="12" r="3" />
        </svg>
        <span>Account Settings</span>
    </a>
@endsection

@section('mobile-dock')
    <nav data-mobile-dock aria-label="Admin bottom navigation" class="lg:hidden qs-mobile-dock grid grid-cols-5 gap-1">
        <a href="{{ route('admin.dashboard') }}" class="qs-dock-item" data-active="{{ (request()->routeIs('admin.dashboard') || request()->routeIs('admin.properties')) ? 'true' : 'false' }}" @if(request()->routeIs('admin.dashboard') || request()->routeIs('admin.properties')) aria-current="page" @endif>
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v5a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm10 0a1 1 0 011-1h4a1 1 0 011 1v3a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zm10-2a1 1 0 011-1h4a1 1 0 011 1v6a1 1 0 01-1 1h-4a1 1 0 01-1-1v-6z" />
            </svg>
            <span>Overview</span>
        </a>
        <a href="{{ route('admin.users') }}" class="qs-dock-item" data-active="{{ request()->routeIs('admin.users') ? 'true' : 'false' }}" @if(request()->routeIs('admin.users')) aria-current="page" @endif>
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <span>Users</span>
        </a>
        <a href="{{ route('admin.feedbacks') }}" class="qs-dock-item" data-active="{{ request()->routeIs('admin.feedbacks') ? 'true' : 'false' }}" @if(request()->routeIs('admin.feedbacks')) aria-current="page" @endif>
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
            </svg>
            <span>Reviews</span>
        </a>
        <a href="{{ route('admin.info') }}" class="qs-dock-item" data-active="{{ request()->routeIs('admin.info') ? 'true' : 'false' }}" @if(request()->routeIs('admin.info')) aria-current="page" @endif>
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4" />
            </svg>
            <span>System</span>
        </a>
        <button type="button" data-open-drawer aria-controls="mobileNavDrawer" aria-expanded="false" class="qs-dock-item" data-active="false">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
            <span>Menu</span>
        </button>
    </nav>
@endsection
