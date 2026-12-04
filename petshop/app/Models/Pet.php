<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pet extends Model
{
    protected $table = 'pet';

    protected $fillable = [
        'name',
        'species',
        'race',
        'size',
        'age',
        'sex',
        'weight',
        'observations',
        'is_deleted',
        'client_id',
    ];

    protected $casts = [
        'weight' => 'float',
        'is_deleted' => 'boolean',
    ];

    /**
     * Relacionamento com Client
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function agendamentos(): HasMany
    {
        return $this->hasMany(Agendamentos::class, 'pet_id');
    }
}
