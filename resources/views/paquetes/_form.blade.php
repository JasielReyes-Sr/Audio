@php

    $seleccionados = old('servicios', isset($paquete) ? $paquete->servicios->pluck('id')->toArray() : []);
@endphp

<div class="row g-3">
    <div class="col-12 col-md-6">
        <label for="nombre" class="form-label">Nombre</label>
        <input type="text" name="nombre" id="nombre"
               class="form-control @error('nombre') is-invalid @enderror"
               value="{{ old('nombre', $paquete->nombre ?? '') }}">
        @error('nombre')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-6 col-md-2">
        <label for="precio" class="form-label">Precio</label>
        <input type="number" step="0.01" min="0" name="precio" id="precio"
               class="form-control @error('precio') is-invalid @enderror"
               value="{{ old('precio', $paquete->precio ?? '') }}">
        @error('precio')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-6 col-md-2">
        <label for="duracion" class="form-label">Duración</label>
        <input type="number" min="1" name="duracion" id="duracion"
               class="form-control @error('duracion') is-invalid @enderror"
               value="{{ old('duracion', $paquete->duracion ?? '') }}">
        @error('duracion')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-2">
        <label for="estado" class="form-label">Estado</label>
        <select name="estado" id="estado" class="form-select @error('estado') is-invalid @enderror">
            <option value="Activo" {{ old('estado', $paquete->estado ?? 'Activo') == 'Activo' ? 'selected' : '' }}>Activo</option>
            <option value="Inactivo" {{ old('estado', $paquete->estado ?? 'Activo') == 'Inactivo' ? 'selected' : '' }}>Inactivo</option>
        </select>
        @error('estado')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="descripcion" class="form-label">Descripción</label>
        <textarea name="descripcion" id="descripcion" rows="3"
                  class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion', $paquete->descripcion ?? '') }}</textarea>
        @error('descripcion')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label class="form-label">Servicios del paquete</label>
        <div class="row g-2">
            @foreach ($servicios as $servicio)
                <div class="col-12 col-md-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="servicios[]"
                               value="{{ $servicio->id }}" id="servicio{{ $servicio->id }}"
                               {{ in_array($servicio->id, $seleccionados) ? 'checked' : '' }}>
                        <label class="form-check-label" for="servicio{{ $servicio->id }}">
                            {{ $servicio->nombre }}
                        </label>
                    </div>
                </div>
            @endforeach
        </div>
        @error('servicios')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>
</div>