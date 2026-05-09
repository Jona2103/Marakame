@extends('layouts.clinical')
@section('title', 'Nueva Requisición')
@section('page-title', 'Recursos Materiales — Requisiciones')

@push('styles')
<style>
.help-toggle {
  background: none; border: none; padding: 0;
  font-size: 11px; font-weight: 600; color: var(--mk-text-secondary);
  cursor: pointer; display: inline-flex; align-items: center; gap: 5px;
  text-decoration: none;
}
.help-toggle:hover { color: var(--mk-primary); }
.help-section {
  background: #FAFAFA; border: 1px solid var(--mk-border, #E9ECEF);
  border-radius: var(--mk-radius); padding: 16px 20px; font-size: 12px;
  line-height: 1.7; color: var(--mk-text-secondary);
}
.help-section strong { color: var(--mk-text); }
.mismatch-hint {
  display: none; font-size: 11px; font-weight: 500;
  color: #856404; margin-top: 3px;
}
.mismatch-hint.visible { display: block; }
</style>
@endpush

@section('content')

@php
  $ahora     = now();
  $ventanaOk = ($ahora->dayOfWeek === 2 && $ahora->hour >= 9 && $ahora->hour < 15);
@endphp

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
    <div>
      <h1>Nueva Requisición</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('ADM.Requisiciones.index') }}">Requisiciones</a></li>
          <li class="breadcrumb-item active">Nueva</li>
        </ol>
      </nav>
    </div>
    <button type="button" class="help-toggle" data-bs-toggle="collapse" data-bs-target="#helpSection" aria-expanded="false">
      <i class="fas fa-question-circle"></i> Cómo llenar esta solicitud
    </button>
  </div>
</div>

{{-- Guía rápida --}}
<div class="collapse mb-3" id="helpSection">
  <div class="help-section">
    <strong>Área Solicitante:</strong> El departamento que necesita los artículos (ej. Almacén, Clínico, Médico).<br>
    <strong>Artículos:</strong> Busca en el catálogo para vincular el artículo al inventario. Si no aparece, escríbelo libremente.<br>
    <strong>Unidad de medida:</strong> La medida del artículo, no el área destino. Ej: Pieza, Caja, Kg, Litro, Frasco.<br>
    <strong>Justificación:</strong> Explica para qué se usará y cuándo. Ej: <em>«Necesario para alimentación de 45 pacientes en Unidad 1, semana 12–18 mayo. Stock actual agotado.»</em><br>
    <strong>Flujo de aprobación:</strong> La requisición pasa por Jefe de Área → Administración → Dirección antes de generar una orden de compra.<br>
    <strong>Ventana de recepción:</strong> Los martes de 9:00 a 15:00. Fuera de ese horario la solicitud queda registrada y se procesa en la próxima ventana.
  </div>
</div>

@if(!$ventanaOk)
<div class="gate-warning mb-3" role="alert" aria-live="polite">
  <i class="fas fa-clock"></i>
  <strong>Ventana de recepción cerrada.</strong>
  Las requisiciones se reciben los <strong>martes de 9:00 a 15:00</strong>.
  La solicitud quedará registrada y será procesada en la próxima ventana.
</div>
@endif

