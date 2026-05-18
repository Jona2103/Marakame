@extends('layouts.clinical')
@section('title', 'Factura ' . $facturaGlobal->folio_factura)
@section('page-title', 'Factura Global')

@section('content')
<div class="page-header d-print-none">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>{{ $facturaGlobal->folio_factura }}</h1>
      <nav aria-label="breadcrumb"><ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('DIR.FacturasGlobales.index') }}">Facturas Globales</a></li>
        <li class="breadcrumb-item active">{{ $facturaGlobal->folio_factura }}</li>
      </ol></nav>
    </div>
    <button onclick="window.print()" class="btn btn-outline-secondary btn-sm"><i class="fas fa-print me-1"></i>Imprimir</button>
  </div>
</div>

<div class="doc-preview">
  <div class="doc-header">
    <h3 style="color:var(--mk-primary);margin:0;">INSTITUTO MARAKAME</h3>
    <h4 style="margin:8px 0 0;">FACTURA GLOBAL MENSUAL</h4>
    <div><strong>Folio: {{ $facturaGlobal->folio_factura }}</strong></div>
  </div>

  <div class="row mb-4">
    <div class="col-6">
      <table class="table table-sm table-borderless mb-0" style="font-size:13px;">
        <tr><td class="text-muted">Período:</td><td><strong>{{ $facturaGlobal->nombre_mes }} {{ $facturaGlobal->anio_cubierto }}</strong></td></tr>
        <tr><td class="text-muted">Fecha emisión:</td><td>{{ $facturaGlobal->fecha_emision->format('d/m/Y') }}</td></tr>
        <tr><td class="text-muted">Recibos agrupados:</td><td>{{ $facturaGlobal->cantidad_recibos }}</td></tr>
      </table>
    </div>
    <div class="col-6">
      <table class="table table-sm table-borderless mb-0" style="font-size:13px;">
        <tr><td class="text-muted">CFDI:</td><td>{{ $facturaGlobal->uuid_cfdi ?? 'Pendiente' }}</td></tr>
        <tr><td class="text-muted">Estado:</td><td><span class="badge {{ $facturaGlobal->estatus === 'emitida' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($facturaGlobal->estatus) }}</span></td></tr>
      </table>
    </div>
  </div>

  <table class="table mk-table" style="font-size:13px;">
    <thead><tr><th>Folio Recibo</th><th>Paciente</th><th>Concepto</th><th>Fecha</th><th class="text-end">Importe</th></tr></thead>
    <tbody>
      @foreach($facturaGlobal->recibos as $r)
      <tr>
        <td>{{ $r->receipt_folio }}</td>
        <td>{{ $r->patient->full_name }}</td>
        <td>{{ $r->concept }}</td>
        <td>{{ $r->payment_date?->format('d/m/Y') }}</td>
        <td class="text-end">${{ number_format((float)$r->amount, 2) }}</td>
      </tr>
      @endforeach
    </tbody>
    <tfoot>
      <tr style="background:var(--mk-bg);">
        <td colspan="4"><strong>TOTAL MENSUAL</strong></td>
        <td class="text-end"><strong style="font-size:16px;color:var(--mk-primary);">${{ number_format((float)$facturaGlobal->monto_total, 2) }}</strong></td>
      </tr>
    </tfoot>
  </table>
</div>
@endsection
