<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Tenant\Student;
use App\Models\Tenant\SchoolClass;
use App\Models\Tenant\Guardian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $tenant = $request->attributes->get('tenant');
        
        if (!$tenant) {
            abort(404, 'Tenant not found');
        }
        
        $query = Student::with(['currentClass', 'guardians']);

        // Search functionality
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Filter by class
        if ($request->filled('class_id')) {
            $query->byClass($request->class_id);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }

        $students = $query->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        // Get class list for filters
        $classes = SchoolClass::active()->get();

        return Inertia::render('Tenant/Students/Index', [
            'students' => $students,
            'classes' => $classes,
            'filters' => $request->only(['search', 'class_id', 'status']),
            'currentDomain' => $tenant->domain,
        ]);
    }

    public function create(Request $request)
    {
        $tenant = $request->attributes->get('tenant');
        
        if (!$tenant) {
            abort(404, 'Tenant not found');
        }
        
        $classes = SchoolClass::get();

        //dd($classes);
        return Inertia::render('Tenant/Students/Create', [
            'classes' => $classes,
            'currentDomain' => $tenant->domain,
        ]);
    }

    public function store(Request $request)
    {
        $tenant = $request->attributes->get('tenant');
        
        if (!$tenant) {
            abort(404, 'Tenant not found');
        }
        
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:students,email',
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'required|date|before:today',
            'gender' => 'required|in:male,female,other',
            'address' => 'required|string',
            'city' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'postal_code' => 'required|string|max:10',
            'country' => 'required|string|max:255',
            'blood_group' => 'nullable|string|max:5',
            'religion' => 'nullable|string|max:255',
            'nationality' => 'required|string|max:255',
            'admission_type' => 'required|in:online,offline',
            'admission_date' => 'required|date',
            'class_id' => 'required|exists:classes,id',
            'notes' => 'nullable|string',
            'photo' => 'nullable|image|max:2048',
            
         
        ]);

        try {
            DB::beginTransaction();

            // Handle photo upload
            if ($request->hasFile('photo')) {
                $photoPath = $request->file('photo')->store('students/photos', 'public');
                $validated['photo'] = $photoPath;
            }

            // Create student
            $student = Student::create($validated);

            // Create guardians if provided
            if (!empty($validated['guardians'])) {
                foreach ($validated['guardians'] as $guardianData) {
                    Guardian::create(array_merge($guardianData, [
                        'student_id' => $student->id,
                    ]));
                }
            }

            DB::commit();

            // Clear cache
            Cache::forget("students_count_tenant_{$tenant->id}");

            return redirect()->route('tenant.students.index', ['domain' => $tenant->domain])
                ->with('success', 'Student registered successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to register student. Please try again.');
        }
    }

    public function show(Request $request)
    {
        $tenant = $request->attributes->get('tenant');
        
        if (!$tenant) {
            abort(404, 'Tenant not found');
        }
        
        // Manually find the student
        $student = Student::findOrFail($request->student);
        
        // Student belongs to current tenant (database isolation)

        // Load basic relationships
        $student->load(['currentClass', 'guardians']);
        
        // Load optional relationships only if tables exist
        if (Schema::hasTable('attendances')) {
            $student->load(['attendances' => function ($query) {
                $query->latest()->limit(30);
            }]);
        }
        
        if (Schema::hasTable('exam_results')) {
            $student->load(['examResults' => function ($query) {
                $query->with('exam', 'subject')->latest()->limit(10);
            }]);
        }
        
        if (Schema::hasTable('fee_collections')) {
            $student->load(['feeCollections' => function ($query) {
                $query->latest()->limit(10);
            }]);
        }

        // Get attendance statistics (only if attendances table exists)
        $attendanceStats = [];
        if (Schema::hasTable('attendances')) {
            $attendanceStats = Cache::remember("student_attendance_{$student->id}", 3600, function () use ($student) {
                return [
                    'total_days' => $student->attendances()->count(),
                    'present_days' => $student->attendances()->present()->count(),
                    'absent_days' => $student->attendances()->absent()->count(),
                    'late_days' => $student->attendances()->late()->count(),
                    'attendance_percentage' => $student->getAttendancePercentage(),
                ];
            });
        }

        return Inertia::render('Tenant/Students/Show', [
            'student' => $student,
            'attendanceStats' => $attendanceStats,
            'currentDomain' => $tenant->domain,
        ]);
    }

    public function edit(Request $request)
    {
        $tenant = $request->attributes->get('tenant');
        
        if (!$tenant) {
            abort(404, 'Tenant not found');
        }
        
        // Manually find the student
        $student = Student::findOrFail($request->student);
        
        $student->load('guardians');
        
        $classes = SchoolClass::active()->get();

        return Inertia::render('Tenant/Students/Edit', [
            'student' => $student,
            'classes' => $classes,
            'currentDomain' => $tenant->domain,
        ]);
    }

    public function update(Request $request)
    {
        $tenant = $request->attributes->get('tenant');
        
        if (!$tenant) {
            abort(404, 'Tenant not found');
        }
        
        // Manually find the student
        $student = Student::findOrFail($request->student);
        
        // Student belongs to current tenant (database isolation)

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => ['nullable', 'email', Rule::unique('students')->ignore($student->id)],
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'required|date|before:today',
            'gender' => 'required|in:male,female,other',
            'address' => 'required|string',
            'city' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'postal_code' => 'required|string|max:10',
            'country' => 'required|string|max:255',
            'blood_group' => 'nullable|string|max:5',
            'religion' => 'nullable|string|max:255',
            'nationality' => 'required|string|max:255',
            'admission_type' => 'required|in:online,offline',
            'admission_date' => 'required|date',
            'class_id' => 'required|exists:classes,id',
            'status' => 'required|in:active,inactive,transferred,graduated',
            'notes' => 'nullable|string',
            'photo' => 'nullable|image|max:2048',
        ]);

        try {
            DB::beginTransaction();

            // Handle photo upload
            if ($request->hasFile('photo')) {
                // Delete old photo
                if ($student->photo) {
                    Storage::disk('public')->delete($student->photo);
                }
                
                $photoPath = $request->file('photo')->store('students/photos', 'public');
                $validated['photo'] = $photoPath;
            }

            $student->update($validated);

            DB::commit();

            // Clear cache
            Cache::forget("student_attendance_{$student->id}");

            return redirect()->route('tenant.students.show', ['domain' => $tenant->domain, 'student' => $student])
                ->with('success', 'Student updated successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to update student. Please try again.');
        }
    }

    public function destroy(Request $request)
    {
        $tenant = $request->attributes->get('tenant');
        
        if (!$tenant) {
            abort(404, 'Tenant not found');
        }
        
        // Manually find the student
        $student = Student::findOrFail($request->student);
        
        // Student belongs to current tenant (database isolation)

        try {
            DB::beginTransaction();

            // Delete photo
            if ($student->photo) {
                Storage::disk('public')->delete($student->photo);
            }

            $student->delete();

            DB::commit();

            // Clear cache
            Cache::forget("students_count_tenant_{$tenant->id}");

        return redirect()->route('tenant.students.index', ['domain' => $tenant->domain])
            ->with('success', 'Student deleted successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to delete student. Please try again.');
        }
    }

    public function idCard(Request $request)
    {
        $tenant = $request->attributes->get('tenant');
        
        if (!$tenant) {
            abort(404, 'Tenant not found');
        }

        $student = Student::findOrFail($request->student);

        // Minimal payload for QR: student unique code + domain
        $qrPayload = base64_encode(json_encode([
            'student_id' => $student->id,
            'code' => $student->student_id ?? (string)$student->id,
            'domain' => $tenant->domain,
        ]));

        return Inertia::render('Tenant/Students/IdCard', [
            'student' => $student,
            'qrPayload' => $qrPayload,
            'currentDomain' => $tenant->domain,
        ]);
    }
}
