<?php

namespace App\Http\Controllers\Modulos\DIR\MED;

use App\Http\Controllers\Controller;
use App\Models\HistoriaClinica;
use Illuminate\Http\Request;

class HistoriaClinicaDirController extends Controller
{
    public function index(Request $request)
    {
        $query = HistoriaClinica::with('patient', 'medico');
        if ($patientId = $request->input('patient_id')) {
            $query->where('patient_id', $patientId);
        }
        if ($buscar = $request->input('buscar')) {
            $query->whereHas('patient', function ($q) use ($buscar) {
                $q->where('first_name', 'like', "%{$buscar}%")
                  ->orWhere('last_name', 'like', "%{$buscar}%");
            });
        }
        $historias = $query->orderByDesc('fecha_elaboracion')->paginate(15);
        return view('modulos.dir.med.historia-clinica.index', compact('historias'));
    }

    public function show(HistoriaClinica $historia_clinica)
    {
        $historia_clinica->load('patient', 'medico');
        return view('modulos.dir.med.historia-clinica.show', compact('historia_clinica'));
    }
}
