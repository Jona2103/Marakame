<?php

namespace App\Http\Controllers\Modulos\ADM;

use App\Http\Controllers\Controller;
use App\Models\OrdenCompra;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AutorizarCompraController extends Controller
{
    public function index(Request $request)
    {
        $pendingOrders = OrdenCompra::with(['articulos.suministro', 'requisicion'])
            ->where('estatus', 'pendiente')
            ->orderBy('fecha_orden')
            ->get();

        $selectedOrder = null;
        if ($ordenId = $request->input('orden')) {
            $selectedOrder = OrdenCompra::with(['articulos.suministro', 'requisicion'])->find($ordenId);
        }

        $recentHistory = OrdenCompra::whereIn('estatus', ['autorizada', 'cancelada'])
            ->whereDate('updated_at', today())
            ->orderByDesc('updated_at')
            ->take(5)
            ->get()
            ->map(fn($o) => (object)[
                'folio_orden' => $o->folio_orden,
                'hora'        => $o->updated_at->format('H:i'),
                'estado'      => $o->estatus === 'autorizada' ? 'Autorizado' : 'Rechazado',
            ]);

        $insights = ['budgetImpact' => [
            'porcentajeEjecutado' => 0,
            'totalEjecutado'      => 0,
            'presupuestoTotal'    => 0,
            'periodoLabel'        => date('F Y'),
        ]];

        return view('modulos.adm.autorizar_compra.index', compact(
            'pendingOrders', 'selectedOrder', 'recentHistory', 'insights'
        ));
    }

    public function autorizar(Request $request, OrdenCompra $ordenCompra)
    {
        $request->validate(['password' => 'required|current_password']);
        $ordenCompra->update(['estatus' => 'autorizada', 'autorizado_por' => Auth::id()]);

        return redirect()->route('ADM.AutorizarCompra.index')
            ->with('success', "Orden {$ordenCompra->folio_orden} autorizada.");
    }

    public function rechazar(Request $request, OrdenCompra $ordenCompra)
    {
        $request->validate(['password' => 'required|current_password']);
        $ordenCompra->update(['estatus' => 'cancelada', 'motivo_rechazo' => $request->input('reason')]);

        return redirect()->route('ADM.AutorizarCompra.index')
            ->with('success', "Orden {$ordenCompra->folio_orden} rechazada.");
    }
}
