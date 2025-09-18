<?php

namespace Database\Seeders\Tenant;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class TeacherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $teachers = [
            [
                'name' => 'Dr. Sarah Johnson',
                'email' => 'sarah.johnson@school.com',
                'phone' => '+1 (555) 123-4567',
                'subjects' => 'Mathematics, Advanced Calculus',
                'department' => 'Mathematics',
                'experience' => 8,
                'qualification' => 'Ph.D. in Mathematics, M.Ed. in Education',
                'address' => '123 Oak Street, Springfield, IL 62701',
                'is_active' => true,
            ],
            [
                'name' => 'Prof. Michael Chen',
                'email' => 'michael.chen@school.com',
                'phone' => '+1 (555) 234-5678',
                'subjects' => 'Physics, Chemistry, Laboratory Sciences',
                'department' => 'Science',
                'experience' => 12,
                'qualification' => 'Ph.D. in Physics, B.Sc. in Chemistry',
                'address' => '456 Pine Avenue, Springfield, IL 62702',
                'is_active' => true,
            ],
            [
                'name' => 'Ms. Emily Rodriguez',
                'email' => 'emily.rodriguez@school.com',
                'phone' => '+1 (555) 345-6789',
                'subjects' => 'English Literature, Creative Writing',
                'department' => 'English',
                'experience' => 6,
                'qualification' => 'M.A. in English Literature, B.Ed.',
                'address' => '789 Maple Drive, Springfield, IL 62703',
                'is_active' => true,
            ],
            [
                'name' => 'Mr. David Thompson',
                'email' => 'david.thompson@school.com',
                'phone' => '+1 (555) 456-7890',
                'subjects' => 'World History, Government, Economics',
                'department' => 'Social Studies',
                'experience' => 10,
                'qualification' => 'M.A. in History, Teaching Certificate',
                'address' => '321 Elm Street, Springfield, IL 62704',
                'is_active' => true,
            ],
            [
                'name' => 'Coach Lisa Martinez',
                'email' => 'lisa.martinez@school.com',
                'phone' => '+1 (555) 567-8901',
                'subjects' => 'Physical Education, Health Sciences',
                'department' => 'Physical Education',
                'experience' => 5,
                'qualification' => 'B.S. in Physical Education, CPR Certified',
                'address' => '654 Cedar Lane, Springfield, IL 62705',
                'is_active' => true,
            ],
            [
                'name' => 'Ms. Jennifer Kim',
                'email' => 'jennifer.kim@school.com',
                'phone' => '+1 (555) 678-9012',
                'subjects' => 'Art, Digital Design, Photography',
                'department' => 'Arts',
                'experience' => 7,
                'qualification' => 'M.F.A. in Fine Arts, B.A. in Art Education',
                'address' => '987 Birch Road, Springfield, IL 62706',
                'is_active' => true,
            ],
            [
                'name' => 'Dr. Robert Wilson',
                'email' => 'robert.wilson@school.com',
                'phone' => '+1 (555) 789-0123',
                'subjects' => 'Computer Science, Programming, Web Development',
                'department' => 'Computer Science',
                'experience' => 15,
                'qualification' => 'Ph.D. in Computer Science, M.S. in Software Engineering',
                'address' => '147 Spruce Street, Springfield, IL 62707',
                'is_active' => true,
            ],
            [
                'name' => 'Ms. Maria Garcia',
                'email' => 'maria.garcia@school.com',
                'phone' => '+1 (555) 890-1234',
                'subjects' => 'Spanish, French, Language Arts',
                'department' => 'Languages',
                'experience' => 9,
                'qualification' => 'M.A. in Spanish Literature, B.A. in French',
                'address' => '258 Willow Way, Springfield, IL 62708',
                'is_active' => true,
            ],
            [
                'name' => 'Mr. James Anderson',
                'email' => 'james.anderson@school.com',
                'phone' => '+1 (555) 901-2345',
                'subjects' => 'Biology, Environmental Science',
                'department' => 'Science',
                'experience' => 11,
                'qualification' => 'M.S. in Biology, Teaching Certificate',
                'address' => '369 Poplar Place, Springfield, IL 62709',
                'is_active' => true,
            ],
            [
                'name' => 'Dr. Amanda Taylor',
                'email' => 'amanda.taylor@school.com',
                'phone' => '+1 (555) 012-3456',
                'subjects' => 'Psychology, Sociology, Human Development',
                'department' => 'Social Studies',
                'experience' => 13,
                'qualification' => 'Ph.D. in Psychology, M.A. in Sociology',
                'address' => '741 Ash Avenue, Springfield, IL 62710',
                'is_active' => true,
            ],
            [
                'name' => 'Mr. Kevin Brown',
                'email' => 'kevin.brown@school.com',
                'phone' => '+1 (555) 123-4567',
                'subjects' => 'Music, Band, Choir',
                'department' => 'Arts',
                'experience' => 4,
                'qualification' => 'B.M. in Music Education, Piano Performance',
                'address' => '852 Hickory Hill, Springfield, IL 62711',
                'is_active' => true,
            ],
            [
                'name' => 'Ms. Rachel Davis',
                'email' => 'rachel.davis@school.com',
                'phone' => '+1 (555) 234-5678',
                'subjects' => 'Algebra, Geometry, Statistics',
                'department' => 'Mathematics',
                'experience' => 6,
                'qualification' => 'M.S. in Mathematics, B.Ed. in Secondary Education',
                'address' => '963 Sycamore Street, Springfield, IL 62712',
                'is_active' => true,
            ],
            [
                'name' => 'Mr. Thomas Lee',
                'email' => 'thomas.lee@school.com',
                'phone' => '+1 (555) 345-6789',
                'subjects' => 'Business Studies, Economics, Entrepreneurship',
                'department' => 'Social Studies',
                'experience' => 8,
                'qualification' => 'M.B.A., B.S. in Business Administration',
                'address' => '159 Walnut Way, Springfield, IL 62713',
                'is_active' => true,
            ],
            [
                'name' => 'Ms. Nicole White',
                'email' => 'nicole.white@school.com',
                'phone' => '+1 (555) 456-7890',
                'subjects' => 'German, International Studies',
                'department' => 'Languages',
                'experience' => 5,
                'qualification' => 'M.A. in German Studies, B.A. in International Relations',
                'address' => '357 Cherry Court, Springfield, IL 62714',
                'is_active' => true,
            ],
            [
                'name' => 'Dr. Christopher Moore',
                'email' => 'christopher.moore@school.com',
                'phone' => '+1 (555) 567-8901',
                'subjects' => 'Advanced Physics, Engineering Principles',
                'department' => 'Science',
                'experience' => 14,
                'qualification' => 'Ph.D. in Physics, M.S. in Engineering',
                'address' => '468 Dogwood Drive, Springfield, IL 62715',
                'is_active' => false, // Inactive teacher for testing
            ],
        ];

        foreach ($teachers as $teacherData) {
            // Check if teacher already exists
            if (User::where('email', $teacherData['email'])->exists()) {
                $this->command->info("Teacher {$teacherData['name']} already exists, skipping...");
                continue;
            }
            
            User::create([
                'name' => $teacherData['name'],
                'email' => $teacherData['email'],
                'phone' => $teacherData['phone'],
                'password' => Hash::make('password123'), // Default password for all teachers
                'subjects' => $teacherData['subjects'],
                'department' => $teacherData['department'],
                'experience' => $teacherData['experience'],
                'qualification' => $teacherData['qualification'],
                'address' => $teacherData['address'],
                'is_active' => $teacherData['is_active'],
                'role' => 'teacher',
                'tenant_id' => $tenantId,
                'email_verified_at' => now(),
            ]);
        }

        $this->command->info('Teachers seeded successfully! Created ' . count($teachers) . ' teachers.');
    }
}
