@extends('layouts.clinical')
@section('title', 'Nueva Referencia Médica')
@section('page-title', 'Referencias y Contrarreferencias')

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Nueva Referencia / Contrarreferencia</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item"><a href="{{ route('MED.ReferenciaMedica.index') }}">Referencias</a></li>
          <li class="breadcrumb-item active">Nueva</li>
        </ol>
      </nav>
    </div>
  </div>
</div>

@if($errors->any())
<div class="alert alert-danger mb-3">
  <ul class="mb-0">
    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
  </ul>
</div>
@endif

<form method="POST" action="{{ route('MED.ReferenciaMedica.store') }}">
@csrf

{{-- ── Datos generales ───────────────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Datos generales</div>
  <div class="card-body">
    <div class="row g-3">

      {{-- Tipo --}}
      <div class="col-12">
        <label class="mk-label mb-1">Tipo de documento <span class="text-danger">*</span></label>
        <div class="d-flex gap-3">
          <label class="mk-chip-label">
            <input type="radio" name="tipo" value="referencia"
              {{ old('tipo','referencia') === 'referencia' ? 'checked' : '' }} hidden>
            <span class="mk-chip">
              <i class="fas fa-arrow-right me-1"></i>Referencia
              <small class="d-block" style="font-size:10px;opacity:.7;">Envío a otra institución</small>
            </span>
          </label>
          <label class="mk-chip-label">
            <input type="radio" name="tipo" value="contrarreferencia"
              {{ old('tipo') === 'contrarreferencia' ? 'checked' : '' }} hidden>
            <span class="mk-chip">
              <i class="fas fa-arrow-left me-1"></i>Contrarreferencia
              <small class="d-block" style="font-size:10px;opacity:.7;">Recepción desde otra institución</small>
            </span>
          </label>
        </div>
      </div>

      {{-- Urgencia --}}
      <div class="col-12">
        <div class="urgencia-toggle" id="urgencia-toggle">
          <input type="hidden" name="es_urgencia" value="0">
          <button type="button" id="btn-urgencia" class="btn {{ old('es_urgencia') ? 'btn-danger' : 'btn-outline-danger' }}"
            style="font-size:13px;padding:6px 16px;" onclick="toggleUrgencia()">
            <i class="fas fa-triangle-exclamation me-2"></i>
            <span id="urgencia-label">{{ old('es_urgencia') ? 'ES URGENCIA' : 'Marcar como urgencia' }}</span>
          </button>
          <input type="checkbox" name="es_urgencia" id="es-urgencia-check" value="1"
            {{ old('es_urgencia') ? 'checked' : '' }} style="display:none;">
        </div>
      </div>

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

    </div>
  </div>
</div>

{{-- ── Motivo y diagnóstico ──────────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Motivo de envío y diagnóstico</div>
  <div class="card-body">
    <div class="row g-3">

      <div class="col-12">
        <label class="mk-label">Motivo del envío <span class="text-danger">*</span></label>
        <textarea name="motivo_envio" class="form-control" rows="3" required
          placeholder="Razón clínica por la que se realiza la referencia o contrarreferencia...">{{ old('motivo_envio') }}</textarea>
      </div>

      <div class="col-12">
        <label class="mk-label">Diagnóstico preciso</label>
        <textarea name="diagnostico" class="form-control" rows="2"
          placeholder="Diagnóstico actual con código CIE-10 si aplica...">{{ old('diagnostico') }}</textarea>
      </div>

      <div class="col-12">
        <label class="mk-label">Condición del paciente al momento del traslado</label>
        <textarea name="condicion_paciente" class="form-control" rows="3"
          placeholder="Estado clínico, signos vitales relevantes, nivel de conciencia, estabilidad hemodinámica...">{{ old('condicion_paciente') }}</textarea>
      </div>

    </div>
  </div>
</div>

{{-- ── Establecimiento ───────────────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Establecimiento receptor</div>
  <div class="card-body">
    <div class="row g-3">

      <div class="col-md-6">
        <label class="mk-label">Nombre del establecimiento</label>
        <input type="text" name="establecimiento_nombre" class="form-control" maxlength="200"
          placeholder="Hospital, clínica o unidad de atención..."
          value="{{ old('establecimiento_nombre') }}">
      </div>

      <div class="col-md-6">
        <label class="mk-label">Domicilio del establecimiento</label>
        <input type="text" name="establecimiento_domicilio" class="form-control"
          placeholder="Dirección completa del establecimiento receptor..."
          value="{{ old('establecimiento_domicilio') }}">
      </div>

    </div>
  </div>
</div>

{{-- ── Personal de traslado ──────────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Personal que realiza el traslado</div>
  <div class="card-body">
    <p style="font-size:12px;color:#6B5555;margin-bottom:12px;">
      Requerido para deslinde de responsabilidades durante el traslado.
    </p>
    <div class="row g-3">

      <div class="col-md-6">
        <label class="mk-label">Nombre completo</label>
        <input type="text" name="nombre_traslado" class="form-control" maxlength="150"
          placeholder="Médico, enfermera o paramédico responsable del traslado"
          value="{{ old('nombre_traslado') }}">
      </div>

      <div class="col-md-3">
        <label class="mk-label">Cargo</label>
        <input type="text" name="cargo_traslado" class="form-control" maxlength="100"
          placeholder="Médico, Enf. general, etc."
          value="{{ old('cargo_traslado') }}">
      </div>

    </div>
  </div>
</div>

{{-- ── Indicaciones y observaciones ─────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Indicaciones y observaciones</div>
  <div class="card-body">
    <div class="row g-3">

      <div class="col-12">
        <label class="mk-label">Indicaciones para la institución receptora</label>
        <textarea name="indicaciones" class="form-control" rows="3"
          placeholder="Cuidados especiales, medicación en curso, alergias relevantes, restricciones...">{{ old('indicaciones') }}</textarea>
      </div>

      <div class="col-12">
        <label class="mk-label">Observaciones</label>
        <textarea name="observaciones" class="form-control" rows="2"
          placeholder="Notas adicionales...">{{ old('observaciones') }}</textarea>
      </div>

    </div>
  </div>
</div>

<div class="d-flex justify-content-end gap-2 mb-4">
  <a href="{{ route('MED.ReferenciaMedica.index') }}" class="btn btn-outline-mk">Cancelar</a>
  <button type="submit" class="btn btn-primary-mk">
    <i class="fas fa-save me-2"></i>Guardar referencia
  </button>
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
  .mk-chip-label { cursor: pointer; }
  .mk-chip {
    display: inline-block; padding: 8px 18px; font-size: 13px;
    border: 0.5px solid rgba(123,28,46,0.25); border-radius: 12px;
    color: #6B5555; background: #fff; transition: all .15s; user-select: none;
    line-height: 1.4;
  }
  .mk-chip-label input:checked + .mk-chip {
    background: var(--mk-primary); color: #fff; border-color: var(--mk-primary);
  }
</style>
@endpush

@push('scripts')
<script>
function toggleUrgencia() {
  const check = document.getElementById('es-urgencia-check');
  const btn   = document.getElementById('btn-urgencia');
  const label = document.getElementById('urgencia-label');
  check.checked = !check.checked;
  if (check.checked) {
    btn.className = 'btn btn-danger';
    label.textContent = 'ES URGENCIA';
  } else {
    btn.className = 'btn btn-outline-danger';
    label.textContent = 'Marcar como urgencia';
  }
}

document.addEventListener('DOMContentLoaded', function () {
  document.getElementById('patient-select')?.addEventListener('change', function () {
    const patientId = this.value;
    const admSelect = document.getElementById('admission-select');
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
});
</script>
@endpush
