<?php

namespace App\Http\Controllers\Modulos\DIR\MED;

use App\Http\Controllers\Controller;
use App\Models\NotaEvolucion;
use Illuminate\Http\Request;

class NotaEvolucionDirController extends Controller
{
    public function index(Request $request)
    {
        $query = NotaEvolucion::with('patient', 'medico');
        if ($patientId = $request->input('patient_id')) {
            $query->where('patient_id', $patientId);
        }
        if ($buscar = $request->input('buscar')) {
            $query->whereHas('patient', function ($q) use ($buscar) {
                $q->where('first_name', 'like', "%{$buscar}%")
                  ->orWhere('last_name', 'like', "%{$buscar}%");
            });
        }
        $notas = $query->orderByDesc('fecha_nota')->paginate(15);
        return view('modulos.dir.med.nota-evolucion.index', compact('notas'));
    }

    public function show(NotaEvolucion $nota)
    {
        $nota->load('patient', 'medico');
        return view('modulos.dir.med.nota-evolucion.show', compact('nota'));
    }
}
