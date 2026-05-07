<?php

namespace App\Http\Controllers\Modulos\ADS;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Modulos\ADS\AdmisionController;
use App\Models\Cita;
use App\Models\CitaBitacora;
use App\Models\CitaStatus;
use App\Models\VisitaSinCita;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CitasController extends Controller
{
    private const TIPOS_VALIDOS = [
        'valoracion_primera_vez',
        'valoracion_psicologica',
        'estudio_socioeconomico',
        'cita_ingreso',
    ];

    private const ACCION_POR_STATUS = [
        CitaStatus::AGENDADA     => 'reagendada',
        CitaStatus::TERMINADA    => 'atendida',
        CitaStatus::CANCELADA    => 'cancelada',
        CitaStatus::REPROGRAMADA => 'reprogramada',
        CitaStatus::NO_ASISTIO   => 'no_asistio',
    ];

    public function index(Request $request)
    {
        $hoy  = Carbon::today();
        $anio = (int) $request->get('anio', $hoy->year);
        $mes  = (int) $request->get('mes',  $hoy->month);

        $inicio = Carbon::create($anio, $mes, 1)->startOfMonth();
        $fin    = $inicio->copy()->endOfMonth();

        $citas = Cita::with(['paciente', 'profesional', 'estatus', 'bitacora.usuario.personal'])
            ->whereBetween('fecha_hora', [$inicio, $fin])
            ->orderBy('fecha_hora')
            ->get();

        $labelMap = CitaStatus::labelMap();

        $citasData = $citas->map(function (Cita $c) use ($labelMap) {
            $prof = $c->profesional;
            $initiales = $prof
                ? collect(explode(' ', $prof->name))->take(2)->map(fn($w) => strtoupper($w[0]))->implode('')
                : 'NS';

            $endTime = $c->hora_fin
                ? $c->hora_fin
                : Carbon::parse($c->fecha_hora)->addMinutes(120)->format('H:i');

            return [
                'id'                => $c->id_cita,
                'fecha'             => $c->fecha,
                'start'             => $c->hora_inicio,
                'end'               => $endTime,
                'tipo'              => $c->tipo ?? [],
                'status'            => $labelMap[$c->status] ?? 'agendada',
                'paciente'          => $c->nombre_de,
                'patientId'         => $c->id_paciente ?? '',
                'aspiranteId'       => $c->id_aspirante ?? '',
                'profesional'       => $prof ? $prof->name : 'Sin asignar',
                'profIni'           => $initiales,
                'telefonoAspirante' => $c->telefono_aspirante ?? '',
                'telefonoAval'      => $c->telefono_aval ?? '',
                'bitacora'          => $c->bitacora->map(fn($b) => [
                    'accion'  => $b->accion,
                    'usuario' => $b->usuario?->name ?? 'Sistema',
                    'fecha'   => $b->created_at?->format('d/m/Y') ?? '',
                    'hora'    => $b->created_at?->format('H:i') ?? '',
                    'notas'   => $b->notas,
                ])->values()->toArray(),
            ];
        })->values()->toArray();

        // Walk-in visits for the entire month (to show count dots on calendar)
        $visitas = VisitaSinCita::with('registradoPor')
            ->whereBetween('fecha', [$inicio->toDateString(), $fin->toDateString()])
            ->orderBy('hora_llegada')
            ->get();

        $visitasData = $visitas->map(fn(VisitaSinCita $v) => [
            'id'                 => $v->id_visita,
            'tipo'               => $v->tipo,
            'fecha'              => $v->fecha->toDateString(),
            'horaLlegada'        => $v->hora_llegada,
            'horaSalida'         => $v->hora_salida ?? '',
            'nombre'             => $v->nombre ?? $v->nombre_responsable ?? '',
            'telefonoAspirante'  => $v->telefono_aspirante ?? '',
            'telefonoAval'       => $v->telefono_aval ?? '',
            'aspiranteId'        => $v->id_aspirante ?? '',
            'institucion'        => $v->institucion ?? '',
            'nombreResponsable'  => $v->nombre_responsable ?? '',
            'numVisitantes'      => $v->num_visitantes ?? 1,
            'motivo'             => $v->motivo ?? '',
            'notas'              => $v->notas ?? '',
            'registradoPor'      => $v->registradoPor?->name ?? '',
        ])->values()->toArray();

        $rolClave    = auth()->user()?->personal?->rol_clave ?? '';
        $statsAccess = config("roles.roles.{$rolClave}.modules.statistics", 'none');
        $esJefe      = in_array($statsAccess, ['full', 'read']);

        $viewData = [
            'citasJson'   => json_encode($citasData),
            'visitasJson' => json_encode($visitasData),
            'hoy'         => $hoy->toDateString(),
            'anio'        => $anio,
            'mes'         => $mes,
        ];

        if ($esJefe) {
            $viewData['kpis'] = $this->calcKpis($hoy, $citas, $labelMap, $visitas);
        }

        $vista = $esJefe ? 'modulos.ads.citas.jefe' : 'modulos.ads.citas.index';

        return view($vista, $viewData);
    }

    private function calcKpis(Carbon $hoy, $citas, array $labelMap, $visitas): array
    {
        $semanaIni = $hoy->copy()->startOfWeek(Carbon::MONDAY)->toDateString();
        $semanaFin = $hoy->copy()->endOfWeek(Carbon::SUNDAY)->toDateString();

        $citasHoy    = $citas->filter(fn($c) => $c->fecha === $hoy->toDateString());
        $citasSemana = $citas->filter(fn($c) => $c->fecha >= $semanaIni && $c->fecha <= $semanaFin);

        $atendidas  = $citasHoy->filter(fn($c) => ($labelMap[$c->status] ?? '') === 'terminada')->count();
        $pendientes = $citasSemana->filter(fn($c) => ($labelMap[$c->status] ?? '') === 'agendada')->count();

        $minOcupados = $citasHoy
            ->filter(fn($c) => ($labelMap[$c->status] ?? '') !== 'cancelada')
            ->sum(fn($c) => 120);

        $totalMin = 11 * 60;
        $ocupacion = $totalMin > 0 ? round(($minOcupados / $totalMin) * 100) : 0;

        $visitasHoy = $visitas->filter(fn($v) => $v->fecha->toDateString() === $hoy->toDateString())->count();

        return [
            'hoy'        => $citasHoy->count(),
            'atendidas'  => $atendidas,
            'pendientes' => $pendientes,
            'ocupacion'  => $ocupacion,
            'visitasHoy' => $visitasHoy,
        ];
    }

    // Etapa a la que avanza el aspirante cuando se agenda este tipo de cita
    private const TIPO_ETAPA = [
        'valoracion_primera_vez' => 2,
        'valoracion_psicologica' => 3,
        'estudio_socioeconomico' => 4,
        'cita_ingreso'           => 6,
    ];

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre_de'           => 'required|string|max:255',
            'id_aspirante'        => 'nullable|string|uuid',
            'tipo'                => 'required|array|min:1',
            'tipo.*'              => 'required|string|in:' . implode(',', self::TIPOS_VALIDOS),
            'id_paciente'         => 'nullable|string|uuid',
            'fecha_hora'          => 'required|date|after_or_equal:today',
            'hora_inicio'         => 'required|date_format:H:i',
            'id_profesional'      => 'nullable|exists:users,id',
            'telefono_aspirante'  => 'nullable|string|max:20',
            'telefono_aval'       => 'nullable|string|max:20',
        ], [
            'fecha_hora.after_or_equal' => 'No se pueden agendar citas en fechas anteriores al día de hoy.',
            'tipo.min'                  => 'Debe seleccionar al menos un tipo de cita.',
        ]);

        $horaInicio = $validated['hora_inicio'];
        $fechaHora  = Carbon::parse($validated['fecha_hora'] . ' ' . $horaInicio);
        $horaFin    = $fechaHora->copy()->addHours(2)->format('H:i');

        // Usar id_aspirante directo si se proporcionó; si no, resolver por nombre/teléfono
        if (!empty($validated['id_aspirante'])) {
            $aspRecord = DB::table('aspirante')->where('id_aspirante', $validated['id_aspirante'])->first();
            if (!$aspRecord) {
                return back()->withErrors(['id_aspirante' => 'El aspirante seleccionado no existe.'])->withInput();
            }

            // Validar que los tipos correspondan a etapas no superadas
            foreach ($validated['tipo'] as $tipo) {
                $etapaDelTipo = self::TIPO_ETAPA[$tipo] ?? 0;
                if ($etapaDelTipo > 0 && $etapaDelTipo <= $aspRecord->etapa) {
                    $tipoLabel = str_replace('_', ' ', ucfirst($tipo));
                    return back()
                        ->withErrors(['tipo' => "El tipo '{$tipoLabel}' ya fue completado (etapa {$etapaDelTipo}). El aspirante se encuentra en etapa {$aspRecord->etapa}."])
                        ->withInput();
                }
            }

            $idAspirante = $aspRecord->id_aspirante;
        } else {
            $idAspirante = $this->resolveAspirante(
                $validated['nombre_de'],
                $validated['telefono_aspirante'] ?? null
            );
        }

        $cita = Cita::create([
            'nombre_de'          => $validated['nombre_de'],
            'tipo'               => $validated['tipo'],
            'telefono_aspirante' => $validated['telefono_aspirante'] ?? null,
            'telefono_aval'      => $validated['telefono_aval'] ?? null,
            'id_paciente'        => $validated['id_paciente'] ?? null,
            'id_aspirante'       => $idAspirante,
            'fecha_hora'         => $fechaHora,
            'hora_fin'           => $horaFin,
            'id_profesional'     => $validated['id_profesional'] ?? null,
            'status'             => CitaStatus::AGENDADA,
        ]);

        CitaBitacora::create([
            'id_cita' => $cita->id_cita,
            'id_user' => Auth::id(),
            'accion'  => 'agendada',
        ]);

        // Auto-avanza aspirante a la etapa correspondiente al tipo de cita agendado
        if ($idAspirante) {
            $asp = DB::table('aspirante')->where('id_aspirante', $idAspirante)->first();
            if ($asp && !$asp->redireccionado) {
                $etapaDestino = 0;
                foreach ($validated['tipo'] as $tipo) {
                    $etapaDestino = max($etapaDestino, self::TIPO_ETAPA[$tipo] ?? 0);
                }
                if ($etapaDestino > 0 && $etapaDestino > $asp->etapa) {
                    DB::table('aspirante')
                        ->where('id_aspirante', $idAspirante)
                        ->update([
                            'etapa'                => $etapaDestino,
                            'etapa_actualizado_en' => now(),
                            'etapa_actualizado_por' => Auth::id(),
                            'updated_at'           => now(),
                        ]);
                    DB::table('etapa_bitacora')->insert([
                        'id_aspirante'   => $idAspirante,
                        'etapa_anterior' => $asp->etapa,
                        'etapa_nueva'    => $etapaDestino,
                        'redireccionado' => false,
                        'notas'          => 'Auto: cita agendada',
                        'id_user'        => Auth::id(),
                        'created_at'     => now(),
                    ]);

                    // Al agendar valoración inicial → notificar a médico Y clínico con fecha/hora de la cita
                    if ($etapaDestino === 2 && in_array('valoracion_primera_vez', $validated['tipo'])) {
                        $idLlamada = DB::table('registro_llamada')
                            ->where('id_aspirante', $idAspirante)
                            ->value('id_llamada');
                        $fechaHoraCita = $fechaHora->toDateTimeString();
                        $adm = new AdmisionController;
                        $adm->crearAvisoMedico($idAspirante, $idLlamada, $cita->id_cita, $fechaHoraCita);
                        $adm->crearAvisoClinico($idAspirante, $idLlamada, $cita->id_cita, $fechaHoraCita, 'valoracion_clinica');
                    }
                }
            }
        }

        return redirect()->route('ADS.Citas.index')
            ->with('success', 'Cita agendada correctamente.');
    }

    public function updateStatus(Request $request, string $cita)
    {
        $validated = $request->validate([
            'status' => 'required|integer|in:1,2,3,4,5',
        ]);

        $registro = Cita::findOrFail($cita);

        if ($registro->fecha < Carbon::today()->toDateString()) {
            return redirect()->route('ADS.Citas.index')
                ->with('error', 'No se pueden modificar citas con fecha anterior al día de hoy.');
        }

        if ((int) $validated['status'] === CitaStatus::TERMINADA) {
            $fechaHora = Carbon::parse($registro->fecha_hora);
            if ($fechaHora->isFuture()) {
                return redirect()->route('ADS.Citas.index')
                    ->with('error', 'No se puede marcar como asistida una cita que aún no ha llegado a su hora.');
            }
        }

        $registro->update(['status' => $validated['status']]);

        CitaBitacora::create([
            'id_cita' => $registro->id_cita,
            'id_user' => Auth::id(),
            'accion'  => self::ACCION_POR_STATUS[$validated['status']] ?? 'modificada',
        ]);

        // Cuando la cita de valoración inicial es marcada como asistida:
        // los avisos pasan a "en_espera" y el aspirante avanza a etapa 3
        if (
            (int) $validated['status'] === CitaStatus::TERMINADA &&
            $registro->id_aspirante &&
            is_array($registro->tipo) &&
            in_array('valoracion_primera_vez', $registro->tipo)
        ) {
            DB::table('avisos')
                ->where('id_cita', $registro->id_cita)
                ->whereIn('tipo', ['valoracion_medica', 'valoracion_clinica'])
                ->where('status', 'pendiente')
                ->update(['status' => 'en_espera', 'updated_at' => now()]);

            $asp = DB::table('aspirante')
                ->where('id_aspirante', $registro->id_aspirante)
                ->first();

            if ($asp && !$asp->redireccionado && (int) $asp->etapa === 2) {
                DB::table('aspirante')
                    ->where('id_aspirante', $asp->id_aspirante)
                    ->update([
                        'etapa'                => 3,
                        'etapa_actualizado_en' => now(),
                        'etapa_actualizado_por' => Auth::id(),
                        'updated_at'           => now(),
                    ]);
                DB::table('etapa_bitacora')->insert([
                    'id_aspirante'   => $asp->id_aspirante,
                    'etapa_anterior' => 2,
                    'etapa_nueva'    => 3,
                    'redireccionado' => false,
                    'notas'          => 'Auto: cita de valoración asistida',
                    'id_user'        => Auth::id(),
                    'created_at'     => now(),
                ]);
            }
        }

        return redirect()->route('ADS.Citas.index')
            ->with('success', 'Estatus de cita actualizado.');
    }

    public function reprogramar(Request $request, string $cita)
    {
        $validated = $request->validate([
            'fecha'      => 'required|date|after_or_equal:today',
            'hora_inicio' => 'required|date_format:H:i',
        ], [
            'fecha.after_or_equal' => 'La fecha debe ser hoy o una fecha futura.',
        ]);

        $registro = Cita::findOrFail($cita);

        $nuevaFechaHora = Carbon::parse($validated['fecha'] . ' ' . $validated['hora_inicio']);
        $horaFin        = $nuevaFechaHora->copy()->addHours(2)->format('H:i');

        $registro->update([
            'fecha_hora' => $nuevaFechaHora,
            'hora_fin'   => $horaFin,
            'status'     => CitaStatus::REPROGRAMADA,
        ]);

        CitaBitacora::create([
            'id_cita' => $registro->id_cita,
            'id_user' => Auth::id(),
            'accion'  => 'reprogramada',
            'notas'   => 'Nueva fecha: ' . $nuevaFechaHora->format('d/m/Y H:i'),
        ]);

        // Actualizar la fecha en los avisos vinculados para que médico/clínico vean el nuevo horario
        if ($registro->id_aspirante) {
            DB::table('avisos')
                ->where('id_cita', $registro->id_cita)
                ->whereIn('status', ['pendiente', 'en_espera'])
                ->update([
                    'fecha_hora_cita' => $nuevaFechaHora->toDateTimeString(),
                    'updated_at'      => now(),
                ]);
        }

        return redirect()->route('ADS.Citas.index')
            ->with('success', 'Cita reprogramada para el ' . $nuevaFechaHora->format('d/m/Y') . ' a las ' . $nuevaFechaHora->format('H:i') . '.');
    }

    // ── Visitas sin cita ─────────────────────────────────────────────────────

    public function storeVisita(Request $request)
    {
        $tipo = $request->input('tipo', 'informacion');

        if ($tipo === 'informacion') {
            $validated = $request->validate([
                'tipo'               => 'required|in:informacion,educativa',
                'fecha'              => 'required|date',
                'hora_llegada'       => 'required|date_format:H:i',
                'nombre'             => 'required|string|max:150',
                'telefono_aspirante' => 'nullable|string|max:20',
                'telefono_aval'      => 'nullable|string|max:20',
                'motivo'             => 'nullable|string|max:500',
                'notas'              => 'nullable|string|max:500',
            ]);

            $idAspirante = $this->resolveAspirante(
                $validated['nombre'],
                $validated['telefono_aspirante'] ?? null
            );

            VisitaSinCita::create(array_merge($validated, [
                'id_aspirante' => $idAspirante,
                'id_user'      => Auth::id(),
            ]));
        } else {
            $validated = $request->validate([
                'tipo'               => 'required|in:informacion,educativa',
                'fecha'              => 'required|date',
                'hora_llegada'       => 'required|date_format:H:i',
                'nombre_responsable' => 'required|string|max:150',
                'institucion'        => 'required|string|max:200',
                'num_visitantes'     => 'required|integer|min:1|max:9999',
                'motivo'             => 'required|string|max:500',
                'notas'              => 'nullable|string|max:500',
            ]);

            VisitaSinCita::create(array_merge($validated, [
                'id_user' => Auth::id(),
            ]));
        }

        return redirect()->route('ADS.Citas.index')
            ->with('success', 'Visita registrada correctamente.');
    }

    public function marcarSalidaVisita(Request $request, string $visita)
    {
        $request->validate(['hora_salida' => 'required|date_format:H:i']);

        VisitaSinCita::findOrFail($visita)->update([
            'hora_salida' => $request->hora_salida,
        ]);

        return redirect()->route('ADS.Citas.index')
            ->with('success', 'Hora de salida registrada.');
    }

    // ── Helpers ──────────────────────────────────────────────────────────────

    private function resolveAspirante(string $nombre, ?string $telefono): ?string
    {
        if ($telefono) {
            $persona = DB::table('persona')
                ->where('telefono', $telefono)
                ->orWhere('celular', $telefono)
                ->first();

            if ($persona) {
                $aspirante = DB::table('aspirante')
                    ->where('id_persona', $persona->id_persona)
                    ->first();

                if ($aspirante) {
                    return $aspirante->id_aspirante;
                }
            }
        }

        $idPersona   = (string) Str::uuid();
        $idAspirante = (string) Str::uuid();
        $now         = now();

        DB::table('persona')->insert([
            'id_persona'  => $idPersona,
            'id_llamada'  => null,
            'nombre'      => $nombre,
            'telefono'    => $telefono,
            'created_at'  => $now,
            'updated_at'  => $now,
        ]);

        DB::table('aspirante')->insert([
            'id_aspirante'   => $idAspirante,
            'id_persona'     => $idPersona,
            'id_solicitante' => null,
            'created_at'     => $now,
            'updated_at'     => $now,
        ]);

        return $idAspirante;
    }
}
