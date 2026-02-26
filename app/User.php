<?php

namespace App;

use App\Traits\HasOnlineStatus;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;
    use HasOnlineStatus;

    protected $guarded = [];
}
