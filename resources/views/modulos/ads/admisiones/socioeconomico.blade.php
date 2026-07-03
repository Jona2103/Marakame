@extends('layouts.clinical')
@section('title', 'Estudio Socioeconómico')
@section('page-title', 'Ingresos y Egresos')

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Estudio Socioeconómico</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item"><a href="{{ route('ADS.Admisiones.index') }}">Admisiones</a></li>
          <li class="breadcrumb-item active">Socioeconómico — Folio {{ $llamada->folio }}</li>
        </ol>
      </nav>
    </div>
    <span class="badge" style="background:var(--mk-light);color:var(--mk-primary);padding:6px 14px;border-radius:20px;font-size:12px;font-weight:500;">
      Folio {{ $llamada->folio }}
    </span>
  </div>
</div>

@if($errors->any())
<div class="alert alert-danger mb-3">
  <ul class="mb-0">
    @foreach($errors->all() as $error)
      <li>{{ $error }}</li>
    @endforeach
  </ul>
</div>
@endif

@php
  $editMode = $editMode ?? false;
  $se       = $socioeconomico ?? null;
  $dbFamilia = $familia ?? collect();
  $dbVehiculos = $vehiculos ?? collect();
  $dbReferencias = $referencias ?? collect();
  $dbAlimentacion = $alimentacion ?? collect(); // keyed by tipo_alimento
  $dbAdicciones = $se ? (json_decode($se->adicciones_detalle ?? '[]', true) ?? []) : [];
  $dbIngresos   = $se ? (json_decode($se->ingresos_detalle ?? '{}', true) ?? []) : [];
  $dbEgresos    = $se ? (json_decode($se->egresos_detalle ?? '{}', true) ?? []) : [];
  $dbCaracteristicas = $se ? (json_decode($se->caracteristicas_vivienda ?? '[]', true) ?? []) : [];
@endphp

<form method="POST"
      action="{{ $editMode ? route('ADS.Admisiones.socioeconomico.actualizar', $llamada->id_llamada) : route('ADS.Admisiones.socioeconomico.store', $llamada->id_llamada) }}"
      id="se-form"
      enctype="multipart/form-data">
@csrf
@if($editMode) @method('PUT') @endif

