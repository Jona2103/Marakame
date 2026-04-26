@extends('layouts.clinical')
@section('title', 'Editar Historia Clínica')
@section('page-title', 'Historias Clínicas')

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Editar Historia Clínica</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item"><a href="{{ route('MED.HistoriaClinica.index') }}">Historias Clínicas</a></li>
          <li class="breadcrumb-item"><a href="{{ route('MED.HistoriaClinica.show', $historia_clinica) }}">Exp. #{{ $historia_clinica->id }}</a></li>
          <li class="breadcrumb-item active">Editar</li>
        </ol>
      </nav>
    </div>
    <span class="badge" style="background:var(--mk-light);color:var(--mk-primary);padding:6px 14px;border-radius:20px;font-size:12px;">NOM-004-SSA3-2012</span>
  </div>
</div>

@if($errors->any())
<div class="alert alert-danger mb-3">
  <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
</div>
@endif

<form method="POST" action="{{ route('MED.HistoriaClinica.update', $historia_clinica) }}" id="hc-form">
@csrf
@method('PUT')

{{-- ── Navegación por pasos ──────────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="card-body p-0">
    <div class="d-flex" id="step-nav" style="border-radius:12px;overflow:hidden;">
      @php
        $steps = [
          ['id'=>'s1','label'=>'1. Padecimiento actual'],
          ['id'=>'s2','label'=>'2.1 Heredofamiliares'],
          ['id'=>'s3','label'=>'2.2-2.5 Personales'],
          ['id'=>'s4','label'=>'3-4. Exploración'],
          ['id'=>'s5','label'=>'6-7. Terapéuticas'],
          ['id'=>'s6','label'=>'8-9. Diagnóstico'],
        ];
      @endphp
      @foreach($steps as $i => $step)
        <button type="button" class="step-btn {{ $i===0?'active':'' }}" data-target="{{ $step['id'] }}"
          style="flex:1;padding:10px 4px;font-size:10.5px;border:none;
                 border-right:{{ $i<count($steps)-1?'0.5px solid rgba(123,28,46,0.15)':'none' }};
                 background:{{ $i===0?'var(--mk-primary)':'#fff' }};
                 color:{{ $i===0?'#fff':'#6B5555' }};cursor:pointer;font-weight:{{ $i===0?'500':'400' }};">
          {{ $step['label'] }}
        </button>
      @endforeach
    </div>
  </div>
</div>

<div id="step-alert" class="alert alert-warning mb-3 d-none">
  <strong>Campos requeridos:</strong>
  <ul id="step-alert-list" class="mb-0 mt-1"></ul>
</div>

{{-- ══════════════════════════════════════════════════════════════════ --}}
{{-- S1 · Padecimiento actual                                         --}}
{{-- ══════════════════════════════════════════════════════════════════ --}}
<div class="form-section" id="s1">

  {{-- Encabezado: paciente, fecha, cédula --}}
  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>Datos del expediente</div>
    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-8">
          <label class="mk-label">Paciente</label>
          <select name="patient_id" id="patient-select" class="form-select" disabled>
            @foreach($patients as $p)
              <option value="{{ $p->id }}" {{ old('patient_id', $selectedPatientId)==$p->id?'selected':'' }}>
                {{ $p->full_name }}
              </option>
            @endforeach
          </select>
          <input type="hidden" name="patient_id" value="{{ old('patient_id', $selectedPatientId) }}">
        </div>
        <div class="col-md-4">
          <label class="mk-label">Fecha y hora <span class="text-danger">*</span></label>
          <input type="datetime-local" name="fecha" class="form-control" required
            value="{{ old('fecha') }}">
        </div>
      </div>
    </div>
  </div>

  {{-- Sección 1: Padecimiento actual --}}
  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>1. Padecimiento actual</div>
    <div class="card-body">
      <div class="row g-3">

        <div class="col-12">
          <label class="mk-label">¿Está siendo atendido por algún problema de salud en la actualidad?, ¿cuál es?</label>
          <textarea name="pad_atencion_salud" class="form-control" rows="3"
            placeholder="Describe el problema de salud actual...">{{ old('pad_atencion_salud') }}</textarea>
        </div>

        <div class="col-12">
          <label class="mk-label">¿Está tomando algún medicamento por prescripción médica o se está automedicando?, ¿cuál? <span class="text-muted" style="font-size:10px;">(EN HOJA ANEXA si aplica)</span></label>
          <textarea name="pad_medicamento" class="form-control" rows="3"
            placeholder="Medicamentos que toma actualmente, dosis, prescriptor...">{{ old('pad_medicamento') }}</textarea>
        </div>

        <div class="col-12">
          <label class="mk-label">Factores desencadenantes</label>
          <textarea name="pad_factores" class="form-control" rows="3"
            placeholder="Ej. Familiares, deterioro de la salud, problemas laborales...">{{ old('pad_factores') }}</textarea>
        </div>

        <div class="col-12">
          <label class="mk-label">Evolución y Estado actual <span class="text-muted" style="font-size:10px;">(incluir datos de patrón de consumo, abstinencia)</span></label>
          <textarea name="pad_evolucion" class="form-control" rows="5"
            placeholder="Inicio del consumo, sustancias, evolución, frecuencia, última vez, intentos de abandono...">{{ old('pad_evolucion') }}</textarea>
        </div>

        <div class="col-md-6">
          <label class="mk-label">Diagnóstico clínico</label>
          <textarea name="pad_diagnostico" class="form-control" rows="3"
            placeholder="Diagnóstico clínico con CIE-10 si aplica...">{{ old('pad_diagnostico') }}</textarea>
        </div>

        <div class="col-md-6">
          <label class="mk-label">Observaciones</label>
          <textarea name="pad_observaciones" class="form-control" rows="3"
            placeholder="Observaciones generales del padecimiento...">{{ old('pad_observaciones') }}</textarea>
        </div>

        {{-- Responsable del establecimiento --}}
        <div class="col-12"><hr style="border-color:rgba(123,28,46,.15);margin:4px 0;"></div>
        <div class="col-md-4">
          <label class="mk-label">Responsable del establecimiento</label>
          <input type="text" name="pad_responsable" class="form-control"
            placeholder="Nombre del responsable" value="{{ old('pad_responsable') }}">
        </div>
        <div class="col-md-4">
          <label class="mk-label">Firma — Responsable</label>
          <input type="text" name="pad_firma_responsable" class="form-control"
            placeholder="Nombre para firma" value="{{ old('pad_firma_responsable') }}">
        </div>
        <div class="col-md-4">
          <label class="mk-label">Cédula profesional — Responsable</label>
          <input type="text" name="pad_cedula_responsable" class="form-control" maxlength="30"
            placeholder="Núm. de cédula" value="{{ old('pad_cedula_responsable') }}">
        </div>

        {{-- Personal que refiere --}}
        <div class="col-md-4">
          <label class="mk-label">Personal que refiere</label>
          <input type="text" name="pad_personal_refiere" class="form-control"
            placeholder="Nombre del personal que refiere" value="{{ old('pad_personal_refiere') }}">
        </div>
        <div class="col-md-4">
          <label class="mk-label">Firma — Personal que refiere</label>
          <input type="text" name="pad_firma_personal" class="form-control"
            placeholder="Nombre para firma" value="{{ old('pad_firma_personal') }}">
        </div>
        <div class="col-md-4">
          <label class="mk-label">Cédula profesional — Personal que refiere</label>
          <input type="text" name="pad_cedula_personal" class="form-control" maxlength="30"
            placeholder="Núm. de cédula" value="{{ old('pad_cedula_personal') }}">
        </div>

      </div>
    </div>
  </div>

  <div class="d-flex justify-content-end gap-2">
    <a href="{{ route('MED.HistoriaClinica.show', $historia_clinica) }}" class="btn btn-outline-mk">Cancelar</a>
    <button type="button" class="btn btn-primary-mk btn-next" data-next="s2">Siguiente →</button>
  </div>
</div>

{{-- ══════════════════════════════════════════════════════════════════ --}}
{{-- S2 · 2.1 Antecedentes Heredofamiliares                          --}}
{{-- ══════════════════════════════════════════════════════════════════ --}}
<div class="form-section d-none" id="s2">

  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>2.1 Antecedentes Heredofamiliares</div>
    <div class="card-body p-0">
      <div style="overflow-x:auto;">
        <table class="table table-bordered mb-0" style="font-size:12px;min-width:900px;">
          <thead style="background:#f5eeef;">
            <tr>
              <th style="width:12%;vertical-align:middle;">Familiar</th>
              <th>Enfermedades Crónico-degenerativas</th>
              <th>Infecto-contagiosas</th>
              <th>Alérgicas</th>
              <th>Eventos traumáticos</th>
              <th>Consumo de sustancias / adicción</th>
              <th>Otras enf. mentales</th>
              <th>Causas de defunción</th>
            </tr>
          </thead>
          <tbody>
            @php
              $miembros = [
                'padres'       => 'a. Padres',
                'hermanos'     => 'b. Hermanos',
                'conyuge'      => 'c. Cónyuge',
                'hijos'        => 'd. Hijos',
                'colaterales'  => 'e. Colaterales',
                'convivientes' => 'f. Convivientes',
              ];
              $cats = [
                'enf_cronicas' => '',
                'infecto'      => '',
                'alergicas'    => '',
                'traumaticos'  => '',
                'consumo'      => '',
                'enf_mentales' => '',
                'causas_def'   => '',
              ];
            @endphp
            @foreach($miembros as $key => $label)
            <tr>
              <td class="fw-semibold" style="background:#fdf9f9;vertical-align:middle;">{{ $label }}</td>
              @foreach(array_keys($cats) as $cat)
              <td style="padding:4px;">
                <input type="text" name="fam_{{ $key }}_{{ $cat }}" class="form-control form-control-sm"
                  placeholder="NEGADO" value="{{ old('fam_'.$key.'_'.$cat) }}">
              </td>
              @endforeach
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="d-flex justify-content-between">
    <button type="button" class="btn btn-outline-mk btn-prev" data-prev="s1">← Anterior</button>
    <button type="button" class="btn btn-primary-mk btn-next" data-next="s3">Siguiente →</button>
  </div>
</div>

{{-- ══════════════════════════════════════════════════════════════════ --}}
{{-- S3 · 2.2 Personales no patológico + 2.4 Alto riesgo + 2.5 Psicobio --}}
{{-- ══════════════════════════════════════════════════════════════════ --}}
<div class="form-section d-none" id="s3">

  {{-- 2.2 Personales no patológico --}}
  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>2.2 Personales no patológico</div>
    <div class="card-body p-0">
      <table class="table table-bordered mb-0" style="font-size:12px;">
        @php
          $pers = [
            'estrato'           => 'a. Estrato socioeconómico',
            'habitacion'        => 'b. Habitación',
            'higiene'           => 'c. Higiene',
            'inmunizaciones'    => 'd. Inmunizaciones',
            'alergicos'         => 'e. Alérgicos',
            'quirurgicos'       => 'f. Quirúrgicos',
            'traumaticos'       => 'g. Traumáticos',
            'transfusionales'   => 'h. Transfusionales',
            'ginecoobstetricas' => 'i. Ginecobstetricias',
            'consumo'           => 'j. Consumo de sustancias (tabaco, alcohol y otras drogas)',
          ];
        @endphp
        @foreach($pers as $key => $label)
        <tr>
          <td style="width:35%;font-weight:600;background:#fdf9f9;vertical-align:middle;padding:6px 10px;">{{ $label }}</td>
          <td style="padding:4px 8px;">
            <input type="text" name="pers_{{ $key }}" class="form-control form-control-sm"
              placeholder="Descripción..." value="{{ old('pers_'.$key) }}">
          </td>
        </tr>
        @endforeach
      </table>
    </div>
  </div>

  {{-- Tabla FEMENINO --}}
  <div class="content-card mb-3" id="gineco-section">
    <div class="mk-section-header"><span class="mk-dot"></span>2.3 Antecedentes Ginecoobstétricos (FEMENINO)</div>
    <div class="card-body p-0">
      <div style="overflow-x:auto;">
        <table class="table table-bordered mb-0" style="font-size:12px;min-width:750px;">
          <thead style="background:#f5eeef;">
            <tr>
              <th style="width:14%;vertical-align:middle;">FEMENINO</th>
              <th>Menarca</th>
              <th>Ciclos</th>
              <th>FUM</th>
              <th>IVSA</th>
              <th>Nº parejas sexuales</th>
              <th>Fecha último evento obstétrico</th>
            </tr>
          </thead>
          <tbody>
            {{-- Fila general --}}
            <tr>
              <td class="fw-semibold" style="background:#fdf9f9;vertical-align:middle;font-size:11px;">General</td>
              <td><input type="text" name="fem_menarca" class="form-control form-control-sm" value="{{ old('fem_menarca') }}"></td>
              <td><input type="text" name="fem_ciclos" class="form-control form-control-sm" value="{{ old('fem_ciclos') }}"></td>
              <td><input type="text" name="fem_fum" class="form-control form-control-sm" value="{{ old('fem_fum') }}"></td>
              <td><input type="text" name="fem_ivsa" class="form-control form-control-sm" value="{{ old('fem_ivsa') }}"></td>
              <td><input type="text" name="fem_parejas" class="form-control form-control-sm" value="{{ old('fem_parejas') }}"></td>
              <td><input type="text" name="fem_ultimo_evento" class="form-control form-control-sm" value="{{ old('fem_ultimo_evento') }}"></td>
            </tr>
            {{-- G, P, A, C como filas con todas las columnas --}}
            @foreach(['g'=>'G (Gestas)','p'=>'P (Partos)','a'=>'A (Abortos)','c'=>'C (Cesáreas)'] as $k => $lbl)
            <tr>
              <td class="fw-semibold" style="background:#fdf9f9;vertical-align:middle;">{{ $lbl }}</td>
              <td><input type="text" name="fem_{{ $k }}_menarca" class="form-control form-control-sm" value="{{ old('fem_'.$k.'_menarca') }}"></td>
              <td><input type="text" name="fem_{{ $k }}_ciclos" class="form-control form-control-sm" value="{{ old('fem_'.$k.'_ciclos') }}"></td>
              <td><input type="text" name="fem_{{ $k }}_fum" class="form-control form-control-sm" value="{{ old('fem_'.$k.'_fum') }}"></td>
              <td><input type="text" name="fem_{{ $k }}_ivsa" class="form-control form-control-sm" value="{{ old('fem_'.$k.'_ivsa') }}"></td>
              <td><input type="text" name="fem_{{ $k }}_parejas" class="form-control form-control-sm" value="{{ old('fem_'.$k.'_parejas') }}"></td>
              <td><input type="text" name="fem_{{ $k }}_ultimo_evento" class="form-control form-control-sm" value="{{ old('fem_'.$k.'_ultimo_evento') }}"></td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>

  {{-- 2.4 Alto riesgo --}}
  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>2.4 Alto riesgo</div>
    <div class="card-body">
      <textarea name="ant_alto_riesgo" class="form-control" rows="2"
        placeholder="NO APLICA / describir factores de alto riesgo...">{{ old('ant_alto_riesgo') }}</textarea>
    </div>
  </div>

  {{-- 2.5 Psicobiografía --}}
  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>2.5 Psicobiografía</div>
    <div class="card-body p-0">
      <table class="table table-bordered mb-0" style="font-size:12px;">
        @php
          $psic = [
            'embarazo'          => 'a. Embarazo, parto y desarrollo psicomotriz',
            'nucleo'            => 'b. Núcleo familiar, personalidad de padres y hermanos, relaciones entre ellos',
            'escolaridad'       => 'c. Escolaridad: inicio, grado máximo, rendimiento escolar, hábitos',
            'vida_laboral'      => 'd. Vida laboral: inicio, motivos, progreso, gratificaciones',
            'vida_sexual'       => 'e. Vida sexual: grafo de información, experiencias, hábitos, masturbación, preferencias.',
            'vida_conyugal'     => 'f. Vida conyugal o de pareja: matrimonio, personalidad del cónyuge, armonía, divorcio',
            'vida_social'       => 'g. Vida social: intereses recreativos, artísticos, deportivos, culturales y religiosos',
            'instancias_legales'=> 'h. Instancias legales: conflictos, antecedentes penales',
            'familiares_drogas' => 'i. Si tiene familiares que consuman alcohol u otras drogas: parentesco, sustancias y problemas',
            'hospitalizaciones' => 'J. En los últimos 12 meses, ¿en cuántas ocasiones estuvo en el hospital por problemas relacionados con el consumo de alcohol/drogas?',
            'condicion_llegada' => 'K. Describa la condición en la que llegó y qué medidas se tomaron en el hospital',
          ];
        @endphp
        @foreach($psic as $key => $label)
        <tr>
          <td style="width:38%;font-weight:600;background:#fdf9f9;vertical-align:top;padding:6px 10px;">{{ $label }}</td>
          <td style="padding:4px 8px;">
            <textarea name="psic_{{ $key }}" class="form-control form-control-sm" rows="2"
              placeholder="...">{{ old('psic_'.$key) }}</textarea>
          </td>
        </tr>
        @endforeach
      </table>
    </div>
  </div>

  <div class="d-flex justify-content-between">
    <button type="button" class="btn btn-outline-mk btn-prev" data-prev="s2">← Anterior</button>
    <button type="button" class="btn btn-primary-mk btn-next" data-next="s4">Siguiente →</button>
  </div>
</div>

{{-- ══════════════════════════════════════════════════════════════════ --}}
{{-- S4 · Interrogatorio + Exploración física                         --}}
{{-- ══════════════════════════════════════════════════════════════════ --}}
<div class="form-section d-none" id="s4">

  {{-- Interrogatorio por aparatos y sistemas --}}
  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>2. Interrogatorio por aparatos y sistemas</div>
    <div class="card-body">
      <p style="font-size:11px;color:#6B5555;margin-bottom:8px;">
        (cardiovascular, respiración, digestivo, endocrino, genitourinario, piel y anexos, <u>otros</u>. Recabar información relacionada al uso de sustancias.)
      </p>
      <textarea name="int_sistemas" class="form-control" rows="5"
        placeholder="Describe los hallazgos por aparatos y sistemas...">{{ old('int_sistemas') }}</textarea>
    </div>
  </div>

  {{-- 3. Exploración física --}}
  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>4.1 Signos Vitales</div>
    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-3">
          <label class="mk-label">Peso ideal (kg)</label>
          <input type="number" name="exp_peso_ideal" class="form-control" min="20" max="300" step="0.1"
            placeholder="70.0" value="{{ old('exp_peso_ideal') }}">
        </div>
        <div class="col-md-3">
          <label class="mk-label">Talla (m)</label>
          <input type="number" name="exp_talla" class="form-control vs-inp" min="0.5" max="2.5" step="0.01"
            placeholder="1.70" value="{{ old('exp_talla') }}"
            data-min="0.5" data-max="2.5" data-lbl="Talla">
        </div>
        <div class="col-md-3">
          <label class="mk-label">Peso real (kg)</label>
          <input type="number" name="exp_peso" class="form-control vs-inp" min="20" max="300" step="0.1"
            placeholder="70.0" value="{{ old('exp_peso') }}"
            data-min="20" data-max="300" data-lbl="Peso real">
        </div>
        <div class="col-md-3">
          <label class="mk-label">T.A. Sistólica / Diastólica</label>
          <div class="input-group">
            <input type="number" name="exp_ta_sistolica" class="form-control vs-inp" min="60" max="250"
              placeholder="120" value="{{ old('exp_ta_sistolica') }}"
              data-min="60" data-max="180" data-lbl="T.A. Sistólica">
            <span class="input-group-text">/</span>
            <input type="number" name="exp_ta_diastolica" class="form-control vs-inp" min="30" max="150"
              placeholder="80" value="{{ old('exp_ta_diastolica') }}"
              data-min="30" data-max="110" data-lbl="T.A. Diastólica">
          </div>
        </div>
        <div class="col-md-3">
          <label class="mk-label">F.C. (lpm)</label>
          <input type="number" name="exp_frecuencia_cardiaca" class="form-control vs-inp" min="30" max="220"
            placeholder="64" value="{{ old('exp_frecuencia_cardiaca') }}"
            data-min="50" data-max="150" data-lbl="F.C.">
        </div>
        <div class="col-md-3">
          <label class="mk-label">Temperatura (°C)</label>
          <input type="number" name="exp_temperatura" class="form-control vs-inp" min="34" max="42" step="0.1"
            placeholder="36.5" value="{{ old('exp_temperatura') }}"
            data-min="35" data-max="39" data-lbl="Temperatura">
        </div>
        <div class="col-md-3">
          <label class="mk-label">F.R. (rpm)</label>
          <input type="number" name="exp_frecuencia_respiratoria" class="form-control vs-inp" min="8" max="60"
            placeholder="16" value="{{ old('exp_frecuencia_respiratoria') }}"
            data-min="8" data-max="30" data-lbl="F.R.">
        </div>
        <div class="col-md-3">
          <label class="mk-label">Saturación O₂ (%)</label>
          <input type="number" name="exp_saturacion" class="form-control vs-inp" min="50" max="100" step="0.1"
            placeholder="98" value="{{ old('exp_saturacion') }}"
            data-min="90" data-max="100" data-lbl="Saturación O₂">
        </div>
      </div>
      <div id="vs-alert" class="alert alert-warning mt-3 d-none">
        <i class="fas fa-triangle-exclamation me-2"></i><strong>Valores fuera de rango:</strong>
        <ul id="vs-alert-list" class="mb-0 mt-1"></ul>
      </div>
    </div>
  </div>

  {{-- 4.2 Exploración físico-neurológica --}}
  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>4.2 Exploración físico-neurológica</div>
    <div class="card-body p-0">
      <table class="table table-bordered mb-0" style="font-size:12px;">
        @php
          $regiones = [
            'exp_cabeza'      => 'Cabeza y cuello',
            'exp_torax'       => 'Tórax',
            'exp_abdomen'     => 'Abdomen',
            'exp_genitales'   => 'Genitales',
            'exp_columna'     => 'Columna vertebral',
            'exp_extremidades'=> 'Extremidades, piel y faneras',
          ];
        @endphp
        @foreach($regiones as $field => $label)
        <tr>
          <td style="width:28%;font-weight:600;background:#fdf9f9;vertical-align:middle;padding:6px 10px;">{{ $label }}</td>
          <td style="padding:4px 8px;">
            <textarea name="{{ $field }}" class="form-control form-control-sm" rows="2"
              placeholder="Hallazgos de exploración...">{{ old($field) }}</textarea>
          </td>
        </tr>
        @endforeach
      </table>

      {{-- Subsección Neurológica --}}
      <div class="mk-section-header" style="font-size:11px;padding:4px 10px;background:#a04060;">
        <span class="mk-dot"></span>Neurológica
      </div>
      <table class="table table-bordered mb-0" style="font-size:12px;">
        @php
          $neuro = [
            'neuro_pares'       => 'a. Pares Craneales',
            'neuro_motor'       => 'b. Sistema motor',
            'neuro_sensibilidad'=> 'c. Sensibilidad',
            'neuro_reflejos'    => 'd. Reflejos (OT)',
            'neuro_vestibulo'   => 'e. Sistema vestíbulo-cerebeloso (equilibrio)',
            'neuro_marcha'      => 'f. Marcha',
            'neuro_dominancia'  => 'g. Dominancia cerebral',
          ];
        @endphp
        @foreach($neuro as $field => $label)
        <tr>
          <td style="width:28%;font-weight:600;background:#fdf9f9;vertical-align:middle;padding:6px 10px;">{{ $label }}</td>
          <td style="padding:4px 8px;">
            <input type="text" name="{{ $field }}" class="form-control form-control-sm"
              placeholder="Hallazgo..." value="{{ old($field) }}">
          </td>
        </tr>
        @endforeach
      </table>
    </div>
  </div>

  {{-- Exámenes de laboratorio --}}
  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>a) Exámenes de laboratorio, gabinete y otros previos y actuales</div>
    <div class="card-body">
      <textarea name="exp_laboratorio" class="form-control" rows="5"
        placeholder="Resultados de laboratorio y gabinete...">{{ old('exp_laboratorio') }}</textarea>
    </div>
  </div>

  <div class="d-flex justify-content-between">
    <button type="button" class="btn btn-outline-mk btn-prev" data-prev="s3">← Anterior</button>
    <button type="button" class="btn btn-primary-mk btn-next" data-next="s5">Siguiente →</button>
  </div>
</div>

{{-- ══════════════════════════════════════════════════════════════════ --}}
{{-- S5 · Terapéuticas previas + Examen mental                       --}}
{{-- ══════════════════════════════════════════════════════════════════ --}}
<div class="form-section d-none" id="s5">

  {{-- Sección 6: Terapéuticas previas --}}
  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>6. Terapéuticas previas empleadas</div>
    <div class="card-body p-0">
      <table class="table table-bordered mb-0" style="font-size:12px;">
        <thead style="background:#f5eeef;">
          <tr>
            <th colspan="2">Resultados obtenidos en cada uno</th>
          </tr>
        </thead>
        <tbody>
          @php
            $teraps = [
              'terap_fisicos'           => 'a. Tratamientos físicos',
              'terap_farmacologicos'    => 'b. Farmacológicos',
              'terap_psicoterapeuticos' => 'c. Psicoterapéuticos',
              'terap_alternativos'      => 'd. Alternativos',
            ];
          @endphp
          @foreach($teraps as $field => $label)
          <tr>
            <td style="width:30%;font-weight:600;background:#fdf9f9;vertical-align:middle;padding:6px 10px;">{{ $label }}</td>
            <td style="padding:4px 8px;">
              <input type="text" name="{{ $field }}" class="form-control form-control-sm"
                placeholder="NEGADOS / describir..." value="{{ old($field) }}">
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  {{-- Sección 7: Examen mental --}}
  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>7. Examen mental</div>
    <div class="card-body p-0">
      <table class="table table-bordered mb-0" style="font-size:12px;">
        @php
          $em = [
            'em_inspeccion'              => 'a. Inspección general: apariencia, actitud, conciencia, conducta motora, forma de relación, autismo',
            'em_lenguaje_pensamiento'    => 'b. Lenguaje y pensamiento: fluidez, retardo, aceleración, articulación, coherencia, tonalidad, congruencia, fobias, obsesiones y delirios',
            'em_funciones_intelectuales' => 'c. Funciones intelectuales: orientación, atención, comprensión, concentración, memoria, análisis, síntesis, conación, volición, juicio, crítica',
            'em_afectividad'             => 'd. Afectividad: indiferencia, tristeza, euforia, labilidad, ansiedad, aplanamiento, ambivalencia, disociación',
            'em_funciones_alucinaciones' => 'e. Funciones, alucinaciones, alucinosis, despersonalización, macropsias, micropsias, extrañezas',
            'em_ideacion'                => 'f. Ideación: delirios, proyecto a futuro, sueño, conciencia de enfermedad',
          ];
        @endphp
        @foreach($em as $field => $label)
        <tr>
          <td style="width:38%;font-weight:600;background:#fdf9f9;vertical-align:top;padding:6px 10px;">{{ $label }}</td>
          <td style="padding:4px 8px;">
            <textarea name="{{ $field }}" class="form-control form-control-sm" rows="2"
              placeholder="...">{{ old($field) }}</textarea>
          </td>
        </tr>
        @endforeach
        <tr>
          <td style="font-weight:600;background:#fdf9f9;padding:6px 10px;">Observaciones</td>
          <td style="padding:4px 8px;">
            <textarea name="em_observaciones_mental" class="form-control form-control-sm" rows="2"
              placeholder="Observaciones del examen mental...">{{ old('em_observaciones_mental') }}</textarea>
          </td>
        </tr>
      </table>
    </div>
  </div>

  <div class="d-flex justify-content-between">
    <button type="button" class="btn btn-outline-mk btn-prev" data-prev="s4">← Anterior</button>
    <button type="button" class="btn btn-primary-mk btn-next" data-next="s6">Siguiente →</button>
  </div>
</div>

{{-- ══════════════════════════════════════════════════════════════════ --}}
{{-- S6 · Impresión diagnóstica + Tratamiento                        --}}
{{-- ══════════════════════════════════════════════════════════════════ --}}
<div class="form-section d-none" id="s6">

  {{-- Sección 8: Impresión diagnóstica --}}
  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>8. Impresión diagnóstica</div>
    <div class="card-body">

      <label class="mk-label mb-2">Diagnósticos CIE-10 (máximo 11)</label>
      <div id="dx-container">
        @php $dxCodigos = old('dx_codigo', []); $dxDescs = old('dx_descripcion', []); $dxTotal = max(count($dxCodigos), 2); @endphp
        @for($i = 0; $i < $dxTotal; $i++)
        <div class="dx-row row g-2 align-items-center mb-2">
          <div class="col-md-2">
            <input type="text" name="dx_codigo[]" class="form-control form-control-sm"
              placeholder="F10.2" maxlength="20" value="{{ $dxCodigos[$i] ?? '' }}">
          </div>
          <div class="col-md-9">
            <input type="text" name="dx_descripcion[]" class="form-control form-control-sm"
              placeholder="Diagnóstico..." value="{{ $dxDescs[$i] ?? '' }}">
          </div>
          <div class="col-md-1">
            @if($i > 0)
            <button type="button" class="btn btn-sm btn-outline-danger w-100 dx-remove"><i class="fas fa-times"></i></button>
            @endif
          </div>
        </div>
        @endfor
      </div>
      <button type="button" id="dx-add" class="btn btn-sm btn-outline-mk mt-1" {{ $dxTotal >= 11 ? 'disabled' : '' }}>
        <i class="fas fa-plus me-1"></i>Agregar diagnóstico
      </button>

      <div class="row g-3 mt-2">
        <div class="col-12">
          <label class="mk-label">Observaciones al Dx. y/o Problemas clínicos</label>
          <textarea name="dx_observaciones" class="form-control" rows="2"
            placeholder="Observaciones al diagnóstico...">{{ old('dx_observaciones') }}</textarea>
        </div>
        <div class="col-md-6">
          <label class="mk-label">Pronóstico a. Para la vida</label>
          <textarea name="pronostico_vida" class="form-control" rows="2"
            placeholder="Ej. RESERVADO SEGÚN APEGO TERAPÉUTICO">{{ old('pronostico_vida') }}</textarea>
        </div>
        <div class="col-md-6">
          <label class="mk-label">Pronóstico b. Para la función</label>
          <textarea name="pronostico_funcion" class="form-control" rows="2"
            placeholder="Ej. RESERVADO SEGÚN APEGO TERAPÉUTICO">{{ old('pronostico_funcion') }}</textarea>
        </div>
      </div>
    </div>
  </div>

  {{-- Sección 9: Tratamiento sugerido --}}
  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>9. Tratamiento sugerido y justificación</div>
    <div class="card-body">

      {{-- Abreviaciones de tratamiento --}}
      <div class="row g-2 mb-3">
        @php
          $tratas = ['trat_ti'=>'T.I.','trat_tg'=>'T.G.','trat_tf'=>'T.F.','trat_ofg'=>'O.F.G','trat_ofi'=>'O.F.I.','trat_ftx'=>'F.T.X.'];
        @endphp
        @foreach($tratas as $field => $label)
        <div class="col-md-2">
          <label class="mk-label">{{ $label }}</label>
          <input type="text" name="{{ $field }}" class="form-control form-control-sm"
            placeholder="-----" value="{{ old($field) }}">
        </div>
        @endforeach
      </div>

      <div class="row g-3">
        <div class="col-12">
          <label class="mk-label">Justificación</label>
          <textarea name="trat_justificacion" class="form-control" rows="2"
            placeholder="Ej. CIE-10 (F12)">{{ old('trat_justificacion') }}</textarea>
        </div>
        <div class="col-md-6">
          <label class="mk-label">Plan de manejo físico <span class="text-muted" style="font-size:10px;">(si se receta medicamento señalar dosis, vía y periodicidad)</span></label>
          <textarea name="trat_plan_fisico" class="form-control" rows="3"
            placeholder="EN HOJA ANEXA / describir...">{{ old('trat_plan_fisico') }}</textarea>
        </div>
        <div class="col-md-6">
          <label class="mk-label">Sugerencia en el plan de manejo psicológico</label>
          <textarea name="trat_plan_psicologico" class="form-control" rows="3"
            placeholder="Ej. COGNITIVO-CONDUCTUAL">{{ old('trat_plan_psicologico') }}</textarea>
        </div>
      </div>

      {{-- Próxima cita --}}
      <div class="row g-3 mt-1">
        <div class="col-12"><span class="mk-label">Próxima cita</span></div>
        <div class="col-md-3">
          <label class="mk-label">Fecha <span class="text-muted" style="font-size:10px;">(desde hoy)</span></label>
          <input type="date" name="trat_proxima_dia" class="form-control form-control-sm"
            min="{{ now()->format('Y-m-d') }}"
            value="{{ old('trat_proxima_dia') }}">
        </div>
        <div class="col-md-2">
          <label class="mk-label">Hora</label>
          <input type="time" name="trat_proxima_hora" class="form-control form-control-sm"
            value="{{ old('trat_proxima_hora') }}">
        </div>
        <div class="col-md-4">
          <label class="mk-label">Servicios</label>
          <input type="text" name="trat_proxima_servicios" class="form-control form-control-sm"
            placeholder="Ej. MÉDICO EN TURNO" value="{{ old('trat_proxima_servicios') }}">
        </div>
        <div class="col-md-3">
          <label class="mk-label">Responsable</label>
          <input type="text" name="trat_proxima_responsable" class="form-control form-control-sm"
            placeholder="Nombre responsable" value="{{ old('trat_proxima_responsable') }}">
        </div>
      </div>

      {{-- Médico que otorgó el servicio --}}
      <div class="row g-3 mt-2" style="border-top:0.5px solid rgba(123,28,46,.15);padding-top:12px;">
        <div class="col-md-4">
          <label class="mk-label">Nombre del médico que otorgó el servicio</label>
          <input type="text" name="trat_nombre_medico" class="form-control form-control-sm"
            placeholder="Nombre completo" value="{{ old('trat_nombre_medico') }}">
        </div>
        <div class="col-md-4">
          <label class="mk-label">Firma — Médico</label>
          <input type="text" name="trat_firma_medico" class="form-control form-control-sm"
            placeholder="Nombre para firma" value="{{ old('trat_firma_medico') }}">
        </div>
        <div class="col-md-4">
          <label class="mk-label">Cédula profesional — Médico</label>
          <input type="text" name="trat_cedula_medico" class="form-control form-control-sm" maxlength="30"
            placeholder="Núm. de cédula" value="{{ old('trat_cedula_medico') }}">
        </div>
      </div>

    </div>
  </div>

  <div class="d-flex justify-content-between mb-4">
    <button type="button" class="btn btn-outline-mk btn-prev" data-prev="s5">← Anterior</button>
    <button type="submit" class="btn btn-success">
      <i class="fas fa-save me-2"></i>Actualizar Historia Clínica
    </button>
  </div>
</div>

</form>
@endsection

@push('styles')
<style>
  .mk-section-header {
    background: var(--mk-primary); color: #fff;
    padding: 0.5rem 1rem; font-size: 12px; font-weight: 500;
    display: flex; align-items: center; gap: 8px;
  }
  .mk-dot { width:7px;height:7px;border-radius:50%;background:#F4C0D1;flex-shrink:0;display:inline-block; }
  .mk-label { display:block;font-size:11px;color:#6B5555;margin-bottom:4px;text-transform:uppercase;letter-spacing:.04em; }
  .form-control:focus,.form-select:focus { border-color:var(--mk-primary)!important;box-shadow:0 0 0 3px rgba(123,28,46,.12)!important; }
  .step-btn.active { background:var(--mk-primary)!important;color:#fff!important;font-weight:500!important; }
  input.out-of-range { border-color:#dc3545!important;background:#fff5f5; }
  .table-bordered td,.table-bordered th { border:0.5px solid rgba(123,28,46,.2)!important; }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

  function showSection(id) {
    document.querySelectorAll('.form-section').forEach(s => s.classList.add('d-none'));
    document.querySelectorAll('.step-btn').forEach(b => {
      b.classList.remove('active');
      b.style.background = '#fff';
      b.style.color = '#6B5555';
      b.style.fontWeight = '400';
    });
    document.getElementById(id)?.classList.remove('d-none');
    const btn = document.querySelector(`.step-btn[data-target="${id}"]`);
    if (btn) { btn.classList.add('active'); btn.style.background='var(--mk-primary)'; btn.style.color='#fff'; btn.style.fontWeight='500'; }
    document.getElementById('step-alert').classList.add('d-none');
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  function validateSection(id) {
    if (id !== 's1') return [];
    const errors = [];
    if (!document.querySelector('[name="fecha"]')?.value) errors.push('La fecha es obligatoria');
    return errors;
  }

  document.querySelectorAll('.btn-next').forEach(btn => {
    btn.addEventListener('click', function () {
      const current = document.querySelector('.form-section:not(.d-none)');
      const errors  = validateSection(current?.id);
      if (errors.length) {
        document.getElementById('step-alert-list').innerHTML = errors.map(e=>`<li>${e}</li>`).join('');
        document.getElementById('step-alert').classList.remove('d-none');
        window.scrollTo({ top:0, behavior:'smooth' });
        return;
      }
      showSection(btn.dataset.next);
    });
  });

  document.querySelectorAll('.btn-prev').forEach(btn =>
    btn.addEventListener('click', () => showSection(btn.dataset.prev)));

  document.querySelectorAll('.step-btn').forEach(btn =>
    btn.addEventListener('click', () => showSection(btn.dataset.target)));

  // Alertas signos vitales
  function checkVS() {
    const warnings = [];
    document.querySelectorAll('.vs-inp').forEach(input => {
      if (!input.value) { input.classList.remove('out-of-range'); return; }
      const val = parseFloat(input.value), min = parseFloat(input.dataset.min), max = parseFloat(input.dataset.max);
      if (val < min || val > max) { warnings.push(`${input.dataset.lbl}: ${val} (rango ${min}–${max})`); input.classList.add('out-of-range'); }
      else input.classList.remove('out-of-range');
    });
    const panel = document.getElementById('vs-alert');
    document.getElementById('vs-alert-list').innerHTML = warnings.map(w=>`<li>${w}</li>`).join('');
    panel.classList.toggle('d-none', warnings.length === 0);
  }
  document.querySelectorAll('.vs-inp').forEach(i => i.addEventListener('input', checkVS));

  // Diagnósticos dinámicos
  let dxCount = document.querySelectorAll('.dx-row').length;
  document.getElementById('dx-add')?.addEventListener('click', function () {
    if (dxCount >= 11) return;
    const row = document.createElement('div');
    row.className = 'dx-row row g-2 align-items-center mb-2';
    row.innerHTML = `
      <div class="col-md-2"><input type="text" name="dx_codigo[]" class="form-control form-control-sm" placeholder="F10.2" maxlength="20"></div>
      <div class="col-md-9"><input type="text" name="dx_descripcion[]" class="form-control form-control-sm" placeholder="Diagnóstico..."></div>
      <div class="col-md-1"><button type="button" class="btn btn-sm btn-outline-danger w-100 dx-remove"><i class="fas fa-times"></i></button></div>`;
    document.getElementById('dx-container').appendChild(row);
    dxCount++;
    row.querySelector('.dx-remove').addEventListener('click', removeDx);
    if (dxCount >= 11) document.getElementById('dx-add').disabled = true;
  });

  function removeDx() { this.closest('.dx-row').remove(); dxCount--; document.getElementById('dx-add').disabled = false; }
  document.querySelectorAll('.dx-remove').forEach(b => b.addEventListener('click', removeDx));

  // Antecedentes ginecoobstétricos: bloqueada para pacientes masculinos
  const patientGenders = @json($patients->pluck('gender', 'id'));
  const ginecoSection  = document.getElementById('gineco-section');

  function updateGinecoVisibility(patientId) {
    if (!ginecoSection) return;
    const gender  = patientGenders[patientId];
    const enabled = gender === 'F' || gender === 'NB';
    ginecoSection.style.opacity       = enabled ? '1' : '0.45';
    ginecoSection.style.pointerEvents = enabled ? '' : 'none';
    ginecoSection.querySelectorAll('input, textarea, select').forEach(el => {
      el.disabled = !enabled;
    });
  }

  updateGinecoVisibility(document.getElementById('patient-select')?.value);
});
</script>
@endpush
