<?php

namespace App\Http\Controllers;

use App\Models\Paquete;
use App\Models\Servicio;

class LandingController extends Controller
{
    public function index()
    {
        $servicios = Servicio::where('estado', 'Activo')->get();
        $paquetes = Paquete::with('servicios')->where('estado', 'Activo')->get();

        return view('landing', compact('servicios', 'paquetes'));
    }
}