@extends('layouts.admin')

@section('title', 'Nuevo proyecto')

@section('content')
    <h1 class="h3 mb-3">Nuevo proyecto</h1>

    <form method="POST" action="{{ route('proyectos.store') }}" class="card card-body">
        @csrf
        @include('proyectos._form')

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Guardar</button>
            <a href="{{ route('proyectos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
        </div>
    </form>
@endsection