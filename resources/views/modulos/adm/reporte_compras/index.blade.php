@extends('layouts.clinical')
@section('title', 'Reporte de Compras')
@section('page-title', 'Reporte de Compras')

@section('content')
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Reporte de Compras</h1>
      <p class="text-muted mb-0">Reporte exportable con OC, CFDI y Movimientos de Almacén para revisiones de auditoría</p>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('ADM.ReporteCompras.excel', request()->query()) }}" class="btn btn-outline-success">
        <i class="fas fa-file-excel me-2"></i>Exportar Excel
      </a>
      <a href="{{ route('ADM.ReporteCompras.pdf', request()->query()) }}" target="_blank" class="btn btn-primary-mk">
        <i class="fas fa-file-pdf me-2"></i>Exportar PDF
      </a>
    </div>
  </div>
</div>

{{-- KPIs --}}
<div class="row g-3 mb-4">
  <div class="col">
    <div class="content-card">
      <div class="card-body p-3 d-flex align-items-center gap-3">
        <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width:40px;height:40px;background:rgba(139,26,43,.1);">
          <i class="fas fa-shopping-cart" style="color:var(--mk-primary);"></i>
        </div>
        <div>
          <p class="text-uppercase fw-bold text-muted mb-0" style="font-size:9px;letter-spacing:1px;">Total Órdenes</p>
          <h5 class="fw-bold mb-0">{{ $kpis['total_ordenes'] ?? 0 }}</h5>
        </div>
      </div>
    </div>
  </div>
  <div class="col">
    <div class="content-card">
      <div class="card-body p-3 d-flex align-items-center gap-3">
        <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width:40px;height:40px;background:rgba(139,26,43,.1);">
          <i class="fas fa-credit-card" style="color:var(--mk-primary);"></i>
        </div>
        <div>
          <p class="text-uppercase fw-bold text-muted mb-0" style="font-size:9px;letter-spacing:1px;">Monto Total OC</p>
          <h5 class="fw-bold mb-0">{{ $kpis['monto_total_oc'] ?? '—' }}</h5>
        </div>
      </div>
    </div>
  </div>
  <div class="col">
    <div class="content-card">
      <div class="card-body p-3 d-flex align-items-center gap-3">
        <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width:40px;height:40px;background:#d1fae5;">
          <i class="fas fa-check-circle" style="color:#065f46;"></i>
        </div>
        <div>
          <p class="text-uppercase fw-bold text-muted mb-0" style="font-size:9px;letter-spacing:1px;">Completadas</p>
          <h5 class="fw-bold mb-0">{{ $kpis['completadas'] ?? 0 }}</h5>
          <p class="text-muted mb-0" style="font-size:10px;">OC→CFDI→Pago</p>
        </div>
      </div>
    </div>
  </div>
  <div class="col">
    <div class="content-card">
      <div class="card-body p-3 d-flex align-items-center gap-3">
        <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width:40px;height:40px;background:#fef3c7;">
          <i class="fas fa-exclamation-circle" style="color:#92400e;"></i>
        </div>
        <div>
          <p class="text-uppercase fw-bold text-muted mb-0" style="font-size:9px;letter-spacing:1px;">Sin CFDI</p>
          <h5 class="fw-bold mb-0">{{ $kpis['sin_cfdi'] ?? 0 }}</h5>
          <p class="text-muted mb-0" style="font-size:10px;">requieren comprobante</p>
        </div>
      </div>
    </div>
  </div>
  <div class="col">
    <div class="content-card">
      <div class="card-body p-3 d-flex align-items-center gap-3">
        <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width:40px;height:40px;background:#d1fae5;">
          <i class="fas fa-file-alt" style="color:#065f46;"></i>
        </div>
        <div>
          <p class="text-uppercase fw-bold text-muted mb-0" style="font-size:9px;letter-spacing:1px;">Monto Pagado</p>
          <h5 class="fw-bold mb-0">{{ $kpis['monto_pagado'] ?? '—' }}</h5>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- Filtros --}}
