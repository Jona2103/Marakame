<?php

namespace App\Http\Controllers\Modulos\DIR\ADM;

use App\Http\Controllers\Controller;
use App\Models\Inventario;
use Illuminate\Http\Request;

class InventarioDirController extends Controller
{
    public function index(Request $request)
    {
        $query = Inventario::query();
        if ($categoria = $request->input('categoria')) {
            $query->where('categoria', $categoria);
        }
        if ($request->boolean('bajo_stock')) {
            $query->bajoStock();
        }
        if ($buscar = $request->input('buscar')) {
            $query->where(function ($q) use ($buscar) {
                $q->where('nombre', 'like', "%{$buscar}%")
                  ->orWhere('sku', 'like', "%{$buscar}%");
            });
        }
        $items      = $query->orderBy('nombre')->paginate(20);
        $categorias = Inventario::distinct()->pluck('categoria');
        $alertas    = Inventario::bajoStock()->count();
        return view('modulos.dir.adm.inventario.index', compact('items', 'categorias', 'alertas'));
    }

    public function show(Inventario $inventario)
    {
        $movimientos = $inventario->movimientos()->with('creadoPor')
            ->orderByDesc('created_at')->paginate(20);
        return view('modulos.dir.adm.inventario.show', compact('inventario', 'movimientos'));
    }
}
