<?php

namespace App\Http\Controllers\Modulos\CLI;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AvisosClinicosController extends Controller
{
    public function index()
    {
        $avisos = DB::table('avisos as av')
            ->join('aspirante as asp', 'asp.id_aspirante', '=', 'av.id_aspirante')
            ->join('persona as p', 'asp.id_persona', '=', 'p.id_persona')
            ->leftJoin('registro_llamada as rl', 'rl.id_llamada', '=', 'av.id_llamada')
            ->leftJoin('users as uc', 'uc.id', '=', 'av.id_user_creado')
            ->leftJoin('users as ur', 'ur.id', '=', 'av.id_user_resuelto')
            ->where('av.tipo', 'ingreso_clinico')
            ->select(
                'av.id_aviso',
                'av.id_aspirante',
                'av.id_llamada',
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
            ->orderByRaw("FIELD(av.status, 'pendiente', 'recibido', 'rechazado')")
            ->orderByDesc('av.created_at')
            ->paginate(20);

        return view('modulos.cli.avisos.index', compact('avisos'));
    }

    public function resolver(Request $request, string $idAviso)
    {
        $request->validate([
            'resolucion' => 'required|in:recibido,rechazado',
            'notas'      => 'nullable|string|max:1000',
        ]);

        $aviso = DB::table('avisos')->where('id_aviso', $idAviso)->firstOrFail();

        if ($aviso->status !== 'pendiente') {
            return back()->with('error', 'Este aviso ya fue resuelto.');
        }

        DB::table('avisos')->where('id_aviso', $idAviso)->update([
            'status'           => $request->resolucion,
            'notas'            => $request->notas,
            'id_user_resuelto' => Auth::id(),
            'resuelto_en'      => now(),
            'updated_at'       => now(),
        ]);

        if ($request->resolucion === 'recibido') {
            return back()->with('success', 'Paciente recibido. Proceder a apertura de expediente clínico.');
        }

        return back()->with('success', 'Aviso registrado. El área de admisiones será notificada.');
    }
}
