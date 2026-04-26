<?php

namespace App\Http\Controllers\Modulos\MED;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\ReferenciaMedica;
use Illuminate\Http\Request;

class ReferenciaMedicaController extends Controller
{
    public function index(Request $request)
    {
        $query = ReferenciaMedica::with('patient', 'medico');

        if ($patientId = $request->input('patient_id')) {
            $query->where('patient_id', $patientId);
        }

        if ($tipo = $request->input('tipo')) {
            $query->where('tipo', $tipo);
        }

        if ($request->boolean('urgencias')) {
            $query->urgencias();
        }

        $referencias = $query->orderByDesc('fecha')->paginate(20);

        return view('modulos.med.referencia-medica.index', compact('referencias'));
    }

    public function create(Request $request)
    {
        $patients = Patient::active()->orderBy('last_name')->get();
        $selectedPatientId = $request->input('patient_id');

        $admissions = collect();
        if ($selectedPatientId) {
            $patient    = Patient::find($selectedPatientId);
            $admissions = $patient?->admissions()->orderByDesc('admission_date')->get() ?? collect();
        }

        return view('modulos.med.referencia-medica.create', compact(
            'patients', 'selectedPatientId', 'admissions'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id'               => 'required|exists:patients,id,deleted_at,NULL',
            'admission_id'             => 'nullable|exists:admissions,id',
            'cedula_profesional'       => 'nullable|string|max:30',
            'tipo'                     => 'required|in:referencia,contrarreferencia',
            'es_urgencia'              => 'boolean',
            'fecha'                    => 'required|date',
            'motivo_envio'             => 'required|string',
            'diagnostico'              => 'nullable|string',
            'establecimiento_nombre'   => 'nullable|string|max:200',
            'establecimiento_domicilio'=> 'nullable|string',
            'nombre_traslado'          => 'nullable|string|max:150',
            'cargo_traslado'           => 'nullable|string|max:100',
            'condicion_paciente'       => 'nullable|string',
            'indicaciones'             => 'nullable|string',
            'observaciones'            => 'nullable|string',
        ]);

        $validated['medico_id']   = $request->user()->id_usuario;
        $validated['es_urgencia'] = $request->boolean('es_urgencia');

        $referencia = ReferenciaMedica::create($validated);

        return redirect()
            ->route('MED.ReferenciaMedica.show', $referencia)
            ->with('success', ucfirst($validated['tipo']).' registrada.');
    }

    public function show(ReferenciaMedica $referencia_medica)
    {
        $referencia_medica->load('patient', 'medico', 'admission');

        return view('modulos.med.referencia-medica.show', [
            'referencia' => $referencia_medica,
        ]);
    }
}
