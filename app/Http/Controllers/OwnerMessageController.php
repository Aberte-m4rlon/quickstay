<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use App\Models\Message;
use App\Models\Property;
use App\Models\User;
use Illuminate\Http\Request;

class OwnerMessageController extends Controller
{
    public function index(Request $request)
    {
        $ownerId = auth()->id();

        $messages = Message::with(['user', 'receiver', 'property'])
            ->where(function ($q) use ($ownerId) {
                $q->where('user_id', $ownerId)
                  ->orWhere('receiver_id', $ownerId);
            })
            ->orderBy('created_at', 'asc')
            ->get();

        $otherIds = $messages->map(function ($msg) use ($ownerId) {
            return $msg->user_id === $ownerId ? $msg->receiver_id : $msg->user_id;
        })->unique()->values();

        $usersMap = User::whereIn('id', $otherIds)->get()->keyBy('id');

        $threads = $otherIds->map(function ($otherId) use ($messages, $usersMap, $ownerId) {
            $threadMessages = $messages->filter(function ($m) use ($otherId, $ownerId) {
                return ($m->user_id === $ownerId && $m->receiver_id === $otherId)
                    || ($m->user_id === $otherId && $m->receiver_id === $ownerId);
            })->values();

            $lastMsg = $threadMessages->last();
            $property = $threadMessages->pluck('property')->filter()->first();

            return [
                'partner' => $usersMap->get($otherId),
                'partner_id' => $otherId,
                'property' => $property,
                'messages' => $threadMessages,
                'last_message' => $lastMsg,
                'unread_count' => $threadMessages->where('receiver_id', $ownerId)->where('is_read', false)->count(),
            ];
        })->filter(fn ($t) => $t['partner'] !== null)
          ->sortByDesc(fn ($t) => optional($t['last_message'])->created_at)
          ->values();

        $requestedUserId = $request->query('user') ? (int) $request->query('user') : null;
        if ($requestedUserId && $requestedUserId !== $ownerId && !$threads->firstWhere('partner_id', $requestedUserId)) {
            $partner = User::find($requestedUserId);
            if ($partner) {
                $recentInquiry = Inquiry::with('property')
                    ->where('user_id', $requestedUserId)
                    ->whereHas('property', fn ($q) => $q->where('owner_id', $ownerId))
                    ->latest()
                    ->first();

                $contextProperty = $recentInquiry?->property
                    ?? Property::where('owner_id', $ownerId)->latest()->first();

                $threads->prepend([
                    'partner' => $partner,
                    'partner_id' => $partner->id,
                    'property' => $contextProperty,
                    'messages' => collect(),
                    'last_message' => null,
                    'unread_count' => 0,
                ]);
            }
        }

        $activePartnerId = (int) ($requestedUserId ?: ($threads->first()['partner_id'] ?? 0));
        $activeThread = $threads->firstWhere('partner_id', $activePartnerId) ?? $threads->first();

        if ($activeThread) {
            Message::where('user_id', $activeThread['partner_id'])
                ->where('receiver_id', $ownerId)
                ->where('is_read', false)
                ->update(['is_read' => true]);
        }

        return view('owner.messages.index', compact('threads', 'activeThread', 'ownerId'));
    }

    public function send(Request $request)
    {
        $validated = $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'property_id' => 'nullable|exists:properties,id',
            'content' => 'required|string|max:1500',
        ]);

        Message::create([
            'user_id' => auth()->id(),
            'receiver_id' => $validated['receiver_id'],
            'property_id' => $validated['property_id'] ?? null,
            'content' => $validated['content'],
            'is_read' => false,
        ]);

        return redirect()->route('owner.messages.index', ['user' => $validated['receiver_id']])
            ->with('success', 'Message sent.');
    }

    public function sendMessage(Request $request)
    {
        return $this->send($request);
    }

    public function markRead($id)
    {
        $msg = Message::where('receiver_id', auth()->id())->findOrFail($id);
        $msg->is_read = true;
        $msg->save();

        return redirect()->back();
    }
}
