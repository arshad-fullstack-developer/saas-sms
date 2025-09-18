<?php

namespace Database\Seeders\Landlord;

use Illuminate\Database\Seeder;

class LandlordSeeder extends Seeder
{
    /**
     * Run the landlord database seeds.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            AppAdminSeeder::class,
            SubscriptionPlanSeeder::class,
            BillingDataSeeder::class,
        ]);
    }
}