{{-- ── I. DATOS GENERALES DEL SOLICITANTE ──────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>I. Datos generales del solicitante</div>
  <div class="card-body">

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
            <label class="mk-label">Fecha de aplicación del estudio socioeconómico</label>
            <input type="date" name="se_fecha" class="form-control"
              @if(!$editMode) min="{{ date('Y-m-d') }}" max="{{ date('Y-m-d') }}" @endif
              value="{{ old('se_fecha', $se->se_fecha ?? date('Y-m-d')) }}">
          </div>
          <div class="col-md-8">
            <label class="mk-label">Nombre completo (Ap. Paterno · Ap. Materno · Nombre(s))</label>
            <input type="text" name="se_nombre_completo" class="form-control"
              placeholder="Apellido Paterno   Apellido Materno   Nombre(s)"
              value="{{ old('se_nombre_completo', $personaSolicitante->nombre ?? '') }}">
          </div>
          <div class="col-md-4">
            <label class="mk-label">Fecha de nacimiento</label>
            <input type="date" name="fecha_nacimiento" id="solicitante_fecha_nac" class="form-control"
              min="{{ \Carbon\Carbon::now()->subYears(120)->format('Y-m-d') }}"
              max="{{ \Carbon\Carbon::now()->subYears(18)->format('Y-m-d') }}"
              value="{{ old('fecha_nacimiento', $personaSolicitante->fecha_nac ?? '') }}">
            <div id="solicitante_edad_error" style="font-size:11px;color:#dc3545;margin-top:3px;display:none;">
              El solicitante debe ser mayor de 18 años.
            </div>
          </div>
          <div class="col-md-2">
            <label class="mk-label">Ciudad de nacimiento</label>
            <input type="text" name="lugar_nacimiento_ciudad" class="form-control" placeholder="Ciudad"
              value="{{ old('lugar_nacimiento_ciudad', $personaSolicitante->lugar_nacimiento_ciudad ?? '') }}">
          </div>
          <div class="col-md-2">
            <label class="mk-label">Estado de nacimiento</label>
            <input type="text" name="lugar_nacimiento_estado" class="form-control" placeholder="Estado"
              value="{{ old('lugar_nacimiento_estado', $personaSolicitante->lugar_nacimiento_estado ?? '') }}">
          </div>
          <div class="col-md-1">
            <label class="mk-label">Edad</label>
            <input type="number" name="se_edad" id="se_edad" class="form-control" placeholder="0" min="18" max="120"
              value="{{ old('se_edad', $personaSolicitante->edad ?? '') }}"
              readonly style="background:#f5f5f5;cursor:not-allowed;">
          </div>
          <div class="col-md-3">
            <label class="mk-label">Sexo</label>
            <div class="d-flex gap-3 mt-2">
              @foreach(['M'=>'Masculino','F'=>'Femenino'] as $val => $label)
              <label class="d-flex align-items-center gap-1" style="font-size:13px;cursor:pointer;">
                <input type="radio" name="sexo" value="{{ $val }}"
                  {{ (old('sexo', $personaSolicitante->sexo ?? '') === $val) ? 'checked' : '' }}
                  style="accent-color:var(--mk-primary);">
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
        <select name="escolaridad_se" class="form-select">
          <option value="">-- Seleccionar --</option>
          @foreach(['No estudió', 'Nivel básico', 'Medio superior', 'Superior'] as $esc)
            <option value="{{ $esc }}" {{ old('escolaridad_se', $personaSolicitante->escolaridad ?? '') === $esc ? 'selected' : '' }}>{{ $esc }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-4">
        <label class="mk-label">Ocupación</label>
        <input type="text" name="ocupacion_se" class="form-control" placeholder="Ocupación actual"
          value="{{ old('ocupacion_se', $personaSolicitante->ocupacion ?? '') }}">
      </div>
      <div class="col-md-4">
        <label class="mk-label">Estado civil</label>
        <select name="estado_civil_se" class="form-select">
          <option value="">Selecciona</option>
          @foreach(['Soltero(a)','Casado(a)','Divorciado(a)','Viudo(a)','Unión libre'] as $ec)
          <option {{ (old('estado_civil_se', $personaSolicitante->estado_civil ?? '') === $ec) ? 'selected' : '' }}>{{ $ec }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-12">
        <label class="mk-label">Dirección actual (calle, No. ext., No. int.)</label>
        <input type="text" name="direccion_calle" class="form-control"
          placeholder="Calle 000, No. ext. 00, No. int. 00"
          value="{{ old('direccion_calle', $personaSolicitante->direccion ?? '') }}">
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
        <input type="text" name="cp" class="form-control only-digits"
          placeholder="5 dígitos"
          pattern="[0-9]{5}"
          maxlength="5"
          inputmode="numeric"
          value="{{ old('cp', $personaSolicitante->cp ?? '') }}">
      </div>
      <div class="col-md-2">
        <label class="mk-label">Ciudad</label>
        <input type="text" name="ciudad_se" class="form-control"
          value="{{ old('ciudad_se', $personaSolicitante->ciudad ?? '') }}">
      </div>
      <div class="col-md-2">
        <label class="mk-label">Estado</label>
        <input type="text" name="estado_se" class="form-control"
          value="{{ old('estado_se', $personaSolicitante->estado ?? '') }}">
      </div>
      <div class="col-md-4">
        <label class="mk-label">Tel. fijo</label>
        <input type="tel" name="tel_fijo" class="form-control only-digits"
          placeholder="10 dígitos"
          pattern="[0-9]{10}"
          maxlength="10"
          inputmode="numeric"
          value="{{ old('tel_fijo', $personaSolicitante->tel_casa ?? '') }}">
      </div>
      <div class="col-md-4">
        <label class="mk-label">Celular</label>
        <input type="tel" name="celular_se" class="form-control only-digits"
          placeholder="10 dígitos"
          pattern="[0-9]{10}"
          maxlength="10"
          inputmode="numeric"
          value="{{ old('celular_se', $personaSolicitante->celular ?? '') }}">
      </div>
      <div class="col-md-6">
        <label class="mk-label">¿Cuenta con tarjeta? (crédito, débito, ahorro)</label>
        <input type="text" name="tarjeta" class="form-control"
          placeholder="Especificar tipo(s)" value="{{ old('tarjeta', $se->tarjeta ?? '') }}">
      </div>
      <div class="col-12">
        <label class="mk-label">Referencias del domicilio</label>
        <textarea name="referencias_solicitante" class="form-control" rows="3"
          placeholder="Ej. A dos cuadras del parque central, frente a la tienda OXXO, entre calle Juárez y calle Morelos...">{{ old('referencias_solicitante', $se->referencias_solicitante ?? '') }}</textarea>
      </div>
    </div>
  </div>
</div>

{{-- ── DATOS GENERALES DEL BENEFICIARIO ─────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Datos generales del beneficiario</div>
  <div class="card-body">
    <div class="row g-3">
      <div class="col-md-8">
        <label class="mk-label">Nombre completo (Ap. Paterno · Ap. Materno · Nombre(s))</label>
        <input type="text" name="beneficiario_nombre" class="form-control"
          placeholder="Apellido Paterno   Apellido Materno   Nombre(s)"
          value="{{ old('beneficiario_nombre', $personaAspirante->nombre ?? '') }}">
      </div>
      <div class="col-md-4">
        <label class="mk-label">Fecha de nacimiento</label>
        @php
          $maxFechaNac = \Carbon\Carbon::now()->subYears(14)->format('Y-m-d');
          $minFechaNac = \Carbon\Carbon::now()->subYears(120)->format('Y-m-d');
        @endphp
        <input type="date" name="beneficiario_fecha_nac" id="beneficiario_fecha_nac" class="form-control"
          min="{{ $minFechaNac }}"
          max="{{ $maxFechaNac }}"
          value="{{ old('beneficiario_fecha_nac', $personaAspirante->fecha_nac ?? '') }}">
        <div id="beneficiario_edad_error" style="font-size:11px;color:#dc3545;margin-top:3px;display:none;">
          El beneficiario debe ser mayor de 14 años.
        </div>
      </div>
      <div class="col-md-2">
        <label class="mk-label">Ciudad de nacimiento</label>
        <input type="text" name="beneficiario_lugar_nac_ciudad" class="form-control"
          placeholder="Ciudad"
          value="{{ old('beneficiario_lugar_nac_ciudad', $personaAspirante->lugar_nacimiento_ciudad ?? '') }}">
      </div>
      <div class="col-md-2">
        <label class="mk-label">Estado de nacimiento</label>
        <input type="text" name="beneficiario_lugar_nac_estado" class="form-control"
          placeholder="Estado"
          value="{{ old('beneficiario_lugar_nac_estado', $personaAspirante->lugar_nacimiento_estado ?? '') }}">
      </div>
      <div class="col-md-1">
        <label class="mk-label">Edad</label>
        <input type="number" name="beneficiario_edad" class="form-control" placeholder="0" min="14" max="120"
          value="{{ old('beneficiario_edad', $personaAspirante->edad ?? '') }}"
          readonly style="background:#f5f5f5;cursor:not-allowed;">
      </div>
      <div class="col-md-3">
        <label class="mk-label">Sexo</label>
        <div class="d-flex gap-3 mt-2">
          @foreach(['M'=>'Masculino','F'=>'Femenino'] as $val => $label)
          <label class="d-flex align-items-center gap-1" style="font-size:13px;cursor:pointer;">
            <input type="radio" name="beneficiario_sexo" value="{{ $val }}"
              {{ (old('beneficiario_sexo', $personaAspirante->sexo ?? '') === $val) ? 'checked' : '' }}
              style="accent-color:var(--mk-primary);">
            {{ $label }}
          </label>
          @endforeach
        </div>
      </div>
      <div class="col-md-4">
        <label class="mk-label">Escolaridad</label>
        <select name="beneficiario_escolaridad" class="form-select">
          <option value="">-- Seleccionar --</option>
          @foreach(['No estudió', 'Nivel básico', 'Medio superior', 'Superior'] as $esc)
            <option value="{{ $esc }}" {{ old('beneficiario_escolaridad', $personaAspirante->escolaridad ?? '') === $esc ? 'selected' : '' }}>{{ $esc }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-4">
        <label class="mk-label">Ocupación</label>
        <input type="text" name="beneficiario_ocupacion" class="form-control" placeholder="Ocupación actual"
          value="{{ old('beneficiario_ocupacion', $personaAspirante->ocupacion ?? '') }}">
      </div>
      <div class="col-md-4">
        <label class="mk-label">Estado civil</label>
        <select name="beneficiario_estado_civil" class="form-select">
          <option value="">Selecciona</option>
          @foreach(['Soltero(a)','Casado(a)','Divorciado(a)','Viudo(a)','Unión libre'] as $ec)
          <option {{ (old('beneficiario_estado_civil', $personaAspirante->estado_civil ?? '') === $ec) ? 'selected' : '' }}>{{ $ec }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-12">
        <label class="mk-label">Dirección actual</label>
        <input type="text" name="beneficiario_direccion" class="form-control"
          placeholder="Calle, No. ext., No. int., Colonia, Municipio, C.P., Estado"
          value="{{ old('beneficiario_direccion', $personaAspirante->direccion ?? '') }}">
      </div>
      <div class="col-md-6">
        <label class="mk-label">Tel. fijo</label>
        <input type="tel" name="beneficiario_tel_fijo" class="form-control only-digits"
          placeholder="10 dígitos"
          pattern="[0-9]{10}"
          maxlength="10"
          inputmode="numeric"
          value="{{ old('beneficiario_tel_fijo', $personaAspirante->tel_contacto ?? '') }}">
      </div>
      <div class="col-md-6">
        <label class="mk-label">Celular</label>
        <input type="tel" name="beneficiario_celular" class="form-control only-digits"
          placeholder="10 dígitos"
          pattern="[0-9]{10}"
          maxlength="10"
          inputmode="numeric"
          value="{{ old('beneficiario_celular', $personaAspirante->celular ?? '') }}">
      </div>
    </div>

    {{-- Estructura familiar --}}
    <hr class="mk-divider">
    <label class="mk-label mb-2">Estructura familiar (personas que habitan en el domicilio)</label>
    <div style="overflow: visible; width: 100%;">
      <table class="table table-sm mk-table mb-0" id="estructura-familiar-table" style="width:100%;">
        <thead>
          <tr style="background:rgba(123,28,46,0.06);">
            <th style="font-size:11px;color:#6B5555;font-weight:500;">Nombre</th>
            <th style="font-size:11px;color:#6B5555;font-weight:500;">Parentesco</th>
            <th style="font-size:11px;color:#6B5555;font-weight:500;width:90px;">Edad</th>
            <th style="font-size:11px;color:#6B5555;font-weight:500;width:110px;">Sexo</th>
            <th style="font-size:11px;color:#6B5555;font-weight:500;">Edo. Civil</th>
            <th style="font-size:11px;color:#6B5555;font-weight:500;">Ocupación / Lugar</th>
            <th style="width:36px;"></th>
          </tr>
        </thead>
        <tbody id="estructura-familiar-body">
          @php
            if(old('ef_nombre')) {
              $efRows = collect(old('ef_nombre'))->map(fn($n,$i) => [
                'nombre'=>$n, 'parentesco'=>old('ef_parentesco.'.$i,''), 'edad'=>old('ef_edad.'.$i,''),
                'sexo'=>old('ef_sexo.'.$i,'M'), 'estado_civil'=>old('ef_edo_civil.'.$i,''), 'ocupacion'=>old('ef_ocupacion.'.$i,''),
              ])->values();
            } elseif($dbFamilia->isNotEmpty()) {
              $efRows = $dbFamilia->map(fn($f) => [
                'nombre'=>$f->nombre, 'parentesco'=>$f->parentesco, 'edad'=>$f->edad,
                'sexo'=>$f->sexo, 'estado_civil'=>$f->estado_civil, 'ocupacion'=>$f->ocupacion,
              ]);
            } else {
              $efRows = collect([['nombre'=>'','parentesco'=>'','edad'=>'','sexo'=>'M','estado_civil'=>'','ocupacion'=>''],
                                 ['nombre'=>'','parentesco'=>'','edad'=>'','sexo'=>'M','estado_civil'=>'','ocupacion'=>''],
                                 ['nombre'=>'','parentesco'=>'','edad'=>'','sexo'=>'M','estado_civil'=>'','ocupacion'=>'']]);
            }
          @endphp
          @foreach($efRows as $i => $ef)
          <tr>
            <td><input type="text" name="ef_nombre[]" class="form-control form-control-sm" value="{{ $ef['nombre'] ?? '' }}"></td>
            <td><input type="text" name="ef_parentesco[]" class="form-control form-control-sm" value="{{ $ef['parentesco'] ?? '' }}"></td>
            <td><input type="number" name="ef_edad[]" class="form-control form-control-sm" min="0" max="120" style="min-width:70px;" value="{{ $ef['edad'] ?? '' }}"></td>
            <td>
              <select name="ef_sexo[]" class="form-select form-select-sm">
                <option value="">-</option>
                <option value="M" {{ ($ef['sexo'] ?? 'M') === 'M' ? 'selected' : '' }}>M</option>
                <option value="F" {{ ($ef['sexo'] ?? 'M') === 'F' ? 'selected' : '' }}>F</option>
              </select>
            </td>
            <td>
              <select name="ef_edo_civil[]" class="form-select form-select-sm">
                <option value="">—</option>
                @foreach(['Soltero(a)','Casado(a)','Divorciado(a)','Viudo(a)','Unión libre'] as $ec)
                <option value="{{ $ec }}" {{ ($ef['estado_civil'] ?? '') === $ec ? 'selected' : '' }}>{{ $ec }}</option>
                @endforeach
              </select>
            </td>
            <td><input type="text" name="ef_ocupacion[]" class="form-control form-control-sm" value="{{ $ef['ocupacion'] ?? '' }}"></td>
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

{{-- ── II. INGRESO Y EGRESO FAMILIAR ────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>II. Ingreso y egreso familiar</div>
  <div class="card-body">
    <div class="row g-3">
      <div class="col-md-3">
        <label class="mk-label">¿Cuenta con empleo actual?</label>
        <div class="d-flex gap-3 mt-2">
          @foreach(['si'=>'Sí','no'=>'No'] as $val => $label)
          <label class="d-flex align-items-center gap-1" style="font-size:13px;cursor:pointer;">
            <input type="radio" name="empleo_actual" value="{{ $val }}"
              {{ old('empleo_actual', $se->empleo_actual ?? '') === $val ? 'checked' : '' }}
              style="accent-color:var(--mk-primary);">
            {{ $label }}
          </label>
          @endforeach
        </div>
      </div>
      <div class="col-md-5">
        <label class="mk-label">Empresa en la que labora</label>
        <input type="text" name="empresa_labora" id="empresa-labora" class="form-control"
          placeholder="Nombre de la empresa" value="{{ old('empresa_labora', $se->empresa_labora ?? '') }}">
      </div>
      <div class="col-md-4">
        <label class="mk-label">Antigüedad</label>
        @php
          $antRaw = old('antiguedad', $se->antiguedad ?? '');
          preg_match('/^(\d+)\s*(años?|meses?)/i', trim($antRaw), $antMatch);
          $antCantidad = $antMatch[1] ?? '';
          $antUnidad   = isset($antMatch[2]) ? (preg_match('/^mes/i', $antMatch[2]) ? 'meses' : 'años') : '';
        @endphp
        <div class="d-flex gap-2">
          <input type="number" name="antiguedad_cantidad" id="antiguedad-cantidad" class="form-control"
            placeholder="0" min="0" max="999" style="width:75px;flex-shrink:0;"
            value="{{ $antCantidad }}">
          <select name="antiguedad_unidad" id="antiguedad-unidad" class="form-select">
            <option value="">--</option>
            <option value="meses" {{ $antUnidad === 'meses' ? 'selected' : '' }}>Meses</option>
            <option value="años"  {{ $antUnidad === 'años'  ? 'selected' : '' }}>Años</option>
          </select>
        </div>
      </div>
      <div class="col-md-4">
        <label class="mk-label">Puesto que ocupa</label>
        <input type="text" name="puesto_ocupa" id="puesto-ocupa" class="form-control"
          placeholder="Cargo / puesto" value="{{ old('puesto_ocupa', $se->puesto_ocupa ?? '') }}">
      </div>
      <div class="col-md-4">
        <label class="mk-label">Horario de trabajo</label>
        <input type="text" name="horario_trabajo" id="horario-trabajo" class="form-control"
          placeholder="Ej. 9:00 - 18:00" value="{{ old('horario_trabajo', $se->horario_trabajo ?? '') }}">
      </div>
      <div class="col-md-4">
        <label class="mk-label">No. de dependientes económicos</label>
        <input type="number" name="dependientes_economicos" class="form-control"
          placeholder="0" value="{{ old('dependientes_economicos', $se->dependientes_economicos ?? 0) }}">
      </div>
      <div class="col-md-6">
        <label class="mk-label">Ingreso mensual neto</label>
        <input type="text" name="ingreso_mensual" class="form-control"
          placeholder="$ 0.00" value="{{ old('ingreso_mensual', $se->ingreso_mensual ?? '') }}">
      </div>
      <div class="col-md-6">
        <label class="mk-label">Otros ingresos</label>
        <input type="text" name="otros_ingresos" class="form-control"
          placeholder="$ 0.00" value="{{ old('otros_ingresos', $se->otros_ingresos ?? '') }}">
      </div>
    </div>

    <hr class="mk-divider">
    <label class="mk-label mb-2">Categoría de ocupación</label>
    <div class="d-flex flex-wrap gap-2">
      @foreach(['0'=>'Desempleado','1'=>'Empleo Temporal / Obrero / Empleado','2'=>'Profesional','3'=>'Empresario'] as $val => $label)
      <label class="mk-chip-label">
        <input type="radio" name="ocupacion_categoria" value="{{ $val }}"
          {{ old('ocupacion_categoria', (string)($se->ocupacion_categoria ?? '')) === $val ? 'checked' : '' }} hidden>
        <span class="mk-chip">{{ $val }} – {{ $label }}</span>
      </label>
      @endforeach
    </div>

    <hr class="mk-divider">
    <label class="mk-label mb-2">Datos del cónyuge</label>
    <div class="row g-3">
      <div class="col-md-3">
        <label class="mk-label">¿El cónyuge tiene empleo?</label>
        <div class="d-flex gap-3 mt-2">
          @foreach(['si'=>'Sí','no'=>'No'] as $val => $label)
          <label class="d-flex align-items-center gap-1" style="font-size:13px;cursor:pointer;">
            <input type="radio" name="conyuge_tiene_empleo" value="{{ $val }}"
              {{ old('conyuge_tiene_empleo', $se->conyuge_tiene_empleo ?? '') === $val ? 'checked' : '' }}
              style="accent-color:var(--mk-primary);">
            {{ $label }}
          </label>
          @endforeach
        </div>
      </div>
      <div class="col-md-3">
        <label class="mk-label">Ocupación del cónyuge</label>
        <input type="text" name="conyuge_ocupacion" id="conyuge-ocupacion" class="form-control"
          placeholder="Ocupación" value="{{ old('conyuge_ocupacion', $se->conyuge_ocupacion ?? '') }}">
      </div>
      <div class="col-md-3">
        <label class="mk-label">Empresa donde labora</label>
        <input type="text" name="conyuge_empresa" id="conyuge-empresa" class="form-control"
          placeholder="Empresa" value="{{ old('conyuge_empresa', $se->conyuge_empresa ?? '') }}">
      </div>
      <div class="col-md-3">
        <label class="mk-label">Antigüedad</label>
        @php
          $cAntRaw = old('conyuge_antiguedad', $se->conyuge_antiguedad ?? '');
          preg_match('/^(\d+)\s*(años?|meses?)/i', trim($cAntRaw), $cAntMatch);
          $cAntCantidad = $cAntMatch[1] ?? '';
          $cAntUnidad   = isset($cAntMatch[2]) ? (preg_match('/^mes/i', $cAntMatch[2]) ? 'meses' : 'años') : '';
        @endphp
        <div class="d-flex gap-2">
          <input type="number" name="conyuge_antiguedad_cantidad" id="conyuge-antiguedad-cantidad" class="form-control"
            placeholder="0" min="0" max="999" style="width:75px;flex-shrink:0;"
            value="{{ $cAntCantidad }}">
          <select name="conyuge_antiguedad_unidad" id="conyuge-antiguedad-unidad" class="form-select">
            <option value="">--</option>
            <option value="meses" {{ $cAntUnidad === 'meses' ? 'selected' : '' }}>Meses</option>
            <option value="años"  {{ $cAntUnidad === 'años'  ? 'selected' : '' }}>Años</option>
          </select>
        </div>
      </div>
      <div class="col-md-6">
        <label class="mk-label">Ingreso mensual neto (cónyuge)</label>
        <input type="text" name="conyuge_ingreso" id="conyuge-ingreso" class="form-control"
          placeholder="$ 0.00" value="{{ old('conyuge_ingreso', $se->conyuge_ingreso ?? '') }}">
      </div>
    </div>

    <hr class="mk-divider">
    <div class="row g-3">
      <div class="col-md-5">
        <label class="mk-label">¿Otro miembro aporta al ingreso familiar?</label>
        <div class="d-flex gap-3 mt-2">
          @foreach(['si'=>'Sí','no'=>'No'] as $val => $label)
          <label class="d-flex align-items-center gap-1" style="font-size:13px;cursor:pointer;">
            <input type="radio" name="otro_aporta" value="{{ $val }}"
              {{ old('otro_aporta', $se->otro_aporta ?? '') === $val ? 'checked' : '' }}
              style="accent-color:var(--mk-primary);">
            {{ $label }}
          </label>
          @endforeach
        </div>
      </div>
    </div>
    <hr class="mk-divider">
    <div class="row g-3">
      <div class="col-md-6">
        <label class="mk-label mb-2">Ingresos mensuales</label>
        <div class="table-responsive">
          <table class="table table-sm mk-table mb-0">
            <tbody>
              <tr>
                <td style="font-size:12px;color:#6B5555;">Solicitante</td>
                <td><input type="text" name="ingreso_solicitante" id="ingreso-solicitante-cell" class="form-control form-control-sm ingreso-item money-input" placeholder="$ 0.00" value="{{ old('ingreso_solicitante', $dbIngresos['solicitante'] ?? '') }}"></td>
              </tr>
              <tr>
                <td style="font-size:12px;color:#6B5555;">Cónyuge</td>
                <td><input type="text" name="ingreso_conyuge" id="ingreso-conyuge-cell" class="form-control form-control-sm ingreso-item money-input" placeholder="$ 0.00" value="{{ old('ingreso_conyuge', $dbIngresos['conyuge'] ?? '') }}"></td>
              </tr>
              <tr id="ingreso-hijos-row">
                <td style="font-size:12px;color:#6B5555;">Hijos(as)</td>
                <td><input type="text" name="ingreso_hijos_as" id="ingreso-hijos-cell" class="form-control form-control-sm ingreso-item money-input" placeholder="$ 0.00" value="{{ old('ingreso_hijos_as', $dbIngresos['hijos_as'] ?? '') }}"></td>
              </tr>
              <tr id="ingreso-otros-row">
                <td style="font-size:12px;color:#6B5555;">Otros</td>
                <td><input type="text" name="ingreso_otros" id="ingreso-otros-cell" class="form-control form-control-sm ingreso-item money-input" placeholder="$ 0.00" value="{{ old('ingreso_otros', $dbIngresos['otros'] ?? '') }}"></td>
              </tr>
              <tbody id="ingreso-extra-body"></tbody>
              <tr style="background:rgba(123,28,46,0.04);">
                <td style="font-size:12px;font-weight:600;color:var(--mk-primary);">TOTAL</td>
                <td><input type="text" name="ingreso_total" id="ingreso_total" class="form-control form-control-sm" placeholder="$ 0.00" readonly style="background:#f9f0f2;font-weight:600;color:var(--mk-primary);" value="{{ old('ingreso_total', $se->ingresos_totales ?? '') }}"></td>
              </tr>
            </tbody>
          </table>
        </div>
        <button type="button" id="btn-add-ingreso" class="btn btn-outline-mk btn-sm mt-2" style="font-size:12px;">
          + Agregar familiar con ingreso
        </button>
        <div class="d-flex flex-wrap gap-2 mt-2" style="pointer-events:none;"
             title="Tramo de ingresos familiares totales:&#10;0 pts – Total ≤ $9,000&#10;1 pt  – $9,001 a $18,000&#10;2 pts – $18,001 a $27,000&#10;3 pts – Más de $27,000">
          <label class="mk-chip-label">
            <input type="radio" id="ing-pts-0" hidden>
            <span class="mk-chip" style="font-size:11px;">0 – ≤ $9,000</span>
          </label>
          <label class="mk-chip-label">
            <input type="radio" id="ing-pts-1" hidden>
            <span class="mk-chip" style="font-size:11px;">1 – $9,001–$18,000</span>
          </label>
          <label class="mk-chip-label">
            <input type="radio" id="ing-pts-2" hidden>
            <span class="mk-chip" style="font-size:11px;">2 – $18,001–$27,000</span>
          </label>
          <label class="mk-chip-label">
            <input type="radio" id="ing-pts-3" hidden>
            <span class="mk-chip" style="font-size:11px;">3 – > $27,000</span>
          </label>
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
                <td><input type="text" name="egreso_{{ \Str::slug($eg,'_') }}" class="form-control form-control-sm egreso-item money-input" placeholder="$ 0.00" value="{{ old('egreso_'.\Str::slug($eg,'_'), $dbEgresos[\Str::slug($eg,'_')] ?? '') }}"></td>
              </tr>
              @endforeach
              <tr style="background:rgba(123,28,46,0.04);">
                <td style="font-size:12px;font-weight:600;color:var(--mk-primary);">TOTAL</td>
                <td><input type="text" name="egreso_total" id="egreso_total" class="form-control form-control-sm" placeholder="$ 0.00" readonly style="background:#f9f0f2;font-weight:600;color:var(--mk-primary);" value="{{ old('egreso_total', $se->egresos_totales ?? '') }}"></td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="d-flex gap-2 mt-2">
          <label class="mk-chip-label">
            <input type="radio" name="balance_tipo" value="deficit" id="radio_deficit" {{ old('balance_tipo', $se->balance_tipo ?? '') === 'deficit' ? 'checked' : '' }} hidden>
            <span class="mk-chip" style="font-size:11px;">0 – Déficit</span>
          </label>
          <label class="mk-chip-label">
            <input type="radio" name="balance_tipo" value="superavit" id="radio_superavit" {{ old('balance_tipo', $se->balance_tipo ?? '') === 'superavit' ? 'checked' : '' }} hidden>
            <span class="mk-chip" style="font-size:11px;">1 – Superávit</span>
          </label>
        </div>
      </div>
    </div>

    {{-- Panel de balance automático --}}
    <div id="balance-panel" class="mt-3 p-3" style="border-radius:8px;background:#f9f0f2;border:1px solid rgba(123,28,46,0.15);display:none;">
      <div class="row text-center g-2">
        <div class="col-md-4">
          <div style="font-size:11px;color:#6B5555;text-transform:uppercase;letter-spacing:.05em;">Total ingresos</div>
          <div id="balance_ingresos" style="font-size:18px;font-weight:700;color:#198754;">$ 0.00</div>
        </div>
        <div class="col-md-4">
          <div style="font-size:11px;color:#6B5555;text-transform:uppercase;letter-spacing:.05em;">Total egresos</div>
          <div id="balance_egresos" style="font-size:18px;font-weight:700;color:#dc3545;">$ 0.00</div>
        </div>
        <div class="col-md-4">
          <div style="font-size:11px;color:#6B5555;text-transform:uppercase;letter-spacing:.05em;">Balance</div>
          <div id="balance_resultado" style="font-size:18px;font-weight:700;">$ 0.00</div>
          <div id="balance_tipo_label" style="font-size:11px;font-weight:600;margin-top:2px;"></div>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- ── TRANSPORTE ─────────────────────────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Transporte</div>
  <div class="card-body">

    <div class="row g-3 mb-3">
      <div class="col-md-3">
        <label class="mk-label">¿Cuenta con automóvil?</label>
        <div class="d-flex gap-3 mt-2">
          @foreach(['si'=>'Sí','no'=>'No'] as $val => $label)
          <label class="d-flex align-items-center gap-1" style="font-size:13px;cursor:pointer;">
            <input type="radio" name="tiene_auto" value="{{ $val }}"
              {{ old('tiene_auto', $se->tiene_auto ?? '') === $val ? 'checked' : '' }}
              style="accent-color:var(--mk-primary);">
            {{ $label }}
          </label>
          @endforeach
        </div>
      </div>
      <div class="col-md-3">
        <label class="mk-label">Cantidad </label>
        <input type="number" name="cantidad_autos" id="cantidad-autos" class="form-control"
          placeholder="0" value="{{ old('cantidad_autos', $se->cantidad_autos ?? 0) }}"
          readonly style="background:#f5f5f5;">
      </div>
      <div class="col-md-6">
        <label class="mk-label">Categoría</label>
        <div class="d-flex flex-wrap gap-2 mt-1">
          @foreach(['0'=>'Ninguno','1'=>'1-2 autos','2'=>'Más de 2 autos'] as $val => $label)
          <label class="mk-chip-label auto-cat-chip">
            <input type="radio" name="auto_categoria" value="{{ $val }}" id="auto-cat-{{ $val }}"
              {{ old('auto_categoria', (string)($se->auto_categoria ?? '0')) === $val ? 'checked' : '' }} hidden>
            <span class="mk-chip" style="font-size:11px;">{{ $val }} – {{ $label }}</span>
          </label>
          @endforeach
        </div>
      </div>
    </div>

    {{-- Tabla de automóviles (siempre visible) --}}
    <div class="table-responsive">
      <table class="table table-sm mk-table mb-0">
        <thead>
          <tr style="background:rgba(123,28,46,0.06);">
            <th style="font-size:11px;color:#6B5555;font-weight:500;width:36px;">#</th>
            <th style="font-size:11px;color:#6B5555;font-weight:500;">Marca</th>
            <th style="font-size:11px;color:#6B5555;font-weight:500;">Modelo</th>
            <th style="font-size:11px;color:#6B5555;font-weight:500;width:80px;">Año</th>
            <th style="font-size:11px;color:#6B5555;font-weight:500;">Propietario</th>
            <th style="width:36px;"></th>
          </tr>
        </thead>
        <tbody id="autos-body">
          @if($dbVehiculos->isNotEmpty())
            @foreach($dbVehiculos as $vi => $veh)
            <tr class="auto-row">
              <td>{{ $vi + 1 }}</td>
              <td><input type="text" name="auto_marca[]" class="form-control form-control-sm" placeholder="Marca" value="{{ $veh->marca }}"></td>
              <td><input type="text" name="auto_modelo[]" class="form-control form-control-sm" placeholder="Modelo" value="{{ $veh->modelo }}"></td>
              <td><input type="number" name="auto_anio[]" class="form-control form-control-sm auto-anio-field" placeholder="Año" min="1990" max="2030" style="width:75px;" value="{{ $veh->anio ?? '' }}"></td>
              <td><input type="text" name="auto_propietario[]" class="form-control form-control-sm" placeholder="Propietario" value="{{ $veh->propietario }}"></td>
              <td><button type="button" style="padding:2px 7px;border:none;background:rgba(123,28,46,0.08);color:var(--mk-primary);border-radius:4px;font-size:13px;cursor:pointer;" onclick="this.closest('tr').remove();renumerarAutos();" title="Eliminar">×</button></td>
            </tr>
            @endforeach
          @endif
        </tbody>
      </table>
    </div>
    <button type="button" id="btn-add-auto" class="btn btn-outline-mk btn-sm mt-2" style="font-size:12px;" disabled>
      + Agregar auto
    </button>
    <div class="d-flex align-items-center gap-2 mt-2">
      <span style="font-size:11px;color:#888;">Puntaje Nivel II</span>
      <span id="chip-nivel2-pts"
            title="Criterios Nivel II (máx. 2 pts):&#10;0 pts – Ningún vehículo de año 2020 o posterior&#10;1 pt  – 1 vehículo de año 2020 o posterior&#10;2 pts – 2 o más vehículos de año 2020 o posterior"
            style="display:inline-flex;align-items:center;justify-content:center;min-width:32px;background:rgba(123,28,46,0.12);color:var(--mk-primary);border-radius:20px;padding:2px 10px;font-size:13px;font-weight:700;cursor:help;user-select:none;pointer-events:auto;">—</span>
    </div>

  </div>
</div>

{{-- ── III. SALUD Y ADICCIONES ─────────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>III. Salud y adicciones</div>
  <div class="card-body">
    <label class="mk-label mb-2">¿Dónde reciben asistencia médica los miembros de su familia?</label>
    @php
      $institucionesSalud = [
        ['key'=>'issste',              'label'=>'ISSSTE'],
        ['key'=>'imss',                'label'=>'IMSS'],
        ['key'=>'seguro_popular',      'label'=>'Seguro Popular'],
        ['key'=>'consulta_particular', 'label'=>'Consulta particular'],
      ];
    @endphp
    <div class="table-responsive mb-3">
      <table class="table table-sm mk-table mb-0">
        <thead>
          <tr style="background:rgba(123,28,46,0.06);">
            <th style="font-size:11px;color:#6B5555;font-weight:500;min-width:160px;">Institución</th>
            <th style="font-size:11px;color:#6B5555;font-weight:500;min-width:120px;">¿Cuentan con ella?</th>
            <th style="font-size:11px;color:#6B5555;font-weight:500;min-width:160px;">No. de familiares atendidos</th>
            <th style="font-size:11px;color:#6B5555;font-weight:500;min-width:160px;">Monto por consulta</th>
          </tr>
        </thead>
        <tbody>
          @foreach($institucionesSalud as $inst)
          @php
            $k      = $inst['key'];
            $val    = old($k, $se->$k ?? '');
            $miem   = old($k.'_miembros', $se->{$k.'_miembros'} ?? '');
            $esSi   = $val === 'si';
          @endphp
          <tr>
            <td style="font-size:12px;color:#6B5555;font-weight:500;">{{ $inst['label'] }}</td>
            <td>
              <div class="d-flex gap-3">
                <label class="d-flex align-items-center gap-1" style="font-size:13px;cursor:pointer;">
                  <input type="radio" name="{{ $k }}" value="si" class="salud-radio" data-key="{{ $k }}"
                    {{ $esSi ? 'checked' : '' }} style="accent-color:var(--mk-primary);"> Sí
                </label>
                <label class="d-flex align-items-center gap-1" style="font-size:13px;cursor:pointer;">
                  <input type="radio" name="{{ $k }}" value="no" class="salud-radio" data-key="{{ $k }}"
                    {{ $val === 'no' ? 'checked' : '' }} style="accent-color:var(--mk-primary);"> No
                </label>
              </div>
            </td>
            <td>
              <input type="number" name="{{ $k }}_miembros" id="salud-miem-{{ $k }}"
                class="form-control form-control-sm" placeholder="0" min="0" style="max-width:100px;"
                value="{{ $miem }}"
                {{ !$esSi ? 'disabled' : '' }}
                style="{{ !$esSi ? 'background:#f5f5f5;' : '' }}">
            </td>
            <td>
              @if($k === 'consulta_particular')
                <input type="text" name="monto_consultas" id="salud-monto-particular"
                  class="form-control form-control-sm" placeholder="$ 0.00" style="max-width:130px;"
                  value="{{ old('monto_consultas', $se->monto_consultas ?? '') }}"
                  {{ !$esSi ? 'disabled' : '' }}>
              @else
                <span style="color:#ccc;font-size:11px;">—</span>
              @endif
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div class="row g-3">
      <div class="col-md-6">
        <label class="mk-label">Otros (médicos / servicios de salud)</label>
        <input type="text" name="otros_salud" class="form-control"
          placeholder="Especificar otros servicios médicos" value="{{ old('otros_salud', $se->otros_salud ?? '') }}">
      </div>
    </div>

    <hr class="mk-divider">
    <label class="mk-label mb-2">Adicciones (cantidad y frecuencia)</label>
    <div class="table-responsive">
      <table class="table table-sm mk-table mb-0">
        <thead>
          <tr style="background:rgba(123,28,46,0.06);">
            <th style="font-size:11px;color:#6B5555;font-weight:500;min-width:130px;">Tipo</th>
            <th style="font-size:11px;color:#6B5555;font-weight:500;min-width:180px;">Cantidad</th>
            <th style="font-size:11px;color:#6B5555;font-weight:500;min-width:180px;">Frecuencia</th>
            <th style="width:36px;"></th>
          </tr>
        </thead>
        <tbody id="adicciones-body">
          @php
            $periodos = ['Al día','A la semana','Cada 2 semanas','Al mes','Ocasionalmente'];

            // Unidades específicas por tipo
            $unidadesAlcohol = ['Ml','L'];
            $unidadesTCA     = ['Episodios','Atracones','Purgas','Ayunos','Días sin comer','Vómitos','Horas de ayuno'];
            $unidadesLudo    = ['Apuestas','Partidas','Juegos','Visitas al casino','Horas jugando','Torneos','Pesos apostados','Ludopatía por aplicaciones'];

            // Tipos fijos separados
            $adiccionesBase = ['Alcoholismo', 'TCA', 'Ludopatía', 'Drogadicción'];

            // Mapear adicciones BD por tipo para pre-llenado
            $adMap = collect($dbAdicciones)->keyBy(fn($a) => strtolower(trim($a['tipo'] ?? '')));
            $adOtros = collect($dbAdicciones)->filter(fn($a) =>
              !in_array(strtolower(trim($a['tipo'] ?? '')), ['alcoholismo','tca','ludopatía','drogadicción'])
            );
          @endphp

          {{-- ── Alcoholismo ── --}}
          @php
            $adDb   = $adMap->get('alcoholismo', []);
            $adCant = old('adiccion_cantidad.0', $adDb['cantidad'] ?? '');
            $adUnid = old('adiccion_unidad.0', $adDb['unidad'] ?? '');
            $adFreq = old('adiccion_frecuencia_periodo.0', $adDb['frecuencia_periodo'] ?? '');
          @endphp
          <tr class="adiccion-row">
            <td style="font-size:12px;color:#6B5555;font-weight:500;">Alcoholismo
              <input type="hidden" name="adiccion_tipo[]" value="Alcoholismo">
            </td>
            <td>
              <div class="d-flex gap-1">
                <input type="number" name="adiccion_cantidad[]" class="form-control form-control-sm"
                  placeholder="0" min="0" style="width:70px;" value="{{ $adCant }}">
                <select name="adiccion_unidad[]" class="form-select form-select-sm" style="min-width:100px;">
                  <option value="">—</option>
                  @foreach($unidadesAlcohol as $u)
                  <option value="{{ $u }}" {{ $adUnid === $u ? 'selected' : '' }}>{{ $u }}</option>
                  @endforeach
                </select>
              </div>
            </td>
            <td>
              <select name="adiccion_frecuencia_periodo[]" class="form-select form-select-sm" style="min-width:120px;">
                <option value="">—</option>
                @foreach($periodos as $p)
                <option value="{{ $p }}" {{ $adFreq === $p ? 'selected' : '' }}>{{ $p }}</option>
                @endforeach
              </select>
            </td>
            <td></td>
          </tr>

          {{-- ── TCA ── --}}
          @php
            $adDb   = $adMap->get('tca', []);
            $adCant = old('adiccion_cantidad.1', $adDb['cantidad'] ?? '');
            $adUnid = old('adiccion_unidad.1', $adDb['unidad'] ?? '');
            $adFreq = old('adiccion_frecuencia_periodo.1', $adDb['frecuencia_periodo'] ?? '');
          @endphp
          <tr class="adiccion-row">
            <td style="font-size:12px;color:#6B5555;font-weight:500;">TCA
              <div style="font-size:10px;color:#999;font-weight:normal;">Trastorno Conducta Alimentaria</div>
              <input type="hidden" name="adiccion_tipo[]" value="TCA">
            </td>
            <td>
              <div class="d-flex gap-1">
                <input type="number" name="adiccion_cantidad[]" class="form-control form-control-sm"
                  placeholder="0" min="0" style="width:70px;" value="{{ $adCant }}">
                <select name="adiccion_unidad[]" class="form-select form-select-sm" style="min-width:120px;">
                  <option value="">—</option>
                  @foreach($unidadesTCA as $u)
                  <option value="{{ $u }}" {{ $adUnid === $u ? 'selected' : '' }}>{{ $u }}</option>
                  @endforeach
                </select>
              </div>
            </td>
            <td>
              <select name="adiccion_frecuencia_periodo[]" class="form-select form-select-sm" style="min-width:120px;">
                <option value="">—</option>
                @foreach($periodos as $p)
                <option value="{{ $p }}" {{ $adFreq === $p ? 'selected' : '' }}>{{ $p }}</option>
                @endforeach
              </select>
            </td>
            <td></td>
          </tr>

          {{-- ── Ludopatía ── --}}
          @php
            $adDb   = $adMap->get('ludopatía', []);
            $adCant = old('adiccion_cantidad.2', $adDb['cantidad'] ?? '');
            $adUnid = old('adiccion_unidad.2', $adDb['unidad'] ?? '');
            $adFreq = old('adiccion_frecuencia_periodo.2', $adDb['frecuencia_periodo'] ?? '');
          @endphp
          <tr class="adiccion-row">
            <td style="font-size:12px;color:#6B5555;font-weight:500;">Ludopatía
              <div style="font-size:10px;color:#999;font-weight:normal;">Juego compulsivo / apuestas</div>
              <input type="hidden" name="adiccion_tipo[]" value="Ludopatía">
            </td>
            <td>
              <div class="d-flex gap-1">
                <input type="number" name="adiccion_cantidad[]" class="form-control form-control-sm"
                  placeholder="0" min="0" style="width:70px;" value="{{ $adCant }}">
                <select name="adiccion_unidad[]" class="form-select form-select-sm" style="min-width:120px;">
                  <option value="">—</option>
                  @foreach($unidadesLudo as $u)
                  <option value="{{ $u }}" {{ $adUnid === $u ? 'selected' : '' }}>{{ $u }}</option>
                  @endforeach
                </select>
              </div>
            </td>
            <td>
              <select name="adiccion_frecuencia_periodo[]" class="form-select form-select-sm" style="min-width:120px;">
                <option value="">—</option>
                @foreach($periodos as $p)
                <option value="{{ $p }}" {{ $adFreq === $p ? 'selected' : '' }}>{{ $p }}</option>
                @endforeach
              </select>
            </td>
            <td></td>
          </tr>

          {{-- ── Drogadicción ── --}}
          @php
            $adDb    = $adMap->get('drogadicción', []);
            $adCant  = old('adiccion_cantidad.3', $adDb['cantidad'] ?? '');
            $adUnid  = old('adiccion_unidad.3', $adDb['unidad'] ?? '');
            $adFreq  = old('adiccion_frecuencia_periodo.3', $adDb['frecuencia_periodo'] ?? '');
          @endphp
          <tr class="adiccion-row">
            <td style="font-size:12px;color:#6B5555;font-weight:500;">Drogadicción
              <input type="hidden" name="adiccion_tipo[]" value="Drogadicción">
            </td>
            <td>
              <div class="d-flex gap-1">
                <input type="number" name="adiccion_cantidad[]" class="form-control form-control-sm"
                  placeholder="Cant." min="0" style="width:70px;" value="{{ $adCant }}">
                <input type="text" name="adiccion_unidad[]" class="form-control form-control-sm"
                  placeholder="Sustancia / unidad (ej. cocaína, gramos...)"
                  value="{{ $adUnid }}">
              </div>
            </td>
            <td>
              <select name="adiccion_frecuencia_periodo[]" class="form-select form-select-sm" style="min-width:120px;">
                <option value="">—</option>
                @foreach($periodos as $p)
                <option value="{{ $p }}" {{ $adFreq === $p ? 'selected' : '' }}>{{ $p }}</option>
                @endforeach
              </select>
            </td>
            <td></td>
          </tr>

          {{-- ── Fila "Otros" editable (índice 4) ── --}}
          @php
            $adOtro = $adOtros->first() ?? [];
            $adOtroTipo = old('adiccion_tipo.4', $adOtro['tipo'] ?? '');
            $adOtroCant = old('adiccion_cantidad.4', $adOtro['cantidad'] ?? '');
            $adOtroUnid = old('adiccion_unidad.4', $adOtro['unidad'] ?? '');
            $adOtroFreq = old('adiccion_frecuencia_periodo.4', $adOtro['frecuencia_periodo'] ?? '');
          @endphp
          <tr class="adiccion-row">
            <td><input type="text" name="adiccion_tipo[]" class="form-control form-control-sm"
              placeholder="Otros..." value="{{ $adOtroTipo }}"></td>
            <td>
              <div class="d-flex gap-1">
                <input type="number" name="adiccion_cantidad[]" class="form-control form-control-sm"
                  placeholder="0" min="0" style="width:70px;" value="{{ $adOtroCant }}">
                <input type="text" name="adiccion_unidad[]" class="form-control form-control-sm"
                  placeholder="Unidad / sustancia" value="{{ $adOtroUnid }}">
              </div>
            </td>
            <td>
              <select name="adiccion_frecuencia_periodo[]" class="form-select form-select-sm" style="min-width:120px;">
                <option value="">—</option>
                @foreach($periodos as $p)
                <option value="{{ $p }}" {{ $adOtroFreq === $p ? 'selected' : '' }}>{{ $p }}</option>
                @endforeach
              </select>
            </td>
            <td></td>
          </tr>
        </tbody>
      </table>
    </div>
    <button type="button" id="btn-add-adiccion" class="btn btn-outline-mk btn-sm mt-2" style="font-size:12px;">
      + Agregar adicción
    </button>

    <hr class="mk-divider">
    <div class="col-12">
      <label class="mk-label">Relación familiar (descripción)</label>
      <textarea name="relacion_familiar" class="form-control" rows="2"
        placeholder="Describa la dinámica familiar...">{{ old('relacion_familiar', $se->relacion_familiar ?? '') }}</textarea>
    </div>
  </div>
</div>

{{-- ── IV. VIVIENDA ──────────────────────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>IV. Vivienda</div>
  <div class="card-body">
    <div class="row g-3">
      <div class="col-md-4" id="vivienda-regimen-col">
        <label class="mk-label">Régimen de vivienda</label>
        <div class="d-flex flex-column gap-1 mt-1">
          @foreach(['0'=>'Sin vivienda / Familiar / Prestada / Rentada','1'=>'Propia','2'=>'Más de 1 vivienda'] as $val => $label)
          <label class="mk-chip-label">
            <input type="radio" name="regimen_vivienda_score" value="{{ $val }}"
              {{ old('regimen_vivienda_score', (string)($se->regimen_vivienda_score ?? '')) === $val ? 'checked' : '' }} hidden>
            <span class="mk-chip" style="font-size:11px;">{{ $val }} – {{ $label }}</span>
          </label>
          @endforeach
        </div>
        <div class="d-flex align-items-center gap-2 mt-2">
          <span style="font-size:11px;color:#888;">Puntaje Nivel III</span>
          <span id="chip-nivel3-pts"
                title="Criterios Nivel III (máx. 2 pts):&#10;0 pts – Sin vivienda propia, o tipo vecindad / condominio (el régimen se ignora)&#10;1 pt  – 1 vivienda propia (tipo Residencial M. o A.)&#10;2 pts – Más de 1 vivienda propia (tipo Residencial M. o A.)"
                style="display:inline-flex;align-items:center;justify-content:center;min-width:32px;background:rgba(123,28,46,0.12);color:var(--mk-primary);border-radius:20px;padding:2px 10px;font-size:13px;font-weight:700;cursor:help;user-select:none;pointer-events:auto;">—</span>
        </div>
      </div>
      <div class="col-md-4">
        <label class="mk-label">Tipo de vivienda</label>
        <div class="d-flex flex-column gap-1 mt-1">
          @foreach(['0'=>'Vecindad / Condominio / Interés Social / Casa habitación','1'=>'Residencial M.','2'=>'Residencial A.'] as $val => $label)
          <label class="mk-chip-label">
            <input type="radio" name="tipo_vivienda" value="{{ $val }}"
              {{ old('tipo_vivienda', (string)($se->tipo_vivienda ?? '')) === $val ? 'checked' : '' }} hidden>
            <span class="mk-chip" style="font-size:11px;">{{ $val }} – {{ $label }}</span>
          </label>
          @endforeach
        </div>
      </div>
      <div class="col-md-4" id="vivienda-espacio-col">
        <label class="mk-label">Espacio (habitaciones)</label>
        <div class="d-flex flex-column gap-1 mt-1">
          @foreach(['0'=>'1 solo cuarto / 2 dormitorios','1'=>'3-4 dormitorios','2'=>'Más de 4'] as $val => $label)
          <label class="mk-chip-label">
            <input type="radio" name="espacio_habitaciones" value="{{ $val }}"
              {{ old('espacio_habitaciones', (string)($se->espacio_habitaciones ?? '')) === $val ? 'checked' : '' }} hidden>
            <span class="mk-chip" style="font-size:11px;">{{ $val }} – {{ $label }}</span>
          </label>
          @endforeach
        </div>
      </div>
    </div>

    <div id="vivienda-detalles-section">
    <hr class="mk-divider">
    <label class="mk-label mb-2">Características de la vivienda</label>
    <div class="d-flex flex-wrap gap-2 mb-3" id="caracteristicas-vivienda">
      @foreach(['Sala','Comedor','Cocina','Jardín','Casa completa'] as $carac)
      <label class="mk-chip-label" id="chip-label-{{ Str::slug($carac) }}">
        <input type="checkbox" name="caracteristicas_vivienda[]" value="{{ $carac }}"
          {{ in_array($carac, old('caracteristicas_vivienda', $dbCaracteristicas)) ? 'checked' : '' }}
          hidden
          class="carac-check"
          data-carac="{{ $carac }}">
        <span class="mk-chip">{{ $carac }}</span>
      </label>
      @endforeach
    </div>
    <script>
    (function () {
      const checks = document.querySelectorAll('#caracteristicas-vivienda .carac-check');
      const casaCheck = [...checks].find(c => c.dataset.carac === 'Casa completa');

      function aplicarEstado() {
        const casaSeleccionada = casaCheck && casaCheck.checked;
        checks.forEach(function (cb) {
          if (cb.dataset.carac === 'Casa completa') return;
          const label = cb.closest('label');
          if (casaSeleccionada) {
            cb.checked = false;
            cb.disabled = true;
            label.style.opacity = '0.4';
            label.style.cursor = 'not-allowed';
            label.style.pointerEvents = 'none';
          } else {
            cb.disabled = false;
            label.style.opacity = '';
            label.style.cursor = '';
            label.style.pointerEvents = '';
          }
        });
      }

      checks.forEach(function (cb) {
        cb.addEventListener('change', aplicarEstado);
      });

      // Aplicar estado inicial (modo edición)
      aplicarEstado();
    })();
    </script>
    <div class="row g-3">
      <div class="col-md-4">
        <label class="mk-label">Baños</label>
        <div class="d-flex flex-wrap gap-2">
          @foreach(['1','2','3','4','Otro'] as $b)
          <label class="mk-chip-label">
            <input type="radio" name="banos" value="{{ $b }}" id="banos-{{ $b }}"
              {{ old('banos', $se->banos ?? '') === $b ? 'checked' : '' }} hidden>
            <span class="mk-chip" style="font-size:11px;">{{ $b }}</span>
          </label>
          @endforeach
        </div>
        <input type="text" name="banos_otro_especifica" id="banos-otro-text"
          class="form-control form-control-sm mt-2"
          placeholder="¿Dónde hacen sus necesidades?"
          value="{{ old('banos_otro_especifica', $se->banos_otro_especifica ?? '') }}"
          style="{{ old('banos', $se->banos ?? '') === 'Otro' ? '' : 'display:none' }}"
          {{ old('banos', $se->banos ?? '') === 'Otro' ? '' : 'disabled' }}>
      </div>
      <div class="col-md-8">
        <label class="mk-label">Otros espacios</label>
        <input type="text" name="otros_espacios" class="form-control"
          placeholder="Especificar otros espacios" value="{{ old('otros_espacios', $se->otros_espacios ?? '') }}">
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
            <input type="radio" name="material_piso" value="{{ $val }}"
              {{ old('material_piso', (string)($se->material_piso ?? '')) === $val ? 'checked' : '' }} hidden>
            <span class="mk-chip" style="font-size:11px;">{{ $val }} – {{ $label }}</span>
          </label>
          @endforeach
        </div>
        <input type="text" name="material_piso_otro" id="piso-otro-text"
          class="form-control form-control-sm mt-2"
          placeholder="Especificar material de piso..."
          value="{{ old('material_piso_otro', $se->material_piso_otro ?? '') }}"
          style="{{ old('material_piso', (string)($se->material_piso ?? '')) === '2' ? '' : 'display:none' }}"
          {{ old('material_piso', (string)($se->material_piso ?? '')) === '2' ? '' : 'disabled' }}>
      </div>
      <div class="col-md-4">
        <label class="mk-label">Muros</label>
        <div class="d-flex flex-column gap-1">
          @foreach(['0'=>'Adobe / Tabique','1'=>'Concreto','2'=>'Otros'] as $val => $label)
          <label class="mk-chip-label">
            <input type="radio" name="material_muros" value="{{ $val }}"
              {{ old('material_muros', (string)($se->material_muros ?? '')) === $val ? 'checked' : '' }} hidden>
            <span class="mk-chip" style="font-size:11px;">{{ $val }} – {{ $label }}</span>
          </label>
          @endforeach
        </div>
        <input type="text" name="material_muros_otro" id="muros-otro-text"
          class="form-control form-control-sm mt-2"
          placeholder="Especificar material de muros..."
          value="{{ old('material_muros_otro', $se->material_muros_otro ?? '') }}"
          style="{{ old('material_muros', (string)($se->material_muros ?? '')) === '2' ? '' : 'display:none' }}"
          {{ old('material_muros', (string)($se->material_muros ?? '')) === '2' ? '' : 'disabled' }}>
      </div>
      <div class="col-md-4">
        <label class="mk-label">Techo</label>
        <div class="d-flex flex-column gap-1">
          @foreach(['0'=>'Lámina / Cartón / Asbesto','1'=>'Concreto','2'=>'Otros'] as $val => $label)
          <label class="mk-chip-label">
            <input type="radio" name="material_techo" value="{{ $val }}"
              {{ old('material_techo', (string)($se->material_techo ?? '')) === $val ? 'checked' : '' }} hidden>
            <span class="mk-chip" style="font-size:11px;">{{ $val }} – {{ $label }}</span>
          </label>
          @endforeach
        </div>
        <input type="text" name="material_techo_otro" id="techo-otro-text"
          class="form-control form-control-sm mt-2"
          placeholder="Especificar material de techo..."
          value="{{ old('material_techo_otro') }}"
          style="{{ old('material_techo') === '2' ? '' : 'display:none' }}"
          {{ old('material_techo') === '2' ? '' : 'disabled' }}>
      </div>
    </div>
    </div>{{-- /vivienda-detalles-section --}}
  </div>
</div>

{{-- ── V. ALIMENTACIÓN ────────────────────────────────────────────── --}}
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
                {{ old("alimento_{$slug}", $dbAlimentacion->get($alimento)->frecuencia ?? '') === $freq_key ? 'checked' : '' }}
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

{{-- ── REFERENCIAS PERSONALES ──────────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Referencias personales</div>
  <div class="card-body">
    <p style="font-size:12px;color:#7B1C2E;margin-bottom:10px;">
      <i class="fas fa-info-circle me-1"></i>
      Agregue al menos <strong>2 personas</strong> como referencias personales (no familiares directos).
    </p>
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
          @php
            $refRows = collect(old('ref_nombre') !== null
              ? array_map(fn($n,$i) => ['nombre'=>$n,'telefono'=>old('ref_telefono.'.$i,''),'relacion'=>old('ref_relacion.'.$i,''),'tiempo'=>old('ref_tiempo.'.$i,'')], old('ref_nombre'), array_keys(old('ref_nombre')))
              : ($dbReferencias->isNotEmpty()
                  ? $dbReferencias->map(fn($r) => ['nombre'=>$r->nombre,'telefono'=>$r->telefono,'relacion'=>$r->relacion,'tiempo'=>$r->tiempo_conocerse])->toArray()
                  : [['nombre'=>'','telefono'=>'','relacion'=>'','tiempo'=>''],['nombre'=>'','telefono'=>'','relacion'=>'','tiempo'=>''],['nombre'=>'','telefono'=>'','relacion'=>'','tiempo'=>'']]
              )
            );
          @endphp
          @foreach($refRows as $ref)
          <tr>
            <td><input type="text" name="ref_nombre[]" class="form-control form-control-sm" value="{{ $ref['nombre'] ?? '' }}"></td>
            <td><input type="tel" name="ref_telefono[]" class="form-control form-control-sm only-digits"
              placeholder="10 dígitos" pattern="[0-9]{10}" maxlength="10" inputmode="numeric"
              value="{{ $ref['telefono'] ?? '' }}"></td>
            <td><input type="text" name="ref_relacion[]" class="form-control form-control-sm" value="{{ $ref['relacion'] ?? '' }}"></td>
            <td><input type="text" name="ref_tiempo[]" class="form-control form-control-sm" placeholder="Ej. 5 años" value="{{ $ref['tiempo'] ?? '' }}"></td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>

{{-- ── VI. DIAGNÓSTICO ─────────────────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>VI. Diagnóstico</div>
  <div class="card-body">

    {{-- Tabla de puntos por nivel --}}
    <div class="table-responsive mb-3">
      <table class="table table-sm mk-table mb-0">
        <thead>
          <tr style="background:rgba(123,28,46,0.06);">
            <th style="font-size:11px;color:#6B5555;font-weight:500;min-width:200px;">Nivel</th>
            <th style="font-size:11px;color:#6B5555;font-weight:500;text-align:center;width:65px;">Puntos</th>
            <th style="font-size:11px;color:#6B5555;font-weight:500;text-align:right;width:130px;">Monto (tabulador)</th>
            <th style="font-size:11px;color:#6B5555;font-weight:500;">Descripción</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td style="font-size:12px;font-weight:500;color:#6B5555;">Nivel I – Ingresos y balance</td>
            <td style="text-align:center;font-weight:700;font-size:15px;" id="dx-nivel1-pts">—</td>
            <td style="text-align:right;font-weight:600;font-size:12px;color:#555;" id="dx-nivel1-monto">—</td>
            <td style="font-size:11px;color:#888;" id="dx-nivel1-desc">—</td>
          </tr>
          <tr>
            <td style="font-size:12px;font-weight:500;color:#6B5555;">Nivel II – Transporte</td>
            <td style="text-align:center;font-weight:700;font-size:15px;" id="dx-nivel2-pts">—</td>
            <td style="text-align:right;font-weight:600;font-size:12px;color:#555;" id="dx-nivel2-monto">—</td>
            <td style="font-size:11px;color:#888;" id="dx-nivel2-desc">—</td>
          </tr>
          <tr>
            <td style="font-size:12px;font-weight:500;color:#6B5555;">Nivel III – Vivienda</td>
            <td style="text-align:center;font-weight:700;font-size:15px;" id="dx-nivel3-pts">—</td>
            <td style="text-align:right;font-weight:600;font-size:12px;color:#555;" id="dx-nivel3-monto">—</td>
            <td style="font-size:11px;color:#888;" id="dx-nivel3-desc">—</td>
          </tr>
          <tr style="background:rgba(123,28,46,0.05);">
            <td style="font-size:12px;font-weight:700;color:var(--mk-primary);">Total de puntos</td>
            <td style="text-align:center;font-weight:700;font-size:16px;color:var(--mk-primary);" id="dx-total-pts">—</td>
            <td style="text-align:right;font-weight:700;font-size:13px;color:var(--mk-primary);" id="dx-total-monto">—</td>
            <td style="font-size:11px;color:#888;">Mínimo garantizado: $6,000</td>
          </tr>
        </tbody>
      </table>
    </div>

    {{-- Panel de costo --}}
    <div id="dx-costo-panel" style="border-radius:8px;background:#f9f0f2;border:1px solid rgba(123,28,46,0.15);padding:16px 20px;margin-bottom:14px;">
      <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;justify-content:center;">

        {{-- Base 35 días --}}
        <div style="text-align:center;min-width:115px;">
          <div style="font-size:10px;color:#6B5555;text-transform:uppercase;letter-spacing:.05em;margin-bottom:4px;">Base 35 días</div>
          <div id="dx-costo-base" style="font-size:16px;font-weight:700;color:#555;">—</div>
          <div style="font-size:9px;color:#aaa;margin-top:2px;">N1 + N2 + N3</div>
        </div>

        <div style="font-size:24px;color:#ccc;font-weight:300;line-height:1;">÷</div>

        {{-- Divisor constante --}}
        <div style="text-align:center;min-width:40px;">
          <div style="font-size:10px;color:#6B5555;text-transform:uppercase;letter-spacing:.05em;margin-bottom:4px;">Base</div>
          <div style="font-size:16px;font-weight:700;color:#555;">35</div>
        </div>

        <div style="font-size:24px;color:#ccc;font-weight:300;line-height:1;">×</div>

        {{-- Días tratamiento --}}
        <div style="text-align:center;min-width:90px;">
          <div style="font-size:10px;color:#6B5555;text-transform:uppercase;letter-spacing:.05em;margin-bottom:4px;">Días tratamiento</div>
          <div id="dx-dias" style="font-size:26px;font-weight:700;color:var(--mk-primary);line-height:1;">—</div>
        </div>

        <div style="font-size:24px;color:#ccc;font-weight:300;line-height:1;">+</div>

        {{-- Kit de material --}}
        <div style="text-align:center;min-width:95px;">
          <div style="font-size:10px;color:#6B5555;text-transform:uppercase;letter-spacing:.05em;margin-bottom:4px;">Kit material</div>
          <div style="font-size:16px;font-weight:700;color:#555;">$550.00</div>
        </div>

        <div style="font-size:28px;color:var(--mk-primary);font-weight:300;line-height:1;">=</div>

        {{-- Costo total --}}
        <div style="text-align:center;background:rgba(25,135,84,0.09);border-radius:8px;padding:10px 18px;min-width:130px;">
          <div style="font-size:10px;color:#6B5555;text-transform:uppercase;letter-spacing:.05em;margin-bottom:4px;">Costo total</div>
          <div id="dx-costo-final" style="font-size:26px;font-weight:700;color:#198754;line-height:1;">—</div>
        </div>

      </div>
    </div>

    {{-- Inputs ocultos para guardar el scoring calculado --}}
    <input type="hidden" name="nivel1_pts"       id="hidden_nivel1_pts"       value="{{ old('nivel1_pts', $se->nivel1_pts ?? '') }}">
    <input type="hidden" name="nivel2_pts"       id="hidden_nivel2_pts"       value="{{ old('nivel2_pts', $se->nivel2_pts ?? '') }}">
    <input type="hidden" name="nivel3_pts"       id="hidden_nivel3_pts"       value="{{ old('nivel3_pts', $se->nivel3_pts ?? '') }}">
    <input type="hidden" name="puntos"           id="hidden_puntos"           value="{{ old('puntos', $se->puntos ?? '') }}">
    <input type="hidden" name="dias_tratamiento" id="hidden_dias_tratamiento" value="{{ old('dias_tratamiento', $se->dias_tratamiento ?? '') }}">
    <input type="hidden" name="costo_tratamiento" id="hidden_costo_tratamiento" value="{{ old('costo_tratamiento', $se->costo_tratamiento ?? '') }}">

    <hr class="mk-divider">
    <label class="mk-label mb-1">Observaciones del diagnóstico</label>
    <textarea name="diagnostico_observaciones" class="form-control" rows="4"
      placeholder="Observaciones adicionales sobre el diagnóstico socioeconómico...">{{ old('diagnostico_observaciones', $se->diagnostico_observaciones ?? '') }}</textarea>
  </div>
</div>

{{-- ── VII. OBSERVACIONES DEL TRABAJADOR SOCIAL ───────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>VII. Observaciones del trabajador social</div>
  <div class="card-body">
    <textarea name="observaciones_trabajador_social" class="form-control" rows="5"
      placeholder="Incluir un resumen de la entrevista con el solicitante, destacando los aspectos relevantes de su situación socioeconómica y familiar que sean pertinentes para el estudio.">{{ old('observaciones_trabajador_social', $se->observaciones_trabajador_social ?? '') }}</textarea>
  </div>
</div>

{{-- ── Firmas ─────────────────────────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Firmas</div>
  <div class="card-body">
    <div class="row g-3">
      <div class="col-md-6">
        <label class="mk-label">Nombre y firma del solicitante</label>
        <input type="text" name="firma_solicitante_nombre" class="form-control"
          placeholder="Nombre completo"
          value="{{ old('firma_solicitante_nombre', $personaSolicitante->nombre ?? '') }}">
        <div style="margin-top:8px;border-bottom:1px solid rgba(123,28,46,0.3);height:48px;background:rgba(123,28,46,0.02);border-radius:4px 4px 0 0;"></div>
        <p style="font-size:10px;color:#999;text-align:center;margin-top:4px;">Firma del Solicitante</p>
      </div>
      <div class="col-md-6">
        <label class="mk-label">Nombre y firma del trabajador social</label>
        <input type="text" name="firma_ts_nombre" class="form-control"
          value="{{ auth()->user()->name }}"
          readonly
          style="background:#f5f5f5;cursor:not-allowed;">
        <div style="margin-top:8px;border-bottom:1px solid rgba(123,28,46,0.3);height:48px;background:rgba(123,28,46,0.02);border-radius:4px 4px 0 0;"></div>
        <p style="font-size:10px;color:#999;text-align:center;margin-top:4px;">Firma del Trabajador Social</p>
      </div>
    </div>
  </div>
</div>

<div class="d-flex justify-content-between mb-4">
  <a href="{{ route('ADS.Admisiones.index') }}" class="btn btn-outline-mk">
    ← Volver a Admisiones
  </a>
  <button type="submit" class="btn btn-primary-mk">
    <i class="fas fa-save me-2"></i>{{ $editMode ? 'Actualizar estudio socioeconómico' : 'Guardar estudio socioeconómico' }}
  </button>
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
  .form-control:focus, .form-select:focus {
    border-color: var(--mk-primary) !important;
    box-shadow: 0 0 0 3px rgba(123,28,46,0.12) !important;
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

  // ── Auto-suma de tablas monetarias ──────────────────────────────
  function parseMoney(val) {
    if (!val) return 0;
    return parseFloat(val.replace(/[^0-9.]/g, '')) || 0;
  }
  function formatMoney(n) {
    return '$ ' + n.toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  }
  function sumClass(cls) {
    let total = 0;
    document.querySelectorAll('.' + cls).forEach(el => { total += parseMoney(el.value); });
    return total;
  }
  function updateTotals() {
    const ing  = sumClass('ingreso-item');
    const egr  = sumClass('egreso-item');
    const bal  = ing - egr;

    const ingEl = document.getElementById('ingreso_total');
    const egrEl = document.getElementById('egreso_total');

    if (ingEl) ingEl.value = ing > 0 ? formatMoney(ing) : '';
    if (egrEl) egrEl.value = egr > 0 ? formatMoney(egr) : '';

    // Panel balance
    const panel = document.getElementById('balance-panel');
    if (ing > 0 || egr > 0) {
      panel.style.display = 'block';
      document.getElementById('balance_ingresos').textContent  = formatMoney(ing);
      document.getElementById('balance_egresos').textContent   = formatMoney(egr);
      const balEl   = document.getElementById('balance_resultado');
      const tipoEl  = document.getElementById('balance_tipo_label');
      balEl.textContent = formatMoney(Math.abs(bal));
      if (bal >= 0) {
        balEl.style.color = '#198754';
        tipoEl.textContent = 'SUPERÁVIT';
        tipoEl.style.color = '#198754';
        document.getElementById('radio_superavit').checked = true;
      } else {
        balEl.style.color = '#dc3545';
        tipoEl.textContent = 'DÉFICIT';
        tipoEl.style.color = '#dc3545';
        document.getElementById('radio_deficit').checked = true;
      }
    } else {
      panel.style.display = 'none';
    }
  }

  // Escuchar cambios en todos los inputs monetarios
  document.querySelectorAll('.money-input').forEach(el => {
    el.addEventListener('input', updateTotals);
  });
  // Calcular al cargar (en caso de old values)
  updateTotals();

  // ── Estructura familiar – agregar fila ──────────────────────────
  document.getElementById('btn-add-ef')?.addEventListener('click', function () {
    const tbody = document.getElementById('estructura-familiar-body');
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td><input type="text" name="ef_nombre[]" class="form-control form-control-sm"></td>
      <td><input type="text" name="ef_parentesco[]" class="form-control form-control-sm"></td>
      <td><input type="number" name="ef_edad[]" class="form-control form-control-sm" min="0" max="120" style="min-width:70px;"></td>
      <td>
        <select name="ef_sexo[]" class="form-select form-select-sm">
          <option value="">-</option>
          <option value="M">M</option>
          <option value="F">F</option>
        </select>
      </td>
      <td>
        <select name="ef_edo_civil[]" class="form-select form-select-sm">
          <option value="">—</option>
          <option value="Soltero(a)">Soltero(a)</option>
          <option value="Casado(a)">Casado(a)</option>
          <option value="Divorciado(a)">Divorciado(a)</option>
          <option value="Viudo(a)">Viudo(a)</option>
          <option value="Unión libre">Unión libre</option>
        </select>
      </td>
      <td><input type="text" name="ef_ocupacion[]" class="form-control form-control-sm"></td>
      <td><button type="button" class="btn btn-sm btn-ef-remove"
        style="padding:2px 7px;border:none;background:rgba(123,28,46,0.08);color:var(--mk-primary);border-radius:4px;font-size:13px;"
        title="Eliminar">×</button></td>
    `;
    tbody.appendChild(tr);
    tr.querySelector('.btn-ef-remove').addEventListener('click', () => tr.remove());
  });

  document.querySelectorAll('.btn-ef-remove').forEach(btn =>
    btn.addEventListener('click', () => btn.closest('tr').remove())
  );

  // ── Adicciones: agregar fila dinámica ──────────────────────────
  const periodosOpts = '<option value="">—</option>' +
    ['Al día','A la semana','Cada 2 semanas','Al mes','Ocasionalmente']
    .map(p => `<option value="${p}">${p}</option>`).join('');

  document.getElementById('btn-add-adiccion')?.addEventListener('click', function () {
    const tbody = document.getElementById('adicciones-body');
    const tr = document.createElement('tr');
    tr.className = 'adiccion-row';
    tr.innerHTML = `
      <td><input type="text" name="adiccion_tipo[]" class="form-control form-control-sm" placeholder="Tipo de adicción"></td>
      <td>
        <div class="d-flex gap-1">
          <input type="number" name="adiccion_cantidad[]" class="form-control form-control-sm" placeholder="0" min="0" style="width:70px;">
          <input type="text" name="adiccion_unidad[]" class="form-control form-control-sm" placeholder="Unidad / sustancia">
        </div>
      </td>
      <td>
        <select name="adiccion_frecuencia_periodo[]" class="form-select form-select-sm" style="min-width:120px;">${periodosOpts}</select>
      </td>
      <td><button type="button" style="padding:2px 7px;border:none;background:rgba(123,28,46,0.08);color:var(--mk-primary);border-radius:4px;font-size:13px;cursor:pointer;" title="Eliminar">×</button></td>
    `;
    tr.querySelector('button').addEventListener('click', () => tr.remove());
    tbody.appendChild(tr);
  });

  // ── Transporte ─────────────────────────────────────────────────
  const btnAddAuto = document.getElementById('btn-add-auto');

  function renumerarAutos() {
    document.querySelectorAll('#autos-body .auto-row').forEach((tr, idx) => {
      const numCell = tr.querySelector('td:first-child');
      if (numCell) numCell.textContent = idx + 1;
    });
    const cantEl = document.getElementById('cantidad-autos');
    if (cantEl) cantEl.value = document.querySelectorAll('#autos-body .auto-row').length;
  }

  let cat0AutoSet = false;

  function setBtnAuto(enabled) {
    if (!btnAddAuto) return;
    btnAddAuto.disabled      = !enabled;
    btnAddAuto.style.opacity = enabled ? '1' : '0.4';
  }

  function contarAutos() {
    return document.querySelectorAll('#autos-body .auto-row').length;
  }

  function aplicarCategoria() {
    const cat = document.querySelector('[name="auto_categoria"]:checked')?.value;

    if (!cat || cat === '0') {
      // Ninguno: limpiar tabla y bloquear botón
      document.querySelectorAll('#autos-body .auto-row').forEach(r => r.remove());
      renumerarAutos();
      setBtnAuto(false);
      return;
    }

    if (cat === '1') {
      // Máx 2: quitar filas sobrantes si las hay, luego verificar límite
      const rows = [...document.querySelectorAll('#autos-body .auto-row')];
      rows.slice(2).forEach(r => r.remove());
      renumerarAutos();
      setBtnAuto(contarAutos() < 2);
      return;
    }

    if (cat === '2') {
      // Sin límite
      setBtnAuto(true);
    }
  }

  // Bloquea / desbloquea los inputs y botones de la tabla de autos
  function bloquearTablaAutos(lock) {
    document.querySelectorAll('#autos-body input, #autos-body button').forEach(el => {
      el.disabled = lock;
      if (el.tagName === 'INPUT') {
        el.style.background = lock ? '#f5f5f5' : '';
        el.style.cursor     = lock ? 'not-allowed' : '';
      }
    });
  }

  function bloquearChipsAuto(lock) {
    document.querySelectorAll('.auto-cat-chip input').forEach(c => {
      c.disabled = lock;
      c.closest('.auto-cat-chip').style.opacity       = lock ? '0.4' : '1';
      c.closest('.auto-cat-chip').style.pointerEvents = lock ? 'none' : '';
    });
  }

  // Cambio en ¿Tiene auto?
  document.querySelectorAll('[name="tiene_auto"]').forEach(r =>
    r.addEventListener('change', function () {
      if (this.value === 'no') {
        document.getElementById('auto-cat-0').checked = true;
        cat0AutoSet = true;
        bloquearChipsAuto(true);
        bloquearTablaAutos(true);
        document.querySelectorAll('#autos-body .auto-row').forEach(r => r.remove());
        renumerarAutos();
        setBtnAuto(false);
        return;
      }

      // Sí: rehabilitar chips (1 y 2), bloquear "Ninguno" y desbloquear tabla
      bloquearChipsAuto(false);
      const chipNinguno = document.getElementById('auto-cat-0');
      if (chipNinguno) {
        chipNinguno.disabled = true;
        chipNinguno.closest('.auto-cat-chip').style.opacity       = '0.4';
        chipNinguno.closest('.auto-cat-chip').style.pointerEvents = 'none';
        if (chipNinguno.checked) chipNinguno.checked = false;
      }
      bloquearTablaAutos(false);

      // Deseleccionar cat-0 si fue puesto por el sistema
      if (cat0AutoSet) {
        document.getElementById('auto-cat-0').checked = false;
        cat0AutoSet = false;
      }

      aplicarCategoria();
    })
  );

  // Cambio en Categoría
  document.querySelectorAll('[name="auto_categoria"]').forEach(r =>
    r.addEventListener('change', aplicarCategoria)
  );

  // Botón agregar auto
  btnAddAuto?.addEventListener('click', function () {
    const tbody = document.getElementById('autos-body');
    const tr    = document.createElement('tr');
    tr.className = 'auto-row';
    tr.innerHTML = `
      <td style="font-size:12px;color:#6B5555;font-weight:500;text-align:center;"></td>
      <td><input type="text" name="auto_marca[]" class="form-control form-control-sm auto-field" placeholder="Marca"></td>
      <td><input type="text" name="auto_modelo[]" class="form-control form-control-sm auto-field" placeholder="Modelo"></td>
      <td><input type="number" name="auto_anio[]" class="form-control form-control-sm auto-anio-field" placeholder="Año" min="1990" max="2030" style="width:75px;"></td>
      <td><input type="text" name="auto_propietario[]" class="form-control form-control-sm auto-field" placeholder="Nombre propietario"></td>
      <td><button type="button" style="padding:2px 7px;border:none;background:rgba(123,28,46,0.08);color:var(--mk-primary);border-radius:4px;font-size:13px;cursor:pointer;" title="Eliminar">×</button></td>
    `;
    tr.querySelector('button').addEventListener('click', function () {
      tr.remove();
      renumerarAutos();
      calcularDiagnostico();
      const cat = document.querySelector('[name="auto_categoria"]:checked')?.value;
      if (cat === '1') setBtnAuto(contarAutos() < 2);
    });
    tr.querySelector('.auto-anio-field').addEventListener('input', calcularDiagnostico);
    tbody.appendChild(tr);
    renumerarAutos();
    const cat = document.querySelector('[name="auto_categoria"]:checked')?.value;
    if (cat === '1' && contarAutos() >= 2) setBtnAuto(false);
  });

  // Estado inicial
  (function () {
    const tieneAuto = document.querySelector('[name="tiene_auto"]:checked')?.value;
    if (tieneAuto === 'si') {
      bloquearChipsAuto(false);
      const chipNinguno = document.getElementById('auto-cat-0');
      if (chipNinguno) {
        chipNinguno.disabled = true;
        chipNinguno.closest('.auto-cat-chip').style.opacity       = '0.4';
        chipNinguno.closest('.auto-cat-chip').style.pointerEvents = 'none';
      }
      bloquearTablaAutos(false);
      aplicarCategoria();
    } else if (tieneAuto === 'no') {
      bloquearChipsAuto(true);
      bloquearTablaAutos(true);
      setBtnAuto(false);
    } else {
      // Sin respuesta: bloquear chips y tabla hasta que conteste
      bloquearChipsAuto(true);
      bloquearTablaAutos(true);
      setBtnAuto(false);
    }
  })();

  // ── Baños "Otro": mostrar campo de especificación ──────────────
  function toggleOtroText(radioName, radioVal, fieldId) {
    const field = document.getElementById(fieldId);
    if (!field) return;
    const selected = document.querySelector(`[name="${radioName}"]:checked`)?.value;
    const show = selected === radioVal;
    field.style.display = show ? '' : 'none';
    field.disabled = !show;
    if (!show) field.value = '';
  }

  document.querySelectorAll('[name="banos"]').forEach(r =>
    r.addEventListener('change', () => toggleOtroText('banos', 'Otro', 'banos-otro-text'))
  );
  toggleOtroText('banos', 'Otro', 'banos-otro-text');

  // ── Materiales "Otros": mostrar campo de especificación ─────────
  [['material_piso','piso-otro-text'],['material_muros','muros-otro-text'],['material_techo','techo-otro-text']]
    .forEach(([name, id]) => {
      document.querySelectorAll(`[name="${name}"]`).forEach(r =>
        r.addEventListener('change', () => toggleOtroText(name, '2', id))
      );
      toggleOtroText(name, '2', id);
    });

  // ── Empleo actual: deshabilitar campos si "No" ──────────────────
  const idsEmpleo = ['empresa-labora', 'antiguedad-cantidad', 'antiguedad-unidad', 'puesto-ocupa', 'horario-trabajo'];

  function actualizarEmpleo() {
    const val = document.querySelector('[name="empleo_actual"]:checked')?.value;
    const off = val !== 'si'; // bloqueado si "No" o sin respuesta
    idsEmpleo.forEach(id => {
      const el = document.getElementById(id);
      if (!el) return;
      el.disabled = off;
      el.style.background  = off ? '#f5f5f5' : '';
      el.style.cursor      = off ? 'not-allowed' : '';
      if (val === 'no') el.value = ''; // solo limpiar cuando selecciona explícitamente "No"
    });
  }
  document.querySelectorAll('[name="empleo_actual"]').forEach(r =>
    r.addEventListener('change', actualizarEmpleo)
  );
  actualizarEmpleo();

  // ── Categoría de ocupación: bloquear opciones según empleo ──────
  function actualizarCategoriaOcupacion() {
    const val = document.querySelector('[name="empleo_actual"]:checked')?.value;
    document.querySelectorAll('[name="ocupacion_categoria"]').forEach(radio => {
      const label = radio.closest('label');
      const esDesempleo = radio.value === '0';
      if (val === 'si') {
        // Con empleo: deshabilitar "Desempleado", limpiar si estaba seleccionado
        radio.disabled = esDesempleo;
        label.style.opacity       = esDesempleo ? '0.4' : '1';
        label.style.pointerEvents = esDesempleo ? 'none' : '';
        if (esDesempleo && radio.checked) radio.checked = false;
      } else if (val === 'no') {
        // Sin empleo: deshabilitar todo excepto "Desempleado", seleccionarlo automáticamente
        radio.disabled = !esDesempleo;
        label.style.opacity       = !esDesempleo ? '0.4' : '1';
        label.style.pointerEvents = !esDesempleo ? 'none' : '';
        if (!esDesempleo && radio.checked) radio.checked = false;
        if (esDesempleo) radio.checked = true;
      } else {
        // Sin respuesta: bloquear todo hasta que conteste la pregunta
        radio.disabled            = true;
        label.style.opacity       = '0.4';
        label.style.pointerEvents = 'none';
        radio.checked             = false;
      }
    });
  }

  document.querySelectorAll('[name="empleo_actual"]').forEach(r =>
    r.addEventListener('change', actualizarCategoriaOcupacion)
  );
  actualizarCategoriaOcupacion();

  // ── Cónyuge tiene empleo: deshabilitar campos si "No" ──────────
  const idsConyuge = ['conyuge-ocupacion', 'conyuge-empresa', 'conyuge-antiguedad-cantidad', 'conyuge-antiguedad-unidad', 'conyuge-ingreso'];

  function actualizarEmpleoConyuge() {
    const val = document.querySelector('[name="conyuge_tiene_empleo"]:checked')?.value;
    const off = val === 'no';
    idsConyuge.forEach(id => {
      const el = document.getElementById(id);
      if (!el) return;
      el.disabled = off;
      el.style.background = off ? '#f5f5f5' : '';
      if (off) el.value = '';
    });
    if (off) {
      const cell = document.getElementById('ingreso-conyuge-cell');
      if (cell) { cell.value = ''; updateTotals(); }
    }
  }
  document.querySelectorAll('[name="conyuge_tiene_empleo"]').forEach(r =>
    r.addEventListener('change', actualizarEmpleoConyuge)
  );
  actualizarEmpleoConyuge();

  // ── Asistencia médica: habilitar/deshabilitar campos por institución ──
  function actualizarSalud(key) {
    const esSi = document.querySelector(`[name="${key}"][value="si"]`)?.checked;
    const miem  = document.getElementById(`salud-miem-${key}`);
    if (miem) {
      miem.disabled        = !esSi;
      miem.style.background = esSi ? '' : '#f5f5f5';
      if (!esSi) miem.value = '';
    }
    if (key === 'consulta_particular') {
      const monto = document.getElementById('salud-monto-particular');
      if (monto) {
        monto.disabled        = !esSi;
        monto.style.background = esSi ? '' : '#f5f5f5';
        if (!esSi) monto.value = '';
      }
    }
  }

  document.querySelectorAll('.salud-radio').forEach(r =>
    r.addEventListener('change', () => actualizarSalud(r.dataset.key))
  );
  // Estado inicial
  ['issste','imss','seguro_popular','consulta_particular'].forEach(actualizarSalud);

  // ── Ingreso mensual neto + otros ingresos → tabla Solicitante ──
  const ingresoMensualSrc  = document.querySelector('[name="ingreso_mensual"]');
  const otrosIngresosSrc   = document.querySelector('[name="otros_ingresos"]');
  const ingresoSolCell     = document.getElementById('ingreso-solicitante-cell');

  function actualizarIngresoSolicitante() {
    if (!ingresoSolCell) return;
    const base  = parseMoney(ingresoMensualSrc?.value);
    const otros = parseMoney(otrosIngresosSrc?.value);
    const total = base + otros;
    ingresoSolCell.value = total > 0 ? formatMoney(total) : '';
    updateTotals();
  }

  ingresoMensualSrc?.addEventListener('input', actualizarIngresoSolicitante);
  otrosIngresosSrc?.addEventListener('input', actualizarIngresoSolicitante);

  // ── Ingreso cónyuge → tabla Cónyuge ────────────────────────────
  const ingresoConyugeSrc  = document.querySelector('[name="conyuge_ingreso"]');
  const ingresoConygueCell = document.getElementById('ingreso-conyuge-cell');
  if (ingresoConyugeSrc && ingresoConygueCell) {
    ingresoConyugeSrc.addEventListener('input', function () {
      ingresoConygueCell.value = this.value;
      updateTotals();
    });
  }

  // ── Otro aporta: deshabilitar Hijos y Otros si "No" ────────────
  function actualizarOtroAporta() {
    const val = document.querySelector('[name="otro_aporta"]:checked')?.value;
    const off = val === 'no';
    ['ingreso-hijos-cell', 'ingreso-otros-cell'].forEach(id => {
      const el = document.getElementById(id);
      if (!el) return;
      el.disabled = off;
      el.style.background = off ? '#f5f5f5' : '';
      if (off) el.value = '';
    });
    updateTotals();
  }
  document.querySelectorAll('[name="otro_aporta"]').forEach(r =>
    r.addEventListener('change', actualizarOtroAporta)
  );
  actualizarOtroAporta();

  // ── Tipo de vivienda: inhabilitar detalles cuando es vecindad ──
  function aplicarTipoVivienda() {
    const val = document.querySelector('[name="tipo_vivienda"]:checked')?.value;
    const esVecindad = val === '0';

    const secciones = ['vivienda-regimen-col', 'vivienda-espacio-col', 'vivienda-detalles-section'];
    secciones.forEach(id => {
      const el = document.getElementById(id);
      if (!el) return;
      el.style.opacity        = esVecindad ? '0.4' : '';
      el.style.pointerEvents  = esVecindad ? 'none' : '';
    });

    const campos = [
      '[name="regimen_vivienda_score"]',
      '[name="espacio_habitaciones"]',
      '[name="caracteristicas_vivienda[]"]',
      '[name="banos"]',
      '[name="banos_otro_especifica"]',
      '[name="otros_espacios"]',
      '[name="material_piso"]',
      '[name="material_muros"]',
      '[name="material_techo"]',
      '[name="material_piso_otro"]',
      '[name="material_muros_otro"]',
      '[name="material_techo_otro"]',
    ];
    campos.forEach(sel => {
      document.querySelectorAll(sel).forEach(el => { el.disabled = esVecindad; });
    });

    calcularDiagnostico();
  }

  document.querySelectorAll('[name="tipo_vivienda"]').forEach(r =>
    r.addEventListener('change', aplicarTipoVivienda)
  );

  // ── Scoring: calcular diagnóstico ─────────────────────────────
  function calcularDiagnostico() {
    // ─ Nivel I: Ingresos ─
    const ingresoTotal = parseMoney(document.getElementById('ingreso_total')?.value || '');
    let ingPts = 0;
    if      (ingresoTotal > 27000) ingPts = 3;
    else if (ingresoTotal > 18000) ingPts = 2;
    else if (ingresoTotal >  9000) ingPts = 1;

    // ─ Nivel I: Balance ─
    const balPts = document.getElementById('radio_superavit')?.checked ? 1 : 0;
    const nivel1 = ingPts + balPts;

    // ─ Nivel II: Vehículos año 2020+ ─
    let autos2020 = 0;
    document.querySelectorAll('#autos-body .auto-row').forEach(tr => {
      const anioEl = tr.querySelector('[name="auto_anio[]"]');
      if (anioEl && parseInt(anioEl.value || '0') >= 2020) autos2020++;
    });
    const nivel2 = autos2020 >= 2 ? 2 : autos2020;

    // ─ Nivel III: Vivienda ─
    const tipoViv = document.querySelector('[name="tipo_vivienda"]:checked')?.value;
    let nivel3 = 0;
    if (tipoViv !== '0' && tipoViv !== undefined && tipoViv !== '') {
      nivel3 = parseInt(document.querySelector('[name="regimen_vivienda_score"]:checked')?.value || '0');
    }

    const total = nivel1 + nivel2 + nivel3;

    // ─ Tablas de costo por renglón (valores exactos del tabulador físico) ─
    // Nivel I (Ingreso y egreso familiar): pts 0-4
    const N1_TABLA = [6000, 6000, 9421.05, 12842.11, 16263.16];
    // Nivel II (Transporte): pts 0-2  (0 = No aplica)
    const N2_TABLA = [0, 3421.05, 6842];
    // Nivel III (Vivienda): 0=vecindad/No aplica, 1=una casa/No aplica, 2=más de 1 casa
    const N3_TABLA = [0, 0, 6842];

    const n1Costo = N1_TABLA[Math.min(nivel1, N1_TABLA.length - 1)] ?? 0;
    const n2Costo = N2_TABLA[Math.min(nivel2, N2_TABLA.length - 1)] ?? 0;
    const n3Costo = N3_TABLA[Math.min(nivel3, N3_TABLA.length - 1)] ?? 0;
    const costoBase35 = n1Costo + n2Costo + n3Costo;

    // ─ Días: TCA o Ludopatía con cantidad > 0 → 45 días ─
    let dias = 35;
    let padecimiento = 'Otro';
    document.querySelectorAll('[name="adiccion_tipo[]"]').forEach(tipoEl => {
      const tipo = tipoEl.value.toLowerCase().trim();
      if (tipo === 'tca' || tipo === 'ludopatía' || tipo === 'ludopatia') {
        const tr = tipoEl.closest('tr');
        const cant = parseFloat(tr?.querySelector('[name="adiccion_cantidad[]"]')?.value || '0');
        if (cant > 0) {
          dias = 45;
          padecimiento = tipoEl.value;
        }
      }
    });

    // ─ Costo final: (base/35)×días + kit de material ─
    const KIT_MATERIAL = 550;
    const costoFinal = Math.round(((costoBase35 / 35) * dias + KIT_MATERIAL) * 100) / 100;

    // ─ Helpers de formato ─
    const fmt    = n => `$ ${n.toLocaleString('es-MX', {minimumFractionDigits:2, maximumFractionDigits:2})}`;
    const fmtNA  = (n, label) => n > 0 ? fmt(n) : label ?? 'No aplica';

    // ─ Actualizar display ─
    const set = (id, val) => { const el = document.getElementById(id); if (el) el.textContent = val; };
    set('dx-nivel1-pts',   nivel1);
    set('dx-nivel1-monto', fmt(n1Costo));
    set('dx-nivel1-desc',  `Ingresos $${ingresoTotal.toLocaleString('es-MX')} → ${ingPts} pt(s)  +  balance: ${balPts} pt(s)`);
    set('dx-nivel2-pts',   nivel2);
    set('dx-nivel2-monto', fmtNA(n2Costo));
    set('dx-nivel2-desc',  `${autos2020} vehículo(s) con año ≥ 2020`);
    set('dx-nivel3-pts',   nivel3);
    set('dx-nivel3-monto', fmtNA(n3Costo));
    const n3Labels = ['0 pts – Vecindad / Condominio (No aplica)', '1 pt – Una casa propia', '2 pts – Más de 1 casa'];
    set('dx-nivel3-desc', tipoViv === '0' ? n3Labels[0] : (n3Labels[nivel3] ?? n3Labels[0]));

    // ─ Chips de puntaje en cada sección (solo display, no se guardan) ─
    document.querySelectorAll('[id^="ing-pts-"]').forEach(r => { r.checked = false; });
    const ingChip = document.getElementById('ing-pts-' + ingPts);
    if (ingChip) ingChip.checked = true;
    set('chip-nivel2-pts', nivel2);
    set('chip-nivel3-pts', nivel3);

    set('dx-total-pts',   total);
    set('dx-total-monto', fmt(costoBase35));
    set('dx-dias',        `${dias}`);
    set('dx-costo-base',  fmt(costoBase35));
    set('dx-costo-final', fmt(costoFinal));

    // ─ Actualizar inputs ocultos ─
    const setHidden = (id, val) => { const el = document.getElementById(id); if (el) el.value = val; };
    setHidden('hidden_nivel1_pts',       nivel1);
    setHidden('hidden_nivel2_pts',       nivel2);
    setHidden('hidden_nivel3_pts',       nivel3);
    setHidden('hidden_puntos',           total);
    setHidden('hidden_dias_tratamiento', dias);
    setHidden('hidden_costo_tratamiento', costoFinal.toFixed(2));
  }

  // Wire: eventos que afectan el scoring
  document.querySelectorAll('[name="balance_tipo"]').forEach(r =>
    r.addEventListener('change', calcularDiagnostico)
  );
  document.querySelectorAll('[name="regimen_vivienda_score"]').forEach(r =>
    r.addEventListener('change', calcularDiagnostico)
  );
  document.querySelectorAll('.auto-anio-field').forEach(el =>
    el.addEventListener('input', calcularDiagnostico)
  );
  // TCA/Ludopatía cantidad — índices 1 y 2 en la tabla fija
  document.querySelectorAll('#adicciones-body [name="adiccion_cantidad[]"]').forEach(el =>
    el.addEventListener('input', calcularDiagnostico)
  );

  // Llamar updateTotals también dispara calcularDiagnostico (encadenado)
  const _origUpdateTotals = updateTotals;
  // Calcular scoring al inicio
  calcularDiagnostico();
  // Calcular scoring después de cada actualización de totales
  document.querySelectorAll('.money-input').forEach(el =>
    el.addEventListener('input', calcularDiagnostico)
  );
  // Aplicar estado inicial tipo_vivienda
  aplicarTipoVivienda();

  // ── Fecha de nacimiento solicitante → edad automática ──────────
  (function () {
    const fechaInput = document.getElementById('solicitante_fecha_nac');
    const edadInput  = document.getElementById('se_edad');
    const errorEl    = document.getElementById('solicitante_edad_error');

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
      if (!fechaInput || !edadInput) return;
      const edad = calcularEdad(fechaInput.value);
      if (edad === null) { edadInput.value = ''; return; }

      let msg = '';
      if (isNaN(edad))    msg = 'La fecha de nacimiento no puede ser futura.';
      else if (edad > 120) msg = 'Fecha de nacimiento no válida (más de 120 años).';
      else if (edad < 18)  msg = 'El solicitante debe ser mayor de 18 años.';

      edadInput.value = (isNaN(edad) || edad > 120) ? '' : edad;
      if (errorEl) { errorEl.textContent = msg; errorEl.style.display = msg ? 'block' : 'none'; }
      fechaInput.setCustomValidity(msg);
    }

    fechaInput?.addEventListener('change', actualizarEdad);
    actualizarEdad();
  })();

  // ── Fecha de nacimiento beneficiario → edad automática ─────────
  (function () {
    const fechaInput = document.getElementById('beneficiario_fecha_nac');
    const edadInput  = document.querySelector('[name="beneficiario_edad"]');
    const errorEl    = document.getElementById('beneficiario_edad_error');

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
      if (!fechaInput || !edadInput) return;
      const edad = calcularEdad(fechaInput.value);
      if (edad === null) { edadInput.value = ''; return; }

      let msg = '';
      if (isNaN(edad))    msg = 'La fecha de nacimiento no puede ser futura.';
      else if (edad > 120) msg = 'Fecha de nacimiento no válida (más de 120 años).';
      else if (edad < 14)  msg = 'El beneficiario debe ser mayor de 14 años.';

      edadInput.value = (isNaN(edad) || edad > 120) ? '' : edad;
      if (errorEl) { errorEl.textContent = msg; errorEl.style.display = msg ? 'block' : 'none'; }
      fechaInput.setCustomValidity(msg);
    }

    fechaInput?.addEventListener('change', actualizarEdad);
    actualizarEdad();
  })();

  // ── Deseleccionar radio al hacer clic sobre uno ya marcado ──────
  // Para radios visibles el mousedown llega al input.
  // Para radios hidden (chips) el clic llega al <label> que los envuelve,
  // por eso registramos el mousedown en el label en ese caso.
  document.querySelectorAll('form input[type="radio"]').forEach(radio => {
    const mousedownTarget = radio.hasAttribute('hidden')
      ? radio.closest('label')
      : radio;

    if (mousedownTarget) {
      mousedownTarget.addEventListener('mousedown', function () {
        radio.dataset.wasChecked = radio.checked ? 'true' : 'false';
      });
    }

    radio.addEventListener('click', function () {
      if (this.dataset.wasChecked === 'true') {
        this.checked = false;
        this.dataset.wasChecked = 'false';
        this.dispatchEvent(new Event('change', { bubbles: true }));
      }
    });
  });

  // ── Agregar familiar con ingreso extra ─────────────────────────
  document.getElementById('btn-add-ingreso')?.addEventListener('click', function () {
    const tbody = document.getElementById('ingreso-extra-body');
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td><input type="text" name="ingreso_extra_label[]" class="form-control form-control-sm" placeholder="Familiar..."></td>
      <td>
        <div style="display:flex;gap:4px;align-items:center;">
          <input type="text" name="ingreso_extra_monto[]" class="form-control form-control-sm ingreso-item money-input" placeholder="$ 0.00">
          <button type="button" style="padding:2px 7px;border:none;background:rgba(123,28,46,0.08);color:var(--mk-primary);border-radius:4px;font-size:13px;cursor:pointer;flex-shrink:0;" title="Eliminar">×</button>
        </div>
      </td>
    `;
    tr.querySelector('button').addEventListener('click', function () {
      tr.remove();
      updateTotals();
    });
    tr.querySelector('.money-input').addEventListener('input', updateTotals);
    tbody.appendChild(tr);
  });

});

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

// Validación: solo números en campos CP, teléfonos y celulares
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
