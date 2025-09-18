<?php

namespace Database\Seeders\Landlord;

use App\Models\Landlord\BillingInvoice;
use App\Models\Landlord\SubscriptionPlan;
use App\Models\Landlord\Tenant;
use Illuminate\Database\Seeder;

class BillingDataSeeder extends Seeder
{
    public function run(): void
    {
        // Get the first tenant and subscription plan
        $tenant = Tenant::first();
        $plan = SubscriptionPlan::first();
        
        if (!$tenant || !$plan) {
            return;
        }

        // Create sample invoices
        $invoices = [
            [
                'tenant_id' => $tenant->id,
                'subscription_plan_id' => $plan->id,
                'invoice_number' => 'INV-' . str_pad(1, 3, '0', STR_PAD_LEFT),
                'amount' => 79.00,
                'currency' => 'USD',
                'status' => 'paid',
                'due_date' => now()->subDays(30),
                'paid_at' => now()->subDays(30),
            ],
            [
                'tenant_id' => $tenant->id,
                'subscription_plan_id' => $plan->id,
                'invoice_number' => 'INV-' . str_pad(2, 3, '0', STR_PAD_LEFT),
                'amount' => 79.00,
                'currency' => 'USD',
                'status' => 'paid',
                'due_date' => now()->subDays(15),
                'paid_at' => now()->subDays(15),
            ],
            [
                'tenant_id' => $tenant->id,
                'subscription_plan_id' => $plan->id,
                'invoice_number' => 'INV-' . str_pad(3, 3, '0', STR_PAD_LEFT),
                'amount' => 79.00,
                'currency' => 'USD',
                'status' => 'pending',
                'due_date' => now()->addDays(15),
            ],
        ];

        foreach ($invoices as $invoiceData) {
            BillingInvoice::updateOrCreate(
                ['invoice_number' => $invoiceData['invoice_number']],
                $invoiceData
            );
        }
    }
}
