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
    <a href="{{ route('ADM.RecepcionesAlmacen.create') }}" class="btn btn-primary-mk"><i class="fas fa-plus me-2"></i>Nueva Recepción</a>
  </div>
</div>

<div class="content-card">
  <div class="card-body p-0">
    <div class="table-container">
      <table class="table mk-table mb-0">
        <thead><tr><th>Folio</th><th>Contra-Recibo</th><th>Proveedor</th><th>Orden Compra</th><th>Factura</th><th>Monto</th><th>Fecha Recep.</th><th>Fecha Pago</th><th>Estado</th><th class="text-end">Acciones</th></tr></thead>
        <tbody>
          @forelse($recepciones as $r)
          @php
            $colores = ['pendiente'=>'badge-pending','aceptada'=>'badge-active','rechazada'=>'badge-inactive','parcial'=>'badge-pending'];
            $etiquetas = ['pendiente'=>'Pendiente','aceptada'=>'Aceptada','rechazada'=>'Rechazada','parcial'=>'Parcial'];
          @endphp
          <tr>
            <td><strong style="color:var(--mk-primary);">{{ $r->folio_recepcion }}</strong></td>
            <td>{{ $r->folio_contra_recibo ?? '—' }}</td>
            <td>{{ $r->proveedor_nombre }}</td>
            <td>{{ $r->ordenCompra->folio_orden ?? '—' }}</td>
            <td>{{ $r->numero_factura_proveedor }}</td>
            <td>${{ number_format((float)$r->monto_factura, 2) }}</td>
            <td>{{ $r->fecha_recepcion->format('d/m/Y') }}</td>
            <td>{{ $r->fecha_pago_programada->format('d/m/Y') }}</td>
            <td><span class="badge badge-status {{ $colores[$r->estatus] ?? 'badge-pending' }}">{{ $etiquetas[$r->estatus] ?? $r->estatus }}</span></td>
            <td class="text-end">
              <a href="{{ route('ADM.RecepcionesAlmacen.show', $r) }}" class="btn btn-sm btn-outline-mk"><i class="fas fa-eye"></i></a>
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
