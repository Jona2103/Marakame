<?php

namespace App\Http\Controllers\Modulos\DIR\ADM;

use App\Http\Controllers\Controller;
use App\Models\OrdenCompra;
use Illuminate\Http\Request;

class OrdenCompraDirController extends Controller
{
    public function index(Request $request)
    {
        $query = OrdenCompra::with('requisicion', 'creadoPor')
            ->withCount('cotizaciones');
        if ($estatus = $request->input('estatus')) {
            $query->where('estatus', $estatus);
        }
        $ordenes = $query->orderByDesc('fecha_orden')->paginate(15);
        return view('modulos.dir.adm.ordenes-compra.index', compact('ordenes'));
    }

    public function show(OrdenCompra $ordenCompra)
    {
        $ordenCompra->load('articulos', 'cotizaciones', 'creadoPor', 'autorizadoPor', 'requisicion');
        return view('modulos.dir.adm.ordenes-compra.show', compact('ordenCompra'));
    }
}
