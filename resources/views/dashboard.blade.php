@extends('layouts.app')

@section('content')
<h3 class="mb-4">Welcome back, {{ auth()->user()->name }}</h3>

@if (auth()->user()->role === 'admin')
    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-5 g-3 mb-4">
        <div class="col">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon" style="background:#18181b"><i class="bi bi-people"></i></div>
                    <div class="ms-3">
                        <div class="text-muted small">Total Students</div>
                        <div class="fs-2 fw-bold lh-1">{{ $totalStudents }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon" style="background:#16a34a"><i class="bi bi-person-check"></i></div>
                    <div class="ms-3">
                        <div class="text-muted small">Active Students</div>
                        <div class="fs-2 fw-bold lh-1">{{ $activeStudents }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon" style="background:#71717a"><i class="bi bi-person-x"></i></div>
                    <div class="ms-3">
                        <div class="text-muted small">Inactive Students</div>
                        <div class="fs-2 fw-bold lh-1">{{ $inactiveStudents }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <a href="{{ route('trash.students.index') }}" class="text-decoration-none text-reset">
                <div class="card h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="stat-icon" style="background:#7f1d1d"><i class="bi bi-trash"></i></div>
                        <div class="ms-3">
                            <div class="text-muted small">Trashed Records</div>
                            <div class="fs-2 fw-bold lh-1">{{ $trashedStudents }}</div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon" style="background:#dc2626"><i class="bi bi-building"></i></div>
                    <div class="ms-3">
                        <div class="text-muted small">Total Departments</div>
                        <div class="fs-2 fw-bold lh-1">{{ $totalDepartments }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-6">
            <div class="card p-3">
                <h6 class="mb-3">Students by Department</h6>
                <canvas id="studentsChart"></canvas>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card p-3">
                <h6 class="mb-3">Attendance by Department (%)</h6>
                <canvas id="attendanceChart"></canvas>
                <small class="text-muted mt-2">Departments with no attendance records yet are not shown.</small>
            </div>
        </div>
    </div>


    <div class="card mt-3">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <strong>Recent Students</strong>
            <a href="{{ route('students.index') }}" class="btn btn-outline-dark btn-sm">View all</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Roll No</th>
                        <th>Name</th>
                        <th>Department</th>
                        <th>Status</th>
                        <th>Added</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentStudents as $student)
                        <tr>
                            <td class="fw-semibold">{{ $student->roll_number }}</td>
                            <td>{{ $student->name }}</td>
                            <td><span class="badge bg-dark">{{ $student->department->code }}</span></td>
                            <td>
                                <span @class([
                                    'badge',
                                    'bg-success' => $student->status === 'active',
                                    'bg-danger' => $student->status !== 'active',
                                ])>{{ ucfirst($student->status) }}</span>
                            </td>
                            <td>{{ $student->created_at->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">No students yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.js"></script>
    <script>
        new Chart(document.getElementById('studentsChart'), {
            type: 'bar',
            data: {
                labels: @json($studentsChart['labels']),
                datasets: [{
                    label: 'Students',
                    data: @json($studentsChart['data']),
                    backgroundColor: '#18181b',
                    borderRadius: 6
                }]
            },
            options: {
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
            }
        });

        new Chart(document.getElementById('attendanceChart'), {
            type: 'bar',
            data: {
                labels: @json($attendanceChart['labels']),
                datasets: [{
                    label: 'Attendance %',
                    data: @json($attendanceChart['data']),
                    backgroundColor: '#dc2626',
                    borderRadius: 6
                }]
            },
            options: {
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, max: 100 } }
            }
        });
    </script>
@elseif (auth()->user()->role === 'teacher')
    <h5 class="mb-3">My Subjects</h5>
    @if ($mySubjects->isEmpty())
        <div class="alert alert-warning">No subjects have been assigned to you yet. Please contact the admin.</div>
    @else
        <table class="table table-bordered">
            <tr><th>Code</th><th>Subject</th><th>Department</th><th>Semester</th></tr>
            @foreach ($mySubjects as $subject)
                <tr>
                    <td>{{ $subject->code }}</td>
                    <td>{{ $subject->name }}</td>
                    <td>{{ $subject->department->code }}</td>
                    <td>{{ $subject->semester }}</td>
                </tr>
            @endforeach
        </table>
    @endif
@else
    @if ($myStudent)
        <div class="card p-4" style="max-width:500px">
            <p class="mb-1"><strong>Roll No:</strong> {{ $myStudent->roll_number }}</p>
            <p class="mb-1"><strong>Department:</strong> {{ $myStudent->department->name }}</p>
            <p class="mb-3"><strong>Semester:</strong> {{ $myStudent->semester }}</p>
            <div>
                <a href="{{ route('my.results') }}" class="btn btn-primary">My Results</a>
                <a href="{{ route('my.attendance') }}" class="btn btn-info">My Attendance</a>
            </div>
        </div>
    @else
        <div class="alert alert-warning">Your student record is not linked yet. Please contact the admin.</div>
    @endif
@endif
@endsection