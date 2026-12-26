@extends('layouts.owner')

@section('title', 'Maintenance Management — QuickStay')
@section('page-title', 'Maintenance Requests & Repairs')

@section('content')
<div class="space-y-5">
    <div class="qs-pill-scroll gap-2 sm:flex-wrap pb-1 sm:pb-0">
        @foreach(['all' => 'All Requests', 'pending' => 'Pending', 'open' => 'Open', 'approved' => 'Approved', 'in_progress' => 'In Progress', 'completed' => 'Completed', 'resolved' => 'Resolved', 'rejected' => 'Rejected'] as $key => $label)
            <a href="{{ route('owner.maintenance.index', ['status' => $key]) }}"
               class="px-3.5 py-1.5 rounded-full text-xs font-bold border whitespace-nowrap shrink-0 transition {{ ($statusFilter ?? 'all') === $key ? 'bg-charcoal-900 text-ivory-100 border-charcoal-900' : 'bg-white text-charcoal-800 border-beige-200 hover:bg-cream-100' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="space-y-4">
        @forelse($requests as $req)
            <article class="qs-card p-5 space-y-3">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="font-bold text-base text-charcoal-900">{{ $req->title }}</span>
                            <x-status-badge :type="$req->status" />
                            <span class="px-2 py-0.5 rounded-full bg-cream-100 border border-beige-200 text-[11px] font-bold uppercase">{{ ucfirst($req->category ?? 'general') }} &bull; {{ $req->priority }}</span>
                        </div>
                        <div class="text-xs text-taupe-500 mt-0.5">
                            {{ $req->property?->title }} ({{ $req->room?->room_number }} {{ $req->bedspace ? '• ' . $req->bedspace->bed_code : '' }})
                            &bull; Reported by {{ $req->tenant?->name ?? 'Caretaker' }} on {{ $req->created_at?->format('M j, Y') }}
                        </div>
                    </div>
                    <div class="text-right shrink-0">
                        <span class="font-mono text-sm font-bold text-charcoal-900">Cost: ₱{{ number_format((float) $req->cost, 2) }}</span>
                        @if($req->expense_id)
                            <div class="text-[10px] font-bold text-success-700">Linked in Expenses</div>
                        @endif
                    </div>
                </div>

                <p class="text-sm text-taupe-600">{{ $req->description }}</p>

                @if($req->resolution_notes)
                    <div class="p-3 rounded-xl bg-ivory-100 border border-beige-200 text-xs text-charcoal-800">
                        <strong>Progress / Technician Note:</strong> {{ $req->resolution_notes }}
                    </div>
                @endif

                <div class="pt-3 border-t border-beige-100 flex flex-wrap items-center justify-between gap-2.5">
                    <div>
                        @if($req->photo_url)
                            <button type="button" data-open-dialog="imagePreviewModal" data-dialog-image="{{ $req->photo_url }}" data-dialog-title="{{ $req->title }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-gold-700 hover:underline">
                                <x-icon name="camera" class="w-3.5 h-3.5" /><span>Inspect Attached Photo</span>
                            </button>
                        @endif
                    </div>
                    <button type="button"
                        data-open-dialog="ownerMaintenanceModal"
                        data-form-action="{{ route('owner.maintenance.update', $req->id) }}"
                        data-dialog-badge="{{ ucfirst($req->category ?? 'general') }} • {{ ucfirst($req->priority) }}"
                        data-dialog-title="Update: {{ $req->title }}"
                        data-dialog-subtitle="{{ $req->property?->title }} ({{ $req->room?->room_number }})"
                        data-dialog-values="{{ json_encode(["status" => $req->status, "cost" => number_format((float) $req->cost, 2, ".", ""), "resolution_notes" => $req->resolution_notes ?? "", "record_as_expense" => "0"]) }}"
                        class="qs-btn-dark px-4 py-2 rounded-full text-xs font-bold inline-flex items-center gap-1.5">
                        <x-icon name="wrench" class="w-3.5 h-3.5 text-gold-400" />
                        <span>Update Ticket / Repair Cost</span>
                    </button>
                </div>
            </article>
        @empty
            <div class="qs-card p-10 text-center text-sm text-taupe-500">No maintenance tickets matching this filter.</div>
        @endforelse
    </div>
</div>

<dialog id="ownerMaintenanceModal" class="qs-dialog" closedby="any" aria-labelledby="ownerMaintModalTitle">
    <div class="p-6 sm:p-7 space-y-5">
        <div class="flex items-start justify-between gap-3">
            <div class="flex items-start gap-3 min-w-0">
                <div class="w-10 h-10 rounded-xl bg-gold-50 border border-gold-200 text-gold-600 flex items-center justify-center shrink-0">
                    <x-icon name="wrench" class="w-5 h-5" />
                </div>
                <div class="min-w-0">
                    <span data-dialog-badge-target class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-cream-100 text-gold-700 border border-beige-200">Maintenance</span>
                    <h2 id="ownerMaintModalTitle" data-dialog-title-target class="font-display text-lg font-extrabold text-charcoal-900 mt-1 truncate">Update Ticket</h2>
                    <p data-dialog-subtitle-target class="text-xs text-taupe-500 mt-0.5 truncate"></p>
                </div>
            </div>
            <button type="button" data-close-dialog aria-label="Close modal" class="w-9 h-9 rounded-full bg-cream-100 hover:bg-cream-200 text-charcoal-800 border border-beige-200 flex items-center justify-center shrink-0">
                <x-icon name="x" class="w-4 h-4" />
            </button>
        </div>

        <form method="POST" action="" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="om-status" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Ticket Status</label>
                    <select id="om-status" name="status" class="qs-input text-xs">
                        <option value="pending">Pending</option>
                        <option value="open">Open</option>
                        <option value="approved">Approved</option>
                        <option value="in_progress">In Progress</option>
                        <option value="completed">Completed</option>
                        <option value="resolved">Resolved</option>
                        <option value="rejected">Rejected</option>
                        <option value="closed">Closed</option>
                    </select>
                </div>
                <div>
                    <label for="om-cost" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Repair Cost (₱)</label>
                    <input id="om-cost" type="number" name="cost" step="0.01" min="0" value="0" class="qs-input text-xs font-mono">
                </div>
            </div>
            <div>
                <label for="om-notes" class="block text-xs font-bold uppercase text-taupe-500 mb-1">Progress / Technician Note</label>
                <textarea id="om-notes" name="resolution_notes" rows="3" placeholder="Technician assigned, repair details, or completion update..." class="qs-input text-xs"></textarea>
            </div>
            <label class="inline-flex items-center gap-2 text-xs text-charcoal-800 cursor-pointer">
                <input type="checkbox" name="record_as_expense" value="1" class="rounded text-gold-600 focus:ring-gold-500">
                <span>Automatically record repair cost into Operating Expenses ledger</span>
            </label>
            <div class="flex items-center justify-end gap-3 pt-2 border-t border-beige-100">
                <button type="button" data-close-dialog class="px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm font-semibold text-charcoal-800 hover:bg-cream-100 min-h-[42px]">Cancel</button>
                <button type="submit" class="qs-shine qs-btn-gold px-5 py-2.5 rounded-xl text-sm font-bold shadow-sm min-h-[42px]">Save Update</button>
            </div>
        </form>
    </div>
</dialog>

<x-image-preview-modal />
@endsection
