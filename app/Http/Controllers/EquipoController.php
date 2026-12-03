<?php

namespace App\Http\Controllers;

use App\Http\Controllers\EquipoController;
use App\Models\Equipo;
use Illuminate\Http\Request;

class EquipoController extends Controller
{
    public function index(Request $request)
    {
        $query = Equipo::query();

        if ($request->filled('buscar')) {
            $query->where('nombre', 'like', '%' . $request->buscar . '%');
        }

        if ($request->filled('categoria')) {
            $query->where('categoria', $request->categoria);
        }

        $equipos = $query->orderBy('nombre')->paginate(10)->withQueryString();

        $categorias = Equipo::select('categoria')->distinct()->orderBy('categoria')->pluck('categoria');

        return view('equipos.index', compact('equipos', 'categorias'));
    }

        public function create()
    {
        return view('equipos.create');
    }

    public function store(Request $request)
    {
        $datos = $request->validate($this->reglas(), $this->mensajes());

        Equipo::create($datos);

        return redirect()->route('equipos.index')
            ->with('success', 'Equipo registrado correctamente.');
    }


    private function reglas()
    {
        return [
            'nombre'              => 'required|string|max:255',
            'categoria'           => 'required|string|max:255',
            'descripcion'         => 'nullable|string',
            'cantidad_total'      => 'required|integer|min:0',
            'cantidad_disponible' => 'required|integer|min:0|lte:cantidad_total',
            'precio_alquiler'     => 'required|numeric|min:0',
            'estado'              => 'required|in:Activo,Inactivo',
        ];
    }

    private function mensajes()
    {
        return [
            'required'                => 'El campo :attribute es obligatorio.',
            'string'                  => 'El campo :attribute debe ser texto.',
            'max'                     => 'El campo :attribute no puede tener más de :max caracteres.',
            'integer'                 => 'El campo :attribute debe ser un número entero.',
            'numeric'                 => 'El campo :attribute debe ser un número.',
            'min'                     => 'El campo :attribute no puede ser menor a :min.',
            'in'                      => 'El valor de :attribute no es válido.',
            'cantidad_disponible.lte' => 'La cantidad disponible no puede ser mayor a la cantidad total.',
        ];
    }

        public function edit(Equipo $equipo)
    {
        return view('equipos.edit', compact('equipo'));
    }

    public function update(Request $request, Equipo $equipo)
    {
        $datos = $request->validate($this->reglas(), $this->mensajes());

        $equipo->update($datos);

        return redirect()->route('equipos.index')
            ->with('success', 'Equipo actualizado correctamente.');
    }

        public function destroy(Equipo $equipo)
    {
        $equipo->delete();

        return redirect()->route('equipos.index')
            ->with('success', 'Equipo eliminado correctamente.');
    }
}