<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    protected $fillable = [
        'user_id',
        'client_id',
        'invoice_id',
        'title',
        'description',
        'priority',
        'due_date',
        'is_completed',
        'completed_at',
    ];

    protected $casts = [
        'due_date' => 'date',
        'is_completed' => 'boolean',
        'completed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function markComplete()
    {
        $this->update([
            'is_completed' => true,
            'completed_at' => now(),
        ]);
    }

    public function getPriorityColorAttribute(): string
    {
        return match ($this->priority) {
            'high' => 'text-red-400 bg-red-500/20',
            'medium' => 'text-amber-400 bg-amber-500/20',
            'low' => 'text-emerald-400 bg-emerald-500/20',
            default => 'text-slate-400 bg-slate-500/20',
        };
    }

    public function getPriorityLabelAttribute(): string
    {
        return match ($this->priority) {
            'high' => 'Aukštas',
            'medium' => 'Vidutinis',
            'low' => 'Žemas',
            default => 'Nenustatytas',
        };
    }

    public function getIsOverdueAttribute(): bool
    {
        return !$this->is_completed && $this->due_date && $this->due_date->isPast();
    }
}
