@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-0">Attendance Report</h3>
        <small class="text-muted">Attendance percentage of every student (75% or more is green)</small>
    </div>
    <a href="{{ route('attendance.index') }}" class="btn btn-outline-dark">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Roll No</th>
                    <th>Name</th>
                    <th>Department</th>
                    <th>Present</th>
                    <th>Total Days</th>
                    <th>Percentage</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($students as $student)
                    @php($percentage = $student->total_count ? round($student->present_count / $student->total_count * 100) : null)
                    <tr>
                        <td class="fw-semibold">{{ $student->roll_number }}</td>
                        <td>{{ $student->name }}</td>
                        <td><span class="badge bg-dark">{{ $student->department->code }}</span></td>
                        <td>{{ $student->present_count }}</td>
                        <td>{{ $student->total_count }}</td>
                        <td>
                            @if ($percentage === null)
                                <span class="text-muted">-</span>
                            @else
                                <span @class(['badge', 'bg-success' => $percentage >= 75, 'bg-danger' => $percentage < 75])>
                                    {{ $percentage }}%
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">No students to show.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $students->links('pagination::bootstrap-5') }}
</div>
@endsection