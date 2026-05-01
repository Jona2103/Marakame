<?php

namespace App\Http\Controllers\Modulos\CLI;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\TreatmentPlan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PlanTratamientoController extends Controller
{
    public function index(Request $request)
    {
        $query = TreatmentPlan::with('patient', 'createdBy', 'approvedBy');

        if ($patientId = $request->input('patient_id')) {
            $query->where('patient_id', $patientId);
        }

        if ($buscar = $request->input('buscar')) {
            $query->whereHas('patient', function ($q) use ($buscar) {
                $q->where('first_name', 'like', "%{$buscar}%")
                  ->orWhere('last_name', 'like', "%{$buscar}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($request->boolean('needs_review')) {
            $query->needsReview();
        }

        $plans = $query->orderByDesc('plan_date')->paginate(15);

        return view('modulos.cli.planes.index', compact('plans'));
    }

    public function create(Request $request)
    {
        $patients = Patient::active()->orderBy('last_name')->get();
        $selectedPatientId = $request->input('patient_id');

        return view('modulos.cli.planes.create', compact('patients', 'selectedPatientId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id'           => 'required|exists:patients,id,deleted_at,NULL',
            'plan_date'            => 'required|date|after_or_equal:today',
            'diagnosis_summary'    => 'required|string',
            'treatment_objectives' => 'required|string',
            'pharmacological_plan' => 'nullable|string',
            'psychological_plan'   => 'nullable|string',
            'nursing_plan'         => 'nullable|string',
            'nutritional_plan'     => 'nullable|string',
            'social_work_plan'     => 'nullable|string',
            'estimated_stay_days'  => 'nullable|integer|min:1',
            'next_review_date'     => 'nullable|date|after_or_equal:today',
        ]);

        $user = $request->user();
        $validated['created_by']  = $user->getKey();
        $validated['author_role'] = $user->role;
        $validated['status']      = 'draft';

        $plan = TreatmentPlan::create($validated);

        return redirect()
            ->route('CLI.Planes.show', ['plane' => $plan->id])
            ->with('success', 'Plan de tratamiento creado como borrador.');
    }

    public function show(TreatmentPlan $plane)
    {
        $plane->load('patient', 'createdBy', 'approvedBy');

        return view('modulos.cli.planes.show', ['plan' => $plane]);
    }

    public function edit(TreatmentPlan $plane)
    {
        return view('modulos.cli.planes.edit', ['plan' => $plane]);
    }

    public function update(Request $request, TreatmentPlan $plane)
    {
        $user = $request->user();
        $validated = $request->validate([
            'diagnosis_summary'    => 'required|string',
            'treatment_objectives' => 'required|string',
            'pharmacological_plan' => 'nullable|string',
            'psychological_plan'   => 'nullable|string',
            'nursing_plan'         => 'nullable|string',
            'nutritional_plan'     => 'nullable|string',
            'social_work_plan'     => 'nullable|string',
            'estimated_stay_days'  => 'nullable|integer|min:1',
            'next_review_date'     => 'nullable|date|after_or_equal:today',
            'status'               => 'nullable|in:draft,active,completed,revised',
        ]);

        if (isset($validated['pharmacological_plan']) && !$user->hasAnyRole(['director', 'doctor'])) {
            unset($validated['pharmacological_plan']);
        }

        $plane->update($validated);

        return redirect()
            ->route('CLI.Planes.show', ['plane' => $plane->id])
            ->with('success', 'Plan de tratamiento actualizado.');
    }

    public function pdf(TreatmentPlan $plane)
    {
        $plane->load('patient', 'createdBy', 'approvedBy');

        $pdf = Pdf::loadView('modulos.cli.planes.pdf', ['plan' => $plane])
            ->setPaper('letter', 'portrait');

        $nombre = $plane->patient?->last_name ?? 'paciente';
        return $pdf->stream('plan_tratamiento_' . $nombre . '_' . $plane->id . '.pdf');
    }

    public function approve(Request $request, TreatmentPlan $plane)
    {
        $user = $request->user();

        if (!$user->hasAnyRole(['director', 'doctor'])) {
            abort(403, 'Solo el médico psiquiatra puede aprobar planes.');
        }

        $plane->update([
            'approved_by' => $user->getKey(),
            'status'      => 'active',
        ]);

        return redirect()
            ->route('CLI.Planes.show', ['plane' => $plane->id])
            ->with('success', 'Plan de tratamiento aprobado y activado.');
    }
}
