<?php

namespace App\Models;



use Illuminate\Foundation\Auth\User as Authenticatable;
class User extends Authenticatable
{
    protected $fillable = [
        'name',
        'email',
        'password',
        'isAdmin',
    ];

    public function subscription()
    {
        return $this->hasOne(Subscription::class);
    }
}
