<?php

namespace App\Models\Landlord;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\Multitenancy\Models\Tenant as BaseTenant;

class Tenant extends BaseTenant
{
    use HasFactory;

    protected $connection = 'sqlite';

    protected $fillable = [
        'name',
        'domain',
        'email',
        'phone',
        'address',
        'description',
        'database',
        'plan',
        'subscription_status',
        'trial_ends_at',
        'subscription_ends_at',
    ];

    /**
     * Get the database name for this tenant
     */
    public function databaseName(): string
    {
        return $this->database ?? 'tenant_' . $this->id;
    }

    protected $casts = [
        'trial_ends_at' => 'datetime',
        'subscription_ends_at' => 'datetime',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function siteSettings(): HasOne
    {
        return $this->hasOne(SiteSetting::class);
    }

    public function billingInvoices(): HasMany
    {
        return $this->hasMany(BillingInvoice::class);
    }

    public function paymentMethods(): HasMany
    {
        return $this->hasMany(PaymentMethod::class);
    }

    public function currentPlan(): HasOne
    {
        return $this->hasOne(SubscriptionPlan::class, 'id', 'plan');
    }

    public function isOnTrial(): bool
    {
        return $this->trial_ends_at && $this->trial_ends_at->isFuture();
    }

    public function hasActiveSubscription(): bool
    {
        return $this->subscription_status === 'active' && 
               (!$this->subscription_ends_at || $this->subscription_ends_at->isFuture());
    }

    public function canAccessFeature(string $feature): bool
    {
        if ($this->isOnTrial()) {
            return true;
        }

        if (!$this->hasActiveSubscription()) {
            return false;
        }

        // Define feature limits based on plan
        $limits = [
            'basic' => [
                'users' => 5,
                'storage' => 1024, // MB
                'api_calls' => 1000,
            ],
            'pro' => [
                'users' => 25,
                'storage' => 5120, // MB
                'api_calls' => 10000,
            ],
            'enterprise' => [
                'users' => -1, // Unlimited
                'storage' => -1, // Unlimited
                'api_calls' => -1, // Unlimited
            ],
        ];

        $planLimits = $limits[$this->plan] ?? $limits['basic'];
        
        // Check if feature is unlimited (-1) or within limits
        return $planLimits[$feature] === -1 || $this->getFeatureUsage($feature) < $planLimits[$feature];
    }

    private function getFeatureUsage(string $feature): int
    {
        // Implement usage tracking logic here
        switch ($feature) {
            case 'users':
                return $this->users()->count();
            case 'storage':
                return 0; // Implement storage calculation
            case 'api_calls':
                return 0; // Implement API call tracking
            default:
                return 0;
        }
    }
}

