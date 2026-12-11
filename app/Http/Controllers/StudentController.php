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
        $status = $request->query('status');

        $students = Student::with('department')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('roll_number', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when(in_array($status, ['active', 'inactive']), fn ($query) => $query->where('status', $status))
            ->orderBy('roll_number')
            ->paginate(10)
            ->withQueryString();

        return view('students.index', compact('students', 'search', 'status'));
    }

    public function create()
    {
        return $this->form(new Student);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        // The student may have registered already: link that account instead of creating a new one
        $existing = $this->findUnlinkedStudentUser($request->input('email'));

        $account = $request->validate([
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($existing)],
            'password' => [$existing ? 'nullable' : 'required', 'string', 'min:8'],
        ]);

        DB::transaction(function () use ($data, $account, $existing) {
            $user = $this->saveAccount($existing, $data['name'], $account);

            Student::create($data + ['user_id' => $user->id, 'email' => $account['email']]);
        });

        return redirect()->route('students.index')->with('success', 'Student added successfully.');
    }

    public function show(Student $student)
    {
        $student->load('department', 'user');

        $counts = $student->attendances()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $summary = [
            'present' => (int) $counts->get('present', 0),
            'absent' => (int) $counts->get('absent', 0),
            'leave' => (int) $counts->get('leave', 0),
        ];
        $summary['total'] = array_sum($summary);
        $summary['percentage'] = $summary['total']
            ? round($summary['present'] / $summary['total'] * 100)
            : 0;

        return view('students.show', compact('student', 'summary'));
    }

    public function edit(Student $student)
    {
        return $this->form($student);
    }

    public function update(Request $request, Student $student)
    {
        $data = $this->validated($request, $student);

        $user = $student->user ?? $this->findUnlinkedStudentUser($request->input('email'));

        $account = $request->validate([
            'email' => [$student->user ? 'required' : 'nullable', 'email', Rule::unique('users', 'email')->ignore($user)],
            'password' => [$user ? 'nullable' : 'required_with:email', 'string', 'min:8'],
        ]);

        DB::transaction(function () use ($student, $user, $data, $account) {
            $data['email'] = $account['email'] ?? null;

            if ($user || ! empty($account['email'])) {
                $data['user_id'] = $this->saveAccount($user, $data['name'], $account)->id;
            }

            $student->update($data);
        });

        return redirect()->route('students.index')->with('success', 'Student updated successfully.');
    }

    // Soft delete: the student goes to the Trash Bin and cannot sign in until restored
    public function destroy(Student $student)
    {
        DB::transaction(function () use ($student) {
            $student->delete();

            $student->user?->roles()->where('slug', 'student')->update(['is_active' => false]);
        });

        return redirect()->route('students.index')->with('success', 'Student moved to the Trash Bin.');
    }

    public function trash()
    {
        $students = Student::onlyTrashed()
            ->with('department')
            ->orderByDesc('deleted_at')
            ->paginate(10);

        return view('students.trash', compact('students'));
    }

    public function restore(int $id)
    {
        $student = Student::onlyTrashed()->findOrFail($id);

        DB::transaction(function () use ($student) {
            $student->restore();

            $student->user?->roles()->where('slug', 'student')->update(['is_active' => true]);
        });

        return redirect()->route('trash.students.index')->with('success', 'Student restored successfully.');
    }

    // Permanent delete: removes the student, the login account and (by cascade) attendance and marks
    public function forceDelete(int $id)
    {
        $student = Student::onlyTrashed()->findOrFail($id);

        DB::transaction(function () use ($student) {
            $user = $student->user;

            $student->forceDelete();
            $user?->delete();
        });

        return redirect()->route('trash.students.index')->with('success', 'Student permanently deleted.');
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
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);
    }

    // A registered student account that is not linked to any student record (trashed ones included)
    private function findUnlinkedStudentUser(?string $email): ?User
    {
        if (! $email) {
            return null;
        }

        return User::where('email', $email)
            ->withRole('student')
            ->whereDoesntHave('student', fn ($query) => $query->withTrashed())
            ->first();
    }

    private function saveAccount(?User $user, string $name, array $account): User
    {
        if (! $user) {
            return User::createWithRole([
                'name' => $name,
                'email' => $account['email'],
                'password' => $account['password'],
            ], 'student');
        }

        $user->name = $name;
        $user->email = $account['email'];

        if (! empty($account['password'])) {
            $user->password = $account['password'];
        }

        $user->save();

        return $user;
    }
}