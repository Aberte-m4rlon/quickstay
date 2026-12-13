@extends('layouts.renter')

@section('title', 'Chat with ' . $owner->name . ' — QuickStay')
@section('page-title', 'Chat with ' . $owner->name)

@section('content')
    <div class="max-w-4xl space-y-4">
        <div class="flex items-center justify-between gap-3">
            <a href="{{ route('renter.messages.index') }}" class="text-sm font-semibold text-forest-700 hover:text-forest-900">
                ← All Conversations
            </a>
            <a href="{{ route('renter.properties.show', $property->id) }}" class="text-sm font-semibold text-forest-700 hover:underline">
                View Listing
            </a>
        </div>

        <div class="qs-card overflow-hidden">
            {{-- Property Context Header --}}
            <div class="p-4 sm:p-5 bg-forest-950 text-white flex items-center justify-between gap-4 qs-spotlight">
                <div class="flex items-center gap-3.5 min-w-0">
                    <img src="{{ $property->display_image }}" alt="{{ $property->title }}" class="w-12 h-12 rounded-xl object-cover border border-white/20 shrink-0">
                    <div class="min-w-0">
                        <h1 class="font-bold text-base truncate">{{ $owner->name }}</h1>
                        <p class="text-xs text-forest-200 truncate">{{ $property->title }} • ₱{{ number_format($property->price, 0) }}/mo</p>
                    </div>
                </div>
                <x-status-badge :type="$property->status" />
            </div>

            {{-- Message Stream --}}
            <div id="renterChatStream" class="p-4 sm:p-6 space-y-4 max-h-[50vh] overflow-y-auto bg-ivory-100">
                @forelse($messages as $msg)
                    @if($msg->user_id === auth()->id())
                        <div class="flex justify-end">
                            <div class="max-w-[78%] space-y-1 text-right">
                                <div class="inline-block px-4 py-2.5 rounded-2xl rounded-br-sm bg-forest-700 text-white text-sm shadow-sm text-left">
                                    {{ $msg->content }}
                                </div>
                                <div class="text-[11px] text-slate-500">{{ $msg->created_at?->format('M j, g:i A') }}</div>
                            </div>
                        </div>
                    @else
                        <div class="flex justify-start">
                            <div class="max-w-[78%] space-y-1">
                                <div class="inline-block px-4 py-2.5 rounded-2xl rounded-bl-sm bg-white border border-slate-200 text-forest-900 text-sm shadow-sm">
                                    {{ $msg->content }}
                                </div>
                                <div class="text-[11px] text-slate-500">{{ $owner->name }} • {{ $msg->created_at?->format('M j, g:i A') }}</div>
                            </div>
                        </div>
                    @endif
                @empty
                    <div class="text-center py-10 text-sm text-slate-500">
                        Say hello to {{ $owner->name }}! Ask about room availability, lease terms, or viewing schedules.
                    </div>
                @endforelse
            </div>

            {{-- Interactive Quick Reply Prompt Chips --}}
            <div class="px-4 py-2.5 bg-white border-t border-slate-100 flex flex-wrap items-center gap-2">
                <button type="button" data-quick-reply="Hi {{ $owner->name }}! Is a room or slot still open this month?" data-quick-target="renter-chat-input"
                    class="shrink-0 whitespace-nowrap px-3 py-1.5 rounded-full bg-ivory-100 hover:bg-forest-50 border border-slate-200 text-xs font-medium text-forest-800 transition active:scale-95">
                    Slot available?
                </button>
                <button type="button" data-quick-reply="When can I schedule an ocular viewing?" data-quick-target="renter-chat-input"
                    class="shrink-0 whitespace-nowrap px-3 py-1.5 rounded-full bg-ivory-100 hover:bg-forest-50 border border-slate-200 text-xs font-medium text-forest-800 transition active:scale-95">
                    Schedule viewing
                </button>
                <button type="button" data-quick-reply="Are water, electricity, and Wi-Fi included in the rate?" data-quick-target="renter-chat-input"
                    class="shrink-0 whitespace-nowrap px-3 py-1.5 rounded-full bg-ivory-100 hover:bg-forest-50 border border-slate-200 text-xs font-medium text-forest-800 transition active:scale-95">
                    Utilities included?
                </button>
            </div>

            {{-- Compose Box --}}
            <form method="POST" action="{{ route('renter.messages.send') }}" class="p-3 sm:p-4 bg-white border-t border-slate-200 flex items-center gap-2.5 sm:gap-3">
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
                    class="min-w-0 flex-1 min-h-[46px] px-3.5 sm:px-4 py-2.5 rounded-xl border border-slate-300 bg-ivory-100 text-sm text-forest-900 focus:border-forest-600 focus:ring-forest-600"
                >
                <button type="submit" class="qs-shine shrink-0 whitespace-nowrap min-h-[46px] px-4 sm:px-6 py-2.5 rounded-xl bg-forest-700 hover:bg-forest-800 text-white text-sm font-semibold shadow-sm transition active:scale-95">
                    Send
                </button>
            </form>
        </div>
    </div>

    <script>
        const stream = document.getElementById('renterChatStream');
        if (stream) stream.scrollTop = stream.scrollHeight;
    </script>
@endsection
