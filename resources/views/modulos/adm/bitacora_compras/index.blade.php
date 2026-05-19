@extends('layouts.clinical')
@section('title', 'Bitácora de Compras')
@section('page-title', 'Bitácora de Compras')

@section('content')
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Bitácora de Compras</h1>
      <p class="text-muted mb-0">Trazabilidad completa del flujo de egresos: OC → Almacén → CFDI → Pago</p>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('ADM.BitacoraCompras.pdf', request()->query()) }}" target="_blank" class="btn btn-primary-mk">
        <i class="fas fa-file-pdf me-2"></i>Exportar PDF
      </a>
    </div>
  </div>
</div>

{{-- KPIs --}}
<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="content-card">
      <div class="card-body p-4 d-flex align-items-center gap-3">
        <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width:48px;height:48px;background:rgba(139,26,43,.1);">
          <i class="fas fa-shopping-cart" style="color:var(--mk-primary);font-size:20px;"></i>
        </div>
        <div>
          <p class="text-uppercase fw-bold text-muted mb-0" style="font-size:10px;letter-spacing:1px;">Total Pagado</p>
          <h4 class="fw-bold mb-0">{{ $totalAcumulado ?? '$0.00' }}</h4>
          <p class="text-muted mb-0" style="font-size:11px;">egresos confirmados</p>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="content-card">
      <div class="card-body p-4 d-flex align-items-center gap-3">
        <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width:48px;height:48px;background:#fef3c7;">
          <i class="fas fa-credit-card" style="color:#92400e;font-size:20px;"></i>
        </div>
        <div>
          <p class="text-uppercase fw-bold text-muted mb-0" style="font-size:10px;letter-spacing:1px;">Sin Pago</p>
          <h4 class="fw-bold mb-0">{{ $pendientesPago ?? 0 }}</h4>
          <p class="text-muted mb-0" style="font-size:11px;">órdenes pendientes</p>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="content-card">
      <div class="card-body p-4 d-flex align-items-center gap-3">
        <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width:48px;height:48px;background:#d1fae5;">
          <i class="fas fa-truck" style="color:#065f46;font-size:20px;"></i>
        </div>
        <div>
          <p class="text-uppercase fw-bold text-muted mb-0" style="font-size:10px;letter-spacing:1px;">Último Proveedor</p>
          <h5 class="fw-bold mb-0">{{ $ultimoProveedor ?? '—' }}</h5>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- Filtros --}}
<div class="content-card mb-4">
  <div class="card-body p-4">
    <form method="GET" action="{{ route('ADM.BitacoraCompras.index') }}" class="row g-3 align-items-end">
      <div class="col-md-2">
        <label class="form-label fw-bold text-uppercase" style="font-size:10px;letter-spacing:1px;">Rango</label>
        <select name="rango" class="form-select">
          <option value="mes1" {{ request('rango','mes1') === 'mes1' ? 'selected' : '' }}>Últimos 30 días</option>
          <option value="dias7" {{ request('rango') === 'dias7' ? 'selected' : '' }}>Últimos 7 días</option>
          <option value="mes_actual" {{ request('rango') === 'mes_actual' ? 'selected' : '' }}>Este mes</option>
          <option value="anio" {{ request('rango') === 'anio' ? 'selected' : '' }}>Este año</option>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label fw-bold text-uppercase" style="font-size:10px;letter-spacing:1px;">Proveedor</label>
        <input type="text" name="proveedor" class="form-control" placeholder="Buscar por nombre…" value="{{ request('proveedor') }}">
      </div>
      <div class="col-md-2">
        <label class="form-label fw-bold text-uppercase" style="font-size:10px;letter-spacing:1px;">Forma de Pago</label>
        <select name="forma_pago" class="form-select">
          <option value="">Todas</option>
          <option value="Transferencia" {{ request('forma_pago') === 'Transferencia' ? 'selected' : '' }}>Transferencia</option>
          <option value="Efectivo" {{ request('forma_pago') === 'Efectivo' ? 'selected' : '' }}>Efectivo</option>
          <option value="Cheque" {{ request('forma_pago') === 'Cheque' ? 'selected' : '' }}>Cheque</option>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label fw-bold text-uppercase" style="font-size:10px;letter-spacing:1px;">Estatus</label>
        <select name="estatus" class="form-select">
          <option value="">Todos</option>
          <option value="COMPLETADA" {{ request('estatus') === 'COMPLETADA' ? 'selected' : '' }}>Completada</option>
          <option value="PENDIENTE" {{ request('estatus') === 'PENDIENTE' ? 'selected' : '' }}>Pendiente</option>
          <option value="CANCELADA" {{ request('estatus') === 'CANCELADA' ? 'selected' : '' }}>Cancelada</option>
          <option value="EN PROCESO" {{ request('estatus') === 'EN PROCESO' ? 'selected' : '' }}>En Proceso</option>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label fw-bold text-uppercase" style="font-size:10px;letter-spacing:1px;">Estado Pago</label>
        <select name="estado_pago" class="form-select">
          <option value="">Todos</option>
          <option value="Con Pago" {{ request('estado_pago') === 'Con Pago' ? 'selected' : '' }}>Con Pago</option>
          <option value="Sin Pago" {{ request('estado_pago') === 'Sin Pago' ? 'selected' : '' }}>Sin Pago</option>
        </select>
      </div>
      <div class="col-md-1">
        <button type="submit" class="btn btn-primary-mk w-100"><i class="fas fa-search"></i></button>
      </div>
    </form>
  </div>
