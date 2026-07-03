<?php

namespace App\Http\Controllers\Modulos\ADM;

use App\Http\Controllers\Controller;
use App\Models\OrdenCompra;
use App\Models\TransferenciaBancaria;
use Illuminate\Http\Request;

class PagosProveedoresController extends Controller
{
    public function index()
    {
        // CFDIs validados sin transferencia registrada
        $ordenes = OrdenCompra::with(['cfdi.proveedor'])
            ->whereHas('cfdi', fn($q) => $q->where('estado_cfdi', 'VALIDADO'))
            ->whereNull('transferencia_id')
            ->orderByDesc('fecha_orden')
            ->get();

        return view('modulos.adm.pagos_proveedores.index', compact('ordenes'));
    }

    public function registrar(int $cfdiId)
    {
        // TODO: buscar RegistroCfdi por id con relaciones
        $cfdi = (object)[
            'id'             => $cfdiId,
            'folio_fiscal'   => '—',
            'subtotal'       => 0,
            'iva'            => 0,
            'total_cfdi'     => 0,
            'ordenCompra'    => (object)['folio_orden' => '—'],
            'proveedor'      => (object)['nombre' => '—'],
        ];

        return view('modulos.adm.pagos_proveedores.registrar', compact('cfdi'));
    }

    public function store(Request $request, int $cfdiId)
    {
        $data = $request->validate([
            'banco'          => 'required|string',
            'cuenta_destino' => 'required|string',
            'monto'          => 'required|numeric|min:0.01',
            'fecha'          => 'required|date',
            'forma_pago'     => 'required|string',
            'referencia'     => 'nullable|string',
            'concepto'       => 'nullable|string',
        ]);

        // TODO: crear TransferenciaBancaria y vincular a la OC
        return redirect()->route('ADM.PagosProveedores.index')
            ->with('success', 'Transferencia registrada correctamente.');
    }
}
