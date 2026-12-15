@extends('layouts.owner')

@section('title', 'Notifications — QuickStay')
@section('page-title', 'Owner Notifications & Alerts')

@section('topbar-actions')
    <form method="POST" action="{{ route('notifications.read_all') }}">
        @csrf
        <button type="submit" class="qs-btn-cream px-4 py-2 rounded-full text-xs font-bold">Mark All Read</button>
    </form>
@endsection

@section('content')
<div class="space-y-4">
    @forelse($notifications as $notif)
        <div class="qs-card p-5 flex items-start justify-between gap-4 {{ $notif->is_read ? '' : 'border-gold-300 bg-gold-50/30' }}">
            <div class="space-y-1">
                <div class="flex items-center gap-2">
                    <span class="font-bold text-sm text-charcoal-900">{{ $notif->title }}</span>
                    @if(!$notif->is_read)
                        <span class="w-2 h-2 rounded-full bg-gold-500"></span>
                    @endif
                </div>
                <p class="text-xs text-taupe-600">{{ $notif->body }}</p>
                <div class="text-[11px] text-taupe-400">{{ $notif->created_at?->diffForHumans() }}</div>
            </div>
            @if($notif->action_url)
                <a href="{{ $notif->action_url }}" class="qs-btn-cream px-3.5 py-1.5 rounded-full text-xs shrink-0">Open</a>
            @endif
        </div>
    @empty
        <div class="qs-card p-10 text-center text-sm text-taupe-500">No owner notifications right now.</div>
    @endforelse
    <div>{{ $notifications->links() }}</div>
</div>
@endsection
