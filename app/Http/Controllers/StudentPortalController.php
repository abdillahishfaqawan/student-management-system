<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentPortalController extends Controller
{
    public function results(Request $request)
    {
        $student = $request->user()->student;
        abort_unless($student, 404);

        $semesters = $student->resultsBySemester();

        return view('results.card', compact('student', 'semesters'));
    }

    public function attendance(Request $request)
    {
        $student = $request->user()->student;
        abort_unless($student, 404);

        $records = $student->attendances()->orderByDesc('date')->paginate(20);
        $total = $student->attendances()->count();
        $present = $student->attendances()->where('status', 'present')->count();

        return view('portal.attendance', compact('student', 'records', 'total', 'present'));
    }
}