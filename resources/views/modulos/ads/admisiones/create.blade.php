@extends('layouts.clinical')
@section('title', 'Nuevo Ingreso')
@section('page-title', 'Ingresos y Egresos')

@section('content')

{{-- Header --}}
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Nuevo Ingreso</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item"><a href="{{ route('ADS.Admisiones.index') }}">Admisiones</a></li>
          <li class="breadcrumb-item active">Nuevo</li>
        </ol>
      </nav>
    </div>
    <span class="badge" style="background:var(--mk-light);color:var(--mk-primary);padding:6px 14px;border-radius:20px;font-size:12px;font-weight:500;">
      Borrador
    </span>
  </div>
</div>

{{-- Errores de validación --}}
@if($errors->any())
<div class="alert alert-danger mb-3">
  <ul class="mb-0">
    @foreach($errors->all() as $error)
      <li>{{ $error }}</li>
    @endforeach
  </ul>
</div>
@php
  $seccionConError = 's1';
  if ($errors->hasAny(['fecha','hora','quien_atendio','f_referencia','solicitante_nombre','solicitante_celular','solicitante_tel_casa','solicitante_direccion','solicitante_lugar','solicitante_ocupacion'])) {
      $seccionConError = 's1';
  } elseif ($errors->hasAny(['paciente_nombre','paciente_edad','estado_civil','tel_contacto','escolaridad','ocupacion','hijos'])) {
      $seccionConError = 's2';
  } elseif ($errors->hasAny(['sustancias','dispuesto_internarse','conclusion_intervencion'])) {
      $seccionConError = 's3';
  } elseif ($errors->hasAny(['posibilidades_economicas','llamarle_fecha','esperar_llamada'])) {
      $seccionConError = 's4';
  }
@endphp
<script>
  document.addEventListener('DOMContentLoaded', () => {
    document.querySelector('.step-btn[data-target="{{ $seccionConError }}"]')?.click();
  });
</script>
@endif

<form method="POST" action="{{ route('ADS.Admisiones.store') }}" id="admission-form" enctype="multipart/form-data">
@csrf

{{-- ── Alerta de validación de paso ─────────────────────────────── --}}
<div id="step-alert" class="alert alert-warning mb-3 d-none" role="alert">
  <strong>Campos requeridos:</strong>
  <ul id="step-alert-list" class="mb-0 mt-1"></ul>
</div>

