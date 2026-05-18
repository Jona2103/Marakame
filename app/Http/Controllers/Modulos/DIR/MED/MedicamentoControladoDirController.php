<?php

namespace App\Http\Controllers\Modulos\DIR\MED;

use App\Http\Controllers\Controller;
use App\Models\MedicamentoControlado;
use Illuminate\Http\Request;

class MedicamentoControladoDirController extends Controller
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
        $medicamentos = $query->orderByDesc('fecha')->paginate(20);
        return view('modulos.dir.med.medicamento-controlado.index', compact('medicamentos'));
    }

    public function show(MedicamentoControlado $medicamentoControlado)
    {
        $medicamentoControlado->load('patient', 'registradoPor');
        return view('modulos.dir.med.medicamento-controlado.show', compact('medicamentoControlado'));
    }
}
