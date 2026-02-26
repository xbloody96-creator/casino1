<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class GameHistory extends Model
{
    protected $table = 'game_history';
    
    protected $fillable = [
        'user_id',
        'game_type',
        'bet_amount',
        'win_amount',
        'result'
    ];

    protected $casts = [
        'bet_amount' => 'float',
        'win_amount' => 'float',
        'created_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
