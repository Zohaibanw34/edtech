<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DatabaseNotificationResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $items = $request->user()
            ->notifications()
            ->paginate(20);

        return DatabaseNotificationResource::collection($items);
    }

    public function unreadCount(Request $request): JsonResponse
    {
        return response()->json([
            'count' => $request->user()->unreadNotifications()->count(),
        ]);
    }

    public function markManyRead(Request $request): JsonResponse
    {
        $data = $request->validate([
            'ids' => ['sometimes', 'array'],
            'ids.*' => ['string', 'uuid'],
            'notification_ids' => ['sometimes', 'array'],
            'notification_ids.*' => ['string', 'uuid'],
            'all' => ['sometimes', 'boolean'],
        ]);

        $query = $request->user()->notifications()->whereNull('read_at');
        $ids = $data['ids'] ?? $data['notification_ids'] ?? [];

        if (! ($data['all'] ?? false) && ! empty($ids)) {
            $query->whereIn('id', $ids);
        }

        $query->update(['read_at' => now()]);

        return response()->json(['data' => ['message' => 'OK'], 'message' => 'OK']);
    }

    public function markRead(Request $request, string $id): JsonResponse
    {
        $note = $request->user()->notifications()->where('id', $id)->firstOrFail();
        $note->markAsRead();

        return response()->json(['data' => ['message' => 'OK'], 'message' => 'OK']);
    }
}
