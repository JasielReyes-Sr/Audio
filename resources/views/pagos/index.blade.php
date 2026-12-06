@extends('layouts.admin')

@section('title', 'Pagos')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Pagos</h1>
        <a href="{{ route('pagos.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Registrar pago
        </a>
    </div>

    <form method="GET" action="{{ route('pagos.index') }}" class="card card-body mb-3">
        <div class="row g-2">
            <div class="col-12 col-md-8">
                <label class="form-label small mb-1">Proyecto</label>
                <select name="proyecto_id" class="form-select">
                    <option value="">Todos los proyectos</option>
                    @foreach ($proyectos as $proyecto)
                        <option value="{{ $proyecto->id }}" @selected(request('proyecto_id') == $proyecto->id)>
                            {{ $proyecto->nombre_proyecto }} - {{ $proyecto->cliente->nombre ?? '-' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-4 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-dark flex-fill">Filtrar</button>
                <a href="{{ route('pagos.index') }}" class="btn btn-outline-secondary flex-fill">Limpiar</a>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Fecha</th>
                        <th>Cliente</th>
                        <th>Proyecto</th>
                        <th>Monto</th>
                        <th>Método</th>
                        <th>Referencia</th>
                        <th>Saldo pendiente</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pagos as $pago)
                        <tr>
                            <td>{{ \Illuminate\Support\Carbon::parse($pago->fecha_pago)->format('d/m/Y') }}</td>
                            <td>{{ $pago->proyecto->cliente->nombre ?? '-' }}</td>
                            <td>{{ $pago->proyecto->nombre_proyecto ?? '-' }}</td>
                            <td>{{ number_format($pago->monto, 2) }}</td>
                            <td>{{ $pago->metodo_pago }}</td>
                            <td>{{ $pago->referencia ?? '-' }}</td>
                            <td>{{ number_format($pago->proyecto->saldo_pendiente ?? 0, 2) }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('pagos.edit', $pago) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                                <button type="button" class="btn btn-sm btn-outline-danger"
                                        data-bs-toggle="modal" data-bs-target="#modalEliminar"
                                        data-action="{{ route('pagos.destroy', $pago) }}"
                                        data-nombre="el pago de {{ number_format($pago->monto, 2) }} del proyecto {{ $pago->proyecto->nombre_proyecto ?? '' }}">Eliminar</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">No se encontraron pagos.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $pagos->links('pagination::bootstrap-5') }}</div>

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