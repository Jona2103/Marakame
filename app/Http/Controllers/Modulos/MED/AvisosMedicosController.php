<?php

namespace App\Http\Controllers\Modulos\MED;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AvisosMedicosController extends Controller
{
    public function index()
    {
        $avisos = DB::table('avisos as av')
            ->join('aspirante as asp', 'asp.id_aspirante', '=', 'av.id_aspirante')
            ->join('persona as p', 'asp.id_persona', '=', 'p.id_persona')
            ->leftJoin('registro_llamada as rl', 'rl.id_llamada', '=', 'av.id_llamada')
            ->leftJoin('users as uc', 'uc.id', '=', 'av.id_user_creado')
            ->leftJoin('users as ur', 'ur.id', '=', 'av.id_user_resuelto')
            ->whereIn('av.tipo', ['valoracion_medica', 'valoracion_clinica'])
            ->select(
                'av.id_aviso',
                'av.id_aspirante',
                'av.id_llamada',
                'av.id_cita',
                'av.fecha_hora_cita',
                'av.tipo',
                'av.status',
                'av.notas',
                'av.created_at',
                'av.resuelto_en',
                'p.nombre as aspirante_nombre',
                'asp.etapa',
                'rl.folio',
                'uc.name as creado_por',
                'ur.name as resuelto_por'
            )
            ->orderByRaw("FIELD(av.status, 'en_espera', 'pendiente', 'aprobado', 'rechazado')")
            ->orderBy('av.fecha_hora_cita')
            ->paginate(20);

        return view('modulos.med.avisos.index', compact('avisos'));
    }

    public function resolver(Request $request, string $idAviso)
    {
        $request->validate([
            'resolucion' => 'required|in:aprobado,rechazado',
            'notas'      => 'nullable|string|max:1000',
        ]);

        $aviso = DB::table('avisos')->where('id_aviso', $idAviso)->firstOrFail();

        if (!in_array($aviso->status, ['pendiente', 'en_espera'])) {
            return back()->with('error', 'Este aviso ya fue resuelto.');
        }

        DB::table('avisos')->where('id_aviso', $idAviso)->update([
            'status'          => $request->resolucion,
            'notas'           => $request->notas,
            'id_user_resuelto' => Auth::id(),
            'resuelto_en'     => now(),
            'updated_at'      => now(),
        ]);

        if ($request->resolucion === 'aprobado') {
            $aspirante = DB::table('aspirante')->where('id_aspirante', $aviso->id_aspirante)->first();

            if ($aspirante && !$aspirante->redireccionado && $aspirante->etapa === 3) {
                DB::table('aspirante')->where('id_aspirante', $aviso->id_aspirante)->update([
                    'etapa'                => 4,
                    'etapa_actualizado_en' => now(),
                    'etapa_actualizado_por' => Auth::id(),
                    'updated_at'           => now(),
                ]);

                DB::table('etapa_bitacora')->insert([
                    'id_aspirante'   => $aviso->id_aspirante,
                    'etapa_anterior' => 3,
                    'etapa_nueva'    => 4,
                    'redireccionado' => false,
                    'notas'          => 'Aprobado por valoración médica' . ($request->notas ? ': ' . $request->notas : ''),
                    'id_user'        => Auth::id(),
                    'created_at'     => now(),
                ]);
            }

            return back()->with('success', 'Aspirante aprobado. Etapa avanzada a Estudio socioeconómico.');
        }

        return back()->with('success', 'Resultado registrado. El aspirante permanece en valoración médica.');
    }
}
