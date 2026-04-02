<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MessageThreadResource;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function conversations(Request $request): \Illuminate\Http\Resources\Json\AnonymousResourceCollection
    {
        $userId = $request->user()->id;

        $peerIds = Message::query()
            ->where('sender_id', $userId)
            ->pluck('recipient_id')
            ->merge(
                Message::query()->where('recipient_id', $userId)->pluck('sender_id')
            )
            ->unique()
            ->values();

        $threads = $peerIds->map(function ($peerId) use ($userId): array {
            $peer = User::find($peerId);
            if (! $peer) {
                return null;
            }

            $last = Message::query()
                ->where(function ($q) use ($userId, $peerId): void {
                    $q->where('sender_id', $userId)->where('recipient_id', $peerId);
                })
                ->orWhere(function ($q) use ($userId, $peerId): void {
                    $q->where('sender_id', $peerId)->where('recipient_id', $userId);
                })
                ->latest()
                ->first();

            $unread = Message::query()
                ->where('sender_id', $peerId)
                ->where('recipient_id', $userId)
                ->whereNull('read_at')
                ->count();

            return [
                'peer' => $peer,
                'last_message' => $last,
                'unread_count' => $unread,
            ];
        })->filter()->sortByDesc(fn (array $t) => $t['last_message']?->created_at)->values();

        return MessageThreadResource::collection($threads);
    }

    public function thread(Request $request, User $peer): \Illuminate\Http\JsonResponse
    {
        $userId = $request->user()->id;

        $messages = Message::query()
            ->where(function ($q) use ($userId, $peer): void {
                $q->where('sender_id', $userId)->where('recipient_id', $peer->id);
            })
            ->orWhere(function ($q) use ($userId, $peer): void {
                $q->where('sender_id', $peer->id)->where('recipient_id', $userId);
            })
            ->orderBy('created_at')
            ->paginate(50);

        Message::query()
            ->where('sender_id', $peer->id)
            ->where('recipient_id', $userId)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json([
            'peer' => [
                'id' => $peer->id,
                'name' => $peer->name,
                'avatar_url' => $peer->avatar_url,
            ],
            'messages' => $messages->items(),
            'meta' => [
                'current_page' => $messages->currentPage(),
                'last_page' => $messages->lastPage(),
            ],
        ]);
    }

    public function send(Request $request): \Illuminate\Http\JsonResponse
    {
        $data = $request->validate([
            'recipient_id' => ['required', 'exists:users,id'],
            'body' => ['required', 'string', 'max:5000'],
        ]);

        if ((int) $data['recipient_id'] === $request->user()->id) {
            abort(422, 'Invalid recipient');
        }

        $message = Message::create([
            'sender_id' => $request->user()->id,
            'recipient_id' => $data['recipient_id'],
            'body' => $data['body'],
        ]);

        $request->user()->update(['last_seen_at' => now()]);

        return response()->json(['message' => $message], 201);
    }
}
