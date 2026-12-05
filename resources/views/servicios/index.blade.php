@extends('layouts.admin')

@section('title', 'Servicios')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Servicios</h1>
        <a href="{{ route('servicios.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Nuevo servicio
        </a>
    </div>

    <form method="GET" action="{{ route('servicios.index') }}" class="card card-body mb-3">
        <div class="row g-2">
            <div class="col-12 col-md-5">
                <input type="text" name="buscar" class="form-control"
                       placeholder="Buscar por nombre" value="{{ request('buscar') }}">
            </div>
            <div class="col-6 col-md-2">
                <select name="categoria" class="form-select">
                    <option value="">Todas las categorías</option>
                    @foreach ($categorias as $categoria)
                        <option value="{{ $categoria }}" @selected(request('categoria') == $categoria)>{{ $categoria }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select name="estado" class="form-select">
                    <option value="">Todos los estados</option>
                    <option value="Activo" @selected(request('estado') == 'Activo')>Activo</option>
                    <option value="Inactivo" @selected(request('estado') == 'Inactivo')>Inactivo</option>
                </select>
            </div>
            <div class="col-12 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-dark flex-fill">Buscar</button>
                <a href="{{ route('servicios.index') }}" class="btn btn-outline-secondary flex-fill">Limpiar</a>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Precio base</th>
                        <th>Duración</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($servicios as $servicio)
                        <tr>
                            <td>{{ $servicio->nombre }}</td>
                            <td>{{ $servicio->categoria }}</td>
                            <td>{{ number_format($servicio->precio_base, 2) }}</td>
                            <td>{{ $servicio->duracion_estimada }}</td>
                            <td>
                                <span class="badge {{ $servicio->estado == 'Activo' ? 'text-bg-success' : 'text-bg-secondary' }}">
                                    {{ $servicio->estado }}
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('servicios.show', $servicio) }}" class="btn btn-sm btn-outline-info">Ver</a>
                                <a href="{{ route('servicios.edit', $servicio) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                                <button type="button" class="btn btn-sm btn-outline-danger"
                                        data-bs-toggle="modal" data-bs-target="#modalEliminar"
                                        data-action="{{ route('servicios.destroy', $servicio) }}"
                                        data-nombre="{{ $servicio->nombre }}">
                                    Eliminar
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">No se encontraron servicios.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $servicios->links('pagination::bootstrap-5') }}</div>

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