</div>

{{-- Tabla --}}
<div class="content-card" x-data="{ expandido: null }">
  <div class="card-body p-0">
    <div class="d-flex justify-content-between align-items-center px-4 py-3 border-bottom">
      <h5 class="fw-bold mb-0">Listado de Órdenes</h5>
      <p class="text-muted mb-0" style="font-size:12px;">
        {{ $desde ?? 1 }}–{{ $hasta ?? 0 }} de {{ $totalResultados ?? 0 }} resultados
      </p>
    </div>

    <div class="table-container">
      <table class="table mk-table mb-0">
        <thead>
          <tr>
            <th>Orden</th>
            <th>Proveedor</th>
            <th>Fecha</th>
            <th>Monto OC</th>
            <th>Trazabilidad</th>
            <th>Estado CFDI</th>
            <th>Estatus</th>
            <th style="width:50px;"></th>
          </tr>
        </thead>
        <tbody>
          @forelse($ordenes ?? [] as $o)
          @php
            $estatusColors = ['COMPLETADA'=>'badge-active','PENDIENTE'=>'badge-pending','CANCELADA'=>'badge-inactive','EN PROCESO'=>'badge-pending'];
            $cfdiColors = ['PENDIENTE'=>'text-warning','VALIDADO'=>'text-success','RECHAZADO'=>'text-danger'];
          @endphp
          <tr class="cursor-pointer" @click="expandido = expandido === {{ $o->id ?? $loop->index }} ? null : {{ $o->id ?? $loop->index }}">
            <td>
              <span class="cell-folio">{{ $o->numero ?? $o->folio_orden ?? '—' }}</span>
              @if(($o->cfdi_estado ?? null) === 'PENDIENTE')
                <br><small class="text-warning"><i class="fas fa-clock me-1"></i>CFDI Pendiente</small>
              @elseif(($o->cfdi_estado ?? null) === 'VALIDADO')
                <br><small class="text-success"><i class="fas fa-check-circle me-1"></i>CFDI Validado</small>
              @elseif(($o->cfdi_estado ?? null) === 'RECHAZADO')
                <br><small class="text-danger"><i class="fas fa-times-circle me-1"></i>CFDI Rechazado</small>
              @endif
            </td>
            <td>{{ $o->proveedor_nombre ?? '—' }}</td>
            <td>{{ $o->fecha_orden ?? '—' }}</td>
            <td><strong>${{ number_format($o->monto_total ?? 0, 2) }}</strong></td>
            <td>
              {{-- Pipeline visual --}}
              <div class="d-flex align-items-center gap-1">
                @foreach(['OC' => 'book-open', 'Almacén' => 'box', 'CFDI' => 'file-alt', 'Validado' => 'file-check', 'Pago' => 'money-bill'] as $etapa => $icon)
                @php $done = match($etapa) {
                  'OC' => true,
                  'Almacén' => !empty($o->recepcion_almacen_id),
                  'CFDI' => !empty($o->cfdi_id),
                  'Validado' => ($o->cfdi_estado ?? '') === 'VALIDADO',
                  'Pago' => !empty($o->transferencia_id),
                }; @endphp
                <span title="{{ $etapa }}" class="rounded-circle d-flex align-items-center justify-content-center"
                      style="width:22px;height:22px;background:{{ $done ? '#d1fae5' : '#f1f5f9' }};font-size:9px;color:{{ $done ? '#065f46' : '#94a3b8' }};">
                  <i class="fas fa-{{ $icon }}"></i>
                </span>
                @if(!$loop->last)<div style="width:10px;height:1px;background:{{ $done ? '#6ee7b7' : '#e2e8f0' }};"></div>@endif
                @endforeach
              </div>
            </td>
            <td>{{ $o->cfdi_estado ?? '—' }}</td>
            <td>
              <span class="badge badge-status {{ $estatusColors[$o->estatus ?? ''] ?? 'badge-pending' }}">
                {{ $o->estatus ?? '—' }}
              </span>
            </td>
            <td class="text-center" @click.stop>
              <a href="{{ route('ADM.OrdenesCompra.show', $o->id ?? 0) }}" class="act-btn" title="Ver detalle">
                <i class="fas fa-external-link-alt"></i>
              </a>
            </td>
          </tr>
          {{-- Fila expandida --}}
          <tr x-show="expandido === {{ $o->id ?? $loop->index }}" x-cloak>
            <td colspan="8" style="background:#f8fafc;padding:16px 24px;">
              <div class="row g-4">
                <div class="col-md-4">
                  <p class="text-uppercase fw-bold text-muted mb-2" style="font-size:10px;letter-spacing:1px;"><i class="fas fa-box me-1"></i>Entrada Almacén</p>
                  @if(!empty($o->recepcion_almacen_id))
                    <p class="text-success fw-bold mb-0"><i class="fas fa-check-circle me-1"></i>Recepción confirmada</p>
                  @else
                    <p class="text-warning mb-0"><i class="fas fa-exclamation-circle me-1"></i>Pendiente de recepción</p>
                  @endif
                </div>
                <div class="col-md-4">
                  <p class="text-uppercase fw-bold text-muted mb-2" style="font-size:10px;letter-spacing:1px;"><i class="fas fa-file-alt me-1"></i>Comprobantes Fiscales</p>
                  @if(empty($o->cfdi_estado))
                    <p class="text-muted mb-0">Sin CFDI adjunto</p>
                  @else
                    <p class="mb-0">Estado: <strong>{{ $o->cfdi_estado }}</strong></p>
                    @if(!empty($o->cfdi_tiene_xml))<a href="{{ route('ADM.ValidacionCfdi.archivo', [$o->cfdi_id ?? 0, 'xml']) }}" target="_blank" class="badge bg-primary me-1">XML</a>@endif
                    @if(!empty($o->cfdi_tiene_pdf))<a href="{{ route('ADM.ValidacionCfdi.archivo', [$o->cfdi_id ?? 0, 'pdf']) }}" target="_blank" class="badge bg-danger">PDF</a>@endif
                  @endif
                </div>
                <div class="col-md-4">
                  <p class="text-uppercase fw-bold text-muted mb-2" style="font-size:10px;letter-spacing:1px;"><i class="fas fa-money-bill me-1"></i>Pagos Bancarios</p>
                  @if(empty($o->transferencia_id))
                    <p class="text-warning mb-0"><i class="fas fa-exclamation-circle me-1"></i>Sin pagos registrados</p>
                  @else
                    <p class="text-success fw-bold mb-0"><i class="fas fa-check-circle me-1"></i>Pago registrado</p>
                  @endif
                </div>
              </div>
            </td>
          </tr>
          @empty
          <tr><td colspan="8" class="text-center py-5 text-muted"><i class="fas fa-shopping-cart fa-2x mb-2 d-block opacity-25"></i>No hay órdenes que coincidan con los filtros</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

@if(isset($ordenes) && method_exists($ordenes, 'links'))
<div class="d-flex justify-content-center mt-4">{{ $ordenes->links() }}</div>
@endif
@endsection

@push('styles')
<style>
  [x-cloak] { display: none !important; }
  .cursor-pointer { cursor: pointer; }
</style>
@endpush
