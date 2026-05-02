@extends('layouts.clinical')
@section('title', $inventario->nombre)
@section('page-title', 'Artículo de Inventario')

@section('content')
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>{{ $inventario->nombre }}</h1>
      <p class="text-muted small"><code>{{ $inventario->sku }}</code> · {{ $inventario->categoria }}</p>
    </div>
    <a href="{{ route('ADM.Inventario.edit', $inventario) }}" class="btn btn-outline-mk btn-sm"><i class="fas fa-pen me-1"></i>Editar</a>
  </div>
</div>

@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

<div class="row g-3">
  <div class="col-lg-4">
    {{-- KPI Stock --}}
    <div class="kpi-card mb-3 {{ $inventario->isBajoStock() ? '' : '' }}" style="{{ $inventario->isBajoStock() ? 'border-left:4px solid var(--mk-danger);' : 'border-left:4px solid var(--mk-success);' }}">
      <div class="kpi-icon {{ $inventario->isBajoStock() ? 'icon-danger' : 'icon-success' }}"><i class="fas fa-boxes"></i></div>
      <div class="kpi-value">{{ $inventario->stock_actual }}</div>
      <div class="kpi-label">En existencia ({{ $inventario->unidad }})</div>
    </div>

    <div class="content-card mb-3">
      <div class="card-body">
        <table class="table table-sm table-borderless mb-0" style="font-size:13px;">
          <tr><td class="text-muted">Mínimo en existencia:</td><td>{{ $inventario->stock_minimo }} {{ $inventario->unidad }}</td></tr>
          <tr><td class="text-muted">Ubicación:</td><td>{{ $inventario->ubicacion ?? '—' }}</td></tr>
          <tr><td class="text-muted">Último restock:</td><td>{{ $inventario->ultima_fecha_restock?->format('d/m/Y') ?? '—' }}</td></tr>
        </table>
        @if($inventario->isBajoStock())
        <div class="mt-2 p-2" style="background:#fee2e2;border-radius:4px;font-size:12px;color:var(--mk-danger);">
          <i class="fas fa-exclamation-triangle me-1"></i>Existencia por debajo del mínimo
        </div>
        @endif
      </div>
    </div>

    {{-- Registrar movimiento --}}
    <div class="content-card mb-3">
      <div class="card-header-custom"><h6>Registrar Movimiento</h6></div>
      <div class="card-body">
        <form method="POST" action="{{ route('ADM.Inventario.movimiento.store', $inventario) }}">
          @csrf
          <div class="mb-2">
            <label class="form-label small">Tipo *</label>
            <select name="tipo_movimiento" class="form-select form-select-sm" required>
              <option value="entrada">Entrada</option>
              <option value="salida">Salida</option>
              <option value="ajuste">Ajuste de inventario</option>
            </select>
          </div>
          <div class="mb-2">
            <label class="form-label small">Cantidad *</label>
            <input type="number" name="cantidad" class="form-control form-control-sm" min="1" required>
          </div>
          <div class="mb-2">
            <label class="form-label small">Notas</label>
            <input type="text" name="notas" class="form-control form-control-sm">
          </div>
          <button type="submit" class="btn btn-primary-mk btn-sm w-100"><i class="fas fa-exchange-alt me-1"></i>Registrar</button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-8">
    {{-- Kardex --}}
    <div class="content-card">
      <div class="card-header-custom"><h5><i class="fas fa-history me-2 text-muted"></i>Kardex (Movimientos)</h5></div>
      <div class="card-body p-0">
        <table class="table mk-table mb-0" style="font-size:13px;">
          <thead><tr><th>Fecha</th><th>Tipo</th><th class="text-center">Cantidad</th><th>Notas</th><th>Usuario</th></tr></thead>
          <tbody>
            @forelse($movimientos as $mov)
            <tr>
              <td>{{ $mov->created_at->format('d/m/Y H:i') }}</td>
              <td>
                <span class="badge {{ $mov->tipo_movimiento === 'entrada' ? 'bg-success' : ($mov->tipo_movimiento === 'salida' ? 'bg-danger' : 'bg-secondary') }}">
                  {{ ucfirst($mov->tipo_movimiento) }}
                </span>
              </td>
              <td class="text-center">
                <span class="{{ $mov->tipo_movimiento === 'entrada' ? 'text-success' : 'text-danger' }}">
                  {{ $mov->tipo_movimiento === 'salida' ? '-' : '+' }}{{ $mov->cantidad }}
                </span>
              </td>
              <td>{{ $mov->notas ?? '—' }}</td>
              <td>{{ $mov->creadoPor->name ?? '—' }}</td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center py-3 text-muted">Sin movimientos registrados.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <div class="card-footer">{{ $movimientos->links() }}</div>
    </div>
  </div>
</div>
@endsection
