<?php

namespace App\Http\Controllers;

use App\Models\Result;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\Request;

class ResultController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $subjects = Subject::orderBy('code')
            ->when($user->role === 'teacher', fn ($q) => $q->where('teacher_id', $user->id))
            ->get();

        $subject = $subjects->firstWhere('id', (int) $request->query('subject_id'));
        $students = collect();

        if ($subject) {
            $students = Student::where('department_id', $subject->department_id)
                ->where('semester', $subject->semester)
                ->with(['results' => fn ($q) => $q->where('subject_id', $subject->id)])
                ->orderBy('roll_number')
                ->get();
        }

        return view('results.index', compact('subjects', 'subject', 'students'));
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'subject_id' => ['required', 'exists:subjects,id'],
            'marks' => ['required', 'array'],
            'marks.*' => ['nullable', 'integer', 'between:0,100'],
        ]);

        $subject = Subject::findOrFail($data['subject_id']);

        abort_unless(
            $user->role === 'admin' || (int) $subject->teacher_id === (int) $user->id,
            403
        );

        $students = Student::where('department_id', $subject->department_id)
            ->where('semester', $subject->semester)
            ->get();

        foreach ($students as $student) {
            $marks = $data['marks'][$student->id] ?? null;

            if ($marks !== null) {
                Result::updateOrCreate(
                    ['student_id' => $student->id, 'subject_id' => $subject->id],
                    ['marks' => $marks]
                );
            }
        }

        return redirect()->route('results.index', ['subject_id' => $subject->id])
            ->with('success', 'Marks saved successfully.');
    }

    public function card(Request $request, Student $student)
    {
        abort_unless(
            Student::visibleTo($request->user())->whereKey($student->id)->exists(),
            403
        );

        $semesters = $student->resultsBySemester();

        return view('results.card', compact('student', 'semesters'));
    }
}