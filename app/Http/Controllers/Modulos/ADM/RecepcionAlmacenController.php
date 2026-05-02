<?php

namespace App\Http\Controllers\Modulos\ADM;

use App\Http\Controllers\Controller;
use App\Models\ArticuloRecepcion;
use App\Models\Inventario;
use App\Models\MovimientoInventario;
use App\Models\OrdenCompra;
use App\Models\RecepcionAlmacen;
use Illuminate\Http\Request;

class RecepcionAlmacenController extends Controller
{
    public function index(Request $request)
    {
        $query = RecepcionAlmacen::with('ordenCompra', 'recibidoPor');

        if ($estatus = $request->input('estatus')) {
            $query->where('estatus', $estatus);
        }

        $recepciones = $query->orderByDesc('fecha_recepcion')->paginate(15);

        return view('modulos.adm.recepciones_almacen.index', compact('recepciones'));
    }

    public function create()
    {
        $ordenes = OrdenCompra::autorizada()->with('requisicion', 'articulos')->orderByDesc('id')->get();

        return view('modulos.adm.recepciones_almacen.create', compact('ordenes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'orden_compra_id'           => 'required|exists:ordenes_compra,id',
            'numero_factura_proveedor'  => 'required|string|max:50',
            'monto_factura'             => 'required|numeric|min:0.01',
            'fecha_recepcion'           => 'required|date',
            'fecha_pago_programada'     => 'required|date|after_or_equal:fecha_recepcion',
            'articulos'                 => 'required|array|min:1',
            'articulos.*.descripcion'   => 'required|string|max:255',
            'articulos.*.cantidad_ordenada'  => 'required|integer|min:1',
            'articulos.*.cantidad_recibida'  => 'required|integer|min:0',
            'articulos.*.unidad'             => 'required|string|max:50',
            'articulos.*.fecha_caducidad'    => 'nullable|date',
            'articulos.*.articulo_orden_compra_id' => 'nullable|exists:articulos_orden_compra,id',
            'articulos.*.nota_rechazo'             => 'nullable|string|max:500',
        ]);

        $orden = OrdenCompra::findOrFail($validated['orden_compra_id']);

        // GATE: orden debe estar autorizada
        if ($orden->estatus !== 'autorizada') {
            return back()->with('error', 'La orden de compra debe estar autorizada antes de registrar la recepción.');
        }

        $anio = now()->year;
        $last = RecepcionAlmacen::where('folio_recepcion', 'like', "RA-{$anio}-%")
            ->orderByDesc('folio_recepcion')->value('folio_recepcion');
        $num   = $last ? ((int) substr($last, -4) + 1) : 1;
        $folio = sprintf('RA-%d-%04d', $anio, $num);

        $recepcion = RecepcionAlmacen::create([
            'folio_recepcion'          => $folio,
            'orden_compra_id'          => $validated['orden_compra_id'],
            'proveedor_nombre'         => $orden->proveedor_nombre,
            'numero_factura_proveedor' => $validated['numero_factura_proveedor'],
            'monto_factura'            => $validated['monto_factura'],
            'fecha_recepcion'          => $validated['fecha_recepcion'],
            'fecha_pago_programada'    => $validated['fecha_pago_programada'],
            'recibido_por'             => $request->user()->id_usuario,
            'estatus'                  => 'pendiente',
        ]);

        $coincide = true;
        foreach ($validated['articulos'] as $art) {
            $caducidadOk = true;
            if (!empty($art['fecha_caducidad'])) {
                $caducidadOk = now()->addMonths(6)->lte($art['fecha_caducidad']);
            }

            $aceptado = ($art['cantidad_recibida'] >= $art['cantidad_ordenada']) && $caducidadOk;
            if (!$aceptado) $coincide = false;

            ArticuloRecepcion::create([
                'recepcion_almacen_id'        => $recepcion->id,
                'articulo_orden_compra_id'     => $art['articulo_orden_compra_id'] ?? null,
                'descripcion'                  => $art['descripcion'],
                'cantidad_ordenada'            => (int) $art['cantidad_ordenada'],
                'cantidad_recibida'            => (int) $art['cantidad_recibida'],
                'unidad'                       => $art['unidad'],
                'fecha_caducidad'              => $art['fecha_caducidad'] ?? null,
                'aceptado'     => $aceptado,
                'nota_rechazo' => !empty($art['nota_rechazo'])
                    ? $art['nota_rechazo']
                    : ($aceptado ? null : 'Cantidad insuficiente o caducidad menor a 6 meses'),
            ]);
        }

        $recepcion->update(['coincide_orden_compra' => $coincide]);

        return redirect()->route('ADM.RecepcionesAlmacen.show', $recepcion)
            ->with('success', "Recepción {$folio} registrada. Pendiente de aceptación.");
    }

    public function show(RecepcionAlmacen $recepcionAlmacen)
    {
        $recepcionAlmacen->load('ordenCompra.requisicion', 'articulos', 'recibidoPor');

        return view('modulos.adm.recepciones_almacen.show', compact('recepcionAlmacen'));
    }

    public function accept(Request $request, RecepcionAlmacen $recepcionAlmacen)
    {
        if ($recepcionAlmacen->estatus !== 'pendiente') {
            return back()->with('error', 'La recepción ya fue procesada.');
        }

        $anio = now()->year;
        $last = RecepcionAlmacen::where('folio_contra_recibo', 'like', "CR-{$anio}-%")
            ->orderByDesc('folio_contra_recibo')->value('folio_contra_recibo');
        $num   = $last ? ((int) substr($last, -4) + 1) : 1;
        $folioContra = sprintf('CR-%d-%04d', $anio, $num);

        $recepcionAlmacen->update([
            'estatus'                  => 'aceptada',
            'folio_contra_recibo'      => $folioContra,
            'contra_recibo_emitido_en' => now(),
        ]);

        // Registrar entradas al inventario
        foreach ($recepcionAlmacen->articulos()->where('aceptado', true)->get() as $art) {
            $item = Inventario::firstOrCreate(
                ['nombre' => $art->descripcion],
                ['sku' => 'SKU-' . strtoupper(substr(md5($art->descripcion), 0, 8)), 'categoria' => 'General', 'unidad' => $art->unidad]
            );

            MovimientoInventario::create([
                'inventario_id'   => $item->id,
                'tipo_movimiento' => 'entrada',
                'cantidad'        => $art->cantidad_recibida,
                'tipo_referencia' => 'RecepcionAlmacen',
                'referencia_id'   => $recepcionAlmacen->id,
                'notas'           => "Entrada por recepción {$recepcionAlmacen->folio_recepcion}",
                'creado_por'      => $request->user()->id_usuario,
            ]);

            $item->increment('stock_actual', $art->cantidad_recibida);
            $item->update(['ultima_fecha_restock' => now()->toDateString()]);
        }

        return redirect()->route('ADM.RecepcionesAlmacen.show', $recepcionAlmacen)
            ->with('success', "Recepción aceptada. Contra-recibo {$folioContra} emitido. Inventario actualizado.");
    }

    public function reject(Request $request, RecepcionAlmacen $recepcionAlmacen)
    {
        $request->validate(['motivo_rechazo' => 'required|string']);

        if ($recepcionAlmacen->estatus !== 'pendiente') {
            return back()->with('error', 'La recepción ya fue procesada.');
        }

        $recepcionAlmacen->update([
            'estatus'        => 'rechazada',
            'motivo_rechazo' => $request->motivo_rechazo,
        ]);

        return back()->with('success', 'Recepción rechazada.');
    }
}
