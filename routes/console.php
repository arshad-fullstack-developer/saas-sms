<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Register custom commands
Artisan::command('tenants:migrate-existing {--force : Force migration without confirmation}', function () {
    $this->call(\App\Console\Commands\MigrateExistingTenants::class, [
        '--force' => $this->option('force')
    ]);
})->purpose('Create separate databases for existing tenants');

Artisan::command('schools:truncate-all {--force : Force truncation without confirmation}', function () {
    $this->call(\App\Console\Commands\TruncateAllSchools::class, [
        '--force' => $this->option('force')
    ]);
})->purpose('Truncate all schools and their databases (DESTRUCTIVE)');

Artisan::command('migrate:landlord {--force : Force the operation to run in production}', function () {
    $this->call(\App\Console\Commands\MigrateLandlord::class, [
        '--force' => $this->option('force')
    ]);
})->purpose('Run landlord database migrations');

Artisan::command('migrate:tenant {--force : Force the operation to run in production}', function () {
    $this->call(\App\Console\Commands\MigrateTenant::class, [
        '--force' => $this->option('force')
    ]);
})->purpose('Run tenant database migrations');

Artisan::command('seed:landlord', function () {
    $this->call(\App\Console\Commands\SeedLandlord::class);
})->purpose('Seed landlord database with initial data');

Artisan::command('seed:tenant {--tenant-id=1 : The tenant ID to seed data for}', function () {
    $this->call(\App\Console\Commands\SeedTenant::class, [
        '--tenant-id' => $this->option('tenant-id')
    ]);
})->purpose('Seed tenant database with sample data');
