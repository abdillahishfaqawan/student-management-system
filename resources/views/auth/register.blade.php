@extends('layouts.guest')

@section('title', 'Register')
@section('heading', 'Create Account')
@section('subheading', 'Register as a student')

@section('content')
<form method="POST" action="{{ route('register') }}">
    @csrf

    <div class="mb-3">
        <label for="name" class="form-label">Full Name</label>
        <input type="text" id="name" name="name"
               @class(['form-control', 'is-invalid' => $errors->has('name')])
               value="{{ old('name') }}" placeholder="Your name" required autofocus>
        @error('name')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" id="email" name="email"
               @class(['form-control', 'is-invalid' => $errors->has('email')])
               value="{{ old('email') }}" placeholder="you@example.com" required>
        @error('email')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <div class="input-group">
            <input type="password" id="password" name="password"
                   @class(['form-control', 'is-invalid' => $errors->has('password')])
                   placeholder="At least 8 characters" required>
            <button type="button" class="btn btn-outline-secondary" data-toggle-password="password">
                <i class="bi bi-eye"></i>
            </button>
        </div>
        @error('password')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-4">
        <label for="password_confirmation" class="form-label">Confirm Password</label>
        <div class="input-group">
            <input type="password" id="password_confirmation" name="password_confirmation"
                   class="form-control" placeholder="Repeat the password" required>
            <button type="button" class="btn btn-outline-secondary" data-toggle-password="password_confirmation">
                <i class="bi bi-eye"></i>
            </button>
        </div>
    </div>

    <button class="btn btn-primary w-100 mb-3">Create Account</button>

    <p class="text-center text-muted mb-0">
        Already have an account? <a href="{{ route('login') }}">Sign in</a>
    </p>
</form>
@endsection