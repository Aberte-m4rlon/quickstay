@extends('layouts.owner')

@section('title', 'Tenant Management & Move-In — QuickStay')
@section('page-title', 'Tenant Management')

@section('content')
<div class="space-y-6">
    {{-- Assign Tenant & Activate Contract Form --}}
    <form method="POST" action="{{ route('owner.tenants.assign') }}" class="qs-card p-5 sm:p-6 space-y-4">
        @csrf
        <h2 class="font-display text-lg font-bold text-charcoal-900 flex items-center gap-2">
            <x-icon name="user-plus" class="w-5 h-5 text-gold-600" />
            <span>Assign Tenant to Bedspace &amp; Create Contract</span>
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <div>
                <label class="block text-[11px] font-bold uppercase text-taupe-500 mb-1">Tenant Account</label>
                <select name="tenant_user_id" required class="qs-input">
                    <option value="">Select Tenant...</option>
                    @foreach($candidateTenants as $t)
                        <option value="{{ $t->id }}">{{ $t->name }} ({{ $t->email }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-bold uppercase text-taupe-500 mb-1">Boarding House</label>
                <select name="property_id" required class="qs-input">
                    @foreach($properties as $prop)
                        <option value="{{ $prop->id }}">{{ $prop->title }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-bold uppercase text-taupe-500 mb-1">Room</label>
                <select name="room_id" required class="qs-input">
                    @foreach($properties as $prop)
                        @foreach($prop->rooms as $room)
                            <option value="{{ $room->id }}">{{ Str::limit($prop->title, 18) }} &bull; {{ $room->room_number }} (₱{{ number_format($room->monthly_rate, 0) }})</option>
                        @endforeach
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-bold uppercase text-taupe-500 mb-1">Bedspace Slot (Available/Reserved)</label>
                <select name="bedspace_id" class="qs-input">
                    <option value="">Auto-pick open bedspace in room</option>
                    @foreach($properties as $prop)
                        @foreach($prop->rooms as $room)
                            @foreach($room->bedspaces as $bed)
                                <option value="{{ $bed->id }}">{{ $room->room_number }} &bull; {{ $bed->bed_code }} ({{ ucfirst($bed->status) }}) — ₱{{ number_format($bed->monthly_rate, 0) }}</option>
                            @endforeach
                        @endforeach
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <div>
                <label class="block text-[11px] font-bold uppercase text-taupe-500 mb-1">Move-In Date</label>
                <input type="date" name="start_date" value="{{ now()->toDateString() }}" required class="qs-input">
            </div>
            <div>
                <label class="block text-[11px] font-bold uppercase text-taupe-500 mb-1">Contract End Date</label>
                <input type="date" name="end_date" value="{{ now()->addMonths(6)->toDateString() }}" required class="qs-input">
            </div>
            <div>
                <label class="block text-[11px] font-bold uppercase text-taupe-500 mb-1">Monthly Rent (₱)</label>
                <input type="number" name="monthly_rent" min="300" step="50" value="3000" required class="qs-input">
            </div>
            <div>
                <label class="block text-[11px] font-bold uppercase text-taupe-500 mb-1">Security Deposit (₱)</label>
                <input type="number" name="security_deposit" min="0" step="50" value="3000" class="qs-input">
            </div>
            <div class="flex items-end">
                <button type="submit" class="qs-btn-gold w-full py-2.5 rounded-full text-xs font-bold">Activate Stay &amp; Contract</button>
            </div>
        </div>
    </form>

    {{-- Search Active / Historical Tenants --}}
    <form method="GET" action="{{ route('owner.tenants.index') }}" class="flex flex-wrap items-center gap-2">
        <input type="text" name="q" value="{{ $search }}" placeholder="Search tenant name, email, or room..." class="qs-input max-w-sm">
        <button type="submit" class="qs-btn-dark px-5 py-2.5 rounded-full text-xs">Search Tenants</button>
    </form>

    {{-- Tenant Ledger --}}
    <div class="space-y-3">
        @forelse($contracts as $ctr)
            @php
                $bal = $ctr->invoices->whereIn('status', ['unpaid', 'pending', 'overdue'])->sum(fn($i) => $i->remainingBalance());
            @endphp
            <article class="qs-card p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="space-y-1">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="font-mono text-xs font-bold text-gold-700">{{ $ctr->contract_number }}</span>
                        <x-status-badge :type="$ctr->status" />
                    </div>
                    <h3 class="font-bold text-base text-charcoal-900">{{ $ctr->tenant?->name }} ({{ $ctr->tenant?->email }})</h3>
                    <div class="text-xs text-taupe-600 flex flex-wrap gap-x-4 gap-y-1">
                        <span>Property: <strong>{{ $ctr->property?->title }}</strong></span>
                        <span>Unit: <strong>{{ $ctr->room?->room_number }}</strong> {{ $ctr->bedspace ? '• ' . $ctr->bedspace->bed_code : '' }}</span>
                        <span>Term: {{ $ctr->start_date->format('M j, Y') }} &ndash; {{ $ctr->end_date->format('M j, Y') }}</span>
                        <span>Rent: <strong class="font-mono">₱{{ number_format($ctr->monthly_rent, 0) }}/mo</strong></span>
                        <span class="{{ $bal > 0 ? 'text-danger-700 font-bold' : 'text-success-700 font-semibold' }}">Balance: ₱{{ number_format($bal, 2) }}</span>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <a href="{{ route('owner.billing.index') }}" class="qs-btn-cream px-4 py-2 rounded-full text-xs">Rent &amp; Invoices</a>
                    @if(in_array($ctr->status, ['active', 'pending_renewal'], true))
                        <form method="POST" action="{{ route('owner.contracts.move_out', $ctr->id) }}">
                            @csrf
                            <button type="submit" class="px-4 py-2 rounded-full border border-danger-200 bg-danger-50 hover:bg-danger-100 text-danger-700 text-xs font-semibold">
                                Complete Move-Out
                            </button>
                        </form>
                    @endif
                </div>
            </article>
        @empty
            <div class="qs-card p-10 text-center text-sm text-taupe-500">No tenants assigned yet.</div>
        @endforelse
    </div>
</div>
@endsection
