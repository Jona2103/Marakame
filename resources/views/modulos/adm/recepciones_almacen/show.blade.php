@extends('layouts.clinical')
@section('title', 'Recepción ' . $recepcionAlmacen->folio_recepcion)
@section('page-title', 'Recepción de Almacén')

@section('content')
<div class="page-header d-print-none">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>{{ $recepcionAlmacen->folio_recepcion }}</h1>
      <p class="text-muted small">{{ $recepcionAlmacen->proveedor_nombre }} · {{ $recepcionAlmacen->fecha_recepcion?->format('d/m/Y') ?? '—' }}</p>
    </div>
    <button onclick="window.print()" class="btn btn-outline-secondary btn-sm"><i class="fas fa-print me-1"></i>Imprimir Contra-Recibo</button>
  </div>
</div>

@if(session('success'))<div class="alert alert-success d-print-none">{{ session('success') }}</div>@endif
@if(session('error'))<div class="alert alert-danger d-print-none">{{ session('error') }}</div>@endif

@if(!$recepcionAlmacen->coincide_orden_compra)
<div class="gate-warning d-print-none">
  <i class="fas fa-exclamation-triangle me-2"></i>
  <strong>Advertencia:</strong> Hay discrepancias entre los artículos ordenados y los recibidos.
</div>
@endif

