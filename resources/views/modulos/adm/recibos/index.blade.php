@extends('layouts.clinical')
@section('title', 'Recibos')
@section('page-title', 'Gestión de Recibos')

@section('content')
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Gestión de Recibos</h1>
      <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li><li class="breadcrumb-item active">Recibos</li></ol></nav>
    </div>
    @canWrite
    <a href="{{ route('ADM.Recibos.create') }}" class="btn btn-primary-mk"><i class="fas fa-plus me-2"></i>Nuevo Recibo</a>
    @endcanWrite
  </div>
</div>

<!-- Finance KPIs -->
<div class="row g-3 mb-4">
  <div class="col-md-6">
    <div class="kpi-card animate-in">
      <div class="kpi-icon icon-success"><i class="fas fa-check-circle"></i></div>
      <div class="kpi-value">${{ number_format($totals['paid'], 0) }}</div>
      <div class="kpi-label">Total Cobrado</div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="kpi-card animate-in animate-delay-1">
      <div class="kpi-icon icon-danger"><i class="fas fa-clock"></i></div>
      <div class="kpi-value">${{ number_format($totals['pending'], 0) }}</div>
      <div class="kpi-label">Pendiente de Cobro</div>
    </div>
  </div>
</div>

<div class="content-card">
  <div class="card-body p-0">
    <div class="table-container">
      <table class="table mk-table mb-0">
        <thead><tr><th>Folio</th><th>Paciente</th><th>Concepto</th><th>Monto</th><th>Método</th><th>Estado</th><th>Fecha Pago</th><th style="width:80px;text-align:center;">Acciones</th></tr></thead>
        <tbody>
          @forelse($receipts as $r)
          <tr>
            <td><span class="cell-folio">{{ $r->receipt_folio }}</span></td>
            <td>{{ $r->patient->full_name }}</td>
            <td>{{ $r->concept }}</td>
            <td><strong>{{ $r->formatted_amount }}</strong></td>
            <td>{{ ucfirst($r->payment_method) }}</td>
            <td><span class="badge badge-status {{ $r->status === 'paid' ? 'badge-active' : 'badge-pending' }}">{{ $r->status === 'paid' ? 'Pagado' : 'Pendiente' }}</span></td>
            <td>{{ $r->payment_date?->format('d/m/Y') ?? '—' }}</td>
            <td>
              <div class="act-row">
                <a href="{{ route('ADM.Recibos.show', $r) }}" class="act-btn" title="Ver recibo"><i class="fas fa-eye"></i></a>
                @canWrite
                <a href="{{ route('ADM.Recibos.edit', $r) }}" class="act-btn ab-edit" title="Editar"><i class="fas fa-pen"></i></a>
                @endcanWrite
              </div>
            </td>
          </tr>
          @empty
          <tr><td colspan="8" class="text-center py-4 text-muted">Sin recibos registrados.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
<div class="d-flex justify-content-center mt-4">{{ $receipts->withQueryString()->links() }}</div>
@endsection

@push('styles')
<style>
  .act-row { display: flex; gap: 4px; opacity: .45; transition: opacity .15s; justify-content: center; }
  tr:hover .act-row { opacity: 1; }
  .act-btn {
    width: 30px; height: 30px; border-radius: 8px; background: transparent;
    border: 1px solid #E2E2E2; display: inline-flex; align-items: center;
    justify-content: center; color: var(--mk-text-secondary); cursor: pointer;
    transition: all .15s; text-decoration: none; font-size: 12px; flex-shrink: 0;
  }
  .act-btn:hover         { border-color: var(--mk-primary); color: var(--mk-primary); background: rgba(139,26,43,.05); }
  .act-btn.ab-edit:hover { border-color: #6c757d; color: #6c757d; background: rgba(108,117,125,.06); }
  .cell-folio { font-size: 13px; font-weight: 700; color: var(--mk-primary); letter-spacing: .3px; }
</style>
@endpush
