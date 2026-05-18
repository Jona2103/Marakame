@extends('layouts.clinical')
@section('title', 'Facturas Globales')
@section('page-title', 'Factura Global Mensual')

@section('content')
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Factura Global Mensual</h1>
      <nav aria-label="breadcrumb"><ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
        <li class="breadcrumb-item active">Facturas Globales</li>
      </ol></nav>
    </div>
    @canWrite
    <a href="{{ route('ADM.FacturasGlobales.create') }}" class="btn btn-primary-mk"><i class="fas fa-plus me-2"></i>Generar Factura</a>
    @endcanWrite
  </div>
</div>

<div class="content-card">
  <div class="card-body p-0">
    <div class="table-container">
      <table class="table mk-table mb-0">
        <thead><tr><th>Folio</th><th>Período</th><th>Recibos</th><th>Monto Total</th><th>CFDI</th><th>Estado</th><th>Fecha</th><th style="width:70px;text-align:center;">Acciones</th></tr></thead>
        <tbody>
          @forelse($facturas as $f)
          <tr>
            <td><span class="cell-folio">{{ $f->folio_factura }}</span></td>
            <td>{{ $f->nombre_mes }} {{ $f->anio_cubierto }}</td>
            <td>{{ $f->cantidad_recibos }}</td>
            <td><strong>${{ number_format((float)$f->monto_total, 2) }}</strong></td>
            <td>{{ $f->uuid_cfdi ? '<span class="badge bg-success">Con CFDI</span>' : '<span class="badge bg-secondary">Sin CFDI</span>' }}</td>
            <td><span class="badge badge-status {{ $f->estatus === 'emitida' ? 'badge-active' : 'badge-pending' }}">{{ ucfirst($f->estatus) }}</span></td>
            <td>{{ $f->fecha_emision->format('d/m/Y') }}</td>
            <td>
              <div class="act-row">
                <a href="{{ route('ADM.FacturasGlobales.show', $f) }}" class="act-btn" title="Ver detalle"><i class="fas fa-eye"></i></a>
              </div>
            </td>
          </tr>
          @empty
          <tr><td colspan="8" class="text-center py-4 text-muted">Sin facturas globales generadas.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
<div class="d-flex justify-content-center mt-4">{{ $facturas->links() }}</div>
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
  .act-btn:hover { border-color: var(--mk-primary); color: var(--mk-primary); background: rgba(139,26,43,.05); }
  .cell-folio { font-size: 13px; font-weight: 700; color: var(--mk-primary); letter-spacing: .3px; }
</style>
@endpush
