<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Workspace — QuickStay')</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&family=Manrope:wght@600;700;800&display=swap" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet"></noscript>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('layouts.partials.vt-head')
</head>
<body class="min-h-screen bg-ivory-100 text-charcoal-900 antialiased">
    <a href="#main-content" class="skip-link">Skip to main content</a>

    @php
        $authUser = auth()->user();
        $role = $authUser->role ?? 'renter';
        $roleLabel = match($role) {
            'super_admin' => 'Super Administrator',
            'admin' => 'Platform Admin',
            'owner' => 'Boarding House Owner',
            default => 'Tenant Portal',
        };
        $profileRoute = match($role) {
            'admin', 'super_admin' => route('admin.profile'),
            'owner' => route('owner.profile.edit'),
            default => route('renter.profile.edit'),
        };
        $unreadAlerts = $authUser ? $authUser->unreadNotificationsCount() : 0;
    @endphp

    <div class="min-h-screen flex">
        {{-- Persistent Desktop Sidebar (>= lg) --}}
        <aside data-workspace-sidebar class="hidden lg:flex lg:flex-col lg:w-64 lg:shrink-0 bg-cream-100 text-charcoal-900 border-r border-beige-200 sticky top-0 h-screen overflow-y-auto">
            <div class="px-4 py-5 border-b border-beige-200">
                <a href="{{ route('home') }}" class="inline-block rounded-lg">
                    <x-brand-logo />
                </a>
            </div>

            <div class="px-4 py-4 border-b border-beige-200">
                <a href="{{ $profileRoute }}" class="flex items-center gap-3 p-3 rounded-2xl bg-white border border-beige-200 shadow-sm hover:border-gold-400 transition">
                    @if($authUser->avatar_url)
                        <img src="{{ $authUser->avatar_url }}" alt="{{ $authUser->name }}" class="w-10 h-10 rounded-full object-cover ring-2 ring-gold-300 shrink-0">
                    @else
                        <div class="w-10 h-10 rounded-full bg-gold-100 border border-gold-300 text-gold-700 font-bold flex items-center justify-center shrink-0">
                            {{ $authUser->initials }}
                        </div>
                    @endif
                    <div class="min-w-0">
                        <div class="font-bold text-sm text-charcoal-900 truncate">{{ $authUser->name }}</div>
                        <div class="text-xs text-gold-700 font-semibold truncate">{{ $roleLabel }}</div>
                    </div>
                </a>
            </div>

            <nav aria-label="Workspace navigation" class="flex-1 p-4 space-y-1">
                @yield('sidebar-links')
            </nav>

            <div class="p-4 border-t border-beige-200 space-y-1.5">
                <a href="{{ route('home') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-charcoal-800 hover:bg-white hover:shadow-sm transition">
                    <x-icon name="home" class="w-4 h-4 text-gold-600" />
                    <span>Public Site</span>
                </a>
                <button type="button" data-open-dialog="logoutConfirmModal" class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold text-danger-700 hover:bg-danger-50 transition">
                    <x-icon name="log-out" class="w-4 h-4" />
                    <span>Sign Out</span>
                </button>
            </div>
        </aside>

        {{-- Right Main Workspace Area --}}
        <div class="flex-1 min-w-0 flex flex-col">
            <header id="qs-site-header" data-site-header data-scrolled="false" class="sticky top-0 z-30 qs-header">
                <div class="qs-scroll-progress" aria-hidden="true"></div>
                <div class="px-3 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-2 sm:gap-3">
                    {{-- Mobile Brand Logo on Left (< lg); Desktop Page Title on Left (>= lg) --}}
                    <div class="flex items-center gap-2 sm:gap-3 min-w-0 shrink">
                        <a href="{{ route('home') }}" class="lg:hidden rounded-xl transition-transform active:scale-95 min-w-0 truncate" aria-label="QuickStay Home">
                            <x-brand-logo size="sm" />
                        </a>
                        <div class="hidden lg:block min-w-0">
                            <div class="text-[11px] font-bold uppercase tracking-wider text-gold-700">{{ $roleLabel }}</div>
                            <div class="font-display font-bold text-lg text-charcoal-900 truncate">@yield('page-title', 'Dashboard')</div>
                        </div>
                    </div>

                    {{-- Right Actions: Mobile = Strictly Account Icon + Sign Out + Owner CTA (NO HAMBURGER); Desktop = Quick Jump + Topbar actions + Bell + Dropdown --}}
                    <div class="flex items-center gap-1 sm:gap-2.5 shrink-0">
                        <button type="button"
                            data-open-dialog="quickCommandModal"
                            aria-label="Quick Jump and Search (Ctrl+K)"
                            class="hidden md:inline-flex items-center gap-2 px-3 py-1.5 rounded-full border border-beige-200 bg-ivory-100 hover:bg-cream-100 hover:border-gold-400 text-xs font-semibold text-taupe-600 hover:text-charcoal-900 shadow-sm transition active:scale-95">
                            <x-icon name="search" class="w-3.5 h-3.5 text-gold-600" />
                            <span>Quick Jump</span>
                            <kbd class="hidden xl:inline-flex px-1.5 py-0.5 rounded bg-white border border-beige-200 font-mono text-[10px] text-taupe-500">Ctrl K</kbd>
                        </button>

                        <div class="hidden sm:flex items-center gap-2">
                            @yield('topbar-actions')
                        </div>

                        <a href="{{ route('notifications.index') }}" aria-label="Notifications" class="qs-bell-link relative w-8 h-8 sm:w-10 sm:h-10 rounded-full border border-beige-200 bg-white hover:bg-cream-100 text-charcoal-900 flex items-center justify-center shadow-sm transition active:scale-95 shrink-0">
                            <x-icon name="bell" class="w-4 h-4 text-charcoal-800" />
                            @if($unreadAlerts > 0)
                                <span class="qs-unread-pill absolute -top-0.5 -right-0.5 min-w-[16px] sm:min-w-[18px] h-[16px] sm:h-[18px] px-1 rounded-full bg-gold-500 text-charcoal-900 text-[9px] sm:text-[10px] font-bold flex items-center justify-center">{{ $unreadAlerts }}</span>
                            @endif
                        </a>

                        {{-- Mobile Quick Account Icon + Explicit Sign Out Button for ALL Roles (Strictly Zero Hamburger) --}}
                        <a href="{{ $profileRoute }}" aria-label="My Profile" class="lg:hidden w-8 h-8 sm:w-10 sm:h-10 rounded-full border border-beige-200 bg-white hover:bg-cream-100 text-charcoal-900 flex items-center justify-center shadow-sm transition active:scale-95 shrink-0">
                            @if($authUser->avatar_url)
                                <img src="{{ $authUser->avatar_url }}" alt="{{ $authUser->name }}" class="w-full h-full rounded-full object-cover">
                            @else
                                <x-icon name="user" class="w-4 h-4 text-charcoal-800" />
                            @endif
                        </a>

                        @if($role === 'owner')
                            <a href="{{ route('owner.properties.create') }}" aria-label="Add Boarding House" class="lg:hidden qs-shine qs-btn-gold px-2 sm:px-3.5 py-1.5 sm:py-2 rounded-full text-[11px] sm:text-xs whitespace-nowrap min-h-[32px] sm:min-h-[36px] inline-flex items-center gap-1">
                                <x-icon name="plus" class="w-3 h-3 sm:w-3.5 sm:h-3.5" />
                                <span class="hidden sm:inline">Add House</span>
                                <span class="sm:hidden">House</span>
                            </a>
                        @endif

                        <button type="button" data-open-dialog="logoutConfirmModal" aria-label="Sign Out" title="Sign Out"
                            class="lg:hidden {{ $role === 'owner' ? 'w-8 h-8 sm:w-auto sm:px-3' : 'px-2.5 sm:px-3' }} py-1.5 sm:py-2 rounded-full border border-beige-200 bg-white hover:bg-danger-50 text-xs font-semibold text-charcoal-800 hover:text-danger-700 whitespace-nowrap min-h-[32px] sm:min-h-[36px] inline-flex items-center justify-center gap-1.5 transition active:scale-95 shrink-0">
                            <x-icon name="log-out" class="w-3.5 h-3.5" />
                            <span class="{{ $role === 'owner' ? 'hidden sm:inline' : '' }}">Sign Out</span>
                        </button>

                        {{-- Desktop Account Dropdown (>= lg) --}}
                        <div class="hidden lg:block">
                            <x-dropdown align="right" width="56">
                                <x-slot name="trigger">
                                    <button type="button" class="inline-flex items-center gap-2 pl-2 pr-3 py-1.5 rounded-full border border-beige-200 bg-white hover:bg-cream-100 text-sm font-semibold text-charcoal-900 shadow-sm transition">
                                        @if($authUser->avatar_url)
                                            <img src="{{ $authUser->avatar_url }}" alt="{{ $authUser->name }}" class="w-7 h-7 rounded-full object-cover">
                                        @else
                                            <span class="w-7 h-7 rounded-full bg-gold-100 text-gold-700 text-xs font-bold flex items-center justify-center">
                                                {{ $authUser->initials }}
                                            </span>
                                        @endif
                                        <span class="max-w-[8rem] truncate">{{ $authUser->name }}</span>
                                        <x-icon name="chevron-down" class="w-4 h-4 text-taupe-500" />
                                    </button>
                                </x-slot>
                                <x-slot name="content">
                                    <x-dropdown-link :href="$profileRoute">
                                        <x-icon name="user" class="w-4 h-4 text-gold-600" />
                                        <span>My Profile</span>
                                    </x-dropdown-link>
                                    <x-dropdown-link :href="route('notifications.index')">
                                        <x-icon name="bell" class="w-4 h-4 text-taupe-500" />
                                        <span>Notifications @if($unreadAlerts > 0)({{ $unreadAlerts }})@endif</span>
                                    </x-dropdown-link>
                                    <x-dropdown-link :href="route('home')">
                                        <x-icon name="home" class="w-4 h-4 text-taupe-500" />
                                        <span>Public Directory</span>
                                    </x-dropdown-link>
                                    <div class="border-t border-beige-100 my-1"></div>
                                    <button type="button" data-open-dialog="logoutConfirmModal" class="flex items-center gap-2.5 w-full px-4 py-2.5 text-start text-sm font-semibold text-danger-700 hover:bg-danger-50 transition">
                                        <x-icon name="log-out" class="w-4 h-4" />
                                        <span>Sign Out</span>
                                    </button>
                                </x-slot>
                            </x-dropdown>
                        </div>
                    </div>
                </div>
            </header>

            <main id="main-content" tabindex="-1" class="flex-1 p-4 sm:p-6 lg:p-8 pb-28 lg:pb-10 max-w-7xl w-full mx-auto min-w-0">
                {{-- Mobile Compact Section Title Banner & Action Strip --}}
                <div class="lg:hidden mb-4">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <div class="text-[11px] font-bold uppercase tracking-wider text-gold-700">{{ $roleLabel }}</div>
                            <h1 class="font-display font-extrabold text-xl text-charcoal-900 leading-tight">@yield('page-title', 'Dashboard')</h1>
                        </div>
                        <button type="button" data-open-dialog="quickCommandModal" aria-label="Quick Jump navigation" class="shrink-0 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-cream-100 hover:bg-cream-200 border border-beige-200 text-[11px] font-bold text-charcoal-800 shadow-soft transition">
                            <x-icon name="search" class="w-3.5 h-3.5 text-gold-600" />
                            <span>Jump</span>
                        </button>
                    </div>
                    @hasSection('topbar-actions')
                        <div class="sm:hidden mt-3 qs-pill-scroll gap-2 pb-1">
                            @yield('topbar-actions')
                        </div>
                    @endif
                </div>

                @if(session('success'))
                    <div role="status" class="mb-6 flex items-center gap-3 px-4 py-3.5 rounded-2xl bg-success-50 border border-success-200 text-success-800 text-sm font-medium shadow-sm">
                        <x-icon name="check-circle-2" class="w-5 h-5 text-success-600" />
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div role="alert" class="mb-6 px-4 py-3.5 rounded-2xl bg-danger-50 border border-danger-200 text-danger-800 text-sm shadow-sm">
                        <div class="font-semibold flex items-center gap-2 mb-1">
                            <x-icon name="alert-circle" class="w-4 h-4 text-danger-600" />
                            <span>Please fix the following:</span>
                        </div>
                        <ul class="list-disc list-inside space-y-0.5 pl-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>

            <button type="button" data-back-to-top aria-label="Back to top" class="qs-back-to-top w-9 h-9 lg:w-11 lg:h-11 rounded-full bg-charcoal-900/95 hover:bg-charcoal-800 text-ivory-100 border border-gold-500/50 shadow-elevated flex items-center justify-center active:scale-90 transition">
                <x-icon name="arrow-up" class="w-5 h-5 text-gold-400" />
            </button>

            @hasSection('mobile-dock')
                @yield('mobile-dock')
            @endif
        </div>
    </div>

    {{-- Shared Logout Confirmation Native <dialog> --}}
    <dialog id="logoutConfirmModal" class="qs-dialog" closedby="any" aria-labelledby="logoutModalTitle">
        <div class="p-6">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-danger-50 border border-danger-200 text-danger-600 flex items-center justify-center shrink-0">
                    <x-icon name="log-out" class="w-5 h-5" />
                </div>
                <div>
                    <h1 id="logoutModalTitle" class="text-lg font-bold text-charcoal-900">Sign out of QuickStay?</h1>
                    <p class="text-xs text-taupe-500 mt-0.5">You can sign back in anytime with your email and password.</p>
                </div>
            </div>
            <div class="mt-6 flex items-center justify-end gap-3 pt-3 border-t border-beige-100">
                <button type="button" data-close-dialog autofocus class="px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm font-semibold text-charcoal-800 hover:bg-cream-100 min-h-[42px]">
                    Cancel
                </button>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-danger-600 hover:bg-danger-700 text-white text-sm font-semibold shadow-sm min-h-[42px]">
                        Yes, Sign Out
                    </button>
                </form>
            </div>
        </div>
    </dialog>

    {{-- Shared Delete / Action Confirmation Native <dialog> --}}
    <dialog id="confirmActionModal" class="qs-dialog" closedby="any" aria-labelledby="confirmActionTitle">
        <div class="p-6">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl bg-danger-50 border border-danger-200 text-danger-600 flex items-center justify-center shrink-0">
                    <x-icon name="alert-circle" class="w-5 h-5" />
                </div>
                <div class="min-w-0 flex-1">
                    <span data-dialog-badge-target class="hidden inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-cream-100 text-gold-700 border border-beige-200 mb-1"></span>
                    <h1 id="confirmActionTitle" data-dialog-title-target class="text-lg font-bold text-charcoal-900">Confirm action</h1>
                    <p data-dialog-subtitle-target class="text-sm text-taupe-600 mt-1">Are you sure you want to proceed?</p>
                </div>
            </div>
            <form method="POST" action="" class="mt-6 flex items-center justify-end gap-3 pt-3 border-t border-beige-100">
                @csrf
                <input type="hidden" name="_method" value="DELETE" data-dialog-method-input data-default-method="DELETE">
                <button type="button" data-close-dialog autofocus class="px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm font-semibold text-charcoal-800 hover:bg-cream-100 min-h-[42px]">
                    Cancel
                </button>
                <button type="submit" data-dialog-confirm-btn data-default-label="Confirm Delete" data-default-variant="danger" class="px-5 py-2.5 rounded-xl bg-danger-600 hover:bg-danger-700 text-white text-sm font-semibold shadow-sm min-h-[42px]">
                    Confirm Delete
                </button>
            </form>
        </div>
    </dialog>

    {{-- Role-Aware Quick Jump & Command Palette (Ctrl+K) --}}
    <dialog id="quickCommandModal" class="qs-dialog" closedby="any" aria-labelledby="quickCommandTitle" data-quick-command>
        <div class="p-4 sm:p-5 space-y-3">
            <div class="flex items-center gap-2.5 border-b border-beige-100 pb-3">
                <span class="w-8 h-8 rounded-xl bg-gold-50 border border-gold-200 text-gold-700 flex items-center justify-center shrink-0">
                    <x-icon name="search" class="w-4 h-4" />
                </span>
                <div class="min-w-0 flex-1">
                    <h2 id="quickCommandTitle" class="visually-hidden">Quick Command Navigation</h2>
                    <input type="search" data-command-input autofocus placeholder="Jump to any page, tool, or action ({{ $roleLabel }})..."
                        class="w-full border-0 p-1 bg-transparent text-sm font-medium text-charcoal-900 placeholder:text-taupe-400 focus:ring-0">
                </div>
                <button type="button" data-close-dialog aria-label="Close Quick Jump" class="w-8 h-8 rounded-full bg-cream-100 hover:bg-cream-200 text-charcoal-800 border border-beige-200 flex items-center justify-center shrink-0">
                    <x-icon name="x" class="w-4 h-4" />
                </button>
            </div>

            <div class="max-h-[55vh] overflow-y-auto space-y-1 pr-1" data-command-list>
                @if($role === 'owner')
                    <a href="{{ route('owner.dashboard') }}" data-command-item data-keywords="overview home kpi analytics" class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl hover:bg-cream-100 text-sm font-semibold text-charcoal-900 transition">
                        <span class="flex items-center gap-2.5"><x-icon name="layout-dashboard" class="w-4 h-4 text-gold-600" /><span>Owner Dashboard &amp; Analytics</span></span>
                        <span class="text-[11px] text-taupe-500 font-mono">Overview</span>
                    </a>
                    <a href="{{ route('owner.properties.create') }}" data-command-item data-keywords="add new house listing property create" class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl hover:bg-cream-100 text-sm font-semibold text-charcoal-900 transition">
                        <span class="flex items-center gap-2.5"><x-icon name="plus" class="w-4 h-4 text-gold-600" /><span>Add New Boarding House</span></span>
                        <span class="text-[11px] text-gold-700 font-bold">New Listing</span>
                    </a>
                    <a href="{{ route('owner.properties.index') }}" data-command-item data-keywords="boarding houses properties edit manage" class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl hover:bg-cream-100 text-sm font-semibold text-charcoal-900 transition">
                        <span class="flex items-center gap-2.5"><x-icon name="building-2" class="w-4 h-4 text-gold-600" /><span>My Boarding Houses</span></span>
                        <span class="text-[11px] text-taupe-500 font-mono">Houses</span>
                    </a>
                    <a href="{{ route('owner.rooms.index') }}" data-command-item data-keywords="rooms bedspaces beds capacity open" class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl hover:bg-cream-100 text-sm font-semibold text-charcoal-900 transition">
                        <span class="flex items-center gap-2.5"><x-icon name="bed-double" class="w-4 h-4 text-gold-600" /><span>Rooms &amp; Bedspaces Inventory</span></span>
                        <span class="text-[11px] text-taupe-500 font-mono">Units</span>
                    </a>
                    <a href="{{ route('owner.tenants.index') }}" data-command-item data-keywords="tenants boarders roster assign move out" class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl hover:bg-cream-100 text-sm font-semibold text-charcoal-900 transition">
                        <span class="flex items-center gap-2.5"><x-icon name="users" class="w-4 h-4 text-gold-600" /><span>Tenant Roster &amp; Profiles</span></span>
                        <span class="text-[11px] text-taupe-500 font-mono">Tenants</span>
                    </a>
                    <a href="{{ route('owner.applications.index') }}" data-command-item data-keywords="applications approve reject pending waitlist" class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl hover:bg-cream-100 text-sm font-semibold text-charcoal-900 transition">
                        <span class="flex items-center gap-2.5"><x-icon name="clipboard-check" class="w-4 h-4 text-gold-600" /><span>Rental Applications</span></span>
                        <span class="text-[11px] text-taupe-500 font-mono">Queue</span>
                    </a>
                    <a href="{{ route('owner.billing.index') }}" data-command-item data-keywords="billing invoices collect payment proof verify batch" class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl hover:bg-cream-100 text-sm font-semibold text-charcoal-900 transition">
                        <span class="flex items-center gap-2.5"><x-icon name="receipt" class="w-4 h-4 text-gold-600" /><span>Billing, Invoices &amp; Rent Collection</span></span>
                        <span class="text-[11px] text-taupe-500 font-mono">Finance</span>
                    </a>
                    <a href="{{ route('owner.balances.index') }}" data-command-item data-keywords="outstanding balances overdue collect unpaid" class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl hover:bg-cream-100 text-sm font-semibold text-charcoal-900 transition">
                        <span class="flex items-center gap-2.5"><x-icon name="wallet" class="w-4 h-4 text-gold-600" /><span>Outstanding Balances Ledger</span></span>
                        <span class="text-[11px] text-taupe-500 font-mono">Due</span>
                    </a>
                    <a href="{{ route('owner.payments.history') }}" data-command-item data-keywords="payment history receipts gcash maya cash" class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl hover:bg-cream-100 text-sm font-semibold text-charcoal-900 transition">
                        <span class="flex items-center gap-2.5"><x-icon name="check-circle-2" class="w-4 h-4 text-gold-600" /><span>Payment History &amp; Receipts</span></span>
                        <span class="text-[11px] text-taupe-500 font-mono">Receipts</span>
                    </a>
                    <a href="{{ route('owner.expenses.index') }}" data-command-item data-keywords="expenses electric water repair" class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl hover:bg-cream-100 text-sm font-semibold text-charcoal-900 transition">
                        <span class="flex items-center gap-2.5"><x-icon name="trending-down" class="w-4 h-4 text-gold-600" /><span>Expenses Tracker</span></span>
                        <span class="text-[11px] text-taupe-500 font-mono">Ops</span>
                    </a>
                    <a href="{{ route('owner.maintenance.index') }}" data-command-item data-keywords="maintenance repair issues tickets" class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl hover:bg-cream-100 text-sm font-semibold text-charcoal-900 transition">
                        <span class="flex items-center gap-2.5"><x-icon name="wrench" class="w-4 h-4 text-gold-600" /><span>Maintenance Requests</span></span>
                        <span class="text-[11px] text-taupe-500 font-mono">Repairs</span>
                    </a>
                    <a href="{{ route('owner.messages.index') }}" data-command-item data-keywords="messages chat inbox renter" class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl hover:bg-cream-100 text-sm font-semibold text-charcoal-900 transition">
                        <span class="flex items-center gap-2.5"><x-icon name="message-square" class="w-4 h-4 text-gold-600" /><span>Renter Inbox &amp; Chat</span></span>
                        <span class="text-[11px] text-taupe-500 font-mono">Chat</span>
                    </a>
                    <a href="{{ route('owner.reports.index') }}" data-command-item data-keywords="financial reports export pdf csv" class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl hover:bg-cream-100 text-sm font-semibold text-charcoal-900 transition">
                        <span class="flex items-center gap-2.5"><x-icon name="bar-chart-3" class="w-4 h-4 text-gold-600" /><span>Financial Reports</span></span>
                        <span class="text-[11px] text-taupe-500 font-mono">Analytics</span>
                    </a>
                    <a href="{{ route('owner.settings') }}" data-command-item data-keywords="settings billing day reminders gcash policy" class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl hover:bg-cream-100 text-sm font-semibold text-charcoal-900 transition">
                        <span class="flex items-center gap-2.5"><x-icon name="settings" class="w-4 h-4 text-gold-600" /><span>Billing &amp; Policy Settings</span></span>
                        <span class="text-[11px] text-taupe-500 font-mono">Config</span>
                    </a>
                    <a href="{{ route('owner.profile.edit') }}" data-command-item data-keywords="profile avatar password account" class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl hover:bg-cream-100 text-sm font-semibold text-charcoal-900 transition">
                        <span class="flex items-center gap-2.5"><x-icon name="user" class="w-4 h-4 text-gold-600" /><span>My Host Profile</span></span>
                        <span class="text-[11px] text-taupe-500 font-mono">Account</span>
                    </a>
                @elseif(in_array($role, ['admin', 'super_admin'], true))
                    <a href="{{ route('admin.dashboard') }}" data-command-item data-keywords="overview listings moderation approve" class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl hover:bg-cream-100 text-sm font-semibold text-charcoal-900 transition">
                        <span class="flex items-center gap-2.5"><x-icon name="layout-dashboard" class="w-4 h-4 text-gold-600" /><span>Admin Overview &amp; Listings</span></span>
                        <span class="text-[11px] text-taupe-500 font-mono">Moderation</span>
                    </a>
                    <a href="{{ route('admin.users') }}" data-command-item data-keywords="users verification ids owners tenants" class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl hover:bg-cream-100 text-sm font-semibold text-charcoal-900 transition">
                        <span class="flex items-center gap-2.5"><x-icon name="users" class="w-4 h-4 text-gold-600" /><span>Users &amp; ID Verification</span></span>
                        <span class="text-[11px] text-taupe-500 font-mono">Users</span>
                    </a>
                    <a href="{{ route('admin.rentals.index') }}" data-command-item data-keywords="rentals contracts reservations" class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl hover:bg-cream-100 text-sm font-semibold text-charcoal-900 transition">
                        <span class="flex items-center gap-2.5"><x-icon name="clipboard-check" class="w-4 h-4 text-gold-600" /><span>Rental Monitoring</span></span>
                        <span class="text-[11px] text-taupe-500 font-mono">Leases</span>
                    </a>
                    <a href="{{ route('admin.payments.index') }}" data-command-item data-keywords="payments billing invoices audit" class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl hover:bg-cream-100 text-sm font-semibold text-charcoal-900 transition">
                        <span class="flex items-center gap-2.5"><x-icon name="wallet" class="w-4 h-4 text-gold-600" /><span>Payment Monitoring</span></span>
                        <span class="text-[11px] text-taupe-500 font-mono">Ledger</span>
                    </a>
                    <a href="{{ route('admin.complaints.index') }}" data-command-item data-keywords="complaints tickets support safety" class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl hover:bg-cream-100 text-sm font-semibold text-charcoal-900 transition">
                        <span class="flex items-center gap-2.5"><x-icon name="alert-circle" class="w-4 h-4 text-gold-600" /><span>Complaints &amp; Support</span></span>
                        <span class="text-[11px] text-taupe-500 font-mono">Tickets</span>
                    </a>
                    <a href="{{ route('admin.analytics.index') }}" data-command-item data-keywords="analytics metrics mindoro stats" class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl hover:bg-cream-100 text-sm font-semibold text-charcoal-900 transition">
                        <span class="flex items-center gap-2.5"><x-icon name="bar-chart-3" class="w-4 h-4 text-gold-600" /><span>Platform Analytics</span></span>
                        <span class="text-[11px] text-taupe-500 font-mono">Insights</span>
                    </a>
                @else
                    <a href="{{ route('tenant.dashboard') }}" data-command-item data-keywords="overview tenant home dashboard rent" class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl hover:bg-cream-100 text-sm font-semibold text-charcoal-900 transition">
                        <span class="flex items-center gap-2.5"><x-icon name="layout-dashboard" class="w-4 h-4 text-gold-600" /><span>Tenant Dashboard</span></span>
                        <span class="text-[11px] text-taupe-500 font-mono">Overview</span>
                    </a>
                    <a href="{{ route('renter.dashboard') }}" data-command-item data-keywords="browse search map boarding house compare" class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl hover:bg-cream-100 text-sm font-semibold text-charcoal-900 transition">
                        <span class="flex items-center gap-2.5"><x-icon name="search" class="w-4 h-4 text-gold-600" /><span>Browse &amp; Map Explorer</span></span>
                        <span class="text-[11px] text-taupe-500 font-mono">Explore</span>
                    </a>
                    <a href="{{ route('tenant.saved') }}" data-command-item data-keywords="saved favorites wishlist" class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl hover:bg-cream-100 text-sm font-semibold text-charcoal-900 transition">
                        <span class="flex items-center gap-2.5"><x-icon name="heart" class="w-4 h-4 text-danger-600" /><span>Saved Boarding Houses</span></span>
                        <span class="text-[11px] text-taupe-500 font-mono">Saved</span>
                    </a>
                    <a href="{{ route('tenant.applications') }}" data-command-item data-keywords="applications status pending approved" class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl hover:bg-cream-100 text-sm font-semibold text-charcoal-900 transition">
                        <span class="flex items-center gap-2.5"><x-icon name="clipboard-check" class="w-4 h-4 text-gold-600" /><span>My Rental Applications</span></span>
                        <span class="text-[11px] text-taupe-500 font-mono">Status</span>
                    </a>
                    <a href="{{ route('tenant.contract') }}" data-command-item data-keywords="contract active lease deposit room" class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl hover:bg-cream-100 text-sm font-semibold text-charcoal-900 transition">
                        <span class="flex items-center gap-2.5"><x-icon name="file-text" class="w-4 h-4 text-gold-600" /><span>Active Stay &amp; Contract</span></span>
                        <span class="text-[11px] text-taupe-500 font-mono">Lease</span>
                    </a>
                    <a href="{{ route('tenant.payments') }}" data-command-item data-keywords="invoices rent pay proof balance gcash maya receipt" class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl hover:bg-cream-100 text-sm font-semibold text-charcoal-900 transition">
                        <span class="flex items-center gap-2.5"><x-icon name="wallet" class="w-4 h-4 text-gold-600" /><span>Invoices &amp; Rent Payment</span></span>
                        <span class="text-[11px] text-taupe-500 font-mono">Billing</span>
                    </a>
                    <a href="{{ route('tenant.maintenance') }}" data-command-item data-keywords="maintenance repair report issue" class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl hover:bg-cream-100 text-sm font-semibold text-charcoal-900 transition">
                        <span class="flex items-center gap-2.5"><x-icon name="wrench" class="w-4 h-4 text-gold-600" /><span>Maintenance Requests</span></span>
                        <span class="text-[11px] text-taupe-500 font-mono">Repairs</span>
                    </a>
                    <a href="{{ route('renter.messages.index') }}" data-command-item data-keywords="messages chat owner landlord" class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl hover:bg-cream-100 text-sm font-semibold text-charcoal-900 transition">
                        <span class="flex items-center gap-2.5"><x-icon name="message-square" class="w-4 h-4 text-gold-600" /><span>Messages &amp; Host Chat</span></span>
                        <span class="text-[11px] text-taupe-500 font-mono">Chat</span>
                    </a>
                    <a href="{{ route('tenant.support') }}" data-command-item data-keywords="support help report ticket" class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl hover:bg-cream-100 text-sm font-semibold text-charcoal-900 transition">
                        <span class="flex items-center gap-2.5"><x-icon name="headphones" class="w-4 h-4 text-gold-600" /><span>Support Desk</span></span>
                        <span class="text-[11px] text-taupe-500 font-mono">Help</span>
                    </a>
                @endif

                <button type="button" data-open-dialog="logoutConfirmModal" data-command-item data-keywords="logout sign out exit account"
                    class="w-full flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl hover:bg-danger-50 text-sm font-semibold text-danger-700 transition">
                    <span class="flex items-center gap-2.5"><x-icon name="log-out" class="w-4 h-4" /><span>Sign Out of QuickStay</span></span>
                    <span class="text-[11px] text-danger-600 font-mono">Logout</span>
                </button>
            </div>
            <div class="hidden text-center py-6 text-xs text-taupe-500" data-command-empty>No matching tools or pages found.</div>
            <div class="pt-2 border-t border-beige-100 flex items-center justify-between text-[11px] text-taupe-500">
                <span>Use <kbd class="px-1.5 py-0.5 rounded bg-cream-100 border border-beige-200 font-mono">&uarr;&darr;</kbd> and <kbd class="px-1.5 py-0.5 rounded bg-cream-100 border border-beige-200 font-mono">Enter</kbd></span>
                <span><kbd class="px-1.5 py-0.5 rounded bg-cream-100 border border-beige-200 font-mono">Esc</kbd> to close</span>
            </div>
        </div>
    </dialog>
</body>
</html>
