@extends('layouts.admin')

@section('title', 'Nuevo equipo')

@section('content')

    <h2 class="mb-3">Nuevo equipo</h2>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('equipos.store') }}">
                @csrf

                @include('equipos._form')

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Guardar</button>
                    <a href="{{ route('equipos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>

@endsection