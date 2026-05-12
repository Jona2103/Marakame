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
.invalid-cat {
  display: none; font-size: 11px; font-weight: 500;
  color: #DC2626; margin-top: 3px;
}
.invalid-cat.visible { display: block; }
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
    <strong>Área Solicitante:</strong> El departamento que necesita los artículos.<br>
    <strong>Fecha necesaria:</strong> Para cuándo se requieren los artículos (opcional).<br>
    <strong>Artículos:</strong> <strong style="color:#DC2626;">Obligatorio elegir del catálogo</strong> — esto permite que la Orden de Compra asigne automáticamente al proveedor correcto. Si no existe, <a href="{{ route('ADM.Suministros.create') }}" target="_blank">agrégalo al catálogo</a> primero.<br>
    <strong>Precio:</strong> Opcional. Se llena automáticamente desde el catálogo y se usa para estimar el total.<br>
    <strong>Justificación:</strong> Explica para qué se usará. Ej: <em>«Alimentación 45 pacientes Unidad 1, semana 12–18 mayo.»</em><br>
    <strong>Flujo de aprobación:</strong> Jefe de Área → Administración → Dirección antes de generar Orden de Compra.<br>
    <strong>Ventana de recepción:</strong> Martes 9:00–15:00 (advertencia, no bloquea).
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

