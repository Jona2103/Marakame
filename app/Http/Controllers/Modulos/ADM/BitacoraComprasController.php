<?php

namespace App\Http\Controllers\Modulos\ADM;

use App\Http\Controllers\Controller;
use App\Models\OrdenCompra;
use Illuminate\Http\Request;

class BitacoraComprasController extends Controller
{
    public function index(Request $request)
    {
        $query = OrdenCompra::with([
            'proveedores',
            'recepcionAlmacen',
            'transferenciaBancaria',
        ])->orderByDesc('fecha_orden');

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
            'mes_actual' => $query->whereMonth('fecha_orden', now()->month)->whereYear('fecha_orden', now()->year),
            'anio'       => $query->whereYear('fecha_orden', now()->year),
            default      => $query->where('fecha_orden', '>=', now()->subDays(30)),
        };

        $ordenes         = $query->paginate(15)->withQueryString();
        $totalResultados = $ordenes->total();
        $totalAcumulado  = '$' . number_format(OrdenCompra::sum('monto_total'), 2);
        $pendientesPago  = OrdenCompra::whereNull('transferencia_id')->count();
        $ultimoProveedor = OrdenCompra::latest()->value('proveedor_nombre') ?? '—';

        return view('modulos.adm.bitacora_compras.index', compact(
            'ordenes', 'totalAcumulado', 'pendientesPago',
            'ultimoProveedor', 'totalResultados'
        ));
    }

    public function pdf(Request $request)
    {
        return back()->with('info', 'Generación de PDF pendiente de implementación.');
    }
}
