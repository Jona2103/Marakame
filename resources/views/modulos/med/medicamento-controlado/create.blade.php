@extends('layouts.clinical')
@section('title', 'Registro de Medicamento Controlado')
@section('page-title', 'Medicamento Controlado')

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Nuevo Registro de Medicamento</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item"><a href="{{ route('MED.MedicamentoControlado.index') }}">Medicamento Controlado</a></li>
          <li class="breadcrumb-item active">Nuevo</li>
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

<form method="POST" action="{{ route('MED.MedicamentoControlado.store') }}">
@csrf

{{-- ── Identificación ─────────────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Identificación</div>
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

    </div>
  </div>
</div>

{{-- ── Medicamento ────────────────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Datos del medicamento</div>
  <div class="card-body">
    <div class="row g-3">

      <div class="col-md-5">
        <label class="mk-label">Medicamento <span class="text-danger">*</span></label>
        <input type="text" name="medicamento" class="form-control" maxlength="150"
          placeholder="Nombre genérico o comercial del medicamento"
          value="{{ old('medicamento') }}" required>
      </div>

      <div class="col-md-7">
        <label class="mk-label">Descontar del Inventario Médico (Opcional)</label>
        <select name="inventario_medico_id" class="form-select">
          <option value="">-- No descontar de inventario --</option>
          @foreach($medicamentosInventario as $inv)
            <option value="{{ $inv->id }}" {{ old('inventario_medico_id') == $inv->id ? 'selected' : '' }}>
              {{ $inv->nombre }} - {{ $inv->presentacion }} (Stock: {{ $inv->stock_actual }})
            </option>
          @endforeach
        </select>
      </div>

      <div class="col-md-3">
        <label class="mk-label">Presentación</label>
        <input type="text" name="presentacion" class="form-control" maxlength="100"
          placeholder="Tableta, ampolleta, jarabe, etc."
          value="{{ old('presentacion') }}">
      </div>

      <div class="col-md-2">
        <label class="mk-label">Cantidad <span class="text-danger">*</span></label>
        <input type="number" name="cantidad" class="form-control"
          min="0.01" step="0.01" placeholder="1"
          value="{{ old('cantidad') }}" required>
      </div>

      <div class="col-md-2">
        <label class="mk-label">Unidad</label>
        <input type="text" name="unidad_cantidad" class="form-control" maxlength="30"
          placeholder="mg, ml, tab..."
          value="{{ old('unidad_cantidad') }}">
      </div>

      <div class="col-md-4">
        <label class="mk-label">Vía de administración</label>
        <div class="d-flex flex-wrap gap-2">
          @foreach(\App\Models\MedicamentoControlado::VIAS as $via)
          <label class="mk-chip-label">
            <input type="radio" name="via_administracion" value="{{ $via }}"
              {{ old('via_administracion') === $via ? 'checked' : '' }} hidden>
            <span class="mk-chip">{{ $via }}</span>
          </label>
          @endforeach
          <label class="mk-chip-label">
            <input type="radio" name="via_administracion" value="otra" id="via-otra-radio"
              {{ old('via_administracion') && !in_array(old('via_administracion'), \App\Models\MedicamentoControlado::VIAS) ? 'checked' : '' }} hidden>
            <span class="mk-chip">Otra</span>
          </label>
        </div>
        <input type="text" id="via-otra-input" class="form-control mt-2"
          placeholder="Especificar vía..."
          style="{{ old('via_administracion') && !in_array(old('via_administracion'), \App\Models\MedicamentoControlado::VIAS) ? '' : 'display:none' }}"
          value="{{ !in_array(old('via_administracion'), \App\Models\MedicamentoControlado::VIAS) ? old('via_administracion') : '' }}">
      </div>

      <div class="col-md-8">
        <label class="mk-label">Procedencia (clave) <span class="text-danger">*</span></label>
        <div class="d-flex flex-wrap gap-2">
          @foreach(\App\Models\MedicamentoControlado::CLAVES as $k => $v)
          <label class="mk-chip-label">
            <input type="radio" name="clave" value="{{ $k }}"
              {{ old('clave') == $k ? 'checked' : '' }} hidden required>
            <span class="mk-chip clave-chip clave-chip-{{ $k }}">
              <strong>{{ $k }}</strong> · {{ $v }}
            </span>
          </label>
          @endforeach
        </div>
      </div>

    </div>
  </div>
</div>

{{-- ── Autorizaciones ─────────────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Autorizó y administró</div>
  <div class="card-body">
    <div class="row g-3">

      <div class="col-md-5">
        <label class="mk-label">Nombre de quien autorizó</label>
        <input type="text" name="nombre_autorizo" class="form-control" maxlength="150"
          placeholder="Nombre completo y cargo"
          value="{{ old('nombre_autorizo') }}">
      </div>

      <div class="col-md-5">
        <label class="mk-label">Nombre de quien administró</label>
        <input type="text" name="nombre_administro" class="form-control" maxlength="150"
          placeholder="Nombre completo y cargo (si es distinto)"
          value="{{ old('nombre_administro') }}">
        <small class="text-muted" style="font-size:10px;">Dejar vacío si es la misma persona que autorizó</small>
      </div>

    </div>
  </div>
</div>

{{-- ── Observaciones ──────────────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Observaciones</div>
  <div class="card-body">
    <textarea name="observaciones" class="form-control" rows="2"
      placeholder="Reacciones, condición del paciente al recibir el medicamento, notas adicionales...">{{ old('observaciones') }}</textarea>
  </div>
</div>

<div class="d-flex justify-content-end gap-2 mb-4">
  <a href="{{ route('MED.MedicamentoControlado.index') }}" class="btn btn-outline-mk">Cancelar</a>
  <button type="submit" class="btn btn-primary-mk">
    <i class="fas fa-save me-2"></i>Guardar registro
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
    display: inline-block; padding: 5px 13px; font-size: 12px;
    border: 0.5px solid rgba(123,28,46,0.25); border-radius: 20px;
    color: #6B5555; background: #fff; transition: all .15s; user-select: none;
  }
  .mk-chip-label input:checked + .mk-chip {
    background: var(--mk-primary); color: #fff; border-color: var(--mk-primary);
  }
  /* Chips de clave con color propio al seleccionarse */
  .mk-chip-label input:checked + .clave-chip-1 { background:#2e7d32; border-color:#2e7d32; color:#fff; }
  .mk-chip-label input:checked + .clave-chip-2 { background:#1565c0; border-color:#1565c0; color:#fff; }
  .mk-chip-label input:checked + .clave-chip-3 { background:#f57f17; border-color:#f57f17; color:#fff; }
  .mk-chip-label input:checked + .clave-chip-4 { background:var(--mk-primary); border-color:var(--mk-primary); color:#fff; }
  .mk-chip-label input:checked + .clave-chip-5 { background:#6a1b9a; border-color:#6a1b9a; color:#fff; }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

  // ── Vía "Otra" ──────────────────────────────────────────────
  const viaOtraRadio = document.getElementById('via-otra-radio');
  const viaOtraInput = document.getElementById('via-otra-input');

  document.querySelectorAll('[name="via_administracion"]').forEach(r => {
    r.addEventListener('change', function () {
      const esOtra = viaOtraRadio?.checked;
      if (viaOtraInput) {
        viaOtraInput.style.display = esOtra ? '' : 'none';
        if (!esOtra) viaOtraInput.value = '';
      }
    });
  });

  // Cuando el form se envía, si "Otra" está seleccionada poner el valor del input
  document.querySelector('form').addEventListener('submit', function () {
    if (viaOtraRadio?.checked && viaOtraInput?.value.trim()) {
      viaOtraRadio.value = viaOtraInput.value.trim();
    }
  });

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
