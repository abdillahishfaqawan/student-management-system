<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::orderBy('name')->paginate(10);

        return view('departments.index', compact('departments'));
    }

    public function create()
    {
        return view('departments.form', ['department' => new Department]);
    }

    public function store(Request $request)
    {
        Department::create($this->validated($request));

        return redirect()->route('departments.index')->with('success', 'Department add ho gaya.');
    }

    public function edit(Department $department)
    {
        return view('departments.form', compact('department'));
    }

    public function update(Request $request, Department $department)
    {
        $department->update($this->validated($request, $department));

        return redirect()->route('departments.index')->with('success', 'Department update ho gaya.');
    }

    public function destroy(Department $department)
{
   if ($department->students()->withTrashed()->exists() || $department->subjects()->exists()) {
        return redirect()->route('departments.index')
            ->with('success', 'Is department mein students hain, delete nahi ho sakta.');
    }

    $department->delete();

    return redirect()->route('departments.index')->with('success', 'Department delete ho gaya.');
}

    private function validated(Request $request, ?Department $department = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:20', Rule::unique('departments')->ignore($department)],
        ]);
    }
}