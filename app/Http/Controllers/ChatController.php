<?php

namespace App\Http\Controllers;

use App\ChatMessage;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['getMessages']);
    }

    public function getMessages()
    {
        $messages = ChatMessage::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(50)
            ->get()
            ->reverse()
            ->values();

        return response()->json($messages);
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:500'
        ]);

        $message = ChatMessage::create([
            'user_id' => auth()->id(),
            'message' => $request->message
        ]);

        // Загружаем пользователя для ответа
        $message->load('user');

        return response()->json([
            'success' => true,
            'message' => $message
        ]);
    }
}
