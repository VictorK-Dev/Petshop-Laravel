<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
        return $this->belongsTo(Client::class);
    }
}
