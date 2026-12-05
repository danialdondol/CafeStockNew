@extends('layouts.auth')

@section('title', 'Login')

@section('content')
    <h1 class="auth-title">Hello there.</h1>
    <p class="auth-subtitle">Sign in to keep the pantry in order.</p>

    @if (session('status'))
        <div class="auth-status" role="status">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="auth-form">
        @csrf

        <div class="auth-field">
            <label for="email">Email</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                class="@error('email') is-invalid @enderror"
                required
                autofocus
                autocomplete="email"
            >
            @error('email')
                <span class="auth-error" role="alert">{{ $message }}</span>
            @enderror
        </div>

        <div class="auth-field">
            <label for="password">Password</label>
            <input
                id="password"
                type="password"
                name="password"
                class="@error('password') is-invalid @enderror"
                required
                autocomplete="current-password"
            >
            @error('password')
                <span class="auth-error" role="alert">{{ $message }}</span>
            @enderror
        </div>

        <div class="auth-row">
            <label class="auth-check" for="remember">
                <input id="remember" type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                <span>Remember me</span>
            </label>

            @if (Route::has('password.request'))
                <a class="auth-link" href="{{ route('password.request') }}">Forgot password?</a>
            @endif
        </div>

        <button type="submit" class="auth-button">Sign in</button>
    </form>

    @if (Route::has('register'))
        <p class="auth-switch">
            New here? <a href="{{ route('register') }}">Create an account</a>
        </p>
    @endif

    <p class="auth-legal">By continuing, you agree to the demo terms. All data is fake.</p>
@endsection
