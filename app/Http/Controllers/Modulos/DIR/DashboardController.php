<?php

namespace App\Http\Controllers\Modulos\DIR;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Models\AuditLog;
use App\Models\FacturaGlobal;
use App\Models\Nomina;
use App\Models\OrdenCompra;
use App\Models\Receipt;
use App\Models\Requisicion;
use App\Models\TransferenciaBancaria;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $now = Carbon::now();
        $mes = $request->input('mes', $now->month);
        $anio = $request->input('anio', $now->year);

        // --- CAPA 1: Autorizaciones Pendientes ---
        $pendientes = [
            'requisiciones' => Requisicion::where('estatus', 'pendiente_direccion')->count(),
            'ordenes_compra' => OrdenCompra::where('estatus', 'pendiente')->count(),
            'transferencias' => TransferenciaBancaria::where('estatus', 'pendiente_validacion')->count(),
            'nomina' => Nomina::where('estatus', 'subsidio_recibido')->count(),
            'subsidio' => Nomina::where('estatus', 'horas_validadas')->count(),
        ];

        // --- CAPA 2: Métricas de Supervisión (KPIs) ---
        // Clínico / Admisiones
        $activeAdmissions = Admission::active()->count();
        $totalCamas = 24;
        $ocupacion = $totalCamas > 0 ? (int) round(($activeAdmissions / $totalCamas) * 100) : 0;
        $nuevosIngresos = Admission::whereMonth('admission_date', $mes)->whereYear('admission_date', $anio)->count();
        $abandono = Admission::where('discharge_type', 'voluntary')->whereMonth('discharge_date', $mes)->whereYear('discharge_date', $anio)->count(); // Using 'voluntary' as proxy for abandono

        // Financiero
        $ingresosMes = Receipt::paid()->whereMonth('payment_date', $mes)->whereYear('payment_date', $anio)->sum('amount');
        $totalFacturado = FacturaGlobal::emitida()->whereMonth('fecha_emision', $mes)->whereYear('fecha_emision', $anio)->sum('monto_total');
        $comprasAutorizadas = OrdenCompra::autorizada()->whereMonth('fecha_orden', $mes)->whereYear('fecha_orden', $anio)->sum('monto_total');

        // RR.HH.
        $totalNomina = Nomina::where('mes', $mes)->where('anio', $anio)->sum('sueldo_neto');
        $incidencias = Nomina::where('mes', $mes)->where('anio', $anio)->sum('retardos') + Nomina::where('mes', $mes)->where('anio', $anio)->sum('faltas');
        $subsidioSolicitado = Nomina::where('mes', $mes)->where('anio', $anio)->sum('monto_subsidio');

        // Auditoría / Logs recientes
        $recentLogs = AuditLog::with('user')->latest('created_at')->limit(10)->get();

        $kpis = [
            'clinico' => [
                'activos' => $activeAdmissions,
                'ocupacion' => $ocupacion,
                'nuevos_ingresos' => $nuevosIngresos,
                'tasa_abandono' => $nuevosIngresos > 0 ? (int)round(($abandono / $nuevosIngresos) * 100) : 0,
            ],
            'financiero' => [
                'ingresos_mes' => $ingresosMes,
                'total_facturado' => $totalFacturado,
                'compras_autorizadas' => $comprasAutorizadas,
            ],
            'rrhh' => [
                'total_nomina' => $totalNomina,
                'incidencias' => $incidencias,
                'subsidio' => $subsidioSolicitado,
            ]
        ];

        // --- CAPA 3: Demografía de Aspirantes ---
        $demografia = [
            'orientacion_sexual' => DB::table('registro_llamada')
                ->select('orientacion_sexual', DB::raw('count(*) as total'))
                ->whereNotNull('orientacion_sexual')
                ->where('orientacion_sexual', '!=', '')
                ->groupBy('orientacion_sexual')
                ->pluck('total', 'orientacion_sexual')
                ->toArray(),
            'pueblos_originarios' => DB::table('registro_llamada')
                ->select('cual_pueblo', DB::raw('count(*) as total'))
                ->where('pueblo_originario', 1)
                ->whereNotNull('cual_pueblo')
                ->where('cual_pueblo', '!=', '')
                ->groupBy('cual_pueblo')
                ->pluck('total', 'cual_pueblo')
                ->toArray(),
            'total_pueblos' => DB::table('registro_llamada')
                ->where('pueblo_originario', 1)
                ->count()
        ];

        return view('modulos.dir.dashboard.dashboard', compact('mes', 'anio', 'pendientes', 'kpis', 'recentLogs', 'demografia'));
    }
}
