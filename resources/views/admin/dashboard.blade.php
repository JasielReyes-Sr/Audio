@extends('layouts.admin')

@section('title', 'Dashboard')

@push('styles')
<style>
    .tabla-dash { font-size: .85rem; }
    .tabla-dash th, .tabla-dash td { padding: .3rem .6rem; }
    .fila-extra { display: none; }
    .abierta .fila-extra { display: table-row; }
</style>
@endpush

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
                    <div class="card-body d-flex align-items-center py-2">
                        <div class="rounded-3 text-bg-{{ $color }} p-2 me-3 fs-5">
                            <i class="bi {{ $icono }}"></i>
                        </div>
                        <div>
                            <div class="text-muted small">{{ $titulo }}</div>
                            <div class="fs-5 fw-semibold">{{ $valor }}</div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-3 mt-1">
        <div class="col-12 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-header fw-semibold small py-2">Proyectos por mes</div>
                <div class="card-body"><canvas id="graficoProyectosMes" height="200"></canvas></div>
            </div>
        </div>
        <div class="col-12 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-header fw-semibold small py-2">Ingresos por mes</div>
                <div class="card-body"><canvas id="graficoIngresosMes" height="200"></canvas></div>
            </div>
        </div>
        <div class="col-12 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-header fw-semibold small py-2">Proyectos por estado</div>
                <div class="card-body"><canvas id="graficoEstados" height="200"></canvas></div>
            </div>
        </div>
    </div>

    <div class="row g-3 mt-1">

        <div class="col-12 col-lg-6 col-xl-4">
            <div class="card shadow-sm h-100 bloque-tabla">
                <div class="card-header fw-semibold small py-2">Proyectos registrados por mes</div>
                <table class="table table-sm tabla-dash mb-0">
                    <thead><tr><th>Mes</th><th class="text-end">Proyectos</th></tr></thead>
                    <tbody>
                        @forelse ($proyectosPorMes as $fila)
                            <tr class="{{ $loop->iteration > 5 ? 'fila-extra' : '' }}">
                                <td>{{ $fila->mes }}</td><td class="text-end">{{ $fila->total }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="text-center text-muted">Sin datos</td></tr>
                        @endforelse
                    </tbody>
                </table>
                @if ($proyectosPorMes->count() > 5)
                    <button type="button" class="btn btn-link btn-sm btn-ver-mas">Ver más</button>
                @endif
            </div>
        </div>

        <div class="col-12 col-lg-6 col-xl-4">
            <div class="card shadow-sm h-100 bloque-tabla">
                <div class="card-header fw-semibold small py-2">Ingresos por mes</div>
                <table class="table table-sm tabla-dash mb-0">
                    <thead><tr><th>Mes</th><th class="text-end">Ingresos</th></tr></thead>
                    <tbody>
                        @forelse ($ingresosPorMes as $fila)
                            <tr class="{{ $loop->iteration > 5 ? 'fila-extra' : '' }}">
                                <td>{{ $fila->mes }}</td><td class="text-end">{{ number_format($fila->total, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="text-center text-muted">Sin datos</td></tr>
                        @endforelse
                    </tbody>
                </table>
                @if ($ingresosPorMes->count() > 5)
                    <button type="button" class="btn btn-link btn-sm btn-ver-mas">Ver más</button>
                @endif
            </div>
        </div>

        <div class="col-12 col-lg-6 col-xl-4">
            <div class="card shadow-sm h-100 bloque-tabla">
                <div class="card-header fw-semibold small py-2">Proyectos por estado</div>
                <table class="table table-sm tabla-dash mb-0">
                    <thead><tr><th>Estado</th><th class="text-end">Proyectos</th></tr></thead>
                    <tbody>
                        @forelse ($proyectosPorEstado as $fila)
                            <tr class="{{ $loop->iteration > 5 ? 'fila-extra' : '' }}">
                                <td>{{ $fila->estado }}</td><td class="text-end">{{ $fila->total }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="text-center text-muted">Sin datos</td></tr>
                        @endforelse
                    </tbody>
                </table>
                @if ($proyectosPorEstado->count() > 5)
                    <button type="button" class="btn btn-link btn-sm btn-ver-mas">Ver más</button>
                @endif
            </div>
        </div>

        <div class="col-12 col-lg-6 col-xl-4">
            <div class="card shadow-sm h-100 bloque-tabla">
                <div class="card-header fw-semibold small py-2">Top clientes con más proyectos</div>
                <table class="table table-sm tabla-dash mb-0">
                    <thead><tr><th>Cliente</th><th class="text-end">Proyectos</th></tr></thead>
                    <tbody>
                        @forelse ($topClientes as $cliente)
                            <tr class="{{ $loop->iteration > 5 ? 'fila-extra' : '' }}">
                                <td>{{ $cliente->nombre }}</td><td class="text-end">{{ $cliente->proyectos_count }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="text-center text-muted">Sin datos</td></tr>
                        @endforelse
                    </tbody>
                </table>
                @if ($topClientes->count() > 5)
                    <button type="button" class="btn btn-link btn-sm btn-ver-mas">Ver más</button>
                @endif
            </div>
        </div>

        <div class="col-12 col-lg-6 col-xl-4">
            <div class="card shadow-sm h-100 bloque-tabla">
                <div class="card-header fw-semibold small py-2">Últimos proyectos</div>
                <table class="table table-sm tabla-dash mb-0">
                    <thead><tr><th>Proyecto</th><th>Cliente</th><th>Estado</th></tr></thead>
                    <tbody>
                        @forelse ($ultimosProyectos as $proyecto)
                            <tr class="{{ $loop->iteration > 5 ? 'fila-extra' : '' }}">
                                <td>{{ $proyecto->nombre_proyecto }}</td>
                                <td>{{ $proyecto->cliente->nombre ?? '-' }}</td>
                                <td>{{ $proyecto->estado }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted">Sin datos</td></tr>
                        @endforelse
                    </tbody>
                </table>
                @if ($ultimosProyectos->count() > 5)
                    <button type="button" class="btn btn-link btn-sm btn-ver-mas">Ver más</button>
                @endif
            </div>
        </div>

        <div class="col-12 col-lg-6 col-xl-4">
            <div class="card shadow-sm h-100 bloque-tabla">
                <div class="card-header fw-semibold small py-2">Servicios más contratados</div>
                <table class="table table-sm tabla-dash mb-0">
                    <thead><tr><th>Servicio</th><th class="text-end">Veces</th></tr></thead>
                    <tbody>
                        @forelse ($serviciosMasContratados as $servicio)
                            <tr class="{{ $loop->iteration > 5 ? 'fila-extra' : '' }}">
                                <td>{{ $servicio->nombre }}</td><td class="text-end">{{ $servicio->proyectos_count }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="text-center text-muted">Sin datos</td></tr>
                        @endforelse
                    </tbody>
                </table>
                @if ($serviciosMasContratados->count() > 5)
                    <button type="button" class="btn btn-link btn-sm btn-ver-mas">Ver más</button>
                @endif
            </div>
        </div>

    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    document.querySelectorAll('.btn-ver-mas').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const bloque = btn.closest('.bloque-tabla');
            bloque.classList.toggle('abierta');
            btn.textContent = bloque.classList.contains('abierta') ? 'Ver menos' : 'Ver más';
        });
    });

    new Chart(document.getElementById('graficoProyectosMes'), {
        type: 'bar',
        data: {
            labels: @json($proyectosPorMes->pluck('mes')),
            datasets: [{ label: 'Proyectos', data: @json($proyectosPorMes->pluck('total')), backgroundColor: '#0d6efd' }]
        },
        options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
    });

    new Chart(document.getElementById('graficoIngresosMes'), {
        type: 'line',
        data: {
            labels: @json($ingresosPorMes->pluck('mes')),
            datasets: [{ label: 'Ingresos', data: @json($ingresosPorMes->pluck('total')), borderColor: '#198754', tension: 0.3 }]
        },
        options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
    });

    new Chart(document.getElementById('graficoEstados'), {
        type: 'doughnut',
        data: {
            labels: @json($proyectosPorEstado->pluck('estado')),
            datasets: [{ data: @json($proyectosPorEstado->pluck('total')),
                backgroundColor: ['#ffc107', '#0dcaf0', '#6f42c1', '#198754', '#dc3545'] }]
        }
    });
</script>
@endpush