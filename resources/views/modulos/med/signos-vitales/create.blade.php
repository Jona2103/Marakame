@extends('layouts.clinical')
@section('title', 'Registrar Signos Vitales')
@section('page-title', 'Signos Vitales')

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Registrar Signos Vitales</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item"><a href="{{ route('MED.SignosVitales.index') }}">Signos Vitales</a></li>
          <li class="breadcrumb-item active">Registrar</li>
        </ol>
      </nav>
    </div>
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

<form method="POST" action="{{ route('MED.SignosVitales.store') }}">
@csrf
@if(request('protocolo_detox_id'))
<input type="hidden" name="protocolo_detox_id" value="{{ request('protocolo_detox_id') }}">
@endif

{{-- ── Paciente y fecha ──────────────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Datos generales</div>
  <div class="card-body">
    @if(request('protocolo_detox_id'))
    <div class="alert alert-info mb-3" style="font-size:12px;">
      <i class="fas fa-info-circle me-1"></i>
      Este registro quedará vinculado al protocolo de desintoxicación activo.
    </div>
    @endif
    <div class="row g-3">

      <div class="col-md-6">
        <label class="mk-label">Paciente <span class="text-danger">*</span></label>
        <select name="patient_id" class="form-select" required>
          <option value="">-- Seleccionar paciente --</option>
          @foreach($patients as $patient)
            <option value="{{ $patient->id }}"
              {{ old('patient_id', $selectedPatientId) == $patient->id ? 'selected' : '' }}>
              {{ $patient->full_name }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="col-md-3">
        <label class="mk-label">Fecha y hora <span class="text-danger">*</span></label>
        <input type="datetime-local" name="recorded_at" class="form-control" required
          value="{{ old('recorded_at', now()->format('Y-m-d\TH:i')) }}">
      </div>

      <div class="col-md-3">
        <label class="mk-label">Escala de dolor (0–10)</label>
        <input type="number" name="pain_scale" class="form-control"
          min="0" max="10" step="1" placeholder="0"
          value="{{ old('pain_scale') }}"
          oninput="if(this.value > 10) this.value = 10; if(this.value < 0) this.value = 0;">
      </div>

    </div>
  </div>
</div>

{{-- ── Signos vitales ────────────────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Signos vitales</div>
  <div class="card-body">

    <div class="row g-3">

      {{-- Tensión arterial --}}
      <div class="col-md-3">
        <label class="mk-label">T.A. Sistólica (mmHg)</label>
        <input type="number" name="systolic_bp" class="form-control"
          min="60" max="250" placeholder="120"
          value="{{ old('systolic_bp') }}">
      </div>

      <div class="col-md-3">
        <label class="mk-label">T.A. Diastólica (mmHg)</label>
        <input type="number" name="diastolic_bp" class="form-control"
          min="30" max="150" placeholder="80"
          value="{{ old('diastolic_bp') }}">
      </div>

      {{-- FC --}}
      <div class="col-md-3">
        <label class="mk-label">F.C. (bpm)</label>
        <input type="number" name="heart_rate" class="form-control"
          min="30" max="220" placeholder="80"
          value="{{ old('heart_rate') }}">
      </div>

      {{-- FR --}}
      <div class="col-md-3">
        <label class="mk-label">F.R. (rpm)</label>
        <input type="number" name="respiratory_rate" class="form-control"
          min="8" max="60" placeholder="16"
          value="{{ old('respiratory_rate') }}">
      </div>

      {{-- Temperatura --}}
      <div class="col-md-3">
        <label class="mk-label">Temperatura (°C)</label>
        <input type="number" name="temperature" class="form-control"
          min="34" max="42" step="0.1" placeholder="36.5"
          value="{{ old('temperature') }}">
      </div>

      {{-- SpO2 --}}
      <div class="col-md-3">
        <label class="mk-label">SpO₂ (%)</label>
        <input type="number" name="oxygen_saturation" class="form-control"
          min="50" max="100" placeholder="98"
          value="{{ old('oxygen_saturation') }}">
      </div>

      {{-- Peso --}}
      <div class="col-md-3">
        <label class="mk-label">Peso (kg)</label>
        <input type="number" name="weight" class="form-control"
          min="20" max="300" step="0.1" placeholder="70.0"
          value="{{ old('weight') }}">
      </div>

      {{-- Estatura --}}
      <div class="col-md-3">
        <label class="mk-label">Estatura (M)</label>
        <input type="number" name="height" class="form-control"
          min="0.5" max="2.5" step="0.01" placeholder="1.70"
          value="{{ old('height') }}">
      </div>

      {{-- Glucosa --}}
      <div class="col-md-3">
        <label class="mk-label">Glucosa (mg/dL)</label>
        <input type="number" name="glucose_level" class="form-control"
          min="20" max="600" placeholder="100"
          value="{{ old('glucose_level') }}">
      </div>

    </div>

    {{-- Indicadores de alerta --}}
    <div id="alert-panel" class="alert alert-warning mt-3 d-none" role="alert">
      <i class="fas fa-triangle-exclamation me-2"></i>
      <strong>Valores fuera de rango:</strong>
      <ul id="alert-list" class="mb-0 mt-1"></ul>
    </div>

  </div>
</div>

{{-- ── Observaciones ─────────────────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Observaciones</div>
  <div class="card-body">
    <textarea name="observations" class="form-control" rows="3"
      placeholder="Anotaciones clínicas adicionales...">{{ old('observations') }}</textarea>
  </div>
</div>

<div class="d-flex justify-content-end gap-2 mb-4">
  <a href="{{ route('MED.SignosVitales.index') }}" class="btn btn-outline-mk">Cancelar</a>
  <button type="submit" class="btn btn-primary-mk">
    <i class="fas fa-save me-2"></i>Guardar registro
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
  .form-control:focus, .form-select:focus {
    border-color: var(--mk-primary) !important;
    box-shadow: 0 0 0 3px rgba(123,28,46,0.12) !important;
  }
  input[type="number"].form-control.out-of-range {
    border-color: #dc3545 !important;
    background-color: #fff5f5;
  }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

  const alertRanges = {
    systolic_bp:       { min: 60,   max: 180,  label: 'T.A. Sistólica' },
    diastolic_bp:      { min: 30,   max: 110,  label: 'T.A. Diastólica' },
    heart_rate:        { min: 50,   max: 150,  label: 'Frecuencia Cardíaca' },
    respiratory_rate:  { min: 8,    max: 30,   label: 'Frecuencia Respiratoria' },
    temperature:       { min: 35,   max: 39,   label: 'Temperatura' },
    oxygen_saturation: { min: 90,   max: 100,  label: 'SpO₂' },
    glucose_level:     { min: 50,   max: 300,  label: 'Glucosa' },
  };

  function checkAlerts() {
    const warnings = [];

    Object.entries(alertRanges).forEach(([name, range]) => {
      const input = document.querySelector(`[name="${name}"]`);
      if (!input || input.value === '') {
        input?.classList.remove('out-of-range');
        return;
      }
      const val = parseFloat(input.value);
      if (val < range.min || val > range.max) {
        warnings.push(`${range.label}: ${val} (rango normal ${range.min}–${range.max})`);
        input.classList.add('out-of-range');
      } else {
        input.classList.remove('out-of-range');
      }
    });

    const panel = document.getElementById('alert-panel');
    const list  = document.getElementById('alert-list');
    if (warnings.length) {
      list.innerHTML = warnings.map(w => `<li>${w}</li>`).join('');
      panel.classList.remove('d-none');
    } else {
      panel.classList.add('d-none');
    }
  }

  Object.keys(alertRanges).forEach(name => {
    document.querySelector(`[name="${name}"]`)?.addEventListener('input', checkAlerts);
  });
});
</script>
@endpush
