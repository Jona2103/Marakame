<?php

namespace App\Http\Controllers\Modulos\MED;

use App\Http\Controllers\Controller;
use App\Models\NotaEvolucion;
use App\Models\Patient;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class NotaEvolucionController extends Controller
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

        $notas = $query->orderByDesc('fecha')->orderByDesc('hora')->paginate(25);

        return view('modulos.med.nota-evolucion.index', compact('notas'));
    }

    public function create(Request $request)
    {
        $patients = Patient::active()->orderBy('last_name')->get();
        $selectedPatientId = $request->input('patient_id');

        $nextSesion = 1;
        $admissions = collect();

        if ($selectedPatientId) {
            $patient    = Patient::find($selectedPatientId);
            $admissions = $patient?->admissions()->orderByDesc('admission_date')->get() ?? collect();
            $nextSesion = NotaEvolucion::where('patient_id', $selectedPatientId)->count() + 1;
        }

        return view('modulos.med.nota-evolucion.create', compact(
            'patients', 'selectedPatientId', 'admissions', 'nextSesion'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id'              => 'required|exists:patients,id,deleted_at,NULL',
            'admission_id'            => 'nullable|exists:admissions,id',
            'fecha'                   => 'required|date',
            'hora'                    => 'required|date_format:H:i',
            'cedula_profesional'      => 'nullable|string|max:30',
            'frecuencia_cardiaca'     => 'nullable|integer|between:30,220',
            'frecuencia_respiratoria' => 'nullable|integer|between:8,60',
            'temperatura'             => 'nullable|numeric|between:34,42',
            'ta_sistolica'            => 'nullable|integer|between:60,250',
            'ta_diastolica'           => 'nullable|integer|between:30,150',
            'peso'                    => 'nullable|numeric|between:20,300',
            'talla'                   => 'nullable|numeric|between:0.5,2.5',
            'evolucion_cuadro'        => 'nullable|string',
            'exploracion_fisica'      => 'nullable|string',
            'estudios_auxiliares'     => 'nullable|string',
            'diagnostico'             => 'nullable|string',
            'pronostico'              => 'nullable|string',
            'tratamiento_indicaciones'=> 'nullable|string',
            'observaciones'           => 'nullable|string',
            'proxima_sesion'          => 'nullable|date|after_or_equal:fecha',
        ]);

        $validated['medico_id'] = $request->user()->id_usuario;
        $validated['no_sesion'] = NotaEvolucion::where('patient_id', $validated['patient_id'])->count() + 1;

        $nota = NotaEvolucion::create($validated);

        return redirect()
            ->route('MED.NotaEvolucion.index')
            ->with('success', 'Nota de evolución registrada correctamente.');
    }

    public function show(NotaEvolucion $nota)
    {
        $nota->load('patient', 'medico', 'admission');

        return view('modulos.med.nota-evolucion.show', compact('nota'));
    }

    public function pdf(NotaEvolucion $nota)
    {
        $nota->load('patient', 'medico', 'admission');

        $pdf = Pdf::loadView('modulos.med.nota-evolucion.pdf', compact('nota'))
            ->setPaper('letter', 'portrait');

        return $pdf->stream('nota_evolucion_sesion_' . $nota->no_sesion . '.pdf');
    }
}
