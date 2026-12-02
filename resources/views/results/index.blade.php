@extends('layouts.app')

@section('content')
<h3>Marks Entry</h3>

@if ($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<form method="GET" class="d-flex mb-3">
    <select name="subject_id" class="form-select me-2" required>
        <option value="">Subject select karen</option>
        @foreach ($subjects as $item)
            <option value="{{ $item->id }}" @selected($subject?->id === $item->id)>{{ $item->code }} - {{ $item->name }}</option>
        @endforeach
    </select>
    <button class="btn btn-secondary">Show</button>
</form>

@if ($students->isNotEmpty())
<form method="POST" action="{{ route('results.store') }}">
    @csrf
    <input type="hidden" name="subject_id" value="{{ $subject->id }}">
    <table class="table table-bordered bg-white">
        <tr><th>Roll No</th><th>Name</th><th>Marks (100)</th><th>Result Card</th></tr>
        @foreach ($students as $student)
            <tr>
                <td>{{ $student->roll_number }}</td>
                <td>{{ $student->name }}</td>
                <td>
                    <input type="number" name="marks[{{ $student->id }}]" min="0" max="100" class="form-control"
                           value="{{ $student->results->first()?->marks }}">
                </td>
                <td><a href="{{ route('results.card', $student) }}" class="btn btn-info btn-sm">View</a></td>
            </tr>
        @endforeach
    </table>
    <button class="btn btn-success">Save Marks</button>
</form>
@elseif ($subject)
    <div class="alert alert-warning">Is subject ke department aur semester mein koi student nahi.</div>
@endif
@endsection