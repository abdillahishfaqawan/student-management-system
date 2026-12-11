@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h3 class="mb-0">Marks Entry</h3>
    <small class="text-muted">Select a subject, then enter marks out of 100</small>
</div>

@if ($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-2">
            <div class="col-md-9">
                <select name="subject_id" class="form-select" required>
                    <option value="">Select subject</option>
                    @foreach ($subjects as $item)
                        <option value="{{ $item->id }}" @selected($subject?->id === $item->id)>
                            {{ $item->code }} - {{ $item->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <button class="btn btn-dark w-100">Show</button>
            </div>
        </form>
    </div>
</div>

@if ($students->isNotEmpty())
    <form method="POST" action="{{ route('results.store') }}">
        @csrf
        <input type="hidden" name="subject_id" value="{{ $subject->id }}">

        <div class="card">
            <div class="card-header bg-white">
                <strong>{{ $subject->code }} - {{ $subject->name }}</strong>
                <span class="text-muted">(Semester {{ $subject->semester }})</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Roll No</th>
                            <th>Name</th>
                            <th style="width:180px">Marks (0-100)</th>
                            <th class="text-end">Result Card</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($students as $student)
                            <tr>
                                <td class="fw-semibold">{{ $student->roll_number }}</td>
                                <td>{{ $student->name }}</td>
                                <td>
                                    <input type="number" name="marks[{{ $student->id }}]" min="0" max="100"
                                           class="form-control form-control-sm"
                                           value="{{ $student->results->first()?->marks }}">
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('results.card', $student) }}" class="btn btn-info btn-sm">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <button class="btn btn-primary mt-3"><i class="bi bi-check-lg"></i> Save Marks</button>
    </form>
@elseif ($subject)
    <div class="alert alert-warning">No students found for the department and semester of this subject.</div>
@endif
@endsection