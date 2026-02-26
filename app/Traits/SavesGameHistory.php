<?php

namespace App\Traits;

use App\GameHistory;

trait SavesGameHistory
{
    protected function saveGameHistory($userId, $gameType, $betAmount, $winAmount, $result)
    {
        try {
            GameHistory::create([
                'user_id' => $userId,
                'game_type' => $gameType,
                'bet_amount' => $betAmount,
                'win_amount' => $winAmount,
                'result' => $result
            ]);
        } catch (\Exception $e) {
            \Log::error('Ошибка сохранения истории игры: ' . $e->getMessage());
        }
    }
}
