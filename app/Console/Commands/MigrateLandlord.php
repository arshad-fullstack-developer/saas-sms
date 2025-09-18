<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class MigrateLandlord extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'migrate:landlord {--force : Force the operation to run in production}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Run landlord database migrations';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🏢 Running Landlord Migrations...');
        $this->newLine();

        $path = database_path('migrations/landlord');
        
        if (!is_dir($path)) {
            $this->error("❌ Landlord migrations directory not found: {$path}");
            return 1;
        }

        $this->info("📁 Migrating from: {$path}");
        $this->newLine();

        try {
            $exitCode = Artisan::call('migrate', [
                '--path' => 'database/migrations/landlord',
                '--force' => $this->option('force'),
            ]);

            if ($exitCode === 0) {
                $this->info('✅ Landlord migrations completed successfully!');
            } else {
                $this->error('❌ Landlord migrations failed!');
            }

            return $exitCode;

        } catch (\Exception $e) {
            $this->error('❌ Error running landlord migrations: ' . $e->getMessage());
            return 1;
        }
    }
}









