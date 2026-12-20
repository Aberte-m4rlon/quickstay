@extends('layouts.renter')

@section('title', 'Support & Complaints — QuickStay')
@section('page-title', 'Support Desk')

@section('topbar-actions')
    <button type="button" data-open-dialog="tenantSupportModal" class="qs-shine qs-btn-gold px-4 py-2 rounded-full text-xs inline-flex items-center gap-1.5 shadow-sm">
        <x-icon name="headphones" class="w-3.5 h-3.5" />
        <span>New Support Ticket</span>
    </button>
@endsection

@section('content')
<div class="space-y-6">
    <div class="qs-card p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="font-display text-lg font-extrabold text-charcoal-900">QuickStay Tenant Help &amp; Reports</h2>
            <p class="text-xs sm:text-sm text-taupe-500 mt-0.5">Report inaccurate boarding listings, payment concerns, safety alerts, or request platform assistance.</p>
        </div>
        <button type="button" data-open-dialog="tenantSupportModal" class="qs-shine qs-btn-gold px-5 py-2.5 rounded-full text-xs sm:text-sm font-bold inline-flex items-center gap-2 shrink-0 self-start sm:self-auto">
            <x-icon name="plus" class="w-4 h-4" />
            <span>Open Support Ticket</span>
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @forelse($tickets as $t)
            <article class="qs-card p-5 space-y-2.5">
                <div class="flex items-center justify-between gap-2 flex-wrap">
                    <span class="font-mono text-xs font-bold text-gold-700">{{ $t->ticket_number }}</span>
                    <div class="flex items-center gap-2">
                        <span class="px-2 py-0.5 rounded-full bg-cream-100 border border-beige-200 text-[10px] font-bold uppercase text-charcoal-800">{{ str_replace('_', ' ', $t->category) }}</span>
                        <x-status-badge :type="$t->status" />
                    </div>
                </div>
                <div class="font-bold text-base text-charcoal-900">{{ $t->subject }}</div>
                <p class="text-xs sm:text-sm text-taupe-600">{{ $t->description }}</p>
                <div class="text-[11px] text-taupe-400">Opened {{ $t->created_at?->format('M j, Y g:i A') }}</div>
                @if($t->resolution_notes)
                    <div class="p-3 rounded-xl bg-success-50 border border-success-200 text-xs text-success-800">
                        <strong>Admin Resolution:</strong> {{ $t->resolution_notes }}
                    </div>
                @endif
            </article>
        @empty
            <div class="md:col-span-2 qs-card p-10 text-center space-y-3">
                <x-icon name="headphones" class="w-8 h-8 text-gold-600 mx-auto" />
                <h3 class="font-bold text-charcoal-900">No support tickets opened yet</h3>
                <p class="text-sm text-taupe-500">Need help with a reservation, payment receipt, or listing? Submit a ticket anytime.</p>
                <button type="button" data-open-dialog="tenantSupportModal" class="qs-btn-gold inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full text-xs font-bold">
                    <x-icon name="plus" class="w-4 h-4" />
                    <span>Open Support Ticket</span>
                </button>
            </div>
        @endforelse
    </div>
</div>

<dialog id="tenantSupportModal" class="qs-dialog" closedby="any" aria-labelledby="tenantSupportModalTitle" @if(old('_modal') === 'tenantSupportModal' && $errors->any()) data-auto-open-dialog="true" @endif>
    <div class="p-6 sm:p-7 space-y-5">
        <div class="flex items-start justify-between gap-3">
            <div class="flex items-start gap-3 min-w-0">
                <div class="w-10 h-10 rounded-xl bg-gold-50 border border-gold-200 text-gold-600 flex items-center justify-center shrink-0">
                    <x-icon name="headphones" class="w-5 h-5" />
                </div>
                <div>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-cream-100 text-gold-700 border border-beige-200">Support Desk</span>
                    <h2 id="tenantSupportModalTitle" class="font-display text-lg sm:text-xl font-extrabold text-charcoal-900 mt-1">Open Support Ticket or Report Listing</h2>
                </div>
            </div>
            <button type="button" data-close-dialog aria-label="Close support modal" class="w-9 h-9 rounded-full bg-cream-100 hover:bg-cream-200 text-charcoal-800 border border-beige-200 flex items-center justify-center shrink-0 transition">
                <x-icon name="x" class="w-4 h-4" />
            </button>
        </div>

        @if(old('_modal') === 'tenantSupportModal' && $errors->any())
            <div role="alert" class="p-3 rounded-xl bg-danger-50 border border-danger-200 text-danger-800 text-xs">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('tenant.support.store') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="_modal" value="tenantSupportModal">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="ts-category" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Category</label>
                    <select id="ts-category" name="category" class="qs-input">
                        <option value="general" @selected(old('category') === 'general')>General Question</option>
                        <option value="listing_report" @selected(old('category') === 'listing_report')>Report Inaccurate Listing</option>
                        <option value="complaint" @selected(old('category') === 'complaint')>Landlord / Boarding Complaint</option>
                        <option value="payment_issue" @selected(old('category') === 'payment_issue')>Payment / Receipt Issue</option>
                        <option value="safety" @selected(old('category') === 'safety')>Safety Alert</option>
                    </select>
                </div>
                <div>
                    <label for="ts-property" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Boarding House (Optional)</label>
                    <select id="ts-property" name="property_id" class="qs-input">
                        <option value="">None</option>
                        @foreach($properties as $p)
                            <option value="{{ $p->id }}" @selected((string) old('property_id') === (string) $p->id)>{{ $p->title }} ({{ $p->city }})</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label for="ts-subject" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Subject</label>
                <input id="ts-subject" type="text" name="subject" value="{{ old('subject') }}" required maxlength="160" placeholder="Short summary of your concern..." class="qs-input">
            </div>
            <div>
                <label for="ts-desc" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Details</label>
                <textarea id="ts-desc" name="description" rows="4" required maxlength="2000" placeholder="Include invoice number, listing name, or dates if relevant..." class="qs-input">{{ old('description') }}</textarea>
            </div>
            <div class="flex items-center justify-end gap-3 pt-2 border-t border-beige-100">
                <button type="button" data-close-dialog class="px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm font-semibold text-charcoal-800 hover:bg-cream-100 min-h-[44px]">Cancel</button>
                <button type="submit" class="qs-shine qs-btn-gold px-5 py-2.5 rounded-xl text-sm font-bold shadow-sm min-h-[44px]">Submit Support Ticket</button>
            </div>
        </form>
    </div>
</dialog>
@endsection
