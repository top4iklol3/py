<?php

namespace App\Models;

use \Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['login', 'fio', 'email', 'password', 'role'];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
