<?php

namespace App\Http\Controllers\Modulos\ADM;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Models\Patient;
use App\Models\Receipt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReciboController extends Controller
{
    public function index(Request $request)
    {
        $query = Receipt::with('patient', 'createdBy');

        if ($patientId = $request->input('patient_id')) {
            $query->where('patient_id', $patientId);
        }
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $receipts = $query->orderByDesc('created_at')->paginate(15);
        $totals = [
            'pending' => Receipt::pending()->sum('amount'),
            'paid'    => Receipt::paid()->sum('amount'),
        ];

        return view('modulos.adm.recibos.index', compact('receipts', 'totals'));
    }

    public function create(Request $request)
    {
        $patients = Patient::whereIn('status', ['active', 'discharged', 'follow_up'])
            ->orderBy('last_name')->get();

        $admisionData = Admission::select('patient_id', 'responsible_family_member', 'responsible_phone')
            ->whereIn('patient_id', $patients->pluck('id'))
            ->orderByDesc('admission_date')
            ->get()
            ->unique('patient_id')
            ->keyBy('patient_id')
            ->map(fn($a) => [
                'nombre'   => $a->responsible_family_member,
                'telefono' => $a->responsible_phone,
            ]);

        return view('modulos.adm.recibos.create', compact('patients', 'admisionData'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id'              => 'required|exists:patients,id,deleted_at,NULL',
            'admission_id'            => 'nullable|exists:admissions,id',
            'nombre_pagador'          => 'required|string|max:255',
            'direccion_pagador'       => 'nullable|string|max:255',
            'cp_pagador'              => 'nullable|string|max:5',
            'rfc_pagador'             => 'nullable|string|max:13',
            'telefono_pagador'        => 'nullable|string|max:15',
            'clave_paciente'          => 'nullable|string|max:20',
            'tipo_pago'               => 'required|in:tratamiento,programa_familiar,ambos',
            'monto_tratamiento'       => 'nullable|numeric|min:0',
            'monto_programa_familiar' => 'nullable|numeric|min:0',
            'amount'                  => 'required|numeric|min:0.01',
            'concept'                 => 'required|string|max:255',
            'importe_con_letra'       => 'nullable|string|max:500',
            'payment_method'          => 'required|in:transfer',
            'reference_number'        => 'nullable|string|max:255',
            'status'                  => 'required|in:pending,paid',
            'payment_date'            => 'nullable|date',
            'firma_pagador'           => 'boolean',
            'firma_receptor'          => 'boolean',
            'notes'                   => 'nullable|string',
        ]);

        $user = $request->user();
        $validated['created_by']  = $user->getKey();
        $validated['author_role'] = $user->role;
        $validated['firma_pagador']  = $request->boolean('firma_pagador');
        $validated['firma_receptor'] = $request->boolean('firma_receptor');

        $year     = now()->year;
        $lastFolio = Receipt::where('receipt_folio', 'like', "REC-{$year}-%")
            ->orderByDesc('receipt_folio')->value('receipt_folio');
        $nextNum = $lastFolio ? ((int) substr($lastFolio, -4) + 1) : 1;
        $validated['receipt_folio'] = sprintf('REC-%d-%04d', $year, $nextNum);

        if ($validated['status'] === 'paid' && !($validated['payment_date'] ?? null)) {
            $validated['payment_date'] = now()->toDateString();
        }

        $receipt = Receipt::create($validated);

        return redirect()->route('ADM.Recibos.show', $receipt)
            ->with('success', "Recibo {$receipt->receipt_folio} creado.");
    }

    public function show(Receipt $recibo)
    {
        $recibo->load('patient', 'admission', 'createdBy', 'verificadoPor');

        return view('modulos.adm.recibos.show', ['receipt' => $recibo]);
    }

    public function edit(Receipt $recibo)
    {
        $patients = Patient::whereIn('status', ['active', 'discharged', 'follow_up'])
            ->orderBy('last_name')->get();

        return view('modulos.adm.recibos.edit', ['receipt' => $recibo, 'patients' => $patients]);
    }

    public function update(Request $request, Receipt $recibo)
    {
        $validated = $request->validate([
            'amount'                  => 'required|numeric|min:0.01',
            'concept'                 => 'required|string|max:255',
            'nombre_pagador'          => 'nullable|string|max:255',
            'direccion_pagador'       => 'nullable|string|max:255',
            'cp_pagador'              => 'nullable|string|max:5',
            'rfc_pagador'             => 'nullable|string|max:13',
            'telefono_pagador'        => 'nullable|string|max:15',
            'tipo_pago'               => 'nullable|in:tratamiento,programa_familiar,ambos',
            'monto_tratamiento'       => 'nullable|numeric|min:0',
            'monto_programa_familiar' => 'nullable|numeric|min:0',
            'importe_con_letra'       => 'nullable|string|max:500',
            'payment_method'          => 'required|in:transfer',
            'reference_number'        => 'nullable|string|max:255',
            'status'                  => 'required|in:pending,paid,cancelled,refunded',
            'payment_date'            => 'nullable|date',
            'firma_pagador'           => 'boolean',
            'firma_receptor'          => 'boolean',
            'fecha_deposito_banco'    => 'nullable|date',
            'referencia_deposito_banco'=> 'nullable|string|max:100',
            'notes'                   => 'nullable|string',
        ]);

        $validated['firma_pagador']  = $request->boolean('firma_pagador');
        $validated['firma_receptor'] = $request->boolean('firma_receptor');

        if ($validated['status'] === 'paid' && !($validated['payment_date'] ?? null)) {
            $validated['payment_date'] = now()->toDateString();
        }

        $recibo->update($validated);

        return redirect()->route('ADM.Recibos.show', $recibo)
            ->with('success', 'Recibo actualizado.');
    }

    public function destroy(Receipt $recibo)
    {
        $recibo->delete();

        return redirect()->route('ADM.Recibos.index')
            ->with('success', 'Recibo eliminado.');
    }

    public function datosSocioeconomico(Patient $patient)
    {
        $admission = Admission::where('patient_id', $patient->id)
            ->orderByDesc('admission_date')
            ->first();

        $patientName   = trim(($patient->first_name ?? '') . ' ' . ($patient->last_name ?? ''));
        $responsibleName = $admission?->responsible_family_member;

        $socio = DB::table('socioeconomico')
            ->whereNull('deleted_at')
            ->where(function ($q) use ($patientName, $responsibleName) {
                if ($patientName) {
                    $q->orWhere('beneficiario_nombre', 'like', "%{$patientName}%");
                }
                if ($responsibleName) {
                    $q->orWhere('se_nombre_completo', 'like', "%{$responsibleName}%");
                    $q->orWhere('firma_solicitante_nombre', 'like', "%{$responsibleName}%");
                }
            })
            ->orderByDesc('created_at')
            ->first();

        if (!$socio) {
            return response()->json([
                'found'          => false,
                'nombre_pagador' => $responsibleName,
                'telefono_pagador' => $admission?->responsible_phone,
            ]);
        }

        $direccion = implode(', ', array_filter([
            $socio->direccion_calle,
            $socio->colonia,
            $socio->municipio,
        ]));

        return response()->json([
            'found'              => true,
            'nombre_pagador'     => $socio->se_nombre_completo ?: $responsibleName,
            'telefono_pagador'   => $socio->celular ?: $socio->tel_fijo ?: $admission?->responsible_phone,
            'direccion_pagador'  => $direccion,
            'cp_pagador'         => $socio->cp,
            'monto_tratamiento'  => $socio->costo_tratamiento ? (float) $socio->costo_tratamiento : null,
            'dias_tratamiento'   => $socio->dias_tratamiento ?? null,
        ]);
    }

    public function verify(Request $request, Receipt $recibo)
    {
        if ($recibo->verificado_por) {
            return back()->with('error', 'El recibo ya fue verificado.');
        }

        $recibo->update([
            'verificado_por' => $request->user()->id_usuario,
            'verificado_en'  => now(),
        ]);

        return back()->with('success', 'Recibo verificado correctamente.');
    }
}
