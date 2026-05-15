@extends('layouts.clinical')
@section('title', 'Recepciones de Almacén')
@section('page-title', 'Recepciones de Almacén')

@section('content')
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Recepciones de Almacén</h1>
      <p class="text-muted small mb-0"><i class="fas fa-clock me-1"></i>Recepción: jueves 9:00–14:00 hrs.</p>
    </div>
    @canWrite
    <a href="{{ route('ADM.RecepcionesAlmacen.create') }}" class="btn btn-primary-mk"><i class="fas fa-plus me-2"></i>Nueva Recepción</a>
    @endcanWrite
  </div>
</div>

<div class="content-card">
  <div class="card-body p-0">
    <div class="table-container">
      <table class="table mk-table mb-0">
        <thead><tr><th>Folio</th><th>Contra-Recibo</th><th>Proveedor</th><th>Orden Compra</th><th>Factura</th><th>Monto</th><th>Fecha Recep.</th><th>Fecha Pago</th><th>Estado</th><th style="width:70px;text-align:center;">Acciones</th></tr></thead>
        <tbody>
          @forelse($recepciones as $r)
          @php
            $colores = ['pendiente'=>'badge-pending','aceptada'=>'badge-active','rechazada'=>'badge-inactive','parcial'=>'badge-pending'];
            $etiquetas = ['pendiente'=>'Pendiente','aceptada'=>'Aceptada','rechazada'=>'Rechazada','parcial'=>'Parcial'];
          @endphp
          <tr>
            <td><span class="cell-folio">{{ $r->folio_recepcion }}</span></td>
            <td>{{ $r->folio_contra_recibo ?? '—' }}</td>
            <td>{{ $r->proveedor_nombre }}</td>
            <td>{{ $r->ordenCompra->folio_orden ?? '—' }}</td>
            <td>{{ $r->numero_factura_proveedor }}</td>
            <td>${{ number_format((float)$r->monto_factura, 2) }}</td>
            <td>{{ $r->fecha_recepcion->format('d/m/Y') }}</td>
            <td>{{ $r->fecha_pago_programada->format('d/m/Y') }}</td>
            <td><span class="badge badge-status {{ $colores[$r->estatus] ?? 'badge-pending' }}">{{ $etiquetas[$r->estatus] ?? $r->estatus }}</span></td>
            <td>
              <div class="act-row">
                <a href="{{ route('ADM.RecepcionesAlmacen.show', $r) }}" class="act-btn" title="Ver detalle"><i class="fas fa-eye"></i></a>
              </div>
            </td>
          </tr>
          @empty
          <tr><td colspan="10" class="text-center py-4 text-muted">Sin recepciones registradas.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
<div class="d-flex justify-content-center mt-4">{{ $recepciones->links() }}</div>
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
