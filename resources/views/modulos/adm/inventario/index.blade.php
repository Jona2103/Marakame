@extends('layouts.clinical')
@section('title', 'Inventario')
@section('page-title', 'Inventario Digital')

@section('content')
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Inventario Digital</h1>
      @if($alertas > 0)
        <span class="badge bg-danger"><i class="fas fa-exclamation-triangle me-1"></i>{{ $alertas }} artículo(s) bajo existencia mínima</span>
      @endif
    </div>
    @canWrite
    <a href="{{ route('ADM.Inventario.create') }}" class="btn btn-primary-mk"><i class="fas fa-plus me-2"></i>Nuevo Artículo</a>
    @endcanWrite
  </div>
</div>

{{-- Filtros --}}
<form method="GET" class="content-card mb-3">
  <div class="card-body">
    <div class="row g-2 align-items-end">
      <div class="col-md-4">
        <label class="form-label small">Búsqueda</label>
        <input type="text" name="buscar" class="form-control form-control-sm" placeholder="Nombre o SKU..." value="{{ request('buscar') }}">
      </div>
      <div class="col-md-3">
        <label class="form-label small">Categoría</label>
        <select name="categoria" class="form-select form-select-sm">
          <option value="">Todas las categorías</option>
          @foreach($categorias as $cat)
            <option value="{{ $cat }}" {{ request('categoria') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3">
        <div class="form-check mt-4">
          <input type="checkbox" name="bajo_stock" class="form-check-input" id="chkBajoStock" value="1" {{ request('bajo_stock') ? 'checked' : '' }}>
          <label class="form-check-label" for="chkBajoStock">Solo bajo existencia</label>
        </div>
      </div>
      <div class="col-md-2">
        <button type="submit" class="btn btn-outline-mk btn-sm w-100"><i class="fas fa-search me-1"></i>Buscar</button>
      </div>
    </div>
  </div>
</form>

<div class="content-card">
  <div class="card-body p-0">
    <div class="table-container">
      <table class="table mk-table mb-0">
        <thead><tr><th>SKU</th><th>Nombre</th><th>Categoría</th><th>Unidad de Medida</th><th class="text-center">Existencia</th><th class="text-center">Mínimo</th><th>Ubicación</th><th style="width:80px;text-align:center;">Acciones</th></tr></thead>
        <tbody>
          @forelse($items as $item)
          <tr class="{{ $item->isBajoStock() ? 'table-warning' : '' }}">
            <td><code>{{ $item->sku }}</code></td>
            <td><strong>{{ $item->nombre }}</strong></td>
            <td>{{ $item->categoria }}</td>
            <td><span class="badge bg-light text-dark border">{{ $item->unidad }}</span></td>
            <td class="text-center">
              <span class="badge {{ $item->isBajoStock() ? 'bg-danger' : 'bg-success' }}" style="font-size:13px;">{{ $item->stock_actual }}</span>
            </td>
            <td class="text-center text-muted">{{ $item->stock_minimo }}</td>
            <td>{{ $item->ubicacion ?? '—' }}</td>
            <td>
              @if($item->id)
              <div class="act-row">
                <a href="{{ route('ADM.Inventario.show', $item) }}" class="act-btn" title="Ver Kardex"><i class="fas fa-eye"></i></a>
                @canWrite
                <a href="{{ route('ADM.Inventario.edit', $item) }}" class="act-btn ab-edit" title="Editar"><i class="fas fa-pen"></i></a>
                @endcanWrite
              </div>
              @endif
            </td>
          </tr>
          @empty
          <tr><td colspan="9" class="text-center py-4 text-muted">Sin artículos en inventario.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
<div class="d-flex justify-content-center mt-4">{{ $items->withQueryString()->links() }}</div>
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