<div class="content-card mb-4">
  <div class="card-body p-4">
    <form method="GET" action="{{ route('ADM.ReporteCompras.index') }}" class="row g-3 align-items-end">
      <div class="col-md-2">
        <label class="form-label fw-bold text-uppercase" style="font-size:10px;letter-spacing:1px;">Rango</label>
        <select name="rango" class="form-select">
          <option value="mes1" {{ request('rango','mes1') === 'mes1' ? 'selected' : '' }}>Últimos 30 días</option>
          <option value="dias7" {{ request('rango') === 'dias7' ? 'selected' : '' }}>Últimos 7 días</option>
          <option value="mes_actual" {{ request('rango') === 'mes_actual' ? 'selected' : '' }}>Este mes</option>
          <option value="anio" {{ request('rango') === 'anio' ? 'selected' : '' }}>Este año</option>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label fw-bold text-uppercase" style="font-size:10px;letter-spacing:1px;">Proveedor</label>
        <input type="text" name="proveedor" class="form-control" placeholder="Nombre del proveedor…" value="{{ request('proveedor') }}">
      </div>
      <div class="col-md-2">
        <label class="form-label fw-bold text-uppercase" style="font-size:10px;letter-spacing:1px;">Forma de Pago</label>
        <select name="forma_pago" class="form-select">
          <option value="">Todas</option>
          <option value="Transferencia" {{ request('forma_pago') === 'Transferencia' ? 'selected' : '' }}>Transferencia</option>
          <option value="Efectivo" {{ request('forma_pago') === 'Efectivo' ? 'selected' : '' }}>Efectivo</option>
          <option value="Cheque" {{ request('forma_pago') === 'Cheque' ? 'selected' : '' }}>Cheque</option>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label fw-bold text-uppercase" style="font-size:10px;letter-spacing:1px;">Estatus OC</label>
        <select name="estatus" class="form-select">
          <option value="">Todos</option>
          <option value="COMPLETADA" {{ request('estatus') === 'COMPLETADA' ? 'selected' : '' }}>Completada</option>
          <option value="EN PROCESO" {{ request('estatus') === 'EN PROCESO' ? 'selected' : '' }}>En Proceso</option>
          <option value="PENDIENTE" {{ request('estatus') === 'PENDIENTE' ? 'selected' : '' }}>Pendiente</option>
          <option value="CANCELADA" {{ request('estatus') === 'CANCELADA' ? 'selected' : '' }}>Cancelada</option>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label fw-bold text-uppercase" style="font-size:10px;letter-spacing:1px;">Estado CFDI</label>
        <select name="cfdi_estado" class="form-select">
          <option value="">Todos</option>
          <option value="VALIDADO" {{ request('cfdi_estado') === 'VALIDADO' ? 'selected' : '' }}>Validado</option>
          <option value="PENDIENTE" {{ request('cfdi_estado') === 'PENDIENTE' ? 'selected' : '' }}>Pendiente</option>
          <option value="RECHAZADO" {{ request('cfdi_estado') === 'RECHAZADO' ? 'selected' : '' }}>Rechazado</option>
          <option value="SIN CFDI" {{ request('cfdi_estado') === 'SIN CFDI' ? 'selected' : '' }}>Sin CFDI</option>
        </select>
      </div>
      <div class="col-md-1">
        <button type="submit" class="btn btn-primary-mk w-100"><i class="fas fa-search"></i></button>
      </div>
    </form>
  </div>
</div>

