@extends('layouts.clinical')
@section('title', isset($editMode) && $editMode ? 'Editar Registro de Llamada' : 'Nuevo Ingreso')
@section('page-title', 'Ingresos y Egresos')

@section('content')

{{-- Header --}}
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>{{ isset($editMode) && $editMode ? 'Editar Registro de Llamada' : 'Nuevo Ingreso' }}</h1>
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
  if ($errors->hasAny(['fecha','hora','quien_atendio','f_referencia','solicitante_nombre','solicitante_celular','solicitante_tel_casa','solicitante_direccion','solicitante_ciudad','solicitante_estado','solicitante_ocupacion'])) {
      $seccionConError = 's1';
  } elseif ($errors->hasAny(['paciente_nombre','paciente_edad','estado_civil','tel_contacto','escolaridad','ocupacion','hijos','origen_ciudad','origen_estado'])) {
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

@php
  $editMode    = $editMode ?? false;
  $dbLlamada   = $llamada ?? null;
  $dbSol       = $personaSolicitante ?? null;
  $dbAsp       = $personaAspirante ?? null;
  $dbAspirante = $aspirante ?? null;
  $dbSustancias = $dbLlamada ? (json_decode($dbLlamada->sustancias ?? '[]', true) ?? []) : [];
  $dbParentesco = $dbAspirante ? (json_decode($dbAspirante->parentesco ?? '[]', true)[0] ?? '') : '';
@endphp

<form method="POST"
  action="{{ $editMode ? route('ADS.Admisiones.updateLlamada', $dbLlamada->id_llamada) : route('ADS.Admisiones.store') }}"
  id="admission-form" enctype="multipart/form-data">
@csrf
@if($editMode) @method('PUT') @endif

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
          ['id'=>'s1','label'=>'1. Contacto inicial'],
          ['id'=>'s2','label'=>'2. Prospecto'],
          ['id'=>'s3','label'=>'3. Sustancias'],
          ['id'=>'s4','label'=>'4. Acuerdo'],
          ['id'=>'s5','label'=>'5. Socioeconómico'],
        ];
      @endphp
      @foreach($steps as $i => $step)
        @if($i === 4 && $editMode)
          <a href="{{ route('ADS.Admisiones.socioeconomico.editar', $dbLlamada->id_llamada) }}"
            style="flex:1;padding:10px 6px;font-size:12px;border:none;text-decoration:none;text-align:center;
                   border-right:none;
                   background:#fff;color:#6B5555;transition:all .15s;font-weight:400;display:block;">
            {{ $step['label'] }}
          </a>
        @else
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
        @endif
      @endforeach
    </div>
  </div>
</div>

