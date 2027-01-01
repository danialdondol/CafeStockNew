<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $routeName = Route::currentRouteName() ?? 'home';
        $fallbackTitle = $routeName === 'home' ? 'Dashboard' : ucfirst(explode('.', $routeName)[0]);
    @endphp

    <title>@yield('title', $fallbackTitle) — CaféStock</title>
    <link rel="icon" type="image/png" href="{{ asset('images/cafestock-favicon-64.png') }}">

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=playfair-display:400,500,600|nunito:400,600,700" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="app-body">
    <div class="app-shell" x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false">
        <aside class="offcanvas-lg offcanvas-start app-sidebar" :class="{ 'show': sidebarOpen }" tabindex="-1" id="appSidebar" aria-labelledby="appSidebarLabel">
            <div class="offcanvas-header d-lg-none">
                <a class="app-brand" href="{{ url('/') }}">
                    <span class="app-brand__mark">
                        <img src="{{ asset('images/cafestock-mark.png') }}" alt="">
                    </span>
                    <span class="app-brand__text">
                        <span class="app-brand__name" id="appSidebarLabel">CaféStock</span>
                    </span>
                </a>
                <button type="button" class="btn-close btn-close-white" @click="sidebarOpen = false" aria-label="Close navigation"></button>
            </div>

            <div class="offcanvas-body app-sidebar__body">
                <a class="app-brand d-none d-lg-flex" href="{{ url('/') }}">
                    <span class="app-brand__mark">
                        <img src="{{ asset('images/cafestock-mark.png') }}" alt="">
                    </span>
                    <span class="app-brand__text">
                        <span class="app-brand__name">CaféStock</span>
                        <span class="app-brand__sub">Stock control</span>
                    </span>
                </a>

                <nav class="app-nav" aria-label="Main navigation">
                    @if (Route::has('home'))
                        <a class="app-nav__link {{ request()->routeIs('home') ? 'active' : '' }}"
                           href="{{ route('home') }}"
                           @if (request()->routeIs('home')) aria-current="page" @endif>
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                                <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                                <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                                <rect x="14" y="14" width="7" height="7" rx="1.5"/>
                            </svg>
                            <span>Dashboard</span>
                        </a>
                    @endif

                    @if (Route::has('categories.index'))
                        <a class="app-nav__link {{ request()->routeIs('categories.*') ? 'active' : '' }}"
                           href="{{ route('categories.index') }}"
                           @if (request()->routeIs('categories.*')) aria-current="page" @endif>
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/>
                                <circle cx="7" cy="7" r="1.5"/>
                            </svg>
                            <span>Categories</span>
                        </a>
                    @endif

                    @if (Route::has('ingredients.index'))
                        <a class="app-nav__link {{ request()->routeIs('ingredients.*') ? 'active' : '' }}"
                           href="{{ route('ingredients.index') }}"
                           @if (request()->routeIs('ingredients.*')) aria-current="page" @endif>
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M21 8l-9-5-9 5 9 5 9-5z"/>
                                <path d="M3 8v8l9 5 9-5V8"/>
                                <path d="M12 13v8"/>
                            </svg>
                            <span>Ingredients</span>
                        </a>
                    @endif

                    @if (Route::has('suppliers.index'))
                        <a class="app-nav__link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}"
                           href="{{ route('suppliers.index') }}"
                           @if (request()->routeIs('suppliers.*')) aria-current="page" @endif>
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M1 3h13v13H1z"/>
                                <path d="M14 8h4l3 3v5h-7z"/>
                                <circle cx="5.5" cy="18.5" r="1.5"/>
                                <circle cx="18.5" cy="18.5" r="1.5"/>
                            </svg>
                            <span>Suppliers</span>
                        </a>
                    @endif

                    @if (Route::has('stock-records.index'))
                        <a class="app-nav__link {{ request()->routeIs('stock-records.*') ? 'active' : '' }}"
                           href="{{ route('stock-records.index') }}"
                           @if (request()->routeIs('stock-records.*')) aria-current="page" @endif>
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M4 7h13"/>
                                <path d="M14 4l3 3-3 3"/>
                                <path d="M20 17H7"/>
                                <path d="M10 14l-3 3 3 3"/>
                            </svg>
                            <span>Stock log</span>
                        </a>
                    @endif

                    @if (Route::has('purchase-orders.index'))
                        <a class="app-nav__link {{ request()->routeIs('purchase-orders.*') ? 'active' : '' }}"
                           href="{{ route('purchase-orders.index') }}"
                           @if (request()->routeIs('purchase-orders.*')) aria-current="page" @endif>
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M9 4h6v3H9z"/>
                                <path d="M7 7h10v13H7z"/>
                                <path d="M10 11h4"/>
                                <path d="M10 15h4"/>
                            </svg>
                            <span>Purchase orders</span>
                        </a>
                    @endif

                    @if (Route::has('reports.index'))
                        <a class="app-nav__link {{ request()->routeIs('reports.*') ? 'active' : '' }}"
                           href="{{ route('reports.index') }}"
                           @if (request()->routeIs('reports.*')) aria-current="page" @endif>
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M4 19v-8"/>
                                <path d="M10 19V5"/>
                                <path d="M16 19v-5"/>
                                <path d="M3 19h18"/>
                            </svg>
                            <span>Reports</span>
                        </a>
                    @endif
                </nav>

                <div class="app-sidebar__foot">
                    <span>Good food. Good mood.</span>
                </div>
            </div>
        </aside><div x-show="sidebarOpen" x-cloak x-transition.opacity @click="sidebarOpen = false" class="fixed inset-0 z-[1040] bg-black/50 lg:hidden"></div>

        <div class="app-main">
            <header class="app-topbar">
                <button class="app-menu-toggle d-lg-none" type="button" @click="sidebarOpen = true" :aria-expanded="sidebarOpen.toString()" aria-controls="appSidebar" aria-label="Open navigation">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M4 7h16M4 12h16M4 17h16"/>
                    </svg>
                </button>

                <span class="app-topbar__brand d-lg-none">CaféStock</span>

                <div class="app-topbar__actions">
                    <div class="dropdown" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
                        <button class="app-user dropdown-toggle" type="button" @click="open = !open" :aria-expanded="open.toString()">
                            <span class="app-avatar">{{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}</span>
                            <span class="app-user__name d-none d-sm-inline">{{ Auth::user()->name }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" data-bs-popper="static" :class="{ 'show': open }">
                            @if (Route::has('profile.edit'))
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a></li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Log out</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </header>

            <main class="app-content">
                @yield('content')
            </main>

            <footer class="app-footer">
                <span>CaféStock</span>
                <span>{{ Auth::user()->name }}</span>
            </footer>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
