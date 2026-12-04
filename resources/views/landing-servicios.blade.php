@extends('layouts.public')

@section('title', 'Nuestros servicios')

@section('content')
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
                <a href="{{ route('landing') }}" class="btn btn-primary">Volver al inicio</a>
            </div>
        </div>
    </section>
@endsection
