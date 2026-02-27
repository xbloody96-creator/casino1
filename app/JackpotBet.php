<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JackpotBet extends Model
{
    protected $table = 'jackpot_bets';
    
    protected $fillable = [
        'game_id', 'user_id', 'amount', 'from_ticket', 'to_ticket', 
        'color', 'user_data', 'fake'
    ];

    protected $casts = [
        'amount' => 'float',
        'user_data' => 'array',
        'fake' => 'boolean'
    ];

    public function game()
    {
        return $this->belongsTo(JackpotGame::class, 'game_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
