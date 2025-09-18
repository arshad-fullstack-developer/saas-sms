<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Tenant\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class SubjectController extends Controller
{
    /**
     * Display a listing of subjects
     */
    public function index(Request $request)
    {
        $tenant = $request->attributes->get('tenant');
        if (!$tenant) {
            abort(404, 'Tenant not found');
        }

        $search = $request->get('search');
        $status = $request->get('status', 'all');

        $query = Subject::query();

        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        $subjects = $query->orderBy('name')
            ->paginate(20);

        // Calculate stats from all subjects (not just paginated ones)
        $stats = [
            'total_subjects' => Subject::count(),
            'active_subjects' => Subject::where('is_active', true)->count(),
            'total_credits' => Subject::sum('credits'),
            'average_credits' => Subject::count() > 0 ? round(Subject::avg('credits'), 1) : 0,
        ];

        return Inertia::render('Tenant/Subjects/Index', [
            'subjects' => $subjects,
            'stats' => $stats,
            'currentDomain' => $tenant->domain,
        ]);
    }

    /**
     * Show the form for creating a new subject
     */
    public function create(Request $request)
    {
        $tenant = $request->attributes->get('tenant');
        if (!$tenant) {
            abort(404, 'Tenant not found');
        }
        
        // Get all active classes for selection
        $classes = \App\Models\Tenant\SchoolClass::active()->orderBy('name')->get();
        
        return Inertia::render('Tenant/Subjects/Create', [
            'classes' => $classes,
            'currentDomain' => $tenant->domain,
        ]);
    }

    /**
     * Store a newly created subject
     */
    public function store(Request $request)
    {
        $tenant = $request->attributes->get('tenant');
        if (!$tenant) {
            abort(404, 'Tenant not found');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:subjects,code',
            'description' => 'required|string|max:1000',
            'credits' => 'required|integer|min:1|max:10',
            'type' => 'required|string|max:50',
            'difficulty_level' => 'required|string|max:20',
            'prerequisites' => 'nullable|string|max:500',
            'department' => 'nullable|string|max:100',
            'instructor' => 'nullable|string|max:100',
            'objectives' => 'nullable|string|max:2000',
            'outline' => 'nullable|string|max:3000',
            'assessment_method' => 'nullable|string|max:50',
            'grading_scale' => 'nullable|string|max:50',
            'passing_grade' => 'nullable|integer|min:0|max:100',
            'max_attempts' => 'nullable|integer|min:1|max:5',
            'is_active' => 'required|boolean',
            'academic_year' => 'nullable|string|max:20',
            'semester' => 'nullable|string|max:20',
            'class_level' => 'nullable|string|max:30',
            'class_ids' => 'nullable|array',
            'class_ids.*' => 'exists:classes,id',
        ]);

        $subject = Subject::create([
            'name' => $request->name,
            'code' => strtoupper($request->code),
            'description' => $request->description,
            'credits' => $request->credits,
            'type' => $request->type,
            'difficulty_level' => $request->difficulty_level,
            'prerequisites' => $request->prerequisites,
            'department' => $request->department,
            'instructor' => $request->instructor,
            'objectives' => $request->objectives,
            'outline' => $request->outline,
            'assessment_method' => $request->assessment_method,
            'grading_scale' => $request->grading_scale,
            'passing_grade' => $request->passing_grade,
            'max_attempts' => $request->max_attempts,
            'is_active' => $request->get('is_active', true),
            'academic_year' => $request->academic_year,
            'semester' => $request->semester,
            'class_level' => $request->class_level,
        ]);

        // Attach classes to the subject if provided
        if ($request->has('class_ids') && is_array($request->class_ids)) {
            $subject->classes()->attach($request->class_ids);
        }

        return redirect()->route('tenant.subjects.index', ['domain' => $tenant->domain])
            ->with('success', 'Subject created successfully!');
    }

    /**
     * Display the specified subject
     */
    public function show(Request $request)
    {
        $tenant = $request->attributes->get('tenant');
        if (!$tenant) {
            abort(404, 'Tenant not found');
        }

        $subject = Subject::where('id', $request->route('subject'))
            ->with(['classes'])
            ->firstOrFail();

        return Inertia::render('Tenant/Subjects/Show', [
            'subject' => $subject,
            'currentDomain' => $tenant->domain,
        ]);
    }

    /**
     * Show the form for editing the specified subject
     */
    public function edit(Request $request)
    {
        $tenant = $request->attributes->get('tenant');
        if (!$tenant) {
            abort(404, 'Tenant not found');
        }

        $subject = Subject::where('id', $request->route('subject'))
            ->firstOrFail();

        return Inertia::render('Tenant/Subjects/Edit', [
            'subject' => $subject,
            'currentDomain' => $tenant->domain,
        ]);
    }

    /**
     * Update the specified subject
     */
    public function update(Request $request)
    {
        $tenant = $request->attributes->get('tenant');
        if (!$tenant) {
            abort(404, 'Tenant not found');
        }

        $subject = Subject::where('id', $request->route('subject'))
            ->firstOrFail();

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:subjects,code,' . $subject->id,
            'description' => 'nullable|string|max:1000',
            'credits' => 'required|integer|min:1|max:10',
            'is_active' => 'boolean',
        ]);

        $subject->update([
            'name' => $request->name,
            'code' => strtoupper($request->code),
            'description' => $request->description,
            'credits' => $request->credits,
            'is_active' => $request->get('is_active', true),
        ]);

        return redirect()->route('tenant.subjects.show', ['domain' => $tenant->domain, 'subject' => $subject->id])
            ->with('success', 'Subject updated successfully!');
    }

    /**
     * Remove the specified subject
     */
    public function destroy(Request $request)
    {
        $tenant = $request->attributes->get('tenant');
        if (!$tenant) {
            abort(404, 'Tenant not found');
        }

        $subject = Subject::where('id', $request->route('subject'))
            ->firstOrFail();

        // Check if subject is being used by any classes
        if ($subject->classes()->count() > 0) {
            return redirect()->route('tenant.subjects.index', ['domain' => $tenant->domain])
                ->with('error', 'Cannot delete subject. It is being used by one or more classes.');
        }

        $subject->delete();

        return redirect()->route('tenant.subjects.index', ['domain' => $tenant->domain])
            ->with('success', 'Subject deleted successfully!');
    }
}

