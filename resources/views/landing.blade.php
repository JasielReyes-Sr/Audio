@extends('layouts.public')

@section('title', 'Productora Audiovisual y Agencia de Contenido Digital')

@section('content')

    {{-- 3. Sección principal con imagen y descripción + 8. Botón de información o cotización --}}
    <section id="inicio" class="text-white text-center d-flex align-items-center"
             style="min-height: 100vh; background: linear-gradient(rgba(0,0,0,.6), rgba(0,0,0,.6)), url('{{ asset('images/hero.jpg') }}') center/cover, #212529;">
        <div class="container">
            <h1 class="display-4 fw-bold">Productora Audiovisual</h1>
            <p class="lead">Empresa dedicada a la producción audiovisual y creación de contenido digital.</p>
            <a href="mailto:contacto@productora.com?subject=Solicitud de información o cotización"
               class="btn btn-primary btn-lg">Solicitar información o cotización</a>
        </div>
    </section>

    {{-- 4. Presentación de los servicios audiovisuales --}}
    <section id="servicios" class="py-5">
        <div class="container">
            <h2 class="text-center mb-4">Servicios</h2>
            <div class="row g-4">
                @forelse ($servicios as $servicio)
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title">{{ $servicio->nombre }}</h5>
                                <p class="card-text">{{ $servicio->descripcion }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-center">No hay servicios disponibles.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- 5. Paquetes de producción disponibles --}}
    <section id="paquetes" class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-4">Paquetes de producción</h2>
            <div class="row g-4">
                @forelse ($paquetes as $paquete)
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title">{{ $paquete->nombre }}</h5>
                                <p class="card-text">{{ $paquete->descripcion }}</p>
                                <p class="mb-1"><strong>Precio:</strong> {{ number_format($paquete->precio, 2) }}</p>
                                <p><strong>Duración:</strong> {{ $paquete->duracion }}</p>
                                <ul class="mb-0">
                                    @foreach ($paquete->servicios as $servicio)
                                        <li>{{ $servicio->nombre }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-center">No hay paquetes disponibles.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- 6. Galería de fotografías y videos de trabajos realizados --}}
    <section id="galeria" class="py-5">
        <div class="container">
            <h2 class="text-center mb-4">Galería de trabajos realizados</h2>
            <div class="row g-3">
                @foreach (range(1, 6) as $i)
                    <div class="col-6 col-md-4">
                        <img src="{{ asset('images/galeria/' . $i . '.jpg') }}" class="img-fluid rounded w-100"
                             alt="Trabajo realizado {{ $i }}">
                    </div>
                @endforeach
                @foreach ([1, 2] as $v)
                    <div class="col-12 col-md-6">
                        <video controls class="w-100 rounded">
                            <source src="{{ asset('videos/muestra' . $v . '.mp4') }}" type="video/mp4">
                        </video>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 7. Información de contacto + 9. Enlaces a redes sociales --}}
    <section id="contacto" class="py-5 bg-light">
        <div class="container text-center">
            <h2 class="mb-4">Contacto</h2>
            <p class="mb-1"><strong>Teléfono:</strong> 9999-9999</p>
            <p class="mb-1"><strong>Correo:</strong> contacto@productora.com</p>
            <p class="mb-4"><strong>Dirección:</strong> Col. Ejemplo, Tegucigalpa, Honduras</p>

            <p class="mb-2"><strong>Redes sociales</strong></p>
            <a href="https://www.facebook.com/" target="_blank" class="btn btn-outline-dark me-2">Facebook</a>
            <a href="https://www.instagram.com/" target="_blank" class="btn btn-outline-dark me-2">Instagram</a>
            <a href="https://www.tiktok.com/" target="_blank" class="btn btn-outline-dark">TikTok</a>
        </div>
    </section>

@endsection