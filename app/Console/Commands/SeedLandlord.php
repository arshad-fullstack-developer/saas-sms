<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class SeedLandlord extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'seed:landlord';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Seed landlord database with initial data';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Seeding landlord database...');
        
        Artisan::call('db:seed', [
            '--class' => 'Database\\Seeders\\Landlord\\LandlordSeeder'
        ]);
        
        $this->info('Landlord database seeded successfully!');
    }
}









