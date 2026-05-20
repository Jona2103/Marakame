<?php

namespace App\Http\Controllers\Modulos\ADS;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Models\Aviso;
use App\Models\AvisoIngreso;
use App\Models\Patient;
use App\Traits\RegistraEtapaAspirante;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

class AdmisionController extends Controller
{
    use RegistraEtapaAspirante;

    // ─────────────────────────────────────────────────────────────────
    // INDEX — muestra registro_llamada (no el modelo Admission antiguo)
    // ─────────────────────────────────────────────────────────────────
    public function index(Request $request)
    {
        $query = DB::table('registro_llamada as rl')
            ->leftJoin('solicitante as sol', 'rl.id_solicitante', '=', 'sol.id_solicitante')
            ->leftJoin('persona as psol', 'sol.id_persona', '=', 'psol.id_persona')
            ->leftJoin('aspirante as asp', 'rl.id_aspirante', '=', 'asp.id_aspirante')
            ->leftJoin('persona as pasp', 'asp.id_persona', '=', 'pasp.id_persona')
            ->select(
                'rl.id_llamada',
                'rl.folio',
                'rl.fecha',
                'rl.hora',
                'rl.quien_atendio',
                'rl.status',
                'asp.id_aspirante',
                'asp.etapa',
                'asp.redireccionado',
                'asp.etapa_actualizado_en',
                'psol.nombre as solicitante_nombre',
                'pasp.nombre as aspirante_nombre'
            )
            ->orderByDesc('rl.fecha');

        if ($status = $request->input('status')) {
            $query->where('rl.status', $status);
        }

        if ($etapa = $request->input('etapa')) {
            if ($etapa === 'redireccionado') {
                $query->where('asp.redireccionado', true);
            } else {
                $query->where('asp.etapa', (int) $etapa)
                      ->where('asp.redireccionado', false);
            }
        }

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('rl.folio', 'like', "%{$search}%")
                  ->orWhere('psol.nombre', 'like', "%{$search}%")
                  ->orWhere('pasp.nombre', 'like', "%{$search}%");
            });
        }

        switch ($request->input('fecha_modo')) {
            case 'hoy':
                $query->whereDate('rl.fecha', now()->toDateString());
                break;
            case 'dia':
                if ($dia = $request->input('fecha_dia')) {
                    $query->whereDate('rl.fecha', $dia);
                }
                break;
            case 'rango':
                $desde = $request->input('fecha_desde');
                $hasta = $request->input('fecha_hasta');
                if ($desde && $hasta) {
                    $query->whereDate('rl.fecha', '>=', $desde)
                          ->whereDate('rl.fecha', '<=', $hasta);
                }
                break;
        }

        $llamadas = $query->paginate(15);

        // Determinar cuáles tienen socioeconómico
        $idsConSocio = DB::table('socioeconomico as se')
            ->join('solicitante as sol', 'se.id_solicitante', '=', 'sol.id_solicitante')
            ->join('registro_llamada as rl', 'rl.id_solicitante', '=', 'sol.id_solicitante')
            ->whereIn('rl.id_llamada', $llamadas->pluck('id_llamada'))
            ->pluck('rl.id_llamada')
            ->flip()
            ->all();

        // Determinar cuáles tienen costo de tratamiento pagado (paciente con recibo status=paid)
        $idsConReciboPagado = DB::table('registro_llamada as rl')
            ->join('aspirante as asp', 'rl.id_aspirante', '=', 'asp.id_aspirante')
            ->join('patients as p', 'p.id_aspirante', '=', 'asp.id_aspirante')
            ->join('receipts as r', 'r.patient_id', '=', 'p.id')
            ->whereIn('rl.id_llamada', $llamadas->pluck('id_llamada'))
            ->where('r.status', 'paid')
            ->whereNull('p.deleted_at')
            ->whereNull('r.deleted_at')
            ->select('rl.id_llamada')
            ->get()
            ->pluck('id_llamada')
            ->flip()
            ->all();

        // Determinar cuáles tienen recibo pendiente (tiene recibo pero aún no pagado)
        $idsConReciboPendiente = DB::table('registro_llamada as rl')
            ->join('aspirante as asp', 'rl.id_aspirante', '=', 'asp.id_aspirante')
            ->join('patients as p', 'p.id_aspirante', '=', 'asp.id_aspirante')
            ->join('receipts as r', 'r.patient_id', '=', 'p.id')
            ->whereIn('rl.id_llamada', $llamadas->pluck('id_llamada'))
            ->where('r.status', '!=', 'paid')
            ->whereNull('p.deleted_at')
            ->whereNull('r.deleted_at')
            ->select('rl.id_llamada')
            ->get()
            ->pluck('id_llamada')
            ->flip()
            ->all();

        return view('modulos.ads.admisiones.index', compact('llamadas', 'idsConSocio', 'idsConReciboPagado', 'idsConReciboPendiente'));
    }

    // ─────────────────────────────────────────────────────────────────
    // CREATE — formulario de llamada (secciones 1-4 únicamente)
    // ─────────────────────────────────────────────────────────────────
    public function create()
    {
        $patients = Patient::whereIn('status', ['scheduled', 'lead'])
            ->orderBy('last_name')
            ->get();

        return view('modulos.ads.admisiones.create', compact('patients'));
    }

    // ─────────────────────────────────────────────────────────────────
    // STORE — guarda secciones 1-4 (llamada + personas + solicitante + aspirante)
    // ─────────────────────────────────────────────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'fecha'                  => 'required|date',
            'hora'                   => 'required',
            'quien_atendio'          => 'required|string|max:100',
            'solicitante_nombre'     => 'required|string|max:150',
            'f_referencia'           => 'required|string|max:50',
            'solicitante_tel_casa'   => ['nullable', 'regex:/^[0-9]{10}$/'],
            'solicitante_celular'    => ['nullable', 'regex:/^[0-9]{10}$/'],
            'tel_contacto'           => ['nullable', 'regex:/^[0-9]{10}$/'],
        ]);

        DB::beginTransaction();

        try {
            $idLlamada            = (string) Str::uuid();
            $idPersonaSolicitante = (string) Str::uuid();
            $idSolicitante        = (string) Str::uuid();
            $idPersonaAspirante   = (string) Str::uuid();
            $idAspirante          = (string) Str::uuid();

            $anio  = date('Y');
            $folio = $anio . '-' . str_pad(
                DB::table('registro_llamada')->whereYear('created_at', $anio)->count() + 1,
                4, '0', STR_PAD_LEFT
            );

            // ── 1. Persona del solicitante ─────────────────────────────
            DB::table('persona')->insert([
                'id_persona'   => $idPersonaSolicitante,
                'id_llamada'   => $idLlamada,
                'nombre'       => $request->solicitante_nombre,
                'tel_casa'     => $request->solicitante_tel_casa ?? '',
                'celular'      => $request->solicitante_celular ?? '',
                'direccion'    => $request->solicitante_direccion ?? '',
                'ciudad'       => $request->solicitante_ciudad ?? '',
                'estado'       => $request->solicitante_estado ?? '',
                'lugar'        => trim(implode(', ', array_filter([$request->solicitante_ciudad ?? '', $request->solicitante_estado ?? '']))),
                'ocupacion'    => $request->solicitante_ocupacion ?? '',
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);

            // ── 2. Solicitante ─────────────────────────────────────────
            DB::table('solicitante')->insert([
                'id_solicitante' => $idSolicitante,
                'id_persona'     => $idPersonaSolicitante,
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);

            // ── 3. Persona del aspirante ───────────────────────────────
            DB::table('persona')->insert([
                'id_persona'   => $idPersonaAspirante,
                'id_llamada'   => $idLlamada,
                'nombre'       => $request->paciente_nombre ?? '',
                'fecha_nac'    => $request->paciente_fecha_nac ?: null,
                'edad'         => $request->paciente_edad ?? null,
                'estado_civil' => $request->estado_civil ?? '',
                'tel_contacto' => $request->tel_contacto ?? '',
                'direccion'    => $request->paciente_direccion ?? '',
                'escolaridad'  => $request->escolaridad ?? '',
                'ocupacion'    => $request->ocupacion ?? '',
                'origen_ciudad'=> $request->origen_ciudad ?? '',
                'origen_estado'=> $request->origen_estado ?? '',
                'origen'       => trim(implode(', ', array_filter([$request->origen_ciudad ?? '', $request->origen_estado ?? '']))),
                'hijos'        => $request->hijos ?? 0,
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);

            // ── 4. Aspirante ───────────────────────────────────────────
            DB::table('aspirante')->insert([
                'id_aspirante'   => $idAspirante,
                'id_persona'     => $idPersonaAspirante,
                'id_solicitante' => $idSolicitante,
                'parentesco'     => json_encode(array_filter([$request->parentesco])),
                'parentesco_otro'=> $request->parentesco_otro ?? '',
                'etapa'          => 1,
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);

            // ── 5. Registro de llamada ─────────────────────────────────
            DB::table('registro_llamada')->insert([
                'id_llamada'                     => $idLlamada,
                'folio'                          => $folio,
                'id_solicitante'                 => $idSolicitante,
                'id_aspirante'                   => $idAspirante,
                'fecha'                          => $request->fecha,
                'hora'                           => $request->hora,
                'quien_atendio'                  => $request->quien_atendio,
                'f_referencia'                   => $request->f_referencia,
                'f_referencia_otro'              => $request->f_referencia_otro,
                'sustancias'                     => json_encode($request->sustancias ?? []),
                'sustancias_otro'                => $request->sustancias_otro,
                'dispuesto_internarse'           => $request->dispuesto_internarse,
                'se_realizo_intervencion'        => $request->se_realizo_intervencion,
                'conclusion_intervencion'        => $request->conclusion_intervencion,
                'ha_estado_tratamiento'          => $request->ha_estado_tratamiento,
                'donde_tratamiento'              => $request->donde_tratamiento,
                'pueblo_originario'              => $request->pueblo_originario,
                'cual_pueblo'                    => $request->pueblo_originario == '1' ? $request->cual_pueblo : null,
                'orientacion_sexual'             => $request->orientacion_sexual,
                'identidad_sexual'               => $request->identidad_sexual,
                'tipo_acuerdo'                   => $request->tipo_acuerdo,
                'institucion_redireccionamiento' => $request->tipo_acuerdo === 'redireccionamiento' ? $request->institucion_redireccionamiento : null,
                'otro_acuerdo'                   => $request->tipo_acuerdo === 'otro' ? $request->otro_acuerdo : null,
                'llamarle_fecha'                 => $request->llamarle_fecha ?: null,
                'esperar_llamada'                => $request->esperar_llamada ?: null,
                'esperar_visita'                 => $request->esperar_visita ?: null,
                'created_at'                     => now(),
                'updated_at'                     => now(),
            ]);

            DB::commit();

            return redirect()
                ->route('ADS.Admisiones.index')
                ->with('success', "Registro de llamada guardado — folio {$folio}.");

        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()
                ->withErrors(['error' => 'Error al guardar: ' . $e->getMessage()]);
        }
    }

    // ─────────────────────────────────────────────────────────────────
    // CREATE SOCIOECONÓMICO — formulario separado para estudio socioec.
    // ─────────────────────────────────────────────────────────────────
    public function createSocioeconomico(string $idLlamada)
    {
        $llamada = DB::table('registro_llamada')->where('id_llamada', $idLlamada)->firstOrFail();

        $aspirante = DB::table('aspirante')
            ->where('id_aspirante', $llamada->id_aspirante)
            ->first();

        if (!$aspirante || $aspirante->etapa < 4 || $aspirante->redireccionado) {
            return redirect()
                ->route('ADS.Admisiones.show', $idLlamada)
                ->with('error', 'El estudio socioeconómico solo está disponible a partir de la etapa 4.');
        }

        $solicitante = DB::table('solicitante')
            ->where('id_solicitante', $llamada->id_solicitante)
            ->first();

        $personaSolicitante = $solicitante
            ? DB::table('persona')->where('id_persona', $solicitante->id_persona)->first()
            : null;

        $personaAspirante = DB::table('persona')
            ->where('id_persona', $aspirante->id_persona)
            ->first();

        return view('modulos.ads.admisiones.socioeconomico', compact(
            'llamada', 'solicitante', 'personaSolicitante', 'aspirante', 'personaAspirante'
        ));
    }

    // ─────────────────────────────────────────────────────────────────
    // STORE SOCIOECONÓMICO — guarda estudio socioec. + tablas relacionadas
    // ─────────────────────────────────────────────────────────────────
    public function storeSocioeconomico(Request $request, string $idLlamada)
    {
        $llamadaCheck = DB::table('registro_llamada')->where('id_llamada', $idLlamada)->firstOrFail();
        $aspCheck     = DB::table('aspirante')->where('id_aspirante', $llamadaCheck->id_aspirante)->first();

        if (!$aspCheck || $aspCheck->etapa < 4 || $aspCheck->redireccionado) {
            return redirect()
                ->route('ADS.Admisiones.show', $idLlamada)
                ->with('error', 'El estudio socioeconómico solo está disponible a partir de la etapa 4.');
        }

        $request->validate([
            'tel_fijo'              => ['nullable', 'regex:/^[0-9]{10}$/'],
            'celular_se'            => ['nullable', 'regex:/^[0-9]{10}$/'],
            'beneficiario_tel_fijo' => ['nullable', 'regex:/^[0-9]{10}$/'],
            'beneficiario_celular'  => ['nullable', 'regex:/^[0-9]{10}$/'],
            'cp'                    => ['nullable', 'regex:/^[0-9]{5}$/'],
        ]);

        

        $llamada = DB::table('registro_llamada')->where('id_llamada', $idLlamada)->firstOrFail();
        $idSolicitante  = $llamada->id_solicitante;
        $idSocioeconomico = (string) Str::uuid();

        DB::beginTransaction();

        try {
            // ── Foto del solicitante ───────────────────────────────────
            $fotoPath = null;
            if ($request->hasFile('foto_solicitante')) {
                $fotoPath = $request->file('foto_solicitante')
                    ->store('fotos/solicitantes', 'public');
            }

            // ── Actualizar persona del solicitante con datos ampliados ─
            $solicitante = DB::table('solicitante')
                ->where('id_solicitante', $idSolicitante)
                ->first();

            if ($solicitante) {
                DB::table('persona')
                    ->where('id_persona', $solicitante->id_persona)
                    ->update([
                        'nombre'           => $request->se_nombre_completo ?? null,
                        'fecha_nac'        => $request->fecha_nacimiento ?: null,
                        'edad'             => $request->se_edad ?: null,
                        'sexo'             => $request->sexo ?: null,
                        'estado_civil'     => $request->estado_civil_se ?? '',
                        'telefono'         => $request->tel_fijo ?? '',
                        'tel_casa'         => $request->tel_fijo ?? '',
                        'celular'          => $request->celular_se ?? '',
                        'direccion'        => $request->direccion_calle ?? '',
                        'lugar_nacimiento_ciudad' => $request->lugar_nacimiento_ciudad ?? '',
                        'lugar_nacimiento_estado' => $request->lugar_nacimiento_estado ?? '',
                        'lugar_nacimiento' => trim(implode(', ', array_filter([$request->lugar_nacimiento_ciudad ?? '', $request->lugar_nacimiento_estado ?? '']))),
                        'escolaridad'      => $request->escolaridad_se ?? '',
                        'ocupacion'        => $request->ocupacion_se ?? '',
                        'ciudad'           => $request->ciudad_se ?? '',
                        'estado'           => $request->estado_se ?? '',
                        'lugar'            => trim(implode(', ', array_filter([$request->ciudad_se ?? '', $request->estado_se ?? '']))),
                        'cp'               => $request->cp ?? '',
                        'updated_at'       => now(),
                    ]);
            }

            // ── Actualizar persona del aspirante con datos ampliados ───
            $aspirante = DB::table('aspirante')
                ->where('id_aspirante', $llamada->id_aspirante)
                ->first();

            if ($aspirante) {
                DB::table('persona')
                    ->where('id_persona', $aspirante->id_persona)
                    ->update([
                        'nombre'           => $request->beneficiario_nombre ?? null,
                        'fecha_nac'        => $request->beneficiario_fecha_nac ?: null,
                        'edad'             => $request->beneficiario_edad ?? null,
                        'sexo'             => $request->beneficiario_sexo ?: null,
                        'estado_civil'     => $request->beneficiario_estado_civil ?? '',
                        'tel_contacto'     => $request->beneficiario_tel_fijo ?? '',
                        'celular'          => $request->beneficiario_celular ?? '',
                        'direccion'        => $request->beneficiario_direccion ?? '',
                        'lugar_nacimiento_ciudad' => $request->beneficiario_lugar_nac_ciudad ?? '',
                        'lugar_nacimiento_estado' => $request->beneficiario_lugar_nac_estado ?? '',
                        'lugar_nacimiento' => trim(implode(', ', array_filter([$request->beneficiario_lugar_nac_ciudad ?? '', $request->beneficiario_lugar_nac_estado ?? '']))),
                        'escolaridad'      => $request->beneficiario_escolaridad ?? '',
                        'ocupacion'        => $request->beneficiario_ocupacion ?? '',
                        'updated_at'       => now(),
                    ]);
            }

            // ── Socioeconómico ─────────────────────────────────────────
            DB::table('socioeconomico')->insert([
                'id_socioeconomico'          => $idSocioeconomico,
                'id_solicitante'             => $idSolicitante,
                'foto'                       => $fotoPath,
                'se_fecha'                   => $request->se_fecha,
                'tarjeta'                    => $request->tarjeta,
                'referencias_solicitante'    => $request->referencias_solicitante,
                'empleo_actual'              => $request->empleo_actual,
                'empresa_labora'             => $request->empresa_labora,
                'puesto_ocupa'               => $request->puesto_ocupa,
                'antiguedad'                 => ($request->antiguedad_cantidad !== null && $request->antiguedad_unidad)
                                                ? trim($request->antiguedad_cantidad . ' ' . $request->antiguedad_unidad)
                                                : null,
                'horario_trabajo'            => $request->horario_trabajo,
                'dependientes_economicos'    => $request->dependientes_economicos ?? 0,
                'ingreso_mensual'            => $this->parseMoney($request->ingreso_mensual),
                'otros_ingresos'             => $this->parseMoney($request->otros_ingresos),
                'ocupacion_categoria'        => $request->ocupacion_categoria,
                'conyuge_tiene_empleo'       => $request->conyuge_tiene_empleo,
                'conyuge_ocupacion'          => $request->conyuge_tiene_empleo === 'si' ? $request->conyuge_ocupacion : null,
                'conyuge_empresa'            => $request->conyuge_tiene_empleo === 'si' ? $request->conyuge_empresa : null,
                'conyuge_antiguedad'         => $request->conyuge_tiene_empleo === 'si' && $request->conyuge_antiguedad_unidad
                                                ? trim($request->conyuge_antiguedad_cantidad . ' ' . $request->conyuge_antiguedad_unidad)
                                                : null,
                'conyuge_ingreso'            => $request->conyuge_tiene_empleo === 'si' ? $this->parseMoney($request->conyuge_ingreso) : null,
                'otro_aporta'                => $request->otro_aporta,
                'aportaciones'               => json_encode([]),
                'ingresos_detalle'           => json_encode([
                    'solicitante' => $request->ingreso_solicitante,
                    'conyuge'     => $request->ingreso_conyuge,
                    'hijos_as'    => $request->ingreso_hijos_as,
                    'otros'       => $request->ingreso_otros,
                ]),
                'egresos_detalle'            => json_encode([
                    'alimentacion'   => $request->egreso_alimentacion,
                    'renta_o_predio' => $request->egreso_renta_o_predio,
                    'luz'            => $request->egreso_luz,
                    'agua'           => $request->egreso_agua,
                    'combustible'    => $request->egreso_combustible,
                    'transporte'     => $request->egreso_transporte,
                    'educacion'      => $request->egreso_educacion,
                    'telefono'       => $request->egreso_telefono,
                    'gastos_medicos' => $request->egreso_gastos_medicos,
                    'esparcimiento'  => $request->egreso_esparcimiento,
                    'otros'          => $request->egreso_otros,
                ]),
                'ingresos_totales'           => $this->parseMoney($request->ingreso_total),
                'egresos_totales'            => $this->parseMoney($request->egreso_total),
                'balance_tipo'               => $request->balance_tipo,
                'tiene_auto'                 => $request->tiene_auto,
                'cantidad_autos'             => $request->cantidad_autos ?? 0,
                'auto_categoria'             => $request->auto_categoria,
                'issste'                        => $request->issste,
                'issste_miembros'               => $request->issste === 'si' ? $request->issste_miembros : null,
                'imss'                          => $request->imss,
                'imss_miembros'                 => $request->imss === 'si' ? $request->imss_miembros : null,
                'seguro_popular'                => $request->seguro_popular,
                'seguro_popular_miembros'       => $request->seguro_popular === 'si' ? $request->seguro_popular_miembros : null,
                'consulta_particular'           => $request->consulta_particular,
                'consulta_particular_miembros'  => $request->consulta_particular === 'si' ? $request->consulta_particular_miembros : null,
                'monto_consultas'               => $request->consulta_particular === 'si' ? $this->parseMoney($request->monto_consultas) : null,
                'otros_salud'                   => $request->otros_salud,
                'miembros_asistencia_medica'    => null,
                'adicciones_detalle'         => json_encode(
                    collect($request->adiccion_tipo ?? [])
                        ->filter()
                        ->map(fn ($tipo, $i) => [
                            'tipo'               => $tipo,
                            'cantidad'           => $request->adiccion_cantidad[$i] ?? null,
                            'unidad'             => $request->adiccion_unidad[$i] ?? null,
                            'frecuencia_periodo' => $request->adiccion_frecuencia_periodo[$i] ?? null,
                        ])->values()->all()
                ),
                'relacion_familiar'          => $request->relacion_familiar,
                'regimen_vivienda_score'     => $request->regimen_vivienda_score,
                'tipo_vivienda'              => $request->tipo_vivienda,
                'espacio_habitaciones'       => $request->espacio_habitaciones,
                'caracteristicas_vivienda'   => json_encode($request->caracteristicas_vivienda ?? []),
                'banos'                      => $request->banos,
                'banos_otro_especifica'      => $request->banos_otro_especifica,
                'otros_espacios'             => $request->otros_espacios,
                'material_piso'              => $request->material_piso,
                'material_piso_otro'         => $request->material_piso_otro,
                'material_muros'             => $request->material_muros,
                'material_muros_otro'        => $request->material_muros_otro,
                'material_techo'             => $request->material_techo,
                'material_techo_otro'        => $request->material_techo_otro,
                'diagnostico_observaciones'  => $request->diagnostico_observaciones,
                'observaciones_trabajador_social' => $request->observaciones_trabajador_social,
                'observaciones_visita'       => $request->observaciones_visita,
                'firma_solicitante_nombre'   => $request->firma_solicitante_nombre,
                'firma_ts_nombre'            => $request->firma_ts_nombre,
                'puntos'                     => $request->puntos ?? null,
                'costo_tratamiento'          => $request->costo_tratamiento ?? null,
                'nivel1_pts'                 => $request->nivel1_pts ?? null,
                'nivel2_pts'                 => $request->nivel2_pts ?? null,
                'nivel3_pts'                 => $request->nivel3_pts ?? null,
                'dias_tratamiento'           => $request->dias_tratamiento ?? null,
                'created_at'                 => now(),
                'updated_at'                 => now(),
            ]);

            // ── Estructura familiar ────────────────────────────────────
            foreach ($request->ef_nombre ?? [] as $i => $nombre) {
                if (empty($nombre)) continue;
                DB::table('familia')->insert([
                    'id_familia'        => (string) Str::uuid(),
                    'id_socioeconomico' => $idSocioeconomico,
                    'nombre'            => $nombre,
                    'parentesco'        => $request->ef_parentesco[$i] ?? '',
                    'edad'              => (int) ($request->ef_edad[$i] ?? 0),
                    'sexo'              => $request->ef_sexo[$i] ?? 'M',
                    'estado_civil'      => $request->ef_edo_civil[$i] ?? '',
                    'ocupacion'         => $request->ef_ocupacion[$i] ?? '',
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ]);
            }

            // ── Vehículos ──────────────────────────────────────────────
            foreach ($request->auto_marca ?? [] as $i => $marca) {
                if (empty($marca)) continue;
                DB::table('vehiculos')->insert([
                    'id_vehiculo'       => (string) Str::uuid(),
                    'id_socioeconomico' => $idSocioeconomico,
                    'marca'             => $marca,
                    'modelo'            => $request->auto_modelo[$i] ?? '',
                    'anio'              => $request->auto_anio[$i] ?? null,
                    'propietario'       => $request->auto_propietario[$i] ?? '',
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ]);
            }

            // ── Referencias personales ─────────────────────────────────
            foreach ($request->ref_nombre ?? [] as $i => $nombre) {
                if (empty($nombre)) continue;
                DB::table('referencias')->insert([
                    'id_referencia'     => (string) Str::uuid(),
                    'id_socioeconomico' => $idSocioeconomico,
                    'nombre'            => $nombre,
                    'telefono'          => $request->ref_telefono[$i] ?? '',
                    'relacion'          => $request->ref_relacion[$i] ?? '',
                    'tiempo_conocerse'  => $request->ref_tiempo[$i] ?? '',
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ]);
            }

            // ── Alimentación ───────────────────────────────────────────
            $alimentos = [
                'Carne de res', 'Carne de pollo', 'Carne de cerdo', 'Pescado',
                'Leche', 'Cereales', 'Huevo', 'Frutas', 'Verduras',
                'Leguminosas (Frijol, lentejas, etc.)',
            ];
            foreach ($alimentos as $alimento) {
                $freq = $request->input('alimento_' . Str::slug($alimento, '_'));
                if (empty($freq)) continue;
                DB::table('alimentacion')->insert([
                    'id_alimentacion'   => (string) Str::uuid(),
                    'id_socioeconomico' => $idSocioeconomico,
                    'tipo_alimento'     => $alimento,
                    'frecuencia'        => $freq,
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ]);
            }

            DB::commit();

            return redirect()
                ->route('ADS.Admisiones.index')
                ->with('success', 'Estudio socioeconómico guardado correctamente.');

        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()
                ->withErrors(['error' => 'Error al guardar: ' . $e->getMessage()]);
        }
    }

    // ─────────────────────────────────────────────────────────────────
    // PDF LLAMADA
    // ─────────────────────────────────────────────────────────────────
    public function pdfLlamada(string $idLlamada)
    {
        $llamada = DB::table('registro_llamada')->where('id_llamada', $idLlamada)->firstOrFail();

        $solicitante = DB::table('solicitante')
            ->where('id_solicitante', $llamada->id_solicitante)
            ->first();
        $personaSolicitante = $solicitante
            ? DB::table('persona')->where('id_persona', $solicitante->id_persona)->first()
            : null;

        $aspirante = DB::table('aspirante')
            ->where('id_aspirante', $llamada->id_aspirante)
            ->first();
        $personaAspirante = $aspirante
            ? DB::table('persona')->where('id_persona', $aspirante->id_persona)->first()
            : null;

        $sustancias = json_decode($llamada->sustancias ?? '[]', true);

        $pdf = Pdf::loadView('modulos.ads.admisiones.pdf.llamada', compact(
            'llamada', 'personaSolicitante', 'personaAspirante', 'aspirante', 'sustancias'
        ))->setPaper('a4', 'portrait');

        $folio = $llamada->folio ?? $idLlamada;
        return $pdf->download("llamada-{$folio}.pdf");
    }

    // ─────────────────────────────────────────────────────────────────
    // PDF SOCIOECONÓMICO
    // ─────────────────────────────────────────────────────────────────
    public function pdfSocioeconomico(string $idLlamada)
    {
        $llamada = DB::table('registro_llamada')->where('id_llamada', $idLlamada)->firstOrFail();

        $solicitante = DB::table('solicitante')
            ->where('id_solicitante', $llamada->id_solicitante)
            ->firstOrFail();

        $socioeconomico = DB::table('socioeconomico')
            ->where('id_solicitante', $solicitante->id_solicitante)
            ->firstOrFail();

        $personaSolicitante = DB::table('persona')
            ->where('id_persona', $solicitante->id_persona)
            ->first();

        $aspirante = DB::table('aspirante')
            ->where('id_aspirante', $llamada->id_aspirante)
            ->first();
        $personaAspirante = $aspirante
            ? DB::table('persona')->where('id_persona', $aspirante->id_persona)->first()
            : null;

        $familia     = DB::table('familia')->where('id_socioeconomico', $socioeconomico->id_socioeconomico)->get();
        $vehiculos   = DB::table('vehiculos')->where('id_socioeconomico', $socioeconomico->id_socioeconomico)->get();
        $referencias = DB::table('referencias')->where('id_socioeconomico', $socioeconomico->id_socioeconomico)->get();
        $alimentacion = DB::table('alimentacion')->where('id_socioeconomico', $socioeconomico->id_socioeconomico)->get();

        $aportaciones        = json_decode($socioeconomico->aportaciones ?? '[]', true);
        $ingresos_detalle    = json_decode($socioeconomico->ingresos_detalle ?? '{}', true);
        $egresos_detalle     = json_decode($socioeconomico->egresos_detalle ?? '{}', true);
        $caracteristicas_vivienda = json_decode($socioeconomico->caracteristicas_vivienda ?? '[]', true);

        // Foto como base64 para DomPDF
        $fotoBase64 = null;
        if (!empty($socioeconomico->foto)) {
            $fotoPath = storage_path('app/public/' . $socioeconomico->foto);
            if (file_exists($fotoPath)) {
                $mime = mime_content_type($fotoPath);
                $fotoBase64 = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($fotoPath));
            }
        }

        $pdf = Pdf::loadView('modulos.ads.admisiones.pdf.socioeconomico', compact(
            'llamada', 'socioeconomico', 'personaSolicitante', 'personaAspirante',
            'familia', 'vehiculos', 'referencias', 'alimentacion',
            'aportaciones', 'ingresos_detalle', 'egresos_detalle', 'caracteristicas_vivienda',
            'fotoBase64'
        ))->setPaper('a4', 'portrait');

        $folio = $llamada->folio ?? $idLlamada;
        return $pdf->download("socioeconomico-{$folio}.pdf");
    }

    // ─────────────────────────────────────────────────────────────────
    // BUSCAR POR NOMBRE (AJAX)
    // ─────────────────────────────────────────────────────────────────
    public function buscarPorNombre(Request $request)
    {
        $nombre = trim($request->input('nombre', ''));

        if (strlen($nombre) < 2) {
            return response()->json([]);
        }

        $resultados = DB::table('persona as p')
            ->join('aspirante as asp', 'asp.id_persona', '=', 'p.id_persona')
            ->leftJoin('registro_llamada as rl', 'rl.id_aspirante', '=', 'asp.id_aspirante')
            ->leftJoin('solicitante as sol', 'rl.id_solicitante', '=', 'sol.id_solicitante')
            ->leftJoin('persona as psol', 'sol.id_persona', '=', 'psol.id_persona')
            ->where('p.nombre', 'like', "%{$nombre}%")
            ->select(
                'asp.id_aspirante',
                'asp.etapa',
                'asp.redireccionado',
                'p.nombre',
                'p.telefono',
                'p.celular',
                'rl.folio',
                'rl.id_llamada',
                'psol.telefono as tel_aval',
                'psol.celular as cel_aval'
            )
            ->orderBy('p.nombre')
            ->limit(10)
            ->get();

        return response()->json($resultados);
    }

    // ─────────────────────────────────────────────────────────────────
    // SHOW / EDIT / UPDATE / DESTROY (mantener compatibilidad)
    // ─────────────────────────────────────────────────────────────────
    public function show(string $id)
    {
        $llamada = DB::table('registro_llamada')->where('id_llamada', $id)->first();
        abort_if(!$llamada, 404);

        $solicitante      = DB::table('solicitante')->where('id_solicitante', $llamada->id_solicitante)->first();
        $personaSolicitante = $solicitante
            ? DB::table('persona')->where('id_persona', $solicitante->id_persona)->first()
            : null;

        $aspirante        = DB::table('aspirante')->where('id_aspirante', $llamada->id_aspirante)->first();
        $personaAspirante = $aspirante
            ? DB::table('persona')->where('id_persona', $aspirante->id_persona)->first()
            : null;

        $socioeconomico = $solicitante
            ? DB::table('socioeconomico')->where('id_solicitante', $solicitante->id_solicitante)->first()
            : null;

        $etapaBitacora = $aspirante
            ? DB::table('etapa_bitacora as eb')
                ->leftJoin('users as u', 'eb.id_user', '=', 'u.id')
                ->where('eb.id_aspirante', $aspirante->id_aspirante)
                ->select('eb.*', 'u.name as usuario_nombre')
                ->orderByDesc('eb.created_at')
                ->get()
            : collect();

        $citasAspirante = $aspirante
            ? DB::table('citas')
                ->where('id_aspirante', $aspirante->id_aspirante)
                ->orderByDesc('fecha_hora')
                ->get()
            : collect();

        $pacienteRegistrado = $aspirante
            ? Patient::where('id_aspirante', $aspirante->id_aspirante)->first()
            : null;

        $avisoActual = $aspirante
            ? DB::table('avisos')
                ->where('id_aspirante', $aspirante->id_aspirante)
                ->where('tipo', 'valoracion_medica')
                ->orderByDesc('created_at')
                ->first()
            : null;

        $consentimiento = DB::table('consentimientos')
            ->where('id_llamada', $id)
            ->first();

        return view('modulos.ads.admisiones.show', compact(
            'llamada', 'solicitante', 'personaSolicitante',
            'aspirante', 'personaAspirante', 'socioeconomico',
            'etapaBitacora', 'citasAspirante', 'pacienteRegistrado', 'avisoActual',
            'consentimiento'
        ));
    }

    public function edit(Admission $admision)
    {
        return view('modulos.ads.admisiones.edit', ['admission' => $admision]);
    }

    public function update(Request $request, Admission $admision)
    {
        $validated = $request->validate([
            'bed_number'                => 'nullable|string|max:10',
            'discharge_date'            => 'nullable|date|after:admission_date',
            'discharge_reason'          => 'nullable|string',
            'discharge_recommendations' => 'nullable|string',
            'discharge_type'            => 'nullable|string|max:50',
            'status'                    => 'required|in:active,discharged,transferred,deceased',
        ]);

        $admision->update($validated);

        if ($validated['status'] === 'discharged') {
            $admision->patient->update(['status' => 'discharged']);
        }

        return redirect()
            ->route('ADS.Admisiones.show', $admision)
            ->with('success', 'Admisión actualizada.');
    }

    public function destroy(Admission $admision)
    {
        $admision->delete();
        return redirect()
            ->route('ADS.Admisiones.index')
            ->with('success', 'Registro de admisión eliminado.');
    }

    // ─────────────────────────────────────────────────────────────────
    // EDIT LLAMADA — carga datos existentes en el formulario de llamada
    // ─────────────────────────────────────────────────────────────────
    public function editLlamada(string $idLlamada)
    {
        $llamada = DB::table('registro_llamada')->where('id_llamada', $idLlamada)->firstOrFail();

        $solicitante = DB::table('solicitante')->where('id_solicitante', $llamada->id_solicitante)->first();
        $personaSolicitante = $solicitante
            ? DB::table('persona')->where('id_persona', $solicitante->id_persona)->first()
            : null;

        $aspirante = DB::table('aspirante')->where('id_aspirante', $llamada->id_aspirante)->first();
        $personaAspirante = $aspirante
            ? DB::table('persona')->where('id_persona', $aspirante->id_persona)->first()
            : null;

        $editMode = true;
        return view('modulos.ads.admisiones.create', compact(
            'llamada', 'solicitante', 'personaSolicitante',
            'aspirante', 'personaAspirante', 'editMode'
        ));
    }

    // ─────────────────────────────────────────────────────────────────
    // UPDATE LLAMADA — guarda cambios del formulario de llamada
    // ─────────────────────────────────────────────────────────────────
    public function updateLlamada(Request $request, string $idLlamada)
    {
        $request->validate([
            'fecha'                  => 'required|date',
            'hora'                   => 'required',
            'quien_atendio'          => 'required|string|max:100',
            'solicitante_nombre'     => 'required|string|max:150',
            'f_referencia'           => 'required|string|max:50',
            'solicitante_tel_casa'   => ['nullable', 'regex:/^[0-9]{10}$/'],
            'solicitante_celular'    => ['nullable', 'regex:/^[0-9]{10}$/'],
            'tel_contacto'           => ['nullable', 'regex:/^[0-9]{10}$/'],
        ]);

        $llamada = DB::table('registro_llamada')->where('id_llamada', $idLlamada)->firstOrFail();
        $solicitante = DB::table('solicitante')->where('id_solicitante', $llamada->id_solicitante)->first();
        $aspirante   = DB::table('aspirante')->where('id_aspirante', $llamada->id_aspirante)->first();

        DB::beginTransaction();
        try {
            if ($solicitante) {
                DB::table('persona')->where('id_persona', $solicitante->id_persona)->update([
                    'nombre'    => $request->solicitante_nombre,
                    'tel_casa'  => $request->solicitante_tel_casa ?? '',
                    'celular'   => $request->solicitante_celular ?? '',
                    'direccion' => $request->solicitante_direccion ?? '',
                    'ciudad'    => $request->solicitante_ciudad ?? '',
                    'estado'    => $request->solicitante_estado ?? '',
                    'lugar'     => trim(implode(', ', array_filter([$request->solicitante_ciudad ?? '', $request->solicitante_estado ?? '']))),
                    'ocupacion' => $request->solicitante_ocupacion ?? '',
                    'updated_at'=> now(),
                ]);
            }

            if ($aspirante) {
                DB::table('persona')->where('id_persona', $aspirante->id_persona)->update([
                    'nombre'       => $request->paciente_nombre ?? '',
                    'fecha_nac'    => $request->paciente_fecha_nac ?: null,
                    'edad'         => $request->paciente_edad ?? null,
                    'estado_civil' => $request->estado_civil ?? '',
                    'tel_contacto' => $request->tel_contacto ?? '',
                    'direccion'    => $request->paciente_direccion ?? '',
                    'escolaridad'  => $request->escolaridad ?? '',
                    'ocupacion'    => $request->ocupacion ?? '',
                    'origen_ciudad'=> $request->origen_ciudad ?? '',
                    'origen_estado'=> $request->origen_estado ?? '',
                    'origen'       => trim(implode(', ', array_filter([$request->origen_ciudad ?? '', $request->origen_estado ?? '']))),
                    'hijos'        => $request->hijos ?? 0,
                    'updated_at'   => now(),
                ]);
                DB::table('aspirante')->where('id_aspirante', $llamada->id_aspirante)->update([
                    'parentesco'      => json_encode(array_filter([$request->parentesco])),
                    'parentesco_otro' => $request->parentesco_otro ?? '',
                    'updated_at'      => now(),
                ]);
            }

            DB::table('registro_llamada')->where('id_llamada', $idLlamada)->update([
                'fecha'                          => $request->fecha,
                'hora'                           => $request->hora,
                'quien_atendio'                  => $request->quien_atendio,
                'f_referencia'                   => $request->f_referencia,
                'f_referencia_otro'              => $request->f_referencia_otro,
                'sustancias'                     => json_encode($request->sustancias ?? []),
                'sustancias_otro'                => $request->sustancias_otro,
                'dispuesto_internarse'           => $request->dispuesto_internarse,
                'se_realizo_intervencion'        => $request->se_realizo_intervencion,
                'conclusion_intervencion'        => $request->conclusion_intervencion,
                'ha_estado_tratamiento'          => $request->ha_estado_tratamiento,
                'donde_tratamiento'              => $request->donde_tratamiento,
                'pueblo_originario'              => $request->pueblo_originario,
                'cual_pueblo'                    => $request->pueblo_originario == '1' ? $request->cual_pueblo : null,
                'orientacion_sexual'             => $request->orientacion_sexual,
                'identidad_sexual'               => $request->identidad_sexual,
                'tipo_acuerdo'                   => $request->tipo_acuerdo,
                'institucion_redireccionamiento' => $request->tipo_acuerdo === 'redireccionamiento' ? $request->institucion_redireccionamiento : null,
                'otro_acuerdo'                   => $request->tipo_acuerdo === 'otro' ? $request->otro_acuerdo : null,
                'llamarle_fecha'                 => $request->llamarle_fecha ?: null,
                'esperar_llamada'                => $request->esperar_llamada ?: null,
                'esperar_visita'                 => $request->esperar_visita ?: null,
                'updated_at'                     => now(),
            ]);

            DB::commit();
            return redirect()->route('ADS.Admisiones.index')
                ->with('success', "Registro de llamada {$llamada->folio} actualizado correctamente.");
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => 'Error al actualizar: ' . $e->getMessage()]);
        }
    }

    // ─────────────────────────────────────────────────────────────────
    // EDIT SOCIOECONÓMICO — carga datos existentes
    // ─────────────────────────────────────────────────────────────────
    public function editSocioeconomico(string $idLlamada)
    {
        $llamada = DB::table('registro_llamada')->where('id_llamada', $idLlamada)->firstOrFail();

        $solicitante = DB::table('solicitante')->where('id_solicitante', $llamada->id_solicitante)->first();

        // Si no existe solicitante o no hay socioeconómico, redirigir a crear
        $socioexiste = $solicitante
            ? DB::table('socioeconomico')->where('id_solicitante', $solicitante->id_solicitante)->exists()
            : false;

        if (!$socioexiste) {
            return redirect()
                ->route('ADS.Admisiones.socioeconomico.crear', $idLlamada)
                ->with('info', 'Este registro no tiene estudio socioeconómico aún. Puedes crearlo aquí.');
        }

        abort_if(!$solicitante, 404);
        $personaSolicitante = DB::table('persona')->where('id_persona', $solicitante->id_persona)->first();

        $aspirante = DB::table('aspirante')->where('id_aspirante', $llamada->id_aspirante)->first();
        $personaAspirante = $aspirante
            ? DB::table('persona')->where('id_persona', $aspirante->id_persona)->first()
            : null;

        $socioeconomico = DB::table('socioeconomico')
            ->where('id_solicitante', $solicitante->id_solicitante)
            ->first();

        $familia     = DB::table('familia')->where('id_socioeconomico', $socioeconomico->id_socioeconomico)->get();
        $vehiculos   = DB::table('vehiculos')->where('id_socioeconomico', $socioeconomico->id_socioeconomico)->get();
        $referencias = DB::table('referencias')->where('id_socioeconomico', $socioeconomico->id_socioeconomico)->get();
        $alimentacion = DB::table('alimentacion')->where('id_socioeconomico', $socioeconomico->id_socioeconomico)->get()
            ->keyBy('tipo_alimento');

        $editMode = true;
        return view('modulos.ads.admisiones.socioeconomico', compact(
            'llamada', 'solicitante', 'personaSolicitante',
            'aspirante', 'personaAspirante', 'socioeconomico',
            'familia', 'vehiculos', 'referencias', 'alimentacion', 'editMode'
        ));
    }

    // ─────────────────────────────────────────────────────────────────
    // UPDATE SOCIOECONÓMICO — guarda cambios del estudio socioec.
    // ─────────────────────────────────────────────────────────────────
    public function updateSocioeconomico(Request $request, string $idLlamada)
    {
        $request->validate([
            'tel_fijo'              => ['nullable', 'regex:/^[0-9]{10}$/'],
            'celular_se'            => ['nullable', 'regex:/^[0-9]{10}$/'],
            'beneficiario_tel_fijo' => ['nullable', 'regex:/^[0-9]{10}$/'],
            'beneficiario_celular'  => ['nullable', 'regex:/^[0-9]{10}$/'],
            'cp'                    => ['nullable', 'regex:/^[0-9]{5}$/'],
        ]);

        $llamada = DB::table('registro_llamada')->where('id_llamada', $idLlamada)->firstOrFail();
        $idSolicitante = $llamada->id_solicitante;

        $solicitante    = DB::table('solicitante')->where('id_solicitante', $idSolicitante)->firstOrFail();
        $socioeconomico = DB::table('socioeconomico')->where('id_solicitante', $idSolicitante)->firstOrFail();
        $idSocioeconomico = $socioeconomico->id_socioeconomico;

        $aspirante = DB::table('aspirante')->where('id_aspirante', $llamada->id_aspirante)->first();

        DB::beginTransaction();
        try {
            // Foto (solo actualizar si se sube nueva)
            $fotoPath = $socioeconomico->foto;
            if ($request->hasFile('foto_solicitante')) {
                $fotoPath = $request->file('foto_solicitante')->store('fotos/solicitantes', 'public');
            }

            // Actualizar persona del solicitante
            DB::table('persona')->where('id_persona', $solicitante->id_persona)->update([
                'nombre'           => $request->se_nombre_completo ?? null,
                'fecha_nac'        => $request->fecha_nacimiento ?: null,
                'edad'             => $request->se_edad ?: null,
                'sexo'             => $request->sexo ?: null,
                'estado_civil'     => $request->estado_civil_se ?? '',
                'telefono'         => $request->tel_fijo ?? '',
                'tel_casa'         => $request->tel_fijo ?? '',
                'celular'          => $request->celular_se ?? '',
                'direccion'        => $request->direccion_calle ?? '',
                'lugar_nacimiento_ciudad' => $request->lugar_nacimiento_ciudad ?? '',
                'lugar_nacimiento_estado' => $request->lugar_nacimiento_estado ?? '',
                'lugar_nacimiento' => trim(implode(', ', array_filter([$request->lugar_nacimiento_ciudad ?? '', $request->lugar_nacimiento_estado ?? '']))),
                'escolaridad'      => $request->escolaridad_se ?? '',
                'ocupacion'        => $request->ocupacion_se ?? '',
                'ciudad'           => $request->ciudad_se ?? '',
                'estado'           => $request->estado_se ?? '',
                'lugar'            => trim(implode(', ', array_filter([$request->ciudad_se ?? '', $request->estado_se ?? '']))),
                'cp'               => $request->cp ?? '',
                'updated_at'       => now(),
            ]);

            // Actualizar persona del aspirante
            if ($aspirante) {
                DB::table('persona')->where('id_persona', $aspirante->id_persona)->update([
                    'nombre'           => $request->beneficiario_nombre ?? null,
                    'fecha_nac'        => $request->beneficiario_fecha_nac ?: null,
                    'edad'             => $request->beneficiario_edad ?? null,
                    'sexo'             => $request->beneficiario_sexo ?: null,
                    'estado_civil'     => $request->beneficiario_estado_civil ?? '',
                    'tel_contacto'     => $request->beneficiario_tel_fijo ?? '',
                    'celular'          => $request->beneficiario_celular ?? '',
                    'direccion'        => $request->beneficiario_direccion ?? '',
                    'lugar_nacimiento_ciudad' => $request->beneficiario_lugar_nac_ciudad ?? '',
                    'lugar_nacimiento_estado' => $request->beneficiario_lugar_nac_estado ?? '',
                    'lugar_nacimiento' => trim(implode(', ', array_filter([$request->beneficiario_lugar_nac_ciudad ?? '', $request->beneficiario_lugar_nac_estado ?? '']))),
                    'escolaridad'      => $request->beneficiario_escolaridad ?? '',
                    'ocupacion'        => $request->beneficiario_ocupacion ?? '',
                    'updated_at'       => now(),
                ]);
            }

            // Actualizar socioeconómico
            DB::table('socioeconomico')->where('id_socioeconomico', $idSocioeconomico)->update([
                'foto'                       => $fotoPath,
                'se_fecha'                   => $request->se_fecha,
                'tarjeta'                    => $request->tarjeta,
                'referencias_solicitante'    => $request->referencias_solicitante,
                'empleo_actual'              => $request->empleo_actual,
                'empresa_labora'             => $request->empresa_labora,
                'puesto_ocupa'               => $request->puesto_ocupa,
                'antiguedad'                 => ($request->antiguedad_cantidad !== null && $request->antiguedad_unidad)
                                                ? trim($request->antiguedad_cantidad . ' ' . $request->antiguedad_unidad)
                                                : null,
                'horario_trabajo'            => $request->horario_trabajo,
                'dependientes_economicos'    => $request->dependientes_economicos ?? 0,
                'ingreso_mensual'            => $this->parseMoney($request->ingreso_mensual),
                'otros_ingresos'             => $this->parseMoney($request->otros_ingresos),
                'ocupacion_categoria'        => $request->ocupacion_categoria,
                'conyuge_tiene_empleo'       => $request->conyuge_tiene_empleo,
                'conyuge_ocupacion'          => $request->conyuge_tiene_empleo === 'si' ? $request->conyuge_ocupacion : null,
                'conyuge_empresa'            => $request->conyuge_tiene_empleo === 'si' ? $request->conyuge_empresa : null,
                'conyuge_antiguedad'         => $request->conyuge_tiene_empleo === 'si' && $request->conyuge_antiguedad_unidad
                                                ? trim($request->conyuge_antiguedad_cantidad . ' ' . $request->conyuge_antiguedad_unidad)
                                                : null,
                'conyuge_ingreso'            => $request->conyuge_tiene_empleo === 'si' ? $this->parseMoney($request->conyuge_ingreso) : null,
                'otro_aporta'                => $request->otro_aporta,
                'aportaciones'               => json_encode([]),
                'ingresos_detalle'           => json_encode([
                    'solicitante' => $request->ingreso_solicitante,
                    'conyuge'     => $request->ingreso_conyuge,
                    'hijos_as'    => $request->ingreso_hijos_as,
                    'otros'       => $request->ingreso_otros,
                ]),
                'egresos_detalle'            => json_encode([
                    'alimentacion'   => $request->egreso_alimentacion,
                    'renta_o_predio' => $request->egreso_renta_o_predio,
                    'luz'            => $request->egreso_luz,
                    'agua'           => $request->egreso_agua,
                    'combustible'    => $request->egreso_combustible,
                    'transporte'     => $request->egreso_transporte,
                    'educacion'      => $request->egreso_educacion,
                    'telefono'       => $request->egreso_telefono,
                    'gastos_medicos' => $request->egreso_gastos_medicos,
                    'esparcimiento'  => $request->egreso_esparcimiento,
                    'otros'          => $request->egreso_otros,
                ]),
                'ingresos_totales'           => $this->parseMoney($request->ingreso_total),
                'egresos_totales'            => $this->parseMoney($request->egreso_total),
                'balance_tipo'               => $request->balance_tipo,
                'tiene_auto'                 => $request->tiene_auto,
                'cantidad_autos'             => $request->cantidad_autos ?? 0,
                'auto_categoria'             => $request->auto_categoria,
                'issste'                        => $request->issste,
                'issste_miembros'               => $request->issste === 'si' ? $request->issste_miembros : null,
                'imss'                          => $request->imss,
                'imss_miembros'                 => $request->imss === 'si' ? $request->imss_miembros : null,
                'seguro_popular'                => $request->seguro_popular,
                'seguro_popular_miembros'       => $request->seguro_popular === 'si' ? $request->seguro_popular_miembros : null,
                'consulta_particular'           => $request->consulta_particular,
                'consulta_particular_miembros'  => $request->consulta_particular === 'si' ? $request->consulta_particular_miembros : null,
                'monto_consultas'               => $request->consulta_particular === 'si' ? $this->parseMoney($request->monto_consultas) : null,
                'otros_salud'                   => $request->otros_salud,
                'miembros_asistencia_medica'    => null,
                'adicciones_detalle'         => json_encode(
                    collect($request->adiccion_tipo ?? [])
                        ->filter()
                        ->map(fn ($tipo, $i) => [
                            'tipo'               => $tipo,
                            'cantidad'           => $request->adiccion_cantidad[$i] ?? null,
                            'unidad'             => $request->adiccion_unidad[$i] ?? null,
                            'frecuencia_periodo' => $request->adiccion_frecuencia_periodo[$i] ?? null,
                        ])->values()->all()
                ),
                'relacion_familiar'          => $request->relacion_familiar,
                'regimen_vivienda_score'     => $request->regimen_vivienda_score,
                'tipo_vivienda'              => $request->tipo_vivienda,
                'espacio_habitaciones'       => $request->espacio_habitaciones,
                'caracteristicas_vivienda'   => json_encode($request->caracteristicas_vivienda ?? []),
                'banos'                      => $request->banos,
                'banos_otro_especifica'      => $request->banos_otro_especifica,
                'otros_espacios'             => $request->otros_espacios,
                'material_piso'              => $request->material_piso,
                'material_piso_otro'         => $request->material_piso_otro,
                'material_muros'             => $request->material_muros,
                'material_muros_otro'        => $request->material_muros_otro,
                'material_techo'             => $request->material_techo,
                'material_techo_otro'        => $request->material_techo_otro,
                'diagnostico_observaciones'  => $request->diagnostico_observaciones,
                'observaciones_trabajador_social' => $request->observaciones_trabajador_social,
                'observaciones_visita'       => $request->observaciones_visita,
                'firma_solicitante_nombre'   => $request->firma_solicitante_nombre,
                'firma_ts_nombre'            => $request->firma_ts_nombre,
                'puntos'                     => $request->puntos ?? null,
                'costo_tratamiento'          => $request->costo_tratamiento ?? null,
                'nivel1_pts'                 => $request->nivel1_pts ?? null,
                'nivel2_pts'                 => $request->nivel2_pts ?? null,
                'nivel3_pts'                 => $request->nivel3_pts ?? null,
                'dias_tratamiento'           => $request->dias_tratamiento ?? null,
                'updated_at'                 => now(),
            ]);

            // Reemplazar familia, vehículos, referencias, alimentación
            DB::table('familia')->where('id_socioeconomico', $idSocioeconomico)->delete();
            foreach ($request->ef_nombre ?? [] as $i => $nombre) {
                if (empty($nombre)) continue;
                DB::table('familia')->insert([
                    'id_familia'        => (string) Str::uuid(),
                    'id_socioeconomico' => $idSocioeconomico,
                    'nombre'            => $nombre,
                    'parentesco'        => $request->ef_parentesco[$i] ?? '',
                    'edad'              => (int) ($request->ef_edad[$i] ?? 0),
                    'sexo'              => $request->ef_sexo[$i] ?? 'M',
                    'estado_civil'      => $request->ef_edo_civil[$i] ?? '',
                    'ocupacion'         => $request->ef_ocupacion[$i] ?? '',
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ]);
            }

            DB::table('vehiculos')->where('id_socioeconomico', $idSocioeconomico)->delete();
            foreach ($request->auto_marca ?? [] as $i => $marca) {
                if (empty($marca)) continue;
                DB::table('vehiculos')->insert([
                    'id_vehiculo'       => (string) Str::uuid(),
                    'id_socioeconomico' => $idSocioeconomico,
                    'marca'             => $marca,
                    'modelo'            => $request->auto_modelo[$i] ?? '',
                    'anio'              => $request->auto_anio[$i] ?? null,
                    'propietario'       => $request->auto_propietario[$i] ?? '',
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ]);
            }

            DB::table('referencias')->where('id_socioeconomico', $idSocioeconomico)->delete();
            foreach ($request->ref_nombre ?? [] as $i => $nombre) {
                if (empty($nombre)) continue;
                DB::table('referencias')->insert([
                    'id_referencia'     => (string) Str::uuid(),
                    'id_socioeconomico' => $idSocioeconomico,
                    'nombre'            => $nombre,
                    'telefono'          => $request->ref_telefono[$i] ?? '',
                    'relacion'          => $request->ref_relacion[$i] ?? '',
                    'tiempo_conocerse'  => $request->ref_tiempo[$i] ?? '',
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ]);
            }

            DB::table('alimentacion')->where('id_socioeconomico', $idSocioeconomico)->delete();
            $alimentos = [
                'Carne de res', 'Carne de pollo', 'Carne de cerdo', 'Pescado',
                'Leche', 'Cereales', 'Huevo', 'Frutas', 'Verduras',
                'Leguminosas (Frijol, lentejas, etc.)',
            ];
            foreach ($alimentos as $alimento) {
                $freq = $request->input('alimento_' . Str::slug($alimento, '_'));
                if (empty($freq)) continue;
                DB::table('alimentacion')->insert([
                    'id_alimentacion'   => (string) Str::uuid(),
                    'id_socioeconomico' => $idSocioeconomico,
                    'tipo_alimento'     => $alimento,
                    'frecuencia'        => $freq,
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ]);
            }

            DB::commit();
            return redirect()->route('ADS.Admisiones.index')
                ->with('success', 'Estudio socioeconómico actualizado correctamente.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => 'Error al actualizar: ' . $e->getMessage()]);
        }
    }

    // ─────────────────────────────────────────────────────────────────
    // UPDATE ETAPA — actualiza la etapa del proceso del aspirante
    // ─────────────────────────────────────────────────────────────────
    public function updateEtapa(Request $request, string $idLlamada)
    {
        $request->validate(['etapa' => 'required|integer|min:1|max:7']);

        $llamada  = DB::table('registro_llamada')->where('id_llamada', $idLlamada)->firstOrFail();
        $aspirante = DB::table('aspirante')->where('id_aspirante', $llamada->id_aspirante)->first();

        // Bloquear si existe recibo pendiente de pago
        if ($aspirante) {
            $tieneReciboPendiente = DB::table('aspirante as asp')
                ->join('patients as p', 'p.id_aspirante', '=', 'asp.id_aspirante')
                ->join('receipts as r', 'r.patient_id', '=', 'p.id')
                ->where('asp.id_aspirante', $aspirante->id_aspirante)
                ->where('r.status', '!=', 'paid')
                ->whereNull('p.deleted_at')
                ->whereNull('r.deleted_at')
                ->exists();

            if ($tieneReciboPendiente) {
                return response()->json(['ok' => false, 'error' => 'El paciente tiene un recibo pendiente de pago. Registre el pago antes de cambiar la etapa.'], 422);
            }
        }

        DB::table('aspirante')
            ->where('id_aspirante', $llamada->id_aspirante)
            ->update([
                'etapa'               => $request->etapa,
                'etapa_actualizado_en' => now(),
                'etapa_actualizado_por' => Auth::id(),
                'updated_at'          => now(),
            ]);

        if ($aspirante) {
            $this->insertarEtapaBitacora($aspirante->id_aspirante, $aspirante->etapa, $request->etapa);

            $nuevaEtapa = (int) $request->etapa;

            $nombrePaciente = DB::table('aspirante')
                ->join('persona', 'aspirante.id_persona', '=', 'persona.id_persona')
                ->where('aspirante.id_aspirante', $aspirante->id_aspirante)
                ->value('persona.nombre') ?? 'Paciente';

            if ($nuevaEtapa === 6) {
                $yaExiste = AvisoIngreso::where('aspirante_id', $aspirante->id_aspirante)
                    ->where('tipo', 'paciente_proximamente')
                    ->where('estatus', 'pendiente')
                    ->exists();

                if (!$yaExiste) {
                    AvisoIngreso::create([
                        'tipo'            => 'paciente_proximamente',
                        'aspirante_id'    => $aspirante->id_aspirante,
                        'id_llamada'      => $idLlamada,
                        'nombre_paciente' => $nombrePaciente,
                        'para_rol'        => 'jefe_clinico',
                        'estatus'         => 'pendiente',
                        'creado_por'      => Auth::id(),
                    ]);
                }
            }

            if ($nuevaEtapa === 7) {
                Aviso::crearSiNoActivo('ingreso_clinico', $aspirante->id_aspirante, $idLlamada);

                $yaExiste = AvisoIngreso::where('aspirante_id', $aspirante->id_aspirante)
                    ->where('tipo', 'consejero_requerido')
                    ->where('estatus', 'pendiente')
                    ->exists();

                if (!$yaExiste) {
                    AvisoIngreso::create([
                        'tipo'            => 'consejero_requerido',
                        'aspirante_id'    => $aspirante->id_aspirante,
                        'id_llamada'      => $idLlamada,
                        'nombre_paciente' => $nombrePaciente,
                        'para_rol'        => 'jefe_clinico',
                        'estatus'         => 'pendiente',
                        'creado_por'      => Auth::id(),
                    ]);
                }
            }
        }

        return response()->json(['ok' => true, 'etapa' => $request->etapa]);
    }

    // ─────────────────────────────────────────────────────────────────
    // AVANZAR ETAPA — avanza al siguiente paso en el proceso
    // ─────────────────────────────────────────────────────────────────
    public function avanzarEtapa(Request $request, string $idLlamada)
    {
        $request->validate(['notas' => 'nullable|string|max:500']);

        $llamada  = DB::table('registro_llamada')->where('id_llamada', $idLlamada)->firstOrFail();
        $aspirante = DB::table('aspirante')->where('id_aspirante', $llamada->id_aspirante)->first();

        if (!$aspirante || $aspirante->redireccionado || $aspirante->etapa >= 7) {
            return back()->with('error', 'No se puede avanzar la etapa de este aspirante.');
        }

        // Bloquear avance si existe recibo pendiente de pago
        $tieneReciboPendiente = DB::table('aspirante as asp')
            ->join('patients as p', 'p.id_aspirante', '=', 'asp.id_aspirante')
            ->join('receipts as r', 'r.patient_id', '=', 'p.id')
            ->where('asp.id_aspirante', $aspirante->id_aspirante)
            ->where('r.status', '!=', 'paid')
            ->whereNull('p.deleted_at')
            ->whereNull('r.deleted_at')
            ->exists();

        if ($tieneReciboPendiente) {
            return back()->with('error', 'No se puede avanzar la etapa: el paciente tiene un recibo pendiente de pago. Registre el pago antes de continuar.');
        }

        $nuevaEtapa = $aspirante->etapa + 1;

        $this->avanzarEtapaAspirante($aspirante, $nuevaEtapa, $request->input('notas'));

        // Obtener nombre del aspirante para las notificaciones
        $nombrePaciente = DB::table('aspirante')
            ->join('persona', 'aspirante.id_persona', '=', 'persona.id_persona')
            ->where('aspirante.id_aspirante', $aspirante->id_aspirante)
            ->value('persona.nombre') ?? 'Paciente';

        if ($nuevaEtapa === 6) {
            // Notificar al jefe clínico que un paciente está próximo a ingresar
            $yaExiste = AvisoIngreso::where('aspirante_id', $aspirante->id_aspirante)
                ->where('tipo', 'paciente_proximamente')
                ->where('estatus', 'pendiente')
                ->exists();

            if (!$yaExiste) {
                AvisoIngreso::create([
                    'tipo'            => 'paciente_proximamente',
                    'aspirante_id'    => $aspirante->id_aspirante,
                    'id_llamada'      => $idLlamada,
                    'nombre_paciente' => $nombrePaciente,
                    'para_rol'        => 'jefe_clinico',
                    'estatus'         => 'pendiente',
                    'creado_por'      => Auth::id(),
                ]);
            }
        }

        if ($nuevaEtapa === 7) {
            Aviso::crearSiNoActivo('ingreso_clinico', $aspirante->id_aspirante, $idLlamada);

            // Notificar al jefe clínico que debe enviar un consejero a admisiones
            $yaExiste = AvisoIngreso::where('aspirante_id', $aspirante->id_aspirante)
                ->where('tipo', 'consejero_requerido')
                ->where('estatus', 'pendiente')
                ->exists();

            if (!$yaExiste) {
                AvisoIngreso::create([
                    'tipo'            => 'consejero_requerido',
                    'aspirante_id'    => $aspirante->id_aspirante,
                    'id_llamada'      => $idLlamada,
                    'nombre_paciente' => $nombrePaciente,
                    'para_rol'        => 'jefe_clinico',
                    'estatus'         => 'pendiente',
                    'creado_por'      => Auth::id(),
                ]);
            }
        }

        return back()->with('success', 'Etapa avanzada correctamente.');
    }

    // ─────────────────────────────────────────────────────────────────
    // REDIRECCIONAR — marca al aspirante como redireccionado a otra institución
    // ─────────────────────────────────────────────────────────────────
    public function redireccionarAspirante(Request $request, string $idLlamada)
    {
        $request->validate(['notas' => 'nullable|string|max:500']);

        $llamada  = DB::table('registro_llamada')->where('id_llamada', $idLlamada)->firstOrFail();
        $aspirante = DB::table('aspirante')->where('id_aspirante', $llamada->id_aspirante)->first();

        if (!$aspirante) abort(404);

        DB::table('aspirante')
            ->where('id_aspirante', $aspirante->id_aspirante)
            ->update([
                'redireccionado'       => true,
                'etapa_actualizado_en' => now(),
                'etapa_actualizado_por' => Auth::id(),
                'updated_at'           => now(),
            ]);

        $this->insertarEtapaBitacora(
            $aspirante->id_aspirante,
            $aspirante->etapa,
            $aspirante->etapa,
            true,
            $request->input('notas')
        );

        return back()->with('success', 'Aspirante marcado como redireccionado a otra institución.');
    }

    // ─────────────────────────────────────────────────────────────────
    // ESTADÍSTICAS — pipeline dashboard para jefe de admisiones / dirección
    // ─────────────────────────────────────────────────────────────────
    public function estadisticas(Request $request)
    {
        $etapasConfig = [
            1 => 'Solicitar información',
            2 => 'Cita de primera vez',
            3 => 'Valoración médica',
            4 => 'Estudio socioeconómico',
            5 => 'Laboratoriales',
            6 => 'Cita de ingreso',
            7 => 'Firma de documentos',
        ];

        $fechaDesde = $request->input('fecha_desde');
        $fechaHasta = $request->input('fecha_hasta');
        $errorFecha = null;

        if ($fechaDesde && $fechaHasta && $fechaDesde > $fechaHasta) {
            $errorFecha = 'La fecha de inicio no puede ser posterior a la fecha final.';
            $fechaDesde = $fechaHasta = null;
        }

        // Conteos por etapa (con filtro de fecha sobre rl.fecha)
        $porEtapaQuery = DB::table('aspirante as asp')
            ->join('registro_llamada as rl', 'rl.id_aspirante', '=', 'asp.id_aspirante')
            ->where('asp.redireccionado', false)
            ->whereNotNull('asp.etapa')
            ->select('asp.etapa', DB::raw('COUNT(*) as total'))
            ->groupBy('asp.etapa');

        if ($fechaDesde) $porEtapaQuery->whereDate('rl.fecha', '>=', $fechaDesde);
        if ($fechaHasta) $porEtapaQuery->whereDate('rl.fecha', '<=', $fechaHasta);

        $porEtapa = $porEtapaQuery->pluck('total', 'etapa');

        // Redireccionados (con filtro de fecha)
        $redireccionadosQuery = DB::table('aspirante as asp')
            ->join('registro_llamada as rl', 'rl.id_aspirante', '=', 'asp.id_aspirante')
            ->where('asp.redireccionado', true);

        if ($fechaDesde) $redireccionadosQuery->whereDate('rl.fecha', '>=', $fechaDesde);
        if ($fechaHasta) $redireccionadosQuery->whereDate('rl.fecha', '<=', $fechaHasta);

        $redireccionados = $redireccionadosQuery->count();
        $admitidos       = $porEtapa->get(7, 0);
        $totalActivos    = $porEtapa->sum() - $admitidos;

        // KPI fijos (no afectados por filtro de fecha)
        $ingresadosEsteMes = DB::table('etapa_bitacora')
            ->where('etapa_nueva', 7)
            ->where('redireccionado', false)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $totalNoRedireccionados = DB::table('aspirante')->where('redireccionado', false)->count();
        $tasaConversionGlobal   = $totalNoRedireccionados > 0
            ? round(($admitidos / $totalNoRedireccionados) * 100, 1)
            : 0;

        $tiempoPromedioCiclo = DB::table('aspirante as asp')
            ->join('registro_llamada as rl', 'rl.id_aspirante', '=', 'asp.id_aspirante')
            ->where('asp.etapa', 7)
            ->where('asp.redireccionado', false)
            ->whereNotNull('asp.etapa_actualizado_en')
            ->selectRaw('AVG(DATEDIFF(asp.etapa_actualizado_en, rl.fecha)) as avg_dias')
            ->value('avg_dias');
        $tiempoPromedioCiclo = $tiempoPromedioCiclo ? (int) round($tiempoPromedioCiclo) : null;

        // Tasas de conversión etapa N → N+1
        $tasasConversion = [];
        for ($n = 1; $n <= 6; $n++) {
            $cN    = $porEtapa->get($n, 0);
            $cNext = $porEtapa->get($n + 1, 0);
            $tasasConversion[$n] = $cN > 0 ? round(($cNext / $cN) * 100, 1) : null;
        }

        // Top 5 prospectos con más días sin avanzar (atención urgente)
        $atencionUrgente = DB::table('aspirante as asp')
            ->join('registro_llamada as rl', 'rl.id_aspirante', '=', 'asp.id_aspirante')
            ->join('persona as p', 'asp.id_persona', '=', 'p.id_persona')
            ->where('asp.redireccionado', false)
            ->where('asp.etapa', '<', 7)
            ->select(
                'asp.id_aspirante',
                'asp.etapa',
                'asp.etapa_actualizado_en',
                'p.nombre',
                'rl.id_llamada',
                'rl.folio',
                'rl.fecha as fecha_registro'
            )
            ->orderByRaw('COALESCE(asp.etapa_actualizado_en, rl.fecha) ASC')
            ->limit(5)
            ->get();

        // Evolución mensual: cuántos llegaron a etapa 7 en los últimos 6 meses
        $conversionMensual = DB::table('etapa_bitacora')
            ->where('etapa_nueva', 7)
            ->where('redireccionado', false)
            ->where('created_at', '>=', now()->subMonths(6))
            ->select(
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as mes"),
                DB::raw('COUNT(*) as admitidos')
            )
            ->groupBy('mes')
            ->orderBy('mes')
            ->get();

        return view('modulos.ads.admisiones.estadisticas', compact(
            'etapasConfig', 'porEtapa', 'redireccionados', 'totalActivos',
            'admitidos', 'ingresadosEsteMes', 'tasaConversionGlobal',
            'tiempoPromedioCiclo', 'tasasConversion', 'atencionUrgente',
            'conversionMensual', 'fechaDesde', 'fechaHasta', 'errorFecha'
        ));
    }

    // ─────────────────────────────────────────────────────────────────
    // HELPERS
    // ─────────────────────────────────────────────────────────────────
    private function parseMoney(?string $value): ?float
    {
        if ($value === null || $value === '') return null;
        return (float) preg_replace('/[^0-9.]/', '', $value);
    }

    // ─────────────────────────────────────────────────────────────────
    // RENOTIFICAR MÉDICO — crea un nuevo aviso cuando el anterior fue rechazado
    // ─────────────────────────────────────────────────────────────────
    public function renotificarMedico(string $idLlamada)
    {
        $llamada  = DB::table('registro_llamada')->where('id_llamada', $idLlamada)->firstOrFail();
        $aspirante = DB::table('aspirante')->where('id_aspirante', $llamada->id_aspirante)->first();

        if (!$aspirante || $aspirante->redireccionado || (int) $aspirante->etapa !== 3) {
            return back()->with('error', 'No es posible enviar una nueva notificación médica en este momento.');
        }

        $ultimoAviso = DB::table('avisos')
            ->where('id_aspirante', $aspirante->id_aspirante)
            ->where('tipo', 'valoracion_medica')
            ->orderByDesc('created_at')
            ->first();

        if (!$ultimoAviso || $ultimoAviso->status !== 'rechazado') {
            return back()->with('error', 'Solo se puede renotificar cuando el aviso anterior fue rechazado.');
        }

        $this->crearAvisoMedico($aspirante->id_aspirante, $idLlamada);

        return back()->with('success', 'Nueva notificación enviada al área médica.');
    }

    // ─────────────────────────────────────────────────────────────────
    // REGISTRAR LLEGADA — marca hora de llegada física del aspirante
    // NOM-028 §9.2.2: obligatorio para iniciar desintoxicación
    // ─────────────────────────────────────────────────────────────────
    public function registrarLlegada(Request $request, string $idLlamada)
    {
        $llamada  = DB::table('registro_llamada')->where('id_llamada', $idLlamada)->firstOrFail();
        $aspirante = DB::table('aspirante')->where('id_aspirante', $llamada->id_aspirante)->first();

        if ($llamada->fecha_llegada) {
            $hora = \Carbon\Carbon::parse($llamada->fecha_llegada)->format('H:i d/m/Y');

            return request()->expectsJson()
                ? response()->json(['ok' => false, 'error' => "La llegada ya fue registrada a las {$hora}."], 422)
                : back()->with('error', "La llegada ya fue registrada a las {$hora}.");
        }

        if ($aspirante && $aspirante->redireccionado) {
            return back()->with('error', 'Este expediente fue redireccionado a atención alternativa.');
        }

        $etapaActual = (int) ($aspirante->etapa ?? 1);

        if ($etapaActual < 5) {
            return back()->with('error', 'El aspirante aún no ha completado la valoración médica (etapa 5 requerida).');
        }

        DB::table('registro_llamada')
            ->where('id_llamada', $idLlamada)
            ->update([
                'fecha_llegada'            => now(),
                'llegada_registrada_por'   => Auth::id(),
                'updated_at'               => now(),
            ]);

        if ($aspirante && $etapaActual < 6) {
            $this->avanzarEtapaAspirante($aspirante, 6, 'Llegada registrada al centro');
        }

        $nombrePaciente = DB::table('aspirante as asp')
            ->join('persona as p', 'asp.id_persona', '=', 'p.id_persona')
            ->where('asp.id_aspirante', $llamada->id_aspirante)
            ->value('p.nombre') ?? 'Aspirante';

        foreach (['jefe_medico', 'jefa_admisiones'] as $rol) {
            $yaExiste = AvisoIngreso::where('aspirante_id', $llamada->id_aspirante)
                ->where('tipo', 'llegada_paciente')
                ->where('para_rol', $rol)
                ->where('estatus', 'pendiente')
                ->exists();

            if (!$yaExiste) {
                AvisoIngreso::create([
                    'tipo'            => 'llegada_paciente',
                    'aspirante_id'    => $llamada->id_aspirante,
                    'id_llamada'      => $idLlamada,
                    'nombre_paciente' => $nombrePaciente,
                    'para_rol'        => $rol,
                    'estatus'         => 'pendiente',
                    'creado_por'      => Auth::id(),
                ]);
            }
        }

        return back()->with('success', "{$nombrePaciente} registrado/a como llegado/a al centro.");
    }

    // ─────────────────────────────────────────────────────────────────
    // CONSENTIMIENTO INFORMADO — NOM-004-SSA3 §7.1
    // ─────────────────────────────────────────────────────────────────
    public const TEXTO_CONSENTIMIENTO_VERSION = '1.0';

    private const TEXTO_CONSENTIMIENTO = 'Yo, el(la) abajo firmante, de manera libre, voluntaria e informada, doy mi consentimiento para que el paciente indicado ingrese al programa de tratamiento residencial del Instituto Marakame, A.C., de conformidad con lo establecido en la NOM-028-SSA2-2009, NOM-004-SSA3-2012 y el Código de Ética institucional. Declaro haber recibido información suficiente sobre los objetivos, metodología, duración y normas del programa, así como sobre los derechos del paciente. Autorizo al personal clínico y médico del Instituto a realizar las intervenciones terapéuticas necesarias para el bienestar del paciente durante su estancia.';

    public function createConsentimiento(string $idLlamada)
    {
        $llamada = DB::table('registro_llamada')->where('id_llamada', $idLlamada)->firstOrFail();

        $aspirante = DB::table('aspirante')
            ->where('id_aspirante', $llamada->id_aspirante)
            ->first();

        if (!$aspirante || (int) $aspirante->etapa < 7 || $aspirante->redireccionado) {
            return redirect()
                ->route('ADS.Admisiones.show', $idLlamada)
                ->with('error', 'El consentimiento informado solo se registra en la etapa de firma de documentos (etapa 7).');
        }

        $yaExiste = DB::table('consentimientos')->where('id_llamada', $idLlamada)->exists();
        if ($yaExiste) {
            return redirect()
                ->route('ADS.Admisiones.show', $idLlamada)
                ->with('error', 'El consentimiento ya fue registrado para este expediente.');
        }

        $personaAspirante = DB::table('persona')
            ->where('id_persona', $aspirante->id_persona)
            ->first();

        $solicitante = DB::table('solicitante')
            ->where('id_solicitante', $llamada->id_solicitante)
            ->first();
        $personaSolicitante = $solicitante
            ? DB::table('persona')->where('id_persona', $solicitante->id_persona)->first()
            : null;

        $textoConsentimiento = self::TEXTO_CONSENTIMIENTO;

        return view('modulos.ads.admisiones.consentimiento.create', compact(
            'llamada', 'aspirante', 'personaAspirante', 'personaSolicitante', 'textoConsentimiento'
        ));
    }

    public function storeConsentimiento(Request $request, string $idLlamada)
    {
        $llamada = DB::table('registro_llamada')->where('id_llamada', $idLlamada)->firstOrFail();

        $aspirante = DB::table('aspirante')
            ->where('id_aspirante', $llamada->id_aspirante)
            ->first();

        if (!$aspirante || (int) $aspirante->etapa < 7 || $aspirante->redireccionado) {
            return response()->json([
                'message' => 'El consentimiento solo se registra en etapa 7.',
            ], 422);
        }

        $yaExiste = DB::table('consentimientos')->where('id_llamada', $idLlamada)->exists();
        if ($yaExiste) {
            return back()->withErrors([
                'consentimiento' => 'El consentimiento ya fue registrado. No se puede modificar.',
            ]);
        }

        $validated = $request->validate([
            'firmante'      => 'required|string|max:255',
            'parentesco'    => 'required|string|max:100',
            'tipo_firmante' => 'required|in:paciente,familiar,representante_legal',
            'fecha_firma'   => 'required|date|before_or_equal:today',
            'confirmacion1' => 'accepted',
            'confirmacion2' => 'accepted',
        ], [
            'firmante.required'      => 'El nombre del firmante es obligatorio.',
            'parentesco.required'    => 'El parentesco es obligatorio.',
            'tipo_firmante.required' => 'Seleccione el tipo de firmante.',
            'tipo_firmante.in'       => 'Seleccione el tipo de firmante.',
            'fecha_firma.required'   => 'La fecha de firma es obligatoria.',
            'fecha_firma.before_or_equal' => 'La fecha no puede ser futura.',
            'confirmacion1.accepted' => 'Debe confirmar que el firmante entiende y acepta el tratamiento.',
            'confirmacion2.accepted' => 'Debe confirmar que los datos capturados son verídicos.',
        ]);

        DB::table('consentimientos')->insert([
            'id_llamada'      => $idLlamada,
            'firmante'        => $validated['firmante'],
            'parentesco'      => $validated['parentesco'],
            'tipo_firmante'   => $validated['tipo_firmante'],
            'fecha_firma'     => $validated['fecha_firma'],
            'texto_version'   => self::TEXTO_CONSENTIMIENTO_VERSION,
            'registrado_por'  => Auth::id(),
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);

        // Registro de auditoría
        \App\Models\AuditLog::log(
            'consentimiento_registrado',
            null,
            null,
            ['firmante' => $validated['firmante'], 'tipo' => $validated['tipo_firmante']],
            "Consentimiento informado registrado para id_llamada={$idLlamada}"
        );

        // Generar y almacenar PDF
        try {
            $personaAspirante = DB::table('persona')
                ->where('id_persona', $aspirante->id_persona)
                ->first();
            $consentimiento = DB::table('consentimientos')->where('id_llamada', $idLlamada)->first();

            $pdf = Pdf::loadView('modulos.ads.admisiones.pdf.consentimiento', [
                'llamada'          => $llamada,
                'consentimiento'   => $consentimiento,
                'personaAspirante' => $personaAspirante,
                'texto'            => self::TEXTO_CONSENTIMIENTO,
            ])->setPaper('a4', 'portrait');

            $pdfDir = storage_path('app/private/consentimientos');
            if (!is_dir($pdfDir)) {
                mkdir($pdfDir, 0755, true);
            }
            $pdf->save($pdfDir . '/' . $idLlamada . '.pdf');
        } catch (\Throwable) {
            // PDF falla: registro en DB ya está guardado; se puede regenerar
        }

        return redirect()
            ->route('ADS.Admisiones.show', $idLlamada)
            ->with('success', 'Consentimiento informado registrado correctamente.');
    }

    public function pdfConsentimiento(string $idLlamada)
    {
        $llamada = DB::table('registro_llamada')->where('id_llamada', $idLlamada)->firstOrFail();

        $consentimiento = DB::table('consentimientos')
            ->where('id_llamada', $idLlamada)
            ->firstOrFail();

        $aspirante = DB::table('aspirante')
            ->where('id_aspirante', $llamada->id_aspirante)
            ->first();
        $personaAspirante = $aspirante
            ? DB::table('persona')->where('id_persona', $aspirante->id_persona)->first()
            : null;

        $pdf = Pdf::loadView('modulos.ads.admisiones.pdf.consentimiento', [
            'llamada'          => $llamada,
            'consentimiento'   => $consentimiento,
            'personaAspirante' => $personaAspirante,
            'texto'            => self::TEXTO_CONSENTIMIENTO,
        ])->setPaper('a4', 'portrait');

        $folio = $llamada->folio ?? $idLlamada;
        return $pdf->download("consentimiento-{$folio}.pdf");
    }

    public function crearAvisoMedico(
        string $idAspirante,
        ?string $idLlamada,
        ?string $idCita = null,
        ?string $fechaHoraCita = null
    ): void {
        Aviso::crearSiNoActivo('valoracion_medica', $idAspirante, $idLlamada, $idCita, $fechaHoraCita);
    }

    public function crearAvisoClinico(
        string $idAspirante,
        ?string $idLlamada,
        ?string $idCita = null,
        ?string $fechaHoraCita = null,
        string $tipo = 'ingreso_clinico'
    ): void {
        Aviso::crearSiNoActivo($tipo, $idAspirante, $idLlamada, $idCita, $fechaHoraCita);
    }
}
