@extends('layouts.workspace')

@php
    $ownerUser = auth()->user();
    $ownerUnreadCount = $ownerUser ? $ownerUser->unreadMessagesCount() : 0;
    $ownerUnreadNotifs = $ownerUser ? $ownerUser->unreadNotificationsCount() : 0;
    $ownerBadgeRow = $ownerUser ? \Illuminate\Support\Facades\DB::selectOne("
        SELECT
            (SELECT COUNT(*) FROM rental_applications ra INNER JOIN properties p ON p.id = ra.property_id WHERE p.owner_id = ? AND ra.status = 'pending') AS pending_apps,
            (SELECT COUNT(*) FROM payments WHERE owner_id = ? AND status = 'pending') AS pending_payments
    ", [$ownerUser->id, $ownerUser->id]) : null;
    $pendingAppsBadge = (int) ($ownerBadgeRow->pending_apps ?? 0);
    $pendingPaymentsBadge = (int) ($ownerBadgeRow->pending_payments ?? 0);

    $linkCls = fn(bool $active) => $active
        ? 'flex items-center justify-between gap-2.5 px-3.5 py-2 rounded-xl bg-gold-500 text-charcoal-900 font-bold text-[13px] shadow-sm transition'
        : 'flex items-center justify-between gap-2.5 px-3.5 py-2 rounded-xl text-charcoal-800 hover:bg-white hover:shadow-sm font-medium text-[13px] transition';

    $groupCls = 'px-3.5 pt-3 pb-1 text-[10px] font-extrabold uppercase tracking-[0.12em] text-taupe-500';
@endphp

@section('sidebar-links')
    <div class="space-y-0.5 pb-4">
        <div class="{{ $groupCls }}">Overview</div>
        <a href="{{ route('owner.dashboard') }}" class="{{ $linkCls(request()->routeIs('owner.dashboard')) }}" @if(request()->routeIs('owner.dashboard')) aria-current="page" @endif>
            <span class="flex items-center gap-2.5"><x-icon name="layout-dashboard" class="w-4 h-4" /><span>Dashboard</span></span>
        </a>

        <div class="{{ $groupCls }}">Property Management</div>
        <a href="{{ route('owner.properties.index') }}" class="{{ $linkCls(request()->routeIs('owner.properties.*')) }}" @if(request()->routeIs('owner.properties.*')) aria-current="page" @endif>
            <span class="flex items-center gap-2.5"><x-icon name="building-2" class="w-4 h-4" /><span>My Boarding Houses</span></span>
        </a>
        <a href="{{ route('owner.rooms.index') }}" class="{{ $linkCls(request()->routeIs('owner.rooms.*')) }}" @if(request()->routeIs('owner.rooms.*')) aria-current="page" @endif>
            <span class="flex items-center gap-2.5"><x-icon name="bed-double" class="w-4 h-4" /><span>Rooms &amp; Bedspaces</span></span>
        </a>
        <a href="{{ route('owner.tenants.index') }}" class="{{ $linkCls(request()->routeIs('owner.tenants.*')) }}" @if(request()->routeIs('owner.tenants.*')) aria-current="page" @endif>
            <span class="flex items-center gap-2.5"><x-icon name="users" class="w-4 h-4" /><span>Tenants</span></span>
        </a>

        <div class="{{ $groupCls }}">Rental Management</div>
        <a href="{{ route('owner.applications.index') }}" class="{{ $linkCls(request()->routeIs('owner.applications.*')) }}" @if(request()->routeIs('owner.applications.*')) aria-current="page" @endif>
            <span class="flex items-center gap-2.5"><x-icon name="clipboard-check" class="w-4 h-4" /><span>Applications</span></span>
            @if($pendingAppsBadge > 0)
                <span class="inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-full text-[11px] font-bold bg-charcoal-900 text-gold-400">{{ $pendingAppsBadge }}</span>
            @endif
        </a>
        <a href="{{ route('owner.reservations.index') }}" class="{{ $linkCls(request()->routeIs('owner.reservations.*')) }}" @if(request()->routeIs('owner.reservations.*')) aria-current="page" @endif>
            <span class="flex items-center gap-2.5"><x-icon name="calendar" class="w-4 h-4" /><span>Reservations</span></span>
        </a>
        <a href="{{ route('owner.contracts.index') }}" class="{{ $linkCls(request()->routeIs('owner.contracts.*')) }}" @if(request()->routeIs('owner.contracts.*')) aria-current="page" @endif>
            <span class="flex items-center gap-2.5"><x-icon name="file-text" class="w-4 h-4" /><span>Rental Contracts</span></span>
        </a>
        <a href="{{ route('owner.billing.index') }}" class="{{ $linkCls(request()->routeIs('owner.billing.*') || request()->routeIs('owner.invoices.*')) }}" @if(request()->routeIs('owner.billing.*') || request()->routeIs('owner.invoices.*')) aria-current="page" @endif>
            <span class="flex items-center gap-2.5"><x-icon name="receipt" class="w-4 h-4" /><span>Billing &amp; Invoices</span></span>
        </a>
        <a href="{{ route('owner.balances.index') }}" class="{{ $linkCls(request()->routeIs('owner.balances.*')) }}" @if(request()->routeIs('owner.balances.*')) aria-current="page" @endif>
            <span class="flex items-center gap-2.5"><x-icon name="wallet" class="w-4 h-4" /><span>Outstanding Balances</span></span>
        </a>
        <a href="{{ route('owner.billing.index') }}#pending-verifications" class="{{ $linkCls(false) }}">
            <span class="flex items-center gap-2.5"><x-icon name="credit-card" class="w-4 h-4" /><span>Payment Collection</span></span>
            @if($pendingPaymentsBadge > 0)
                <span class="inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-full text-[11px] font-bold bg-charcoal-900 text-gold-400">{{ $pendingPaymentsBadge }}</span>
            @endif
        </a>
        <a href="{{ route('owner.payments.history') }}" class="{{ $linkCls(request()->routeIs('owner.payments.*') || request()->routeIs('owner.receipts.*')) }}" @if(request()->routeIs('owner.payments.*') || request()->routeIs('owner.receipts.*')) aria-current="page" @endif>
            <span class="flex items-center gap-2.5"><x-icon name="check-circle-2" class="w-4 h-4" /><span>Payment History</span></span>
        </a>

        <div class="{{ $groupCls }}">Operations</div>
        <a href="{{ route('owner.expenses.index') }}" class="{{ $linkCls(request()->routeIs('owner.expenses.*')) }}" @if(request()->routeIs('owner.expenses.*')) aria-current="page" @endif>
            <span class="flex items-center gap-2.5"><x-icon name="trending-down" class="w-4 h-4" /><span>Expenses</span></span>
        </a>
        <a href="{{ route('owner.maintenance.index') }}" class="{{ $linkCls(request()->routeIs('owner.maintenance.*')) }}" @if(request()->routeIs('owner.maintenance.*')) aria-current="page" @endif>
            <span class="flex items-center gap-2.5"><x-icon name="wrench" class="w-4 h-4" /><span>Maintenance</span></span>
        </a>
        <a href="{{ route('owner.messages.index') }}" class="{{ $linkCls(request()->routeIs('owner.messages.*')) }}" @if(request()->routeIs('owner.messages.*')) aria-current="page" @endif>
            <span class="flex items-center gap-2.5"><x-icon name="message-square" class="w-4 h-4" /><span>Messages</span></span>
            @if($ownerUnreadCount > 0)
                <span class="inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-full text-[11px] font-bold bg-charcoal-900 text-gold-400">{{ $ownerUnreadCount }}</span>
            @endif
        </a>
        <a href="{{ route('owner.notifications.index') }}" class="{{ $linkCls(request()->routeIs('owner.notifications.*')) }}" @if(request()->routeIs('owner.notifications.*')) aria-current="page" @endif>
            <span class="flex items-center gap-2.5"><x-icon name="bell" class="w-4 h-4" /><span>Notifications</span></span>
            @if($ownerUnreadNotifs > 0)
                <span class="inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-full text-[11px] font-bold bg-charcoal-900 text-gold-400">{{ $ownerUnreadNotifs }}</span>
            @endif
        </a>

        <div class="{{ $groupCls }}">Analytics</div>
        <a href="{{ route('owner.reports.index') }}" class="{{ $linkCls(request()->routeIs('owner.reports.index')) }}" @if(request()->routeIs('owner.reports.index')) aria-current="page" @endif>
            <span class="flex items-center gap-2.5"><x-icon name="bar-chart-3" class="w-4 h-4" /><span>Financial Reports</span></span>
        </a>
        <a href="{{ route('owner.reports.occupancy') }}" class="{{ $linkCls(request()->routeIs('owner.reports.occupancy')) }}" @if(request()->routeIs('owner.reports.occupancy')) aria-current="page" @endif>
            <span class="flex items-center gap-2.5"><x-icon name="trending-up" class="w-4 h-4" /><span>Occupancy Reports</span></span>
        </a>

        <div class="{{ $groupCls }}">Account</div>
        <a href="{{ route('owner.verification') }}" class="{{ $linkCls(request()->routeIs('owner.verification*')) }}" @if(request()->routeIs('owner.verification*')) aria-current="page" @endif>
            <span class="flex items-center gap-2.5"><x-icon name="badge-check" class="w-4 h-4" /><span>Owner Verification</span></span>
        </a>
        <a href="{{ route('owner.profile.edit') }}" class="{{ $linkCls(request()->routeIs('owner.profile.*')) }}" @if(request()->routeIs('owner.profile.*')) aria-current="page" @endif>
            <span class="flex items-center gap-2.5"><x-icon name="user" class="w-4 h-4" /><span>Profile</span></span>
        </a>
        <a href="{{ route('owner.settings') }}" class="{{ $linkCls(request()->routeIs('owner.settings*')) }}" @if(request()->routeIs('owner.settings*')) aria-current="page" @endif>
            <span class="flex items-center gap-2.5"><x-icon name="settings" class="w-4 h-4" /><span>Settings</span></span>
        </a>
        <a href="{{ route('owner.support.index') }}" class="{{ $linkCls(request()->routeIs('owner.support.*')) }}" @if(request()->routeIs('owner.support.*')) aria-current="page" @endif>
            <span class="flex items-center gap-2.5"><x-icon name="headphones" class="w-4 h-4" /><span>Support</span></span>
        </a>
    </div>
@endsection

@section('mobile-dock')
    <nav data-mobile-dock aria-label="Owner mobile navigation" class="lg:hidden qs-mobile-dock grid grid-cols-5 gap-1">
        <a href="{{ route('owner.dashboard') }}" class="qs-dock-item" data-active="{{ request()->routeIs('owner.dashboard') ? 'true' : 'false' }}" @if(request()->routeIs('owner.dashboard')) aria-current="page" @endif>
            <x-icon name="layout-dashboard" class="w-5 h-5" />
            <span>Home</span>
        </a>
        <a href="{{ route('owner.rooms.index') }}" class="qs-dock-item" data-active="{{ request()->routeIs('owner.rooms.*') ? 'true' : 'false' }}" @if(request()->routeIs('owner.rooms.*')) aria-current="page" @endif>
            <x-icon name="bed-double" class="w-5 h-5" />
            <span>Rooms</span>
        </a>
        <a href="{{ route('owner.tenants.index') }}" class="qs-dock-item" data-active="{{ request()->routeIs('owner.tenants.*') ? 'true' : 'false' }}" @if(request()->routeIs('owner.tenants.*')) aria-current="page" @endif>
            <x-icon name="users" class="w-5 h-5" />
            <span>Tenants</span>
        </a>
        <a href="{{ route('owner.balances.index') }}" class="qs-dock-item relative" data-active="{{ request()->routeIs('owner.balances.*') || request()->routeIs('owner.billing.*') ? 'true' : 'false' }}" @if(request()->routeIs('owner.balances.*') || request()->routeIs('owner.billing.*')) aria-current="page" @endif>
            <x-icon name="wallet" class="w-5 h-5" />
            <span>Billing</span>
            @if($pendingPaymentsBadge > 0)
                <span class="absolute top-1.5 right-3 w-2 h-2 rounded-full bg-gold-500"></span>
            @endif
        </a>
        <button type="button" data-open-dialog="ownerModulesModal" class="qs-dock-item" data-active="false">
            <x-icon name="layout-grid" class="w-5 h-5" />
            <span>Modules</span>
        </button>
    </nav>

    {{-- Clean Owner All-Modules Quick Launcher Dialog (replaces any header hamburger menu cleanly) --}}
    <dialog id="ownerModulesModal" class="qs-dialog" closedby="any" aria-labelledby="ownerModulesModalTitle">
        <div class="p-5 sm:p-6 space-y-4">
            <div class="flex items-center justify-between gap-3 border-b border-beige-100 pb-3">
                <div>
                    <div class="text-[11px] font-bold uppercase tracking-wider text-gold-700">Owner Portal</div>
                    <h2 id="ownerModulesModalTitle" class="font-display text-lg font-extrabold text-charcoal-900">Boarding Management Modules</h2>
                </div>
                <button type="button" data-close-dialog aria-label="Close modules launcher" class="w-9 h-9 rounded-full bg-cream-100 border border-beige-200 flex items-center justify-center text-charcoal-800">
                    <x-icon name="x" class="w-4 h-4" />
                </button>
            </div>

            <div class="grid grid-cols-2 gap-2.5 max-h-[60vh] overflow-y-auto pr-1 text-xs">
                <a href="{{ route('owner.properties.index') }}" class="p-3 rounded-xl border border-beige-200 bg-ivory-100 hover:border-gold-400 flex items-center gap-2 font-semibold text-charcoal-900">
                    <x-icon name="building-2" class="w-4 h-4 text-gold-600" /><span>Boarding Houses</span>
                </a>
                <a href="{{ route('owner.billing.index') }}" class="p-3 rounded-xl border border-beige-200 bg-ivory-100 hover:border-gold-400 flex items-center gap-2 font-semibold text-charcoal-900">
                    <x-icon name="receipt" class="w-4 h-4 text-gold-600" /><span>Invoices &amp; Collect</span>
                </a>
                <a href="{{ route('owner.balances.index') }}" class="p-3 rounded-xl border border-beige-200 bg-ivory-100 hover:border-gold-400 flex items-center gap-2 font-semibold text-charcoal-900">
                    <x-icon name="wallet" class="w-4 h-4 text-gold-600" /><span>Balances</span>
                </a>
                <a href="{{ route('owner.payments.history') }}" class="p-3 rounded-xl border border-beige-200 bg-ivory-100 hover:border-gold-400 flex items-center gap-2 font-semibold text-charcoal-900">
                    <x-icon name="check-circle-2" class="w-4 h-4 text-gold-600" /><span>Payment History</span>
                </a>
                <a href="{{ route('owner.applications.index') }}" class="p-3 rounded-xl border border-beige-200 bg-ivory-100 hover:border-gold-400 flex items-center gap-2 font-semibold text-charcoal-900">
                    <x-icon name="clipboard-check" class="w-4 h-4 text-gold-600" /><span>Applications ({{ $pendingAppsBadge }})</span>
                </a>
                <a href="{{ route('owner.reservations.index') }}" class="p-3 rounded-xl border border-beige-200 bg-ivory-100 hover:border-gold-400 flex items-center gap-2 font-semibold text-charcoal-900">
                    <x-icon name="calendar" class="w-4 h-4 text-gold-600" /><span>Reservations</span>
                </a>
                <a href="{{ route('owner.contracts.index') }}" class="p-3 rounded-xl border border-beige-200 bg-ivory-100 hover:border-gold-400 flex items-center gap-2 font-semibold text-charcoal-900">
                    <x-icon name="file-text" class="w-4 h-4 text-gold-600" /><span>Contracts</span>
                </a>
                <a href="{{ route('owner.expenses.index') }}" class="p-3 rounded-xl border border-beige-200 bg-ivory-100 hover:border-gold-400 flex items-center gap-2 font-semibold text-charcoal-900">
                    <x-icon name="trending-down" class="w-4 h-4 text-gold-600" /><span>Expenses</span>
                </a>
                <a href="{{ route('owner.maintenance.index') }}" class="p-3 rounded-xl border border-beige-200 bg-ivory-100 hover:border-gold-400 flex items-center gap-2 font-semibold text-charcoal-900">
                    <x-icon name="wrench" class="w-4 h-4 text-gold-600" /><span>Maintenance</span>
                </a>
                <a href="{{ route('owner.reports.index') }}" class="p-3 rounded-xl border border-beige-200 bg-ivory-100 hover:border-gold-400 flex items-center gap-2 font-semibold text-charcoal-900">
                    <x-icon name="bar-chart-3" class="w-4 h-4 text-gold-600" /><span>Financial Reports</span>
                </a>
                <a href="{{ route('owner.reports.occupancy') }}" class="p-3 rounded-xl border border-beige-200 bg-ivory-100 hover:border-gold-400 flex items-center gap-2 font-semibold text-charcoal-900">
                    <x-icon name="trending-up" class="w-4 h-4 text-gold-600" /><span>Occupancy Report</span>
                </a>
                <a href="{{ route('owner.messages.index') }}" class="p-3 rounded-xl border border-beige-200 bg-ivory-100 hover:border-gold-400 flex items-center gap-2 font-semibold text-charcoal-900">
                    <x-icon name="message-square" class="w-4 h-4 text-gold-600" /><span>Messages ({{ $ownerUnreadCount }})</span>
                </a>
                <a href="{{ route('owner.settings') }}" class="p-3 rounded-xl border border-beige-200 bg-ivory-100 hover:border-gold-400 flex items-center gap-2 font-semibold text-charcoal-900">
                    <x-icon name="settings" class="w-4 h-4 text-gold-600" /><span>Billing Settings</span>
                </a>
                <a href="{{ route('owner.support.index') }}" class="p-3 rounded-xl border border-beige-200 bg-ivory-100 hover:border-gold-400 flex items-center gap-2 font-semibold text-charcoal-900">
                    <x-icon name="headphones" class="w-4 h-4 text-gold-600" /><span>Support</span>
                </a>
            </div>

            <div class="pt-3 border-t border-beige-100 flex items-center justify-between gap-2.5">
                <a href="{{ route('owner.profile.edit') }}" class="flex-1 qs-btn-cream px-4 py-2.5 rounded-xl text-xs font-bold inline-flex items-center justify-center gap-1.5">
                    <x-icon name="user" class="w-4 h-4 text-gold-600" />
                    <span>My Profile</span>
                </a>
                <button type="button" data-open-dialog="logoutConfirmModal" class="flex-1 px-4 py-2.5 rounded-xl bg-danger-50 hover:bg-danger-100 border border-danger-200 text-danger-700 text-xs font-bold inline-flex items-center justify-center gap-1.5 transition active:scale-95">
                    <x-icon name="log-out" class="w-4 h-4" />
                    <span>Sign Out</span>
                </button>
            </div>
        </div>
    </dialog>
@endsection
