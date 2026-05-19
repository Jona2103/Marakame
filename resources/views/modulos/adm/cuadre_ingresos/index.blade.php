@extends('layouts.clinical')
@section('title', 'Verificación de Cuadre')
@section('page-title', 'Verificación de Cuadre de Ingresos')

@section('content')
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Verificación de Cuadre</h1>
      <p class="text-muted mb-0">Conciliación de recibos en ventanilla vs. depósitos bancarios</p>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('ADM.CuadreIngresos.pdf', request()->query()) }}" target="_blank" class="btn btn-outline-secondary">
        <i class="fas fa-file-pdf me-2"></i>PDF
      </a>
      <a href="{{ route('ADM.CuadreIngresos.excel', request()->query()) }}" class="btn btn-primary-mk">
        <i class="fas fa-file-excel me-2"></i>Excel
      </a>
    </div>
  </div>
</div>

{{-- Filtros --}}
<div class="content-card mb-4">
  <div class="card-body p-4">
    <form method="GET" action="{{ route('ADM.CuadreIngresos.index') }}" class="row g-3 align-items-end">
      <div class="col-md-3">
        <label class="form-label fw-bold text-uppercase" style="font-size:10px;letter-spacing:1px;">Fecha inicio</label>
        <input type="date" name="fecha_inicio" class="form-control" value="{{ request('fecha_inicio') }}">
      </div>
      <div class="col-md-3">
        <label class="form-label fw-bold text-uppercase" style="font-size:10px;letter-spacing:1px;">Fecha fin</label>
        <input type="date" name="fecha_fin" class="form-control" value="{{ request('fecha_fin') }}">
      </div>
      <div class="col-md-2">
        <button type="submit" class="btn btn-primary-mk w-100">
          <i class="fas fa-sync me-2"></i>Verificar
        </button>
      </div>
      @if(isset($totalRegistros) && $totalRegistros > 0)
      <div class="col-md-4">
        <div class="d-flex align-items-center gap-3 rounded-3 border-2 px-4 py-2 {{ $descuadrado ? 'border-danger bg-danger bg-opacity-10' : 'border-success bg-success bg-opacity-10' }}"
             style="border-style:solid;">
          <i class="fas {{ $descuadrado ? 'fa-exclamation-triangle text-danger' : 'fa-check-circle text-success' }} fa-lg"></i>
          <div>
            <p class="text-uppercase fw-bold mb-0" style="font-size:9px;letter-spacing:1px;">Estatus Global</p>
            <p class="fw-bold mb-0 {{ $descuadrado ? 'text-danger' : 'text-success' }}">{{ $descuadrado ? 'Descuadrado' : 'Cuadrado' }}</p>
          </div>
        </div>
      </div>
      @endif
    </form>
  </div>
</div>

{{-- KPIs --}}
<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="content-card">
      <div class="card-body p-4">
        <p class="text-uppercase fw-bold text-muted mb-2" style="font-size:10px;letter-spacing:1px;">Total Recibos</p>
        <h3 class="fw-bold mb-1">{{ $totalRecibos ?? '$0.00' }}</h3>
        <p class="text-muted mb-0" style="font-size:11px;"><i class="fas fa-minus me-1"></i>Monto total facturado en ventanilla</p>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="content-card">
      <div class="card-body p-4">
        <p class="text-uppercase fw-bold text-muted mb-2" style="font-size:10px;letter-spacing:1px;">Total Depósitos</p>
        <h3 class="fw-bold mb-1">{{ $totalDepositos ?? '$0.00' }}</h3>
        <p class="text-muted mb-0" style="font-size:11px;"><i class="fas fa-minus me-1"></i>Monto confirmado en estado de cuenta</p>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="content-card {{ ($descuadrado ?? false) ? '' : '' }}" style="border:2px solid {{ ($descuadrado ?? false) ? '#ef4444' : 'var(--mk-primary)' }}">
      <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-start mb-2">
          <p class="text-uppercase fw-bold text-muted mb-0" style="font-size:10px;letter-spacing:1px;">Diferencia</p>
          @if($descuadrado ?? false)
            <span class="badge bg-danger">Diferencia Detectada</span>
          @else
            <span class="badge bg-success">Sin Diferencia</span>
          @endif
        </div>
        <h3 class="fw-bold mb-1 {{ ($descuadrado ?? false) ? 'text-danger' : '' }}" style="{{ !($descuadrado ?? false) ? 'color:var(--mk-primary)' : '' }}">
          {{ $diferencia ?? '$0.00' }}
        </h3>
        @if($descuadrado ?? false)
          <p class="text-danger fw-bold mb-0" style="font-size:11px;"><i class="fas fa-shield-alt me-1"></i>Acción requerida: Conciliar pendientes</p>
        @else
          <p class="mb-0" style="font-size:11px;color:var(--mk-primary);"><i class="fas fa-check-circle me-1"></i>Todos los recibos conciliados</p>
        @endif
      </div>
    </div>
  </div>
