<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AiGuestResponder;
use App\Services\ConversationService;
use Illuminate\Http\Request;

class AiGuestChatController extends Controller
{
    public function __invoke(
        Request $request,
        ConversationService $conversationService,
        AiGuestResponder $aiGuestResponder
    ): \Illuminate\Http\JsonResponse {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $user = $request->user();
        $conversation = $conversationService->ensureAiGuestConversation($user);
        $conversationService->appendUserMessage($conversation, $user, $data['message']);
        $reply = $aiGuestResponder->replyFromConversation($conversation);
        $conversationService->appendAssistantMessage($conversation, $reply);

        return response()->json([
            'data' => [
                'conversation_id' => $conversation->id,
                'reply' => $reply,
            ],
            'conversation_id' => $conversation->id,
            'reply' => $reply,
        ], 201);
    }
}
