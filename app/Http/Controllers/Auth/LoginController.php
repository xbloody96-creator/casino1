<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    // === GOOGLE AUTH ===
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            // Сначала ищем по google_id (уже привязанные аккаунты)
            $user = User::where('google_id', $googleUser->id)->first();

            // Если не нашли по google_id, ищем по email
            if (!$user && $googleUser->email) {
                $user = User::where('email', $googleUser->email)->first();
            }

            // Если всё ещё не нашли - создаём нового
            if (!$user) {
                $user = User::create([
                    'username' => $googleUser->name,
                    'email' => $googleUser->email,
                    'google_id' => $googleUser->id,
                    'avatar' => $googleUser->avatar,
                    'password' => Hash::make(Str::random(24)),
                    'unique_id' => Str::random(8),
                ]);
            } else {
                // Если нашли пользователя, но у него нет google_id - добавляем
                if (!$user->google_id) {
                    $user->update([
                        'google_id' => $googleUser->id,
                        'avatar' => $googleUser->avatar,
                        'email' => $user->email ?: $googleUser->email,
                    ]);
                }
            }

            Auth::login($user, true);

            return redirect('/');

        } catch (\Exception $e) {
            \Log::error('Google Auth Error: ' . $e->getMessage());
            return redirect('/login')->with('error', 'Ошибка авторизации через Google');
        }
    }

    // === ОБЫЧНАЯ АВТОРИЗАЦИЯ ===
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials, $request->remember)) {
            $request->session()->regenerate();
            return redirect()->intended('/');
        }

        return back()->withErrors([
            'username' => 'Неверный логин или пароль',
        ])->onlyInput('username');
    }

    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|string|min:3|max:20|unique:users',
            'email' => 'nullable|email|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'unique_id' => Str::random(8),
        ]);

        Auth::login($user);

        return redirect('/');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    // === ПРИВЯЗКА GOOGLE К СУЩЕСТВУЮЩЕМУ АККАУНТУ ===
    public function redirectToGoogleBind()
    {
        Session::put('bind_google', true);
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleBindCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            $currentUser = auth()->user();

            // Проверяем, не привязан ли этот Google к другому аккаунту
            $existingUser = User::where('google_id', $googleUser->id)->first();

            if ($existingUser && $existingUser->id !== $currentUser->id) {
                return redirect('/profile')->with('error', 'Этот Google уже привязан к другому аккаунту');
            }

            // Привязываем Google к текущему пользователю
            $currentUser->update([
                'google_id' => $googleUser->id,
                'avatar' => $googleUser->avatar,
                'email' => $currentUser->email ?: $googleUser->email,
            ]);

            Session::forget('bind_google');

            return redirect('/profile')->with('success', 'Google успешно привязан');

        } catch (\Exception $e) {
            \Log::error('Google Bind Error: ' . $e->getMessage());
            return redirect('/profile')->with('error', 'Ошибка привязки Google');
        }
    }
}
