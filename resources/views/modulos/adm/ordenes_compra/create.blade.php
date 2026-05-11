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
  {{-- ID del proveedor seleccionado (para guardar FK) --}}
  <input type="hidden" name="proveedor_id" id="campoProveedorId">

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
                  @php
                    $articulosData = $req->articulos->map(fn($art) => [
                        'id'                  => $art->id,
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
                    data-articulos='@json($articulosData)'>
                    {{ $req->folio_requisicion }} — {{ $req->area_solicitante }}
                  </option>
                @endforeach
              </select>
            </div>

            {{-- Proveedor: buscador de texto + combo --}}
            <div class="col-md-6">
              <label class="form-label">
                Proveedor *
                <small class="text-muted ms-1">(los precios se cargan automáticamente)</small>
              </label>
              <input type="text" id="filtroProveedor" class="form-control mb-1"
                     placeholder="Escribir para filtrar..." autocomplete="off">
              <select name="proveedor_nombre" id="selProveedor"
                      class="form-select @error('proveedor_nombre') is-invalid @enderror" required>
                <option value="">— Seleccionar proveedor —</option>
                @foreach($proveedores as $p)
                  @php
                    $preciosMap = $p->suministros->pluck('pivot.precio', 'id')->toArray();
                  @endphp
                  <option value="{{ $p->nombre }}"
                          data-id="{{ $p->id }}"
                          data-rfc="{{ $p->rfc ?? '' }}"
                          data-precios='@json($preciosMap)'
                          {{ old('proveedor_nombre') === $p->nombre ? 'selected' : '' }}>
                    {{ $p->nombre }}{{ $p->nombre_comercial ? ' · '.$p->nombre_comercial : '' }}
                  </option>
                @endforeach
              </select>
              @error('proveedor_nombre')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            {{-- RFC (solo lectura cuando viene del catálogo) --}}
            <div class="col-md-6">
              <label class="form-label">RFC del Proveedor</label>
              <input type="text" name="proveedor_rfc" id="campoRfc"
                     class="form-control" value="{{ old('proveedor_rfc') }}"
                     maxlength="13" style="text-transform:uppercase;"
                     placeholder="RFC (opcional)">
              <small id="rfcHint" class="text-muted" style="display:none;">
                <i class="fas fa-lock me-1"></i>Establecido desde el catálogo
              </small>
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
            <thead>
              <tr>
                <th>Descripción *</th>
                <th style="width:100px;">Unidad *</th>
                <th style="width:110px;">Cant. *</th>
                <th style="width:170px;">Precio Unit. *</th>
                <th style="width:150px;">Subtotal</th>
                <th style="width:40px;"></th>
              </tr>
            </thead>
            <tbody id="articulosBody">
              <tr class="fila-art">
                <td><input type="text" name="articulos[0][descripcion]" class="form-control form-control-sm" required></td>
                <td><input type="text" name="articulos[0][unidad]" class="form-control form-control-sm" required></td>
                <td><input type="number" name="articulos[0][cantidad]" class="form-control form-control-sm cant" min="1" value="1" required></td>
                <td>
                  <div class="input-group input-group-sm">
                    <span class="input-group-text">$</span>
                    <input type="number" name="articulos[0][precio]" class="form-control precio" min="0" step="0.01" value="0" required>
                  </div>
                </td>
                <td><input type="text" class="form-control form-control-sm subtotal" readonly value="$0.00"></td>
                <td></td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="card-footer d-flex justify-content-end align-items-center gap-3">
          <span class="text-muted small" id="preciosHint" style="display:none;">
            <i class="fas fa-magic me-1 text-success"></i>Precios cargados desde el catálogo del proveedor
          </span>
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
// ── Catálogo global de suministros (fallback de precio por id y por nombre) ──
var catalogoSuministros = @json($suministrosCatalogo);
// Índice rápido por suministro_id → precio
var preciosReferencia = {};
// Índice rápido por nombre (normalizado) → precio
var preciosPorNombre = {};
catalogoSuministros.forEach(function(s) {
  preciosReferencia[s.id]                    = s.precio;
  preciosPorNombre[s.nombre.trim().toLowerCase()] = s.precio;
});

// Fallback: busca precio cuando la descripción escrita no coincide exactamente
// con el nombre del suministro (ej. "alcohol" → "Alcohol isopropílico 1L")
function buscarPrecioFallback(desc) {
  if (!desc) return null;
  var d = desc.trim().toLowerCase();
  for (var i = 0; i < catalogoSuministros.length; i++) {
    var nombre = catalogoSuministros[i].nombre.toLowerCase();
    if (nombre.indexOf(d) !== -1) return catalogoSuministros[i].precio;
  }
  return null;
}

function resolverPrecio(sumId, desc) {
  if (sumId && preciosActuales[sumId] != null) return parseFloat(preciosActuales[sumId]) || 0;
  if (sumId && preciosReferencia[sumId] != null) return parseFloat(preciosReferencia[sumId]) || 0;
  if (desc) {
    var p = preciosPorNombre[desc.trim().toLowerCase()];
    if (p != null) return parseFloat(p) || 0;
    var fb = buscarPrecioFallback(desc);
    if (fb != null) return parseFloat(fb) || 0;
  }
  return 0;
}

// ── Precios específicos del proveedor seleccionado ──────────────────────────
var preciosActuales = {}; // suministro_id (string) → precio (number)

// ── Filtro + auto-RFC + auto-precios del proveedor ──────────────────────────
(function () {
  var filtro       = document.getElementById('filtroProveedor');
  var sel          = document.getElementById('selProveedor');
  var rfcInput     = document.getElementById('campoRfc');
  var rfcHint      = document.getElementById('rfcHint');
  var proveedorId  = document.getElementById('campoProveedorId');
  var preciosHint  = document.getElementById('preciosHint');

  var opcionesOriginales = Array.from(sel.options).slice(1);

  filtro.addEventListener('input', function () {
    var q = this.value.toLowerCase().trim();
    while (sel.options.length > 1) sel.remove(1);
    opcionesOriginales.forEach(function (opt) {
      if (!q || opt.text.toLowerCase().indexOf(q) !== -1) {
        sel.appendChild(opt.cloneNode(true));
      }
    });
    if (sel.options.length === 2) {
      sel.selectedIndex = 1;
      sel.dispatchEvent(new Event('change'));
    } else {
      sel.selectedIndex  = 0;
      rfcInput.value     = '';
      rfcInput.readOnly  = false;
      rfcInput.classList.remove('bg-light');
      rfcHint.style.display   = 'none';
      proveedorId.value        = '';
      preciosActuales          = {};
      preciosHint.style.display = 'none';
      document.querySelectorAll('.precio').forEach(function(inp) {
        inp.readOnly = false;
        inp.classList.remove('bg-light');
      });
    }
  });

  sel.addEventListener('change', function () {
    var opt = this.options[this.selectedIndex];
    if (opt && opt.value) {
      // RFC
      rfcInput.value    = opt.getAttribute('data-rfc') || '';
      rfcInput.readOnly = true;
      rfcInput.classList.add('bg-light');
      rfcHint.style.display = 'inline';

      // ID para FK
      proveedorId.value = opt.getAttribute('data-id') || '';

      // Precios por suministro_id
      try {
        preciosActuales = JSON.parse(opt.getAttribute('data-precios') || '{}');
      } catch (e) {
        preciosActuales = {};
      }

      // Auto-rellenar precios en las filas existentes
      var hayPrecio = aplicarPreciosAFilas();
      preciosHint.style.display = hayPrecio ? 'inline' : 'none';
    } else {
      rfcInput.value    = '';
      rfcInput.readOnly = false;
      rfcInput.classList.remove('bg-light');
      rfcHint.style.display    = 'none';
      proveedorId.value         = '';
      preciosActuales           = {};
      preciosHint.style.display = 'none';
      document.querySelectorAll('.precio').forEach(function(inp) {
        inp.readOnly = false;
        inp.classList.remove('bg-light');
      });
    }
  });

  // Restaurar si viene de old() (error de validación)
  if (sel.value) sel.dispatchEvent(new Event('change'));
})();

// Aplica los precios del proveedor a todas las filas que tengan suministro_id conocido.
// Retorna true si se rellenó al menos un precio.
function aplicarPreciosAFilas() {
  var huboRelleno = false;
  document.querySelectorAll('.fila-art').forEach(function (row) {
    var sumId = row.dataset.suministroId;
    var desc  = (row.querySelector('input[name*="[descripcion]"]') || {}).value || '';
    var precio = resolverPrecio(sumId, desc);
    var precioInput = row.querySelector('.precio');

    if (precio > 0) {
      precioInput.value    = precio.toFixed(2);
      precioInput.readOnly = true;
      precioInput.classList.add('bg-light');
      huboRelleno = true;
    } else {
      precioInput.readOnly = false;
      precioInput.classList.remove('bg-light');
    }
  });
  calcularTotales();
  return huboRelleno;
}

// ── Artículos ────────────────────────────────────────────────────────────────
var cont = 0;

function crearFila(art) {
  art = art || {};
  var i        = cont++;
  var desc     = art.descripcion || '';
  var unidad   = art.unidad || '';
  var cant     = art.cantidad_aprobada || art.cantidad_solicitada || 1;
  var artReqId = art.id || '';
  var sumId    = art.suministro_id || '';
  var esDeLaReq = !!art.id;

  var precio = resolverPrecio(sumId, desc);
  var precioDeCatalogo = precio > 0;
  var precioCls = 'form-control precio' + (precioDeCatalogo ? ' bg-light' : '');
  var precioRO  = precioDeCatalogo ? ' readonly' : '';

  var tr = document.createElement('tr');
  tr.className          = 'fila-art';
  tr.dataset.suministroId = sumId;

  tr.innerHTML =
    '<input type="hidden" name="articulos[' + i + '][articulo_requisicion_id]" value="' + artReqId + '">' +
    '<td><input type="text"   name="articulos[' + i + '][descripcion]" class="form-control form-control-sm" value="' + escHtml(desc)   + '" ' + (esDeLaReq ? 'readonly' : '') + ' required></td>' +
    '<td><input type="text"   name="articulos[' + i + '][unidad]"      class="form-control form-control-sm" value="' + escHtml(unidad) + '" ' + (esDeLaReq ? 'readonly' : '') + ' required></td>' +
    '<td><input type="number" name="articulos[' + i + '][cantidad]"    class="form-control form-control-sm cant"  min="1" value="' + cant + '" ' + (esDeLaReq ? 'readonly' : '') + ' required></td>' +
    '<td>' +
      '<div class="input-group input-group-sm">' +
        '<span class="input-group-text">$</span>' +
        '<input type="number" name="articulos[' + i + '][precio]" class="' + precioCls + '" min="0" step="0.01" value="' + precio.toFixed(2) + '"' + precioRO + ' required>' +
      '</div>' +
    '</td>' +
    '<td><input type="text" class="form-control form-control-sm subtotal" readonly value="$' + (cant * precio).toFixed(2) + '"></td>' +
    '<td>' + (esDeLaReq ? '' : '<button type="button" class="btn btn-sm btn-outline-danger btn-del"><i class="fas fa-trash"></i></button>') + '</td>';

  return tr;
}

function escHtml(str) {
  return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

// Auto-selecciona el proveedor basándose primero en proveedor_ids del pivot
// proveedor_suministro; si no hay datos directos, usa el conteo de precios como fallback.
function autoSeleccionarProveedor(articulos) {
  var sel = document.getElementById('selProveedor');

  // Paso 1: conteo directo desde proveedor_ids (pivot proveedor_suministro)
  var conteoDirecto = {};
  articulos.forEach(function(art) {
    (art.proveedor_ids || []).forEach(function(pid) {
      var k = String(pid);
      conteoDirecto[k] = (conteoDirecto[k] || 0) + 1;
    });
  });

  var mejorOpt   = null;
  var mejorMatch = 0;

  Array.from(sel.options).forEach(function(opt) {
    if (!opt.value) return;
    var pid   = String(opt.getAttribute('data-id') || '');
    var count = conteoDirecto[pid] || 0;
    if (count > mejorMatch) { mejorMatch = count; mejorOpt = opt; }
  });

  // Paso 2 (fallback): conteo por mapa de precios cuando no hay proveedor_ids
  if (!mejorOpt) {
    var sumIds = articulos
      .map(function(a) { return a.suministro_id ? String(a.suministro_id) : null; })
      .filter(Boolean);

    if (sumIds.length) {
      Array.from(sel.options).forEach(function(opt) {
        if (!opt.value) return;
        try {
          var precios = JSON.parse(opt.getAttribute('data-precios') || '{}');
          var matches = sumIds.filter(function(id) { return precios[id] != null; }).length;
          if (matches > mejorMatch) { mejorMatch = matches; mejorOpt = opt; }
        } catch(e) {}
      });
    }
  }

  if (mejorOpt) {
    sel.value = mejorOpt.value;
    sel.dispatchEvent(new Event('change'));
  }
}

function poblarDesdeRequisicion(articulos) {
  // Limpiar proveedor anterior antes de cargar nuevos artículos
  var selProv = document.getElementById('selProveedor');
  selProv.selectedIndex = 0;
  selProv.dispatchEvent(new Event('change'));

  var tbody = document.getElementById('articulosBody');
  tbody.innerHTML = '';
  cont = 0;
  articulos.forEach(function (art) { tbody.appendChild(crearFila(art)); });
  calcularTotales();
  // Auto-selecciona el proveedor con más suministros coincidentes en su catálogo;
  // si no hay coincidencias, el campo queda vacío para selección manual.
  autoSeleccionarProveedor(articulos);
}

document.getElementById('selRequisicion').addEventListener('change', function () {
  var opt = this.options[this.selectedIndex];
  if (!opt.value) return;
  var articulos = [];
  try { articulos = JSON.parse(opt.dataset.articulos || '[]'); } catch (e) {}
  if (articulos.length) poblarDesdeRequisicion(articulos);
});

(function () {
  var sel = document.getElementById('selRequisicion');
  if (sel.value) {
    sel.dispatchEvent(new Event('change'));
  } else {
    cont = 0;
    var tbody = document.getElementById('articulosBody');
    tbody.innerHTML = '';
    tbody.appendChild(crearFila());
  }
})();

document.getElementById('esMayor').addEventListener('change', function () {
  document.getElementById('alertaMayor').style.display = this.checked ? 'block' : 'none';
});

document.getElementById('btnAgregar').addEventListener('click', function () {
  document.getElementById('articulosBody').appendChild(crearFila());
  calcularTotales();
});

document.getElementById('articulosBody').addEventListener('input', calcularTotales);
document.getElementById('articulosBody').addEventListener('click', function (e) {
  if (e.target.closest('.btn-del')) { e.target.closest('tr').remove(); calcularTotales(); }
});

function calcularTotales() {
  var total = 0;
  document.querySelectorAll('.fila-art').forEach(function (row) {
    var c   = parseFloat(row.querySelector('.cant').value)  || 0;
    var p   = parseFloat(row.querySelector('.precio').value) || 0;
    var sub = c * p;
    row.querySelector('.subtotal').value = '$' + sub.toFixed(2);
    total += sub;
  });
  document.getElementById('totalOrden').textContent = total.toFixed(2);
}
</script>
@endpush
@endsection
