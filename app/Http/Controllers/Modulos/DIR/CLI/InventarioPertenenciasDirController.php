<?php

namespace App\Http\Controllers\Modulos\DIR\CLI;

use App\Http\Controllers\Controller;
use App\Models\InventarioPertenencia;
use Illuminate\Http\Request;

class InventarioPertenenciasDirController extends Controller
{
    public function index(Request $request)
    {
        $query = InventarioPertenencia::with('patient');

        if ($buscar = $request->input('buscar')) {
            $query->whereHas('patient', function ($q) use ($buscar) {
                $q->where('first_name', 'like', "%{$buscar}%")
                  ->orWhere('last_name', 'like', "%{$buscar}%");
            });
        }

        $inventarios = $query->orderByDesc('fecha_ingreso')->paginate(20);
        return view('modulos.dir.cli.inventario-pertenencias.index', compact('inventarios'));
    }

    public function show(InventarioPertenencia $inventarioPertenencia)
    {
        $inventarioPertenencia->load('patient');
        return view('modulos.dir.cli.inventario-pertenencias.show', compact('inventarioPertenencia'));
    }
}
