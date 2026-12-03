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
}