<?php

namespace App\Services;

use App\Models\Landlord\Tenant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;

class TenantDatabaseService
{
    /**
     * Create a new database for a tenant
     */
    public function createDatabase(Tenant $tenant): bool
    {
        try {
            $databasePath = $this->generateDatabasePath($tenant);
            
            // Create the SQLite database file
            $this->createSQLiteDatabase($databasePath);
            
            // Update tenant with database path
            $tenant->update(['database' => $databasePath]);
            
            // Run migrations for the tenant database
            $this->runMigrations($tenant);
            
            return true;
        } catch (\Exception $e) {
            \Log::error("Failed to create database for tenant {$tenant->id}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Generate a unique database path for the tenant
     */
    private function generateDatabasePath(Tenant $tenant): string
    {
        $baseName = Str::slug($tenant->name, '_');
        $fileName = "tenant_{$baseName}_{$tenant->id}.sqlite";
        
        // Ensure filename doesn't exceed filesystem limits
        if (strlen($fileName) > 200) {
            $fileName = "tenant_{$tenant->id}_" . Str::random(8) . ".sqlite";
        }
        
        return database_path("tenants/{$fileName}");
    }

    /**
     * Create SQLite database file
     */
    private function createSQLiteDatabase(string $databasePath): void
    {
        // Ensure the tenants directory exists
        $directory = dirname($databasePath);
        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }
        
        // Create the SQLite database file
        if (!file_exists($databasePath)) {
            touch($databasePath);
        }
    }

    /**
     * Run migrations for a tenant's database
     */
    public function runMigrations(Tenant $tenant): bool
    {
        try {
            // Set the tenant database connection
            $this->setTenantConnection($tenant);
            
            // Run tenant-specific migrations using the tenant connection
            Artisan::call('migrate', [
                '--path' => 'database/migrations/tenant',
                '--database' => 'tenant',
                '--force' => true,
            ]);
            
            return true;
        } catch (\Exception $e) {
            \Log::error("Failed to run migrations for tenant {$tenant->id}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Set the tenant database connection configuration
     */
    public function setTenantConnection(Tenant $tenant): void
    {
        $databasePath = $tenant->databaseName();
        
        Config::set('database.connections.tenant', [
            'driver' => 'sqlite',
            'url' => env('DATABASE_URL'),
            'database' => $databasePath,
            'prefix' => '',
            'foreign_key_constraints' => env('DB_FOREIGN_KEYS', true),
        ]);
    }

    /**
     * Drop a tenant's database
     */
    public function dropDatabase(Tenant $tenant): bool
    {
        try {
            if ($tenant->database && file_exists($tenant->database)) {
                unlink($tenant->database);
                return true;
            }
            return false;
        } catch (\Exception $e) {
            \Log::error("Failed to drop database for tenant {$tenant->id}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Check if a tenant's database exists
     */
    public function databaseExists(Tenant $tenant): bool
    {
        try {
            $databasePath = $tenant->databaseName();
            return file_exists($databasePath);
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Create initial data for a tenant (admin user, site settings, etc.)
     */
    public function createInitialData(Tenant $tenant, array $adminData): bool
    {
        try {
            $this->setTenantConnection($tenant);
            
            // Create admin user in tenant database using tenant connection
            $adminUser = \App\Models\Tenant\User::on('tenant')->create([
                'name' => $adminData['name'],
                'email' => $adminData['email'],
                'password' => bcrypt($adminData['password']),
                'email_verified_at' => now(),
            ]);
            
            // Run tenant role seeder
            Artisan::call('db:seed', [
                '--class' => 'Database\\Seeders\\Tenant\\TenantRoleSeeder',
                '--database' => 'tenant',
                '--force' => true,
            ]);
            
            // Assign admin role
            $adminUser->assignRole('admin');
            
            // Create site settings
            \App\Models\Tenant\SiteSetting::on('tenant')->create([
                'site_title' => $tenant->name,
                'site_description' => 'School Management System',
                'site_logo' => null,
                'primary_color' => '#8B5CF6', // Default purple
            ]);
            
            return true;
        } catch (\Exception $e) {
            \Log::error("Failed to create initial data for tenant {$tenant->id}: " . $e->getMessage());
            return false;
        }
    }
}
