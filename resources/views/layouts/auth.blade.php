<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Login') — CaféStock</title>
    <link rel="icon" type="image/png" href="{{ asset('images/cafestock-favicon-64.png') }}">

    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=playfair-display:400,500,600|nunito:400,600,700" rel="stylesheet">

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body class="auth-page">
    <main class="auth-card">
        <section class="auth-panel">
            <a class="auth-brand" href="{{ url('/') }}">
                <img src="{{ asset('images/cafestock-logo.png') }}" alt="CafeStock — Good food. Good mood.">
            </a>

            <div class="auth-content">
                @yield('content')
            </div>
        </section>

        <aside class="auth-photo" aria-hidden="true">
            <img src="{{ asset('images/login-coffee.jpg') }}" alt="">
        </aside>
    </main>
</body>
</html>
