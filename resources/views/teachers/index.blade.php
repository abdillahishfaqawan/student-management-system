@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h3 class="mb-0">Teachers</h3>
    <small class="text-muted">Create teacher accounts, then assign them subjects from the Subjects page</small>
</div>

@if ($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<div class="card mb-4">
    <div class="card-body">
        <h6 class="mb-3">Add Teacher</h6>
        <form method="POST" action="{{ route('teachers.store') }}" class="row g-2">
            @csrf
            <div class="col-md-3">
                <input name="name" class="form-control" placeholder="Full name" value="{{ old('name') }}" required>
            </div>
            <div class="col-md-4">
                <input type="email" name="email" class="form-control" placeholder="Email" value="{{ old('email') }}" required>
            </div>
            <div class="col-md-3">
                <input type="password" name="password" class="form-control" placeholder="Password (min 8 characters)" required>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100"><i class="bi bi-plus-lg"></i> Add</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($teachers as $teacher)
                    <tr>
                        <td class="fw-semibold">{{ $teacher->name }}</td>
                        <td>{{ $teacher->email }}</td>
                        <td class="text-end">
                            <form method="POST" action="{{ route('teachers.destroy', $teacher) }}" class="d-inline"
                                  onsubmit="return confirm('Delete this teacher?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" title="Delete"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted py-4">No teachers yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection