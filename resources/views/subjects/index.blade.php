@extends('layouts.app')

@section('content')
<h3>Subjects</h3>

@if ($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('subjects.store') }}" class="row g-2 mb-3">
    @csrf
    <div class="col-md-3">
        <select name="department_id" class="form-select" required>
            <option value="">Department</option>
            @foreach ($departments as $department)
                <option value="{{ $department->id }}">{{ $department->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2"><input name="code" class="form-control" placeholder="Code" required></div>
    <div class="col-md-2"><input name="name" class="form-control" placeholder="Subject name" required></div>
    <div class="col-md-1"><input type="number" name="semester" min="1" max="8" class="form-control" placeholder="Sem" required></div>
    <div class="col-md-1"><input type="number" name="credit_hours" min="1" max="6" class="form-control" placeholder="Cr.Hr" required></div>
    <div class="col-md-2">
        <select name="teacher_id" class="form-select">
            <option value="">Teacher (baad mein)</option>
            @foreach ($teachers as $teacher)
                <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-1"><button class="btn btn-primary w-100">Add</button></div>
</form>

<table class="table table-bordered bg-white">
    <tr><th>Code</th><th>Name</th><th>Department</th><th>Sem</th><th>Cr.Hr</th><th>Teacher</th><th>Action</th></tr>
    @foreach ($subjects as $subject)
        <tr>
            <td>{{ $subject->code }}</td>
            <td>{{ $subject->name }}</td>
            <td>{{ $subject->department->code }}</td>
            <td>{{ $subject->semester }}</td>
            <td>{{ $subject->credit_hours }}</td>
            <td>
                <form method="POST" action="{{ route('subjects.update', $subject) }}" class="d-flex">
                    @csrf
                    @method('PATCH')
                    <select name="teacher_id" class="form-select form-select-sm me-1">
                        <option value="">-- Koi nahi --</option>
                        @foreach ($teachers as $teacher)
                            <option value="{{ $teacher->id }}" @selected($subject->teacher_id == $teacher->id)>{{ $teacher->name }}</option>
                        @endforeach
                    </select>
                    <button class="btn btn-sm btn-outline-primary">Save</button>
                </form>
            </td>
            <td>
                <form method="POST" action="{{ route('subjects.destroy', $subject) }}"
                      onsubmit="return confirm('Subject aur us ke marks delete ho jayenge. Pakka?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>
@endsection