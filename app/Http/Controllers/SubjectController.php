<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SubjectController extends Controller
{
    public function index()
    {
        return view('subjects.index', [
            'subjects' => Subject::with('department')->orderBy('code')->get(),
            'departments' => Department::orderBy('name')->get(),
            'teachers' => User::withRole('teacher')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        Subject::create($request->validate([
            'department_id' => ['required', 'exists:departments,id'],
            'teacher_id' => $this->teacherRules(),
            'code' => ['required', 'max:20', 'unique:subjects'],
            'name' => ['required', 'max:255'],
            'semester' => ['required', 'integer', 'between:1,8'],
            'credit_hours' => ['required', 'integer', 'between:1,6'],
        ]));

        return back()->with('success', 'Subject added successfully.');
    }

    public function update(Request $request, Subject $subject)
    {
        $subject->update($request->validate([
            'teacher_id' => $this->teacherRules(),
        ]));

        return back()->with('success', 'Teacher updated successfully.');
    }

    public function destroy(Subject $subject)
    {
        $subject->delete();

        return back()->with('success', 'Subject deleted successfully.');
    }

    // The chosen user must have an active teacher role
    private function teacherRules(): array
    {
        return [
            'nullable',
            Rule::exists('user_roles', 'user_id')->where('slug', 'teacher')->where('is_active', true),
        ];
    }
}