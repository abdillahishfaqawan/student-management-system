<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $students = Student::with('department')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('roll_number', 'like', "%{$search}%");
                });
            })
            ->orderBy('roll_number')
            ->paginate(10)
            ->withQueryString();

        return view('students.index', compact('students', 'search'));
    }

    public function create()
    {
        return $this->form(new Student);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        $account = $request->validate([
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        DB::transaction(function () use ($data, $account) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $account['email'],
                'password' => $account['password'],
                'role' => 'student',
            ]);

            Student::create($data + ['user_id' => $user->id]);
        });

        return redirect()->route('students.index')->with('success', 'Student add ho gaya.');
    }

    public function edit(Student $student)
    {
        return $this->form($student);
    }

    public function update(Request $request, Student $student)
    {
        $data = $this->validated($request, $student);
        $user = $student->user;

        $account = $request->validate([
            'email' => [$user ? 'required' : 'nullable', 'email', Rule::unique('users', 'email')->ignore($user)],
            'password' => [$user ? 'nullable' : 'required_with:email', 'string', 'min:8'],
        ]);

        DB::transaction(function () use ($student, $user, $data, $account) {
            if ($user) {
                $user->name = $data['name'];
                $user->email = $account['email'];

                if (! empty($account['password'])) {
                    $user->password = $account['password'];
                }

                $user->save();
            } elseif (! empty($account['email'])) {
                $newUser = User::create([
                    'name' => $data['name'],
                    'email' => $account['email'],
                    'password' => $account['password'],
                    'role' => 'student',
                ]);

                $data['user_id'] = $newUser->id;
            }

            $student->update($data);
        });

        return redirect()->route('students.index')->with('success', 'Student update ho gaya.');
    }

    public function destroy(Student $student)
    {
        DB::transaction(function () use ($student) {
            $user = $student->user;
            $student->delete();
            $user?->delete();
        });

        return redirect()->route('students.index')->with('success', 'Student delete ho gaya.');
    }

    private function form(Student $student)
    {
        $departments = Department::orderBy('name')->get();

        return view('students.form', compact('student', 'departments'));
    }

    private function validated(Request $request, ?Student $student = null): array
    {
        return $request->validate([
            'department_id' => ['required', 'exists:departments,id'],
            'roll_number' => ['required', 'string', 'max:30', Rule::unique('students')->ignore($student)],
            'name' => ['required', 'string', 'max:255'],
            'father_name' => ['required', 'string', 'max:255'],
            'semester' => ['required', 'integer', 'between:1,8'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
        ]);
    }
}