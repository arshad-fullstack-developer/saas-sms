<?php

namespace App\Models\Landlord;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentMethod extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'stripe_payment_method_id',
        'type',
        'brand',
        'last4',
        'exp_month',
        'exp_year',
        'is_default',
        'metadata',
    ];

    protected $casts = [
        'is_default' => 'boolean',
        'metadata' => 'array',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function getMaskedNumberAttribute(): string
    {
        return '•••• •••• •••• ' . $this->last4;
    }

    public function getExpiryAttribute(): string
    {
        return $this->exp_month . '/' . $this->exp_year;
    }

    public function isExpired(): bool
    {
        return now()->year > $this->exp_year || 
               (now()->year === $this->exp_year && now()->month > $this->exp_month);
    }
}