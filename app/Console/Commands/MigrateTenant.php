<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class MigrateTenant extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'migrate:tenant {--force : Force the operation to run in production}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Run tenant database migrations';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🏫 Running Tenant Migrations...');
        $this->newLine();

        $path = database_path('migrations/tenant');
        
        if (!is_dir($path)) {
            $this->error("❌ Tenant migrations directory not found: {$path}");
            return 1;
        }

        $this->info("📁 Migrating from: {$path}");
        $this->newLine();

        try {
            $exitCode = Artisan::call('migrate', [
                '--path' => 'database/migrations/tenant',
                '--force' => $this->option('force'),
            ]);

            if ($exitCode === 0) {
                $this->info('✅ Tenant migrations completed successfully!');
            } else {
                $this->error('❌ Tenant migrations failed!');
            }

            return $exitCode;

        } catch (\Exception $e) {
            $this->error('❌ Error running tenant migrations: ' . $e->getMessage());
            return 1;
        }
    }
}









