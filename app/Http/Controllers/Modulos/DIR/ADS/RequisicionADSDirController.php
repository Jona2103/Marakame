<?php

namespace App\Http\Controllers\Modulos\DIR\ADS;

use App\Http\Controllers\Controller;
use App\Models\Requisicion;
use Illuminate\Http\Request;

class RequisicionADSDirController extends Controller
{
    public function index(Request $request)
    {
        $query = Requisicion::with('creadoPor')
            ->where('area_solicitante', 'Admisiones');

        if ($estatus = $request->input('estatus')) {
            $query->where('estatus', $estatus);
        }

        $requisiciones = $query->orderByDesc('created_at')->paginate(20);
        return view('modulos.dir.ads.requisiciones.index', compact('requisiciones'));
    }

    public function show(Requisicion $requisicion)
    {
        $requisicion->load('articulos.suministro', 'creadoPor', 'aprobadoPorJefe', 'aprobadoPorDireccion');
        return view('modulos.dir.ads.requisiciones.show', compact('requisicion'));
    }
}
