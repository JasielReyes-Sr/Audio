<?php

namespace App\Http\Controllers;

use App\Http\Requests\PagoRequest;
use App\Models\pago;
use App\Models\proyecto;
use Illuminate\Http\Request;

class PagoController extends Controller
{
    public function index(Request $request)
    {
        $pagos = pago::with('proyecto.cliente')
            ->when($request->proyecto_id, fn ($q, $id) => $q->where('proyecto_id', $id))
            ->orderBy('fecha_pago', 'desc')
            ->paginate(10)
            ->withQueryString();

        $proyectos = proyecto::with('cliente')->orderBy('nombre_proyecto')->get();

        return view('pagos.index', compact('pagos', 'proyectos'));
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