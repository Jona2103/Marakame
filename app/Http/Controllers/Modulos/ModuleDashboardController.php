<?php

namespace App\Http\Controllers\Modulos;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Models\Cita;
use App\Models\CitaStatus;
use App\Models\Patient;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;


class ModuleDashboardController extends Controller
{
    public function ads(): View
    {
        $now           = Carbon::now();
        $startOfMonth  = $now->copy()->startOfMonth();
        $endOfMonth    = $now->copy()->endOfMonth();
        $today         = $now->toDateString();

        $ingresosMes = Admission::whereBetween('admission_date', [$startOfMonth, $endOfMonth])->count();
        $egresosMes  = Admission::whereNotNull('discharge_date')
            ->whereBetween('discharge_date', [$startOfMonth, $endOfMonth])
            ->count();

        $activeAdmissions  = Admission::active()->count();
        $totalCamas        = 24; // Dtox(4) + Unidad 1 ♂(12) + Unidad 2 ♀(8)
        $camasDisponibles  = max(0, $totalCamas - $activeAdmissions);
        $ocupacion         = $totalCamas > 0
            ? (int) round(($activeAdmissions / $totalCamas) * 100)
            : 0;

        $citasHoy    = Cita::whereDate('fecha_hora', $today)
            ->where('status', CitaStatus::AGENDADA)
            ->count();
        $proximaCita = Cita::whereDate('fecha_hora', $today)
            ->where('status', CitaStatus::AGENDADA)
            ->where('fecha_hora', '>', $now)
            ->orderBy('fecha_hora')
            ->first();
        $proximaCitaLabel = null;
        if ($proximaCita) {
            $tipos = is_array($proximaCita->tipo) ? $proximaCita->tipo : [$proximaCita->tipo];
            $tipos = array_filter($tipos);
            $primerTipo = $tipos[0] ?? 'Cita';
            $tipoLabel  = ucfirst(str_replace('_', ' ', $primerTipo));
            $proximaCitaLabel = $proximaCita->fecha_hora->format('H:i') . ' · ' . $tipoLabel;
        }

        $voluntarios    = Admission::where('admission_type', 'voluntary')
            ->whereBetween('admission_date', [$startOfMonth, $endOfMonth])->count();
        $intervenciones = Admission::where('admission_type', 'involuntary')
            ->whereBetween('admission_date', [$startOfMonth, $endOfMonth])->count();
        $referidos      = Admission::where('admission_type', 'judicial')
            ->whereBetween('admission_date', [$startOfMonth, $endOfMonth])->count();

        // Per-unit occupancy from bed_number string
        $allActiveBeds = Admission::active()->pluck('bed_number');
        $dtoxCount = $allActiveBeds->filter(fn($b) => str_contains(strtolower((string)$b), 'dtox') || str_contains(strtolower((string)$b), 'd-'))->count();
        $u2Count   = $allActiveBeds->filter(fn($b) => str_contains(strtolower((string)$b), 'u2') || str_contains(strtolower((string)$b), '2-'))->count();
        $u1Count   = $activeAdmissions - $dtoxCount - $u2Count;

        // Weekly citas for visits chart (Mon–Sun of current week)
        $weekStart = $now->copy()->startOfWeek(Carbon::MONDAY);
        $dows      = ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'];
        $visitsData = [];
        for ($i = 0; $i < 7; $i++) {
            $day    = $weekStart->copy()->addDays($i);
            $dayStr = $day->toDateString();
            $visitsData[] = [
                'dow'   => $dows[$i],
                'am'    => Cita::whereDate('fecha_hora', $dayStr)->whereTime('fecha_hora', '<', '14:00:00')->count(),
                'pm'    => Cita::whereDate('fecha_hora', $dayStr)->whereTime('fecha_hora', '>=', '14:00:00')->count(),
                'today' => $dayStr === $today,
            ];
        }

        $expedientesAbiertos = $activeAdmissions;
        $prediagnosticos     = Patient::whereIn('status', ['lead', 'scheduled'])->count();

        $kpis = [
            'neto'                  => $ingresosMes - $egresosMes,
            'ingresos'              => $ingresosMes,
            'egresos'               => $egresosMes,
            'citas_hoy'             => $citasHoy,
            'proxima_cita'          => $proximaCitaLabel,
            'voluntarios'           => $voluntarios,
            'referidos'             => $referidos,
            'intervenciones'        => $intervenciones,
            'ocupacion'             => $ocupacion,
            'camas_ocupadas'        => $activeAdmissions,
            'camas_disponibles'     => $camasDisponibles,
            'camas_total'           => $totalCamas,
            'total_ingresos'        => $activeAdmissions,
            'dtox_ocupadas'         => $dtoxCount,
            'dtox_total'            => 4,
            'u1_ocupadas'           => $u1Count,
            'u1_total'              => 12,
            'u2_ocupadas'           => $u2Count,
            'u2_total'              => 8,
            'expedientes_abiertos'  => $expedientesAbiertos,
            'prediagnosticos'       => $prediagnosticos,
        ];

        $colors   = ['c1', 'c2', 'c3', 'c4', 'c5', 'c6'];
        $tipoMap  = ['voluntary' => 'voluntario', 'involuntary' => 'intervencion', 'judicial' => 'referido'];

        $ingresos = Admission::with('patient')
            ->active()
            ->orderByDesc('admission_date')
            ->limit(6)
            ->get()
            ->map(function (Admission $adm, int $i) use ($colors, $tipoMap) {
                $p        = $adm->patient;
                $first    = $p?->first_name ?? '?';
                $last     = $p?->last_name  ?? '?';
                $initials = strtoupper(substr($last, 0, 1) . substr($first, 0, 1));
                $bed      = $adm->bed_number ?? '—';
                $bedLower = strtolower($bed);
                $isDtox   = str_contains($bedLower, 'dtox') || str_contains($bedLower, 'd-');
                if ($isDtox) {
                    $unidad = 'Desintoxicación';
                } elseif (str_contains($bedLower, 'u2') || str_contains($bedLower, '2-')) {
                    $unidad = 'Unidad 2 ♀';
                } else {
                    $unidad = 'Unidad 1 ♂';
                }

                return [
                    'color'     => $colors[$i % 6],
                    'init'      => $initials,
                    'name'      => "{$first} {$last}",
                    'id'        => $p?->folio ?? ('MK-' . $adm->id),
                    'age'       => $p?->age ?? '—',
                    'referente' => ucfirst($tipoMap[$adm->admission_type] ?? $adm->admission_type),
                    'unidad'    => $unidad,
                    'cama'      => $bed,
                    'tipo'      => $tipoMap[$adm->admission_type] ?? 'voluntario',
                    'estado'    => $isDtox ? 'dtox' : 'activo',
                    'fecha'     => Carbon::parse($adm->admission_date)->isoFormat('D MMM YYYY'),
                ];
            })
            ->values()
            ->toArray();

        $actividadReciente = collect()
            ->merge(
                Admission::with('patient')
                    ->orderByDesc('created_at')
                    ->limit(6)
                    ->get()
                    ->map(fn (Admission $a) => [
                        'dot'  => 'success',
                        'icon' => 'fa-user-plus',
                        'text' => 'Ingreso registrado',
                        'bold' => $a->patient?->full_name,
                        'meta' => ($a->patient?->folio ?? ('MK-' . $a->id)) . ' · Admisiones',
                        'time' => $a->created_at,
                    ])
            )
            ->merge(
                Cita::orderByDesc('created_at')
                    ->limit(6)
                    ->get()
                    ->map(fn (Cita $c) => [
                        'dot'  => 'primary',
                        'icon' => 'fa-calendar-check',
                        'text' => 'Cita agendada',
                        'bold' => null,
                        'meta' => Carbon::parse($c->fecha_hora)->isoFormat('D MMM · H:mm') . ' · Admisiones',
                        'time' => $c->created_at,
                    ])
            )
            ->sortByDesc('time')
            ->take(5)
            ->values();

        return view('modulos.ads.dashboard', compact('kpis', 'ingresos', 'visitsData', 'actividadReciente'));
    }

