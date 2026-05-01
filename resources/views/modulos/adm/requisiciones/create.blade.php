@extends('layouts.clinical')
@section('title', 'Nueva Requisición')
@section('page-title', 'Solicitud de Requisición')

@section('content')
<div class="page-header">
  <div>
    <h1>Nueva Requisición</h1>
    <nav aria-label="breadcrumb"><ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('ADM.Requisiciones.index') }}">Requisiciones</a></li>
      <li class="breadcrumb-item active">Nueva</li>
    </ol></nav>
  </div>
</div>

<form method="POST" action="{{ route('ADM.Requisiciones.store') }}" class="mk-form" id="formRequisicion">
  @csrf
  <div class="row g-3">
    <div class="col-lg-8">
      <div class="content-card mb-3">
        <div class="card-header-custom"><h5><i class="fas fa-file-alt me-2 text-muted"></i>Datos Generales</h5></div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Área Solicitante *</label>
              <select name="area_solicitante" class="form-select @error('area_solicitante') is-invalid @enderror" required>
                <option value="">Seleccionar área...</option>
                @foreach($areas as $area)
                  <option value="{{ $area }}" {{ old('area_solicitante') === $area ? 'selected' : '' }}>{{ $area }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Fecha</label>
              <input type="text" class="form-control" value="{{ now()->format('d/m/Y') }}" readonly>
            </div>
          </div>
        </div>
      </div>

      {{-- Artículos con catálogo --}}
      <div class="content-card mb-3">
        <div class="card-header-custom d-flex justify-content-between align-items-center">
          <h5 class="mb-0"><i class="fas fa-list me-2 text-muted"></i>Artículos Solicitados</h5>
          <div class="d-flex gap-2 align-items-center">
            <span class="text-muted small">
              <i class="fas fa-info-circle me-1"></i>Busca en el catálogo o escribe libremente
            </span>
            <button type="button" class="btn btn-sm btn-outline-mk" id="btnAgregarArticulo">
              <i class="fas fa-plus me-1"></i>Agregar Artículo
            </button>
          </div>
        </div>
        <div class="card-body p-0">
          {{-- Catálogo como datalist global --}}
          <datalist id="catalogoSuministros">
            @foreach($suministros as $s)
              <option value="{{ $s->nombre }}" data-id="{{ $s->id }}" data-unidad="{{ $s->unidad }}">
            @endforeach
          </datalist>

          <table class="table mk-table mb-0" id="tablaArticulos">
            <thead>
              <tr>
                <th>Producto *</th>
                <th style="width:90px;">Cantidad *</th>
                <th style="width:110px;">Unidad *</th>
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
                </td>
                <td>
                  <input type="number" name="articulos[0][cantidad]"
                         class="form-control form-control-sm" min="1" value="1" required>
                </td>
                <td>
                  <input type="text" name="articulos[0][unidad]"
                         class="form-control form-control-sm campo-unidad"
                         placeholder="Pieza" required>
                </td>
                <td>
                  <button type="button" class="btn btn-sm btn-outline-danger btn-eliminar d-none">
                    <i class="fas fa-trash"></i>
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        @if($suministros->isEmpty())
        <div class="card-footer">
          <small class="text-muted">
            <i class="fas fa-exclamation-circle me-1"></i>
            El catálogo está vacío.
            <a href="{{ route('ADM.Suministros.create') }}" target="_blank">Agregar artículos</a>
          </small>
        </div>
        @endif
      </div>

      {{-- Justificación al final --}}
      <div class="content-card mb-3">
        <div class="card-header-custom"><h5><i class="fas fa-align-left me-2 text-muted"></i>Justificación</h5></div>
        <div class="card-body">
          <textarea name="justificacion" class="form-control @error('justificacion') is-invalid @enderror"
                    rows="3" required placeholder="Describir la necesidad y uso de los artículos solicitados...">{{ old('justificacion') }}</textarea>
          @error('justificacion')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      {{-- Stepper de aprobación --}}
      <div class="content-card mb-3">
        <div class="card-header-custom"><h5><i class="fas fa-tasks me-2 text-muted"></i>Flujo de Aprobación</h5></div>
        <div class="card-body">
          <div class="workflow-stepper">
            <div class="step step-pending"><div class="step-icon">1</div><div class="step-label">Jefe de Área</div></div>
            <div class="step step-pending"><div class="step-icon">2</div><div class="step-label">Administración</div></div>
            <div class="step step-pending"><div class="step-icon">3</div><div class="step-label">Dirección</div></div>
          </div>
          <p class="text-muted small mt-3 mb-0">Al guardar, la requisición se enviará para aprobación del Jefe de Área.</p>
        </div>
      </div>
      <div class="d-grid gap-2">
        <button type="submit" class="btn btn-primary-mk btn-lg"><i class="fas fa-paper-plane me-2"></i>Enviar Requisición</button>
        <a href="{{ route('ADM.Requisiciones.index') }}" class="btn btn-outline-secondary">Cancelar</a>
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

  function resolverCatalogo() {
    const match = suministrosMap[inputDesc.value.trim()];
    if (match) {
      inputId.value   = match.id;
      inputUnid.value = match.unidad;
    } else {
      inputId.value = '';
    }
  }

  inputDesc.addEventListener('change', resolverCatalogo);
  inputDesc.addEventListener('input', function() {
    // Si el usuario borra lo escrito, limpiar el id vinculado
    if (!this.value) inputId.value = '';
  });
}

// Inicializar primera fila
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
    </td>
    <td>
      <input type="number" name="articulos[${contador}][cantidad]"
             class="form-control form-control-sm" min="1" value="1" required>
    </td>
    <td>
      <input type="text" name="articulos[${contador}][unidad]"
             class="form-control form-control-sm campo-unidad"
             placeholder="Pieza" required>
    </td>
    <td>
      <button type="button" class="btn btn-sm btn-outline-danger btn-eliminar">
        <i class="fas fa-trash"></i>
      </button>
    </td>
  `;
  tbody.appendChild(fila);
  initFila(fila);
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
</script>
@endpush
@endsection
