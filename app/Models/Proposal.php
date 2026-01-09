<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Str;

/**
 * @property string $subtotal
 * @property string $tax_rate
 * @property string $tax_amount
 * @property string $total
 * @property \Carbon\Carbon $valid_until
 */
class Proposal extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'client_id',
        'number',
        'title',
        'status',
        'valid_until',
        'notes',
        'subtotal',
        'tax_rate',
        'tax_amount',
        'tax_amount',
        'total',
        'pdf_template',
    ];

    protected $casts = [
        'valid_until' => 'date',
        'subtotal' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($proposal) {
            if (empty($proposal->uuid)) {
                $proposal->uuid = Str::uuid();
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function lineItems(): MorphMany
    {
        return $this->morphMany(LineItem::class, 'itemable')->orderBy('order');
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function calculateTotals(): void
    {
        $this->subtotal = $this->lineItems->sum('total');
        $this->tax_amount = (string) round($this->subtotal * ($this->tax_rate / 100), 2);
        $this->total = (string) ($this->subtotal + $this->tax_amount);
        $this->save();
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'draft' => 'gray',
            'sent' => 'blue',
            'accepted' => 'green',
            'rejected' => 'red',
            default => 'gray',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'draft' => 'Juodraštis',
            'sent' => 'Išsiųstas',
            'accepted' => 'Priimtas',
            'rejected' => 'Atmestas',
            default => 'Nežinomas',
        };
    }
}
