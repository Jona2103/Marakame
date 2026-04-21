<?php

namespace App\Http\Controllers\Modulos;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Models\Cita;
use App\Models\CitaStatus;
use App\Models\Patient;
use Carbon\Carbon;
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
        $proximaCitaLabel = $proximaCita
            ? $proximaCita->fecha_hora->format('H:i') . ' · ' . ucfirst($proximaCita->tipo ?? 'Cita')
            : null;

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

        return view('modulos.ads.dashboard', compact('kpis', 'ingresos', 'visitsData'));
    }

    public function cli(): View
    {
        return $this->renderModule(
            module: 'CLI',
            title: 'Clínica',
            description: 'Seguimiento terapéutico, notas de evolución y planes de tratamiento.',
            links: [
                ['label' => 'Sesiones', 'route' => 'CLI.Sesiones.index', 'icon' => 'fa-calendar-check'],
                ['label' => 'Planes', 'route' => 'CLI.Planes.index', 'icon' => 'fa-list-check'],
                ['label' => 'Notas', 'route' => 'CLI.Notas.index', 'icon' => 'fa-file-lines'],
            ],
        );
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
