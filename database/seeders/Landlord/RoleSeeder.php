<?php

namespace Database\Seeders\Landlord;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create roles
        $roles = [
            'super_admin',
            'app_admin', 
            'admin',
            'teacher',
            'student',
            'parent'
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
        }

        // Create permissions
        $permissions = [
            // School management
            'view_schools',
            'create_schools',
            'edit_schools',
            'delete_schools',
            'suspend_schools',
            'activate_schools',
            
            // User management
            'view_users',
            'create_users',
            'edit_users',
            'delete_users',
            'suspend_users',
            'activate_users',
            
            // Student management
            'view_students',
            'create_students',
            'edit_students',
            'delete_students',
            
            // Teacher management
            'view_teachers',
            'create_teachers',
            'edit_teachers',
            'delete_teachers',
            
            // Course management
            'view_courses',
            'create_courses',
            'edit_courses',
            'delete_courses',
            
            // Grade management
            'view_grades',
            'create_grades',
            'edit_grades',
            'delete_grades',
            
            // Attendance management
            'view_attendance',
            'create_attendance',
            'edit_attendance',
            'delete_attendance',
            
            // Reports
            'view_reports',
            'export_reports',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Assign permissions to roles
        $superAdmin = Role::findByName('super_admin');
        $superAdmin->givePermissionTo(Permission::all());

        $appAdmin = Role::findByName('app_admin');
        $appAdmin->givePermissionTo([
            'view_schools',
            'create_schools',
            'edit_schools',
            'delete_schools',
            'suspend_schools',
            'activate_schools',
            'view_reports',
            'export_reports',
        ]);

        $admin = Role::findByName('admin');
        $admin->givePermissionTo([
            'view_users',
            'create_users',
            'edit_users',
            'delete_users',
            'view_students',
            'create_students',
            'edit_students',
            'delete_students',
            'view_teachers',
            'create_teachers',
            'edit_teachers',
            'delete_teachers',
            'view_courses',
            'create_courses',
            'edit_courses',
            'delete_courses',
            'view_grades',
            'create_grades',
            'edit_grades',
            'delete_grades',
            'view_attendance',
            'create_attendance',
            'edit_attendance',
            'delete_attendance',
            'view_reports',
        ]);

        $teacher = Role::findByName('teacher');
        $teacher->givePermissionTo([
            'view_students',
            'edit_students',
            'view_courses',
            'edit_courses',
            'view_grades',
            'create_grades',
            'edit_grades',
            'view_attendance',
            'create_attendance',
            'edit_attendance',
            'view_reports',
        ]);

        $student = Role::findByName('student');
        $student->givePermissionTo([
            'view_courses',
            'view_grades',
            'view_attendance',
        ]);

        $parent = Role::findByName('parent');
        $parent->givePermissionTo([
            'view_students',
            'view_grades',
            'view_attendance',
            'view_reports',
        ]);
    }
}

