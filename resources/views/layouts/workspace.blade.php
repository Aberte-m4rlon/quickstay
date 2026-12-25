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
                <div class="px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-3">
                    {{-- Mobile Brand Logo on Left (< lg); Desktop Page Title on Left (>= lg) --}}
                    <div class="flex items-center gap-3 min-w-0">
                        <a href="{{ route('home') }}" class="lg:hidden rounded-xl transition-transform active:scale-95 shrink-0" aria-label="QuickStay Home">
                            <x-brand-logo size="sm" />
                        </a>
                        <div class="hidden lg:block min-w-0">
                            <div class="text-[11px] font-bold uppercase tracking-wider text-gold-700">{{ $roleLabel }}</div>
                            <div class="font-display font-bold text-lg text-charcoal-900 truncate">@yield('page-title', 'Dashboard')</div>
                        </div>
                    </div>

                    {{-- Right Actions: Mobile = Strictly Account Icon + Notifications/CTA (NO HAMBURGER); Desktop = Topbar actions + Notification Bell + Dropdown --}}
                    <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                        <div class="hidden sm:flex items-center gap-2">
                            @yield('topbar-actions')
                        </div>

                        <a href="{{ route('notifications.index') }}" aria-label="Notifications" class="qs-bell-link relative w-10 h-10 rounded-full border border-beige-200 bg-white hover:bg-cream-100 text-charcoal-900 flex items-center justify-center shadow-sm transition active:scale-95 shrink-0">
                            <x-icon name="bell" class="w-4 h-4 text-charcoal-800" />
                            @if($unreadAlerts > 0)
                                <span class="qs-unread-pill absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 rounded-full bg-gold-500 text-charcoal-900 text-[10px] font-bold flex items-center justify-center">{{ $unreadAlerts }}</span>
                            @endif
                        </a>

                        {{-- Mobile Quick Account Icon + Primary CTA (Strictly Zero Hamburger) --}}
                        <a href="{{ $profileRoute }}" aria-label="My Profile" class="lg:hidden w-10 h-10 rounded-full border border-beige-200 bg-white hover:bg-cream-100 text-charcoal-900 flex items-center justify-center shadow-sm transition active:scale-95 shrink-0">
                            @if($authUser->avatar_url)
                                <img src="{{ $authUser->avatar_url }}" alt="{{ $authUser->name }}" class="w-full h-full rounded-full object-cover">
                            @else
                                <x-icon name="user" class="w-4 h-4 text-charcoal-800" />
                            @endif
                        </a>

                        @if($role === 'owner')
                            <a href="{{ route('owner.properties.create') }}" class="lg:hidden qs-shine qs-btn-gold px-3.5 py-2 rounded-full text-xs whitespace-nowrap min-h-[38px] inline-flex items-center gap-1">
                                <x-icon name="plus" class="w-3.5 h-3.5" />
                                <span>Add House</span>
                            </a>
                        @else
                            <button type="button" data-open-dialog="logoutConfirmModal" class="lg:hidden px-3 py-2 rounded-full border border-beige-200 bg-white hover:bg-danger-50 text-xs font-semibold text-charcoal-800 hover:text-danger-700 whitespace-nowrap min-h-[38px] inline-flex items-center gap-1.5 transition active:scale-95">
                                <x-icon name="log-out" class="w-3.5 h-3.5" />
                                <span>Sign Out</span>
                            </button>
                        @endif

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

            <main id="main-content" tabindex="-1" class="flex-1 p-4 sm:p-6 lg:p-8 pb-28 lg:pb-10 max-w-7xl w-full mx-auto">
                {{-- Mobile Compact Section Title Banner --}}
                <div class="lg:hidden mb-4">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-gold-700">{{ $roleLabel }}</div>
                    <h1 class="font-display font-extrabold text-xl text-charcoal-900">@yield('page-title', 'Dashboard')</h1>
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

            <button type="button" data-back-to-top aria-label="Back to top" class="qs-back-to-top w-11 h-11 rounded-full bg-charcoal-900 hover:bg-charcoal-800 text-ivory-100 border border-gold-500/50 shadow-elevated flex items-center justify-center active:scale-90 transition">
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
</body>
</html>
