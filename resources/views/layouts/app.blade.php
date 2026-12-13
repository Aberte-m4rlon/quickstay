<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'QuickStay') . ' — Verified Urban Stays')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body id="top" class="min-h-screen flex flex-col bg-ivory-100 text-charcoal-900 antialiased">
    <a href="#main-content" class="skip-link">Skip to main content</a>

    <header data-site-header data-scrolled="false" class="sticky top-0 z-40 qs-header relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-3">
            {{-- Left Brand Logo --}}
            <a href="{{ route('home') }}" class="rounded-xl transition-transform active:scale-95 shrink-0">
                <span class="hidden sm:inline-flex"><x-brand-logo /></span>
                <span class="inline-flex sm:hidden"><x-brand-logo size="sm" /></span>
            </a>

            {{-- Desktop Center Pill Navigation (>= md) --}}
            <nav aria-label="Primary" class="hidden lg:flex items-center gap-1">
                <a href="{{ route('home') }}" class="qs-nav-pill" data-active="{{ request()->routeIs('home') ? 'true' : 'false' }}">
                    <x-icon name="home" class="w-4 h-4 text-gold-600" />
                    <span>Home</span>
                </a>
                <a href="{{ route('home') }}#listings" class="qs-nav-pill">
                    <x-icon name="layout-grid" class="w-4 h-4 text-taupe-500" />
                    <span>Properties</span>
                </a>
                <a href="{{ route('home') }}#about" class="qs-nav-pill">
                    <x-icon name="info" class="w-4 h-4 text-taupe-500" />
                    <span>About</span>
                </a>
                <a href="{{ route('home') }}#faq" class="qs-nav-pill">
                    <x-icon name="help-circle" class="w-4 h-4 text-taupe-500" />
                    <span>FAQ</span>
                </a>
                <a href="{{ route('home') }}#contact" class="qs-nav-pill">
                    <x-icon name="mail" class="w-4 h-4 text-taupe-500" />
                    <span>Contact</span>
                </a>
            </nav>

            {{-- Desktop Header Actions (>= md) --}}
            <div class="hidden md:flex items-center gap-2.5 shrink-0">
                @auth
                    <x-dropdown align="right" width="56">
                        <x-slot name="trigger">
                            <button type="button" class="inline-flex items-center gap-2.5 pl-2 pr-3 py-1.5 rounded-full border border-beige-200 bg-white hover:bg-cream-100 text-sm font-semibold text-charcoal-900 shadow-sm transition">
                                @if(auth()->user()->avatar_url)
                                    <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="w-7 h-7 rounded-full object-cover">
                                @else
                                    <span class="w-7 h-7 rounded-full bg-gold-100 text-gold-700 text-xs font-bold flex items-center justify-center">
                                        {{ auth()->user()->initials }}
                                    </span>
                                @endif
                                <span class="max-w-[8rem] truncate">{{ auth()->user()->name }}</span>
                                <x-icon name="chevron-down" class="w-4 h-4 text-taupe-500" />
                            </button>
                        </x-slot>
                        <x-slot name="content">
                            <div class="px-4 py-2.5 border-b border-beige-100">
                                <div class="text-xs font-bold uppercase tracking-wider text-gold-700">{{ ucfirst(auth()->user()->role ?? 'member') }}</div>
                                <div class="text-xs text-taupe-500 truncate">{{ auth()->user()->email }}</div>
                            </div>
                            <x-dropdown-link :href="route('dashboard')">
                                <x-icon name="layout-dashboard" class="w-4 h-4 text-gold-600" />
                                <span>My Dashboard</span>
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('profile.edit')">
                                <x-icon name="user" class="w-4 h-4 text-taupe-500" />
                                <span>Account &amp; Profile</span>
                            </x-dropdown-link>
                            <div class="border-t border-beige-100 my-1"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="flex items-center gap-2.5 w-full px-4 py-2.5 text-start text-sm font-semibold text-danger-700 hover:bg-danger-50 transition">
                                    <x-icon name="log-out" class="w-4 h-4" />
                                    <span>Sign Out</span>
                                </button>
                            </form>
                        </x-slot>
                    </x-dropdown>

                    <a href="{{ route('dashboard') }}" class="qs-shine qs-btn-gold inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-sm shadow-sm min-h-[40px] whitespace-nowrap">
                        <span>Dashboard</span>
                        <x-icon name="arrow-right" class="w-4 h-4" />
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-beige-200 bg-white hover:bg-cream-100 text-sm font-semibold text-charcoal-900 shadow-sm transition min-h-[40px] whitespace-nowrap">
                        <x-icon name="user" class="w-4 h-4 text-taupe-600" />
                        <span>Sign In</span>
                    </a>
                    <a href="{{ route('register') }}" class="qs-shine qs-btn-gold inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-sm shadow-sm min-h-[40px] whitespace-nowrap">
                        <span>Join Free</span>
                        <x-icon name="arrow-right" class="w-4 h-4" />
                    </a>
                @endauth
            </div>

            {{-- Mobile Header Actions (< md): STRICTLY NO HAMBURGER / NO MENU BUTTON --}}
            <div class="flex md:hidden items-center gap-2 shrink-0">
                @auth
                    <a href="{{ route('profile.edit') }}" aria-label="Account profile" class="w-10 h-10 rounded-full border border-beige-200 bg-white hover:bg-cream-100 text-charcoal-900 flex items-center justify-center shadow-sm transition active:scale-95">
                        @if(auth()->user()->avatar_url)
                            <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="w-full h-full rounded-full object-cover">
                        @else
                            <x-icon name="user" class="w-4 h-4 text-charcoal-800" />
                        @endif
                    </a>
                    <a href="{{ route('dashboard') }}" class="qs-shine qs-btn-gold px-3.5 py-2 rounded-full text-xs whitespace-nowrap min-h-[38px] inline-flex items-center gap-1">
                        <span>Dashboard</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" aria-label="Sign In" class="w-10 h-10 rounded-full border border-beige-200 bg-white hover:bg-cream-100 text-charcoal-900 flex items-center justify-center shadow-sm transition active:scale-95">
                        <x-icon name="user" class="w-4 h-4 text-charcoal-800" />
                    </a>
                    <a href="{{ route('register') }}" class="qs-shine qs-btn-gold px-4 py-2 rounded-full text-xs whitespace-nowrap min-h-[38px] inline-flex items-center">
                        <span>Join Free</span>
                    </a>
                @endauth
            </div>
        </div>
        <div class="qs-scroll-progress" aria-hidden="true"></div>
    </header>

    <main id="main-content" tabindex="-1" class="flex-1">
        @if(session('success'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
                <div role="status" class="flex items-center gap-3 px-4 py-3 rounded-2xl bg-success-50 border border-success-200 text-success-800 text-sm font-medium shadow-sm">
                    <x-icon name="check-circle-2" class="w-5 h-5 text-success-600" />
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
                <div role="alert" class="flex items-start gap-3 px-4 py-3 rounded-2xl bg-danger-50 border border-danger-200 text-danger-800 text-sm font-medium shadow-sm">
                    <x-icon name="alert-circle" class="w-5 h-5 text-danger-600 mt-0.5" />
                    <span>{{ $errors->first() }}</span>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    {{-- Floating Back to Top Pill --}}
    <button type="button" data-back-to-top aria-label="Back to top" class="qs-back-to-top w-11 h-11 rounded-full bg-charcoal-900 hover:bg-charcoal-800 text-ivory-100 border border-gold-500/50 shadow-elevated flex items-center justify-center active:scale-90 transition">
        <x-icon name="arrow-up" class="w-5 h-5 text-gold-400" />
    </button>

    {{-- Persistent Mobile Bottom Navigation Bar (< md) --}}
    @hasSection('mobile-dock')
        @yield('mobile-dock')
    @else
        <nav data-mobile-dock aria-label="Mobile bottom navigation" class="md:hidden qs-mobile-dock grid grid-cols-5 gap-1">
            <a href="{{ route('home') }}" class="qs-dock-item" data-active="{{ request()->routeIs('home') ? 'true' : 'false' }}" @if(request()->routeIs('home')) aria-current="page" @endif>
                <x-icon name="home" class="w-5 h-5" />
                <span>Home</span>
            </a>
            <a href="{{ auth()->check() && auth()->user()->role === 'renter' ? route('renter.dashboard') : route('home') . '#featured-scroll' }}" class="qs-dock-item" data-active="false">
                <x-icon name="search" class="w-5 h-5" />
                <span>Search</span>
            </a>
            @if(auth()->check() && auth()->user()->role === 'renter')
                <a href="{{ route('renter.dashboard', ['saved' => 1]) }}" class="qs-dock-item" data-active="false">
                    <x-icon name="heart" class="w-5 h-5" />
                    <span>Favorites</span>
                </a>
                <a href="{{ route('renter.messages.index') }}" class="qs-dock-item" data-active="false">
                    <x-icon name="bell" class="w-5 h-5" />
                    <span>Alerts</span>
                </a>
                <a href="{{ route('renter.profile.edit') }}" class="qs-dock-item" data-active="false">
                    <x-icon name="user" class="w-5 h-5" />
                    <span>Account</span>
                </a>
            @elseif(auth()->check())
                <a href="{{ route('dashboard') }}" class="qs-dock-item" data-active="false">
                    <x-icon name="layout-dashboard" class="w-5 h-5" />
                    <span>Hub</span>
                </a>
                <a href="{{ auth()->user()->role === 'owner' ? route('owner.messages.index') : route('admin.info') }}" class="qs-dock-item" data-active="false">
                    <x-icon name="bell" class="w-5 h-5" />
                    <span>{{ auth()->user()->role === 'owner' ? 'Inbox' : 'System' }}</span>
                </a>
                <a href="{{ route('profile.edit') }}" class="qs-dock-item" data-active="false">
                    <x-icon name="user" class="w-5 h-5" />
                    <span>Account</span>
                </a>
            @else
                <button type="button"
                    data-open-dialog="guestAuthModal"
                    data-dialog-title="Sign in to save favorites"
                    data-dialog-subtitle="Create a free QuickStay account to bookmark stays, compare rates, and chat with verified hosts."
                    class="qs-dock-item" data-active="false">
                    <x-icon name="heart" class="w-5 h-5" />
                    <span>Favorites</span>
                </button>
                <a href="{{ route('home') }}#faq" class="qs-dock-item" data-active="false">
                    <x-icon name="bell" class="w-5 h-5" />
                    <span>Updates</span>
                </a>
                <a href="{{ route('login') }}" class="qs-dock-item" data-active="false">
                    <x-icon name="user" class="w-5 h-5" />
                    <span>Account</span>
                </a>
            @endif
        </nav>
    @endif

    <footer class="bg-charcoal-950 text-ivory-100 border-t border-charcoal-800 pb-24 md:pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
            <div class="flex flex-col sm:flex-row sm:items-center gap-4 sm:gap-8">
                <a href="{{ route('home') }}" class="shrink-0">
                    <x-brand-logo :dark="true" />
                </a>
                <nav aria-label="Footer navigation" class="flex flex-wrap items-center gap-x-5 gap-y-2 text-xs sm:text-sm text-ivory-200/80">
                    <a href="{{ route('home') }}#about" class="hover:text-gold-400 transition">About</a>
                    <a href="{{ route('home') }}#faq" class="hover:text-gold-400 transition">FAQ</a>
                    <button type="button" data-open-dialog="termsModal" class="hover:text-gold-400 transition">Terms of Service</button>
                    <button type="button" data-open-dialog="privacyModal" class="hover:text-gold-400 transition">Privacy Policy</button>
                    <a href="{{ route('home') }}#contact" class="hover:text-gold-400 transition">Contact Us</a>
                </nav>
            </div>

            <div class="flex flex-wrap items-center justify-between w-full lg:w-auto lg:pr-16 gap-4 text-xs text-taupe-400">
                <div class="flex items-center gap-2">
                    <a href="{{ route('home') }}#contact" aria-label="Contact QuickStay by email" class="w-8 h-8 rounded-full bg-charcoal-800 hover:bg-charcoal-700 text-ivory-100 flex items-center justify-center transition">
                        <x-icon name="mail" class="w-4 h-4 text-gold-400" />
                    </a>
                    <a href="{{ route('home') }}#listings" aria-label="Explore verified properties" class="w-8 h-8 rounded-full bg-charcoal-800 hover:bg-charcoal-700 text-ivory-100 flex items-center justify-center transition">
                        <x-icon name="building-2" class="w-4 h-4 text-gold-400" />
                    </a>
                </div>
                <span class="font-medium text-ivory-200">Stay Better. Live Brighter. &copy; {{ date('Y') }}</span>
            </div>
        </div>
    </footer>

    {{-- Terms of Service Dialog --}}
    <dialog id="termsModal" class="qs-dialog" closedby="any" aria-labelledby="termsModalTitle">
        <div class="p-6 sm:p-7 space-y-4">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-cream-100 text-gold-700 border border-beige-200">
                        Platform Policy
                    </span>
                    <h2 id="termsModalTitle" class="text-xl font-bold text-charcoal-900 mt-1">Terms of Service</h2>
                </div>
                <button type="button" data-close-dialog aria-label="Close Terms of Service" class="w-9 h-9 rounded-full bg-cream-100 hover:bg-cream-200 text-charcoal-800 border border-beige-200 flex items-center justify-center">
                    <x-icon name="x" class="w-4 h-4" />
                </button>
            </div>
            <div class="text-sm text-taupe-600 space-y-3 leading-relaxed max-h-[55vh] overflow-y-auto pr-1">
                <p>QuickStay connects verified property hosts with prospective renters seeking long-term studios, boarding houses, co-living suites, and urban apartments across the Philippines.</p>
                <p>Property hosts commit to providing truthful pricing, capacity counts, availability statuses, and valid government identification prior to marketplace approval.</p>
                <p>Renters receive direct messaging and viewing inquiry access free of platform surcharge. Final lease terms and security deposits are agreed directly between verified hosts and residents.</p>
            </div>
            <div class="flex justify-end pt-2 border-t border-beige-100">
                <button type="button" data-close-dialog class="qs-btn-dark px-5 py-2.5 rounded-xl text-sm min-h-[42px]">Close</button>
            </div>
        </div>
    </dialog>

    {{-- Privacy Policy Dialog --}}
    <dialog id="privacyModal" class="qs-dialog" closedby="any" aria-labelledby="privacyModalTitle">
        <div class="p-6 sm:p-7 space-y-4">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-cream-100 text-gold-700 border border-beige-200">
                        Privacy &amp; Safety
                    </span>
                    <h2 id="privacyModalTitle" class="text-xl font-bold text-charcoal-900 mt-1">Privacy Policy</h2>
                </div>
                <button type="button" data-close-dialog aria-label="Close Privacy Policy" class="w-9 h-9 rounded-full bg-cream-100 hover:bg-cream-200 text-charcoal-800 border border-beige-200 flex items-center justify-center">
                    <x-icon name="x" class="w-4 h-4" />
                </button>
            </div>
            <div class="text-sm text-taupe-600 space-y-3 leading-relaxed max-h-[55vh] overflow-y-auto pr-1">
                <p>Exact street addresses, full photo galleries, housemate profiles, and resident contact details remain masked for unauthenticated visitors to safeguard current residents.</p>
                <p>Host government ID uploads are stored securely and reviewed exclusively by authorized QuickStay administrators for account verification.</p>
                <p>You may update or clear optional profile fields anytime from your account profile settings.</p>
            </div>
            <div class="flex justify-end pt-2 border-t border-beige-100">
                <button type="button" data-close-dialog class="qs-btn-dark px-5 py-2.5 rounded-xl text-sm min-h-[42px]">Close</button>
            </div>
        </div>
    </dialog>
</body>
</html>
