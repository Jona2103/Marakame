@extends('layouts.clinical')
@section('title', 'Conciliación Bancaria')
@section('page-title', 'Conciliación Bancaria')

@section('content')
<div class="page-header">
  <div>
    <h1>Conciliación Bancaria</h1>
    <nav aria-label="breadcrumb"><ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
      <li class="breadcrumb-item active">Conciliación</li>
    </ol></nav>
  </div>
</div>

<!-- Cajas de alerta removidas para usar Toasts globales -->

{{-- Selector de período --}}
<div class="content-card mb-3">
  <div class="card-body">
    <form method="GET" class="row g-2 align-items-end">
      <div class="col-auto">
        <label class="form-label small">Mes</label>
        <select name="mes" class="form-select form-select-sm">
          @foreach(range(1,12) as $m)
            <option value="{{ $m }}" {{ $mes == $m ? 'selected' : '' }}>
              {{ \Carbon\Carbon::create(null, $m)->translatedFormat('F') }}
            </option>
          @endforeach
        </select>
      </div>
      <div class="col-auto">
        <label class="form-label small">Año</label>
        <select name="anio" class="form-select form-select-sm">
          @foreach(range(now()->year, now()->year - 2) as $a)
            <option value="{{ $a }}" {{ $anio == $a ? 'selected' : '' }}>{{ $a }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-auto">
        <button type="submit" class="btn btn-outline-mk btn-sm">Ver período</button>
      </div>
    </form>
  </div>
</div>

{{-- KPIs --}}
<div class="row g-3 mb-3">
  <div class="col-md-3">
    <div class="kpi-card">
      <div class="kpi-icon icon-success"><i class="fas fa-arrow-down"></i></div>
      <div class="kpi-value">${{ number_format($totalDepositos, 2) }}</div>
      <div class="kpi-label">Depósitos Banco</div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="kpi-card">
      <div class="kpi-icon icon-primary"><i class="fas fa-receipt"></i></div>
      <div class="kpi-value">${{ number_format($totalRecibos, 2) }}</div>
      <div class="kpi-label">Recibos del Período</div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="kpi-card">
      <div class="kpi-icon icon-danger"><i class="fas fa-arrow-up"></i></div>
      <div class="kpi-value">${{ number_format($totalTransferencias, 2) }}</div>
      <div class="kpi-label">Transferencias Ejecutadas</div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="kpi-card" style="{{ abs($diferenciaIngresos) > 0 ? 'border-left:4px solid var(--mk-danger);' : 'border-left:4px solid var(--mk-success);' }}">
      <div class="kpi-icon {{ abs($diferenciaIngresos) > 0 ? 'icon-danger' : 'icon-success' }}"><i class="fas fa-balance-scale"></i></div>
      <div class="kpi-value {{ abs($diferenciaIngresos) > 0 ? 'text-danger' : 'text-success' }}">${{ number_format(abs($diferenciaIngresos), 2) }}</div>
      <div class="kpi-label">Diferencia Ingresos {{ $diferenciaIngresos > 0 ? '(banco > recibos)' : ($diferenciaIngresos < 0 ? '(recibos > banco)' : '') }}</div>
    </div>
  </div>
</div>

{{-- ── SECCIÓN INGRESOS ────────────────────────────────────────────── --}}
<h5 class="text-muted mb-2"><i class="fas fa-arrow-circle-down me-2 text-success"></i>Ingresos — Depósitos vs Recibos</h5>
<div class="row g-3 mb-4">
  {{-- Movimientos bancarios (depósitos, comisiones, otros) --}}
  <div class="col-lg-7">
    <div class="content-card mb-3">
      <div class="card-header-custom d-flex justify-content-between align-items-center">
        <h5><i class="fas fa-university me-2 text-muted"></i>Movimientos Bancarios</h5>
        @canWrite
        <button class="btn btn-outline-mk btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#formMovimiento">
          <i class="fas fa-plus me-1"></i>Agregar
        </button>
        @endcanWrite
      </div>

      {{-- Formulario — solo depósito, comisión u otro. Los retiros de proveedores se registran como TransferenciaBancaria. --}}
      @canWrite
      <div class="collapse" id="formMovimiento">
        <div class="card-body border-bottom">
          <form method="POST" action="{{ route('ADM.Conciliacion.storeMovimiento') }}" class="row g-2">
            @csrf
            <div class="col-md-4">
              <label class="form-label small">Fecha *</label>
              <input type="date" name="fecha_movimiento" class="form-control form-control-sm"
                     value="{{ now()->format('Y-m-d') }}" required>
            </div>
            <div class="col-md-4">
              <label class="form-label small">Tipo *</label>
              <select name="tipo" class="form-select form-select-sm" required>
                <option value="deposito">Depósito</option>
                <option value="comision">Comisión bancaria</option>
                <option value="otro">Otro</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label small">Monto *</label>
              <div class="input-group input-group-sm">
                <span class="input-group-text">$</span>
                <input type="number" name="monto" class="form-control" step="0.01" min="0.01" required>
              </div>
            </div>
            <div class="col-md-6">
              <label class="form-label small">Descripción *</label>
              <input type="text" name="descripcion" class="form-control form-control-sm" required placeholder="Ej: Depósito efectivo recibos semana">
            </div>
            <div class="col-md-3">
              <label class="form-label small">Referencia</label>
              <input type="text" name="referencia" class="form-control form-control-sm">
            </div>
            <div class="col-md-3 d-flex align-items-end">
              <button type="submit" class="btn btn-primary-mk btn-sm w-100"><i class="fas fa-save me-1"></i>Guardar</button>
            </div>
          </form>
        </div>
      </div>
      @endcanWrite

      <div class="card-body p-0">
        <table class="table mk-table mb-0" style="font-size:12px;">
          <thead><tr><th>Fecha</th><th>Descripción</th><th>Ref.</th><th class="text-end">Monto</th><th>Recibo</th><th></th></tr></thead>
          <tbody>
            @forelse($movimientos as $mov)
            <tr class="{{ $mov->conciliado ? '' : 'table-warning' }}">
              <td>{{ $mov->fecha_movimiento->format('d/m/Y') }}</td>
              <td>
                <span class="badge bg-{{ $mov->tipo === 'deposito' ? 'success' : 'secondary' }} me-1">
                  {{ ucfirst($mov->tipo) }}
                </span>
                {{ $mov->descripcion }}
              </td>
              <td class="text-muted">{{ $mov->referencia ?? '—' }}</td>
              <td class="text-end">${{ number_format((float)$mov->monto, 2) }}</td>
              <td>
                @if($mov->conciliado && $mov->receipt)
                  <a href="{{ route('ADM.Recibos.show', $mov->receipt) }}" class="text-success small">
                    <i class="fas fa-check me-1"></i>{{ $mov->receipt->receipt_folio }}
                  </a>
                @elseif($mov->tipo === 'deposito')
                  @canWrite
                  <form method="POST" action="{{ route('ADM.Conciliacion.match', $mov) }}" class="d-flex gap-1">
                    @csrf
                    <select name="receipt_id" class="form-select form-select-sm" style="min-width:150px;" required>
                      <option value="">Vincular recibo...</option>
                      @foreach($recibosNoConciliados as $r)
                        <option value="{{ $r->id }}">{{ $r->receipt_folio }} · ${{ number_format((float)$r->amount, 2) }}</option>
                      @endforeach
                    </select>
                    <button type="submit" class="btn btn-success btn-sm"><i class="fas fa-link"></i></button>
                  </form>
                  @endcanWrite
                @else
                  <span class="text-muted small">—</span>
                @endif
              </td>
              <td>
                @canWrite
                @if($mov->conciliado)
                  <form method="POST" action="{{ route('ADM.Conciliacion.unmatch', $mov) }}"
                        onsubmit="event.preventDefault(); window.doubleConfirmForm(this, '¿Está seguro de deshacer la conciliación de este movimiento con el recibo?', 'Deshacer Conciliación');">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn btn-outline-secondary btn-sm" title="Deshacer"><i class="fas fa-unlink"></i></button>
                  </form>
                @else
                  <form method="POST" action="{{ route('ADM.Conciliacion.destroyMovimiento', $mov) }}"
                        onsubmit="event.preventDefault(); window.doubleConfirmForm(this, '¿Está seguro de eliminar de forma permanente este movimiento bancario?', 'Eliminar Movimiento Bancario');">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm"><i class="fas fa-trash"></i></button>
                  </form>
                @endif
              @endcanWrite
              </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center py-3 text-muted">Sin movimientos registrados para este período.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  {{-- Recibos del período --}}
  <div class="col-lg-5">
    <div class="content-card">
      <div class="card-header-custom">
        <h5><i class="fas fa-receipt me-2 text-muted"></i>Recibos con Depósito en el Período</h5>
      </div>
      <div class="card-body p-0">
        <table class="table mk-table mb-0" style="font-size:12px;">
          <thead><tr><th>Recibo</th><th>Paciente</th><th class="text-end">Importe</th><th>Estado</th></tr></thead>
          <tbody>
            @forelse($recibos as $r)
            @php $conciliado = $movimientos->where('receipt_id', $r->id)->first() @endphp
            <tr class="{{ $conciliado ? '' : 'table-warning' }}">
              <td><a href="{{ route('ADM.Recibos.show', $r) }}" style="font-size:11px;">{{ $r->receipt_folio }}</a></td>
              <td style="font-size:11px;">{{ $r->patient?->full_name ?? '—' }}</td>
              <td class="text-end">${{ number_format((float)$r->amount, 2) }}</td>
              <td>
                @if($conciliado)
                  <span class="badge bg-success"><i class="fas fa-check me-1"></i>OK</span>
                @else
                  <span class="badge bg-warning text-dark">Sin mov.</span>
                @endif
              </td>
            </tr>
            @empty
            <tr><td colspan="4" class="text-center py-3 text-muted">Sin recibos con depósito bancario en este período.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      @if($recibosNoConciliados->count() > 0)
      <div class="card-footer">
        <small class="text-warning"><i class="fas fa-exclamation-triangle me-1"></i>
          {{ $recibosNoConciliados->count() }} recibo(s) sin movimiento bancario vinculado.
        </small>
      </div>
      @endif
    </div>
  </div>
</div>

{{-- ── SECCIÓN EGRESOS ─────────────────────────────────────────────── --}}
<h5 class="text-muted mb-2"><i class="fas fa-arrow-circle-up me-2 text-danger"></i>Egresos — Transferencias Bancarias Ejecutadas</h5>
<div class="content-card mb-4">
  <div class="card-body p-0">
    <table class="table mk-table mb-0" style="font-size:12px;">
      <thead>
        <tr>
          <th>Folio</th>
          <th>Fecha</th>
          <th>Beneficiario</th>
          <th>Concepto</th>
          <th>Clave Rastreo</th>
          <th class="text-end">Monto</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        @forelse($transferencias as $t)
        <tr>
          <td><span class="badge bg-light text-dark border">{{ $t->folio_transferencia }}</span></td>
          <td>{{ $t->fecha_transferencia->format('d/m/Y') }}</td>
          <td>{{ $t->razon_social_beneficiario }}</td>
          <td class="text-muted" style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="{{ $t->concepto_pago }}">
            {{ $t->concepto_pago }}
          </td>
          <td class="text-muted">{{ $t->clave_rastreo_banco ?? '—' }}</td>
          <td class="text-end text-danger fw-semibold">${{ number_format((float)$t->monto_transferencia, 2) }}</td>
          <td>
            <a href="{{ route('ADM.TransferenciasBancarias.show', $t) }}" class="btn btn-outline-secondary btn-sm" title="Ver detalle">
              <i class="fas fa-eye"></i>
            </a>
          </td>
        </tr>
        @empty
        <tr><td colspan="7" class="text-center py-3 text-muted">Sin transferencias ejecutadas en este período.</td></tr>
        @endforelse
      </tbody>
      @if($transferencias->count() > 0)
      <tfoot>
        <tr class="table-light fw-semibold">
          <td colspan="5" class="text-end">Total Egresos:</td>
          <td class="text-end text-danger">${{ number_format($totalTransferencias, 2) }}</td>
          <td></td>
        </tr>
      </tfoot>
      @endif
    </table>
  </div>
  <div class="card-footer text-muted small">
    <i class="fas fa-info-circle me-1"></i>
    Los egresos se registran en <a href="{{ route('ADM.TransferenciasBancarias.index') }}">Transferencias Bancarias</a> y se reflejan aquí automáticamente al ejecutarse. No es necesario registrarlos manualmente como movimiento bancario.
  </div>
</div>
@endsection
