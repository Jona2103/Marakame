<?php

namespace App\Http\Controllers\Modulos\ADM;

use App\Http\Controllers\Controller;
use App\Models\RecepcionAlmacen;
use App\Models\TransferenciaBancaria;
use Illuminate\Http\Request;

class TransferenciaBancariaController extends Controller
{
    public function index(Request $request)
    {
        $query = TransferenciaBancaria::with('recepcionAlmacen', 'creadoPor');

        if ($estatus = $request->input('estatus')) {
            $query->where('estatus', $estatus);
        }

        $transferencias = $query->orderByDesc('created_at')->paginate(15);

        return view('modulos.adm.transferencias_bancarias.index', compact('transferencias'));
    }

    public function create()
    {
        $recepciones = RecepcionAlmacen::aceptada()
            ->whereNotNull('folio_contra_recibo')
            ->with('ordenCompra.requisicion')
            ->orderByDesc('fecha_pago_programada')->get();

        $rfcs    = $recepciones->map(fn($r) => $r->ordenCompra?->proveedor_rfc)->filter()->unique()->values();
        $nombres = $recepciones->map(fn($r) => $r->ordenCompra?->proveedor_nombre)->filter()->unique()->values();

        $porRfc    = \App\Models\Proveedor::whereIn('rfc', $rfcs)->get()->keyBy('rfc');
        $porNombre = \App\Models\Proveedor::whereIn('nombre', $nombres)->get()->keyBy('nombre');

        $proveedorData = $recepciones->mapWithKeys(function ($r) use ($porRfc, $porNombre) {
            $rfc    = $r->ordenCompra?->proveedor_rfc;
            $nombre = $r->ordenCompra?->proveedor_nombre;

            $proveedor = ($rfc ? $porRfc->get($rfc) : null)
                ?? ($nombre ? $porNombre->get($nombre) : null);

            return [
                $r->id => [
                    'razon_social'        => $proveedor?->nombre ?? $nombre ?? '',
                    'cuenta_beneficiario' => $proveedor?->cuenta_bancaria ?? '',
                    'clabe'               => $proveedor?->clabe ?? '',
                    'rfc'                 => $proveedor?->rfc ?? $rfc ?? '',
                    'monto'               => (float) ($r->monto_ajustado ?? $r->monto_factura ?? 0),
                ],
            ];
        });

        return view('modulos.adm.transferencias_bancarias.create', compact('recepciones', 'proveedorData'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'recepcion_almacen_id'       => 'required|exists:recepciones_almacen,id',
            'cuenta_ordenante'           => 'required|string|max:30',
            'razon_social_beneficiario'  => 'required|string|max:255',
            'cuenta_beneficiario'        => 'required|string|max:30',
            'clabe_beneficiario'         => 'required|string|size:18',
            'rfc_beneficiario'           => 'required|string|max:13',
            'moneda'                     => 'required|string|in:MXN',
            'monto_transferencia'        => 'required|numeric|min:0.01',
            'monto_iva'                  => 'nullable|numeric|min:0',
            'fecha_transferencia'        => 'required|date',
            'referencia'                 => 'nullable|string|max:100',
            'concepto_pago'              => 'required|string|max:255',
            'monto_comision'             => 'nullable|numeric|min:0',
            'factura_validada'           => 'boolean',
            'cumple_fiscal'              => 'boolean',
        ]);

        $recepcion = RecepcionAlmacen::with('ordenCompra.requisicion')
            ->findOrFail($validated['recepcion_almacen_id']);

        // GATE 1: contra-recibo aceptado
        if ($recepcion->estatus !== 'aceptada') {
            return back()->with('error', 'El contra-recibo debe estar aceptado antes de crear la transferencia.');
        }
        // GATE 2: orden de compra autorizada
        if ($recepcion->ordenCompra->estatus !== 'autorizada') {
            return back()->with('error', 'La orden de compra no está autorizada.');
        }
        // GATE 3: requisición aprobada
        if ($recepcion->ordenCompra->requisicion->estatus !== 'aprobada') {
            return back()->with('error', 'La requisición no está aprobada.');
        }

        $anio = now()->year;
        $last = TransferenciaBancaria::where('folio_transferencia', 'like', "TB-{$anio}-%")
            ->orderByDesc('folio_transferencia')->value('folio_transferencia');
        $num   = $last ? ((int) substr($last, -4) + 1) : 1;
        $folio = sprintf('TB-%d-%04d', $anio, $num);

        $validated['folio_transferencia'] = $folio;
        $validated['orden_compra_id']     = $recepcion->orden_compra_id;
        $validated['requisicion_id']      = $recepcion->ordenCompra->requisicion_id;
        $validated['monto_iva']           = $validated['monto_iva'] ?? 0;
        $validated['monto_comision']      = $validated['monto_comision'] ?? 0;
        $validated['factura_validada']    = $request->boolean('factura_validada');
        $validated['cumple_fiscal']       = $request->boolean('cumple_fiscal');
        $validated['creado_por']          = $request->user()->id_usuario;
        $validated['estatus']             = 'pendiente_validacion';

        $transferencia = TransferenciaBancaria::create($validated);

        return redirect()->route('ADM.TransferenciasBancarias.show', $transferencia)
            ->with('success', "Transferencia {$folio} registrada.");
    }

