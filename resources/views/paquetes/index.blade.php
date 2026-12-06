@extends('layouts.admin')

@section('title', 'Paquetes')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Paquetes</h2>
        <a href="{{ route('paquetes.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Nuevo paquete
        </a>
    </div>

    <form method="GET" action="{{ route('paquetes.index') }}" class="row g-2 mb-3">
        <div class="col-12 col-md-9">
            <input type="text" name="buscar" class="form-control"
                   placeholder="Buscar por nombre"
                   value="{{ request('buscar') }}">
        </div>
        <div class="col-12 col-md-3">
            <button type="submit" class="btn btn-dark">Buscar</button>
            <a href="{{ route('paquetes.index') }}" class="btn btn-outline-secondary">Limpiar</a>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Precio</th>
                        <th>Duración</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($paquetes as $paquete)
                        <tr>
                            <td>{{ $paquete->nombre }}</td>
                            <td>{{ $paquete->descripcion }}</td>
                            <td>{{ number_format($paquete->precio, 2) }}</td>
                            <td>{{ $paquete->duracion }} h</td>
                            <td>
                                <span class="badge {{ $paquete->estado == 'Activo' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $paquete->estado }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('paquetes.edit', $paquete) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger"
                                        data-bs-toggle="modal" data-bs-target="#modalEliminar"
                                        data-nombre="{{ $paquete->nombre }}"
                                        data-action="{{ route('paquetes.destroy', $paquete) }}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">No se encontraron paquetes.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $paquetes->links('pagination::bootstrap-5') }}
    </div>

    <div class="modal fade" id="modalEliminar" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Eliminar paquete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    ¿Seguro que quieres eliminar el paquete <strong id="nombrePaquete"></strong>?
                    Esta acción no se puede deshacer.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <form method="POST" id="formEliminar">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Eliminar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    document.getElementById('modalEliminar').addEventListener('show.bs.modal', function (event) {
        var boton = event.relatedTarget;
        document.getElementById('nombrePaquete').textContent = boton.getAttribute('data-nombre');
        document.getElementById('formEliminar').setAttribute('action', boton.getAttribute('data-action'));
    });
</script>
@endpush
