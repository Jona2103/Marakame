@extends('layouts.clinical')
@section('title', 'Registrar Pago')
@section('page-title', 'Registrar Pago a Proveedor')

@section('content')
<div class="page-header">
  <div class="d-flex align-items-center gap-3">
    <a href="{{ route('ADM.PagosProveedores.index') }}" class="btn btn-outline-secondary btn-sm">
      <i class="fas fa-arrow-left me-1"></i>Volver
    </a>
    <div>
      <h1>Registrar Pago</h1>
      <p class="text-muted mb-0">CFDI validado — generando transferencia bancaria</p>
    </div>
  </div>
</div>

<div class="row g-4">
  {{-- Resumen CFDI --}}
  <div class="col-md-5">
    <div class="content-card">
      <div class="card-body p-5">
        <p class="text-uppercase fw-bold text-muted mb-3" style="font-size:10px;letter-spacing:1px;">Comprobante Fiscal Validado</p>

        <div class="mb-3">
          <p class="text-muted mb-1" style="font-size:11px;">Orden de Compra</p>
          <h5 class="fw-bold mb-0" style="color:var(--mk-primary);">{{ $cfdi->ordenCompra->folio_orden ?? '—' }}</h5>
        </div>
        <div class="mb-3">
          <p class="text-muted mb-1" style="font-size:11px;">Proveedor</p>
          <h5 class="fw-bold mb-0">{{ $cfdi->proveedor->nombre ?? '—' }}</h5>
        </div>
        <div class="mb-3">
          <p class="text-muted mb-1" style="font-size:11px;">Folio Fiscal (UUID)</p>
          <p class="font-monospace" style="font-size:12px;word-break:break-all;">{{ $cfdi->folio_fiscal ?? '—' }}</p>
        </div>
        <hr>
        <div class="d-flex justify-content-between mb-2"><span class="text-muted">Subtotal</span><span>${{ number_format($cfdi->subtotal ?? 0, 2) }}</span></div>
        <div class="d-flex justify-content-between mb-2"><span class="text-muted">IVA</span><span>${{ number_format($cfdi->iva ?? 0, 2) }}</span></div>
        <div class="d-flex justify-content-between fw-bold border-top pt-2">
          <span>Total CFDI</span>
          <span style="color:var(--mk-primary);font-size:20px;">${{ number_format($cfdi->total_cfdi ?? 0, 2) }}</span>
        </div>
      </div>
    </div>
  </div>

  {{-- Formulario pago --}}
  <div class="col-md-7">
    <div class="content-card">
      <div class="card-body p-5">
        <h5 class="fw-bold mb-4">Datos de la Transferencia</h5>
        <form method="POST" action="{{ route('ADM.PagosProveedores.store', $cfdi->id ?? 0) }}">
          @csrf
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label fw-bold text-uppercase" style="font-size:10px;letter-spacing:1px;">Banco Origen</label>
              <input type="text" name="banco" class="form-control @error('banco') is-invalid @enderror" value="{{ old('banco') }}" required>
              @error('banco')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
              <label class="form-label fw-bold text-uppercase" style="font-size:10px;letter-spacing:1px;">Cuenta / CLABE Destino</label>
              <input type="text" name="cuenta_destino" class="form-control @error('cuenta_destino') is-invalid @enderror" value="{{ old('cuenta_destino') }}" required>
              @error('cuenta_destino')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
              <label class="form-label fw-bold text-uppercase" style="font-size:10px;letter-spacing:1px;">Monto a Transferir (MXN)</label>
              <div class="input-group">
                <span class="input-group-text">$</span>
                <input type="number" name="monto" class="form-control @error('monto') is-invalid @enderror"
                       step="0.01" min="0.01" value="{{ old('monto', $cfdi->total_cfdi ?? '') }}" required>
              </div>
              @error('monto')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
              <label class="form-label fw-bold text-uppercase" style="font-size:10px;letter-spacing:1px;">Fecha de Transferencia</label>
              <input type="date" name="fecha" class="form-control @error('fecha') is-invalid @enderror"
                     value="{{ old('fecha', date('Y-m-d')) }}" required>
              @error('fecha')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
              <label class="form-label fw-bold text-uppercase" style="font-size:10px;letter-spacing:1px;">Referencia</label>
              <input type="text" name="referencia" class="form-control" value="{{ old('referencia') }}" placeholder="Número de referencia">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-bold text-uppercase" style="font-size:10px;letter-spacing:1px;">Forma de Pago</label>
              <select name="forma_pago" class="form-select">
                <option value="Transferencia" selected>Transferencia</option>
                <option value="Cheque">Cheque</option>
                <option value="Efectivo">Efectivo</option>
              </select>
            </div>
            <div class="col-12">
              <label class="form-label fw-bold text-uppercase" style="font-size:10px;letter-spacing:1px;">Concepto</label>
              <textarea name="concepto" class="form-control" rows="2"
                        placeholder="Descripción del pago…">{{ old('concepto', 'Pago a proveedor por OC ' . ($cfdi->ordenCompra->folio_orden ?? '')) }}</textarea>
            </div>
            <div class="col-12 mt-2">
              <button type="submit" class="btn btn-primary-mk w-100">
                <i class="fas fa-paper-plane me-2"></i>Registrar Transferencia
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
