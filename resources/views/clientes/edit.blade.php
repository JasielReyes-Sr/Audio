@extends('layouts.admin')

@section('title', 'Editar cliente')

@section('content')
    <h1 class="h3 mb-3">Editar cliente</h1>

    <form method="POST" action="{{ route('clientes.update', $cliente) }}" class="card card-body">
        @csrf
        @method('PUT')
        @include('clientes._form')

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Actualizar</button>
            <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary">Cancelar</a>
        </div>
    </form>
@endsection