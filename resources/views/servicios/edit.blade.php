@extends('layouts.admin')

@section('title', 'Editar servicio')

@section('content')
    <h1 class="h3 mb-3">Editar servicio</h1>

    <form method="POST" action="{{ route('servicios.update', $servicio) }}" class="card card-body">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label class="form-label">Nombre</label>
                <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror"
                       value="{{ old('nombre', $servicio->nombre) }}">
                @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12 col-md-4">
                <label class="form-label">Categoría</label>
                <select name="categoria" class="form-select @error('categoria') is-invalid @enderror">
                    <option value="">Selecciona</option>
                    @foreach ($categorias as $categoria)
                        <option value="{{ $categoria }}" @selected(old('categoria', $servicio->categoria) == $categoria)>{{ $categoria }}</option>
                    @endforeach
                </select>
                @error('categoria') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12 col-md-2">
                <label class="form-label">Estado</label>
                <select name="estado" class="form-select @error('estado') is-invalid @enderror">
                    @foreach (['Activo', 'Inactivo'] as $estado)
                        <option value="{{ $estado }}" @selected(old('estado', $servicio->estado) == $estado)>{{ $estado }}</option>
                    @endforeach
                </select>
                @error('estado') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12 col-md-6">
                <label class="form-label">Precio base</label>
                <input type="number" step="0.01" min="0" name="precio_base"
                       class="form-control @error('precio_base') is-invalid @enderror"
                       value="{{ old('precio_base', $servicio->precio_base) }}">
                @error('precio_base') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12 col-md-6">
                <label class="form-label">Duración estimada</label>
                <input type="number" min="1" name="duracion_estimada"
                       class="form-control @error('duracion_estimada') is-invalid @enderror"
                       value="{{ old('duracion_estimada', $servicio->duracion_estimada) }}">
                @error('duracion_estimada') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12">
                <label class="form-label">Descripción</label>
                <textarea name="descripcion" rows="3"
                          class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion', $servicio->descripcion) }}</textarea>
                @error('descripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Actualizar</button>
            <a href="{{ route('servicios.index') }}" class="btn btn-outline-secondary">Cancelar</a>
        </div>
    </form>
@endsection