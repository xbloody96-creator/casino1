<?php

namespace App\Http\Controllers;

use App\Transfer;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransferController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Получить историю переводов пользователя
    public function getHistory()
    {
        $userId = auth()->id();
        
        $transfers = Transfer::where('from_user_id', $userId)
            ->orWhere('to_user_id', $userId)
            ->with(['sender', 'receiver'])
            ->orderBy('created_at', 'desc')
            ->limit(50)
            ->get();

        return response()->json($transfers);
    }

    // Получить информацию для перевода (ник по ID)
    public function getUserInfo($id)
    {
        $user = User::find($id);
        
        if (!$user) {
            return response()->json(['error' => 'Пользователь не найден'], 404);
        }

        return response()->json([
            'id' => $user->id,
            'username' => $user->username,
            'avatar' => $user->avatar
        ]);
    }

    // Выполнить перевод
    public function transfer(Request $request)
    {
        $request->validate([
            'to_user_id' => 'required|integer|exists:users,id',
            'amount' => 'required|numeric|min:1'
        ]);

        $fromUser = auth()->user();
        $toUser = User::find($request->to_user_id);
        $amount = $request->amount;

        // Проверки
        if ($fromUser->id == $toUser->id) {
            return response()->json([
                'success' => false,
                'message' => 'Нельзя перевести самому себе'
            ], 400);
        }

        if ($fromUser->balance < $amount) {
            return response()->json([
                'success' => false,
                'message' => 'Недостаточно средств'
            ], 400);
        }

        if ($amount < 1) {
            return response()->json([
                'success' => false,
                'message' => 'Минимальная сумма 1'
            ], 400);
        }

        // Выполняем перевод в транзакции
        DB::beginTransaction();
        try {
            // Списываем у отправителя
            $fromUser->balance -= $amount;
            $fromUser->save();

            // Начисляем получателю
            $toUser->balance += $amount;
            $toUser->save();

            // Создаём запись о переводе
            $transfer = Transfer::create([
                'from_user_id' => $fromUser->id,
                'to_user_id' => $toUser->id,
                'amount' => $amount,
                'status' => 'completed'
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'transfer' => $transfer->load(['sender', 'receiver']),
                'new_balance' => $fromUser->balance
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при переводе'
            ], 500);
        }
    }
}

