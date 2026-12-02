@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>Departments</h3>
    <a href="{{ route('departments.create') }}" class="btn btn-primary">Add Department</a>
</div>

<table class="table table-bordered bg-white">
    <tr><th>Name</th><th>Code</th><th>Actions</th></tr>
    @forelse ($departments as $department)
        <tr>
            <td>{{ $department->name }}</td>
            <td>{{ $department->code }}</td>
            <td>
                <a href="{{ route('departments.edit', $department) }}" class="btn btn-warning btn-sm">Edit</a>
                <form method="POST" action="{{ route('departments.destroy', $department) }}" class="d-inline"
                      onsubmit="return confirm('Delete karna hai?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="3">Abhi koi department nahi hai.</td></tr>
    @endforelse
</table>

{{ $departments->links('pagination::bootstrap-5') }}
@endsection