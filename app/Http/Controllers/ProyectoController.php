<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Paquete;
use App\Models\Proyecto;
use App\Models\Servicio;
use Illuminate\Http\Request;

class ProyectoController extends Controller
{
    public const ESTADOS = ['Pendiente', 'En producción', 'En revisión', 'Entregado', 'Cancelado'];

    public function index(Request $request)
    {
        $proyectos = Proyecto::with(['cliente', 'paquete'])
            ->when($request->cliente, function ($query, $cliente) {
                $query->whereHas('cliente', fn ($q) => $q->where('nombre', 'like', "%{$cliente}%"));
            })
            ->when($request->estado, fn ($query, $estado) => $query->where('estado', $estado))
            ->when($request->estados, fn ($query, $estados) => $query->whereIn('estado', $estados))
            ->when($request->activos, fn ($query) => $query->whereNotIn('estado', ['Cancelado', 'Entregado']))
            ->when($request->inicio_desde && $request->inicio_hasta, function ($query) use ($request) {
                $query->whereBetween('fecha_inicio', [$request->inicio_desde, $request->inicio_hasta]);
            })
            ->when($request->entrega_dia, fn ($query, $dia) => $query->whereDate('fecha_entrega', $dia))
            ->orderBy($request->orden === 'presupuesto' ? 'presupuesto_total' : 'fecha_entrega',
                      $request->orden === 'presupuesto' ? 'desc' : 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('proyectos.index', ['proyectos' => $proyectos, 'estados' => self::ESTADOS]);
    }

    public function create()
    {
        return view('proyectos.create', $this->datosFormulario());
    }

    public function store(Request $request)
    {
        $datos = $this->validarProyecto($request);
        $servicios = $this->serviciosFinales($request, $datos['paquete_id'] ?? null);

        $proyecto = Proyecto::create(collect($datos)->except('servicios')->all());
        $proyecto->servicios()->sync($servicios);

        return redirect()->route('proyectos.index')
            ->with('success', 'Proyecto registrado correctamente.');
    }

    public function show(Proyecto $proyecto)
    {
        $proyecto->load(['cliente', 'paquete', 'servicios', 'pagos']);

        return view('proyectos.show', compact('proyecto'));
    }

    public function edit(Proyecto $proyecto)
    {
        $proyecto->load('servicios');

        return view('proyectos.edit', array_merge($this->datosFormulario(), ['proyecto' => $proyecto]));
    } 

    public function update(Request $request, Proyecto $proyecto)
    {
        $datos = $this->validarProyecto($request);
        $servicios = $this->serviciosFinales($request, $datos['paquete_id'] ?? null);

        $proyecto->update(collect($datos)->except('servicios')->all());
        $proyecto->servicios()->sync($servicios);

        return redirect()->route('proyectos.index')
            ->with('success', 'Proyecto actualizado correctamente.');
    }

    public function cambiarEstado(Request $request, Proyecto $proyecto)
    {
        $request->validate(
            ['estado' => 'required|in:' . implode(',', self::ESTADOS)],
            ['estado.required' => 'Selecciona el estado.', 'estado.in' => 'Estado no válido.']
        );

        $proyecto->update(['estado' => $request->estado]);

        return back()->with('success', 'Estado actualizado correctamente.');
    }

    public function destroy(Proyecto $proyecto)
    {
        $proyecto->delete();

        return redirect()->route('proyectos.index')
            ->with('success', 'Proyecto eliminado correctamente.');
    }

    private function datosFormulario(): array
    {
        return [
            'clientes'  => Cliente::where('estado', 'Activo')->orderBy('nombre')->get(),
            'paquetes'  => Paquete::with('servicios')->where('estado', 'Activo')->orderBy('nombre')->get(),
            'servicios' => Servicio::where('estado', 'Activo')->orderBy('nombre')->get(),
            'estados'   => self::ESTADOS,
        ];
    }

    private function serviciosFinales(Request $request, $paqueteId): array
    {
        $ids = collect($request->servicios ?? []);

        if ($paqueteId) {
            $ids = $ids->merge(Paquete::find($paqueteId)?->servicios->pluck('id') ?? []);
        }

        return $ids->unique()->values()->all();
    }

    private function validarProyecto(Request $request): array
    {
        return $request->validate([
            'cliente_id'        => 'required|exists:clientes,id',
            'paquete_id'        => 'nullable|exists:paquetes,id',
            'nombre_proyecto'   => 'required|string|max:255',
            'tipo_proyecto'     => 'required|string|max:255',
            'fecha_inicio'      => 'required|date',
            'fecha_entrega'     => 'required|date|after_or_equal:fecha_inicio',
            'lugar_produccion'  => 'required|string|max:255',
            'descripcion'       => 'required|string',
            'presupuesto_total' => 'required|numeric|min:0',
            'estado'            => 'required|in:' . implode(',', self::ESTADOS),
            'servicios'         => 'nullable|array',
            'servicios.*'       => 'exists:servicios,id',
        ], [
            'cliente_id.required'            => 'Selecciona un cliente.',
            'cliente_id.exists'              => 'El cliente seleccionado no existe.',
            'paquete_id.exists'              => 'El paquete seleccionado no existe.',
            'nombre_proyecto.required'       => 'El nombre del proyecto es obligatorio.',
            'tipo_proyecto.required'         => 'El tipo de proyecto es obligatorio.',
            'fecha_inicio.required'          => 'La fecha de inicio es obligatoria.',
            'fecha_inicio.date'              => 'La fecha de inicio no es válida.',
            'fecha_entrega.required'         => 'La fecha de entrega es obligatoria.',
            'fecha_entrega.date'             => 'La fecha de entrega no es válida.',
            'fecha_entrega.after_or_equal'   => 'La fecha de entrega no puede ser anterior a la de inicio.',
            'lugar_produccion.required'      => 'El lugar de producción es obligatorio.',
            'descripcion.required'           => 'La descripción es obligatoria.',
            'presupuesto_total.required'     => 'El presupuesto total es obligatorio.',
            'presupuesto_total.numeric'      => 'El presupuesto debe ser un número.',
            'presupuesto_total.min'          => 'El presupuesto no puede ser negativo.',
            'estado.required'                => 'Selecciona el estado.',
            'estado.in'                      => 'El estado no es válido.',
        ]);
    }
}