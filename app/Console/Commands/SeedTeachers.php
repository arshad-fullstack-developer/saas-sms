<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class SeedTeachers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'seed:teachers {--tenant-id=1 : The tenant ID to seed teachers for}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Seed tenant database with teacher data';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $tenantId = $this->option('tenant-id');
        
        $this->info("Seeding teachers for tenant ID: {$tenantId}");
        
        // Set the tenant context
        config(['database.connections.tenant.database' => "tenant_{$tenantId}"]);
        
        Artisan::call('db:seed', [
            '--class' => 'Database\\Seeders\\Tenant\\TeacherSeeder',
            '--database' => 'tenant'
        ]);
        
        $this->info('Teachers seeded successfully!');
    }
}


