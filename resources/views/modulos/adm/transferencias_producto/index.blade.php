@extends('layouts.clinical')
@section('title', 'Transferencias de Productos')
@section('page-title', 'Transferencias de Productos')

@section('content')
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Transferencias de Productos</h1>
      <p class="text-muted small">Solicitudes de traslado de artículos entre áreas</p>
    </div>
    @canWrite
    <a href="{{ route('ADM.TransferenciasProducto.create') }}" class="btn btn-primary-mk">
      <i class="fas fa-plus me-2"></i>Nueva Solicitud
    </a>
    @endcanWrite
  </div>
</div>

@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

<form method="GET" class="content-card mb-3">
  <div class="card-body">
    <div class="row g-2 align-items-end">
      <div class="col-md-4">
        <label class="form-label small">Estatus</label>
        <select name="estatus" class="form-select form-select-sm">
          <option value="">Todos</option>
          <option value="pendiente"   {{ request('estatus') === 'pendiente'   ? 'selected' : '' }}>Pendiente</option>
          <option value="completada"  {{ request('estatus') === 'completada'  ? 'selected' : '' }}>Completada</option>
          <option value="rechazada"   {{ request('estatus') === 'rechazada'   ? 'selected' : '' }}>Rechazada</option>
        </select>
      </div>
      <div class="col-auto">
        <button type="submit" class="btn btn-outline-mk btn-sm"><i class="fas fa-search me-1"></i>Filtrar</button>
        <a href="{{ route('ADM.TransferenciasProducto.index') }}" class="btn btn-outline-secondary btn-sm">Limpiar</a>
      </div>
    </div>
  </div>
</form>

<div class="content-card">
  <div class="card-body p-0">
    <table class="table mk-table mb-0">
      <thead>
        <tr>
          <th>Folio</th>
          <th>Producto</th>
          <th>Origen → Destino</th>
          <th class="text-center">Cantidad</th>
          <th>Solicitado por</th>
          <th>Fecha</th>
          <th>Estatus</th>
          <th style="width:70px;text-align:center;">Ver</th>
        </tr>
      </thead>
      <tbody>
        @forelse($transferencias as $t)
        <tr>
          <td><code>{{ $t->folio }}</code></td>
          <td>
            <strong>{{ $t->inventario->nombre ?? '—' }}</strong>
            @if($t->inventario)
              <div class="text-muted" style="font-size:11px;">{{ $t->inventario->unidad }}</div>
            @endif
          </td>
          <td style="font-size:12px;">
            <span class="text-muted">{{ $t->area_origen }}</span>
            <i class="fas fa-arrow-right mx-1" style="color:var(--mk-primary);"></i>
            <span>{{ $t->area_destino }}</span>
          </td>
          <td class="text-center"><strong>{{ $t->cantidad }}</strong></td>
          <td>{{ $t->solicitadoPor->name ?? '—' }}</td>
          <td>{{ $t->created_at->format('d/m/Y') }}</td>
          <td>
            @php
              $badge = match($t->estatus) {
                'pendiente'  => 'bg-warning text-dark',
                'completada' => 'bg-success',
                'rechazada'  => 'bg-danger',
                default      => 'bg-secondary',
              };
            @endphp
            <span class="badge {{ $badge }}">{{ ucfirst($t->estatus) }}</span>
          </td>
          <td class="text-center">
            <a href="{{ route('ADM.TransferenciasProducto.show', $t) }}" class="act-btn"><i class="fas fa-eye"></i></a>
          </td>
        </tr>
        @empty
        <tr><td colspan="8" class="text-center py-4 text-muted">Sin transferencias registradas.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
<div class="d-flex justify-content-center mt-4">{{ $transferencias->withQueryString()->links() }}</div>

@push('styles')
<style>
  .act-btn {
    width: 30px; height: 30px; border-radius: 8px; background: transparent;
    border: 1px solid #E2E2E2; display: inline-flex; align-items: center;
    justify-content: center; color: var(--mk-text-secondary); cursor: pointer;
    transition: all .15s; text-decoration: none; font-size: 12px;
  }
  .act-btn:hover { border-color: var(--mk-primary); color: var(--mk-primary); }
</style>
@endpush
@endsection
