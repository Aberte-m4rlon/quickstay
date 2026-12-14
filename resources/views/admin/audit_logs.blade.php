@extends('layouts.admin')

@section('title', 'Platform Audit Logs — QuickStay Super Admin')
@section('page-title', 'Audit Logs')

@section('content')
<div class="space-y-6">
    <form method="GET" action="{{ route('admin.audit_logs') }}" class="flex flex-wrap items-center gap-2">
        <input type="text" name="action" value="{{ $actionFilter }}" placeholder="Filter action (e.g. listing.approved, payment.)" class="qs-input max-w-sm">
        <button type="submit" class="qs-btn-dark px-5 py-2.5 rounded-full text-xs">Filter Logs</button>
    </form>

    <div class="qs-card p-5 sm:p-6 space-y-2.5">
        @forelse($logs as $log)
            <div class="p-3.5 rounded-xl bg-ivory-100 border border-beige-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                <div>
                    <span class="font-mono font-bold text-gold-700">{{ $log->action }}</span>
                    <span class="text-charcoal-800 ml-1">{{ $log->entity_type }} @if($log->entity_id)#{{ $log->entity_id }}@endif</span>
                    <div class="text-taupe-500 mt-0.5">
                        Actor: <strong>{{ $log->actor?->name ?? 'System' }}</strong> ({{ $log->actor_role }})
                        &bull; IP: {{ $log->ip_address ?: 'internal' }}
                    </div>
                </div>
                <span class="font-mono text-taupe-500 shrink-0">{{ $log->created_at?->format('Y-m-d H:i:s') }}</span>
            </div>
        @empty
            <p class="text-sm text-taupe-500">No matching audit entries recorded.</p>
        @endforelse
    </div>

    {{ $logs->links() }}
</div>
@endsection
