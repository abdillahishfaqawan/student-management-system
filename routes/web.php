<?php


use Illuminate\Support\Facades\DB;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentPortalController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TeacherController;
use App\Models\Department;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
   Route::get('/dashboard', function () {
    $user = auth()->user();
    $isAdmin = $user->role === 'admin';

    $studentsChart = ['labels' => [], 'data' => []];
    $attendanceChart = ['labels' => [], 'data' => []];

    if ($isAdmin) {
        $departments = Department::withCount('students')->orderBy('name')->get();

        $attendance = DB::table('attendances')
            ->join('students', 'students.id', '=', 'attendances.student_id')
            ->groupBy('students.department_id')
            ->selectRaw("students.department_id, COUNT(*) as total, SUM(attendances.status = 'present') as present")
            ->get()
            ->keyBy('department_id');

        $studentsChart = [
            'labels' => $departments->pluck('code')->all(),
            'data' => $departments->pluck('students_count')->all(),
        ];

        $attendanceChart = [
            'labels' => $departments->pluck('code')->all(),
            'data' => $departments->map(function ($department) use ($attendance) {
                $row = $attendance->get($department->id);

                return $row && $row->total ? round($row->present / $row->total * 100, 1) : null;
            })->all(),
        ];
    }

    return view('dashboard', [
        'totalStudents' => $isAdmin ? Student::count() : 0,
        'totalDepartments' => $isAdmin ? Department::count() : 0,
        'studentsChart' => $studentsChart,
        'attendanceChart' => $attendanceChart,
        'mySubjects' => $user->role === 'teacher'
            ? Subject::with('department')->where('teacher_id', $user->id)->orderBy('code')->get()
            : collect(),
        'myStudent' => $user->role === 'student' ? $user->student?->load('department') : null,
    ]);
})->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('departments', DepartmentController::class)->except('show');
    Route::resource('students', StudentController::class)->except('show');
    Route::resource('subjects', SubjectController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('teachers', TeacherController::class)->only(['index', 'store', 'destroy']);
});

Route::middleware(['auth', 'role:admin,teacher'])->group(function () {
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('/attendance', [AttendanceController::class, 'store'])->name('attendance.store');
    Route::get('/attendance/report', [AttendanceController::class, 'report'])->name('attendance.report');

    Route::get('/results', [ResultController::class, 'index'])->name('results.index');
    Route::post('/results', [ResultController::class, 'store'])->name('results.store');
    Route::get('/results/card/{student}', [ResultController::class, 'card'])->name('results.card');
});

Route::middleware(['auth', 'role:student'])->prefix('my')->group(function () {
    Route::get('/results', [StudentPortalController::class, 'results'])->name('my.results');
    Route::get('/attendance', [StudentPortalController::class, 'attendance'])->name('my.attendance');
});