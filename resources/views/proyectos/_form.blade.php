@php $p = $proyecto ?? null; @endphp

<div class="row g-3">
    <div class="col-12 col-md-6">
        <label class="form-label">Nombre del proyecto</label>
        <input type="text" name="nombre_proyecto" class="form-control @error('nombre_proyecto') is-invalid @enderror"
               value="{{ old('nombre_proyecto', $p->nombre_proyecto ?? '') }}">
        @error('nombre_proyecto') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12 col-md-3">
        <label class="form-label">Tipo de proyecto</label>
        <input type="text" name="tipo_proyecto" class="form-control @error('tipo_proyecto') is-invalid @enderror"
               value="{{ old('tipo_proyecto', $p->tipo_proyecto ?? '') }}">
        @error('tipo_proyecto') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12 col-md-3">
        <label class="form-label">Estado</label>
        <select name="estado" class="form-select @error('estado') is-invalid @enderror">
            @foreach ($estados as $estado)
                <option value="{{ $estado }}" @selected(old('estado', $p->estado ?? 'Pendiente') == $estado)>{{ $estado }}</option>
            @endforeach
        </select>
        @error('estado') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12 col-md-6">
        <label class="form-label">Cliente</label>
        <select name="cliente_id" class="form-select @error('cliente_id') is-invalid @enderror">
            <option value="">Selecciona un cliente</option>
            @foreach ($clientes as $cliente)
                <option value="{{ $cliente->id }}" @selected(old('cliente_id', $p->cliente_id ?? '') == $cliente->id)>{{ $cliente->nombre }}</option>
            @endforeach
        </select>
        @error('cliente_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12 col-md-6">
        <label class="form-label">Paquete (opcional)</label>
        <select name="paquete_id" class="form-select @error('paquete_id') is-invalid @enderror">
            <option value="">Sin paquete</option>
            @foreach ($paquetes as $paquete)
                <option value="{{ $paquete->id }}" @selected(old('paquete_id', $p->paquete_id ?? '') == $paquete->id)>{{ $paquete->nombre }}</option>
            @endforeach
        </select>
        @error('paquete_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12 col-md-4">
        <label class="form-label">Fecha de inicio</label>
        <input type="date" name="fecha_inicio" class="form-control @error('fecha_inicio') is-invalid @enderror"
               value="{{ old('fecha_inicio', $p?->fecha_inicio?->format('Y-m-d')) }}">
        @error('fecha_inicio') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12 col-md-4">
        <label class="form-label">Fecha de entrega</label>
        <input type="date" name="fecha_entrega" class="form-control @error('fecha_entrega') is-invalid @enderror"
               value="{{ old('fecha_entrega', $p?->fecha_entrega?->format('Y-m-d')) }}">
        @error('fecha_entrega') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12 col-md-4">
        <label class="form-label">Presupuesto total</label>
        <input type="number" step="0.01" min="0" name="presupuesto_total"
               class="form-control @error('presupuesto_total') is-invalid @enderror"
               value="{{ old('presupuesto_total', $p->presupuesto_total ?? '') }}">
        @error('presupuesto_total') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label class="form-label">Lugar de producción</label>
        <input type="text" name="lugar_produccion" class="form-control @error('lugar_produccion') is-invalid @enderror"
               value="{{ old('lugar_produccion', $p->lugar_produccion ?? '') }}">
        @error('lugar_produccion') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label class="form-label">Descripción</label>
        <textarea name="descripcion" rows="3" class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion', $p->descripcion ?? '') }}</textarea>
        @error('descripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label class="form-label">Servicios contratados</label>
        <div class="form-text mb-2">Si eliges un paquete, sus servicios se agregan automáticamente sin duplicarse.</div>
        @php
            $seleccionados = old('servicios', $p ? $p->servicios->pluck('id')->all() : []);
        @endphp
        <div class="row">
            @foreach ($servicios as $servicio)
                <div class="col-12 col-md-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="servicios[]" value="{{ $servicio->id }}"
                               id="serv{{ $servicio->id }}" @checked(in_array($servicio->id, $seleccionados))>
                        <label class="form-check-label" for="serv{{ $servicio->id }}">{{ $servicio->nombre }}</label>
                    </div>
                </div>
            @endforeach
        </div>
        @error('servicios') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>
</div>