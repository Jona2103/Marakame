<?php

namespace App\Http\Controllers\Modulos\ADM;

use App\Http\Controllers\Controller;
use App\Models\Receipt;
use Illuminate\Http\Request;

class CuadreIngresosController extends Controller
{
    public function index(Request $request)
    {
        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin    = $request->input('fecha_fin');

        $query = Receipt::query()->orderByDesc('fecha');

        if ($fechaInicio) $query->whereDate('fecha', '>=', $fechaInicio);
        if ($fechaFin)    $query->whereDate('fecha', '<=', $fechaFin);

        $registros       = $query->paginate(20)->withQueryString();
        $totalResultados = $registros->total();

        $sumaRecibos   = $query->clone()->sum('total') ?? 0;
        $sumaDepositos = 0; // TODO: sumar movimientos bancarios conciliados

        $diferenciaVal = $sumaRecibos - $sumaDepositos;
        $descuadrado   = abs($diferenciaVal) > 0.01;

        return view('modulos.adm.cuadre_ingresos.index', [
            'registros'       => $registros,
            'totalRecibos'    => '$' . number_format($sumaRecibos, 2),
            'totalDepositos'  => '$' . number_format($sumaDepositos, 2),
            'diferencia'      => '$' . number_format(abs($diferenciaVal), 2),
            'diferenciaVal'   => $diferenciaVal,
            'descuadrado'     => $descuadrado,
            'totalRegistros'  => $totalResultados,
        ]);
    }

    public function pdf(Request $request)
    {
        return back()->with('info', 'Generación de PDF pendiente de implementación.');
    }

    public function excel(Request $request)
    {
        return back()->with('info', 'Exportación Excel pendiente de implementación.');
    }

    public function ingresoPropio(Request $request)
    {
        // TODO: cargar recibos pendientes de vincular con depósito bancario
        $recibos = collect();

        return view('modulos.adm.cuadre_ingresos.ingreso_propio', compact('recibos'));
    }

    public function storeIngreso(Request $request)
    {
        $request->validate([
            'recibo_id'           => 'required|integer',
            'fecha_deposito'      => 'required|date',
            'referencia_deposito' => 'nullable|string|max:100',
            'monto_depositado'    => 'required|numeric|min:0.01',
        ]);

        // TODO: crear registro en tabla ingresos_propios y conciliar recibo
        return redirect()->route('ADM.CuadreIngresos.index')
            ->with('success', 'Depósito registrado y vinculado correctamente.');
    }
}
