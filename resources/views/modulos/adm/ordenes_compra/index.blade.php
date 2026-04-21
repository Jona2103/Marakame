@extends('layouts.clinical')
@section('title', 'Órdenes de Compra')
@section('page-title', 'Órdenes de Compra')

@section('content')
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Órdenes de Compra</h1>
    </div>
    <a href="{{ route('ADM.OrdenesCompra.create') }}" class="btn btn-primary-mk"><i class="fas fa-plus me-2"></i>Nueva Orden</a>
  </div>
</div>

<div class="content-card">
  <div class="card-body p-0">
    <div class="table-container">
      <table class="table mk-table mb-0">
        <thead><tr><th>Folio</th><th>Proveedor</th><th>Requisición</th><th>Monto</th><th>Tipo</th><th>Cotizaciones</th><th>Estado</th><th class="text-end">Acciones</th></tr></thead>
        <tbody>
          @forelse($ordenes as $o)
          @php
            $colores = ['borrador'=>'badge-pending','pendiente_cotizaciones'=>'badge-pending','cotizada'=>'badge-pending','autorizada'=>'badge-active','completada'=>'badge-active','cancelada'=>'badge-inactive'];
            $etiquetas = ['borrador'=>'Borrador','pendiente_cotizaciones'=>'Pend. Cotiz.','cotizada'=>'Cotizada','autorizada'=>'Autorizada','completada'=>'Completada','cancelada'=>'Cancelada'];
          @endphp
          <tr>
            <td><strong style="color:var(--mk-primary);">{{ $o->folio_orden }}</strong></td>
            <td>{{ $o->proveedor_nombre }}</td>
            <td><a href="{{ route('ADM.Requisiciones.show', $o->requisicion_id) }}">{{ $o->requisicion->folio_requisicion ?? '—' }}</a></td>
            <td><strong>${{ number_format((float)$o->monto_total, 2) }}</strong></td>
            <td>@if($o->es_compra_mayor)<span class="badge bg-warning text-dark"><i class="fas fa-exclamation-triangle me-1"></i>Mayor</span>@else<span class="badge bg-secondary">Ordinaria</span>@endif</td>
            <td class="text-center">{{ $o->cotizaciones_count ?? 0 }}/{{ $o->es_compra_mayor ? '3' : '—' }}</td>
            <td><span class="badge badge-status {{ $colores[$o->estatus] ?? 'badge-pending' }}">{{ $etiquetas[$o->estatus] ?? $o->estatus }}</span></td>
            <td class="text-end">
              <a href="{{ route('ADM.OrdenesCompra.show', $o) }}" class="btn btn-sm btn-outline-mk"><i class="fas fa-eye"></i></a>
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
