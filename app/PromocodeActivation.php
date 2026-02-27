<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PromocodeActivation extends Model
{
    protected $table = 'promocode_activations';
    protected $fillable = ['user_id', 'promocode_id'];
}
