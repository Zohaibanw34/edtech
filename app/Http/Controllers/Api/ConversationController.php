<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ConversationResource;
use App\Models\Conversation;
use App\Services\AiGuestResponder;
use App\Services\ConversationService;
use Illuminate\Http\Request;

class ConversationController extends Controller
{
    public function index(Request $request, ConversationService $conversationService): \Illuminate\Http\Resources\Json\AnonymousResourceCollection
    {
        $conversationService->ensureAiGuestConversation($request->user());

        $items = Conversation::query()
            ->where('user_id', $request->user()->id)
            ->orderByDesc('last_message_at')
            ->orderByDesc('updated_at')
            ->get();

        return ConversationResource::collection($items);
    }

    public function show(Request $request, Conversation $conversation): \Illuminate\Http\JsonResponse
    {
        $messages = $conversation->messages()->orderBy('created_at')->paginate(50);

        return response()->json([
            'data' => [
                'conversation' => new ConversationResource($conversation),
                'messages' => collect($messages->items())->map(fn ($m) => [
                    'id' => $m->id,
                    'role' => $m->role,
                    'body' => $m->body,
                    'created_at' => $m->created_at,
                ]),
            ],
            'conversation' => new ConversationResource($conversation),
            'messages' => collect($messages->items())->map(fn ($m) => [
                'id' => $m->id,
                'role' => $m->role,
                'body' => $m->body,
                'created_at' => $m->created_at,
            ]),
            'meta' => [
                'current_page' => $messages->currentPage(),
                'last_page' => $messages->lastPage(),
            ],
        ]);
    }

    public function send(
        Request $request,
        Conversation $conversation,
        ConversationService $conversationService,
        AiGuestResponder $aiGuestResponder
    ): \Illuminate\Http\JsonResponse {
        $data = $request->validate([
            'body' => ['required', 'string', 'max:5000'],
        ]);

        $conversationService->appendUserMessage($conversation, $request->user(), $data['body']);

        $assistantReply = null;

        if ($conversation->type === 'ai_guest') {
            $assistantReply = $aiGuestResponder->replyFromConversation($conversation);
            $conversationService->appendAssistantMessage($conversation, $assistantReply);
        }

        return response()->json([
            'data' => [
                'message' => 'OK',
                'assistant_reply' => $assistantReply,
            ],
            'message' => 'OK',
            'assistant_reply' => $assistantReply,
        ], 201);
    }
}
