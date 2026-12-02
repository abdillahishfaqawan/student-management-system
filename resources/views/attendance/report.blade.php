@extends('layouts.app')

@section('content')
<h3 class="mb-3">Attendance Report</h3>

<table class="table table-bordered bg-white">
    <tr><th>Roll No</th><th>Name</th><th>Department</th><th>Present</th><th>Total Days</th><th>Percentage</th></tr>
    @foreach ($students as $student)
        <tr>
            <td>{{ $student->roll_number }}</td>
            <td>{{ $student->name }}</td>
            <td>{{ $student->department->code }}</td>
            <td>{{ $student->present_count }}</td>
            <td>{{ $student->total_count }}</td>
            <td>{{ $student->total_count ? round($student->present_count / $student->total_count * 100) . '%' : '-' }}</td>
        </tr>
    @endforeach
</table>

{{ $students->links('pagination::bootstrap-5') }}
<a href="{{ route('attendance.index') }}" class="btn btn-secondary">Back</a>
@endsection