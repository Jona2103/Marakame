@extends('layouts.clinical')
@section('title', 'Nuevo Recibo')
@section('page-title', 'Nuevo Recibo de Ingreso')

@section('content')
<div class="page-header">
  <div>
    <h1>Nuevo Recibo de Ingreso</h1>
    <nav aria-label="breadcrumb"><ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
      <li class="breadcrumb-item"><a href="{{ route('ADM.Recibos.index') }}">Recibos</a></li>
      <li class="breadcrumb-item active">Nuevo</li>
    </ol></nav>
  </div>
</div>

<form method="POST" action="{{ route('ADM.Recibos.store') }}" class="mk-form">
  @csrf
  <div class="row g-3">
    <div class="col-lg-8">

      {{-- Sección 1: Datos del Pagador --}}
      <div class="content-card mb-3">
        <div class="card-header-custom"><h5><i class="fas fa-user me-2 text-muted"></i>Datos del Pagador</h5></div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Nombre del Pagador *</label>
              <input type="text" name="nombre_pagador" id="nombrePagador" class="form-control @error('nombre_pagador') is-invalid @enderror" value="{{ old('nombre_pagador') }}" required>
              @error('nombre_pagador')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">Dirección</label>
              <input type="text" name="direccion_pagador" id="direccionPagador" class="form-control" value="{{ old('direccion_pagador') }}">
            </div>
            <div class="col-md-3">
              <label class="form-label">C.P.</label>
              <input type="text" name="cp_pagador" id="cpPagador" class="form-control" value="{{ old('cp_pagador') }}" maxlength="5">
            </div>
            <div class="col-md-4">
              <label class="form-label">RFC</label>
              <input type="text" name="rfc_pagador" class="form-control" value="{{ old('rfc_pagador') }}" maxlength="13" style="text-transform:uppercase;">
            </div>
            <div class="col-md-5">
              <label class="form-label">Teléfono</label>
              <input type="tel" name="telefono_pagador" id="telefonoPagador" class="form-control only-digits"
                value="{{ old('telefono_pagador') }}"
                pattern="[0-9]{10}" maxlength="10" inputmode="numeric"
                title="Debe contener exactamente 10 dígitos numéricos"
                placeholder="10 dígitos"
                oninput="this.value = this.value.replace(/\D/g, '').slice(0, 10);">
            </div>
          </div>
        </div>
      </div>

      {{-- Sección 2: Datos del Paciente --}}
      <div class="content-card mb-3">
        <div class="card-header-custom"><h5><i class="fas fa-hospital-user me-2 text-muted"></i>Datos del Paciente</h5></div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-8">
              <label class="form-label">
                Paciente *
                <span id="socio-badge" class="badge bg-secondary ms-2" style="font-size:.7rem;"></span>
              </label>
              <select name="patient_id" id="patientSelect"
                      class="form-select @error('patient_id') is-invalid @enderror"
                      required>
                <option value="">Seleccionar paciente...</option>
                @foreach($patients as $p)
                  <option value="{{ $p->id }}" data-folio="{{ $p->folio }}"
                          {{ (old('patient_id', $preselectedPatientId ?? '') == $p->id) ? 'selected' : '' }}>
                    {{ $p->full_name }}
                  </option>
                @endforeach
              </select>
              @error('patient_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
              <label class="form-label">Clave del Paciente</label>
              <input type="text" name="clave_paciente" id="clavePaciente"
                     class="form-control" value="{{ old('clave_paciente') }}" maxlength="20">
            </div>
          </div>
        </div>
      </div>

      {{-- Sección 3: Concepto y Desglose --}}
      <div class="content-card mb-3">
        <div class="card-header-custom"><h5><i class="fas fa-file-invoice-dollar me-2 text-muted"></i>Concepto y Desglose</h5></div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Tipo de Pago *</label>
              <select name="tipo_pago" class="form-select @error('tipo_pago') is-invalid @enderror" required>
                <option value="tratamiento" {{ old('tipo_pago') === 'tratamiento' ? 'selected' : '' }}>Tratamiento</option>
                <option value="programa_familiar" {{ old('tipo_pago') === 'programa_familiar' ? 'selected' : '' }}>Programa Familiar</option>
                <option value="ambos" {{ old('tipo_pago') === 'ambos' ? 'selected' : '' }}>Ambos</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Método de Pago *</label>
              <input type="hidden" name="payment_method" value="transfer">
              <input type="text" class="form-control" value="Transferencia bancaria" disabled>
            </div>
            <div class="col-md-4">
              <label class="form-label">Monto Tratamiento</label>
              <div class="input-group">
                <span class="input-group-text">$</span>
                <input type="number" name="monto_tratamiento" id="montoTratamiento"
                       class="form-control" value="{{ old('monto_tratamiento', 0) }}" step="0.01" min="0">
              </div>
            </div>
            <div class="col-md-4">
              <label class="form-label">Monto Programa Familiar</label>
              <div class="input-group">
                <span class="input-group-text">$</span>
                <input type="number" name="monto_programa_familiar" id="montoProgramaFamiliar"
                       class="form-control" value="{{ old('monto_programa_familiar', 0) }}" step="0.01" min="0">
              </div>
            </div>
            <div class="col-md-4">
              <label class="form-label">Total *</label>
              <div class="input-group">
                <span class="input-group-text">$</span>
                <input type="number" name="amount" id="amountTotal"
                       class="form-control @error('amount') is-invalid @enderror"
                       value="{{ old('amount', 0) }}" step="0.01" min="0.01" required>
              </div>
              @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
              <label class="form-label">Concepto *</label>
              <input type="text" name="concept" class="form-control @error('concept') is-invalid @enderror" value="{{ old('concept') }}" required placeholder="Ej: Pago mensualidad tratamiento residencial">
            </div>
            <div class="col-12">
              <label class="form-label">Importe con Letra</label>
              <input type="text" name="importe_con_letra" class="form-control" value="{{ old('importe_con_letra') }}" placeholder="Ej: Cinco mil pesos 00/100 M.N.">
            </div>
            <div class="col-md-4">
              <label class="form-label">Número de Referencia</label>
              <input type="text" name="reference_number" class="form-control" value="{{ old('reference_number') }}">
            </div>
            <div class="col-md-4">
              <label class="form-label">Estado *</label>
              <select name="status" class="form-select" required>
                <option value="paid" {{ old('status') === 'paid' ? 'selected' : '' }}>Pagado</option>
                <option value="pending" {{ old('status') === 'pending' ? 'selected' : '' }}>Pendiente</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">Fecha de Pago</label>
              <input type="date" name="payment_date" class="form-control" value="{{ old('payment_date', now()->format('Y-m-d')) }}">
            </div>
          </div>
        </div>
      </div>

      {{-- Sección 4: Firmas --}}
      <div class="content-card mb-3">
        <div class="card-header-custom"><h5><i class="fas fa-signature me-2 text-muted"></i>Confirmación de Firmas</h5></div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6">
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="firma_pagador" id="firmaPagador" value="1" {{ old('firma_pagador') ? 'checked' : '' }}>
                <label class="form-check-label" for="firmaPagador">El pagador firmó el recibo</label>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="firma_receptor" id="firmaReceptor" value="1" {{ old('firma_receptor') ? 'checked' : '' }}>
                <label class="form-check-label" for="firmaReceptor">Receptor (Rec. Financieros) firmó</label>
              </div>
            </div>
            <div class="col-12">
              <label class="form-label">Notas</label>
              <textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="content-card mb-3">
        <div class="card-header-custom"><h5><i class="fas fa-info-circle me-2 text-muted"></i>Resumen</h5></div>
        <div class="card-body">
          <p class="text-muted small mb-3">El folio se genera automáticamente con formato <strong>REC-{{ now()->year }}-####</strong></p>
          <p class="text-muted small">Fecha de emisión: <strong>{{ now()->format('d/m/Y') }}</strong></p>
          <hr>
          <p class="text-muted small mb-0">Emitido por: <strong>{{ auth()->user()->name }}</strong></p>
        </div>
      </div>
      <div class="d-grid gap-2">
        <button type="submit" class="btn btn-primary-mk btn-lg"><i class="fas fa-save me-2"></i>Generar Recibo</button>
        <a href="{{ route('ADM.Recibos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
      </div>
    </div>
  </div>
</form>

@push('scripts')
<script>
const SOCIO_URL = '{{ route("ADM.Recibos.socioeconomico", "__ID__") }}';

document.getElementById('patientSelect').addEventListener('change', async function () {
  const patientId = this.value;
  const opt       = this.options[this.selectedIndex];

  document.getElementById('clavePaciente').value = opt.dataset.folio || '';

  // Limpiar hint de días al cambiar de paciente
  const diasHint = document.getElementById('dias-tratamiento-hint');
  if (diasHint) diasHint.remove();

  if (!patientId) {
    const badge = document.getElementById('socio-badge');
    badge.textContent = '';
    badge.className   = 'badge bg-secondary ms-2';
    return;
  }

  const badge = document.getElementById('socio-badge');
  badge.textContent = 'Buscando estudio socioeconómico...';
  badge.className   = 'badge bg-secondary ms-2';

  try {
    const res  = await fetch(SOCIO_URL.replace('__ID__', patientId));
    const data = await res.json();

    setIfEmpty('nombrePagador',    data.nombre_pagador);
    setIfEmpty('telefonoPagador',  data.telefono_pagador);
    setIfEmpty('direccionPagador', data.direccion_pagador);
    setIfEmpty('cpPagador',        data.cp_pagador);

    if (data.monto_tratamiento) {
      document.getElementById('montoTratamiento').value = parseFloat(data.monto_tratamiento).toFixed(2);
      calcTotal();

      if (data.dias_tratamiento) {
        const hint = document.createElement('small');
        hint.id        = 'dias-tratamiento-hint';
        hint.className = 'text-muted d-block mt-1';
        hint.textContent = `Período del tratamiento: ${data.dias_tratamiento} días`;
        document.getElementById('montoTratamiento').closest('.col-md-4').appendChild(hint);
      }
    }

    if (data.found) {
      badge.textContent = '✓ Costo del tratamiento cargado del estudio socioeconómico';
      badge.className   = 'badge bg-success ms-2';
    } else {
      badge.textContent = 'Sin estudio socioeconómico — datos de admisión';
      badge.className   = 'badge bg-warning text-dark ms-2';
    }
  } catch (e) {
    badge.textContent = 'No se pudo cargar el estudio';
    badge.className   = 'badge bg-danger ms-2';
  }
});

function setIfEmpty(id, value) {
  const el = document.getElementById(id);
  if (el && value && !el.value) el.value = value;
}

function calcTotal() {
  const t = parseFloat(document.getElementById('montoTratamiento').value) || 0;
  const f = parseFloat(document.getElementById('montoProgramaFamiliar').value) || 0;
  document.getElementById('amountTotal').value = (t + f).toFixed(2);
}
['montoTratamiento', 'montoProgramaFamiliar'].forEach(id => {
  document.getElementById(id).addEventListener('input', calcTotal);
});

// Si hay un paciente pre-seleccionado (ej: viniendo de Admisiones), disparar la carga automáticamente
const preSelected = document.getElementById('patientSelect').value;
if (preSelected) {
  document.getElementById('patientSelect').dispatchEvent(new Event('change'));
}
</script>
@endpush
@endsection
