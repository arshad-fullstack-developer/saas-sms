<?php

namespace Database\Seeders\Tenant;

use Illuminate\Database\Seeder;
use App\Models\Tenant\Student;
use App\Models\Tenant\ClassRoom;
use App\Models\Tenant\Subject;
use App\Models\Tenant\Guardian;
use App\Models\Tenant\FeeStructure;
use App\Models\Tenant\Exam;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class TenantDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample classes
        $classes = [
            ['name' => 'Class 1A', 'section' => 'A', 'capacity' => 30],
            ['name' => 'Class 1B', 'section' => 'B', 'capacity' => 30],
            ['name' => 'Class 2A', 'section' => 'A', 'capacity' => 30],
            ['name' => 'Class 2B', 'section' => 'B', 'capacity' => 30],
            ['name' => 'Class 3A', 'section' => 'A', 'capacity' => 30],
        ];

        $createdClasses = [];
        foreach ($classes as $classData) {
            $createdClasses[] = ClassRoom::create([
                'name' => $classData['name'],
                'section' => $classData['section'],
                'capacity' => $classData['capacity'],
                'status' => 'active',
                'tenant_id' => 1, // This will be set dynamically based on the tenant
            ]);
        }

        // Create sample subjects
        $subjects = [
            ['name' => 'Mathematics', 'code' => 'MATH', 'description' => 'Mathematics subject'],
            ['name' => 'English', 'code' => 'ENG', 'description' => 'English Language'],
            ['name' => 'Science', 'code' => 'SCI', 'description' => 'General Science'],
            ['name' => 'Social Studies', 'code' => 'SS', 'description' => 'Social Studies'],
            ['name' => 'Computer Science', 'code' => 'CS', 'description' => 'Computer Science'],
        ];

        $createdSubjects = [];
        foreach ($subjects as $subjectData) {
            $createdSubjects[] = Subject::create([
                'name' => $subjectData['name'],
                'code' => $subjectData['code'],
                'description' => $subjectData['description'],
                'tenant_id' => 1, // This will be set dynamically based on the tenant
            ]);
        }

        // Call the TeacherSeeder to create comprehensive teacher data
        $this->call(TeacherSeeder::class);
        
        // Get the created teachers for class assignments
        $createdTeachers = User::where('role', 'teacher')
            ->where('tenant_id', 1)
            ->take(3)
            ->get()
            ->toArray();

        // Assign teachers to classes
        if (count($createdClasses) > 0 && count($createdTeachers) > 0) {
            $createdClasses[0]->update(['teacher_id' => $createdTeachers[0]->id]);
            $createdClasses[1]->update(['teacher_id' => $createdTeachers[1]->id]);
            $createdClasses[2]->update(['teacher_id' => $createdTeachers[2]->id]);
        }

        // Create sample guardians
        $guardians = [
            ['name' => 'Robert Brown', 'email' => 'robert.brown@email.com', 'phone' => '+1234567893', 'relationship' => 'Father'],
            ['name' => 'Lisa Davis', 'email' => 'lisa.davis@email.com', 'phone' => '+1234567894', 'relationship' => 'Mother'],
            ['name' => 'David Miller', 'email' => 'david.miller@email.com', 'phone' => '+1234567895', 'relationship' => 'Father'],
        ];

        $createdGuardians = [];
        foreach ($guardians as $guardianData) {
            $createdGuardians[] = Guardian::create([
                'name' => $guardianData['name'],
                'email' => $guardianData['email'],
                'phone' => $guardianData['phone'],
                'relationship' => $guardianData['relationship'],
                'tenant_id' => 1, // This will be set dynamically based on the tenant
            ]);
        }

        // Create sample students
        $students = [
            ['name' => 'Alice Brown', 'email' => 'alice.brown@student.com', 'phone' => '+1234567896', 'guardian_id' => 1, 'class_id' => 1],
            ['name' => 'Bob Davis', 'email' => 'bob.davis@student.com', 'phone' => '+1234567897', 'guardian_id' => 2, 'class_id' => 1],
            ['name' => 'Charlie Miller', 'email' => 'charlie.miller@student.com', 'phone' => '+1234567898', 'guardian_id' => 3, 'class_id' => 2],
            ['name' => 'Diana Wilson', 'email' => 'diana.wilson@student.com', 'phone' => '+1234567899', 'guardian_id' => 1, 'class_id' => 2],
            ['name' => 'Eve Johnson', 'email' => 'eve.johnson@student.com', 'phone' => '+1234567800', 'guardian_id' => 2, 'class_id' => 3],
        ];

        foreach ($students as $studentData) {
            Student::create([
                'name' => $studentData['name'],
                'email' => $studentData['email'],
                'phone' => $studentData['phone'],
                'guardian_id' => $studentData['guardian_id'],
                'class_id' => $studentData['class_id'],
                'admission_number' => 'STU' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT),
                'date_of_birth' => now()->subYears(rand(6, 18))->format('Y-m-d'),
                'address' => 'Sample Address ' . rand(1, 100),
                'status' => 'active',
                'tenant_id' => 1, // This will be set dynamically based on the tenant
            ]);
        }

        // Create sample fee structures
        $feeStructures = [
            ['name' => 'Tuition Fee', 'amount' => 500.00, 'type' => 'monthly', 'description' => 'Monthly tuition fee'],
            ['name' => 'Library Fee', 'amount' => 50.00, 'type' => 'yearly', 'description' => 'Annual library membership fee'],
            ['name' => 'Sports Fee', 'amount' => 100.00, 'type' => 'yearly', 'description' => 'Annual sports activities fee'],
        ];

        foreach ($feeStructures as $feeData) {
            FeeStructure::create([
                'name' => $feeData['name'],
                'amount' => $feeData['amount'],
                'type' => $feeData['type'],
                'description' => $feeData['description'],
                'tenant_id' => 1, // This will be set dynamically based on the tenant
            ]);
        }

        // Create sample exams
        $exams = [
            ['name' => 'Mid Term Exam', 'type' => 'mid_term', 'start_date' => now()->addDays(30), 'end_date' => now()->addDays(35)],
            ['name' => 'Final Exam', 'type' => 'final', 'start_date' => now()->addDays(60), 'end_date' => now()->addDays(65)],
            ['name' => 'Quiz 1', 'type' => 'quiz', 'start_date' => now()->addDays(10), 'end_date' => now()->addDays(10)],
        ];

        foreach ($exams as $examData) {
            Exam::create([
                'name' => $examData['name'],
                'type' => $examData['type'],
                'start_date' => $examData['start_date'],
                'end_date' => $examData['end_date'],
                'tenant_id' => 1, // This will be set dynamically based on the tenant
            ]);
        }

        $this->command->info('Tenant sample data seeded successfully!');
    }
}




