@extends('layouts.owner')

@section('title', 'Rental Contracts — QuickStay')
@section('page-title', 'Rental Contracts & Lease Lifecycle')

@section('topbar-actions')
    <a href="{{ route('owner.tenants.create') }}" class="qs-btn-gold px-4 py-2 rounded-full text-xs inline-flex items-center gap-1.5">
        <x-icon name="plus" class="w-3.5 h-3.5" /><span>New Assignment / Contract</span>
    </a>
@endsection

@section('content')
<div class="space-y-6">
    {{-- Status Tabs --}}
    <div class="qs-pill-scroll gap-2 sm:flex-wrap pb-1 sm:pb-0">
        @foreach(['all' => 'All Contracts', 'active' => 'Active', 'pending_renewal' => 'Renewal Requested', 'ended' => 'Ended / Moved Out', 'expired' => 'Expired', 'terminated' => 'Terminated'] as $key => $label)
            <a href="{{ route('owner.contracts.index', ['status' => $key]) }}"
               class="px-4 py-2 rounded-full text-xs font-bold border whitespace-nowrap shrink-0 transition {{ ($statusFilter ?? 'all') === $key ? 'bg-charcoal-900 text-ivory-100 border-charcoal-900' : 'bg-white text-charcoal-800 border-beige-200 hover:bg-cream-100' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="space-y-4">
        @forelse($contracts as $ctr)
            @php $expSoon = $ctr->isExpiringSoon(30); @endphp
            <article class="qs-card p-5 sm:p-6 space-y-4">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 border-b border-beige-100 pb-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-mono text-xs font-bold text-gold-700">{{ $ctr->contract_number }}</span>
                            <x-status-badge :type="$ctr->status" />
                            @if($expSoon)
                                <x-status-badge type="expiring_soon" />
                            @endif
                        </div>
                        <h2 class="font-display text-lg font-extrabold text-charcoal-900 mt-1">{{ $ctr->tenant?->name }} &bull; {{ $ctr->property?->title }}</h2>
                        <div class="text-xs text-taupe-500">
                            {{ $ctr->room?->room_number }} {{ $ctr->bedspace ? '• ' . $ctr->bedspace->bed_code : '' }}
                            &bull; Term: {{ $ctr->start_date?->format('M j, Y') }} &ndash; {{ $ctr->end_date?->format('M j, Y') }}
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('owner.contracts.show', $ctr->id) }}" target="_blank" class="qs-btn-cream px-3.5 py-2 rounded-full text-xs inline-flex items-center gap-1.5">
                            <x-icon name="printer" class="w-3.5 h-3.5 text-gold-600" />
                            <span>Print / PDF</span>
                        </a>
                        @if($ctr->tenant_record_id)
                            <a href="{{ route('owner.tenants.show', ['id' => $ctr->tenant_record_id, 'tab' => 'contract']) }}" class="qs-btn-gold px-4 py-2 rounded-full text-xs">Manage Renewal / Move-Out</a>
                        @endif
                    </div>
                </div>

                <dl class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                    <div class="p-3 rounded-xl bg-ivory-100 border border-beige-200">
                        <dt class="text-taupe-500">Monthly Rent</dt>
                        <dd class="font-mono font-bold text-charcoal-900 mt-0.5">₱{{ number_format((float) $ctr->monthly_rent, 2) }}</dd>
                    </div>
                    <div class="p-3 rounded-xl bg-ivory-100 border border-beige-200">
                        <dt class="text-taupe-500">Security Deposit</dt>
                        <dd class="font-mono font-bold text-charcoal-900 mt-0.5">₱{{ number_format((float) $ctr->security_deposit, 2) }}</dd>
                    </div>
                    <div class="p-3 rounded-xl bg-ivory-100 border border-beige-200">
                        <dt class="text-taupe-500">Advance Paid</dt>
                        <dd class="font-mono font-bold text-charcoal-900 mt-0.5">₱{{ number_format((float) $ctr->advance_payment, 2) }}</dd>
                    </div>
                    <div class="p-3 rounded-xl bg-ivory-100 border border-beige-200">
                        <dt class="text-taupe-500">Due Schedule</dt>
                        <dd class="font-bold text-charcoal-900 mt-0.5">Day {{ $ctr->due_day }} ({{ ucfirst($ctr->billing_frequency ?? 'monthly') }})</dd>
                    </div>
                </dl>

                @if($ctr->move_out_settlement_notes)
                    <div class="p-3 rounded-xl bg-cream-50 border border-beige-200 text-xs text-charcoal-800">
                        <strong>Settlement Log:</strong> {{ $ctr->move_out_settlement_notes }}
                    </div>
                @endif
            </article>
        @empty
            <div class="qs-card p-10 text-center text-sm text-taupe-500">No contracts found in this status filter.</div>
        @endforelse
    </div>
</div>
@endsection
