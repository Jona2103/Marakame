@extends('layouts.clinical')
@section('title', 'Proveedores')
@section('page-title', 'Catálogo de Proveedores')

@section('content')
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Catálogo de Proveedores</h1>
      <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li><li class="breadcrumb-item"><a href="{{ route('ADM.dashboard') }}">ADM</a></li><li class="breadcrumb-item active">Proveedores</li></ol></nav>
    </div>
    @canWrite
    <a href="{{ route('ADM.Proveedores.create') }}" class="btn btn-primary-mk"><i class="fas fa-plus me-2"></i>Nuevo Proveedor</a>
    @endcanWrite
  </div>
</div>

@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

<div class="content-card mb-3">
  <div class="card-body">
    <form method="GET" class="row g-2 align-items-end">
      <div class="col-md-5">
        <label class="form-label small">Buscar</label>
        <input type="text" name="search" class="form-control form-control-sm" placeholder="Nombre o RFC..." value="{{ request('search') }}">
      </div>
      <div class="col-md-3">
        <div class="form-check mt-4">
          <input class="form-check-input" type="checkbox" name="solo_activos" id="soloActivos" value="1" {{ request('solo_activos') ? 'checked' : '' }} onchange="this.form.submit()">
          <label class="form-check-label small" for="soloActivos">Solo activos</label>
        </div>
      </div>
      <div class="col-auto">
        <button type="submit" class="btn btn-sm btn-outline-mk"><i class="fas fa-search me-1"></i>Buscar</button>
        <a href="{{ route('ADM.Proveedores.index') }}" class="btn btn-sm btn-outline-secondary">Limpiar</a>
      </div>
    </form>
  </div>
</div>

<div class="content-card">
  <div class="card-body p-0">
    <div class="table-container">
      <table class="table mk-table mb-0">
        <thead>
          <tr>
            <th>Nombre / Comercial</th>
            <th>RFC</th>
            <th>Teléfono</th>
            <th>Banco / CLABE</th>
            <th>Estado</th>
            <th style="width:80px;text-align:center;">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @forelse($proveedores as $p)
          <tr>
            <td>
              <strong>{{ $p->nombre }}</strong>
              @if($p->nombre_comercial)<br><small class="text-muted">{{ $p->nombre_comercial }}</small>@endif
            </td>
            <td><code>{{ $p->rfc }}</code></td>
            <td>{{ $p->telefono ?? '—' }}</td>
            <td>
              @if($p->banco)
                {{ $p->banco }}<br>
                <small class="text-muted">{{ $p->clabe ?? $p->cuenta_bancaria ?? '' }}</small>
              @else
                <span class="text-muted">—</span>
              @endif
            </td>
            <td>
              <span class="badge badge-status {{ $p->activo ? 'badge-active' : 'badge-inactive' }}">
                {{ $p->activo ? 'Activo' : 'Inactivo' }}
              </span>
            </td>
            <td>
              <div class="act-row">
                <a href="{{ route('ADM.Proveedores.show', $p) }}" class="act-btn" title="Ver proveedor"><i class="fas fa-eye"></i></a>
                @canWrite
                <a href="{{ route('ADM.Proveedores.edit', $p) }}" class="act-btn ab-edit" title="Editar"><i class="fas fa-pen"></i></a>
                @endcanWrite
              </div>
            </td>
          </tr>
          @empty
          <tr><td colspan="6" class="text-center py-4 text-muted">Sin proveedores registrados.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
<div class="d-flex justify-content-center mt-4">{{ $proveedores->withQueryString()->links() }}</div>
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
  .act-btn:hover         { border-color: var(--mk-primary); color: var(--mk-primary); background: rgba(139,26,43,.05); }
  .act-btn.ab-edit:hover { border-color: #6c757d; color: #6c757d; background: rgba(108,117,125,.06); }
</style>
@endpush
