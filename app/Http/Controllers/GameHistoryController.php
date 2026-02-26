<?php

namespace App\Http\Controllers;

use App\GameHistory;
use Illuminate\Http\Request;

class GameHistoryController extends Controller
{
    public function index()
    {
        $history = GameHistory::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
            
        return view('history.index', compact('history'));
    }

    public function userHistory($userId)
    {
        $history = GameHistory::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->paginate(20);
            
        return view('history.user', compact('history'));
    }
}
