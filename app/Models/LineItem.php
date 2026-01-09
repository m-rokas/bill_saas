<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class LineItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'itemable_type',
        'itemable_id',
        'description',
        'quantity',
        'unit',
        'unit_price',
        'total',
        'order',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'unit_price' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($item) {
            $item->total = $item->quantity * $item->unit_price;
        });

        static::updating(function ($item) {
            $item->total = $item->quantity * $item->unit_price;
        });

        static::saved(function ($item) {
            $item->itemable?->calculateTotals();
        });

        static::deleted(function ($item) {
            $item->itemable?->calculateTotals();
        });
    }

    public function itemable(): MorphTo
    {
        return $this->morphTo();
    }
}
