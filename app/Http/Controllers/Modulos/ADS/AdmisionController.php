<?php

namespace App\Http\Controllers\Modulos\ADS;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Models\Patient;
use Illuminate\Http\Request;

class AdmisionController extends Controller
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

        return view('modulos.ads.admisiones.index', compact('admissions'));
    }

    public function create()
    {
        $patients = Patient::whereIn('status', ['scheduled', 'lead'])
            ->orderBy('last_name')
            ->get();

        return view('modulos.ads.admisiones.create', compact('patients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id'                => 'required|exists:patients,id',
            'admission_date'            => 'required|date',
            'admission_type'            => 'required|in:voluntary,involuntary,judicial',
            'bed_number'                => 'nullable|string|max:10',
            'admission_reason'          => 'required|string',
            'belongings_inventory'      => 'nullable|string',
            'responsible_family_member' => 'nullable|string|max:255',
            'responsible_relationship'  => 'nullable|string|max:50',
            'responsible_phone'         => 'nullable|string|max:20',
        ]);

        $user = $request->user();
        $validated['admitted_by'] = $user->id;
        $validated['author_role'] = $user->role;
        $validated['status']      = 'active';

        $admission = Admission::create($validated);

        $admission->patient->update(['status' => 'active']);

        return redirect()
            ->route('ADS.Admisiones.show', $admission)
            ->with('success', 'Ingreso registrado exitosamente.');
    }

    public function show(Admission $admision)
    {
        $admision->load('patient', 'admittedBy', 'receipts');

        return view('modulos.ads.admisiones.show', ['admission' => $admision]);
    }

    public function edit(Admission $admision)
    {
        return view('modulos.ads.admisiones.edit', ['admission' => $admision]);
    }

    public function update(Request $request, Admission $admision)
    {
        $validated = $request->validate([
            'bed_number'                => 'nullable|string|max:10',
            'discharge_date'            => 'nullable|date|after:admission_date',
            'discharge_reason'          => 'nullable|string',
            'discharge_recommendations' => 'nullable|string',
            'discharge_type'            => 'nullable|string|max:50',
            'status'                    => 'required|in:active,discharged,transferred,deceased',
        ]);

        $admision->update($validated);

        if ($validated['status'] === 'discharged') {
            $admision->patient->update(['status' => 'discharged']);
        }

        return redirect()
            ->route('ADS.Admisiones.show', $admision)
            ->with('success', 'Admisión actualizada.');
    }

    public function destroy(Admission $admision)
    {
        $admision->delete();

        return redirect()
            ->route('ADS.Admisiones.index')
            ->with('success', 'Registro de admisión eliminado.');
    }
}
