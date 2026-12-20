@extends('layouts.owner')

@section('title', 'Owner Support — QuickStay')
@section('page-title', 'Owner Support & Help Desk')

@section('topbar-actions')
    <button type="button" data-open-dialog="ownerSupportModal" class="qs-shine qs-btn-gold px-4 py-2 rounded-full text-xs inline-flex items-center gap-1.5 shadow-sm">
        <x-icon name="headphones" class="w-3.5 h-3.5" />
        <span>New Support Ticket</span>
    </button>
@endsection

@section('content')
<div class="space-y-6">
    <div class="qs-card p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="font-display text-lg font-extrabold text-charcoal-900">QuickStay Owner Support Desk</h2>
            <p class="text-xs sm:text-sm text-taupe-500 mt-0.5">Get help with billing &amp; invoicing, owner verification, tenant disputes, or technical questions.</p>
        </div>
        <button type="button" data-open-dialog="ownerSupportModal" class="qs-shine qs-btn-gold px-5 py-2.5 rounded-full text-xs sm:text-sm font-bold inline-flex items-center gap-2 shrink-0 self-start sm:self-auto">
            <x-icon name="plus" class="w-4 h-4" />
            <span>Contact QuickStay Support</span>
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @forelse($tickets as $tkt)
            <article class="qs-card p-5 space-y-2.5">
                <div class="flex items-center justify-between gap-2 flex-wrap">
                    <span class="font-mono text-xs font-bold text-gold-700">{{ $tkt->ticket_number }}</span>
                    <div class="flex items-center gap-2">
                        <span class="px-2 py-0.5 rounded-full bg-cream-100 border border-beige-200 text-[10px] font-bold uppercase">{{ str_replace('_', ' ', $tkt->category) }}</span>
                        <x-status-badge :type="$tkt->status" />
                    </div>
                </div>
                <div class="font-bold text-base text-charcoal-900">{{ $tkt->subject }}</div>
                <p class="text-xs sm:text-sm text-taupe-600">{{ $tkt->description }}</p>
                <div class="text-[11px] text-taupe-400">Priority: {{ ucfirst($tkt->priority ?? 'medium') }} &bull; {{ $tkt->created_at?->format('M j, Y g:i A') }}</div>
                @if($tkt->resolution_notes)
                    <div class="p-3 rounded-xl bg-cream-50 border border-beige-200 text-xs"><strong>Admin Response:</strong> {{ $tkt->resolution_notes }}</div>
                @endif
            </article>
        @empty
            <div class="md:col-span-2 qs-card p-10 text-center space-y-3">
                <x-icon name="headphones" class="w-8 h-8 text-gold-600 mx-auto" />
                <div class="text-sm text-taupe-500">No owner support tickets submitted yet.</div>
                <button type="button" data-open-dialog="ownerSupportModal" class="qs-btn-gold inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full text-xs font-bold">
                    <x-icon name="plus" class="w-4 h-4" />
                    <span>Submit Support Ticket</span>
                </button>
            </div>
        @endforelse
    </div>
</div>

<dialog id="ownerSupportModal" class="qs-dialog" closedby="any" aria-labelledby="ownerSupportModalTitle" @if(old('_modal') === 'ownerSupportModal' && $errors->any()) data-auto-open-dialog="true" @endif>
    <div class="p-6 sm:p-7 space-y-5">
        <div class="flex items-start justify-between gap-3">
            <div class="flex items-start gap-3 min-w-0">
                <div class="w-10 h-10 rounded-xl bg-gold-50 border border-gold-200 text-gold-600 flex items-center justify-center shrink-0">
                    <x-icon name="headphones" class="w-5 h-5" />
                </div>
                <div>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-cream-100 text-gold-700 border border-beige-200">Owner Support</span>
                    <h2 id="ownerSupportModalTitle" class="font-display text-lg sm:text-xl font-extrabold text-charcoal-900 mt-1">Contact QuickStay Support</h2>
                </div>
            </div>
            <button type="button" data-close-dialog aria-label="Close support modal" class="w-9 h-9 rounded-full bg-cream-100 hover:bg-cream-200 text-charcoal-800 border border-beige-200 flex items-center justify-center shrink-0">
                <x-icon name="x" class="w-4 h-4" />
            </button>
        </div>

        <form method="POST" action="{{ route('owner.support.store') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="_modal" value="ownerSupportModal">
            <div>
                <label for="os-prop" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Boarding House (Optional)</label>
                <select id="os-prop" name="property_id" class="qs-input text-xs">
                    <option value="">General Account Inquiry</option>
                    @foreach($properties as $prop)
                        <option value="{{ $prop->id }}">{{ $prop->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="os-cat" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Category</label>
                    <select id="os-cat" name="category" class="qs-input text-xs">
                        <option value="billing_help">Billing &amp; Invoicing</option>
                        <option value="verification">Owner Verification</option>
                        <option value="dispute">Tenant Dispute</option>
                        <option value="technical">Technical Support</option>
                    </select>
                </div>
                <div>
                    <label for="os-pri" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Priority</label>
                    <select id="os-pri" name="priority" class="qs-input text-xs">
                        <option value="low">Low</option>
                        <option value="medium" selected>Medium</option>
                        <option value="high">High</option>
                        <option value="urgent">Urgent</option>
                    </select>
                </div>
            </div>
            <div>
                <label for="os-subj" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Subject</label>
                <input id="os-subj" type="text" name="subject" value="{{ old('subject') }}" required class="qs-input text-xs" placeholder="Brief summary...">
            </div>
            <div>
                <label for="os-desc" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Details</label>
                <textarea id="os-desc" name="description" rows="4" required class="qs-input text-xs" placeholder="Describe how our team can assist...">{{ old('description') }}</textarea>
            </div>
            <div class="flex items-center justify-end gap-3 pt-2 border-t border-beige-100">
                <button type="button" data-close-dialog class="px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm font-semibold text-charcoal-800 hover:bg-cream-100 min-h-[42px]">Cancel</button>
                <button type="submit" class="qs-shine qs-btn-gold px-5 py-2.5 rounded-xl text-sm font-bold shadow-sm min-h-[42px]">Submit Support Ticket</button>
            </div>
        </form>
    </div>
</dialog>
@endsection
