@extends('layouts.owner')

@section('title', 'Occupancy & Tenant History Report — QuickStay')
@section('page-title', 'Occupancy Reports & Tenant History')

@section('topbar-actions')
    <div class="flex items-center gap-2">
        <a href="{{ route('owner.reports.occupancy', array_merge(request()->query(), ['export' => 'csv'])) }}" class="qs-btn-cream px-4 py-2 rounded-full text-xs inline-flex items-center gap-1.5">
            <x-icon name="download" class="w-3.5 h-3.5 text-gold-600" /><span>Export CSV</span>
        </a>
        <a href="{{ route('owner.reports.index') }}" class="qs-btn-dark px-4 py-2 rounded-full text-xs">Financial Reports</a>
    </div>
@endsection

@section('content')
<div class="space-y-6">
    <form method="GET" action="{{ route('owner.reports.occupancy') }}" class="qs-card p-4 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <label class="text-xs font-bold uppercase text-taupe-500">Boarding House:</label>
            <select name="property_id" onchange="this.form.submit()" class="qs-input text-xs w-64">
                <option value="">All My Boarding Houses</option>
                @foreach($houses as $h)
                    <option value="{{ $h->id }}" @selected((int) $propertyId === $h->id)>{{ $h->title }}</option>
                @endforeach
            </select>
        </div>
        <div class="font-mono text-xs font-bold text-charcoal-900">Overall Occupancy Rate: <span class="text-gold-700">{{ $totals['occupancy_rate'] }}%</span> ({{ $totals['occupied'] }}/{{ $totals['total_beds'] }} Beds Occupied)</div>
    </form>

    <div class="grid grid-cols-2 lg:grid-cols-5 gap-3.5">
        <div class="qs-card p-4"><div class="text-[10px] font-bold uppercase text-taupe-500">Total Bedspaces</div><div class="font-mono text-2xl font-extrabold">{{ $totals['total_beds'] }}</div></div>
        <div class="qs-card p-4"><div class="text-[10px] font-bold uppercase text-taupe-500">Occupied</div><div class="font-mono text-2xl font-extrabold text-charcoal-900">{{ $totals['occupied'] }}</div></div>
        <div class="qs-card p-4"><div class="text-[10px] font-bold uppercase text-success-700">Available</div><div class="font-mono text-2xl font-extrabold text-success-700">{{ $totals['available'] }}</div></div>
        <div class="qs-card p-4"><div class="text-[10px] font-bold uppercase text-gold-700">Reserved</div><div class="font-mono text-2xl font-extrabold text-gold-700">{{ $totals['reserved'] }}</div></div>
        <div class="qs-card p-4"><div class="text-[10px] font-bold uppercase text-taupe-500">Maintenance</div><div class="font-mono text-2xl font-extrabold text-taupe-600">{{ $totals['maintenance'] }}</div></div>
    </div>

    <div class="qs-table-wrap shadow-soft">
        <table class="qs-table qs-table-responsive text-sm">
            <thead>
                <tr><th>Boarding House</th><th>Rooms</th><th>Beds (Occ / Total)</th><th>Avail / Res / Maint</th><th>Occupancy</th><th>Active Monthly Rent</th></tr>
            </thead>
            <tbody>
                @forelse($houseRows as $hr)
                    <tr>
                        <th scope="row" class="text-left font-bold">{{ $hr['property']->title }}</th>
                        <td class="font-mono">{{ $hr['rooms_count'] }}</td>
                        <td class="font-mono font-bold">{{ $hr['occupied'] }} / {{ $hr['total_beds'] }}</td>
                        <td class="font-mono text-xs">{{ $hr['available'] }} / {{ $hr['reserved'] }} / {{ $hr['maintenance'] }}</td>
                        <td class="font-mono font-bold text-gold-700">{{ $hr['rate'] }}%</td>
                        <td class="font-mono font-bold text-success-700">₱{{ number_format($hr['occupied_monthly_rev'], 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-8 text-taupe-500">No boarding houses configured yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <section class="qs-card p-6 space-y-4">
        <h2 class="font-display text-lg font-extrabold text-charcoal-900">Tenant Stay &amp; Move-Out History</h2>
        <div class="qs-table-wrap">
            <table class="qs-table qs-table-responsive text-xs">
                <thead><tr><th>Tenant</th><th>Boarding House &amp; Unit</th><th>Move-In Date</th><th>Move-Out Date</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($tenantHistory as $th)
                        <tr>
                            <td class="font-bold">{{ $th->user?->name }}</td>
                            <td>{{ $th->property?->title }} &bull; {{ $th->room?->room_number }} {{ $th->bedspace ? '• ' . $th->bedspace->bed_code : '' }}</td>
                            <td>{{ $th->move_in_date?->format('M j, Y') ?? 'N/A' }}</td>
                            <td>{{ ($th->actual_move_out_date ?? $th->expected_move_out_date)?->format('M j, Y') ?? 'Ongoing' }}</td>
                            <td><x-status-badge :type="$th->status" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-6 text-taupe-500">No tenant rental history recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
