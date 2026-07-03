<?php

namespace App\Http\Controllers\Modulos\ADM;

use App\Http\Controllers\Controller;
use App\Models\SolicitudPaso;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SolicitudPasoController extends Controller
{
    public function index(Request $request)
    {
        $query = SolicitudPaso::with(['solicitante', 'firmante', 'autorizante'])
            ->latest();

        if ($estatus = $request->input('estatus')) {
            $query->where('estatus', $estatus);
        }

        $solicitudes = $query->paginate(20)->withQueryString();

        return view('modulos.adm.solicitudes_paso.index', compact('solicitudes'));
    }

    public function create()
    {
        return view('modulos.adm.solicitudes_paso.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tipo_material' => 'required|in:' . implode(',', array_keys(SolicitudPaso::$tiposMaterial)),
            'area_origen'   => 'nullable|string|max:100',
            'area_destino'  => 'required|string|max:100',
            'descripcion'   => 'required|string|max:2000',
            'justificacion' => 'nullable|string|max:2000',
        ]);

        $validated['solicitante_id'] = auth()->user()->id_usuario;
        $validated['estatus']        = 'pendiente';

        $solicitud = SolicitudPaso::create($validated);

        // Notificar a Encargada de Materiales
        DB::table('notificaciones_jefe')->insert([
            'tipo'           => 'solicitud_paso',
            'titulo'         => 'Nueva solicitud de paso — firma requerida',
            'descripcion'    => "Solicitud de paso de " . SolicitudPaso::$tiposMaterial[$solicitud->tipo_material] . " al área: {$solicitud->area_destino}. Requiere su firma.",
            'para_rol'       => 'encargada_materiales',
            'solicitado_por' => auth()->user()->id_usuario,
            'referencia_id'  => $solicitud->id,
            'estatus'        => 'pendiente',
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        return redirect()->route('ADM.SolicitudesPaso.show', $solicitud)
            ->with('success', 'Solicitud de paso enviada. En espera de firma de Recursos Materiales.');
    }

    public function show(SolicitudPaso $solicitudesPaso)
    {
        $solicitudesPaso->load(['solicitante', 'firmante', 'autorizante']);

        return view('modulos.adm.solicitudes_paso.show', ['solicitud' => $solicitudesPaso]);
    }

    public function firmar(SolicitudPaso $solicitudesPaso)
    {
        if ($solicitudesPaso->estatus !== 'pendiente') {
            return back()->with('error', 'Solo se pueden firmar solicitudes en estado pendiente.');
        }

        $solicitudesPaso->update([
            'estatus'     => 'firmado_materiales',
            'firmado_por' => auth()->user()->id_usuario,
            'firmado_at'  => now(),
        ]);

        // Notificar a Dirección para autorización
        DB::table('notificaciones_jefe')->insert([
            'tipo'           => 'solicitud_paso_firma',
            'titulo'         => 'Solicitud de paso — autorización requerida',
            'descripcion'    => "Solicitud de paso #{$solicitudesPaso->id} firmada por Recursos Materiales. Requiere autorización de Dirección.",
            'para_rol'       => 'director',
            'solicitado_por' => auth()->user()->id_usuario,
            'referencia_id'  => $solicitudesPaso->id,
            'estatus'        => 'pendiente',
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        return back()->with('success', 'Solicitud firmada. Enviada a Dirección para autorización.');
    }

    public function autorizar(SolicitudPaso $solicitudesPaso)
    {
        if ($solicitudesPaso->estatus !== 'firmado_materiales') {
            return back()->with('error', 'Solo se pueden autorizar solicitudes firmadas por Materiales.');
        }

        $solicitudesPaso->update([
            'estatus'        => 'autorizado',
            'autorizado_por' => auth()->user()->id_usuario,
            'autorizado_at'  => now(),
            'notificado'     => true,
        ]);

        // Notificar al solicitante
        DB::table('notificaciones_jefe')->insert([
            'tipo'           => 'solicitud_paso_autorizada',
            'titulo'         => 'Solicitud de paso autorizada',
            'descripcion'    => "Su solicitud de paso #{$solicitudesPaso->id} ha sido autorizada por Dirección.",
            'para_rol'       => null,
            'solicitado_por' => $solicitudesPaso->solicitante_id,
            'referencia_id'  => $solicitudesPaso->id,
            'estatus'        => 'pendiente',
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        return back()->with('success', 'Solicitud autorizada correctamente.');
    }

    public function rechazar(Request $request, SolicitudPaso $solicitudesPaso)
    {
        $request->validate([
            'motivo_rechazo' => 'required|string|max:500',
        ]);

        if (!in_array($solicitudesPaso->estatus, ['pendiente', 'firmado_materiales'])) {
            return back()->with('error', 'Esta solicitud ya fue procesada.');
        }

        $solicitudesPaso->update([
            'estatus'        => 'rechazado',
            'motivo_rechazo' => $request->motivo_rechazo,
            'autorizado_por' => auth()->user()->id_usuario,
            'autorizado_at'  => now(),
        ]);

        return back()->with('success', 'Solicitud rechazada.');
    }
}
