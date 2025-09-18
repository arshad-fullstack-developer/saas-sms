<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Landlord\Tenant;
use App\Models\Tenant\SchoolClass;

class SeedTenantClasses extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tenant:seed-classes {domain}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Seed classes for a specific tenant';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $domain = $this->argument('domain');
        
        // Find the tenant
        $tenant = Tenant::where('domain', $domain)->first();
        
        if (!$tenant) {
            $this->error("Tenant with domain '{$domain}' not found.");
            return 1;
        }
        
        $this->info("Found tenant: {$tenant->name} (ID: {$tenant->id})");
        
        // Set the tenant context
        $tenant->makeCurrent();
        
        // Check if classes already exist
        $existingClasses = SchoolClass::count();
        if ($existingClasses > 0) {
            if (!$this->confirm("Found {$existingClasses} existing classes. Do you want to clear them and reseed?")) {
                $this->info('Operation cancelled.');
                return 0;
            }
            SchoolClass::truncate();
            $this->info('Cleared existing classes.');
        }
        
        // Seed the classes
        $this->seedClasses($tenant->id);
        
        $this->info('Classes seeded successfully!');
        return 0;
    }
    
    private function seedClasses($tenantId)
    {
        $classes = [
            // Primary Classes
            [
                'name' => 'Grade 1',
                'section' => 'A',
                'code' => 'G1A',
                'description' => 'First Grade Class A - Basic reading and writing skills',
                'capacity' => 25,
                'room' => 'Room 101',
                'start_time' => '08:00',
                'end_time' => '12:00',
                'schedule' => ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'],
                'is_active' => true,
            ],
            [
                'name' => 'Grade 1',
                'section' => 'B',
                'code' => 'G1B',
                'description' => 'First Grade Class B - Basic reading and writing skills',
                'capacity' => 25,
                'room' => 'Room 102',
                'start_time' => '08:00',
                'end_time' => '12:00',
                'schedule' => ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'],
                'is_active' => true,
            ],
            [
                'name' => 'Grade 2',
                'section' => 'A',
                'code' => 'G2A',
                'description' => 'Second Grade Class A - Advanced reading and basic math',
                'capacity' => 30,
                'room' => 'Room 103',
                'start_time' => '08:00',
                'end_time' => '12:00',
                'schedule' => ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'],
                'is_active' => true,
            ],
            [
                'name' => 'Grade 2',
                'section' => 'B',
                'code' => 'G2B',
                'description' => 'Second Grade Class B - Advanced reading and basic math',
                'capacity' => 30,
                'room' => 'Room 104',
                'start_time' => '08:00',
                'end_time' => '12:00',
                'schedule' => ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'],
                'is_active' => true,
            ],
            [
                'name' => 'Grade 3',
                'section' => 'A',
                'code' => 'G3A',
                'description' => 'Third Grade Class A - Intermediate skills development',
                'capacity' => 30,
                'room' => 'Room 105',
                'start_time' => '08:00',
                'end_time' => '12:00',
                'schedule' => ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'],
                'is_active' => true,
            ],
            [
                'name' => 'Grade 3',
                'section' => 'B',
                'code' => 'G3B',
                'description' => 'Third Grade Class B - Intermediate skills development',
                'capacity' => 30,
                'room' => 'Room 106',
                'start_time' => '08:00',
                'end_time' => '12:00',
                'schedule' => ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'],
                'is_active' => true,
            ],
            [
                'name' => 'Grade 4',
                'section' => 'A',
                'code' => 'G4A',
                'description' => 'Fourth Grade Class A - Advanced elementary education',
                'capacity' => 35,
                'room' => 'Room 107',
                'start_time' => '08:00',
                'end_time' => '12:00',
                'schedule' => ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'],
                'is_active' => true,
            ],
            [
                'name' => 'Grade 4',
                'section' => 'B',
                'code' => 'G4B',
                'description' => 'Fourth Grade Class B - Advanced elementary education',
                'capacity' => 35,
                'room' => 'Room 108',
                'start_time' => '08:00',
                'end_time' => '12:00',
                'schedule' => ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'],
                'is_active' => true,
            ],
            [
                'name' => 'Grade 5',
                'section' => 'A',
                'code' => 'G5A',
                'description' => 'Fifth Grade Class A - Preparation for middle school',
                'capacity' => 35,
                'room' => 'Room 109',
                'start_time' => '08:00',
                'end_time' => '12:00',
                'schedule' => ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'],
                'is_active' => true,
            ],
            [
                'name' => 'Grade 5',
                'section' => 'B',
                'code' => 'G5B',
                'description' => 'Fifth Grade Class B - Preparation for middle school',
                'capacity' => 35,
                'room' => 'Room 110',
                'start_time' => '08:00',
                'end_time' => '12:00',
                'schedule' => ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'],
                'is_active' => true,
            ],
        ];

        foreach ($classes as $classData) {
            SchoolClass::create([
                'name' => $classData['name'],
                'code' => $classData['code'],
                'capacity' => $classData['capacity'],
                'description' => $classData['description'],
                'is_active' => $classData['is_active'],
            ]);
        }
    }
}
