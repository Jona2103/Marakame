@extends('layouts.clinical')
@section('title', 'Nueva Recepción de Almacén')
@section('page-title', 'Registrar Recepción de Almacén')

@section('content')
<div class="page-header">
  <div>
    <h1>Nueva Recepción de Almacén</h1>
    <nav aria-label="breadcrumb"><ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('ADM.RecepcionesAlmacen.index') }}">Recepciones</a></li>
      <li class="breadcrumb-item active">Nueva</li>
    </ol></nav>
  </div>
</div>

<form method="POST" action="{{ route('ADM.RecepcionesAlmacen.store') }}" class="mk-form" id="formRecepcion">
  @csrf
  <div class="row g-3">
    <div class="col-lg-8">
      <div class="content-card mb-3">
        <div class="card-header-custom"><h5><i class="fas fa-truck me-2 text-muted"></i>Datos de la Factura</h5></div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-12">
              <label class="form-label">Orden de Compra Autorizada *</label>
              <select name="orden_compra_id" class="form-select @error('orden_compra_id') is-invalid @enderror" required id="selOrden">
                <option value="">Seleccionar orden autorizada...</option>
                @foreach($ordenes as $o)
                  @php
                    // Lista completa de proveedores: principal + extras + únicos derivados de los artículos.
                    $provs = collect();
                    if ($o->proveedor_nombre) {
                        $provs->push([
                            'nombre' => $o->proveedor_nombre,
                            'rfc'    => $o->proveedor_rfc,
                        ]);
                    }
                    foreach (($o->proveedores_extra ?? []) as $extra) {
                        $provs->push([
                            'nombre' => $extra['nombre'] ?? '',
                            'rfc'    => $extra['rfc'] ?? '',
                        ]);
                    }
                    foreach ($o->articulos as $art) {
                        if ($art->proveedor_nombre) {
                            $provs->push([
                                'nombre' => $art->proveedor_nombre,
                                'rfc'    => $art->proveedor_rfc,
                            ]);
                        }
                    }
                    $provsUnicos = $provs->unique('nombre')->values()->all();
                  @endphp
                  <option value="{{ $o->id }}" {{ old('orden_compra_id', request('orden_compra_id')) == $o->id ? 'selected' : '' }}
                    data-proveedores="{{ json_encode($provsUnicos) }}"
                    data-folio-orden="{{ $o->folio_orden }}"
                    data-monto-total="{{ $o->monto_total }}"
                    data-articulos="{{ $o->articulos->toJson() }}">
                    {{ $o->proveedor_nombre }}{{ count($provsUnicos) > 1 ? ' (+' . (count($provsUnicos) - 1) . ' más)' : '' }} — {{ $o->requisicion->folio_requisicion ?? '—' }}
                  </option>
                @endforeach
              </select>
            </div>
            <div class="col-md-12">
              <label class="form-label">Proveedores de la orden</label>
              <div id="proveedoresLista" class="d-flex flex-wrap gap-2" style="min-height:40px;align-items:center;padding:6px 10px;border:1px solid #DEE2E6;border-radius:6px;background:#f8f9fa;">
                <span class="text-muted small">Selecciona una orden para ver sus proveedores.</span>
              </div>
            </div>
            <div class="col-md-4">
              <label class="form-label">Orden de Compra *</label>
              <input type="text" name="numero_factura_proveedor" id="numeroFacturaProveedor" class="form-control" value="{{ old('numero_factura_proveedor') }}" readonly required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Monto Factura *</label>
              <div class="input-group"><span class="input-group-text">$</span>
                <input type="number" name="monto_factura" id="montoFactura" class="form-control" value="{{ old('monto_factura') }}" step="0.01" min="0.01" required>
              </div>
            </div>
            <div class="col-md-4">
              <label class="form-label">Fecha Recepción *</label>
              <input type="date" name="fecha_recepcion" class="form-control" value="{{ old('fecha_recepcion', now()->format('Y-m-d')) }}" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Fecha Pago Programada *</label>
              <input type="date" name="fecha_pago_programada" class="form-control" value="{{ old('fecha_pago_programada') }}" required>
            </div>
          </div>
        </div>
      </div>

      {{-- Artículos recibidos --}}
      <div class="content-card mb-3">
        <div class="card-header-custom d-flex justify-content-between align-items-center">
          <h5 class="mb-0"><i class="fas fa-boxes me-2 text-muted"></i>Verificación de Artículos</h5>
          <span id="btnAgregar" style="display:none;"></span>
        </div>
        <div class="card-body p-0">
          <table class="table mk-table mb-0" style="font-size:13px;">
            <thead><tr><th style="width:180px;">Proveedor</th><th style="width:180px;">Nombre *</th><th>Descripción *</th><th style="width:90px;">Unidad *</th><th style="width:90px;">Ordenado</th><th style="width:90px;">Recibido</th><th style="width:130px;">Caducidad</th><th>Nota / Daño</th><th style="width:40px;"></th></tr></thead>
            <tbody id="articulosBody">
              <tr class="fila-art">
                <td><span class="text-muted small">—</span></td>
                <td><input type="text" name="articulos[0][nombre]" class="form-control form-control-sm" placeholder="Nombre corto del artículo" required></td>
                <td><input type="text" name="articulos[0][descripcion]" class="form-control form-control-sm" required></td>
                <td><input type="text" name="articulos[0][unidad]" class="form-control form-control-sm" required></td>
                <td><input type="number" name="articulos[0][cantidad_ordenada]" class="form-control form-control-sm cant-ord" min="1" value="1" required></td>
                <td><input type="number" name="articulos[0][cantidad_recibida]" class="form-control form-control-sm cant-rec" min="0" value="1" required></td>
                <td><input type="date" name="articulos[0][fecha_caducidad]" class="form-control form-control-sm"></td>
                <td><input type="text" name="articulos[0][nota_rechazo]" class="form-control form-control-sm" placeholder="Producto dañado, defectuoso..."></td>
                <td></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
      <div id="alertaDiscrepancia" class="gate-warning" style="display:none;">
        <i class="fas fa-exclamation-triangle me-2"></i>Hay discrepancias entre lo ordenado y lo recibido. Se registrarán los artículos con nota de rechazo.
      </div>
    </div>

    <div class="col-lg-4">
      <div class="content-card mb-3">
        <div class="card-body">
          <p class="text-muted small mb-2"><i class="fas fa-info-circle me-1"></i>Al aceptar la recepción, se generará automáticamente el <strong>contra-recibo</strong> para el proveedor.</p>
          <p class="text-muted small mb-0"><i class="fas fa-warehouse me-1"></i>Los artículos aceptados se registrarán en el <strong>inventario digital</strong>.</p>
        </div>
      </div>
      <div class="d-grid gap-2">
        <button type="submit" class="btn btn-primary-mk btn-lg"><i class="fas fa-save me-2"></i>Registrar Recepción</button>
        <a href="{{ route('ADM.RecepcionesAlmacen.index') }}" class="btn btn-outline-secondary">Cancelar</a>
      </div>
    </div>
  </div>
