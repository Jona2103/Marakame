@extends('layouts.clinical')
@section('title', 'Nueva Orden de Compra')
@section('page-title', 'Nueva Orden de Compra')

@section('content')
<div class="page-header">
  <div>
    <h1>Nueva Orden de Compra</h1>
    <nav aria-label="breadcrumb"><ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('ADM.OrdenesCompra.index') }}">Órdenes de Compra</a></li>
      <li class="breadcrumb-item active">Nueva</li>
    </ol></nav>
  </div>
</div>

<form method="POST" action="{{ route('ADM.OrdenesCompra.store') }}" class="mk-form" id="formOrden">
  @csrf
  <div class="row g-3">
    <div class="col-lg-8">
      <div class="content-card mb-3">
        <div class="card-header-custom"><h5><i class="fas fa-file-contract me-2 text-muted"></i>Datos de la Orden</h5></div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Requisición Aprobada *</label>
              <select name="requisicion_id" class="form-select @error('requisicion_id') is-invalid @enderror" required id="selRequisicion">
                <option value="">Seleccionar...</option>
                @foreach($requisiciones as $req)
                  <option value="{{ $req->id }}"
                    {{ old('requisicion_id', request('requisicion_id')) == $req->id ? 'selected' : '' }}
                    data-articulos="{{ $req->articulos->toJson() }}">
                    {{ $req->folio_requisicion }} — {{ $req->area_solicitante }}
                  </option>
                @endforeach
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Proveedor *</label>
              <input type="text" name="proveedor_nombre" class="form-control" value="{{ old('proveedor_nombre') }}" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">RFC del Proveedor</label>
              <input type="text" name="proveedor_rfc" class="form-control" value="{{ old('proveedor_rfc') }}" maxlength="13" style="text-transform:uppercase;">
            </div>
            <div class="col-md-6">
              <div class="form-check form-switch mt-4">
                <input class="form-check-input" type="checkbox" name="es_compra_mayor" id="esMayor" value="1" {{ old('es_compra_mayor') ? 'checked' : '' }}>
                <label class="form-check-label" for="esMayor"><strong>Compra Mayor</strong> (requiere 3 cotizaciones)</label>
              </div>
            </div>
            <div class="col-12">
              <label class="form-label">Justificación *</label>
              <textarea name="justificacion" class="form-control" rows="2" required>{{ old('justificacion') }}</textarea>
            </div>
          </div>
        </div>
      </div>

      {{-- Artículos --}}
      <div class="content-card mb-3">
        <div class="card-header-custom d-flex justify-content-between align-items-center">
          <h5 class="mb-0">Artículos</h5>
          <button type="button" class="btn btn-sm btn-outline-mk" id="btnAgregar"><i class="fas fa-plus me-1"></i>Agregar</button>
        </div>
        <div class="card-body p-0">
          <table class="table mk-table mb-0">
            <thead><tr><th>Descripción *</th><th style="width:100px;">Unidad *</th><th style="width:80px;">Cant. *</th><th style="width:120px;">Precio Unit. *</th><th style="width:110px;">Subtotal</th><th style="width:40px;"></th></tr></thead>
            <tbody id="articulosBody">
              <tr class="fila-art">
                <td><input type="text" name="articulos[0][descripcion]" class="form-control form-control-sm" required></td>
                <td><input type="text" name="articulos[0][unidad]" class="form-control form-control-sm" required></td>
                <td><input type="number" name="articulos[0][cantidad]" class="form-control form-control-sm cant" min="1" value="1" required></td>
                <td><input type="number" name="articulos[0][precio]" class="form-control form-control-sm precio" min="0" step="0.01" value="0" required></td>
                <td><input type="text" class="form-control form-control-sm subtotal" readonly value="$0.00"></td>
                <td></td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="card-footer d-flex justify-content-end">
          <strong>Total: $<span id="totalOrden">0.00</span></strong>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="content-card mb-3" id="alertaMayor" style="display:none;border-left:4px solid var(--mk-warning);">
        <div class="card-body">
          <p class="text-warning mb-1"><i class="fas fa-exclamation-triangle me-1"></i><strong>Compra Mayor</strong></p>
          <p class="text-muted small mb-0">Deberá adjuntar <strong>3 cotizaciones de proveedores</strong> antes de autorizar la orden.</p>
        </div>
      </div>
      <div class="d-grid gap-2">
        <button type="submit" class="btn btn-primary-mk btn-lg"><i class="fas fa-save me-2"></i>Crear Orden</button>
        <a href="{{ route('ADM.OrdenesCompra.index') }}" class="btn btn-outline-secondary">Cancelar</a>
      </div>
    </div>
  </div>
