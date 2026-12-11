<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = User::withRole('teacher')->orderBy('name')->get();

        return view('teachers.index', compact('teachers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        User::createWithRole($data, 'teacher');

        return back()->with('success', 'Teacher added successfully.');
    }

    public function destroy(User $teacher)
    {
        abort_unless($teacher->hasRole('teacher'), 404);

        $teacher->delete();

        return back()->with('success', 'Teacher deleted successfully.');
    }
}