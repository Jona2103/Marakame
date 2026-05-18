@extends('layouts.clinical')
@section('title', 'Recibo ' . $recibo->receipt_folio)
@section('page-title', 'Recibo de Ingreso')

@section('content')
<div class="page-header d-print-none">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>{{ $recibo->receipt_folio }}</h1>
      <nav aria-label="breadcrumb"><ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
        <li class="breadcrumb-item"><a href="{{ route('DIR.Recibos.index') }}">Recibos</a></li>
        <li class="breadcrumb-item active">{{ $recibo->receipt_folio }}</li>
      </ol></nav>
    </div>
    <div class="d-flex gap-2">
      <button onclick="window.print()" class="btn btn-outline-secondary btn-sm"><i class="fas fa-print me-1"></i>Imprimir</button>
    </div>
  </div>
</div>

@if(session('success'))
  <div class="alert alert-success d-print-none">{{ session('success') }}</div>
@endif

<div class="doc-preview">
  <div class="doc-header">
    <h3 style="color:var(--mk-primary);margin:0;">INSTITUTO MARAKAME</h3>
    <p class="text-muted mb-1" style="font-size:12px;">Tratamiento de Adicciones · Guadalajara, Jalisco</p>
    <h4 style="margin:8px 0 0;">RECIBO DE PAGO</h4>
    <div style="font-size:13px;"><strong>Folio: {{ $recibo->receipt_folio }}</strong></div>
  </div>

  <div class="row mb-3">
    <div class="col-8">
      <table class="table table-sm table-borderless mb-0" style="font-size:13px;">
        <tr><td class="text-muted" style="width:35%;">Fecha:</td><td><strong>{{ $recibo->payment_date?->format('d/m/Y') ?? $recibo->created_at->format('d/m/Y') }}</strong></td></tr>
        <tr><td class="text-muted">Recibí de:</td><td><strong>{{ $recibo->nombre_pagador ?? $recibo->patient->full_name }}</strong></td></tr>
        @if($recibo->direccion_pagador)
        <tr><td class="text-muted">Dirección:</td><td>{{ $recibo->direccion_pagador }}@if($recibo->cp_pagador) C.P. {{ $recibo->cp_pagador }}@endif</td></tr>
        @endif
        @if($recibo->rfc_pagador)
        <tr><td class="text-muted">RFC:</td><td>{{ $recibo->rfc_pagador }}</td></tr>
        @endif
        @if($recibo->telefono_pagador)
        <tr><td class="text-muted">Teléfono:</td><td>{{ $recibo->telefono_pagador }}</td></tr>
        @endif
      </table>
    </div>
    <div class="col-4 text-end">
      <span class="badge badge-status {{ $recibo->status === 'paid' ? 'badge-active' : 'badge-pending' }}" style="font-size:14px;padding:8px 14px;">
        {{ $recibo->status === 'paid' ? 'PAGADO' : 'PENDIENTE' }}
      </span>
    </div>
  </div>

  <div class="row mb-3">
    <div class="col-6">
      <table class="table table-sm table-borderless mb-0" style="font-size:13px;">
        <tr><td class="text-muted">Paciente:</td><td><strong>{{ $recibo->patient?->full_name ?? '—' }}</strong></td></tr>
        @if($recibo->clave_paciente)
        <tr><td class="text-muted">Clave:</td><td>{{ $recibo->clave_paciente }}</td></tr>
        @endif
      </table>
    </div>
    <div class="col-6">
      <table class="table table-sm table-borderless mb-0" style="font-size:13px;">
        <tr><td class="text-muted">Forma de Pago:</td><td>{{ ['cash'=>'Efectivo','card'=>'Tarjeta','transfer'=>'Transferencia','check'=>'Cheque'][$recibo->payment_method] }}</td></tr>
        @if($recibo->reference_number)
        <tr><td class="text-muted">Referencia:</td><td>{{ $recibo->reference_number }}</td></tr>
        @endif
      </table>
    </div>
  </div>

  <table class="table mk-table" style="font-size:13px;">
    <thead><tr><th>Concepto</th><th class="text-end">Importe</th></tr></thead>
    <tbody>
      <tr><td>{{ $recibo->concept }}</td><td class="text-end"></td></tr>
      @if($recibo->monto_tratamiento > 0)
      <tr><td class="ps-4 text-muted">→ Tratamiento residencial</td><td class="text-end">${{ number_format((float)$recibo->monto_tratamiento, 2) }}</td></tr>
      @endif
      @if($recibo->monto_programa_familiar > 0)
      <tr><td class="ps-4 text-muted">→ Programa familiar</td><td class="text-end">${{ number_format((float)$recibo->monto_programa_familiar, 2) }}</td></tr>
      @endif
    </tbody>
    <tfoot>
      <tr style="background:var(--mk-bg);">
        <td><strong>TOTAL</strong></td>
        <td class="text-end"><strong style="font-size:16px;color:var(--mk-primary);">${{ number_format((float)$recibo->amount, 2) }}</strong></td>
      </tr>
    </tfoot>
  </table>

  @if($recibo->importe_con_letra)
  <p style="font-size:12px;font-style:italic;color:var(--mk-text-secondary);">Son: {{ $recibo->importe_con_letra }}</p>
  @endif

  <div class="row mt-4" style="border-top:1px solid #dee2e6;padding-top:16px;">
    <div class="col-6 text-center">
      <div style="border-top:1px solid #666;margin:40px 20px 4px;font-size:11px;">
        FIRMA PAGADOR
        <span class="ms-2">{{ $recibo->firma_pagador ? '✓' : '___' }}</span>
      </div>
      <div style="font-size:11px;color:var(--mk-text-secondary);">{{ $recibo->nombre_pagador ?? '—' }}</div>
    </div>
    <div class="col-6 text-center">
      <div style="border-top:1px solid #666;margin:40px 20px 4px;font-size:11px;">
        RECURSOS FINANCIEROS
        <span class="ms-2">{{ $recibo->firma_receptor ? '✓' : '___' }}</span>
      </div>
      <div style="font-size:11px;color:var(--mk-text-secondary);">{{ $recibo->createdBy?->name ?? '—' }}</div>
    </div>
  </div>

  @if($recibo->verificado_por)
  <div class="mt-3 p-2 d-print-none" style="background:#d1fae5;border-radius:6px;font-size:12px;">
    <i class="fas fa-check-circle text-success me-1"></i>
    Verificado por <strong>{{ $recibo->verificadoPor->name }}</strong> el {{ $recibo->verificado_en?->format('d/m/Y H:i') ?? '—' }}
  </div>
  @endif
</div>

@if($recibo->status === 'paid')
<div class="content-card mt-3 d-print-none">
  <div class="card-header-custom"><h5><i class="fas fa-university me-2 text-muted"></i>Depósito Bancario</h5></div>
  <div class="card-body">
    <div class="row">
      <div class="col-md-6">
        <small class="text-muted">Fecha Depósito</small>
        <p class="mb-0">{{ $recibo->fecha_deposito_banco?->format('d/m/Y') ?? '—' }}</p>
      </div>
      <div class="col-md-6">
        <small class="text-muted">Referencia Bancaria</small>
        <p class="mb-0">{{ $recibo->referencia_deposito_banco ?? '—' }}</p>
      </div>
    </div>
  </div>
</div>
@endif
@endsection
