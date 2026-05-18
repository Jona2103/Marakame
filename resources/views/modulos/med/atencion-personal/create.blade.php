@extends('layouts.clinical')
@section('title', 'Registrar Atención a Personal')
@section('page-title', 'Atención Médica a Personal')

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Registrar Atención Médica</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item"><a href="{{ route('MED.AtencionPersonal.index') }}">Atención a Personal</a></li>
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

<form method="POST" action="{{ route('MED.AtencionPersonal.store') }}">
@csrf

{{-- ── Identificación ─────────────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Datos del trabajador</div>
  <div class="card-body">
    <div class="row g-3">

      <div class="col-md-5">
        <label class="mk-label">Trabajador <span class="text-danger">*</span></label>
        <select id="selEmpleado" name="personal_id" class="form-select" required>
          <option value="">-- Seleccionar empleado --</option>
          @foreach($empleados as $emp)
            <option value="{{ $emp->getKey() }}" {{ old('personal_id') == $emp->getKey() ? 'selected' : '' }}>
              {{ $emp->name }}
              @if($emp->role) · {{ ucfirst(str_replace('_',' ',$emp->role)) }} @endif
            </option>
          @endforeach
        </select>
      </div>

      <div class="col-md-3">
        <label class="mk-label">Área</label>
        <input type="text" id="inpArea" name="area" class="form-control" maxlength="100"
          placeholder="Se llena automáticamente"
          value="{{ old('area') }}"
          style="background:#F8F8F8;">
      </div>

      <div class="col-md-4">
        <label class="mk-label">Fecha y hora <span class="text-danger">*</span></label>
        <input type="datetime-local" name="fecha" class="form-control" required
          value="{{ old('fecha', now()->format('Y-m-d\TH:i')) }}">
      </div>

    </div>
  </div>
</div>

{{-- ── Signos vitales ─────────────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Signos vitales</div>
  <div class="card-body">
    <div class="row g-3">

      <div class="col-md-3">
        <label class="mk-label">T.A. Sistólica (mmHg)</label>
        <input type="number" name="ta_sistolica" class="form-control vs-inp"
          min="60" max="250" placeholder="120" value="{{ old('ta_sistolica') }}"
          data-min="60" data-max="180" data-lbl="T.A. Sistólica">
      </div>
      <div class="col-md-3">
        <label class="mk-label">T.A. Diastólica (mmHg)</label>
        <input type="number" name="ta_diastolica" class="form-control vs-inp"
          min="30" max="150" placeholder="80" value="{{ old('ta_diastolica') }}"
          data-min="30" data-max="110" data-lbl="T.A. Diastólica">
      </div>
      <div class="col-md-3">
        <label class="mk-label">F.C. (bpm)</label>
        <input type="number" name="frecuencia_cardiaca" class="form-control vs-inp"
          min="30" max="220" placeholder="80" value="{{ old('frecuencia_cardiaca') }}"
          data-min="50" data-max="150" data-lbl="F.C.">
      </div>
      <div class="col-md-3">
        <label class="mk-label">F.R. (rpm)</label>
        <input type="number" name="frecuencia_respiratoria" class="form-control vs-inp"
          min="8" max="60" placeholder="16" value="{{ old('frecuencia_respiratoria') }}"
          data-min="8" data-max="30" data-lbl="F.R.">
      </div>
      <div class="col-md-3">
        <label class="mk-label">Temperatura (°C)</label>
        <input type="number" name="temperatura" class="form-control vs-inp"
          min="34" max="42" step="0.1" placeholder="36.5" value="{{ old('temperatura') }}"
          data-min="35" data-max="39" data-lbl="Temperatura">
      </div>

    </div>

    <div id="vs-alert" class="alert alert-warning mt-3 d-none">
      <i class="fas fa-triangle-exclamation me-2"></i><strong>Valores fuera de rango:</strong>
      <ul id="vs-alert-list" class="mb-0 mt-1"></ul>
    </div>
  </div>
</div>

{{-- ── Antecedentes ───────────────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Antecedentes relevantes</div>
  <div class="card-body">
    <div class="row g-3">

      <div class="col-md-4">
        <label class="mk-label">Alergias</label>
        <textarea name="alergias" class="form-control" rows="2"
          placeholder="Medicamentos, materiales, alimentos...">{{ old('alergias') }}</textarea>
      </div>

      <div class="col-md-4">
        <label class="mk-label">Enfermedades crónicas</label>
        <textarea name="enfermedades_cronicas" class="form-control" rows="2"
          placeholder="Diabetes, HTA, asma, etc.">{{ old('enfermedades_cronicas') }}</textarea>
      </div>

      <div class="col-md-4">
        <label class="mk-label">Cirugías previas</label>
        <textarea name="cirugias" class="form-control" rows="2"
          placeholder="Cirugías de relevancia...">{{ old('cirugias') }}</textarea>
      </div>

    </div>
  </div>
</div>

{{-- ── Atención ───────────────────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Motivo de atención y tratamiento</div>
  <div class="card-body">
    <div class="row g-3">

      <div class="col-12">
        <label class="mk-label">Motivo de atención <span class="text-danger">*</span></label>
        <textarea name="motivo_atencion" class="form-control" rows="3" required
          placeholder="Descripción del motivo por el que el trabajador solicita atención médica...">{{ old('motivo_atencion') }}</textarea>
      </div>

      <div class="col-md-6">
        <label class="mk-label">Diagnóstico</label>
        <textarea name="diagnostico" class="form-control" rows="2"
          placeholder="Diagnóstico médico...">{{ old('diagnostico') }}</textarea>
      </div>

      <div class="col-md-6">
        <label class="mk-label">Tratamiento otorgado</label>
        <textarea name="tratamiento" class="form-control" rows="2"
          placeholder="Medicamentos, indicaciones, reposo, referencia...">{{ old('tratamiento') }}</textarea>
      </div>

    </div>
  </div>
</div>

<div class="d-flex justify-content-end gap-2 mb-4">
  <a href="{{ route('MED.AtencionPersonal.index') }}" class="btn btn-outline-mk">Cancelar</a>
  <button type="submit" class="btn btn-primary-mk">
    <i class="fas fa-save me-2"></i>Guardar atención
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
  input.out-of-range { border-color: #dc3545 !important; background: #fff5f5; }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const areaMap = @json($areaMap);
  const selEmpleado = document.getElementById('selEmpleado');
  const inpArea     = document.getElementById('inpArea');

  function syncArea() {
    const area = areaMap[selEmpleado.value] ?? '';
    if (area) {
      inpArea.value = area;
      inpArea.style.background = '#F8F8F8';
      inpArea.readOnly = true;
    } else {
      inpArea.readOnly = false;
      inpArea.style.background = '';
      inpArea.placeholder = 'Dpto. Clínico, Médico, Admisiones...';
    }
  }

  selEmpleado.addEventListener('change', syncArea);
  if (selEmpleado.value) syncArea();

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
});
</script>
@endpush
