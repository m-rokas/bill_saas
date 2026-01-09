<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Str;
use Carbon\Carbon;

/**
 * @property Carbon $issue_date
 * @property Carbon $due_date
 * @property Carbon|null $paid_at
 * @property string $subtotal
 * @property string $tax_rate
 * @property string $tax_amount
 * @property string $total
 */
class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'client_id',
        'proposal_id',
        'number',
        'status',
        'issue_date',
        'due_date',
        'paid_at',
        'subtotal',
        'tax_rate',
        'tax_amount',
        'total',
        'notes',
        'pdf_template',
        'last_reminder_at',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'due_date' => 'date',
        'paid_at' => 'datetime',
        'subtotal' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($invoice) {
            if (empty($invoice->uuid)) {
                $invoice->uuid = Str::uuid();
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

    public function proposal(): BelongsTo
    {
        return $this->belongsTo(Proposal::class);
    }

    public function lineItems(): MorphMany
    {
        return $this->morphMany(LineItem::class, 'itemable')->orderBy('order');
    }

    public function calculateTotals(): void
    {
        $this->subtotal = $this->lineItems->sum('total');
        $this->tax_amount = (string) round($this->subtotal * ($this->tax_rate / 100), 2);
        $this->total = (string) ($this->subtotal + $this->tax_amount);
        $this->save();
    }

    public function markAsPaid(): void
    {
        $this->update([
            'status' => 'paid',
            'paid_at' => now(),
        ]);
    }

    public function markAsSent(): void
    {
        $this->update(['status' => 'sent']);
    }

    public function checkOverdue(): void
    {
        if ($this->status === 'sent' && $this->due_date->isPast()) {
            $this->update(['status' => 'overdue']);
        }
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'draft' => 'gray',
            'sent' => 'blue',
            'paid' => 'green',
            'overdue' => 'red',
            'cancelled' => 'gray',
            default => 'gray',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'draft' => 'Juodraštis',
            'sent' => 'Išsiųsta',
            'paid' => 'Apmokėta',
            'overdue' => 'Vėluojama',
            'cancelled' => 'Atšaukta',
            default => 'Nežinoma',
        };
    }

    public function getDaysUntilDueAttribute(): int
    {
        return (int) now()->diffInDays($this->due_date, false);
    }

    public function getPublicUrlAttribute(): string
    {
        return route('portal.invoice', $this->uuid);
    }
}
