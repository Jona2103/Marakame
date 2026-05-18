<?php

namespace App\Http\Controllers\Modulos\DIR\MED;

use App\Http\Controllers\Controller;
use App\Models\VitalSign;
use Illuminate\Http\Request;

class SignosVitalesDirController extends Controller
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
        return view('modulos.dir.med.signos-vitales.index', compact('vitalSigns'));
    }

    public function show(VitalSign $vitalSign)
    {
        $vitalSign->load('patient', 'recordedBy');
        return view('modulos.dir.med.signos-vitales.show', compact('vitalSign'));
    }
}
