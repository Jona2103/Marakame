<?php

namespace App\Http\Controllers\Modulos\ADM;

use App\Http\Controllers\Controller;
use App\Models\OrdenCompra;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FacturaProveedorController extends Controller
{
    public function formulario(Request $request)
    {
        $orden      = null;
        $proveedores = [];

        if ($folio = $request->input('orden')) {
            $orden = OrdenCompra::with('proveedor')
                ->where('folio_orden', $folio)
                ->first();
        }

        return view('modulos.adm.factura_proveedor.formulario', compact('orden', 'proveedores'));
    }

    public function buscarOrden(Request $request)
    {
        $folio = $request->input('folio');
        $orden = OrdenCompra::with('proveedor')
            ->where('folio_orden', $folio)
            ->first();

        if (! $orden) {
            return response()->json(['error' => 'Orden de compra no encontrada.'], 404);
        }

        return response()->json([
            'orden_id'        => $orden->id,
            'folio'           => $orden->folio_orden,
            'monto_total'     => $orden->total ?? $orden->subtotal,
            'proveedor_id'    => $orden->proveedor_id,
            'proveedor_nombre'=> $orden->proveedor?->nombre,
            'proveedores'     => [],
            'alerta_diferencia'  => false,
            'mensaje_diferencia' => null,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'orden_id'       => 'required|integer',
            'proveedor_id'   => 'required|integer',
            'numero_factura' => 'required|string|max:100',
            'fecha_factura'  => 'required|date',
            'monto_facturado'=> 'required|numeric|min:0.01',
            'archivo_pdf'    => 'required|file|mimes:pdf|max:10240',
        ]);

        // TODO: almacenar PDF y crear registro en tabla cfdi / facturas_proveedor
        return redirect()->route('ADM.ValidacionCfdi.index')
            ->with('success', 'Factura registrada correctamente. Pendiente de validación.');
    }
}
