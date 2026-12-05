@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <h1 class="h3 mb-1">Dashboard</h1>
    <p class="text-muted mb-4">Bienvenido, {{ auth()->user()->name }}.</p>

    <div class="row g-3">
        @php
            $tarjetas = [
                ['Total de clientes',       $totalClientes,                    'bi-people',          'primary'],
                ['Total de proyectos',      $totalProyectos,                   'bi-film',            'dark'],
                ['Proyectos pendientes',    $proyectosPendientes,              'bi-hourglass-split', 'warning'],
                ['Proyectos en producción', $proyectosEnProduccion,            'bi-camera-reels',    'info'],
                ['Ingresos registrados',    number_format($ingresos, 2),       'bi-cash-coin',       'success'],
                ['Saldo pendiente',         number_format($saldoPendiente, 2), 'bi-wallet2',         'danger'],
                ['Servicios activos',       $serviciosActivos,                 'bi-check2-circle',   'secondary'],
                ['Equipos disponibles',     $equiposDisponibles,               'bi-camera',          'primary'],
            ];
        @endphp

        @foreach ($tarjetas as [$titulo, $valor, $icono, $color])
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="rounded-3 text-bg-{{ $color }} p-3 me-3 fs-4">
                            <i class="bi {{ $icono }}"></i>
                        </div>
                        <div>
                            <div class="text-muted small">{{ $titulo }}</div>
                            <div class="fs-4 fw-semibold">{{ $valor }}</div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection