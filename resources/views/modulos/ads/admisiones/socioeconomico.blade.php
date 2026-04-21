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

<form method="POST"
      action="{{ route('ADS.Admisiones.socioeconomico.store', $llamada->id_llamada) }}"
      id="se-form"
      enctype="multipart/form-data">
@csrf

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
            <label class="mk-label">Fecha</label>
            <input type="date" name="se_fecha" class="form-control" value="{{ old('se_fecha', date('Y-m-d')) }}">
          </div>
          <div class="col-md-8">
            <label class="mk-label">Nombre completo (Ap. Paterno · Ap. Materno · Nombre(s))</label>
            <input type="text" name="se_nombre_completo" class="form-control"
              placeholder="Apellido Paterno   Apellido Materno   Nombre(s)"
              value="{{ old('se_nombre_completo', $personaSolicitante->nombre ?? '') }}">
          </div>
          <div class="col-md-4">
            <label class="mk-label">Fecha de nacimiento</label>
            <input type="date" name="fecha_nacimiento" class="form-control"
              value="{{ old('fecha_nacimiento', $personaSolicitante->fecha_nac ?? '') }}">
          </div>
          <div class="col-md-4">
            <label class="mk-label">Lugar de nacimiento</label>
            <input type="text" name="lugar_nacimiento" class="form-control" placeholder="Ciudad / Estado"
              value="{{ old('lugar_nacimiento', $personaSolicitante->lugar_nacimiento ?? '') }}">
          </div>
          <div class="col-md-1">
            <label class="mk-label">Edad</label>
            <input type="number" name="se_edad" class="form-control" placeholder="0"
              value="{{ old('se_edad', $personaSolicitante->edad ?? '') }}">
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
        <input type="text" name="escolaridad_se" class="form-control" placeholder="Último grado"
          value="{{ old('escolaridad_se', $personaSolicitante->escolaridad ?? '') }}">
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
        <input type="text" name="cp" class="form-control"
          placeholder="5 dígitos"
          pattern="[0-9]{5}"
          maxlength="5"
          value="{{ old('cp', $personaSolicitante->cp ?? '') }}">
      </div>
      <div class="col-md-4">
        <label class="mk-label">Estado</label>
        <input type="text" name="estado_se" class="form-control"
          value="{{ old('estado_se', $personaSolicitante->lugar ?? '') }}">
      </div>
      <div class="col-md-4">
        <label class="mk-label">Tel. fijo</label>
        <input type="tel" name="tel_fijo" class="form-control"
          placeholder="10 dígitos"
          pattern="[0-9]{10}"
          maxlength="10"
          value="{{ old('tel_fijo', $personaSolicitante->tel_casa ?? '') }}">
      </div>
      <div class="col-md-4">
        <label class="mk-label">Celular</label>
        <input type="tel" name="celular_se" class="form-control"
          placeholder="10 dígitos"
          pattern="[0-9]{10}"
          maxlength="10"
          value="{{ old('celular_se', $personaSolicitante->celular ?? '') }}">
      </div>
      <div class="col-md-6">
        <label class="mk-label">¿Cuenta con tarjeta? (crédito, débito, ahorro)</label>
        <input type="text" name="tarjeta" class="form-control"
          placeholder="Especificar tipo(s)" value="{{ old('tarjeta') }}">
      </div>
      <div class="col-md-6">
        <label class="mk-label">Referencias</label>
        <input type="text" name="referencias_solicitante" class="form-control"
          placeholder="Nombre y teléfono de referencias" value="{{ old('referencias_solicitante') }}">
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
        <input type="date" name="beneficiario_fecha_nac" class="form-control"
          value="{{ old('beneficiario_fecha_nac', $personaAspirante->fecha_nac ?? '') }}">
      </div>
      <div class="col-md-3">
        <label class="mk-label">Lugar de nacimiento</label>
        <input type="text" name="beneficiario_lugar_nac" class="form-control"
          placeholder="Ciudad / Estado"
          value="{{ old('beneficiario_lugar_nac', $personaAspirante->lugar_nacimiento ?? '') }}">
      </div>
      <div class="col-md-2">
        <label class="mk-label">Edad</label>
        <input type="number" name="beneficiario_edad" class="form-control" placeholder="0" min="0" max="120"
          value="{{ old('beneficiario_edad', $personaAspirante->edad ?? '') }}">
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
        <input type="text" name="beneficiario_escolaridad" class="form-control" placeholder="Último grado"
          value="{{ old('beneficiario_escolaridad', $personaAspirante->escolaridad ?? '') }}">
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
        <input type="tel" name="beneficiario_tel_fijo" class="form-control"
          placeholder="10 dígitos"
          pattern="[0-9]{10}"
          maxlength="10"
          value="{{ old('beneficiario_tel_fijo', $personaAspirante->tel_contacto ?? '') }}">
      </div>
      <div class="col-md-6">
        <label class="mk-label">Celular</label>
        <input type="tel" name="beneficiario_celular" class="form-control"
          placeholder="10 dígitos"
          pattern="[0-9]{10}"
          maxlength="10"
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
          @php $efRows = old('ef_nombre', ['','','']); @endphp
          @foreach($efRows as $i => $efNombre)
          <tr>
            <td><input type="text" name="ef_nombre[]" class="form-control form-control-sm" value="{{ $efNombre }}"></td>
            <td><input type="text" name="ef_parentesco[]" class="form-control form-control-sm" value="{{ old('ef_parentesco.'.$i) }}"></td>
            <td><input type="number" name="ef_edad[]" class="form-control form-control-sm" min="0" max="120" style="min-width:70px;" value="{{ old('ef_edad.'.$i) }}"></td>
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
              {{ old('empleo_actual') === $val ? 'checked' : '' }}
              style="accent-color:var(--mk-primary);">
            {{ $label }}
          </label>
          @endforeach
        </div>
      </div>
      <div class="col-md-5">
        <label class="mk-label">Empresa en la que labora</label>
        <input type="text" name="empresa_labora" class="form-control"
          placeholder="Nombre de la empresa" value="{{ old('empresa_labora') }}">
      </div>
      <div class="col-md-4">
        <label class="mk-label">Antigüedad</label>
        <input type="text" name="antiguedad" class="form-control"
          placeholder="Ej. 2 años 3 meses" value="{{ old('antiguedad') }}">
      </div>
      <div class="col-md-4">
        <label class="mk-label">Puesto que ocupa</label>
        <input type="text" name="puesto_ocupa" class="form-control"
          placeholder="Cargo / puesto" value="{{ old('puesto_ocupa') }}">
      </div>
      <div class="col-md-4">
        <label class="mk-label">Horario de trabajo</label>
        <input type="text" name="horario_trabajo" class="form-control"
          placeholder="Ej. 9:00 - 18:00" value="{{ old('horario_trabajo') }}">
      </div>
      <div class="col-md-4">
        <label class="mk-label">No. de dependientes económicos</label>
        <input type="number" name="dependientes_economicos" class="form-control"
          placeholder="0" value="{{ old('dependientes_economicos', 0) }}">
      </div>
      <div class="col-md-6">
        <label class="mk-label">Ingreso mensual neto</label>
        <input type="text" name="ingreso_mensual" class="form-control"
          placeholder="$ 0.00" value="{{ old('ingreso_mensual') }}">
      </div>
      <div class="col-md-6">
        <label class="mk-label">Otros ingresos</label>
        <input type="text" name="otros_ingresos" class="form-control"
          placeholder="$ 0.00" value="{{ old('otros_ingresos') }}">
      </div>
    </div>

    <hr class="mk-divider">
    <label class="mk-label mb-2">Categoría de ocupación</label>
    <div class="d-flex flex-wrap gap-2">
      @foreach(['0'=>'Desempleado','1'=>'Empleo Temporal / Obrero / Empleado','2'=>'Profesional','3'=>'Empresario'] as $val => $label)
      <label class="mk-chip-label">
        <input type="radio" name="ocupacion_categoria" value="{{ $val }}"
          {{ old('ocupacion_categoria') === $val ? 'checked' : '' }} hidden>
        <span class="mk-chip">{{ $val }} – {{ $label }}</span>
      </label>
      @endforeach
    </div>

    <hr class="mk-divider">
    <label class="mk-label mb-2">Datos del cónyuge</label>
    <div class="row g-3">
      <div class="col-md-4">
        <label class="mk-label">Ocupación del cónyuge</label>
        <input type="text" name="conyuge_ocupacion" class="form-control"
          placeholder="Ocupación" value="{{ old('conyuge_ocupacion') }}">
      </div>
      <div class="col-md-4">
        <label class="mk-label">Empresa donde labora</label>
        <input type="text" name="conyuge_empresa" class="form-control"
          placeholder="Empresa" value="{{ old('conyuge_empresa') }}">
      </div>
      <div class="col-md-4">
        <label class="mk-label">Antigüedad</label>
        <input type="text" name="conyuge_antiguedad" class="form-control"
          placeholder="Ej. 1 año" value="{{ old('conyuge_antiguedad') }}">
      </div>
      <div class="col-md-6">
        <label class="mk-label">Ingreso mensual neto (cónyuge)</label>
        <input type="text" name="conyuge_ingreso" class="form-control"
          placeholder="$ 0.00" value="{{ old('conyuge_ingreso') }}">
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
              {{ old('otro_aporta') === $val ? 'checked' : '' }}
              style="accent-color:var(--mk-primary);">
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
            <td><input type="text" name="aporte_cantidad[]" class="form-control form-control-sm aporte-item money-input" placeholder="$ 0.00" value="{{ old('aporte_cantidad.'.$i) }}"></td>
          </tr>
          @endfor
          <tr style="background:rgba(123,28,46,0.04);">
            <td style="font-size:12px;font-weight:600;color:var(--mk-primary);">TOTAL APORTACIONES</td>
            <td><input type="text" id="aporte_total_display" class="form-control form-control-sm" placeholder="$ 0.00" readonly style="background:#f9f0f2;font-weight:600;color:var(--mk-primary);"></td>
          </tr>
        </tbody>
      </table>
    </div>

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
                <td><input type="text" name="ingreso_{{ \Str::slug($ing,'_') }}" class="form-control form-control-sm ingreso-item money-input" placeholder="$ 0.00" value="{{ old('ingreso_'.\Str::slug($ing,'_')) }}"></td>
              </tr>
              @endforeach
              <tr style="background:rgba(123,28,46,0.04);">
                <td style="font-size:12px;font-weight:600;color:var(--mk-primary);">TOTAL</td>
                <td><input type="text" name="ingreso_total" id="ingreso_total" class="form-control form-control-sm" placeholder="$ 0.00" readonly style="background:#f9f0f2;font-weight:600;color:var(--mk-primary);" value="{{ old('ingreso_total') }}"></td>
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
                <td><input type="text" name="egreso_{{ \Str::slug($eg,'_') }}" class="form-control form-control-sm egreso-item money-input" placeholder="$ 0.00" value="{{ old('egreso_'.\Str::slug($eg,'_')) }}"></td>
              </tr>
              @endforeach
              <tr style="background:rgba(123,28,46,0.04);">
                <td style="font-size:12px;font-weight:600;color:var(--mk-primary);">TOTAL</td>
                <td><input type="text" name="egreso_total" id="egreso_total" class="form-control form-control-sm" placeholder="$ 0.00" readonly style="background:#f9f0f2;font-weight:600;color:var(--mk-primary);" value="{{ old('egreso_total') }}"></td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="d-flex gap-2 mt-2">
          <label class="mk-chip-label">
            <input type="radio" name="balance_tipo" value="deficit" id="radio_deficit" {{ old('balance_tipo') === 'deficit' ? 'checked' : '' }} hidden>
            <span class="mk-chip" style="font-size:11px;">0 – Déficit</span>
          </label>
          <label class="mk-chip-label">
            <input type="radio" name="balance_tipo" value="superavit" id="radio_superavit" {{ old('balance_tipo') === 'superavit' ? 'checked' : '' }} hidden>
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
    <div class="row g-3">
      <div class="col-md-3">
        <label class="mk-label">¿Cuenta con automóvil?</label>
        <div class="d-flex gap-3 mt-2">
          @foreach(['si'=>'Sí','no'=>'No'] as $val => $label)
          <label class="d-flex align-items-center gap-1" style="font-size:13px;cursor:pointer;">
            <input type="radio" name="tiene_auto" value="{{ $val }}"
              {{ old('tiene_auto') === $val ? 'checked' : '' }}
              style="accent-color:var(--mk-primary);">
            {{ $label }}
          </label>
          @endforeach
        </div>
      </div>
      <div class="col-md-3">
        <label class="mk-label">Cantidad</label>
        <input type="number" name="cantidad_autos" class="form-control"
          placeholder="0" value="{{ old('cantidad_autos', 0) }}">
      </div>
      <div class="col-md-6">
        <label class="mk-label">Categoría</label>
        <div class="d-flex flex-wrap gap-2 mt-1">
          @foreach(['0'=>'Ninguno','1'=>'1-2 autos','2'=>'Más de 2 autos'] as $val => $label)
          <label class="mk-chip-label">
            <input type="radio" name="auto_categoria" value="{{ $val }}"
              {{ old('auto_categoria') === $val ? 'checked' : '' }} hidden>
            <span class="mk-chip" style="font-size:11px;">{{ $val }} – {{ $label }}</span>
          </label>
          @endforeach
        </div>
      </div>
      @for($i = 1; $i <= 2; $i++)
      <div class="col-md-4">
        <label class="mk-label">Auto {{ $i }} – Marca</label>
        <input type="text" name="auto_marca_{{ $i }}" class="form-control"
          placeholder="Marca" value="{{ old('auto_marca_'.$i) }}">
      </div>
      <div class="col-md-4">
        <label class="mk-label">Modelo</label>
        <input type="text" name="auto_modelo_{{ $i }}" class="form-control"
          placeholder="Año / modelo" value="{{ old('auto_modelo_'.$i) }}">
      </div>
      <div class="col-md-4">
        <label class="mk-label">Propietario</label>
        <input type="text" name="auto_propietario_{{ $i }}" class="form-control"
          placeholder="Nombre propietario" value="{{ old('auto_propietario_'.$i) }}">
      </div>
      @endfor
    </div>
  </div>
