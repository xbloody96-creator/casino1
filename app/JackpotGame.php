<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JackpotGame extends Model
{
    protected $table = 'jackpot_games';
    
    protected $fillable = [
        'hash', 'price', 'status', 'winner_id', 'winner_ticket'
    ];

    protected $casts = [
        'price' => 'float',
        'status' => 'integer'
    ];

    public function bets()
    {
        return $this->hasMany(JackpotBet::class, 'game_id');
    }

    public function winner()
    {
        return $this->belongsTo(User::class, 'winner_id');
    }
}
