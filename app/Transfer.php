<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Transfer extends Model
{
    protected $table = 'transfers';
    
    protected $fillable = [
        'from_user_id',
        'to_user_id',
        'amount',
        'status'
    ];

    protected $casts = [
        'amount' => 'float'
    ];

    public function sender()
    {
        return $this->belongsTo(User::class, 'from_user_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'to_user_id');
    }
}
