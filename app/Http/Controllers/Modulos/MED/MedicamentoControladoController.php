<?php

namespace App\Http\Controllers\Modulos\MED;

use App\Http\Controllers\Controller;
use App\Models\MedicamentoControlado;
use App\Models\Patient;
use Illuminate\Http\Request;

class MedicamentoControladoController extends Controller
{
    public function index(Request $request)
    {
        $query = MedicamentoControlado::with('patient', 'registradoPor');

        if ($patientId = $request->input('patient_id')) {
            $query->where('patient_id', $patientId);
        }

        if ($fecha = $request->input('fecha')) {
            $query->whereDate('fecha', $fecha);
        }

        if ($clave = $request->input('clave')) {
            $query->where('clave', $clave);
        }

        $registros = $query->orderByDesc('fecha')->orderByDesc('hora')->paginate(30);

        return view('modulos.med.medicamento-controlado.index', compact('registros'));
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

        return view('modulos.med.medicamento-controlado.create', compact(
            'patients', 'selectedPatientId', 'admissions'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id'         => 'required|exists:patients,id,deleted_at,NULL',
            'admission_id'       => 'nullable|exists:admissions,id',
            'fecha'              => 'required|date',
            'hora'               => 'required|date_format:H:i',
            'medicamento'        => 'required|string|max:150',
            'clave'              => 'required|integer|between:1,5',
            'presentacion'       => 'nullable|string|max:100',
            'cantidad'           => 'required|numeric|min:0.01',
            'unidad_cantidad'    => 'nullable|string|max:30',
            'via_administracion' => 'nullable|string|max:50',
            'nombre_autorizo'    => 'nullable|string|max:150',
            'nombre_administro'  => 'nullable|string|max:150',
            'observaciones'      => 'nullable|string',
        ]);

        $validated['registrado_por'] = $request->user()->id_usuario;

        MedicamentoControlado::create($validated);

        return redirect()
            ->route('MED.MedicamentoControlado.index', ['patient_id' => $validated['patient_id']])
            ->with('success', 'Registro de medicamento guardado.');
    }

    public function show(MedicamentoControlado $medicamento_controlado)
    {
        $medicamento_controlado->load('patient', 'registradoPor', 'admission');

        return view('modulos.med.medicamento-controlado.show', [
            'registro' => $medicamento_controlado,
        ]);
    }
}
