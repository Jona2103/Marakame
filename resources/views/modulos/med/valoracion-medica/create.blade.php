@extends('layouts.clinical')
@section('title', 'Nueva Valoración Médica')
@section('page-title', 'Valoraciones Médicas')

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Nueva Valoración Médica</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item"><a href="{{ route('MED.ValoracionMedica.index') }}">Valoraciones</a></li>
          <li class="breadcrumb-item active">Nueva</li>
        </ol>
      </nav>
    </div>
    <span class="badge" style="background:var(--mk-light);color:var(--mk-primary);padding:6px 14px;border-radius:20px;font-size:12px;font-weight:500;">
      Borrador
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

<form method="POST" action="{{ route('MED.ValoracionMedica.store') }}" id="valmed-form">
@csrf

{{-- ── Step Nav ──────────────────────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="card-body p-0">
    <div class="d-flex" id="step-nav" style="border-radius:12px;overflow:hidden;">
      @php
        $steps = [
          ['id'=>'s1','label'=>'1. Datos generales'],
          ['id'=>'s2','label'=>'2. Motivo / Padecimiento'],
          ['id'=>'s3','label'=>'3. Signos vitales'],
          ['id'=>'s4','label'=>'4. Exploración y EM'],
          ['id'=>'s5','label'=>'5. Diagnóstico'],
        ];
      @endphp
      @foreach($steps as $i => $step)
        <button type="button" class="step-btn {{ $i === 0 ? 'active' : '' }}"
          data-target="{{ $step['id'] }}"
          style="flex:1;padding:10px 6px;font-size:12px;border:none;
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
{{-- S1 · Datos generales                                         --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<div class="form-section" id="s1">

  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>Tipo de valoración</div>
    <div class="card-body">
      <div class="d-flex gap-4 mb-3">
        <label class="mk-chip-label">
          <input type="radio" name="tipo_valoracion" value="presencial"
            {{ old('tipo_valoracion','presencial') === 'presencial' ? 'checked' : '' }} hidden>
          <span class="mk-chip"><i class="fas fa-user-doctor me-1"></i>Presencial</span>
        </label>
        <label class="mk-chip-label">
          <input type="radio" name="tipo_valoracion" value="telefonica"
            {{ old('tipo_valoracion') === 'telefonica' ? 'checked' : '' }} hidden>
          <span class="mk-chip"><i class="fas fa-phone me-1"></i>Telefónica</span>
        </label>
      </div>

      <div class="row g-3">
        <div class="col-md-5">
          <label class="mk-label">Aspirante / Prospecto <span class="text-danger">*</span></label>
          <select name="id_aspirante" id="aspiranteSelect" class="form-select" required>
            <option value="">-- Seleccionar --</option>
            @foreach($aspirantes as $a)
              <option value="{{ $a->id_aspirante }}"
                data-edad="{{ $a->edad ?? '' }}"
                data-fecha-nac="{{ $a->fecha_nac ?? '' }}"
                data-sexo="{{ $a->sexo === 'M' ? 'Masculino' : ($a->sexo === 'F' ? 'Femenino' : '') }}"
                data-estado-civil="{{ $a->estado_civil ?? '' }}"
                data-escolaridad="{{ $a->escolaridad ?? '' }}"
                data-ocupacion="{{ $a->ocupacion ?? '' }}"
                data-residente="{{ $a->lugar ?? '' }}"
                data-ciudad="{{ $a->ciudad ?? '' }}"
                data-estado="{{ $a->estado ?? '' }}"
                data-originario="{{ $a->lugar_nacimiento ?? '' }}"
                data-originario-ciudad="{{ $a->lugar_nacimiento_ciudad ?? '' }}"
                data-originario-estado="{{ $a->lugar_nacimiento_estado ?? '' }}"
                {{ old('id_aspirante', $selectedAspiranteId ?? '') == $a->id_aspirante ? 'selected' : '' }}>
                {{ $a->nombre }}@if($a->folio) &nbsp;·&nbsp;{{ $a->folio }}@endif
              </option>
            @endforeach
          </select>
          <div class="mt-1" style="font-size:11px;color:#888;">
            Al guardar, si el aspirante no tiene expediente, se crea automáticamente.
          </div>
        </div>
        <div class="col-md-4">
          <label class="mk-label">Fecha y hora <span class="text-danger">*</span></label>
          <input type="datetime-local" name="fecha_hora" class="form-control" required
            value="{{ old('fecha_hora', now()->format('Y-m-d\TH:i')) }}">
        </div>
        <div class="col-md-3">
          <label class="mk-label">Cédula profesional</label>
          <input type="text" name="cedula_profesional" id="cedulaInput" class="form-control" maxlength="30"
            placeholder="Núm. de cédula"
            value="{{ old('cedula_profesional', $cedulaPersonal ?? '') }}"
            @if(!empty($cedulaPersonal)) readonly @endif>
          @if(!empty($cedulaPersonal))
            <div class="form-text" style="font-size:10px;">Cédula registrada en tu perfil.</div>
          @endif
        </div>
      </div>
    </div>
  </div>

  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>Datos demográficos</div>
    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-3">
          <label class="mk-label">Fecha de nacimiento</label>
          <input type="date" name="birth_date" id="birthDateInput"
            class="form-control @error('birth_date') is-invalid @enderror"
            value="{{ old('birth_date') }}"
            max="{{ now()->subYears(14)->format('Y-m-d') }}">
          @error('birth_date')
            <div class="invalid-feedback">{{ $message }}</div>
          @else
            <div class="form-text" style="font-size:10px;" id="birthDateHint">Se llena al seleccionar el paciente.</div>
          @enderror
        </div>
        <div class="col-md-2">
          <label class="mk-label">Edad</label>
          <input type="number" name="edad" id="edadInput" class="form-control" min="0" max="120"
            value="{{ old('edad') }}" placeholder="Años">
        </div>
        <div class="col-md-3">
          <label class="mk-label">Sexo</label>
          <select name="sexo" class="form-select">
            <option value="">-- --</option>
            @foreach(['Masculino','Femenino','Otro'] as $s)
              <option {{ old('sexo') === $s ? 'selected' : '' }}>{{ $s }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-3">
          <label class="mk-label">Estado civil</label>
          <select name="estado_civil" class="form-select">
            <option value="">-- --</option>
            @foreach(['Soltero(a)','Casado(a)','Divorciado(a)','Viudo(a)','Unión libre'] as $ec)
              <option {{ old('estado_civil') === $ec ? 'selected' : '' }}>{{ $ec }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4">
          <label class="mk-label">Escolaridad</label>
          <select name="escolaridad" class="form-select">
            <option value="">-- --</option>
            @foreach(['No estudió','Nivel básico','Medio superior','Superior'] as $esc)
              <option {{ old('escolaridad') === $esc ? 'selected' : '' }}>{{ $esc }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-2">
          <label class="mk-label">Ciudad de origen</label>
          <input type="text" name="originario_ciudad" class="form-control" maxlength="100"
            placeholder="Ciudad" value="{{ old('originario_ciudad') }}">
        </div>
        <div class="col-md-2">
          <label class="mk-label">Estado de origen</label>
          <input type="text" name="originario_estado" class="form-control" maxlength="100"
            placeholder="Estado" value="{{ old('originario_estado') }}">
        </div>
        <div class="col-md-2">
          <label class="mk-label">Ciudad de residencia</label>
          <input type="text" name="residente_ciudad" class="form-control" maxlength="100"
            placeholder="Ciudad" value="{{ old('residente_ciudad') }}">
        </div>
        <div class="col-md-2">
          <label class="mk-label">Estado de residencia</label>
          <input type="text" name="residente_estado" class="form-control" maxlength="100"
            placeholder="Estado" value="{{ old('residente_estado') }}">
        </div>
        <div class="col-md-4">
          <label class="mk-label">Ocupación</label>
          <input type="text" name="ocupacion" class="form-control" maxlength="100"
            placeholder="Empleo actual" value="{{ old('ocupacion') }}">
        </div>
      </div>
    </div>
  </div>

  <div class="d-flex justify-content-end gap-2">
    <a href="{{ route('MED.ValoracionMedica.index') }}" class="btn btn-outline-mk">Cancelar</a>
    <button type="button" class="btn btn-primary-mk btn-next" data-next="s2">Siguiente →</button>
  </div>
</div>

{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- S2 · Motivo y padecimiento                                   --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<div class="form-section d-none" id="s2">

  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>Motivo de consulta</div>
    <div class="card-body">
      <div class="row g-3">
        <div class="col-12">
          <label class="mk-label">Motivo de consulta</label>
          <textarea name="motivo_consulta" class="form-control" rows="2"
            placeholder="Motivo principal de la valoración...">{{ old('motivo_consulta') }}</textarea>
        </div>
        <div class="col-12">
          <label class="mk-label">Padecimiento actual (inicio y evolución del consumo)</label>
          <textarea name="padecimiento_actual" class="form-control" rows="4"
            placeholder="Descripción cronológica del consumo de sustancias, inicio, frecuencia, última vez...">{{ old('padecimiento_actual') }}</textarea>
        </div>
        <div class="col-12">
          <label class="mk-label">Síntomas generales (intoxicación, abstinencia, efectos secundarios)</label>
          <textarea name="sintomas_generales" class="form-control" rows="3"
            placeholder="Síntomas actuales observados...">{{ old('sintomas_generales') }}</textarea>
        </div>
        <div class="col-12">
          <label class="mk-label">Tratamientos previos</label>
          <textarea name="tratamientos_previos" class="form-control" rows="2"
            placeholder="Internamientos, intervenciones o tratamientos anteriores...">{{ old('tratamientos_previos') }}</textarea>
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
{{-- S3 · Signos vitales                                          --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<div class="form-section d-none" id="s3">

  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>Signos vitales</div>
    <div class="card-body">
      <div class="row g-3">

        <div class="col-md-3">
          <label class="mk-label">T.A. Sistólica (mmHg)</label>
          <input type="number" name="ta_sistolica" class="form-control vs-input"
            min="60" max="250" placeholder="120" value="{{ old('ta_sistolica') }}"
            data-vs-min="60" data-vs-max="180" data-vs-label="T.A. Sistólica">
        </div>
        <div class="col-md-3">
          <label class="mk-label">T.A. Diastólica (mmHg)</label>
          <input type="number" name="ta_diastolica" class="form-control vs-input"
            min="30" max="150" placeholder="80" value="{{ old('ta_diastolica') }}"
            data-vs-min="30" data-vs-max="110" data-vs-label="T.A. Diastólica">
        </div>
        <div class="col-md-3">
          <label class="mk-label">F.C. (bpm)</label>
          <input type="number" name="frecuencia_cardiaca" class="form-control vs-input"
            min="30" max="220" placeholder="80" value="{{ old('frecuencia_cardiaca') }}"
            data-vs-min="50" data-vs-max="150" data-vs-label="Frecuencia Cardíaca">
        </div>
        <div class="col-md-3">
          <label class="mk-label">F.R. (rpm)</label>
          <input type="number" name="frecuencia_respiratoria" class="form-control vs-input"
            min="8" max="60" placeholder="16" value="{{ old('frecuencia_respiratoria') }}"
            data-vs-min="8" data-vs-max="30" data-vs-label="Frecuencia Respiratoria">
        </div>
        <div class="col-md-3">
          <label class="mk-label">Temperatura (°C)</label>
          <input type="number" name="temperatura" class="form-control vs-input"
            min="34" max="42" step="0.1" placeholder="36.5" value="{{ old('temperatura') }}"
            data-vs-min="35" data-vs-max="39" data-vs-label="Temperatura">
        </div>
        <div class="col-md-3">
          <label class="mk-label">Peso (kg)</label>
          <input type="number" name="peso" class="form-control"
            min="20" max="300" step="0.1" placeholder="70.0" value="{{ old('peso') }}">
        </div>
        <div class="col-md-3">
          <label class="mk-label">Talla (m)</label>
          <input type="number" name="talla" class="form-control"
            min="0.5" max="2.5" step="0.01" placeholder="1.70" value="{{ old('talla') }}">
        </div>

      </div>

      <div id="vs-alert-panel" class="alert alert-warning mt-3 d-none" role="alert">
        <i class="fas fa-triangle-exclamation me-2"></i>
        <strong>Valores fuera de rango clínico:</strong>
        <ul id="vs-alert-list" class="mb-0 mt-1"></ul>
      </div>

    </div>
  </div>

  <div class="d-flex justify-content-between">
    <button type="button" class="btn btn-outline-mk btn-prev" data-prev="s2">← Anterior</button>
    <button type="button" class="btn btn-primary-mk btn-next" data-next="s4">Siguiente →</button>
  </div>
</div>

{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- S4 · Exploración física y examen mental                      --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<div class="form-section d-none" id="s4">

  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>Exploración física y auscultación</div>
    <div class="card-body">
      <textarea name="exploracion_fisica" class="form-control" rows="4"
        placeholder="Hallazgos de la exploración física: cabeza, cuello, tórax, abdomen, extremidades...">{{ old('exploracion_fisica') }}</textarea>
    </div>
  </div>

  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>Examen del estado mental</div>
    <div class="card-body">
      <div class="row g-3">
        @php
          $camposEM = [
            ['name' => 'examen_orientacion',     'label' => 'Orientación',                    'ph' => 'En tiempo, espacio y persona...'],
            ['name' => 'examen_lenguaje',         'label' => 'Lenguaje',                       'ph' => 'Fluido, coherente, disártrico...'],
            ['name' => 'examen_afecto',           'label' => 'Afecto',                         'ph' => 'Eutímico, ansioso, deprimido...'],
            ['name' => 'examen_pensamiento',      'label' => 'Pensamiento',                    'ph' => 'Lógico, coherente, ideas delirantes...'],
            ['name' => 'examen_sensoperceptivo',  'label' => 'Alteraciones sensoperceptivas',  'ph' => 'Alucinaciones visuales, auditivas...'],
            ['name' => 'examen_juicio',           'label' => 'Juicio',                         'ph' => 'Conservado, deteriorado...'],
            ['name' => 'examen_memoria',          'label' => 'Memoria',                        'ph' => 'Inmediata, reciente, remota...'],
            ['name' => 'examen_cognicion',        'label' => 'Cognición',                      'ph' => 'Sin alteraciones aparentes...'],
          ];
        @endphp
        @foreach($camposEM as $campo)
        <div class="col-md-6">
          <label class="mk-label">{{ $campo['label'] }}</label>
          <input type="text" name="{{ $campo['name'] }}" class="form-control"
            placeholder="{{ $campo['ph'] }}"
            value="{{ old($campo['name']) }}">
        </div>
        @endforeach
      </div>
    </div>
  </div>

  <div class="d-flex justify-content-between">
    <button type="button" class="btn btn-outline-mk btn-prev" data-prev="s3">← Anterior</button>
    <button type="button" class="btn btn-primary-mk btn-next" data-next="s5">Siguiente →</button>
  </div>
</div>

{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- S5 · Diagnóstico y resultado                                 --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<div class="form-section d-none" id="s5">

  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>Diagnóstico y plan</div>
    <div class="card-body">
      <div class="row g-3">
        <div class="col-12">
          <label class="mk-label">Diagnóstico (CIE-10)</label>
          <textarea name="diagnostico" class="form-control" rows="3"
            placeholder="Diagnóstico clínico con código CIE-10...">{{ old('diagnostico') }}</textarea>
        </div>
        <div class="col-md-6">
          <label class="mk-label">Pronóstico</label>
          <textarea name="pronostico" class="form-control" rows="2"
            placeholder="Reservado, favorable...">{{ old('pronostico') }}</textarea>
        </div>
        <div class="col-md-6">
          <label class="mk-label">Tratamiento sugerido</label>
          <textarea name="tratamiento_sugerido" class="form-control" rows="2"
            placeholder="Indicaciones médicas iniciales...">{{ old('tratamiento_sugerido') }}</textarea>
        </div>
        <div class="col-12">
          <label class="mk-label">Observaciones</label>
          <textarea name="observaciones" class="form-control" rows="2"
            placeholder="Notas adicionales...">{{ old('observaciones') }}</textarea>
        </div>
      </div>
    </div>
  </div>

  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>Resolución</div>
    <div class="card-body">
      <label class="mk-label mb-2">¿El paciente es apto para internamiento?</label>
      <div class="d-flex gap-4">
        <label class="mk-chip-label">
          <input type="radio" name="apto" value="1"
            {{ old('apto') === '1' ? 'checked' : '' }} hidden>
          <span class="mk-chip"><i class="fas fa-check me-1 text-success"></i>Sí, es apto</span>
        </label>
        <label class="mk-chip-label">
          <input type="radio" name="apto" value="0"
            {{ old('apto') === '0' ? 'checked' : '' }} hidden>
          <span class="mk-chip"><i class="fas fa-times me-1 text-danger"></i>No es apto</span>
        </label>
        <label class="mk-chip-label">
          <input type="radio" name="apto" value=""
            {{ old('apto') === null ? 'checked' : '' }} hidden>
          <span class="mk-chip">Pendiente</span>
        </label>
      </div>
      <div class="form-text mt-2" style="font-size:11px;">
        Si seleccionas <strong>No es apto</strong>, al guardar se te mostrarán instituciones sugeridas para redirigir al paciente.
      </div>
    </div>
  </div>

  <div class="d-flex justify-content-between mb-4">
    <button type="button" class="btn btn-outline-mk btn-prev" data-prev="s4">← Anterior</button>
    <button type="submit" class="btn btn-primary-mk">
      <i class="fas fa-save me-2"></i>Guardar valoración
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
  .mk-chip-label { cursor: pointer; }
  .mk-chip {
    display: inline-block; padding: 5px 14px; font-size: 12px;
    border: 0.5px solid rgba(123,28,46,0.25); border-radius: 20px;
    color: #6B5555; background: #fff; transition: all .15s; user-select: none;
  }
  .mk-chip-label input:checked + .mk-chip {
    background: var(--mk-primary); color: #fff; border-color: var(--mk-primary);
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
    if (id === 's1') {
      const errors = [];
      if (!document.querySelector('[name="id_aspirante"]')?.value) errors.push('Selecciona un aspirante');
      if (!document.querySelector('[name="fecha_hora"]')?.value) errors.push('La fecha y hora son obligatorias');
      if (!document.querySelector('[name="tipo_valoracion"]:checked')) errors.push('Selecciona el tipo de valoración');
      return errors;
    }
    return [];
  }

  // ── Pre-llenado de datos demográficos al seleccionar aspirante ──
  function setSelectValue(name, value) {
    const el = document.querySelector(`[name="${name}"]`);
    if (el && value) el.value = value;
  }
  function setInputValue(name, value) {
    const el = document.querySelector(`[name="${name}"]`);
    if (el && value && !el.value) el.value = value;
  }

  const birthEl = document.getElementById('birthDateInput');
  const edadEl  = document.getElementById('edadInput');

  function lockDemog(lock) {
    [birthEl, edadEl].forEach(el => {
      if (lock) {
        el.setAttribute('readonly', '');
        el.style.backgroundColor = '#f5f0f0';
        el.style.cursor = 'default';
      } else {
        el.removeAttribute('readonly');
        el.style.backgroundColor = '';
        el.style.cursor = '';
      }
    });
  }

  document.getElementById('aspiranteSelect').addEventListener('change', function () {
    const opt = this.options[this.selectedIndex];

    if (!opt.value) {
      birthEl.value = '';
      edadEl.value  = '';
      lockDemog(false);
      return;
    }

    // Fecha de nacimiento y edad — siempre desde el paciente, bloqueados
    birthEl.value = opt.dataset.fechaNac || '';
    edadEl.value  = opt.dataset.edad     || '';
    lockDemog(true);

    setSelectValue('sexo',         opt.dataset.sexo);
    setSelectValue('estado_civil', opt.dataset.estadoCivil);
    setSelectValue('escolaridad',  opt.dataset.escolaridad);
    setInputValue('ocupacion',     opt.dataset.ocupacion);

    let resCiudad = opt.dataset.ciudad || '';
    let resEstado = opt.dataset.estado || '';
    if (!resCiudad && !resEstado && opt.dataset.residente) {
      const parts = opt.dataset.residente.split(/[,|\/|-]/);
      resCiudad = (parts[0] || '').trim();
      resEstado = (parts[1] || '').trim();
      if (!resEstado) resCiudad = opt.dataset.residente.trim();
    }
    setInputValue('residente_ciudad', resCiudad);
    setInputValue('residente_estado', resEstado);

    let origCiudad = opt.dataset.originarioCiudad || '';
    let origEstado = opt.dataset.originarioEstado || '';
    if (!origCiudad && !origEstado && opt.dataset.originario) {
      const parts = opt.dataset.originario.split(/[,|\/|-]/);
      origCiudad = (parts[0] || '').trim();
      origEstado = (parts[1] || '').trim();
      if (!origEstado) origCiudad = opt.dataset.originario.trim();
    }
    setInputValue('originario_ciudad', origCiudad);
    setInputValue('originario_estado', origEstado);
  });

  // Disparar si hay aspirante pre-seleccionado
  if (document.getElementById('aspiranteSelect').value) {
    document.getElementById('aspiranteSelect').dispatchEvent(new Event('change'));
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

  // ── Alertas de signos vitales ───────────────────────────────
  function checkVS() {
    const warnings = [];
    document.querySelectorAll('.vs-input').forEach(input => {
      if (!input.value) { input.classList.remove('out-of-range'); return; }
      const val = parseFloat(input.value);
      const min = parseFloat(input.dataset.vsMin);
      const max = parseFloat(input.dataset.vsMax);
      if (val < min || val > max) {
        warnings.push(`${input.dataset.vsLabel}: ${val} (rango ${min}–${max})`);
        input.classList.add('out-of-range');
      } else {
        input.classList.remove('out-of-range');
      }
    });
    const panel = document.getElementById('vs-alert-panel');
    const list  = document.getElementById('vs-alert-list');
    list.innerHTML = warnings.map(w => `<li>${w}</li>`).join('');
    panel.classList.toggle('d-none', warnings.length === 0);
  }

  document.querySelectorAll('.vs-input').forEach(i => i.addEventListener('input', checkVS));
});
</script>
@endpush
