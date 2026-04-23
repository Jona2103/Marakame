@extends('layouts.clinical')
@section('title', 'Nueva Nota de Evolución')
@section('page-title', 'Notas de Evolución')

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Nueva Nota de Evolución</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item"><a href="{{ route('MED.NotaEvolucion.index') }}">Notas de Evolución</a></li>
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

<form method="POST" action="{{ route('MED.NotaEvolucion.store') }}">
@csrf

{{-- ── Datos generales ───────────────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Datos del paciente</div>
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
        <input type="date" name="fecha" class="form-control" required
          value="{{ old('fecha', today()->format('Y-m-d')) }}">
      </div>

      <div class="col-md-2">
        <label class="mk-label">Hora <span class="text-danger">*</span></label>
        <input type="time" name="hora" class="form-control" required
          value="{{ old('hora', now()->format('H:i')) }}">
      </div>

      <div class="col-md-3">
        <label class="mk-label">No. de sesión</label>
        <input type="number" name="no_sesion_preview" class="form-control"
          value="{{ $nextSesion }}" disabled
          style="background:#f5f5f5;color:#6B5555;">
        <small class="text-muted" style="font-size:10px;">Calculado automáticamente al guardar</small>
      </div>

      <div class="col-md-3">
        <label class="mk-label">Cédula profesional</label>
        <input type="text" name="cedula_profesional" class="form-control" maxlength="30"
          placeholder="Núm." value="{{ old('cedula_profesional') }}">
      </div>

    </div>
  </div>
</div>

{{-- ── Signos vitales ────────────────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Signos vitales</div>
  <div class="card-body">
    <div class="row g-3">

      <div class="col-md-3">
        <label class="mk-label">F.C. (bpm)</label>
        <input type="number" name="frecuencia_cardiaca" class="form-control vs-inp"
          min="30" max="220" placeholder="80" value="{{ old('frecuencia_cardiaca') }}"
          data-min="50" data-max="150" data-lbl="F.C.">
      </div>
      <div class="col-md-2">
        <label class="mk-label">F.R. (rpm)</label>
        <input type="number" name="frecuencia_respiratoria" class="form-control vs-inp"
          min="8" max="60" placeholder="16" value="{{ old('frecuencia_respiratoria') }}"
          data-min="8" data-max="30" data-lbl="F.R.">
      </div>
      <div class="col-md-2">
        <label class="mk-label">Temperatura (°C)</label>
        <input type="number" name="temperatura" class="form-control vs-inp"
          min="34" max="42" step="0.1" placeholder="36.5" value="{{ old('temperatura') }}"
          data-min="35" data-max="39" data-lbl="Temperatura">
      </div>
      <div class="col-md-2">
        <label class="mk-label">T.A. Sistólica</label>
        <input type="number" name="ta_sistolica" class="form-control vs-inp"
          min="60" max="250" placeholder="120" value="{{ old('ta_sistolica') }}"
          data-min="60" data-max="180" data-lbl="T.A. Sistólica">
      </div>
      <div class="col-md-2">
        <label class="mk-label">T.A. Diastólica</label>
        <input type="number" name="ta_diastolica" class="form-control vs-inp"
          min="30" max="150" placeholder="80" value="{{ old('ta_diastolica') }}"
          data-min="30" data-max="110" data-lbl="T.A. Diastólica">
      </div>
      <div class="col-md-2">
        <label class="mk-label">Talla (m)</label>
        <input type="number" name="talla" class="form-control"
          min="0.5" max="2.5" step="0.01" placeholder="1.70" value="{{ old('talla') }}">
      </div>
      <div class="col-md-2">
        <label class="mk-label">Peso (kg)</label>
        <input type="number" name="peso" class="form-control"
          min="20" max="300" step="0.1" placeholder="70.0" value="{{ old('peso') }}">
      </div>

    </div>

    <div id="vs-alert" class="alert alert-warning mt-3 d-none">
      <i class="fas fa-triangle-exclamation me-2"></i><strong>Valores fuera de rango:</strong>
      <ul id="vs-alert-list" class="mb-0 mt-1"></ul>
    </div>
  </div>
</div>

{{-- ── Contenido clínico ────────────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Evolución del cuadro clínico</div>
  <div class="card-body">
    <textarea name="evolucion_cuadro" class="form-control" rows="5"
      placeholder="Actualización del cuadro clínico: cambios en el estado del paciente desde la última sesión, respuesta al tratamiento, síntomas presentes...">{{ old('evolucion_cuadro') }}</textarea>
  </div>
</div>

<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Exploración física</div>
  <div class="card-body">
    <textarea name="exploracion_fisica" class="form-control" rows="3"
      placeholder="Hallazgos de la exploración física en esta sesión...">{{ old('exploracion_fisica') }}</textarea>
  </div>
</div>

<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Estudios auxiliares</div>
  <div class="card-body">
    <textarea name="estudios_auxiliares" class="form-control" rows="3"
      placeholder="Resultados de estudios de laboratorio, imagen u otros estudios solicitados o recibidos...">{{ old('estudios_auxiliares') }}</textarea>
  </div>
</div>

<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Diagnóstico, pronóstico y tratamiento</div>
  <div class="card-body">
    <div class="row g-3">

      <div class="col-12">
        <label class="mk-label">Diagnóstico o problemas clínicos</label>
        <textarea name="diagnostico" class="form-control" rows="2"
          placeholder="Diagnóstico actual o lista de problemas clínicos...">{{ old('diagnostico') }}</textarea>
      </div>

      <div class="col-md-6">
        <label class="mk-label">Pronóstico</label>
        <textarea name="pronostico" class="form-control" rows="2"
          placeholder="Reservado, favorable, en seguimiento...">{{ old('pronostico') }}</textarea>
      </div>

      <div class="col-md-6">
        <label class="mk-label">Tratamiento e indicaciones médicas</label>
        <textarea name="tratamiento_indicaciones" class="form-control" rows="2"
          placeholder="Medicamentos, dosis, indicaciones generales para esta sesión...">{{ old('tratamiento_indicaciones') }}</textarea>
      </div>

      <div class="col-md-8">
        <label class="mk-label">Observaciones</label>
        <textarea name="observaciones" class="form-control" rows="2"
          placeholder="Notas adicionales...">{{ old('observaciones') }}</textarea>
      </div>

      <div class="col-md-4">
        <label class="mk-label">Fecha de próxima sesión</label>
        <input type="date" name="proxima_sesion" class="form-control"
          value="{{ old('proxima_sesion') }}">
      </div>

    </div>
  </div>
</div>

<div class="d-flex justify-content-end gap-2 mb-4">
  <a href="{{ route('MED.NotaEvolucion.index') }}" class="btn btn-outline-mk">Cancelar</a>
  <button type="submit" class="btn btn-primary-mk">
    <i class="fas fa-save me-2"></i>Guardar nota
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
  input.out-of-range {
    border-color: #dc3545 !important; background: #fff5f5;
  }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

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

  // ── Carga dinámica de admisiones ────────────────────────────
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
