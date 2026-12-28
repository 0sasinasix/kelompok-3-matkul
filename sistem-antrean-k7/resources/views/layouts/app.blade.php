<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Antrean Klinik') · UNISA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body @class(['display-page' => request()->routeIs('display')])>
    @auth
        @php
            $dashboardRoute = match (auth()->user()->role) {
                'registration' => 'dashboard.registration',
                'doctor' => 'dashboard.doctor',
                'pharmacy' => 'dashboard.pharmacy',
                'admin' => 'dashboard.admin',
                default => 'dashboard',
            };
        @endphp
    @endauth

    <nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
        <div class="container-fluid px-lg-4">
            <a class="navbar-brand" href="{{ auth()->check() ? route('dashboard') : route('display') }}">
                Antrean Klinik <span class="text-muted fw-normal">UNISA</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#primaryNavigation" aria-controls="primaryNavigation" aria-expanded="false" aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="primaryNavigation">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('display') }}">Display Antrean</a>
                    </li>
                    @auth
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route($dashboardRoute) }}">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <span class="navbar-text">{{ auth()->user()->name }} <span class="badge text-bg-light">{{ auth()->user()->role }}</span></span>
                        </li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="btn btn-outline-secondary btn-sm" type="submit">Keluar</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item"><a class="btn btn-primary btn-sm" href="{{ route('login') }}">Masuk petugas</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            @auth
                @unless(request()->routeIs('display'))
                    <aside class="col-lg-2 app-sidebar d-none d-lg-block p-3">
                        <div class="small text-uppercase text-muted fw-semibold mb-2">Menu</div>
                        <a class="sidebar-link {{ request()->routeIs('dashboard*') ? 'active' : '' }}" href="{{ route($dashboardRoute) }}">Dashboard</a>
                        <a class="sidebar-link {{ request()->routeIs('display') ? 'active' : '' }}" href="{{ route('display') }}">Display Antrean</a>
                    </aside>
                @endunless
            @endauth

            <main class="col p-3 p-lg-4">
                <x-alerts />
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
