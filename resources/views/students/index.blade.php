@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>Students</h3>
    <a href="{{ route('students.create') }}" class="btn btn-primary">Add Student</a>
</div>

<form method="GET" class="d-flex mb-3">
    <input name="search" class="form-control me-2" placeholder="Name ya roll number" value="{{ $search }}">
    <button class="btn btn-secondary">Search</button>
</form>

<table class="table table-bordered bg-white">
    <tr><th>Roll No</th><th>Name</th><th>Father Name</th><th>Department</th><th>Semester</th><th>Phone</th><th>Actions</th></tr>
    @forelse ($students as $student)
        <tr>
            <td>{{ $student->roll_number }}</td>
            <td>{{ $student->name }}</td>
            <td>{{ $student->father_name }}</td>
            <td>{{ $student->department->code }}</td>
            <td>{{ $student->semester }}</td>
            <td>{{ $student->phone }}</td>
            <td>
                <a href="{{ route('students.edit', $student) }}" class="btn btn-warning btn-sm">Edit</a>
                <form method="POST" action="{{ route('students.destroy', $student) }}" class="d-inline"
                      onsubmit="return confirm('Delete karna hai?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="7">Koi student nahi mila.</td></tr>
    @endforelse
</table>

{{ $students->links('pagination::bootstrap-5') }}
@endsection