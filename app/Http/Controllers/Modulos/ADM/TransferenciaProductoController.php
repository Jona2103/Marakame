<?php

namespace App\Http\Controllers\Modulos\ADM;

use App\Http\Controllers\Controller;
use App\Models\Inventario;
use App\Models\MovimientoInventario;
use App\Models\TransferenciaProducto;
use Illuminate\Http\Request;

class TransferenciaProductoController extends Controller
{
    private const AREAS = [
        'Departamento de Admisiones',
        'Departamento Clínico',
        'Departamento Médico',
        'Departamento de Administración',
        'Dirección General',
        'Cocina',
        'Almacén',
    ];

    public function index(Request $request)
    {
        $query = TransferenciaProducto::with('inventario', 'solicitadoPor');

        if ($estatus = $request->input('estatus')) {
            $query->where('estatus', $estatus);
        }

        $transferencias = $query->orderByDesc('created_at')->paginate(20);

        return view('modulos.adm.transferencias_producto.index', compact('transferencias'));
    }

    public function create()
    {
        $items = Inventario::orderBy('nombre')->get();
        $areas = self::AREAS;

        return view('modulos.adm.transferencias_producto.create', compact('items', 'areas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'inventario_id' => 'required|exists:inventario,id',
            'area_origen'   => 'required|string|max:100',
            'area_destino'  => 'required|string|max:100|different:area_origen',
            'cantidad'      => 'required|integer|min:1',
            'motivo'        => 'required|string|max:500',
        ]);

        $item = Inventario::findOrFail($validated['inventario_id']);

        if ($item->stock_actual < $validated['cantidad']) {
            return back()->withInput()
                ->with('error', "Stock insuficiente. Existencia actual: {$item->stock_actual} {$item->unidad}.");
        }

        $anio = now()->year;
        $last = TransferenciaProducto::where('folio', 'like', "TP-{$anio}-%")
            ->orderByDesc('folio')->value('folio');
        $num   = $last ? ((int) substr($last, -4) + 1) : 1;
        $folio = sprintf('TP-%d-%04d', $anio, $num);

        $transferencia = TransferenciaProducto::create([
            'folio'         => $folio,
            'inventario_id' => $validated['inventario_id'],
            'area_origen'   => $validated['area_origen'],
            'area_destino'  => $validated['area_destino'],
            'cantidad'      => $validated['cantidad'],
            'motivo'        => $validated['motivo'],
            'estatus'       => 'pendiente',
            'solicitado_por'=> $request->user()->id_usuario,
        ]);

        return redirect()->route('ADM.TransferenciasProducto.show', $transferencia)
            ->with('success', "Solicitud de transferencia {$folio} registrada. En espera de atención.");
    }

    public function show(TransferenciaProducto $transferenciaProducto)
    {
        $transferenciaProducto->load('inventario', 'solicitadoPor', 'atendidoPor');

        return view('modulos.adm.transferencias_producto.show', compact('transferenciaProducto'));
    }

    public function complete(Request $request, TransferenciaProducto $transferenciaProducto)
    {
        if ($transferenciaProducto->estatus !== 'pendiente') {
            return back()->with('error', 'La transferencia ya fue procesada.');
        }

        $item = $transferenciaProducto->inventario;

        if ($item->stock_actual < $transferenciaProducto->cantidad) {
            return back()->with('error', "Stock insuficiente. Existencia actual: {$item->stock_actual} {$item->unidad}.");
        }

        if ($transferenciaProducto->area_destino === 'Departamento Médico') {
            $medInventario = \App\Models\InventarioMedico::where('inventario_id', $item->id)->first();
            if ($medInventario) {
                \App\Models\MovimientoInventarioMedico::create([
                    'inventario_medico_id' => $medInventario->id,
                    'tipo_movimiento'      => 'entrada',
                    'cantidad'             => $transferenciaProducto->cantidad * $medInventario->cantidad_por_caja,
                    'tipo_referencia'      => 'TransferenciaProducto',
                    'referencia_id'        => $transferenciaProducto->id,
                    'notas'                => 'Entrada desde Almacén General (Folio: ' . $transferenciaProducto->folio . ')',
                    'creado_por'           => $request->user()->id_usuario,
                ]);
            }
        }

        // Registrar salida para descontar stock (el artículo sale físicamente de almacén)
        MovimientoInventario::create([
            'inventario_id'   => $item->id,
            'tipo_movimiento' => 'salida',
            'cantidad'        => $transferenciaProducto->cantidad,
            'tipo_referencia' => 'TransferenciaProducto',
            'referencia_id'   => $transferenciaProducto->id,
            'notas'           => "Transferencia {$transferenciaProducto->folio}: {$transferenciaProducto->area_destino}",
            'area_destino'    => $transferenciaProducto->area_destino,
            'creado_por'      => $request->user()->id_usuario,
        ]);

        $transferenciaProducto->update([
            'estatus'         => 'completada',
            'atendido_por'    => $request->user()->id_usuario,
            'notas_respuesta' => $request->input('notas_respuesta'),
        ]);

        return back()->with('success', 'Transferencia completada y registrada en el Kardex.');
    }

    public function reject(Request $request, TransferenciaProducto $transferenciaProducto)
    {
        $request->validate(['notas_respuesta' => 'required|string|max:500']);

        if ($transferenciaProducto->estatus !== 'pendiente') {
            return back()->with('error', 'La transferencia ya fue procesada.');
        }

        $transferenciaProducto->update([
            'estatus'         => 'rechazada',
            'atendido_por'    => $request->user()->id_usuario,
            'notas_respuesta' => $request->notas_respuesta,
        ]);

        return back()->with('success', 'Solicitud de transferencia rechazada.');
    }
}
