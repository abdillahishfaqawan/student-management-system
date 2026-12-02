@extends('layouts.app')

@section('content')
<h3>Result Card</h3>
<p><strong>{{ $student->name }}</strong> ({{ $student->roll_number }})</p>

@forelse ($semesters as $semester => $results)
    @php
        $hours = $results->sum(fn ($r) => $r->subject->credit_hours);
        $points = $results->sum(fn ($r) => $r->grade()[1] * $r->subject->credit_hours);
    @endphp
    <h5>Semester {{ $semester }}</h5>
    <table class="table table-bordered bg-white">
        <tr><th>Subject</th><th>Credit Hrs</th><th>Marks</th><th>Grade</th></tr>
        @foreach ($results as $result)
            <tr>
                <td>{{ $result->subject->name }}</td>
                <td>{{ $result->subject->credit_hours }}</td>
                <td>{{ $result->marks }}</td>
                <td>{{ $result->grade()[0] }}</td>
            </tr>
        @endforeach
    </table>
    <p><strong>GPA: {{ number_format($points / $hours, 2) }}</strong></p>
@empty
    <p>Abhi koi result nahi.</p>
@endforelse

<button onclick="window.print()" class="btn btn-primary">Print</button>
@endsection