@extends('layouts.clinical')
@section('title', 'Editar Recibo')
@section('page-title', 'Editar Recibo')

@section('content')
<div class="page-header">
  <div>
    <h1>Editar {{ $receipt->receipt_folio }}</h1>
    <nav aria-label="breadcrumb"><ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('ADM.Recibos.index') }}">Recibos</a></li>
      <li class="breadcrumb-item"><a href="{{ route('ADM.Recibos.show', $receipt) }}">{{ $receipt->receipt_folio }}</a></li>
      <li class="breadcrumb-item active">Editar</li>
    </ol></nav>
  </div>
</div>

<form method="POST" action="{{ route('ADM.Recibos.update', $receipt) }}" class="mk-form">
  @csrf @method('PUT')
  <div class="row g-3">
    <div class="col-lg-8">
      <div class="content-card mb-3">
        <div class="card-header-custom"><h5>Datos del Pagador</h5></div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Nombre del Pagador</label>
              <input type="text" name="nombre_pagador" class="form-control" value="{{ old('nombre_pagador', $receipt->nombre_pagador) }}">
            </div>
            <div class="col-md-6">
              <label class="form-label">Dirección</label>
              <input type="text" name="direccion_pagador" class="form-control" value="{{ old('direccion_pagador', $receipt->direccion_pagador) }}">
            </div>
            <div class="col-md-3"><label class="form-label">C.P.</label>
              <input type="text" name="cp_pagador" class="form-control" value="{{ old('cp_pagador', $receipt->cp_pagador) }}" maxlength="5">
            </div>
            <div class="col-md-4"><label class="form-label">RFC</label>
              <input type="text" name="rfc_pagador" class="form-control" value="{{ old('rfc_pagador', $receipt->rfc_pagador) }}" maxlength="13" style="text-transform:uppercase;">
            </div>
            <div class="col-md-5"><label class="form-label">Teléfono</label>
              <input type="tel" name="telefono_pagador" class="form-control only-digits"
                value="{{ old('telefono_pagador', $receipt->telefono_pagador) }}"
                pattern="[0-9]{10}" maxlength="10" inputmode="numeric"
                title="Debe contener exactamente 10 dígitos numéricos"
                placeholder="10 dígitos"
                oninput="this.value = this.value.replace(/\D/g, '').slice(0, 10);">
            </div>
          </div>
        </div>
      </div>

      <div class="content-card mb-3">
        <div class="card-header-custom"><h5>Importe y Estado</h5></div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label">Total *</label>
              <div class="input-group">
                <span class="input-group-text">$</span>
                <input type="number" name="amount" class="form-control" value="{{ old('amount', $receipt->amount) }}" step="0.01" min="0.01" required>
              </div>
            </div>
            <div class="col-md-4">
              <label class="form-label">Monto Tratamiento</label>
              <div class="input-group"><span class="input-group-text">$</span>
                <input type="number" name="monto_tratamiento" class="form-control" value="{{ old('monto_tratamiento', $receipt->monto_tratamiento) }}" step="0.01" min="0">
              </div>
            </div>
            <div class="col-md-4">
              <label class="form-label">Monto Prog. Familiar</label>
              <div class="input-group"><span class="input-group-text">$</span>
                <input type="number" name="monto_programa_familiar" class="form-control" value="{{ old('monto_programa_familiar', $receipt->monto_programa_familiar) }}" step="0.01" min="0">
              </div>
            </div>
            <div class="col-12">
              <label class="form-label">Concepto *</label>
              <input type="text" name="concept" class="form-control" value="{{ old('concept', $receipt->concept) }}" required>
            </div>
            <div class="col-12">
              <label class="form-label">Importe con Letra</label>
              <input type="text" name="importe_con_letra" class="form-control" value="{{ old('importe_con_letra', $receipt->importe_con_letra) }}">
            </div>
            <div class="col-md-4">
              <label class="form-label">Tipo de Pago</label>
              <select name="tipo_pago" class="form-select">
                @foreach(['tratamiento'=>'Tratamiento','programa_familiar'=>'Prog. Familiar','ambos'=>'Ambos'] as $v=>$l)
                  <option value="{{ $v }}" {{ old('tipo_pago', $receipt->tipo_pago) === $v ? 'selected' : '' }}>{{ $l }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">Método de Pago *</label>
              <input type="hidden" name="payment_method" value="transfer">
              <input type="text" class="form-control" value="Transferencia bancaria" disabled>
            </div>
            <div class="col-md-4">
              <label class="form-label">Estado *</label>
              <select name="status" class="form-select" required>
                @foreach(['pending'=>'Pendiente','paid'=>'Pagado','cancelled'=>'Cancelado','refunded'=>'Devuelto'] as $v=>$l)
                  <option value="{{ $v }}" {{ old('status', $receipt->status) === $v ? 'selected' : '' }}>{{ $l }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">Fecha de Pago</label>
              <input type="date" name="payment_date" class="form-control" value="{{ old('payment_date', $receipt->payment_date?->format('Y-m-d')) }}">
            </div>
            <div class="col-md-4">
              <label class="form-label">Fecha Depósito Banco</label>
              <input type="date" name="fecha_deposito_banco" class="form-control" value="{{ old('fecha_deposito_banco', $receipt->fecha_deposito_banco?->format('Y-m-d')) }}">
            </div>
            <div class="col-md-4">
              <label class="form-label">Referencia Depósito</label>
              <input type="text" name="referencia_deposito_banco" class="form-control" value="{{ old('referencia_deposito_banco', $receipt->referencia_deposito_banco) }}">
            </div>
            <div class="col-md-6">
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="firma_pagador" id="firmaPagador" value="1" {{ $receipt->firma_pagador ? 'checked' : '' }}>
                <label class="form-check-label" for="firmaPagador">El pagador firmó</label>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="firma_receptor" id="firmaReceptor" value="1" {{ $receipt->firma_receptor ? 'checked' : '' }}>
                <label class="form-check-label" for="firmaReceptor">Receptor firmó</label>
              </div>
            </div>
            <div class="col-12">
              <label class="form-label">Notas</label>
              <textarea name="notes" class="form-control" rows="2">{{ old('notes', $receipt->notes) }}</textarea>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="content-card mb-3">
        <div class="card-body">
          <p class="text-muted small">Folio: <strong>{{ $receipt->receipt_folio }}</strong></p>
          <p class="text-muted small">Creado: <strong>{{ $receipt->created_at->format('d/m/Y') }}</strong></p>
        </div>
      </div>
      <div class="d-grid gap-2">
        <button type="submit" class="btn btn-primary-mk btn-lg"><i class="fas fa-save me-2"></i>Guardar Cambios</button>
        <a href="{{ route('ADM.Recibos.show', $receipt) }}" class="btn btn-outline-secondary">Cancelar</a>
      </div>
    </div>
  </div>
</form>
@endsection