<div class="row g-3">
  <div class="col-lg-8">
    {{-- Tabla comparativa --}}
    <div class="content-card mb-3">
      <div class="card-header-custom"><h5>Verificación de Artículos</h5></div>
      <div class="card-body p-0">
        <table class="table mk-table mb-0" style="font-size:13px;">
          <thead>
            <tr>
              <th>Descripción</th>
              <th>Unidad de Medida</th>
              <th class="text-center">Ordenado</th>
              <th class="text-center">Recibido</th>
              <th>Caducidad</th>
              <th>Nota / Daño</th>
              <th class="text-center">Estado</th>
            </tr>
          </thead>
          <tbody>
            @foreach($recepcionAlmacen->articulos as $art)
            <tr class="{{ !$art->aceptado ? 'table-danger' : ($art->estaDevuelto() ? 'table-warning' : '') }}">
              <td>{{ $art->descripcion }}</td>
              <td><span class="badge bg-light text-dark border">{{ $art->unidad }}</span></td>
              <td class="text-center">{{ $art->cantidad_ordenada }}</td>
              <td class="text-center">
                <strong class="{{ $art->cantidad_recibida < $art->cantidad_ordenada ? 'text-danger' : 'text-success' }}">
                  {{ $art->cantidad_recibida }}
                </strong>
              </td>
              <td>
                @if($art->fecha_caducidad)
                  <span class="{{ $art->caducidadValida() ? 'text-success' : 'text-danger' }}">
                    {{ $art->fecha_caducidad->format('d/m/Y') }}
                    @if(!$art->caducidadValida()) <i class="fas fa-exclamation-triangle ms-1"></i> @endif
                  </span>
                @else —
                @endif
              </td>
              <td style="font-size:12px;color:{{ $art->nota_rechazo ? 'var(--mk-danger)' : 'var(--mk-text-secondary)' }};">
                {{ $art->nota_rechazo ?? '—' }}
              </td>
              <td class="text-center">
                @if($art->estaDevuelto())
                  <span class="badge bg-warning text-dark">
                    Devuelto ({{ $art->tipo_devolucion }})
                  </span>
                @elseif($art->aceptado)
                  <span class="badge bg-success">Aceptado</span>
                @else
                  <span class="badge bg-danger">Rechazado</span>
                @endif
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="content-card mb-3">
      <div class="card-body">
        <table class="table table-sm table-borderless mb-0" style="font-size:13px;">
          <tr><td class="text-muted">Folio:</td><td><strong>{{ $recepcionAlmacen->folio_recepcion }}</strong></td></tr>
          <tr><td class="text-muted">Orden de compra:</td><td><a href="{{ route('ADM.OrdenesCompra.show', $recepcionAlmacen->orden_compra_id) }}">{{ $recepcionAlmacen->ordenCompra->folio_orden }}</a></td></tr>
          <tr><td class="text-muted">Factura prov.:</td><td>{{ $recepcionAlmacen->numero_factura_proveedor }}</td></tr>
          <tr><td class="text-muted">Monto factura:</td>
            <td>
              <strong>${{ number_format((float)$recepcionAlmacen->monto_factura, 2) }}</strong>
              @if($recepcionAlmacen->monto_ajustado !== null && $recepcionAlmacen->monto_ajustado != $recepcionAlmacen->monto_factura)
                <div class="text-muted" style="font-size:11px;">Original</div>
              @endif
            </td>
          </tr>
          @if($recepcionAlmacen->monto_ajustado !== null && $recepcionAlmacen->monto_ajustado != $recepcionAlmacen->monto_factura)
          <tr><td class="text-muted">Monto ajustado:</td>
            <td><strong style="color:var(--mk-primary);">${{ number_format((float)$recepcionAlmacen->monto_ajustado, 2) }}</strong></td>
          </tr>
          @endif
          <tr><td class="text-muted">Recibido el:</td><td>{{ $recepcionAlmacen->fecha_recepcion->format('d/m/Y') }}</td></tr>
          <tr><td class="text-muted">Pago programado:</td><td><strong>{{ $recepcionAlmacen->fecha_pago_programada->format('d/m/Y') }}</strong></td></tr>
          <tr><td class="text-muted">Recibido por:</td><td>{{ $recepcionAlmacen->recibidoPor->name }}</td></tr>
          @if($recepcionAlmacen->folio_contra_recibo)
          <tr><td class="text-muted">Contra-recibo:</td><td><strong style="color:var(--mk-primary);">{{ $recepcionAlmacen->folio_contra_recibo }}</strong></td></tr>
          @endif
        </table>
      </div>
    </div>

    {{-- Acción: aceptar / rechazar (solo pendiente) --}}
    @if($recepcionAlmacen->estatus === 'pendiente')
    <div class="content-card mb-3 d-print-none">
      <div class="card-header-custom"><h6>Acción Requerida</h6></div>
      <div class="card-body">
        <form method="POST" action="{{ route('ADM.RecepcionesAlmacen.accept', $recepcionAlmacen) }}" class="mb-2">
          @csrf
          <button class="btn btn-success w-100 mb-2"><i class="fas fa-check me-2"></i>Aceptar y Emitir Contra-Recibo</button>
        </form>
        <form method="POST" action="{{ route('ADM.RecepcionesAlmacen.reject', $recepcionAlmacen) }}">
          @csrf
          <div class="mb-2"><input type="text" name="motivo_rechazo" class="form-control form-control-sm" placeholder="Motivo del rechazo..." required></div>
          <button class="btn btn-danger w-100"><i class="fas fa-times me-2"></i>Rechazar</button>
        </form>
      </div>
    </div>
    @endif

    {{-- Acción: devolver artículos (aceptada o parcial) --}}
    @if(in_array($recepcionAlmacen->estatus, ['aceptada', 'parcial']))
    @php
      // Incluye rechazados en recepción: siguen físicamente en instalaciones
      $articulosDevolvibles = $recepcionAlmacen->articulos
        ->whereNull('tipo_devolucion');
    @endphp
    @if($articulosDevolvibles->count() > 0)
    <div class="content-card mb-3 d-print-none" style="border-left:4px solid var(--mk-warning);">
      <div class="card-header-custom">
        <h6><i class="fas fa-undo me-2" style="color:var(--mk-warning);"></i>Registrar Devolución</h6>
      </div>
      <div class="card-body">
        <form method="POST" action="{{ route('ADM.RecepcionesAlmacen.devolver', $recepcionAlmacen) }}" id="formDevolucion">
          @csrf
          <div class="mb-3">
            <label class="form-label small fw-bold">Artículos a devolver</label>
            @foreach($articulosDevolvibles as $art)
            <div class="form-check">
              <input type="checkbox" class="form-check-input" name="articulos_ids[]"
                     value="{{ $art->id }}" id="art{{ $art->id }}">
              <label class="form-check-label small" for="art{{ $art->id }}">
                {{ $art->descripcion }}
                <span class="text-muted">({{ $art->cantidad_recibida }} {{ $art->unidad }})</span>
              </label>
            </div>
            @endforeach
          </div>

          <div class="mb-2">
            <label class="form-label small fw-bold">Tipo de devolución *</label>
            <div>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="tipo_devolucion"
                       id="devTemporal" value="temporal" required>
                <label class="form-check-label small" for="devTemporal">
                  <strong>Temporal</strong> — recibir físicamente, el proveedor pasará a recoger
                </label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="tipo_devolucion"
                       id="devTotal" value="total">
                <label class="form-check-label small" for="devTotal">
                  <strong>Total</strong> — devolver todo, esperar nueva factura del proveedor
                </label>
              </div>
            </div>
          </div>

          <div class="mb-2">
            <label class="form-label small">Motivo *</label>
            <input type="text" name="motivo_devolucion" class="form-control form-control-sm"
                   placeholder="Producto dañado, error en cantidad, etc." required>
          </div>

          <button type="submit" class="btn w-100"
                  style="border:1.5px solid var(--mk-warning);color:var(--mk-warning);background:transparent;border-radius:8px;font-size:13px;font-weight:600;"
                  onclick="return validarDevolucion()">
            <i class="fas fa-undo me-2"></i>Registrar Devolución
          </button>
        </form>
      </div>
    </div>
    @endif
    @endif

    @if($recepcionAlmacen->estatus === 'aceptada')
    @canWrite
    <a href="{{ route('ADM.TransferenciasBancarias.create', ['recepcion_almacen_id' => $recepcionAlmacen->id]) }}" class="btn btn-primary-mk w-100 d-print-none">
      <i class="fas fa-university me-2"></i>Generar Transferencia Bancaria
    </a>
    @endcanWrite
    @endif
  </div>
