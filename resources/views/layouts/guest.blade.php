<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Student Management System')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --brand: #dc2626;
            --brand-dark: #b91c1c;
            --bs-link-color-rgb: 220, 38, 38;
            --bs-link-hover-color-rgb: 185, 28, 28;
        }
        body {
            font-family: 'Inter', system-ui, sans-serif;
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
            padding: 1rem;
            background: linear-gradient(135deg, #0f0f10 0%, #1c1c1f 55%, #450a0a 100%);
        }
        .auth-card {
            width: 100%; max-width: 430px; background: #fff;
            border-radius: 1rem; padding: 2rem;
            box-shadow: 0 20px 40px rgba(0, 0, 0, .45);
        }
        .auth-logo {
            width: 56px; height: 56px; border-radius: 14px; background: var(--brand); color: #fff;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 1.75rem; margin-bottom: 1rem;
        }
        .btn-primary {
            --bs-btn-color: #fff; --bs-btn-bg: var(--brand); --bs-btn-border-color: var(--brand);
            --bs-btn-hover-color: #fff; --bs-btn-hover-bg: var(--brand-dark); --bs-btn-hover-border-color: var(--brand-dark);
            --bs-btn-active-color: #fff; --bs-btn-active-bg: #991b1b; --bs-btn-active-border-color: #991b1b;
        }
        .form-control:focus {
            border-color: var(--brand); box-shadow: 0 0 0 .2rem rgba(220, 38, 38, .2);
        }
        .form-check-input:checked { background-color: var(--brand); border-color: var(--brand); }
        .form-check-input:focus { border-color: var(--brand); box-shadow: 0 0 0 .2rem rgba(220, 38, 38, .2); }
    </style>
</head>
<body>
    <div class="auth-card">
        <div class="text-center mb-4">
            <div class="auth-logo"><i class="bi bi-mortarboard-fill"></i></div>
            <h4 class="fw-bold mb-1">@yield('heading')</h4>
            <p class="text-muted mb-0">@yield('subheading')</p>
        </div>

                @include('layouts.partials.flash')

        @yield('content')
    </div>

    <script>
        document.querySelectorAll('[data-toggle-password]').forEach(function (button) {
            button.addEventListener('click', function () {
                var input = document.getElementById(button.dataset.togglePassword);
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                button.querySelector('i').className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
            });
        });
    </script>
</body>
</html>