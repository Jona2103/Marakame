@extends('layouts.clinical')
@section('title', 'Nueva Requisición')
@section('page-title', 'Nueva Requisición')

@push('styles')
<style>
.req-form-card {
  background:#fff; border:1px solid #E5E5E5; border-radius:16px;
  padding:28px 32px; box-shadow:0 2px 8px rgba(0,0,0,.04);
}
.req-section-label {
  font-size:11px; font-weight:800; letter-spacing:.8px;
  text-transform:uppercase; color:var(--mk-text-secondary);
  margin-bottom:10px; display:block;
}
.articulos-table th {
  font-size:11px; font-weight:700; letter-spacing:.4px;
  text-transform:uppercase; color:var(--mk-text-secondary);
  padding:8px 10px; background:#F7F7F7; border-bottom:1px solid #EBEBEB;
}
.articulos-table td { padding:8px 10px; vertical-align:middle; }
.articulos-table tr { border-bottom:1px solid #F5F5F5; }
.articulos-table tr:last-child { border-bottom:none; }
.btn-remove-row {
  width:28px; height:28px; border-radius:6px; border:none;
  background:rgba(239,68,68,.1); color:#DC2626;
  display:flex; align-items:center; justify-content:center;
  cursor:pointer; transition:background .15s;
}
.btn-remove-row:hover { background:rgba(239,68,68,.2); }
.info-banner {
  background:rgba(var(--mk-primary-rgb),.06); border:1px solid rgba(var(--mk-primary-rgb),.15);
  border-radius:10px; padding:12px 16px; font-size:13px; color:var(--mk-primary);
  display:flex; align-items:flex-start; gap:10px; margin-bottom:24px;
}
</style>
@endpush

@section('content')

<div class="page-header">
  <nav style="font-size:12px;color:var(--mk-text-secondary);">
    <a href="{{ route('CLI.Requisiciones.index') }}" style="color:var(--mk-text-secondary);text-decoration:none;">Mis Requisiciones</a>
    <span class="mx-2">›</span>
    <span style="color:var(--mk-text);font-weight:600;">Nueva Solicitud</span>
  </nav>
</div>

<div class="info-banner animate-in">
  <i class="fas fa-info-circle mt-1 flex-shrink-0"></i>
  <div>
    Tu solicitud será enviada directamente a <strong>Recursos Materiales</strong> para su revisión y aprobación.
    Recibirás confirmación una vez que sea procesada.
  </div>
</div>

<form method="POST" action="{{ route('CLI.Requisiciones.store') }}" id="reqForm">
  @csrf

  <div class="row g-4">

    {{-- ── Justificación ── --}}
    <div class="col-12">
      <div class="req-form-card animate-in">
        <span class="req-section-label">
          <i class="fas fa-file-alt me-2" style="color:var(--mk-primary);"></i>
          Justificación de la Solicitud
        </span>
        <textarea name="justificacion" rows="4"
                  class="form-control @error('justificacion') is-invalid @enderror"
                  placeholder="Describe el motivo de la solicitud, para qué se usarán los materiales, urgencia, etc.">{{ old('justificacion') }}</textarea>
        @error('justificacion')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>
    </div>

    {{-- ── Artículos ── --}}
    <div class="col-12">
      <div class="req-form-card animate-in animate-delay-1">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <span class="req-section-label mb-0">
            <i class="fas fa-boxes me-2" style="color:var(--mk-primary);"></i>
            Artículos Solicitados
          </span>
          <button type="button" class="btn btn-sm btn-outline-mk" onclick="addRow()">
            <i class="fas fa-plus me-1"></i>Agregar artículo
          </button>
        </div>

        @error('articulos')
          <div class="alert alert-danger py-2 px-3 mb-3" style="font-size:12px;border-radius:8px;">
            <i class="fas fa-exclamation-triangle me-1"></i>{{ $message }}
          </div>
        @enderror

        <div class="table-responsive">
          <table class="articulos-table w-100" id="articulosTable">
            <thead>
              <tr>
                <th style="width:36%;">Descripción</th>
                <th style="width:26%;">Suministro del catálogo <span style="font-weight:400;opacity:.6;">(opcional)</span></th>
                <th style="width:16%;">Unidad</th>
                <th style="width:12%;">Cantidad</th>
                <th style="width:10%;"></th>
              </tr>
            </thead>
            <tbody id="articulosBody">
              <tr class="articulo-row" data-index="0">
                <td>
                  <input type="text" name="articulos[0][descripcion]"
                         class="form-control form-control-sm"
                         placeholder="Ej. Papel bond tamaño carta"
                         value="{{ old('articulos.0.descripcion') }}" required>
                </td>
                <td>
                  <select name="articulos[0][suministro_id]"
                          class="form-select form-select-sm suministro-sel"
                          data-index="0">
                    <option value="">— Sin vincular —</option>
                    @foreach($suministros->groupBy('categoria') as $cat => $items)
                      <optgroup label="{{ $cat }}">
                        @foreach($items as $s)
                          <option value="{{ $s->id }}"
                                  data-unidad="{{ $s->unidad }}"
                                  data-nombre="{{ $s->nombre }}">
                            {{ $s->clave }} — {{ $s->nombre }}
                          </option>
                        @endforeach
                      </optgroup>
                    @endforeach
                  </select>
                </td>
                <td>
                  <input type="text" name="articulos[0][unidad]"
                         class="form-control form-control-sm unidad-input"
                         placeholder="Ej. Caja"
                         value="{{ old('articulos.0.unidad') }}" required>
                </td>
                <td>
                  <input type="number" name="articulos[0][cantidad]"
                         class="form-control form-control-sm"
                         min="1" value="{{ old('articulos.0.cantidad', 1) }}" required>
                </td>
                <td class="text-center">
                  <button type="button" class="btn-remove-row" onclick="removeRow(this)" title="Eliminar" disabled>
                    <i class="fas fa-times" style="font-size:11px;"></i>
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    {{-- ── Actions ── --}}
    <div class="col-12">
      <div class="d-flex gap-3 justify-content-end">
        <a href="{{ route('CLI.Requisiciones.index') }}" class="btn btn-outline-mk">
          Cancelar
        </a>
        <button type="submit" class="btn btn-primary-mk">
          <i class="fas fa-paper-plane me-2"></i>Enviar a Recursos Materiales
        </button>
      </div>
    </div>

  </div>
</form>

{{-- Row template (hidden) --}}
<template id="rowTemplate">
  <tr class="articulo-row" data-index="__IDX__">
    <td>
      <input type="text" name="articulos[__IDX__][descripcion]"
             class="form-control form-control-sm"
             placeholder="Descripción del artículo" required>
    </td>
    <td>
      <select name="articulos[__IDX__][suministro_id]"
              class="form-select form-select-sm suministro-sel"
              data-index="__IDX__">
        <option value="">— Sin vincular —</option>
        @foreach($suministros->groupBy('categoria') as $cat => $items)
          <optgroup label="{{ $cat }}">
            @foreach($items as $s)
              <option value="{{ $s->id }}"
                      data-unidad="{{ $s->unidad }}"
                      data-nombre="{{ $s->nombre }}">
                {{ $s->clave }} — {{ $s->nombre }}
              </option>
            @endforeach
          </optgroup>
        @endforeach
      </select>
    </td>
    <td>
      <input type="text" name="articulos[__IDX__][unidad]"
             class="form-control form-control-sm unidad-input"
             placeholder="Unidad" required>
    </td>
    <td>
      <input type="number" name="articulos[__IDX__][cantidad]"
             class="form-control form-control-sm"
             min="1" value="1" required>
    </td>
    <td class="text-center">
      <button type="button" class="btn-remove-row" onclick="removeRow(this)" title="Eliminar">
        <i class="fas fa-times" style="font-size:11px;"></i>
      </button>
    </td>
  </tr>
</template>

@endsection

@push('scripts')
<script>
let rowCount = 1;

function addRow() {
  const tmpl = document.getElementById('rowTemplate').innerHTML
    .replace(/__IDX__/g, rowCount++);
  const tbody = document.getElementById('articulosBody');
  tbody.insertAdjacentHTML('beforeend', tmpl);
  updateRemoveButtons();
  // Wire suministro autocomplete on new row
  const newRow = tbody.lastElementChild;
  newRow.querySelector('.suministro-sel').addEventListener('change', onSuministroChange);
}

function removeRow(btn) {
  btn.closest('tr').remove();
  updateRemoveButtons();
}

function updateRemoveButtons() {
  const rows = document.querySelectorAll('#articulosBody .articulo-row');
  rows.forEach(r => {
    r.querySelector('.btn-remove-row').disabled = rows.length === 1;
  });
}

function onSuministroChange(e) {
  const sel    = e.target;
  const idx    = sel.dataset.index;
  const opt    = sel.options[sel.selectedIndex];
  const unidad = opt.dataset.unidad || '';
  const nombre = opt.dataset.nombre || '';
  const row    = sel.closest('tr');
  if (unidad) row.querySelector('.unidad-input').value = unidad;
  if (nombre) row.querySelector('input[name*="descripcion"]').value = nombre;
}

// Wire first row
document.querySelector('.suministro-sel').addEventListener('change', onSuministroChange);
</script>
@endpush
