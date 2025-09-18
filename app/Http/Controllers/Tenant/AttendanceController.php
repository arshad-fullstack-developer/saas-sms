<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Tenant\Attendance;
use App\Models\Tenant\Student;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $tenant = $request->attributes->get('tenant');
        $today = now()->toDateString();

        $attendances = Attendance::with('student')
            ->whereDate('attendance_date', $today)
            ->orderByDesc('id')
            ->paginate(20)
            ->through(function ($a) {
                return [
                    'id' => $a->id,
                    'student' => [
                        'id' => $a->student->id,
                        'student_id' => $a->student->student_id,
                        'full_name' => $a->student->full_name ?? trim(($a->student->first_name ?? '') . ' ' . ($a->student->last_name ?? '')),
                        'photo' => $a->student->photo,
                    ],
                    'status' => $a->status,
                    'attendance_date' => $a->attendance_date->toDateString(),
                    'scanned_at' => optional($a->scanned_at)->toDateTimeString(),
                ];
            });

        return Inertia::render('Tenant/Attendance/Index', [
            'attendances' => $attendances,
            'currentDomain' => $tenant?->domain,
            'today' => $today,
        ]);
    }

    public function scan(Request $request)
    {
        $tenant = $request->attributes->get('tenant');

        return Inertia::render('Tenant/Attendance/Scan', [
            'currentDomain' => $tenant?->domain,
        ]);
    }

    public function storeScan(Request $request)
    {
        $tenant = $request->attributes->get('tenant');

        $request->validate([
            'payload' => 'required|string',
        ]);

        $raw = $request->string('payload');
        $data = null;

        // Try JSON first (our IdCard emits JSON)
        try {
            $decoded = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
            if (is_array($decoded)) {
                $data = $decoded;
            }
        } catch (\Throwable $e) {
            // Fallback: try base64 with pattern STU-<id>-<date>-<ts>
            $plain = base64_decode($raw, true);
            if ($plain) {
                $parts = explode('-', $plain);
                if (count($parts) >= 3 && $parts[0] === 'STU') {
                    $data = [
                        'student_id' => (int) $parts[1],
                        'date' => $parts[2],
                    ];
                }
            }
        }

        if (!$data) {
            return back()->withErrors(['payload' => 'Invalid QR payload']);
        }

        // Resolve student by either unique student_id or numeric id
        $student = null;
        if (!empty($data['student_id'])) {
            $student = Student::where('student_id', $data['student_id'])->first();
            if (!$student && is_numeric($data['student_id'])) {
                $student = Student::find((int) $data['student_id']);
            }
        }

        if (!$student) {
            return back()->withErrors(['payload' => 'Student not found in this school']);
        }

        $date = $data['date'] ?? now()->toDateString();
        $status = $data['status'] ?? 'present';

        $attendance = Attendance::updateOrCreate(
            [
                'student_id' => $student->id,
                'attendance_date' => $date,
            ],
            [
                'status' => $status,
                'scanned_at' => now(),
                'meta' => [
                    'tenant_domain' => $data['tenant_domain'] ?? $tenant?->domain,
                    'scanner_user_id' => Auth::id(),
                    'raw' => $raw,
                ],
                'created_by' => Auth::id(),
            ]
        );

        return redirect()->route('tenant.attendance.index', ['domain' => $tenant->domain])
            ->with('success', 'Attendance recorded for ' . ($student->full_name ?? ($student->first_name . ' ' . $student->last_name)) . ' on ' . $attendance->attendance_date->toDateString());
    }
}
