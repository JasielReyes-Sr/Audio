<div class="row g-3">
    <div class="col-12 col-md-6">
        <label for="nombre" class="form-label">Nombre</label>
        <input type="text" name="nombre" id="nombre"
               class="form-control @error('nombre') is-invalid @enderror"
               value="{{ old('nombre', $equipo->nombre ?? '') }}">
        @error('nombre')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="categoria" class="form-label">Categoría</label>
        <input type="text" name="categoria" id="categoria"
               class="form-control @error('categoria') is-invalid @enderror"
               value="{{ old('categoria', $equipo->categoria ?? '') }}">
        @error('categoria')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="descripcion" class="form-label">Descripción</label>
        <textarea name="descripcion" id="descripcion" rows="3"
                  class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion', $equipo->descripcion ?? '') }}</textarea>
        @error('descripcion')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-3">
        <label for="cantidad_total" class="form-label">Cantidad total</label>
        <input type="number" name="cantidad_total" id="cantidad_total" min="0"
               class="form-control @error('cantidad_total') is-invalid @enderror"
               value="{{ old('cantidad_total', $equipo->cantidad_total ?? '') }}">
        @error('cantidad_total')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-3">
        <label for="cantidad_disponible" class="form-label">Cantidad disponible</label>
        <input type="number" name="cantidad_disponible" id="cantidad_disponible" min="0"
               class="form-control @error('cantidad_disponible') is-invalid @enderror"
               value="{{ old('cantidad_disponible', $equipo->cantidad_disponible ?? '') }}">
        @error('cantidad_disponible')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-3">
        <label for="precio_alquiler" class="form-label">Precio de alquiler</label>
        <input type="number" step="0.01" min="0" name="precio_alquiler" id="precio_alquiler"
               class="form-control @error('precio_alquiler') is-invalid @enderror"
               value="{{ old('precio_alquiler', $equipo->precio_alquiler ?? '') }}">
        @error('precio_alquiler')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-3">
        <label for="estado" class="form-label">Estado</label>
        <select name="estado" id="estado" class="form-select @error('estado') is-invalid @enderror">
            <option value="Activo" {{ old('estado', $equipo->estado ?? 'Activo') == 'Activo' ? 'selected' : '' }}>Activo</option>
            <option value="Inactivo" {{ old('estado', $equipo->estado ?? 'Activo') == 'Inactivo' ? 'selected' : '' }}>Inactivo</option>
        </select>
        @error('estado')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>