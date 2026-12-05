@php $s = $servicio ?? null; @endphp

<div class="row g-3">
    <div class="col-12 col-md-6">
        <label class="form-label">Nombre</label>
        <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror"
               value="{{ old('nombre', $s->nombre ?? '') }}">
        @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12 col-md-4">
        <label class="form-label">Categoría</label>
        <input type="text" name="categoria" class="form-control @error('categoria') is-invalid @enderror"
               value="{{ old('categoria', $s->categoria ?? '') }}">
        @error('categoria') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12 col-md-2">
        <label class="form-label">Estado</label>
        <select name="estado" class="form-select @error('estado') is-invalid @enderror">
            @foreach (['Activo', 'Inactivo'] as $estado)
                <option value="{{ $estado }}" @selected(old('estado', $s->estado ?? 'Activo') == $estado)>{{ $estado }}</option>
            @endforeach
        </select>
        @error('estado') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12 col-md-6">
        <label class="form-label">Precio base</label>
        <input type="number" step="0.01" min="0" name="precio_base" class="form-control @error('precio_base') is-invalid @enderror"
               value="{{ old('precio_base', $s->precio_base ?? '') }}">
        @error('precio_base') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12 col-md-6">
        <label class="form-label">Duración estimada</label>
        <input type="number" min="1" name="duracion_estimada" class="form-control @error('duracion_estimada') is-invalid @enderror"
               value="{{ old('duracion_estimada', $s->duracion_estimada ?? '') }}">
        @error('duracion_estimada') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label class="form-label">Descripción</label>
        <textarea name="descripcion" rows="3" class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion', $s->descripcion ?? '') }}</textarea>
        @error('descripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>