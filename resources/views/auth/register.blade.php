@extends('layouts.auth')

@section('title', 'Sign up')

@section('content')
    <h1 class="auth-title">Hello there.</h1>
    <p class="auth-subtitle">You need an account to continue.</p>

    <form method="POST" action="{{ route('register') }}" class="auth-form">
        @csrf

        <div class="auth-field">
            <label for="name">Full Name</label>
            <input
                id="name"
                type="text"
                name="name"
                value="{{ old('name') }}"
                class="@error('name') is-invalid @enderror"
                required
                autofocus
                autocomplete="name"
            >
            @error('name')
                <span class="auth-error" role="alert">{{ $message }}</span>
            @enderror
        </div>

        <div class="auth-field">
            <label for="email">Email</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                class="@error('email') is-invalid @enderror"
                required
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
                autocomplete="new-password"
            >
            @error('password')
                <span class="auth-error" role="alert">{{ $message }}</span>
            @enderror
        </div>

        <div class="auth-field">
            <label for="password-confirm">Repeat Password</label>
            <input
                id="password-confirm"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
            >
        </div>

        <button type="submit" class="auth-button">Sign up</button>
    </form>

    <p class="auth-switch">
        Already have an account? <a href="{{ route('login') }}">Sign in</a>
    </p>

    <p class="auth-legal">By signing up, you agree to the demo terms. All data is fake.</p>
@endsection