<form method="POST" action="{{ route('ADM.Requisiciones.store') }}" class="mk-form" id="formRequisicion">
  @csrf
  <div class="row g-3">
    <div class="col-lg-8">

      {{-- Datos generales --}}
      <div class="content-card animate-in mb-3">
        <div class="card-header-custom">
          <h5><i class="fas fa-file-alt me-2 text-muted"></i>Datos Generales</h5>
        </div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label" for="area_solicitante">
                Área Solicitante <span class="text-danger">*</span>
              </label>
              <select
                id="area_solicitante"
                name="area_solicitante"
                class="form-select @error('area_solicitante') is-invalid @enderror"
                aria-describedby="area_error"
                required>
                <option value="">Seleccionar área...</option>
                @foreach($areas as $area)
                  <option value="{{ $area }}" {{ old('area_solicitante') === $area ? 'selected' : '' }}>{{ $area }}</option>
                @endforeach
              </select>
              @error('area_solicitante')
                <div id="area_error" class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">Fecha</label>
              <input type="text" class="form-control" value="{{ now()->format('d/m/Y') }}"
                     style="background:#F8F9FA;color:var(--mk-text-secondary);" readonly>
            </div>
          </div>
        </div>
      </div>

      {{-- Artículos --}}
      <div class="content-card animate-in animate-delay-1 mb-3">
        <div class="card-header-custom d-flex justify-content-between align-items-center">
          <h5 class="mb-0"><i class="fas fa-list me-2 text-muted"></i>Artículos Solicitados</h5>
          <div class="d-flex gap-2 align-items-center">
            <span style="font-size:11px;font-weight:500;color:var(--mk-text-secondary);">
              <i class="fas fa-info-circle me-1"></i>Busca en el catálogo o escribe libremente
            </span>
            <button type="button" class="btn btn-sm btn-outline-mk" id="btnAgregarArticulo">
              <i class="fas fa-plus me-1"></i>Agregar
            </button>
          </div>
        </div>
        <div class="card-body p-0">
          <datalist id="catalogoSuministros">
            @foreach($suministros as $s)
              <option value="{{ $s->nombre }}" data-id="{{ $s->id }}" data-unidad="{{ $s->unidad }}">
            @endforeach
          </datalist>

          <table class="table mk-table mb-0" id="tablaArticulos">
            <thead>
              <tr>
                <th>Producto</th>
                <th style="width:90px;">Cantidad</th>
                <th style="width:130px;">Unidad de medida</th>
                <th style="width:40px;"></th>
              </tr>
            </thead>
            <tbody id="articulosBody">
              <tr class="fila-articulo">
                <td>
                  <input type="text"
                         name="articulos[0][descripcion]"
                         class="form-control form-control-sm campo-descripcion"
                         list="catalogoSuministros"
                         placeholder="Escribir o buscar del catálogo..."
                         autocomplete="off" required>
                  <input type="hidden" name="articulos[0][suministro_id]" class="campo-suministro-id">
                  <span class="mismatch-hint"><i class="fas fa-exclamation-triangle me-1"></i>No encontrado en catálogo, se registrará como texto libre</span>
                </td>
                <td>
                  <input type="number" name="articulos[0][cantidad]"
                         class="form-control form-control-sm" min="1" max="500" value="1" required>
                </td>
                <td>
                  <input type="text" name="articulos[0][unidad]"
                         class="form-control form-control-sm campo-unidad"
                         placeholder="Pieza, Caja, Kg..." required>
                </td>
                <td>
                  <button type="button" class="btn btn-sm btn-outline-danger btn-eliminar d-none"
                          aria-label="Eliminar artículo">
                    <i class="fas fa-trash"></i>
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        @if($suministros->isEmpty())
        <div class="px-4 py-3" style="border-top:1px solid #F0F0F0;">
          <span style="font-size:11px;color:var(--mk-text-secondary);">
            <i class="fas fa-exclamation-circle me-1"></i>
            El catálogo está vacío.
            <a href="{{ route('ADM.Suministros.create') }}" target="_blank" style="color:var(--mk-primary);">Agregar artículos al catálogo</a>
          </span>
        </div>
        @endif
      </div>

      {{-- Justificación --}}
      <div class="content-card animate-in animate-delay-2 mb-3">
        <div class="card-header-custom">
          <h5><i class="fas fa-align-left me-2 text-muted"></i>Justificación</h5>
        </div>
        <div class="card-body">
          <textarea
            name="justificacion"
            id="justificacion"
            class="form-control @error('justificacion') is-invalid @enderror"
            aria-describedby="just_error just_hint"
            rows="3" required
            placeholder="Ej: Necesario para alimentación de 45 pacientes en Unidad 1, semana 12–18 mayo. Stock actual agotado.">{{ old('justificacion') }}</textarea>
          @error('justificacion')
            <div id="just_error" class="invalid-feedback">{{ $message }}</div>
          @enderror
          <div id="just_hint" style="font-size:11px;color:var(--mk-text-secondary);margin-top:4px;">
            Describe la necesidad, el uso específico y el área destino. Una justificación clara acelera la aprobación.
          </div>
        </div>
      </div>

    </div>

    <div class="col-lg-4">

      {{-- Flujo de aprobación --}}
      <div class="content-card animate-in animate-delay-1 mb-3">
        <div class="card-header-custom">
          <h5><i class="fas fa-tasks me-2 text-muted"></i>Flujo de Aprobación</h5>
        </div>
        <div class="card-body">
          <div class="workflow-stepper">
            <div class="step step-active">
              <div class="step-icon">1</div>
              <div class="step-label">Solicitante</div>
              <div class="step-meta">En elaboración</div>
            </div>
            <div class="step step-pending">
              <div class="step-icon">2</div>
              <div class="step-label">Jefe de Área</div>
            </div>
            <div class="step step-pending">
              <div class="step-icon">3</div>
              <div class="step-label">Administración</div>
            </div>
            <div class="step step-pending">
              <div class="step-icon">4</div>
              <div class="step-label">Dirección</div>
            </div>
          </div>
          <p style="font-size:12px;color:var(--mk-text-secondary);margin-top:16px;margin-bottom:0;">
            Al guardar, la requisición pasa a revisión del Jefe de Área.
          </p>
        </div>
      </div>

      <div class="d-grid gap-2">
        <button type="submit" class="btn btn-primary-mk" id="btnEnviar">
          <i class="fas fa-paper-plane me-2"></i>Enviar Requisición
        </button>
        <a href="{{ route('ADM.Requisiciones.index') }}" class="btn btn-ghost-mk" id="btnCancelar">
          Cancelar
        </a>
      </div>

    </div>
  </div>
