<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MessageThreadResource extends JsonResource
{
    /**
     * @param  array{peer: \App\Models\User, last_message: \App\Models\Message|null, unread_count: int}  $resource
     */
    public function toArray(Request $request): array
    {
        $peer = $this->resource['peer'];
        $last = $this->resource['last_message'];

        return [
            'peer' => [
                'id' => $peer->id,
                'name' => $peer->name,
                'avatar_url' => $peer->avatar_url,
                'is_online' => $peer->last_seen_at && $peer->last_seen_at->isAfter(now()->subMinutes(5)),
                'last_seen_at' => $peer->last_seen_at,
            ],
            'last_message' => $last ? [
                'body' => \Illuminate\Support\Str::limit($last->body, 160),
                'created_at' => $last->created_at,
                'read_at' => $last->read_at,
            ] : null,
            'unread_count' => $this->resource['unread_count'],
        ];
    }
}
