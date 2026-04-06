<?php

namespace App\Http\Controllers;

use App\Models\Admission;
use App\Models\Patient;
use Illuminate\Http\Request;

class AdmissionController extends Controller
{
    public function index(Request $request)
    {
        $query = Admission::with('patient', 'admittedBy');

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        } else {
            $query->active();
        }

        $admissions = $query->orderByDesc('admission_date')->paginate(15);

        return view('admissions.index', compact('admissions'));
    }

    public function create()
    {
        $patients = Patient::whereIn('status', ['scheduled', 'lead'])
            ->orderBy('last_name')
            ->get();

        return view('admissions.create', compact('patients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id'               => 'required|exists:patients,id',
            'admission_date'           => 'required|date',
            'admission_type'           => 'required|in:voluntary,involuntary,judicial',
            'bed_number'               => 'nullable|string|max:10',
            'admission_reason'         => 'required|string',
            'belongings_inventory'     => 'nullable|string',
            'responsible_family_member' => 'nullable|string|max:255',
            'responsible_relationship'  => 'nullable|string|max:50',
            'responsible_phone'         => 'nullable|string|max:20',
        ]);

        $user = $request->user();
        $validated['admitted_by']  = $user->id;
        $validated['author_role']  = $user->role;
        $validated['status']       = 'active';

        $admission = Admission::create($validated);

        // Actualizar estatus del paciente a 'active'
        $admission->patient->update(['status' => 'active']);

        return redirect()
            ->route('admissions.show', $admission)
            ->with('success', 'Ingreso registrado exitosamente.');
    }

    public function show(Admission $admission)
    {
        $admission->load('patient', 'admittedBy', 'receipts');

        return view('admissions.show', compact('admission'));
    }

    public function edit(Admission $admission)
    {
        return view('admissions.edit', compact('admission'));
    }

    public function update(Request $request, Admission $admission)
    {
        $validated = $request->validate([
            'bed_number'                 => 'nullable|string|max:10',
            'discharge_date'             => 'nullable|date|after:admission_date',
            'discharge_reason'           => 'nullable|string',
            'discharge_recommendations'  => 'nullable|string',
            'discharge_type'             => 'nullable|string|max:50',
            'status'                     => 'required|in:active,discharged,transferred,deceased',
        ]);

        $admission->update($validated);

        // Si se da de alta, actualizar estatus del paciente
        if ($validated['status'] === 'discharged') {
            $admission->patient->update(['status' => 'discharged']);
        }

        return redirect()
            ->route('admissions.show', $admission)
            ->with('success', 'Admisión actualizada.');
    }

    public function destroy(Admission $admission)
    {
        $admission->delete();

        return redirect()
            ->route('admissions.index')
            ->with('success', 'Registro de admisión eliminado.');
    }
}
