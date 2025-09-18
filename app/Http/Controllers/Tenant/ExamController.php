<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Tenant\Exam;
use App\Models\Tenant\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class ExamController extends Controller
{
    public function index(Request $request)
    {
        $tenant = $request->attributes->get('tenant');

        $exams = Exam::with('classRoom')
            ->orderByDesc('id')
            ->paginate(20)
            ->through(function ($e) {
                return [
                    'id' => $e->id,
                    'name' => $e->name,
                    'code' => $e->code,
                    'type' => $e->type,
                    'status' => $e->status,
                    'start_date' => optional($e->start_date)->toDateString(),
                    'end_date' => optional($e->end_date)->toDateString(),
                    'class' => $e->classRoom ? [
                        'id' => $e->classRoom->id,
                        'name' => $e->classRoom->name,
                    ] : null,
                ];
            });

        return Inertia::render('Tenant/Exams/Index', [
            'exams' => $exams,
            'currentDomain' => $tenant?->domain,
        ]);
    }

    public function create(Request $request)
    {
        $tenant = $request->attributes->get('tenant');
        $classes = SchoolClass::orderBy('name')->get(['id', 'name']);

        return Inertia::render('Tenant/Exams/Create', [
            'classes' => $classes,
            'currentDomain' => $tenant?->domain,
        ]);
    }

    public function store(Request $request)
    {
        $tenant = $request->attributes->get('tenant');

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:exams,code',
            'description' => 'nullable|string|max:2000',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'type' => 'nullable|string|max:50',
            'status' => 'nullable|string|max:30',
            'total_marks' => 'nullable|integer|min:1|max:1000',
            'passing_marks' => 'nullable|integer|min:0|max:1000',
            'class_id' => 'nullable|exists:classes,id',
        ]);

        $exam = Exam::create(array_merge(
            $data,
            [ 'created_by' => Auth::id() ]
        ));

        return redirect()->route('tenant.exams.index', ['domain' => $tenant->domain])
            ->with('success', 'Exam created successfully.');
    }
}


