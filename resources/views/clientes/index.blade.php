@extends('layouts.admin')

@section('title', 'Clientes')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Clientes</h1>
        <a href="{{ route('clientes.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Nuevo cliente
        </a>
    </div>

    {{-- Buscador y filtros --}}
    <form method="GET" action="{{ route('clientes.index') }}" class="card card-body mb-3">
        <div class="row g-2">
            <div class="col-12 col-md-5">
                <input type="text" name="buscar" class="form-control"
                       placeholder="Buscar por nombre, identidad o empresa"
                       value="{{ request('buscar') }}">
            </div>
            <div class="col-6 col-md-2">
                <select name="tipo_cliente" class="form-select">
                    <option value="">Todos los tipos</option>
                    <option value="Persona" @selected(request('tipo_cliente') == 'Persona')>Persona</option>
                    <option value="Empresa" @selected(request('tipo_cliente') == 'Empresa')>Empresa</option>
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
                <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary flex-fill">Limpiar</a>
            </div>
        </div>
    </form>

    {{-- Tabla --}}
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Nombre</th>
                        <th>Tipo</th>
                        <th>Identidad</th>
                        <th>Empresa</th>
                        <th>Teléfono</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($clientes as $cliente)
                        <tr>
                            <td>{{ $cliente->nombre }}</td>
                            <td>{{ $cliente->tipo_cliente }}</td>
                            <td>{{ $cliente->identidad ?? '-' }}</td>
                            <td>{{ $cliente->nombre_empresa ?? '-' }}</td>
                            <td>{{ $cliente->telefono }}</td>
                            <td>
                                <span class="badge {{ $cliente->estado == 'Activo' ? 'text-bg-success' : 'text-bg-secondary' }}">
                                    {{ $cliente->estado }}
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('clientes.show', $cliente) }}" class="btn btn-sm btn-outline-info">Ver</a>
                                <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                                <button type="button" class="btn btn-sm btn-outline-danger"
                                        data-bs-toggle="modal" data-bs-target="#modalEliminar"
                                        data-action="{{ route('clientes.destroy', $cliente) }}"
                                        data-nombre="{{ $cliente->nombre }}">
                                    Eliminar
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">No se encontraron clientes.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $clientes->links('pagination::bootstrap-5') }}
    </div>

    {{-- Modal de confirmación para eliminar --}}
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
                        ¿Seguro que deseas eliminar a <strong id="nombreEliminar"></strong>?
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