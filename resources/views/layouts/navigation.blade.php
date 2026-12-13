<nav class="bg-ivory-100 border-b border-beige-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex justify-between items-center gap-3">
        <a href="{{ route('home') }}" class="shrink-0">
            <x-brand-logo size="sm" />
        </a>

        @auth
            <div class="hidden md:flex items-center gap-2">
                <a href="{{ route('dashboard') }}" class="qs-nav-pill" data-active="{{ request()->routeIs('*.dashboard') ? 'true' : 'false' }}">
                    <x-icon name="layout-dashboard" class="w-4 h-4 text-gold-600" />
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('profile.edit') }}" class="qs-nav-pill" data-active="{{ request()->routeIs('profile.edit') ? 'true' : 'false' }}">
                    <x-icon name="user" class="w-4 h-4 text-taupe-500" />
                    <span>Profile</span>
                </a>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('profile.edit') }}" aria-label="Account profile" class="w-10 h-10 rounded-full border border-beige-200 bg-white hover:bg-cream-100 text-charcoal-900 flex items-center justify-center shadow-sm">
                    <x-icon name="user" class="w-4 h-4" />
                </a>
                <a href="{{ route('dashboard') }}" class="qs-btn-gold px-4 py-2 rounded-full text-xs">Dashboard</a>
            </div>
        @else
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('login') }}" aria-label="Sign In" class="w-10 h-10 md:w-auto md:px-4 rounded-full border border-beige-200 bg-white hover:bg-cream-100 text-charcoal-900 flex items-center justify-center gap-1.5 text-sm font-semibold shadow-sm">
                    <x-icon name="user" class="w-4 h-4" />
                    <span class="hidden md:inline">Sign In</span>
                </a>
                <a href="{{ route('register') }}" class="qs-btn-gold px-4 py-2 rounded-full text-xs md:text-sm">Join Free</a>
            </div>
        @endauth
    </div>
</nav>
