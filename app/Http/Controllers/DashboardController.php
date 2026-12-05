<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Equipo;
use App\Models\Pago;
use App\Models\Proyecto;
use App\Models\Servicio;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalClientes = Cliente::count();
        $totalProyectos = Proyecto::count();
        $proyectosPendientes = Proyecto::where('estado', 'Pendiente')->count();
        $proyectosEnProduccion = Proyecto::where('estado', 'En producción')->count();

        $ingresos = Pago::sum('monto');
        $saldoPendiente = Proyecto::sum('presupuesto_total') - $ingresos;

        $serviciosActivos = Servicio::where('estado', 'Activo')->count();
        $equiposDisponibles = Equipo::sum('cantidad_disponible');

        $proyectosPorMes = Proyecto::select(
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as mes"),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('mes')
            ->orderBy('mes')
            ->get();

        $ingresosPorMes = Pago::select(
                DB::raw("DATE_FORMAT(fecha_pago, '%Y-%m') as mes"),
                DB::raw('SUM(monto) as total')
            )
            ->groupBy('mes')
            ->orderBy('mes')
            ->get();

        $proyectosPorEstado = Proyecto::select('estado', DB::raw('COUNT(*) as total'))
            ->groupBy('estado')
            ->get();

        $topClientes = Cliente::withCount('proyectos')
            ->orderByDesc('proyectos_count')
            ->take(10)
            ->get();

        $ultimosProyectos = Proyecto::with('cliente')
            ->orderByDesc('created_at')
            ->take(10)
            ->get();

        $serviciosMasContratados = Servicio::withCount('proyectos')
            ->orderByDesc('proyectos_count')
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalClientes', 'totalProyectos', 'proyectosPendientes', 'proyectosEnProduccion',
            'ingresos', 'saldoPendiente', 'serviciosActivos', 'equiposDisponibles',
            'proyectosPorMes', 'ingresosPorMes', 'proyectosPorEstado',
            'topClientes', 'ultimosProyectos', 'serviciosMasContratados'
        ));
    }
}