<?php

namespace App\Http\Controllers\Modulos\MED;

use App\Http\Controllers\Controller;
use App\Models\InventarioMedico;
use App\Models\MovimientoInventarioMedico;
use App\Models\Patient;
use Illuminate\Http\Request;

class DispensacionMaterialController extends Controller
{
    public function create()
    {
        $items = InventarioMedico::orderBy('nombre')->get();
        $patients = Patient::active()->orderBy('last_name')->get();
        
        return view('modulos.med.inventario-medico.dispense', compact('items', 'patients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'inventario_medico_id' => 'required|exists:inventario_medico,id',
            'patient_id'           => 'nullable|exists:patients,id',
            'cantidad'             => 'required|integer|min:1',
            'notas'                => 'nullable|string|max:500',
        ]);

        $item = InventarioMedico::findOrFail($validated['inventario_medico_id']);

        if ($item->stock_actual < $validated['cantidad']) {
            return back()->withInput()->with('error', 'Stock insuficiente. Stock actual: ' . $item->stock_actual);
        }

        $patientInfo = '';
        if ($validated['patient_id']) {
            $patient = Patient::find($validated['patient_id']);
            $patientInfo = ' para paciente ' . $patient->full_name;
        }

        MovimientoInventarioMedico::create([
            'inventario_medico_id' => $item->id,
            'tipo_movimiento'      => 'salida',
            'cantidad'             => $validated['cantidad'],
            'tipo_referencia'      => 'DispensacionManual',
            'referencia_id'        => $validated['patient_id'], // Podríamos guardar el ID del paciente como referencia
            'notas'                => 'Dispensación manual' . $patientInfo . '. ' . ($validated['notas'] ?? ''),
            'creado_por'           => $request->user()->id_usuario,
        ]);

        return redirect()->route('MED.InventarioMedico.index')
            ->with('success', 'Material dispensado y descontado del inventario médico correctamente.');
    }
}
