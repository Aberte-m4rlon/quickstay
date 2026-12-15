@extends('layouts.renter')

@section('title', 'Active Stay & Rental Contract — QuickStay')
@section('page-title', 'Active Stay & Contract')

@section('content')
<div class="space-y-6">
    @if($activeContract)
        <section class="qs-card p-6 sm:p-8 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-beige-100 pb-4">
                <div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="font-mono text-xs font-bold text-gold-700">{{ $activeContract->contract_number }}</span>
                        <x-status-badge :type="$activeContract->status" />
                    </div>
                    <h2 class="font-display text-2xl font-extrabold text-charcoal-900 mt-1">{{ $activeContract->property?->title }}</h2>
                    <p class="text-sm text-taupe-500">{{ $activeContract->property?->address }}</p>
                </div>
                <a href="{{ route('tenant.contract.print', $activeContract->id) }}" target="_blank" class="qs-btn-cream px-4 py-2 rounded-full text-xs inline-flex items-center gap-1.5 self-start sm:self-auto">
                    <x-icon name="printer" class="w-4 h-4 text-gold-600" />
                    <span>Print / Save PDF Contract</span>
                </a>
            </div>

            <dl class="grid grid-cols-2 lg:grid-cols-4 gap-4 text-sm">
                <div class="p-4 rounded-2xl bg-ivory-100 border border-beige-200">
                    <dt class="text-xs text-taupe-500">Assigned Room &amp; Bedspace</dt>
                    <dd class="font-bold text-charcoal-900 mt-1">{{ $activeContract->room?->room_number }} {{ $activeContract->bedspace ? '• ' . $activeContract->bedspace->bed_code : '' }}</dd>
                </div>
                <div class="p-4 rounded-2xl bg-ivory-100 border border-beige-200">
                    <dt class="text-xs text-taupe-500">Agreed Monthly Rent</dt>
                    <dd class="font-mono font-bold text-charcoal-900 mt-1">₱{{ number_format((float) $activeContract->monthly_rent, 2) }}</dd>
                </div>
                <div class="p-4 rounded-2xl bg-ivory-100 border border-beige-200">
                    <dt class="text-xs text-taupe-500">Security Deposit / Advance</dt>
                    <dd class="font-mono font-bold text-charcoal-900 mt-1">₱{{ number_format((float) $activeContract->security_deposit, 0) }} / ₱{{ number_format((float) $activeContract->advance_payment, 0) }}</dd>
                </div>
                <div class="p-4 rounded-2xl bg-ivory-100 border border-beige-200">
                    <dt class="text-xs text-taupe-500">Term Dates (Due Day {{ $activeContract->due_day }})</dt>
                    <dd class="font-bold text-charcoal-900 mt-1">{{ $activeContract->start_date->format('M j, Y') }} &ndash; {{ $activeContract->end_date->format('M j, Y') }}</dd>
                </div>
            </dl>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div class="p-4 rounded-2xl bg-cream-50 border border-beige-200 space-y-1">
                    <div class="font-bold text-charcoal-900">Utilities &amp; Billing Policy</div>
                    <p class="text-taupe-600 text-xs sm:text-sm">{{ $activeContract->utilities_terms ?: 'Standard boarding house utilities agreement applies.' }}</p>
                </div>
                <div class="p-4 rounded-2xl bg-cream-50 border border-beige-200 space-y-1">
                    <div class="font-bold text-charcoal-900">House Rules Snapshot</div>
                    <p class="text-taupe-600 text-xs sm:text-sm">{{ $activeContract->house_rules_snapshot ?: 'Observe curfew and quiet study hours.' }}</p>
                </div>
            </div>

            {{-- Owner Contact + Tenant Actions --}}
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pt-4 border-t border-beige-100">
                <div class="text-xs sm:text-sm text-taupe-600">
                    Owner: <strong class="text-charcoal-900">{{ $activeContract->owner?->name }}</strong>
                    @if($activeContract->owner?->phone)
                        &bull; {{ $activeContract->owner->phone }}
                    @endif
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    @if($activeContract->property_id)
                        <a href="{{ route('renter.messages.chat', $activeContract->property_id) }}" class="qs-btn-dark px-4 py-2 rounded-full text-xs inline-flex items-center gap-1.5">
                            <x-icon name="message-circle" class="w-3.5 h-3.5 text-gold-400" />
                            <span>Message Owner</span>
                        </a>
                    @endif

                    @if($activeContract->status === 'active')
                        <form method="POST" action="{{ route('tenant.contract.renewal', $activeContract->id) }}">
                            @csrf
                            <button type="submit" class="qs-btn-gold px-4 py-2 rounded-full text-xs">Request Renewal</button>
                        </form>
                    @endif
                </div>
            </div>

            {{-- Move-Out Notice Form --}}
            @if(!$activeContract->move_out_notice_at)
                <form method="POST" action="{{ route('tenant.contract.move_out_notice', $activeContract->id) }}" class="p-4 rounded-2xl bg-ivory-100 border border-beige-200 space-y-3">
                    @csrf
                    <div class="font-bold text-sm text-charcoal-900">Planning to Move Out?</div>
                    <div class="flex flex-col sm:flex-row gap-2.5">
                        <input type="text" name="move_out_reason" required maxlength="500" placeholder="Enter target move-out date & reason..." class="qs-input flex-1">
                        <button type="submit" class="qs-btn-cream px-5 py-2.5 rounded-full text-xs font-bold shrink-0">Submit Move-Out Notice</button>
                    </div>
                </form>
            @else
                <div class="p-4 rounded-2xl bg-gold-50 border border-gold-200 text-xs text-charcoal-800">
                    <strong>Move-Out Notice Submitted ({{ $activeContract->move_out_notice_at->format('M j, Y') }}):</strong> {{ $activeContract->move_out_reason }}
                </div>
            @endif
        </section>
    @else
        <div class="qs-card p-10 text-center space-y-3">
            <x-icon name="file-text" class="w-8 h-8 text-taupe-400 mx-auto" />
            <h2 class="text-lg font-bold text-charcoal-900">No active rental contract yet</h2>
            <p class="text-sm text-taupe-500">Once a landlord assigns you to a bedspace and activates your lease agreement, it appears here.</p>
            <a href="{{ route('renter.dashboard') }}" class="qs-btn-gold inline-flex px-5 py-2.5 rounded-full text-xs">Browse Boarding Houses</a>
        </div>
    @endif

    @if($pastContracts->isNotEmpty())
        <section class="qs-card p-5 sm:p-6 space-y-3">
            <h3 class="font-bold text-base text-charcoal-900">Past Rental History</h3>
            <div class="space-y-2.5">
                @foreach($pastContracts as $past)
                    <div class="p-3.5 rounded-xl bg-ivory-100 border border-beige-200 flex flex-wrap items-center justify-between gap-2 text-xs">
                        <div>
                            <span class="font-mono font-bold text-charcoal-900">{{ $past->contract_number }}</span>
                            &bull; {{ $past->property?->title }} ({{ $past->room?->room_number }})
                            &bull; {{ $past->start_date->format('M Y') }} &ndash; {{ ($past->ended_at ?? $past->end_date)->format('M Y') }}
                        </div>
                        <x-status-badge :type="$past->status" />
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
