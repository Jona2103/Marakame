@extends('layouts.clinical')
@section('title', 'Transferencia ' . $transferenciaBancaria->folio_transferencia)
@section('page-title', 'Transferencia Bancaria')

@section('content')
<div class="page-header d-print-none">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>{{ $transferenciaBancaria->folio_transferencia }}</h1>
      <p class="text-muted small">{{ $transferenciaBancaria->razon_social_beneficiario }}</p>
    </div>
    <button onclick="window.print()" class="btn btn-outline-secondary btn-sm"><i class="fas fa-print me-1"></i>Imprimir (2 copias)</button>
  </div>
</div>

@if(session('success'))<div class="alert alert-success d-print-none">{{ session('success') }}</div>@endif
@if(session('error'))<div class="alert alert-danger d-print-none">{{ session('error') }}</div>@endif

{{-- Panel expediente --}}
<div class="content-card mb-3 d-print-none">
  <div class="card-header-custom"><h6><i class="fas fa-clipboard-check me-2 text-muted"></i>Estado del Expediente</h6></div>
  <div class="card-body">
    @php
      $recepcion = $transferenciaBancaria->recepcionAlmacen;
      $orden     = $recepcion?->ordenCompra;
      $req       = $orden?->requisicion;
    @endphp
    <div class="row g-2">
      <div class="col-md-3">
        <div class="expediente-status {{ $req?->estatus === 'aprobada' ? 'status-ok' : 'status-error' }}">
          <i class="fas {{ $req?->estatus === 'aprobada' ? 'fa-check-circle text-success' : 'fa-times-circle text-danger' }} me-2"></i>
          Requisición<br><small>{{ $req?->folio_requisicion ?? '—' }}</small>
        </div>
      </div>
      <div class="col-md-3">
        <div class="expediente-status {{ $orden?->estatus === 'autorizada' ? 'status-ok' : 'status-error' }}">
          <i class="fas {{ $orden?->estatus === 'autorizada' ? 'fa-check-circle text-success' : 'fa-times-circle text-danger' }} me-2"></i>
          Orden de Compra<br><small>{{ $orden?->folio_orden ?? '—' }}</small>
        </div>
      </div>
      <div class="col-md-3">
        <div class="expediente-status {{ $recepcion?->folio_contra_recibo ? 'status-ok' : 'status-error' }}">
          <i class="fas {{ $recepcion?->folio_contra_recibo ? 'fa-check-circle text-success' : 'fa-times-circle text-danger' }} me-2"></i>
          Contra-Recibo<br><small>{{ $recepcion?->folio_contra_recibo ?? '—' }}</small>
        </div>
      </div>
      <div class="col-md-3">
        <div class="expediente-status {{ $transferenciaBancaria->factura_validada && $transferenciaBancaria->cumple_fiscal ? 'status-ok' : 'status-error' }}">
          <i class="fas {{ $transferenciaBancaria->factura_validada && $transferenciaBancaria->cumple_fiscal ? 'fa-check-circle text-success' : 'fa-times-circle text-danger' }} me-2"></i>
          Factura Fiscal<br><small>{{ $transferenciaBancaria->factura_validada ? 'Validada' : 'Pendiente' }}</small>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-8">
    {{-- Formato transferencia bancaria imprimible --}}
    <div class="doc-preview">
      <div class="doc-header">
        <h3 style="color:var(--mk-primary);margin:0;">INSTITUTO MARAKAME</h3>
        <h4>FORMATO DE TRANSFERENCIA BANCARIA</h4>
        <div><strong>{{ $transferenciaBancaria->folio_transferencia }}</strong></div>
      </div>
      <div class="row mb-3">
        <div class="col-6">
          <table class="table table-sm table-borderless mb-0" style="font-size:12px;">
            <tr><td class="text-muted">Cuenta Ordenante:</td><td><strong>{{ $transferenciaBancaria->cuenta_ordenante }}</strong></td></tr>
            <tr><td class="text-muted">Moneda:</td><td>{{ $transferenciaBancaria->moneda }}</td></tr>
            <tr><td class="text-muted">Fecha:</td><td>{{ $transferenciaBancaria->fecha_transferencia->format('d/m/Y') }}</td></tr>
            <tr><td class="text-muted">Referencia:</td><td>{{ $transferenciaBancaria->referencia ?? '—' }}</td></tr>
          </table>
        </div>
        <div class="col-6">
          <table class="table table-sm table-borderless mb-0" style="font-size:12px;">
            <tr><td class="text-muted">Beneficiario:</td><td><strong>{{ $transferenciaBancaria->razon_social_beneficiario }}</strong></td></tr>
            <tr><td class="text-muted">RFC:</td><td>{{ $transferenciaBancaria->rfc_beneficiario }}</td></tr>
            <tr><td class="text-muted">Cuenta:</td><td>{{ $transferenciaBancaria->cuenta_beneficiario }}</td></tr>
            <tr><td class="text-muted">CLABE:</td><td>{{ $transferenciaBancaria->clabe_beneficiario }}</td></tr>
          </table>
        </div>
      </div>
      <table class="table mk-table" style="font-size:12px;">
        <thead><tr><th>Concepto</th><th class="text-end">Importe</th></tr></thead>
        <tbody>
          <tr><td>{{ $transferenciaBancaria->concepto_pago }}</td><td class="text-end">${{ number_format((float)$transferenciaBancaria->monto_transferencia, 2) }}</td></tr>
          @if($transferenciaBancaria->monto_iva > 0)
          <tr><td>IVA</td><td class="text-end">${{ number_format((float)$transferenciaBancaria->monto_iva, 2) }}</td></tr>
          @endif
          @if($transferenciaBancaria->monto_comision > 0)
          <tr><td>Comisión</td><td class="text-end">${{ number_format((float)$transferenciaBancaria->monto_comision, 2) }}</td></tr>
          @endif
        </tbody>
        <tfoot>
          <tr style="background:var(--mk-bg);"><td><strong>TOTAL</strong></td>
            <td class="text-end"><strong style="color:var(--mk-primary);font-size:15px;">${{ number_format((float)($transferenciaBancaria->monto_transferencia + $transferenciaBancaria->monto_iva + $transferenciaBancaria->monto_comision), 2) }}</strong></td>
          </tr>
        </tfoot>
      </table>
      @if($transferenciaBancaria->clave_rastreo_banco)
      <p style="font-size:11px;color:var(--mk-text-secondary);">Clave de rastreo: <strong>{{ $transferenciaBancaria->clave_rastreo_banco }}</strong> | Confirmación: {{ $transferenciaBancaria->confirmacion_banco ?? '—' }}</p>
      @endif
      <div class="row mt-4" style="border-top:1px solid #dee2e6;padding-top:20px;">
        <div class="col-4 text-center"><div style="border-top:1px solid #666;margin:40px 10px 4px;font-size:10px;">DIRECCIÓN</div></div>
        <div class="col-4 text-center"><div style="border-top:1px solid #666;margin:40px 10px 4px;font-size:10px;">ADMINISTRACIÓN</div></div>
        <div class="col-4 text-center"><div style="border-top:1px solid #666;margin:40px 10px 4px;font-size:10px;">REC. FINANCIEROS</div></div>
      </div>
    </div>
  </div>

  <div class="col-lg-4 d-print-none">
    {{-- Validar expediente — solo ADM/finanzas (no director) --}}
    @canWrite
    @if($transferenciaBancaria->estatus === 'pendiente_validacion')
    <div class="content-card mb-3">
      <div class="card-body">
        <form method="POST" action="{{ route('ADM.TransferenciasBancarias.validate', $transferenciaBancaria) }}">
          @csrf
          <button class="btn btn-warning w-100"><i class="fas fa-check me-2"></i>Validar Expediente</button>
        </form>
      </div>
    </div>
    @endif
    @endcanWrite

    {{-- Autorizar transferencia — exclusivo Dirección --}}
    @if($transferenciaBancaria->estatus === 'validada' && in_array(auth()->user()->personal?->rol_clave, ['director','director_admin','admin']))
    <div class="content-card mb-3" style="border:1.5px solid var(--mk-primary);background:rgba(var(--mk-primary-rgb),.03);">
      <div class="card-body">
        <div style="font-size:11px;font-weight:700;color:var(--mk-primary);margin-bottom:8px;letter-spacing:.3px;">
          <i class="fas fa-signature me-1"></i> AUTORIZACIÓN DE DIRECCIÓN
        </div>
        <form method="POST" action="{{ route('ADM.TransferenciasBancarias.authorize', $transferenciaBancaria) }}">
          @csrf
          <button class="btn btn-success w-100"><i class="fas fa-check-double me-2"></i>Autorizar Transferencia</button>
        </form>
      </div>
    </div>
    @endif

    {{-- Ejecutar transferencia — solo ADM/finanzas (no director) --}}
    @canWrite
    @if($transferenciaBancaria->estatus === 'autorizada')
    <div class="content-card mb-3">
      <div class="card-body">
        <form method="POST" action="{{ route('ADM.TransferenciasBancarias.execute', $transferenciaBancaria) }}">
          @csrf
          <div class="mb-2">
            <label class="form-label small">Clave Rastreo Banco *</label>
            <input type="text" name="clave_rastreo_banco" class="form-control form-control-sm" required>
          </div>
          <div class="mb-2">
            <label class="form-label small">Confirmación Banco</label>
            <input type="text" name="confirmacion_banco" class="form-control form-control-sm">
          </div>
          <button class="btn btn-primary-mk w-100"><i class="fas fa-paper-plane me-2"></i>Ejecutar Transferencia</button>
        </form>
      </div>
    </div>
    @endif
    @endcanWrite
  </div>
</div>
@endsection
