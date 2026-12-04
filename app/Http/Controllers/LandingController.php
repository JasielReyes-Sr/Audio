<?php

namespace App\Http\Controllers;

use App\Models\Paquete;
use App\Models\Servicio;

class LandingController extends Controller
{
    public function index()
    {
        $servicios = Servicio::where('estado', 'Activo')->take(6)->get();
        $paquetes = Paquete::with('servicios')->where('estado', 'Activo')->take(6)->get();

        return view('landing', compact('servicios', 'paquetes'));
    }

    public function servicios()
    {
        $servicios = Servicio::where('estado', 'Activo')->get();

        return view('landing-servicios', compact('servicios'));
    }

    public function paquetes()
    {
        $paquetes = Paquete::with('servicios')->where('estado', 'Activo')->get();

        return view('landing-paquetes', compact('paquetes'));
    }
}