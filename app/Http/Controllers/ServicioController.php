<?php

namespace App\Http\Controllers;

use App\Models\servicio;
use App\Http\Requests\StoreservicioRequest;
use App\Http\Requests\UpdateservicioRequest;
use Illuminate\Http\Request;


class ServicioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $servicios = Servicio::query()
            ->when($request->buscar, fn ($query, $buscar) => $query->where('nombre', 'like', "%{$buscar}%"))
            ->when($request->categoria, fn ($query, $categoria) => $query->where('categoria', $categoria))
            ->when($request->estado, fn ($query, $estado) => $query->where('estado', $estado))
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        $categorias = Servicio::select('categoria')->distinct()->orderBy('categoria')->pluck('categoria');

        return view('servicios.index', compact('servicios', 'categorias'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('servicios.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Servicio::create($this->validarServicio($request));

        return redirect()->route('servicios.index')
            ->with('success', 'Servicio registrado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(servicio $servicio)
    {
        return view('servicios.show', compact('servicio'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(servicio $servicio)
    {
        return view('servicios.edit', compact('servicio'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Servicio $servicio)
    {
        $servicio->update($this->validarServicio($request));

        return redirect()->route('servicios.index')
            ->with('success', 'Servicio actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(servicio $servicio)
    {
        $servicio->delete();

        return redirect()->route('servicios.index')
            ->with('success', 'Servicio eliminado correctamente.');
    }

    private function validarServicio(Request $request): array
    {
        return $request->validate([
            'nombre'            => 'required|string|max:255',
            'categoria'         => 'required|string|max:255',
            'descripcion'       => 'required|string',
            'precio_base'       => 'required|numeric|min:0',
            'duracion_estimada' => 'required|integer|min:1',
            'estado'            => 'required|in:Activo,Inactivo',
        ], [
            'nombre.required'            => 'El nombre es obligatorio.',
            'nombre.max'                 => 'El nombre no puede tener más de 255 caracteres.',
            'categoria.required'         => 'La categoría es obligatoria.',
            'descripcion.required'       => 'La descripción es obligatoria.',
            'precio_base.required'       => 'El precio base es obligatorio.',
            'precio_base.numeric'        => 'El precio base debe ser un número.',
            'precio_base.min'            => 'El precio base no puede ser negativo.',
            'duracion_estimada.required' => 'La duración estimada es obligatoria.',
            'duracion_estimada.integer'  => 'La duración estimada debe ser un número entero.',
            'duracion_estimada.min'      => 'La duración estimada debe ser al menos 1.',
            'estado.required'            => 'Selecciona el estado.',
            'estado.in'                  => 'El estado debe ser Activo o Inactivo.',
        ]);
    }
}
