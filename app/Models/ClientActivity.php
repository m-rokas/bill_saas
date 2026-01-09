<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClientActivity extends Model
{
    protected $fillable = [
        'client_id',
        'user_id',
        'type',
        'title',
        'description',
        'scheduled_at',
        'completed_at',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getTypeIconAttribute(): string
    {
        return match ($this->type) {
            'call' => '📞',
            'email' => '📧',
            'meeting' => '📅',
            'note' => '📝',
            default => '📌',
        };
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'call' => 'Skambutis',
            'email' => 'El. paštas',
            'meeting' => 'Susitikimas',
            'note' => 'Pastaba',
            default => 'Kita',
        };
    }
}
