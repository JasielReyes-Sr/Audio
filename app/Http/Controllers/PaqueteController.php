<?php

namespace App\Http\Controllers;

use App\Models\Paquete;
use Illuminate\Http\Request;

class PaqueteController extends Controller
{
    public function index(Request $request)
    {
        $query = Paquete::query();

        if ($request->filled('buscar')) {
            $query->where('nombre', 'like', '%' . $request->buscar . '%');
        }

        $paquetes = $query->orderBy('nombre')->paginate(10)->withQueryString();

        return view('paquetes.index', compact('paquetes'));
    }

    public function create()
    {
        return view('paquetes.create');
    }

    public function store(Request $request)
    {
        $datos = $request->validate($this->reglas(), $this->mensajes());

        Paquete::create($datos);

        return redirect()->route('paquetes.index')
            ->with('success', 'Paquete registrado correctamente.');
    }

    public function edit(Paquete $paquete)
    {
        return view('paquetes.edit', compact('paquete'));
    }

    public function update(Request $request, Paquete $paquete)
    {
        $datos = $request->validate($this->reglas(), $this->mensajes());

        $paquete->update($datos);

        return redirect()->route('paquetes.index')
            ->with('success', 'Paquete actualizado correctamente.');
    }

    public function destroy(Paquete $paquete)
    {
        $paquete->delete();

        return redirect()->route('paquetes.index')
            ->with('success', 'Paquete eliminado correctamente.');
    }

    private function reglas(): array
    {
        return [
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'precio' => 'required|numeric|min:0',
            'duracion' => 'required|integer|min:1',
            'estado' => 'required|in:Activo,Inactivo',
        ];
    }

    private function mensajes(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'string' => 'El campo :attribute debe ser texto.',
            'max' => 'El campo :attribute no puede tener más de :max caracteres.',
            'numeric' => 'El campo :attribute debe ser un número.',
            'integer' => 'El campo :attribute debe ser un número entero.',
            'min' => 'El valor de :attribute no es válido.',
            'in' => 'El valor de :attribute no es válido.',
        ];
    }
}
