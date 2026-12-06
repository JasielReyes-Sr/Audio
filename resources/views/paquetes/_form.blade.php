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

    <div class="col-12 col-md-3">
        <label for="precio" class="form-label">Precio</label>
        <input type="number" step="0.01" min="0" name="precio" id="precio"
               class="form-control @error('precio') is-invalid @enderror"
               value="{{ old('precio', $paquete->precio ?? '') }}">
        @error('precio')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-3">
        <label for="duracion" class="form-label">Duración (horas)</label>
        <input type="number" min="1" name="duracion" id="duracion"
               class="form-control @error('duracion') is-invalid @enderror"
               value="{{ old('duracion', $paquete->duracion ?? '') }}">
        @error('duracion')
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

    <div class="col-12 col-md-3">
        <label for="estado" class="form-label">Estado</label>
        <select name="estado" id="estado" class="form-select @error('estado') is-invalid @enderror">
            <option value="Activo" {{ old('estado', $paquete->estado ?? 'Activo') == 'Activo' ? 'selected' : '' }}>Activo</option>
            <option value="Inactivo" {{ old('estado', $paquete->estado ?? 'Activo') == 'Inactivo' ? 'selected' : '' }}>Inactivo</option>
        </select>
        @error('estado')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
