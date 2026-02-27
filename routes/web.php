<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::post('/payment/fkfkfk', 'PaymentController@handle');
Route::post('/payment/aaio/handle', 'PaymentController@handleAaio');
//Route::post('/payment/vlito', 'PaymentController@handleVlito');
//Route::post('/payment/rubpayyy', 'PaymentController@handleRubpay');
//Route::post('/payment/linepayxxfgfg', 'PaymentController@handleLP');
//Route::post('/withdraw/handle', 'WithdrawController@fkwalletHandle');

Route::get('/r/{unique_id}', 'ReferralController@setReferral');

Route::post('/vk/handle', 'UserController@repostVK');

// ========== ПУБЛИЧНЫЙ API (без авторизации) ==========
Route::get('/api/recent-games', function() {
    try {
        $games = \App\GameHistory::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        return response()->json($games);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});

Route::group(['prefix' => 'api', 'middleware' => 'secretKey'], function () {
    Route::post('/getTimer', function() {
        return \App\Setting::query()->find(1)->bot_timer;
    });
    Route::post('/fake', 'FakeController@fake');

    // withdraws
    Route::group(['prefix' => 'withdraws', 'namespace' => 'Api'], function () {
        Route::post('/get', 'WithdrawsController@get');
        Route::post('/setStatus', 'WithdrawsController@setStatus');
    });
});

Route::group(['prefix' => 'bonus', 'middleware' => 'auth'], function () {
    Route::post('/init', 'BonusController@init');
    Route::post('/checkReposts', 'BonusController@checkReposts');
    Route::post('/transfer', 'BonusController@transfer');
    Route::post('/take', 'BonusController@take');
});

Route::group(['prefix' => 'user'], function () {
    Route::post('/init', 'UserController@init');
    Route::get('/logout', 'UserController@logout');
    Route::post('/videocard', 'UserController@videocardUpdate');
    Route::post('/fingerprint', 'UserController@fingerprintUpdate');
});

Route::group(['prefix' => '/auth'], function () {
    Route::get('/{provider}', ['as' => 'login', 'uses' => 'Auth\VkController@login']);
    Route::get('/{provider}/callback', 'Auth\VkController@callback');
});

Route::group(['prefix' => 'referral', 'middleware' => 'auth'], function () {
    Route::post('/get', 'ReferralController@init');
    Route::post('/take', 'ReferralController@take');
});

Route::group(['prefix' => 'dice', 'middleware' => 'auth'], function () {
    Route::post('/bet', 'DiceController@bet');
});

Route::group(['prefix' => 'wheel', 'middleware' => 'auth'], function () {
    Route::post('/start', 'WheelController@play');
});

Route::group(['prefix' => 'bubbles', 'middleware' => 'auth'], function () {
    Route::post('/play', 'BubblesController@play');
});

Route::group(['prefix' => 'allin', 'middleware' => 'auth'], function () {
    Route::post('/play', 'AllinController@play');
});

Route::group(['prefix' => 'mines', 'middleware' => 'auth'], function () {
    Route::post('/init', 'MinesController@init');
    Route::post('/start', 'MinesController@createGame');
    Route::post('/open', 'MinesController@openPath');
    Route::post('/take', 'MinesController@take');
});

Route::group(['prefix' => 'withdraw', 'middleware' => 'auth'], function () {
    Route::post('/create', 'WithdrawController@create');
    Route::post('/init', 'WithdrawController@init');
    Route::post('/decline', 'WithdrawController@decline');
});

Route::group(['prefix' => 'payment', 'middleware' => 'auth'], function () {
    Route::post('/create', 'PaymentController@create');
    Route::post('/init', 'PaymentController@init');
    Route::post('/worker', 'PaymentController@workerBalance');
});

Route::group(['prefix' => 'promo', 'middleware' => 'auth'], function () {
    Route::post('/activate', 'PromoController@activate');
    Route::post('/create', 'PromoController@create');
});

//Route::post('/slots/init', 'SlotsController@init');
//Route::post('/slots/get', 'SlotsController@getSlotWithPagenate');
//Route::post('/slots/count', 'SlotsController@countSlots');
//Route::post('/slots/getRandom', 'SlotsController@getRandom');
//Route::post('/slots/load', 'SlotsController@loadSlot');
//Route::post('/api/callbackSlots/{method}', 'SlotsController@callback');

Route::group(['prefix' => 'admin', 'namespace' => 'Admin', 'middleware' => 'auth'], function () {
    Route::group(['middleware' => 'access:admin'], function () {
        Route::post('/load', 'AdminController@load');
        Route::get('/', 'IndexController@index')->name('admin.index');
        Route::get('/users', 'UsersController@index')->name('admin.users');
        Route::get('/bots', 'BotsController@index')->name('admin.bots');
        Route::post('/versionUpdate', 'AdminController@versionUpdate');
        Route::post('/getUserByMonth', 'IndexController@getUserByMonth');
        Route::post('/getDepsByMonth', 'IndexController@getDepsByMonth');
        Route::post('/getVKinfo', 'IndexController@getVK');
        Route::post('/getCountry', 'IndexController@getCountry');

        Route::group(['prefix' => 'promocodes'], function () {
            Route::get('/', 'PromocodeController@index')->name('admin.promocodes');
            Route::get('/create', 'PromocodeController@create')->name('admin.promocodes.create');
            Route::post('/create', 'PromocodeController@createPost');
            Route::get('/delete/{id}', 'PromocodeController@delete')->name('admin.promocodes.delete');
        });

        Route::group(['prefix' => 'users'], function () {
            Route::get('/edit/{id}', 'UsersController@edit')->name('admin.users.edit');
            Route::post('/edit/{id}', 'UsersController@editPost');
            Route::get('/create/{type}/{id}', 'UsersController@createFake')->name('admin.users.createFake');
            Route::post('/create/{type}/{id}', 'UsersController@addFake');
            Route::get('/delete/{id}', 'UsersController@delete')->name('admin.users.delete');
            Route::post('/checker', 'UsersController@checker');
        });

        Route::group(['prefix' => 'bots'], function () {
            Route::get('/create', 'BotsController@create')->name('admin.bots.create');
            Route::post('/create', 'BotsController@createPost');
            Route::get('/edit/{id}', 'BotsController@edit')->name('admin.bots.edit');
            Route::post('/edit/{id}', 'BotsController@editPost');
            Route::get('/delete/{id}', 'BotsController@delete')->name('admin.bots.delete');
        });

        Route::group(['prefix' => 'settings'], function () {
            Route::get('/', 'SettingsController@index')->name('admin.settings');
            Route::post('/', 'SettingsController@save');
        });

        Route::group(['prefix' => 'antiminus'], function () {
            Route::get('/', 'AntiminusController@index')->name('admin.antiminus');
            Route::post('/', 'AntiminusController@save')->name('admin.antiminus.save');
        });

        Route::group(['prefix' => 'withdraws'], function () {
            Route::get('/', 'WithdrawsController@index')->name('admin.withdraws');
            Route::post('/get', 'WithdrawsController@getById');
            Route::post('/send', 'WithdrawsController@send');
            Route::post('/sendWaiting', 'WithdrawsController@waitingSend');
            Route::post('/decline', 'WithdrawsController@decline');
        });

        Route::group(['prefix' => 'deposits'], function () {
            Route::get('/', 'DepositsController@index')->name('admin.deposits');
        });

        Route::group(['prefix' => 'bonus'], function () {
            Route::get('/', 'BonusController@index')->name('admin.bonus');
            Route::post('/', 'BonusController@create')->name('admin.bonus.create');
            Route::get('/delete/{id}', 'BonusController@delete');
        });

        Route::post('/getMerchant', 'IndexController@getMerchant');
        Route::post('/getMerchant/aaio', 'IndexController@getMerchantAaio');
    });
});

// ========== ТЕСТОВЫЙ ВХОД (ТОЛЬКО ДЛЯ РАЗРАБОТКИ) ==========
Route::get('/dev/login/{id}', function($id) {
    // Проверяем, что режим отладки включён
    if (config('app.debug') !== true) {
        abort(404);
    }

    // Ищем пользователя по ID
    $user = App\User::find($id);

    // Если нашли - логиним
    if ($user) {
        Auth::login($user, true);
        return redirect('/')->with('success', '✅ Тестовый вход выполнен!');
    }

    // Если пользователь не найден
    return redirect('/')->with('error', '❌ Пользователь с ID ' . $id . ' не найден');
})->where('id', '[0-9]+');
// ========== КОНЕЦ ТЕСТОВОГО ВХОДА ==========

// ===== API ДЛЯ ПРОФИЛЯ =====
use Illuminate\Http\Request;

// Получение данных профиля
Route::get('/api/user/profile', function() {
    $user = auth()->user();

    if (!$user) {
        return response()->json(['error' => 'Не авторизован'], 401);
    }

    // Получаем статистику игр
    $games = \App\GameHistory::where('user_id', $user->id)->get();
    $totalGames = $games->count();
    $totalWins = $games->where('result', 'win')->count();
    $totalWinAmount = $games->sum('win_amount');

    // Лучшие результаты
    $bestDice = 0;
    $bestMines = 0;
    $bestWheel = 0;
    $bestBubbles = 0;

    foreach ($games as $game) {
        if ($game->win_amount > 0) {
            $coeff = $game->win_amount / $game->bet_amount;
            switch ($game->game_type) {
                case 'Dice':
                    if ($coeff > $bestDice) $bestDice = $coeff;
                    break;
                case 'Mines':
                    if ($coeff > $bestMines) $bestMines = $coeff;
                    break;
                case 'Wheel':
                    if ($coeff > $bestWheel) $bestWheel = $coeff;
                    break;
                case 'Bubbles':
                    if ($coeff > $bestBubbles) $bestBubbles = $coeff;
                    break;
            }
        }
    }

    return response()->json([
        'id' => $user->id,  // ← ВОТ ЭТУ СТРОКУ ДОБАВЬ
        'username' => $user->username,
        'avatar' => $user->avatar,
        'joined' => $user->created_at->format('d.m.Y'),
        'balance' => $user->balance,
        'totalGames' => $totalGames,
        'totalWins' => $totalWins,
        'totalWin' => $totalWinAmount,
        'bestDice' => round($bestDice, 2),
        'bestMines' => round($bestMines, 2),
        'bestWheel' => round($bestWheel, 2),
        'bestBubbles' => round($bestBubbles, 2)
    ]);
});
// Обновление ника
Route::post('/api/user/update-username', function(Request $request) {
    $user = auth()->user();
    if (!$user) {
        return response()->json(['success' => false, 'message' => 'Не авторизован'], 401);
    }
    
    $username = $request->username;
    if (strlen($username) < 3 || strlen($username) > 20) {
        return response()->json(['success' => false, 'message' => 'Ник должен быть от 3 до 20 символов']);
    }
    
    // Проверяем, не занят ли ник
    $exists = \App\User::where('username', $username)->where('id', '!=', $user->id)->exists();
    if ($exists) {
        return response()->json(['success' => false, 'message' => 'Этот ник уже занят']);
    }
    
    $user->username = $username;
    $user->save();
    
    return response()->json(['success' => true]);
})->middleware('auth');

// Обновление аватарки
Route::post('/api/user/update-avatar', function(Request $request) {
    $user = auth()->user();
    if (!$user) {
        return response()->json(['success' => false, 'message' => 'Не авторизован'], 401);
    }
    
    if ($request->hasFile('avatar')) {
        $file = $request->file('avatar');
        $filename = time() . '_' . $user->id . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('avatars', $filename, 'public');
        
        $user->avatar = '/storage/' . $path;
        $user->save();
        
        return response()->json([
            'success' => true,
            'avatar_url' => $user->avatar
        ]);
    }
    
    return response()->json(['success' => false, 'message' => 'Файл не загружен']);
})->middleware('auth');

Route::get('/api/user/check-auth', function() {
    return response()->json([
        'authenticated' => Auth::check()
    ]);
});
// Джекпот/Рулетка
Route::get('/api/jackpot/current', [App\Http\Controllers\JackpotController::class, 'getCurrentGame']);
Route::post('/api/jackpot/bet', [App\Http\Controllers\JackpotController::class, 'placeBet']);
Route::post('/api/jackpot/claim/{id}', [App\Http\Controllers\JackpotController::class, 'claimWin']);


// Google привязка
Route::get('/auth/google/bind', [App\Http\Controllers\Auth\LoginController::class, 'redirectToGoogleBind'])->middleware('auth');
Route::get('/auth/google/bind/callback', [App\Http\Controllers\Auth\LoginController::class, 'handleGoogleBindCallback'])->middleware('auth');

// Переводы
Route::get('/api/transfers/history', [App\Http\Controllers\TransferController::class, 'getHistory']);
Route::get('/api/transfers/user/{id}', [App\Http\Controllers\TransferController::class, 'getUserInfo']);
Route::post('/api/transfers/send', [App\Http\Controllers\TransferController::class, 'transfer']);

// Google Auth
Route::get('/auth/google', [App\Http\Controllers\Auth\LoginController::class, 'redirectToGoogle']);
Route::get('/auth/google/callback', [App\Http\Controllers\Auth\LoginController::class, 'handleGoogleCallback']);

// Обычная авторизация
Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login']);
Route::get('/register', [App\Http\Controllers\Auth\LoginController::class, 'showRegisterForm']);
Route::post('/register', [App\Http\Controllers\Auth\LoginController::class, 'register']);
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');


// FreeKassa страницы
Route::get('/payment/success', [App\Http\Controllers\PaymentController::class, 'success']);
Route::get('/payment/fail', [App\Http\Controllers\PaymentController::class, 'fail']);
Route::post('/payment/callback', [App\Http\Controllers\PaymentController::class, 'callback']);

// API для получения онлайн с ботами
Route::get('/api/online-total', function() {
    $online = App\User::getOnlineCount();
    return response()->json($online);
});

// Чат
Route::get('/api/chat/messages', [App\Http\Controllers\ChatController::class, 'getMessages']);
Route::post('/api/chat/send', [App\Http\Controllers\ChatController::class, 'sendMessage'])->middleware('auth');

// Главный маршрут (должен быть в самом конце)
Route::any('/{any}', 'IndexController@index')->where('any', '.*')->name('index');

// VK авторизация
Route::get('auth/vk', [App\Http\Controllers\Auth\VKController::class, 'redirect'])->name('vk.auth');
Route::get('auth/vk/callback', [App\Http\Controllers\Auth\VKController::class, 'callback'])->name('vk.callback');

// История игр
Route::get('/history', [App\Http\Controllers\GameHistoryController::class, 'index'])->name('history');
Route::get('/history/user/{id}', [App\Http\Controllers\GameHistoryController::class, 'userHistory'])->name('history.user');
