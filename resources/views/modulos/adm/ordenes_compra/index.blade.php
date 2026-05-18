@extends('layouts.clinical')
@section('title', 'Órdenes de Compra')
@section('page-title', 'Órdenes de Compra')

@section('content')
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Órdenes de Compra</h1>
    </div>
    @canWrite
    <a href="{{ route('ADM.OrdenesCompra.create') }}" class="btn btn-primary-mk"><i class="fas fa-plus me-2"></i>Nueva Orden</a>
    @endcanWrite
  </div>
</div>

<div class="content-card">
  <div class="card-body p-0">
    <div class="table-container">
      <table class="table mk-table mb-0">
        <thead><tr><th>Folio</th><th>Proveedor</th><th>Requisición</th><th>Monto</th><th>Tipo</th><th>Cotizaciones</th><th>Estado</th><th style="width:70px;text-align:center;">Acciones</th></tr></thead>
        <tbody>
          @forelse($ordenes as $o)
          @php
            $colores = ['borrador'=>'badge-pending','pendiente_cotizaciones'=>'badge-pending','cotizada'=>'badge-pending','autorizada'=>'badge-active','completada'=>'badge-active','cancelada'=>'badge-inactive'];
            $etiquetas = ['borrador'=>'Borrador','pendiente_cotizaciones'=>'Pend. Cotiz.','cotizada'=>'Cotizada','autorizada'=>'Autorizada','completada'=>'Completada','cancelada'=>'Cancelada'];
          @endphp
          <tr>
            <td><span class="cell-folio">{{ $o->folio_orden }}</span></td>
            <td>{{ $o->proveedor_nombre }}</td>
            <td>
              @if($o->requisicion_id)
                <a href="{{ route('Requisiciones.show', $o->requisicion_id) }}" style="color:var(--mk-primary);text-decoration:none;">
                  {{ $o->requisicion->folio_requisicion ?? $o->requisicion_id }}
                </a>
              @else
                <span class="text-muted">—</span>
              @endif
            </td>
            <td><strong>${{ number_format((float)$o->monto_total, 2) }}</strong></td>
            <td>@if($o->es_compra_mayor)<span class="badge bg-warning text-dark"><i class="fas fa-exclamation-triangle me-1"></i>Mayor</span>@else<span class="badge bg-secondary">Ordinaria</span>@endif</td>
            <td class="text-center">{{ $o->cotizaciones_count ?? 0 }}/{{ $o->es_compra_mayor ? '3' : '—' }}</td>
            <td><span class="badge badge-status {{ $colores[$o->estatus] ?? 'badge-pending' }}">{{ $etiquetas[$o->estatus] ?? $o->estatus }}</span></td>
            <td>
              <div class="act-row">
                <a href="{{ route('ADM.OrdenesCompra.show', $o) }}" class="act-btn" title="Ver detalle"><i class="fas fa-eye"></i></a>
              </div>
            </td>
          </tr>
          @empty
          <tr><td colspan="8" class="text-center py-4 text-muted">Sin órdenes de compra.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
<div class="d-flex justify-content-center mt-4">{{ $ordenes->links() }}</div>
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
