<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            // Landlord seeders (run first)
            \Database\Seeders\Landlord\RoleSeeder::class,
            \Database\Seeders\Landlord\AppAdminSeeder::class,
            \Database\Seeders\Landlord\SubscriptionPlanSeeder::class,
            \Database\Seeders\Landlord\BillingDataSeeder::class,
            
            // Tenant seeders (run after landlord setup)
            // Note: Tenant seeders should be run per tenant database
            // \Database\Seeders\Tenant\TenantUserSeeder::class,
            // \Database\Seeders\Tenant\TenantDataSeeder::class,
        ]);
    }
}
