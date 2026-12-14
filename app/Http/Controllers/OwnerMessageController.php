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

    public function feed(Request $request)
    {
        $ownerId = auth()->id();
        $partnerId = (int) $request->query('user', 0);
        $afterId = (int) $request->query('after_id', 0);

        $partner = User::find($partnerId);
        abort_unless($partner && $partner->id !== $ownerId, 404);

        $query = Message::where(function ($q) use ($ownerId, $partnerId) {
            $q->where(function ($pair) use ($ownerId, $partnerId) {
                $pair->where('user_id', $ownerId)->where('receiver_id', $partnerId);
            })->orWhere(function ($pair) use ($ownerId, $partnerId) {
                $pair->where('user_id', $partnerId)->where('receiver_id', $ownerId);
            });
        });

        if ($afterId > 0) {
            $query->where('id', '>', $afterId);
        }

        $messages = $query->orderBy('created_at', 'asc')->orderBy('id', 'asc')->get();

        Message::where('user_id', $partnerId)
            ->where('receiver_id', $ownerId)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json([
            'messages' => $messages->map(fn (Message $m) => [
                'id' => $m->id,
                'user_id' => $m->user_id,
                'sender_name' => $m->user_id === $ownerId ? 'You' : $partner->name,
                'content' => $m->content,
                'time' => $m->created_at?->format('M j, g:i A') ?? 'Just now',
                'is_mine' => $m->user_id === $ownerId,
            ])->values(),
        ]);
    }

    public function send(Request $request)
    {
        $validated = $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'property_id' => 'nullable|exists:properties,id',
            'content' => 'required|string|max:1500',
        ]);

        $ownerId = auth()->id();
        abort_if((int) $validated['receiver_id'] === (int) $ownerId, 422, 'Cannot message yourself.');

        $propertyId = null;
        if (!empty($validated['property_id'])) {
            $ownedProperty = Property::where('owner_id', $ownerId)->findOrFail($validated['property_id']);
            $propertyId = $ownedProperty->id;
        }

        $message = Message::create([
            'user_id' => $ownerId,
            'receiver_id' => $validated['receiver_id'],
            'property_id' => $propertyId,
            'content' => $validated['content'],
            'is_read' => false,
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => [
                    'id' => $message->id,
                    'user_id' => $message->user_id,
                    'sender_name' => 'You',
                    'content' => $message->content,
                    'time' => $message->created_at?->format('M j, g:i A') ?? 'Just now',
                    'is_mine' => true,
                ],
            ], 201);
        }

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
