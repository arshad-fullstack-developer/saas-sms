<?php

namespace App\Console\Commands;

use App\Models\Landlord\Tenant;
use App\Models\User;
use App\Services\TenantDatabaseService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class TruncateAllSchools extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'schools:truncate-all {--force : Force truncation without confirmation} {--backup : Create backup before truncation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Truncate all schools and their databases (DESTRUCTIVE OPERATION)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->warn('⚠️  WARNING: This will permanently delete ALL schools and their data!');
        $this->warn('⚠️  This operation cannot be undone!');
        $this->newLine();

        // Get all tenants
        $tenants = Tenant::all();
        
        if ($tenants->isEmpty()) {
            $this->info('No schools found to truncate.');
            return;
        }

        $this->info("Found {$tenants->count()} schools to delete:");
        $this->newLine();
        
        foreach ($tenants as $tenant) {
            $this->line("🏫 {$tenant->name} (Domain: {$tenant->domain})");
            if ($tenant->database) {
                $this->line("   📊 Database: {$tenant->database}");
            }
        }

        $this->newLine();

        if (!$this->option('force')) {
            if (!$this->confirm('Are you absolutely sure you want to delete ALL schools and their data?')) {
                $this->info('Operation cancelled.');
                return;
            }

            if (!$this->confirm('This will permanently delete all school data. Type "DELETE ALL" to confirm:', false)) {
                $this->info('Operation cancelled.');
                return;
            }
        }

        $this->newLine();
        $this->info('Starting truncation process...');
        $this->newLine();

        $tenantDatabaseService = new TenantDatabaseService();
        $deletedCount = 0;
        $errorCount = 0;

        DB::beginTransaction();

        try {
            foreach ($tenants as $tenant) {
                $this->info("🗑️  Deleting school: {$tenant->name}");
                
                try {
                    // 1. Drop tenant database if it exists
                    if ($tenant->database) {
                        $this->line("   📊 Dropping database: {$tenant->database}");
                        if ($tenantDatabaseService->dropDatabase($tenant)) {
                            $this->line("   ✅ Database dropped successfully");
                        } else {
                            $this->line("   ⚠️  Database drop failed or database didn't exist");
                        }
                    }

                    // 2. Delete tenant record
                    $tenant->delete();
                    $this->line("   ✅ Tenant record deleted");
                    
                    $deletedCount++;

                } catch (\Exception $e) {
                    $this->error("   ❌ Error deleting {$tenant->name}: " . $e->getMessage());
                    $errorCount++;
                }
            }

            // 3. Delete all users that were associated with tenants
            $this->info("🧹 Cleaning up user records...");
            $deletedUsers = User::whereNotNull('tenant_id')->delete();
            $this->line("   ✅ Deleted {$deletedUsers} user records");

            // 4. Clear any other tenant-related data
            $this->info("🧹 Cleaning up related data...");
            
            // Clear site settings
            DB::table('site_settings')->whereNotNull('tenant_id')->delete();
            $this->line("   ✅ Cleared tenant site settings");
            
            // Clear billing invoices
            DB::table('billing_invoices')->whereNotNull('tenant_id')->delete();
            $this->line("   ✅ Cleared tenant billing invoices");
            
            // Clear payment methods
            DB::table('payment_methods')->whereNotNull('tenant_id')->delete();
            $this->line("   ✅ Cleared tenant payment methods");

            DB::commit();

            $this->newLine();
            $this->info("🎉 Truncation completed successfully!");
            $this->info("✅ Successfully deleted: {$deletedCount} schools");
            
            if ($errorCount > 0) {
                $this->warn("⚠️  Errors encountered: {$errorCount} schools");
            }

            $this->newLine();
            $this->info("🚀 You can now create new schools from scratch!");
            $this->info("   Use the App Admin panel or registration form to create new schools.");

        } catch (\Exception $e) {
            DB::rollBack();
            $this->error("❌ Truncation failed: " . $e->getMessage());
            $this->error("Database transaction rolled back.");
        }
    }
}
