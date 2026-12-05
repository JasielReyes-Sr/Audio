@extends('layouts.admin')

@section('title', 'Equipos')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Equipos</h2>
        <a href="{{ route('equipos.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Nuevo equipo
        </a>
    </div>

    {{-- Búsqueda por nombre y filtro por categoría --}}
    <form method="GET" action="{{ route('equipos.index') }}" class="row g-2 mb-3">
        <div class="col-12 col-md-5">
            <input type="text" name="buscar" class="form-control"
                   placeholder="Buscar por nombre"
                   value="{{ request('buscar') }}">
        </div>
        <div class="col-12 col-md-4">
            <select name="categoria" class="form-select">
                <option value="">Todas las categorías</option>
                @foreach ($categorias as $categoria)
                    <option value="{{ $categoria }}" {{ request('categoria') == $categoria ? 'selected' : '' }}>
                        {{ $categoria }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-12 col-md-3">
            <button type="submit" class="btn btn-dark">Buscar</button>
            <a href="{{ route('equipos.index') }}" class="btn btn-outline-secondary">Limpiar</a>
        </div>
    </form>

    {{-- Tabla --}}
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th class="text-center">Total</th>
                        <th class="text-center">Disponible</th>
                        <th>Precio de alquiler</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($equipos as $equipo)
                        <tr>
                            <td>{{ $equipo->nombre }}</td>
                            <td>{{ $equipo->categoria }}</td>
                            <td class="text-center">{{ $equipo->cantidad_total }}</td>
                            <td class="text-center">
                                <span class="badge {{ $equipo->cantidad_disponible > 0 ? 'bg-success' : 'bg-danger' }}">
                                    {{ $equipo->cantidad_disponible }}
                                </span>
                            </td>
                            <td>{{ number_format($equipo->precio_alquiler, 2) }}</td>
                            <td>
                                <span class="badge {{ $equipo->estado == 'Activo' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $equipo->estado }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('equipos.edit', $equipo) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">No se encontraron equipos.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Paginación --}}
    <div class="mt-3">
        {{ $equipos->links('pagination::bootstrap-5') }}
    </div>

@endsection