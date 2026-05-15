@extends('layouts.clinical')
@section('title', $proveedor->nombre)
@section('page-title', 'Detalle de Proveedor')

@section('content')
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>{{ $proveedor->nombre }}</h1>
      @if($proveedor->nombre_comercial)<p class="text-muted small">{{ $proveedor->nombre_comercial }}</p>@endif
      <nav aria-label="breadcrumb"><ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
        <li class="breadcrumb-item"><a href="{{ route('ADM.Proveedores.index') }}">Proveedores</a></li>
        <li class="breadcrumb-item active">{{ $proveedor->nombre }}</li>
      </ol></nav>
    </div>
    <div class="d-flex gap-2 align-items-start">
      <span class="badge badge-status {{ $proveedor->activo ? 'badge-active' : 'badge-inactive' }} mt-1">
        {{ $proveedor->activo ? 'Activo' : 'Inactivo' }}
      </span>
      @canWrite
      <a href="{{ route('ADM.Proveedores.edit', $proveedor) }}" class="btn btn-outline-secondary"><i class="fas fa-pen me-2"></i>Editar</a>
      @endcanWrite
    </div>
  </div>
</div>

@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

{{-- Datos generales y contacto --}}
<div class="row g-3">
  <div class="col-lg-6">
    <div class="content-card mb-3">
      <div class="card-header-custom"><h5><i class="fas fa-building me-2 text-muted"></i>Datos Generales</h5></div>
      <div class="card-body">
        <table class="table table-sm table-borderless mb-0">
          <tr><td class="text-muted" width="40%">Razón social</td><td><strong>{{ $proveedor->nombre }}</strong></td></tr>
          @if($proveedor->nombre_comercial)
          <tr><td class="text-muted">Nombre comercial</td><td>{{ $proveedor->nombre_comercial }}</td></tr>
          @endif
          <tr><td class="text-muted">RFC</td><td><code>{{ $proveedor->rfc }}</code></td></tr>
          <tr><td class="text-muted">Teléfono</td><td>{{ $proveedor->telefono ?? '—' }}</td></tr>
          <tr><td class="text-muted">Email</td><td>{{ $proveedor->email ?? '—' }}</td></tr>
        </table>
      </div>
    </div>

    <div class="content-card">
      <div class="card-header-custom"><h5><i class="fas fa-user-tie me-2 text-muted"></i>Contacto</h5></div>
      <div class="card-body">
        @if($proveedor->contacto_nombre || $proveedor->contacto_telefono)
          <table class="table table-sm table-borderless mb-0">
            <tr><td class="text-muted" width="40%">Contacto</td><td>{{ $proveedor->contacto_nombre ?? '—' }}</td></tr>
            <tr><td class="text-muted">Teléfono</td><td>{{ $proveedor->contacto_telefono ?? '—' }}</td></tr>
          </table>
        @else
          <p class="text-muted mb-0">Sin datos de contacto registrados.</p>
        @endif
      </div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="content-card mb-3">
      <div class="card-header-custom"><h5><i class="fas fa-university me-2 text-muted"></i>Datos Bancarios</h5></div>
      <div class="card-body">
        @if($proveedor->banco || $proveedor->clabe)
          <table class="table table-sm table-borderless mb-0">
            <tr><td class="text-muted" width="40%">Banco</td><td>{{ $proveedor->banco ?? '—' }}</td></tr>
            <tr><td class="text-muted">CLABE</td><td><code>{{ $proveedor->clabe ?? '—' }}</code></td></tr>
            <tr><td class="text-muted">No. Cuenta</td><td>{{ $proveedor->cuenta_bancaria ?? '—' }}</td></tr>
          </table>
        @else
          <p class="text-muted mb-0">Sin datos bancarios registrados.</p>
        @endif
      </div>
    </div>

    <div class="content-card mb-3">
      <div class="card-header-custom"><h5><i class="fas fa-map-marker-alt me-2 text-muted"></i>Dirección</h5></div>
      <div class="card-body">
        @if($proveedor->direccion)
          <p class="mb-1">{{ $proveedor->direccion }}</p>
          <p class="mb-0 text-muted">{{ implode(', ', array_filter([$proveedor->ciudad, $proveedor->estado, $proveedor->cp])) }}</p>
        @else
          <p class="text-muted mb-0">Sin dirección registrada.</p>
        @endif
      </div>
    </div>

    @if($proveedor->notas)
    <div class="content-card">
      <div class="card-header-custom"><h5><i class="fas fa-sticky-note me-2 text-muted"></i>Notas</h5></div>
      <div class="card-body"><p class="mb-0">{{ $proveedor->notas }}</p></div>
    </div>
    @endif
  </div>
</div>

