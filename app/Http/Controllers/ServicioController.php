<?php

namespace App\Http\Controllers;

use App\Models\Servicio;
use Illuminate\Http\Request;

class ServicioController extends Controller
{
    public const CATEGORIAS = [
        'Video',
        'Fotografía',
        'Edición',
        'Diseño gráfico',
        'Redes sociales',
        'Marketing digital',
        'Cobertura de eventos',
    ];

    public function index(Request $request)
    {
        $servicios = Servicio::query()
            ->when($request->buscar, fn ($query, $buscar) => $query->where('nombre', 'like', "%{$buscar}%"))
            ->when($request->categoria, fn ($query, $categoria) => $query->where('categoria', $categoria))
            ->when($request->estado, fn ($query, $estado) => $query->where('estado', $estado))
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        return view('servicios.index', [
            'servicios'  => $servicios,
            'categorias' => self::CATEGORIAS,
        ]);
    }

    public function create()
    {
        return view('servicios.create', ['categorias' => self::CATEGORIAS]);
    }

    public function store(Request $request)
    {
        Servicio::create($this->validarServicio($request));

        return redirect()->route('servicios.index')
            ->with('success', 'Servicio registrado correctamente.');
    }

    public function show(Servicio $servicio)
    {
        return view('servicios.show', compact('servicio'));
    }

    public function edit(Servicio $servicio)
    {
        return view('servicios.edit', [
            'servicio'   => $servicio,
            'categorias' => self::CATEGORIAS,
        ]);
    }

    public function update(Request $request, Servicio $servicio)
    {
        $servicio->update($this->validarServicio($request));

        return redirect()->route('servicios.index')
            ->with('success', 'Servicio actualizado correctamente.');
    }

    public function destroy(Servicio $servicio)
    {
        $servicio->delete();

        return redirect()->route('servicios.index')
            ->with('success', 'Servicio eliminado correctamente.');
    }

    private function validarServicio(Request $request): array
    {
        return $request->validate([
            'nombre'            => 'required|string|max:255',
            'categoria'         => 'required|in:' . implode(',', self::CATEGORIAS),
            'descripcion'       => 'required|string',
            'precio_base'       => 'required|numeric|min:0',
            'duracion_estimada' => 'required|integer|min:1',
            'estado'            => 'required|in:Activo,Inactivo',
        ], [
            'nombre.required'            => 'El nombre es obligatorio.',
            'nombre.max'                 => 'El nombre no puede tener más de 255 caracteres.',
            'categoria.required'         => 'La categoría es obligatoria.',
            'categoria.in'               => 'Selecciona una categoría válida.',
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