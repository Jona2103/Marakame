<?php

namespace App\Http\Controllers\Modulos\CLI;

use App\Http\Controllers\Controller;
use App\Models\ActividadCalendario;
use App\Models\NotificacionJefe;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AgendaController extends Controller
{
    private static array $rolesTer = [
        'coterapeuta', 'terapeuta_grupo', 'terapeuta_post', 'consejero_asignado',
    ];

    public function index(Request $request): View
    {
        $rolClave    = auth()->user()->personal?->rol_clave ?? '';
        $esJefe      = $rolClave === 'jefe_clinico';
        $esTerapeuta = in_array($rolClave, self::$rolesTer);

        $now  = Carbon::now();
        $anio = (int) $request->query('anio', $now->year);
        $mes  = (int) $request->query('mes',  $now->month);
        $hoy  = $now->toDateString();

        $inicioMes = Carbon::createFromDate($anio, $mes, 1)->startOfDay();
        $finMes    = $inicioMes->copy()->endOfMonth()->endOfDay();

        $actividades = ActividadCalendario::where('activo', true)
            ->where('estatus', 'aprobada')
            ->get();

        $eventos = [];
        foreach ($actividades as $act) {
            if ($act->tipo_evento === 'recurrente') {
                $cursor = $inicioMes->copy();
                while ($cursor->lte($finMes)) {
                    if ($cursor->isoWeekday() === $act->dia_semana) {
                        $eventos[] = $this->toEvent($act, $cursor->toDateString());
                    }
                    $cursor->addDay();
                }
            } else {
                if ($act->fecha && $act->fecha->between($inicioMes, $finMes)) {
                    $eventos[] = $this->toEvent($act, $act->fecha->toDateString());
                }
            }
        }

        $pendientes = NotificacionJefe::with('solicitadoPor')
            ->where('para_rol', 'jefe_clinico')
            ->where('estatus', 'pendiente')
            ->orderByDesc('created_at')
            ->get()
            ->map(function (NotificacionJefe $n) {
                $act = $n->referencia_id ? ActividadCalendario::find($n->referencia_id) : null;
                return [
                    'id'           => $n->id,
                    'tipo'         => $n->tipo,
                    'titulo'       => $n->titulo,
                    'descripcion'  => $n->descripcion,
                    'solicitante'  => $n->solicitadoPor?->name ?? 'Terapeuta',
                    'hace'         => $n->created_at->diffForHumans(),
                    'referenciaId' => $n->referencia_id,
                    'actFecha'     => $act?->fecha?->isoFormat('dddd D [de] MMMM'),
                    'actHoraIni'   => $act ? substr($act->hora_inicio, 0, 5) : null,
                    'actHoraFin'   => $act ? substr($act->hora_fin, 0, 5) : null,
                ];
            });

        $eventosHoy = collect($eventos)->filter(fn($e) => $e['fecha'] === $hoy)->count();

        $kpis = [
            'eventos_hoy' => $eventosHoy,
            'total_mes'   => count($eventos),
            'pendientes'  => $pendientes->count(),
        ];

        return view('modulos.cli.agenda.index', [
            'eventosJson'    => json_encode(array_values($eventos)),
            'pendientesJson' => json_encode($pendientes->values()->toArray()),
            'kpis'           => $kpis,
            'hoy'            => $hoy,
            'anio'           => $anio,
            'mes'            => $mes,
            'esJefe'         => $esJefe,
            'esTerapeuta'    => $esTerapeuta,
        ]);
    }

    private function toEvent(ActividadCalendario $act, string $date): array
    {
        return [
            'id'          => "act_{$act->id}_{$date}",
            'actividadId' => $act->id,
            'fecha'       => $date,
            'titulo'      => $act->titulo,
            'descripcion' => $act->descripcion,
            'tipo_sesion' => $act->tipo_sesion,
            'tipo_evento' => $act->tipo_evento,
            'hora_inicio' => substr($act->hora_inicio, 0, 5),
            'hora_fin'    => substr($act->hora_fin, 0, 5),
            'color'       => $act->color,
        ];
    }
}