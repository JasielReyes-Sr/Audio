@extends('layouts.admin')

@section('title', 'Nuevo paquete')

@section('content')

    <h2 class="mb-3">Nuevo paquete</h2>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('paquetes.store') }}">
                @csrf

                @include('paquetes._form')

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Guardar</button>
                    <a href="{{ route('paquetes.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>

@endsection
