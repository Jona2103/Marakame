<?php

namespace App\Http\Controllers\Modulos\ADM;

use App\Http\Controllers\Controller;
use App\Models\MovimientoBancario;
use App\Models\Receipt;
use App\Models\TransferenciaBancaria;
use Illuminate\Http\Request;

class ConciliacionController extends Controller
{
    public function index(Request $request)
    {
        $mes  = (int) $request->input('mes',  now()->month);
        $anio = (int) $request->input('anio', now()->year);

        $movimientos = MovimientoBancario::with('receipt.patient', 'creadoPor', 'conciliadoPor')
            ->periodo($mes, $anio)
            ->orderBy('fecha_movimiento')
            ->get();

        $recibos = Receipt::with('patient')
            ->where('status', 'paid')
            ->whereMonth('fecha_deposito_banco', $mes)
            ->whereYear('fecha_deposito_banco',  $anio)
            ->orderBy('fecha_deposito_banco')
            ->get();

        // Egresos ya registrados en el sistema — NO se duplican en movimientos_bancarios
        $transferencias = TransferenciaBancaria::with('creadoPor', 'recepcionAlmacen.ordenCompra')
            ->where('estatus', 'ejecutada')
            ->whereMonth('fecha_transferencia', $mes)
            ->whereYear('fecha_transferencia',  $anio)
            ->orderBy('fecha_transferencia')
            ->get();

        $receipt_ids_conciliados = $movimientos->whereNotNull('receipt_id')->pluck('receipt_id');
        $recibosNoConciliados    = $recibos->whereNotIn('id', $receipt_ids_conciliados->all());

        $totalDepositos   = $movimientos->where('tipo', 'deposito')->sum('monto');
        $totalRecibos     = $recibos->sum('amount');
        $totalTransferencias = $transferencias->sum('monto_transferencia');
        $diferenciaIngresos  = (float) $totalDepositos - (float) $totalRecibos;

        $conciliadosCount = $movimientos->where('conciliado', true)->count();
        $pendientesCount  = $movimientos->where('conciliado', false)->count();

        return view('modulos.adm.conciliacion.index', compact(
            'mes', 'anio', 'movimientos', 'recibos', 'transferencias',
            'totalDepositos', 'totalRecibos', 'totalTransferencias',
            'diferenciaIngresos', 'conciliadosCount', 'pendientesCount',
            'recibosNoConciliados'
        ));
    }

    public function storeMovimiento(Request $request)
    {
        $validated = $request->validate([
            'fecha_movimiento' => 'required|date',
            'descripcion'      => 'required|string|max:255',
            'referencia'       => 'nullable|string|max:100',
            'tipo'             => 'required|in:deposito,comision,otro',
            'monto'            => 'required|numeric|min:0.01',
            'notas'            => 'nullable|string|max:500',
        ]);

        $fecha = \Carbon\Carbon::parse($validated['fecha_movimiento']);

        MovimientoBancario::create(array_merge($validated, [
            'mes'        => $fecha->month,
            'anio'       => $fecha->year,
            'creado_por' => $request->user()->id_usuario,
        ]));

        return redirect()->route('ADM.Conciliacion.index', [
            'mes'  => $fecha->month,
            'anio' => $fecha->year,
        ])->with('success', 'Movimiento bancario registrado.');
    }

    public function match(Request $request, MovimientoBancario $movimiento)
    {
        $request->validate(['receipt_id' => 'required|exists:receipts,id']);

        if ($movimiento->conciliado) {
            return back()->with('error', 'El movimiento ya está conciliado.');
        }

        $receipt = Receipt::findOrFail($request->receipt_id);

        $movimiento->update([
            'receipt_id'     => $receipt->id,
            'conciliado'     => true,
            'conciliado_en'  => now(),
            'conciliado_por' => $request->user()->id_usuario,
        ]);

        return redirect()->route('ADM.Conciliacion.index', [
            'mes'  => $movimiento->mes,
            'anio' => $movimiento->anio,
        ])->with('success', "Movimiento conciliado con recibo {$receipt->receipt_folio}.");
    }

    public function unmatch(MovimientoBancario $movimiento)
    {
        if (!$movimiento->conciliado) {
            return back()->with('error', 'El movimiento no está conciliado.');
        }

        $mes  = $movimiento->mes;
        $anio = $movimiento->anio;

        $movimiento->update([
            'receipt_id'     => null,
            'conciliado'     => false,
            'conciliado_en'  => null,
            'conciliado_por' => null,
        ]);

        return redirect()->route('ADM.Conciliacion.index', compact('mes', 'anio'))
            ->with('success', 'Conciliación deshecha.');
    }

    public function destroyMovimiento(MovimientoBancario $movimiento)
    {
        if ($movimiento->conciliado) {
            return back()->with('error', 'No se puede eliminar un movimiento ya conciliado.');
        }

        $mes  = $movimiento->mes;
        $anio = $movimiento->anio;
        $movimiento->delete();

        return redirect()->route('ADM.Conciliacion.index', compact('mes', 'anio'))
            ->with('success', 'Movimiento eliminado.');
    }
}
