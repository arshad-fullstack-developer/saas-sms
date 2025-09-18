<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class TeacherController extends Controller
{
    /**
     * Display a listing of teachers
     */
    public function index(Request $request)
    {
        $tenant = $request->attributes->get('tenant');
        if (!$tenant) {
            abort(404, 'Tenant not found');
        }

        $user = Auth::user();
        $teachers = User::where('tenant_id', $user->tenant_id)
            ->where('role', 'teacher')
            ->orderBy('name')
            ->get();

        return Inertia::render('Tenant/Teachers/Index', [
            'teachers' => $teachers,
            'currentDomain' => $tenant->domain,
        ]);
    }

    /**
     * Show the form for creating a new teacher
     */
    public function create(Request $request)
    {
        $tenant = $request->attributes->get('tenant');
        if (!$tenant) {
            abort(404, 'Tenant not found');
        }
        
        return Inertia::render('Tenant/Teachers/Create', [
            'currentDomain' => $tenant->domain,
        ]);
    }

    /**
     * Store a newly created teacher
     */
    public function store(Request $request)
    {
        $tenant = $request->attributes->get('tenant');
        if (!$tenant) {
            abort(404, 'Tenant not found');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
            'subjects' => 'nullable|string|max:255',
            'department' => 'nullable|string|max:255',
            'experience' => 'nullable|integer|min:0',
            'qualification' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:500',
            'is_active' => 'boolean',
        ]);

        $user = Auth::user();
        
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => bcrypt($request->password),
            'subjects' => $request->subjects,
            'department' => $request->department,
            'experience' => $request->experience,
            'qualification' => $request->qualification,
            'address' => $request->address,
            'is_active' => $request->get('is_active', true),
            'tenant_id' => $user->tenant_id,
            'role' => 'teacher',
        ]);

        return redirect()->route('tenant.teachers.index', ['domain' => $tenant->domain])
            ->with('success', 'Teacher created successfully!');
    }

    /**
     * Display the specified teacher
     */
    public function show(Request $request)
    {
        $tenant = $request->attributes->get('tenant');
        if (!$tenant) {
            abort(404, 'Tenant not found');
        }

        $user = Auth::user();
        $teacher = User::where('id', $request->route('teacher'))
            ->where('tenant_id', $user->tenant_id)
            ->where('role', 'teacher')
            ->firstOrFail();

        return Inertia::render('Tenant/Teachers/Show', [
            'teacher' => $teacher,
            'currentDomain' => $tenant->domain,
        ]);
    }

    /**
     * Show the form for editing the specified teacher
     */
    public function edit(Request $request)
    {
        $tenant = $request->attributes->get('tenant');
        if (!$tenant) {
            abort(404, 'Tenant not found');
        }

        $user = Auth::user();
        $teacher = User::where('id', $request->route('teacher'))
            ->where('tenant_id', $user->tenant_id)
            ->where('role', 'teacher')
            ->firstOrFail();

        return Inertia::render('Tenant/Teachers/Edit', [
            'teacher' => $teacher,
            'currentDomain' => $tenant->domain,
        ]);
    }

    /**
     * Update the specified teacher
     */
    public function update(Request $request)
    {
        $tenant = $request->attributes->get('tenant');
        if (!$tenant) {
            abort(404, 'Tenant not found');
        }

        $user = Auth::user();
        $teacher = User::where('id', $request->route('teacher'))
            ->where('tenant_id', $user->tenant_id)
            ->where('role', 'teacher')
            ->firstOrFail();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $teacher->id,
            'phone' => 'nullable|string|max:20',
            'subjects' => 'nullable|string|max:255',
            'department' => 'nullable|string|max:255',
            'experience' => 'nullable|integer|min:0',
            'qualification' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:500',
            'is_active' => 'boolean',
        ]);

        $teacher->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'subjects' => $request->subjects,
            'department' => $request->department,
            'experience' => $request->experience,
            'qualification' => $request->qualification,
            'address' => $request->address,
            'is_active' => $request->get('is_active', true),
        ]);

        return redirect()->route('tenant.teachers.show', ['domain' => $tenant->domain, 'teacher' => $teacher->id])
            ->with('success', 'Teacher updated successfully!');
    }

    /**
     * Remove the specified teacher
     */
    public function destroy(Request $request)
    {
        $tenant = $request->attributes->get('tenant');
        if (!$tenant) {
            abort(404, 'Tenant not found');
        }

        $user = Auth::user();
        $teacher = User::where('id', $request->route('teacher'))
            ->where('tenant_id', $user->tenant_id)
            ->where('role', 'teacher')
            ->firstOrFail();

        $teacher->delete();

        return redirect()->route('tenant.teachers.index', ['domain' => $tenant->domain])
            ->with('success', 'Teacher deleted successfully!');
    }
}
