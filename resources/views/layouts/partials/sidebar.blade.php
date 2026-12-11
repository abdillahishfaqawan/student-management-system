<aside class="sidebar" id="sidebar">
    <a href="{{ route('dashboard') }}" class="brand">
        <i class="bi bi-mortarboard-fill"></i> College SMS
    </a>

    <nav class="menu">
        <a href="{{ route('dashboard') }}" @class(['item', 'active' => request()->routeIs('dashboard')])>
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        @can('manage-students')
            <div class="menu-label">Management</div>
            <a href="{{ route('departments.index') }}" @class(['item', 'active' => request()->routeIs('departments.*')])>
                <i class="bi bi-building"></i> Departments
            </a>
            <a href="{{ route('students.index') }}" @class(['item', 'active' => request()->routeIs('students.*')])>
                <i class="bi bi-people"></i> Students
            </a>
            <a href="{{ route('subjects.index') }}" @class(['item', 'active' => request()->routeIs('subjects.*')])>
                <i class="bi bi-book"></i> Subjects
            </a>
            <a href="{{ route('teachers.index') }}" @class(['item', 'active' => request()->routeIs('teachers.*')])>
                <i class="bi bi-person-badge"></i> Teachers
            </a>
                        <a href="{{ route('trash.students.index') }}" @class(['item', 'active' => request()->routeIs('trash.*')])>
                <i class="bi bi-trash"></i> Trash Bin
            </a>
        @endcan

        @can('manage-academics')
            <div class="menu-label">Academics</div>
            <a href="{{ route('attendance.index') }}" @class(['item', 'active' => request()->routeIs('attendance.*')])>
                <i class="bi bi-calendar-check"></i> Attendance
            </a>
            <a href="{{ route('results.index') }}" @class(['item', 'active' => request()->routeIs('results.*')])>
                <i class="bi bi-award"></i> Results
            </a>
        @endcan

        @can('view-own-records')
            <div class="menu-label">My Records</div>
            <a href="{{ route('my.results') }}" @class(['item', 'active' => request()->routeIs('my.results')])>
                <i class="bi bi-award"></i> My Results
            </a>
            <a href="{{ route('my.attendance') }}" @class(['item', 'active' => request()->routeIs('my.attendance')])>
                <i class="bi bi-calendar-check"></i> My Attendance
            </a>
        @endcan
    </nav>
</aside>