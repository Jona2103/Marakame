<?php

namespace App\Http\Controllers\Modulos\DIR\MED;

use App\Http\Controllers\Controller;
use App\Models\ValoracionMedica;
use Illuminate\Http\Request;

class ValoracionMedicaDirController extends Controller
{
    public function index(Request $request)
    {
        $query = ValoracionMedica::with('patient', 'medico');
        if ($patientId = $request->input('patient_id')) {
            $query->where('patient_id', $patientId);
        }
        if ($buscar = $request->input('buscar')) {
            $query->whereHas('patient', function ($q) use ($buscar) {
                $q->where('first_name', 'like', "%{$buscar}%")
                  ->orWhere('last_name', 'like', "%{$buscar}%");
            });
        }
        $valoraciones = $query->orderByDesc('fecha_valoracion')->paginate(15);
        return view('modulos.dir.med.valoracion-medica.index', compact('valoraciones'));
    }

    public function show(ValoracionMedica $valoracion_medica)
    {
        $valoracion_medica->load('patient', 'medico', 'seguimientos');
        return view('modulos.dir.med.valoracion-medica.show', compact('valoracion_medica'));
    }
}
