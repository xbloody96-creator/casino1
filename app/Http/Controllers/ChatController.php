<?php

namespace App\Http\Controllers;

use App\ChatMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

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

        $user = auth()->user();
        $userId = $user->id;
        
        // Проверяем, когда пользователь последний раз писал
        $lastMessageTime = Cache::get("chat_last_message_{$userId}");
        $currentTime = time();
        
        // Кулдаун 3 секунды
        if ($lastMessageTime && ($currentTime - $lastMessageTime) < 10) {
            $wait = 10 - ($currentTime - $lastMessageTime);
            return response()->json([
                'success' => false,
                'error' => 'too_fast',
                'message' => "Подождите {$wait} сек."
            ], 429);
        }

        // Сохраняем время последнего сообщения
        Cache::put("chat_last_message_{$userId}", $currentTime, 60);

        $message = ChatMessage::create([
            'user_id' => $userId,
            'message' => $request->message
        ]);

        $message->load('user');

        return response()->json([
            'success' => true,
            'message' => $message
        ]);
    }
}
