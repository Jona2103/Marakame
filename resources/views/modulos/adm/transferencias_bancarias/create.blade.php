@extends('layouts.clinical')
@section('title', 'Nueva Transferencia Bancaria')
@section('page-title', 'Nueva Transferencia Bancaria')

@section('content')
<div class="page-header">
  <div>
    <h1>Nueva Transferencia Bancaria</h1>
    <nav aria-label="breadcrumb"><ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('ADM.TransferenciasBancarias.index') }}">Transferencias</a></li>
      <li class="breadcrumb-item active">Nueva</li>
    </ol></nav>
  </div>
</div>

<form method="POST" action="{{ route('ADM.TransferenciasBancarias.store') }}" class="mk-form">
  @csrf
  <div class="row g-3">
    <div class="col-lg-8">

      {{-- Expediente --}}
      <div class="content-card mb-3">
        <div class="card-header-custom"><h5><i class="fas fa-folder-open me-2 text-muted"></i>Expediente de la Compra</h5></div>
        <div class="card-body">
          <label class="form-label">Contra-Recibo (Recepción de Almacén) *</label>
          <select name="recepcion_almacen_id" class="form-select @error('recepcion_almacen_id') is-invalid @enderror" required>
            <option value="">Seleccionar contra-recibo aceptado...</option>
            @foreach($recepciones as $r)
              <option value="{{ $r->id }}" {{ old('recepcion_almacen_id', request('recepcion_almacen_id')) == $r->id ? 'selected' : '' }}>
                {{ $r->folio_contra_recibo }} — {{ $r->proveedor_nombre }} — ${{ number_format((float)$r->monto_factura, 2) }}
                (Pago: {{ $r->fecha_pago_programada?->format('d/m/Y') ?? '—' }})
              </option>
            @endforeach
          </select>
          @error('recepcion_almacen_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
          <p class="text-muted small mt-1 mb-0">Solo se muestran recepciones con contra-recibo emitido, orden autorizada y requisición aprobada.</p>
        </div>
      </div>

      {{-- Formato transferencia bancaria (campos del manual) --}}
      <div class="content-card mb-3">
        <div class="card-header-custom"><h5><i class="fas fa-university me-2 text-muted"></i>Datos Bancarios</h5></div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Cuenta Ordenante *</label>
              <input type="text" name="cuenta_ordenante" class="form-control" value="{{ old('cuenta_ordenante') }}" required maxlength="30">
            </div>
            <div class="col-md-6">
              <label class="form-label">Moneda *</label>
              <select name="moneda" class="form-select">
                <option value="MXN" selected>MXN — Peso Mexicano</option>
                <option value="USD">USD — Dólar</option>
              </select>
            </div>
            <div class="col-md-12">
              <label class="form-label">Razón Social Beneficiario *</label>
              <input type="text" name="razon_social_beneficiario" class="form-control" value="{{ old('razon_social_beneficiario') }}" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Cuenta Beneficiario *</label>
              <input type="text" name="cuenta_beneficiario" class="form-control" value="{{ old('cuenta_beneficiario') }}" required maxlength="30">
            </div>
            <div class="col-md-6">
              <label class="form-label">CLABE (18 dígitos) *</label>
              <input type="text" name="clabe_beneficiario" class="form-control @error('clabe_beneficiario') is-invalid @enderror" value="{{ old('clabe_beneficiario') }}" required maxlength="18" minlength="18" pattern="\d{18}">
              @error('clabe_beneficiario')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">RFC Beneficiario *</label>
              <input type="text" name="rfc_beneficiario" class="form-control" value="{{ old('rfc_beneficiario') }}" required maxlength="13" style="text-transform:uppercase;">
            </div>
            <div class="col-md-6">
              <label class="form-label">Fecha de Transferencia *</label>
              <input type="date" name="fecha_transferencia" class="form-control" value="{{ old('fecha_transferencia', now()->format('Y-m-d')) }}" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Importe *</label>
              <div class="input-group"><span class="input-group-text">$</span>
                <input type="number" name="monto_transferencia" class="form-control" value="{{ old('monto_transferencia') }}" step="0.01" min="0.01" required>
              </div>
            </div>
            <div class="col-md-4">
              <label class="form-label">IVA</label>
              <div class="input-group"><span class="input-group-text">$</span>
                <input type="number" name="monto_iva" class="form-control" value="{{ old('monto_iva', 0) }}" step="0.01" min="0">
              </div>
            </div>
            <div class="col-md-4">
              <label class="form-label">Comisión</label>
              <div class="input-group"><span class="input-group-text">$</span>
                <input type="number" name="monto_comision" class="form-control" value="{{ old('monto_comision', 0) }}" step="0.01" min="0">
              </div>
            </div>
            <div class="col-md-6">
              <label class="form-label">Referencia</label>
              <input type="text" name="referencia" class="form-control" value="{{ old('referencia') }}" maxlength="100">
            </div>
            <div class="col-md-6">
              <label class="form-label">Concepto de Pago *</label>
              <input type="text" name="concepto_pago" class="form-control" value="{{ old('concepto_pago') }}" required maxlength="255">
            </div>
          </div>
        </div>
      </div>

      {{-- Validación fiscal --}}
      <div class="content-card mb-3">
        <div class="card-header-custom"><h5><i class="fas fa-file-invoice me-2 text-muted"></i>Validación Fiscal</h5></div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6">
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="factura_validada" id="facturaVal" value="1" {{ old('factura_validada') ? 'checked' : '' }}>
                <label class="form-check-label" for="facturaVal">Factura fiscal verificada (requisitos fiscales)</label>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="cumple_fiscal" id="cumpleFiscal" value="1" {{ old('cumple_fiscal') ? 'checked' : '' }}>
                <label class="form-check-label" for="cumpleFiscal">Cumple requisitos de SAACG.net</label>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      {{-- Panel expediente --}}
      <div class="content-card mb-3">
        <div class="card-header-custom"><h6><i class="fas fa-clipboard-check me-2 text-muted"></i>Expediente Requerido</h6></div>
        <div class="card-body">
          <div class="expediente-status mb-2"><i class="fas fa-circle-question text-muted me-2"></i>Requisición aprobada</div>
          <div class="expediente-status mb-2"><i class="fas fa-circle-question text-muted me-2"></i>Orden de compra autorizada</div>
          <div class="expediente-status mb-2"><i class="fas fa-circle-question text-muted me-2"></i>Contra-recibo emitido</div>
          <div class="expediente-status"><i class="fas fa-circle-question text-muted me-2"></i>Factura fiscal validada</div>
          <hr>
          <p class="text-muted small mb-0">Todos los documentos deben estar completos para ejecutar la transferencia.</p>
        </div>
      </div>

      <div class="d-grid gap-2">
        <button type="submit" class="btn btn-primary-mk btn-lg"><i class="fas fa-save me-2"></i>Registrar Transferencia</button>
        <a href="{{ route('ADM.TransferenciasBancarias.index') }}" class="btn btn-outline-secondary">Cancelar</a>
      </div>
    </div>
  </div>
</form>
@endsection
