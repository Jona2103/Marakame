<?php

namespace App\Http\Controllers\Modulos\DIR\ADM;

use App\Http\Controllers\Controller;
use App\Models\Incidencia;
use App\Models\Personal;
use Illuminate\Http\Request;

class IncidenciaADMDirController extends Controller
{
    public function index(Request $request)
    {
        $query = Incidencia::with(['personal', 'registradoPor.personal']);
        if ($personal_id = $request->input('personal_id')) {
            $query->where('personal_id', $personal_id);
        }
        if ($tipo = $request->input('tipo')) {
            $query->where('tipo', $tipo);
        }
        if ($fecha_desde = $request->input('fecha_desde')) {
            $query->where('fecha', '>=', $fecha_desde);
        }
        if ($fecha_hasta = $request->input('fecha_hasta')) {
            $query->where('fecha', '<=', $fecha_hasta);
        }
        $incidencias          = $query->orderBy('fecha', 'desc')->paginate(20)->withQueryString();
        $empleados            = Personal::orderBy('apellido')->get();
        $total                = Incidencia::count();
        $retardos             = Incidencia::where('tipo', 'retardo')->count();
        $faltasJustificadas   = Incidencia::where('tipo', 'falta_justificada')->count();
        $faltasInjustificadas = Incidencia::where('tipo', 'falta_injustificada')->count();
        return view('modulos.dir.adm.incidencias.index', compact(
            'incidencias', 'empleados', 'total', 'retardos', 'faltasJustificadas', 'faltasInjustificadas'
        ));
    }

    public function show(Incidencia $incidencia)
    {
        $incidencia->load(['personal', 'registradoPor']);
        return view('modulos.dir.adm.incidencias.show', compact('incidencia'));
    }
}
