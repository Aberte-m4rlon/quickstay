@extends('layouts.renter')

@section('title', 'Messages — QuickStay Renter')
@section('page-title', 'My Conversations')

@section('content')
    <div class="max-w-4xl space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-forest-900">Messages with Property Owners</h1>
                <p class="text-sm text-slate-600 mt-1">Select a conversation below to continue chatting about a stay.</p>
            </div>
            <a href="{{ route('renter.dashboard') }}" class="px-4 py-2 rounded-xl border border-slate-200 bg-white text-sm font-semibold text-forest-800 hover:bg-forest-50">
                Browse Stays
            </a>
        </div>

        @if($threads->isEmpty())
            <div class="qs-card p-10 text-center space-y-3">
                <h2 class="text-lg font-bold text-forest-900">No active conversations yet</h2>
                <p class="text-sm text-slate-600">Open any property listing and tap "Message Owner Directly" to start a chat.</p>
                <a href="{{ route('renter.dashboard') }}" class="inline-flex items-center px-5 py-2.5 rounded-xl bg-forest-700 text-white text-sm font-semibold hover:bg-forest-800">
                    Explore Verified Stays
                </a>
            </div>
        @else
            <div class="space-y-3">
                @foreach($threads as $thread)
                    <a href="{{ route('renter.messages.chat', $thread['property']->id) }}"
                       data-reveal
                       style="--stagger: {{ $loop->index % 6 }};"
                       class="qs-card qs-card-hover qs-spotlight qs-shine p-5 flex items-center justify-between gap-4 block active:scale-[0.99] transition">
                        <div class="flex items-center gap-4 min-w-0">
                            <img src="{{ $thread['property']->display_image }}" alt="{{ $thread['property']->title }}" class="w-16 h-16 rounded-2xl object-cover shrink-0 border border-slate-200">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <h2 class="font-bold text-base text-forest-900 truncate">{{ $thread['owner']->name }}</h2>
                                    @if($thread['unread_count'] > 0)
                                        <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-amber-400 text-forest-950">{{ $thread['unread_count'] }} new</span>
                                    @endif
                                </div>
                                <div class="text-xs font-semibold text-forest-700 truncate">{{ $thread['property']->title }}</div>
                                <p class="text-sm text-slate-600 truncate mt-1">{{ $thread['last_message']->content }}</p>
                            </div>
                        </div>
                        <div class="text-right shrink-0">
                            <div class="text-xs text-slate-500">{{ $thread['last_message']->created_at?->diffForHumans() }}</div>
                            <span class="inline-block mt-1 text-xs font-semibold text-forest-700">Open Chat →</span>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
@endsection
