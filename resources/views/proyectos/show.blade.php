@extends('layouts.admin')

@section('title', 'Detalle del proyecto')

@section('content')
    @php
        $colores = [
            'Pendiente' => 'warning',
            'En producción' => 'info',
            'En revisión' => 'primary',
            'Entregado' => 'success',
            'Cancelado' => 'danger',
        ];
    @endphp

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">{{ $proyecto->nombre_proyecto }}</h1>
        <span class="badge text-bg-{{ $colores[$proyecto->estado] ?? 'secondary' }} fs-6">{{ $proyecto->estado }}</span>
    </div>

    <div class="row g-3">
        <div class="col-12 col-lg-7">
            <div class="card card-body h-100">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Cliente</dt>
                    <dd class="col-sm-8">{{ $proyecto->cliente->nombre ?? '-' }}
                        @if ($proyecto->cliente)
                            <div class="small text-muted">{{ $proyecto->cliente->telefono }} · {{ $proyecto->cliente->correo_electronico }}</div>
                        @endif
                    </dd>

                    <dt class="col-sm-4">Paquete</dt>
                    <dd class="col-sm-8">{{ $proyecto->paquete->nombre ?? 'Sin paquete' }}</dd>

                    <dt class="col-sm-4">Tipo</dt>
                    <dd class="col-sm-8">{{ $proyecto->tipo_proyecto }}</dd>

                    <dt class="col-sm-4">Inicio</dt>
                    <dd class="col-sm-8">{{ $proyecto->fecha_inicio?->format('d/m/Y') }}</dd>

                    <dt class="col-sm-4">Entrega</dt>
                    <dd class="col-sm-8">{{ $proyecto->fecha_entrega?->format('d/m/Y') }}</dd>

                    <dt class="col-sm-4">Lugar</dt>
                    <dd class="col-sm-8">{{ $proyecto->lugar_produccion }}</dd>

                    <dt class="col-sm-4">Descripción</dt>
                    <dd class="col-sm-8">{{ $proyecto->descripcion }}</dd>

                    <dt class="col-sm-4">Presupuesto</dt>
                    <dd class="col-sm-8">{{ number_format($proyecto->presupuesto_total, 2) }}</dd>

                    <dt class="col-sm-4">Total pagado</dt>
                    <dd class="col-sm-8">{{ number_format($proyecto->total_pagado, 2) }}</dd>

                    <dt class="col-sm-4">Saldo pendiente</dt>
                    <dd class="col-sm-8 mb-0">{{ number_format($proyecto->saldo_pendiente, 2) }}</dd>
                </dl>
            </div>
        </div>

        <div class="col-12 col-lg-5">
            <div class="card h-100">
                <div class="card-header fw-semibold">Servicios contratados</div>
                <ul class="list-group list-group-flush">
                    @forelse ($proyecto->servicios as $servicio)
                        <li class="list-group-item">{{ $servicio->nombre }}</li>
                    @empty
                        <li class="list-group-item text-muted">Sin servicios.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    <div class="mt-3 d-flex gap-2">
        <a href="{{ route('proyectos.edit', $proyecto) }}" class="btn btn-primary">Editar</a>
        <a href="{{ route('proyectos.index') }}" class="btn btn-outline-secondary">Volver</a>
    </div>
@endsection