@extends('layouts.admin')

@section('title', 'Detalle del servicio')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">{{ $servicio->nombre }}</h1>
        <span class="badge {{ $servicio->estado == 'Activo' ? 'text-bg-success' : 'text-bg-secondary' }}">
            {{ $servicio->estado }}
        </span>
    </div>

    <div class="card card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3">Categoría</dt>
            <dd class="col-sm-9">{{ $servicio->categoria }}</dd>

            <dt class="col-sm-3">Descripción</dt>
            <dd class="col-sm-9">{{ $servicio->descripcion }}</dd>

            <dt class="col-sm-3">Precio base</dt>
            <dd class="col-sm-9">{{ number_format($servicio->precio_base, 2) }}</dd>

            <dt class="col-sm-3">Duración estimada</dt>
            <dd class="col-sm-9">{{ $servicio->duracion_estimada }}</dd>

            <dt class="col-sm-3">Registrado</dt>
            <dd class="col-sm-9">{{ $servicio->created_at?->format('d/m/Y') }}</dd>

            <dt class="col-sm-3">Última modificación</dt>
            <dd class="col-sm-9 mb-0">{{ $servicio->updated_at?->format('d/m/Y') }}</dd>
        </dl>
    </div>

    <div class="mt-3 d-flex gap-2">
        <a href="{{ route('servicios.edit', $servicio) }}" class="btn btn-primary">Editar</a>
        <a href="{{ route('servicios.index') }}" class="btn btn-outline-secondary">Volver</a>
    </div>
@endsection