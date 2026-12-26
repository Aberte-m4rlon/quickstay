@extends('layouts.owner')

@section('title', 'Tenant Management — QuickStay')
@section('page-title', 'Tenants & Boarder Roster')

@section('topbar-actions')
    <a href="{{ route('owner.tenants.create') }}" class="qs-shine qs-btn-gold inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs sm:text-sm shadow-sm min-h-[40px]">
        <x-icon name="user-plus" class="w-4 h-4" />
        <span>Add &amp; Assign Tenant</span>
    </a>
@endsection

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-sm text-taupe-500">Open any tenant profile for 7-tab billing statements, payment logs, contract details, and move-out settlement.</p>
        </div>
        <a href="{{ route('owner.tenants.create') }}" class="sm:hidden qs-btn-gold px-4 py-2 rounded-full text-xs inline-flex items-center gap-1.5">
            <x-icon name="user-plus" class="w-3.5 h-3.5" /><span>Add Tenant</span>
        </a>
    </div>

    @if($records->isNotEmpty())
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
            <div data-filter-group="owner-tenants" class="flex flex-wrap items-center gap-2" role="group" aria-label="Filter tenants by status">
                <button type="button" data-filter-value="all" aria-pressed="true" class="shrink-0 whitespace-nowrap px-3.5 py-1.5 rounded-full text-xs font-semibold border bg-charcoal-900 text-ivory-100 border-charcoal-900 transition active:scale-95">
                    All (<span data-filter-count="owner-tenants">{{ $records->count() }}</span>)
                </button>
                <button type="button" data-filter-value="active" aria-pressed="false" class="shrink-0 whitespace-nowrap px-3.5 py-1.5 rounded-full text-xs font-semibold border bg-white text-charcoal-900 border-beige-200 hover:bg-cream-100 transition active:scale-95">
                    Active
                </button>
                <button type="button" data-filter-value="overdue" aria-pressed="false" class="shrink-0 whitespace-nowrap px-3.5 py-1.5 rounded-full text-xs font-semibold border bg-white text-charcoal-900 border-beige-200 hover:bg-cream-100 transition active:scale-95">
                    Overdue / Balance Due
                </button>
                <button type="button" data-filter-value="moved_out" aria-pressed="false" class="shrink-0 whitespace-nowrap px-3.5 py-1.5 rounded-full text-xs font-semibold border bg-white text-charcoal-900 border-beige-200 hover:bg-cream-100 transition active:scale-95">
                    Moved Out
                </button>
            </div>
            <div class="relative w-full md:w-72">
                <x-icon name="search" class="w-3.5 h-3.5 text-taupe-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                <input type="search" data-filter-search="owner-tenants" placeholder="Search tenant name, code, room..."
                    class="w-full min-h-[38px] pl-8 pr-3 py-1.5 rounded-full border border-beige-200 bg-white text-xs text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
            </div>
        </div>
        <div data-filter-empty="owner-tenants" class="hidden qs-card p-8 text-center text-sm text-taupe-500">
            No tenant records match your filter.
        </div>
    @endif

    <div data-filter-list="owner-tenants" class="qs-table-wrap shadow-soft">
        <table class="qs-table qs-table-responsive text-sm" data-sortable-table>
            <thead>
                <tr>
                    <th scope="col">Tenant</th>
                    <th scope="col">Boarding House &amp; Unit</th>
                    <th scope="col">Monthly Rent</th>
                    <th scope="col">Outstanding Balance</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="text-right">Manage</th>
                </tr>
            </thead>
            <tbody>
                @forelse($records as $rec)
                    @php
                        $balance = $rec->outstandingBalance();
                        $tTags = strtolower((string) $rec->status) . ($balance > 0 ? ' overdue' : '');
                    @endphp
                    <tr data-filter-item="owner-tenants" data-filter-tags="{{ $tTags }}">
                        <th scope="row" class="text-left font-normal">
                            <div class="font-bold text-charcoal-900">{{ $rec->user?->name ?? 'Boarder' }}</div>
                            <div class="text-xs text-taupe-500 font-mono">{{ $rec->tenant_code ?? ('TNT-' . $rec->id) }} &bull; {{ $rec->user?->phone ?? $rec->user?->email }}</div>
                        </th>
                        <td data-label="Unit">
                            <div class="text-right min-w-0">
                                <div class="font-semibold text-charcoal-900">{{ $rec->property?->title }}</div>
                                <div class="text-xs text-taupe-500">{{ $rec->room?->room_number }} {{ $rec->bedspace ? '• ' . $rec->bedspace->bed_code : '' }}</div>
                            </div>
                        </td>
                        <td data-label="Monthly Rent" class="font-mono font-bold text-charcoal-900">
                            ₱{{ number_format((float) ($rec->monthly_rent ?: ($rec->bedspace?->monthly_rate ?? 0)), 2) }}
                        </td>
                        <td data-label="Balance">
                            <span class="font-mono font-bold {{ $balance > 0 ? 'text-danger-600' : 'text-success-700' }}">
                                ₱{{ number_format($balance, 2) }}
                            </span>
                        </td>
                        <td data-label="Status">
                            <x-status-badge :type="$rec->status" />
                        </td>
                        <td data-label="Manage" class="text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('owner.tenants.show', ['id' => $rec->id, 'tab' => 'billing']) }}" class="qs-btn-cream px-3 py-1.5 rounded-full text-xs">Billing</a>
                                <a href="{{ route('owner.tenants.show', $rec->id) }}" class="qs-btn-gold px-3.5 py-1.5 rounded-full text-xs">Open Profile</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-10 text-taupe-500">
                            No tenant records yet. <a href="{{ route('owner.tenants.create') }}" class="font-semibold text-gold-700 underline">Assign your first boarder</a>.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