{{-- Tabla auditoría --}}
<div class="content-card">
  <div class="card-body p-0">
    <div class="d-flex justify-content-between align-items-center px-4 py-3 border-bottom">
      <div>
        <h5 class="fw-bold mb-0">Listado de Órdenes de Compra</h5>
        <p class="text-muted mb-0" style="font-size:11px;">Incluye OrdenCompra · RegistroCFDI · MovimientoAlmacén</p>
      </div>
      <p class="text-muted mb-0" style="font-size:12px;">{{ $desde ?? 1 }}–{{ $hasta ?? 0 }} de {{ $totalResultados ?? 0 }}</p>
    </div>
    <div class="table-container" style="overflow-x:auto;">
      <table class="table mk-table mb-0" style="min-width:900px;">
        <thead>
          <tr>
            <th>Folio OC</th>
            <th>Proveedor / RFC</th>
            <th>Fecha OC</th>
            <th>Monto OC</th>
            <th>Almacén</th>
            <th>Folio Fiscal</th>
            <th>CFDI</th>
            <th>Total CFDI</th>
            <th>Pago</th>
            <th>Estatus</th>
          </tr>
        </thead>
        <tbody>
          @forelse($ordenes ?? [] as $o)
          @php
            $estatusColors = ['COMPLETADA'=>'badge-active','PENDIENTE'=>'badge-pending','CANCELADA'=>'badge-inactive','EN PROCESO'=>'badge-pending'];
            $cfdiColors = ['PENDIENTE'=>'bg-warning text-dark','VALIDADO'=>'bg-success','RECHAZADO'=>'bg-danger'];
          @endphp
          <tr>
            <td>
              <span class="cell-folio">{{ $o->folio_orden ?? '—' }}</span>
              <br><small class="text-muted">{{ $o->forma_pago ?? '' }}</small>
            </td>
            <td>
              <strong>{{ $o->proveedor_nombre ?? '—' }}</strong>
              <br><span class="font-monospace text-muted" style="font-size:11px;">{{ $o->rfc_proveedor ?? '' }}</span>
            </td>
            <td class="text-nowrap">{{ $o->fecha_orden ?? '—' }}</td>
            <td><strong>${{ number_format($o->monto_total ?? 0, 2) }}</strong></td>
            <td>
              @if(!empty($o->almacen_confirmado))
                <span class="text-success" style="font-size:11px;"><i class="fas fa-box me-1"></i>Confirmado</span>
              @else
                <span class="text-warning" style="font-size:11px;"><i class="fas fa-exclamation-circle me-1"></i>Pendiente</span>
              @endif
            </td>
            <td>
              @if(!empty($o->cfdi_folio_fiscal))
                <span class="font-monospace" style="font-size:11px;" title="{{ $o->cfdi_folio_fiscal }}">
                  {{ substr($o->cfdi_folio_fiscal, 0, 8) }}…{{ substr($o->cfdi_folio_fiscal, -4) }}
                </span>
                <br><span class="font-monospace text-muted" style="font-size:10px;">{{ $o->cfdi_rfc_emisor ?? '' }}</span>
              @else
                <span class="text-muted">—</span>
              @endif
            </td>
            <td>
              @if(!empty($o->cfdi_estado))
                <span class="badge {{ $cfdiColors[$o->cfdi_estado] ?? 'bg-secondary' }}" style="font-size:9px;">
                  {{ $o->cfdi_estado }}
                </span>
              @else
                <span class="text-muted" style="font-size:11px;">Sin CFDI</span>
              @endif
            </td>
            <td>${{ number_format($o->cfdi_total ?? 0, 2) }}</td>
            <td>
              @if(!empty($o->pago_monto))
                <strong class="text-success">${{ number_format($o->pago_monto, 2) }}</strong>
                <br><small class="text-muted">{{ $o->pago_fecha ?? '' }}</small>
              @else
                <span class="text-muted" style="font-size:11px;">Sin pago</span>
              @endif
            </td>
            <td>
              <span class="badge badge-status {{ $estatusColors[$o->estatus ?? ''] ?? 'badge-pending' }}">
                {{ $o->estatus ?? '—' }}
              </span>
            </td>
          </tr>
          @empty
          <tr><td colspan="10" class="text-center py-5 text-muted"><i class="fas fa-shopping-cart fa-2x mb-2 d-block opacity-25"></i>No hay registros para los filtros seleccionados</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

@if(isset($ordenes) && method_exists($ordenes, 'links'))
<div class="d-flex justify-content-center mt-4">{{ $ordenes->links() }}</div>
@endif
@endsection