{{-- ── Catálogo de Suministros ─────────────────────────────────────────────── --}}
<div class="content-card mt-3">
  <form method="POST" action="{{ route('ADM.Proveedores.syncSuministros', $proveedor) }}" id="formSuministros">
    @csrf
    <div class="card-header-custom d-flex justify-content-between align-items-center">
      <h5 class="mb-0"><i class="fas fa-boxes me-2 text-muted"></i>Catálogo de Suministros y Precios</h5>
      @canWrite
      <button type="button" class="btn btn-sm btn-outline-mk" id="btnAgregarSum">
        <i class="fas fa-plus me-1"></i>Agregar suministro
      </button>
      @endcanWrite
    </div>

    @canWrite
    {{-- Panel para agregar suministro --}}
    <div id="panelNuevoSum" class="p-3 border-bottom bg-light" style="display:none;">
      <div class="row g-2 align-items-end">
        <div class="col-12 col-md-4">
          <label class="form-label small mb-1">Buscar suministro</label>
          <input type="text" id="filtroNuevoSum" class="form-control form-control-sm"
                 placeholder="Escribir clave o nombre..." autocomplete="off">
        </div>
        <div class="col-12 col-md-4">
          <select id="selectNuevoSum" class="form-select form-select-sm" size="5" style="height:auto;">
            {{-- Opciones pobladas por JS --}}
          </select>
        </div>
        <div class="col-6 col-md-2">
          <label class="form-label small mb-1">Precio unitario *</label>
          <div class="input-group input-group-sm">
            <span class="input-group-text">$</span>
            <input type="number" id="precioNuevoSum" class="form-control"
                   min="0" step="0.01" placeholder="0.00">
          </div>
        </div>
        <div class="col-6 col-md-2">
          <button type="button" class="btn btn-sm btn-primary-mk w-100" id="btnConfirmarNuevoSum">
            <i class="fas fa-check me-1"></i>Agregar
          </button>
        </div>
      </div>
    </div>
    @endcanWrite

    <div class="card-body p-0">
      <table class="table mk-table mb-0">
        <thead>
          <tr>
            <th style="width:90px;">Clave</th>
            <th>Nombre del suministro</th>
            <th style="width:120px;">Categoría</th>
            <th style="width:70px;">Unidad</th>
            <th style="width:160px;">Precio unitario *</th>
            <th style="width:40px;"></th>
          </tr>
        </thead>
        <tbody id="sumBody">
          @forelse($proveedor->suministros as $idx => $sum)
          <tr class="fila-sum" data-sum-id="{{ $sum->id }}">
            <input type="hidden" name="suministros[{{ $idx }}][id]" value="{{ $sum->id }}">
            <td><code class="small">{{ $sum->clave }}</code></td>
            <td>{{ $sum->nombre }}</td>
            <td><span class="badge bg-secondary small">{{ $sum->categoria }}</span></td>
            <td class="small">{{ $sum->unidad }}</td>
            <td>
              <div class="input-group input-group-sm">
                <span class="input-group-text">$</span>
                <input type="number" name="suministros[{{ $idx }}][precio]"
                       class="form-control precio-sum"
                       min="0" step="0.01"
                       value="{{ number_format((float)$sum->pivot->precio, 2, '.', '') }}"
                       required>
              </div>
            </td>
            <td>
              @canWrite
              <button type="button" class="btn btn-sm btn-outline-danger btn-del-sum" title="Quitar">
                <i class="fas fa-times"></i>
              </button>
              @endcanWrite
            </td>
          </tr>
          @empty
          <tr id="filaVacia">
            <td colspan="6" class="text-center text-muted py-4">
              <i class="fas fa-box-open me-2 opacity-50"></i>Sin suministros asignados.
              Use el botón <strong>Agregar suministro</strong> para asociar productos a este proveedor.
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="card-footer d-flex justify-content-between align-items-center">
      <small class="text-muted">
        <i class="fas fa-info-circle me-1"></i>
        Los precios se usarán automáticamente al crear una orden de compra con este proveedor.
      </small>
      @canWrite
      <button type="submit" class="btn btn-primary-mk">
        <i class="fas fa-save me-2"></i>Guardar Catálogo
      </button>
      @endcanWrite
    </div>
  </form>
</div>

