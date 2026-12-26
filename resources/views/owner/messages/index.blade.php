@extends('layouts.owner')

@section('title', 'Owner Messages — QuickStay')
@section('page-title', 'Renter Inbox')

@section('content')
    <div class="space-y-4">
        <div class="hidden lg:flex items-center justify-between">
            <div>
                <h1 class="font-display text-2xl font-extrabold text-charcoal-900">Conversations</h1>
                <p class="text-sm text-taupe-500">Reply directly to prospective and current renters.</p>
            </div>
        </div>

        @if($threads->isEmpty())
            <div class="qs-card p-10 text-center space-y-3">
                <div class="w-12 h-12 rounded-2xl bg-cream-100 border border-beige-200 text-gold-600 flex items-center justify-center mx-auto">
                    <x-icon name="message-circle" class="w-6 h-6" />
                </div>
                <h2 class="text-lg font-bold text-charcoal-900">No messages yet</h2>
                <p class="text-sm text-taupe-500">When renters message you about a listing, their threads will appear here.</p>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                {{-- Left Thread List --}}
                <aside class="lg:col-span-4 qs-card p-3 space-y-1.5">
                    @foreach($threads as $thread)
                        @php
                            $isActive = $activeThread && $activeThread['partner_id'] === $thread['partner_id'];
                        @endphp
                        <a href="{{ route('owner.messages.index', ['user' => $thread['partner_id']]) }}"
                           class="block p-3.5 rounded-xl transition {{ $isActive ? 'bg-charcoal-900 text-ivory-100 shadow-sm' : 'hover:bg-cream-100 text-charcoal-900' }}">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-bold text-sm truncate">{{ $thread['partner']->name }}</span>
                                @if($thread['unread_count'] > 0 && !$isActive)
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-gold-400 text-charcoal-900">{{ $thread['unread_count'] }}</span>
                                @endif
                            </div>
                            @if($thread['property'])
                                <div class="text-xs {{ $isActive ? 'text-gold-400' : 'text-gold-700' }} truncate mt-0.5">
                                    {{ $thread['property']->title }}
                                </div>
                            @endif
                            <p class="text-xs {{ $isActive ? 'text-ivory-200/80' : 'text-taupe-500' }} truncate mt-1">
                                {{ $thread['last_message']->content ?? '' }}
                            </p>
                        </a>
                    @endforeach
                </aside>

                {{-- Right Active Chat Window --}}
                @php
                    $lastOwnerMsgId = $activeThread ? ($activeThread['messages']->last()?->id ?? 0) : 0;
                @endphp
                <section class="lg:col-span-8 qs-card overflow-hidden"
                    @if($activeThread)
                        data-live-chat
                        data-feed-url="{{ route('owner.messages.feed', ['user' => $activeThread['partner_id']]) }}"
                        data-last-message-id="{{ $lastOwnerMsgId }}"
                        data-partner-name="{{ $activeThread['partner']->name }}"
                    @endif>
                    @if($activeThread)
                        <div class="p-4 sm:p-5 bg-charcoal-900 text-ivory-100 flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-10 h-10 rounded-full bg-gold-500 text-charcoal-900 font-bold flex items-center justify-center shrink-0">
                                    {{ $activeThread['partner']->initials }}
                                </div>
                                <div class="min-w-0">
                                    <h2 class="font-bold text-base text-white truncate">{{ $activeThread['partner']->name }}</h2>
                                    <p class="text-xs text-ivory-200/80 truncate">
                                        {{ $activeThread['property'] ? $activeThread['property']->title : $activeThread['partner']->email }}
                                    </p>
                                </div>
                            </div>
                            @if($activeThread['property'])
                                <a href="{{ route('owner.properties.edit', $activeThread['property']->id) }}" class="text-xs font-semibold px-3 sm:px-3.5 py-1.5 rounded-full bg-charcoal-800 hover:bg-charcoal-700 border border-gold-400/30 text-gold-300 shrink-0 whitespace-nowrap">
                                    <span class="sm:hidden">Listing</span>
                                    <span class="hidden sm:inline">Edit Listing</span>
                                </a>
                            @endif
                        </div>

                        <div id="ownerChatStream" data-chat-stream class="p-4 sm:p-5 space-y-4 max-h-[48vh] overflow-y-auto bg-ivory-100">
                            @forelse($activeThread['messages'] as $msg)
                                @if($msg->user_id === $ownerId)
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
                                            <div class="text-[11px] text-taupe-500">{{ $activeThread['partner']->name }} &bull; {{ $msg->created_at?->format('M j, g:i A') }}</div>
                                        </div>
                                    </div>
                                @endif
                            @empty
                                <div data-chat-empty class="text-center py-8 text-sm text-taupe-500">
                                    Start the conversation with {{ $activeThread['partner']->name }}.
                                </div>
                            @endforelse
                        </div>

                        {{-- Owner Quick Reply Prompts --}}
                        <div class="px-4 py-2.5 bg-white border-t border-beige-100 flex flex-wrap items-center gap-2">
                            <button type="button" data-quick-reply="Yes, slots are still available! When would you like to view the place?" data-quick-target="owner-reply-input"
                                class="shrink-0 whitespace-nowrap px-3 py-1.5 rounded-full bg-ivory-100 hover:bg-cream-100 border border-beige-200 text-xs font-medium text-charcoal-800 transition active:scale-95">
                                Yes, available
                            </button>
                            <button type="button" data-quick-reply="Ocular visits are open Mon-Sat, 9 AM-5 PM. Let me know your preferred slot." data-quick-target="owner-reply-input"
                                class="shrink-0 whitespace-nowrap px-3 py-1.5 rounded-full bg-ivory-100 hover:bg-cream-100 border border-beige-200 text-xs font-medium text-charcoal-800 transition active:scale-95">
                                Viewing schedule
                            </button>
                            <button type="button" data-quick-reply="Wi-Fi is included in monthly rent; water and electricity are sub-metered." data-quick-target="owner-reply-input"
                                class="shrink-0 whitespace-nowrap px-3 py-1.5 rounded-full bg-ivory-100 hover:bg-cream-100 border border-beige-200 text-xs font-medium text-charcoal-800 transition active:scale-95">
                                Utility terms
                            </button>
                        </div>

                        <form method="POST" action="{{ route('owner.messages.send') }}" data-chat-form class="p-3 sm:p-4 bg-white border-t border-beige-200 flex items-center gap-2.5 sm:gap-3">
                            @csrf
                            <input type="hidden" name="receiver_id" value="{{ $activeThread['partner_id'] }}">
                            @if($activeThread['property'])
                                <input type="hidden" name="property_id" value="{{ $activeThread['property']->id }}">
                            @endif
                            <label for="owner-reply-input" class="visually-hidden">Reply message</label>
                            <input
                                id="owner-reply-input"
                                type="text"
                                name="content"
                                required
                                placeholder="Reply to {{ Str::limit($activeThread['partner']->name, 16) }}..."
                                class="min-w-0 flex-1 min-h-[46px] px-3.5 sm:px-4 py-2.5 rounded-xl border border-beige-200 bg-ivory-100 text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500"
                            >
                            <button type="submit" class="qs-shine qs-btn-gold shrink-0 whitespace-nowrap min-h-[46px] px-4 sm:px-6 py-2.5 rounded-full text-sm shadow-sm inline-flex items-center gap-1.5">
                                <span>Send</span>
                                <x-icon name="send" class="w-4 h-4" />
                            </button>
                        </form>
                    @endif
                </section>
            </div>
        @endif
    </div>

    <script>
        const ownerStream = document.getElementById('ownerChatStream');
        if (ownerStream) ownerStream.scrollTop = ownerStream.scrollHeight;
    </script>
@endsection
