@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>Attendance</h3>
    <a href="{{ route('attendance.report') }}" class="btn btn-info">Report</a>
</div>

@if ($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-4">
        <select name="department_id" class="form-select" required>
            <option value="">Department</option>
            @foreach ($departments as $department)
                <option value="{{ $department->id }}" @selected($departmentId == $department->id)>{{ $department->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <input type="number" name="semester" min="1" max="8" class="form-control" placeholder="Semester" value="{{ $semester }}" required>
    </div>
    <div class="col-md-3">
        <input type="date" name="date" class="form-control" value="{{ $date }}" required>
    </div>
    <div class="col-md-2">
        <button class="btn btn-secondary w-100">Show</button>
    </div>
</form>

@if ($students->isNotEmpty())
<form method="POST" action="{{ route('attendance.store') }}">
    @csrf
    <input type="hidden" name="department_id" value="{{ $departmentId }}">
    <input type="hidden" name="semester" value="{{ $semester }}">
    <input type="hidden" name="date" value="{{ $date }}">

    <table class="table table-bordered bg-white">
        <tr><th>Roll No</th><th>Name</th><th>Status</th></tr>
        @foreach ($students as $student)
            @php($current = $student->attendances->first()?->status ?? 'present')
            <tr>
                <td>{{ $student->roll_number }}</td>
                <td>{{ $student->name }}</td>
                <td>
                    @foreach (['present', 'absent', 'leave'] as $status)
                        <label class="me-3">
                            <input type="radio" name="status[{{ $student->id }}]" value="{{ $status }}" @checked($current === $status)>
                            {{ ucfirst($status) }}
                        </label>
                    @endforeach
                </td>
            </tr>
        @endforeach
    </table>
    <button class="btn btn-success">Save Attendance</button>
</form>
@elseif ($departmentId)
    <div class="alert alert-warning">Is department aur semester mein koi student nahi.</div>
@endif
@endsection