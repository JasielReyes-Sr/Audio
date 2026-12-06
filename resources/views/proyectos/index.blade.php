@extends('layouts.admin')

@section('title', 'Proyectos')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Proyectos</h1>
        <a href="{{ route('proyectos.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Nuevo proyecto
        </a>
    </div>

    <form method="GET" action="{{ route('proyectos.index') }}" class="card card-body mb-3">
        <div class="row g-2">
            <div class="col-12 col-md-4">
                <label class="form-label small mb-1">Cliente</label>
                <input type="text" name="cliente" class="form-control" placeholder="Buscar por cliente" value="{{ request('cliente') }}">
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small mb-1">Estado</label>
                <select name="estado" class="form-select">
                    <option value="">Todos</option>
                    @foreach ($estados as $estado)
                        <option value="{{ $estado }}" @selected(request('estado') == $estado)>{{ $estado }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label small mb-1">Inicio desde</label>
                <input type="date" name="inicio_desde" class="form-control" value="{{ request('inicio_desde') }}">
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label small mb-1">Inicio hasta</label>
                <input type="date" name="inicio_hasta" class="form-control" value="{{ request('inicio_hasta') }}">
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label small mb-1">Entrega (día exacto)</label>
                <input type="date" name="entrega_dia" class="form-control" value="{{ request('entrega_dia') }}">
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label small mb-1">Ordenar por</label>
                <select name="orden" class="form-select">
                    <option value="entrega" @selected(request('orden') == 'entrega')>Fecha de entrega</option>
                    <option value="presupuesto" @selected(request('orden') == 'presupuesto')>Presupuesto</option>
                </select>
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label small mb-1 d-block">Varios estados</label>
                @foreach ($estados as $estado)
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="estados[]" value="{{ $estado }}"
                               id="est{{ $loop->index }}" @checked(in_array($estado, (array) request('estados', [])))>
                        <label class="form-check-label small" for="est{{ $loop->index }}">{{ $estado }}</label>
                    </div>
                @endforeach
            </div>
            <div class="col-12 col-md-3 d-flex align-items-end">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="activos" value="1" id="activos" @checked(request('activos'))>
                    <label class="form-check-label" for="activos">Excluir cancelados y entregados</label>
                </div>
            </div>
            <div class="col-12 col-md-3 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-dark flex-fill">Filtrar</button>
                <a href="{{ route('proyectos.index') }}" class="btn btn-outline-secondary flex-fill">Limpiar</a>
            </div>
        </div>
    </form>

    @php
        $colores = [
            'Pendiente' => 'warning',
            'En producción' => 'info',
            'En revisión' => 'primary',
            'Entregado' => 'success',
            'Cancelado' => 'danger',
        ];
    @endphp

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Proyecto</th>
                        <th>Cliente</th>
                        <th>Paquete</th>
                        <th>Inicio</th>
                        <th>Entrega</th>
                        <th>Presupuesto</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($proyectos as $proyecto)
                        <tr>
                            <td>{{ $proyecto->nombre_proyecto }}</td>
                            <td>{{ $proyecto->cliente->nombre ?? '-' }}</td>
                            <td>{{ $proyecto->paquete->nombre ?? '-' }}</td>
                            <td>{{ $proyecto->fecha_inicio?->format('d/m/Y') }}</td>
                            <td>{{ $proyecto->fecha_entrega?->format('d/m/Y') }}</td>
                            <td>{{ number_format($proyecto->presupuesto_total, 2) }}</td>
                            <td>
                                <form method="POST" action="{{ route('proyectos.estado', $proyecto) }}">
                                    @csrf
                                    @method('PATCH')
                                    <select name="estado" onchange="this.form.submit()"
                                            class="form-select form-select-sm text-bg-{{ $colores[$proyecto->estado] ?? 'secondary' }}">
                                        @foreach ($estados as $estado)
                                            <option value="{{ $estado }}" @selected($proyecto->estado == $estado)>{{ $estado }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('proyectos.show', $proyecto) }}" class="btn btn-sm btn-outline-info">Ver</a>
                                <a href="{{ route('proyectos.edit', $proyecto) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                                <button type="button" class="btn btn-sm btn-outline-danger"
                                        data-bs-toggle="modal" data-bs-target="#modalEliminar"
                                        data-action="{{ route('proyectos.destroy', $proyecto) }}"
                                        data-nombre="{{ $proyecto->nombre_proyecto }}">Eliminar</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">No se encontraron proyectos.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $proyectos->links('pagination::bootstrap-5') }}</div>

    <div class="modal fade" id="modalEliminar" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" id="formEliminar">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <h5 class="modal-title">Confirmar eliminación</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        ¿Seguro que deseas eliminar <strong id="nombreEliminar"></strong>?
                        Esta acción no se puede deshacer.
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-danger">Eliminar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.getElementById('modalEliminar').addEventListener('show.bs.modal', function (event) {
        const boton = event.relatedTarget;
        document.getElementById('formEliminar').action = boton.dataset.action;
        document.getElementById('nombreEliminar').textContent = boton.dataset.nombre;
    });
</script>
@endpush