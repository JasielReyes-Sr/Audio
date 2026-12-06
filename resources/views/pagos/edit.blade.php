@extends('layouts.admin')

@section('title', 'Editar pago')

@section('content')
    <h1 class="h3 mb-4">Editar pago</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('pagos.update', $pago) }}" method="POST">
                @csrf
                @method('PUT')
                @include('pagos._form')

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Actualizar</button>
                    <a href="{{ route('pagos.index') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection