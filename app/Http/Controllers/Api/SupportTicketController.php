<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use Illuminate\Http\Request;

class SupportTicketController extends Controller
{
    public function store(Request $request): \Illuminate\Http\JsonResponse
    {
        $data = $request->validate([
            'topic' => ['required', 'string', 'max:120'],
            'subject' => ['required', 'string', 'max:200'],
            'message' => ['required', 'string', 'max:8000'],
            'email' => ['required', 'email', 'max:255'],
        ]);

        $ticket = SupportTicket::create([
            'user_id' => $request->user()->id,
            'topic' => $data['topic'],
            'subject' => $data['subject'],
            'message' => $data['message'],
            'email' => $data['email'],
            'status' => 'open',
        ]);

        return response()->json([
            'data' => [
                'id' => $ticket->id,
                'topic' => $ticket->topic,
                'subject' => $ticket->subject,
                'message' => $ticket->message,
                'email' => $ticket->email,
                'created_at' => $ticket->created_at,
                'status' => $ticket->status,
            ],
            'id' => $ticket->id,
            'status' => $ticket->status,
        ], 201);
    }
}
