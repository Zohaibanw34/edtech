<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Notifications\DatabaseNotification;

/** @mixin DatabaseNotification */
class DatabaseNotificationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $data = $this->data;

        return [
            'id' => $this->id,
            'type' => $this->type,
            'message' => $data['body'] ?? '',
            'timestamp' => $this->created_at,
            'is_read' => $this->read_at !== null,
            'read_at' => $this->read_at,
            'created_at' => $this->created_at,
            'title' => $data['title'] ?? '',
            'body' => $data['body'] ?? '',
            'category' => $data['category'] ?? 'system',
            'meta' => $data['meta'] ?? [],
        ];
    }
}
