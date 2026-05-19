@extends('layouts.clinical')
@section('title', 'Pagos a Proveedores')
@section('page-title', 'Pagos a Proveedores')

@section('content')
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Pagos a Proveedores</h1>
      <p class="text-muted mb-0">Un pago por proveedor — solo CFDIs validados aparecen aquí</p>
    </div>
    <div class="d-flex align-items-center gap-2 px-3 py-2 rounded-3" style="background:#ecfdf5;border:1px solid #a7f3d0;color:#065f46;">
      <i class="fas fa-credit-card"></i>
      <span class="fw-bold">{{ count($ordenes ?? []) }} disponible{{ count($ordenes ?? []) !== 1 ? 's' : '' }}</span>
    </div>
  </div>
</div>

<div class="content-card">
  @if(empty($ordenes))
  <div class="card-body d-flex flex-column align-items-center justify-content-center py-5 text-center" style="min-height:360px;">
    <div class="rounded-3 d-flex align-items-center justify-content-center mb-3" style="width:64px;height:64px;background:rgba(139,26,43,.1);">
      <i class="fas fa-shield-check fa-2x" style="color:var(--mk-primary);"></i>
    </div>
    <h5 class="fw-bold">Sin CFDIs pendientes de pago</h5>
    <p class="text-muted">Aquí aparecerán los CFDIs validados listos para registrar su transferencia bancaria.</p>
    <a href="{{ route('ADM.ValidacionCfdi.index') }}" class="btn btn-outline-secondary mt-3">
      <i class="fas fa-file-check me-2"></i>Ir a Validación de CFDI
    </a>
  </div>
  @else
  <div class="card-body p-0">
    <div class="table-container" style="overflow-x:auto;">
      <table class="table mk-table mb-0">
        <thead>
          <tr>
            <th>Orden de Compra</th>
            <th>Proveedor</th>
            <th>Monto CFDI</th>
            <th>CFDI Validado</th>
            <th style="width:150px;"></th>
          </tr>
        </thead>
        <tbody>
          @foreach($ordenes as $o)
          <tr>
            <td>
              <span class="cell-folio">{{ $o->folio_orden ?? '—' }}</span>
              <br><small class="text-muted">{{ $o->fecha_orden ?? '' }}</small>
            </td>
            <td><strong>{{ $o->proveedor_nombre ?? '—' }}</strong></td>
            <td>
              <strong>${{ number_format($o->total_cfdi ?? 0, 2) }}</strong>
              <br><small class="text-muted">Total OC: ${{ number_format($o->monto_total ?? 0, 2) }}</small>
            </td>
            <td>
              <div class="d-flex align-items-center gap-2">
                <i class="fas fa-check-circle text-success"></i>
                <div>
                  <span class="font-monospace" style="font-size:11px;" title="{{ $o->folio_fiscal ?? '' }}">
                    {{ $o->folio_fiscal ? substr($o->folio_fiscal, 0, 12) . '…' : '—' }}
                  </span>
                  <br><small class="text-muted">Validado {{ $o->fecha_validacion ?? '' }}</small>
                </div>
              </div>
            </td>
            <td>
              <a href="{{ route('ADM.PagosProveedores.registrar', $o->cfdi_id ?? $o->id) }}" class="btn btn-sm btn-primary-mk">
                Registrar Pago <i class="fas fa-arrow-right ms-1"></i>
              </a>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
  @endif
</div>
@endsection
