<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\User; // ВАЖНО: без Models/
use Illuminate\Support\Facades\Auth;

class VKController extends Controller
{
    public function redirect()
    {
        // ВРЕМЕННО: тестовый вход (потом заменишь на реальный VK)
        $testUser = User::where('vk_id', 999999999)->first();

        if ($testUser) {
            Auth::login($testUser, true);
            return redirect('/');
        }

        return redirect('/')->with('error', 'Тестовый пользователь не найден');
    }

    public function callback()
    {
        return redirect('/');
    }
}
