@extends('layouts.clinical')
@section('title', $InventarioMedico->nombre)
@section('page-title', 'Inventario Médico')

@push('styles')
<style>
  .mk-section-header { background:var(--mk-primary);color:#fff;padding:.6rem 1.1rem;font-size:13px;font-weight:500;display:flex;align-items:center;gap:8px;letter-spacing:.03em; }
  .mk-dot { width:7px;height:7px;border-radius:50%;background:#F4C0D1;flex-shrink:0;display:inline-block; }
  .mk-label { display:block;font-size:11px;color:#6B5555;margin-bottom:4px;text-transform:uppercase;letter-spacing:.04em; }
  .etapa-badge { display:inline-flex;align-items:center;gap:5px;padding:2px 9px;border-radius:12px;font-size:11px;font-weight:600;border:1px solid transparent; }
  .etapa-dot { width:6px;height:6px;border-radius:50%;flex-shrink:0; }
  .clave-badge { display:inline-block;font-size:11px;font-weight:600;padding:2px 8px;border-radius:10px; }
</style>
@endpush

@section('content')

<div class="page-header d-flex justify-content-between align-items-end mb-4">
  <div>
    <h1 class="fw-bold mb-1" style="color:var(--mk-primary-dark);letter-spacing:-.5px;">{{ $InventarioMedico->nombre }}</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none" style="color:var(--mk-accent);">Inicio</a></li>
        <li class="breadcrumb-item"><a href="{{ route('DIR.InventarioMedico.index') }}" class="text-decoration-none" style="color:var(--mk-accent);">Inventario Médico</a></li>
        <li class="breadcrumb-item active text-muted">{{ $InventarioMedico->nombre }}</li>
      </ol>
    </nav>
  </div>
</div>

<div class="row g-4">
  {{-- Left: KPI + detalles --}}
  <div class="col-lg-4">

    <div class="card border-0 shadow-sm mb-4" style="border-radius:var(--mk-radius-lg);border-left:4px solid {{ $InventarioMedico->isBajoStock() ? 'var(--mk-danger)' : 'var(--mk-success)' }} !important;">
      <div class="card-body p-4 text-center">
        <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
             style="width:60px;height:60px;background-color:{{ $InventarioMedico->isBajoStock() ? 'rgba(220,53,69,0.1)' : 'rgba(25,135,84,0.1)' }};">
          <i class="fas {{ $InventarioMedico->tipo === 'medicamento' ? 'fa-pills' : 'fa-box-open' }} fa-2x"
             style="color:{{ $InventarioMedico->isBajoStock() ? 'var(--mk-danger)' : 'var(--mk-success)' }};"></i>
        </div>
        <h2 class="fw-bold mb-0" style="font-size:2.5rem;color:{{ $InventarioMedico->isBajoStock() ? 'var(--mk-danger)' : 'var(--mk-success)' }};">
          {{ $InventarioMedico->stock_actual }}
        </h2>
        <p class="text-muted text-uppercase fw-bold mb-2" style="letter-spacing:1px;font-size:0.8rem;">En Existencia</p>
        @if($InventarioMedico->isBajoStock())
          <span class="badge bg-danger bg-opacity-10 text-danger px-2 py-1 rounded-pill">
            <i class="fas fa-exclamation-circle me-1"></i>Bajo Stock
          </span>
        @else
          <span class="badge bg-success bg-opacity-10 text-success px-2 py-1 rounded-pill">
            <i class="fas fa-check-circle me-1"></i>Ok
          </span>
        @endif
      </div>
    </div>

    <div class="card border-0 shadow-sm mb-4" style="border-radius:var(--mk-radius-lg);">
      <div class="card-body p-4">
        <table class="table table-borderless table-sm mb-0">
          <tbody>
            <tr>
              <td class="text-muted fw-bold" style="font-size:0.85rem;">Tipo:</td>
              <td class="text-end">
                @if($InventarioMedico->tipo === 'medicamento')
                  <span class="etapa-badge" style="background:rgba(139,26,43,.10);color:var(--mk-primary-dark);border-color:rgba(139,26,43,.2);">
                    <span class="etapa-dot" style="background:var(--mk-primary-dark)"></span> Medicamento
                  </span>
                @else
                  <span class="etapa-badge" style="background:rgba(108,117,125,.10);color:#6c757d;border-color:rgba(108,117,125,.2);">
                    <span class="etapa-dot" style="background:#6c757d"></span> Material Médico
                  </span>
                @endif
              </td>
            </tr>
            <tr>
              <td class="text-muted fw-bold" style="font-size:0.85rem;">Presentación:</td>
              <td class="text-end fw-medium">{{ $InventarioMedico->presentacion ?: '—' }}</td>
            </tr>
            <tr>
              <td class="text-muted fw-bold" style="font-size:0.85rem;">Conversión:</td>
              <td class="text-end fw-medium">{{ $InventarioMedico->cantidad_por_caja }} un/caja</td>
            </tr>
            <tr>
              <td class="text-muted fw-bold" style="font-size:0.85rem;">Stock Mínimo:</td>
              <td class="text-end fw-bold text-dark">{{ $InventarioMedico->stock_minimo }}</td>
            </tr>
            @if($InventarioMedico->inventario)
            <tr>
              <td class="text-muted fw-bold" style="font-size:0.85rem;">Vinculado a:</td>
              <td class="text-end" style="font-size:0.85rem;">{{ $InventarioMedico->inventario->nombre }}</td>
            </tr>
            @endif
          </tbody>
        </table>
      </div>
    </div>

  </div>

  {{-- Right: historial movimientos --}}
  <div class="col-lg-8">
    <div class="card border-0 shadow-sm" style="border-radius:var(--mk-radius-lg);">
      <div class="card-header bg-white border-bottom pb-3 pt-4 d-flex align-items-center"
           style="border-color:rgba(var(--mk-primary-rgb),.1) !important;">
        <i class="fas fa-history text-muted me-2"></i>
        <h6 class="mb-0 fw-bold text-uppercase text-muted" style="letter-spacing:0.5px;">Historial de Movimientos</h6>
      </div>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 mk-table">
          <thead style="background:rgba(var(--mk-primary-rgb),.02);">
            <tr>
              <th class="py-3 px-4 text-uppercase text-muted fw-bold" style="font-size:0.7rem;letter-spacing:.5px;border-bottom:2px solid var(--mk-primary-light);">Fecha</th>
              <th class="py-3 px-4 text-uppercase text-muted fw-bold" style="font-size:0.7rem;letter-spacing:.5px;border-bottom:2px solid var(--mk-primary-light);">Tipo</th>
              <th class="py-3 px-4 text-uppercase text-muted fw-bold text-center" style="font-size:0.7rem;letter-spacing:.5px;border-bottom:2px solid var(--mk-primary-light);">Cantidad</th>
              <th class="py-3 px-4 text-uppercase text-muted fw-bold" style="font-size:0.7rem;letter-spacing:.5px;border-bottom:2px solid var(--mk-primary-light);">Detalle</th>
              <th class="py-3 px-4 text-uppercase text-muted fw-bold" style="font-size:0.7rem;letter-spacing:.5px;border-bottom:2px solid var(--mk-primary-light);">Usuario</th>
            </tr>
          </thead>
          <tbody>
            @forelse($InventarioMedico->movimientos as $mov)
            <tr>
              <td class="py-3 px-4 text-muted" style="font-size:0.85rem;white-space:nowrap;">
                {{ $mov->created_at->format('d/m/Y') }}<br>
                <small>{{ $mov->created_at->format('H:i') }}</small>
              </td>
              <td class="py-3 px-4">
                @if($mov->tipo_movimiento === 'entrada')
                  <span class="badge bg-success bg-opacity-10 text-success px-2 py-1 rounded-pill"><i class="fas fa-arrow-down me-1"></i>Entrada</span>
                @elseif($mov->tipo_movimiento === 'salida')
                  <span class="badge bg-danger bg-opacity-10 text-danger px-2 py-1 rounded-pill"><i class="fas fa-arrow-up me-1"></i>Salida</span>
                @else
                  <span class="badge bg-secondary bg-opacity-10 text-secondary px-2 py-1 rounded-pill"><i class="fas fa-exchange-alt me-1"></i>Ajuste</span>
                @endif
              </td>
              <td class="py-3 px-4 text-center">
                @if($mov->tipo_movimiento === 'ajuste')
                  <span class="text-secondary fw-bold" style="font-size:1.1rem;">= {{ $mov->cantidad }}</span>
                @else
                  <span class="{{ $mov->tipo_movimiento === 'entrada' ? 'text-success' : 'text-danger' }} fw-bold" style="font-size:1.1rem;">
                    {{ $mov->tipo_movimiento === 'salida' ? '-' : '+' }}{{ $mov->cantidad }}
                  </span>
                @endif
              </td>
              <td class="py-3 px-4">
                <div class="fw-medium text-dark" style="font-size:0.85rem;">{{ $mov->tipo_referencia ?: 'Manual' }}</div>
                @if($mov->notas)
                  <div class="text-muted" style="font-size:0.75rem;">{{ $mov->notas }}</div>
                @endif
              </td>
              <td class="py-3 px-4 text-muted" style="font-size:0.85rem;">
                <i class="fas fa-user-circle me-1"></i>{{ $mov->registradoPor->name ?? 'Sistema' }}
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="5" class="text-center py-5">
                <div class="d-inline-flex align-items-center justify-content-center bg-light rounded-circle mb-3" style="width:60px;height:60px;">
                  <i class="fas fa-clipboard-list text-muted fa-lg"></i>
                </div>
                <h6 class="text-dark fw-bold">Sin movimientos</h6>
                <p class="text-muted small mb-0">El historial está vacío para este ítem.</p>
              </td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<div class="d-flex gap-2 mt-4 mb-4">
  <a href="{{ route('DIR.InventarioMedico.index') }}" class="btn btn-outline-mk">
    <i class="fas fa-arrow-left me-2"></i>Volver
  </a>
</div>

@endsection
