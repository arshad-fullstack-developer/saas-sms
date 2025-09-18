<?php

namespace App\Services;

use App\Models\Landlord\Tenant;
use Illuminate\Support\Facades\Config;
use Spatie\Multitenancy\Tasks\SwitchTenantTask;
use Spatie\Multitenancy\Contracts\IsTenant;

class SwitchTenantDatabaseTask implements SwitchTenantTask
{
    public function makeCurrent(IsTenant $tenant): void
    {
        $this->setTenantConnection($tenant);
    }

    public function forgetCurrent(): void
    {
        // Reset to default connection
        Config::set('database.default', 'mysql');
    }

    /**
     * Set the tenant database connection configuration
     */
    private function setTenantConnection(IsTenant $tenant): void
    {
        $databaseName = $tenant->databaseName();
        
        // If databaseName() returns a full path, extract just the filename
        if (str_contains($databaseName, '/') || str_contains($databaseName, '\\')) {
            $databaseName = basename($databaseName);
        }
        
        // Remove .sqlite extension if it exists
        $databaseName = str_replace('.sqlite', '', $databaseName);
        
        $databasePath = database_path("tenants/{$databaseName}.sqlite");
        
        // Ensure the tenants directory exists
        $tenantsDir = database_path('tenants');
        if (!is_dir($tenantsDir)) {
            mkdir($tenantsDir, 0755, true);
        }
        
        // Create the SQLite database file if it doesn't exist
        if (!file_exists($databasePath)) {
            touch($databasePath);
        }
        
        Config::set('database.connections.tenant', [
            'driver' => 'sqlite',
            'database' => $databasePath,
            'prefix' => '',
            'foreign_key_constraints' => true,
        ]);

        // Set tenant connection as default
        Config::set('database.default', 'tenant');
    }
}
