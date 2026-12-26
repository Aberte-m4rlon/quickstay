@extends('layouts.renter')

@section('title', 'Messages — QuickStay Boarder')
@section('page-title', 'My Conversations')

@section('content')
    <div class="max-w-4xl space-y-5 sm:space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="hidden lg:block">
                <h1 class="font-display text-2xl font-extrabold text-charcoal-900">Messages with Property Owners</h1>
                <p class="text-sm text-taupe-500 mt-1">Select a conversation below to continue chatting about a stay.</p>
            </div>
            <p class="lg:hidden text-xs text-taupe-500 flex-1">Tap a conversation below to chat about a stay.</p>
            <a href="{{ route('renter.dashboard') }}" class="qs-btn-cream px-3.5 sm:px-4 py-2 rounded-full text-xs sm:text-sm inline-flex items-center gap-1.5 shrink-0">
                <x-icon name="search" class="w-3.5 h-3.5 text-gold-600" />
                <span>Browse Stays</span>
            </a>
        </div>

        @if($threads->isEmpty())
            <div class="qs-card p-10 text-center space-y-3">
                <div class="w-12 h-12 rounded-2xl bg-cream-100 border border-beige-200 text-gold-600 flex items-center justify-center mx-auto">
                    <x-icon name="message-circle" class="w-6 h-6" />
                </div>
                <h2 class="text-lg font-bold text-charcoal-900">No active conversations yet</h2>
                <p class="text-sm text-taupe-500 max-w-md mx-auto">Open any verified stay and tap "Message Owner Directly" to start chatting with the host.</p>
                <a href="{{ route('renter.dashboard') }}" class="qs-btn-gold inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-sm">
                    Explore Verified Stays
                </a>
            </div>
        @else
            <div class="space-y-3">
                @foreach($threads as $thread)
                    <a href="{{ route('renter.messages.chat', $thread['property']->id) }}"
                       data-reveal
                       class="qs-card qs-card-hover qs-spotlight qs-shine p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4 block active:scale-[0.99] transition">
                        <div class="flex items-start sm:items-center gap-3.5 sm:gap-4 min-w-0 flex-1">
                            <img src="{{ $thread['property']->display_image }}" alt="{{ $thread['property']->title }}" class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl object-cover shrink-0 border border-beige-200">
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center justify-between sm:justify-start gap-2">
                                    <h2 class="font-bold text-sm sm:text-base text-charcoal-900 truncate">{{ $thread['owner']->name }}</h2>
                                    @if($thread['unread_count'] > 0)
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-gold-400 text-charcoal-900 whitespace-nowrap shrink-0">{{ $thread['unread_count'] }} new</span>
                                    @endif
                                </div>
                                <div class="text-xs font-semibold text-gold-700 truncate mt-0.5">{{ $thread['property']->title }}</div>
                                <p class="text-xs sm:text-sm text-taupe-500 truncate mt-1">{{ $thread['last_message']->content }}</p>
                            </div>
                        </div>
                        <div class="flex sm:block items-center justify-between gap-2 pt-2.5 sm:pt-0 border-t sm:border-t-0 border-beige-100 text-right shrink-0">
                            <div class="text-[11px] sm:text-xs text-taupe-500">{{ $thread['last_message']->created_at?->diffForHumans() }}</div>
                            <span class="inline-flex items-center gap-1 sm:mt-1 text-xs font-bold text-gold-700 whitespace-nowrap">
                                <span>Open Chat</span>
                                <x-icon name="arrow-right" class="w-3.5 h-3.5" />
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
@endsection
