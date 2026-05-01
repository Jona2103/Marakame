<?php

namespace App\Http\Controllers\Modulos\ADS;

use App\Http\Controllers\Controller;
use App\Models\Cita;
use App\Models\CitaStatus;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CitasController extends Controller
{
    public function index(Request $request)
    {
        $hoy = Carbon::today();
        $anio = (int) $request->get('anio', $hoy->year);
        $mes  = (int) $request->get('mes',  $hoy->month);

        $inicio = Carbon::create($anio, $mes, 1)->startOfMonth();
        $fin    = $inicio->copy()->endOfMonth();

        $citas = Cita::with(['paciente', 'profesional', 'estatus'])
            ->whereBetween('fecha_hora', [$inicio, $fin])
            ->orderBy('fecha_hora')
            ->get();

        $labelMap = CitaStatus::labelMap();

        $citasData = $citas->map(function (Cita $c) use ($labelMap) {
            $prof = $c->profesional;
            $initiales = $prof
                ? collect(explode(' ', $prof->name))->take(2)->map(fn($w) => strtoupper($w[0]))->implode('')
                : 'NS';

            return [
                'id'          => $c->id_cita,
                'fecha'       => $c->fecha,
                'start'       => $c->hora_inicio,
                'end'         => $c->hora_fin ?? Carbon::parse($c->fecha_hora)->addMinutes($c->duracion_min)->format('H:i'),
                'tipo'        => $c->tipo ?? 'consulta',
                'status'      => $labelMap[$c->status] ?? 'agendada',
                'paciente'    => $c->nombre_de,
                'patientId'   => $c->id_paciente ?? '',
                'profesional' => $prof ? $prof->name : 'Sin asignar',
                'profIni'     => $initiales,
                'sala'        => $c->sala ?? '—',
                'unidad'      => $c->unidad ?? '—',
                'motivo'      => $c->motivo ?? '',
            ];
        })->values()->toArray();

        $kpis = $this->calcKpis($hoy, $citas, $labelMap);

        return view('modulos.ads.citas.index', [
            'citasJson' => json_encode($citasData),
            'hoy'       => $hoy->toDateString(),
            'anio'      => $anio,
            'mes'       => $mes,
            'kpis'      => $kpis,
        ]);
    }

    private function calcKpis(Carbon $hoy, $citas, array $labelMap): array
    {
        $semanaIni = $hoy->copy()->startOfWeek(Carbon::MONDAY)->toDateString();
        $semanaFin = $hoy->copy()->endOfWeek(Carbon::SUNDAY)->toDateString();

        $citasHoy   = $citas->filter(fn($c) => $c->fecha === $hoy->toDateString());
        $citasSemana = $citas->filter(fn($c) => $c->fecha >= $semanaIni && $c->fecha <= $semanaFin);

        $atendidas = $citasHoy->filter(fn($c) => ($labelMap[$c->status] ?? '') === 'terminada')->count();
        $pendientes = $citasSemana->filter(fn($c) => ($labelMap[$c->status] ?? '') === 'agendada')->count();

        $minOcupados = $citasHoy->filter(fn($c) => ($labelMap[$c->status] ?? '') !== 'cancelada')
            ->sum(fn($c) => $c->duracion_min);

        $totalMin = 11 * 60; // 8am–7pm
        $ocupacion = $totalMin > 0 ? round(($minOcupados / $totalMin) * 100) : 0;

        return [
            'hoy'       => $citasHoy->count(),
            'atendidas' => $atendidas,
            'pendientes' => $pendientes,
            'ocupacion' => $ocupacion,
        ];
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

        $registro->update(['status' => $validated['status']]);

        return redirect()->route('ADS.Citas.index')
            ->with('success', 'Estatus de cita actualizado.');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre_de'      => 'required|string|max:255',
            'motivo'         => 'required|string',
            'tipo'           => 'required|string',
            'id_paciente'    => 'nullable|string|uuid',
            'fecha_hora'     => 'required|date|after_or_equal:today',
            'hora_fin'       => 'nullable|date_format:H:i',
            'id_profesional' => 'nullable|exists:users,id',
            'sala'           => 'nullable|string|max:100',
            'unidad'         => 'nullable|string|max:100',
        ], [
            'fecha_hora.after_or_equal' => 'No se pueden agendar citas en fechas anteriores al día de hoy.',
        ]);

        $validated['status'] = CitaStatus::AGENDADA;

        Cita::create($validated);

        return redirect()->route('ADS.Citas.index')
            ->with('success', 'Cita agendada correctamente.');
    }
}
