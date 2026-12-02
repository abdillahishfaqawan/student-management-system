@extends('layouts.app')

@section('content')
<h3>{{ $student->exists ? 'Edit' : 'Add' }} Student</h3>

@if ($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<form method="POST" style="max-width:500px"
      action="{{ $student->exists ? route('students.update', $student) : route('students.store') }}">
    @csrf
    @if ($student->exists)
        @method('PUT')
    @endif

    <input name="roll_number" class="form-control mb-2" placeholder="Roll Number"
           value="{{ old('roll_number', $student->roll_number) }}" required>
    <input name="name" class="form-control mb-2" placeholder="Name"
           value="{{ old('name', $student->name) }}" required>
    <input name="father_name" class="form-control mb-2" placeholder="Father Name"
           value="{{ old('father_name', $student->father_name) }}" required>

    <select name="department_id" class="form-select mb-2" required>
        <option value="">Department select karen</option>
        @foreach ($departments as $department)
            <option value="{{ $department->id }}" @selected(old('department_id', $student->department_id) == $department->id)>
                {{ $department->name }}
            </option>
        @endforeach
    </select>

    <input type="number" name="semester" min="1" max="8" class="form-control mb-2" placeholder="Semester (1-8)"
           value="{{ old('semester', $student->semester) }}" required>
    <input name="phone" class="form-control mb-2" placeholder="Phone"
           value="{{ old('phone', $student->phone) }}">
    <input name="address" class="form-control mb-3" placeholder="Address"
           value="{{ old('address', $student->address) }}">

    <p class="mb-1"><strong>Student ka login</strong></p>
    <input type="email" name="email" class="form-control mb-2" placeholder="Email (login ke liye)"
           value="{{ old('email', $student->user?->email) }}" @required(! $student->exists || $student->user_id)>
    <input type="password" name="password" class="form-control mb-3"
           placeholder="{{ $student->user_id ? 'Naya password (sirf badalna ho to)' : 'Password (kam az kam 8 characters)' }}"
           @required(! $student->exists)>

    <button class="btn btn-success">Save</button>
    <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection