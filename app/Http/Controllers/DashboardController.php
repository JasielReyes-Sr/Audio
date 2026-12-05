<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Equipo;
use App\Models\Pago;
use App\Models\Proyecto;
use App\Models\Servicio;

class DashboardController extends Controller
{
    public function index()
    {
        $totalClientes     = Cliente::count();
        $totalProyectos    = Proyecto::count();
        $proyectosPendientes = Proyecto::where('estado', 'Pendiente')->count();
        $proyectosEnProduccion = Proyecto::where('estado', 'En producción')->count();

        $ingresos = Pago::sum('monto');
        $saldoPendiente = Proyecto::sum('presupuesto_total') - $ingresos;

        $serviciosActivos  = Servicio::where('estado', 'Activo')->count();
        $equiposDisponibles = Equipo::sum('cantidad_disponible');

        return view('admin.dashboard', compact(
            'totalClientes',
            'totalProyectos',
            'proyectosPendientes',
            'proyectosEnProduccion',
            'ingresos',
            'saldoPendiente',
            'serviciosActivos',
            'equiposDisponibles'
        ));
    }
}