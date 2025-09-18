<?php

namespace App\Models\Landlord;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubscriptionPlan extends Model
{
    use HasFactory;

    protected $connection = 'sqlite';

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'billing_cycle',
        'stripe_price_id',
        'features',
        'max_users',
        'max_storage_mb',
        'max_api_calls',
        'is_active',
        'is_popular',
        'sort_order',
    ];

    protected $casts = [
        'features' => 'array',
        'price' => 'decimal:2',
        'is_active' => 'boolean',
        'is_popular' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopePopular($query)
    {
        return $query->where('is_popular', true);
    }

    public function getFormattedPriceAttribute(): string
    {
        return '$' . number_format($this->price, 2);
    }

    public function getYearlyPriceAttribute(): float
    {
        if ($this->billing_cycle === 'yearly') {
            return $this->price;
        }
        
        return $this->price * 12;
    }

    public function getMonthlyPriceAttribute(): float
    {
        if ($this->billing_cycle === 'monthly') {
            return $this->price;
        }
        
        return $this->price / 12;
    }

    public function hasFeature(string $feature): bool
    {
        return in_array($feature, $this->features ?? []);
    }

    public function getFeatureLimit(string $feature): int
    {
        return match($feature) {
            'users' => $this->max_users,
            'storage' => $this->max_storage_mb,
            'api_calls' => $this->max_api_calls,
            default => 0,
        };
    }

    /**
     * Get tenants that are using this subscription plan
     * This works with the current enum-based plan system
     */
    public function tenants()
    {
        // Map plan names to enum values
        $planMapping = [
            'Basic Plan' => 'basic',
            'Professional Plan' => 'pro', 
            'Enterprise Plan' => 'enterprise',
            'Basic' => 'basic',
            'Professional' => 'pro',
            'Enterprise' => 'enterprise',
        ];
        
        $planEnum = $planMapping[$this->name] ?? 'basic';
        
        return Tenant::where('plan', $planEnum);
    }

    /**
     * Get the count of tenants using this plan
     */
    public function getTenantsCountAttribute()
    {
        return $this->tenants()->count();
    }
}

