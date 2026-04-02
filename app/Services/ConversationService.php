<?php

namespace App\Services;

use App\Models\Conversation;
use App\Models\ConversationMessage;
use App\Models\User;
use Illuminate\Support\Str;

class ConversationService
{
    public function ensureAiGuestConversation(User $user): Conversation
    {
        $existing = Conversation::query()
            ->where('user_id', $user->id)
            ->where('type', 'ai_guest')
            ->first();

        if ($existing) {
            return $existing;
        }

        return Conversation::create([
            'id' => (string) Str::uuid(),
            'user_id' => $user->id,
            'type' => 'ai_guest',
            'title' => 'AI Guest',
            'peer_user_id' => null,
        ]);
    }

    public function appendUserMessage(Conversation $conversation, User $user, string $body): ConversationMessage
    {
        $message = $conversation->messages()->create([
            'role' => 'user',
            'sender_id' => $user->id,
            'body' => $body,
        ]);

        $conversation->update([
            'last_message_at' => $message->created_at,
            'last_message_preview' => Str::limit($body, 240),
        ]);

        return $message;
    }

    public function appendAssistantMessage(Conversation $conversation, string $body): ConversationMessage
    {
        $message = $conversation->messages()->create([
            'role' => 'assistant',
            'sender_id' => null,
            'body' => $body,
        ]);

        $conversation->update([
            'last_message_at' => $message->created_at,
            'last_message_preview' => Str::limit($body, 240),
        ]);

        return $message;
    }
}
