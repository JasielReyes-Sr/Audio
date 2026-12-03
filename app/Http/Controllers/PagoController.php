<?php

namespace App\Http\Controllers;

use App\Http\Requests\PagoRequest;
use App\Models\pago;
use App\Models\proyecto;

class PagoController extends Controller
{
    public function index()
    {
        $pagos = pago::with('proyecto.cliente')
            ->orderBy('fecha_pago', 'desc')
            ->paginate(10);

        return view('pagos.index', compact('pagos'));
    }

    public function create()
    {
        $proyectos = proyecto::with('cliente')->get();

        return view('pagos.create', compact('proyectos'));
    }

    public function store(PagoRequest $request)
    {
        pago::create($request->validated());

        return redirect()->route('pagos.index')->with('success', 'Pago registrado correctamente.');
    }

    public function edit(pago $pago)
    {
        $proyectos = proyecto::with('cliente')->get();

        return view('pagos.edit', compact('pago', 'proyectos'));
    }

    public function update(PagoRequest $request, pago $pago)
    {
        $pago->update($request->validated());

        return redirect()->route('pagos.index')->with('success', 'Pago actualizado correctamente.');
    }

    public function destroy(pago $pago)
    {
        $pago->delete();

        return redirect()->route('pagos.index')->with('success', 'Pago eliminado correctamente.');
    }
}