</div>

{{-- Tabla conciliación --}}
<div class="content-card">
  <div class="card-body p-0">
    <div class="d-flex justify-content-between align-items-center px-4 py-3 border-bottom">
      <div class="d-flex align-items-center gap-2">
        <i class="fas fa-file-alt" style="color:var(--mk-primary);"></i>
        <h5 class="fw-bold mb-0">Detalle de Conciliación</h5>
      </div>
      <span class="text-muted" style="font-size:12px;">{{ $totalRegistros ?? 0 }} registros en el periodo</span>
    </div>

    <div class="table-container">
      <table class="table mk-table mb-0">
        <thead>
          <tr>
            <th>Folio Recibo</th>
            <th>Fecha</th>
            <th>Paciente</th>
            <th>Monto Recibo</th>
            <th>Ref. Depósito</th>
            <th>Monto Depósito</th>
            <th>Diferencia</th>
            <th>Estatus</th>
          </tr>
        </thead>
        <tbody>
          @forelse($registros ?? [] as $r)
          @php
            $estatusColor = ['CONCILIADO'=>'badge-active','PENDIENTE'=>'badge-inactive','EN_REVISION'=>'badge-pending'];
            $diffVal = (float)($r->diferencia_val ?? 0);
          @endphp
          <tr>
            <td><span class="cell-folio">{{ $r->folio ?? '—' }}</span></td>
            <td>{{ $r->fecha ?? '—' }}</td>
            <td>{{ $r->paciente ?? '—' }}</td>
            <td><strong>{{ $r->monto_recibo ?? '—' }}</strong></td>
            <td>
              @if(!empty($r->ref_deposito))
                <span class="font-monospace">{{ $r->ref_deposito }}</span>
              @else
                <em class="text-danger">Pendiente…</em>
              @endif
            </td>
            <td><strong>{{ $r->monto_deposito ?? '—' }}</strong></td>
            <td class="{{ $diffVal < 0 ? 'text-danger fw-bold' : ($diffVal > 0 ? 'fw-bold' : 'text-muted') }}"
                style="{{ $diffVal > 0 ? 'color:var(--mk-primary)' : '' }}">
              {{ $r->diferencia ?? '$0.00' }}
            </td>
            <td>
              <span class="badge badge-status {{ $estatusColor[$r->estatus ?? ''] ?? 'badge-pending' }}">
                {{ str_replace('_', ' ', $r->estatus ?? '—') }}
              </span>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="8" class="text-center py-5 text-muted">
              <i class="fas fa-file-alt fa-2x mb-2 d-block opacity-25"></i>
              No hay recibos en el periodo seleccionado.
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

@if(isset($registros) && method_exists($registros, 'links'))
<div class="d-flex justify-content-center mt-4">{{ $registros->links() }}</div>
@endif
@endsection
