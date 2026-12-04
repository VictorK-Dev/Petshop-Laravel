<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'cellphone'])]
#[Hidden(['password', 'remember_token'])]
class Client extends Authenticatable
{
    use Notifiable;

    protected $table = 'client';

    public function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function pets(): HasMany
    {
        return $this->hasMany(Pet::class, 'client_id');
    }

    public function agendamentos(): HasMany
    {
        return $this->hasMany(Agendamentos::class, 'client_id');
    }
}
