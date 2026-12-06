@extends('layouts.admin')

@section('title', 'Registrar pago')

@section('content')
    <h1 class="h3 mb-4">Registrar pago</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('pagos.store') }}" method="POST">
                @csrf
                @include('pagos._form')

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Guardar</button>
                    <a href="{{ route('pagos.index') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection