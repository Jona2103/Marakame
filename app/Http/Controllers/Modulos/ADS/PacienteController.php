<?php

namespace App\Http\Controllers\Modulos\ADS;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\Request;

class PacienteController extends Controller
{
    public function index(Request $request)
    {
        $query = Patient::query();

        if ($search = $request->input('search')) {
            $query->search($search);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $patients = $query->orderByDesc('created_at')->paginate(15);

        return view('modulos.ads.pacientes.index', compact('patients'));
    }

    public function create()
    {
        return view('modulos.ads.pacientes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name'   => 'required|string|max:255',
            'last_name'    => 'required|string|max:255',
            'middle_name'  => 'nullable|string|max:255',
            'birth_date'   => 'required|date|before:today',
            'gender'       => 'required|in:M,F,NB',
            'curp'         => 'nullable|string|size:18|unique:patients,curp',
            'phone'        => 'nullable|string|max:20',
            'emergency_phone'                => 'nullable|string|max:20',
            'emergency_contact_name'         => 'nullable|string|max:255',
            'emergency_contact_relationship' => 'nullable|string|max:255',
            'address'      => 'nullable|string',
            'city'         => 'nullable|string|max:100',
            'state'        => 'nullable|string|max:50',
            'zip'          => 'nullable|string|max:10',
            'blood_type'   => 'nullable|string|max:5',
            'allergies'    => 'nullable|string',
            'primary_diagnosis_cie10'   => 'nullable|string|max:10',
            'secondary_diagnosis_cie10' => 'nullable|string|max:10',
            'pre_diagnosis_notes'       => 'nullable|string',
            'status'       => 'nullable|in:lead,scheduled,active,discharged,follow_up',
        ]);

        $year = now()->year;
        $lastFolio = Patient::where('folio', 'like', "MK-{$year}-%")
            ->orderByDesc('folio')
            ->value('folio');

        $nextNum = 1;
        if ($lastFolio) {
            $lastNum = (int) substr($lastFolio, -3);
            $nextNum = $lastNum + 1;
        }
        $validated['folio']  = sprintf('MK-%d-%03d', $year, $nextNum);
        $validated['status'] = $validated['status'] ?? 'lead';

        $patient = Patient::create($validated);

        return redirect()
            ->route('ADS.Pacientes.show', $patient)
            ->with('success', "Paciente {$patient->full_name} registrado exitosamente.");
    }

    public function show(Patient $paciente)
    {
        $paciente->load([
            'activeAdmission',
            'latestVitals',
            'activeTreatmentPlan',
            'therapySessions'   => fn($q) => $q->orderByDesc('session_date')->take(10),
            'evolutionNotes'    => fn($q) => $q->with('author')->orderByDesc('note_date')->take(10),
            'receipts'          => fn($q) => $q->orderByDesc('created_at')->take(10),
            'clinicalDocuments' => fn($q) => $q->orderByDesc('created_at')->take(10),
            'vitalSigns'        => fn($q) => $q->orderByDesc('recorded_at')->take(20),
        ]);

        return view('modulos.ads.pacientes.show', ['patient' => $paciente]);
    }

    public function edit(Patient $paciente)
    {
        return view('modulos.ads.pacientes.edit', ['patient' => $paciente]);
    }

    public function update(Request $request, Patient $paciente)
    {
        $validated = $request->validate([
            'first_name'   => 'required|string|max:255',
            'last_name'    => 'required|string|max:255',
            'middle_name'  => 'nullable|string|max:255',
            'birth_date'   => 'required|date|before:today',
            'gender'       => 'required|in:M,F,NB',
            'curp'         => "nullable|string|size:18|unique:patients,curp,{$paciente->id}",
            'phone'        => 'nullable|string|max:20',
            'emergency_phone'                => 'nullable|string|max:20',
            'emergency_contact_name'         => 'nullable|string|max:255',
            'emergency_contact_relationship' => 'nullable|string|max:255',
            'address'      => 'nullable|string',
            'city'         => 'nullable|string|max:100',
            'state'        => 'nullable|string|max:50',
            'zip'          => 'nullable|string|max:10',
            'blood_type'   => 'nullable|string|max:5',
            'allergies'    => 'nullable|string',
            'primary_diagnosis_cie10'   => 'nullable|string|max:10',
            'secondary_diagnosis_cie10' => 'nullable|string|max:10',
            'pre_diagnosis_notes'       => 'nullable|string',
            'status'       => 'required|in:lead,scheduled,active,discharged,follow_up',
        ]);

        $paciente->update($validated);

        return redirect()
            ->route('ADS.Pacientes.show', $paciente)
            ->with('success', 'Datos del paciente actualizados.');
    }

    public function destroy(Patient $paciente)
    {
        $paciente->delete();

        return redirect()
            ->route('ADS.Pacientes.index')
            ->with('success', "Paciente {$paciente->full_name} dado de baja.");
    }
}
