<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Service extends Model
{
    protected $table = 'services';

    protected $fillable = [
        'name',
        'description',
        'price',
        'is_deleted',
    ];

    protected function casts(): array
    {
        return [
            'name' => 'string',
            'description' => 'text',
            'price'=> 'float',
            'is_deleted' => 'boolean',
        ];
    }


}

