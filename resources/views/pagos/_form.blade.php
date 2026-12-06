@php
    $fecha = isset($pago) ? \Illuminate\Support\Carbon::parse($pago->fecha_pago)->format('Y-m-d') : now()->format('Y-m-d');
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <label for="proyecto_id" class="form-label">Proyecto</label>
        <select name="proyecto_id" id="proyecto_id" class="form-select @error('proyecto_id') is-invalid @enderror">
            <option value="">Seleccione un proyecto</option>
            @foreach ($proyectos as $proyecto)
                <option value="{{ $proyecto->id }}"
                    {{ old('proyecto_id', $pago->proyecto_id ?? '') == $proyecto->id ? 'selected' : '' }}>
                    {{ $proyecto->nombre_proyecto }} - {{ $proyecto->cliente->nombre }}
                    (Saldo: {{ number_format($proyecto->saldo_pendiente, 2) }})
                </option>
            @endforeach
        </select>
        @error('proyecto_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="fecha_pago" class="form-label">Fecha de pago</label>
        <input type="date" name="fecha_pago" id="fecha_pago"
               class="form-control @error('fecha_pago') is-invalid @enderror"
               value="{{ old('fecha_pago', $fecha) }}">
        @error('fecha_pago')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="monto" class="form-label">Monto</label>
        <input type="number" step="0.01" min="0" name="monto" id="monto"
               class="form-control @error('monto') is-invalid @enderror"
               value="{{ old('monto', $pago->monto ?? '') }}">
        @error('monto')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="metodo_pago" class="form-label">Método de pago</label>
        <input type="text" name="metodo_pago" id="metodo_pago"
               class="form-control @error('metodo_pago') is-invalid @enderror"
               value="{{ old('metodo_pago', $pago->metodo_pago ?? '') }}">
        @error('metodo_pago')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="referencia" class="form-label">Referencia</label>
        <input type="text" name="referencia" id="referencia"
               class="form-control @error('referencia') is-invalid @enderror"
               value="{{ old('referencia', $pago->referencia ?? '') }}">
        @error('referencia')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="observacion" class="form-label">Observación</label>
        <textarea name="observacion" id="observacion" rows="3"
                  class="form-control @error('observacion') is-invalid @enderror">{{ old('observacion', $pago->observacion ?? '') }}</textarea>
        @error('observacion')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>