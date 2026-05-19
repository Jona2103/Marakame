<?php

namespace App\Http\Controllers\Modulos\ADM;

use App\Http\Controllers\Controller;
use App\Models\Receipt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FinancieroJuridicoController extends Controller
{
    // ── Consulta Pagaré Egreso ─────────────────────────────────────────────────

    public function consultaPagareEgreso()
    {
        return view('modulos.adm.financiero_juridico.consulta_pagare_egreso');
    }

    public function buscarPaciente(Request $request)
    {
        $q = $request->input('q', '');
        // TODO: implementar búsqueda real en tabla pacientes/admisiones
        return response()->json([]);
    }

    public function buscarPagare(Request $request)
    {
        $pacienteId = $request->integer('paciente_id');
        // TODO: buscar pagaré activo del paciente con abonos
        return response()->json(null);
    }

    public function storeAbono(Request $request, int $pagareId)
    {
        $request->validate([
            'monto'       => 'required|numeric|min:0.01',
            'fecha_pago'  => 'required|date',
            'concepto'    => 'required|string|max:255',
            'forma_pago'  => 'required|string',
            'comprobante' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        // TODO: guardar abono en tabla abonos_pagare
        return back()->with('success', 'Abono registrado correctamente.');
    }

    // ── Control de Pagos y Adeudos ─────────────────────────────────────────────

    public function controlarPagosAdeudos()
    {
        // TODO: implementar con modelos Recibo y Pagare reales
        $recibos = collect();
        $pagares = collect();

        return view('modulos.adm.financiero_juridico.controlar_pagos_adeudos', compact('recibos', 'pagares'));
    }

    // ── Registro de Convenio de Costos ─────────────────────────────────────────

    public function registrarConvenioCostos()
    {
        return view('modulos.adm.financiero_juridico.registrar_convenio_costos');
    }

    public function buscarConvenio(Request $request)
    {
        $pacienteId = $request->integer('paciente_id');
        // TODO: buscar convenio activo del paciente
        return response()->json(null);
    }

    public function storeConvenio(Request $request)
    {
        $data = $request->validate([
            'paciente_id'           => 'required|integer',
            'responsable_id'        => 'nullable|integer',
            'tipo_cobertura'        => 'required|string|max:255',
            'monto_total'           => 'required|numeric|min:0.01',
            'pago_inicial'          => 'nullable|numeric|min:0',
            'pago_inicial_concepto' => 'nullable|string|max:255',
            'cantidad_pagos'        => 'required|integer|min:1',
            'frecuencia'            => 'required|in:SEMANAL,QUINCENAL,MENSUAL',
            'metodo_pago'           => 'required|string',
            'fecha_inicio'          => 'required|date',
            'observaciones'         => 'nullable|string|max:2000',
        ]);

        // TODO: crear registro en tabla convenios_costos + tabla pagares
        return response()->json(['success' => true]);
    }
}
