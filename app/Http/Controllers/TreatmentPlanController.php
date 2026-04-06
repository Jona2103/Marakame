<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\TreatmentPlan;
use Illuminate\Http\Request;

class TreatmentPlanController extends Controller
{
    public function index(Request $request)
    {
        $query = TreatmentPlan::with('patient', 'createdBy', 'approvedBy');

        if ($patientId = $request->input('patient_id')) {
            $query->where('patient_id', $patientId);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($request->boolean('needs_review')) {
            $query->needsReview();
        }

        $plans = $query->orderByDesc('plan_date')->paginate(15);

        return view('clinical.plans.index', compact('plans'));
    }

    public function create(Request $request)
    {
        $patients = Patient::active()->orderBy('last_name')->get();
        $selectedPatientId = $request->input('patient_id');

        return view('clinical.plans.create', compact('patients', 'selectedPatientId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id'           => 'required|exists:patients,id',
            'plan_date'            => 'required|date',
            'diagnosis_summary'    => 'required|string',
            'treatment_objectives' => 'required|string',
            'pharmacological_plan' => 'nullable|string',
            'psychological_plan'   => 'nullable|string',
            'nursing_plan'         => 'nullable|string',
            'nutritional_plan'     => 'nullable|string',
            'social_work_plan'     => 'nullable|string',
            'estimated_stay_days'  => 'nullable|integer|min:1',
            'next_review_date'     => 'nullable|date|after:today',
        ]);

        $user = $request->user();
        $validated['created_by']  = $user->id;
        $validated['author_role'] = $user->role;
        $validated['status']      = 'draft';

        $plan = TreatmentPlan::create($validated);

        return redirect()
            ->route('plans.show', $plan)
            ->with('success', 'Plan de tratamiento creado como borrador.');
    }

    public function show(TreatmentPlan $plan)
    {
        $plan->load('patient', 'createdBy', 'approvedBy');

        return view('clinical.plans.show', compact('plan'));
    }

    public function edit(TreatmentPlan $plan)
    {
        return view('clinical.plans.edit', compact('plan'));
    }

    public function update(Request $request, TreatmentPlan $plan)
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
            'next_review_date'     => 'nullable|date|after:today',
            'status'               => 'nullable|in:draft,active,completed,revised',
        ]);

        // NOM-028: Solo doctor puede editar plan farmacológico
        if (isset($validated['pharmacological_plan']) && !$user->hasAnyRole(['director', 'doctor'])) {
            unset($validated['pharmacological_plan']);
        }

        $plan->update($validated);

        return redirect()
            ->route('plans.show', $plan)
            ->with('success', 'Plan de tratamiento actualizado.');
    }

    /**
     * Aprobar plan (solo psiquiatra/director).
     */
    public function approve(Request $request, TreatmentPlan $plan)
    {
        $user = $request->user();

        if (!$user->hasAnyRole(['director', 'doctor'])) {
            abort(403, 'Solo el médico psiquiatra puede aprobar planes.');
        }

        $plan->update([
            'approved_by' => $user->id,
            'status'      => 'active',
        ]);

        return redirect()
            ->route('plans.show', $plan)
            ->with('success', 'Plan de tratamiento aprobado y activado.');
    }
}
