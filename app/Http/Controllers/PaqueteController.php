<?php

namespace App\Http\Controllers;

use App\Models\Paquete;
use App\Models\Servicio;
use Illuminate\Http\Request;

class PaqueteController extends Controller
{

    public function index()
    {
        $paquetes = Paquete::with('servicios')->orderBy('nombre')->paginate(10);

        return view('paquetes.index', compact('paquetes'));
    }

    public function create()
    {
        $servicios = Servicio::orderBy('nombre')->get();

        return view('paquetes.create', compact('servicios'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate($this->reglas(), $this->mensajes(), $this->atributos());

        $servicios = $datos['servicios'];
        unset($datos['servicios']);

        $paquete = Paquete::create($datos);
        $paquete->servicios()->sync($servicios);

        return redirect()->route('paquetes.index')
            ->with('success', 'Paquete registrado correctamente.');
    }

    public function edit(Paquete $paquete)
    {
        $servicios = Servicio::orderBy('nombre')->get();

        return view('paquetes.edit', compact('paquete', 'servicios'));
    }

    public function update(Request $request, Paquete $paquete)
    {
        $datos = $request->validate($this->reglas(), $this->mensajes(), $this->atributos());

        $servicios = $datos['servicios'];
        unset($datos['servicios']);

        $paquete->update($datos);
        $paquete->servicios()->sync($servicios);

        return redirect()->route('paquetes.index')
            ->with('success', 'Paquete actualizado correctamente.');
    }

    public function destroy(Paquete $paquete)
    {
        $paquete->delete();

        return redirect()->route('paquetes.index')
            ->with('success', 'Paquete eliminado correctamente.');
    }

    private function reglas()
    {
        return [
            'nombre'      => 'required|string|max:255',
            'descripcion' => 'required|string',
            'precio'      => 'required|numeric|min:0',
            'duracion'    => 'required|integer|min:1',
            'estado'      => 'required|in:Activo,Inactivo',
            'servicios'   => 'required|array',
            'servicios.*' => 'exists:servicios,id',
        ];
    }

    private function mensajes()
    {
        return [
            'required'           => 'El campo :attribute es obligatorio.',
            'string'             => 'El campo :attribute debe ser texto.',
            'max'                => 'El campo :attribute no puede tener más de :max caracteres.',
            'integer'            => 'El campo :attribute debe ser un número entero.',
            'numeric'            => 'El campo :attribute debe ser un número.',
            'min'                => 'El campo :attribute no puede ser menor a :min.',
            'in'                 => 'El valor de :attribute no es válido.',
            'exists'             => 'Uno de los servicios seleccionados no existe.',
            'servicios.required' => 'Debes seleccionar al menos un servicio.',
        ];
    }

    private function atributos()
    {
        return [
            'descripcion' => 'descripción',
            'duracion'    => 'duración',
        ];
    }
}