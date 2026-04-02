<?php

namespace App\Services;

use App\Models\Conversation;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use OpenAI\Laravel\Facades\OpenAI;

class AiGuestResponder
{
    public function replyFromConversation(Conversation $conversation): string
    {
        $key = config('openai.api_key');
        if (! is_string($key) || $key === '') {
            return $this->fallbackReply($conversation);
        }

        $payload = $this->buildMessagesPayload($conversation);

        try {
            $response = OpenAI::chat()->create([
                'model' => (string) config('services.openai.model'),
                'messages' => $payload,
                'max_tokens' => (int) config('services.openai.max_tokens'),
                'temperature' => (float) config('services.openai.temperature'),
            ]);

            $content = data_get($response->toArray(), 'choices.0.message.content');
            if (! is_string($content) || trim($content) === '') {
                return $this->fallbackReply($conversation);
            }

            return trim($content);
        } catch (\Throwable $e) {
            Log::warning('OpenAI chat completion exception', [
                'message' => $e->getMessage(),
            ]);

            return $this->fallbackReply($conversation);
        }
    }

    /**
     * @return list<array{role: string, content: string}>
     */
    private function buildMessagesPayload(Conversation $conversation): array
    {
        $messages = [
            [
                'role' => 'system',
                'content' => (string) config('services.openai.system_prompt'),
            ],
        ];

        $rows = $conversation->messages()
            ->orderBy('created_at')
            ->orderBy('id')
            ->limit((int) config('services.openai.history_limit'))
            ->get();

        foreach ($rows as $row) {
            if ($row->role === 'assistant') {
                $messages[] = ['role' => 'assistant', 'content' => $row->body];
            } elseif ($row->role === 'user') {
                $messages[] = ['role' => 'user', 'content' => $row->body];
            }
        }

        return $messages;
    }

    private function fallbackReply(Conversation $conversation): string
    {
        $last = $conversation->messages()->orderByDesc('created_at')->first();
        $snippet = Str::limit(trim((string) ($last?->body ?? '')), 280);

        return "Thanks for your question. {$snippet} — tie this back to the lesson objectives, try a small exercise from the course, and revisit your notes after watching the related video once more.";
    }
}
