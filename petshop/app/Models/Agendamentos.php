<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Services;

class Agendamentos extends Model
{
    protected $table = "agendamentos";

    protected $fillable = [
        'client_id',
        'pet_id',
        'services_id',
        'start_time',
        'end_time',
        'is_completed',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'start_time' => 'datetime',
            'end_time' => 'datetime',
            'is_completed' => 'boolean',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function pet(): BelongsTo
    {
        return $this->belongsTo(Pet::class, 'pet_id');
    }
    
    public function service(): BelongsTo
{
    return $this->belongsTo(Services::class, 'services_id');
}
}
