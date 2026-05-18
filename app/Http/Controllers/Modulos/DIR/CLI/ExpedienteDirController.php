<?php

namespace App\Http\Controllers\Modulos\DIR\CLI;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExpedienteDirController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('EXPEDIENTE')
            ->join('pacientes', 'EXPEDIENTE.ID_PACIENTE_FK', '=', 'pacientes.id_paciente')
            ->join('aspirante', 'pacientes.id_aspirante',    '=', 'aspirante.id_aspirante')
            ->join('persona',   'aspirante.id_persona',      '=', 'persona.id_persona')
            ->select('EXPEDIENTE.UUID', 'EXPEDIENTE.FECHA_APERTURA', 'EXPEDIENTE.STATUS',
                     'EXPEDIENTE.STATUS_ATENCION', 'EXPEDIENTE.ORIGEN', 'persona.nombre');

        if ($buscar = $request->input('buscar')) {
            $query->where('persona.nombre', 'like', "%{$buscar}%");
        }
        if ($status = $request->input('status')) {
            $query->where('EXPEDIENTE.STATUS', $status);
        }

        $expedientes = $query->orderByDesc('EXPEDIENTE.FECHA_APERTURA')->paginate(20);
        return view('modulos.dir.cli.expedientes.index', compact('expedientes'));
    }

    public function show(string $uuid)
    {
        $expediente = DB::table('EXPEDIENTE')
            ->join('pacientes', 'EXPEDIENTE.ID_PACIENTE_FK', '=', 'pacientes.id_paciente')
            ->join('aspirante', 'pacientes.id_aspirante',    '=', 'aspirante.id_aspirante')
            ->join('persona',   'aspirante.id_persona',      '=', 'persona.id_persona')
            ->where('EXPEDIENTE.UUID', $uuid)
            ->select('EXPEDIENTE.*', 'persona.nombre', 'pacientes.id_paciente')
            ->first();

        abort_if(!$expediente, 404);
        return view('modulos.dir.cli.expedientes.show', compact('expediente'));
    }
}
