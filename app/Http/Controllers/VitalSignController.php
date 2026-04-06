<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\VitalSign;
use Illuminate\Http\Request;

class VitalSignController extends Controller
{
    public function index(Request $request)
    {
        $query = VitalSign::with('patient', 'recordedBy');

        if ($patientId = $request->input('patient_id')) {
            $query->where('patient_id', $patientId);
        }

        if ($request->boolean('alerts_only')) {
            $query->alerts();
        }

        $vitalSigns = $query->orderByDesc('recorded_at')->paginate(20);

        return view('medical.vitals.index', compact('vitalSigns'));
    }

    public function create(Request $request)
    {
        $patients = Patient::active()->orderBy('last_name')->get();
        $selectedPatientId = $request->input('patient_id');

        return view('medical.vitals.create', compact('patients', 'selectedPatientId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id'        => 'required|exists:patients,id',
            'recorded_at'       => 'required|date',
            'temperature'       => 'nullable|numeric|between:34,42',
            'systolic_bp'       => 'nullable|integer|between:60,250',
            'diastolic_bp'      => 'nullable|integer|between:30,150',
            'heart_rate'        => 'nullable|integer|between:30,220',
            'respiratory_rate'  => 'nullable|integer|between:8,60',
            'oxygen_saturation' => 'nullable|integer|between:50,100',
            'weight'            => 'nullable|numeric|between:20,300',
            'glucose_level'     => 'nullable|integer|between:20,600',
            'pain_scale'        => 'nullable|string|max:5',
            'observations'      => 'nullable|string',
        ]);

        $user = $request->user();
        $validated['recorded_by'] = $user->id;
        $validated['author_role'] = $user->role;

        // Alertas automáticas por valores fuera de rango
        $validated['is_alert_triggered'] = $this->checkAlerts($validated);

        VitalSign::create($validated);

        return redirect()
            ->route('vitals.index', ['patient_id' => $validated['patient_id']])
            ->with('success', 'Signos vitales registrados.');
    }

    public function show(VitalSign $vital)
    {
        $vital->load('patient', 'recordedBy');

        return view('medical.vitals.show', compact('vital'));
    }

    /**
     * Verifica si los signos vitales disparan alerta.
     */
    private function checkAlerts(array $data): bool
    {
        return ($data['systolic_bp'] ?? 0) > 180
            || ($data['diastolic_bp'] ?? 0) > 110
            || ($data['heart_rate'] ?? 999) < 50
            || ($data['heart_rate'] ?? 0) > 150
            || ($data['oxygen_saturation'] ?? 100) < 90
            || ($data['temperature'] ?? 36) > 39
            || ($data['glucose_level'] ?? 100) > 300
            || ($data['glucose_level'] ?? 100) < 50;
    }
}
