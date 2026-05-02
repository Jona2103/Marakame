<?php

namespace App\Http\Controllers\Modulos;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class ModuleDashboardController extends Controller
{
    public function ads(): View
    {
        return $this->renderModule(
            module: 'ADS',
            title: 'Admisiones',
            description: 'Gestión de pacientes, ingresos y seguimiento administrativo.',
            links: [
                ['label' => 'Pacientes', 'route' => 'ADS.Pacientes.index', 'icon' => 'fa-user-injured'],
                ['label' => 'Admisiones', 'route' => 'ADS.Admisiones.index', 'icon' => 'fa-door-open'],
                ['label' => 'Nuevo paciente', 'route' => 'ADS.Pacientes.create', 'icon' => 'fa-user-plus'],
            ],
        );
    }

    public function cli(): View
    {
        $now = Carbon::now();
        $rolesTerapeuticos = ['coterapeuta', 'terapeuta_grupo', 'terapeuta_post', 'consejero_asignado'];
        $rolClave = auth()->user()?->personal?->rol_clave ?? '';

        if (in_array($rolClave, $rolesTerapeuticos)) {
            $uuid      = auth()->user()->id_usuario;
            $total     = \App\Models\Requisicion::where('creado_por', $uuid)->count();
            $pendientes = \App\Models\Requisicion::where('creado_por', $uuid)
                ->where('estatus', 'pendiente_jefe')->count();
            $aprobadas  = \App\Models\Requisicion::where('creado_por', $uuid)
                ->where('estatus', 'aprobada')->count();
            return view('modulos.cli.ter.home', compact('total', 'pendientes', 'aprobadas'));
        }

        $base = fn() => DB::table('EXPEDIENTE')
            ->join('pacientes', 'EXPEDIENTE.ID_PACIENTE_FK', '=', 'pacientes.id_paciente')
            ->join('aspirante', 'pacientes.id_aspirante',    '=', 'aspirante.id_aspirante')
            ->join('persona',   'aspirante.id_persona',      '=', 'persona.id_persona');

        $pacientesHoy     = DB::table('EXPEDIENTE')->whereDate('FECHA_APERTURA', today())->count();
        $enConsulta       = DB::table('EXPEDIENTE')->where('STATUS_ATENCION', 'en_sesion')->count();
        $esperando        = DB::table('EXPEDIENTE')->where('STATUS_ATENCION', 'en_espera')->count();
        $rolesTerapeuticos = ['consejero_asignado', 'coterapeuta', 'terapeuta_post', 'terapeuta_grupo'];

        $totalTerapeutas  = DB::table('personal')->whereIn('rol_clave', $rolesTerapeuticos)->count();

        $todoPersonal = DB::table('personal')
            ->select('id', 'nombre', 'apellido', 'rol_clave')
            ->whereIn('rol_clave', $rolesTerapeuticos)
            ->orderBy('nombre')
            ->get();

        $pacientesLista = $base()
            ->whereIn('EXPEDIENTE.STATUS_ATENCION', ['en_espera', 'en_sesion', 'completado'])
            ->select(
                'EXPEDIENTE.UUID as id',
                'EXPEDIENTE.FECHA_APERTURA as fecha_apertura',
                'persona.nombre as nombre',
                'pacientes.id_paciente as clave',
                'EXPEDIENTE.STATUS_ATENCION as estado_slug'
            )
            ->orderByRaw("FIELD(EXPEDIENTE.STATUS_ATENCION, 'en_espera', 'en_sesion', 'completado')")
            ->get()
            ->map(function ($p) {
                $words    = preg_split('/\s+/', trim((string) $p->nombre));
                $iniciales = implode('', array_map(
                    fn($w) => mb_strtoupper(mb_substr($w, 0, 1)),
                    array_slice($words, 0, 2)
                ));
                $diasTratamiento = null;
                if ($p->fecha_apertura) {
                    $diasTratamiento = max(1, (int) Carbon::parse($p->fecha_apertura)->startOfDay()->diffInDays(now()->startOfDay()) + 1);
                }
                $fase = match(true) {
                    !$diasTratamiento        => null,
                    $diasTratamiento <= 5    => 1,
                    $diasTratamiento <= 10   => 2,
                    $diasTratamiento <= 20   => 3,
                    $diasTratamiento <= 28   => 4,
                    default                  => 5,
                };
                return [
                    'id'               => $p->id,
                    'nombre'           => $p->nombre,
                    'iniciales'        => $iniciales ?: 'XX',
                    'clave'            => 'EXP-' . strtoupper(substr($p->clave, 0, 8)),
                    'estado_slug'      => $p->estado_slug,
                    'dias_tratamiento' => $diasTratamiento,
                    'fase'             => $fase,
                ];
            });

        // Most-recent therapist assignment per expediente
        $expedienteIds = $pacientesLista->pluck('id')->toArray();
        $terapeutasAsignados = collect();
        if (!empty($expedienteIds)) {
            $terapeutasAsignados = DB::table('SESION')
                ->join('personal', 'SESION.ID_PERSONAL', '=', 'personal.id')
                ->whereIn('SESION.ID_EXPEDIENTE', $expedienteIds)
                ->where('SESION.TIPO_SESION', 'Asignación Terapéutica')
                ->select(
                    'SESION.ID_EXPEDIENTE',
                    'personal.id as personal_id',
                    'personal.nombre',
                    'personal.apellido'
                )
                ->orderByDesc('SESION.FECHA')
                ->get()
                ->unique('ID_EXPEDIENTE')
                ->keyBy('ID_EXPEDIENTE');
        }

        $avisos = \App\Models\NotificacionJefe::with('solicitadoPor')
            ->where('para_rol', 'jefe_clinico')
            ->where('estatus', 'pendiente')
            ->orderByDesc('created_at')
            ->get();

        // Events for the read-only home agenda
        $hoyStr    = $now->toDateString();
        $anioHome  = $now->year;
        $mesHome   = $now->month;
        $inicioMes = $now->copy()->startOfMonth();
        $finMes    = $now->copy()->endOfMonth();

        $actividadesHome = \App\Models\ActividadCalendario::where('activo', true)
            ->where('estatus', 'aprobada')->get();

        $eventosHome = [];
        foreach ($actividadesHome as $act) {
            if ($act->tipo_evento === 'recurrente') {
                $cursor = $inicioMes->copy();
                while ($cursor->lte($finMes)) {
                    if ($cursor->isoWeekday() === $act->dia_semana) {
                        $eventosHome[] = [
                            'id'          => "act_{$act->id}_{$cursor->toDateString()}",
                            'fecha'       => $cursor->toDateString(),
                            'titulo'      => $act->titulo,
                            'tipo_sesion' => $act->tipo_sesion,
                            'hora_inicio' => substr($act->hora_inicio, 0, 5),
                            'hora_fin'    => substr($act->hora_fin, 0, 5),
                            'color'       => $act->color,
                        ];
                    }
                    $cursor->addDay();
                }
            } else {
                if ($act->fecha && $act->fecha->between($inicioMes, $finMes)) {
                    $eventosHome[] = [
                        'id'          => "act_{$act->id}_{$act->fecha->toDateString()}",
                        'fecha'       => $act->fecha->toDateString(),
                        'titulo'      => $act->titulo,
                        'tipo_sesion' => $act->tipo_sesion,
                        'hora_inicio' => substr($act->hora_inicio, 0, 5),
                        'hora_fin'    => substr($act->hora_fin, 0, 5),
                        'color'       => $act->color,
                    ];
                }
            }
        }
        $eventosHomeJson = json_encode(array_values($eventosHome));

        return view('modulos.cli.home', compact(
            'pacientesHoy', 'enConsulta', 'esperando', 'totalTerapeutas',
            'pacientesLista', 'todoPersonal', 'terapeutasAsignados', 'avisos',
            'eventosHomeJson', 'hoyStr', 'anioHome', 'mesHome'
        ));
    }

    public function med(): View
    {
        return $this->renderModule(
            module: 'MED',
            title: 'Médico',
            description: 'Monitoreo clínico y captura de signos vitales.',
            links: [
                ['label' => 'Signos vitales', 'route' => 'MED.SignosVitales.index', 'icon' => 'fa-heart-pulse'],
            ],
        );
    }

    public function adm(): View
    {
        return $this->renderModule(
            module: 'ADM',
            title: 'Finanzas',
            description: 'Control de recibos y pendientes administrativos.',
            links: [
                ['label' => 'Recibos', 'route' => 'ADM.Recibos.index', 'icon' => 'fa-file-invoice-dollar'],
            ],
        );
    }

    public function dir(): View
    {
        return $this->renderModule(
            module: 'DIR',
            title: 'Dirección',
            description: 'Administración de usuarios y supervisión operativa.',
            links: [
                ['label' => 'Usuarios', 'route' => 'DIR.Usuarios.index', 'icon' => 'fa-users-gear'],
            ],
        );
    }

    private function renderModule(string $module, string $title, string $description, array $links): View
    {
        return view('modulos.module-dashboard', compact('module', 'title', 'description', 'links'));
    }
}