</div>

{{-- Contra-Recibo imprimible --}}
@if($recepcionAlmacen->folio_contra_recibo)
<div class="doc-preview mt-4">
  <div class="doc-header">
    <h3 style="color:var(--mk-primary);margin:0;">INSTITUTO MARAKAME</h3>
    <h4 style="margin:8px 0 0;">CONTRA-RECIBO</h4>
    <div><strong>{{ $recepcionAlmacen->folio_contra_recibo }}</strong></div>
  </div>
  <div class="row mb-3">
    <div class="col-7">
      <table class="table table-sm table-borderless mb-0" style="font-size:13px;">
        <tr><td class="text-muted">Proveedor:</td><td><strong>{{ $recepcionAlmacen->proveedor_nombre }}</strong></td></tr>
        <tr><td class="text-muted">Factura:</td><td>{{ $recepcionAlmacen->numero_factura_proveedor }}</td></tr>
        <tr><td class="text-muted">Importe original:</td><td>${{ number_format((float)$recepcionAlmacen->monto_factura, 2) }}</td></tr>
        @if($recepcionAlmacen->monto_ajustado !== null && $recepcionAlmacen->monto_ajustado != $recepcionAlmacen->monto_factura)
        <tr><td class="text-muted">Importe ajustado:</td><td><strong>${{ number_format((float)$recepcionAlmacen->monto_ajustado, 2) }}</strong></td></tr>
        @endif
        <tr><td class="text-muted">Fecha recepción:</td><td>{{ $recepcionAlmacen->fecha_recepcion->format('d/m/Y') }}</td></tr>
        <tr><td class="text-muted">Fecha pago:</td><td><strong>{{ $recepcionAlmacen->fecha_pago_programada->format('d/m/Y') }}</strong></td></tr>
      </table>
    </div>
    <div class="col-5 text-end">
      <span class="badge bg-success" style="font-size:14px;padding:8px;">ACEPTADO</span>
    </div>
  </div>
  <div class="row mt-4" style="border-top:1px solid #dee2e6;padding-top:24px;">
    <div class="col-6 text-center">
      <div style="border-top:1px solid #666;margin:40px 20px 4px;font-size:11px;">RECURSOS MATERIALES</div>
    </div>
    <div class="col-6 text-center">
      <div style="border-top:1px solid #666;margin:40px 20px 4px;font-size:11px;">PROVEEDOR</div>
    </div>
  </div>
</div>
@endif

@push('scripts')
<script>
function validarDevolucion() {
  const checks = document.querySelectorAll('#formDevolucion input[name="articulos_ids[]"]:checked');
  if (checks.length === 0) {
    alert('Selecciona al menos un artículo a devolver.');
    return false;
  }
  const tipo = document.querySelector('#formDevolucion input[name="tipo_devolucion"]:checked');
  if (!tipo) {
    alert('Selecciona el tipo de devolución.');
    return false;
  }
  const msg = tipo.value === 'total'
    ? '¿Confirmar devolución TOTAL? La recepción quedará rechazada y se espera nueva factura del proveedor.'
    : '¿Confirmar devolución temporal? Los artículos quedarán en custodia hasta que el proveedor los recoja.';
  return confirm(msg);
}
</script>
@endpush
@endsection
