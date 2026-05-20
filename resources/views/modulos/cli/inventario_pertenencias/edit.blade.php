@extends('layouts.clinical')
@section('title', 'Editar Inventario de Pertenencias')
@section('page-title', 'Inventario de Pertenencias')

@push('styles')
<style>
.nav-tabs .nav-link          { font-size:12px; font-weight:600; color:var(--mk-text-secondary); border:none; border-bottom:2px solid transparent; padding:10px 18px; }
.nav-tabs .nav-link.active   { color:var(--mk-primary); border-bottom-color:var(--mk-primary); background:transparent; }
.nav-tabs .nav-link:hover:not(.active) { color:var(--mk-text); border-bottom-color:#DEE2E6; }
.nav-tabs { border-bottom:1px solid #E5E5E5; padding:0 16px; }
.tab-content { padding:0; }

.items-table th { font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.4px;
  color:var(--mk-text-secondary); background:var(--mk-bg); padding:8px 16px; border-bottom:1px solid #E5E5E5; }
.items-table td { padding:8px 16px; font-size:13px; vertical-align:middle; border-bottom:1px solid #F5F5F5; }
.items-table tbody tr:last-child td { border-bottom:none; }
.items-table tbody tr:hover { background:rgba(139,26,43,.025); }
.qty-input { width:72px; text-align:center; }
.warn-pill { font-size:10px; font-weight:700; color:#92400E; background:#FEF3C7; border:1px solid #F59E0B;
  border-radius:20px; padding:1px 8px; margin-left:4px; vertical-align:middle; display:inline-block; }
</style>
@endpush

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
    <div>
      <h1>Editar Inventario de Pertenencias</h1>
      <p class="mb-0" style="color:var(--mk-text-secondary);font-size:14px;margin-top:2px;">
        {{ $inv->paciente_nombre ?? '—' }}
      </p>
    </div>
    <a href="{{ route('CLI.InventarioPertenencias.show', $inv->id) }}" class="btn btn-outline-mk">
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

<form action="{{ route('CLI.InventarioPertenencias.update', $inv->id) }}" method="POST">
@csrf
@method('PUT')

{{-- ── Datos generales ── --}}
<div class="content-card animate-in mb-4">
  <div class="card-header-custom">
    <h5 class="mb-0"><i class="fas fa-user me-2" style="color:var(--mk-primary);"></i>Datos Generales</h5>
  </div>
  <div class="card-body">
    <div class="row g-3 align-items-end">
      <div class="col-md-5">
        <label class="form-label fw-semibold" style="font-size:13px;">Paciente</label>
        <input type="text" class="form-control" readonly value="{{ $inv->paciente_nombre ?? '—' }}"
               style="font-size:13px; background:#F8F8F8; color:var(--mk-text-secondary);">
      </div>
      <div class="col-md-3">
        <label class="form-label fw-semibold" style="font-size:13px;">Fecha <span class="text-danger">*</span></label>
        <input type="date" name="fecha" class="form-control" required
               value="{{ old('fecha', $inv->fecha?->format('Y-m-d')) }}" style="font-size:13px;">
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
      </button>
    </li>
    <li class="nav-item">
      <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabCalzado" type="button">
        <i class="fas fa-shoe-prints me-2"></i>Calzado
      </button>
    </li>
    <li class="nav-item">
      <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabHigiene" type="button">
        <i class="fas fa-pump-soap me-2"></i>Higiene y Accesorios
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
            @php
              $stored = $inv->ropa[$key] ?? [];
              $qty = old("ropa.$key.cantidad", $stored['cantidad'] ?? 0);
              $obs = old("ropa.$key.observaciones", $stored['observaciones'] ?? '');
            @endphp
            <tr>
              <td>{{ $label }}</td>
              <td>
                <input type="number" name="ropa[{{ $key }}][cantidad]" min="0"
                       value="{{ $qty }}"
                       class="form-control qty-input" style="font-size:13px;">
              </td>
              <td>
                <input type="text" name="ropa[{{ $key }}][observaciones]" maxlength="200"
                       value="{{ $obs }}"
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
            @php
              $stored = $inv->calzado[$key] ?? [];
              $qty = old("calzado.$key.cantidad", $stored['cantidad'] ?? 0);
              $obs = old("calzado.$key.observaciones", $stored['observaciones'] ?? '');
            @endphp
            <tr>
              <td>{{ $label }}</td>
              <td>
                <input type="number" name="calzado[{{ $key }}][cantidad]" min="0"
                       value="{{ $qty }}"
                       class="form-control qty-input" style="font-size:13px;">
              </td>
              <td>
                <input type="text" name="calzado[{{ $key }}][observaciones]" maxlength="200"
                       value="{{ $obs }}"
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
            @php
              $stored = $inv->higiene[$key] ?? [];
              $qty = old("higiene.$key.cantidad", $stored['cantidad'] ?? 0);
              $obs = old("higiene.$key.observaciones", $stored['observaciones'] ?? '');
            @endphp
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
                       value="{{ $qty }}"
                       class="form-control qty-input" style="font-size:13px;">
              </td>
              <td>
                <input type="text" name="higiene[{{ $key }}][observaciones]" maxlength="200"
                       value="{{ $obs }}"
                       class="form-control" placeholder="Observaciones" style="font-size:13px;">
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>

  </div>
</div>

{{-- ── Observaciones generales ── --}}
<div class="content-card animate-in mb-4">
  <div class="card-header-custom">
    <h5 class="mb-0"><i class="fas fa-sticky-note me-2" style="color:var(--mk-primary);"></i>Observaciones Generales</h5>
  </div>
  <div class="card-body">
    <textarea name="observaciones" class="form-control" rows="3" maxlength="1000"
              placeholder="Cualquier observación adicional..."
              style="font-size:13px;">{{ old('observaciones', $inv->observaciones) }}</textarea>
  </div>
</div>

{{-- ── Botones ── --}}
<div class="d-flex gap-3 justify-content-end mb-5">
  <a href="{{ route('CLI.InventarioPertenencias.show', $inv->id) }}" class="btn btn-outline-mk">Cancelar</a>
  <button type="submit" class="btn btn-primary-mk">
    <i class="fas fa-save me-2"></i>Guardar Cambios
  </button>
</div>

</form>
@endsection
