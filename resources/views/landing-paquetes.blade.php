@extends('layouts.public')

@section('title', 'Nuestros paquetes')

@section('content')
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
                <a href="{{ route('landing') }}" class="btn btn-primary">Volver al inicio</a>
            </div>
        </div>
    </section>
@endsection
