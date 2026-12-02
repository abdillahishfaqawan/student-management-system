@extends('layouts.app')

@section('content')
<h2 class="mb-4">Welcome, {{ auth()->user()->name }} ({{ auth()->user()->role }})</h2>

@if (auth()->user()->role === 'admin')
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card p-3"><h5>Total Students</h5><h2>{{ $totalStudents }}</h2></div>
        </div>
        <div class="col-md-4">
            <div class="card p-3"><h5>Total Departments</h5><h2>{{ $totalDepartments }}</h2></div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card p-3">
                <h6>Department-wise Students</h6>
                <canvas id="studentsChart"></canvas>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card p-3">
                <h6>Department-wise Attendance (%)</h6>
                <canvas id="attendanceChart"></canvas>
                <small class="text-muted mt-2">Jis department mein abhi attendance nahi lagi, us ka bar nahi dikhega.</small>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.js"></script>
    <script>
        new Chart(document.getElementById('studentsChart'), {
            type: 'bar',
            data: {
                labels: @json($studentsChart['labels']),
                datasets: [{
                    label: 'Students',
                    data: @json($studentsChart['data']),
                    backgroundColor: '#0d6efd'
                }]
            },
            options: {
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
            }
        });

        new Chart(document.getElementById('attendanceChart'), {
            type: 'bar',
            data: {
                labels: @json($attendanceChart['labels']),
                datasets: [{
                    label: 'Attendance %',
                    data: @json($attendanceChart['data']),
                    backgroundColor: '#198754'
                }]
            },
            options: {
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, max: 100 } }
            }
        });
    </script>
@elseif (auth()->user()->role === 'teacher')
    <h5>Mere Subjects</h5>
    @if ($mySubjects->isEmpty())
        <div class="alert alert-warning">Abhi aap ko koi subject assign nahi hua. Admin se rabta karen.</div>
    @else
        <table class="table table-bordered bg-white">
            <tr><th>Code</th><th>Subject</th><th>Department</th><th>Semester</th></tr>
            @foreach ($mySubjects as $subject)
                <tr>
                    <td>{{ $subject->code }}</td>
                    <td>{{ $subject->name }}</td>
                    <td>{{ $subject->department->code }}</td>
                    <td>{{ $subject->semester }}</td>
                </tr>
            @endforeach
        </table>
    @endif
@else
    @if ($myStudent)
        <div class="card p-3" style="max-width:500px">
            <p class="mb-1"><strong>Roll No:</strong> {{ $myStudent->roll_number }}</p>
            <p class="mb-1"><strong>Department:</strong> {{ $myStudent->department->name }}</p>
            <p class="mb-3"><strong>Semester:</strong> {{ $myStudent->semester }}</p>
            <div>
                <a href="{{ route('my.results') }}" class="btn btn-primary">My Results</a>
                <a href="{{ route('my.attendance') }}" class="btn btn-info">My Attendance</a>
            </div>
        </div>
    @else
        <div class="alert alert-warning">Aap ka student record link nahi hua. Admin se rabta karen.</div>
    @endif
@endif
@endsection