@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-0">Result Card</h3>
        <small class="text-muted">Marks, grades and GPA for every semester</small>
    </div>
    <button onclick="window.print()" class="btn btn-primary no-print">
        <i class="bi bi-printer"></i> Print
    </button>
</div>

<div class="card mb-4">
    <div class="card-body">
        <div class="row">
            <div class="col-md-4"><div class="text-muted small">Name</div><strong>{{ $student->name }}</strong></div>
            <div class="col-md-4"><div class="text-muted small">Roll Number</div><strong>{{ $student->roll_number }}</strong></div>
            <div class="col-md-4"><div class="text-muted small">Department</div><strong>{{ $student->department->name }}</strong></div>
        </div>
    </div>
</div>

@forelse ($semesters as $semester => $results)
    @php
        $hours = $results->sum(fn ($r) => $r->subject->credit_hours);
        $points = $results->sum(fn ($r) => $r->grade()[1] * $r->subject->credit_hours);
    @endphp
    <div class="card mb-3">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <strong>Semester {{ $semester }}</strong>
            <span class="badge bg-dark fs-6">GPA {{ number_format($points / $hours, 2) }}</span>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Subject</th>
                        <th>Credit Hrs</th>
                        <th>Marks</th>
                        <th>Grade</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($results as $result)
                        @php($grade = $result->grade()[0])
                        <tr>
                            <td>{{ $result->subject->name }}</td>
                            <td>{{ $result->subject->credit_hours }}</td>
                            <td>{{ $result->marks }}</td>
                            <td>
                                <span @class(['badge', 'bg-danger' => $grade === 'F', 'bg-dark' => $grade !== 'F'])>
                                    {{ $grade }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@empty
    <div class="alert alert-info">No results have been entered yet.</div>
@endforelse
@endsection