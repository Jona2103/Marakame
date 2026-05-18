<?php

namespace App\Http\Controllers\Modulos\DIR\ADM;

use App\Http\Controllers\Controller;
use App\Models\RecepcionAlmacen;
use Illuminate\Http\Request;

class RecepcionAlmacenDirController extends Controller
{
    public function index(Request $request)
    {
        $query = RecepcionAlmacen::with('ordenCompra', 'recibidoPor');
        if ($estatus = $request->input('estatus')) {
            $query->where('estatus', $estatus);
        }
        $recepciones = $query->orderByDesc('fecha_recepcion')->paginate(15);
        return view('modulos.dir.adm.recepciones-almacen.index', compact('recepciones'));
    }

    public function show(RecepcionAlmacen $recepcionAlmacen)
    {
        $recepcionAlmacen->load('ordenCompra.requisicion', 'articulos', 'recibidoPor');
        return view('modulos.dir.adm.recepciones-almacen.show', compact('recepcionAlmacen'));
    }
}
