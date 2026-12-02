@extends('layouts.app')

@section('content')
<h3>Meri Attendance</h3>
<p><strong>{{ $student->name }}</strong> ({{ $student->roll_number }})</p>

<div class="alert alert-info">
    Present: {{ $present }} / {{ $total }} din
    @if ($total)
        ({{ round($present / $total * 100) }}%)
    @endif
</div>

<table class="table table-bordered bg-white" style="max-width:500px">
    <tr><th>Date</th><th>Status</th></tr>
    @forelse ($records as $record)
        <tr>
            <td>{{ $record->date }}</td>
            <td>{{ ucfirst($record->status) }}</td>
        </tr>
    @empty
        <tr><td colspan="2">Abhi koi attendance record nahi.</td></tr>
    @endforelse
</table>

{{ $records->links('pagination::bootstrap-5') }}
@endsection