<?php

namespace App\Http\Controllers\Modulos\DIR\MED;

use App\Http\Controllers\Controller;
use App\Models\ReferenciaMedica;
use Illuminate\Http\Request;

class ReferenciaMedicaDirController extends Controller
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
        $referencias = $query->orderByDesc('fecha_referencia')->paginate(20);
        return view('modulos.dir.med.referencia-medica.index', compact('referencias'));
    }

    public function show(ReferenciaMedica $referenciaMedica)
    {
        $referenciaMedica->load('patient', 'medico');
        return view('modulos.dir.med.referencia-medica.show', compact('referenciaMedica'));
    }
}