</form>

@push('scripts')
<script>
let cont = 0;

function crearFila(art = {}) {
  const i = cont++;
  const desc   = art.descripcion ?? '';
  const unidad = art.unidad      ?? '';
  const cant   = art.cantidad_aprobada ?? art.cantidad_solicitada ?? 1;
  const artReqId = art.id ?? '';
  const esDeLaReq = !!art.id;

  const tr = document.createElement('tr');
  tr.className = 'fila-art';
  tr.innerHTML = `
    <input type="hidden" name="articulos[${i}][articulo_requisicion_id]" value="${artReqId}">
    <td><input type="text"   name="articulos[${i}][descripcion]" class="form-control form-control-sm" value="${desc}"   ${esDeLaReq ? 'readonly' : 'required'} required></td>
    <td><input type="text"   name="articulos[${i}][unidad]"      class="form-control form-control-sm" value="${unidad}" ${esDeLaReq ? 'readonly' : 'required'} required></td>
    <td><input type="number" name="articulos[${i}][cantidad]"    class="form-control form-control-sm cant"  min="1" value="${cant}" ${esDeLaReq ? 'readonly' : ''} required></td>
    <td><input type="number" name="articulos[${i}][precio]"      class="form-control form-control-sm precio" min="0" step="0.01" value="0" required></td>
    <td><input type="text"   class="form-control form-control-sm subtotal" readonly value="$0.00"></td>
    <td>${esDeLaReq ? '' : '<button type="button" class="btn btn-sm btn-outline-danger btn-del"><i class="fas fa-trash"></i></button>'}</td>
  `;
  return tr;
}

function poblarDesdeRequisicion(articulos) {
  const tbody = document.getElementById('articulosBody');
  tbody.innerHTML = '';
  cont = 0;
  articulos.forEach(art => tbody.appendChild(crearFila(art)));
  calcularTotales();
}

document.getElementById('selRequisicion').addEventListener('change', function () {
  const opt = this.options[this.selectedIndex];
  if (!opt.value) return;
  let articulos = [];
  try { articulos = JSON.parse(opt.dataset.articulos || '[]'); } catch (e) {}
  if (articulos.length) poblarDesdeRequisicion(articulos);
});

// Pre-cargar si viene con requisicion_id en la URL (desde el botón "Generar Orden de Compra")
(function () {
  const sel = document.getElementById('selRequisicion');
  if (sel.value) sel.dispatchEvent(new Event('change'));
  else { cont = 0; document.getElementById('articulosBody').innerHTML = ''; document.getElementById('articulosBody').appendChild(crearFila()); }
})();

document.getElementById('esMayor').addEventListener('change', function() {
  document.getElementById('alertaMayor').style.display = this.checked ? 'block' : 'none';
});
document.getElementById('btnAgregar').addEventListener('click', function() {
  document.getElementById('articulosBody').appendChild(crearFila());
  calcularTotales();
});
document.getElementById('articulosBody').addEventListener('input', calcularTotales);
document.getElementById('articulosBody').addEventListener('click', function(e) {
  if (e.target.closest('.btn-del')) { e.target.closest('tr').remove(); calcularTotales(); }
});
function calcularTotales() {
  let total = 0;
  document.querySelectorAll('.fila-art').forEach(row => {
    const c = parseFloat(row.querySelector('.cant').value) || 0;
    const p = parseFloat(row.querySelector('.precio').value) || 0;
    const sub = c * p;
    row.querySelector('.subtotal').value = '$' + sub.toFixed(2);
    total += sub;
  });
  document.getElementById('totalOrden').textContent = total.toFixed(2);
}
</script>
@endpush
@endsection
