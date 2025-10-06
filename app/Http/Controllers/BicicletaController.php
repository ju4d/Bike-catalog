<?php

namespace App\Http\Controllers;

use App\Models\Bicicleta;
use Illuminate\Http\Request;

class BicicletaController extends Controller
{
    public function index(Request $request)
    {
        $query = Bicicleta::query();

        // Búsqueda por texto
        if ($request->filled('buscar')) {
            $buscar = $request->buscar;
            $query->where(function($q) use ($buscar) {
                $q->where('nombre', 'like', "%{$buscar}%")
                  ->orWhere('marca', 'like', "%{$buscar}%")
                  ->orWhere('descripcion', 'like', "%{$buscar}%");
            });
        }

        // Filtro por tipo
        if ($request->filled('tipo')) {
            $query->where('tipo', $request->tipo);
        }

        // Filtro por marca
        if ($request->filled('marca')) {
            $query->where('marca', $request->marca);
        }

        // Filtro por rango de precio
        if ($request->filled('precio_min')) {
            $query->where('precio', '>=', $request->precio_min);
        }

        if ($request->filled('precio_max')) {
            $query->where('precio', '<=', $request->precio_max);
        }

        // Filtro por disponibilidad
        if ($request->filled('disponible')) {
            $query->where('disponible', $request->disponible === 'si');
        }

        $bicicletas = $query->orderBy('created_at', 'desc')->paginate(6);

        // Obtener valores únicos para los filtros
        $tipos = Bicicleta::distinct()->pluck('tipo');
        $marcas = Bicicleta::distinct()->pluck('marca');

        return view('bicicletas.index', compact('bicicletas', 'tipos', 'marcas'));
    }

    public function show($id)
    {
        $bicicleta = Bicicleta::findOrFail($id);
        return view('bicicletas.show', compact('bicicleta'));
    }
}