    public function cli(): View
    {
        $now = Carbon::now();
        $rolesTerapeuticos = ['coterapeuta', 'terapeuta_grupo', 'terapeuta_post', 'consejero_asignado'];
        $rolClave = auth()->user()?->personal?->rol_clave ?? '';

        if (in_array($rolClave, $rolesTerapeuticos)) {
            $uuid = auth()->user()->id_usuario;

            $total      = \App\Models\Requisicion::where('creado_por', $uuid)->count();
            $pendientes = \App\Models\Requisicion::where('creado_por', $uuid)->where('estatus', 'pendiente_jefe')->count();
            $aprobadas  = \App\Models\Requisicion::where('creado_por', $uuid)->where('estatus', 'aprobada')->count();

            // Responses from jefe (approved/rejected) + broadcast sesion_eliminada (informativo)
            $respuestas = \App\Models\NotificacionJefe::with('atendidoPor')
                ->where('solicitado_por', $uuid)
                ->where('leido_por_solicitante', false)
                ->where(function ($q) {
                    $q->whereIn('estatus', ['aprobado', 'rechazado'])
                      ->orWhere(function ($q2) {
                          $q2->where('estatus', 'informativo')
                             ->where('tipo', 'sesion_eliminada');
                      });
                })
                ->orderByDesc('created_at')
                ->get();

            // Session requests still awaiting jefe decision
            $sesionesPendientes = \App\Models\NotificacionJefe::where('solicitado_por', $uuid)
                ->where('estatus', 'pendiente')
                ->orderByDesc('created_at')
                ->get();

            // Agenda events for mini-calendar
            $hoyStr    = $now->toDateString();
            $anioHome  = $now->year;
            $mesHome   = $now->month;
            $inicioMes = $now->copy()->startOfMonth();
            $finMes    = $now->copy()->endOfMonth();

            $actividadesHome = \App\Models\ActividadCalendario::where('activo', true)
                ->where('estatus', 'aprobada')->get();

            $eventosHome = [];
            $miUuid = auth()->user()->id_usuario;

            foreach ($actividadesHome as $act) {
                if ($act->tipo_evento === 'recurrente') {
                    $cursor = $inicioMes->copy();
                    while ($cursor->lte($finMes)) {
                        if ($cursor->isoWeekday() === $act->dia_semana) {
                            $eventosHome[] = [
                                'id'          => "act_{$act->id}_{$cursor->toDateString()}",
                                'actividadId' => $act->id,
                                'creadoPor'   => $act->creado_por,
                                'tipoEvento'  => $act->tipo_evento,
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
                            'actividadId' => $act->id,
                            'creadoPor'   => $act->creado_por,
                            'tipoEvento'  => $act->tipo_evento,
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

            return view('modulos.cli.ter.home', compact(
                'total', 'pendientes', 'aprobadas',
                'respuestas', 'sesionesPendientes',
                'eventosHomeJson', 'hoyStr', 'anioHome', 'mesHome', 'miUuid'
            ));
        }

        $rolesTerapeuticos = ['consejero_asignado', 'coterapeuta', 'terapeuta_post', 'terapeuta_grupo'];

        $pacientesHoy    = DB::table('EXPEDIENTE')->whereDate('FECHA_APERTURA', today())->count();
        $enConsulta      = DB::table('EXPEDIENTE')->where('STATUS_ATENCION', 'en_sesion')->count();
        $totalTerapeutas = DB::table('personal')->whereIn('rol_clave', $rolesTerapeuticos)->count();

        $avisos = \App\Models\NotificacionJefe::with('solicitadoPor')
            ->where('para_rol', 'jefe_clinico')
            ->whereIn('estatus', ['pendiente'])
            ->orderByRaw("FIELD(tipo, 'solicitud_eliminacion', 'sesion_individual') DESC")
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
                            'actividadId' => $act->id,
                            'creadoPor'   => $act->creado_por,
                            'tipoEvento'  => $act->tipo_evento,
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
                        'actividadId' => $act->id,
                        'creadoPor'   => $act->creado_por,
                        'tipoEvento'  => $act->tipo_evento,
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
            'pacientesHoy', 'enConsulta', 'totalTerapeutas', 'avisos',
            'eventosHomeJson', 'hoyStr', 'anioHome', 'mesHome'
        ));
    }

    public function med(): View
    {
        $avisosPendientes = DB::table('avisos')
            ->where('tipo', 'valoracion_medica')
            ->where('status', 'pendiente')
            ->count();

        $links = [
            ['label' => 'Avisos médicos',    'route' => 'MED.AvisosMedicos.index',         'icon' => 'fa-bell',         'badge' => $avisosPendientes],
            ['label' => 'Signos vitales',    'route' => 'MED.SignosVitales.index',          'icon' => 'fa-heart-pulse'],
            ['label' => 'Valoración médica', 'route' => 'MED.ValoracionMedica.index',       'icon' => 'fa-stethoscope'],
            ['label' => 'Historia clínica',  'route' => 'MED.HistoriaClinica.index',        'icon' => 'fa-file-medical'],
            ['label' => 'Nota de evolución', 'route' => 'MED.NotaEvolucion.index',          'icon' => 'fa-notes-medical'],
            ['label' => 'Inventario Médico', 'route' => 'MED.InventarioMedico.index',       'icon' => 'fa-medkit'],
            ['label' => 'Medicamentos',      'route' => 'MED.MedicamentoControlado.index',  'icon' => 'fa-pills'],
            ['label' => 'Referencias',       'route' => 'MED.ReferenciaMedica.index',       'icon' => 'fa-share-square'],
            ['label' => 'Atención personal', 'route' => 'MED.AtencionPersonal.index',       'icon' => 'fa-user-nurse'],
        ];

        $rolClave = DB::table('personal')
            ->join('usuarios', 'personal.id_usuario', '=', 'usuarios.id_usuario')
            ->where('usuarios.correo', auth()->user()->email)
            ->value('personal.rol_clave');

        $esJefeMedico = $rolClave === 'jefe_medico';

        return view('modulos.med.home', compact('links', 'esJefeMedico'));
    }

    public function adm(): View
    {
        return $this->renderModule(
            module: 'ADM',
            title: 'Administración',
            description: 'Finanzas, compras, almacén, nómina y recursos humanos.',
            links: [
                ['label' => 'Recibos',                'route' => 'ADM.Recibos.index',                'icon' => 'fa-file-invoice-dollar'],
                ['label' => 'Facturas Globales',      'route' => 'ADM.FacturasGlobales.index',       'icon' => 'fa-file-alt'],
                ['label' => 'Requisiciones',          'route' => 'Requisiciones.index',              'icon' => 'fa-clipboard-list'],
                ['label' => 'Órdenes de Compra',      'route' => 'ADM.OrdenesCompra.index',          'icon' => 'fa-shopping-cart'],
                ['label' => 'Recepciones Almacén',    'route' => 'ADM.RecepcionesAlmacen.index',     'icon' => 'fa-boxes'],
                ['label' => 'Inventario',             'route' => 'ADM.Inventario.index',             'icon' => 'fa-warehouse'],
                ['label' => 'Transferencias',         'route' => 'ADM.TransferenciasBancarias.index','icon' => 'fa-money-bill-transfer'],
                ['label' => 'Nómina',                 'route' => 'ADM.Nomina.index',                 'icon' => 'fa-users'],
                ['label' => 'Personal',               'route' => 'ADM.Personal.index',               'icon' => 'fa-id-badge'],
                ['label' => 'Proveedores',            'route' => 'ADM.Proveedores.index',            'icon' => 'fa-truck'],
            ],
        );
    }



    private function renderModule(string $module, string $title, string $description, array $links): View
    {
        return view('modulos.module-dashboard', compact('module', 'title', 'description', 'links'));
    }
}