</form>

@push('scripts')
<script>
// Mapa de suministros indexados por nombre para búsqueda O(1)
const suministrosMap = {};
@foreach($suministros as $s)
suministrosMap[{{ json_encode($s->nombre) }}] = { id: {{ $s->id }}, unidad: {{ json_encode($s->unidad) }} };
@endforeach

function initFila(fila) {
  const inputDesc  = fila.querySelector('.campo-descripcion');
  const inputId    = fila.querySelector('.campo-suministro-id');
  const inputUnid  = fila.querySelector('.campo-unidad');
  const mismatch   = fila.querySelector('.mismatch-hint');

  function resolverCatalogo() {
    const val = inputDesc.value.trim();
    const match = val ? suministrosMap[val] : null;
    if (match) {
      inputId.value   = match.id;
      inputUnid.value = match.unidad;
      if (mismatch) mismatch.classList.remove('visible');
    } else {
      inputId.value = '';
      // Solo mostrar aviso si hay texto y no vacío
      if (mismatch) mismatch.classList.toggle('visible', val.length > 0);
    }
  }

  inputDesc.addEventListener('change', resolverCatalogo);
  inputDesc.addEventListener('input', resolverCatalogo);
}

document.querySelectorAll('.fila-articulo').forEach(initFila);

let contador = 1;
document.getElementById('btnAgregarArticulo').addEventListener('click', function() {
  const tbody = document.getElementById('articulosBody');
  const fila  = document.createElement('tr');
  fila.className = 'fila-articulo';
  fila.innerHTML = `
    <td>
      <input type="text"
             name="articulos[${contador}][descripcion]"
             class="form-control form-control-sm campo-descripcion"
             list="catalogoSuministros"
             placeholder="Escribir o buscar del catálogo..."
             autocomplete="off" required>
      <input type="hidden" name="articulos[${contador}][suministro_id]" class="campo-suministro-id">
      <span class="mismatch-hint"><i class="fas fa-exclamation-triangle me-1"></i>No encontrado en catálogo, se registrará como texto libre</span>
    </td>
    <td>
      <input type="number" name="articulos[${contador}][cantidad]"
             class="form-control form-control-sm" min="1" max="500" value="1" required>
    </td>
    <td>
      <input type="text" name="articulos[${contador}][unidad]"
             class="form-control form-control-sm campo-unidad"
             placeholder="Pieza, Caja, Kg..." required>
    </td>
    <td>
      <button type="button" class="btn btn-sm btn-outline-danger btn-eliminar" aria-label="Eliminar artículo">
        <i class="fas fa-trash"></i>
      </button>
    </td>
  `;
  tbody.appendChild(fila);
  initFila(fila);
  fila.querySelector('.campo-descripcion').focus();
  contador++;
  actualizarBotones();
});

document.getElementById('articulosBody').addEventListener('click', function(e) {
  if (e.target.closest('.btn-eliminar')) {
    e.target.closest('tr').remove();
    actualizarBotones();
  }
});

function actualizarBotones() {
  const filas = document.querySelectorAll('.fila-articulo');
  filas.forEach((f, i) => {
    const btn = f.querySelector('.btn-eliminar');
    btn.classList.toggle('d-none', filas.length === 1 && i === 0);
  });
}

// Guard: advertir si hay cambios sin guardar al abandonar la página
let formDirty = false;
document.getElementById('formRequisicion').addEventListener('input', () => { formDirty = true; });
document.getElementById('formRequisicion').addEventListener('submit', () => { formDirty = false; });
document.getElementById('btnCancelar').addEventListener('click', function(e) {
  if (formDirty) {
    if (!confirm('Hay cambios sin guardar. ¿Descartar y salir?')) e.preventDefault();
  }
});
window.addEventListener('beforeunload', function(e) {
  if (formDirty) { e.preventDefault(); e.returnValue = ''; }
});
</script>
@endpush
@endsection
