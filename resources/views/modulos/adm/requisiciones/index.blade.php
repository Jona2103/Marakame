@extends('layouts.clinical')
@section('title', 'Requisiciones')
@section('page-title', 'Solicitud de Requisiciones')

@section('content')
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Requisiciones</h1>
      <p class="text-muted small mb-0"><i class="fas fa-clock me-1"></i>Recepción: martes 9:00–15:00 hrs.</p>
    </div>
    <a href="{{ route('ADM.Requisiciones.create') }}" class="btn btn-primary-mk"><i class="fas fa-plus me-2"></i>Nueva Requisición</a>
  </div>
</div>

<div class="content-card">
  <div class="card-body p-0">
    <div class="table-container">
      <table class="table mk-table mb-0">
        <thead><tr><th>Folio</th><th>Área</th><th>Fecha</th><th>Artículos</th><th>Jefe Área</th><th>Admin.</th><th>Dirección</th><th>Estado</th><th style="width:70px;text-align:center;">Acciones</th></tr></thead>
        <tbody>
          @forelse($requisiciones as $r)
          @php
            $colores = ['borrador'=>'badge-pending','pendiente_jefe'=>'badge-pending','pendiente_administracion'=>'badge-pending','pendiente_direccion'=>'badge-pending','aprobada'=>'badge-active','rechazada'=>'badge-inactive'];
            $etiquetas = ['borrador'=>'Borrador','pendiente_jefe'=>'Pend. Jefe','pendiente_administracion'=>'Pend. Admin.','pendiente_direccion'=>'Pend. Dirección','aprobada'=>'Aprobada','rechazada'=>'Rechazada'];
          @endphp
          <tr>
            <td><span class="cell-folio">{{ $r->folio_requisicion }}</span></td>
            <td>{{ $r->area_solicitante }}</td>
            <td>{{ $r->fecha_solicitud->format('d/m/Y') }}</td>
            <td>{{ $r->articulos_count ?? '—' }}</td>
            <td class="text-center">{!! $r->aprobacion_jefe_area ? '<i class="fas fa-check-circle text-success"></i>' : '<i class="fas fa-circle text-muted"></i>' !!}</td>
            <td class="text-center">{!! $r->aprobacion_administracion ? '<i class="fas fa-check-circle text-success"></i>' : '<i class="fas fa-circle text-muted"></i>' !!}</td>
            <td class="text-center">{!! $r->aprobacion_direccion ? '<i class="fas fa-check-circle text-success"></i>' : '<i class="fas fa-circle text-muted"></i>' !!}</td>
            <td><span class="badge badge-status {{ $colores[$r->estatus] ?? 'badge-pending' }}">{{ $etiquetas[$r->estatus] ?? $r->estatus }}</span></td>
            <td>
              <div class="act-row">
                <a href="{{ route('ADM.Requisiciones.show', $r) }}" class="act-btn" title="Ver detalle"><i class="fas fa-eye"></i></a>
              </div>
            </td>
          </tr>
          @empty
          <tr><td colspan="9" class="text-center py-4 text-muted">Sin requisiciones registradas.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
<div class="d-flex justify-content-center mt-4">{{ $requisiciones->links() }}</div>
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
