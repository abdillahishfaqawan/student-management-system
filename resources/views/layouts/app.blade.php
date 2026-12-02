<!DOCTYPE html>
<html>
<head>
    <title>Student Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
@php($role = auth()->user()->role)
<nav class="navbar navbar-dark bg-dark px-3">
    <div>
        <a class="navbar-brand" href="{{ route('dashboard') }}">College SMS</a>

        @if ($role === 'admin')
            <a class="text-white text-decoration-none me-3" href="{{ route('departments.index') }}">Departments</a>
            <a class="text-white text-decoration-none me-3" href="{{ route('students.index') }}">Students</a>
            <a class="text-white text-decoration-none me-3" href="{{ route('subjects.index') }}">Subjects</a>
            <a class="text-white text-decoration-none me-3" href="{{ route('teachers.index') }}">Teachers</a>
        @endif

        @if (in_array($role, ['admin', 'teacher']))
            <a class="text-white text-decoration-none me-3" href="{{ route('attendance.index') }}">Attendance</a>
            <a class="text-white text-decoration-none me-3" href="{{ route('results.index') }}">Results</a>
        @endif

        @if ($role === 'student')
            <a class="text-white text-decoration-none me-3" href="{{ route('my.results') }}">My Results</a>
            <a class="text-white text-decoration-none me-3" href="{{ route('my.attendance') }}">My Attendance</a>
        @endif
    </div>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn-outline-light btn-sm">Logout</button>
    </form>
</nav>
<div class="container mt-4">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @yield('content')
</div>
</body>
</html>