    public function show(TransferenciaBancaria $transferenciaBancaria)
    {
        $transferenciaBancaria->load(
            'recepcionAlmacen.ordenCompra.requisicion',
            'validadoPor', 'autorizadoPor', 'creadoPor'
        );

        return view('modulos.adm.transferencias_bancarias.show', compact('transferenciaBancaria'));
    }

    public function validate(Request $request, TransferenciaBancaria $transferenciaBancaria)
    {
        if ($transferenciaBancaria->estatus !== 'pendiente_validacion') {
            return back()->with('error', 'La transferencia no está en estado pendiente de validación.');
        }

        if (!$transferenciaBancaria->expedienteCompleto()) {
            return back()->with('error', 'El expediente está incompleto. Verifique requisición, orden de compra, contra-recibo y validación fiscal.');
        }

        $transferenciaBancaria->update([
            'estatus'     => 'validada',
            'validado_por'=> $request->user()->id_usuario,
        ]);

        return back()->with('success', 'Transferencia validada.');
    }

    public function authorize(Request $request, TransferenciaBancaria $transferenciaBancaria)
    {
        $rol = $request->user()?->personal?->rol_clave;
        abort_if(!in_array($rol, ['director', 'director_admin', 'admin'], true), 403, 'Solo Dirección puede autorizar transferencias bancarias.');

        if ($transferenciaBancaria->estatus !== 'validada') {
            return back()->with('error', 'La transferencia debe estar validada antes de autorizar.');
        }

        $transferenciaBancaria->update([
            'estatus'       => 'autorizada',
            'autorizado_por'=> $request->user()->id_usuario,
        ]);

        return back()->with('success', 'Transferencia autorizada.');
    }

    public function execute(Request $request, TransferenciaBancaria $transferenciaBancaria)
    {
        $request->validate([
            'clave_rastreo_banco' => 'required|string|max:50',
            'confirmacion_banco'  => 'nullable|string|max:100',
        ]);

        if ($transferenciaBancaria->estatus !== 'autorizada') {
            return back()->with('error', 'La transferencia debe estar autorizada.');
        }

        $transferenciaBancaria->update([
            'estatus'             => 'transferida',
            'clave_rastreo_banco' => $request->clave_rastreo_banco,
            'confirmacion_banco'  => $request->confirmacion_banco,
            'transferido_en'      => now(),
        ]);

        return back()->with('success', 'Transferencia ejecutada. Se generaron 2 copias del comprobante.');
    }

    public function destroy(TransferenciaBancaria $transferenciaBancaria)
    {
        if ($transferenciaBancaria->estatus !== 'pendiente_validacion') {
            return back()->with('error', 'Solo se pueden eliminar transferencias pendientes de validación.');
        }

        $transferenciaBancaria->delete();

        return redirect()->route('ADM.TransferenciasBancarias.index')
            ->with('success', 'Transferencia bancaria eliminada.');
    }
}
