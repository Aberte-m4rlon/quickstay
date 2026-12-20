@extends('layouts.admin')

@section('title', 'Complaints & Support — QuickStay Admin')
@section('page-title', 'Complaints & Support')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center gap-2">
        @foreach(['all' => 'All', 'open' => 'Open', 'investigating' => 'Investigating', 'resolved' => 'Resolved', 'closed' => 'Closed'] as $k => $lbl)
            <a href="{{ route('admin.complaints.index', ['status' => $k]) }}"
               class="px-4 py-2 rounded-full text-xs font-semibold border transition {{ $status === $k ? 'bg-charcoal-900 text-gold-400 border-charcoal-900' : 'bg-white text-charcoal-800 border-beige-200 hover:bg-cream-100' }}">
                {{ $lbl }}
            </a>
        @endforeach
    </div>

    <div class="space-y-4">
        @forelse($tickets as $t)
            <article class="qs-card p-5 space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="font-mono text-xs font-bold text-gold-700">{{ $t->ticket_number }}</span>
                            <x-status-badge :type="$t->status" />
                            <span class="px-2 py-0.5 rounded-full bg-cream-100 border border-beige-200 text-[11px] font-bold uppercase">{{ str_replace('_', ' ', $t->category) }}</span>
                        </div>
                        <h2 class="font-bold text-base text-charcoal-900 mt-1">{{ $t->subject }}</h2>
                        <div class="text-xs text-taupe-500">
                            Submitted by {{ $t->user?->name }} ({{ $t->user?->email }})
                            @if($t->property) &bull; House: {{ $t->property->title }} @endif
                        </div>
                    </div>
                </div>

                <p class="text-sm text-taupe-600">{{ $t->description }}</p>

                @if($t->resolution_notes || $t->assignee)
                    <div class="p-3 rounded-xl bg-ivory-100 border border-beige-200 text-xs text-taupe-600 space-y-1">
                        @if($t->assignee)
                            <div><span class="font-bold text-charcoal-800">Assigned:</span> {{ $t->assignee->name }}</div>
                        @endif
                        @if($t->resolution_notes)
                            <div><span class="font-bold text-charcoal-800">Resolution Note:</span> {{ $t->resolution_notes }}</div>
                        @endif
                    </div>
                @endif

                <div class="pt-3 border-t border-beige-100 flex flex-wrap items-center justify-between gap-2.5">
                    <span class="text-xs text-taupe-500">Status: <strong class="uppercase text-charcoal-800">{{ $t->status }}</strong></span>
                    <button type="button"
                        data-open-dialog="adminTicketModal"
                        data-dialog-action="{{ route('admin.tickets.update', $t->id) }}"
                        data-dialog-badge="{{ $t->ticket_number ?? ('Ticket #' . $t->id) }}"
                        data-dialog-title="{{ $t->subject }}"
                        data-dialog-subtitle="Submitted by {{ $t->user?->name ?? 'User' }} ({{ $t->user?->email ?? '' }})"
                        data-dialog-values="{{ json_encode(["status" => $t->status, "assigned_to" => (string) ($t->assigned_to ?? ""), "resolution_notes" => $t->resolution_notes ?? ""]) }}"
                        class="qs-btn-dark px-4 py-2 rounded-full text-xs font-bold inline-flex items-center gap-1.5">
                        <x-icon name="sliders-horizontal" class="w-3.5 h-3.5 text-gold-400" />
                        <span>Manage / Resolve</span>
                    </button>
                </div>
            </article>
        @empty
            <div class="qs-card p-10 text-center text-sm text-taupe-500">No complaints or tickets in this filter.</div>
        @endforelse
    </div>
</div>

<dialog id="adminTicketModal" class="qs-dialog" closedby="any" aria-labelledby="adminTicketModalTitle">
    <div class="p-6 sm:p-7 space-y-5">
        <div class="flex items-start justify-between gap-3">
            <div class="flex items-start gap-3 min-w-0">
                <div class="w-10 h-10 rounded-xl bg-charcoal-900 text-gold-400 flex items-center justify-center shrink-0">
                    <x-icon name="life-buoy" class="w-5 h-5" />
                </div>
                <div class="min-w-0">
                    <span data-dialog-badge-target class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-cream-100 text-gold-700 border border-beige-200">Support Ticket</span>
                    <h2 id="adminTicketModalTitle" data-dialog-title-target class="font-display text-lg sm:text-xl font-extrabold text-charcoal-900 mt-1">Manage Ticket</h2>
                    <p data-dialog-subtitle-target class="text-xs text-taupe-500 mt-0.5">Update investigation status, staff assignee, and resolution notes.</p>
                </div>
            </div>
            <button type="button" data-close-dialog aria-label="Close ticket modal" class="w-9 h-9 rounded-full bg-cream-100 hover:bg-cream-200 text-charcoal-800 border border-beige-200 flex items-center justify-center shrink-0">
                <x-icon name="x" class="w-4 h-4" />
            </button>
        </div>

        <form method="POST" action="{{ old('_form_action') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="at-status" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Ticket Status</label>
                    <select id="at-status" name="status" class="qs-input">
                        <option value="open">Open</option>
                        <option value="investigating">Investigating</option>
                        <option value="resolved">Resolved</option>
                        <option value="closed">Closed</option>
                    </select>
                </div>
                <div>
                    <label for="at-assignee" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Assign Staff</label>
                    <select id="at-assignee" name="assigned_to" class="qs-input">
                        <option value="">Unassigned</option>
                        @foreach($admins as $adm)
                            <option value="{{ $adm->id }}">{{ $adm->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label for="at-notes" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Investigation / Resolution Notes</label>
                <textarea id="at-notes" name="resolution_notes" rows="3" placeholder="Document findings, action taken, or message to user..." class="qs-input text-sm"></textarea>
            </div>
            <div class="flex items-center justify-end gap-3 pt-2 border-t border-beige-100">
                <button type="button" data-close-dialog class="px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm font-semibold text-charcoal-800 hover:bg-cream-100 min-h-[42px]">Cancel</button>
                <button type="submit" class="qs-btn-dark px-5 py-2.5 rounded-xl text-sm font-bold shadow-sm min-h-[42px]">Save Update</button>
            </div>
        </form>
    </div>
</dialog>
@endsection
