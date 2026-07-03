<?php

namespace App\Http\Controllers\Modulos\ADM;

use App\Http\Controllers\Controller;
use App\Models\ArticuloOrdenCompra;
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
            'articulos.*.nombre'        => 'required|string|max:255',
            'articulos.*.descripcion'   => 'required|string|max:255',
            'articulos.*.cantidad_ordenada'  => 'required|integer|min:1',
            'articulos.*.cantidad_recibida'  => 'required|integer|min:0',
            'articulos.*.unidad'             => 'required|string|max:50',
            'articulos.*.fecha_caducidad'    => 'nullable|date',
            'articulos.*.articulo_orden_compra_id' => 'nullable|exists:articulos_orden_compra,id',
            'articulos.*.nota_rechazo'             => 'nullable|string|max:500',
        ]);

        $orden = OrdenCompra::findOrFail($validated['orden_compra_id']);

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
                'nombre'                       => $art['nombre'],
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

        // Registrar entradas al inventario (el trigger actualiza stock_actual)
        $montoAceptado = 0.0;
        foreach ($recepcionAlmacen->articulos()->where('aceptado', true)->get() as $art) {
            $artOC  = $art->articulo_orden_compra_id
                ? ArticuloOrdenCompra::find($art->articulo_orden_compra_id)
                : null;
            $nombre = $art->nombre ?: ($artOC?->nombre ?: $art->descripcion);

            $item = Inventario::firstOrCreate(
                ['nombre' => $nombre],
                [
                    'sku'          => 'SKU-' . strtoupper(substr(md5($nombre), 0, 8)),
                    'descripcion'  => $art->descripcion,
                    'categoria'    => 'General',
                    'unidad'       => $art->unidad,
                    'stock_actual' => 0,
                    'stock_minimo' => 0,
                ]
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

            $item->update(['ultima_fecha_restock' => now()->toDateString()]);
            $art->update(['inventario_id' => $item->id]);

            if ($artOC) {
                $montoAceptado += $art->cantidad_recibida * (float) $artOC->precio_unitario;
            }
        }

        // Calcular monto ajustado si hubo artículos rechazados
        $hayRechazados = $recepcionAlmacen->articulos()->where('aceptado', false)->exists();
        $montoAjustado = $hayRechazados && $montoAceptado > 0
            ? round($montoAceptado, 2)
            : (float) $recepcionAlmacen->monto_factura;

        $recepcionAlmacen->update(['monto_ajustado' => $montoAjustado]);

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

    public function devolver(Request $request, RecepcionAlmacen $recepcionAlmacen)
    {
        if (!in_array($recepcionAlmacen->estatus, ['aceptada', 'parcial'])) {
            return back()->with('error', 'Solo se pueden devolver artículos de recepciones aceptadas.');
        }

        $request->validate([
            'tipo_devolucion'  => 'required|in:temporal,total',
            'motivo_devolucion'=> 'required|string|max:500',
            'articulos_ids'    => 'required|array|min:1',
            'articulos_ids.*'  => 'integer',
        ]);

        // Incluye también artículos rechazados en recepción (aceptado=false) que
        // físicamente siguen en las instalaciones y deben devolverse al proveedor.
        $articulos = ArticuloRecepcion::whereIn('id', $request->articulos_ids)
            ->where('recepcion_almacen_id', $recepcionAlmacen->id)
            ->whereNull('tipo_devolucion')
            ->get();

        if ($articulos->isEmpty()) {
            return back()->with('error', 'No se encontraron artículos válidos para devolver.');
        }

        foreach ($articulos as $art) {
            if ($art->inventario_id) {
                // Registrar salida (el trigger actualiza stock_actual)
                MovimientoInventario::create([
                    'inventario_id'   => $art->inventario_id,
                    'tipo_movimiento' => 'salida',
                    'cantidad'        => $art->cantidad_recibida,
                    'tipo_referencia' => 'Devolucion',
                    'referencia_id'   => $recepcionAlmacen->id,
                    'notas'           => "Devolución {$request->tipo_devolucion} — {$request->motivo_devolucion}",
                    'creado_por'      => $request->user()->id_usuario,
                ]);
            }

            $art->update([
                'tipo_devolucion' => $request->tipo_devolucion,
                'devolucion_en'   => now(),
            ]);
        }

        // Recalcular monto ajustado solo con artículos aceptados que aún no se devuelven
        $articulosActivos = $recepcionAlmacen->articulos()
            ->where('aceptado', true)
            ->whereNull('tipo_devolucion')
            ->get();

        $montoAjustado = 0.0;
        foreach ($articulosActivos as $art) {
            if ($art->articulo_orden_compra_id) {
                $artOC = ArticuloOrdenCompra::find($art->articulo_orden_compra_id);
                if ($artOC) {
                    $montoAjustado += $art->cantidad_recibida * (float) $artOC->precio_unitario;
                }
            }
        }

        $nuevoEstatus = match ($request->tipo_devolucion) {
            'total'    => 'rechazada',
            'temporal' => 'parcial',
        };

        $recepcionAlmacen->update([
            'estatus'        => $nuevoEstatus,
            'monto_ajustado' => round($montoAjustado, 2),
            'motivo_rechazo' => $request->tipo_devolucion === 'total'
                ? $request->motivo_devolucion
                : $recepcionAlmacen->motivo_rechazo,
        ]);

        $msg = $request->tipo_devolucion === 'total'
            ? 'Devolución total registrada. Se espera nueva factura del proveedor.'
            : 'Devolución temporal registrada. Los artículos quedan en espera de retiro por el proveedor.';

        return back()->with('success', $msg);
    }
}
