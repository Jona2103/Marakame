<?php

namespace App\Http\Controllers\Modulos\ADM;

use App\Http\Controllers\Controller;
use App\Models\FacturaGlobal;
use App\Models\Receipt;
use Illuminate\Http\Request;

class FacturaGlobalController extends Controller
{
    public function index()
    {
        $facturas = FacturaGlobal::with('creadoPor')
            ->orderByDesc('fecha_emision')->paginate(15);

        return view('modulos.adm.facturas_globales.index', compact('facturas'));
    }

    public function create()
    {
        $anio = now()->year;
        $mes  = now()->month;

        return view('modulos.adm.facturas_globales.create', compact('anio', 'mes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'mes_cubierto'   => 'required|integer|min:1|max:12',
            'anio_cubierto'  => 'required|integer|min:2020|max:2100',
            'recibo_inicio_id' => 'required|exists:receipts,id',
            'recibo_fin_id'    => 'required|exists:receipts,id',
        ]);

        $recibos = Receipt::whereBetween('id', [
            $validated['recibo_inicio_id'], $validated['recibo_fin_id'],
        ])->where('status', 'paid')->get();

        if ($recibos->isEmpty()) {
            return back()->withErrors(['recibo_inicio_id' => 'No hay recibos pagados en el rango indicado.']);
        }

        $anio = $validated['anio_cubierto'];
        $mes  = str_pad($validated['mes_cubierto'], 2, '0', STR_PAD_LEFT);
        $last = FacturaGlobal::where('folio_factura', 'like', "FG-{$anio}-{$mes}-%")
            ->orderByDesc('folio_factura')->value('folio_factura');
        $num  = $last ? ((int) substr($last, -3) + 1) : 1;
        $folio = sprintf('FG-%d-%s-%03d', $anio, $mes, $num);

        $factura = FacturaGlobal::create([
            'folio_factura'    => $folio,
            'fecha_emision'    => now()->toDateString(),
            'mes_cubierto'     => $validated['mes_cubierto'],
            'anio_cubierto'    => $validated['anio_cubierto'],
            'monto_total'      => $recibos->sum('amount'),
            'recibo_inicio_id' => $validated['recibo_inicio_id'],
            'recibo_fin_id'    => $validated['recibo_fin_id'],
            'cantidad_recibos' => $recibos->count(),
            'creado_por'       => $request->user()->id_usuario,
            'estatus'          => 'borrador',
        ]);

        return redirect()->route('ADM.FacturasGlobales.show', $factura)
            ->with('success', "Factura global {$folio} generada.");
    }

    public function show(FacturaGlobal $facturaGlobal)
    {
        $facturaGlobal->load('reciboInicio', 'reciboFin', 'creadoPor');

        $recibos = Receipt::whereBetween('id', [
            $facturaGlobal->recibo_inicio_id, $facturaGlobal->recibo_fin_id,
        ])->where('status', 'paid')->get();

        return view('modulos.adm.facturas_globales.show', compact('facturaGlobal', 'recibos'));
    }

    public function destroy(FacturaGlobal $facturaGlobal)
    {
        if ($facturaGlobal->estatus === 'emitida') {
            return back()->with('error', 'No se puede eliminar una factura emitida.');
        }
        $facturaGlobal->delete();

        return redirect()->route('ADM.FacturasGlobales.index')
            ->with('success', 'Factura global eliminada.');
    }
}
