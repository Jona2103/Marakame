@extends('layouts.clinical')
@section('title', 'Requisiciones — Admisiones')
@section('page-title', 'Requisiciones de Admisiones')

@section('content')
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <nav aria-label="breadcrumb"><ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('ADS.dashboard') }}">Admisiones</a></li>
        <li class="breadcrumb-item active">Requisiciones</li>
      </ol></nav>
      <h1>Requisiciones</h1>
      <p class="text-muted small mb-0"><i class="fas fa-info-circle me-1"></i>Las requisiciones se envían directamente a Administración para su aprobación.</p>
    </div>
    <a href="{{ route('ADS.Requisiciones.create') }}" class="btn btn-primary-mk">
      <i class="fas fa-plus me-2"></i>Nueva Requisición
    </a>
  </div>
</div>

{{-- Filtro de estatus --}}
<div class="content-card mb-3">
  <div class="card-body py-2">
    <form method="GET" class="d-flex gap-2 align-items-center flex-wrap">
      <label class="form-label mb-0 text-muted small fw-semibold">Estado:</label>
      @php
        $filtros = ['' => 'Todos', 'pendiente_administracion' => 'Pend. Administración', 'pendiente_direccion' => 'Pend. Dirección', 'aprobada' => 'Aprobadas', 'rechazada' => 'Rechazadas'];
      @endphp
      @foreach($filtros as $val => $label)
        <a href="{{ route('ADS.Requisiciones.index', $val ? ['estatus' => $val] : []) }}"
           class="btn btn-sm {{ request('estatus', '') === $val ? 'btn-primary-mk' : 'btn-outline-mk' }}">
          {{ $label }}
        </a>
      @endforeach
    </form>
  </div>
</div>

<div class="content-card">
  <div class="card-body p-0">
    <div class="table-container">
      <table class="table mk-table mb-0">
        <thead>
          <tr>
            <th>Folio</th>
            <th>Fecha</th>
            <th>Artículos</th>
            <th>Solicitante</th>
            <th>Administración</th>
            <th>Dirección</th>
            <th>Estado</th>
            <th style="width:70px;text-align:center;">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @forelse($requisiciones as $r)
          @php
            $colores   = ['pendiente_administracion' => 'badge-pending', 'pendiente_direccion' => 'badge-pending', 'aprobada' => 'badge-active', 'rechazada' => 'badge-inactive'];
            $etiquetas = ['pendiente_administracion' => 'Pend. Administración', 'pendiente_direccion' => 'Pend. Dirección', 'aprobada' => 'Aprobada', 'rechazada' => 'Rechazada'];
          @endphp
          <tr>
            <td><span class="cell-folio">{{ $r->folio_requisicion }}</span></td>
            <td>{{ $r->fecha_solicitud->format('d/m/Y') }}</td>
            <td>{{ $r->articulos_count ?? '—' }}</td>
            <td>{{ $r->creadoPor->name ?? '—' }}</td>
            <td class="text-center">{!! $r->aprobacion_administracion ? '<i class="fas fa-check-circle text-success"></i>' : '<i class="fas fa-circle text-muted"></i>' !!}</td>
            <td class="text-center">{!! $r->aprobacion_direccion ? '<i class="fas fa-check-circle text-success"></i>' : '<i class="fas fa-circle text-muted"></i>' !!}</td>
            <td><span class="badge badge-status {{ $colores[$r->estatus] ?? 'badge-pending' }}">{{ $etiquetas[$r->estatus] ?? $r->estatus }}</span></td>
            <td>
              <div class="act-row">
                <a href="{{ route('ADS.Requisiciones.show', $r) }}" class="act-btn" title="Ver detalle">
                  <i class="fas fa-eye"></i>
                </a>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="8" class="text-center py-4 text-muted">Sin requisiciones registradas.</td>
          </tr>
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
