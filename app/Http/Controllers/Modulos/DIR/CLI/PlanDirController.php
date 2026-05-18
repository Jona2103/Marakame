<?php

namespace App\Http\Controllers\Modulos\DIR\CLI;

use App\Http\Controllers\Controller;
use App\Models\TreatmentPlan;
use Illuminate\Http\Request;

class PlanDirController extends Controller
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

        $plans = $query->orderByDesc('plan_date')->paginate(15);
        return view('modulos.dir.cli.planes.index', compact('plans'));
    }

    public function show(TreatmentPlan $plane)
    {
        $plane->load('patient', 'createdBy', 'approvedBy', 'sessions');
        return view('modulos.dir.cli.planes.show', compact('plane'));
    }
}