@if($errors->any())
<div class="alert alert-danger mb-3">
  <strong><i class="fas fa-exclamation-triangle me-1"></i>Revisa los datos:</strong>
  <ul class="mb-0 mt-1">
    @foreach($errors->all() as $error)
      <li>{{ $error }}</li>
    @endforeach
  </ul>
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
              <select id="area_solicitante" name="area_solicitante"
                      class="form-select @error('area_solicitante') is-invalid @enderror" required>
                <option value="">Seleccionar área...</option>
                @foreach($areas as $area)
                  <option value="{{ $area }}" {{ old('area_solicitante') === $area ? 'selected' : '' }}>{{ $area }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">Fecha solicitud</label>
              <input type="text" class="form-control" value="{{ now()->format('d/m/Y') }}"
                     style="background:#F8F9FA;color:var(--mk-text-secondary);" readonly>
            </div>
            <div class="col-md-3">
              <label class="form-label" for="fecha_necesaria">Fecha necesaria</label>
              <input type="date" id="fecha_necesaria" name="fecha_necesaria"
                     class="form-control @error('fecha_necesaria') is-invalid @enderror"
                     value="{{ old('fecha_necesaria') }}"
                     min="{{ now()->toDateString() }}">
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
              <i class="fas fa-info-circle me-1"></i>Obligatorio elegir del catálogo
            </span>
            <button type="button" class="btn btn-sm btn-outline-mk" id="btnAgregarArticulo">
              <i class="fas fa-plus me-1"></i>Agregar
            </button>
          </div>
        </div>
        <div class="card-body p-0">
          <datalist id="catalogoSuministros">
            @foreach($suministros as $s)
              <option value="{{ $s->nombre }}" data-id="{{ $s->id }}"
                      data-unidad="{{ $s->unidad }}"
                      data-precio="{{ $s->precio_referencia ?? 0 }}">
            @endforeach
          </datalist>

          <table class="table mk-table mb-0" id="tablaArticulos">
            <thead>
              <tr>
                <th>Producto *</th>
                <th style="width:90px;">Cantidad *</th>
                <th style="width:120px;">Unidad *</th>
                <th style="width:130px;">Precio unitario</th>
                <th style="width:130px;">Subtotal</th>
                <th style="width:40px;"></th>
              </tr>
            </thead>
            <tbody id="articulosBody">
              <tr class="fila-articulo">
                <td>
                  <input type="text" name="articulos[0][descripcion]"
                         class="form-control form-control-sm campo-descripcion"
                         list="catalogoSuministros"
                         placeholder="Buscar en catálogo..."
                         autocomplete="off" required>
                  <input type="hidden" name="articulos[0][suministro_id]" class="campo-suministro-id">
                  <span class="invalid-cat">
                    <i class="fas fa-times-circle me-1"></i>Debe seleccionarse del catálogo
                  </span>
                </td>
                <td>
                  <input type="number" name="articulos[0][cantidad]"
                         class="form-control form-control-sm campo-cantidad"
                         min="1" max="500" value="1" required>
                </td>
                <td>
                  <input type="text" name="articulos[0][unidad]"
                         class="form-control form-control-sm campo-unidad"
                         placeholder="Pieza, Kg..." required>
                </td>
                <td>
                  <div class="input-group input-group-sm">
                    <span class="input-group-text">$</span>
                    <input type="number" name="articulos[0][precio_unitario]"
                           class="form-control campo-precio"
                           min="0" step="0.01" placeholder="0.00">
                  </div>
                </td>
                <td>
                  <input type="text" class="form-control form-control-sm campo-subtotal"
                         readonly value="$0.00">
                </td>
                <td>
                  <button type="button" class="btn btn-sm btn-outline-danger btn-eliminar d-none">
                    <i class="fas fa-trash"></i>
                  </button>
                </td>
              </tr>
            </tbody>
            <tfoot>
              <tr>
                <td colspan="4" class="text-end"><strong>Total Estimado</strong></td>
                <td><strong>$<span id="totalEstimado">0.00</span></strong></td>
                <td></td>
              </tr>
            </tfoot>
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
          <textarea name="justificacion" id="justificacion"
                    class="form-control @error('justificacion') is-invalid @enderror"
                    rows="3" required
                    placeholder="Ej: Alimentación 45 pacientes Unidad 1, semana 12–18 mayo. Stock agotado.">{{ old('justificacion') }}</textarea>
        </div>
      </div>

    </div>

    <div class="col-lg-4">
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
        </div>
      </div>

      <div class="d-grid gap-2">
        <button type="submit" class="btn btn-primary-mk" id="btnEnviar">
          <i class="fas fa-paper-plane me-2"></i>Enviar Requisición
        </button>
        <a href="{{ route('ADM.Requisiciones.index') }}" class="btn btn-ghost-mk" id="btnCancelar">Cancelar</a>
      </div>
    </div>
  </div>
</form>

@push('scripts')
<script>
// Catálogo de suministros indexado por nombre
const suministrosMap = {};
@foreach($suministros as $s)
suministrosMap[{{ json_encode($s->nombre) }}] = {
  id:     {{ $s->id }},
  unidad: {{ json_encode($s->unidad) }},
  precio: {{ (float) ($s->precio_referencia ?? 0) }}
};
@endforeach

function resolverFila(fila) {
  const inputDesc  = fila.querySelector('.campo-descripcion');
  const inputId    = fila.querySelector('.campo-suministro-id');
  const inputUnid  = fila.querySelector('.campo-unidad');
  const inputPrec  = fila.querySelector('.campo-precio');
  const invalidMsg = fila.querySelector('.invalid-cat');

  const val   = inputDesc.value.trim();
  const match = val ? suministrosMap[val] : null;

  if (match) {
    inputId.value    = match.id;
    inputUnid.value  = match.unidad;
    if (!inputPrec.value || parseFloat(inputPrec.value) === 0) {
      inputPrec.value = match.precio.toFixed(2);
    }
    invalidMsg.classList.remove('visible');
    inputDesc.classList.remove('is-invalid');
  } else {
    inputId.value = '';
    invalidMsg.classList.toggle('visible', val.length > 0);
    if (val.length > 0) inputDesc.classList.add('is-invalid');
    else inputDesc.classList.remove('is-invalid');
  }
  recalcularSubtotal(fila);
}

function recalcularSubtotal(fila) {
  const cant   = parseFloat(fila.querySelector('.campo-cantidad').value) || 0;
  const precio = parseFloat(fila.querySelector('.campo-precio').value)   || 0;
  const sub    = cant * precio;
  fila.querySelector('.campo-subtotal').value = '$' + sub.toFixed(2);
  recalcularTotal();
}

function recalcularTotal() {
  let total = 0;
  document.querySelectorAll('.fila-articulo').forEach(function(f) {
    const cant   = parseFloat(f.querySelector('.campo-cantidad').value) || 0;
    const precio = parseFloat(f.querySelector('.campo-precio').value)   || 0;
    total += cant * precio;
  });
  document.getElementById('totalEstimado').textContent = total.toFixed(2);
}

function initFila(fila) {
  fila.querySelector('.campo-descripcion').addEventListener('input',  () => resolverFila(fila));
  fila.querySelector('.campo-descripcion').addEventListener('change', () => resolverFila(fila));
  fila.querySelector('.campo-cantidad').addEventListener('input', () => recalcularSubtotal(fila));
  fila.querySelector('.campo-precio').addEventListener('input',  () => recalcularSubtotal(fila));
}

document.querySelectorAll('.fila-articulo').forEach(initFila);

let contador = 1;
document.getElementById('btnAgregarArticulo').addEventListener('click', function() {
  const tbody = document.getElementById('articulosBody');
  const fila  = document.createElement('tr');
  fila.className = 'fila-articulo';
  fila.innerHTML = `
    <td>
      <input type="text" name="articulos[${contador}][descripcion]"
             class="form-control form-control-sm campo-descripcion"
             list="catalogoSuministros" placeholder="Buscar en catálogo..."
             autocomplete="off" required>
      <input type="hidden" name="articulos[${contador}][suministro_id]" class="campo-suministro-id">
      <span class="invalid-cat"><i class="fas fa-times-circle me-1"></i>Debe seleccionarse del catálogo</span>
    </td>
    <td>
      <input type="number" name="articulos[${contador}][cantidad]"
             class="form-control form-control-sm campo-cantidad"
             min="1" max="500" value="1" required>
    </td>
    <td>
      <input type="text" name="articulos[${contador}][unidad]"
             class="form-control form-control-sm campo-unidad"
             placeholder="Pieza, Kg..." required>
    </td>
    <td>
      <div class="input-group input-group-sm">
        <span class="input-group-text">$</span>
        <input type="number" name="articulos[${contador}][precio_unitario]"
               class="form-control campo-precio" min="0" step="0.01" placeholder="0.00">
      </div>
    </td>
    <td>
      <input type="text" class="form-control form-control-sm campo-subtotal" readonly value="$0.00">
    </td>
    <td>
      <button type="button" class="btn btn-sm btn-outline-danger btn-eliminar">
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
    recalcularTotal();
  }
});

function actualizarBotones() {
  const filas = document.querySelectorAll('.fila-articulo');
  filas.forEach((f, i) => {
    const btn = f.querySelector('.btn-eliminar');
    btn.classList.toggle('d-none', filas.length === 1 && i === 0);
  });
}

// Validación al enviar: todos los artículos deben tener suministro_id
document.getElementById('formRequisicion').addEventListener('submit', function(e) {
  let valido = true;
  document.querySelectorAll('.fila-articulo').forEach(function(f) {
    const sumId = f.querySelector('.campo-suministro-id').value;
    if (!sumId) {
      valido = false;
      f.querySelector('.invalid-cat').classList.add('visible');
      f.querySelector('.campo-descripcion').classList.add('is-invalid');
    }
  });
  if (!valido) {
    e.preventDefault();
    alert('Todos los artículos deben seleccionarse del catálogo. Las filas marcadas no son válidas.');
  }
});

// Guard: cambios sin guardar
let formDirty = false;
document.getElementById('formRequisicion').addEventListener('input', () => { formDirty = true; });
document.getElementById('formRequisicion').addEventListener('submit', () => { formDirty = false; });
document.getElementById('btnCancelar').addEventListener('click', function(e) {
  if (formDirty && !confirm('Hay cambios sin guardar. ¿Descartar y salir?')) e.preventDefault();
});
window.addEventListener('beforeunload', function(e) {
  if (formDirty) { e.preventDefault(); e.returnValue = ''; }
});
</script>
@endpush
@endsection
