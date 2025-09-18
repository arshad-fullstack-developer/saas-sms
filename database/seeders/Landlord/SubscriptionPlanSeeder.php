<?php

namespace Database\Seeders\Landlord;

use App\Models\Landlord\SubscriptionPlan;
use Illuminate\Database\Seeder;

class SubscriptionPlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Basic',
                'slug' => 'basic',
                'description' => 'Perfect for small schools and organizations',
                'price' => 29.00,
                'billing_cycle' => 'monthly',
                'features' => [
                    'Student Management',
                    'Basic Reporting',
                    'Email Support',
                    '5 Users',
                    '1GB Storage',
                ],
                'max_users' => 5,
                'max_storage_mb' => 1024,
                'max_api_calls' => 1000,
                'is_active' => true,
                'is_popular' => false,
                'sort_order' => 1,
            ],
            [
                'name' => 'Professional',
                'slug' => 'pro',
                'description' => 'Ideal for growing educational institutions',
                'price' => 79.00,
                'billing_cycle' => 'monthly',
                'features' => [
                    'Everything in Basic',
                    'Advanced Analytics',
                    'Custom Reports',
                    'Priority Support',
                    '25 Users',
                    '5GB Storage',
                    'API Access',
                    'Custom Branding',
                ],
                'max_users' => 25,
                'max_storage_mb' => 5120,
                'max_api_calls' => 10000,
                'is_active' => true,
                'is_popular' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Enterprise',
                'slug' => 'enterprise',
                'description' => 'For large institutions with unlimited needs',
                'price' => 199.00,
                'billing_cycle' => 'monthly',
                'features' => [
                    'Everything in Professional',
                    'Unlimited Users',
                    'Unlimited Storage',
                    'Unlimited API Calls',
                    'Dedicated Support',
                    'Custom Integrations',
                    'Advanced Security',
                    'SLA Guarantee',
                ],
                'max_users' => -1, // Unlimited
                'max_storage_mb' => -1, // Unlimited
                'max_api_calls' => -1, // Unlimited
                'is_active' => true,
                'is_popular' => false,
                'sort_order' => 3,
            ],
        ];

        foreach ($plans as $plan) {
            SubscriptionPlan::updateOrCreate(
                ['slug' => $plan['slug']],
                $plan
            );
        }
    }
}
