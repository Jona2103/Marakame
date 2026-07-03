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

            {{-- Requisición --}}
            <div class="col-md-6">
              <label class="form-label">Requisición Aprobada *</label>
              @php
                // Mapa descripcion (lowercase) → nombre del suministro, para resolver nombres
                // cuando la requisición no capturó nombre_producto ni suministro_id.
                $catalogoNombrePorDesc = collect($suministrosCatalogo)
                    ->mapWithKeys(fn($s) => [strtolower(trim($s['nombre'])) => $s['nombre']])
                    ->toArray();

                $resolverNombre = function ($art) use ($catalogoNombrePorDesc) {
                    if (!empty($art->nombre_producto)) return $art->nombre_producto;
                    if ($art->suministro?->nombre) return $art->suministro->nombre;

                    $descLower = strtolower(trim($art->descripcion ?? ''));
                    if (isset($catalogoNombrePorDesc[$descLower])) {
                        return $catalogoNombrePorDesc[$descLower];
                    }
                    foreach ($catalogoNombrePorDesc as $key => $nombre) {
                        if ($descLower !== '' && (str_contains($key, $descLower) || str_contains($descLower, $key))) {
                            return $nombre;
                        }
                    }
                    return $art->descripcion ?: '';
                };
              @endphp
              <select name="requisicion_id" class="form-select @error('requisicion_id') is-invalid @enderror" required id="selRequisicion">
                <option value="">Seleccionar...</option>
                @foreach($requisiciones as $req)
                  @php
                    $articulosData = $req->articulos
                        ->where('estatus_articulo', '!=', 'rechazado')
                        ->values()
                        ->map(fn($art) => [
                            'id'                  => $art->id,
                            'nombre_producto'     => $resolverNombre($art),
                            'descripcion'         => $art->descripcion,
                            'unidad'              => $art->unidad,
                            'cantidad_solicitada' => $art->cantidad_solicitada,
                            'cantidad_aprobada'   => $art->cantidad_aprobada,
                            'suministro_id'       => $art->suministro_id,
                            'proveedor_ids'       => $art->suministro?->proveedores->pluck('id')->toArray() ?? [],
                        ]);
                  @endphp
                  <option value="{{ $req->id }}"
                    {{ old('requisicion_id', request('requisicion_id')) == $req->id ? 'selected' : '' }}
                    data-articulos='@json($articulosData)'
                    data-folio="{{ $req->folio_requisicion }}">
                    {{ $req->folio_requisicion }} — {{ $req->area_solicitante }}
                  </option>
                @endforeach
              </select>
              <small id="folioReqHint" class="text-muted" style="display:none;">
                <i class="fas fa-link me-1"></i>Folio: <span id="folioReqVal"></span>
              </small>
            </div>

            {{-- Compra Mayor --}}
            <div class="col-md-6">
              <div class="form-check form-switch mt-4">
                <input class="form-check-input" type="checkbox" name="es_compra_mayor" id="esMayor" value="1" {{ old('es_compra_mayor') ? 'checked' : '' }}>
                <label class="form-check-label" for="esMayor"><strong>Compra Mayor</strong> (requiere 3 cotizaciones)</label>
              </div>
            </div>

            {{-- Proveedores: sección dinámica --}}
            <div class="col-12">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <label class="form-label mb-0">Proveedores *
                  <small class="text-muted">(los artículos se asignan automáticamente según el catálogo)</small>
                </label>
                <button type="button" id="btnAnadirProveedor" class="btn btn-sm btn-outline-mk">
                  <i class="fas fa-plus me-1"></i>Añadir Proveedor
                </button>
              </div>

              <div id="proveedoresContainer">
                <div class="proveedor-row border rounded p-2 mb-2" data-prov-key="prov-0">
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <small class="fw-bold text-muted prov-label">Proveedor 1</small>
                  </div>
                  <div class="row g-2">
                    <div class="col-md-7">
                      <input type="text" class="form-control form-control-sm filtro-prov mb-1"
                             placeholder="Escribir para filtrar..." autocomplete="off">
                      <select class="form-select form-select-sm sel-prov" required>
                        <option value="">— Seleccionar proveedor —</option>
                        @foreach($proveedores as $p)
                          @php $preciosMap = $p->suministros->pluck('pivot.precio', 'id')->toArray(); @endphp
                          <option value="{{ $p->nombre }}"
                                  data-id="{{ $p->id }}"
                                  data-rfc="{{ $p->rfc ?? '' }}"
                                  data-precios='@json($preciosMap)'>
                            {{ $p->nombre }}{{ $p->nombre_comercial ? ' · '.$p->nombre_comercial : '' }}
                          </option>
                        @endforeach
                      </select>
                    </div>
                    <div class="col-md-5">
                      <label class="form-label form-label-sm text-muted mb-1">RFC</label>
                      <input type="text" class="form-control form-control-sm campo-rfc"
                             maxlength="13" style="text-transform:uppercase" placeholder="RFC (opcional)">
                      <small class="rfc-hint text-muted" style="display:none;">
                        <i class="fas fa-lock me-1"></i>Del catálogo
                      </small>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            {{-- Justificación --}}
            <div class="col-12">
              <label class="form-label">Justificación *</label>
              <textarea name="justificacion" class="form-control" rows="2" required>{{ old('justificacion') }}</textarea>
            </div>

          </div>
        </div>
      </div>

      {{-- Artículos agrupados por proveedor --}}
      <div class="content-card mb-3">
        <div class="card-header-custom d-flex justify-content-between align-items-center">
          <h5 class="mb-0">Artículos por Proveedor</h5>
          <button type="button" class="btn btn-sm btn-outline-mk" id="btnAgregar"><i class="fas fa-plus me-1"></i>Agregar Artículo</button>
        </div>
        <div class="card-body p-0">
          <table class="table mk-table mb-0">
            <thead>
              <tr>
                <th>Artículo *</th>
                <th style="width:90px;">Unidad *</th>
                <th style="width:90px;">Cant. *</th>
                <th style="width:140px;">Precio Unit. *</th>
                <th style="width:120px;">Subtotal</th>
                <th style="width:170px;">Proveedor</th>
                <th style="width:40px;"></th>
              </tr>
            </thead>
            <tbody id="articulosBody"></tbody>
          </table>
        </div>
        <div class="card-footer d-flex justify-content-end align-items-center gap-3">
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

      {{-- Resumen por proveedor --}}
      <div class="content-card mb-3">
        <div class="card-header-custom"><h5 class="mb-0"><i class="fas fa-list me-2 text-muted"></i>Resumen</h5></div>
        <div class="card-body p-0">
          <ul class="list-group list-group-flush" id="resumenProveedores">
            <li class="list-group-item text-muted small">Selecciona una requisición para comenzar.</li>
          </ul>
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
// ── Catálogos ────────────────────────────────────────────────────────────────
var catalogoSuministros = @json($suministrosCatalogo);
var proveedoresData     = @json($proveedoresJs);

