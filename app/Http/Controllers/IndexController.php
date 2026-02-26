<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Auth;
use App\User;
use App\ReferralProfit;
use App\GameHistory; // <-- Добавляем эту строку

class IndexController extends Controller
{
    public function index()
    {
        // ПОЛУЧАЕМ ПОСЛЕДНИЕ ИГРЫ (добавляем без удаления)
        $recentGames = GameHistory::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Возвращаем view со всеми данными
        return view('app', [
            'recentGames' => $recentGames  // Добавляем переменную в шаблон
        ]);
    }
}
