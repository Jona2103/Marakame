<?php

namespace App\Http\Controllers\Modulos\CLI;

use App\Http\Controllers\Controller;
use App\Models\AvisoIngreso;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NotificacionIngresoController extends Controller
{
    // ─────────────────────────────────────────────────────────────────
    // PENDIENTES JEFE — retorna avisos sin atender para jefe_clinico
    // ─────────────────────────────────────────────────────────────────
    public function pendientesJefe(): JsonResponse
    {
        $avisos = AvisoIngreso::where('para_rol', 'jefe_clinico')
            ->where('estatus', 'pendiente')
            ->orderBy('created_at', 'asc')
            ->get(['id', 'tipo', 'nombre_paciente', 'created_at']);

        return response()->json($avisos);
    }

    // ─────────────────────────────────────────────────────────────────
    // PENDIENTES CONSEJERO — retorna avisos para el consejero autenticado
    // ─────────────────────────────────────────────────────────────────
    public function pendientesConsejero(): JsonResponse
    {
        $miIdUsuario = DB::table('usuarios')
            ->where('correo', auth()->user()->email)
            ->value('id_usuario');

        if (!$miIdUsuario) {
            return response()->json([]);
        }

        $avisos = AvisoIngreso::where('para_usuario_id', $miIdUsuario)
            ->where('estatus', 'pendiente')
            ->where('tipo', 'ir_a_admisiones')
            ->orderBy('created_at', 'asc')
            ->get(['id', 'tipo', 'nombre_paciente', 'created_at']);

        return response()->json($avisos);
    }

    // ─────────────────────────────────────────────────────────────────
    // CONSEJEROS — lista de consejeros disponibles para selección
    // ─────────────────────────────────────────────────────────────────
    public function consejeros(): JsonResponse
    {
        $consejeros = DB::table('personal')
            ->join('usuarios', 'personal.id_usuario', '=', 'usuarios.id_usuario')
            ->where('personal.rol_clave', 'consejero_asignado')
            ->select('usuarios.id_usuario', 'personal.nombre', 'personal.apellido')
            ->orderBy('personal.nombre')
            ->get();

        return response()->json($consejeros);
    }

    // ─────────────────────────────────────────────────────────────────
    // ASIGNAR CONSEJERO — jefe asigna consejero, notifica al consejero
    // ─────────────────────────────────────────────────────────────────
    public function asignarConsejero(Request $request, int $id): JsonResponse
    {
        $request->validate(['consejero_usuario_id' => 'required|string']);

        $aviso = AvisoIngreso::where('id', $id)
            ->where('para_rol', 'jefe_clinico')
            ->where('tipo', 'consejero_requerido')
            ->where('estatus', 'pendiente')
            ->firstOrFail();

        // Verificar que el usuario existe en la tabla usuarios
        $consejeroExiste = DB::table('usuarios')
            ->where('id_usuario', $request->consejero_usuario_id)
            ->exists();

        if (!$consejeroExiste) {
            return response()->json(['error' => 'Consejero no encontrado.'], 422);
        }

        DB::transaction(function () use ($aviso, $request) {
            // Marcar el aviso del jefe como atendido
            $aviso->update([
                'estatus'      => 'atendida',
                'atendido_por' => auth()->id(),
                'atendido_en'  => now(),
            ]);

            // Crear notificación para el consejero
            AvisoIngreso::create([
                'tipo'            => 'ir_a_admisiones',
                'aspirante_id'    => $aviso->aspirante_id,
                'id_llamada'      => $aviso->id_llamada,
                'nombre_paciente' => $aviso->nombre_paciente,
                'para_usuario_id' => $request->consejero_usuario_id,
                'estatus'         => 'pendiente',
                'creado_por'      => auth()->id(),
            ]);
        });

        return response()->json(['ok' => true]);
    }

    // ─────────────────────────────────────────────────────────────────
    // PENDIENTES JEFE MÉDICO — avisos enfermero_requerido sin atender
    // ─────────────────────────────────────────────────────────────────
    public function pendientesJefeMedico(): JsonResponse
    {
        $avisos = AvisoIngreso::where('tipo', 'enfermero_requerido')
            ->where('para_rol', 'jefe_medico')
            ->where('estatus', 'pendiente')
            ->orderBy('created_at', 'asc')
            ->get(['id', 'nombre_paciente', 'created_at']);

        return response()->json($avisos);
    }

    // ─────────────────────────────────────────────────────────────────
    // MARCAR LEÍDA — el consejero o jefe descarta la notificación
    // ─────────────────────────────────────────────────────────────────
    public function marcarLeida(int $id): JsonResponse
    {
        $miIdUsuario = DB::table('usuarios')
            ->where('correo', auth()->user()->email)
            ->value('id_usuario');

        $aviso = AvisoIngreso::find($id);
        if (!$aviso) {
            return response()->json(['error' => 'No encontrado.'], 404);
        }

        // Solo puede marcar como leído quien era el destinatario
        $rolUsuario = DB::table('personal')
            ->join('usuarios', 'personal.id_usuario', '=', 'usuarios.id_usuario')
            ->where('usuarios.correo', auth()->user()->email)
            ->value('personal.rol_clave');

        $esDestinatario = ($aviso->para_rol && $aviso->para_rol === $rolUsuario)
            || ($miIdUsuario && $aviso->para_usuario_id === $miIdUsuario);

        if ($esDestinatario) {
            $aviso->update(['estatus' => 'leida']);
        }

        return response()->json(['ok' => true]);
    }
}
