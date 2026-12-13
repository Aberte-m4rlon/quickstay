<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name', 'QuickStay') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen antialiased bg-ivory-100 text-forest-900">
    <a href="#main-content" class="skip-link">Skip to main content</a>
    <main id="main-content" tabindex="-1" class="pb-28 lg:pb-0">
        {{ $slot }}
    </main>

    {{-- Mobile Bottom Navigation Dock on Auth Screens (< lg) --}}
    <nav data-mobile-dock aria-label="Auth mobile navigation" class="lg:hidden qs-mobile-dock grid grid-cols-4 gap-1">
        <a href="{{ route('home') }}" class="qs-dock-item" data-active="false">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5.5v-6h-5v6H4a1 1 0 01-1-1v-9.5z" />
            </svg>
            <span>Explore</span>
        </a>
        <a href="{{ route('home') }}#listings" class="qs-dock-item" data-active="false">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h10" />
            </svg>
            <span>Stays</span>
        </a>
        <a href="{{ route('login') }}" class="qs-dock-item" data-active="{{ request()->routeIs('login') ? 'true' : 'false' }}" @if(request()->routeIs('login')) aria-current="page" @endif>
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M15 12H3" />
            </svg>
            <span>Sign In</span>
        </a>
        <a href="{{ route('register') }}" class="qs-dock-item" data-active="{{ request()->routeIs('register') ? 'true' : 'false' }}" @if(request()->routeIs('register')) aria-current="page" @endif>
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2m8.5-11a4 4 0 11-8 0 4 4 0 018 0zm11 1v6m-3-3h6" />
            </svg>
            <span>Register</span>
        </a>
    </nav>
</body>
</html>
