<?php

namespace App\Http\Controllers\Modulos\ADM;

use App\Http\Controllers\Controller;
use App\Models\OrdenCompra;
use Illuminate\Http\Request;

class ReporteComprasController extends Controller
{
    public function index(Request $request)
    {
        $query = OrdenCompra::with(['proveedores', 'recepcionAlmacen', 'cfdi', 'transferenciaBancaria'])
            ->orderByDesc('fecha_orden');

        if ($proveedor = $request->input('proveedor')) {
            $query->where('proveedor_nombre', 'like', "%{$proveedor}%");
        }
        if ($estatus = $request->input('estatus')) {
            $query->where('estatus', $estatus);
        }
        if ($formaPago = $request->input('forma_pago')) {
            $query->where('forma_pago', $formaPago);
        }

        $rango = $request->input('rango', 'mes1');
        match ($rango) {
            'dias7'      => $query->where('fecha_orden', '>=', now()->subDays(7)),
            'mes_actual' => $query->whereMonth('fecha_orden', now()->month),
            'anio'       => $query->whereYear('fecha_orden', now()->year),
            default      => $query->where('fecha_orden', '>=', now()->subDays(30)),
        };

        $ordenes         = $query->paginate(15)->withQueryString();
        $totalResultados = $ordenes->total();

        $kpis = [
            'total_ordenes'  => OrdenCompra::count(),
            'monto_total_oc' => '$' . number_format(OrdenCompra::sum('monto_total'), 2),
            'completadas'    => OrdenCompra::where('estatus', 'COMPLETADA')->count(),
            'sin_cfdi'       => OrdenCompra::whereNull('cfdi_id')->count(),
            'monto_pagado'   => '$' . number_format(OrdenCompra::whereNotNull('transferencia_id')->sum('monto_total'), 2),
        ];

        return view('modulos.adm.reporte_compras.index', compact('ordenes', 'kpis', 'totalResultados'));
    }

    public function pdf(Request $request)
    {
        return back()->with('info', 'Generación de PDF pendiente de implementación.');
    }

    public function excel(Request $request)
    {
        return back()->with('info', 'Exportación Excel pendiente de implementación.');
    }
}
