<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Workspace — QuickStay')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-ivory-100 text-forest-900 antialiased">
    <a href="#main-content" class="skip-link">Skip to main content</a>

    @php
        $authUser = auth()->user();
        $role = $authUser->role ?? 'renter';
        $roleLabel = match($role) {
            'admin' => 'Platform Admin',
            'owner' => 'Property Host',
            default => 'Renter Hub',
        };
    @endphp

    <div class="min-h-screen flex">
        {{-- Persistent Desktop Sidebar --}}
        <aside class="hidden lg:flex lg:flex-col lg:w-64 lg:shrink-0 bg-forest-950 text-ivory-100 border-r border-forest-800 sticky top-0 h-screen overflow-y-auto">
            <div class="p-6 border-b border-forest-800/80">
                <a href="{{ route('home') }}" class="inline-block rounded-lg">
                    <x-brand-logo :dark="true" size="lg" />
                </a>
            </div>

            <div class="px-5 py-5 border-b border-forest-800/80">
                <div class="flex items-center gap-3 p-3 rounded-2xl bg-forest-900/90 border border-forest-700/60">
                    @if($authUser->avatar_url)
                        <img src="{{ $authUser->avatar_url }}" alt="{{ $authUser->name }}" class="w-11 h-11 rounded-full object-cover ring-2 ring-moss-500/50 shrink-0">
                    @else
                        <div class="w-11 h-11 rounded-full bg-moss-600 text-white font-bold flex items-center justify-center shrink-0">
                            {{ $authUser->initials }}
                        </div>
                    @endif
                    <div class="min-w-0">
                        <div class="font-semibold text-sm text-white truncate">{{ $authUser->name }}</div>
                        <div class="text-xs text-moss-400 font-medium">{{ $roleLabel }}</div>
                    </div>
                </div>
            </div>

            <nav aria-label="Workspace navigation" class="flex-1 p-4 space-y-1.5">
                @yield('sidebar-links')
            </nav>

            <div class="p-4 border-t border-forest-800/80 space-y-2">
                <a href="{{ route('home') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-forest-200 hover:bg-forest-900 hover:text-white transition">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span>Public Site</span>
                </a>
                <button type="button" data-open-dialog="logoutConfirmModal" class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold text-rose-300 hover:bg-rose-950/60 hover:text-rose-200 transition">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span>Sign Out</span>
                </button>
            </div>
        </aside>

        {{-- Mobile Native <dialog> Navigation Drawer --}}
        <dialog id="mobileNavDrawer" class="qs-drawer lg:hidden" aria-label="Navigation menu">
            <div class="qs-drawer-panel flex flex-col justify-between">
                <div>
                    <div class="p-5 flex items-center justify-between border-b border-forest-800">
                        <x-brand-logo :dark="true" />
                        <button id="mobileDrawerCloseBtn" type="button" aria-label="Close navigation menu" class="w-10 h-10 rounded-xl bg-forest-900 text-white flex items-center justify-center hover:bg-forest-800" autofocus>
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    <nav aria-label="Mobile navigation" class="p-4 space-y-1.5">
                        @yield('sidebar-links')
                    </nav>
                </div>
                <div class="p-4 border-t border-forest-800 space-y-2">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-forest-200 hover:bg-forest-900">Public Site</a>
                    <button type="button" data-open-dialog="logoutConfirmModal" class="w-full text-left flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold text-rose-300 hover:bg-rose-950/60">Sign Out</button>
                </div>
            </div>
        </dialog>

        {{-- Right Main Workspace Area --}}
        <div class="flex-1 min-w-0 flex flex-col">
            <header data-site-header data-scrolled="false" class="sticky top-0 z-30 qs-glass-header relative">
                <div class="qs-scroll-progress" aria-hidden="true"></div>
                <div class="px-4 sm:px-6 lg:px-8 h-14 sm:h-16 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3 min-w-0">
                        <a href="{{ route('home') }}" class="lg:hidden rounded-lg transition-transform active:scale-95 shrink-0" aria-label="QuickStay Home">
                            <span class="w-8 h-8 rounded-xl bg-gradient-to-br from-forest-600 to-forest-900 text-white flex items-center justify-center shadow-sm">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5.5v-6h-5v6H4a1 1 0 01-1-1v-9.5z" />
                                </svg>
                            </span>
                        </a>
                        <div class="min-w-0">
                            <div class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-forest-600">{{ $roleLabel }}</div>
                            <div class="font-bold text-sm sm:text-lg text-forest-900 truncate">@yield('page-title', 'Dashboard')</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 sm:gap-3">
                        @yield('topbar-actions')
                    </div>
                </div>
            </header>

            <main id="main-content" tabindex="-1" class="flex-1 p-4 sm:p-6 lg:p-8 pb-28 lg:pb-8 max-w-7xl w-full mx-auto">
                @if(session('success'))
                    <div role="status" class="mb-6 flex items-center gap-3 px-4 py-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm font-medium shadow-sm">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div role="alert" class="mb-6 px-4 py-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 text-sm shadow-sm">
                        <div class="font-semibold mb-1">Please fix the following:</div>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>

            <button type="button" data-back-to-top aria-label="Back to top" class="qs-back-to-top w-11 h-11 rounded-full bg-forest-900/90 hover:bg-forest-800 text-white border border-moss-500/40 shadow-elevated flex items-center justify-center backdrop-blur-md active:scale-90 transition">
                <svg class="w-5 h-5 text-moss-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
                </svg>
            </button>

            @hasSection('mobile-dock')
                @yield('mobile-dock')
            @endif
        </div>
    </div>

    {{-- Shared Logout Confirmation Native <dialog> --}}
    <dialog id="logoutConfirmModal" class="qs-dialog" closedby="any" aria-labelledby="logoutModalTitle">
        <div class="p-6">
            <h1 id="logoutModalTitle" class="text-xl font-bold text-forest-900">Sign out of QuickStay?</h1>
            <p class="text-sm text-slate-600 mt-2">You can sign back in anytime with your email and password.</p>
            <div class="mt-6 flex items-center justify-end gap-3">
                <button type="button" data-close-dialog autofocus class="px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-700 hover:bg-slate-50 min-h-[42px]">
                    Cancel
                </button>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold shadow-sm min-h-[42px]">
                        Yes, Sign Out
                    </button>
                </form>
            </div>
        </div>
    </dialog>

    {{-- Shared Delete / Action Confirmation Native <dialog> --}}
    <dialog id="confirmActionModal" class="qs-dialog" closedby="any" aria-labelledby="confirmActionTitle">
        <div class="p-6">
            <h1 id="confirmActionTitle" data-dialog-title-target class="text-xl font-bold text-forest-900">Confirm action</h1>
            <p data-dialog-subtitle-target class="text-sm text-slate-600 mt-2">Are you sure you want to proceed?</p>
            <form method="POST" action="" class="mt-6 flex items-center justify-end gap-3">
                @csrf
                @method('DELETE')
                <button type="button" data-close-dialog autofocus class="px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-700 hover:bg-slate-50 min-h-[42px]">
                    Cancel
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold shadow-sm min-h-[42px]">
                    Confirm Delete
                </button>
            </form>
        </div>
    </dialog>
</body>
</html>
