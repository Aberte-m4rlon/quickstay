@extends('layouts.renter')

@section('title', 'Conversation — ' . $property->title)
@section('page-title', 'Conversation about ' . $property->title)

@section('content')
<div class="max-w-3xl space-y-4">
    <div class="qs-card overflow-hidden">
        <div class="p-4 bg-charcoal-900 text-ivory-100 flex items-center justify-between">
            <h1 class="font-bold text-base truncate">{{ $property->title }}</h1>
            <a href="{{ route('renter.properties.show', $property->id) }}" class="text-xs font-semibold text-gold-400 hover:underline">View Listing</a>
        </div>

        <div id="chat-box" class="bg-ivory-100 p-4 sm:p-6 h-[400px] overflow-y-auto flex flex-col gap-3">
            @foreach($property->messages ?? [] as $msg)
                @if($msg->user_id == auth()->id())
                    <div class="self-end bg-charcoal-900 text-ivory-100 px-4 py-2.5 rounded-2xl rounded-br-sm max-w-xs break-words text-sm">
                        {{ $msg->content }}
                    </div>
                @elseif(is_null($msg->user_id))
                    <div class="self-start bg-white border border-beige-200 text-charcoal-900 px-4 py-2.5 rounded-2xl rounded-bl-sm max-w-xs break-words text-sm">
                        {{ $msg->content }}
                    </div>
                @endif
            @endforeach
        </div>

        <form id="chat-form" class="p-3 sm:p-4 bg-white border-t border-beige-200 flex items-center gap-2.5">
            @csrf
            <label for="message-input" class="visually-hidden">Type your message</label>
            <input type="text" name="content" id="message-input" placeholder="Type your message..."
                   class="min-w-0 flex-1 min-h-[44px] px-4 py-2.5 rounded-xl border border-beige-200 bg-ivory-100 text-sm text-charcoal-900 focus:border-gold-500 focus:ring-gold-500">
            <button type="submit" class="qs-shine qs-btn-gold shrink-0 whitespace-nowrap min-h-[44px] px-5 py-2.5 rounded-full text-sm inline-flex items-center gap-1.5">
                <span>Send</span>
                <x-icon name="send" class="w-4 h-4" />
            </button>
        </form>
    </div>
</div>

<script>
    const chatBox = document.getElementById('chat-box');
    const chatForm = document.getElementById('chat-form');
    const messageInput = document.getElementById('message-input');
    if (chatBox) chatBox.scrollTop = chatBox.scrollHeight;

    chatForm?.addEventListener('submit', async function(e) {
        e.preventDefault();
        const msg = messageInput.value.trim();
        if (!msg) return;
        messageInput.disabled = true;

        const userDiv = document.createElement('div');
        userDiv.className = 'self-end bg-charcoal-900 text-ivory-100 px-4 py-2.5 rounded-2xl rounded-br-sm max-w-xs break-words text-sm';
        userDiv.innerText = msg;
        chatBox.appendChild(userDiv);
        chatBox.scrollTop = chatBox.scrollHeight;
        messageInput.value = '';

        const token = document.querySelector('input[name="_token"]').value;
        const response = await fetch("{{ route('renter.messages.send') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': token
            },
            body: JSON.stringify({ property_id: {{ $property->id }}, content: msg })
        });
        const data = await response.json();

        if (!response.ok) {
            userDiv.remove();
            messageInput.value = msg;
        } else if (data?.reply || data?.message?.content) {
            const replyDiv = document.createElement('div');
            replyDiv.className = 'self-start bg-white border border-beige-200 text-charcoal-900 px-4 py-2.5 rounded-2xl rounded-bl-sm max-w-xs break-words text-sm';
            replyDiv.innerText = data.reply || data.message?.time || 'Delivered';
            if (data.reply) chatBox.appendChild(replyDiv);
        }
        chatBox.scrollTop = chatBox.scrollHeight;
        messageInput.disabled = false;
        messageInput.focus();
    });
</script>
@endsection
