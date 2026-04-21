@extends('layouts.clinical')
@section('title', 'Inventario')
@section('page-title', 'Inventario Digital')

@section('content')
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Inventario Digital</h1>
      @if($alertas > 0)
        <span class="badge bg-danger"><i class="fas fa-exclamation-triangle me-1"></i>{{ $alertas }} artículo(s) bajo stock mínimo</span>
      @endif
    </div>
    <a href="{{ route('ADM.Inventario.create') }}" class="btn btn-primary-mk"><i class="fas fa-plus me-2"></i>Nuevo Artículo</a>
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
          <label class="form-check-label" for="chkBajoStock">Solo bajo stock</label>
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
        <thead><tr><th>SKU</th><th>Nombre</th><th>Categoría</th><th>Unidad</th><th class="text-center">Stock</th><th class="text-center">Mínimo</th><th>Ubicación</th><th class="text-end">Acciones</th></tr></thead>
        <tbody>
          @forelse($items as $item)
          <tr class="{{ $item->isBajoStock() ? 'table-warning' : '' }}">
            <td><code>{{ $item->sku }}</code></td>
            <td><strong>{{ $item->nombre }}</strong></td>
            <td>{{ $item->categoria }}</td>
            <td>{{ $item->unidad }}</td>
            <td class="text-center">
              <span class="badge {{ $item->isBajoStock() ? 'bg-danger' : 'bg-success' }}" style="font-size:13px;">{{ $item->stock_actual }}</span>
            </td>
            <td class="text-center text-muted">{{ $item->stock_minimo }}</td>
            <td>{{ $item->ubicacion ?? '—' }}</td>
            <td class="text-end">
              <a href="{{ route('ADM.Inventario.show', $item) }}" class="btn btn-sm btn-outline-mk"><i class="fas fa-eye"></i></a>
              <a href="{{ route('ADM.Inventario.edit', $item) }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-pen"></i></a>
            </td>
          </tr>
          @empty
          <tr><td colspan="8" class="text-center py-4 text-muted">Sin artículos en inventario.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
<div class="d-flex justify-content-center mt-4">{{ $items->withQueryString()->links() }}</div>
@endsection
