@extends('layouts.clinical')
@section('title', 'Autorizar Compras')
@section('page-title', 'Autorizar Compras')

@section('content')
<div class="page-header">
  <h1>Autorizar Compras — {{ $rolLabel ?? auth()->user()->name }}</h1>
</div>

<div class="row g-4">
  {{-- Columna izquierda: lista pendientes + historial --}}
  <div class="col-md-4">
    {{-- Órdenes pendientes --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h5 class="fw-bold mb-0" style="color:#134e4a;">Órdenes Pendientes</h5>
      <small class="text-muted fw-bold text-uppercase" style="letter-spacing:1px;">{{ count($pendingOrders ?? []) }} SOLICITUDES</small>
    </div>

    @forelse($pendingOrders ?? [] as $order)
    <a href="{{ route('ADM.AutorizarCompra.index', ['orden' => $order->id]) }}"
       class="content-card d-block mb-3 text-decoration-none"
       style="border-left:4px solid {{ ($selectedOrder->id ?? null) === $order->id ? 'var(--mk-primary)' : 'transparent' }};opacity:{{ ($selectedOrder->id ?? null) === $order->id ? '1' : '0.8' }};">
      <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-start mb-2">
          <h6 class="fw-bold mb-0">{{ $order->folio_orden }}</h6>
          <span class="badge bg-warning text-dark">Pendiente</span>
        </div>
        <div class="row g-1 text-muted" style="font-size:12px;">
          <div class="col-6">Fecha: <span class="text-dark">{{ $order->fecha_orden }}</span></div>
          <div class="col-6 text-end">Monto: <strong class="text-dark">${{ number_format($order->monto_total ?? 0, 2) }}</strong></div>
          <div class="col-12 text-truncate">Proveedor: <span class="text-dark">{{ $order->proveedor_nombre }}</span></div>
        </div>
      </div>
    </a>
    @empty
    <div class="text-center py-4 text-muted"><i class="fas fa-inbox fa-2x mb-2 d-block opacity-50"></i>Sin órdenes pendientes</div>
    @endforelse

    {{-- Historial reciente --}}
    @if(!empty($recentHistory))
    <div class="content-card mt-4" style="background:#f0fdfa;">
      <div class="card-body p-4">
        <p class="fw-bold text-uppercase mb-3" style="font-size:10px;letter-spacing:1px;color:#0f766e;">Historial Reciente (Hoy)</p>
        @foreach($recentHistory as $entry)
        <div class="d-flex justify-content-between align-items-center mb-2">
          <div>
            <p class="fw-bold mb-0" style="color:#134e4a;">{{ $entry->folio_orden }}</p>
            <p class="text-muted mb-0" style="font-size:11px;">{{ $entry->hora ?? '' }}</p>
          </div>
          <span class="fw-bold {{ $entry->estado === 'Autorizado' ? 'text-success' : 'text-danger' }}" style="font-size:12px;">
            <i class="fas {{ $entry->estado === 'Autorizado' ? 'fa-check-circle' : 'fa-times-circle' }} me-1"></i>
            {{ $entry->estado }}
          </span>
        </div>
        @endforeach
      </div>
    </div>
    @endif
  </div>

  {{-- Columna derecha: detalle --}}
  <div class="col-md-8">
    @if(!isset($selectedOrder) || !$selectedOrder)
    <div class="content-card">
      <div class="card-body d-flex flex-column align-items-center justify-content-center py-5 text-center" style="min-height:360px;">
        <div class="rounded-circle d-flex align-items-center justify-content-center mb-3" style="width:64px;height:64px;background:#f0fdfa;color:#0f766e;">
          <i class="fas fa-inbox fa-2x"></i>
        </div>
        <h5 class="fw-bold">No hay órdenes pendientes por autorizar</h5>
        <p class="text-muted">Cuando existan órdenes en estado pendiente, aparecerán aquí para su revisión y decisión.</p>
      </div>
    </div>
    @else
    @php $order = $selectedOrder; @endphp
    <div class="content-card mb-4">
      <div class="card-body p-5">
        <div class="d-flex justify-content-between align-items-start mb-4">
          <div>
            <p class="text-uppercase fw-bold mb-1" style="font-size:10px;letter-spacing:1px;color:#0f766e;">Detalle de Orden de Compra</p>
            <h2 class="fw-bold mb-0">{{ $order->folio_orden }}</h2>
            <div class="d-flex gap-4 mt-3" style="font-size:12px;color:#64748b;">
              @if(!empty($order->requisicion))<span><i class="fas fa-clipboard-list me-1"></i>Requisición: {{ $order->requisicion->folio_requisicion ?? '—' }}</span>@endif
              @if(!empty($order->fecha_limite))<span><i class="fas fa-calendar-alt me-1"></i>Límite: {{ $order->fecha_limite }}</span>@endif
            </div>
            @if(!empty($order->justificacion))
            <div class="mt-3 p-3 rounded-3" style="background:#f0fdfa;border:1px solid #a7f3d0;">
              <p class="fw-bold mb-1" style="font-size:10px;text-transform:uppercase;letter-spacing:1px;color:#0f766e;">Justificación</p>
              <p class="mb-0" style="font-size:13px;color:#374151;">{{ $order->justificacion }}</p>
            </div>
            @endif
          </div>
          <div class="text-end">
            <p class="text-muted mb-1" style="font-size:10px;text-transform:uppercase;letter-spacing:1px;">Proveedor</p>
            <h5 class="fw-bold mb-0" style="color:#134e4a;">{{ $order->proveedor_nombre }}</h5>
            @if(!empty($order->rfc_proveedor))<p class="text-muted mb-0" style="font-size:12px;">RFC: {{ $order->rfc_proveedor }}</p>@endif
          </div>
        </div>

        {{-- Tabla de artículos --}}
        <table class="table mb-4">
          <thead>
            <tr class="border-bottom">
              <th class="fw-bold text-uppercase pb-2" style="font-size:10px;letter-spacing:1px;color:#94a3b8;">Cant.</th>
              <th class="fw-bold text-uppercase pb-2" style="font-size:10px;letter-spacing:1px;color:#94a3b8;">Unidad</th>
              <th class="fw-bold text-uppercase pb-2" style="font-size:10px;letter-spacing:1px;color:#94a3b8;">Descripción</th>
              <th class="fw-bold text-uppercase pb-2 text-end" style="font-size:10px;letter-spacing:1px;color:#94a3b8;">P. Unitario</th>
              <th class="fw-bold text-uppercase pb-2 text-end" style="font-size:10px;letter-spacing:1px;color:#94a3b8;">Subtotal</th>
            </tr>
          </thead>
          <tbody>
            @foreach($order->articulos ?? [] as $item)
            @php $subtotal = ($item->cantidad ?? 0) * ($item->precio_unitario ?? 0); @endphp
            <tr>
              <td class="fw-bold">{{ $item->cantidad }}</td>
              <td class="text-muted">{{ $item->unidad ?? '—' }}</td>
              <td>
                <strong>{{ $item->descripcion ?? $item->suministro->nombre ?? '—' }}</strong>
                @if(!empty($item->fecha_caducidad))<br><small class="text-muted">Cad: {{ $item->fecha_caducidad }}</small>@endif
              </td>
              <td class="text-end">${{ number_format($item->precio_unitario ?? 0, 2) }}</td>
              <td class="text-end fw-bold">${{ number_format($subtotal, 2) }}</td>
            </tr>
            @endforeach
          </tbody>
        </table>

        {{-- Totales --}}
        <div class="d-flex justify-content-end">
          <div class="p-4 rounded-3" style="background:#f8fafc;min-width:280px;">
            @php
              $subtotal = $order->articulos->sum(fn($i) => ($i->cantidad ?? 0) * ($i->precio_unitario ?? 0));
              $iva = $subtotal * 0.16;
              $total = $subtotal + $iva;
            @endphp
            <div class="d-flex justify-content-between mb-2 text-muted" style="font-size:13px;"><span>Subtotal</span><span>${{ number_format($subtotal, 2) }}</span></div>
            <div class="d-flex justify-content-between mb-2 text-muted border-bottom pb-2" style="font-size:13px;"><span>IVA (16%)</span><span>${{ number_format($iva, 2) }}</span></div>
            <div class="d-flex justify-content-between align-items-baseline">
              <span class="fw-bold" style="font-size:18px;color:#134e4a;">Total</span>
              <span class="fw-bold" style="font-size:28px;color:#134e4a;">${{ number_format($total, 2) }}</span>
            </div>
          </div>
        </div>
      </div>

      {{-- Formulario decisión --}}
      <div class="border-top p-5 row g-4" style="background:#f8fafc;">
        <div class="col-md-6">
          <label class="form-label fw-bold text-uppercase mb-2" style="font-size:10px;letter-spacing:1px;">Motivo de Rechazo (Opcional)</label>
          <form method="POST" action="{{ route('ADM.AutorizarCompra.rechazar', $order->id) }}" id="formRechazar">
            @csrf @method('PATCH')
            <textarea name="reason" class="form-control mb-3" rows="3" placeholder="Especifique el motivo en caso de rechazar…"></textarea>
            <input type="password" name="password" class="form-control mb-3" placeholder="Confirmar contraseña ••••••••" required>
            <button type="submit" class="btn w-100 fw-bold text-uppercase" style="border:2px solid #dc2626;color:#dc2626;font-size:11px;letter-spacing:1px;">
              Rechazar
            </button>
          </form>
        </div>
        <div class="col-md-6">
          <form method="POST" action="{{ route('ADM.AutorizarCompra.autorizar', $order->id) }}" id="formAutorizar">
            @csrf @method('PATCH')
            <label class="form-label fw-bold text-uppercase mb-2" style="font-size:10px;letter-spacing:1px;">Confirmar contraseña</label>
            <input type="password" name="password" class="form-control mb-3" placeholder="••••••••" required>
            <button type="submit" class="btn w-100 fw-bold text-uppercase mt-4" style="background:#134e4a;color:white;font-size:11px;letter-spacing:1px;">
              <i class="fas fa-check-circle me-2"></i>Autorizar
            </button>
          </form>
        </div>
      </div>
    </div>

    {{-- Impacto presupuestal --}}
    @if(isset($insights['budgetImpact']))
    @php $bi = $insights['budgetImpact']; @endphp
    <div class="content-card" style="border:1px solid #a7f3d0;background:#f0fdfa;">
      <div class="card-body p-4 d-flex align-items-center gap-4">
        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:56px;height:56px;background:#d1fae5;color:#0f766e;">
          <i class="fas fa-chart-line fa-lg"></i>
        </div>
        <div>
          <p class="fw-bold mb-0" style="font-size:10px;text-transform:uppercase;letter-spacing:1px;color:#0f766e;">Impacto Presupuestal</p>
          <h5 class="fw-bold mb-1">{{ number_format($bi['porcentajeEjecutado'] ?? 0, 2) }}% ejecutado del presupuesto total</h5>
          <p class="text-muted mb-0" style="font-size:13px;">${{ number_format($bi['totalEjecutado'] ?? 0, 2) }} de ${{ number_format($bi['presupuestoTotal'] ?? 0, 2) }} en {{ $bi['periodoLabel'] ?? 'este periodo' }}</p>
        </div>
      </div>
    </div>
    @endif
    @endif
  </div>
</div>
@endsection
