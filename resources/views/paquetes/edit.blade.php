@extends('layouts.admin')

@section('title', 'Editar paquete')

@section('content')

    <h2 class="mb-3">Editar paquete</h2>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('paquetes.update', $paquete) }}">
                @csrf
                @method('PUT')

                @include('paquetes._form')

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Guardar cambios</button>
                    <a href="{{ route('paquetes.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>

@endsection
