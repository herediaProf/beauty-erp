<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    protected $fillable = [
        'user_id',
        'service_id',
        'professional_id', // <-- Adicionado aqui
        'date_time',
        'status',
        'notes',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    // <-- Novo relacionamento criado na Sprint 4:
    public function professional(): BelongsTo
    {
        return $this->belongsTo(Professional::class);
    }
}
