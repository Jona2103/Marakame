<?php

namespace App\Http\Controllers\Modulos\CLI;

use App\Http\Controllers\Controller;
use App\Models\ActividadCalendario;
use App\Models\NotificacionJefe;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CalendarioController extends Controller
{
    private static array $rolesTer = [
        'coterapeuta', 'terapeuta_grupo', 'terapeuta_post', 'consejero_asignado',
    ];

    public function eventos(Request $request): JsonResponse
    {
        $start = Carbon::parse($request->query('start'))->startOfDay();
        $end   = Carbon::parse($request->query('end'))->startOfDay();

        $actividades = ActividadCalendario::where('activo', true)
            ->where('estatus', 'aprobada')
            ->get();

        $events = [];

        foreach ($actividades as $act) {
            if ($act->tipo_evento === 'recurrente') {
                $cursor = $start->copy();
                while ($cursor->lt($end)) {
                    if ($cursor->isoWeekday() === $act->dia_semana) {
                        $events[] = $this->toFcEvent($act, $cursor->format('Y-m-d'));
                    }
                    $cursor->addDay();
                }
            } else {
                if ($act->fecha && $act->fecha->gte($start) && $act->fecha->lt($end)) {
                    $events[] = $this->toFcEvent($act, $act->fecha->format('Y-m-d'));
                }
            }
        }

        return response()->json($events);
    }

    public function store(Request $request): JsonResponse
    {
        $rolClave = auth()->user()->personal?->rol_clave ?? '';
        $esJefe   = $rolClave === 'jefe_clinico';
        $esTer    = in_array($rolClave, self::$rolesTer);

        $validated = $request->validate([
            'titulo'      => 'required|string|max:150',
            'tipo_evento' => 'required|in:recurrente,puntual',
            'tipo_sesion' => 'required|in:grupo,individual',
            'dia_semana'  => 'required_if:tipo_evento,recurrente|nullable|integer|between:1,7',
            'fecha'       => 'required_if:tipo_evento,puntual|nullable|date',
            'hora_inicio' => 'required|date_format:H:i',
            'hora_fin'    => 'required|date_format:H:i|after:hora_inicio',
            'descripcion' => 'nullable|string|max:500',
            'color'       => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ]);

        if ($validated['tipo_sesion'] === 'grupo' && !$esJefe) {
            return response()->json(['error' => 'Solo el Jefe Clínico puede crear actividades grupales.'], 403);
        }

        $hi = Carbon::createFromFormat('H:i', $validated['hora_inicio']);
        $hf = Carbon::createFromFormat('H:i', $validated['hora_fin']);

        if ($hi->hour < 8 || ($hf->hour * 60 + $hf->minute) > 960) {
            return response()->json(['error' => 'El horario debe estar entre 08:00 y 16:00.'], 422);
        }

        // Terapeutas' individual sessions require jefe approval
        $estatus = ($esTer && $validated['tipo_sesion'] === 'individual') ? 'pendiente' : 'aprobada';

        $actividad = ActividadCalendario::create([
            'tipo_evento' => $validated['tipo_evento'],
            'tipo_sesion' => $validated['tipo_sesion'],
            'dia_semana'  => $validated['tipo_evento'] === 'recurrente' ? $validated['dia_semana'] : null,
            'fecha'       => $validated['tipo_evento'] === 'puntual' ? $validated['fecha'] : null,
            'hora_inicio' => $validated['hora_inicio'] . ':00',
            'hora_fin'    => $validated['hora_fin'] . ':00',
            'titulo'      => $validated['titulo'],
            'descripcion' => $validated['descripcion'] ?? null,
            'color'       => $validated['color'] ?? ($validated['tipo_sesion'] === 'grupo' ? '#8B1A2B' : '#2563EB'),
            'creado_por'  => auth()->user()->id_usuario,
            'activo'      => true,
            'estatus'     => $estatus,
        ]);

        if ($estatus === 'pendiente') {
            NotificacionJefe::create([
                'tipo'          => 'sesion_individual',
                'titulo'        => $validated['titulo'],
                'descripcion'   => $validated['descripcion'] ?? null,
                'para_rol'      => 'jefe_clinico',
                'solicitado_por'=> auth()->user()->id_usuario,
                'referencia_id' => $actividad->id,
                'estatus'       => 'pendiente',
            ]);

            return response()->json(['ok' => true, 'pendiente' => true], 201);
        }

        return response()->json(['ok' => true, 'pendiente' => false], 201);
    }

    public function approve(ActividadCalendario $actividad): JsonResponse
    {
        return $this->resolverActividad($actividad, 'aprobada', 'aprobado');
    }

    public function reject(ActividadCalendario $actividad): JsonResponse
    {
        return $this->resolverActividad($actividad, 'rechazada', 'rechazado');
    }

    private function resolverActividad(ActividadCalendario $actividad, string $estatusActividad, string $estatusNotif): JsonResponse
    {
        $rolClave = auth()->user()->personal?->rol_clave ?? '';
        if ($rolClave !== 'jefe_clinico') {
            return response()->json(['error' => 'Sin permiso.'], 403);
        }

        $actividad->update(['estatus' => $estatusActividad]);

        NotificacionJefe::where('referencia_id', $actividad->id)
            ->where('tipo', 'sesion_individual')
            ->where('estatus', 'pendiente')
            ->update([
                'estatus'      => $estatusNotif,
                'atendido_por' => auth()->user()->id_usuario,
                'atendido_en'  => now(),
            ]);

        return response()->json(['ok' => true]);
    }

    public function marcarLeida(NotificacionJefe $notificacion): JsonResponse
    {
        if ($notificacion->solicitado_por !== auth()->user()->id_usuario) {
            return response()->json(['error' => 'Sin permiso.'], 403);
        }

        $notificacion->update(['leido_por_solicitante' => true]);

        return response()->json(['ok' => true]);
    }

    public function destroy(ActividadCalendario $actividad): JsonResponse
    {
        $rolClave = auth()->user()->personal?->rol_clave ?? '';
        $esJefe   = $rolClave === 'jefe_clinico';

        if (!$esJefe) {
            return response()->json(['error' => 'Sin permiso.'], 403);
        }

        $titulo = $actividad->titulo;
        $actividad->delete();

        // Notify all clinical staff
        $this->notificarPersonalClinico(
            'sesion_eliminada',
            $titulo,
            'El Jefe Clínico eliminó esta sesión del calendario clínico.',
        );

        return response()->json(['ok' => true]);
    }

    public function requestDelete(ActividadCalendario $actividad): JsonResponse
    {
        $rolClave = auth()->user()->personal?->rol_clave ?? '';
        $uuid     = auth()->user()->id_usuario;

        if (!in_array($rolClave, self::$rolesTer)) {
            return response()->json(['error' => 'Sin permiso.'], 403);
        }

        if ($actividad->creado_por !== $uuid) {
            return response()->json(['error' => 'Solo puedes solicitar eliminar tus propias sesiones.'], 403);
        }

        $yaExiste = NotificacionJefe::where('referencia_id', $actividad->id)
            ->where('tipo', 'solicitud_eliminacion')
            ->where('estatus', 'pendiente')
            ->exists();

        if ($yaExiste) {
            return response()->json(['ok' => true, 'yaEnviado' => true]);
        }

        NotificacionJefe::create([
            'tipo'           => 'solicitud_eliminacion',
            'titulo'         => $actividad->titulo,
            'descripcion'    => 'El terapeuta solicita eliminar esta sesión del calendario.',
            'para_rol'       => 'jefe_clinico',
            'solicitado_por' => $uuid,
            'referencia_id'  => $actividad->id,
            'estatus'        => 'pendiente',
        ]);

        return response()->json(['ok' => true, 'yaEnviado' => false]);
    }

    public function approveDeleteRequest(ActividadCalendario $actividad): JsonResponse
    {
        $rolClave = auth()->user()->personal?->rol_clave ?? '';
        if ($rolClave !== 'jefe_clinico') {
            return response()->json(['error' => 'Sin permiso.'], 403);
        }

        $titulo = $actividad->titulo;

        NotificacionJefe::where('referencia_id', $actividad->id)
            ->where('tipo', 'solicitud_eliminacion')
            ->where('estatus', 'pendiente')
            ->update([
                'estatus'      => 'aprobado',
                'atendido_por' => auth()->user()->id_usuario,
                'atendido_en'  => now(),
            ]);

        $actividad->delete();

        $this->notificarPersonalClinico(
            'sesion_eliminada',
            $titulo,
            'El Jefe Clínico aprobó la eliminación de esta sesión.',
        );

        return response()->json(['ok' => true]);
    }

    public function rejectDeleteRequest(ActividadCalendario $actividad): JsonResponse
    {
        $rolClave = auth()->user()->personal?->rol_clave ?? '';
        if ($rolClave !== 'jefe_clinico') {
            return response()->json(['error' => 'Sin permiso.'], 403);
        }

        NotificacionJefe::where('referencia_id', $actividad->id)
            ->where('tipo', 'solicitud_eliminacion')
            ->where('estatus', 'pendiente')
            ->update([
                'estatus'      => 'rechazado',
                'atendido_por' => auth()->user()->id_usuario,
                'atendido_en'  => now(),
            ]);

        return response()->json(['ok' => true]);
    }

    private function notificarPersonalClinico(string $tipo, string $titulo, string $descripcion): void
    {
        $uuids = \Illuminate\Support\Facades\DB::table('personal')
            ->whereIn('rol_clave', self::$rolesTer)
            ->pluck('id_usuario');

        foreach ($uuids as $uuid) {
            NotificacionJefe::create([
                'tipo'                  => $tipo,
                'titulo'                => $titulo,
                'descripcion'           => $descripcion,
                'para_rol'              => 'terapeuta',
                'solicitado_por'        => $uuid,
                'estatus'               => 'informativo',
                'leido_por_solicitante' => false,
            ]);
        }
    }

    private function toFcEvent(ActividadCalendario $act, string $date): array
    {
        return [
            'id'    => "{$act->tipo_evento}_{$act->id}_{$date}",
            'title' => $act->titulo,
            'start' => "{$date}T{$act->hora_inicio}",
            'end'   => "{$date}T{$act->hora_fin}",
            'color' => $act->color,
            'extendedProps' => [
                'actividadId' => $act->id,
                'tipo_sesion' => $act->tipo_sesion,
                'tipo_evento' => $act->tipo_evento,
                'descripcion' => $act->descripcion,
            ],
        ];
    }
}