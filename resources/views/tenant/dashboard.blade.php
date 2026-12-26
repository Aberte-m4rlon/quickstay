@extends('layouts.renter')

@section('title', 'Tenant Dashboard — QuickStay')
@section('page-title', 'Tenant Dashboard')

@section('topbar-actions')
    <a href="{{ route('renter.dashboard') }}" class="qs-btn-cream px-4 py-2 rounded-full text-xs inline-flex items-center gap-1.5">
        <x-icon name="search" class="w-3.5 h-3.5 text-gold-600" />
        <span>Find a Room</span>
    </a>
@endsection

@section('content')
<div class="space-y-6">
    {{-- KPI Summary Strip --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <div class="qs-card qs-card-hover p-4 sm:p-5 space-y-1 min-w-0">
            <div class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-taupe-500">Active Rental</div>
            <div class="font-display text-lg sm:text-2xl font-extrabold text-charcoal-900">
                {{ $activeContract ? 'Active Stay' : 'None Yet' }}
            </div>
            <div class="text-[11px] sm:text-xs text-taupe-500 truncate">
                {{ $activeContract ? ($activeContract->room?->room_number . ($activeContract->bedspace ? ' • ' . $activeContract->bedspace->bed_code : '')) : 'Browse Mindoro stays' }}
            </div>
        </div>

        <div class="qs-card qs-card-hover p-4 sm:p-5 space-y-1 min-w-0">
            <div class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-taupe-500">Applications</div>
            <div class="font-display text-lg sm:text-2xl font-extrabold font-mono text-charcoal-900 tabular-nums" data-count-to="{{ $applicationsCount }}" data-format="comma">{{ $applicationsCount }}</div>
            <a href="{{ route('tenant.applications') }}" class="text-[11px] sm:text-xs font-semibold text-gold-700 hover:underline inline-block">Manage &rarr;</a>
        </div>

        <div class="qs-card qs-card-hover p-4 sm:p-5 space-y-1 min-w-0">
            <div class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-taupe-500">Unpaid Rent</div>
            <div class="font-display text-lg sm:text-2xl font-extrabold font-mono whitespace-nowrap tabular-nums {{ $outstandingTotal > 0 ? 'text-danger-700' : 'text-success-700' }}" data-count-to="{{ (float) $outstandingTotal }}" data-prefix="₱" data-decimals="2" data-format="comma">
                ₱{{ number_format($outstandingTotal, 2) }}
            </div>
            <a href="{{ route('tenant.payments') }}" class="text-[11px] sm:text-xs font-semibold text-gold-700 hover:underline inline-block">View invoices &rarr;</a>
        </div>

        <div class="qs-card qs-card-hover p-4 sm:p-5 space-y-1 min-w-0">
            <div class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-taupe-500">Saved Stays</div>
            <div class="font-display text-lg sm:text-2xl font-extrabold font-mono text-charcoal-900 tabular-nums" data-count-to="{{ $savedCount }}" data-format="comma">{{ $savedCount }}</div>
            <a href="{{ route('tenant.saved') }}" class="text-[11px] sm:text-xs font-semibold text-gold-700 hover:underline inline-block">View saved &rarr;</a>
        </div>
    </div>

    {{-- Interactive Tenant Journey Stepper --}}
    @php
        $hasApp = ($applicationsCount ?? 0) > 0 || $activeContract;
        $hasContract = (bool) $activeContract;
        $rentSettled = $activeContract && (float) ($outstandingTotal ?? 0) <= 0;
        $stepNum = $rentSettled ? 4 : ($hasContract ? 3 : ($hasApp ? 2 : 1));
    @endphp
    <section aria-label="Boarding journey progress" class="qs-card p-4 sm:p-5 space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div class="text-xs font-extrabold uppercase tracking-wider text-gold-700 inline-flex items-center gap-1.5">
                <x-icon name="compass" class="w-4 h-4" />
                <span>Your Boarding Journey</span>
            </div>
            <span class="text-xs font-semibold text-taupe-600">Step {{ $stepNum }} of 4</span>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-xs">
            <a href="{{ route('renter.dashboard') }}" class="p-2.5 rounded-xl border transition flex items-center gap-2 {{ $stepNum >= 1 ? 'bg-gold-50 border-gold-300 text-charcoal-900 font-bold' : 'bg-ivory-100 border-beige-200 text-taupe-500' }}">
                <span class="w-5 h-5 rounded-full {{ $stepNum >= 1 ? 'bg-gold-500 text-charcoal-900' : 'bg-beige-200 text-taupe-600' }} text-[11px] font-bold flex items-center justify-center shrink-0">1</span>
                <span class="sm:hidden">Explore</span>
                <span class="hidden sm:inline truncate">Explore &amp; Apply</span>
            </a>
            <a href="{{ route('tenant.applications') }}" class="p-2.5 rounded-xl border transition flex items-center gap-2 {{ $stepNum >= 2 ? 'bg-gold-50 border-gold-300 text-charcoal-900 font-bold' : 'bg-ivory-100 border-beige-200 text-taupe-500' }}">
                <span class="w-5 h-5 rounded-full {{ $stepNum >= 2 ? 'bg-gold-500 text-charcoal-900' : 'bg-beige-200 text-taupe-600' }} text-[11px] font-bold flex items-center justify-center shrink-0">2</span>
                <span class="sm:hidden">Approved</span>
                <span class="hidden sm:inline truncate">Host Approval</span>
            </a>
            <a href="{{ route('tenant.contract') }}" class="p-2.5 rounded-xl border transition flex items-center gap-2 {{ $stepNum >= 3 ? 'bg-gold-50 border-gold-300 text-charcoal-900 font-bold' : 'bg-ivory-100 border-beige-200 text-taupe-500' }}">
                <span class="w-5 h-5 rounded-full {{ $stepNum >= 3 ? 'bg-gold-500 text-charcoal-900' : 'bg-beige-200 text-taupe-600' }} text-[11px] font-bold flex items-center justify-center shrink-0">3</span>
                <span class="sm:hidden">Contract</span>
                <span class="hidden sm:inline truncate">Active Contract</span>
            </a>
            <a href="{{ route('tenant.payments') }}" class="p-2.5 rounded-xl border transition flex items-center gap-2 {{ $rentSettled ? 'bg-success-50 border-success-300 text-success-800 font-bold' : 'bg-ivory-100 border-beige-200 text-taupe-500' }}">
                <span class="w-5 h-5 rounded-full {{ $rentSettled ? 'bg-success-600 text-white' : 'bg-beige-200 text-taupe-600' }} text-[11px] font-bold flex items-center justify-center shrink-0">4</span>
                <span class="sm:hidden">{{ $rentSettled ? 'Settled' : 'Invoices' }}</span>
                <span class="hidden sm:inline truncate">{{ $rentSettled ? 'Rent Settled' : 'Settle Invoices' }}</span>
            </a>
        </div>
    </section>

    {{-- Current Active Rental Card --}}
    @if($activeContract)
        @php
            $daysDelta = $nextInvoice && $nextInvoice->due_date ? (int) now()->startOfDay()->diffInDays($nextInvoice->due_date->copy()->startOfDay(), false) : null;
        @endphp
        <section class="qs-card overflow-hidden grid grid-cols-1 lg:grid-cols-12">
            <div class="lg:col-span-4 aspect-[16/10] lg:aspect-auto bg-cream-200">
                <img src="{{ $activeContract->property?->display_image }}" alt="{{ $activeContract->property?->title }}" class="w-full h-full object-cover">
            </div>
            <div class="lg:col-span-8 p-5 sm:p-6 flex flex-col justify-between gap-4">
                <div class="space-y-2">
                    <div class="flex items-center gap-2 flex-wrap">
                        <x-status-badge :type="$activeContract->status" />
                        <span class="font-mono text-xs text-taupe-500">{{ $activeContract->contract_number }}</span>
                        @if($daysDelta !== null && $nextInvoice->remainingBalance() > 0)
                            @if($daysDelta < 0)
                                <span class="px-2.5 py-0.5 rounded-full bg-danger-50 border border-danger-200 text-danger-700 text-[11px] font-bold">
                                    Overdue by {{ abs($daysDelta) }}d
                                </span>
                            @elseif($daysDelta === 0)
                                <span class="px-2.5 py-0.5 rounded-full bg-gold-100 border border-gold-300 text-charcoal-900 text-[11px] font-bold">
                                    Due Today
                                </span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full bg-cream-100 border border-beige-200 text-charcoal-800 text-[11px] font-semibold">
                                    Due in {{ $daysDelta }}d
                                </span>
                            @endif
                        @endif
                    </div>
                    <h2 class="font-display text-xl sm:text-2xl font-extrabold text-charcoal-900">{{ $activeContract->property?->title }}</h2>
                    <p class="text-sm text-taupe-600 flex items-center gap-1.5">
                        <x-icon name="map-pin" class="w-4 h-4 text-gold-600 shrink-0" />
                        <span>{{ $activeContract->property?->address }}</span>
                    </p>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-2 text-xs">
                        <div class="p-3 rounded-xl bg-ivory-100 border border-beige-200">
                            <div class="text-taupe-500">Room / Bed</div>
                            <div class="font-bold text-charcoal-900 mt-0.5">
                                <span class="whitespace-nowrap">{{ $activeContract->room?->room_number }}</span>
                                @if($activeContract->bedspace)
                                    <span class="whitespace-nowrap">&bull; {{ $activeContract->bedspace->bed_code }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="p-3 rounded-xl bg-ivory-100 border border-beige-200">
                            <div class="text-taupe-500">Monthly Rent</div>
                            <div class="font-mono font-bold text-charcoal-900 mt-0.5">₱{{ number_format((float) $activeContract->monthly_rent, 0) }}</div>
                        </div>
                        <div class="p-3 rounded-xl bg-ivory-100 border border-beige-200">
                            <div class="text-taupe-500">Next Due Date</div>
                            <div class="font-bold text-charcoal-900 mt-0.5">{{ $nextInvoice ? $nextInvoice->due_date->format('M j, Y') : 'Day ' . $activeContract->due_day }}</div>
                        </div>
                        <div class="p-3 rounded-xl bg-ivory-100 border border-beige-200">
                            <div class="text-taupe-500">Contract End</div>
                            <div class="font-bold text-charcoal-900 mt-0.5">{{ $activeContract->end_date->format('M j, Y') }}</div>
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 pt-2 border-t border-beige-100">
                    <a href="{{ route('tenant.contract') }}" class="qs-btn-dark px-4 py-2 rounded-full text-xs inline-flex items-center gap-1.5">
                        <x-icon name="file-text" class="w-3.5 h-3.5 text-gold-400" />
                        <span>View Contract</span>
                    </a>
                    @if($nextInvoice && $nextInvoice->remainingBalance() > 0)
                        @php $nextRem = $nextInvoice->remainingBalance(); @endphp
                        <button type="button"
                            data-open-dialog="tenantPayInvoiceModal"
                            data-form-action="{{ route('tenant.invoices.pay', $nextInvoice->id) }}"
                            data-dialog-badge="{{ $nextInvoice->invoice_number }}"
                            data-dialog-title="Pay {{ $nextInvoice->billing_period }}"
                            data-dialog-subtitle="Remaining Balance: ₱{{ number_format($nextRem, 2) }}"
                            data-dialog-values="{{ json_encode(["amount" => number_format($nextRem, 2, ".", "")]) }}"
                            data-dialog-max="{{ json_encode(["amount" => number_format($nextRem, 2, ".", "")]) }}"
                            class="qs-shine qs-btn-gold px-4 py-2 rounded-full text-xs inline-flex items-center gap-1.5 shadow-sm">
                            <x-icon name="wallet" class="w-3.5 h-3.5" />
                            <span>Pay Rent (₱{{ number_format($nextRem, 0) }})</span>
                        </button>
                    @else
                        <a href="{{ route('tenant.payments') }}" class="qs-btn-gold px-4 py-2 rounded-full text-xs inline-flex items-center gap-1.5">
                            <x-icon name="wallet" class="w-3.5 h-3.5" />
                            <span>Pay Rent</span>
                        </a>
                    @endif
                    @if($activeContract->property_id)
                        <a href="{{ route('renter.messages.chat', $activeContract->property_id) }}" class="qs-btn-cream px-4 py-2 rounded-full text-xs inline-flex items-center gap-1.5">
                            <x-icon name="message-circle" class="w-3.5 h-3.5 text-gold-600" />
                            <span>Message Owner</span>
                        </a>
                    @endif
                    <a href="{{ route('tenant.maintenance') }}" class="qs-btn-cream px-4 py-2 rounded-full text-xs inline-flex items-center gap-1.5">
                        <x-icon name="wrench" class="w-3.5 h-3.5 text-taupe-600" />
                        <span>Maintenance</span>
                    </a>
                </div>
            </div>
        </section>
    @else
        <section class="qs-card p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-cream-100">
            <div class="space-y-1">
                <h2 class="font-display text-xl font-bold text-charcoal-900">Ready to find your room in Mindoro?</h2>
                <p class="text-sm text-taupe-600">Browse verified boarding houses in Calapan, San Jose, Pinamalayan, Victoria, and Sablayan to apply directly.</p>
            </div>
            <a href="{{ route('renter.dashboard') }}" class="qs-shine qs-btn-gold px-5 py-2.5 rounded-full text-sm inline-flex items-center gap-2 shrink-0 self-start sm:self-auto">
                <x-icon name="search" class="w-4 h-4" />
                <span>Explore Map &amp; Listings</span>
            </a>
        </section>
    @endif

    {{-- Recent Activity Two-Column Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <section class="qs-card p-5 sm:p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="font-bold text-base text-charcoal-900">Recent Applications</h3>
                <a href="{{ route('tenant.applications') }}" class="text-xs font-semibold text-gold-700 hover:underline">All Applications &rarr;</a>
            </div>
            @forelse($recentApplications as $app)
                <div class="p-3.5 rounded-2xl bg-ivory-100 border border-beige-200 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <div class="font-bold text-sm text-charcoal-900 truncate">{{ $app->property?->title }}</div>
                        <div class="text-xs text-taupe-500">
                            {{ $app->room?->room_number ?? 'Any Room' }} {{ $app->bedspace ? '• ' . $app->bedspace->bed_code : '' }}
                            &bull; Move-in {{ $app->requested_move_in?->format('M j, Y') }}
                        </div>
                    </div>
                    <x-status-badge :type="$app->status === 'approved' ? 'confirmed' : $app->status" />
                </div>
            @empty
                <p class="text-sm text-taupe-500">No applications submitted yet.</p>
            @endforelse
        </section>

        <section class="qs-card p-5 sm:p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="font-bold text-base text-charcoal-900">Recent Notifications &amp; Payments</h3>
                <a href="{{ route('notifications.index') }}" class="text-xs font-semibold text-gold-700 hover:underline">View All &rarr;</a>
            </div>
            @forelse($notifications as $note)
                <div class="p-3.5 rounded-2xl bg-ivory-100 border border-beige-200 space-y-1">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-bold text-xs text-charcoal-900">{{ $note->title }}</span>
                        <span class="text-[11px] text-taupe-400">{{ $note->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-xs text-taupe-600">{{ $note->body }}</p>
                </div>
            @empty
                <p class="text-sm text-taupe-500">No alerts yet.</p>
            @endforelse
        </section>
    </div>
</div>

<x-tenant-pay-modal />
@endsection
