<?php

namespace App\Http\Controllers\Modulos\MED;

use App\Http\Controllers\Controller;
use App\Models\BitacoraMedica;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BitacoraMedicaController extends Controller
{
    public function index(Request $request)
    {
        $query = BitacoraMedica::with(['patient', 'medico'])
            ->orderByDesc('fecha')
            ->orderByDesc('hora');

        if ($patientId = $request->input('patient_id')) {
            $query->where('patient_id', $patientId);
        }

        if ($tipo = $request->input('tipo')) {
            $query->where('tipo', $tipo);
        }

        $bitacoras = $query->paginate(20)->withQueryString();

        $pacientes = Patient::active()->orderBy('first_name')->get(['id', 'first_name', 'last_name']);

        return view('modulos.med.bitacora-medica.index', compact('bitacoras', 'pacientes'));
    }

    public function create(Request $request)
    {
        $pacientes = Patient::active()->orderBy('first_name')->get(['id', 'first_name', 'last_name', 'folio']);

        $patientId = $request->input('patient_id');
        $patient = $patientId ? Patient::active()->with('activeAdmission')->find($patientId) : null;

        return view('modulos.med.bitacora-medica.create', compact('pacientes', 'patient'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id'  => 'required|exists:patients,id',
            'fecha'       => 'required|date|before_or_equal:today',
            'hora'        => 'required|date_format:H:i',
            'tipo'        => 'required|in:' . implode(',', array_keys(BitacoraMedica::$tipos)),
            'descripcion' => 'required|string|max:5000',
        ]);

        $patient = Patient::active()->with('activeAdmission')->findOrFail($validated['patient_id']);

        $validated['admission_id'] = $patient->activeAdmission?->id;
        $validated['personal_id']  = auth()->user()->id_usuario;
        $validated['firmado_por']  = auth()->user()->name;

        $bitacora = BitacoraMedica::create($validated);

        return redirect()->route('MED.BitacoraMedica.show', $bitacora)
            ->with('success', 'Nota de bitácora registrada correctamente.');
    }

    public function show(BitacoraMedica $bitacoraMedica)
    {
        $bitacoraMedica->load(['patient', 'admission', 'medico']);

        return view('modulos.med.bitacora-medica.show', compact('bitacoraMedica'));
    }

    public function edit(BitacoraMedica $bitacoraMedica)
    {
        return view('modulos.med.bitacora-medica.edit', compact('bitacoraMedica'));
    }

    public function update(Request $request, BitacoraMedica $bitacoraMedica)
    {
        $validated = $request->validate([
            'fecha'       => 'required|date|before_or_equal:today',
            'hora'        => 'required|date_format:H:i',
            'tipo'        => 'required|in:' . implode(',', array_keys(BitacoraMedica::$tipos)),
            'descripcion' => 'required|string|max:5000',
        ]);

        $bitacoraMedica->update($validated);

        return redirect()->route('MED.BitacoraMedica.show', $bitacoraMedica)
            ->with('success', 'Nota de bitácora actualizada correctamente.');
    }
}
