@extends('layouts.clinical')
@section('title', 'Orden ' . $ordenCompra->folio_orden)
@section('page-title', 'Orden de Compra')

@section('content')
<div class="page-header d-print-none">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>{{ $ordenCompra->folio_orden }}</h1>
      <p class="text-muted small">{{ $ordenCompra->proveedor_nombre }} · {{ $ordenCompra->fecha_orden?->format('d/m/Y') ?? '—' }}</p>
    </div>
    <button onclick="window.print()" class="btn btn-outline-secondary btn-sm"><i class="fas fa-print me-1"></i>Imprimir</button>
  </div>
</div>

@if(session('success'))<div class="alert alert-success d-print-none">{{ session('success') }}</div>@endif
@if(session('error'))<div class="alert alert-danger d-print-none">{{ session('error') }}</div>@endif

@if($ordenCompra->es_compra_mayor)
<div class="gate-warning d-print-none">
  <i class="fas fa-exclamation-triangle me-2"></i>
  <strong>Compra Mayor:</strong> Se requieren 3 cotizaciones para autorizar. Actualmente: {{ $ordenCompra->cotizaciones->count() }}/3
</div>
@endif

<div class="row g-3">
  <div class="col-lg-8">
    {{-- Artículos --}}
    <div class="content-card mb-3">
      <div class="card-header-custom"><h5>Artículos de la Orden</h5></div>
      <div class="card-body p-0">
        <table class="table mk-table mb-0">
          <thead><tr><th>#</th><th>Producto</th><th>Unidad</th><th class="text-center">Cant.</th><th class="text-end">Precio Unit.</th><th class="text-end">Subtotal</th></tr></thead>
          <tbody>
            @foreach($ordenCompra->articulos as $i => $art)
            <tr>
              <td>{{ $i+1 }}</td>
              <td>
                <strong>{{ $art->nombre ?? $art->descripcion }}</strong>
                @if($art->nombre && $art->descripcion && $art->descripcion !== $art->nombre)
                  <small class="d-block text-muted">{{ $art->descripcion }}</small>
                @endif
              </td>
              <td>{{ $art->unidad }}</td>
              <td class="text-center">{{ $art->cantidad }}</td>
              <td class="text-end">${{ number_format((float)$art->precio_unitario, 2) }}</td>
              <td class="text-end"><strong>${{ number_format((float)$art->subtotal, 2) }}</strong></td>
            </tr>
            @endforeach
          </tbody>
          <tfoot>
            <tr style="background:var(--mk-bg);"><td colspan="5"><strong>TOTAL</strong></td>
              <td class="text-end"><strong style="color:var(--mk-primary);">${{ number_format((float)$ordenCompra->monto_total, 2) }}</strong></td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>

    {{-- Justificación --}}
    <div class="content-card mb-3">
      <div class="card-header-custom"><h5>Justificación</h5></div>
      <div class="card-body"><p class="mb-0">{{ $ordenCompra->justificacion }}</p></div>
    </div>

    {{-- Cotizaciones (solo compras mayores) --}}
    @if($ordenCompra->es_compra_mayor)
    <div class="content-card mb-3">
      <div class="card-header-custom d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-file-invoice me-2 text-muted"></i>Cotizaciones ({{ $ordenCompra->cotizaciones->count() }}/3)</h5>
      </div>
      <div class="card-body">
        @foreach($ordenCompra->cotizaciones as $c)
        <div class="d-flex justify-content-between align-items-center p-2 mb-2" style="background:var(--mk-bg);border-radius:6px;">
          <div>
            <strong>{{ $c->proveedor_nombre }}</strong>
            <span class="text-muted ms-2 small">{{ $c->fecha_cotizacion->format('d/m/Y') }}</span>
          </div>
          <div>
            <strong>${{ number_format((float)$c->monto_total, 2) }}</strong>
            @if($c->ruta_documento)
              <a href="{{ Storage::url($c->ruta_documento) }}" target="_blank" class="btn btn-sm btn-outline-secondary ms-2"><i class="fas fa-file-pdf"></i></a>
            @endif
          </div>
        </div>
        @endforeach

        @canWrite
        @if($ordenCompra->cotizaciones->count() < 3 && $ordenCompra->estatus !== 'autorizada')
        <form method="POST" action="{{ route('ADM.OrdenesCompra.cotizacion.store', $ordenCompra) }}" enctype="multipart/form-data" class="mt-3 p-3" style="background:var(--mk-bg);border-radius:6px;">
          @csrf
          <h6 class="mb-3">Adjuntar Cotización {{ $ordenCompra->cotizaciones->count() + 1 }}</h6>
          <div class="row g-2">
            <div class="col-md-6"><label class="form-label">Proveedor *</label>
              <input type="text" name="proveedor_nombre" class="form-control form-control-sm" required></div>
            <div class="col-md-3"><label class="form-label">RFC</label>
              <input type="text" name="proveedor_rfc" class="form-control form-control-sm" maxlength="13"></div>
            <div class="col-md-3"><label class="form-label">Monto Total *</label>
              <input type="number" name="monto_total" class="form-control form-control-sm" step="0.01" min="0.01" required></div>
            <div class="col-md-4"><label class="form-label">Fecha Cotización *</label>
              <input type="date" name="fecha_cotizacion" class="form-control form-control-sm" value="{{ now()->format('Y-m-d') }}" required></div>
            <div class="col-md-8"><label class="form-label">Documento (PDF/imagen) *</label>
              <input type="file" name="documento" class="form-control form-control-sm" accept=".pdf,.jpg,.jpeg,.png" required></div>
            <div class="col-12">
              <button type="submit" class="btn btn-sm btn-primary-mk"><i class="fas fa-upload me-1"></i>Adjuntar Cotización</button>
            </div>
          </div>
        </form>
        @endif
        @endcanWrite
      </div>
    </div>
    @endif
  </div>

  <div class="col-lg-4">
    <div class="content-card mb-3">
      <div class="card-body">
        <table class="table table-sm table-borderless mb-0" style="font-size:13px;">
          <tr><td class="text-muted">Folio:</td><td><strong>{{ $ordenCompra->folio_orden }}</strong></td></tr>
          <tr><td class="text-muted">Requisición:</td><td>
            @if($ordenCompra->requisicion_id)
              <a href="{{ route('Requisiciones.show', $ordenCompra->requisicion_id) }}" style="color:var(--mk-primary);text-decoration:none;">
                {{ $ordenCompra->requisicion->folio_requisicion ?? $ordenCompra->requisicion_id }}
              </a>
            @else
              <span class="text-muted">—</span>
            @endif
          </td></tr>
          <tr><td class="text-muted">Proveedor:</td><td>{{ $ordenCompra->proveedor_nombre }}</td></tr>
          @if($ordenCompra->proveedor_rfc)
          <tr><td class="text-muted">RFC:</td><td>{{ $ordenCompra->proveedor_rfc }}</td></tr>
          @endif
          <tr><td class="text-muted">Fecha:</td><td>{{ $ordenCompra->fecha_orden?->format('d/m/Y') ?? '—' }}</td></tr>
          @if($ordenCompra->autorizadoPor)
          <tr><td class="text-muted">Autorizado por:</td><td>{{ $ordenCompra->autorizadoPor->name }}</td></tr>
          <tr><td class="text-muted">Autorizado el:</td><td>{{ $ordenCompra->autorizado_en?->format('d/m/Y') ?? '—' }}</td></tr>
          @endif
        </table>
      </div>
    </div>

    {{-- Botón autorizar — solo Dirección --}}
    @if(in_array($ordenCompra->estatus, ['cotizada','pendiente_cotizaciones']) && in_array(auth()->user()->personal?->rol_clave, ['director','director_admin','admin']))
    <div class="content-card mb-3 d-print-none">
      <div class="card-body">
        @if($ordenCompra->hasRequiredQuotations())
          <form method="POST" action="{{ route('ADM.OrdenesCompra.authorize', $ordenCompra) }}">
            @csrf
            <button class="btn btn-success w-100"><i class="fas fa-check me-2"></i>Autorizar Orden de Compra</button>
          </form>
        @else
          <button class="btn btn-secondary w-100" disabled title="Se requieren 3 cotizaciones para compras mayores">
            <i class="fas fa-lock me-2"></i>Autorizar (requiere 3 cotizaciones)
          </button>
        @endif
      </div>
    </div>
    @endif

    @canWrite
    @if($ordenCompra->estatus === 'autorizada')
    <a href="{{ route('ADM.RecepcionesAlmacen.create', ['orden_compra_id' => $ordenCompra->id]) }}" class="btn btn-primary-mk w-100 mb-2">
      <i class="fas fa-warehouse me-2"></i>Registrar Recepción
    </a>
    @endif
    @endcanWrite
  </div>
</div>
@endsection
