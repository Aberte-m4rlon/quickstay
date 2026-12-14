@extends('layouts.owner')

@section('title', 'Maintenance Management — QuickStay')
@section('page-title', 'Maintenance Requests')

@section('content')
<div class="space-y-4">
    @forelse($requests as $req)
        <article class="qs-card p-5 space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="font-bold text-base text-charcoal-900">{{ $req->title }}</span>
                        <x-status-badge :type="$req->status" />
                        <span class="px-2 py-0.5 rounded-full bg-cream-100 border border-beige-200 text-[11px] font-bold uppercase">{{ $req->priority }}</span>
                    </div>
                    <div class="text-xs text-taupe-500 mt-0.5">
                        {{ $req->property?->title }} ({{ $req->room?->room_number }} {{ $req->bedspace ? '• ' . $req->bedspace->bed_code : '' }})
                        &bull; Reported by {{ $req->tenant?->name ?? 'Caretaker' }}
                    </div>
                </div>
                <span class="font-mono text-sm font-bold text-charcoal-900">Cost: ₱{{ number_format((float) $req->cost, 2) }}</span>
            </div>

            <p class="text-sm text-taupe-600">{{ $req->description }}</p>

            <form method="POST" action="{{ route('owner.maintenance.update', $req->id) }}" class="pt-3 border-t border-beige-100 grid grid-cols-1 sm:grid-cols-4 gap-2.5">
                @csrf
                <select name="status" class="qs-input text-xs">
                    <option value="open" @selected($req->status === 'open')>Open</option>
                    <option value="in_progress" @selected($req->status === 'in_progress')>In Progress</option>
                    <option value="resolved" @selected($req->status === 'resolved')>Resolved</option>
                    <option value="closed" @selected($req->status === 'closed')>Closed</option>
                </select>
                <input type="number" name="cost" step="0.01" min="0" value="{{ $req->cost }}" placeholder="Cost ₱" class="qs-input text-xs">
                <input type="text" name="resolution_notes" value="{{ $req->resolution_notes }}" placeholder="Resolution notes..." class="qs-input text-xs">
                <button type="submit" class="qs-btn-dark py-2 rounded-xl text-xs font-bold">Update Status</button>
            </form>
        </article>
    @empty
        <div class="qs-card p-10 text-center text-sm text-taupe-500">No maintenance tickets reported yet.</div>
    @endforelse
</div>
@endsection
