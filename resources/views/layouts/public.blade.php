<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    {{-- 1. Encabezado con nombre y logotipo + 2. Menú de navegación --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('landing') }}">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" height="32" class="me-2">
            KING Audiovisual
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item"><a class="nav-link" href="{{ route('landing') }}#inicio">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('landing') }}#servicios">Servicios</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('landing') }}#paquetes">Paquetes</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('landing') }}#galeria">Galería</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('landing') }}#contacto">Contacto</a></li>

                    {{-- Sesión: iniciar sesión / panel / cerrar sesión --}}
                    @guest
                        <li class="nav-item ms-lg-3">
                            <a class="btn btn-primary btn-sm px-3" href="{{ route('login') }}">Iniciar sesión</a>
                        </li>
                    @else
                        @if (auth()->user()->role === 'admin')
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('dashboard') }}">Ir al panel</a>
                            </li>
                        @endif
                        <li class="nav-item ms-lg-3">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-outline-light btn-sm px-3">
                                    Cerrar sesión ({{ auth()->user()->name }})
                                </button>
                            </form>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    @yield('content')

    {{-- 10. Pie de página con información del negocio --}}
    <footer class="bg-dark text-light py-4">
        <div class="container text-center">
            <p class="mb-1">Productora Audiovisual y Agencia de Contenido Digital</p>
            <p class="mb-1">El Centro, Tegucigalpa, Honduras</p>
            <p class="mb-0">Tel. 88228509 | King@productora.com</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        :root {
            --negro: #0a0a0a;
            --negro-alterno: #121212;
            --gris-oscuro: #1a1a1a;
            --rojo: #c1121f;
            --rojo-hover: #e01e2d;
            --texto-claro: #c9c9c9;
        }

        html { scroll-behavior: smooth; }
        section { scroll-margin-top: 70px; }

        body {
            font-family: 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: var(--negro);
        }

        .navbar {
            background: var(--negro) !important;
            border-bottom: 3px solid var(--rojo);
        }
        .navbar-brand { font-weight: 700; letter-spacing: .5px; }
        .nav-link {
            text-transform: uppercase;
            font-size: .85rem;
            letter-spacing: 1px;
        }
        .nav-link:hover { color: var(--rojo-hover) !important; }

        #inicio h1 {
            font-size: clamp(2.2rem, 6vw, 4rem);
            letter-spacing: 2px;
            text-transform: uppercase;
            text-shadow: 0 2px 10px rgba(0, 0, 0, .7);
        }
        #inicio .lead {
            max-width: 640px;
            margin: 1rem auto 2rem;
            color: rgba(255, 255, 255, .85);
        }
        #inicio .btn {
            padding: .8rem 2.2rem;
            border-radius: 50px;
            letter-spacing: .5px;
        }

        section.py-5 {
            padding-top: 5rem !important;
            padding-bottom: 5rem !important;
        }

        #servicios, #galeria {
            background: var(--negro) !important;
            color: var(--texto-claro);
        }
        #paquetes, #contacto {
            background: var(--negro-alterno) !important;
            color: var(--texto-claro);
        }
        #servicios h1, #servicios h2, #servicios h3, #servicios h4, #servicios h5,
        #paquetes h1, #paquetes h2, #paquetes h3, #paquetes h4, #paquetes h5,
        #galeria h1, #galeria h2, #galeria h3, #galeria h4, #galeria h5,
        #contacto h1, #contacto h2, #contacto h3, #contacto h4, #contacto h5,
        #servicios strong, #paquetes strong, #contacto strong {
            color: #fff !important;
        }
        #servicios p, #paquetes p, #paquetes li, #contacto p, #contacto li,
        .text-muted, .text-dark {
            color: var(--texto-claro) !important;
        }

        .titulo-seccion {
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 700;
        }
        .titulo-seccion::after {
            content: '';
            display: block;
            width: 60px;
            height: 4px;
            background: var(--rojo);
            margin: .75rem auto 0;
            border-radius: 2px;
        }

        .card {
            background: var(--gris-oscuro) !important;
            color: var(--texto-claro);
            border: 0;
            border-top: 4px solid var(--rojo);
            border-radius: 10px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, .6);
            transition: transform .25s, box-shadow .25s;
        }
        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 26px rgba(193, 18, 31, .3);
        }
        .card-title { font-weight: 700; color: #fff !important; }
        .precio-paquete, .precio-paquete strong { font-size: 1.25rem; color: var(--rojo-hover) !important; }
        #paquetes ul { padding-left: 1.1rem; }

        .btn-primary,
        #contacto .btn,
        #contacto a.btn-outline-dark {
            background: var(--rojo) !important;
            border: 2px solid var(--rojo) !important;
            color: #fff !important;
            font-weight: 600;
        }
        .btn-primary:hover,
        #contacto .btn:hover,
        #contacto a.btn-outline-dark:hover {
            background: var(--rojo-hover) !important;
            border-color: var(--rojo-hover) !important;
            color: #fff !important;
        }
        #contacto .btn {
            border-radius: 50px;
            padding: .5rem 1.4rem;
        }

        .galeria-img {
            height: 250px;
            object-fit: cover;
            border-radius: 10px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, .5);
            transition: transform .3s, filter .3s;
        }
        .galeria-img:hover {
            transform: translateY(-4px);
            filter: brightness(1.1);
        }

        footer {
            background: var(--negro) !important;
            border-top: 3px solid var(--rojo);
        }
        footer p { font-size: .9rem; color: rgba(255, 255, 255, .75); }
    </style>
</body>
</html>