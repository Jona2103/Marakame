<?php

namespace App\Http\Controllers\Modulos\DIR\ADS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdmisionDirController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('registro_llamada as rl')
            ->leftJoin('solicitante as sol', 'rl.id_solicitante', '=', 'sol.id_solicitante')
            ->leftJoin('persona as psol', 'sol.id_persona', '=', 'psol.id_persona')
            ->leftJoin('aspirante as asp', 'rl.id_aspirante', '=', 'asp.id_aspirante')
            ->leftJoin('persona as pasp', 'asp.id_persona', '=', 'pasp.id_persona')
            ->select(
                'rl.id_llamada', 'rl.folio', 'rl.fecha', 'rl.hora',
                'rl.quien_atendio', 'rl.status',
                'asp.id_aspirante', 'asp.etapa', 'asp.redireccionado', 'asp.etapa_actualizado_en',
                'psol.nombre as solicitante_nombre',
                'pasp.nombre as aspirante_nombre'
            )
            ->orderByDesc('rl.fecha');

        if ($status = $request->input('status')) {
            $query->where('rl.status', $status);
        }
        if ($etapa = $request->input('etapa')) {
            if ($etapa === 'redireccionado') {
                $query->where('asp.redireccionado', true);
            } else {
                $query->where('asp.etapa', (int) $etapa)->where('asp.redireccionado', false);
            }
        }
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('psol.nombre', 'like', "%{$search}%")
                  ->orWhere('pasp.nombre', 'like', "%{$search}%")
                  ->orWhere('rl.folio', 'like', "%{$search}%");
            });
        }

        $llamadas = $query->paginate(25);

        $ids = $llamadas->pluck('id_llamada');

        $idsConSocio = DB::table('socioeconomico as se')
            ->join('solicitante as sol', 'se.id_solicitante', '=', 'sol.id_solicitante')
            ->join('registro_llamada as rl', 'rl.id_solicitante', '=', 'sol.id_solicitante')
            ->whereIn('rl.id_llamada', $ids)
            ->pluck('rl.id_llamada')
            ->flip()
            ->all();

        $idsConReciboPagado = DB::table('registro_llamada as rl')
            ->join('aspirante as asp', 'rl.id_aspirante', '=', 'asp.id_aspirante')
            ->join('patients as p', 'p.id_aspirante', '=', 'asp.id_aspirante')
            ->join('receipts as r', 'r.patient_id', '=', 'p.id')
            ->whereIn('rl.id_llamada', $ids)
            ->where('r.status', 'paid')
            ->whereNull('p.deleted_at')
            ->whereNull('r.deleted_at')
            ->pluck('rl.id_llamada')
            ->flip()
            ->all();

        $idsConReciboPendiente = DB::table('registro_llamada as rl')
            ->join('aspirante as asp', 'rl.id_aspirante', '=', 'asp.id_aspirante')
            ->join('patients as p', 'p.id_aspirante', '=', 'asp.id_aspirante')
            ->join('receipts as r', 'r.patient_id', '=', 'p.id')
            ->whereIn('rl.id_llamada', $ids)
            ->where('r.status', '!=', 'paid')
            ->whereNull('p.deleted_at')
            ->whereNull('r.deleted_at')
            ->pluck('rl.id_llamada')
            ->flip()
            ->all();

        return view('modulos.dir.ads.admisiones.index', compact(
            'llamadas', 'idsConSocio', 'idsConReciboPagado', 'idsConReciboPendiente'
        ));
    }

    public function show(string $id)
    {
        $llamada = DB::table('registro_llamada as rl')
            ->leftJoin('solicitante as sol', 'rl.id_solicitante', '=', 'sol.id_solicitante')
            ->leftJoin('persona as psol', 'sol.id_persona', '=', 'psol.id_persona')
            ->leftJoin('aspirante as asp', 'rl.id_aspirante', '=', 'asp.id_aspirante')
            ->leftJoin('persona as pasp', 'asp.id_persona', '=', 'pasp.id_persona')
            ->leftJoin('cita_status as cs', 'asp.id_aspirante', '=', 'cs.id_aspirante')
            ->where('rl.id_llamada', $id)
            ->select('rl.*', 'psol.nombre as solicitante_nombre', 'pasp.nombre as aspirante_nombre',
                     'asp.etapa', 'asp.redireccionado', 'asp.id_aspirante',
                     'sol.parentesco', 'sol.relacion_paciente',
                     'cs.cita_agendada', 'cs.cita_confirmada')
            ->first();

        abort_if(!$llamada, 404);

        $socioeconomico = null;
        if ($llamada->id_aspirante) {
            $socioeconomico = DB::table('socioeconomicos')
                ->where('id_aspirante', $llamada->id_aspirante)
                ->first();
        }

        return view('modulos.dir.ads.admisiones.show', compact('llamada', 'socioeconomico'));
    }
}
