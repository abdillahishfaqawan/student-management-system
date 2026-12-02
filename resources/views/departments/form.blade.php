@extends('layouts.app')

@section('content')
<h3>{{ $department->exists ? 'Edit' : 'Add' }} Department</h3>

@if ($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<form method="POST" style="max-width:500px"
      action="{{ $department->exists ? route('departments.update', $department) : route('departments.store') }}">
    @csrf
    @if ($department->exists)
        @method('PUT')
    @endif

    <input name="name" class="form-control mb-2" placeholder="Name (e.g. Computer Science)"
           value="{{ old('name', $department->name) }}" required>
    <input name="code" class="form-control mb-3" placeholder="Code (e.g. BSCS)"
           value="{{ old('code', $department->code) }}" required>

    <button class="btn btn-success">Save</button>
    <a href="{{ route('departments.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection