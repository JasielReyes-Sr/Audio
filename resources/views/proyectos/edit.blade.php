@extends('layouts.admin')

@section('title', 'Editar proyecto')

@section('content')
    <h1 class="h3 mb-3">Editar proyecto</h1>

    <form method="POST" action="{{ route('proyectos.update', $proyecto) }}" class="card card-body">
        @csrf
        @method('PUT')
        @include('proyectos._form')

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Actualizar</button>
            <a href="{{ route('proyectos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
        </div>
    </form>
@endsection