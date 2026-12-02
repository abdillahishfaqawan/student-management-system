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
            'teachers' => User::where('role', 'teacher')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        Subject::create($request->validate([
            'department_id' => ['required', 'exists:departments,id'],
            'teacher_id' => ['nullable', Rule::exists('users', 'id')->where('role', 'teacher')],
            'code' => ['required', 'max:20', 'unique:subjects'],
            'name' => ['required', 'max:255'],
            'semester' => ['required', 'integer', 'between:1,8'],
            'credit_hours' => ['required', 'integer', 'between:1,6'],
        ]));

        return back()->with('success', 'Subject add ho gaya.');
    }

    public function update(Request $request, Subject $subject)
    {
        $data = $request->validate([
            'teacher_id' => ['nullable', Rule::exists('users', 'id')->where('role', 'teacher')],
        ]);

        $subject->update($data);

        return back()->with('success', 'Teacher update ho gaya.');
    }

    public function destroy(Subject $subject)
    {
        $subject->delete();

        return back()->with('success', 'Subject delete ho gaya.');
    }
}