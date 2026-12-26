@extends('layouts.owner')

@section('title', 'Host Dashboard — QuickStay')
@section('page-title', 'Boarding House Portfolio')

@section('topbar-actions')
    <a href="{{ route('owner.properties.create') }}" class="qs-shine qs-btn-gold inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs sm:text-sm shadow-sm min-h-[40px]">
        <x-icon name="plus" class="w-4 h-4" />
        <span>Add Property</span>
    </a>
@endsection

@section('content')
    @php
        $bStats = $analyticsBundle['stats'] ?? [];
        $bCharts = $analyticsBundle['charts'] ?? [];
        $bFilters = $analyticsBundle['filters'] ?? ['property_id' => null, 'month' => now()->month, 'year' => now()->year, 'payment_status' => 'all', 'period_label' => now()->format('F Y')];
    @endphp
    <div class="space-y-8">
        {{-- Host Verification Status Banner --}}
        @if(!auth()->user()->is_verified)
            <div class="p-4 rounded-2xl bg-gold-50 border border-gold-200 text-charcoal-900 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="text-sm flex items-start sm:items-center gap-2.5">
                    <x-icon name="clock" class="w-4 h-4 text-gold-700 mt-0.5 sm:mt-0 shrink-0" />
                    <span>
                        <strong class="font-bold">Host Verification Pending:</strong>
                        Your submitted ID is currently in the admin verification queue. Submit additional details anytime.
                    </span>
                </div>
                <a href="{{ route('owner.verification') }}" class="qs-btn-gold px-3.5 py-1.5 rounded-full text-xs whitespace-nowrap">Review Verification</a>
            </div>
        @endif

        {{-- Dashboard Filter Bar --}}
        <form method="GET" action="{{ route('owner.dashboard') }}" class="qs-card p-4 sm:p-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
            <div>
                <label for="dash-prop" class="block text-[11px] font-bold uppercase text-taupe-500 mb-1">Boarding House</label>
                <select id="dash-prop" name="property_id" class="qs-input text-xs">
                    <option value="">All Boarding Houses</option>
                    @foreach($properties as $propOpt)
                        <option value="{{ $propOpt->id }}" @selected((int) ($bFilters['property_id'] ?? 0) === $propOpt->id)>{{ $propOpt->title }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="dash-month" class="block text-[11px] font-bold uppercase text-taupe-500 mb-1">Month</label>
                <select id="dash-month" name="month" class="qs-input text-xs">
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" @selected((int) ($bFilters['month'] ?? now()->month) === $m)>{{ \Carbon\Carbon::createFromDate(2026, $m, 1)->format('F') }}</option>
                    @endfor
                </select>
            </div>
            <div>
                <label for="dash-year" class="block text-[11px] font-bold uppercase text-taupe-500 mb-1">Year</label>
                <select id="dash-year" name="year" class="qs-input text-xs">
                    @for($y = now()->year - 1; $y <= now()->year + 1; $y++)
                        <option value="{{ $y }}" @selected((int) ($bFilters['year'] ?? now()->year) === $y)>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div>
                <label for="dash-pay-status" class="block text-[11px] font-bold uppercase text-taupe-500 mb-1">Payment Status</label>
                <select id="dash-pay-status" name="payment_status" class="qs-input text-xs">
                    <option value="all" @selected(($bFilters['payment_status'] ?? 'all') === 'all')>All Invoice States</option>
                    <option value="unpaid" @selected(($bFilters['payment_status'] ?? '') === 'unpaid')>Unpaid</option>
                    <option value="partially_paid" @selected(($bFilters['payment_status'] ?? '') === 'partially_paid')>Partially Paid</option>
                    <option value="overdue" @selected(($bFilters['payment_status'] ?? '') === 'overdue')>Overdue</option>
                    <option value="paid" @selected(($bFilters['payment_status'] ?? '') === 'paid')>Paid</option>
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="qs-btn-dark flex-1 py-2.5 rounded-xl text-xs font-bold">Apply Filter</button>
                <a href="{{ route('owner.dashboard') }}" class="qs-btn-cream px-3 py-2.5 rounded-xl text-xs font-semibold">Reset</a>
            </div>
        </form>

        {{-- Executive Financial & Occupancy Metrics --}}
        <section class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-3 sm:gap-3.5">
            <a href="{{ route('owner.properties.index') }}" class="qs-card qs-card-hover p-3.5 sm:p-4 min-w-0">
                <div class="text-[10px] font-bold uppercase tracking-wider text-taupe-500 leading-tight min-h-[1.6rem] flex items-center">Boarding Houses</div>
                <div class="font-mono text-xl sm:text-2xl font-extrabold text-charcoal-900 mt-1 tabular-nums">{{ $bStats['total_houses'] ?? $properties->count() }}</div>
                <div class="text-[11px] text-taupe-500 mt-0.5 truncate">{{ $bStats['total_rooms'] ?? $totalRooms }} Rooms &bull; {{ $bStats['total_bedspaces'] ?? $totalBeds }} Beds</div>
            </a>
            <a href="{{ route('owner.rooms.index') }}" class="qs-card qs-card-hover p-3.5 sm:p-4 min-w-0">
                <div class="text-[10px] font-bold uppercase tracking-wider text-taupe-500 leading-tight min-h-[1.6rem] flex items-center">Bed Occupancy</div>
                <div class="font-mono text-xl sm:text-2xl font-extrabold text-charcoal-900 mt-1 tabular-nums">{{ $bStats['occupied_bedspaces'] ?? $occupiedBeds }}/{{ $bStats['total_bedspaces'] ?? $totalBeds }}</div>
                <div class="text-[11px] text-success-700 font-semibold mt-0.5 truncate">{{ $bStats['available_bedspaces'] ?? $availableBeds }} Open ({{ $bStats['occupancy_rate'] ?? 0 }}%)</div>
            </a>
            <a href="{{ route('owner.tenants.index') }}" class="qs-card qs-card-hover p-3.5 sm:p-4 min-w-0">
                <div class="text-[10px] font-bold uppercase tracking-wider text-taupe-500 leading-tight min-h-[1.6rem] flex items-center">Active Tenants</div>
                <div class="font-mono text-xl sm:text-2xl font-extrabold text-charcoal-900 mt-1 tabular-nums">{{ $bStats['active_tenants'] ?? 0 }}</div>
                <div class="text-[11px] text-gold-700 font-semibold mt-0.5 truncate">{{ $pendingApplicationsCount ?? 0 }} Pending Apps</div>
            </a>
            <a href="{{ route('owner.billing.index') }}" class="qs-card qs-card-hover p-3.5 sm:p-4 min-w-0">
                <div class="text-[10px] font-bold uppercase tracking-wider text-taupe-500 leading-tight min-h-[1.6rem] flex items-center">Expected Rent</div>
                <div class="font-mono text-lg sm:text-xl font-extrabold text-charcoal-900 mt-1 whitespace-nowrap tabular-nums">₱{{ number_format((float) ($bStats['expected_monthly_rent'] ?? 0), 0) }}</div>
                <div class="text-[11px] text-taupe-500 mt-0.5 truncate">{{ $bFilters['period_label'] ?? '' }}</div>
            </a>
            <a href="{{ route('owner.payments.history') }}" class="qs-card qs-card-hover p-3.5 sm:p-4 min-w-0">
                <div class="text-[10px] font-bold uppercase tracking-wider text-taupe-500 leading-tight min-h-[1.6rem] flex items-center">Collected Cash</div>
                <div class="font-mono text-lg sm:text-xl font-extrabold text-success-700 mt-1 whitespace-nowrap tabular-nums">₱{{ number_format((float) ($bStats['collected_payments'] ?? 0), 0) }}</div>
                <div class="text-[11px] text-taupe-500 mt-0.5 truncate">Pending Proof: ₱{{ number_format((float) ($bStats['pending_verification'] ?? 0), 0) }}</div>
            </a>
            <a href="{{ route('owner.balances.index') }}" class="qs-card qs-card-hover p-3.5 sm:p-4 min-w-0">
                <div class="text-[10px] font-bold uppercase tracking-wider text-taupe-500 leading-tight min-h-[1.6rem] flex items-center">Balances Due</div>
                <div class="font-mono text-lg sm:text-xl font-extrabold text-danger-600 mt-1 whitespace-nowrap tabular-nums">₱{{ number_format((float) ($bStats['outstanding_balances'] ?? 0), 0) }}</div>
                <div class="text-[11px] text-danger-700 font-semibold mt-0.5 truncate">Overdue: ₱{{ number_format((float) ($bStats['overdue_payments'] ?? 0), 0) }} ({{ $bStats['overdue_count'] ?? 0 }})</div>
            </a>
        </section>

        {{-- Net Income Strip + Quick Actions --}}
        @php $netDashIncome = (float) ($bStats['net_rental_income'] ?? 0); @endphp
        <section class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="qs-card p-4 sm:p-5 flex items-center justify-between gap-3 min-w-0">
                <div class="min-w-0">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-taupe-500">Monthly Expenses</div>
                    <div class="font-mono text-xl sm:text-2xl font-extrabold text-charcoal-900 mt-0.5 whitespace-nowrap tabular-nums">₱{{ number_format((float) ($bStats['monthly_expenses'] ?? 0), 2) }}</div>
                    <a href="{{ route('owner.expenses.index') }}" class="text-xs font-semibold text-gold-700 hover:underline">Manage Expenses &rarr;</a>
                </div>
                <span class="w-10 h-10 rounded-xl bg-cream-100 border border-beige-200 flex items-center justify-center shrink-0"><x-icon name="trending-down" class="w-5 h-5 text-taupe-600" /></span>
            </div>
            <div class="qs-card p-4 sm:p-5 flex items-center justify-between gap-3 bg-charcoal-900 text-ivory-100 border-charcoal-800 min-w-0">
                <div class="min-w-0">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-gold-400">Net Rental Income</div>
                    <div class="font-mono text-xl sm:text-2xl font-extrabold text-ivory-100 mt-0.5 whitespace-nowrap tabular-nums">{{ $netDashIncome < 0 ? '-₱' . number_format(abs($netDashIncome), 2) : '₱' . number_format($netDashIncome, 2) }}</div>
                    <div class="text-[11px] text-ivory-200/75">Confirmed Collected minus Expenses</div>
                </div>
                <span class="w-10 h-10 rounded-xl bg-charcoal-800 border border-gold-500/40 flex items-center justify-center shrink-0"><x-icon name="trending-up" class="w-5 h-5 text-gold-400" /></span>
            </div>
            <div class="qs-card p-5 flex items-center justify-between gap-3">
                <div>
                    <div class="text-[11px] font-bold uppercase tracking-wider text-taupe-500">Listing Availability</div>
                    <div class="font-mono text-lg font-extrabold text-charcoal-900 mt-0.5">{{ $available ?? 0 }} Open &bull; {{ $partial ?? 0 }} Partial</div>
                    <div class="text-xs text-taupe-500">{{ $full ?? 0 }} Full &bull; {{ $verifiedCount ?? 0 }} Verified</div>
                </div>
                <span class="w-10 h-10 rounded-xl bg-success-50 border border-success-200 flex items-center justify-center"><x-icon name="check-circle-2" class="w-5 h-5 text-success-600" /></span>
            </div>
            <div class="qs-card p-5 flex items-center justify-between gap-3">
                <div>
                    <div class="text-[11px] font-bold uppercase tracking-wider text-taupe-500">Unread / Inquiries</div>
                    <div class="font-mono text-2xl font-extrabold text-charcoal-900 mt-0.5">{{ ($unreadMessages ?? 0) + ($newInquiriesCount ?? 0) }}</div>
                    <a href="{{ route('owner.messages.index') }}" class="text-xs font-semibold text-gold-700 hover:underline">{{ $unreadMessages ?? 0 }} chats &bull; {{ $newInquiriesCount ?? 0 }} inquiries</a>
                </div>
                <span class="w-10 h-10 rounded-xl bg-gold-50 border border-gold-200 flex items-center justify-center"><x-icon name="message-circle" class="w-5 h-5 text-gold-700" /></span>
            </div>
        </section>

        {{-- Interactive Owner Quick-Action Command Bar --}}
        <section aria-label="Owner quick actions" class="qs-card p-3.5 sm:p-4 flex flex-wrap items-center justify-between gap-2.5 bg-cream-50/70 border-gold-200">
            <span class="text-xs font-extrabold uppercase tracking-wider text-gold-700 px-1 inline-flex items-center gap-1.5">
                <x-icon name="sparkles" class="w-3.5 h-3.5" />
                <span>Quick Actions</span>
            </span>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('owner.properties.create') }}" class="qs-shine qs-btn-gold px-3.5 py-1.5 rounded-full text-xs font-bold inline-flex items-center gap-1.5">
                    <x-icon name="plus" class="w-3.5 h-3.5" /><span>New House</span>
                </a>
                <a href="{{ route('owner.rooms.index') }}" class="qs-btn-cream px-3.5 py-1.5 rounded-full text-xs font-semibold inline-flex items-center gap-1.5">
                    <x-icon name="bed-double" class="w-3.5 h-3.5 text-gold-600" /><span>Rooms &amp; Beds</span>
                </a>
                <a href="{{ route('owner.applications.index') }}" class="qs-btn-cream px-3.5 py-1.5 rounded-full text-xs font-semibold inline-flex items-center gap-1.5">
                    <x-icon name="clipboard-check" class="w-3.5 h-3.5 text-gold-600" /><span>Apps ({{ $pendingApplicationsCount ?? 0 }})</span>
                </a>
                <a href="{{ route('owner.billing.index') }}" class="qs-btn-cream px-3.5 py-1.5 rounded-full text-xs font-semibold inline-flex items-center gap-1.5">
                    <x-icon name="receipt" class="w-3.5 h-3.5 text-gold-600" /><span>Collect Rent</span>
                </a>
                <a href="{{ route('owner.expenses.index') }}" class="qs-btn-cream px-3.5 py-1.5 rounded-full text-xs font-semibold inline-flex items-center gap-1.5">
                    <x-icon name="trending-down" class="w-3.5 h-3.5 text-gold-600" /><span>Add Expense</span>
                </a>
            </div>
        </section>

        {{-- Interactive Financial & Occupancy Charts --}}
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            <div class="lg:col-span-7">
                <x-qs-chart
                    type="bar-grouped"
                    title="Monthly Rental Collection vs Expenses"
                    subtitle="6-month trend showing expected billing, confirmed cash collected, and recorded operating expenses"
                    :labels="$bCharts['trend']['labels'] ?? []"
                    :series="[
                        ['name' => 'Expected Rent', 'color' => '#E6B45E', 'data' => $bCharts['trend']['expected'] ?? []],
                        ['name' => 'Confirmed Collected', 'color' => '#16A34A', 'data' => $bCharts['trend']['collected'] ?? []],
                        ['name' => 'Expenses', 'color' => '#242321', 'data' => $bCharts['trend']['expenses'] ?? []],
                    ]"
                />
            </div>
            <div class="lg:col-span-5">
                <x-qs-chart
                    type="donut"
                    title="Bedspace Occupancy Statistics"
                    subtitle="Live allocation across rooms and individual bedspaces"
                    :segments="$bCharts['occupancy'] ?? []"
                    centerLabel="Occupied"
                    :centerValue="($bStats['occupancy_rate'] ?? 0) . '%'"
                />
            </div>
            <div class="lg:col-span-6">
                <x-qs-chart
                    type="bars-horizontal"
                    title="Outstanding Balances by Boarding House"
                    subtitle="Current unpaid and overdue receivables per property"
                    :segments="collect($bCharts['outstanding_by_house'] ?? [])->map(fn ($row) => ['label' => $row['label'], 'value' => $row['value'], 'color' => '#C99642'])->all()"
                />
            </div>
            <div class="lg:col-span-6">
                <x-qs-chart
                    type="bars-horizontal"
                    title="Monthly Operating Expenses Breakdown"
                    subtitle="Recorded expenses for {{ $bFilters['period_label'] ?? '' }}"
                    :segments="collect($bCharts['expense_categories'] ?? [])->map(fn ($row) => ['label' => $row['label'], 'value' => $row['value'], 'color' => '#242321'])->all()"
                />
            </div>
        </section>

        {{-- My Properties Table + Instant Filter Tabs & Live Search --}}
        <section data-reveal class="space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h1 class="font-display text-xl font-extrabold text-charcoal-900">My Listed Properties (<span data-filter-count="owner-props">{{ $properties->count() }}</span>)</h1>
                    <p class="text-sm text-taupe-500">Manage monthly pricing, availability slots, and listing details.</p>
                </div>
                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-charcoal-900 bg-gold-50 border border-gold-200 px-3 py-1 rounded-full self-start sm:self-auto">
                    <x-icon name="shield-check" class="w-3.5 h-3.5 text-gold-600" />
                    <span>{{ $verifiedCount ?? 0 }} Verified on Marketplace</span>
                </span>
            </div>

            @if($properties->isNotEmpty())
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                    <div data-filter-group="owner-props" class="flex flex-wrap items-center gap-2" role="group" aria-label="Filter listed properties">
                        <button type="button" data-filter-value="all" aria-pressed="true" class="shrink-0 whitespace-nowrap px-3.5 py-1.5 rounded-full text-xs font-semibold border bg-charcoal-900 text-ivory-100 border-charcoal-900 transition active:scale-95">All ({{ $properties->count() }})</button>
                        <button type="button" data-filter-value="available" aria-pressed="false" class="shrink-0 whitespace-nowrap px-3.5 py-1.5 rounded-full text-xs font-semibold border bg-white text-charcoal-900 border-beige-200 hover:bg-cream-100 transition active:scale-95">Available ({{ $available ?? 0 }})</button>
                        <button type="button" data-filter-value="partial" aria-pressed="false" class="shrink-0 whitespace-nowrap px-3.5 py-1.5 rounded-full text-xs font-semibold border bg-white text-charcoal-900 border-beige-200 hover:bg-cream-100 transition active:scale-95">Partial ({{ $partial ?? 0 }})</button>
                        <button type="button" data-filter-value="full" aria-pressed="false" class="shrink-0 whitespace-nowrap px-3.5 py-1.5 rounded-full text-xs font-semibold border bg-white text-charcoal-900 border-beige-200 hover:bg-cream-100 transition active:scale-95">Full ({{ $full ?? 0 }})</button>
                        <button type="button" data-filter-value="pending" aria-pressed="false" class="shrink-0 whitespace-nowrap px-3.5 py-1.5 rounded-full text-xs font-semibold border bg-white text-charcoal-900 border-beige-200 hover:bg-cream-100 transition active:scale-95">Pending Verification</button>
                    </div>
                    <div class="relative w-full md:w-64">
                        <x-icon name="search" class="w-3.5 h-3.5 text-taupe-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                        <input type="search" data-filter-search="owner-props" placeholder="Quick filter houses..."
                            class="w-full min-h-[36px] pl-8 pr-3 py-1.5 rounded-full border border-beige-200 bg-white text-xs text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
                    </div>
                </div>
            @endif

            <div data-filter-empty="owner-props" class="hidden qs-card p-8 text-center text-sm text-taupe-500">
                No properties match the selected filter tab or search keyword.
            </div>

            <div data-filter-list="owner-props" tabindex="0" role="region" aria-label="My properties table" class="qs-table-wrap shadow-soft">
                <table class="qs-table qs-table-responsive text-sm">
                    <thead>
                        <tr>
                            <th scope="col">Property</th>
                            <th scope="col">Type &amp; Rate</th>
                            <th scope="col">Availability</th>
                            <th scope="col">Verification</th>
                            <th scope="col">Rating</th>
                            <th scope="col" class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($properties as $p)
                            @php
                                $avg = round((float) ($p->feedbacks->avg('rating') ?? 0), 1);
                                $fbCount = $p->feedbacks->count();
                                $filterTags = strtolower($p->status) . ' ' . ($p->is_verified ? 'verified' : 'pending');
                            @endphp
                            <tr data-filter-item="owner-props" data-filter-tags="{{ $filterTags }}">
                                <th scope="row" class="font-normal text-left">
                                    <div class="flex items-center gap-2.5 w-full min-w-0">
                                        <img src="{{ $p->display_image }}" alt="{{ $p->title }}" class="w-12 h-9 rounded-lg object-cover border border-beige-200 shrink-0">
                                        <div class="min-w-0 flex-1 sm:max-w-[12.5rem]">
                                            <div class="font-bold text-charcoal-900 leading-snug sm:truncate">{{ $p->title }}</div>
                                            <div class="text-xs text-taupe-500 truncate">{{ $p->address }}</div>
                                        </div>
                                    </div>
                                </th>
                                <td data-label="Type & Rate">
                                    <div class="text-right min-w-0">
                                        <div class="font-mono font-bold text-charcoal-900">₱{{ number_format($p->price, 0) }}/mo</div>
                                        <div class="text-xs text-taupe-500">{{ $p->property_type ?? 'Boarding House' }}</div>
                                    </div>
                                </td>
                                <td data-label="Availability">
                                    <form action="{{ route('owner.properties.status', $p->id) }}" method="POST" class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                        @csrf
                                        <label for="status-{{ $p->id }}" class="visually-hidden">Availability status for {{ $p->title }}</label>
                                        <select id="status-{{ $p->id }}" name="status" class="text-xs font-semibold rounded-full border-beige-200 py-1 px-2.5 bg-white text-charcoal-900 focus:border-gold-500 focus:ring-gold-500 max-w-full">
                                            <option value="available" @selected($p->status === 'available')>Available</option>
                                            <option value="partial" @selected($p->status === 'partial')>Partial</option>
                                            <option value="full" @selected($p->status === 'full')>Full</option>
                                        </select>
                                        <button type="submit" class="qs-btn-cream px-2.5 py-1 rounded-full text-xs shrink-0">
                                            Save
                                        </button>
                                    </form>
                                </td>
                                <td data-label="Verification">
                                    <x-status-badge :type="$p->is_verified ? 'verified' : 'pending'" />
                                </td>
                                <td data-label="Rating">
                                    @if($fbCount > 0)
                                        <div class="inline-flex items-center gap-1 justify-end">
                                            <span class="inline-flex items-center gap-1 font-semibold text-charcoal-900">
                                                <x-icon name="star" class="w-3.5 h-3.5 text-gold-500 fill-gold-400" />
                                                <span>{{ number_format($avg, 1) }}</span>
                                            </span>
                                            <span class="text-xs text-taupe-500">({{ $fbCount }})</span>
                                        </div>
                                    @else
                                        <span class="text-xs text-taupe-400">No ratings</span>
                                    @endif
                                </td>
                                <td data-label="Actions" class="text-right">
                                    <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                        <a href="{{ route('stays.show', $p->id) }}" class="px-2.5 py-1.5 rounded-full border border-beige-200 bg-white text-xs font-semibold text-charcoal-800 hover:bg-cream-100">
                                            Preview
                                        </a>
                                        <a href="{{ route('owner.properties.edit', $p->id) }}" class="px-2.5 py-1.5 rounded-full bg-gold-50 hover:bg-gold-100 border border-gold-200 text-xs font-semibold text-charcoal-900">
                                            Edit
                                        </a>
                                        <button
                                            type="button"
                                            data-open-dialog="confirmActionModal"
                                            data-form-action="{{ route('owner.properties.destroy', $p->id) }}"
                                            data-dialog-title="Delete {{ $p->title }}?"
                                            data-dialog-subtitle="This permanently removes the listing, its reviews, and its inquiries."
                                            class="px-2.5 py-1.5 rounded-full bg-danger-50 hover:bg-danger-100 border border-danger-200 text-xs font-semibold text-danger-700"
                                        >
                                            Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-12 text-taupe-500">
                                    You haven't listed a property yet. <a href="{{ route('owner.properties.create') }}" class="font-semibold text-gold-700 underline">Create your first listing</a>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Incoming Renter Inquiries --}}
        <section id="owner-inquiries" class="space-y-4">
            <div class="flex items-center justify-between gap-3">
                <h2 class="font-display text-lg sm:text-xl font-extrabold text-charcoal-900">Recent Inquiries</h2>
                <a href="{{ route('owner.messages.index') }}" class="inline-flex items-center gap-1 text-xs sm:text-sm font-semibold text-gold-700 hover:underline whitespace-nowrap shrink-0">
                    <span>Open Messages</span>
                    <x-icon name="arrow-right" class="w-4 h-4" />
                </a>
            </div>

            @if($inquiries->isNotEmpty())
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                    @foreach($inquiries as $inq)
                        <div class="qs-card p-5 space-y-3">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="font-bold text-sm text-charcoal-900 truncate">{{ $inq->user->name ?? 'Renter' }}</div>
                                    <div class="text-xs text-gold-700 font-semibold truncate">
                                        {{ $inq->property->title ?? 'Property' }} &bull; {{ $inq->created_at?->diffForHumans() }}
                                    </div>
                                    <div class="text-xs text-taupe-500 mt-1 flex flex-wrap items-center gap-x-3 gap-y-0.5">
                                        @if($inq->contact_number ?: $inq->user?->phone)
                                            <a href="tel:{{ preg_replace('/[^+\d]/', '', $inq->contact_number ?: $inq->user->phone) }}" class="inline-flex items-center gap-1 font-semibold text-charcoal-800 hover:underline">
                                                <x-icon name="phone" class="w-3 h-3 text-gold-600" />
                                                <span>{{ $inq->contact_number ?: $inq->user->phone }}</span>
                                            </a>
                                        @elseif($inq->user?->email)
                                            <span>{{ $inq->user->email }}</span>
                                        @endif
                                        @if($inq->preferred_move_in)
                                            <span>Move-in: {{ $inq->preferred_move_in->format('M j, Y') }}</span>
                                        @endif
                                        <span>{{ $inq->occupants ?? 1 }} {{ Str::plural('boarder', $inq->occupants ?? 1) }}</span>
                                    </div>
                                </div>
                                <div class="flex flex-wrap items-center gap-1.5 shrink-0">
                                    <x-status-badge :type="$inq->status" />
                                    @if(($inq->decision ?? 'pending') !== 'pending')
                                        <x-status-badge :type="$inq->decision" />
                                    @endif
                                </div>
                            </div>

                            <p class="text-sm text-charcoal-800 bg-ivory-100 rounded-xl p-3 border border-beige-200">{{ $inq->message }}</p>

                            <div class="pt-2 border-t border-beige-100 flex flex-wrap items-center justify-between gap-2.5">
                                <button type="button"
                                    data-open-dialog="ownerInquiryModal"
                                    data-dialog-action="{{ route('owner.inquiries.status', $inq->id) }}"
                                    data-dialog-badge="Inquiry #{{ $inq->id }}"
                                    data-dialog-title="Update Inquiry · {{ $inq->user?->name ?? 'Renter' }}"
                                    data-dialog-subtitle="{{ $inq->property?->title ?? 'Boarding House' }} · Requested viewing or bedspace update"
                                    data-dialog-values="{{ json_encode(["status" => $inq->status, "decision" => $inq->decision ?? "pending", "host_notes" => $inq->host_notes ?? ""]) }}"
                                    class="qs-btn-gold px-4 py-1.5 rounded-full text-xs inline-flex items-center gap-1.5">
                                    <x-icon name="sliders-horizontal" class="w-3.5 h-3.5" />
                                    <span>Update / Respond</span>
                                </button>
                                <a href="{{ route('owner.messages.index', ['user' => $inq->user_id]) }}" class="inline-flex items-center gap-1 text-xs font-semibold text-gold-700 hover:underline">
                                    <span>Reply in Chat</span>
                                    <x-icon name="arrow-right" class="w-3.5 h-3.5" />
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="qs-card p-6 text-sm text-taupe-500">No inquiries received yet.</div>
            @endif
        </section>
    </div>

    <dialog id="ownerInquiryModal" class="qs-dialog" closedby="any" aria-labelledby="ownerInquiryModalTitle">
        <div class="p-6 sm:p-7 space-y-5">
            <div class="flex items-start justify-between gap-3">
                <div class="flex items-start gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-xl bg-gold-50 border border-gold-200 text-gold-600 flex items-center justify-center shrink-0">
                        <x-icon name="sliders-horizontal" class="w-5 h-5" />
                    </div>
                    <div class="min-w-0">
                        <span data-dialog-badge-target class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-cream-100 text-gold-700 border border-beige-200">Inquiry Update</span>
                        <h2 id="ownerInquiryModalTitle" data-dialog-title-target class="font-display text-lg sm:text-xl font-extrabold text-charcoal-900 mt-1">Update Renter Inquiry</h2>
                        <p data-dialog-subtitle-target class="text-xs text-taupe-500 mt-0.5">Changes immediately sync back to the room seeker.</p>
                    </div>
                </div>
                <button type="button" data-close-dialog aria-label="Close inquiry modal" class="w-9 h-9 rounded-full bg-cream-100 hover:bg-cream-200 text-charcoal-800 border border-beige-200 flex items-center justify-center shrink-0">
                    <x-icon name="x" class="w-4 h-4" />
                </button>
            </div>

            <form method="POST" action="{{ old('_form_action') }}" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label for="oim-status" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Inquiry Status</label>
                        <select id="oim-status" name="status" class="qs-input">
                            <option value="new">New</option>
                            <option value="read">Viewed</option>
                            <option value="responded">Responded</option>
                        </select>
                    </div>
                    <div>
                        <label for="oim-decision" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Host Decision</label>
                        <select id="oim-decision" name="decision" class="qs-input">
                            <option value="pending">Pending</option>
                            <option value="approved">Approve Visit</option>
                            <option value="declined">Decline / Full</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label for="oim-notes" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Host Note for Renter</label>
                    <textarea id="oim-notes" name="host_notes" rows="3" placeholder="Add viewing schedule confirmation, room number, or guidance..." class="qs-input text-sm"></textarea>
                </div>
                <div class="flex items-center justify-end gap-3 pt-2 border-t border-beige-100">
                    <button type="button" data-close-dialog class="px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm font-semibold text-charcoal-800 hover:bg-cream-100 min-h-[42px]">Cancel</button>
                    <button type="submit" class="qs-shine qs-btn-gold px-5 py-2.5 rounded-xl text-sm font-bold shadow-sm min-h-[42px]">Save &amp; Notify Renter</button>
                </div>
            </form>
        </div>
    </dialog>
@endsection
