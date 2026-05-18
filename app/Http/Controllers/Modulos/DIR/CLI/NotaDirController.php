<?php

namespace App\Http\Controllers\Modulos\DIR\CLI;

use App\Http\Controllers\Controller;
use App\Models\EvolutionNote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NotaDirController extends Controller
{
    public function index(Request $request)
    {
        $expedienteId = $request->input('expediente_id');
        $tabActivo    = $request->input('tab', 'Psicología');

        $expedientes = DB::table('EXPEDIENTE')
            ->join('pacientes', 'EXPEDIENTE.ID_PACIENTE_FK', '=', 'pacientes.id_paciente')
            ->join('aspirante', 'pacientes.id_aspirante',    '=', 'aspirante.id_aspirante')
            ->join('persona',   'aspirante.id_persona',      '=', 'persona.id_persona')
            ->select('EXPEDIENTE.UUID', 'persona.nombre', 'EXPEDIENTE.STATUS_ATENCION')
            ->orderByDesc('EXPEDIENTE.FECHA_APERTURA')
            ->get();

        $notas = collect();
        if ($expedienteId) {
            $notas = DB::table('nota_evolucion as ne')
                ->leftJoin('personal as p', 'ne.personal_id', '=', 'p.id')
                ->leftJoin('usuarios as u', 'p.id_usuario', '=', 'u.id_usuario')
                ->where('ne.expediente_id', $expedienteId)
                ->where('ne.tipo', $tabActivo)
                ->orderByDesc('ne.fecha')
                ->select('ne.*', 'p.nombre as terapeuta_nombre', 'u.correo as terapeuta_correo')
                ->paginate(20);
        }

        return view('modulos.dir.cli.notas.index', compact('expedientes', 'notas', 'expedienteId', 'tabActivo'));
    }

    public function show($nota)
    {
        $nota = DB::table('nota_evolucion as ne')
            ->leftJoin('personal as p', 'ne.personal_id', '=', 'p.id')
            ->where('ne.id', $nota)
            ->select('ne.*', 'p.nombre as terapeuta_nombre')
            ->first();
        abort_if(!$nota, 404);
        return view('modulos.dir.cli.notas.show', compact('nota'));
    }
}
