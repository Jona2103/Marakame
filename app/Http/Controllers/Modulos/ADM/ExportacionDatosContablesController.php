<?php

namespace App\Http\Controllers\Modulos\ADM;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class ExportacionDatosContablesController extends Controller
{
    public function index()
    {
        // TODO: crear modelo PaqueteDocumental con flujo de transferencias bancarias
        $paquetes = collect();

        return view('modulos.adm.exportacion_datos_contables.index', compact('paquetes'));
    }

    public function show(int $id)
    {
        // TODO: implementar detalle de paquete documental
        return back()->with('info', 'Detalle de paquete pendiente de implementación.');
    }
}
