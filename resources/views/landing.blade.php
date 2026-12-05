@extends('layouts.public')

@section('title', 'Productora Audiovisual y Agencia de Contenido Digital')

@section('content')

    {{-- 3. Sección principal con imagen y descripción + 8. Botón de información o cotización --}}
    <section id="inicio" class="text-white text-center d-flex align-items-center"
             style="min-height: 100vh; background: linear-gradient(rgba(0,0,0,.6), rgba(0,0,0,.6)), url('{{ asset('images/hero.jpg') }}') center/cover, #212529;">
        <div class="container">
            <h1 class="display-4 fw-bold">KING AUDIOVISUAL</h1>
            <p class="lead">Empresa dedicada a la producción audiovisual y creación de contenido digital.</p>
            @guest
            <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Solicitar cotización</a>
            @else
            <button type="button" class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#modalCotizacion">Solicitar cotización</button>
            @endguest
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
            <div class="text-center mt-4">
                <a href="{{ route('landing.servicios') }}" class="btn btn-primary">Ver más</a>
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
            <div class="text-center mt-4">
                <a href="{{ route('landing.paquetes') }}" class="btn btn-primary">Ver más</a>
            </div>
        </div>
    </section>

{{-- 6. Galería de fotografías de trabajos realizados --}}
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
            </div>
        </div>
    </section>        

    {{-- 7. Información de contacto + 9. Enlaces a redes sociales --}}
    <section id="contacto" class="py-5 bg-light">
        <div class="container text-center">
            <h2 class="mb-4">Contacto</h2>
            <p class="mb-1"><strong>Teléfono:</strong> 8822-8509</p>
            <p class="mb-1"><strong>Correo:</strong> kings@productora.com</p>
            <p class="mb-4"><strong>Dirección:</strong> Centro, La Ceiba, Honduras</p>

            <p class="mb-2"><strong>Redes sociales</strong></p>
            <a href="https://www.facebook.com/" target="_blank" class="btn btn-outline-dark me-2">Facebook</a>
            <a href="https://www.instagram.com/" target="_blank" class="btn btn-outline-dark me-2">Instagram</a>
            <a href="https://www.tiktok.com/" target="_blank" class="btn btn-outline-dark">TikTok</a>
        </div>
    </section>
    @auth
<div class="modal fade" id="modalCotizacion" tabindex="-1" aria-labelledby="tituloCotizacion" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-bg-dark">
            <form id="formCotizacion">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title" id="tituloCotizacion">Solicitar cotización</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label for="cotNombre" class="form-label">Nombre</label>
                        <input type="text" id="cotNombre" class="form-control"
                               value="{{ auth()->user()->name }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="cotCorreo" class="form-label">Correo</label>
                        <input type="email" id="cotCorreo" class="form-control"
                               value="{{ auth()->user()->email }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="cotInteres" class="form-label">¿Qué te interesa?</label>
                        <select id="cotInteres" class="form-select" required>
                            <option value="">Selecciona una opción</option>
                            <optgroup label="Paquetes">
                                @foreach ($paquetes as $paquete)
                                    <option value="Paquete: {{ $paquete->nombre }}">{{ $paquete->nombre }}</option>
                                @endforeach
                            </optgroup>
                            <optgroup label="Servicios">
                                @foreach ($servicios as $servicio)
                                    <option value="Servicio: {{ $servicio->nombre }}">{{ $servicio->nombre }}</option>
                                @endforeach
                            </optgroup>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="cotMensaje" class="form-label">Mensaje</label>
                        <textarea id="cotMensaje" class="form-control" rows="3" required
                                  placeholder="Cuéntanos qué necesitas, fecha y lugar"></textarea>
                    </div>
                </div>

                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Enviar solicitud</button>
                </div>
            </form>
        </div>
    </div>
</div>
<div id="avisoCotizacion" class="alert alert-success position-fixed top-0 start-50 translate-middle-x mt-5 shadow d-none"
     style="z-index: 2000;" role="alert">
    Solicitud enviada
</div>

<script>
    window.addEventListener('load', function () {
        const form = document.getElementById('formCotizacion');
        const aviso = document.getElementById('avisoCotizacion');
        const modalEl = document.getElementById('modalCotizacion');

        form.addEventListener('submit', function (e) {
            e.preventDefault();

           
            bootstrap.Modal.getOrCreateInstance(modalEl).hide();

            
            form.reset();

            
            aviso.classList.remove('d-none');
            setTimeout(function () {
                aviso.classList.add('d-none');
            }, 4000);
        });
    });
</script>
@endauth



@endsection