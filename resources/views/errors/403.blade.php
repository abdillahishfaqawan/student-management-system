@extends('layouts.guest')

@section('title', 'Access Denied')
@section('heading', '403 - Access Denied')
@section('subheading')
    {{ $exception->getMessage() ?: 'You do not have permission to open this page.' }}
@endsection

@section('content')
    @auth
        <p class="text-center text-muted">
            You are signed in as <strong>{{ auth()->user()->name }}</strong>
            ({{ auth()->user()->role ?? 'no active role' }}).
        </p>
        <a href="{{ route('dashboard') }}" class="btn btn-primary w-100 mb-2">Back to Dashboard</a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-outline-dark w-100">Logout</button>
        </form>
    @endauth

    @guest
        <p class="text-center text-muted">Please sign in to continue.</p>
        <a href="{{ route('login') }}" class="btn btn-primary w-100">Sign In</a>
    @endguest
@endsection
