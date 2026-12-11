<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Management System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --brand: #dc2626;
            --brand-dark: #b91c1c;
            --ink: #0f0f10;
            --bs-primary: #dc2626;
            --bs-primary-rgb: 220, 38, 38;
            --bs-link-color-rgb: 220, 38, 38;
            --bs-link-hover-color-rgb: 185, 28, 28;
        }

        body { font-family: 'Inter', system-ui, sans-serif; background: #f4f4f5; color: #18181b; }
        h1, h2, h3, h4, h5, h6 { font-weight: 600; }

        /* Sidebar */
        .sidebar {
            position: fixed; top: 0; left: 0; bottom: 0; width: 250px;
            background: var(--ink); overflow-y: auto; z-index: 1040;
            transition: transform .2s ease;
        }
        .sidebar .brand {
            display: flex; align-items: center; gap: .6rem;
            padding: 1.25rem 1.5rem; color: #fff; text-decoration: none;
            font-weight: 700; font-size: 1.1rem; border-bottom: 1px solid #27272a;
        }
        .sidebar .brand i { color: var(--brand); font-size: 1.5rem; }
        .sidebar .menu { padding: 1rem .75rem; }
        .sidebar .menu-label {
            font-size: .7rem; text-transform: uppercase; letter-spacing: .08em;
            color: #71717a; padding: 1rem .75rem .4rem;
        }
        .sidebar a.item {
            display: flex; align-items: center; gap: .75rem;
            padding: .65rem .75rem; margin-bottom: .15rem; border-radius: .5rem;
            color: #d4d4d8; text-decoration: none; font-weight: 500;
        }
        .sidebar a.item:hover { background: #1c1c1f; color: #fff; }
        .sidebar a.item.active { background: var(--brand); color: #fff; }

        /* Main area */
        .main { margin-left: 250px; min-height: 100vh; }
        .topbar {
            background: #fff; border-bottom: 1px solid #e4e4e7; padding: .75rem 1.5rem;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 1030;
        }
        .content { padding: 1.5rem; }
        .role-badge {
            display: inline-block; background: var(--brand); color: #fff;
            font-size: .65rem; font-weight: 600; letter-spacing: .05em;
            text-transform: uppercase; padding: .15rem .5rem; border-radius: 999px;
        }

        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: none; }
            .main { margin-left: 0; }
        }

        /* Cards and stat boxes */
        .card { border: 0; border-radius: .75rem; box-shadow: 0 1px 3px rgba(0, 0, 0, .08); }
        .stat-icon {
            width: 52px; height: 52px; border-radius: 12px; font-size: 1.5rem; color: #fff;
            display: flex; align-items: center; justify-content: center;
        }

        /* Buttons: red is primary, black is secondary */
        .btn-primary, .btn-success {
            --bs-btn-color: #fff; --bs-btn-bg: var(--brand); --bs-btn-border-color: var(--brand);
            --bs-btn-hover-color: #fff; --bs-btn-hover-bg: var(--brand-dark); --bs-btn-hover-border-color: var(--brand-dark);
            --bs-btn-active-color: #fff; --bs-btn-active-bg: #991b1b; --bs-btn-active-border-color: #991b1b;
        }
        .btn-info, .btn-warning {
            --bs-btn-color: #fff; --bs-btn-bg: #27272a; --bs-btn-border-color: #27272a;
            --bs-btn-hover-color: #fff; --bs-btn-hover-bg: #3f3f46; --bs-btn-hover-border-color: #3f3f46;
            --bs-btn-active-color: #fff; --bs-btn-active-bg: #18181b; --bs-btn-active-border-color: #18181b;
        }
        .btn-danger {
            --bs-btn-color: var(--brand); --bs-btn-bg: #fff; --bs-btn-border-color: var(--brand);
            --bs-btn-hover-color: #fff; --bs-btn-hover-bg: var(--brand); --bs-btn-hover-border-color: var(--brand);
            --bs-btn-active-color: #fff; --bs-btn-active-bg: var(--brand-dark); --bs-btn-active-border-color: var(--brand-dark);
        }

        /* Tables */
        .table { background: #fff; }
        .table th {
            background: #18181b !important; color: #fff !important;
            font-weight: 600; border-color: #27272a !important;
        }

        /* Forms */
        .form-control:focus, .form-select:focus {
            border-color: var(--brand); box-shadow: 0 0 0 .2rem rgba(220, 38, 38, .2);
        }
        input[type="radio"], input[type="checkbox"] { accent-color: var(--brand); }

        /* Pagination */
        .pagination {
            --bs-pagination-color: var(--brand); --bs-pagination-hover-color: var(--brand-dark);
            --bs-pagination-active-bg: var(--brand); --bs-pagination-active-border-color: var(--brand);
            --bs-pagination-focus-color: var(--brand-dark);
        }

        @media print {
            .sidebar, .topbar, .no-print { display: none !important; }
            .main { margin-left: 0; }
            body { background: #fff; }
        }

    </style>
</head>
<body>
@include('layouts.partials.sidebar')

<div class="main">
    @include('layouts.partials.topbar')

    <main class="content">
        @include('layouts.partials.flash')

        @yield('content')
    </main>
</div>

<script>
    document.getElementById('menuToggle').addEventListener('click', function () {
        document.getElementById('sidebar').classList.toggle('show');
    });
</script>
</body>
</html>
