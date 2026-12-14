@extends($layout)

@section('title', 'Notifications — QuickStay')
@section('page-title', 'Notifications')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-bold text-charcoal-900">Activity &amp; Alerts</h2>
            <p class="text-sm text-taupe-500">Updates on applications, reservations, monthly rent invoices, payments, and verification decisions.</p>
        </div>
        @if($notifications->where('is_read', false)->count() > 0)
            <form method="POST" action="{{ route('notifications.read_all') }}">
                @csrf
                <button type="submit" class="qs-btn-cream px-4 py-2 rounded-full text-xs font-semibold inline-flex items-center gap-1.5">
                    <x-icon name="check-circle-2" class="w-4 h-4 text-success-600" />
                    <span>Mark All Read</span>
                </button>
            </form>
        @endif
    </div>

    <div class="space-y-3">
        @forelse($notifications as $item)
            <div class="qs-card p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 {{ $item->is_read ? 'opacity-80' : 'border-gold-300 bg-gold-50/30' }}">
                <div class="space-y-1 min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider {{ $item->is_read ? 'bg-cream-100 text-taupe-600' : 'bg-gold-200 text-charcoal-900' }}">
                            {{ ucfirst($item->type) }}
                        </span>
                        <span class="font-bold text-sm text-charcoal-900">{{ $item->title }}</span>
                        @unless($item->is_read)
                            <span class="w-2 h-2 rounded-full bg-gold-600" title="Unread"></span>
                        @endunless
                    </div>
                    <p class="text-sm text-taupe-600">{{ $item->body }}</p>
                    <p class="text-xs text-taupe-400">{{ $item->created_at->diffForHumans() }}</p>
                </div>

                <form method="POST" action="{{ route('notifications.read', $item->id) }}" class="shrink-0">
                    @csrf
                    <button type="submit" class="qs-btn-dark px-4 py-2 rounded-full text-xs whitespace-nowrap">
                        {{ $item->action_url ? 'Open' : ($item->is_read ? 'Read' : 'Mark Read') }}
                    </button>
                </form>
            </div>
        @empty
            <div class="qs-card p-10 text-center space-y-2">
                <x-icon name="bell" class="w-8 h-8 text-taupe-400 mx-auto" />
                <h3 class="font-bold text-charcoal-900">No notifications yet</h3>
                <p class="text-sm text-taupe-500">Important application, invoice, and verification alerts will appear here.</p>
            </div>
        @endforelse
    </div>

    {{ $notifications->links() }}
</div>
@endsection
