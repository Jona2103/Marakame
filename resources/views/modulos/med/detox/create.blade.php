@extends('layouts.clinical')
@section('title', 'Iniciar Protocolo de Desintoxicación')
@section('page-title', 'Departamento Médico')

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Iniciar Protocolo de Desintoxicación</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item"><a href="{{ route('MED.Detox.index') }}">Desintoxicación</a></li>
          <li class="breadcrumb-item active">Nuevo protocolo</li>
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

<form method="POST" action="{{ route('MED.Detox.store') }}">
@csrf

{{-- ── Admisión ────────────────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Paciente</div>
  <div class="card-body">
    <div class="row g-3">
      <div class="col-md-6">
        <label class="mk-label">Admisión activa <span class="text-danger">*</span></label>
        <select name="admission_id" id="admisionSelect" class="form-select" required>
          <option value="">-- Seleccionar admisión --</option>
          @foreach($admisiones as $adm)
            <option value="{{ $adm->id }}"
              data-patient="{{ $adm->patient->full_name }}"
              data-folio="{{ $adm->patient->folio }}"
              data-fecha="{{ $adm->admission_date->format('d/m/Y') }}"
              {{ old('admission_id', $selectedAdmisionId) == $adm->id ? 'selected' : '' }}>
              {{ $adm->patient->full_name }} — Folio {{ $adm->patient->folio }}
            </option>
          @endforeach
        </select>
        @if($admisiones->isEmpty())
          <div class="form-text text-warning">
            <i class="fas fa-triangle-exclamation me-1"></i>
            No hay admisiones activas sin protocolo de Dtox asignado.
          </div>
        @else
          <div class="form-text" id="admision-info" style="font-size:11px;color:#888;"></div>
        @endif
      </div>
    </div>
  </div>
</div>

{{-- ── Asignación de unidad ─────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Asignación en unidad</div>
  <div class="card-body">
    <div class="row g-3">
      <div class="col-md-4">
        <label class="mk-label">Unidad <span class="text-danger">*</span></label>
        <select name="unidad" class="form-select" required>
          @foreach(\App\Models\ProtocoloDesintoxicacion::UNIDADES as $clave => $label)
            <option value="{{ $clave }}" {{ old('unidad', 'dtox') === $clave ? 'selected' : '' }}>
              {{ $label }}
            </option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3">
        <label class="mk-label">Cama</label>
        <input type="text" name="cama" class="form-control" maxlength="20"
          placeholder="Ej. D-1" value="{{ old('cama') }}">
      </div>
      <div class="col-md-5">
        <label class="mk-label">Inicio de desintoxicación <span class="text-danger">*</span></label>
        <input type="datetime-local" name="inicio_detox" class="form-control" required
          value="{{ old('inicio_detox', now()->format('Y-m-d\TH:i')) }}">
      </div>
    </div>
  </div>
</div>

{{-- ── Sustancias ──────────────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Sustancias de consumo activo</div>
  <div class="card-body">
    <p class="text-muted" style="font-size:12px;margin-bottom:12px;">
      Selecciona las sustancias por las que se realizará el protocolo de desintoxicación.
    </p>
    <div class="row g-2">
      @foreach(\App\Models\ProtocoloDesintoxicacion::SUSTANCIAS as $clave => $label)
      <div class="col-md-3 col-6">
        <label class="mk-check-label">
          <input type="checkbox" name="sustancias[]" value="{{ $clave }}"
            {{ in_array($clave, old('sustancias', [])) ? 'checked' : '' }}>
          <span>{{ $label }}</span>
        </label>
      </div>
      @endforeach
    </div>
  </div>
</div>

{{-- ── Contrato de nicotina ─────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Contrato Libre de Nicotina</div>
  <div class="card-body">
    <div class="row g-3 align-items-center">
      <div class="col-md-5">
        <label class="mk-check-label">
          <input type="checkbox" name="nicotina_contrato" value="1" id="nicotinaCheck"
            {{ old('nicotina_contrato') ? 'checked' : '' }}>
          <span>El paciente firmó el Contrato Libre de Nicotina</span>
        </label>
        <div class="form-text" style="font-size:11px;">
          El paciente cede al médico el manejo del síndrome de abstinencia al tabaco.
        </div>
      </div>
      <div class="col-md-3" id="nicotinaFechaBox" style="{{ old('nicotina_contrato') ? '' : 'display:none;' }}">
        <label class="mk-label">Fecha de firma</label>
        <input type="date" name="nicotina_contrato_fecha" class="form-control"
          value="{{ old('nicotina_contrato_fecha', now()->format('Y-m-d')) }}">
      </div>
    </div>
  </div>
</div>

{{-- ── Observaciones de ingreso ─────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Observaciones de ingreso</div>
  <div class="card-body">
    <textarea name="observaciones_ingreso" class="form-control" rows="3"
      placeholder="Estado del paciente al ingresar a Dtox, síndrome de abstinencia inicial, indicaciones especiales...">{{ old('observaciones_ingreso') }}</textarea>
  </div>
</div>

<div class="d-flex justify-content-end gap-2 mb-4">
  <a href="{{ route('MED.Detox.index') }}" class="btn btn-outline-mk">Cancelar</a>
  <button type="submit" class="btn btn-primary-mk">
    <i class="fas fa-play me-2"></i>Iniciar protocolo
  </button>
</div>

</form>
@endsection

@push('styles')
<style>
  .mk-section-header {
    background: var(--mk-primary); color: #fff;
    padding: 0.6rem 1.1rem; font-size: 13px; font-weight: 500;
    display: flex; align-items: center; gap: 8px;
  }
  .mk-dot { width:7px;height:7px;border-radius:50%;background:#F4C0D1;flex-shrink:0;display:inline-block; }
  .mk-label { display:block;font-size:11px;color:#6B5555;margin-bottom:4px;text-transform:uppercase;letter-spacing:.04em; }
  .form-control:focus, .form-select:focus {
    border-color: var(--mk-primary) !important;
    box-shadow: 0 0 0 3px rgba(123,28,46,0.12) !important;
  }
  .mk-check-label {
    display: flex; align-items: center; gap: 8px;
    font-size: 13px; cursor: pointer; color: #444;
  }
  .mk-check-label input[type="checkbox"] {
    width: 16px; height: 16px; accent-color: var(--mk-primary); flex-shrink: 0;
  }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  document.getElementById('admisionSelect').addEventListener('change', function () {
    const opt = this.options[this.selectedIndex];
    const info = document.getElementById('admision-info');
    if (opt.value && info) {
      info.textContent = `Ingreso: ${opt.dataset.fecha}`;
    } else if (info) {
      info.textContent = '';
    }
  });

  const nicotinaCheck = document.getElementById('nicotinaCheck');
  const nicotinaBox   = document.getElementById('nicotinaFechaBox');

  nicotinaCheck?.addEventListener('change', function () {
    nicotinaBox.style.display = this.checked ? '' : 'none';
  });
});
</script>
@endpush
