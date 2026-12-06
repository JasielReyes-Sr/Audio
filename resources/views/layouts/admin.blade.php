<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Panel administrativo')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        .sidebar { width: 250px; min-height: 100vh; }
        .sidebar .nav-link { color: #cfd4da; }
        .sidebar .nav-link:hover { background: #343a40; color: #fff; }
        .sidebar .nav-link.active { background: #0d6efd; color: #fff; }
        .offcanvas-lg.sidebar { background: #212529; }
    </style>
    @stack('styles')
</head>
<body class="bg-light">

<div class="d-flex">

    {{-- Menú lateral --}}
    <div class="offcanvas-lg offcanvas-start sidebar text-bg-dark p-3" tabindex="-1" id="menuLateral">
        <div class="d-flex align-items-center mb-3">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" height="36" class="me-2">
            <span class="fs-5 fw-semibold">Productora</span>
            <button type="button" class="btn-close btn-close-white ms-auto d-lg-none"
                    data-bs-dismiss="offcanvas" data-bs-target="#menuLateral"></button>
        </div>
        <hr class="mt-0">

        <ul class="nav nav-pills flex-column gap-1">
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2 me-2"></i>Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('clientes.index') }}" class="nav-link {{ request()->routeIs('clientes.*') ? 'active' : '' }}">
                    <i class="bi bi-people me-2"></i>Clientes
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('servicios.index') }}" class="nav-link {{ request()->routeIs('servicios.*') ? 'active' : '' }}">
                    <i class="bi bi-camera-reels me-2"></i>Servicios
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('equipos.index') }}" class="nav-link {{ request()->routeIs('equipos.*') ? 'active' : '' }}">
                    <i class="bi bi-camera me-2"></i>Equipos
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('paquetes.index') }}" class="nav-link {{ request()->routeIs('paquetes.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam me-2"></i>Paquetes
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('proyectos.index') }}" class="nav-link {{ request()->routeIs('proyectos.*') ? 'active' : '' }}">
                    <i class="bi bi-film me-2"></i>Proyectos
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('pagos.index') }}" class="nav-link {{ request()->routeIs('pagos.*') ? 'active' : '' }}">
                    <i class="bi bi-cash-coin me-2"></i>Pagos
                </a>
            </li>
        </ul>

        <hr>
        <a href="{{ route('landing') }}" class="nav-link small" target="_blank">
            <i class="bi bi-box-arrow-up-right me-2"></i>Ver sitio público
        </a>
    </div>

    {{-- Contenido --}}
    <div class="flex-grow-1">

        {{-- Barra superior --}}
        <nav class="navbar bg-white border-bottom px-3">
            <button class="btn btn-outline-secondary d-lg-none" type="button"
                    data-bs-toggle="offcanvas" data-bs-target="#menuLateral">
                <i class="bi bi-list"></i>
            </button>

            <div class="ms-auto d-flex align-items-center">
                <span class="me-3">
                    <i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger">
                        <i class="bi bi-box-arrow-right me-1"></i>Cerrar sesión
                    </button>
                </form>
            </div>
        </nav>

        <main class="p-4">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>