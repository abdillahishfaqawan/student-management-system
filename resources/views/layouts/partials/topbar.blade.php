<header class="topbar">
    <button type="button" class="btn btn-outline-dark btn-sm d-lg-none" id="menuToggle">
        <i class="bi bi-list"></i>
    </button>
    <div class="d-none d-lg-block"></div>

    @auth
        <div class="d-flex align-items-center gap-3">
            <div class="text-end lh-sm">
                <div class="fw-semibold">{{ auth()->user()->name }}</div>
                <span class="role-badge">{{ auth()->user()->role }}</span>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-outline-dark btn-sm"><i class="bi bi-box-arrow-right"></i> Logout</button>
            </form>
        </div>
    @endauth

    @guest
        <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Sign In</a>
    @endguest
</header>