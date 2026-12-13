<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'QuickStay') . ' — Verified Urban Stays')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-ivory-100 text-forest-900 antialiased">
    <a href="#main-content" class="skip-link">Skip to main content</a>

    <header data-site-header data-scrolled="false" class="sticky top-0 z-40 qs-glass-header relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-14 sm:h-16 flex items-center justify-between gap-3 sm:gap-4">
            <a href="{{ route('home') }}" class="rounded-lg transition-transform active:scale-95">
                <x-brand-logo />
            </a>

            <nav aria-label="Primary" class="hidden md:flex items-center gap-7 text-sm font-semibold text-forest-800">
                <a href="{{ route('home') }}#featured-scroll" class="qs-nav-link hover:text-forest-600 transition">Explore Stays</a>
                <a href="{{ route('home') }}#listings" class="qs-nav-link hover:text-forest-600 transition">Verified Directory</a>
                <a href="{{ route('home') }}#how-it-works" class="qs-nav-link hover:text-forest-600 transition">How It Works</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="qs-nav-link hover:text-forest-600 transition">My Dashboard</a>
                @else
                    <a href="{{ route('register') }}?role=owner" class="qs-nav-link hover:text-forest-600 transition">List a Property</a>
                @endauth
            </nav>

            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                @auth
                    <a href="{{ route('dashboard') }}" class="qs-shine inline-flex items-center gap-2 px-3.5 sm:px-4 py-2 rounded-xl bg-forest-700 hover:bg-forest-800 text-white text-xs sm:text-sm font-semibold shadow-sm transition min-h-[38px] sm:min-h-[40px] whitespace-nowrap">
                        <span>Dashboard</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-3 sm:px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold text-forest-800 hover:bg-forest-50 transition min-h-[38px] sm:min-h-[40px] inline-flex items-center whitespace-nowrap">
                        Sign In
                    </a>
                    <a href="{{ route('register') }}" class="qs-shine px-3.5 sm:px-4 py-2 rounded-xl bg-forest-700 hover:bg-forest-800 text-white text-xs sm:text-sm font-semibold shadow-sm transition min-h-[38px] sm:min-h-[40px] inline-flex items-center whitespace-nowrap active:scale-95">
                        Get Started
                    </a>
                @endauth
            </div>
        </div>
        <div class="qs-scroll-progress" aria-hidden="true"></div>
    </header>

    <main id="main-content" tabindex="-1" class="flex-1">
        @if(session('success'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
                <div role="status" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm font-medium shadow-sm">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    @hasSection('mobile-dock')
        @yield('mobile-dock')
    @endif

    <footer class="bg-forest-950 text-forest-100 mt-16 border-t border-forest-800 @hasSection('mobile-dock') pb-28 md:pb-10 @endif">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
            <div>
                <x-brand-logo :dark="true" />
                <p class="text-sm text-forest-200/80 mt-2 max-w-md">
                    Verified boarding houses, co-living suites, and urban studios across Metro Manila and Cebu.
                </p>
            </div>
            <div class="text-sm text-forest-200/75 flex flex-wrap gap-6">
                <a href="{{ route('home') }}#featured-scroll" class="hover:text-white transition">Browse Stays</a>
                <a href="{{ route('login') }}" class="hover:text-white transition">Sign In</a>
                <a href="{{ route('register') }}" class="hover:text-white transition">Create Account</a>
                <span>© {{ date('Y') }} QuickStay</span>
            </div>
        </div>
    </footer>
</body>
</html>