</div>

{{-- ── III. SALUD Y ADICCIONES ─────────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>III. Salud y adicciones</div>
  <div class="card-body">
    <label class="mk-label mb-2">Asistencia médica</label>
    <div class="row g-3">
      <div class="col-md-3">
        <label class="mk-label">ISSSTE</label>
        <input type="text" name="issste" class="form-control"
          placeholder="No. / observación" value="{{ old('issste') }}">
      </div>
      <div class="col-md-3">
        <label class="mk-label">IMSS</label>
        <input type="text" name="imss" class="form-control"
          placeholder="No. / observación" value="{{ old('imss') }}">
      </div>
      <div class="col-md-3">
        <label class="mk-label">Seguro Popular</label>
        <input type="text" name="seguro_popular" class="form-control"
          placeholder="No. / observación" value="{{ old('seguro_popular') }}">
      </div>
      <div class="col-md-3">
        <label class="mk-label">Consulta particular</label>
        <input type="text" name="consulta_particular" class="form-control"
          placeholder="Sí / No / Frecuencia" value="{{ old('consulta_particular') }}">
      </div>
      <div class="col-md-4">
        <label class="mk-label">Monto en consultas</label>
        <input type="text" name="monto_consultas" class="form-control"
          placeholder="$ 0.00" value="{{ old('monto_consultas') }}">
      </div>
      <div class="col-md-4">
        <label class="mk-label">Otros (médicos / servicios)</label>
        <input type="text" name="otros_salud" class="form-control"
          placeholder="Especificar" value="{{ old('otros_salud') }}">
      </div>
      <div class="col-md-4">
        <label class="mk-label">Miembros con asistencia médica</label>
        <input type="number" name="miembros_asistencia_medica" class="form-control"
          placeholder="0" value="{{ old('miembros_asistencia_medica', 0) }}">
      </div>
    </div>

    <hr class="mk-divider">
    <label class="mk-label mb-2">Adicciones (cantidad y frecuencia)</label>
    <div class="row g-3">
      <div class="col-md-6">
        <label class="mk-label">Alcoholismo</label>
        <input type="text" name="adiccion_alcoholismo" class="form-control"
          placeholder="Cantidad y frecuencia" value="{{ old('adiccion_alcoholismo') }}">
      </div>
      <div class="col-md-6">
        <label class="mk-label">TCA / Ludopatía</label>
        <input type="text" name="adiccion_tca_ludopatia" class="form-control"
          placeholder="Cantidad y frecuencia" value="{{ old('adiccion_tca_ludopatia') }}">
      </div>
      <div class="col-md-6">
        <label class="mk-label">Drogadicción</label>
        <input type="text" name="adiccion_drogadiccion" class="form-control"
          placeholder="Cantidad y frecuencia" value="{{ old('adiccion_drogadiccion') }}">
      </div>
      <div class="col-md-6">
        <label class="mk-label">Otros</label>
        <input type="text" name="adiccion_otros" class="form-control"
          placeholder="Cantidad y frecuencia" value="{{ old('adiccion_otros') }}">
      </div>
      <div class="col-12">
        <label class="mk-label">Relación familiar (descripción)</label>
        <textarea name="relacion_familiar" class="form-control" rows="2"
          placeholder="Describa la dinámica familiar...">{{ old('relacion_familiar') }}</textarea>
      </div>
    </div>
  </div>
</div>

{{-- ── IV. VIVIENDA ──────────────────────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>IV. Vivienda</div>
  <div class="card-body">
    <div class="row g-3">
      <div class="col-md-4">
        <label class="mk-label">Régimen de vivienda</label>
        <div class="d-flex flex-column gap-1 mt-1">
          @foreach(['0'=>'Sin vivienda / Familiar / Prestada / Rentada','1'=>'Propia','2'=>'Más de 1 vivienda'] as $val => $label)
          <label class="mk-chip-label">
            <input type="radio" name="regimen_vivienda_score" value="{{ $val }}"
              {{ old('regimen_vivienda_score') === $val ? 'checked' : '' }} hidden>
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
            <input type="radio" name="tipo_vivienda" value="{{ $val }}"
              {{ old('tipo_vivienda') === $val ? 'checked' : '' }} hidden>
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
            <input type="radio" name="espacio_habitaciones" value="{{ $val }}"
              {{ old('espacio_habitaciones') === $val ? 'checked' : '' }} hidden>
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
            <input type="radio" name="banos" value="{{ $b }}"
              {{ old('banos') === $b ? 'checked' : '' }} hidden>
            <span class="mk-chip" style="font-size:11px;">{{ $b }}</span>
          </label>
          @endforeach
        </div>
      </div>
      <div class="col-md-8">
        <label class="mk-label">Otros espacios</label>
        <input type="text" name="otros_espacios" class="form-control"
          placeholder="Especificar otros espacios" value="{{ old('otros_espacios') }}">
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
              {{ old('material_piso') === $val ? 'checked' : '' }} hidden>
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
            <input type="radio" name="material_muros" value="{{ $val }}"
              {{ old('material_muros') === $val ? 'checked' : '' }} hidden>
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
            <input type="radio" name="material_techo" value="{{ $val }}"
              {{ old('material_techo') === $val ? 'checked' : '' }} hidden>
            <span class="mk-chip" style="font-size:11px;">{{ $val }} – {{ $label }}</span>
          </label>
          @endforeach
        </div>
      </div>
    </div>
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

{{-- ── REFERENCIAS PERSONALES ──────────────────────────────────────── --}}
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
            <td><input type="tel" name="ref_telefono[]" class="form-control form-control-sm"
              placeholder="10 dígitos" pattern="[0-9]{10}" maxlength="10"
              value="{{ old('ref_telefono.'.$i) }}"></td>
            <td><input type="text" name="ref_relacion[]" class="form-control form-control-sm" value="{{ old('ref_relacion.'.$i) }}"></td>
            <td><input type="text" name="ref_tiempo[]" class="form-control form-control-sm" placeholder="Ej. 5 años" value="{{ old('ref_tiempo.'.$i) }}"></td>
          </tr>
          @endfor
        </tbody>
      </table>
    </div>
  </div>
</div>

{{-- ── VI. DIAGNÓSTICO ─────────────────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>VI. Diagnóstico</div>
  <div class="card-body">
    <textarea name="diagnostico_observaciones" class="form-control" rows="5"
      placeholder="Diagnóstico socioeconómico...">{{ old('diagnostico_observaciones') }}</textarea>
  </div>
</div>

{{-- ── VII. OBSERVACIONES DEL TRABAJADOR SOCIAL ───────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>VII. Observaciones del trabajador social</div>
  <div class="card-body">
    <textarea name="observaciones_trabajador_social" class="form-control" rows="5"
      placeholder="Observaciones del trabajador social...">{{ old('observaciones_trabajador_social') }}</textarea>
  </div>
</div>

{{-- ── VIII. OBSERVACIONES DE LA VISITA DOMICILIARIA ──────────────── --}}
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
          placeholder="Nombre completo"
          value="{{ old('firma_ts_nombre', auth()->user()->name ?? '') }}">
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
    <i class="fas fa-save me-2"></i>Guardar estudio socioeconómico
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
    const apo  = sumClass('aporte-item');
    const bal  = ing - egr;

    const ingEl = document.getElementById('ingreso_total');
    const egrEl = document.getElementById('egreso_total');
    const apoEl = document.getElementById('aporte_total_display');

    if (ingEl) ingEl.value = ing > 0 ? formatMoney(ing) : '';
    if (egrEl) egrEl.value = egr > 0 ? formatMoney(egr) : '';
    if (apoEl) apoEl.value = apo > 0 ? formatMoney(apo) : '';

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
      <td><input type="text" name="ef_edo_civil[]" class="form-control form-control-sm"></td>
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
</script>
@endpush
