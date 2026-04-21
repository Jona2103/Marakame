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
        <thead><tr><th>Folio</th><th>Área</th><th>Fecha</th><th>Artículos</th><th>Jefe Área</th><th>Admin.</th><th>Dirección</th><th>Estado</th><th class="text-end">Acciones</th></tr></thead>
        <tbody>
          @forelse($requisiciones as $r)
          @php
            $colores = ['borrador'=>'badge-pending','pendiente_jefe'=>'badge-pending','pendiente_administracion'=>'badge-pending','pendiente_direccion'=>'badge-pending','aprobada'=>'badge-active','rechazada'=>'badge-inactive'];
            $etiquetas = ['borrador'=>'Borrador','pendiente_jefe'=>'Pend. Jefe','pendiente_administracion'=>'Pend. Admin.','pendiente_direccion'=>'Pend. Dirección','aprobada'=>'Aprobada','rechazada'=>'Rechazada'];
          @endphp
          <tr>
            <td><strong style="color:var(--mk-primary);">{{ $r->folio_requisicion }}</strong></td>
            <td>{{ $r->area_solicitante }}</td>
            <td>{{ $r->fecha_solicitud->format('d/m/Y') }}</td>
            <td>{{ $r->articulos_count ?? '—' }}</td>
            <td class="text-center">{!! $r->aprobacion_jefe_area ? '<i class="fas fa-check-circle text-success"></i>' : '<i class="fas fa-circle text-muted"></i>' !!}</td>
            <td class="text-center">{!! $r->aprobacion_administracion ? '<i class="fas fa-check-circle text-success"></i>' : '<i class="fas fa-circle text-muted"></i>' !!}</td>
            <td class="text-center">{!! $r->aprobacion_direccion ? '<i class="fas fa-check-circle text-success"></i>' : '<i class="fas fa-circle text-muted"></i>' !!}</td>
            <td><span class="badge badge-status {{ $colores[$r->estatus] ?? 'badge-pending' }}">{{ $etiquetas[$r->estatus] ?? $r->estatus }}</span></td>
            <td class="text-end">
              <a href="{{ route('ADM.Requisiciones.show', $r) }}" class="btn btn-sm btn-outline-mk"><i class="fas fa-eye"></i></a>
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
