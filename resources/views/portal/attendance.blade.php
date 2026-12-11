@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h3 class="mb-0">My Attendance</h3>
    <small class="text-muted">{{ $student->name }} ({{ $student->roll_number }})</small>
</div>

@php($percentage = $total ? round($present / $total * 100) : 0)

<div class="card mb-4" style="max-width:500px">
    <div class="card-body">
        <div class="d-flex justify-content-between mb-1">
            <span>Present {{ $present }} of {{ $total }} days</span>
            <strong>{{ $percentage }}%</strong>
        </div>
        <div class="progress" style="height:10px">
            <div class="progress-bar" style="width: {{ $percentage }}%; background:#dc2626"></div>
        </div>
    </div>
</div>

<div class="card" style="max-width:500px">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($records as $record)
                    <tr>
                        <td>{{ $record->date }}</td>
                        <td>
                            <span @class([
                                'badge',
                                'bg-success' => $record->status === 'present',
                                'bg-danger' => $record->status === 'absent',
                                'bg-secondary' => $record->status === 'leave',
                            ])>{{ ucfirst($record->status) }}</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="text-center text-muted py-4">No attendance records yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $records->links('pagination::bootstrap-5') }}
</div>
@endsection