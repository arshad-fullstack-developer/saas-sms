<?php

namespace Database\Seeders\Landlord;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class AppAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create app_admin role if it doesn't exist
        $role = Role::firstOrCreate(['name' => 'app_admin', 'guard_name' => 'web']);

        // Define permissions for app admin
        $permissions = [
            'manage_schools',
            'view_schools',
            'create_schools',
            'edit_schools',
            'delete_schools',
            'suspend_schools',
            'activate_schools',
            'manage_subscriptions',
            'view_subscriptions',
            'create_subscriptions',
            'edit_subscriptions',
            'cancel_subscriptions',
            'manage_payments',
            'view_payments',
            'process_payments',
            'refund_payments',
            'manage_plans',
            'view_plans',
            'create_plans',
            'edit_plans',
            'delete_plans',
            'manage_system_settings',
            'view_analytics',
            'export_data',
            'manage_users',
        ];

        // Create permissions
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Assign all permissions to app_admin role
        $role->syncPermissions($permissions);

        // Create app admin user
        $appAdmin = User::firstOrCreate(
            ['email' => 'admin@schoolsaas.com'],
            [
                'name' => 'App Administrator',
                'password' => Hash::make('admin123'),
                'email_verified_at' => now(),
            ]
        );

        // Assign app_admin role to user
        if (!$appAdmin->hasRole('app_admin')) {
            $appAdmin->assignRole('app_admin');
        }

        $this->command->info('App Admin created successfully!');
        $this->command->info('Email: admin@schoolsaas.com');
        $this->command->info('Password: admin123');
    }
}


namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class AppAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create app_admin role if it doesn't exist
        $role = Role::firstOrCreate(['name' => 'app_admin', 'guard_name' => 'web']);

        // Define permissions for app admin
        $permissions = [
            'manage_schools',
            'view_schools',
            'create_schools',
            'edit_schools',
            'delete_schools',
            'suspend_schools',
            'activate_schools',
            'manage_subscriptions',
            'view_subscriptions',
            'create_subscriptions',
            'edit_subscriptions',
            'cancel_subscriptions',
            'manage_payments',
            'view_payments',
            'process_payments',
            'refund_payments',
            'manage_plans',
            'view_plans',
            'create_plans',
            'edit_plans',
            'delete_plans',
            'manage_system_settings',
            'view_analytics',
            'export_data',
            'manage_users',
        ];

        // Create permissions
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Assign all permissions to app_admin role
        $role->syncPermissions($permissions);

        // Create app admin user
        $appAdmin = User::firstOrCreate(
            ['email' => 'admin@schoolsaas.com'],
            [
                'name' => 'App Administrator',
                'password' => Hash::make('admin123'),
                'email_verified_at' => now(),
            ]
        );

        // Assign app_admin role to user
        if (!$appAdmin->hasRole('app_admin')) {
            $appAdmin->assignRole('app_admin');
        }

        $this->command->info('App Admin created successfully!');
        $this->command->info('Email: admin@schoolsaas.com');
        $this->command->info('Password: admin123');
    }
}



