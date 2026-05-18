<?php

namespace App\Http\Controllers\Modulos\DIR\ADM;

use App\Http\Controllers\Controller;
use App\Models\FacturaGlobal;
use Illuminate\Http\Request;

class FacturaGlobalDirController extends Controller
{
    public function index()
    {
        $facturas = FacturaGlobal::with('creadoPor')
            ->orderByDesc('fecha_emision')->paginate(15);
        return view('modulos.dir.adm.facturas-globales.index', compact('facturas'));
    }

    public function show(FacturaGlobal $facturaGlobal)
    {
        $facturaGlobal->load('creadoPor', 'recibos');
        return view('modulos.dir.adm.facturas-globales.show', compact('facturaGlobal'));
    }
}
