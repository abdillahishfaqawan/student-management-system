@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-0">Attendance</h3>
        <small class="text-muted">Choose a class and a date, then mark attendance</small>
    </div>
    <a href="{{ route('attendance.report') }}" class="btn btn-info">
        <i class="bi bi-bar-chart"></i> Report
    </a>
</div>

@if ($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Department</label>
                <select name="department_id" class="form-select" required>
                    <option value="">Select department</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}" @selected($departmentId == $department->id)>
                            {{ $department->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Semester</label>
                <input type="number" name="semester" min="1" max="8" class="form-control" placeholder="1 to 8"
                       value="{{ $semester }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Date</label>
                <input type="date" name="date" class="form-control" value="{{ $date }}" required>
            </div>
            <div class="col-md-2">
                <button class="btn btn-dark w-100">Show</button>
            </div>
        </form>
    </div>
</div>

@if ($students->isNotEmpty())
    <form method="POST" action="{{ route('attendance.store') }}">
        @csrf
        <input type="hidden" name="department_id" value="{{ $departmentId }}">
        <input type="hidden" name="semester" value="{{ $semester }}">
        <input type="hidden" name="date" value="{{ $date }}">

        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <strong>{{ $students->count() }} students</strong>
                <button type="button" id="markAllPresent" class="btn btn-outline-dark btn-sm">
                    <i class="bi bi-check2-all"></i> Mark all present
                </button>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Roll No</th>
                            <th>Name</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($students as $student)
                            @php($current = $student->attendances->first()?->status ?? 'present')
                            <tr>
                                <td class="fw-semibold">{{ $student->roll_number }}</td>
                                <td>{{ $student->name }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        @foreach (['present' => 'success', 'absent' => 'danger', 'leave' => 'secondary'] as $status => $color)
                                            <input type="radio" class="btn-check"
                                                   name="status[{{ $student->id }}]"
                                                   id="s{{ $student->id }}-{{ $status }}"
                                                   value="{{ $status }}" @checked($current === $status)>
                                            <label class="btn btn-outline-{{ $color }} btn-sm" for="s{{ $student->id }}-{{ $status }}">
                                                {{ ucfirst($status) }}
                                            </label>
                                        @endforeach
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <button class="btn btn-primary mt-3"><i class="bi bi-check-lg"></i> Save Attendance</button>
    </form>

    <script>
        document.getElementById('markAllPresent').addEventListener('click', function () {
            document.querySelectorAll('input[type="radio"][value="present"]').forEach(function (radio) {
                radio.checked = true;
            });
        });
    </script>
@elseif ($departmentId)
    <div class="alert alert-warning">No students found for this department and semester.</div>
@endif
@endsection