@extends('layouts.guest')

@section('title', 'Sign In')
@section('heading', 'College SMS')
@section('subheading', 'Sign in to your account')

@section('content')


@guest
    <div class="alert alert-secondary py-2 small">
        You are browsing as a guest. Please sign in to continue.
    </div>
@endguest


<form method="POST" action="{{ route('login') }}">
    @csrf

    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" id="email" name="email"
               @class(['form-control', 'is-invalid' => $errors->has('email')])
               value="{{ old('email') }}" placeholder="you@example.com" required autofocus>
        @error('email')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <div class="input-group">
            <input type="password" id="password" name="password"
                   @class(['form-control', 'is-invalid' => $errors->has('password')])
                   placeholder="Your password" required>
            <button type="button" class="btn btn-outline-secondary" data-toggle-password="password">
                <i class="bi bi-eye"></i>
            </button>
        </div>
        @error('password')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-check mb-4">
        <input class="form-check-input" type="checkbox" name="remember" id="remember" @checked(old('remember'))>
        <label class="form-check-label" for="remember">Remember me</label>
    </div>

    <button class="btn btn-primary w-100 mb-3">Sign In</button>

    <p class="text-center text-muted mb-0">
        Don't have an account? <a href="{{ route('register') }}">Register</a>
    </p>
</form>
@endsection