@push('scripts')
<script>
(function () {
  // ── Datos de todos los suministros disponibles ──────────────────────────
  var todosSuministros = @json($todosSuministros->map(fn($s) => [
    'id'              => $s->id,
    'clave'           => $s->clave,
    'nombre'          => $s->nombre,
    'categoria'       => $s->categoria,
    'unidad'          => $s->unidad,
    'precio_referencia' => (float) $s->precio_referencia,
  ])->values()->toArray());

  // IDs ya asignados (para no repetirlos en el selector)
  var sumIdsEnUso = new Set([{{ $proveedor->suministros->pluck('id')->implode(', ') }}]);

  // Contador para índices de los nuevos campos
  var sumCounter = {{ $proveedor->suministros->count() }};

  // ── Selector de nuevo suministro ────────────────────────────────────────
  function poblarSelectNuevo(filtro) {
    var sel = document.getElementById('selectNuevoSum');
    sel.innerHTML = '';
    var q = (filtro || '').toLowerCase().trim();
    var encontrados = 0;
    todosSuministros.forEach(function (s) {
      if (sumIdsEnUso.has(s.id)) return;
      if (q && s.nombre.toLowerCase().indexOf(q) === -1 && s.clave.toLowerCase().indexOf(q) === -1) return;
      var opt = document.createElement('option');
      opt.value = s.id;
      opt.textContent = '[' + s.clave + '] ' + s.nombre + ' (' + s.categoria + ')';
      opt.dataset.clave            = s.clave;
      opt.dataset.nombre           = s.nombre;
      opt.dataset.categoria        = s.categoria;
      opt.dataset.unidad           = s.unidad;
      opt.dataset.precioReferencia = s.precio_referencia;
      sel.appendChild(opt);
      encontrados++;
    });
    if (encontrados === 0) {
      var opt = document.createElement('option');
      opt.disabled = true;
      opt.textContent = '— Sin coincidencias —';
      sel.appendChild(opt);
    }
  }

  document.getElementById('btnAgregarSum').addEventListener('click', function () {
    var panel   = document.getElementById('panelNuevoSum');
    var visible = panel.style.display !== 'none';
    panel.style.display = visible ? 'none' : 'block';
    if (!visible) {
      poblarSelectNuevo('');
      document.getElementById('filtroNuevoSum').value  = '';
      document.getElementById('precioNuevoSum').value  = '';
    }
  });

  document.getElementById('filtroNuevoSum').addEventListener('input', function () {
    poblarSelectNuevo(this.value);
  });

  // Pre-llenar precio de referencia al seleccionar un suministro
  document.getElementById('selectNuevoSum').addEventListener('change', function () {
    var opt = this.options[this.selectedIndex];
    if (opt && !opt.disabled && opt.dataset.precioReferencia) {
      var ref = parseFloat(opt.dataset.precioReferencia);
      if (ref > 0) document.getElementById('precioNuevoSum').value = ref.toFixed(2);
    }
  });

  document.getElementById('btnConfirmarNuevoSum').addEventListener('click', function () {
    var sel   = document.getElementById('selectNuevoSum');
    var opt   = sel.options[sel.selectedIndex];
    if (!opt || opt.disabled) { alert('Seleccione un suministro de la lista.'); return; }

    var precio = parseFloat(document.getElementById('precioNuevoSum').value);
    if (isNaN(precio) || precio < 0) { alert('Ingrese un precio válido (mayor o igual a 0).'); return; }

    var sumId    = parseInt(opt.value);
    var clave    = opt.dataset.clave;
    var nombre   = opt.dataset.nombre;
    var categoria = opt.dataset.categoria;
    var unidad   = opt.dataset.unidad;
    var i        = sumCounter++;

    var filaVacia = document.getElementById('filaVacia');
    if (filaVacia) filaVacia.remove();

    var tr = document.createElement('tr');
    tr.className     = 'fila-sum';
    tr.dataset.sumId = sumId;
    tr.innerHTML =
      '<input type="hidden" name="suministros[' + i + '][id]" value="' + sumId + '">' +
      '<td><code class="small">' + clave + '</code></td>' +
      '<td>' + nombre + '</td>' +
      '<td><span class="badge bg-secondary small">' + categoria + '</span></td>' +
      '<td class="small">' + unidad + '</td>' +
      '<td>' +
        '<div class="input-group input-group-sm">' +
          '<span class="input-group-text">$</span>' +
          '<input type="number" name="suministros[' + i + '][precio]" class="form-control precio-sum"' +
                 ' min="0" step="0.01" value="' + precio.toFixed(2) + '" required>' +
        '</div>' +
      '</td>' +
      '<td><button type="button" class="btn btn-sm btn-outline-danger btn-del-sum" title="Quitar"><i class="fas fa-times"></i></button></td>';

    document.getElementById('sumBody').appendChild(tr);
    sumIdsEnUso.add(sumId);
    document.getElementById('panelNuevoSum').style.display = 'none';
  });

  // ── Eliminar fila ────────────────────────────────────────────────────────
  document.getElementById('sumBody').addEventListener('click', function (e) {
    var btn = e.target.closest('.btn-del-sum');
    if (!btn) return;
    var tr    = btn.closest('tr');
    var sumId = parseInt(tr.dataset.sumId);
    sumIdsEnUso.delete(sumId);
    tr.remove();

    if (document.querySelectorAll('.fila-sum').length === 0) {
      var tbody = document.getElementById('sumBody');
      var empty = document.createElement('tr');
      empty.id  = 'filaVacia';
      empty.innerHTML = '<td colspan="6" class="text-center text-muted py-4">' +
        '<i class="fas fa-box-open me-2 opacity-50"></i>Sin suministros asignados. ' +
        'Use el botón <strong>Agregar suministro</strong> para asociar productos.</td>';
      tbody.appendChild(empty);
    }
  });

  // ── Re-indexar inputs antes de enviar ────────────────────────────────────
  document.getElementById('formSuministros').addEventListener('submit', function () {
    this.querySelectorAll('.fila-sum').forEach(function (tr, idx) {
      tr.querySelector('input[type="hidden"]').name = 'suministros[' + idx + '][id]';
      tr.querySelector('.precio-sum').name          = 'suministros[' + idx + '][precio]';
    });
  });
})();
</script>
@endpush
@endsection