</form>

@push('scripts')
<script>
let cont = 0;

function escHtml(s) {
  return String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
}

function crearFila(art = {}) {
  const i = cont++;
  const nombre   = art.nombre          ?? '';
  const desc     = art.descripcion     ?? '';
  const unidad   = art.unidad          ?? '';
  const ordenado = art.cantidad        ?? 1;
  const artId    = art.id              ?? '';
  const provNom  = art.proveedor_nombre ?? '';
  const provRfc  = art.proveedor_rfc    ?? '';
  const esDeLaOrden = !!art.id;

  const provCell = esDeLaOrden
    ? `<div style="font-size:12px;line-height:1.25;">
         <strong>${escHtml(provNom || '—')}</strong>
         ${provRfc ? `<div class="text-muted" style="font-size:11px;">${escHtml(provRfc)}</div>` : ''}
       </div>`
    : '<span class="text-muted small">—</span>';

  const tr = document.createElement('tr');
  tr.className = 'fila-art';
  tr.innerHTML = `
    <input type="hidden" name="articulos[${i}][articulo_orden_compra_id]" value="${artId}">
    <td>${provCell}</td>
    <td><input type="text" name="articulos[${i}][nombre]" class="form-control form-control-sm" value="${escHtml(nombre)}" placeholder="Nombre corto del artículo" ${esDeLaOrden && nombre ? 'readonly' : ''} required></td>
    <td>
      <input type="text" name="articulos[${i}][descripcion]" class="form-control form-control-sm" value="${escHtml(desc)}" ${esDeLaOrden ? 'readonly' : 'required'} required>
    </td>
    <td><input type="text"   name="articulos[${i}][unidad]"           class="form-control form-control-sm" value="${escHtml(unidad)}" ${esDeLaOrden ? 'readonly' : 'required'} required></td>
    <td><input type="number" name="articulos[${i}][cantidad_ordenada]" class="form-control form-control-sm cant-ord" min="1" value="${ordenado}" ${esDeLaOrden ? 'readonly' : ''} required></td>
    <td><input type="number" name="articulos[${i}][cantidad_recibida]" class="form-control form-control-sm cant-rec" min="0" value="${ordenado}" required></td>
    <td><input type="date"   name="articulos[${i}][fecha_caducidad]"  class="form-control form-control-sm"></td>
    <td><input type="text"   name="articulos[${i}][nota_rechazo]"     class="form-control form-control-sm" placeholder="Producto dañado, defectuoso..."></td>
    <td>${esDeLaOrden ? '' : '<button type="button" class="btn btn-sm btn-outline-danger btn-del"><i class="fas fa-trash"></i></button>'}</td>
  `;
  return tr;
}

