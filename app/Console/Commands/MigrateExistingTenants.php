<?php

namespace App\Console\Commands;

use App\Models\Landlord\Tenant;
use App\Services\TenantDatabaseService;
use Illuminate\Console\Command;

class MigrateExistingTenants extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tenants:migrate-existing {--force : Force migration without confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create separate databases for existing tenants';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $tenants = Tenant::whereNull('database')->get();
        
        if ($tenants->isEmpty()) {
            $this->info('No tenants found that need database migration.');
            return;
        }

        $this->info("Found {$tenants->count()} tenants that need database migration:");
        
        foreach ($tenants as $tenant) {
            $this->line("- {$tenant->name} (Domain: {$tenant->domain})");
        }

        if (!$this->option('force')) {
            if (!$this->confirm('Do you want to proceed with creating separate databases for these tenants?')) {
                $this->info('Migration cancelled.');
                return;
            }
        }

        $tenantDatabaseService = new TenantDatabaseService();
        $successCount = 0;
        $errorCount = 0;

        foreach ($tenants as $tenant) {
            $this->info("Creating database for tenant: {$tenant->name}");
            
            try {
                if ($tenantDatabaseService->createDatabase($tenant)) {
                    $this->info("✅ Database created successfully for {$tenant->name}");
                    $successCount++;
                } else {
                    $this->error("❌ Failed to create database for {$tenant->name}");
                    $errorCount++;
                }
            } catch (\Exception $e) {
                $this->error("❌ Error creating database for {$tenant->name}: " . $e->getMessage());
                $errorCount++;
            }
        }

        $this->info("\nMigration completed:");
        $this->info("✅ Successfully migrated: {$successCount} tenants");
        if ($errorCount > 0) {
            $this->error("❌ Failed to migrate: {$errorCount} tenants");
        }
    }
}
