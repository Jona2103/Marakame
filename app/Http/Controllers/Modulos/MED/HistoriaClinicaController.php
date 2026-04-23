<?php

namespace App\Http\Controllers\Modulos\MED;

use App\Http\Controllers\Controller;
use App\Models\HistoriaClinica;
use App\Models\Patient;
use Illuminate\Http\Request;

class HistoriaClinicaController extends Controller
{
    public function index(Request $request)
    {
        $query = HistoriaClinica::with('patient', 'medico');

        if ($patientId = $request->input('patient_id')) {
            $query->where('patient_id', $patientId);
        }

        $historias = $query->orderByDesc('fecha')->paginate(20);

        return view('modulos.med.historia-clinica.index', compact('historias'));
    }

    public function create(Request $request)
    {
        $patients = Patient::active()->orderBy('last_name')->get();
        $selectedPatientId = $request->input('patient_id');

        $admissions = collect();
        if ($selectedPatientId) {
            $patient    = Patient::find($selectedPatientId);
            $admissions = $patient?->admissions()->orderByDesc('admission_date')->get() ?? collect();
        }

        return view('modulos.med.historia-clinica.create', compact('patients', 'selectedPatientId', 'admissions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id'                 => 'required|exists:patients,id',
            'admission_id'               => 'nullable|exists:admissions,id',
            'fecha'                      => 'required|date',
            'cedula_profesional'         => 'nullable|string|max:30',
            'religion'                   => 'nullable|string|max:80',
            'historia_consumo'           => 'nullable|string',
            'ant_alergias'               => 'nullable|string',
            'ant_medicos'                => 'nullable|string',
            'ant_quirurgicos'            => 'nullable|string',
            'ant_transfusiones'          => 'nullable|string',
            'ant_sexuales'               => 'nullable|string',
            'ant_suicidas'               => 'nullable|string',
            'int_cabeza'                 => 'nullable|string',
            'int_cardiorespiratorio'     => 'nullable|string',
            'int_gastrointestinal'       => 'nullable|string',
            'int_genitourinario'         => 'nullable|string',
            'int_neuropsiquiatrico'      => 'nullable|string',
            'exp_ta_sistolica'           => 'nullable|integer|between:60,250',
            'exp_ta_diastolica'          => 'nullable|integer|between:30,150',
            'exp_frecuencia_cardiaca'    => 'nullable|integer|between:30,220',
            'exp_frecuencia_respiratoria'=> 'nullable|integer|between:8,60',
            'exp_temperatura'            => 'nullable|numeric|between:34,42',
            'exp_peso'                   => 'nullable|numeric|between:20,300',
            'exp_talla'                  => 'nullable|numeric|between:0.5,2.5',
            'exp_cabeza'                 => 'nullable|string',
            'exp_cuello'                 => 'nullable|string',
            'exp_torax'                  => 'nullable|string',
            'exp_abdomen'                => 'nullable|string',
            'exp_extremidades'           => 'nullable|string',
            'recomendaciones'            => 'nullable|string',

            // Antecedentes familiares
            'fam_padre'      => 'nullable|string|max:300',
            'fam_madre'      => 'nullable|string|max:300',
            'fam_hermanos'   => 'nullable|string|max:300',
            'fam_conyuge'    => 'nullable|string|max:300',
            'fam_hijos'      => 'nullable|string|max:300',

            // Examen mental
            'em_orientacion'     => 'nullable|string|max:200',
            'em_lenguaje'        => 'nullable|string|max:200',
            'em_afecto'          => 'nullable|string|max:200',
            'em_pensamiento'     => 'nullable|string|max:200',
            'em_sensoperceptivo' => 'nullable|string|max:200',
            'em_juicio'          => 'nullable|string|max:200',
            'em_memoria'         => 'nullable|string|max:200',
            'em_cognicion'       => 'nullable|string|max:200',

            // Diagnósticos CIE-10 dinámicos
            'dx_codigo.*'      => 'nullable|string|max:20',
            'dx_descripcion.*' => 'nullable|string|max:300',
        ]);

        // Construir JSON de antecedentes familiares
        $validated['ant_familiares'] = json_encode([
            'padre'    => $request->input('fam_padre'),
            'madre'    => $request->input('fam_madre'),
            'hermanos' => $request->input('fam_hermanos'),
            'conyuge'  => $request->input('fam_conyuge'),
            'hijos'    => $request->input('fam_hijos'),
        ]);

        // Construir JSON del examen mental
        $validated['examen_mental'] = json_encode([
            'orientacion'     => $request->input('em_orientacion'),
            'lenguaje'        => $request->input('em_lenguaje'),
            'afecto'          => $request->input('em_afecto'),
            'pensamiento'     => $request->input('em_pensamiento'),
            'sensoperceptivo' => $request->input('em_sensoperceptivo'),
            'juicio'          => $request->input('em_juicio'),
            'memoria'         => $request->input('em_memoria'),
            'cognicion'       => $request->input('em_cognicion'),
        ]);

        // Construir JSON de diagnósticos (hasta 11, ignorar filas vacías)
        $dxCodigos      = $request->input('dx_codigo', []);
        $dxDescripciones = $request->input('dx_descripcion', []);
        $diagnosticos   = [];
        foreach ($dxCodigos as $i => $codigo) {
            $desc = $dxDescripciones[$i] ?? '';
            if ($codigo || $desc) {
                $diagnosticos[] = ['codigo' => $codigo, 'descripcion' => $desc];
            }
        }
        $validated['diagnosticos'] = json_encode(array_slice($diagnosticos, 0, 11));

        // Eliminar campos virtuales del array validado
        foreach (['fam_padre','fam_madre','fam_hermanos','fam_conyuge','fam_hijos',
                  'em_orientacion','em_lenguaje','em_afecto','em_pensamiento',
                  'em_sensoperceptivo','em_juicio','em_memoria','em_cognicion',
                  'dx_codigo','dx_descripcion'] as $key) {
            unset($validated[$key]);
        }

        $validated['medico_id'] = $request->user()->id;

        $historia = HistoriaClinica::create($validated);

        return redirect()
            ->route('MED.HistoriaClinica.show', $historia)
            ->with('success', 'Historia clínica registrada.');
    }

    public function show(HistoriaClinica $historia_clinica)
    {
        $historia_clinica->load('patient', 'medico', 'admission');

        return view('modulos.med.historia-clinica.show', [
            'historia' => $historia_clinica,
        ]);
    }
}
