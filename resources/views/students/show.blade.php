@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-0">{{ $student->name }}</h3>
        <small class="text-muted">{{ $student->roll_number }}</small>
    </div>
    <div>
        <a href="{{ route('students.edit', $student) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="{{ route('results.card', $student) }}" class="btn btn-info">
            <i class="bi bi-award"></i> Result Card
        </a>
        <a href="{{ route('students.index') }}" class="btn btn-outline-dark">Back</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-body p-4">
                <h6 class="mb-3">Student Information</h6>
                <dl class="row mb-0">
                    <dt class="col-sm-4">Full Name</dt>
                    <dd class="col-sm-8">{{ $student->name }}</dd>

                    <dt class="col-sm-4">Father Name</dt>
                    <dd class="col-sm-8">{{ $student->father_name }}</dd>

                    <dt class="col-sm-4">Department</dt>
                    <dd class="col-sm-8">{{ $student->department->name }}</dd>

                    <dt class="col-sm-4">Semester</dt>
                    <dd class="col-sm-8">{{ $student->semester }}</dd>

                    <dt class="col-sm-4">Email</dt>
                    <dd class="col-sm-8">{{ $student->email ?? 'No login account' }}</dd>

                    <dt class="col-sm-4">Phone</dt>
                    <dd class="col-sm-8">{{ $student->phone ?? '-' }}</dd>

                    <dt class="col-sm-4">Address</dt>
                    <dd class="col-sm-8">{{ $student->address ?? '-' }}</dd>

                    <dt class="col-sm-4">Status</dt>
                    <dd class="col-sm-8">
                        @if ($student->status === 'active')
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Inactive</span>
                        @endif
                    </dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card">
            <div class="card-body p-4">
                <h6 class="mb-3">Attendance Summary</h6>
                <div class="d-flex justify-content-between mb-1">
                    <span>Attendance</span>
                    <strong>{{ $summary['percentage'] }}%</strong>
                </div>
                <div class="progress mb-3" style="height:10px">
                    <div class="progress-bar" style="width: {{ $summary['percentage'] }}%; background:#dc2626"></div>
                </div>
                <p class="mb-1">Present: <strong>{{ $summary['present'] }}</strong></p>
                <p class="mb-1">Absent: <strong>{{ $summary['absent'] }}</strong></p>
                <p class="mb-1">Leave: <strong>{{ $summary['leave'] }}</strong></p>
                <p class="mb-0 text-muted">Total days recorded: {{ $summary['total'] }}</p>
            </div>
        </div>
    </div>
</div>
@endsection