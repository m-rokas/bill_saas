<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'subscription_plan',
        'invoice_count',
        'subscription_ends_at',
        'is_admin',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'subscription_ends_at' => 'datetime',
            'is_admin' => 'boolean',
        ];
    }

    // Relationships
    public function clients(): HasMany
    {
        return $this->hasMany(Client::class);
    }

    public function proposals(): HasMany
    {
        return $this->hasMany(Proposal::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function brandingSetting(): HasOne
    {
        return $this->hasOne(BrandingSetting::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    public function tags(): HasMany
    {
        return $this->hasMany(Tag::class);
    }

    // Subscription Methods
    public function isFree(): bool
    {
        return $this->subscription_plan === 'free';
    }

    public function isPro(): bool
    {
        return $this->subscription_plan === 'pro';
    }

    public function isBusiness(): bool
    {
        return $this->subscription_plan === 'business';
    }

    // Free: 3 invoices/month
    public function canCreateInvoice(): bool
    {
        if ($this->isFree()) {
            return $this->invoice_count < 3;
        }
        return true;
    }

    // Pro+ only: Client portal access
    public function canAccessClientPortal(): bool
    {
        return $this->isPro() || $this->isBusiness();
    }

    // Business only: Custom branding (logo, colors)
    public function canCustomizeBranding(): bool
    {
        return $this->isBusiness();
    }

    // Business only: API access
    public function canAccessApi(): bool
    {
        return $this->isBusiness();
    }

    // All plans: PDF export
    public function canExportPdf(): bool
    {
        return true; // Available for all plans
    }

    public function incrementInvoiceCount(): void
    {
        $this->increment('invoice_count');
    }

    public function getRemainingInvoicesAttribute(): int
    {
        if (!$this->isFree()) {
            return PHP_INT_MAX;
        }
        return max(0, 3 - $this->invoice_count);
    }

    public function getSubscriptionLabelAttribute(): string
    {
        return match ($this->subscription_plan) {
            'free' => 'Nemokamas',
            'pro' => 'Pro',
            'business' => 'Business',
            default => 'Nemokamas',
        };
    }

    // Feature limits summary
    public function getFeatureLimitsAttribute(): array
    {
        return [
            'invoices_per_month' => $this->isFree() ? 3 : 'Neribota',
            'pdf_export' => true,
            'client_portal' => $this->canAccessClientPortal(),
            'custom_branding' => $this->canCustomizeBranding(),
            'api_access' => $this->canAccessApi(),
        ];
    }
}
