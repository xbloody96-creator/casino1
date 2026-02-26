<?php

namespace App\Traits;

use Illuminate\Support\Facades\Redis;
use App\User;

trait HasOnlineStatus
{
    public function isOnline()
    {
        return Redis::exists("user:online:{$this->id}");
    }

    public function getOnlineStatusAttribute()
    {
        return $this->isOnline();
    }

    public static function getOnlineCount()
    {
        // Считаем пользователей в Redis
        $onlineUsers = 0;
        $cursor = 0;
        do {
            [$cursor, $keys] = Redis::scan($cursor, 'MATCH', 'user:online:*', 'COUNT', 100);
            $onlineUsers += count($keys);
        } while ($cursor != 0);

        // Считаем ботов (is_bot = 1)
        $onlineBots = User::where('is_bot', 1)->count();

        return [
            'total' => $onlineUsers + $onlineBots,
            'users' => $onlineUsers,
            'bots' => $onlineBots
        ];
    }

    public static function getOnlineUsers()
    {
        $onlineIds = [];
        $cursor = 0;
        
        do {
            [$cursor, $keys] = Redis::scan($cursor, 'MATCH', 'user:online:*', 'COUNT', 100);
            foreach ($keys as $key) {
                $onlineIds[] = str_replace('user:online:', '', $key);
            }
        } while ($cursor != 0);
        
        return self::whereIn('id', $onlineIds)->get();
    }
}
