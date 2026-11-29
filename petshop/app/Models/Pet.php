<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pet extends Model
{
    protected $fillable = [
        'name',
        'species',
        'race',
        'client_id'
    ];

    function casts():array{
        return [
            'client_id'=> 'integer'
        ];
    }


    function client():BelongsTo{
        return $this->belongsTo(Client::class);
    }

}
