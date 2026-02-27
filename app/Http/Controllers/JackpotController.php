<?php

namespace App\Http\Controllers;

use App\Models\JackpotGame;
use App\Models\JackpotBet;
use App\Models\User;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Str;

class JackpotController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['getCurrentGame', 'getHistory']);
    }

    // Получить текущую игру
    public function getCurrentGame()
    {
        $game = JackpotGame::where('status', 0)
            ->with(['bets' => function($q) {
                $q->orderBy('id', 'desc');
            }])
            ->orderBy('id', 'desc')
            ->first();

        if (!$game) {
            // Создаём новую игру
            $game = $this->createNewGame();
        }

        return response()->json($this->formatGameData($game));
    }

    // Сделать ставку
    public function placeBet(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1'
        ]);

        $user = auth()->user();
        $amount = $request->amount;

        // Проверяем баланс
        if ($user->balance < $amount) {
            return response()->json([
                'success' => false,
                'message' => 'Недостаточно средств'
            ], 400);
        }

        // Получаем текущую игру
        $game = JackpotGame::where('status', 0)->orderBy('id', 'desc')->first();
        
        if (!$game) {
            $game = $this->createNewGame();
        }

        // Проверка минимальной ставки
        $settings = Setting::first();
        if ($amount < $settings->jackpot_min_bet) {
            return response()->json([
                'success' => false,
                'message' => "Минимальная ставка {$settings->jackpot_min_bet} ₽"
            ], 400);
        }

        // Проверка максимальной ставки
        if ($settings->jackpot_max_bet > 0 && $amount > $settings->jackpot_max_bet) {
            return response()->json([
                'success' => false,
                'message' => "Максимальная ставка {$settings->jackpot_max_bet} ₽"
            ], 400);
        }

        // Проверка количества ставок от одного пользователя
        if ($settings->jackpot_max_bets > 0) {
            $userBetsCount = JackpotBet::where('game_id', $game->id)
                ->where('user_id', $user->id)
                ->count();
            
            if ($userBetsCount >= $settings->jackpot_max_bets) {
                return response()->json([
                    'success' => false,
                    'message' => "Максимальное количество ставок: {$settings->jackpot_max_bets}"
                ], 400);
            }
        }

        DB::beginTransaction();
        try {
            // Создаём ставку
            $fromTicket = $game->price + 1;
            $toTicket = $fromTicket + $amount - 1;

            $bet = JackpotBet::create([
                'game_id' => $game->id,
                'user_id' => $user->id,
                'amount' => $amount,
                'from_ticket' => $fromTicket,
                'to_ticket' => $toTicket,
                'user_data' => [
                    'username' => $user->username,
                    'avatar' => $user->avatar,
                    'is_youtuber' => $user->is_youtuber
                ]
            ]);

            // Обновляем баланс пользователя
            $user->balance -= $amount;
            $user->save();

            // Обновляем игру
            $game->price += $amount;
            $game->save();

            DB::commit();

            // Публикуем обновление через Redis
            $this->publishGameUpdate($game);

            // Проверяем, нужно ли запускать таймер
            $this->checkTimer($game);

            return response()->json([
                'success' => true,
                'bet' => $bet,
                'new_balance' => $user->balance
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Jackpot bet error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при создании ставки'
            ], 500);
        }
    }

    // Забрать выигрыш (если игра завершена)
    public function claimWin($gameId)
    {
        $user = auth()->user();
        
        $game = JackpotGame::where('id', $gameId)
            ->where('status', 2)
            ->where('winner_id', $user->id)
            ->first();

        if (!$game) {
            return response()->json([
                'success' => false,
                'message' => 'Игра не найдена или вы не победитель'
            ], 404);
        }

        // TODO: начислить выигрыш (сумма игры - комиссия)

        return response()->json([
            'success' => true,
            'amount' => $game->price
        ]);
    }

    // Приватные методы
    private function createNewGame()
    {
        return JackpotGame::create([
            'hash' => Str::random(40),
            'price' => 0,
            'status' => 0
        ]);
    }

    private function formatGameData($game)
    {
        $bets = $game->bets->map(function($bet) {
            return [
                'id' => $bet->id,
                'user_id' => $bet->user_id,
                'user' => $bet->user_data,
                'amount' => $bet->amount,
                'from' => $bet->from_ticket,
                'to' => $bet->to_ticket,
                'chance' => $game->price > 0 ? round(($bet->amount / $game->price) * 100, 2) : 0
            ];
        });

        $users = $bets->groupBy('user_id')->map(function($userBets) {
            $total = $userBets->sum('amount');
            return [
                'user_id' => $userBets[0]['user_id'],
                'user' => $userBets[0]['user'],
                'amount' => $total,
                'chance' => 0 // будет вычислено позже
            ];
        })->values();

        // Вычисляем шансы для пользователей
        $users = $users->map(function($user) use ($game) {
            $user['chance'] = $game->price > 0 ? round(($user['amount'] / $game->price) * 100, 2) : 0;
            return $user;
        });

        return [
            'id' => $game->id,
            'hash' => $game->hash,
            'price' => $game->price,
            'status' => $game->status,
            'bets' => $bets,
            'users' => $users
        ];
    }

    private function checkTimer($game)
    {
        $betsCount = JackpotBet::where('game_id', $game->id)->count();
        $uniqueUsers = JackpotBet::where('game_id', $game->id)
            ->distinct('user_id')
            ->count('user_id');

        if ($uniqueUsers >= 2) {
            Redis::publish('jackpot.timer', json_encode([
                'game_id' => $game->id,
                'action' => 'start_timer'
            ]));
        }
    }

    private function publishGameUpdate($game)
    {
        Redis::publish('jackpot.update', json_encode([
            'type' => 'jackpot_update',
            'response' => $this->formatGameData($game)
        ]));
    }
}