{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- SECCIÓN 1 · Llamada                                          --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<div class="form-section" id="s1">

  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>Contacto Inicial</div>
    <div class="card-body">

      <div class="row g-3">
        <div class="col-md-4">
          <label class="mk-label">Fecha <span class="text-danger">*</span></label>
          <input type="date" name="fecha" id="f-fecha" class="form-control"
            @if(!$editMode) min="{{ date('Y-m-d') }}" max="{{ date('Y-m-d') }}" @endif
            value="{{ old('fecha', $dbLlamada->fecha ?? date('Y-m-d')) }}">
        </div>

        <div class="col-md-4">
          <label class="mk-label">Hora <span class="text-danger">*</span></label>
          <input type="time" name="hora" id="f-hora" class="form-control"
            value="{{ old('hora', $dbLlamada->hora ?? date('H:i')) }}">
        </div>

        <div class="col-md-4">
          <label class="mk-label">Atendió</label>
          <input type="text" name="quien_atendio" id="f-quien_atendio" class="form-control"
            readonly style="background:#f5f5f5;cursor:not-allowed;"
            value="{{ old('quien_atendio', $dbLlamada->quien_atendio ?? auth()->user()->name) }}">
        </div>
      </div>

      <hr class="mk-divider">

      <label class="mk-label mb-2">Fuente de referencia</label>
      <div class="d-flex flex-wrap gap-2" id="fuente-chips">

        @foreach(['Internet','Ex paciente','Familiar','Revista','Anuncio','Prof./Salud'] as $fuente)
        <label class="mk-chip-label fuente-normal">
          <input type="radio" name="f_referencia" value="{{ $fuente }}"
            {{ old('f_referencia', $dbLlamada->f_referencia ?? '') == $fuente ? 'checked' : '' }} hidden>
          <span class="mk-chip">{{ $fuente }}</span>
        </label>
        @endforeach

        <label class="mk-chip-label">
          <input type="radio" name="f_referencia" value="Otro" id="f-referencia-otro-radio"
            {{ old('f_referencia', $dbLlamada->f_referencia ?? '') == 'Otro' ? 'checked' : '' }} hidden>
          <span class="mk-chip">Otro</span>
        </label>

      </div>

      <input type="text" name="f_referencia_otro" id="f-referencia-otro-text"
        class="form-control mt-2"
        placeholder="Especificar cuál fue la referencia..."
        value="{{ old('f_referencia_otro', $dbLlamada->f_referencia_otro ?? '') }}"
        style="{{ old('f_referencia', $dbLlamada->f_referencia ?? '') == 'Otro' ? '' : 'display:none' }}"
        {{ old('f_referencia', $dbLlamada->f_referencia ?? '') == 'Otro' ? '' : 'disabled' }}>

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
            required
            value="{{ old('solicitante_nombre', $dbSol->nombre ?? '') }}">
        </div>

        <div class="col-md-3">
          <label class="mk-label">Ciudad</label>
          <input type="text" name="solicitante_ciudad" class="form-control"
            placeholder="Ciudad"
            value="{{ old('solicitante_ciudad', $dbSol->ciudad ?? '') }}">
        </div>

        <div class="col-md-3">
          <label class="mk-label">Estado</label>
          <input type="text" name="solicitante_estado" class="form-control"
            placeholder="Estado"
            value="{{ old('solicitante_estado', $dbSol->estado ?? '') }}">
        </div>

        <div class="col-md-5">
          <label class="mk-label">Dirección</label>
          <input type="text" name="solicitante_direccion" class="form-control"
            placeholder="Calle y número"
            value="{{ old('solicitante_direccion', $dbSol->direccion ?? '') }}">
        </div>

        <div class="col-md-3">
          <label class="mk-label">Tel. casa</label>
          <input type="tel" name="solicitante_tel_casa" class="form-control only-digits"
            placeholder="10 dígitos"
            pattern="[0-9]{10}"
            maxlength="10"
            inputmode="numeric"
            value="{{ old('solicitante_tel_casa', $dbSol->tel_casa ?? '') }}">
        </div>

        <div class="col-md-4">
          <label class="mk-label">Celular</label>
          <input type="tel" name="solicitante_celular" class="form-control only-digits"
            placeholder="10 dígitos"
            pattern="[0-9]{10}"
            maxlength="10"
            inputmode="numeric"
            value="{{ old('solicitante_celular', $dbSol->celular ?? '') }}">
        </div>

        <div class="col-12">
          <label class="mk-label">Ocupación</label>
          <input type="text" name="solicitante_ocupacion" class="form-control"
            placeholder="Ocupación del solicitante"
            value="{{ old('solicitante_ocupacion', $dbSol->ocupacion ?? '') }}">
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
      <div class="d-flex flex-wrap gap-2 mb-2">
        @foreach(['Papá','Mamá','Esposo(a)','Hijo(a)','Tío(a)','Sobrino(a)','Amigo','Primo(a)','Abuelo(a)','El mismo'] as $p)
        <label class="mk-chip-label">
          <input type="radio" name="parentesco" value="{{ $p }}"
            {{ old('parentesco', $dbParentesco) == $p ? 'checked' : '' }} hidden>
          <span class="mk-chip">{{ $p }}</span>
        </label>
        @endforeach
        <label class="mk-chip-label">
          <input type="radio" name="parentesco" value="Otro" id="parentesco-otro-radio"
            {{ old('parentesco', $dbParentesco) == 'Otro' ? 'checked' : '' }} hidden>
          <span class="mk-chip">Otro</span>
        </label>
      </div>

      <input type="text" name="parentesco_otro" id="parentesco-otro-text"
        class="form-control mb-3"
        placeholder="Especificar parentesco..."
        value="{{ old('parentesco_otro', $dbAspirante->parentesco_otro ?? '') }}"
        style="{{ old('parentesco', $dbParentesco) == 'Otro' ? '' : 'display:none' }}"
        {{ old('parentesco', $dbParentesco) == 'Otro' ? '' : 'disabled' }}>

      <div class="row g-3">
        <div class="col-md-6">
          <label class="mk-label">Nombre completo <span class="text-danger">*</span></label>
          <input type="text" name="paciente_nombre" id="f-paciente_nombre" class="form-control" placeholder="Nombre del aspirante" required value="{{ old('paciente_nombre', $dbAsp->nombre ?? '') }}">
        </div>
        <div class="col-md-3">
          <label class="mk-label">Fecha de nacimiento</label>
          <input type="date" name="paciente_fecha_nac" id="paciente_fecha_nac" class="form-control"
            min="{{ \Carbon\Carbon::now()->subYears(120)->format('Y-m-d') }}"
            max="{{ \Carbon\Carbon::now()->subYears(14)->format('Y-m-d') }}"
            value="{{ old('paciente_fecha_nac', $dbAsp->fecha_nac ?? '') }}">
          <input type="hidden" name="paciente_edad" id="paciente_edad"
            value="{{ old('paciente_edad', $dbAsp->edad ?? '') }}">
          <div id="paciente_edad_display" style="font-size:11px;color:#6B5555;margin-top:3px;display:none;">
            Edad: <strong id="paciente_edad_val"></strong> años
          </div>
          <div id="paciente_edad_error" style="font-size:11px;color:#dc3545;margin-top:3px;display:none;"></div>
        </div>
        <div class="col-md-3">
          <label class="mk-label">Hijos</label>
          <input type="number" name="hijos" class="form-control" placeholder="0" value="{{ old('hijos', $dbAsp->hijos ?? 0) }}">
        </div>
        <div class="col-md-4">
          <label class="mk-label">Estado civil</label>
          <select name="estado_civil" class="form-select">
            <option value="">Selecciona</option>
            @foreach(['Soltero(a)','Casado(a)','Divorciado(a)','Viudo(a)','Unión libre'] as $ec)
            <option {{ old('estado_civil', $dbAsp->estado_civil ?? '') === $ec ? 'selected' : '' }}>{{ $ec }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4">
          <label class="mk-label">Tel. contacto</label>
          <input type="tel" name="tel_contacto" class="form-control only-digits"
            placeholder="10 dígitos"
            pattern="[0-9]{10}"
            maxlength="10"
            inputmode="numeric"
            value="{{ old('tel_contacto', $dbAsp->tel_contacto ?? '') }}">
        </div>
        <div class="col-md-4">
          <label class="mk-label">Escolaridad</label>
          <select name="escolaridad" class="form-select">
            <option value="">-- Seleccionar --</option>
            @foreach(['No estudió', 'Nivel básico', 'Medio superior', 'Superior'] as $esc)
              <option value="{{ $esc }}" {{ old('escolaridad', $dbAsp->escolaridad ?? '') === $esc ? 'selected' : '' }}>{{ $esc }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-5">
          <label class="mk-label">Dirección</label>
          <input type="text" name="paciente_direccion" class="form-control" placeholder="Calle y número" value="{{ old('paciente_direccion', $dbAsp->direccion ?? '') }}">
        </div>
        <div class="col-md-2">
          <label class="mk-label">Ciudad de origen</label>
          <input type="text" name="origen_ciudad" class="form-control" placeholder="Ciudad" value="{{ old('origen_ciudad', $dbAsp->origen_ciudad ?? '') }}">
        </div>
        <div class="col-md-2">
          <label class="mk-label">Estado de origen</label>
          <input type="text" name="origen_estado" class="form-control" placeholder="Estado" value="{{ old('origen_estado', $dbAsp->origen_estado ?? '') }}">
        </div>
        <div class="col-md-3">
          <label class="mk-label">Ocupación</label>
          <input type="text" name="ocupacion" class="form-control" placeholder="Ocupación actual" value="{{ old('ocupacion', $dbAsp->ocupacion ?? '') }}">
        </div>
      </div>

      <hr class="mk-divider">

      <div class="row g-3">
        <div class="col-12">
          <label class="mk-label mb-2">¿El prospecto pertenece a un pueblo originario (etnia)?</label>
          <div class="d-flex gap-3 mb-2">
            <label class="mk-chip-label">
              <input type="radio" name="pueblo_originario" value="1" id="pueblo-originario-si"
                {{ old('pueblo_originario', $dbLlamada->pueblo_originario ?? '') == '1' ? 'checked' : '' }} hidden>
              <span class="mk-chip">Sí</span>
            </label>
            <label class="mk-chip-label">
              <input type="radio" name="pueblo_originario" value="0" id="pueblo-originario-no"
                {{ old('pueblo_originario', $dbLlamada->pueblo_originario ?? '') == '0' ? 'checked' : '' }} hidden>
              <span class="mk-chip">No</span>
            </label>
          </div>
          <input type="text" name="cual_pueblo" id="f-cual_pueblo"
            class="form-control"
            placeholder="Especificar pueblo originario..."
            value="{{ old('cual_pueblo', $dbLlamada->cual_pueblo ?? '') }}"
            style="{{ old('pueblo_originario', $dbLlamada->pueblo_originario ?? '') == '1' ? '' : 'display:none' }}"
            {{ old('pueblo_originario', $dbLlamada->pueblo_originario ?? '') == '1' ? '' : 'disabled' }}>
        </div>

        <div class="col-md-6">
          <label class="mk-label">Orientación sexual</label>
          <select name="orientacion_sexual" class="form-select">
            <option value="">-- Seleccionar --</option>
            @foreach(['Heterosexual', 'Homosexual', 'Sin especificar'] as $os)
              <option value="{{ $os }}" {{ old('orientacion_sexual', $dbLlamada->orientacion_sexual ?? '') === $os ? 'selected' : '' }}>{{ $os }}</option>
            @endforeach
          </select>
        </div>

        <div class="col-md-6">
          <label class="mk-label">Identidad sexual</label>
          <input type="text" name="identidad_sexual" class="form-control"
            placeholder="Ej. Hombre cisgénero, Mujer transgénero, No binario..."
            value="{{ old('identidad_sexual', $dbLlamada->identidad_sexual ?? '') }}">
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

        @php
          $sustanciasInfo = [
            'Alcohol'    => 'Trastorno por uso de alcohol; genera dependencia física y psicológica con síndrome de abstinencia grave.',
            'Cocaína'    => 'Estimulante del SNC; uso prolongado produce dependencia intensa y daño cardiovascular.',
            'Marihuana'  => 'Derivado del cannabis; uso frecuente asociado a trastorno por uso de cannabis y síntomas psicóticos.',
            'Base'       => 'Cocaína base (pasta base); forma altamente adictiva con deterioro cognitivo y físico rápido.',
            'Éxtasis'    => 'MDMA; estimulante-empatógeno con dependencia psicológica y riesgo de daño neurológico.',
            'Cristal'    => 'Metanfetamina cristalizada; altamente adictiva con deterioro severo del sistema nervioso central.',
            'Tabaco'     => 'Dependencia a nicotina; factor de riesgo cardiovascular, pulmonar y oncológico.',
            'BZD'        => 'Benzodiazepinas (ansiolíticos); alta dependencia física; la abstinencia puede ser potencialmente peligrosa.',
            'Inhalantes' => 'Solventes y gases volátiles; causan daño neurológico, hepático y renal por inhalación.',
            'TCA'        => 'Trastorno de conducta alimentaria (anorexia, bulimia, atracón); requiere abordaje integral multidisciplinar.',
            'Ludopatía'  => 'Trastorno por juego compulsivo; genera consecuencias económicas, familiares y emocionales graves.',
            'Ácidos'     => 'Alucinógenos (LSD, psilocibina); pueden precipitar episodios psicóticos y trastornos perceptivos persistentes.',
          ];
        @endphp
        @foreach($sustanciasInfo as $s => $desc)
        <label class="mk-chip-label" title="{{ $desc }}">
          <input type="checkbox" name="sustancias[]" value="{{ $s }}"
            {{ in_array($s, old('sustancias', $dbSustancias)) ? 'checked' : '' }} hidden>
          <span class="mk-chip">{{ $s }}</span>
        </label>
        @endforeach

      </div>

      <div class="mt-3">
        <label class="mk-label">Otros</label>
        <input type="text" name="sustancias_otro"
          class="form-control"
          placeholder="Especificar otra sustancia..."
          value="{{ old('sustancias_otro', $dbLlamada->sustancias_otro ?? '') }}">
      </div>

      <hr class="mk-divider">

      <div class="row g-3">

        <div class="col-md-4">
          <label class="mk-label">¿Está dispuesto a internarse?</label>
          <div class="d-flex gap-3">
            <label>
              <input type="radio" name="dispuesto_internarse" value="1"
                {{ old('dispuesto_internarse', $dbLlamada->dispuesto_internarse ?? '') == '1' ? 'checked' : '' }}> Sí
            </label>
            <label>
              <input type="radio" name="dispuesto_internarse" value="0"
                {{ old('dispuesto_internarse', $dbLlamada->dispuesto_internarse ?? '') == '0' ? 'checked' : '' }}> No
            </label>
          </div>
        </div>

        <div class="col-md-4">
          <label class="mk-label">¿Se realizó intervención?</label>
          <div class="d-flex gap-3">
            <label>
              <input type="radio" name="se_realizo_intervencion" value="1"
                {{ old('se_realizo_intervencion', $dbLlamada->se_realizo_intervencion ?? '') == '1' ? 'checked' : '' }}> Sí
            </label>
            <label>
              <input type="radio" name="se_realizo_intervencion" value="0"
                {{ old('se_realizo_intervencion', $dbLlamada->se_realizo_intervencion ?? '') == '0' ? 'checked' : '' }}> No
            </label>
          </div>
        </div>

        <div class="col-md-4">
          <label class="mk-label">¿Ha estado en tratamiento?</label>
          <div class="d-flex gap-3">
            <label>
              <input type="radio" name="ha_estado_tratamiento" value="1"
                {{ old('ha_estado_tratamiento', $dbLlamada->ha_estado_tratamiento ?? '') == '1' ? 'checked' : '' }}> Sí
            </label>
            <label>
              <input type="radio" name="ha_estado_tratamiento" value="0"
                {{ old('ha_estado_tratamiento', $dbLlamada->ha_estado_tratamiento ?? '') == '0' ? 'checked' : '' }}> No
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
            value="{{ old('conclusion_intervencion', $dbLlamada->conclusion_intervencion ?? '') }}">
        </div>

        <div class="col-md-6">
          <label class="mk-label">Dónde (lugar de tratamiento)</label>
          <input type="text" name="donde_tratamiento" id="f-donde_tratamiento"
            class="form-control"
            placeholder="Lugar del tratamiento"
            value="{{ old('donde_tratamiento', $dbLlamada->donde_tratamiento ?? '') }}"
            {{ old('ha_estado_tratamiento', $dbLlamada->ha_estado_tratamiento ?? '') === '0' ? 'disabled' : '' }}>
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

      <label class="mk-label mb-2">Tipo de acuerdo tomado</label>
      <div class="d-flex flex-wrap gap-2 mb-3">
        @foreach(['cita' => 'Cita', 'redireccionamiento' => 'Redireccionamiento', 'otro' => 'Otro acuerdo'] as $val => $lbl)
        <label class="mk-chip-label">
          <input type="radio" name="tipo_acuerdo" value="{{ $val }}" id="tipo-acuerdo-{{ $val }}"
            {{ old('tipo_acuerdo', $dbLlamada->tipo_acuerdo ?? '') == $val ? 'checked' : '' }} hidden>
          <span class="mk-chip">{{ $lbl }}</span>
        </label>
        @endforeach
      </div>

      <div id="campo-institucion"
        style="{{ old('tipo_acuerdo', $dbLlamada->tipo_acuerdo ?? '') == 'redireccionamiento' ? '' : 'display:none' }}">
        <label class="mk-label">Institución de redireccionamiento</label>
        <input type="text" name="institucion_redireccionamiento"
          class="form-control mb-3"
          placeholder="Nombre de la institución a la que se redirige..."
          value="{{ old('institucion_redireccionamiento', $dbLlamada->institucion_redireccionamiento ?? '') }}"
          {{ old('tipo_acuerdo', $dbLlamada->tipo_acuerdo ?? '') != 'redireccionamiento' ? 'disabled' : '' }}>
      </div>

      <div id="campo-otro-acuerdo"
        style="{{ old('tipo_acuerdo', $dbLlamada->tipo_acuerdo ?? '') == 'otro' ? '' : 'display:none' }}">
        <label class="mk-label">Descripción del acuerdo</label>
        <input type="text" name="otro_acuerdo"
          class="form-control mb-3"
          placeholder="Especificar el acuerdo tomado..."
          value="{{ old('otro_acuerdo', $dbLlamada->otro_acuerdo ?? '') }}"
          {{ old('tipo_acuerdo', $dbLlamada->tipo_acuerdo ?? '') != 'otro' ? 'disabled' : '' }}>
      </div>

      <hr class="mk-divider">

      <label class="mk-label mb-2">Seguimiento</label>

      <div class="row g-3">

        <div class="col-md-4">
          <label class="mk-label">Llamarle</label>
          <input type="date" name="llamarle_fecha"
            class="form-control acuerdo-fecha"
            value="{{ old('llamarle_fecha', $dbLlamada->llamarle_fecha ?? '') }}">
        </div>

        <div class="col-md-4">
          <label class="mk-label">Esperar llamada</label>
          <input type="date" name="esperar_llamada"
            class="form-control acuerdo-fecha"
            value="{{ old('esperar_llamada', $dbLlamada->esperar_llamada ?? '') }}">
        </div>

        <div class="col-md-4">
          <label class="mk-label">Esperar visita</label>
          <input type="date" name="esperar_visita"
            class="form-control acuerdo-fecha"
            value="{{ old('esperar_visita', $dbLlamada->esperar_visita ?? '') }}">
        </div>

      </div>

    </div>
  </div>

  <div class="d-flex justify-content-between">

    <button type="button" class="btn btn-outline-mk btn-prev" data-prev="s3">
      ← Anterior
    </button>

    <button type="submit" class="btn btn-primary-mk">
      {{ $editMode ? 'Actualizar registro' : 'Guardar registro' }}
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
  .step-btn.visited:not(.active) {
    background: rgba(139,26,43,.06) !important;
    color: var(--mk-primary) !important;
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
      const fecha       = document.querySelector('[name="fecha"]')?.value?.trim();
      const hora        = document.querySelector('[name="hora"]')?.value?.trim();
      const atendio     = document.querySelector('[name="quien_atendio"]')?.value?.trim();
      const solNombre   = document.querySelector('[name="solicitante_nombre"]')?.value?.trim();
      const fReferencia = document.querySelector('[name="f_referencia"]:checked');
      if (!fecha)       errors.push('Fecha es obligatoria');
      if (!hora)        errors.push('Hora es obligatoria');
      if (!atendio)     errors.push('Nombre de quien atendió es obligatorio');
      if (!solNombre)   errors.push('Nombre del solicitante es obligatorio');
      if (!fReferencia) errors.push('Selecciona la fuente de referencia');
    }

    if (id === 's2') {
      const patientId   = document.querySelector('[name="patient_id"]')?.value?.trim();
      const pacNombre   = document.querySelector('[name="paciente_nombre"]')?.value?.trim();
      if (!patientId && !pacNombre) {
        errors.push('Ingresa el nombre del aspirante o selecciona uno existente');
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
      // sin campo obligatorio en s4
    }

    return errors;
  }

  // ── Visited step tracking ───────────────────────────────────
  const visitedSteps = new Set(['s1']);

  // ── Navegación entre pasos ──────────────────────────────────
  function showSection(id, fromNav) {
    visitedSteps.add(id);
    document.querySelectorAll('.form-section').forEach(s => s.classList.add('d-none'));
    document.querySelectorAll('.step-btn').forEach(b => {
      const target = b.dataset.target;
      b.classList.remove('active');
      if (visitedSteps.has(target) && target !== id) {
        b.classList.add('visited');
        b.style.background = '';
        b.style.color      = '';
      } else if (!visitedSteps.has(target)) {
        b.classList.remove('visited');
        b.style.background = target === 's5' ? '#f0f0f0' : '#fff';
        b.style.color      = target === 's5' ? '#aaa' : '#6B5555';
      }
      b.style.fontWeight = '400';
    });
    document.getElementById(id)?.classList.remove('d-none');
    const btn = document.querySelector(`.step-btn[data-target="${id}"]`);
    if (btn) {
      btn.classList.remove('visited');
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

  // ── Fuente de referencia: mostrar texto solo si "Otro" ─────
  const otroRadio = document.getElementById('f-referencia-otro-radio');
  const otroText  = document.getElementById('f-referencia-otro-text');

  function actualizarFuente() {
    const otroSeleccionado = otroRadio?.checked;
    if (otroText) {
      otroText.style.display = otroSeleccionado ? '' : 'none';
      otroText.disabled      = !otroSeleccionado;
      if (!otroSeleccionado) otroText.value = '';
    }
  }

  document.querySelectorAll('[name="f_referencia"]').forEach(r =>
    r.addEventListener('change', actualizarFuente)
  );
  actualizarFuente();

  // ── Parentesco: mostrar texto solo si "Otro" ────────────────
  const parentescoOtroRadio = document.getElementById('parentesco-otro-radio');
  const parentescoOtroText  = document.getElementById('parentesco-otro-text');

  function actualizarParentesco() {
    const esOtro = parentescoOtroRadio?.checked;
    if (parentescoOtroText) {
      parentescoOtroText.style.display = esOtro ? '' : 'none';
      parentescoOtroText.disabled      = !esOtro;
      if (!esOtro) parentescoOtroText.value = '';
    }
  }

  document.querySelectorAll('[name="parentesco"]').forEach(r =>
    r.addEventListener('change', actualizarParentesco)
  );
  actualizarParentesco();

  // ── Ha estado en tratamiento: deshabilitar "Dónde" si No ───
  const tratRadios  = document.querySelectorAll('[name="ha_estado_tratamiento"]');
  const dondeCampo  = document.getElementById('f-donde_tratamiento');

  function actualizarTratamiento() {
    const val = document.querySelector('[name="ha_estado_tratamiento"]:checked')?.value;
    if (!dondeCampo) return;
    if (val === '0') {
      dondeCampo.disabled = true;
      dondeCampo.value = '';
      dondeCampo.style.background = '#f5f5f5';
    } else {
      dondeCampo.disabled = false;
      dondeCampo.style.background = '';
    }
  }

  tratRadios.forEach(r => r.addEventListener('change', actualizarTratamiento));
  actualizarTratamiento();

  // ── Pueblo originario: habilitar/deshabilitar campo ────────
  const puebloSiRadio   = document.getElementById('pueblo-originario-si');
  const cualPuebloInput = document.getElementById('f-cual_pueblo');

  function actualizarPuebloOriginario() {
    const esSi = puebloSiRadio?.checked;
    if (cualPuebloInput) {
      cualPuebloInput.style.display = esSi ? '' : 'none';
      cualPuebloInput.disabled = !esSi;
      if (!esSi) cualPuebloInput.value = '';
    }
  }

  document.querySelectorAll('[name="pueblo_originario"]').forEach(r =>
    r.addEventListener('change', actualizarPuebloOriginario)
  );
  actualizarPuebloOriginario();

  // ── Tipo de acuerdo: campos condicionales ──────────────────
  const campoInstitucion = document.getElementById('campo-institucion');
  const campoOtroAcuerdo = document.getElementById('campo-otro-acuerdo');
  const inputInstitucion  = campoInstitucion?.querySelector('input');
  const inputOtroAcuerdo  = campoOtroAcuerdo?.querySelector('input');

  function actualizarTipoAcuerdo() {
    const val = document.querySelector('[name="tipo_acuerdo"]:checked')?.value;

    if (campoInstitucion) {
      const esRedirect = val === 'redireccionamiento';
      campoInstitucion.style.display = esRedirect ? '' : 'none';
      if (inputInstitucion) {
        inputInstitucion.disabled = !esRedirect;
        if (!esRedirect) inputInstitucion.value = '';
      }
    }

    if (campoOtroAcuerdo) {
      const esOtro = val === 'otro';
      campoOtroAcuerdo.style.display = esOtro ? '' : 'none';
      if (inputOtroAcuerdo) {
        inputOtroAcuerdo.disabled = !esOtro;
        if (!esOtro) inputOtroAcuerdo.value = '';
      }
    }
  }

  document.querySelectorAll('[name="tipo_acuerdo"]').forEach(r =>
    r.addEventListener('change', actualizarTipoAcuerdo)
  );
  actualizarTipoAcuerdo();

  // ── Fecha: solo hoy ────────────────────────────────────────
  const fechaInput = document.getElementById('f-fecha');
  if (fechaInput) {
    fechaInput.addEventListener('change', function () {
      const hoy = new Date().toISOString().slice(0, 10);
      if (this.value !== hoy) {
        this.value = hoy;
      }
    });
  }

  // ── Fecha de nacimiento prospecto → edad automática ───────────
  (function () {
    const fechaInput   = document.getElementById('paciente_fecha_nac');
    const edadHidden   = document.getElementById('paciente_edad');
    const edadDisplay  = document.getElementById('paciente_edad_display');
    const edadVal      = document.getElementById('paciente_edad_val');
    const errorEl      = document.getElementById('paciente_edad_error');

    function calcularEdad(fechaNac) {
      if (!fechaNac) return null;
      const hoy = new Date(); hoy.setHours(0, 0, 0, 0);
      const nac = new Date(fechaNac + 'T00:00:00');
      if (nac > hoy) return NaN;
      let edad = hoy.getFullYear() - nac.getFullYear();
      const m  = hoy.getMonth() - nac.getMonth();
      if (m < 0 || (m === 0 && hoy.getDate() < nac.getDate())) edad--;
      return edad;
    }

    function actualizarEdad() {
      if (!fechaInput) return;
      const edad = calcularEdad(fechaInput.value);
      if (edad === null) {
        if (edadHidden)  edadHidden.value = '';
        if (edadDisplay) edadDisplay.style.display = 'none';
        if (errorEl)     errorEl.style.display = 'none';
        fechaInput.setCustomValidity('');
        return;
      }

      let msg = '';
      if (isNaN(edad))     msg = 'La fecha de nacimiento no puede ser futura.';
      else if (edad > 120) msg = 'Fecha de nacimiento no válida (más de 120 años).';
      else if (edad < 14)  msg = 'El prospecto debe ser mayor de 14 años.';

      const edadValida = !isNaN(edad) && edad <= 120;
      if (edadHidden)  edadHidden.value = edadValida ? edad : '';
      if (edadVal)     edadVal.textContent = edadValida ? edad : '';
      if (edadDisplay) edadDisplay.style.display = edadValida ? 'block' : 'none';
      if (errorEl)     { errorEl.textContent = msg; errorEl.style.display = msg ? 'block' : 'none'; }
      fechaInput.setCustomValidity(msg);
    }

    fechaInput?.addEventListener('change', actualizarEdad);
    actualizarEdad();
  })();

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

// Fechas de acuerdo: desde la fecha del registro (o hoy si está vacía) en adelante
(function() {
  function getMinAcuerdo() {
    var fechaRegistro = document.getElementById('f-fecha')?.value;
    var hoy = new Date().toISOString().slice(0, 10);
    return (fechaRegistro && fechaRegistro <= hoy) ? fechaRegistro : hoy;
  }

  function aplicarMinAcuerdo() {
    var min = getMinAcuerdo();
    document.querySelectorAll('.acuerdo-fecha').forEach(function(el) {
      el.min = min;
      if (el.value && el.value < min) el.value = min;
    });
  }

  aplicarMinAcuerdo();

  var campoFecha = document.getElementById('f-fecha');
  if (campoFecha) {
    campoFecha.addEventListener('change', aplicarMinAcuerdo);
  }

  document.querySelectorAll('.acuerdo-fecha').forEach(function(el) {
    el.addEventListener('change', function() {
      var min = getMinAcuerdo();
      if (this.value && this.value < min) this.value = min;
    });
  });
})();

// Validación: solo números en campos de teléfono
document.querySelectorAll('.only-digits').forEach(function(el) {
  el.addEventListener('keypress', function(e) {
    if (!/[0-9]/.test(e.key)) e.preventDefault();
  });
  el.addEventListener('input', function() {
    this.value = this.value.replace(/[^0-9]/g, '');
  });
  el.addEventListener('paste', function(e) {
    e.preventDefault();
    var text = (e.clipboardData || window.clipboardData).getData('text');
    this.value = (this.value + text).replace(/[^0-9]/g, '').slice(0, this.maxLength || 999);
  });
});

// Validación de longitud exacta en campos de teléfono (10 dígitos)
document.querySelectorAll('input[type="tel"]').forEach(function(el) {
  el.addEventListener('blur', function() {
    if (el.value.length > 0 && el.value.length < 10) {
      el.classList.add('is-invalid');
    } else {
      el.classList.remove('is-invalid');
    }
  });
  el.addEventListener('input', function() {
    if (el.classList.contains('is-invalid') && el.value.length === 10) {
      el.classList.remove('is-invalid');
    }
  });
});
</script>
@endpush
