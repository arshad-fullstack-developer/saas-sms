<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Tenant\SchoolClass;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class ClassController extends Controller
{
    /**
     * Display a listing of classes
     */
    public function index(Request $request)
    {
        $tenant = $request->attributes->get('tenant');
        if (!$tenant) {
            abort(404, 'Tenant not found');
        }

        $search = $request->get('search');
        $status = $request->get('status', 'all');

        $query = SchoolClass::query();

        if ($search) {
            $query->search($search);
        }

        if ($status === 'active') {
            $query->active();
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        $classes = $query->with('students')
            ->orderBy('name')
            ->paginate(20);

        // Get statistics
        $stats = [
            'total_classes' => SchoolClass::count(),
            'active_classes' => SchoolClass::active()->count(),
            'total_capacity' => SchoolClass::sum('capacity'),
            'total_students' => SchoolClass::withCount('students')->get()->sum('students_count'),
        ];


        return Inertia::render('Tenant/Classes/Index', [
            'classes' => $classes,
            'stats' => $stats,
            'filters' => [
                'search' => $search,
                'status' => $status,
            ],
            'currentDomain' => $tenant->domain,
        ]);
    }

    /**
     * Show the form for creating a new class
     */
    public function create(Request $request)
    {
        $tenant = $request->attributes->get('tenant');
        if (!$tenant) {
            abort(404, 'Tenant not found');
        }

        // Get all active subjects for selection
        $subjects = \App\Models\Tenant\Subject::active()->orderBy('name')->get();

        return Inertia::render('Tenant/Classes/Create', [
            'subjects' => $subjects,
            'currentDomain' => $tenant->domain,
        ]);
    }

    /**
     * Store a newly created class
     */
    public function store(Request $request)
    {
        $tenant = $request->attributes->get('tenant');
        if (!$tenant) {
            abort(404, 'Tenant not found');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:classes,code',
            'description' => 'nullable|string',
            'capacity' => 'required|integer|min:1|max:100',
            'room' => 'nullable|string|max:50',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',
            'schedule' => 'nullable|array',
            'is_active' => 'boolean',
            'subject_ids' => 'nullable|array',
            'subject_ids.*' => 'exists:subjects,id',
        ]);

        $class = SchoolClass::create([
            'name' => $request->name,
            'code' => $request->code,
            'description' => $request->description,
            'capacity' => $request->capacity,
            'room' => $request->room,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'schedule' => $request->schedule,
            'is_active' => $request->get('is_active', true),
        ]);

        // Attach subjects to the class if provided
        if ($request->has('subject_ids') && is_array($request->subject_ids)) {
            $class->subjects()->attach($request->subject_ids);
        }

        return redirect()->route('tenant.classes.index', ['domain' => $tenant->domain])
            ->with('success', 'Class created successfully!');
    }

    /**
     * Display the specified class
     */
    public function show(Request $request)
    {
        $tenant = $request->attributes->get('tenant');
        if (!$tenant) {
            abort(404, 'Tenant not found');
        }

        
        $data = SchoolClass::with(['students'])->findOrFail($request->route('class'));
        return Inertia::render('Tenant/Classes/Show', [
            'data' => $data,
            'currentDomain' => $tenant->domain,
        ]);
    }

    /**
     * Show the form for editing the specified class
     */
    public function edit(Request $request)
    {
        $tenant = $request->attributes->get('tenant');
        if (!$tenant) {
            abort(404, 'Tenant not found');
        }

        $data = SchoolClass::findOrFail($request->route('class'));
       // dd($class);
        return Inertia::render('Tenant/Classes/Edit', [
            'data' => $data,
            'currentDomain' => $tenant->domain,
        ]);
    }

    /**
     * Update the specified class
     */
    public function update(Request $request)
    {
        $tenant = $request->attributes->get('tenant');
        if (!$tenant) {
            abort(404, 'Tenant not found');
        }

        $class = SchoolClass::findOrFail($request->route('class'));

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:classes,code,' . $class->id,
            'description' => 'nullable|string',
            'capacity' => 'required|integer|min:1|max:100',
            'room' => 'nullable|string|max:50',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',
            'schedule' => 'nullable|array',
            'is_active' => 'boolean',
        ]);

        $class->update([
            'name' => $request->name,
            'code' => $request->code,
            'description' => $request->description,
            'capacity' => $request->capacity,
            'room' => $request->room,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'schedule' => $request->schedule,
            'is_active' => $request->get('is_active', true),
        ]);

        return redirect()->route('tenant.classes.show', ['domain' => $tenant->domain, 'class' => $class->id])
            ->with('success', 'Class updated successfully!');
    }

    /**
     * Remove the specified class
     */
    public function destroy(Request $request)
    {
        $tenant = $request->attributes->get('tenant');
        if (!$tenant) {
            abort(404, 'Tenant not found');
        }

        $class = SchoolClass::findOrFail($request->route('class'));

        // Check if class has students
        if ($class->students()->count() > 0) {
            return redirect()->back()
                ->with('error', 'Cannot delete class with enrolled students. Please transfer students to another class first.');
        }

        $class->delete();

        return redirect()->route('tenant.classes.index', ['domain' => $tenant->domain])
            ->with('success', 'Class deleted successfully!');
    }
}
