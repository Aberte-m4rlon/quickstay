@extends('layouts.owner')

@section('title', 'Maintenance Management — QuickStay')
@section('page-title', 'Maintenance Requests & Repairs')

@section('content')
<div class="space-y-5">
    <div class="flex flex-wrap items-center gap-2">
        @foreach(['all' => 'All Requests', 'pending' => 'Pending', 'open' => 'Open', 'approved' => 'Approved', 'in_progress' => 'In Progress', 'completed' => 'Completed', 'resolved' => 'Resolved', 'rejected' => 'Rejected'] as $key => $label)
            <a href="{{ route('owner.maintenance.index', ['status' => $key]) }}"
               class="px-3.5 py-1.5 rounded-full text-xs font-bold border transition {{ ($statusFilter ?? 'all') === $key ? 'bg-charcoal-900 text-ivory-100 border-charcoal-900' : 'bg-white text-charcoal-800 border-beige-200 hover:bg-cream-100' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="space-y-4">
        @forelse($requests as $req)
            <article class="qs-card p-5 space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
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
                    <div class="text-right">
                        <span class="font-mono text-sm font-bold text-charcoal-900">Cost: ₱{{ number_format((float) $req->cost, 2) }}</span>
                        @if($req->expense_id)
                            <div class="text-[10px] font-bold text-success-700">Linked in Expenses</div>
                        @endif
                    </div>
                </div>

                <p class="text-sm text-taupe-600">{{ $req->description }}</p>

                @if($req->photo_url)
                    <div>
                        <a href="{{ $req->photo_url }}" target="_blank" class="inline-flex items-center gap-1.5 text-xs font-bold text-gold-700 hover:underline">
                            <x-icon name="camera" class="w-3.5 h-3.5" /><span>Inspect Attached Photo</span>
                        </a>
                    </div>
                @endif

                <form method="POST" action="{{ route('owner.maintenance.update', $req->id) }}" class="pt-3 border-t border-beige-100 space-y-2.5">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-2.5">
                        <select name="status" class="qs-input text-xs">
                            <option value="pending" @selected($req->status === 'pending')>Pending</option>
                            <option value="open" @selected($req->status === 'open')>Open</option>
                            <option value="approved" @selected($req->status === 'approved')>Approved</option>
                            <option value="in_progress" @selected($req->status === 'in_progress')>In Progress</option>
                            <option value="completed" @selected($req->status === 'completed')>Completed</option>
                            <option value="resolved" @selected($req->status === 'resolved')>Resolved</option>
                            <option value="rejected" @selected($req->status === 'rejected')>Rejected</option>
                            <option value="closed" @selected($req->status === 'closed')>Closed</option>
                        </select>
                        <input type="number" name="cost" step="0.01" min="0" value="{{ $req->cost }}" placeholder="Repair Cost ₱" class="qs-input text-xs font-mono">
                        <input type="text" name="resolution_notes" value="{{ $req->resolution_notes }}" placeholder="Progress update / technician note..." class="qs-input text-xs">
                        <button type="submit" class="qs-btn-dark py-2 rounded-xl text-xs font-bold">Update Ticket</button>
                    </div>
                    @if(!$req->expense_id)
                        <label class="inline-flex items-center gap-2 text-xs text-taupe-600">
                            <input type="checkbox" name="record_as_expense" value="1" class="rounded text-gold-600">
                            <span>Automatically record repair cost into Operating Expenses ledger</span>
                        </label>
                    @endif
                </form>
            </article>
        @empty
            <div class="qs-card p-10 text-center text-sm text-taupe-500">No maintenance tickets matching this filter.</div>
        @endforelse
    </div>
</div>
@endsection
