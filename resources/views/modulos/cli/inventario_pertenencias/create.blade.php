@extends('layouts.clinical')
@section('title', 'Nuevo Inventario de Pertenencias')
@section('page-title', 'Inventario de Pertenencias')

@push('styles')
<style>
.nav-tabs .nav-link          { font-size:12px; font-weight:600; color:var(--mk-text-secondary); border:none; border-bottom:2px solid transparent; padding:10px 18px; }
.nav-tabs .nav-link.active   { color:var(--mk-primary); border-bottom-color:var(--mk-primary); background:transparent; }
.nav-tabs .nav-link:hover:not(.active) { color:var(--mk-text); border-bottom-color:#DEE2E6; }
.nav-tabs { border-bottom:1px solid #E5E5E5; padding:0 16px; }
.tab-content { padding:0; }

.inv-section-title { font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:.6px;
  color:var(--mk-primary); padding:12px 20px 10px; margin:0; display:flex; align-items:center; gap:8px; }
.items-table th { font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.4px;
  color:var(--mk-text-secondary); background:var(--mk-bg); padding:8px 16px; border-bottom:1px solid #E5E5E5; }
.items-table td { padding:8px 16px; font-size:13px; vertical-align:middle; border-bottom:1px solid #F5F5F5; }
.items-table tbody tr:last-child td { border-bottom:none; }
.items-table tbody tr:hover { background:rgba(139,26,43,.025); }
.qty-input { width:72px; text-align:center; }
.warn-pill { font-size:10px; font-weight:700; color:#92400E; background:#FEF3C7; border:1px solid #F59E0B;
  border-radius:20px; padding:1px 8px; margin-left:4px; vertical-align:middle; display:inline-block; }
.firma-box { border:1.5px dashed #CCC; border-radius:10px; padding:18px 16px;
  min-height:80px; background:#FAFAFA; text-align:center; color:var(--mk-text-secondary); font-size:11px; }
.tab-badge { display:inline-flex; align-items:center; justify-content:center;
  background:var(--mk-bg); color:var(--mk-text-secondary); border-radius:20px;
  font-size:10px; font-weight:700; padding:1px 7px; margin-left:4px; }
.nav-link.active .tab-badge { background:rgba(139,26,43,.1); color:var(--mk-primary); }
</style>
@endpush

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
    <div>
      <h1>Nuevo Inventario de Pertenencias</h1>
      <p class="mb-0" style="color:var(--mk-text-secondary);font-size:14px;margin-top:2px;">
        Registro de artículos al ingreso del paciente
      </p>
    </div>
    <a href="{{ route('CLI.InventarioPertenencias.index') }}" class="btn btn-outline-mk">
      <i class="fas fa-arrow-left me-2"></i>Regresar
    </a>
  </div>
</div>

@if($errors->any())
  <div class="alert alert-danger alert-dismissible fade show">
    <i class="fas fa-exclamation-triangle me-2"></i>
    <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif

@php
  $pacientesMap = $pacientes->mapWithKeys(fn($p) => [$p->UUID => $p->nombre]);
@endphp

<form action="{{ route('CLI.InventarioPertenencias.store') }}" method="POST">
@csrf

{{-- ── Datos generales ── --}}
<div class="content-card animate-in mb-4">
  <div class="card-header-custom">
    <h5 class="mb-0"><i class="fas fa-user me-2" style="color:var(--mk-primary);"></i>Datos Generales</h5>
  </div>
  <div class="card-body">
    <div class="row g-3 align-items-end">
      <div class="col-md-5">
        <label class="form-label fw-semibold" style="font-size:13px;">Paciente <span class="text-danger">*</span></label>
        <select id="selPaciente" name="expediente_id" class="form-select" required style="font-size:13px;">
          <option value="">— Seleccionar paciente —</option>
          @foreach($pacientes as $p)
            <option value="{{ $p->UUID }}" {{ old('expediente_id') === $p->UUID ? 'selected' : '' }}>
              {{ $p->nombre }}
            </option>
          @endforeach
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label fw-semibold" style="font-size:13px;">Nombre del paciente</label>
        <input type="text" id="inpPacienteNombre" name="paciente_nombre" class="form-control" readonly
               value="{{ old('paciente_nombre') }}" placeholder="Se llena automáticamente"
               style="font-size:13px; background:#F8F8F8; color:var(--mk-text-secondary);">
      </div>
      <div class="col-md-3">
        <label class="form-label fw-semibold" style="font-size:13px;">Fecha <span class="text-danger">*</span></label>
        <input type="date" name="fecha" class="form-control" required
               value="{{ old('fecha', date('Y-m-d')) }}" style="font-size:13px;">
      </div>
    </div>
  </div>
</div>

{{-- ── Artículos en pestañas ── --}}
<div class="content-card animate-in mb-4">

  <ul class="nav nav-tabs" role="tablist">
    <li class="nav-item">
      <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabRopa" type="button">
        <i class="fas fa-tshirt me-2"></i>Ropa de Uso Diario
        <span class="tab-badge">{{ count($ropaItems) }}</span>
      </button>
    </li>
    <li class="nav-item">
      <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabCalzado" type="button">
        <i class="fas fa-shoe-prints me-2"></i>Calzado
        <span class="tab-badge">{{ count($calzadoItems) }}</span>
      </button>
    </li>
    <li class="nav-item">
      <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabHigiene" type="button">
        <i class="fas fa-pump-soap me-2"></i>Higiene y Accesorios
        <span class="tab-badge">{{ count($higieneItems) }}</span>
      </button>
    </li>
  </ul>

  <div class="tab-content">

    {{-- Tab: Ropa --}}
    <div class="tab-pane fade show active" id="tabRopa" role="tabpanel">
      <div class="table-responsive">
        <table class="table items-table mb-0">
          <thead><tr>
            <th style="width:52%">Artículo</th>
            <th style="width:14%">Cantidad</th>
            <th>Observaciones</th>
          </tr></thead>
          <tbody>
            @foreach($ropaItems as $key => $label)
            <tr>
              <td>{{ $label }}</td>
              <td>
                <input type="number" name="ropa[{{ $key }}][cantidad]" min="0"
                       value="{{ old("ropa.$key.cantidad", 0) }}"
                       class="form-control qty-input" style="font-size:13px;">
              </td>
              <td>
                <input type="text" name="ropa[{{ $key }}][observaciones]" maxlength="200"
                       value="{{ old("ropa.$key.observaciones") }}"
                       class="form-control" placeholder="Observaciones" style="font-size:13px;">
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>

    {{-- Tab: Calzado --}}
    <div class="tab-pane fade" id="tabCalzado" role="tabpanel">
      <div class="table-responsive">
        <table class="table items-table mb-0">
          <thead><tr>
            <th style="width:52%">Artículo</th>
            <th style="width:14%">Cantidad</th>
            <th>Observaciones</th>
          </tr></thead>
          <tbody>
            @foreach($calzadoItems as $key => $label)
            <tr>
              <td>{{ $label }}</td>
              <td>
                <input type="number" name="calzado[{{ $key }}][cantidad]" min="0"
                       value="{{ old("calzado.$key.cantidad", 0) }}"
                       class="form-control qty-input" style="font-size:13px;">
              </td>
              <td>
                <input type="text" name="calzado[{{ $key }}][observaciones]" maxlength="200"
                       value="{{ old("calzado.$key.observaciones") }}"
                       class="form-control" placeholder="Observaciones" style="font-size:13px;">
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>

    {{-- Tab: Higiene --}}
    <div class="tab-pane fade" id="tabHigiene" role="tabpanel">
      <div class="alert alert-warning mx-3 mt-3 mb-2" style="font-size:12px;">
        <i class="fas fa-exclamation-triangle me-1"></i>
        Verificar que <strong>desodorante</strong> y <strong>enjuague bucal</strong> sean <strong>SIN ALCOHOL</strong>.
        El reloj de pulso no debe ser ostentoso.
      </div>
      <div class="table-responsive">
        <table class="table items-table mb-0">
          <thead><tr>
            <th style="width:52%">Artículo</th>
            <th style="width:14%">Cantidad</th>
            <th>Observaciones</th>
          </tr></thead>
          <tbody>
            @foreach($higieneItems as $key => $label)
            <tr>
              <td>
                @if(in_array($key, ['desodorante', 'enjuague_bucal']))
                  <span class="warn-pill">SIN ALCOHOL</span>
                @elseif($key === 'reloj_pulso')
                  <span class="warn-pill">NO OSTENTOSO</span>
                @endif
                {{ str_replace([' (SIN ALCOHOL ⚠️)', ' (sin ostentación)'], '', $label) }}
              </td>
              <td>
                <input type="number" name="higiene[{{ $key }}][cantidad]" min="0"
                       value="{{ old("higiene.$key.cantidad", 0) }}"
                       class="form-control qty-input" style="font-size:13px;">
              </td>
              <td>
                <input type="text" name="higiene[{{ $key }}][observaciones]" maxlength="200"
                       value="{{ old("higiene.$key.observaciones") }}"
                       class="form-control" placeholder="Observaciones" style="font-size:13px;">
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>

  </div>{{-- /tab-content --}}
</div>

{{-- ── Observaciones generales ── --}}
<div class="content-card animate-in mb-4">
  <div class="card-header-custom">
    <h5 class="mb-0"><i class="fas fa-sticky-note me-2" style="color:var(--mk-primary);"></i>Observaciones Generales</h5>
  </div>
  <div class="card-body">
    <textarea name="observaciones" class="form-control" rows="3" maxlength="1000"
              placeholder="Cualquier observación adicional sobre las pertenencias..."
              style="font-size:13px;">{{ old('observaciones') }}</textarea>
  </div>
</div>

{{-- ── Firmas ── --}}
<div class="content-card animate-in mb-4">
  <div class="card-header-custom">
    <h5 class="mb-0"><i class="fas fa-signature me-2" style="color:var(--mk-primary);"></i>Validación y Firmas</h5>
  </div>
  <div class="card-body">
    <div class="row g-4">
      <div class="col-md-6">
        <label class="form-label fw-semibold" style="font-size:13px;">Nombre del Paciente</label>
        <input type="text" class="form-control mb-3" readonly
               id="inpPacienteNombreFirma"
               value="{{ old('paciente_nombre') }}"
               style="font-size:13px; background:#F8F8F8; color:var(--mk-text-secondary);"
               placeholder="Se llena al seleccionar el paciente">
        <div class="firma-box">
          <i class="fas fa-pen-nib fa-xl mb-2 d-block" style="opacity:.25;"></i>
          Firma del Paciente<br>
          <small style="font-size:10px;">(Firma física en documento impreso)</small>
        </div>
      </div>
      <div class="col-md-6">
        <label class="form-label fw-semibold" style="font-size:13px;">Nombre del Consejero</label>
        <input type="text" name="terapeuta_nombre" class="form-control mb-3" readonly
               value="{{ old('terapeuta_nombre', auth()->user()->name) }}"
               style="font-size:13px; background:#F8F8F8; color:var(--mk-text-secondary);">
        <div class="firma-box">
          <i class="fas fa-pen-nib fa-xl mb-2 d-block" style="opacity:.25;"></i>
          Firma del Consejero<br>
          <small style="font-size:10px;">(Firma física en documento impreso)</small>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- ── Botones ── --}}
<div class="d-flex gap-3 justify-content-end mb-5">
  <a href="{{ route('CLI.InventarioPertenencias.index') }}" class="btn btn-outline-mk">Cancelar</a>
  <button type="submit" class="btn btn-primary-mk">
    <i class="fas fa-save me-2"></i>Guardar Inventario
  </button>
</div>

</form>

@push('scripts')
<script>
(function () {
  const map = @json($pacientesMap);

  const selPaciente         = document.getElementById('selPaciente');
  const inpNombre           = document.getElementById('inpPacienteNombre');
  const inpNombreFirma      = document.getElementById('inpPacienteNombreFirma');

  function syncNombre() {
    const nombre = map[selPaciente.value] ?? '';
    inpNombre.value      = nombre;
    inpNombreFirma.value = nombre;
  }

  selPaciente.addEventListener('change', syncNombre);

  // Si hay un valor preseleccionado (old input tras error de validación)
  if (selPaciente.value) syncNombre();
})();
</script>
@endpush

@endsection
