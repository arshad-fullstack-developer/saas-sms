<?php

namespace Database\Seeders\Tenant;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class TenantUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create tenant admin user
        $adminUser = User::create([
            'name' => 'Tenant Admin',
            'email' => 'admin@tenant.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'tenant_id' => 1, // This will be set dynamically based on the tenant
            'email_verified_at' => now(),
        ]);

        // Create sample teacher users
        $teachers = [
            ['name' => 'John Smith', 'email' => 'john.smith@tenant.com', 'role' => 'teacher'],
            ['name' => 'Sarah Johnson', 'email' => 'sarah.johnson@tenant.com', 'role' => 'teacher'],
            ['name' => 'Mike Wilson', 'email' => 'mike.wilson@tenant.com', 'role' => 'teacher'],
        ];

        foreach ($teachers as $teacherData) {
            User::create([
                'name' => $teacherData['name'],
                'email' => $teacherData['email'],
                'password' => Hash::make('password'),
                'role' => $teacherData['role'],
                'tenant_id' => 1, // This will be set dynamically based on the tenant
                'email_verified_at' => now(),
            ]);
        }

        // Create sample student users
        $students = [
            ['name' => 'Alice Brown', 'email' => 'alice.brown@tenant.com', 'role' => 'student'],
            ['name' => 'Bob Davis', 'email' => 'bob.davis@tenant.com', 'role' => 'student'],
            ['name' => 'Charlie Miller', 'email' => 'charlie.miller@tenant.com', 'role' => 'student'],
        ];

        foreach ($students as $studentData) {
            User::create([
                'name' => $studentData['name'],
                'email' => $studentData['email'],
                'password' => Hash::make('password'),
                'role' => $studentData['role'],
                'tenant_id' => 1, // This will be set dynamically based on the tenant
                'email_verified_at' => now(),
            ]);
        }

        $this->command->info('Tenant users seeded successfully!');
    }
}









