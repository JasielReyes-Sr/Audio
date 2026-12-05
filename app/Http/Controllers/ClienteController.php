<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreclienteRequest;
use App\Http\Requests\UpdateclienteRequest;
use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index(Request $request)
    {
        $query = Cliente::query();

        if ($request->filled('buscar')) {
            $buscar = $request->buscar;
            $query->where(function ($q) use ($buscar) {
                $q->where('nombre', 'like', "%$buscar%")
                  ->orWhere('identidad', 'like', "%$buscar%")
                  ->orWhere('nombre_empresa', 'like', "%$buscar%");
            });
        }

        if ($request->filled('tipo_cliente')) {
            $query->where('tipo_cliente', $request->tipo_cliente);
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        $clientes = $query->orderBy('nombre')->paginate(10)->withQueryString();

        return view('clientes.index', compact('clientes'));
    }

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

    public function show(Cliente $cliente)
    {
        $cliente->loadCount('proyectos');

        return view('clientes.show', compact('cliente'));
    }

    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', compact('cliente'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateclienteRequest $request, Cliente $cliente)
    {
        $cliente->update($this->validarCliente($request));

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente actualizado correctamente.');
    }

    public function destroy(Cliente $cliente)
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
        ], [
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
