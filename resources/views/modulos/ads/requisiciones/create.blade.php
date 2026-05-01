@extends('layouts.clinical')
@section('title', 'Nueva Requisición')
@section('page-title', 'Nueva Requisición — Admisiones')

@section('content')
<div class="page-header">
  <div>
    <nav aria-label="breadcrumb"><ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('ADS.dashboard') }}">Admisiones</a></li>
      <li class="breadcrumb-item"><a href="{{ route('ADS.Requisiciones.index') }}">Requisiciones</a></li>
      <li class="breadcrumb-item active">Nueva</li>
    </ol></nav>
    <h1>Nueva Requisición</h1>
  </div>
</div>

<form method="POST" action="{{ route('ADS.Requisiciones.store') }}" class="mk-form" id="formRequisicion">
  @csrf
  <div class="row g-3">
    <div class="col-lg-8">

      {{-- Datos generales --}}
      <div class="content-card mb-3">
        <div class="card-header-custom">
          <h5><i class="fas fa-file-alt me-2 text-muted"></i>Datos Generales</h5>
        </div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Área Solicitante</label>
              <input type="text" class="form-control" value="Admisiones" readonly>
            </div>
            <div class="col-md-6">
              <label class="form-label">Fecha</label>
              <input type="text" class="form-control" value="{{ now()->format('d/m/Y') }}" readonly>
            </div>
            <div class="col-12">
              <label class="form-label">Justificación *</label>
              <textarea name="justificacion"
                        class="form-control @error('justificacion') is-invalid @enderror"
                        rows="3" required
                        placeholder="Describir la necesidad y uso de los artículos solicitados...">{{ old('justificacion') }}</textarea>
              @error('justificacion')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
          </div>
        </div>
      </div>

      {{-- Artículos --}}
      <div class="content-card mb-3">
        <div class="card-header-custom d-flex justify-content-between align-items-center">
          <h5 class="mb-0"><i class="fas fa-list me-2 text-muted"></i>Artículos Solicitados</h5>
          <div class="d-flex gap-2 align-items-center">
            <span class="text-muted small"><i class="fas fa-info-circle me-1"></i>Busca en el catálogo o escribe libremente</span>
            <button type="button" class="btn btn-sm btn-outline-mk" id="btnAgregarArticulo">
              <i class="fas fa-plus me-1"></i>Agregar Artículo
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
                <th>Descripción / Buscar en catálogo *</th>
                <th style="width:110px;">Unidad *</th>
                <th style="width:90px;">Cantidad *</th>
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
                  <input type="text" name="articulos[0][unidad]"
                         class="form-control form-control-sm campo-unidad"
                         placeholder="Pieza" required>
                </td>
                <td>
                  <input type="number" name="articulos[0][cantidad]"
                         class="form-control form-control-sm" min="1" value="1" required>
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
            <i class="fas fa-exclamation-circle me-1"></i>El catálogo está vacío.
          </small>
        </div>
        @endif
      </div>

    </div>

    {{-- Sidebar --}}
    <div class="col-lg-4">
      <div class="content-card mb-3">
        <div class="card-header-custom">
          <h5><i class="fas fa-paper-plane me-2 text-muted"></i>Destino</h5>
        </div>
        <div class="card-body">
          <div class="d-flex align-items-start gap-3 p-2" style="background:rgba(59,110,143,.05);border-radius:10px;border:1px solid rgba(59,110,143,.15);">
            <div style="width:38px;height:38px;border-radius:50%;background:rgba(59,110,143,.12);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
              <i class="fas fa-building" style="color:var(--mk-info);font-size:16px;"></i>
            </div>
            <div>
              <div style="font-size:13px;font-weight:700;color:var(--mk-text);">Departamento de Administración</div>
              <div style="font-size:12px;color:var(--mk-text-secondary);margin-top:2px;">La requisición será recibida por Administración para su revisión y aprobación.</div>
            </div>
          </div>
          <p class="text-muted small mt-3 mb-0">
            <i class="fas fa-clock me-1"></i>Recepción de requisiciones: martes 9:00–15:00 hrs.
          </p>
        </div>
      </div>

      @if($errors->any())
      <div class="alert alert-danger mb-3">
        <ul class="mb-0 ps-3">
          @foreach($errors->all() as $e)<li style="font-size:13px;">{{ $e }}</li>@endforeach
        </ul>
      </div>
      @endif

      <div class="d-grid gap-2">
        <button type="submit" class="btn btn-primary-mk btn-lg">
          <i class="fas fa-paper-plane me-2"></i>Enviar a Administración
        </button>
        <a href="{{ route('ADS.Requisiciones.index') }}" class="btn btn-outline-secondary">Cancelar</a>
      </div>
    </div>

  </div>
</form>

@push('scripts')
<script>
const suministrosMap = {};
@foreach($suministros as $s)
suministrosMap[{{ json_encode($s->nombre) }}] = { id: {{ $s->id }}, unidad: {{ json_encode($s->unidad) }} };
@endforeach

function initFila(fila) {
  const inputDesc = fila.querySelector('.campo-descripcion');
  const inputId   = fila.querySelector('.campo-suministro-id');
  const inputUnid = fila.querySelector('.campo-unidad');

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
  inputDesc.addEventListener('input', function() { if (!this.value) inputId.value = ''; });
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
             list="catalogoSuministros" placeholder="Escribir o buscar del catálogo..."
             autocomplete="off" required>
      <input type="hidden" name="articulos[${contador}][suministro_id]" class="campo-suministro-id">
    </td>
    <td>
      <input type="text" name="articulos[${contador}][unidad]"
             class="form-control form-control-sm campo-unidad" placeholder="Pieza" required>
    </td>
    <td>
      <input type="number" name="articulos[${contador}][cantidad]"
             class="form-control form-control-sm" min="1" value="1" required>
    </td>
    <td>
      <button type="button" class="btn btn-sm btn-outline-danger btn-eliminar">
        <i class="fas fa-trash"></i>
      </button>
    </td>`;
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
    f.querySelector('.btn-eliminar').classList.toggle('d-none', filas.length === 1 && i === 0);
  });
}
</script>
@endpush
@endsection
