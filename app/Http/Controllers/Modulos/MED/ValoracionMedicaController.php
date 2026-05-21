<?php

namespace App\Http\Controllers\Modulos\MED;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Models\Patient;
use App\Models\SeguimientoValoracion;
use App\Models\ValoracionMedica;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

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

        $valoraciones = $query->orderByDesc('fecha_hora')->get();

        return view('modulos.med.valoracion-medica.index', compact('valoraciones'));
    }

    public function create(Request $request)
    {
        // Todos los aspirantes activos con sus datos de persona
        $aspirantes = DB::table('aspirante as asp')
            ->join('persona as p', 'asp.id_persona', '=', 'p.id_persona')
            ->leftJoin('registro_llamada as rl', 'rl.id_aspirante', '=', 'asp.id_aspirante')
            ->whereNull('asp.deleted_at')
            ->whereNull('p.deleted_at')
            ->where('asp.redireccionado', false)
            ->select(
                'asp.id_aspirante',
                'p.nombre',
                'p.edad',
                'p.fecha_nac',
                'p.sexo',
                'p.estado_civil',
                'p.escolaridad',
                'p.ocupacion',
                'p.ciudad',
                'p.estado',
                'p.lugar',
                'p.origen_ciudad',
                'p.origen_estado',
                'p.origen',
                'p.lugar_nacimiento_ciudad',
                'p.lugar_nacimiento_estado',
                'p.lugar_nacimiento',
                'rl.folio'
            )
            ->orderBy('p.nombre')
            ->get();

        $selectedAspiranteId = $request->input('aspirante_id');

        $cedulaPersonal = DB::table('personal')
            ->where('id_usuario', auth()->id())
            ->value('cedula_profesional');

        return view('modulos.med.valoracion-medica.create', compact('aspirantes', 'selectedAspiranteId', 'cedulaPersonal'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_aspirante'           => 'required|string|size:36',
            'fecha_hora'             => 'required|date',
            'tipo_valoracion'        => 'required|in:presencial,telefonica',
            'cedula_profesional'     => 'nullable|string|max:30',
            'edad'                   => 'nullable|integer|min:0|max:120',
            'sexo'                   => 'nullable|in:Masculino,Femenino,Otro',
            'originario_ciudad'      => 'nullable|string|max:100',
            'originario_estado'      => 'nullable|string|max:100',
            'residente_ciudad'       => 'nullable|string|max:100',
            'residente_estado'       => 'nullable|string|max:100',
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
            'birth_date'             => 'nullable|date|before_or_equal:' . now()->subYears(18)->toDateString(),
        ]);

        $idAspirante = $validated['id_aspirante'];
        $esApto      = $request->filled('apto') ? (bool) $request->input('apto') : null;

        // Buscar o crear el registro en patients
        $patient = Patient::where('id_aspirante', $idAspirante)->first();

        if (!$patient) {
            $aspirante = DB::table('aspirante')
                ->where('id_aspirante', $idAspirante)
                ->whereNull('deleted_at')
                ->first();

            abort_if(!$aspirante, 422, 'Aspirante no encontrado.');

            $persona = DB::table('persona')
                ->where('id_persona', $aspirante->id_persona)
                ->whereNull('deleted_at')
                ->first();

            abort_if(!$persona, 422, 'Datos de la persona no encontrados.');

            // Partir nombre completo en componentes
            $partes     = preg_split('/\s+/', trim($persona->nombre ?? ''));
            $middleName = count($partes) >= 3 ? array_pop($partes) : '';
            $lastName   = count($partes) >= 2 ? array_pop($partes) : ($partes[0] ?? '');
            $firstName  = implode(' ', $partes) ?: ($persona->nombre ?? 'Sin nombre');

            $genero = strtoupper(substr($persona->sexo ?? '', 0, 1));
            if (!in_array($genero, ['M', 'F'])) {
                $genero = 'M';
            }

            $year      = now()->year;
            $lastFolio = Patient::where('folio', 'like', "MK-{$year}-%")->orderByDesc('folio')->value('folio');
            $nextNum   = $lastFolio ? ((int) substr($lastFolio, -3) + 1) : 1;

            $patient = Patient::create([
                'id_aspirante' => $idAspirante,
                'folio'        => sprintf('MK-%d-%03d', $year, $nextNum),
                'first_name'   => $firstName,
                'last_name'    => $lastName,
                'middle_name'  => $middleName,
                'birth_date'   => $validated['birth_date'] ?? ($persona->fecha_nac ?: null),
                'gender'       => $genero,
                'phone'        => $persona->celular ?: ($persona->telefono ?? null),
                'address'      => $persona->direccion ?? null,
                'city'         => $persona->ciudad ?? $persona->origen_ciudad ?? $persona->lugar ?? $persona->origen ?? null,
                'state'        => $persona->estado ?? $persona->origen_estado ?? null,
                'zip'          => $persona->cp ?? null,
                'status'       => 'lead',
            ]);
        }

        // Si es apto, promover a scheduled y avanzar etapa en ADS
        if ($esApto === true) {
            $patient->update(['status' => 'scheduled']);

            DB::table('aspirante')
                ->where('id_aspirante', $idAspirante)
                ->where('etapa', '<', 4)
                ->update([
                    'etapa'              => 4,
                    'etapa_actualizado_en' => now(),
                    'updated_at'         => now(),
                ]);

            // Crear Admission (sistema inglés — requerido por Detox y SignosVitales)
            $admisionActiva = Admission::where('patient_id', $patient->id)
                ->where('status', 'active')
                ->first();

            if (!$admisionActiva) {
                Admission::create([
                    'patient_id'       => $patient->id,
                    'admitted_by'      => null, // admitted_by es FK bigint a users.id (tabla legacy); el sistema usa usuarios (UUID)
                    'author_role'      => $request->user()->role,
                    'admission_date'   => now(),
                    'admission_type'   => 'voluntary',
                    'status'           => 'active',
                    'admission_reason' => $validated['diagnostico'] ?? 'Ingreso por valoración médica',
                ]);
            }

            // Crear registro en el sistema clínico español si aún no existe
            $pacienteEspanol = DB::table('pacientes')
                ->where('id_aspirante', $idAspirante)
                ->first();

            if (!$pacienteEspanol) {
                $idPaciente = (string) Str::uuid();

                DB::table('pacientes')->insert([
                    'id_paciente'      => $idPaciente,
                    'id_aspirante'     => $idAspirante,
                    'fecha_de_ingreso' => now()->toDateString(),
                    'fecha_de_egreso'  => null,
                    'tipo_de_ingreso'  => 'Valoración Médica',
                    'status'           => 'activo',
                    'created_at'       => now(),
                ]);

                DB::table('EXPEDIENTE')->insert([
                    'UUID'              => (string) Str::uuid(),
                    'ID_PACIENTE_FK'    => $idPaciente,
                    'FECHA_APERTURA'    => now(),
                    'STATUS'            => 'abierto',
                    'STATUS_ATENCION'   => 'en_espera',
                    'ORIGEN'            => 'Admisiones',
                    'TIEMPO_ESPERA_MIN' => 0,
                ]);
            }
        }

        // Armar examen mental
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

        $validated['patient_id']   = $patient->id;
        $validated['medico_id']    = $request->user()->id_usuario;
        $validated['examen_mental'] = $examenMental;
        $validated['apto']          = $esApto;
        $validated['originario']    = trim(implode(', ', array_filter([$request->originario_ciudad ?? '', $request->originario_estado ?? ''])));
        $validated['residente']     = trim(implode(', ', array_filter([$request->residente_ciudad ?? '', $request->residente_estado ?? ''])));

        $valoracion = ValoracionMedica::create($validated);

        if ($esApto === false) {
            return redirect()
                ->route('MED.ValoracionMedica.redireccion', $valoracion)
                ->with('success', 'Valoración registrada. El paciente fue marcado como no apto; selecciona una institución para redirigirlo.');
        }

        return redirect()
            ->route('MED.ValoracionMedica.show', $valoracion)
            ->with('success', 'Valoración médica registrada.' .
                ($esApto === true ? ' El aspirante fue registrado como paciente y avanzado a Estudio Socioeconómico.' : ''));
    }

    public function redireccion(ValoracionMedica $valoracion_medica)
    {
        abort_if($valoracion_medica->apto !== false, 404);

        $valoracion_medica->load('patient');

        $instituciones = [
            [
                'nombre'      => 'CESAME — Centro Estatal de Salud Mental Nayarit',
                'descripcion' => 'Centro especializado en atención psiquiátrica y de salud mental del estado de Nayarit. Hospitalización breve, consulta externa y manejo de pacientes con trastornos psiquiátricos graves o comorbilidad psiquiátrica no controlada.',
                'ubicacion'   => 'Carretera Tepic - Xalisco Km 5, Col. La Cantera, Tepic, Nayarit.',
                'telefono'    => '(311) 211-5060',
                'icono'       => 'fa-brain',
            ],
            [
                'nombre'      => 'Hospital Civil de Tepic "Dr. Antonio González Guevara"',
                'descripcion' => 'Hospital público con servicio de psiquiatría y atención a pacientes con comorbilidades médicas que requieren manejo hospitalario antes de iniciar tratamiento de adicciones.',
                'ubicacion'   => 'Av. Insurgentes y Palmar de los Cocos s/n, Col. Fray Junípero Serra, Tepic, Nayarit.',
                'telefono'    => '(311) 213-1924',
                'icono'       => 'fa-hospital',
            ],
            [
                'nombre'      => 'Centros de Integración Juvenil (CIJ) Tepic',
                'descripcion' => 'Tratamiento ambulatorio especializado en adicciones para adolescentes y adultos. Modelo profesional con orientación familiar y seguimiento psicológico.',
                'ubicacion'   => 'Calle Tamarindo #56, Col. San Juan, Tepic, Nayarit.',
                'telefono'    => '(311) 213-4567',
                'icono'       => 'fa-people-group',
            ],
            [
                'nombre'      => 'CAPA "Nueva Vida" Nayarit',
                'descripcion' => 'Centro de Atención Primaria en Adicciones de la Secretaría de Salud. Atención preventiva y de baja intensidad para uso experimental o de inicio.',
                'ubicacion'   => 'Av. de la Cultura s/n, Ciudad del Valle, Tepic, Nayarit.',
                'telefono'    => '(311) 210-0050',
                'icono'       => 'fa-house-medical',
            ],
            [
                'nombre'      => 'Hospital General de Zona No. 1 IMSS Tepic',
                'descripcion' => 'Atención médica y psiquiátrica para derechohabientes del IMSS. Recomendado cuando el paciente requiere desintoxicación supervisada o presenta cuadro médico agudo.',
                'ubicacion'   => 'Av. Aguamilpa #100, Col. Cd. del Valle, Tepic, Nayarit.',
                'telefono'    => '(311) 211-0700',
                'icono'       => 'fa-hospital',
            ],
            [
                'nombre'      => 'Hospital ISSSTE "Aquiles Calles Ramírez" Tepic',
                'descripcion' => 'Hospital del ISSSTE con servicios de psiquiatría, urgencias y consulta externa. Recomendado para derechohabientes que requieren manejo médico previo o atención de comorbilidad.',
                'ubicacion'   => 'Av. Insurgentes #1080, Col. Fray Junípero Serra, Tepic, Nayarit.',
                'telefono'    => '(311) 211-2350',
                'icono'       => 'fa-hospital-user',
            ],
        ];

        return view('modulos.med.valoracion-medica.redireccion', compact('valoracion_medica', 'instituciones'));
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
            'fecha'         => 'required|date',
            'observaciones' => 'required|string',
        ]);

        $validated['valoracion_id'] = $valoracion_medica->id;
        $validated['medico_id']     = $request->user()->id_usuario;

        SeguimientoValoracion::create($validated);

        return back()->with('success', 'Seguimiento agregado.');
    }
}
