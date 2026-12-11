@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h3 class="mb-0">Subjects</h3>
    <small class="text-muted">Add subjects and assign a teacher to each one</small>
</div>

@if ($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<div class="card mb-4">
    <div class="card-body">
        <h6 class="mb-3">Add Subject</h6>
        <form method="POST" action="{{ route('subjects.store') }}" class="row g-2">
            @csrf
            <div class="col-md-3">
                <select name="department_id" class="form-select" required>
                    <option value="">Department</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}">{{ $department->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <input name="code" class="form-control" placeholder="Code (e.g. CS101)" required>
            </div>
            <div class="col-md-3">
                <input name="name" class="form-control" placeholder="Subject name" required>
            </div>
            <div class="col-md-1">
                <input type="number" name="semester" min="1" max="8" class="form-control" placeholder="Sem" required>
            </div>
            <div class="col-md-1">
                <input type="number" name="credit_hours" min="1" max="6" class="form-control" placeholder="Cr.Hr" required>
            </div>
            <div class="col-md-2">
                <select name="teacher_id" class="form-select">
                    <option value="">Teacher (optional)</option>
                    @foreach ($teachers as $teacher)
                        <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <button class="btn btn-primary"><i class="bi bi-plus-lg"></i> Add Subject</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Name</th>
                    <th>Department</th>
                    <th>Semester</th>
                    <th>Credit Hrs</th>
                    <th style="min-width:230px">Teacher</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($subjects as $subject)
                    <tr>
                        <td class="fw-semibold">{{ $subject->code }}</td>
                        <td>{{ $subject->name }}</td>
                        <td><span class="badge bg-dark">{{ $subject->department->code }}</span></td>
                        <td>{{ $subject->semester }}</td>
                        <td>{{ $subject->credit_hours }}</td>
                        <td>
                            <form method="POST" action="{{ route('subjects.update', $subject) }}" class="d-flex gap-1">
                                @csrf
                                @method('PATCH')
                                <select name="teacher_id" class="form-select form-select-sm">
                                    <option value="">No teacher</option>
                                    @foreach ($teachers as $teacher)
                                        <option value="{{ $teacher->id }}" @selected($subject->teacher_id == $teacher->id)>
                                            {{ $teacher->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <button class="btn btn-dark btn-sm" title="Save teacher"><i class="bi bi-check-lg"></i></button>
                            </form>
                        </td>
                        <td class="text-end">
                            <form method="POST" action="{{ route('subjects.destroy', $subject) }}" class="d-inline"
                                  onsubmit="return confirm('This subject and its marks will be deleted. Continue?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" title="Delete"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No subjects yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection