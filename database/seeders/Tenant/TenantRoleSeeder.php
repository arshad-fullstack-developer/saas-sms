<?php

namespace Database\Seeders\Tenant;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class TenantRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create roles
        $adminRole = Role::create(['name' => 'admin', 'guard_name' => 'web']);
        $teacherRole = Role::create(['name' => 'teacher', 'guard_name' => 'web']);
        $studentRole = Role::create(['name' => 'student', 'guard_name' => 'web']);

        // Create permissions
        $permissions = [
            'manage_students',
            'manage_teachers',
            'manage_classes',
            'manage_subjects',
            'manage_attendance',
            'manage_exams',
            'manage_fees',
            'view_reports',
            'manage_settings',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission, 'guard_name' => 'web']);
        }

        // Assign permissions to roles
        $adminRole->givePermissionTo($permissions);
        $teacherRole->givePermissionTo([
            'manage_students',
            'manage_attendance',
            'manage_exams',
            'view_reports',
        ]);
        $studentRole->givePermissionTo([
            'view_reports',
        ]);
    }
}









