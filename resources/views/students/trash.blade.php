@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-0">Trash Bin</h3>
        <small class="text-muted">Deleted students can be restored or removed permanently</small>
    </div>
    <a href="{{ route('students.index') }}" class="btn btn-outline-dark">
        <i class="bi bi-arrow-left"></i> Back to Students
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Roll No</th>
                    <th>Name</th>
                    <th>Department</th>
                    <th>Deleted</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($students as $student)
                    <tr>
                        <td class="fw-semibold">{{ $student->roll_number }}</td>
                        <td>{{ $student->name }}</td>
                        <td><span class="badge bg-dark">{{ $student->department->code }}</span></td>
                        <td>{{ $student->deleted_at->diffForHumans() }}</td>
                        <td class="text-end">
                            <form method="POST" action="{{ route('trash.students.restore', $student->id) }}" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-success btn-sm">
                                    <i class="bi bi-arrow-counterclockwise"></i> Restore
                                </button>
                            </form>
                            <form method="POST" action="{{ route('trash.students.force-delete', $student->id) }}" class="d-inline"
                                  onsubmit="return confirm('Delete permanently? The login account, attendance and marks will also be removed. This cannot be undone.')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" title="Delete permanently">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">The Trash Bin is empty.</td>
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