function renderProveedores(proveedores) {
  const cont = document.getElementById('proveedoresLista');
  if (!proveedores || !proveedores.length) {
    cont.innerHTML = '<span class="text-muted small">Selecciona una orden para ver sus proveedores.</span>';
    return;
  }
  cont.innerHTML = proveedores.map((p, idx) => `
    <span class="badge" style="background:${idx === 0 ? 'var(--mk-primary, #8B1A2B)' : '#6c757d'};color:#fff;padding:6px 12px;border-radius:14px;font-size:12px;font-weight:500;">
      ${escHtml(p.nombre)}${p.rfc ? ` · <span style="opacity:.85;">${escHtml(p.rfc)}</span>` : ''}
    </span>
  `).join('');
}

function poblarDesdeOrden(articulos) {
  const tbody = document.getElementById('articulosBody');
  tbody.innerHTML = '';
  cont = 0;
  articulos.forEach(art => tbody.appendChild(crearFila(art)));
  verificarDiscrepancias();
}

document.getElementById('selOrden').addEventListener('change', function () {
  const opt = this.options[this.selectedIndex];

  document.getElementById('numeroFacturaProveedor').value = opt.dataset.folioOrden ?? '';
  document.getElementById('montoFactura').value         = opt.dataset.montoTotal   ?? '';

  let proveedores = [];
  try { proveedores = JSON.parse(opt.dataset.proveedores || '[]'); } catch (e) {}
  renderProveedores(proveedores);

  if (!opt.value) {
    document.getElementById('articulosBody').innerHTML = '';
    cont = 0;
    document.getElementById('articulosBody').appendChild(crearFila());
    return;
  }

  let articulos = [];
  try { articulos = JSON.parse(opt.dataset.articulos || '[]'); } catch (e) {}

  if (articulos.length) {
    poblarDesdeOrden(articulos);
  }
});

document.getElementById('articulosBody').addEventListener('input', verificarDiscrepancias);
document.getElementById('articulosBody').addEventListener('click', e => {
  if (e.target.closest('.btn-del')) { e.target.closest('tr').remove(); verificarDiscrepancias(); }
});

function verificarDiscrepancias() {
  let hay = false;
  document.querySelectorAll('.fila-art').forEach(row => {
    const ord = parseInt(row.querySelector('.cant-ord').value) || 0;
    const rec = parseInt(row.querySelector('.cant-rec').value) || 0;
    if (rec < ord) hay = true;
    row.querySelector('.cant-rec').style.borderColor = rec < ord ? 'var(--mk-danger)' : '';
  });
  document.getElementById('alertaDiscrepancia').style.display = hay ? 'block' : 'none';
}

// Si hay orden preseleccionada (viene de ?orden_compra_id=X), poblar automáticamente
const selOrden = document.getElementById('selOrden');
if (selOrden.value) {
  selOrden.dispatchEvent(new Event('change'));
} else {
  document.getElementById('articulosBody').innerHTML = '';
  cont = 0;
  document.getElementById('articulosBody').appendChild(crearFila());
}
</script>
@endpush
@endsection
