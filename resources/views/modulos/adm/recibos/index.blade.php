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
    <a href="{{ route('ADM.Recibos.create') }}" class="btn btn-primary-mk"><i class="fas fa-plus me-2"></i>Nuevo Recibo</a>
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
        <thead><tr><th>Folio</th><th>Paciente</th><th>Concepto</th><th>Monto</th><th>Método</th><th>Estado</th><th>Fecha Pago</th><th class="text-end">Acciones</th></tr></thead>
        <tbody>
          @forelse($receipts as $r)
          <tr>
            <td><strong style="color:var(--mk-primary);">{{ $r->receipt_folio }}</strong></td>
            <td>{{ $r->patient->full_name }}</td>
            <td>{{ $r->concept }}</td>
            <td><strong>{{ $r->formatted_amount }}</strong></td>
            <td>{{ ucfirst($r->payment_method) }}</td>
            <td><span class="badge badge-status {{ $r->status === 'paid' ? 'badge-active' : 'badge-pending' }}">{{ $r->status === 'paid' ? 'Pagado' : 'Pendiente' }}</span></td>
            <td>{{ $r->payment_date?->format('d/m/Y') ?? '—' }}</td>
            <td class="text-end">
              <a href="{{ route('ADM.Recibos.show', $r) }}" class="btn btn-sm btn-outline-mk"><i class="fas fa-eye"></i></a>
              <a href="{{ route('ADM.Recibos.edit', $r) }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-pen"></i></a>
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
