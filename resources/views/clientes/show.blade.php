@extends('layouts.admin')

@section('title', 'Detalle del cliente')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">{{ $cliente->nombre }}</h1>
        <span class="badge {{ $cliente->estado == 'Activo' ? 'text-bg-success' : 'text-bg-secondary' }}">
            {{ $cliente->estado }}
        </span>
    </div>

    <div class="card card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3">Tipo de cliente</dt>
            <dd class="col-sm-9">{{ $cliente->tipo_cliente }}</dd>

            <dt class="col-sm-3">Identidad</dt>
            <dd class="col-sm-9">{{ $cliente->identidad ?? '-' }}</dd>

            <dt class="col-sm-3">Empresa</dt>
            <dd class="col-sm-9">{{ $cliente->nombre_empresa ?? '-' }}</dd>

            <dt class="col-sm-3">Teléfono</dt>
            <dd class="col-sm-9">{{ $cliente->telefono }}</dd>

            <dt class="col-sm-3">Correo</dt>
            <dd class="col-sm-9">{{ $cliente->correo_electronico }}</dd>

            <dt class="col-sm-3">Dirección</dt>
            <dd class="col-sm-9">{{ $cliente->direccion }}</dd>

            <dt class="col-sm-3">Proyectos</dt>
            <dd class="col-sm-9">{{ $cliente->proyectos_count }}</dd>

            <dt class="col-sm-3">Registrado</dt>
            <dd class="col-sm-9">{{ $cliente->created_at?->format('d/m/Y') }}</dd>

            <dt class="col-sm-3">Última modificación</dt>
            <dd class="col-sm-9 mb-0">{{ $cliente->updated_at?->format('d/m/Y') }}</dd>
        </dl>
    </div>

    <div class="mt-3 d-flex gap-2">
        <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-primary">Editar</a>
        <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary">Volver</a>
    </div>
@endsection