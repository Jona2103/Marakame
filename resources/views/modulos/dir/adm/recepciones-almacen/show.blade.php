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

@if(!$recepcionAlmacen->coincide_orden_compra)
<div class="gate-warning d-print-none">
  <i class="fas fa-exclamation-triangle me-2"></i>
  <strong>Advertencia:</strong> Hay discrepancias entre los artículos ordenados y los recibidos.
</div>
@endif

<div class="row g-3">
  <div class="col-lg-8">
    <div class="content-card mb-3">
      <div class="card-header-custom"><h5>Verificación de Artículos</h5></div>
      <div class="card-body p-0">
        <table class="table mk-table mb-0" style="font-size:13px;">
          <thead>
            <tr>
              <th>Descripción</th><th>Unidad de Medida</th><th class="text-center">Ordenado</th>
              <th class="text-center">Recibido</th><th>Caducidad</th><th>Nota / Daño</th><th class="text-center">Estado</th>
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
                  <span class="badge bg-warning text-dark">Devuelto ({{ $art->tipo_devolucion }})</span>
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
          <tr><td class="text-muted">Orden de compra:</td><td>
            <a href="{{ route('DIR.OrdenesCompra.show', $recepcionAlmacen->orden_compra_id) }}">{{ $recepcionAlmacen->ordenCompra->folio_orden }}</a>
          </td></tr>
          <tr><td class="text-muted">Factura prov.:</td><td>{{ $recepcionAlmacen->numero_factura_proveedor }}</td></tr>
          <tr><td class="text-muted">Monto factura:</td><td>
            <strong>${{ number_format((float)$recepcionAlmacen->monto_factura, 2) }}</strong>
            @if($recepcionAlmacen->monto_ajustado !== null && $recepcionAlmacen->monto_ajustado != $recepcionAlmacen->monto_factura)
              <div class="text-muted" style="font-size:11px;">Original</div>
            @endif
          </td></tr>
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
  </div>
</div>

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
@endsection
