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
@endif

<form method="POST" action="{{ route('ADS.Admisiones.store') }}" id="admission-form" enctype="multipart/form-data">
@csrf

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
        class="step-btn {{ $i === 0 ? 'active' : '' }}"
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

{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- SECCIÓN 1 · Llamada                                          --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<div class="form-section" id="s1">

  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>Datos de la llamada</div>
    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-4">
          <label class="mk-label">Fecha</label>
          <input type="date" name="fecha" class="form-control" value="{{ old('fecha', date('Y-m-d')) }}">
        </div>
        <div class="col-md-4">
          <label class="mk-label">Hora</label>
          <input type="time" name="hora" class="form-control" value="{{ old('hora', date('H:i')) }}">
        </div>
        <div class="col-md-4">
          <label class="mk-label">Atendió</label>
          <input type="text" name="atendio" class="form-control" placeholder="Nombre del responsable" value="{{ old('atendio') }}">
        </div>
      </div>

      <hr class="mk-divider">
      <label class="mk-label mb-2">Fuente de referencia</label>
      <div class="d-flex flex-wrap gap-2">
        @foreach(['Internet','Ex paciente','Familiar','Revista','Anuncio','Prof./Salud','Otro'] as $fuente)
        <label class="mk-chip-label">
          <input type="checkbox" name="fuentes[]" value="{{ $fuente }}"
            {{ in_array($fuente, old('fuentes', [])) ? 'checked' : '' }} hidden>
          <span class="mk-chip">{{ $fuente }}</span>
        </label>
        @endforeach
      </div>
    </div>
  </div>

  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>Datos del solicitante</div>
    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="mk-label">Nombre completo</label>
          <input type="text" name="solicitante_nombre" class="form-control" placeholder="Nombre del solicitante" value="{{ old('solicitante_nombre') }}">
        </div>
        <div class="col-md-6">
          <label class="mk-label">Lugar</label>
          <input type="text" name="solicitante_lugar" class="form-control" placeholder="Ciudad / Estado" value="{{ old('solicitante_lugar') }}">
        </div>
        <div class="col-md-5">
          <label class="mk-label">Dirección</label>
          <input type="text" name="solicitante_direccion" class="form-control" placeholder="Calle y número" value="{{ old('solicitante_direccion') }}">
        </div>
        <div class="col-md-3">
          <label class="mk-label">Tel. casa</label>
          <input type="tel" name="solicitante_tel_casa" class="form-control" placeholder="000-000-0000" value="{{ old('solicitante_tel_casa') }}">
        </div>
        <div class="col-md-4">
          <label class="mk-label">Celular</label>
          <input type="tel" name="solicitante_celular" class="form-control" placeholder="000-000-0000" value="{{ old('solicitante_celular') }}">
        </div>
        <div class="col-12">
          <label class="mk-label">Ocupación</label>
          <input type="text" name="solicitante_ocupacion" class="form-control" placeholder="Ocupación del solicitante" value="{{ old('solicitante_ocupacion') }}">
        </div>
      </div>
    </div>
  </div>

  <div class="d-flex justify-content-end gap-2">
    <a href="{{ route('ADS.Admisiones.index') }}" class="btn btn-outline-mk">Cancelar</a>
    <button type="button" class="btn btn-primary-mk btn-next" data-next="s2">Siguiente →</button>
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

      <hr class="mk-divider">

      {{-- Selector de paciente existente --}}
      <div class="row g-3 mb-3">
        <div class="col-12">
          <label class="mk-label">Paciente <span class="text-muted" style="font-size:11px;">(buscar existente o ingresar nuevo)</span></label>
          <select name="patient_id" class="form-select">
            <option value="">— Seleccionar paciente registrado —</option>
            @foreach($patients as $patient)
              <option value="{{ $patient->id }}" {{ old('patient_id') == $patient->id ? 'selected' : '' }}>
                {{ $patient->full_name }}
              </option>
            @endforeach
          </select>
        </div>
      </div>

      <div class="row g-3">
        <div class="col-md-6">
          <label class="mk-label">Nombre completo (si es nuevo)</label>
          <input type="text" name="paciente_nombre" class="form-control" placeholder="Nombre del paciente" value="{{ old('paciente_nombre') }}">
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
          <input type="tel" name="tel_contacto" class="form-control" placeholder="000-000-0000" value="{{ old('tel_contacto') }}">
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
    <div class="mk-section-header"><span class="mk-dot"></span>Sustancias de consumo</div>
    <div class="card-body">

      <label class="mk-label mb-2">Sustancias reportadas</label>
      <div class="d-flex flex-wrap gap-2 mb-3">
        @foreach(['Alcohol','Cocaína','Marihuana','Base','Éxtasis','Cristal','Tabaco','BZD','Inhalantes','TCA','Ludopatía','Ácidos','Otros'] as $s)
        <label class="mk-chip-label">
          <input type="checkbox" name="sustancias[]" value="{{ $s }}"
            {{ in_array($s, old('sustancias', [])) ? 'checked' : '' }} hidden>
          <span class="mk-chip">{{ $s }}</span>
        </label>
        @endforeach
      </div>

      <hr class="mk-divider">

      <div class="row g-3">
        <div class="col-md-4">
          <label class="mk-label">¿Dispuesto a internarse?</label>
          <div class="d-flex gap-3 mt-2">
            @foreach(['si'=>'Sí','no'=>'No','duda'=>'Duda'] as $val => $label)
            <label class="d-flex align-items-center gap-1" style="font-size:13px;cursor:pointer;">
              <input type="radio" name="dispuesto_internarse" value="{{ $val }}"
                {{ old('dispuesto_internarse') === $val ? 'checked' : '' }}
                style="accent-color:var(--mk-primary);">
              {{ $label }}
            </label>
            @endforeach
          </div>
        </div>
        <div class="col-md-4">
          <label class="mk-label">¿Se realizó intervención?</label>
          <div class="d-flex gap-3 mt-2">
            @foreach(['si'=>'Sí','no'=>'No'] as $val => $label)
            <label class="d-flex align-items-center gap-1" style="font-size:13px;cursor:pointer;">
              <input type="radio" name="se_realizo_intervencion" value="{{ $val }}"
                {{ old('se_realizo_intervencion') === $val ? 'checked' : '' }}
                style="accent-color:var(--mk-primary);">
              {{ $label }}
            </label>
            @endforeach
          </div>
        </div>
        <div class="col-md-4">
          <label class="mk-label">Conclusión de intervención</label>
          <input type="text" name="conclusion_intervencion" class="form-control" placeholder="Notas" value="{{ old('conclusion_intervencion') }}">
        </div>
        <div class="col-md-4">
          <label class="mk-label">¿Ha estado en tratamiento?</label>
          <div class="d-flex gap-3 mt-2">
            @foreach(['si'=>'Sí','no'=>'No'] as $val => $label)
            <label class="d-flex align-items-center gap-1" style="font-size:13px;cursor:pointer;">
              <input type="radio" name="ha_estado_tratamiento" value="{{ $val }}"
                {{ old('ha_estado_tratamiento') === $val ? 'checked' : '' }}
                style="accent-color:var(--mk-primary);">
              {{ $label }}
            </label>
            @endforeach
          </div>
        </div>
        <div class="col-md-8">
          <label class="mk-label">¿Dónde?</label>
          <input type="text" name="donde_tratamiento" class="form-control" placeholder="Nombre del lugar / institución" value="{{ old('donde_tratamiento') }}">
        </div>
      </div>

      <hr class="mk-divider">

      {{-- Campos del modelo Admission --}}
      <div class="row g-3">
        <div class="col-md-4">
          <label class="mk-label">Tipo de admisión</label>
          <div class="d-flex gap-3 mt-2">
            @foreach(['voluntary'=>'Voluntario','involuntary'=>'Involuntario'] as $val => $label)
            <label class="d-flex align-items-center gap-1" style="font-size:13px;cursor:pointer;">
              <input type="radio" name="admission_type" value="{{ $val }}"
                {{ old('admission_type', 'voluntary') === $val ? 'checked' : '' }}
                style="accent-color:var(--mk-primary);">
              {{ $label }}
            </label>
            @endforeach
          </div>
        </div>
        <div class="col-md-4">
          <label class="mk-label">Número de cama</label>
          <input type="text" name="bed_number" class="form-control" placeholder="Ej. H-101" value="{{ old('bed_number') }}">
        </div>
      </div>

      <div class="row g-3 mt-1">
        <div class="col-12">
          <label class="mk-label">Motivo de admisión</label>
          <textarea name="admission_reason" class="form-control" rows="3"
            placeholder="Describe el motivo de ingreso...">{{ old('admission_reason') }}</textarea>
        </div>
        <div class="col-12">
          <label class="mk-label">Notas adicionales</label>
          <textarea name="notas" class="form-control" rows="2"
            placeholder="Observaciones sobre el caso...">{{ old('notas') }}</textarea>
        </div>
      </div>
    </div>
  </div>

  <div class="d-flex justify-content-end gap-2">
    <button type="button" class="btn btn-outline-mk btn-prev" data-prev="s2">← Anterior</button>
    <button type="button" class="btn btn-primary-mk btn-next" data-next="s4">Siguiente →</button>
  </div>
</div>

{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- SECCIÓN 4 · Acuerdo                                          --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<div class="form-section d-none" id="s4">

  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>Acuerdo y cierre</div>
    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="mk-label">Posibilidades económicas</label>
          <input type="text" name="posibilidades_economicas" class="form-control" placeholder="Descripción breve" value="{{ old('posibilidades_economicas') }}">
        </div>
        <div class="col-md-6">
          <label class="mk-label">Nombre del médico que valoró</label>
          <input type="text" name="nombre_medico" class="form-control" placeholder="Dr. / Lic." value="{{ old('nombre_medico') }}">
        </div>
      </div>

      <hr class="mk-divider">
      <label class="mk-label mb-2">Acuerdo tomado</label>
      <div class="row g-3">
        <div class="col-md-3">
          <label class="mk-label">Llamarle</label>
          <input type="date" name="llamarle" class="form-control" value="{{ old('llamarle') }}">
        </div>
        <div class="col-md-3">
          <label class="mk-label">Esperar llamada</label>
          <input type="date" name="esperar_llamada" class="form-control" value="{{ old('esperar_llamada') }}">
        </div>
        <div class="col-md-3">
          <label class="mk-label">Esperar visita</label>
          <input type="date" name="esperar_visita" class="form-control" value="{{ old('esperar_visita') }}">
        </div>
        <div class="col-md-3">
          <label class="mk-label">Posible ingreso</label>
          <input type="date" name="admission_date" class="form-control" value="{{ old('admission_date') }}">
        </div>
        <div class="col-12">
          <label class="mk-label">Otro acuerdo</label>
          <input type="text" name="otro_acuerdo" class="form-control" placeholder="Especificar" value="{{ old('otro_acuerdo') }}">
        </div>
      </div>

      <hr class="mk-divider">
      <label class="mk-label mb-2">Familiar responsable</label>
      <div class="row g-3">
        <div class="col-md-4">
          <label class="mk-label">Nombre</label>
          <input type="text" name="responsible_family_member" class="form-control" placeholder="Nombre completo" value="{{ old('responsible_family_member') }}">
        </div>
        <div class="col-md-4">
          <label class="mk-label">Parentesco</label>
          <input type="text" name="responsible_relationship" class="form-control" placeholder="Ej. Madre, Esposo" value="{{ old('responsible_relationship') }}">
        </div>
        <div class="col-md-4">
          <label class="mk-label">Teléfono</label>
          <input type="tel" name="responsible_phone" class="form-control" placeholder="000-000-0000" value="{{ old('responsible_phone') }}">
        </div>
      </div>

      <hr class="mk-divider">
      <div class="col-12">
        <label class="mk-label">Conclusión médica</label>
        <textarea name="discharge_recommendations" class="form-control" rows="3"
          placeholder="Resumen y conclusión del médico...">{{ old('discharge_recommendations') }}</textarea>
      </div>
    </div>
  </div>

  <div class="d-flex justify-content-end gap-2">
    <button type="button" class="btn btn-outline-mk btn-prev" data-prev="s3">← Anterior</button>
    <button type="button" class="btn btn-primary-mk btn-next" data-next="s5">Siguiente →</button>
  </div>
</div>

{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- SECCIÓN 5 · Socioeconómico                                   --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<div class="form-section d-none" id="s5">

  {{-- ── I. DATOS GENERALES DEL SOLICITANTE ─────────────────────── --}}
  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>I. Datos generales del solicitante</div>
    <div class="card-body">

      {{-- Foto --}}
      <div class="row g-3 mb-2">
        <div class="col-md-2">
          <label class="mk-label">Foto</label>
          <div style="width:80px;height:96px;border:1px dashed rgba(123,28,46,0.35);border-radius:6px;display:flex;align-items:center;justify-content:center;background:#fafafa;color:#bbb;font-size:11px;text-align:center;cursor:pointer;"
            onclick="document.getElementById('foto_solicitante_input').click()">
            <span id="foto_solicitante_preview_text">+ Foto</span>
            <img id="foto_solicitante_preview" src="" style="display:none;width:100%;height:100%;object-fit:cover;border-radius:5px;">
          </div>
          <input type="file" id="foto_solicitante_input" name="foto_solicitante" accept="image/*" style="display:none"
            onchange="previewFoto(this,'foto_solicitante_preview','foto_solicitante_preview_text')">
        </div>
        <div class="col-md-10">
          <div class="row g-3">
            <div class="col-md-4">
              <label class="mk-label">Fecha</label>
              <input type="date" name="se_fecha" class="form-control" value="{{ old('se_fecha', date('Y-m-d')) }}">
            </div>
            <div class="col-md-8">
              <label class="mk-label">Nombre completo (Apellido Paterno · Apellido Materno · Nombre(s))</label>
              <input type="text" name="se_nombre_completo" class="form-control" placeholder="Apellido Paterno   Apellido Materno   Nombre(s)" value="{{ old('se_nombre_completo') }}">
            </div>
            <div class="col-md-4">
              <label class="mk-label">Fecha de nacimiento</label>
              <input type="date" name="fecha_nacimiento" class="form-control" value="{{ old('fecha_nacimiento') }}">
            </div>
            <div class="col-md-4">
              <label class="mk-label">Lugar de nacimiento</label>
              <input type="text" name="lugar_nacimiento" class="form-control" placeholder="Ciudad / Estado" value="{{ old('lugar_nacimiento') }}">
            </div>
            <div class="col-md-1">
              <label class="mk-label">Edad</label>
              <input type="number" name="se_edad" class="form-control" placeholder="0" value="{{ old('se_edad') }}">
            </div>
            <div class="col-md-3">
              <label class="mk-label">Sexo</label>
              <div class="d-flex gap-3 mt-2">
                @foreach(['M'=>'Masculino','F'=>'Femenino'] as $val => $label)
                <label class="d-flex align-items-center gap-1" style="font-size:13px;cursor:pointer;">
                  <input type="radio" name="sexo" value="{{ $val }}" {{ old('sexo') === $val ? 'checked' : '' }} style="accent-color:var(--mk-primary);">
                  {{ $label }}
                </label>
                @endforeach
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="row g-3">
        <div class="col-md-4">
          <label class="mk-label">Escolaridad</label>
          <input type="text" name="escolaridad_se" class="form-control" placeholder="Último grado" value="{{ old('escolaridad_se') }}">
        </div>
        <div class="col-md-4">
          <label class="mk-label">Ocupación</label>
          <input type="text" name="ocupacion_se" class="form-control" placeholder="Ocupación actual" value="{{ old('ocupacion_se') }}">
        </div>
        <div class="col-md-4">
          <label class="mk-label">Estado civil</label>
          <select name="estado_civil_se" class="form-select">
            <option value="">Selecciona</option>
            @foreach(['Soltero(a)','Casado(a)','Divorciado(a)','Viudo(a)','Unión libre'] as $ec)
            <option {{ old('estado_civil_se') === $ec ? 'selected' : '' }}>{{ $ec }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-12">
          <label class="mk-label">Dirección actual (calle, No. ext., No. int.)</label>
          <input type="text" name="direccion_calle" class="form-control" placeholder="Calle 000, No. ext. 00, No. int. 00" value="{{ old('direccion_calle') }}">
        </div>
        <div class="col-md-3">
          <label class="mk-label">Colonia</label>
          <input type="text" name="colonia" class="form-control" value="{{ old('colonia') }}">
        </div>
        <div class="col-md-3">
          <label class="mk-label">Municipio / Delegación</label>
          <input type="text" name="municipio" class="form-control" value="{{ old('municipio') }}">
        </div>
        <div class="col-md-2">
          <label class="mk-label">C.P.</label>
          <input type="text" name="cp" class="form-control" value="{{ old('cp') }}">
        </div>
        <div class="col-md-4">
          <label class="mk-label">Estado</label>
          <input type="text" name="estado_se" class="form-control" value="{{ old('estado_se') }}">
        </div>
        <div class="col-md-4">
          <label class="mk-label">Tel. fijo</label>
          <input type="tel" name="tel_fijo" class="form-control" placeholder="000-000-0000" value="{{ old('tel_fijo') }}">
        </div>
        <div class="col-md-4">
          <label class="mk-label">Celular</label>
          <input type="tel" name="celular_se" class="form-control" placeholder="000-000-0000" value="{{ old('celular_se') }}">
        </div>
        <div class="col-md-6">
          <label class="mk-label">¿Cuenta con tarjeta? (crédito, débito, ahorro)</label>
          <input type="text" name="tarjeta" class="form-control" placeholder="Especificar tipo(s)" value="{{ old('tarjeta') }}">
        </div>
        <div class="col-md-6">
          <label class="mk-label">Referencias</label>
          <input type="text" name="referencias_solicitante" class="form-control" placeholder="Nombre y teléfono de referencias" value="{{ old('referencias_solicitante') }}">
        </div>
      </div>
    </div>
  </div>

  {{-- ── DATOS GENERALES DEL BENEFICIARIO ───────────────────────── --}}
  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>Datos generales del beneficiario</div>
    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-8">
          <label class="mk-label">Nombre completo (Apellido Paterno · Apellido Materno · Nombre(s))</label>
          <input type="text" name="beneficiario_nombre" class="form-control" placeholder="Apellido Paterno   Apellido Materno   Nombre(s)" value="{{ old('beneficiario_nombre') }}">
        </div>
        <div class="col-md-4">
          <label class="mk-label">Fecha de nacimiento</label>
          <input type="date" name="beneficiario_fecha_nac" class="form-control" value="{{ old('beneficiario_fecha_nac') }}">
        </div>
        <div class="col-md-4">
          <label class="mk-label">Lugar de nacimiento</label>
          <input type="text" name="beneficiario_lugar_nac" class="form-control" placeholder="Ciudad / Estado" value="{{ old('beneficiario_lugar_nac') }}">
        </div>
        <div class="col-md-1">
          <label class="mk-label">Edad</label>
          <input type="number" name="beneficiario_edad" class="form-control" placeholder="0" value="{{ old('beneficiario_edad') }}">
        </div>
        <div class="col-md-3">
          <label class="mk-label">Sexo</label>
          <div class="d-flex gap-3 mt-2">
            @foreach(['M'=>'Masculino','F'=>'Femenino'] as $val => $label)
            <label class="d-flex align-items-center gap-1" style="font-size:13px;cursor:pointer;">
              <input type="radio" name="beneficiario_sexo" value="{{ $val }}" {{ old('beneficiario_sexo') === $val ? 'checked' : '' }} style="accent-color:var(--mk-primary);">
              {{ $label }}
            </label>
            @endforeach
          </div>
        </div>
        <div class="col-md-4">
          <label class="mk-label">Escolaridad</label>
          <input type="text" name="beneficiario_escolaridad" class="form-control" placeholder="Último grado" value="{{ old('beneficiario_escolaridad') }}">
        </div>
        <div class="col-md-4">
          <label class="mk-label">Ocupación</label>
          <input type="text" name="beneficiario_ocupacion" class="form-control" placeholder="Ocupación actual" value="{{ old('beneficiario_ocupacion') }}">
        </div>
        <div class="col-md-4">
          <label class="mk-label">Estado civil</label>
          <select name="beneficiario_estado_civil" class="form-select">
            <option value="">Selecciona</option>
            @foreach(['Soltero(a)','Casado(a)','Divorciado(a)','Viudo(a)','Unión libre'] as $ec)
            <option {{ old('beneficiario_estado_civil') === $ec ? 'selected' : '' }}>{{ $ec }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-12">
          <label class="mk-label">Dirección actual</label>
          <input type="text" name="beneficiario_direccion" class="form-control" placeholder="Calle, No. ext., No. int., Colonia, Municipio, C.P., Estado" value="{{ old('beneficiario_direccion') }}">
        </div>
        <div class="col-md-6">
          <label class="mk-label">Tel. fijo</label>
          <input type="tel" name="beneficiario_tel_fijo" class="form-control" placeholder="000-000-0000" value="{{ old('beneficiario_tel_fijo') }}">
        </div>
        <div class="col-md-6">
          <label class="mk-label">Celular</label>
          <input type="tel" name="beneficiario_celular" class="form-control" placeholder="000-000-0000" value="{{ old('beneficiario_celular') }}">
        </div>
      </div>

      {{-- Estructura familiar --}}
      <hr class="mk-divider">
      <label class="mk-label mb-2">Estructura familiar (personas que habitan en el domicilio)</label>
      <div class="table-responsive">
        <table class="table table-sm mk-table mb-0" id="estructura-familiar-table">
          <thead>
            <tr style="background:rgba(123,28,46,0.06);">
              <th style="font-size:11px;color:#6B5555;font-weight:500;">Nombre</th>
              <th style="font-size:11px;color:#6B5555;font-weight:500;">Parentesco</th>
              <th style="font-size:11px;color:#6B5555;font-weight:500;width:60px;">Edad</th>
              <th style="font-size:11px;color:#6B5555;font-weight:500;width:80px;">Sexo</th>
              <th style="font-size:11px;color:#6B5555;font-weight:500;">Edo. Civil</th>
              <th style="font-size:11px;color:#6B5555;font-weight:500;">Ocupación / Lugar</th>
              <th style="width:36px;"></th>
            </tr>
          </thead>
          <tbody id="estructura-familiar-body">
            @php $efRows = old('ef_nombre', ['','','']); @endphp
            @foreach($efRows as $i => $efNombre)
            <tr>
              <td><input type="text" name="ef_nombre[]" class="form-control form-control-sm" value="{{ $efNombre }}"></td>
              <td><input type="text" name="ef_parentesco[]" class="form-control form-control-sm" value="{{ old('ef_parentesco.'.$i) }}"></td>
              <td><input type="number" name="ef_edad[]" class="form-control form-control-sm" value="{{ old('ef_edad.'.$i) }}"></td>
              <td>
                <select name="ef_sexo[]" class="form-select form-select-sm">
                  <option value="">-</option>
                  <option value="M" {{ old('ef_sexo.'.$i) === 'M' ? 'selected' : '' }}>M</option>
                  <option value="F" {{ old('ef_sexo.'.$i) === 'F' ? 'selected' : '' }}>F</option>
                </select>
              </td>
              <td><input type="text" name="ef_edo_civil[]" class="form-control form-control-sm" value="{{ old('ef_edo_civil.'.$i) }}"></td>
              <td><input type="text" name="ef_ocupacion[]" class="form-control form-control-sm" value="{{ old('ef_ocupacion.'.$i) }}"></td>
              <td>
                <button type="button" class="btn btn-sm btn-ef-remove"
                  style="padding:2px 7px;border:none;background:rgba(123,28,46,0.08);color:var(--mk-primary);border-radius:4px;font-size:13px;"
                  title="Eliminar fila">×</button>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <button type="button" id="btn-add-ef" class="btn btn-outline-mk btn-sm mt-2" style="font-size:12px;">
        + Agregar integrante
      </button>
    </div>
  </div>

  {{-- ── II. INGRESO Y EGRESO FAMILIAR ──────────────────────────── --}}
  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>II. Ingreso y egreso familiar</div>
    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-3">
          <label class="mk-label">¿Cuenta con empleo actual?</label>
          <div class="d-flex gap-3 mt-2">
            @foreach(['si'=>'Sí','no'=>'No'] as $val => $label)
            <label class="d-flex align-items-center gap-1" style="font-size:13px;cursor:pointer;">
              <input type="radio" name="empleo_actual" value="{{ $val }}" {{ old('empleo_actual') === $val ? 'checked' : '' }} style="accent-color:var(--mk-primary);">
              {{ $label }}
            </label>
            @endforeach
          </div>
        </div>
        <div class="col-md-5">
          <label class="mk-label">Empresa en la que labora</label>
          <input type="text" name="empresa_labora" class="form-control" placeholder="Nombre de la empresa" value="{{ old('empresa_labora') }}">
        </div>
        <div class="col-md-4">
          <label class="mk-label">Antigüedad</label>
          <input type="text" name="antiguedad" class="form-control" placeholder="Ej. 2 años 3 meses" value="{{ old('antiguedad') }}">
        </div>
        <div class="col-md-4">
          <label class="mk-label">Puesto que ocupa</label>
          <input type="text" name="puesto_ocupa" class="form-control" placeholder="Cargo / puesto" value="{{ old('puesto_ocupa') }}">
        </div>
        <div class="col-md-4">
          <label class="mk-label">Horario de trabajo</label>
          <input type="text" name="horario_trabajo" class="form-control" placeholder="Ej. 9:00 - 18:00" value="{{ old('horario_trabajo') }}">
        </div>
        <div class="col-md-4">
          <label class="mk-label">No. de dependientes económicos</label>
          <input type="number" name="dependientes_economicos" class="form-control" placeholder="0" value="{{ old('dependientes_economicos', 0) }}">
        </div>
        <div class="col-md-6">
          <label class="mk-label">Ingreso mensual neto</label>
          <input type="text" name="ingreso_mensual" class="form-control" placeholder="$ 0.00" value="{{ old('ingreso_mensual') }}">
        </div>
        <div class="col-md-6">
          <label class="mk-label">Otros ingresos</label>
          <input type="text" name="otros_ingresos" class="form-control" placeholder="$ 0.00" value="{{ old('otros_ingresos') }}">
        </div>
      </div>

      {{-- Categoría ocupación --}}
      <hr class="mk-divider">
      <label class="mk-label mb-2">Categoría de ocupación</label>
      <div class="d-flex flex-wrap gap-2">
        @foreach(['0'=>'Desempleado','1'=>'Empleo Temporal / Obrero / Empleado','2'=>'Profesional','3'=>'Empresario'] as $val => $label)
        <label class="mk-chip-label">
          <input type="radio" name="ocupacion_categoria" value="{{ $val }}" {{ old('ocupacion_categoria') === $val ? 'checked' : '' }} hidden>
          <span class="mk-chip">{{ $val }} – {{ $label }}</span>
        </label>
        @endforeach
      </div>

      {{-- Cónyuge --}}
      <hr class="mk-divider">
      <label class="mk-label mb-2">Datos del cónyuge</label>
      <div class="row g-3">
        <div class="col-md-4">
          <label class="mk-label">Ocupación del cónyuge</label>
          <input type="text" name="conyuge_ocupacion" class="form-control" placeholder="Ocupación" value="{{ old('conyuge_ocupacion') }}">
        </div>
        <div class="col-md-4">
          <label class="mk-label">Empresa donde labora</label>
          <input type="text" name="conyuge_empresa" class="form-control" placeholder="Empresa" value="{{ old('conyuge_empresa') }}">
        </div>
        <div class="col-md-4">
          <label class="mk-label">Antigüedad</label>
          <input type="text" name="conyuge_antiguedad" class="form-control" placeholder="Ej. 1 año" value="{{ old('conyuge_antiguedad') }}">
        </div>
        <div class="col-md-6">
          <label class="mk-label">Ingreso mensual neto (cónyuge)</label>
          <input type="text" name="conyuge_ingreso" class="form-control" placeholder="$ 0.00" value="{{ old('conyuge_ingreso') }}">
        </div>
      </div>

      {{-- Otro miembro aporta --}}
      <hr class="mk-divider">
      <div class="row g-3">
        <div class="col-md-5">
          <label class="mk-label">¿Otro miembro aporta al ingreso familiar?</label>
          <div class="d-flex gap-3 mt-2">
            @foreach(['si'=>'Sí','no'=>'No'] as $val => $label)
            <label class="d-flex align-items-center gap-1" style="font-size:13px;cursor:pointer;">
              <input type="radio" name="otro_aporta" value="{{ $val }}" {{ old('otro_aporta') === $val ? 'checked' : '' }} style="accent-color:var(--mk-primary);">
              {{ $label }}
            </label>
            @endforeach
          </div>
        </div>
      </div>
      <div class="table-responsive mt-2">
        <table class="table table-sm mk-table mb-0">
          <thead>
            <tr style="background:rgba(123,28,46,0.06);">
              <th style="font-size:11px;color:#6B5555;font-weight:500;">Parentesco</th>
              <th style="font-size:11px;color:#6B5555;font-weight:500;">Cantidad mensual aportada</th>
            </tr>
          </thead>
          <tbody>
            @for($i = 0; $i < 4; $i++)
            <tr>
              <td><input type="text" name="aporte_parentesco[]" class="form-control form-control-sm" value="{{ old('aporte_parentesco.'.$i) }}"></td>
              <td><input type="text" name="aporte_cantidad[]" class="form-control form-control-sm" placeholder="$ 0.00" value="{{ old('aporte_cantidad.'.$i) }}"></td>
            </tr>
            @endfor
          </tbody>
        </table>
      </div>

      {{-- Ingresos y Egresos --}}
      <hr class="mk-divider">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="mk-label mb-2">Ingresos mensuales</label>
          <div class="table-responsive">
            <table class="table table-sm mk-table mb-0">
              <tbody>
                @foreach(['Solicitante','Esposo(a)','Hijos(as)','Otros'] as $ing)
                <tr>
                  <td style="font-size:12px;color:#6B5555;">{{ $ing }}</td>
                  <td><input type="text" name="ingreso_{{ \Str::slug($ing,'_') }}" class="form-control form-control-sm" placeholder="$ 0.00" value="{{ old('ingreso_'.\Str::slug($ing,'_')) }}"></td>
                </tr>
                @endforeach
                <tr style="background:rgba(123,28,46,0.04);">
                  <td style="font-size:12px;font-weight:600;color:var(--mk-primary);">TOTAL</td>
                  <td><input type="text" name="ingreso_total" class="form-control form-control-sm" placeholder="$ 0.00" value="{{ old('ingreso_total') }}"></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
        <div class="col-md-6">
          <label class="mk-label mb-2">Egresos mensuales</label>
          <div class="table-responsive">
            <table class="table table-sm mk-table mb-0">
              <tbody>
                @foreach(['Alimentación','Renta o Predio','Luz','Agua','Combustible','Transporte','Educación','Teléfono','Gastos médicos','Esparcimiento','Otros'] as $eg)
                <tr>
                  <td style="font-size:12px;color:#6B5555;">{{ $eg }}</td>
                  <td><input type="text" name="egreso_{{ \Str::slug($eg,'_') }}" class="form-control form-control-sm" placeholder="$ 0.00" value="{{ old('egreso_'.\Str::slug($eg,'_')) }}"></td>
                </tr>
                @endforeach
                <tr style="background:rgba(123,28,46,0.04);">
                  <td style="font-size:12px;font-weight:600;color:var(--mk-primary);">TOTAL</td>
                  <td><input type="text" name="egreso_total" class="form-control form-control-sm" placeholder="$ 0.00" value="{{ old('egreso_total') }}"></td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="d-flex gap-2 mt-2">
            <label class="mk-chip-label">
              <input type="radio" name="balance_tipo" value="deficit" {{ old('balance_tipo') === 'deficit' ? 'checked' : '' }} hidden>
              <span class="mk-chip" style="font-size:11px;">0 – Déficit</span>
            </label>
            <label class="mk-chip-label">
              <input type="radio" name="balance_tipo" value="superavit" {{ old('balance_tipo') === 'superavit' ? 'checked' : '' }} hidden>
              <span class="mk-chip" style="font-size:11px;">1 – Superávit</span>
            </label>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- ── TRANSPORTE ───────────────────────────────────────────────── --}}
  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>Transporte</div>
    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-3">
          <label class="mk-label">¿Cuenta con automóvil?</label>
          <div class="d-flex gap-3 mt-2">
            @foreach(['si'=>'Sí','no'=>'No'] as $val => $label)
            <label class="d-flex align-items-center gap-1" style="font-size:13px;cursor:pointer;">
              <input type="radio" name="tiene_auto" value="{{ $val }}" {{ old('tiene_auto') === $val ? 'checked' : '' }} style="accent-color:var(--mk-primary);">
              {{ $label }}
            </label>
            @endforeach
          </div>
        </div>
        <div class="col-md-3">
          <label class="mk-label">Cantidad</label>
          <input type="number" name="cantidad_autos" class="form-control" placeholder="0" value="{{ old('cantidad_autos', 0) }}">
        </div>
        <div class="col-md-6">
          <label class="mk-label">Categoría</label>
          <div class="d-flex flex-wrap gap-2 mt-1">
            @foreach(['0'=>'Ninguno','1'=>'1-2 autos','2'=>'Más de 2 autos'] as $val => $label)
            <label class="mk-chip-label">
              <input type="radio" name="auto_categoria" value="{{ $val }}" {{ old('auto_categoria') === $val ? 'checked' : '' }} hidden>
              <span class="mk-chip" style="font-size:11px;">{{ $val }} – {{ $label }}</span>
            </label>
            @endforeach
          </div>
        </div>
        @for($i = 1; $i <= 2; $i++)
        <div class="col-md-4">
          <label class="mk-label">Auto {{ $i }} – Marca</label>
          <input type="text" name="auto_marca_{{ $i }}" class="form-control" placeholder="Marca" value="{{ old('auto_marca_'.$i) }}">
        </div>
        <div class="col-md-4">
          <label class="mk-label">Modelo</label>
          <input type="text" name="auto_modelo_{{ $i }}" class="form-control" placeholder="Año / modelo" value="{{ old('auto_modelo_'.$i) }}">
        </div>
        <div class="col-md-4">
          <label class="mk-label">Propietario</label>
          <input type="text" name="auto_propietario_{{ $i }}" class="form-control" placeholder="Nombre propietario" value="{{ old('auto_propietario_'.$i) }}">
        </div>
        @endfor
      </div>
    </div>
  </div>

  {{-- ── III. SALUD Y ADICCIONES ────────────────────────────────── --}}
  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>III. Salud y adicciones</div>
    <div class="card-body">

      <label class="mk-label mb-2">Asistencia médica</label>
      <div class="row g-3">
        <div class="col-md-3">
          <label class="mk-label">ISSSTE</label>
          <input type="text" name="issste" class="form-control" placeholder="No. / observación" value="{{ old('issste') }}">
        </div>
        <div class="col-md-3">
          <label class="mk-label">IMSS</label>
          <input type="text" name="imss" class="form-control" placeholder="No. / observación" value="{{ old('imss') }}">
        </div>
        <div class="col-md-3">
          <label class="mk-label">Seguro Popular</label>
          <input type="text" name="seguro_popular" class="form-control" placeholder="No. / observación" value="{{ old('seguro_popular') }}">
        </div>
        <div class="col-md-3">
          <label class="mk-label">Consulta particular</label>
          <input type="text" name="consulta_particular" class="form-control" placeholder="Sí / No / Frecuencia" value="{{ old('consulta_particular') }}">
        </div>
        <div class="col-md-4">
          <label class="mk-label">Monto en consultas</label>
          <input type="text" name="monto_consultas" class="form-control" placeholder="$ 0.00" value="{{ old('monto_consultas') }}">
        </div>
        <div class="col-md-4">
          <label class="mk-label">Otros (médicos / servicios)</label>
          <input type="text" name="otros_salud" class="form-control" placeholder="Especificar" value="{{ old('otros_salud') }}">
        </div>
        <div class="col-md-4">
          <label class="mk-label">Miembros con asistencia médica</label>
          <input type="number" name="miembros_asistencia_medica" class="form-control" placeholder="0" value="{{ old('miembros_asistencia_medica', 0) }}">
        </div>
      </div>

      <hr class="mk-divider">
      <label class="mk-label mb-2">Adicciones (cantidad y frecuencia)</label>
      <div class="row g-3">
        <div class="col-md-6">
          <label class="mk-label">Alcoholismo</label>
          <input type="text" name="adiccion_alcoholismo" class="form-control" placeholder="Cantidad y frecuencia" value="{{ old('adiccion_alcoholismo') }}">
        </div>
        <div class="col-md-6">
          <label class="mk-label">TCA / Ludopatía</label>
          <input type="text" name="adiccion_tca_ludopatia" class="form-control" placeholder="Cantidad y frecuencia" value="{{ old('adiccion_tca_ludopatia') }}">
        </div>
        <div class="col-md-6">
          <label class="mk-label">Drogadicción</label>
          <input type="text" name="adiccion_drogadiccion" class="form-control" placeholder="Cantidad y frecuencia" value="{{ old('adiccion_drogadiccion') }}">
        </div>
        <div class="col-md-6">
          <label class="mk-label">Otros</label>
          <input type="text" name="adiccion_otros" class="form-control" placeholder="Cantidad y frecuencia" value="{{ old('adiccion_otros') }}">
        </div>
        <div class="col-12">
          <label class="mk-label">Relación familiar (descripción)</label>
          <textarea name="relacion_familiar" class="form-control" rows="2" placeholder="Describa la dinámica familiar...">{{ old('relacion_familiar') }}</textarea>
        </div>
      </div>
    </div>
  </div>

  {{-- ── IV. VIVIENDA ─────────────────────────────────────────────── --}}
  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>IV. Vivienda</div>
    <div class="card-body">

      <div class="row g-3">
        <div class="col-md-4">
          <label class="mk-label">Régimen de vivienda</label>
          <div class="d-flex flex-column gap-1 mt-1">
            @foreach(['0'=>'Sin vivienda / Familiar / Prestada / Rentada','1'=>'Propia','2'=>'Más de 1 vivienda'] as $val => $label)
            <label class="mk-chip-label">
              <input type="radio" name="regimen_vivienda_score" value="{{ $val }}" {{ old('regimen_vivienda_score') === $val ? 'checked' : '' }} hidden>
              <span class="mk-chip" style="font-size:11px;">{{ $val }} – {{ $label }}</span>
            </label>
            @endforeach
          </div>
        </div>
        <div class="col-md-4">
          <label class="mk-label">Tipo de vivienda</label>
          <div class="d-flex flex-column gap-1 mt-1">
            @foreach(['0'=>'Vecindad / Condominio / Interés Social / Casa habitación','1'=>'Residencial M.','2'=>'Residencial A.'] as $val => $label)
            <label class="mk-chip-label">
              <input type="radio" name="tipo_vivienda" value="{{ $val }}" {{ old('tipo_vivienda') === $val ? 'checked' : '' }} hidden>
              <span class="mk-chip" style="font-size:11px;">{{ $val }} – {{ $label }}</span>
            </label>
            @endforeach
          </div>
        </div>
        <div class="col-md-4">
          <label class="mk-label">Espacio (habitaciones)</label>
          <div class="d-flex flex-column gap-1 mt-1">
            @foreach(['0'=>'1 solo cuarto / 2 dormitorios','1'=>'3-4 dormitorios','2'=>'Más de 4'] as $val => $label)
            <label class="mk-chip-label">
              <input type="radio" name="espacio_habitaciones" value="{{ $val }}" {{ old('espacio_habitaciones') === $val ? 'checked' : '' }} hidden>
              <span class="mk-chip" style="font-size:11px;">{{ $val }} – {{ $label }}</span>
            </label>
            @endforeach
          </div>
        </div>
      </div>

      <hr class="mk-divider">
      <label class="mk-label mb-2">Características de la vivienda</label>
      <div class="d-flex flex-wrap gap-2 mb-3">
        @foreach(['Sala','Comedor','Cocina','Jardín'] as $carac)
        <label class="mk-chip-label">
          <input type="checkbox" name="caracteristicas_vivienda[]" value="{{ $carac }}"
            {{ in_array($carac, old('caracteristicas_vivienda', [])) ? 'checked' : '' }} hidden>
          <span class="mk-chip">{{ $carac }}</span>
        </label>
        @endforeach
      </div>
      <div class="row g-3">
        <div class="col-md-4">
          <label class="mk-label">Baños</label>
          <div class="d-flex flex-wrap gap-2">
            @foreach(['1','2','3','4','Otro'] as $b)
            <label class="mk-chip-label">
              <input type="radio" name="banos" value="{{ $b }}" {{ old('banos') === $b ? 'checked' : '' }} hidden>
              <span class="mk-chip" style="font-size:11px;">{{ $b }}</span>
            </label>
            @endforeach
          </div>
        </div>
        <div class="col-md-8">
          <label class="mk-label">Otros espacios</label>
          <input type="text" name="otros_espacios" class="form-control" placeholder="Especificar otros espacios" value="{{ old('otros_espacios') }}">
        </div>
      </div>

      <hr class="mk-divider">
      <label class="mk-label mb-2">Material de construcción</label>
      <div class="row g-3">
        <div class="col-md-4">
          <label class="mk-label">Piso</label>
          <div class="d-flex flex-column gap-1">
            @foreach(['0'=>'Tierra','1'=>'Concreto / Mosaico / Vitropiso','2'=>'Otros'] as $val => $label)
            <label class="mk-chip-label">
              <input type="radio" name="material_piso" value="{{ $val }}" {{ old('material_piso') === $val ? 'checked' : '' }} hidden>
              <span class="mk-chip" style="font-size:11px;">{{ $val }} – {{ $label }}</span>
            </label>
            @endforeach
          </div>
        </div>
        <div class="col-md-4">
          <label class="mk-label">Muros</label>
          <div class="d-flex flex-column gap-1">
            @foreach(['0'=>'Adobe / Tabique','1'=>'Concreto','2'=>'Otros'] as $val => $label)
            <label class="mk-chip-label">
              <input type="radio" name="material_muros" value="{{ $val }}" {{ old('material_muros') === $val ? 'checked' : '' }} hidden>
              <span class="mk-chip" style="font-size:11px;">{{ $val }} – {{ $label }}</span>
            </label>
            @endforeach
          </div>
        </div>
        <div class="col-md-4">
          <label class="mk-label">Techo</label>
          <div class="d-flex flex-column gap-1">
            @foreach(['0'=>'Lámina / Cartón / Asbesto','1'=>'Concreto','2'=>'Otros'] as $val => $label)
            <label class="mk-chip-label">
              <input type="radio" name="material_techo" value="{{ $val }}" {{ old('material_techo') === $val ? 'checked' : '' }} hidden>
              <span class="mk-chip" style="font-size:11px;">{{ $val }} – {{ $label }}</span>
            </label>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- ── V. ALIMENTACIÓN ─────────────────────────────────────────── --}}
  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>V. Alimentación</div>
    <div class="card-body">
      <label class="mk-label mb-2">Frecuencia de consumo por tipo de alimento</label>
      <div class="table-responsive">
        <table class="table table-sm mk-table mb-0">
          <thead>
            <tr style="background:rgba(123,28,46,0.06);">
              <th style="font-size:11px;color:#6B5555;font-weight:500;min-width:130px;">Tipo de alimento</th>
              @foreach(['Diario','C/ tercer día','1 vez a la semana','1 vez al mes','Ocasionalmente'] as $freq)
              <th style="font-size:11px;color:#6B5555;font-weight:500;text-align:center;">{{ $freq }}</th>
              @endforeach
            </tr>
          </thead>
          <tbody>
            @foreach(['Carne de res','Carne de pollo','Carne de cerdo','Pescado','Leche','Cereales','Huevo','Frutas','Verduras','Leguminosas (Frijol, lentejas, etc.)'] as $alimento)
            @php $slug = \Str::slug($alimento, '_'); @endphp
            <tr>
              <td style="font-size:12px;color:#6B5555;">{{ $alimento }}</td>
              @foreach(['diario','tercer_dia','semanal','mensual','ocasional'] as $freq_key)
              <td style="text-align:center;">
                <input type="radio" name="alimento_{{ $slug }}" value="{{ $freq_key }}"
                  {{ old("alimento_{$slug}") === $freq_key ? 'checked' : '' }}
                  style="accent-color:var(--mk-primary);width:16px;height:16px;">
              </td>
              @endforeach
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>

  {{-- ── REFERENCIAS PERSONALES ───────────────────────────────────── --}}
  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>Referencias personales</div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-sm mk-table mb-0">
          <thead>
            <tr style="background:rgba(123,28,46,0.06);">
              <th style="font-size:11px;color:#6B5555;font-weight:500;">Nombre</th>
              <th style="font-size:11px;color:#6B5555;font-weight:500;">Teléfono</th>
              <th style="font-size:11px;color:#6B5555;font-weight:500;">Relación</th>
              <th style="font-size:11px;color:#6B5555;font-weight:500;">Tiempo de conocerse</th>
            </tr>
          </thead>
          <tbody>
            @for($i = 0; $i < 3; $i++)
            <tr>
              <td><input type="text" name="ref_nombre[]" class="form-control form-control-sm" value="{{ old('ref_nombre.'.$i) }}"></td>
              <td><input type="tel" name="ref_telefono[]" class="form-control form-control-sm" placeholder="000-000-0000" value="{{ old('ref_telefono.'.$i) }}"></td>
              <td><input type="text" name="ref_relacion[]" class="form-control form-control-sm" value="{{ old('ref_relacion.'.$i) }}"></td>
              <td><input type="text" name="ref_tiempo[]" class="form-control form-control-sm" placeholder="Ej. 5 años" value="{{ old('ref_tiempo.'.$i) }}"></td>
            </tr>
            @endfor
          </tbody>
        </table>
      </div>
    </div>
  </div>

  {{-- ── VI. DIAGNÓSTICO ─────────────────────────────────────────── --}}
  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>VI. Diagnóstico</div>
    <div class="card-body">
      <textarea name="diagnostico_observaciones" class="form-control" rows="5"
        placeholder="Diagnóstico socioeconómico...">{{ old('diagnostico_observaciones') }}</textarea>
    </div>
  </div>

  {{-- ── VII. OBSERVACIONES DEL TRABAJADOR SOCIAL ───────────────── --}}
  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>VII. Observaciones del trabajador social</div>
    <div class="card-body">
      <textarea name="observaciones_trabajador_social" class="form-control" rows="5"
        placeholder="Observaciones del trabajador social...">{{ old('observaciones_trabajador_social') }}</textarea>
    </div>
  </div>

  {{-- ── VIII. OBSERVACIONES DE LA VISITA DOMICILIARIA ──────────── --}}
  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>VIII. Observaciones de la visita domiciliaria</div>
    <div class="card-body">
      <textarea name="observaciones_visita" class="form-control" rows="5"
        placeholder="Observaciones de la visita domiciliaria...">{{ old('observaciones_visita') }}</textarea>
      <p class="mt-2 mb-0" style="font-size:11px;color:#999;font-style:italic;">
        Nota: El proporcionar información falsa es motivo suficiente para anular el trámite. Marakame se reserva el derecho de investigar la veracidad de lo antes declarado.
      </p>
    </div>
  </div>

  {{-- ── Firmas ───────────────────────────────────────────────────── --}}
  <div class="content-card mb-3">
    <div class="mk-section-header"><span class="mk-dot"></span>Firmas</div>
    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="mk-label">Nombre y firma del solicitante</label>
          <input type="text" name="firma_solicitante_nombre" class="form-control" placeholder="Nombre completo" value="{{ old('firma_solicitante_nombre') }}">
          <div style="margin-top:8px;border-bottom:1px solid rgba(123,28,46,0.3);height:48px;background:rgba(123,28,46,0.02);border-radius:4px 4px 0 0;"></div>
          <p style="font-size:10px;color:#999;text-align:center;margin-top:4px;">Firma del Solicitante</p>
        </div>
        <div class="col-md-6">
          <label class="mk-label">Nombre y firma del trabajador social</label>
          <input type="text" name="firma_ts_nombre" class="form-control" placeholder="Nombre completo" value="{{ old('firma_ts_nombre') }}">
          <div style="margin-top:8px;border-bottom:1px solid rgba(123,28,46,0.3);height:48px;background:rgba(123,28,46,0.02);border-radius:4px 4px 0 0;"></div>
          <p style="font-size:10px;color:#999;text-align:center;margin-top:4px;">Firma del Trabajador Social</p>
        </div>
      </div>
    </div>
  </div>

  <div class="d-flex justify-content-end gap-2">
    <button type="button" class="btn btn-outline-mk btn-prev" data-prev="s4">← Anterior</button>
    <button type="submit" class="btn btn-primary-mk">
      <i class="fas fa-save me-2"></i>Guardar registro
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
  /* Chips */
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
  /* Focus en inputs */
  .form-control:focus,
  .form-select:focus {
    border-color: var(--mk-primary) !important;
    box-shadow: 0 0 0 3px rgba(123,28,46,0.12) !important;
  }
  /* Step nav activo */
  .step-btn.active {
    background: var(--mk-primary) !important;
    color: #fff !important;
    font-weight: 500 !important;
  }
  /* Tablas */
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

  // ── Navegación entre pasos ──────────────────────────────────
  function showSection(id) {
    document.querySelectorAll('.form-section').forEach(s => s.classList.add('d-none'));
    document.querySelectorAll('.step-btn').forEach(b => {
      b.classList.remove('active');
      b.style.background = '#fff';
      b.style.color = '#6B5555';
      b.style.fontWeight = '400';
    });
    document.getElementById(id).classList.remove('d-none');
    const btn = document.querySelector(`.step-btn[data-target="${id}"]`);
    if (btn) {
      btn.classList.add('active');
      btn.style.background = 'var(--mk-primary)';
      btn.style.color = '#fff';
      btn.style.fontWeight = '500';
    }
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  document.querySelectorAll('.btn-next').forEach(btn => {
    btn.addEventListener('click', () => showSection(btn.dataset.next));
  });
  document.querySelectorAll('.btn-prev').forEach(btn => {
    btn.addEventListener('click', () => showSection(btn.dataset.prev));
  });
  document.querySelectorAll('.step-btn').forEach(btn => {
    btn.addEventListener('click', () => showSection(btn.dataset.target));
  });

  // ── Estructura familiar – agregar fila ──────────────────────
  document.getElementById('btn-add-ef')?.addEventListener('click', function () {
    const tbody = document.getElementById('estructura-familiar-body');
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td><input type="text" name="ef_nombre[]" class="form-control form-control-sm"></td>
      <td><input type="text" name="ef_parentesco[]" class="form-control form-control-sm"></td>
      <td><input type="number" name="ef_edad[]" class="form-control form-control-sm"></td>
      <td>
        <select name="ef_sexo[]" class="form-select form-select-sm">
          <option value="">-</option>
          <option value="M">M</option>
          <option value="F">F</option>
        </select>
      </td>
      <td><input type="text" name="ef_edo_civil[]" class="form-control form-control-sm"></td>
      <td><input type="text" name="ef_ocupacion[]" class="form-control form-control-sm"></td>
      <td><button type="button" class="btn btn-sm btn-ef-remove"
        style="padding:2px 7px;border:none;background:rgba(123,28,46,0.08);color:var(--mk-primary);border-radius:4px;font-size:13px;"
        title="Eliminar">×</button></td>
    `;
    tbody.appendChild(tr);
    tr.querySelector('.btn-ef-remove').addEventListener('click', () => tr.remove());
  });

  // Eliminar filas existentes
  document.querySelectorAll('.btn-ef-remove').forEach(btn => {
    btn.addEventListener('click', () => btn.closest('tr').remove());
  });

});

// ── Preview de foto ─────────────────────────────────────────
function previewFoto(input, previewId, textId) {
  const file = input.files[0];
  if (!file) return;
  const reader = new FileReader();
  reader.onload = e => {
    const img = document.getElementById(previewId);
    const txt = document.getElementById(textId);
    img.src = e.target.result;
    img.style.display = 'block';
    if (txt) txt.style.display = 'none';
  };
  reader.readAsDataURL(file);
}
</script>
@endpush