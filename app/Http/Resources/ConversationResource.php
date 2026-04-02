<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Conversation */
class ConversationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->title,
            'status' => 'active',
            'preview' => $this->last_message_preview,
            'updated_at' => $this->updated_at,
            'is_online' => $this->type === 'ai_guest',
            'is_ai_guest' => $this->type === 'ai_guest',
            'type' => $this->type,
            'title' => $this->title,
            'last_message_at' => $this->last_message_at,
            'last_message_preview' => $this->last_message_preview,
        ];
    }
}
