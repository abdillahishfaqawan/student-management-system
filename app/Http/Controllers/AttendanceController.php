<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Department;
use App\Models\Student;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $departments = Department::orderBy('name')
            ->when($user->role === 'teacher', fn ($q) => $q->whereHas(
                'subjects', fn ($s) => $s->where('teacher_id', $user->id)
            ))
            ->get();

        $departmentId = $request->query('department_id');
        $semester = $request->query('semester');
        $date = $request->query('date', now('Asia/Karachi')->toDateString());

        $students = collect();

        if ($departmentId && $semester) {
            $students = Student::visibleTo($user)
                ->where('department_id', $departmentId)
                ->where('semester', $semester)
                ->with(['attendances' => fn ($q) => $q->where('date', $date)])
                ->orderBy('roll_number')
                ->get();
        }

        return view('attendance.index', compact('departments', 'departmentId', 'semester', 'date', 'students'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'date' => ['required', 'date_format:Y-m-d'],
            'department_id' => ['required', 'exists:departments,id'],
            'semester' => ['required', 'integer', 'between:1,8'],
            'status' => ['required', 'array'],
            'status.*' => ['in:present,absent,leave'],
        ]);

        $students = Student::visibleTo($request->user())
            ->where('department_id', $data['department_id'])
            ->where('semester', $data['semester'])
            ->get();

        foreach ($students as $student) {
            if (isset($data['status'][$student->id])) {
                Attendance::updateOrCreate(
                    ['student_id' => $student->id, 'date' => $data['date']],
                    ['status' => $data['status'][$student->id]]
                );
            }
        }

        return redirect()->route('attendance.index', $request->only('department_id', 'semester', 'date'))
            ->with('success', 'Attendance saved successfully.');
    }

    public function report(Request $request)
    {
        $students = Student::visibleTo($request->user())
            ->with('department')
            ->withCount([
                'attendances as total_count',
                'attendances as present_count' => fn ($q) => $q->where('status', 'present'),
            ])
            ->orderBy('roll_number')
            ->paginate(20);

        return view('attendance.report', compact('students'));
    }
}