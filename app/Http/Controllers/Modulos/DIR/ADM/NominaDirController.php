<?php

namespace App\Http\Controllers\Modulos\DIR\ADM;

use App\Http\Controllers\Controller;
use App\Models\Nomina;
use Illuminate\Http\Request;

class NominaDirController extends Controller
{
    public function index(Request $request)
    {
        $query = Nomina::with('empleado');
        if ($anio = $request->input('anio')) {
            $query->where('anio', $anio);
        }
        if ($mes = $request->input('mes')) {
            $query->where('mes', $mes);
        }
        if ($periodo = $request->input('tipo_periodo')) {
            $query->where('tipo_periodo', $periodo);
        }
        $registros = $query->orderByDesc('periodo_inicio')->paginate(20);
        return view('modulos.dir.adm.nomina.index', compact('registros'));
    }

    public function show(Nomina $nomina)
    {
        $nomina->load('empleado', 'autorizadoPor', 'creadoPor');
        return view('modulos.dir.adm.nomina.show', compact('nomina'));
    }
}
