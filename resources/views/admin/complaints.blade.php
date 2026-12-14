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

                <form method="POST" action="{{ route('admin.tickets.update', $t->id) }}" class="pt-3 border-t border-beige-100 grid grid-cols-1 sm:grid-cols-4 gap-2.5">
                    @csrf
                    <select name="status" class="qs-input text-xs">
                        <option value="open" @selected($t->status === 'open')>Open</option>
                        <option value="investigating" @selected($t->status === 'investigating')>Investigating</option>
                        <option value="resolved" @selected($t->status === 'resolved')>Resolved</option>
                        <option value="closed" @selected($t->status === 'closed')>Closed</option>
                    </select>
                    <select name="assigned_to" class="qs-input text-xs">
                        <option value="">Assign Staff...</option>
                        @foreach($admins as $adm)
                            <option value="{{ $adm->id }}" @selected($t->assigned_to === $adm->id)>{{ $adm->name }}</option>
                        @endforeach
                    </select>
                    <input type="text" name="resolution_notes" value="{{ $t->resolution_notes }}" placeholder="Investigation / resolution note..." class="qs-input text-xs">
                    <button type="submit" class="qs-btn-dark py-2 rounded-xl text-xs font-bold">Save Update</button>
                </form>
            </article>
        @empty
            <div class="qs-card p-10 text-center text-sm text-taupe-500">No complaints or tickets in this filter.</div>
        @endforelse
    </div>
</div>
@endsection
