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
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-4">
    <div class="kpi-card mb-3" style="height:auto;{{ $inventario->isBajoStock() ? 'border-left:4px solid var(--mk-danger);' : 'border-left:4px solid var(--mk-success);' }}">
      <div class="kpi-icon {{ $inventario->isBajoStock() ? 'icon-danger' : 'icon-success' }}"><i class="fas fa-boxes"></i></div>
      <div class="kpi-value">
        {{ $inventario->stock_actual }}
        <span style="font-size:14px;font-weight:500;color:var(--mk-text-secondary);margin-left:4px;">{{ $inventario->unidad }}</span>
      </div>
      <div class="kpi-label">En existencia</div>
    </div>

    <div class="content-card mb-3">
      <div class="card-body">
        <table class="table table-sm table-borderless mb-0" style="font-size:13px;">
          <tr><td class="text-muted">Unidad de medida:</td><td><span class="badge bg-light text-dark border">{{ $inventario->unidad }}</span></td></tr>
          <tr><td class="text-muted">Existencia mínima:</td><td><strong>{{ $inventario->stock_minimo }}</strong> <span class="text-muted">{{ $inventario->unidad }}</span></td></tr>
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
  </div>

  <div class="col-lg-8">
    <div class="content-card">
      <div class="card-header-custom"><h5><i class="fas fa-history me-2 text-muted"></i>Kardex (Movimientos)</h5></div>
      <div class="card-body p-0">
        <table class="table mk-table mb-0" style="font-size:13px;">
          <thead><tr><th>Fecha</th><th>Tipo</th><th class="text-center">Cantidad</th><th>Área destino</th><th>Notas</th><th>Usuario</th></tr></thead>
          <tbody>
            @forelse($movimientos as $mov)
            <tr>
              <td>{{ $mov->created_at->format('d/m/Y H:i') }}</td>
              <td>
                @php
                  $badgeClass = match($mov->tipo_movimiento) {
                    'entrada'       => 'bg-success',
                    'salida'        => 'bg-danger',
                    'transferencia' => 'bg-info text-dark',
                    default         => 'bg-secondary',
                  };
                @endphp
                <span class="badge {{ $badgeClass }}">{{ ucfirst($mov->tipo_movimiento) }}</span>
              </td>
              <td class="text-center">
                @if($mov->tipo_movimiento === 'ajuste')
                  <span class="text-secondary">= {{ $mov->cantidad }}</span>
                @elseif($mov->tipo_movimiento === 'transferencia')
                  <span class="text-info">↔ {{ $mov->cantidad }}</span>
                @else
                  <span class="{{ $mov->tipo_movimiento === 'entrada' ? 'text-success' : 'text-danger' }}">
                    {{ $mov->tipo_movimiento === 'salida' ? '-' : '+' }}{{ $mov->cantidad }}
                  </span>
                @endif
              </td>
              <td class="text-muted" style="font-size:12px;">{{ $mov->area_destino ?? '—' }}</td>
              <td>{{ $mov->notas ?? '—' }}</td>
              <td>{{ $mov->creadoPor->name ?? '—' }}</td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center py-3 text-muted">Sin movimientos registrados.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <div class="card-footer">{{ $movimientos->links() }}</div>
    </div>
  </div>
</div>
@endsection
