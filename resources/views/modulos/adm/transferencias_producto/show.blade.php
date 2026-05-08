@extends('layouts.clinical')
@section('title', 'Transferencia ' . $transferenciaProducto->folio)
@section('page-title', 'Detalle de Transferencia')

@section('content')
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>{{ $transferenciaProducto->folio }}</h1>
      <nav aria-label="breadcrumb"><ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('ADM.TransferenciasProducto.index') }}">Transferencias</a></li>
        <li class="breadcrumb-item active">{{ $transferenciaProducto->folio }}</li>
      </ol></nav>
    </div>
    @php
      $badge = match($transferenciaProducto->estatus) {
        'pendiente'  => 'bg-warning text-dark',
        'completada' => 'bg-success',
        'rechazada'  => 'bg-danger',
        default      => 'bg-secondary',
      };
    @endphp
    <span class="badge {{ $badge }}" style="font-size:14px;padding:8px 14px;">
      {{ ucfirst($transferenciaProducto->estatus) }}
    </span>
  </div>
</div>

@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

<div class="row g-3">
  <div class="col-lg-8">
    <div class="content-card mb-3">
      <div class="card-header-custom"><h5><i class="fas fa-boxes me-2 text-muted"></i>Detalle del Artículo</h5></div>
      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-6">
            <div class="text-muted small">Producto</div>
            <div class="fw-bold">{{ $transferenciaProducto->inventario->nombre ?? '—' }}</div>
            @if($transferenciaProducto->inventario)
              <code style="font-size:11px;">{{ $transferenciaProducto->inventario->sku }}</code>
            @endif
          </div>
          <div class="col-md-3">
            <div class="text-muted small">Unidad de Medida</div>
            <div class="fw-bold">{{ $transferenciaProducto->inventario->unidad ?? '—' }}</div>
          </div>
          <div class="col-md-3">
            <div class="text-muted small">Cantidad</div>
            <div style="font-size:22px;font-weight:800;color:var(--mk-primary);">
              {{ $transferenciaProducto->cantidad }}
            </div>
          </div>
        </div>

        <hr>

        <div class="d-flex align-items-center gap-3 py-2">
          <div class="text-center">
            <div class="text-muted small">Origen</div>
            <div class="fw-bold">{{ $transferenciaProducto->area_origen }}</div>
          </div>
          <div style="flex:1;text-align:center;">
            <i class="fas fa-long-arrow-alt-right" style="font-size:24px;color:var(--mk-primary);"></i>
          </div>
          <div class="text-center">
            <div class="text-muted small">Destino</div>
            <div class="fw-bold">{{ $transferenciaProducto->area_destino }}</div>
          </div>
        </div>

        <hr>

        <div>
          <div class="text-muted small mb-1">Motivo</div>
          <div>{{ $transferenciaProducto->motivo }}</div>
        </div>

        @if($transferenciaProducto->notas_respuesta)
        <div class="mt-3 p-3" style="background:var(--mk-bg);border-radius:8px;">
          <div class="text-muted small mb-1">Respuesta de Almacén</div>
          <div>{{ $transferenciaProducto->notas_respuesta }}</div>
        </div>
        @endif
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="content-card mb-3">
      <div class="card-body">
        <table class="table table-sm table-borderless mb-0" style="font-size:13px;">
          <tr><td class="text-muted">Folio:</td><td><strong>{{ $transferenciaProducto->folio }}</strong></td></tr>
          <tr><td class="text-muted">Solicitado por:</td><td>{{ $transferenciaProducto->solicitadoPor->name ?? '—' }}</td></tr>
          <tr><td class="text-muted">Fecha solicitud:</td><td>{{ $transferenciaProducto->created_at->format('d/m/Y H:i') }}</td></tr>
          @if($transferenciaProducto->atendidoPor)
          <tr><td class="text-muted">Atendido por:</td><td>{{ $transferenciaProducto->atendidoPor->name }}</td></tr>
          @endif
          @if($transferenciaProducto->inventario)
          <tr><td class="text-muted">Existencia actual:</td>
            <td>
              <strong>{{ $transferenciaProducto->inventario->stock_actual }}</strong>
              <span class="text-muted ms-1">{{ $transferenciaProducto->inventario->unidad }}</span>
            </td>
          </tr>
          @endif
        </table>
      </div>
    </div>

    @if($transferenciaProducto->estatus === 'pendiente')
    <div class="content-card mb-3">
      <div class="card-header-custom"><h6>Atender Solicitud</h6></div>
      <div class="card-body">
        <form method="POST" action="{{ route('ADM.TransferenciasProducto.complete', $transferenciaProducto) }}" class="mb-3">
          @csrf
          <div class="mb-2">
            <label class="form-label small">Notas (opcional)</label>
            <input type="text" name="notas_respuesta" class="form-control form-control-sm"
                   placeholder="Observaciones del traslado...">
          </div>
          <button class="btn btn-success w-100">
            <i class="fas fa-check me-2"></i>Confirmar Transferencia
          </button>
        </form>

        <form method="POST" action="{{ route('ADM.TransferenciasProducto.reject', $transferenciaProducto) }}">
          @csrf
          <div class="mb-2">
            <input type="text" name="notas_respuesta" class="form-control form-control-sm"
                   placeholder="Motivo del rechazo..." required>
          </div>
          <button class="btn btn-danger w-100"><i class="fas fa-times me-2"></i>Rechazar</button>
        </form>
      </div>
    </div>
    @endif

    @if($transferenciaProducto->inventario)
    <a href="{{ route('ADM.Inventario.show', $transferenciaProducto->inventario) }}"
       class="btn btn-outline-mk w-100">
      <i class="fas fa-history me-2"></i>Ver Kardex del Artículo
    </a>
    @endif
  </div>
</div>
@endsection
