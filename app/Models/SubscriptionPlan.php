<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionPlan extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'price',
        'billing_period',
        'invoice_limit',
        'pdf_export',
        'client_portal',
        'custom_branding',
        'api_access',
        'email_reminders',
        'features',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'invoice_limit' => 'integer',
        'pdf_export' => 'boolean',
        'client_portal' => 'boolean',
        'custom_branding' => 'boolean',
        'api_access' => 'boolean',
        'email_reminders' => 'boolean',
        'features' => 'array',
        'is_active' => 'boolean',
    ];

    public function getFormattedPriceAttribute(): string
    {
        if ($this->price == 0) {
            return 'Nemokamai';
        }
        return '€' . number_format($this->price, 2);
    }

    public function getInvoiceLimitLabelAttribute(): string
    {
        return $this->invoice_limit ? $this->invoice_limit : 'Neribota';
    }

    public static function getActive()
    {
        return static::where('is_active', true)->orderBy('sort_order')->get();
    }

    public static function findBySlug(string $slug)
    {
        return static::where('slug', $slug)->first();
    }
}
