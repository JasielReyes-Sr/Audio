@php $c = $cliente ?? null; @endphp

<div class="row g-3">
    <div class="col-12 col-md-6">
        <label class="form-label">Nombre</label>
        <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror"
               value="{{ old('nombre', $c->nombre ?? '') }}">
        @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12 col-md-3">
        <label class="form-label">Tipo de cliente</label>
        <select name="tipo_cliente" class="form-select @error('tipo_cliente') is-invalid @enderror">
            <option value="">Selecciona</option>
            @foreach (['Persona', 'Empresa'] as $tipo)
                <option value="{{ $tipo }}" @selected(old('tipo_cliente', $c->tipo_cliente ?? '') == $tipo)>{{ $tipo }}</option>
            @endforeach
        </select>
        @error('tipo_cliente') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12 col-md-3">
        <label class="form-label">Estado</label>
        <select name="estado" class="form-select @error('estado') is-invalid @enderror">
            @foreach (['Activo', 'Inactivo'] as $estado)
                <option value="{{ $estado }}" @selected(old('estado', $c->estado ?? 'Activo') == $estado)>{{ $estado }}</option>
            @endforeach
        </select>
        @error('estado') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12 col-md-6">
        <label class="form-label">Identidad (opcional)</label>
        <input type="text" name="identidad" class="form-control @error('identidad') is-invalid @enderror"
               value="{{ old('identidad', $c->identidad ?? '') }}">
        @error('identidad') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12 col-md-6">
        <label class="form-label">Nombre de la empresa (si es Empresa)</label>
        <input type="text" name="nombre_empresa" class="form-control @error('nombre_empresa') is-invalid @enderror"
               value="{{ old('nombre_empresa', $c->nombre_empresa ?? '') }}">
        @error('nombre_empresa') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12 col-md-6">
        <label class="form-label">Teléfono</label>
        <input type="text" name="telefono" class="form-control @error('telefono') is-invalid @enderror"
               value="{{ old('telefono', $c->telefono ?? '') }}">
        @error('telefono') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12 col-md-6">
        <label class="form-label">Correo electrónico</label>
        <input type="email" name="correo_electronico" class="form-control @error('correo_electronico') is-invalid @enderror"
               value="{{ old('correo_electronico', $c->correo_electronico ?? '') }}">
        @error('correo_electronico') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label class="form-label">Dirección</label>
        <textarea name="direccion" rows="3" class="form-control @error('direccion') is-invalid @enderror">{{ old('direccion', $c->direccion ?? '') }}</textarea>
        @error('direccion') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>