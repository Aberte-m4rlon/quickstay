<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name', 'QuickStay') }}</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('layouts.partials.vt-head')
</head>
<body class="min-h-screen antialiased bg-ivory-100 text-charcoal-900">
    <a href="#main-content" class="skip-link">Skip to main content</a>

    {{-- Mobile Minimal Top Header (< lg) — Strictly No Hamburger / Menu Button --}}
    <header id="qs-site-header" data-site-header data-scrolled="false" class="lg:hidden sticky top-0 z-40 qs-header">
        <div class="px-4 h-16 flex items-center justify-between gap-3">
            <a href="{{ route('home') }}" class="rounded-xl shrink-0">
                <x-brand-logo size="sm" />
            </a>
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('login') }}" aria-label="Sign In" class="w-10 h-10 rounded-full border border-beige-200 bg-white hover:bg-cream-100 text-charcoal-900 flex items-center justify-center shadow-sm transition">
                    <x-icon name="user" class="w-4 h-4" />
                </a>
                <a href="{{ route('register') }}" class="qs-shine qs-btn-gold px-4 py-2 rounded-full text-xs whitespace-nowrap min-h-[38px] inline-flex items-center">
                    Join Free
                </a>
            </div>
        </div>
    </header>

    <main id="main-content" tabindex="-1" class="pb-24 lg:pb-0">
        {{ $slot }}
    </main>

    {{-- Mobile Bottom Navigation Dock on Auth Screens (< lg) --}}
    <nav data-mobile-dock aria-label="Auth mobile navigation" class="lg:hidden qs-mobile-dock grid grid-cols-4 gap-1">
        <a href="{{ route('home') }}" class="qs-dock-item" data-active="false">
            <x-icon name="home" class="w-5 h-5" />
            <span>Home</span>
        </a>
        <a href="{{ route('home') }}#mindoro-map" class="qs-dock-item" data-active="false">
            <x-icon name="map" class="w-5 h-5" />
            <span>Map</span>
        </a>
        <a href="{{ route('login') }}" class="qs-dock-item" data-active="{{ request()->routeIs('login') ? 'true' : 'false' }}" @if(request()->routeIs('login')) aria-current="page" @endif>
            <x-icon name="log-in" class="w-5 h-5" />
            <span>Sign In</span>
        </a>
        <a href="{{ route('register') }}" class="qs-dock-item" data-active="{{ request()->routeIs('register') ? 'true' : 'false' }}" @if(request()->routeIs('register')) aria-current="page" @endif>
            <x-icon name="user-plus" class="w-5 h-5" />
            <span>Join Free</span>
        </a>
    </nav>
</body>
</html>
