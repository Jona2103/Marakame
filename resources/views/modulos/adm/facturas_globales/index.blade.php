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
    <a href="{{ route('ADM.FacturasGlobales.create') }}" class="btn btn-primary-mk"><i class="fas fa-plus me-2"></i>Generar Factura</a>
  </div>
</div>

<div class="content-card">
  <div class="card-body p-0">
    <div class="table-container">
      <table class="table mk-table mb-0">
        <thead><tr><th>Folio</th><th>Período</th><th>Recibos</th><th>Monto Total</th><th>CFDI</th><th>Estado</th><th>Fecha</th><th class="text-end">Acciones</th></tr></thead>
        <tbody>
          @forelse($facturas as $f)
          <tr>
            <td><strong style="color:var(--mk-primary);">{{ $f->folio_factura }}</strong></td>
            <td>{{ $f->nombre_mes }} {{ $f->anio_cubierto }}</td>
            <td>{{ $f->cantidad_recibos }}</td>
            <td><strong>${{ number_format((float)$f->monto_total, 2) }}</strong></td>
            <td>{{ $f->uuid_cfdi ? '<span class="badge bg-success">Con CFDI</span>' : '<span class="badge bg-secondary">Sin CFDI</span>' }}</td>
            <td><span class="badge badge-status {{ $f->estatus === 'emitida' ? 'badge-active' : 'badge-pending' }}">{{ ucfirst($f->estatus) }}</span></td>
            <td>{{ $f->fecha_emision->format('d/m/Y') }}</td>
            <td class="text-end">
              <a href="{{ route('ADM.FacturasGlobales.show', $f) }}" class="btn btn-sm btn-outline-mk"><i class="fas fa-eye"></i></a>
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
