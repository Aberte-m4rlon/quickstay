@extends('layouts.owner')

@section('title', 'Expense Management — QuickStay')
@section('page-title', 'Property Expenses & Operating Cost')

@section('content')
@php
    $netCashMonth = round((float) $confirmedIncomeMonth - (float) $monthlyTotal, 2);
@endphp
<div class="space-y-6">
    {{-- Financial Summary Strip --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="qs-card p-5">
            <div class="text-[11px] font-bold uppercase text-taupe-500">Today's Expenses</div>
            <div class="font-mono text-2xl font-extrabold text-charcoal-900 mt-1">₱{{ number_format((float) $dailyTotal, 2) }}</div>
        </div>
        <div class="qs-card p-5">
            <div class="text-[11px] font-bold uppercase text-taupe-500">This Month Expenses</div>
            <div class="font-mono text-2xl font-extrabold text-charcoal-900 mt-1">₱{{ number_format((float) $monthlyTotal, 2) }}</div>
        </div>
        <div class="qs-card p-5">
            <div class="text-[11px] font-bold uppercase text-taupe-500">Annual Expenses ({{ now('Asia/Manila')->year }})</div>
            <div class="font-mono text-2xl font-extrabold text-charcoal-900 mt-1">₱{{ number_format((float) $annualTotal, 2) }}</div>
        </div>
        <div class="qs-card p-5 bg-charcoal-900 text-ivory-100 border-charcoal-800">
            <div class="text-[11px] font-bold uppercase text-gold-400">Net Cash Income (Month)</div>
            <div class="font-mono text-2xl font-extrabold text-ivory-100 mt-1">₱{{ number_format($netCashMonth, 2) }}</div>
            <div class="text-[11px] text-ivory-200/75">Confirmed ₱{{ number_format($confirmedIncomeMonth, 0) }} minus expenses</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Record Expense Form --}}
        <form method="POST" action="{{ route('owner.expenses.store') }}" enctype="multipart/form-data" class="lg:col-span-4 qs-card p-6 space-y-3.5 h-fit">
            @csrf
            <h2 class="font-display text-lg font-extrabold text-charcoal-900">Record Operating Expense</h2>
            <div>
                <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Boarding House</label>
                <select name="property_id" required class="qs-input text-xs">
                    @foreach($properties as $prop)
                        <option value="{{ $prop->id }}">{{ $prop->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-2.5">
                <div>
                    <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Category</label>
                    <select name="category" required class="qs-input text-xs">
                        <option value="electricity">Electricity</option>
                        <option value="water">Water</option>
                        <option value="internet">Internet / Wi-Fi</option>
                        <option value="repairs">Repairs</option>
                        <option value="maintenance">Maintenance</option>
                        <option value="cleaning">Cleaning Supplies</option>
                        <option value="improvements">Property Improvements</option>
                        <option value="utilities">General Utilities</option>
                        <option value="supplies">Supplies</option>
                        <option value="tax">Taxes &amp; Permits</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Method</label>
                    <select name="payment_method" class="qs-input text-xs">
                        <option value="cash">Cash</option>
                        <option value="gcash">GCash</option>
                        <option value="maya">Maya</option>
                        <option value="bank_transfer">Bank Transfer</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Expense Title</label>
                <input type="text" name="title" required placeholder="e.g. ORMECO Electric Bill / Plumber Repair" class="qs-input text-xs">
            </div>
            <div class="grid grid-cols-2 gap-2.5">
                <div>
                    <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Amount (₱)</label>
                    <input type="number" name="amount" step="0.01" min="1" required class="qs-input text-xs font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Date</label>
                    <input type="date" name="expense_date" value="{{ now('Asia/Manila')->toDateString() }}" required class="qs-input text-xs">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Vendor / Payee (Optional)</label>
                <input type="text" name="vendor_name" placeholder="e.g. ORMECO / Calapan Hardware" class="qs-input text-xs">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Notes</label>
                <textarea name="description" rows="2" placeholder="Receipt details or unit coverage..." class="qs-input text-xs"></textarea>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-taupe-500 mb-1">Receipt Attachment (Optional)</label>
                <input type="file" name="receipt" accept="image/*" data-image-optimize data-max-dimension="1400" data-max-kb="550" class="text-xs w-full text-taupe-600">
            </div>
            <button type="submit" class="qs-btn-gold w-full py-2.5 rounded-full text-xs font-bold">Record Expense</button>
        </form>

        {{-- Right: Filters, Chart & Expense Log --}}
        <div class="lg:col-span-8 space-y-5">
            <form method="GET" action="{{ route('owner.expenses.index') }}" class="qs-card p-4 grid grid-cols-1 sm:grid-cols-5 gap-2.5 items-end">
                <div>
                    <label class="block text-[10px] font-bold uppercase text-taupe-500 mb-1">House</label>
                    <select name="property_id" class="qs-input text-xs">
                        <option value="">All Houses</option>
                        @foreach($properties as $prop)
                            <option value="{{ $prop->id }}" @selected((int) $propertyId === $prop->id)>{{ $prop->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase text-taupe-500 mb-1">Category</label>
                    <select name="category" class="qs-input text-xs">
                        <option value="all" @selected($categoryFilter === 'all')>All Categories</option>
                        @foreach(['electricity', 'water', 'internet', 'repairs', 'maintenance', 'cleaning', 'improvements', 'utilities', 'supplies', 'tax', 'other'] as $cat)
                            <option value="{{ $cat }}" @selected($categoryFilter === $cat)>{{ ucfirst($cat) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase text-taupe-500 mb-1">From</label>
                    <input type="date" name="date_from" value="{{ $dateFrom }}" class="qs-input text-xs">
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase text-taupe-500 mb-1">To</label>
                    <input type="date" name="date_to" value="{{ $dateTo }}" class="qs-input text-xs">
                </div>
                <button type="submit" class="qs-btn-dark py-2.5 rounded-xl text-xs font-bold">Filter</button>
            </form>

            <x-qs-chart
                type="bars-horizontal"
                title="Expenses by Category"
                subtitle="Filtered total: ₱{{ number_format((float) $expenses->sum('amount'), 2) }}"
                :segments="$categorySummary"
            />

            <div class="qs-table-wrap shadow-soft">
                <table class="qs-table qs-table-responsive text-sm">
                    <thead>
                        <tr><th>Date</th><th>Expense</th><th>Property</th><th>Category &amp; Method</th><th>Amount</th><th class="text-right">Action</th></tr>
                    </thead>
                    <tbody>
                        @forelse($expenses as $exp)
                            <tr>
                                <td class="text-xs whitespace-nowrap">{{ $exp->expense_date?->format('M j, Y') }}</td>
                                <th scope="row" class="text-left font-normal">
                                    <div class="font-bold text-charcoal-900">{{ $exp->title }}</div>
                                    <div class="text-[11px] text-taupe-500 font-mono">{{ $exp->expense_number ?? ('EXP-' . $exp->id) }} {{ $exp->vendor_name ? '• ' . $exp->vendor_name : '' }}</div>
                                    @if($exp->receipt_url)
                                        <a href="{{ $exp->receipt_url }}" target="_blank" class="text-[11px] font-bold text-gold-700 underline">View Receipt</a>
                                    @endif
                                </th>
                                <td class="text-xs">{{ $exp->property?->title }}</td>
                                <td class="text-xs"><span class="px-2 py-0.5 rounded-full bg-cream-100 border border-beige-200 font-semibold">{{ ucfirst($exp->category) }}</span> <span class="text-taupe-500">{{ strtoupper($exp->payment_method ?? 'CASH') }}</span></td>
                                <td class="font-mono font-bold text-charcoal-900">₱{{ number_format((float) $exp->amount, 2) }}</td>
                                <td class="text-right">
                                    <form method="POST" action="{{ route('owner.expenses.destroy', $exp->id) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-danger-700 hover:underline">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center py-8 text-taupe-500">No expenses logged for this selection yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
