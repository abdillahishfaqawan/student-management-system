@extends('layouts.app')

@section('content')
<h3>Teachers</h3>

@if ($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('teachers.store') }}" class="row g-2 mb-3">
    @csrf
    <div class="col-md-3"><input name="name" class="form-control" placeholder="Name" required></div>
    <div class="col-md-4"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
    <div class="col-md-3"><input type="password" name="password" class="form-control" placeholder="Password (min 8)" required></div>
    <div class="col-md-2"><button class="btn btn-primary w-100">Add Teacher</button></div>
</form>

<table class="table table-bordered bg-white">
    <tr><th>Name</th><th>Email</th><th>Action</th></tr>
    @forelse ($teachers as $teacher)
        <tr>
            <td>{{ $teacher->name }}</td>
            <td>{{ $teacher->email }}</td>
            <td>
                <form method="POST" action="{{ route('teachers.destroy', $teacher) }}"
                      onsubmit="return confirm('Teacher delete karna hai?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="3">Abhi koi teacher nahi hai.</td></tr>
    @endforelse
</table>
@endsection