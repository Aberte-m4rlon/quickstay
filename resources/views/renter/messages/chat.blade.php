@extends('layouts.renter')

@section('title', 'Chat with ' . $owner->name . ' — QuickStay')
@section('page-title', 'Chat with ' . $owner->name)

@section('content')
    <div class="max-w-4xl space-y-4">
        <div class="flex items-center justify-between gap-3">
            <a href="{{ route('renter.messages.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-charcoal-800 hover:text-gold-700">
                <x-icon name="arrow-left" class="w-4 h-4 text-gold-600" />
                <span>All Conversations</span>
            </a>
            <a href="{{ route('renter.properties.show', $property->id) }}" class="text-sm font-semibold text-gold-700 hover:underline">
                View Listing
            </a>
        </div>

        @php
            $lastRenterMsgId = $messages->last()?->id ?? 0;
        @endphp

        <div class="qs-card overflow-hidden"
             data-live-chat
             data-feed-url="{{ route('renter.messages.feed', $property->id) }}"
             data-last-message-id="{{ $lastRenterMsgId }}"
             data-partner-name="{{ $owner->name }}">
            {{-- Property Context Header --}}
            <div class="p-4 sm:p-5 bg-charcoal-900 text-ivory-100 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3.5 min-w-0">
                    <img src="{{ $property->display_image }}" alt="{{ $property->title }}" class="w-12 h-12 rounded-xl object-cover border border-gold-400/30 shrink-0">
                    <div class="min-w-0">
                        <h1 class="font-bold text-base text-white truncate">{{ $owner->name }}</h1>
                        <p class="text-xs text-ivory-200/80 truncate">{{ $property->title }} &bull; ₱{{ number_format($property->price, 0) }}/mo</p>
                    </div>
                </div>
                <x-status-badge :type="$property->status" />
            </div>

            {{-- Message Stream --}}
            <div id="renterChatStream" data-chat-stream class="p-4 sm:p-6 space-y-4 max-h-[50vh] overflow-y-auto bg-ivory-100">
                @forelse($messages as $msg)
                    @if($msg->user_id === auth()->id())
                        <div class="flex justify-end" data-message-id="{{ $msg->id }}">
                            <div class="max-w-[78%] space-y-1 text-right">
                                <div class="inline-block px-4 py-2.5 rounded-2xl rounded-br-sm bg-charcoal-900 text-ivory-100 text-sm shadow-sm text-left">
                                    {{ $msg->content }}
                                </div>
                                <div class="text-[11px] text-taupe-500">{{ $msg->created_at?->format('M j, g:i A') }}</div>
                            </div>
                        </div>
                    @else
                        <div class="flex justify-start" data-message-id="{{ $msg->id }}">
                            <div class="max-w-[78%] space-y-1">
                                <div class="inline-block px-4 py-2.5 rounded-2xl rounded-bl-sm bg-white border border-beige-200 text-charcoal-900 text-sm shadow-sm">
                                    {{ $msg->content }}
                                </div>
                                <div class="text-[11px] text-taupe-500">{{ $owner->name }} &bull; {{ $msg->created_at?->format('M j, g:i A') }}</div>
                            </div>
                        </div>
                    @endif
                @empty
                    <div data-chat-empty class="text-center py-10 text-sm text-taupe-500">
                        Say hello to {{ $owner->name }}! Ask about room availability, lease terms, or viewing schedules.
                    </div>
                @endforelse
            </div>

            {{-- Quick Reply Prompt Chips --}}
            <div class="px-4 py-2.5 bg-white border-t border-beige-100 flex flex-wrap items-center gap-2">
                <button type="button" data-quick-reply="Hi {{ $owner->name }}! Is a room or slot still open this month?" data-quick-target="renter-chat-input"
                    class="shrink-0 whitespace-nowrap px-3 py-1.5 rounded-full bg-ivory-100 hover:bg-cream-100 border border-beige-200 text-xs font-medium text-charcoal-800 transition active:scale-95">
                    Slot available?
                </button>
                <button type="button" data-quick-reply="When can I schedule an ocular viewing?" data-quick-target="renter-chat-input"
                    class="shrink-0 whitespace-nowrap px-3 py-1.5 rounded-full bg-ivory-100 hover:bg-cream-100 border border-beige-200 text-xs font-medium text-charcoal-800 transition active:scale-95">
                    Schedule viewing
                </button>
                <button type="button" data-quick-reply="Are water, electricity, and Wi-Fi included in the rate?" data-quick-target="renter-chat-input"
                    class="shrink-0 whitespace-nowrap px-3 py-1.5 rounded-full bg-ivory-100 hover:bg-cream-100 border border-beige-200 text-xs font-medium text-charcoal-800 transition active:scale-95">
                    Utilities included?
                </button>
            </div>

            {{-- Compose Box --}}
            <form method="POST" action="{{ route('renter.messages.send') }}" data-chat-form class="p-3 sm:p-4 bg-white border-t border-beige-200 flex items-center gap-2.5 sm:gap-3">
                @csrf
                <input type="hidden" name="property_id" value="{{ $property->id }}">
                <input type="hidden" name="receiver_id" value="{{ $owner->id }}">
                <label for="renter-chat-input" class="visually-hidden">Message content</label>
                <input
                    id="renter-chat-input"
                    type="text"
                    name="content"
                    required
                    placeholder="Write a message to {{ $owner->name }}..."
                    class="min-w-0 flex-1 min-h-[46px] px-3.5 sm:px-4 py-2.5 rounded-xl border border-beige-200 bg-ivory-100 text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500"
                >
                <button type="submit" class="qs-shine qs-btn-gold shrink-0 whitespace-nowrap min-h-[46px] px-4 sm:px-6 py-2.5 rounded-full text-sm shadow-sm inline-flex items-center gap-1.5">
                    <span>Send</span>
                    <x-icon name="send" class="w-4 h-4" />
                </button>
            </form>
        </div>
    </div>

    <script>
        const stream = document.getElementById('renterChatStream');
        if (stream) stream.scrollTop = stream.scrollHeight;
    </script>
@endsection