var preciosReferencia     = {};
var preciosPorNombre      = {};
var suministroIdPorNombre = {};
catalogoSuministros.forEach(function(s) {
  preciosReferencia[s.id]                              = s.precio;
  preciosPorNombre[s.nombre.trim().toLowerCase()]      = s.precio;
  suministroIdPorNombre[s.nombre.trim().toLowerCase()] = s.id;
});

// Deriva el suministro_id desde la descripción del artículo cuando viene vacío.
// 1) match exacto normalizado. 2) substring match en ambas direcciones.
function derivarSuministroId(desc) {
  if (!desc) return null;
  var d = desc.trim().toLowerCase();
  if (suministroIdPorNombre[d] != null) return suministroIdPorNombre[d];
  for (var i = 0; i < catalogoSuministros.length; i++) {
    var nombre = catalogoSuministros[i].nombre.toLowerCase();
    if (nombre.indexOf(d) !== -1 || d.indexOf(nombre) !== -1) {
      return catalogoSuministros[i].id;
    }
  }
  return null;
}

function escHtml(str) {
  return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

// ── Proveedores activos (sección superior) ───────────────────────────────────
var provKeyCounter = 1;

function getProveedorDataPorKey(provKey) {
  if (!provKey) return null;
  var row = document.querySelector('.proveedor-row[data-prov-key="' + provKey + '"]');
  if (!row) return null;
  var sel = row.querySelector('.sel-prov');
  if (!sel || !sel.value) return null;
  var opt = sel.options[sel.selectedIndex];
  var precios = {};
  try { precios = JSON.parse(opt.getAttribute('data-precios') || '{}'); } catch(e) {}
  return {
    proveedor_id: opt.getAttribute('data-id') || null,
    nombre:       opt.value,
    rfc:          (row.querySelector('.campo-rfc').value || opt.getAttribute('data-rfc') || '').toUpperCase(),
    precios:      precios,
    label:        opt.text,
  };
}

function obtenerProvKeysActivas() {
  var keys = [];
  document.querySelectorAll('.proveedor-row').forEach(function(row) {
    keys.push(row.dataset.provKey);
  });
  return keys;
}

function buscarProvKeyQueSurte(suministroId) {
  if (!suministroId) return '';
  var keys = obtenerProvKeysActivas();
  for (var i = 0; i < keys.length; i++) {
    var d = getProveedorDataPorKey(keys[i]);
    if (d && d.precios[suministroId] != null) return keys[i];
  }
  return '';
}

function initProveedorRow(rowEl) {
  var filtro   = rowEl.querySelector('.filtro-prov');
  var sel      = rowEl.querySelector('.sel-prov');
  var rfcInput = rowEl.querySelector('.campo-rfc');
  var rfcHint  = rowEl.querySelector('.rfc-hint');

  var optsOriginales = Array.from(sel.options).slice(1);

  filtro.addEventListener('input', function () {
    var q = this.value.toLowerCase().trim();
    while (sel.options.length > 1) sel.remove(1);
    optsOriginales.forEach(function (opt) {
      if (!q || opt.text.toLowerCase().indexOf(q) !== -1) {
        sel.appendChild(opt.cloneNode(true));
      }
    });
    if (sel.options.length === 2) {
      sel.selectedIndex = 1;
    } else {
      sel.selectedIndex = 0;
    }
    sel.dispatchEvent(new Event('change'));
  });

  sel.addEventListener('change', function () {
    var opt = this.options[this.selectedIndex];
    if (opt && opt.value) {
      rfcInput.value    = opt.getAttribute('data-rfc') || '';
      rfcInput.readOnly = true;
      rfcInput.classList.add('bg-light');
      rfcHint.style.display = 'inline';
    } else {
      rfcInput.value    = '';
      rfcInput.readOnly = false;
      rfcInput.classList.remove('bg-light');
      rfcHint.style.display = 'none';
    }
    reasignarArticulosAutomaticamente();
    refrescarTabla();
  });

  if (sel.value) sel.dispatchEvent(new Event('change'));
}

function crearFilaProveedor() {
  var i = provKeyCounter++;
  var provKey = 'prov-' + i;

  var optsHtml = '<option value="">— Seleccionar proveedor —</option>';
  proveedoresData.forEach(function (p) {
    optsHtml += '<option value="' + escHtml(p.nombre) + '"' +
      ' data-id="' + p.id + '"' +
      ' data-rfc="' + escHtml(p.rfc) + '"' +
      ' data-precios=\'' + JSON.stringify(p.precios).replace(/'/g, '&#39;') + '\'>' +
      escHtml(p.nombre) + (p.nombre_comercial ? ' · ' + escHtml(p.nombre_comercial) : '') +
      '</option>';
  });

  var div = document.createElement('div');
  div.className       = 'proveedor-row border rounded p-2 mb-2';
  div.dataset.provKey = provKey;
  div.innerHTML =
    '<div class="d-flex justify-content-between align-items-center mb-2">' +
      '<small class="fw-bold text-muted prov-label">Proveedor</small>' +
      '<button type="button" class="btn btn-sm btn-outline-danger btn-rm-prov">' +
        '<i class="fas fa-trash"></i>' +
      '</button>' +
    '</div>' +
    '<div class="row g-2">' +
      '<div class="col-md-7">' +
        '<input type="text" class="form-control form-control-sm filtro-prov mb-1" placeholder="Escribir para filtrar..." autocomplete="off">' +
        '<select class="form-select form-select-sm sel-prov" required>' +
          optsHtml +
        '</select>' +
      '</div>' +
      '<div class="col-md-5">' +
        '<label class="form-label form-label-sm text-muted mb-1">RFC</label>' +
        '<input type="text" class="form-control form-control-sm campo-rfc"' +
               ' maxlength="13" style="text-transform:uppercase" placeholder="RFC (opcional)">' +
        '<small class="rfc-hint text-muted" style="display:none;">' +
          '<i class="fas fa-lock me-1"></i>Del catálogo' +
        '</small>' +
      '</div>' +
    '</div>';

  return div;
}

// ── Estado de artículos ──────────────────────────────────────────────────────
var articulosArr = [];
var artIdCounter = 0;

function nuevoArticuloDesdeReq(art) {
  var sumId = art.suministro_id || derivarSuministroId(art.descripcion) || '';
  return {
    id:             'a' + (artIdCounter++),
    nombre:         art.nombre_producto || '',
    descripcion:    art.descripcion || '',
    unidad:         art.unidad || '',
    cantidad:       art.cantidad_aprobada || art.cantidad_solicitada || 1,
    precio:         0,
    suministro_id:  sumId,
    art_req_id:     art.id || '',
    prov_key:       '',
    manual:         false,
  };
}

function nuevoArticuloManual() {
  return {
    id:             'a' + (artIdCounter++),
    nombre:         '',
    descripcion:    '',
    unidad:         '',
    cantidad:       1,
    precio:         0,
    suministro_id:  '',
    art_req_id:     '',
    prov_key:       '',
    manual:         true,
  };
}

function reasignarArticulosAutomaticamente() {
  var keysActivas = obtenerProvKeysActivas();
  articulosArr.forEach(function(art) {
    if (art.prov_key && keysActivas.indexOf(art.prov_key) === -1) art.prov_key = '';
    if (!art.prov_key && art.suministro_id) {
      var key = buscarProvKeyQueSurte(art.suministro_id);
      if (key) art.prov_key = key;
    }
  });
}

function reasignarTodosLosArticulos() {
  articulosArr.forEach(function(art) {
    art.prov_key = art.suministro_id ? buscarProvKeyQueSurte(art.suministro_id) : '';
  });
}

// ── Render de tabla agrupada ─────────────────────────────────────────────────
function refrescarTabla() {
  var tbody = document.getElementById('articulosBody');
  tbody.innerHTML = '';

  var keysActivas = obtenerProvKeysActivas();
  var grupos = keysActivas.slice();
  grupos.push('');

  var labels = {};
  keysActivas.forEach(function(k, i) {
    var d = getProveedorDataPorKey(k);
    labels[k] = d ? d.nombre : ('Proveedor ' + (i + 1) + ' (sin seleccionar)');
  });
  labels[''] = 'Sin Asignar';

  var asignarOptsBase = '<option value="">— Sin asignar —</option>';
  keysActivas.forEach(function(k, i) {
    var d = getProveedorDataPorKey(k);
    var label = d ? d.nombre : ('Proveedor ' + (i + 1));
    asignarOptsBase += '<option value="' + k + '">' + escHtml(label) + '</option>';
  });

  var totalGlobal    = 0;
  var resumenPorProv = {};

  grupos.forEach(function(provKey) {
    var artsDelGrupo = articulosArr.filter(function(a) { return a.prov_key === provKey; });
    if (provKey === '' && artsDelGrupo.length === 0) return;

    var headerClass = provKey === '' ? 'table-warning' : 'table-light';
    tbody.insertAdjacentHTML('beforeend',
      '<tr class="grupo-header ' + headerClass + '">' +
        '<td colspan="7" class="py-2">' +
          '<strong>' + escHtml(labels[provKey]) + '</strong>' +
          ' <span class="text-muted small">· ' + artsDelGrupo.length + ' artículo(s)</span>' +
        '</td>' +
      '</tr>'
    );

    var totalGrupo = 0;

    artsDelGrupo.forEach(function(art) {
      var idxGlobal = articulosArr.indexOf(art);
      var precio    = parseFloat(art.precio) || 0;
      var provData  = getProveedorDataPorKey(provKey);

      if (provData && art.suministro_id && provData.precios[art.suministro_id] != null) {
        precio = parseFloat(provData.precios[art.suministro_id]) || precio;
        art.precio = precio;
      } else if (!provKey && art.suministro_id && preciosReferencia[art.suministro_id] != null) {
        precio = parseFloat(preciosReferencia[art.suministro_id]) || precio;
        art.precio = precio;
      }

      var subtotal = (parseFloat(art.cantidad) || 0) * precio;
      totalGrupo  += subtotal;

      var precioRO  = (provData && art.suministro_id && provData.precios[art.suministro_id] != null) ? 'readonly' : '';
      var precioCls = 'form-control precio' + (precioRO ? ' bg-light' : '');

      var asignarOpts = asignarOptsBase.replace(
        'value="' + provKey + '"',
        'value="' + provKey + '" selected'
      );

      var provId   = provData ? (provData.proveedor_id || '') : '';
      var provNom  = provData ? provData.nombre : '';
      var provRfc  = provData ? (provData.rfc || '') : '';

      var roIfReq    = art.manual ? '' : 'readonly';
      var bgIfReq    = art.manual ? '' : ' bg-light';

      tbody.insertAdjacentHTML('beforeend',
        '<tr class="fila-art" data-art-id="' + art.id + '" data-prov-key="' + provKey + '" data-suministro-id="' + (art.suministro_id || '') + '">' +
          '<td>' +
            '<input type="hidden" name="articulos[' + idxGlobal + '][articulo_requisicion_id]" value="' + (art.art_req_id || '') + '">' +
            '<input type="hidden" name="articulos[' + idxGlobal + '][proveedor_id]"     value="' + provId + '">' +
            '<input type="hidden" name="articulos[' + idxGlobal + '][proveedor_nombre]" value="' + escHtml(provNom) + '">' +
            '<input type="hidden" name="articulos[' + idxGlobal + '][proveedor_rfc]"    value="' + escHtml(provRfc) + '">' +
            '<input type="text" name="articulos[' + idxGlobal + '][nombre]" class="form-control form-control-sm nombre' + bgIfReq + '" value="' + escHtml(art.nombre || '') + '" ' + roIfReq + ' placeholder="Nombre del artículo">' +
            '<input type="hidden" name="articulos[' + idxGlobal + '][descripcion]" class="desc" value="' + escHtml(art.descripcion || art.nombre || '') + '">' +
          '</td>' +
          '<td><input type="text" name="articulos[' + idxGlobal + '][unidad]" class="form-control form-control-sm unidad' + bgIfReq + '" value="' + escHtml(art.unidad) + '" ' + roIfReq + ' required></td>' +
          '<td><input type="number" name="articulos[' + idxGlobal + '][cantidad]" class="form-control form-control-sm cant' + bgIfReq + '" min="1" value="' + art.cantidad + '" ' + roIfReq + ' required></td>' +
          '<td>' +
            '<div class="input-group input-group-sm">' +
              '<span class="input-group-text">$</span>' +
              '<input type="number" name="articulos[' + idxGlobal + '][precio]" class="' + precioCls + '" min="0" step="0.01" value="' + precio.toFixed(2) + '" ' + precioRO + ' required>' +
            '</div>' +
          '</td>' +
          '<td><input type="text" class="form-control form-control-sm subtotal" readonly value="$' + subtotal.toFixed(2) + '"></td>' +
          '<td>' +
            '<select class="form-select form-select-sm sel-asignar">' + asignarOpts + '</select>' +
          '</td>' +
          '<td>' +
            (art.manual ? '<button type="button" class="btn btn-sm btn-outline-danger btn-del-art"><i class="fas fa-trash"></i></button>' : '') +
          '</td>' +
        '</tr>'
      );
    });

    if (provKey) {
      resumenPorProv[provKey] = { label: labels[provKey], total: totalGrupo, count: artsDelGrupo.length };
    } else if (artsDelGrupo.length > 0) {
      resumenPorProv['__sin'] = { label: 'Sin Asignar', total: totalGrupo, count: artsDelGrupo.length };
    }
    totalGlobal += totalGrupo;
  });

  document.getElementById('totalOrden').textContent = totalGlobal.toFixed(2);
  refrescarResumen(resumenPorProv);
}

function refrescarResumen(resumen) {
  var ul = document.getElementById('resumenProveedores');
  var keys = Object.keys(resumen);
  if (keys.length === 0) {
    ul.innerHTML = '<li class="list-group-item text-muted small">Selecciona una requisición para comenzar.</li>';
    return;
  }
  ul.innerHTML = '';
  keys.forEach(function(k) {
    var r = resumen[k];
    var warn = (k === '__sin') ? ' text-warning' : '';
    ul.insertAdjacentHTML('beforeend',
      '<li class="list-group-item d-flex justify-content-between' + warn + '">' +
        '<span><strong>' + escHtml(r.label) + '</strong><br><small class="text-muted">' + r.count + ' art.</small></span>' +
        '<span>$' + r.total.toFixed(2) + '</span>' +
      '</li>'
    );
  });
}

// ── Eventos ──────────────────────────────────────────────────────────────────
document.getElementById('selRequisicion').addEventListener('change', function () {
  var opt = this.options[this.selectedIndex];
  var hint = document.getElementById('folioReqHint');
  if (!opt.value) { hint.style.display = 'none'; return; }
  document.getElementById('folioReqVal').textContent = opt.getAttribute('data-folio') || '';
  hint.style.display = 'inline';

  var articulos = [];
  try { articulos = JSON.parse(opt.dataset.articulos || '[]'); } catch (e) {}

  articulosArr = articulos.map(nuevoArticuloDesdeReq);
  artIdCounter = articulosArr.length;
  reasignarTodosLosArticulos();
  refrescarTabla();
});

document.getElementById('btnAnadirProveedor').addEventListener('click', function () {
  var container = document.getElementById('proveedoresContainer');
  var row = crearFilaProveedor();
  container.appendChild(row);
  initProveedorRow(row);
  actualizarLabelsProveedores();
});

document.getElementById('proveedoresContainer').addEventListener('click', function (e) {
  var btn = e.target.closest('.btn-rm-prov');
  if (!btn) return;
  btn.closest('.proveedor-row').remove();
  actualizarLabelsProveedores();
  reasignarArticulosAutomaticamente();
  refrescarTabla();
});

function actualizarLabelsProveedores() {
  document.querySelectorAll('#proveedoresContainer .proveedor-row').forEach(function (row, idx) {
    var label = row.querySelector('.prov-label');
    if (label) label.textContent = 'Proveedor ' + (idx + 1);
    // Renombrar el name de los hidden inputs de cada fila para que el array de proveedores
    // del POST quede consecutivo (proveedores[0], proveedores[1], ...).
    var sel  = row.querySelector('.sel-prov');
    var rfc  = row.querySelector('.campo-rfc');
    if (sel) sel.name = 'proveedores[' + idx + '][nombre]';
    if (rfc) rfc.name = 'proveedores[' + idx + '][rfc]';
    // Asegurar hidden de id
    var hid = row.querySelector('.hidden-prov-id');
    if (!hid) {
      hid = document.createElement('input');
      hid.type = 'hidden';
      hid.className = 'hidden-prov-id';
      row.appendChild(hid);
    }
    hid.name = 'proveedores[' + idx + '][id]';
    // Actualizar valor del hidden con el id del proveedor seleccionado
    var opt = sel.options[sel.selectedIndex];
    hid.value = (opt && opt.value) ? (opt.getAttribute('data-id') || '') : '';
  });
}

document.getElementById('btnAgregar').addEventListener('click', function () {
  articulosArr.push(nuevoArticuloManual());
  refrescarTabla();
});

document.getElementById('articulosBody').addEventListener('input', function(e) {
  var tr = e.target.closest('.fila-art');
  if (!tr) return;
  var artId = tr.dataset.artId;
  var art = articulosArr.find(function(a) { return a.id === artId; });
  if (!art) return;

  if (e.target.classList.contains('cant')) {
    art.cantidad = parseInt(e.target.value) || 1;
    actualizarSubtotalDeFila(tr, art);
    recalcularTotal();
  } else if (e.target.classList.contains('precio')) {
    art.precio = parseFloat(e.target.value) || 0;
    actualizarSubtotalDeFila(tr, art);
    recalcularTotal();
  } else if (e.target.classList.contains('nombre')) {
    art.nombre = e.target.value;
    art.descripcion = e.target.value;
    var descHidden = tr.querySelector('.desc');
    if (descHidden) descHidden.value = e.target.value;
    // Si es manual y aún no tiene proveedor, intentar derivar suministro_id y reasignar
    if (art.manual && !art.prov_key) {
      var sumId = derivarSuministroId(e.target.value);
      if (sumId) {
        art.suministro_id = sumId;
        var key = buscarProvKeyQueSurte(sumId);
        if (key) { art.prov_key = key; refrescarTabla(); }
      }
    }
  } else if (e.target.classList.contains('unidad')) {
    art.unidad = e.target.value;
  }
});

document.getElementById('articulosBody').addEventListener('change', function(e) {
  if (e.target.classList.contains('sel-asignar')) {
    var tr    = e.target.closest('.fila-art');
    var art   = articulosArr.find(function(a) { return a.id === tr.dataset.artId; });
    if (art) { art.prov_key = e.target.value; refrescarTabla(); }
  }
});

document.getElementById('articulosBody').addEventListener('click', function(e) {
  var btn = e.target.closest('.btn-del-art');
  if (!btn) return;
  var artId = btn.closest('.fila-art').dataset.artId;
  articulosArr = articulosArr.filter(function(a) { return a.id !== artId; });
  refrescarTabla();
});

function actualizarSubtotalDeFila(tr, art) {
  var sub = (parseFloat(art.cantidad) || 0) * (parseFloat(art.precio) || 0);
  tr.querySelector('.subtotal').value = '$' + sub.toFixed(2);
}

function recalcularTotal() {
  var total = 0;
  articulosArr.forEach(function(a) {
    total += (parseFloat(a.cantidad) || 0) * (parseFloat(a.precio) || 0);
  });
  document.getElementById('totalOrden').textContent = total.toFixed(2);
  var resumen = {};
  articulosArr.forEach(function(a) {
    var k = a.prov_key || '__sin';
    var d = a.prov_key ? getProveedorDataPorKey(a.prov_key) : null;
    var label = a.prov_key ? (d ? d.nombre : 'Proveedor') : 'Sin Asignar';
    if (!resumen[k]) resumen[k] = { label: label, total: 0, count: 0 };
    resumen[k].total += (parseFloat(a.cantidad) || 0) * (parseFloat(a.precio) || 0);
    resumen[k].count += 1;
  });
  refrescarResumen(resumen);
}

document.getElementById('esMayor').addEventListener('change', function () {
  document.getElementById('alertaMayor').style.display = this.checked ? 'block' : 'none';
});

// ── Inicialización ───────────────────────────────────────────────────────────
(function () {
  var firstRow = document.querySelector('#proveedoresContainer .proveedor-row');
  if (firstRow) initProveedorRow(firstRow);
  actualizarLabelsProveedores();

  var selReq = document.getElementById('selRequisicion');
  if (selReq.value) selReq.dispatchEvent(new Event('change'));
})();
</script>
@endpush
@endsection
