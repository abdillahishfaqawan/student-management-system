@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-0">Students</h3>
        <small class="text-muted">Add, edit, search and filter students</small>
    </div>
    <a href="{{ route('students.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Add Student
    </a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-5 col-lg-4">
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-search"></i></span>
            <input name="search" class="form-control" placeholder="Name, roll number or email" value="{{ $search }}">
        </div>
    </div>
    <div class="col-md-3 col-lg-2">
        <select name="status" class="form-select">
            <option value="">All statuses</option>
            <option value="active" @selected($status === 'active')>Active</option>
            <option value="inactive" @selected($status === 'inactive')>Inactive</option>
        </select>
    </div>
    <div class="col-auto">
        <button class="btn btn-dark">Search</button>
        @if ($search || $status)
            <a href="{{ route('students.index') }}" class="btn btn-outline-dark">Clear</a>
        @endif
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Roll No</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Department</th>
                    <th>Semester</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($students as $student)
                    <tr>
                        <td class="fw-semibold">{{ $student->roll_number }}</td>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->email ?? '-' }}</td>
                        <td><span class="badge bg-dark">{{ $student->department->code }}</span></td>
                        <td>{{ $student->semester }}</td>
                        <td>
                            <span @class([
                                'badge',
                                'bg-success' => $student->status === 'active',
                                'bg-danger' => $student->status !== 'active',
                            ])>{{ ucfirst($student->status) }}</span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('students.show', $student) }}" class="btn btn-info btn-sm" title="View">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('students.edit', $student) }}" class="btn btn-warning btn-sm" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('students.destroy', $student) }}" class="d-inline"
                                  onsubmit="return confirm('Move this student to the Trash Bin?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" title="Delete"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No students found.</td>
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