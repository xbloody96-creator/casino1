<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Redis;

class TrackOnlineUsers
{
    public function handle($request, Closure $next)
    {
        if (auth()->check()) {
            $userId = auth()->id();
            // Сохраняем в Redis с TTL 2 минуты (120 секунд)
            Redis::setex("user:online:{$userId}", 120, time());
        }
        
        return $next($request);
    }
}
