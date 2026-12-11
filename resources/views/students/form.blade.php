@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h3 class="mb-0">{{ $student->exists ? 'Edit Student' : 'Add Student' }}</h3>
    <small class="text-muted">Student details and login account</small>
</div>

@if ($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

@php
    $currentStatus = old('status', $student->status ?? 'active');
    $passwordHint = $student->user_id
        ? 'Leave blank to keep the current password'
        : ($student->exists ? 'Required if you enter an email' : 'At least 8 characters');
@endphp

<div class="card" style="max-width:760px">
    <div class="card-body p-4">
        <form method="POST"
              action="{{ $student->exists ? route('students.update', $student) : route('students.store') }}">
            @csrf
            @if ($student->exists)
                @method('PUT')
            @endif

            <h6 class="mb-3">Student Information</h6>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label">Roll Number</label>
                    <input name="roll_number" class="form-control" placeholder="e.g. BSCS-001"
                           value="{{ old('roll_number', $student->roll_number) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Full Name</label>
                    <input name="name" class="form-control" placeholder="Student name"
                           value="{{ old('name', $student->name) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Father Name</label>
                    <input name="father_name" class="form-control" placeholder="Father's name"
                           value="{{ old('father_name', $student->father_name) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Phone</label>
                    <input name="phone" class="form-control" placeholder="Phone number"
                           value="{{ old('phone', $student->phone) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Department</label>
                    <select name="department_id" class="form-select" required>
                        <option value="">Select department</option>
                        @foreach ($departments as $department)
                            <option value="{{ $department->id }}"
                                @selected(old('department_id', $student->department_id) == $department->id)>
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Semester</label>
                    <input type="number" name="semester" min="1" max="8" class="form-control" placeholder="1 to 8"
                           value="{{ old('semester', $student->semester) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="active" @selected($currentStatus === 'active')>Active</option>
                        <option value="inactive" @selected($currentStatus === 'inactive')>Inactive</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Address</label>
                    <input name="address" class="form-control" placeholder="Home address"
                           value="{{ old('address', $student->address) }}">
                </div>
            </div>

            <h6 class="mb-3">Login Account</h6>
            @if ($student->exists && ! $student->user_id)
                <div class="alert alert-info py-2">
                    This student has no login yet. Enter an email and password to create one.
                </div>
            @endif
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="student@example.com"
                           value="{{ old('email', $student->user?->email) }}"
                           @required(! $student->exists || $student->user_id)>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="{{ $passwordHint }}"
                           @required(! $student->exists)>
                </div>
            </div>

            <button class="btn btn-primary"><i class="bi bi-check-lg"></i> Save</button>
            <a href="{{ route('students.index') }}" class="btn btn-outline-dark">Cancel</a>
        </form>
    </div>
</div>
@endsection