{{-- ── Step Nav ──────────────────────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="card-body p-0">
    <div class="d-flex" id="step-nav" style="border-radius:12px;overflow:hidden;">
      @php
        $steps = [
          ['id'=>'s1','label'=>'1. Llamada'],
          ['id'=>'s2','label'=>'2. Prospecto'],
          ['id'=>'s3','label'=>'3. Sustancias'],
          ['id'=>'s4','label'=>'4. Acuerdo'],
          ['id'=>'s5','label'=>'5. Socioeconómico'],
        ];
      @endphp
      @foreach($steps as $i => $step)
      <button type="button"
        class="step-btn {{ $i === 0 ? 'active' : '' }} {{ $i === 4 ? 'step-btn-disabled' : '' }}"
        data-target="{{ $step['id'] }}"
        {{ $i === 4 ? 'disabled' : '' }}
        title="{{ $i === 4 ? 'Guarda el registro primero para acceder al estudio socioeconómico' : '' }}"
        style="flex:1;padding:10px 6px;font-size:12px;border:none;
               border-right:{{ $i < count($steps)-1 ? '0.5px solid rgba(123,28,46,0.15)' : 'none' }};
               background:{{ $i === 0 ? 'var(--mk-primary)' : ($i === 4 ? '#f0f0f0' : '#fff') }};
               color:{{ $i === 0 ? '#fff' : ($i === 4 ? '#aaa' : '#6B5555') }};
               cursor:{{ $i === 4 ? 'not-allowed' : 'pointer' }};transition:all .15s;
               font-weight:{{ $i===0?'500':'400' }};">
        {{ $step['label'] }}
      </button>
      @endforeach
    </div>
  </div>
</div>

{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- SECCIÓN 1 · Llamada                                          --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<div class="form-section" id="s1">

  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>Datos de la llamada</div>
    <div class="card-body">

      <div class="row g-3">
        <div class="col-md-4">
          <label class="mk-label">Fecha <span class="text-danger">*</span></label>
          <input type="date" name="fecha" id="f-fecha" class="form-control"
            value="{{ old('fecha', date('Y-m-d')) }}">
        </div>

        <div class="col-md-4">
          <label class="mk-label">Hora <span class="text-danger">*</span></label>
          <input type="time" name="hora" id="f-hora" class="form-control"
            value="{{ old('hora', date('H:i')) }}">
        </div>

        <div class="col-md-4">
          <label class="mk-label">Atendió <span class="text-danger">*</span></label>
          <input type="text" name="quien_atendio" id="f-quien_atendio" class="form-control"
            placeholder="Nombre del responsable"
            value="{{ old('quien_atendio') }}">
        </div>
      </div>

      <hr class="mk-divider">

      <label class="mk-label mb-2">Fuente de referencia</label>
      <div class="d-flex flex-wrap gap-2">

        @foreach(['Internet','Ex paciente','Familiar','Revista','Anuncio','Prof./Salud'] as $fuente)
        <label class="mk-chip-label">
          <input type="radio" name="f_referencia" value="{{ $fuente }}"
            {{ old('f_referencia') == $fuente ? 'checked' : '' }} hidden>
          <span class="mk-chip">{{ $fuente }}</span>
        </label>
        @endforeach

        <label class="mk-chip-label">
          <input type="radio" name="f_referencia" value="Otro"
            {{ old('f_referencia') == 'Otro' ? 'checked' : '' }} hidden>
          <span class="mk-chip">Otro</span>
        </label>

      </div>

      <input type="text" name="f_referencia_otro"
        class="form-control mt-2"
        placeholder="Especificar otro..."
        value="{{ old('f_referencia_otro') }}">

      <hr class="mk-divider">

    </div>
  </div>

  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>Datos del solicitante</div>
    <div class="card-body">

      <div class="row g-3">

        <div class="col-md-6">
          <label class="mk-label">Nombre completo <span class="text-danger">*</span></label>
          <input type="text" name="solicitante_nombre" id="f-solicitante_nombre" class="form-control"
            placeholder="Nombre del solicitante"
            value="{{ old('solicitante_nombre') }}">
        </div>

        <div class="col-md-6">
          <label class="mk-label">Lugar</label>
          <input type="text" name="solicitante_lugar" class="form-control"
            placeholder="Ciudad / Estado"
            value="{{ old('solicitante_lugar') }}">
        </div>

        <div class="col-md-5">
          <label class="mk-label">Dirección</label>
          <input type="text" name="solicitante_direccion" class="form-control"
            placeholder="Calle y número"
            value="{{ old('solicitante_direccion') }}">
        </div>

        <div class="col-md-3">
          <label class="mk-label">Tel. casa</label>
          <input type="tel" name="solicitante_tel_casa" class="form-control"
            placeholder="10 dígitos"
            pattern="[0-9]{10}"
            maxlength="10"
            value="{{ old('solicitante_tel_casa') }}">
        </div>

        <div class="col-md-4">
          <label class="mk-label">Celular</label>
          <input type="tel" name="solicitante_celular" class="form-control"
            placeholder="10 dígitos"
            pattern="[0-9]{10}"
            maxlength="10"
            value="{{ old('solicitante_celular') }}">
        </div>

        <div class="col-12">
          <label class="mk-label">Ocupación</label>
          <input type="text" name="solicitante_ocupacion" class="form-control"
            placeholder="Ocupación del solicitante"
            value="{{ old('solicitante_ocupacion') }}">
        </div>

      </div>
    </div>
  </div>

  <div class="d-flex justify-content-end gap-2">
    <a href="{{ route('ADS.Admisiones.index') }}" class="btn btn-outline-mk">Cancelar</a>
    <button type="button" class="btn btn-primary-mk btn-next" data-next="s2">
      Siguiente →
    </button>
  </div>

</div>

{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- SECCIÓN 2 · Prospecto                                        --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<div class="form-section d-none" id="s2">

  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>Prospecto (paciente)</div>
    <div class="card-body">

      <label class="mk-label mb-2">Parentesco con el solicitante</label>
      <div class="d-flex flex-wrap gap-2 mb-3">
        @foreach(['Papá','Mamá','Esposo(a)','Hijo(a)','Tío(a)','Sobrino(a)','Amigo','Primo(a)','Abuelo(a)','El mismo','Otro'] as $p)
        <label class="mk-chip-label">
          <input type="checkbox" name="parentesco[]" value="{{ $p }}"
            {{ in_array($p, old('parentesco', [])) ? 'checked' : '' }} hidden>
          <span class="mk-chip">{{ $p }}</span>
        </label>
        @endforeach
      </div>


      <div class="row g-3 mb-3">
        <div class="col-12">          
        </div>
      </div>

      <div class="row g-3">
        <div class="col-md-6">
          <label class="mk-label">Nombre completo </label>
          <input type="text" name="paciente_nombre" id="f-paciente_nombre" class="form-control" placeholder="Nombre del paciente" value="{{ old('paciente_nombre') }}">
        </div>
        <div class="col-md-3">
          <label class="mk-label">Edad</label>
          <input type="number" name="paciente_edad" class="form-control" placeholder="Años" value="{{ old('paciente_edad') }}">
        </div>
        <div class="col-md-3">
          <label class="mk-label">Hijos</label>
          <input type="number" name="hijos" class="form-control" placeholder="0" value="{{ old('hijos', 0) }}">
        </div>
        <div class="col-md-4">
          <label class="mk-label">Estado civil</label>
          <select name="estado_civil" class="form-select">
            <option value="">Selecciona</option>
            @foreach(['Soltero(a)','Casado(a)','Divorciado(a)','Viudo(a)','Unión libre'] as $ec)
            <option {{ old('estado_civil') === $ec ? 'selected' : '' }}>{{ $ec }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4">
          <label class="mk-label">Tel. contacto</label>
          <input type="tel" name="tel_contacto" class="form-control"
            placeholder="10 dígitos"
            pattern="[0-9]{10}"
            maxlength="10"
            value="{{ old('tel_contacto') }}">
        </div>
        <div class="col-md-4">
          <label class="mk-label">Escolaridad</label>
          <input type="text" name="escolaridad" class="form-control" placeholder="Último grado" value="{{ old('escolaridad') }}">
        </div>
        <div class="col-md-6">
          <label class="mk-label">Dirección</label>
          <input type="text" name="paciente_direccion" class="form-control" placeholder="Calle y número" value="{{ old('paciente_direccion') }}">
        </div>
        <div class="col-md-3">
          <label class="mk-label">Origen</label>
          <input type="text" name="origen" class="form-control" placeholder="Ciudad / Estado" value="{{ old('origen') }}">
        </div>
        <div class="col-md-3">
          <label class="mk-label">Ocupación</label>
          <input type="text" name="ocupacion" class="form-control" placeholder="Ocupación actual" value="{{ old('ocupacion') }}">
        </div>
      </div>
    </div>
  </div>

  <div class="d-flex justify-content-end gap-2">
    <button type="button" class="btn btn-outline-mk btn-prev" data-prev="s1">← Anterior</button>
    <button type="button" class="btn btn-primary-mk btn-next" data-next="s3">Siguiente →</button>
  </div>
</div>

{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- SECCIÓN 3 · Sustancias                                       --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<div class="form-section d-none" id="s3">

  <div class="content-card mb-3">
    <div class="mk-section-header">
      <span class="mk-dot"></span>Sustancias de consumo
    </div>

    <div class="card-body">

      <label class="mk-label mb-2">Seleccione las sustancias <span class="text-danger">*</span></label>
      <div class="d-flex flex-wrap gap-2" id="sustancias-container">

        @foreach([
          'Alcohol','Cocaína','Marihuana','Base','Éxtasis','Cristal','Tabaco',
          'BZD','Inhalantes','TCA','Ludopatía','Ácidos'
        ] as $s)
        <label class="mk-chip-label">
          <input type="checkbox" name="sustancias[]" value="{{ $s }}"
            {{ in_array($s, old('sustancias', [])) ? 'checked' : '' }} hidden>
          <span class="mk-chip">{{ $s }}</span>
        </label>
        @endforeach

      </div>

      <div class="mt-3">
        <label class="mk-label">Otros</label>
        <input type="text" name="sustancias_otro"
          class="form-control"
          placeholder="Especificar otra sustancia..."
          value="{{ old('sustancias_otro') }}">
      </div>

      <hr class="mk-divider">

      <div class="row g-3">

        <div class="col-md-4">
          <label class="mk-label">¿Está dispuesto a internarse?</label>
          <div class="d-flex gap-3">
            <label>
              <input type="radio" name="dispuesto_internarse" value="1"
                {{ old('dispuesto_internarse') == '1' ? 'checked' : '' }}> Sí
            </label>
            <label>
              <input type="radio" name="dispuesto_internarse" value="0"
                {{ old('dispuesto_internarse') == '0' ? 'checked' : '' }}> No
            </label>
          </div>
        </div>

        <div class="col-md-4">
          <label class="mk-label">¿Se realizó intervención?</label>
          <div class="d-flex gap-3">
            <label>
              <input type="radio" name="se_realizo_intervencion" value="1"
                {{ old('se_realizo_intervencion') == '1' ? 'checked' : '' }}> Sí
            </label>
            <label>
              <input type="radio" name="se_realizo_intervencion" value="0"
                {{ old('se_realizo_intervencion') == '0' ? 'checked' : '' }}> No
            </label>
          </div>
        </div>

        <div class="col-md-4">
          <label class="mk-label">¿Ha estado en tratamiento?</label>
          <div class="d-flex gap-3">
            <label>
              <input type="radio" name="ha_estado_tratamiento" value="1"
                {{ old('ha_estado_tratamiento') == '1' ? 'checked' : '' }}> Sí
            </label>
            <label>
              <input type="radio" name="ha_estado_tratamiento" value="0"
                {{ old('ha_estado_tratamiento') == '0' ? 'checked' : '' }}> No
            </label>
          </div>
        </div>

      </div>

      <hr class="mk-divider">

      <div class="row g-3">

        <div class="col-md-6">
          <label class="mk-label">Conclusión</label>
          <input type="text" name="conclusion_intervencion"
            class="form-control"
            placeholder="Ej. Acepta tratamiento"
            value="{{ old('conclusion_intervencion') }}">
        </div>

        <div class="col-md-6">
          <label class="mk-label">Dónde</label>
          <input type="text" name="donde_tratamiento"
            class="form-control"
            placeholder="Lugar del tratamiento"
            value="{{ old('donde_tratamiento') }}">
        </div>

      </div>

    </div>
  </div>

  <div class="d-flex justify-content-between">
    <button type="button" class="btn btn-outline-mk btn-prev" data-prev="s2">
      ← Anterior
    </button>

    <button type="button" class="btn btn-primary-mk btn-next" data-next="s4">
      Siguiente →
    </button>
  </div>

</div>

{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- SECCIÓN 4 · Acuerdo y cierre                                 --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<div class="form-section d-none" id="s4">

  <div class="content-card mb-3">
    <div class="mk-section-header">
      <span class="mk-dot"></span>Acuerdo y cierre
    </div>

    <div class="card-body">

      <div class="row g-3">
        <div class="col-md-6">
          <label class="mk-label">Posibilidades económicas</label>
          <input type="text" name="posibilidades_economicas" id="f-posibilidades_economicas"
            class="form-control"
            placeholder="Descripción breve"
            value="{{ old('posibilidades_economicas') }}">
        </div>

        <div class="col-md-6">
          <label class="mk-label">Nombre del médico que valoró</label>
          <input type="text" name="nombre_medico"
            class="form-control"
            placeholder="Dr. / Lic."
            value="{{ old('nombre_medico') }}">
        </div>
      </div>

      <hr class="mk-divider">

      <label class="mk-label mb-2">Acuerdo tomado</label>

      <div class="row g-3">

        <div class="col-md-3">
          <label class="mk-label">Llamarle</label>
          <input type="date" name="llamarle_fecha"
            class="form-control"
            min="{{ date('Y-m-d') }}"
            value="{{ old('llamarle_fecha') }}">
        </div>

        <div class="col-md-3">
          <label class="mk-label">Esperar llamada</label>
          <input type="date" name="esperar_llamada"
            class="form-control"
            min="{{ date('Y-m-d') }}"
            value="{{ old('esperar_llamada') }}">
        </div>

        <div class="col-md-3">
          <label class="mk-label">Esperar visita</label>
          <input type="date" name="esperar_visita"
            class="form-control"
            min="{{ date('Y-m-d') }}"
            value="{{ old('esperar_visita') }}">
        </div>

        <div class="col-md-3">
          <label class="mk-label">Posible ingreso</label>
          <input type="date" name="posible_ingreso"
            class="form-control"
            min="{{ date('Y-m-d') }}"
            value="{{ old('posible_ingreso') }}">
        </div>

      </div>

      <div class="mt-3">
        <label class="mk-label">Otro acuerdo</label>
        <input type="text" name="otro_acuerdo"
          class="form-control"
          placeholder="Especificar"
          value="{{ old('otro_acuerdo') }}">
      </div>

      <hr class="mk-divider">

      <div class="mt-3">
        <label class="mk-label">Conclusión médica</label>
        <textarea name="conclusion_medica"
          class="form-control"
          rows="4"
          placeholder="Resumen y conclusión del médico...">{{ old('conclusion_medica') }}</textarea>
      </div>

    </div>
  </div>

  <div class="d-flex justify-content-between">

    <button type="button" class="btn btn-outline-mk btn-prev" data-prev="s3">
      ← Anterior
    </button>

    <button type="submit" class="btn btn-success">
      Guardar registro
    </button>

  </div>

</div>

</form>
@endsection

@push('styles')
<style>
  .mk-section-header {
    background: var(--mk-primary);
    color: #fff;
    padding: 0.6rem 1.1rem;
    font-size: 13px;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 8px;
    letter-spacing: 0.03em;
  }
  .mk-dot {
    width: 7px; height: 7px;
    border-radius: 50%;
    background: #F4C0D1;
    flex-shrink: 0;
    display: inline-block;
  }
  .mk-label {
    display: block;
    font-size: 11px;
    color: #6B5555;
    margin-bottom: 4px;
    text-transform: uppercase;
    letter-spacing: 0.04em;
  }
  .mk-divider {
    border: none;
    border-top: 0.5px solid rgba(123,28,46,0.15);
    margin: 12px 0;
  }
  .mk-chip-label { cursor: pointer; }
  .mk-chip {
    display: inline-block;
    padding: 5px 14px;
    font-size: 12px;
    border: 0.5px solid rgba(123,28,46,0.25);
    border-radius: 20px;
    color: #6B5555;
    background: #fff;
    transition: all .15s;
    user-select: none;
  }
  .mk-chip-label input:checked + .mk-chip {
    background: var(--mk-primary);
    color: #fff;
    border-color: var(--mk-primary);
  }
  .form-control:focus,
  .form-select:focus {
    border-color: var(--mk-primary) !important;
    box-shadow: 0 0 0 3px rgba(123,28,46,0.12) !important;
  }
  .step-btn.active {
    background: var(--mk-primary) !important;
    color: #fff !important;
    font-weight: 500 !important;
  }
  .step-btn-disabled {
    opacity: 0.55;
  }
  .mk-table { border-collapse: separate; border-spacing: 0; }
  .mk-table th, .mk-table td {
    border: 0.5px solid rgba(123,28,46,0.1);
    padding: 5px 8px;
    vertical-align: middle;
  }
  .mk-table thead th { border-bottom: 1px solid rgba(123,28,46,0.2); }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

  // ── Mostrar / ocultar alerta de validación ──────────────────
  function showStepAlert(messages) {
    const alert = document.getElementById('step-alert');
    const list  = document.getElementById('step-alert-list');
    list.innerHTML = messages.map(m => `<li>${m}</li>`).join('');
    alert.classList.remove('d-none');
    alert.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }

  function hideStepAlert() {
    document.getElementById('step-alert').classList.add('d-none');
  }

  // ── Validación por sección ──────────────────────────────────
  function validateSection(id) {
    const errors = [];

    if (id === 's1') {
      const fecha     = document.querySelector('[name="fecha"]')?.value?.trim();
      const hora      = document.querySelector('[name="hora"]')?.value?.trim();
      const atendio   = document.querySelector('[name="quien_atendio"]')?.value?.trim();
      const solNombre = document.querySelector('[name="solicitante_nombre"]')?.value?.trim();
      if (!fecha)     errors.push('Fecha es obligatoria');
      if (!hora)      errors.push('Hora es obligatoria');
      if (!atendio)   errors.push('Nombre de quien atendió es obligatorio');
      if (!solNombre) errors.push('Nombre del solicitante es obligatorio');
    }

    if (id === 's2') {
      const patientId   = document.querySelector('[name="patient_id"]')?.value?.trim();
      const pacNombre   = document.querySelector('[name="paciente_nombre"]')?.value?.trim();
      if (!patientId && !pacNombre) {
        errors.push('Ingresa el nombre del paciente o selecciona uno existente');
      }
    }

    if (id === 's3') {
      const checked = document.querySelectorAll('[name="sustancias[]"]:checked').length;
      const otro    = document.querySelector('[name="sustancias_otro"]')?.value?.trim();
      if (checked === 0 && !otro) {
        errors.push('Selecciona al menos una sustancia de consumo');
      }
    }

    if (id === 's4') {
      const posib = document.querySelector('[name="posibilidades_economicas"]')?.value?.trim();
      if (!posib) {
        errors.push('Se recomienda registrar las posibilidades económicas antes de continuar');
      }
    }

    return errors;
  }

  // ── Navegación entre pasos ──────────────────────────────────
  function showSection(id, fromNav) {
    // Si se navega hacia adelante con btn-next, validar sección actual
    // fromNav = true significa clic directo en tab (se permite sin validación estricta salvo s4 warning)
    document.querySelectorAll('.form-section').forEach(s => s.classList.add('d-none'));
    document.querySelectorAll('.step-btn').forEach(b => {
      b.classList.remove('active');
      b.style.background = b.dataset.target === 's5' ? '#f0f0f0' : '#fff';
      b.style.color      = b.dataset.target === 's5' ? '#aaa' : '#6B5555';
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
    hideStepAlert();
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  // ── Botones "Siguiente" con validación ─────────────────────
  document.querySelectorAll('.btn-next').forEach(btn => {
    btn.addEventListener('click', function () {
      // Detectar sección actual
      const currentSection = document.querySelector('.form-section:not(.d-none)');
      const currentId = currentSection ? currentSection.id : null;

      if (currentId) {
        const errors = validateSection(currentId);

        // s4 es solo advertencia (warning), no bloqueante
        if (errors.length && currentId !== 's4') {
          showStepAlert(errors);
          return; // No navegar
        }
        if (errors.length && currentId === 's4') {
          showStepAlert(errors);
          // Continúa de todos modos (solo advertencia)
        }
      }

      showSection(btn.dataset.next, false);
    });
  });

  document.querySelectorAll('.btn-prev').forEach(btn =>
    btn.addEventListener('click', () => showSection(btn.dataset.prev, true))
  );

  // Clic en tab de pasos (solo secciones habilitadas)
  document.querySelectorAll('.step-btn:not([disabled])').forEach(btn =>
    btn.addEventListener('click', () => showSection(btn.dataset.target, true))
  );

  // ── Validación pre-envío ────────────────────────────────────
  document.getElementById('admission-form')?.addEventListener('submit', function (e) {
    const s1Errors = validateSection('s1');
    if (s1Errors.length) {
      e.preventDefault();
      showSection('s1', false);
      showStepAlert(s1Errors);
    }
  });

});
</script>
@endpush
