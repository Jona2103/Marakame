<?php

namespace App\Http\Controllers\Modulos\MED;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\SeguimientoValoracion;
use App\Models\ValoracionMedica;
use Illuminate\Http\Request;

class ValoracionMedicaController extends Controller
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

        if ($request->filled('apto')) {
            $query->where('apto', $request->boolean('apto'));
        }

        $valoraciones = $query->orderByDesc('fecha_hora')->paginate(20);

        return view('modulos.med.valoracion-medica.index', compact('valoraciones'));
    }

    public function create(Request $request)
    {
        $patients = Patient::active()->orderBy('last_name')->get();
        $selectedPatientId = $request->input('patient_id');

        return view('modulos.med.valoracion-medica.create', compact('patients', 'selectedPatientId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id'             => 'required|exists:patients,id,deleted_at,NULL',
            'fecha_hora'             => 'required|date',
            'tipo_valoracion'        => 'required|in:presencial,telefonica',
            'cedula_profesional'     => 'nullable|string|max:30',
            'edad'                   => 'nullable|integer|min:0|max:120',
            'sexo'                   => 'nullable|in:Masculino,Femenino,Otro',
            'originario'             => 'nullable|string|max:100',
            'residente'              => 'nullable|string|max:100',
            'escolaridad'            => 'nullable|string|max:80',
            'ocupacion'              => 'nullable|string|max:100',
            'estado_civil'           => 'nullable|string|max:40',
            'motivo_consulta'        => 'nullable|string',
            'padecimiento_actual'    => 'nullable|string',
            'sintomas_generales'     => 'nullable|string',
            'tratamientos_previos'   => 'nullable|string',
            'ta_sistolica'           => 'nullable|integer|between:60,250',
            'ta_diastolica'          => 'nullable|integer|between:30,150',
            'frecuencia_cardiaca'    => 'nullable|integer|between:30,220',
            'frecuencia_respiratoria'=> 'nullable|integer|between:8,60',
            'temperatura'            => 'nullable|numeric|between:34,42',
            'peso'                   => 'nullable|numeric|between:20,300',
            'talla'                  => 'nullable|numeric|between:0.5,2.5',
            'exploracion_fisica'     => 'nullable|string',
            'examen_orientacion'     => 'nullable|string|max:200',
            'examen_lenguaje'        => 'nullable|string|max:200',
            'examen_afecto'          => 'nullable|string|max:200',
            'examen_pensamiento'     => 'nullable|string|max:200',
            'examen_sensoperceptivo' => 'nullable|string|max:200',
            'examen_juicio'          => 'nullable|string|max:200',
            'examen_memoria'         => 'nullable|string|max:200',
            'examen_cognicion'       => 'nullable|string|max:200',
            'diagnostico'            => 'nullable|string',
            'pronostico'             => 'nullable|string',
            'tratamiento_sugerido'   => 'nullable|string',
            'observaciones'          => 'nullable|string',
            'apto'                   => 'nullable|in:1,0',
        ]);

        $examenMental = json_encode([
            'orientacion'     => $request->input('examen_orientacion'),
            'lenguaje'        => $request->input('examen_lenguaje'),
            'afecto'          => $request->input('examen_afecto'),
            'pensamiento'     => $request->input('examen_pensamiento'),
            'sensoperceptivo' => $request->input('examen_sensoperceptivo'),
            'juicio'          => $request->input('examen_juicio'),
            'memoria'         => $request->input('examen_memoria'),
            'cognicion'       => $request->input('examen_cognicion'),
        ]);

        unset(
            $validated['examen_orientacion'], $validated['examen_lenguaje'],
            $validated['examen_afecto'],      $validated['examen_pensamiento'],
            $validated['examen_sensoperceptivo'], $validated['examen_juicio'],
            $validated['examen_memoria'],     $validated['examen_cognicion']
        );

        $validated['medico_id']    = $request->user()->id_usuario;
        $validated['examen_mental'] = $examenMental;
        $validated['apto']          = $request->filled('apto') ? (bool) $request->input('apto') : null;

        $valoracion = ValoracionMedica::create($validated);

        return redirect()
            ->route('MED.ValoracionMedica.show', $valoracion)
            ->with('success', 'Valoración médica registrada.');
    }

    public function show(ValoracionMedica $valoracion_medica)
    {
        $valoracion_medica->load('patient', 'medico', 'seguimientos.medico');

        return view('modulos.med.valoracion-medica.show', [
            'valoracion' => $valoracion_medica,
        ]);
    }

    public function storeSeguimiento(Request $request, ValoracionMedica $valoracion_medica)
    {
        $validated = $request->validate([
            'fecha'        => 'required|date',
            'observaciones'=> 'required|string',
        ]);

        $validated['valoracion_id'] = $valoracion_medica->id;
        $validated['medico_id']     = $request->user()->id_usuario;

        SeguimientoValoracion::create($validated);

        return back()->with('success', 'Seguimiento agregado.');
    }
}
