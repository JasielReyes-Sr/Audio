<?php

namespace App\Http\Controllers;

use App\Models\cliente;
use App\Http\Requests\StoreclienteRequest;
use App\Http\Requests\UpdateclienteRequest;
use Illuminate\Http\Request;


class ClienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $clientes = Cliente::query()
            ->when($request->buscar, function ($query, $buscar) {
                $query->where(function ($q) use ($buscar) {
                    $q->where('nombre', 'like', "%{$buscar}%")
                      ->orWhere('identidad', 'like', "%{$buscar}%")
                      ->orWhere('nombre_empresa', 'like', "%{$buscar}%");
                });
            })
            ->when($request->tipo_cliente, fn ($query, $tipo) => $query->where('tipo_cliente', $tipo))
            ->when($request->estado, fn ($query, $estado) => $query->where('estado', $estado))
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        return view('clientes.index', compact('clientes'));
    
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('clientes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreclienteRequest $request)
    {
        Cliente::create($this->validarCliente($request));

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente registrado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(cliente $cliente)
    {
        $cliente->loadCount('proyectos');

        return view('clientes.show', compact('cliente'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(cliente $cliente)
    {
        return view('clientes.edit', compact('cliente'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateclienteRequest $request, cliente $cliente)
    {
        $cliente->update($this->validarCliente($request));

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(cliente $cliente)
    {
        if ($cliente->proyectos()->exists()) {
            return redirect()->route('clientes.index')
                ->with('error', 'No se puede eliminar: el cliente tiene proyectos registrados.');
        }

        $cliente->delete();

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente eliminado correctamente.');
    }

    private function validarCliente(Request $request): array
    {
        return $request->validate([
            'nombre'             => 'required|string|max:255',
            'tipo_cliente'       => 'required|in:Persona,Empresa',
            'identidad'          => 'nullable|string|max:50',
            'telefono'           => 'required|string|max:30',
            'correo_electronico' => 'required|email|max:255',
            'direccion'          => 'required|string',
            'nombre_empresa'     => 'nullable|required_if:tipo_cliente,Empresa|string|max:255',
            'estado'             => 'required|in:Activo,Inactivo',
        ], 
        [
            'nombre.required'             => 'El nombre es obligatorio.',
            'nombre.max'                  => 'El nombre no puede tener más de 255 caracteres.',
            'tipo_cliente.required'       => 'Selecciona el tipo de cliente.',
            'tipo_cliente.in'             => 'El tipo de cliente debe ser Persona o Empresa.',
            'identidad.max'               => 'La identidad no puede tener más de 50 caracteres.',
            'telefono.required'           => 'El teléfono es obligatorio.',
            'correo_electronico.required' => 'El correo electrónico es obligatorio.',
            'correo_electronico.email'    => 'Ingresa un correo electrónico válido.',
            'direccion.required'          => 'La dirección es obligatoria.',
            'nombre_empresa.required_if'  => 'El nombre de la empresa es obligatorio para clientes tipo Empresa.',
            'estado.required'             => 'Selecciona el estado.',
            'estado.in'                   => 'El estado debe ser Activo o Inactivo.',
        ]);
    }
}
