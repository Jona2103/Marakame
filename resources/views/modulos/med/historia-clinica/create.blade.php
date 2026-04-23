@extends('layouts.clinical')
@section('title', 'Nueva Historia Clínica')
@section('page-title', 'Historias Clínicas')

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Nueva Historia Clínica</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item"><a href="{{ route('MED.HistoriaClinica.index') }}">Historias Clínicas</a></li>
          <li class="breadcrumb-item active">Nueva</li>
        </ol>
      </nav>
    </div>
    <span class="badge" style="background:var(--mk-light);color:var(--mk-primary);padding:6px 14px;border-radius:20px;font-size:12px;font-weight:500;">
      NOM-004-SSA3-2012
    </span>
  </div>
</div>

@if($errors->any())
<div class="alert alert-danger mb-3">
  <ul class="mb-0">
    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
  </ul>
</div>
@endif

<form method="POST" action="{{ route('MED.HistoriaClinica.store') }}" id="hc-form">
@csrf

{{-- ── Step Nav ──────────────────────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="card-body p-0">
    <div class="d-flex" id="step-nav" style="border-radius:12px;overflow:hidden;">
      @php
        $steps = [
          ['id'=>'s1','label'=>'1. Datos generales'],
          ['id'=>'s2','label'=>'2. Antecedentes personales'],
          ['id'=>'s3','label'=>'3. Antecedentes familiares'],
          ['id'=>'s4','label'=>'4. Interrogatorio por sistemas'],
          ['id'=>'s5','label'=>'5. Exploración física'],
          ['id'=>'s6','label'=>'6. Estado mental y Dx'],
        ];
      @endphp
      @foreach($steps as $i => $step)
        <button type="button" class="step-btn {{ $i === 0 ? 'active' : '' }}"
          data-target="{{ $step['id'] }}"
          style="flex:1;padding:10px 4px;font-size:11px;border:none;
                 border-right:{{ $i < count($steps)-1 ? '0.5px solid rgba(123,28,46,0.15)' : 'none' }};
                 background:{{ $i === 0 ? 'var(--mk-primary)' : '#fff' }};
                 color:{{ $i === 0 ? '#fff' : '#6B5555' }};
                 cursor:pointer;transition:all .15s;font-weight:{{ $i===0?'500':'400' }};">
          {{ $step['label'] }}
        </button>
      @endforeach
    </div>
  </div>
</div>

<div id="step-alert" class="alert alert-warning mb-3 d-none" role="alert">
  <strong>Campos requeridos:</strong>
  <ul id="step-alert-list" class="mb-0 mt-1"></ul>
</div>

{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- S1 · Datos generales + Historia de consumo                   --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<div class="form-section" id="s1">

  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>Identificación del expediente</div>
    <div class="card-body">
      <div class="row g-3">

        <div class="col-md-5">
          <label class="mk-label">Paciente <span class="text-danger">*</span></label>
          <select name="patient_id" id="patient-select" class="form-select" required>
            <option value="">-- Seleccionar paciente --</option>
            @foreach($patients as $p)
              <option value="{{ $p->id }}"
                {{ old('patient_id', $selectedPatientId) == $p->id ? 'selected' : '' }}>
                {{ $p->full_name }}
              </option>
            @endforeach
          </select>
        </div>

        <div class="col-md-3">
          <label class="mk-label">Ingreso vinculado</label>
          <select name="admission_id" id="admission-select" class="form-select">
            <option value="">-- Sin ingreso --</option>
            @foreach($admissions as $adm)
              <option value="{{ $adm->id }}" {{ old('admission_id') == $adm->id ? 'selected' : '' }}>
                {{ $adm->admission_date->format('d/m/Y') }} — {{ ucfirst($adm->status) }}
              </option>
            @endforeach
          </select>
        </div>

        <div class="col-md-2">
          <label class="mk-label">Fecha <span class="text-danger">*</span></label>
          <input type="datetime-local" name="fecha" class="form-control" required
            value="{{ old('fecha', now()->format('Y-m-d\TH:i')) }}">
        </div>

        <div class="col-md-2">
          <label class="mk-label">Cédula profesional</label>
          <input type="text" name="cedula_profesional" class="form-control" maxlength="30"
            placeholder="Núm." value="{{ old('cedula_profesional') }}">
        </div>

        <div class="col-md-3">
          <label class="mk-label">Religión</label>
          <input type="text" name="religion" class="form-control" maxlength="80"
            placeholder="Religión del paciente" value="{{ old('religion') }}">
        </div>

      </div>
    </div>
  </div>

  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>Historia de consumo (cronológica)</div>
    <div class="card-body">
      <label class="mk-label mb-1">Descripción cronológica del consumo de sustancias</label>
      <textarea name="historia_consumo" class="form-control" rows="8"
        placeholder="Inicio del consumo, sustancias utilizadas, evolución a lo largo del tiempo, frecuencia, cantidad, última vez que consumió, intentos de abandonar el consumo...">{{ old('historia_consumo') }}</textarea>
    </div>
  </div>

  <div class="d-flex justify-content-end gap-2">
    <a href="{{ route('MED.HistoriaClinica.index') }}" class="btn btn-outline-mk">Cancelar</a>
    <button type="button" class="btn btn-primary-mk btn-next" data-next="s2">Siguiente →</button>
  </div>
</div>

{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- S2 · Antecedentes personales                                 --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<div class="form-section d-none" id="s2">

  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>Antecedentes personales</div>
    <div class="card-body">
      <div class="row g-3">

        <div class="col-md-6">
          <label class="mk-label">Alergias</label>
          <textarea name="ant_alergias" class="form-control" rows="2"
            placeholder="Medicamentos, alimentos, materiales a los que es alérgico...">{{ old('ant_alergias') }}</textarea>
        </div>

        <div class="col-md-6">
          <label class="mk-label">Antecedentes médicos (enfermedades previas)</label>
          <textarea name="ant_medicos" class="form-control" rows="2"
            placeholder="Diagnósticos médicos previos, hospitalizaciones, enfermedades crónicas...">{{ old('ant_medicos') }}</textarea>
        </div>

        <div class="col-md-6">
          <label class="mk-label">Antecedentes quirúrgicos</label>
          <textarea name="ant_quirurgicos" class="form-control" rows="2"
            placeholder="Cirugías previas, fecha aproximada, motivo...">{{ old('ant_quirurgicos') }}</textarea>
        </div>

        <div class="col-md-6">
          <label class="mk-label">Transfusiones</label>
          <textarea name="ant_transfusiones" class="form-control" rows="2"
            placeholder="Transfusiones de sangre o hemoderivados recibidas...">{{ old('ant_transfusiones') }}</textarea>
        </div>

        <div class="col-12">
          <label class="mk-label">Historia sexual (incluye resultado de prueba VIH)</label>
          <textarea name="ant_sexuales" class="form-control" rows="3"
            placeholder="Actividad sexual, número de parejas, uso de protección, ITS previas, resultado de prueba VIH (reactivo/no reactivo/no realizada)...">{{ old('ant_sexuales') }}</textarea>
        </div>

        <div class="col-12">
          <label class="mk-label">Antecedentes suicidas</label>
          <div class="alert" style="background:#fff8e1;border:0.5px solid #ffc107;border-radius:8px;padding:8px 12px;font-size:12px;margin-bottom:8px;">
            <i class="fas fa-triangle-exclamation me-1" style="color:#856404;"></i>
            Registrar con detalle: ideación, planes, intentos previos (fecha, método, hospitalización).
          </div>
          <textarea name="ant_suicidas" class="form-control" rows="3"
            placeholder="Ideación suicida actual o pasada, planes, intentos previos, factores de riesgo...">{{ old('ant_suicidas') }}</textarea>
        </div>

      </div>
    </div>
  </div>

  <div class="d-flex justify-content-between">
    <button type="button" class="btn btn-outline-mk btn-prev" data-prev="s1">← Anterior</button>
    <button type="button" class="btn btn-primary-mk btn-next" data-next="s3">Siguiente →</button>
  </div>
</div>

{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- S3 · Antecedentes familiares                                 --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<div class="form-section d-none" id="s3">

  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>Historia familiar con patologías</div>
    <div class="card-body">
      <p style="font-size:12px;color:#6B5555;margin-bottom:12px;">
        Registrar patologías relevantes de los familiares directos (diabetes, hipertensión, cardiopatías, salud mental, adicciones, etc.)
      </p>
      <div class="row g-3">

        @php
          $familiares = [
            ['name'=>'fam_padre',    'label'=>'Padre'],
            ['name'=>'fam_madre',    'label'=>'Madre'],
            ['name'=>'fam_hermanos', 'label'=>'Hermanos'],
            ['name'=>'fam_conyuge',  'label'=>'Cónyuge'],
            ['name'=>'fam_hijos',    'label'=>'Hijos'],
          ];
        @endphp

        @foreach($familiares as $fam)
        <div class="col-md-6">
          <label class="mk-label">{{ $fam['label'] }}</label>
          <textarea name="{{ $fam['name'] }}" class="form-control" rows="2"
            placeholder="Patologías o 'Sin antecedentes conocidos'...">{{ old($fam['name']) }}</textarea>
        </div>
        @endforeach

      </div>
    </div>
  </div>

  <div class="d-flex justify-content-between">
    <button type="button" class="btn btn-outline-mk btn-prev" data-prev="s2">← Anterior</button>
    <button type="button" class="btn btn-primary-mk btn-next" data-next="s4">Siguiente →</button>
  </div>
</div>

{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- S4 · Interrogatorio por aparatos y sistemas                  --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<div class="form-section d-none" id="s4">

  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>Interrogatorio por aparatos y sistemas</div>
    <div class="card-body">
      <div class="row g-3">

        <div class="col-md-6">
          <label class="mk-label">Cabeza y cuello</label>
          <textarea name="int_cabeza" class="form-control" rows="3"
            placeholder="Cefalea, mareo, vértigo, alteraciones visuales, auditivas, rinorrea, odinofagia...">{{ old('int_cabeza') }}</textarea>
        </div>

        <div class="col-md-6">
          <label class="mk-label">Cardiorrespiratorio</label>
          <textarea name="int_cardiorespiratorio" class="form-control" rows="3"
            placeholder="Disnea, palpitaciones, dolor precordial, tos, expectoración, hemoptisis...">{{ old('int_cardiorespiratorio') }}</textarea>
        </div>

        <div class="col-md-6">
          <label class="mk-label">Gastrointestinal</label>
          <textarea name="int_gastrointestinal" class="form-control" rows="3"
            placeholder="Náusea, vómito, disfagia, pirosis, dolor abdominal, diarrea, constipación, rectorragia...">{{ old('int_gastrointestinal') }}</textarea>
        </div>

        <div class="col-md-6">
          <label class="mk-label">Genitourinario</label>
          <textarea name="int_genitourinario" class="form-control" rows="3"
            placeholder="Disuria, hematuria, poliuria, urgencia miccional, alteraciones menstruales, disfunción sexual...">{{ old('int_genitourinario') }}</textarea>
        </div>

        <div class="col-12">
          <label class="mk-label">Endocrino / Neuropsiquiátrico</label>
          <div class="alert" style="background:#f0f4ff;border:0.5px solid #91a7ff;border-radius:8px;padding:8px 12px;font-size:12px;margin-bottom:8px;">
            <i class="fas fa-brain me-1" style="color:#3b5bdb;"></i>
            Incluir: alucinaciones (tipo), convulsiones, lagunas mentales, cambios de humor, insomnio, polidipsia, polifagia, poliuria, intolerancia al calor/frío.
          </div>
          <textarea name="int_neuropsiquiatrico" class="form-control" rows="4"
            placeholder="Alucinaciones visuales/auditivas, convulsiones previas, lagunas mentales, temblores, cambios conductuales, síntomas de abstinencia actuales...">{{ old('int_neuropsiquiatrico') }}</textarea>
        </div>

      </div>
    </div>
  </div>

  <div class="d-flex justify-content-between">
    <button type="button" class="btn btn-outline-mk btn-prev" data-prev="s3">← Anterior</button>
    <button type="button" class="btn btn-primary-mk btn-next" data-next="s5">Siguiente →</button>
  </div>
</div>

{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- S5 · Exploración física                                      --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<div class="form-section d-none" id="s5">

  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>Signos vitales actualizados</div>
    <div class="card-body">
      <div class="row g-3">

        <div class="col-md-3">
          <label class="mk-label">T.A. Sistólica (mmHg)</label>
          <input type="number" name="exp_ta_sistolica" class="form-control vs-inp"
            min="60" max="250" placeholder="120" value="{{ old('exp_ta_sistolica') }}"
            data-min="60" data-max="180" data-lbl="T.A. Sistólica">
        </div>
        <div class="col-md-3">
          <label class="mk-label">T.A. Diastólica (mmHg)</label>
          <input type="number" name="exp_ta_diastolica" class="form-control vs-inp"
            min="30" max="150" placeholder="80" value="{{ old('exp_ta_diastolica') }}"
            data-min="30" data-max="110" data-lbl="T.A. Diastólica">
        </div>
        <div class="col-md-2">
          <label class="mk-label">F.C. (bpm)</label>
          <input type="number" name="exp_frecuencia_cardiaca" class="form-control vs-inp"
            min="30" max="220" placeholder="80" value="{{ old('exp_frecuencia_cardiaca') }}"
            data-min="50" data-max="150" data-lbl="F.C.">
        </div>
        <div class="col-md-2">
          <label class="mk-label">F.R. (rpm)</label>
          <input type="number" name="exp_frecuencia_respiratoria" class="form-control vs-inp"
            min="8" max="60" placeholder="16" value="{{ old('exp_frecuencia_respiratoria') }}"
            data-min="8" data-max="30" data-lbl="F.R.">
        </div>
        <div class="col-md-2">
          <label class="mk-label">Temperatura (°C)</label>
          <input type="number" name="exp_temperatura" class="form-control vs-inp"
            min="34" max="42" step="0.1" placeholder="36.5" value="{{ old('exp_temperatura') }}"
            data-min="35" data-max="39" data-lbl="Temperatura">
        </div>
        <div class="col-md-3">
          <label class="mk-label">Peso (kg)</label>
          <input type="number" name="exp_peso" class="form-control"
            min="20" max="300" step="0.1" placeholder="70.0" value="{{ old('exp_peso') }}">
        </div>
        <div class="col-md-3">
          <label class="mk-label">Talla (m)</label>
          <input type="number" name="exp_talla" class="form-control"
            min="0.5" max="2.5" step="0.01" placeholder="1.70" value="{{ old('exp_talla') }}">
        </div>

      </div>
      <div id="vs-alert" class="alert alert-warning mt-3 d-none">
        <i class="fas fa-triangle-exclamation me-2"></i><strong>Valores fuera de rango:</strong>
        <ul id="vs-alert-list" class="mb-0 mt-1"></ul>
      </div>
    </div>
  </div>

  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>Exploración física por regiones</div>
    <div class="card-body">
      <div class="row g-3">
        @php
          $regiones = [
            ['name'=>'exp_cabeza',      'label'=>'Cabeza',       'ph'=>'Normocéfalo, pupilas isocóricas, mucosas...'],
            ['name'=>'exp_cuello',      'label'=>'Cuello',       'ph'=>'Sin adenomegalias, tiroides normal, sin ingurgitación yugular...'],
            ['name'=>'exp_torax',       'label'=>'Tórax',        'ph'=>'Campos pulmonares limpios, ruidos cardíacos rítmicos...'],
            ['name'=>'exp_abdomen',     'label'=>'Abdomen',      'ph'=>'Blando, depresible, sin dolor a la palpación, peristalsis presente...'],
            ['name'=>'exp_extremidades','label'=>'Extremidades', 'ph'=>'Sin edema, llenado capilar normal, pulsos distales presentes...'],
          ];
        @endphp
        @foreach($regiones as $reg)
        <div class="col-md-6">
          <label class="mk-label">{{ $reg['label'] }}</label>
          <textarea name="{{ $reg['name'] }}" class="form-control" rows="2"
            placeholder="{{ $reg['ph'] }}">{{ old($reg['name']) }}</textarea>
        </div>
        @endforeach
      </div>
    </div>
  </div>

  <div class="d-flex justify-content-between">
    <button type="button" class="btn btn-outline-mk btn-prev" data-prev="s4">← Anterior</button>
    <button type="button" class="btn btn-primary-mk btn-next" data-next="s6">Siguiente →</button>
  </div>
</div>

{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- S6 · Examen del estado mental + Diagnósticos + Plan         --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<div class="form-section d-none" id="s6">

  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>Examen del estado mental</div>
    <div class="card-body">
      <div class="row g-3">
        @php
          $camposEM = [
            ['name'=>'em_orientacion',    'label'=>'Orientación',                   'ph'=>'En tiempo, espacio y persona...'],
            ['name'=>'em_lenguaje',       'label'=>'Lenguaje',                      'ph'=>'Fluido, coherente, logorrea...'],
            ['name'=>'em_afecto',         'label'=>'Afecto',                        'ph'=>'Eutímico, ansioso, deprimido, lábil...'],
            ['name'=>'em_pensamiento',    'label'=>'Pensamiento',                   'ph'=>'Lógico, coherente, ideas delirantes...'],
            ['name'=>'em_sensoperceptivo','label'=>'Alteraciones sensoperceptivas', 'ph'=>'Alucinaciones visuales, auditivas, olfativas...'],
            ['name'=>'em_juicio',         'label'=>'Juicio',                        'ph'=>'Conservado, deteriorado, en proceso de evaluación...'],
            ['name'=>'em_memoria',        'label'=>'Memoria',                       'ph'=>'Inmediata, reciente y remota sin alteración aparente...'],
            ['name'=>'em_cognicion',      'label'=>'Cognición',                     'ph'=>'Sin alteraciones aparentes, deterioro leve/moderado/severo...'],
          ];
        @endphp
        @foreach($camposEM as $campo)
        <div class="col-md-6">
          <label class="mk-label">{{ $campo['label'] }}</label>
          <input type="text" name="{{ $campo['name'] }}" class="form-control"
            placeholder="{{ $campo['ph'] }}" value="{{ old($campo['name']) }}">
        </div>
        @endforeach
      </div>
    </div>
  </div>

  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>Diagnósticos CIE-10 (máximo 11)</div>
    <div class="card-body">
      <div id="dx-container">
        @php $dxCount = 3; @endphp
        @for($i = 0; $i < $dxCount; $i++)
        <div class="dx-row row g-2 align-items-center mb-2">
          <div class="col-md-2">
            <input type="text" name="dx_codigo[]" class="form-control"
              placeholder="F10.2" maxlength="20"
              value="{{ old("dx_codigo.{$i}") }}">
          </div>
          <div class="col-md-9">
            <input type="text" name="dx_descripcion[]" class="form-control"
              placeholder="Descripción del diagnóstico..."
              value="{{ old("dx_descripcion.{$i}") }}">
          </div>
          <div class="col-md-1">
            @if($i > 0)
            <button type="button" class="btn btn-sm btn-outline-danger w-100 dx-remove">
              <i class="fas fa-times"></i>
            </button>
            @endif
          </div>
        </div>
        @endfor
      </div>
      <button type="button" id="dx-add" class="btn btn-sm btn-outline-mk mt-1">
        <i class="fas fa-plus me-1"></i>Agregar diagnóstico
      </button>
      <small class="text-muted ms-2">Máximo 11 diagnósticos CIE-10</small>
    </div>
  </div>

  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>Recomendaciones y plan de tratamiento</div>
    <div class="card-body">
      <textarea name="recomendaciones" class="form-control" rows="4"
        placeholder="Plan de tratamiento, indicaciones médicas, seguimiento sugerido, recomendaciones al equipo clínico...">{{ old('recomendaciones') }}</textarea>
    </div>
  </div>

  <div class="d-flex justify-content-between mb-4">
    <button type="button" class="btn btn-outline-mk btn-prev" data-prev="s5">← Anterior</button>
    <button type="submit" class="btn btn-success">
      <i class="fas fa-save me-2"></i>Guardar historia clínica
    </button>
  </div>
</div>

</form>
@endsection

@push('styles')
<style>
  .mk-section-header {
    background: var(--mk-primary); color: #fff;
    padding: 0.6rem 1.1rem; font-size: 13px; font-weight: 500;
    display: flex; align-items: center; gap: 8px; letter-spacing: 0.03em;
  }
  .mk-dot {
    width: 7px; height: 7px; border-radius: 50%;
    background: #F4C0D1; flex-shrink: 0; display: inline-block;
  }
  .mk-label {
    display: block; font-size: 11px; color: #6B5555;
    margin-bottom: 4px; text-transform: uppercase; letter-spacing: 0.04em;
  }
  .form-control:focus, .form-select:focus {
    border-color: var(--mk-primary) !important;
    box-shadow: 0 0 0 3px rgba(123,28,46,0.12) !important;
  }
  .step-btn.active {
    background: var(--mk-primary) !important;
    color: #fff !important; font-weight: 500 !important;
  }
  input.out-of-range {
    border-color: #dc3545 !important; background: #fff5f5;
  }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

  // ── Navegación por pasos ────────────────────────────────────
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
    if (btn) {
      btn.classList.add('active');
      btn.style.background = 'var(--mk-primary)';
      btn.style.color = '#fff';
      btn.style.fontWeight = '500';
    }
    document.getElementById('step-alert').classList.add('d-none');
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  function validateSection(id) {
    if (id !== 's1') return [];
    const errors = [];
    if (!document.querySelector('[name="patient_id"]')?.value) errors.push('Selecciona un paciente');
    if (!document.querySelector('[name="fecha"]')?.value) errors.push('La fecha es obligatoria');
    return errors;
  }

  document.querySelectorAll('.btn-next').forEach(btn => {
    btn.addEventListener('click', function () {
      const current = document.querySelector('.form-section:not(.d-none)');
      const errors  = validateSection(current?.id);
      if (errors.length) {
        const list = document.getElementById('step-alert-list');
        list.innerHTML = errors.map(e => `<li>${e}</li>`).join('');
        document.getElementById('step-alert').classList.remove('d-none');
        window.scrollTo({ top: 0, behavior: 'smooth' });
        return;
      }
      showSection(btn.dataset.next);
    });
  });

  document.querySelectorAll('.btn-prev').forEach(btn =>
    btn.addEventListener('click', () => showSection(btn.dataset.prev))
  );

  document.querySelectorAll('.step-btn').forEach(btn =>
    btn.addEventListener('click', () => showSection(btn.dataset.target))
  );

  // ── Carga dinámica de admisiones al cambiar paciente ────────
  document.getElementById('patient-select')?.addEventListener('change', function () {
    const patientId  = this.value;
    const admSelect  = document.getElementById('admission-select');
    if (!patientId) {
      admSelect.innerHTML = '<option value="">-- Sin ingreso --</option>';
      return;
    }
    fetch(`/ADS/Pacientes/${patientId}/admisiones-json`)
      .then(r => r.json())
      .then(data => {
        admSelect.innerHTML = '<option value="">-- Sin ingreso --</option>' +
          data.map(a => `<option value="${a.id}">${a.label}</option>`).join('');
      })
      .catch(() => {});
  });

  // ── Alertas de signos vitales ───────────────────────────────
  function checkVS() {
    const warnings = [];
    document.querySelectorAll('.vs-inp').forEach(input => {
      if (!input.value) { input.classList.remove('out-of-range'); return; }
      const val = parseFloat(input.value);
      const min = parseFloat(input.dataset.min);
      const max = parseFloat(input.dataset.max);
      if (val < min || val > max) {
        warnings.push(`${input.dataset.lbl}: ${val} (rango ${min}–${max})`);
        input.classList.add('out-of-range');
      } else {
        input.classList.remove('out-of-range');
      }
    });
    const panel = document.getElementById('vs-alert');
    document.getElementById('vs-alert-list').innerHTML = warnings.map(w => `<li>${w}</li>`).join('');
    panel.classList.toggle('d-none', warnings.length === 0);
  }
  document.querySelectorAll('.vs-inp').forEach(i => i.addEventListener('input', checkVS));

  // ── Diagnósticos CIE-10 dinámicos ──────────────────────────
  let dxCount = document.querySelectorAll('.dx-row').length;

  document.getElementById('dx-add')?.addEventListener('click', function () {
    if (dxCount >= 11) return;
    const container = document.getElementById('dx-container');
    const row = document.createElement('div');
    row.className = 'dx-row row g-2 align-items-center mb-2';
    row.innerHTML = `
      <div class="col-md-2">
        <input type="text" name="dx_codigo[]" class="form-control" placeholder="F10.2" maxlength="20">
      </div>
      <div class="col-md-9">
        <input type="text" name="dx_descripcion[]" class="form-control" placeholder="Descripción del diagnóstico...">
      </div>
      <div class="col-md-1">
        <button type="button" class="btn btn-sm btn-outline-danger w-100 dx-remove">
          <i class="fas fa-times"></i>
        </button>
      </div>`;
    container.appendChild(row);
    dxCount++;
    row.querySelector('.dx-remove').addEventListener('click', removeDx);
    if (dxCount >= 11) document.getElementById('dx-add').disabled = true;
  });

  function removeDx() {
    this.closest('.dx-row').remove();
    dxCount--;
    document.getElementById('dx-add').disabled = false;
  }

  document.querySelectorAll('.dx-remove').forEach(btn => btn.addEventListener('click', removeDx));
});
</script>
@endpush
