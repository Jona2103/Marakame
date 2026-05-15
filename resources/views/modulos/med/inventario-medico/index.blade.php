@extends('layouts.clinical')
@section('title', 'Inventario Médico')
@section('page-title', 'Inventario Médico')

@section('content')

<div class="page-header d-flex justify-content-between align-items-end mb-4">
  <div>
    <h1 class="fw-bold mb-1" style="color: var(--mk-primary-dark); letter-spacing: -0.5px;">Inventario Médico y Materiales</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('MED.dashboard') }}" class="text-decoration-none" style="color: var(--mk-accent);">Inicio</a></li>
        <li class="breadcrumb-item active text-muted">Inventario Médico</li>
      </ol>
    </nav>
  </div>
  <div class="d-flex gap-2">
    @canWrite
    <a href="{{ route('MED.InventarioMedico.dispense.create') }}" class="btn btn-light shadow-sm px-4 rounded-pill d-flex align-items-center" style="color: var(--mk-primary-dark);">
      <i class="fas fa-hand-holding-medical me-2"></i>Dispensar
    </a>
    <a href="{{ route('MED.InventarioMedico.create') }}" class="btn btn-primary-mk shadow-sm px-4 rounded-pill d-flex align-items-center">
      <i class="fas fa-plus me-2"></i>Nuevo Ítem
    </a>
    @endcanWrite
  </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert" style="border-left: 4px solid var(--mk-success) !important; background: rgba(25,135,84,0.05);">
  <i class="fas fa-check-circle me-2 text-success"></i>{{ session('success') }}
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<!-- Catalog Table -->
<div class="content-card">
  <div class="card-body p-0">
    <div class="table-container">
      <table class="table mk-table mb-0">
        <thead>
          <tr>
            <th style="width:250px;">Nombre del Ítem</th>
            <th>Tipo / Presentación</th>
            <th class="text-center">Stock Actual</th>
            <th class="text-center">Estatus</th>
            <th style="width:180px;text-align:center;">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @forelse($inventario as $item)
          <tr>
            <td>
              <span class="cell-name">{{ $item->nombre }}</span>
              @if($item->inventario)
                <div class="cell-sub"><i class="fas fa-link me-1"></i>{{ $item->inventario->nombre }}</div>
              @else
                <div class="cell-sub"><i class="fas fa-box me-1"></i>Independiente</div>
              @endif
            </td>
            <td>
              <div class="mb-1">
                @if($item->tipo === 'medicamento')
                  <span class="etapa-badge" style="background:rgba(139,26,43,.10);color:var(--mk-primary-dark);border-color:rgba(139,26,43,.2);">
                    <span class="etapa-dot" style="background:var(--mk-primary-dark)"></span> Medicamento
                  </span>
                @else
                  <span class="etapa-badge" style="background:rgba(108,117,125,.10);color:#6c757d;border-color:rgba(108,117,125,.2);">
                    <span class="etapa-dot" style="background:#6c757d"></span> Material Médico
                  </span>
                @endif
              </div>
              <div class="cell-sub">{{ $item->presentacion ?: 'Conv: ' . $item->cantidad_por_caja }}</div>
            </td>
            <td class="text-center">
               <span class="cell-name" style="color: {{ $item->isBajoStock() ? 'var(--mk-danger)' : 'var(--mk-success)' }};">
                 {{ $item->stock_actual }}
               </span>
               <div class="cell-sub">Mín: {{ $item->stock_minimo }}</div>
            </td>
            <td class="text-center">
              @if($item->isBajoStock())
                <span class="badge bg-danger bg-opacity-10 text-danger px-2 py-1 rounded-pill">
                  <i class="fas fa-exclamation-circle me-1"></i>Bajo Stock
                </span>
              @else
                <span class="badge bg-success bg-opacity-10 text-success px-2 py-1 rounded-pill">
                  <i class="fas fa-check-circle me-1"></i>Ok
                </span>
              @endif
            </td>
            <td>
              <div class="act-row">
                <a href="{{ route('MED.InventarioMedico.kardex', $item) }}" class="act-btn" title="Kardex">
                  <i class="fas fa-history"></i>
                </a>
                @canWrite
                <a href="{{ route('MED.InventarioMedico.edit', $item) }}" class="act-btn ab-edit" title="Editar">
                  <i class="fas fa-pen"></i>
                </a>
                <form action="{{ route('MED.InventarioMedico.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Seguro que desea eliminar este ítem?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="act-btn" style="color:var(--mk-danger); border-color:transparent;" title="Eliminar">
                      <i class="fas fa-trash"></i>
                    </button>
                </form>
                @endcanWrite
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="5" class="text-center py-5">
              <i class="fas fa-box-open fa-2x mb-3" style="color:var(--mk-accent);opacity:.5;display:block;"></i>
              <div style="font-weight:600;color:var(--mk-text);margin-bottom:4px;">
                Sin ítems registrados
              </div>
              <div style="font-size:12px;color:var(--mk-text-secondary);margin-bottom:15px;">
                Aún no has agregado medicamentos o materiales al inventario.
              </div>
              @canWrite
              <a href="{{ route('MED.InventarioMedico.create') }}" class="btn btn-primary-mk btn-sm px-3 rounded-pill">
                <i class="fas fa-plus me-1"></i>Registrar el primero
              </a>
              @endcanWrite
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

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
.act-btn:hover            { border-color: var(--mk-primary); color: var(--mk-primary); background: rgba(139,26,43,.05); }
.act-btn.ab-edit:hover    { border-color: #6c757d; color: #6c757d; background: rgba(108,117,125,.06); }

.cell-name   { font-size: 13px; font-weight: 600; color: var(--mk-text); }
.cell-sub    { font-size: 11px; color: var(--mk-text-secondary); margin-top: 2px; }

.etapa-badge {
  display: inline-flex; align-items: center; gap: 5px;
  padding: 3px 9px; border-radius: 20px;
  font-size: 11px; font-weight: 600; white-space: nowrap;
  border: 1px solid transparent; cursor: default;
}
.etapa-dot {
  width: 6px; height: 6px; border-radius: 50%; flex-shrink: 0;
}
</style>
@endpush
