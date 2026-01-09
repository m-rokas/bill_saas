<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BrandingSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'logo_path',
        'primary_color',
        'accent_color',
        'company_name',
        'company_address',
        'company_code',
        'vat_code',
        'bank_name',
        'bank_account',
        'phone',
        'email',
        'website',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo_path ? asset('storage/' . $this->logo_path) : null;
    }
}
