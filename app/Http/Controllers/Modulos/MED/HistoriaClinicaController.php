<?php

namespace App\Http\Controllers\Modulos\MED;

use App\Http\Controllers\Controller;
use App\Models\HistoriaClinica;
use App\Models\Patient;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class HistoriaClinicaController extends Controller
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
        $validated = $this->validateForm($request);
        $validated = $this->buildJsonFields($request, $validated);
        $validated['medico_id'] = $request->user()->id_usuario;

        HistoriaClinica::create($validated);

        return redirect()
            ->route('MED.HistoriaClinica.index')
            ->with('success', 'Historia clínica registrada correctamente.');
    }

    public function show(HistoriaClinica $historia_clinica)
    {
        $historia_clinica->load('patient', 'medico', 'admission');

        return view('modulos.med.historia-clinica.show', [
            'historia' => $historia_clinica,
        ]);
    }

    public function edit(Request $request, HistoriaClinica $historia_clinica)
    {
        $h     = $historia_clinica->load('patient', 'medico', 'admission');
        $pad   = $h->padecimiento_actual_array;
        $fam   = $h->ant_familiares_array;
        $pers  = $h->ant_personales_array;
        $fem   = $pers['femenino'] ?? [];
        $psic  = $h->psicobiografia_array;
        $terap = $h->terapeuticas_previas_array;
        $em    = $h->examen_mental_array;
        $dxArr = $h->diagnosticos_array;
        $trat  = $h->tratamiento_sugerido_array;
        $neuro = $h->exp_neurologica_array;

        $old = [
            'patient_id'          => $h->patient_id,
            'admission_id'        => $h->admission_id,
            'fecha'               => $h->fecha->format('Y-m-d\TH:i'),
            'cedula_profesional'  => $h->cedula_profesional,
            // S1
            'pad_atencion_salud'    => $pad['atencion_salud'] ?? '',
            'pad_medicamento'       => $pad['medicamento'] ?? '',
            'pad_factores'          => $pad['factores'] ?? '',
            'pad_evolucion'         => $pad['evolucion'] ?? '',
            'pad_diagnostico'       => $pad['diagnostico'] ?? '',
            'pad_observaciones'     => $pad['observaciones'] ?? '',
            'pad_responsable'       => $pad['responsable'] ?? '',
            'pad_firma_responsable' => $pad['firma_responsable'] ?? '',
            'pad_cedula_responsable'=> $pad['cedula_responsable'] ?? '',
            'pad_personal_refiere'  => $pad['personal_refiere'] ?? '',
            'pad_firma_personal'    => $pad['firma_personal'] ?? '',
            'pad_cedula_personal'   => $pad['cedula_personal'] ?? '',
            // S2.2
            'pers_estrato'           => $pers['estrato'] ?? '',
            'pers_habitacion'        => $pers['habitacion'] ?? '',
            'pers_higiene'           => $pers['higiene'] ?? '',
            'pers_inmunizaciones'    => $pers['inmunizaciones'] ?? '',
            'pers_alergicos'         => $pers['alergicos'] ?? '',
            'pers_quirurgicos'       => $pers['quirurgicos'] ?? '',
            'pers_traumaticos'       => $pers['traumaticos'] ?? '',
            'pers_transfusionales'   => $pers['transfusionales'] ?? '',
            'pers_ginecoobstetricas' => $pers['ginecoobstetricas'] ?? '',
            'pers_consumo'           => $pers['consumo'] ?? '',
            // S2.3 Femenino
            'fem_menarca'       => $fem['menarca'] ?? '',
            'fem_ciclos'        => $fem['ciclos'] ?? '',
            'fem_fum'           => $fem['fum'] ?? '',
            'fem_ivsa'          => $fem['ivsa'] ?? '',
            'fem_parejas'       => $fem['parejas'] ?? '',
            'fem_ultimo_evento' => $fem['ultimo_evento'] ?? '',
            'fem_g_menarca'       => ($fem['g'] ?? [])['menarca'] ?? '',
            'fem_g_ciclos'        => ($fem['g'] ?? [])['ciclos'] ?? '',
            'fem_g_fum'           => ($fem['g'] ?? [])['fum'] ?? '',
            'fem_g_ivsa'          => ($fem['g'] ?? [])['ivsa'] ?? '',
            'fem_g_parejas'       => ($fem['g'] ?? [])['parejas'] ?? '',
            'fem_g_ultimo_evento' => ($fem['g'] ?? [])['ultimo_evento'] ?? '',
            'fem_p_menarca'       => ($fem['p'] ?? [])['menarca'] ?? '',
            'fem_p_ciclos'        => ($fem['p'] ?? [])['ciclos'] ?? '',
            'fem_p_fum'           => ($fem['p'] ?? [])['fum'] ?? '',
            'fem_p_ivsa'          => ($fem['p'] ?? [])['ivsa'] ?? '',
            'fem_p_parejas'       => ($fem['p'] ?? [])['parejas'] ?? '',
            'fem_p_ultimo_evento' => ($fem['p'] ?? [])['ultimo_evento'] ?? '',
            'fem_a_menarca'       => ($fem['a'] ?? [])['menarca'] ?? '',
            'fem_a_ciclos'        => ($fem['a'] ?? [])['ciclos'] ?? '',
            'fem_a_fum'           => ($fem['a'] ?? [])['fum'] ?? '',
            'fem_a_ivsa'          => ($fem['a'] ?? [])['ivsa'] ?? '',
            'fem_a_parejas'       => ($fem['a'] ?? [])['parejas'] ?? '',
            'fem_a_ultimo_evento' => ($fem['a'] ?? [])['ultimo_evento'] ?? '',
            'fem_c_menarca'       => ($fem['c'] ?? [])['menarca'] ?? '',
            'fem_c_ciclos'        => ($fem['c'] ?? [])['ciclos'] ?? '',
            'fem_c_fum'           => ($fem['c'] ?? [])['fum'] ?? '',
            'fem_c_ivsa'          => ($fem['c'] ?? [])['ivsa'] ?? '',
            'fem_c_parejas'       => ($fem['c'] ?? [])['parejas'] ?? '',
            'fem_c_ultimo_evento' => ($fem['c'] ?? [])['ultimo_evento'] ?? '',
            // S2.4
            'ant_alto_riesgo' => $h->ant_alto_riesgo,
            // S2.5
            'psic_embarazo'           => $psic['embarazo'] ?? '',
            'psic_nucleo'             => $psic['nucleo_familiar'] ?? '',
            'psic_escolaridad'        => $psic['escolaridad'] ?? '',
            'psic_vida_laboral'       => $psic['vida_laboral'] ?? '',
            'psic_vida_sexual'        => $psic['vida_sexual'] ?? '',
            'psic_vida_conyugal'      => $psic['vida_conyugal'] ?? '',
            'psic_vida_social'        => $psic['vida_social'] ?? '',
            'psic_instancias_legales' => $psic['instancias_legales'] ?? '',
            'psic_familiares_drogas'  => $psic['familiares_drogas'] ?? '',
            'psic_hospitalizaciones'  => $psic['hospitalizaciones'] ?? '',
            'psic_condicion_llegada'  => $psic['condicion_llegada'] ?? '',
            // S3
            'int_sistemas'                => $h->int_sistemas,
            // S4 Signos vitales
            'exp_ta_sistolica'            => $h->exp_ta_sistolica,
            'exp_ta_diastolica'           => $h->exp_ta_diastolica,
            'exp_frecuencia_cardiaca'     => $h->exp_frecuencia_cardiaca,
            'exp_frecuencia_respiratoria' => $h->exp_frecuencia_respiratoria,
            'exp_temperatura'             => $h->exp_temperatura,
            'exp_peso'                    => $h->exp_peso,
            'exp_peso_ideal'              => $h->exp_peso_ideal,
            'exp_talla'                   => $h->exp_talla,
            'exp_saturacion'              => $h->exp_saturacion,
            // S4 Exploración
            'exp_cabeza'       => $h->exp_cabeza,
            'exp_torax'        => $h->exp_torax,
            'exp_abdomen'      => $h->exp_abdomen,
            'exp_genitales'    => $h->exp_genitales,
            'exp_columna'      => $h->exp_columna,
            'exp_extremidades' => $h->exp_extremidades,
            'exp_laboratorio'  => $h->exp_laboratorio,
            // Neurológica
            'neuro_pares'        => $neuro['pares_craneales'] ?? '',
            'neuro_motor'        => $neuro['sistema_motor'] ?? '',
            'neuro_sensibilidad' => $neuro['sensibilidad'] ?? '',
            'neuro_reflejos'     => $neuro['reflejos'] ?? '',
            'neuro_vestibulo'    => $neuro['vestibulo'] ?? '',
            'neuro_marcha'       => $neuro['marcha'] ?? '',
            'neuro_dominancia'   => $neuro['dominancia'] ?? '',
            // S5 Terapéuticas
            'terap_fisicos'           => $terap['fisicos'] ?? '',
            'terap_farmacologicos'    => $terap['farmacologicos'] ?? '',
            'terap_psicoterapeuticos' => $terap['psicoterapeuticos'] ?? '',
            'terap_alternativos'      => $terap['alternativos'] ?? '',
            // S5 Examen mental
            'em_inspeccion'              => $em['inspeccion'] ?? '',
            'em_lenguaje_pensamiento'    => $em['lenguaje_pensamiento'] ?? '',
            'em_funciones_intelectuales' => $em['funciones_intelectuales'] ?? '',
            'em_afectividad'             => $em['afectividad'] ?? '',
            'em_funciones_alucinaciones' => $em['funciones_alucinaciones'] ?? '',
            'em_ideacion'                => $em['ideacion'] ?? '',
            'em_observaciones_mental'    => $em['observaciones'] ?? '',
            // S8
            'dx_codigo'         => array_column($dxArr, 'codigo'),
            'dx_descripcion'    => array_column($dxArr, 'descripcion'),
            'dx_observaciones'  => $h->dx_observaciones,
            'pronostico_vida'   => $h->pronostico_vida,
            'pronostico_funcion'=> $h->pronostico_funcion,
            // S9
            'trat_ti'                 => $trat['ti'] ?? '',
            'trat_tg'                 => $trat['tg'] ?? '',
            'trat_tf'                 => $trat['tf'] ?? '',
            'trat_ofg'                => $trat['ofg'] ?? '',
            'trat_ofi'                => $trat['ofi'] ?? '',
            'trat_ftx'                => $trat['ftx'] ?? '',
            'trat_justificacion'      => $trat['justificacion'] ?? '',
            'trat_plan_fisico'        => $trat['plan_fisico'] ?? '',
            'trat_plan_psicologico'   => $trat['plan_psicologico'] ?? '',
            'trat_proxima_dia'        => $trat['proxima_dia'] ?? '',
            'trat_proxima_hora'       => $trat['proxima_hora'] ?? '',
            'trat_proxima_servicios'  => $trat['proxima_servicios'] ?? '',
            'trat_proxima_responsable'=> $trat['proxima_responsable'] ?? '',
            'trat_nombre_medico'      => $trat['nombre_medico'] ?? '',
            'trat_firma_medico'       => $trat['firma_medico'] ?? '',
            'trat_cedula_medico'      => $trat['cedula_medico'] ?? '',
        ];

        foreach (['padres','hermanos','conyuge','hijos','colaterales','convivientes'] as $m) {
            foreach (['enf_cronicas','infecto','alergicas','traumaticos','consumo','enf_mentales','causas_def'] as $c) {
                $old["fam_{$m}_{$c}"] = $fam[$m][$c] ?? '';
            }
        }

        $request->session()->flashInput($old);

        $patients  = Patient::active()->orderBy('last_name')->get();
        $admissions = $h->patient?->admissions()->orderByDesc('admission_date')->get() ?? collect();
        $selectedPatientId = $h->patient_id;

        return view('modulos.med.historia-clinica.edit', compact(
            'historia_clinica', 'patients', 'selectedPatientId', 'admissions'
        ));
    }

    public function update(Request $request, HistoriaClinica $historia_clinica)
    {
        $validated = $this->validateForm($request, $historia_clinica);
        $validated = $this->buildJsonFields($request, $validated);

        $historia_clinica->update($validated);

        return redirect()
            ->route('MED.HistoriaClinica.show', $historia_clinica)
            ->with('success', 'Historia clínica actualizada correctamente.');
    }

    public function pdf(HistoriaClinica $historia_clinica)
    {
        $historia_clinica->load('patient', 'medico', 'admission');

        $pdf = Pdf::loadView('modulos.med.historia-clinica.pdf', ['historia' => $historia_clinica])
            ->setPaper('letter', 'portrait');

        $filename = 'historia_clinica_' . $historia_clinica->patient->full_name . '_' . $historia_clinica->fecha->format('Ymd') . '.pdf';

        return $pdf->stream($filename);
    }

    // ── Helpers ──────────────────────────────────────────────────────────

    private function validateForm(Request $request, ?HistoriaClinica $historia = null): array
    {
        $patientRule = $historia
            ? 'nullable|exists:patients,id,deleted_at,NULL'
            : 'required|exists:patients,id,deleted_at,NULL';

        return $request->validate([
            'patient_id'                  => $patientRule,
            'admission_id'                => 'nullable|exists:admissions,id',
            'fecha'                       => 'required|date',
            'cedula_profesional'          => 'nullable|string|max:30',
            'exp_ta_sistolica'            => 'nullable|integer|between:60,250',
            'exp_ta_diastolica'           => 'nullable|integer|between:30,150',
            'exp_frecuencia_cardiaca'     => 'nullable|integer|between:30,220',
            'exp_frecuencia_respiratoria' => 'nullable|integer|between:8,60',
            'exp_temperatura'             => 'nullable|numeric|between:34,42',
            'exp_peso'                    => 'nullable|numeric|between:20,300',
            'exp_peso_ideal'              => 'nullable|numeric|between:20,300',
            'exp_talla'                   => 'nullable|numeric|between:0.5,2.5',
            'exp_saturacion'              => 'nullable|numeric|between:50,100',
            'exp_cabeza'                  => 'nullable|string',
            'exp_torax'                   => 'nullable|string',
            'exp_abdomen'                 => 'nullable|string',
            'exp_genitales'               => 'nullable|string',
            'exp_columna'                 => 'nullable|string',
            'exp_extremidades'            => 'nullable|string',
            'exp_laboratorio'             => 'nullable|string',
            'int_sistemas'                => 'nullable|string',
            'ant_alto_riesgo'             => 'nullable|string',
            'dx_observaciones'            => 'nullable|string',
            'pronostico_vida'             => 'nullable|string',
            'pronostico_funcion'          => 'nullable|string',
            'dx_codigo.*'                 => 'nullable|string|max:20',
            'dx_descripcion.*'            => 'nullable|string|max:300',
            'trat_proxima_dia'            => 'nullable|date|after_or_equal:today',
        ]);
    }

    private function buildJsonFields(Request $request, array $validated): array
    {
        $r = $request;

        $validated['padecimiento_actual'] = json_encode([
            'atencion_salud'    => $r->input('pad_atencion_salud'),
            'medicamento'       => $r->input('pad_medicamento'),
            'factores'          => $r->input('pad_factores'),
            'evolucion'         => $r->input('pad_evolucion'),
            'diagnostico'       => $r->input('pad_diagnostico'),
            'observaciones'     => $r->input('pad_observaciones'),
            'responsable'       => $r->input('pad_responsable'),
            'firma_responsable' => $r->input('pad_firma_responsable'),
            'cedula_responsable'=> $r->input('pad_cedula_responsable'),
            'personal_refiere'  => $r->input('pad_personal_refiere'),
            'firma_personal'    => $r->input('pad_firma_personal'),
            'cedula_personal'   => $r->input('pad_cedula_personal'),
        ]);

        $miembros = ['padres','hermanos','conyuge','hijos','colaterales','convivientes'];
        $cats     = ['enf_cronicas','infecto','alergicas','traumaticos','consumo','enf_mentales','causas_def'];
        $fam = [];
        foreach ($miembros as $m) {
            foreach ($cats as $c) {
                $fam[$m][$c] = $r->input("fam_{$m}_{$c}");
            }
        }
        $validated['ant_familiares'] = json_encode($fam);

        $validated['ant_personales'] = json_encode([
            'estrato'           => $r->input('pers_estrato'),
            'habitacion'        => $r->input('pers_habitacion'),
            'higiene'           => $r->input('pers_higiene'),
            'inmunizaciones'    => $r->input('pers_inmunizaciones'),
            'alergicos'         => $r->input('pers_alergicos'),
            'quirurgicos'       => $r->input('pers_quirurgicos'),
            'traumaticos'       => $r->input('pers_traumaticos'),
            'transfusionales'   => $r->input('pers_transfusionales'),
            'ginecoobstetricas' => $r->input('pers_ginecoobstetricas'),
            'consumo'           => $r->input('pers_consumo'),
            'femenino'          => [
                'menarca'       => $r->input('fem_menarca'),
                'ciclos'        => $r->input('fem_ciclos'),
                'fum'           => $r->input('fem_fum'),
                'ivsa'          => $r->input('fem_ivsa'),
                'parejas'       => $r->input('fem_parejas'),
                'ultimo_evento' => $r->input('fem_ultimo_evento'),
                'g' => ['menarca' => $r->input('fem_g_menarca'), 'ciclos' => $r->input('fem_g_ciclos'), 'fum' => $r->input('fem_g_fum'), 'ivsa' => $r->input('fem_g_ivsa'), 'parejas' => $r->input('fem_g_parejas'), 'ultimo_evento' => $r->input('fem_g_ultimo_evento')],
                'p' => ['menarca' => $r->input('fem_p_menarca'), 'ciclos' => $r->input('fem_p_ciclos'), 'fum' => $r->input('fem_p_fum'), 'ivsa' => $r->input('fem_p_ivsa'), 'parejas' => $r->input('fem_p_parejas'), 'ultimo_evento' => $r->input('fem_p_ultimo_evento')],
                'a' => ['menarca' => $r->input('fem_a_menarca'), 'ciclos' => $r->input('fem_a_ciclos'), 'fum' => $r->input('fem_a_fum'), 'ivsa' => $r->input('fem_a_ivsa'), 'parejas' => $r->input('fem_a_parejas'), 'ultimo_evento' => $r->input('fem_a_ultimo_evento')],
                'c' => ['menarca' => $r->input('fem_c_menarca'), 'ciclos' => $r->input('fem_c_ciclos'), 'fum' => $r->input('fem_c_fum'), 'ivsa' => $r->input('fem_c_ivsa'), 'parejas' => $r->input('fem_c_parejas'), 'ultimo_evento' => $r->input('fem_c_ultimo_evento')],
            ],
        ]);

        $validated['psicobiografia'] = json_encode([
            'embarazo'           => $r->input('psic_embarazo'),
            'nucleo_familiar'    => $r->input('psic_nucleo'),
            'escolaridad'        => $r->input('psic_escolaridad'),
            'vida_laboral'       => $r->input('psic_vida_laboral'),
            'vida_sexual'        => $r->input('psic_vida_sexual'),
            'vida_conyugal'      => $r->input('psic_vida_conyugal'),
            'vida_social'        => $r->input('psic_vida_social'),
            'instancias_legales' => $r->input('psic_instancias_legales'),
            'familiares_drogas'  => $r->input('psic_familiares_drogas'),
            'hospitalizaciones'  => $r->input('psic_hospitalizaciones'),
            'condicion_llegada'  => $r->input('psic_condicion_llegada'),
        ]);

        $validated['terapeuticas_previas'] = json_encode([
            'fisicos'           => $r->input('terap_fisicos'),
            'farmacologicos'    => $r->input('terap_farmacologicos'),
            'psicoterapeuticos' => $r->input('terap_psicoterapeuticos'),
            'alternativos'      => $r->input('terap_alternativos'),
        ]);

        $validated['examen_mental'] = json_encode([
            'inspeccion'              => $r->input('em_inspeccion'),
            'lenguaje_pensamiento'    => $r->input('em_lenguaje_pensamiento'),
            'funciones_intelectuales' => $r->input('em_funciones_intelectuales'),
            'afectividad'             => $r->input('em_afectividad'),
            'funciones_alucinaciones' => $r->input('em_funciones_alucinaciones'),
            'ideacion'                => $r->input('em_ideacion'),
            'observaciones'           => $r->input('em_observaciones_mental'),
        ]);

        $validated['exp_neurologica'] = json_encode([
            'pares_craneales' => $r->input('neuro_pares'),
            'sistema_motor'   => $r->input('neuro_motor'),
            'sensibilidad'    => $r->input('neuro_sensibilidad'),
            'reflejos'        => $r->input('neuro_reflejos'),
            'vestibulo'       => $r->input('neuro_vestibulo'),
            'marcha'          => $r->input('neuro_marcha'),
            'dominancia'      => $r->input('neuro_dominancia'),
        ]);

        $dxCodigos      = $r->input('dx_codigo', []);
        $dxDescripciones = $r->input('dx_descripcion', []);
        $diagnosticos   = [];
        foreach ($dxCodigos as $i => $codigo) {
            $desc = $dxDescripciones[$i] ?? '';
            if ($codigo || $desc) {
                $diagnosticos[] = ['codigo' => $codigo, 'descripcion' => $desc];
            }
        }
        $validated['diagnosticos'] = json_encode(array_slice($diagnosticos, 0, 11));

        $validated['tratamiento_sugerido'] = json_encode([
            'ti'                 => $r->input('trat_ti'),
            'tg'                 => $r->input('trat_tg'),
            'tf'                 => $r->input('trat_tf'),
            'ofg'                => $r->input('trat_ofg'),
            'ofi'                => $r->input('trat_ofi'),
            'ftx'                => $r->input('trat_ftx'),
            'justificacion'      => $r->input('trat_justificacion'),
            'plan_fisico'        => $r->input('trat_plan_fisico'),
            'plan_psicologico'   => $r->input('trat_plan_psicologico'),
            'proxima_dia'        => $r->input('trat_proxima_dia'),
            'proxima_hora'       => $r->input('trat_proxima_hora'),
            'proxima_servicios'  => $r->input('trat_proxima_servicios'),
            'proxima_responsable'=> $r->input('trat_proxima_responsable'),
            'nombre_medico'      => $r->input('trat_nombre_medico'),
            'firma_medico'       => $r->input('trat_firma_medico'),
            'cedula_medico'      => $r->input('trat_cedula_medico'),
        ]);

        return $validated;
    }
}
