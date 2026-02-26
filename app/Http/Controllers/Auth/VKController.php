<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User; // или App\User если модель там
use Illuminate\Support\Facades\Auth;

class VKController extends Controller
{
    public function redirect()
    {
        // ВРЕМЕННО: вместо редиректа на ВК сразу логиним тестового пользователя
        $testUser = User::where('vk_id', 999999999)->first();
        
        if ($testUser) {
            Auth::login($testUser, true);
            return redirect('/');
        }
        
        // Если тестовый пользователь не найден
        return redirect('/')->with('error', 'Тестовый пользователь не найден');
    }
    
    public function callback()
    {
        // Для отладки — просто редирект на главную
        return redirect('/');
    }
}
