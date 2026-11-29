<?php

namespace App\Models;


use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Employee extends Authenticatable
{

    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'cellphone'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    function casts():array{
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
