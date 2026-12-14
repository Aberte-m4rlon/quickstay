@extends('layouts.workspace')

@php
    $navAdmin = auth()->user();
    $linkCls = fn(bool $active) => $active
        ? 'flex items-center gap-2.5 px-3.5 py-2 rounded-xl bg-gold-500 text-charcoal-900 font-bold text-sm shadow-sm transition'
        : 'flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-charcoal-800 hover:bg-white hover:shadow-sm font-medium text-sm transition';
@endphp

@section('sidebar-links')
    <a href="{{ route('admin.dashboard') }}" class="{{ $linkCls(request()->routeIs('admin.dashboard') || request()->routeIs('admin.properties')) }}" @if(request()->routeIs('admin.dashboard') || request()->routeIs('admin.properties')) aria-current="page" @endif>
        <x-icon name="layout-dashboard" class="w-4 h-4" />
        <span>Overview &amp; Listings</span>
    </a>
    <a href="{{ route('admin.users') }}" class="{{ $linkCls(request()->routeIs('admin.users')) }}" @if(request()->routeIs('admin.users')) aria-current="page" @endif>
        <x-icon name="users" class="w-4 h-4" />
        <span>Users &amp; Verification</span>
    </a>
    <a href="{{ route('admin.rentals.index') }}" class="{{ $linkCls(request()->routeIs('admin.rentals.*')) }}" @if(request()->routeIs('admin.rentals.*')) aria-current="page" @endif>
        <x-icon name="clipboard-check" class="w-4 h-4" />
        <span>Rental Monitoring</span>
    </a>
    <a href="{{ route('admin.payments.index') }}" class="{{ $linkCls(request()->routeIs('admin.payments.*')) }}" @if(request()->routeIs('admin.payments.*')) aria-current="page" @endif>
        <x-icon name="wallet" class="w-4 h-4" />
        <span>Payment Monitoring</span>
    </a>
    <a href="{{ route('admin.complaints.index') }}" class="{{ $linkCls(request()->routeIs('admin.complaints.*')) }}" @if(request()->routeIs('admin.complaints.*')) aria-current="page" @endif>
        <x-icon name="alert-circle" class="w-4 h-4" />
        <span>Complaints &amp; Support</span>
    </a>
    <a href="{{ route('admin.feedbacks') }}" class="{{ $linkCls(request()->routeIs('admin.feedbacks')) }}" @if(request()->routeIs('admin.feedbacks')) aria-current="page" @endif>
        <x-icon name="star" class="w-4 h-4" />
        <span>Reviews Moderation</span>
    </a>
    <a href="{{ route('admin.analytics.index') }}" class="{{ $linkCls(request()->routeIs('admin.analytics.*')) }}" @if(request()->routeIs('admin.analytics.*')) aria-current="page" @endif>
        <x-icon name="bar-chart-3" class="w-4 h-4" />
        <span>Analytics</span>
    </a>
    <a href="{{ route('admin.info') }}" class="{{ $linkCls(request()->routeIs('admin.info')) }}" @if(request()->routeIs('admin.info')) aria-current="page" @endif>
        <x-icon name="database" class="w-4 h-4" />
        <span>System Telemetry</span>
    </a>

    @if($navAdmin->isSuperAdmin())
        <div class="pt-3 mt-2 border-t border-beige-200">
            <div class="px-3.5 pb-1 text-[10px] font-bold uppercase tracking-wider text-gold-700">Super Admin</div>
            <a href="{{ route('admin.roles.index') }}" class="{{ $linkCls(request()->routeIs('admin.roles.*')) }}" @if(request()->routeIs('admin.roles.*')) aria-current="page" @endif>
                <x-icon name="shield" class="w-4 h-4" />
                <span>Admins &amp; Permissions</span>
            </a>
            <a href="{{ route('admin.audit_logs') }}" class="{{ $linkCls(request()->routeIs('admin.audit_logs')) }}" @if(request()->routeIs('admin.audit_logs')) aria-current="page" @endif>
                <x-icon name="file-text" class="w-4 h-4" />
                <span>Audit Logs</span>
            </a>
        </div>
    @endif

    <a href="{{ route('admin.settings') }}" class="{{ $linkCls(request()->routeIs('admin.settings') || request()->routeIs('admin.profile')) }}" @if(request()->routeIs('admin.settings') || request()->routeIs('admin.profile')) aria-current="page" @endif>
        <x-icon name="settings" class="w-4 h-4" />
        <span>Settings</span>
    </a>
@endsection

@section('mobile-dock')
    <nav data-mobile-dock aria-label="Admin mobile navigation" class="lg:hidden qs-mobile-dock grid grid-cols-5 gap-1">
        <a href="{{ route('admin.dashboard') }}" class="qs-dock-item" data-active="{{ (request()->routeIs('admin.dashboard') || request()->routeIs('admin.properties')) ? 'true' : 'false' }}" @if(request()->routeIs('admin.dashboard') || request()->routeIs('admin.properties')) aria-current="page" @endif>
            <x-icon name="layout-dashboard" class="w-5 h-5" />
            <span>Overview</span>
        </a>
        <a href="{{ route('admin.users') }}" class="qs-dock-item" data-active="{{ request()->routeIs('admin.users') ? 'true' : 'false' }}" @if(request()->routeIs('admin.users')) aria-current="page" @endif>
            <x-icon name="users" class="w-5 h-5" />
            <span>Verify</span>
        </a>
        <a href="{{ route('admin.rentals.index') }}" class="qs-dock-item" data-active="{{ request()->routeIs('admin.rentals.*') || request()->routeIs('admin.payments.*') ? 'true' : 'false' }}" @if(request()->routeIs('admin.rentals.*') || request()->routeIs('admin.payments.*')) aria-current="page" @endif>
            <x-icon name="clipboard-check" class="w-5 h-5" />
            <span>Rentals</span>
        </a>
        <a href="{{ route('admin.complaints.index') }}" class="qs-dock-item" data-active="{{ request()->routeIs('admin.complaints.*') || request()->routeIs('admin.feedbacks') ? 'true' : 'false' }}" @if(request()->routeIs('admin.complaints.*') || request()->routeIs('admin.feedbacks')) aria-current="page" @endif>
            <x-icon name="alert-circle" class="w-5 h-5" />
            <span>Reports</span>
        </a>
        <a href="{{ route('admin.settings') }}" class="qs-dock-item" data-active="{{ (request()->routeIs('admin.settings') || request()->routeIs('admin.profile')) ? 'true' : 'false' }}" @if(request()->routeIs('admin.settings') || request()->routeIs('admin.profile')) aria-current="page" @endif>
            <x-icon name="settings" class="w-5 h-5" />
            <span>Settings</span>
        </a>
    </nav>
@endsection
