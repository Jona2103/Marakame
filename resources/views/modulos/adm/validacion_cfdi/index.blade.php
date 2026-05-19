@extends('layouts.clinical')
@section('title', 'Validación CFDI')
@section('page-title', 'Validación de Comprobantes Fiscales')

@section('content')
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Validación de Comprobantes Fiscales (CFDI)</h1>
      <p class="text-muted mb-0">Órdenes de compra con CFDI cargado. Todos los CFDIs deben estar validados para habilitar el pago.</p>
    </div>
  </div>
</div>

{{-- Banner informativo --}}
<div class="alert d-flex align-items-center gap-3 mb-4" style="background:#ecfdf5;border:1px solid #a7f3d0;border-radius:12px;">
  <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0" style="width:36px;height:36px;background:#d1fae5;">
    <i class="fas fa-lock" style="color:#047857;"></i>
  </div>
  <div>
    <p class="fw-bold mb-0" style="color:#064e3b;">Esta pantalla es la llave para el paso siguiente</p>
    <p class="mb-0" style="font-size:12px;color:#065f46;">Solo las órdenes con <strong>todos</strong> sus CFDIs en estado <strong>Validado</strong> quedan habilitadas para Transferencia Bancaria.</p>
  </div>
</div>

{{-- KPIs --}}
<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="content-card">
      <div class="card-body p-4 d-flex align-items-center gap-3">
        <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width:48px;height:48px;background:#fef3c7;">
          <i class="fas fa-clock" style="color:#92400e;font-size:20px;"></i>
        </div>
        <div>
          <p class="text-uppercase fw-bold text-muted mb-0" style="font-size:10px;letter-spacing:1px;">Pendientes de Validación</p>
          <h4 class="fw-bold mb-0">{{ $pendientes ?? 0 }}</h4>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="content-card">
      <div class="card-body p-4 d-flex align-items-center gap-3">
        <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width:48px;height:48px;background:#d1fae5;">
          <i class="fas fa-file-check" style="color:#065f46;font-size:20px;"></i>
        </div>
        <div>
          <p class="text-uppercase fw-bold text-muted mb-0" style="font-size:10px;letter-spacing:1px;">Validados este Mes</p>
          <h4 class="fw-bold mb-0">{{ $validadosMes ?? 0 }}</h4>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="content-card">
      <div class="card-body p-4 d-flex align-items-center gap-3">
        <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width:48px;height:48px;background:#fee2e2;">
          <i class="fas fa-file-times" style="color:#991b1b;font-size:20px;"></i>
        </div>
        <div>
          <p class="text-uppercase fw-bold text-muted mb-0" style="font-size:10px;letter-spacing:1px;">Rechazados</p>
          <h4 class="fw-bold mb-0">{{ $rechazados ?? 0 }}</h4>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- Filtro estado --}}
<div class="d-flex gap-2 mb-4">
  @foreach(['PENDIENTE' => 'Pendientes', 'VALIDADO' => 'Validados', 'RECHAZADO' => 'Rechazados', 'TODOS' => 'Todos'] as $val => $label)
  <a href="{{ route('ADM.ValidacionCfdi.index', array_merge(request()->query(), ['estado' => $val])) }}"
     class="btn {{ request('estado', 'PENDIENTE') === $val ? 'btn-primary-mk' : 'btn-outline-secondary' }}">
    {{ $label }}
  </a>
  @endforeach
</div>

{{-- Tabla --}}
<div class="content-card" x-data="{ expandido: null }">
  <div class="card-body p-0">
    <div class="d-flex justify-content-between align-items-center px-4 py-3 border-bottom">
      <h5 class="fw-bold mb-0">Órdenes con CFDI adjunto</h5>
      <p class="text-muted mb-0" style="font-size:12px;">{{ $totalResultados ?? 0 }} registros</p>
    </div>

    <div class="table-container">
      <table class="table mk-table mb-0">
        <thead>
          <tr>
            <th>Orden de Compra</th>
            <th>Proveedor(es)</th>
            <th>Fecha OC</th>
            <th>Monto OC</th>
            <th>Total CFDIs</th>
            <th>Estado</th>
            <th style="width:60px;"></th>
          </tr>
        </thead>
        <tbody>
          @forelse($ordenes ?? [] as $o)
          @php
            $cfdis = $o->cfdis ?? collect();
            $tieneXml = $cfdis->contains('tiene_xml', true);
            $tienePdf = $cfdis->contains('tiene_pdf', true);
            $estadoPrincipal = $cfdis->contains('estado_cfdi', 'PENDIENTE') ? 'PENDIENTE'
              : ($cfdis->contains('estado_cfdi', 'RECHAZADO') ? 'RECHAZADO' : 'VALIDADO');
            $totalCfdis = $cfdis->sum(fn($c) => (float)str_replace(['$',','], '', $c->total_cfdi ?? '0'));
            $estadoColors = ['PENDIENTE'=>'badge-pending','VALIDADO'=>'badge-active','RECHAZADO'=>'badge-inactive'];
          @endphp
          <tr class="cursor-pointer" @click="expandido = expandido === {{ $o->id ?? $loop->index }} ? null : {{ $o->id ?? $loop->index }}">
            <td>
              <span class="cell-folio">{{ $o->folio_orden ?? '—' }}</span>
              <br><small class="text-muted">{{ $cfdis->count() }} CFDI{{ $cfdis->count() !== 1 ? 's' : '' }}</small>
            </td>
            <td>{{ $o->proveedor_nombre ?? '—' }}</td>
            <td>{{ $o->fecha_orden ?? '—' }}</td>
            <td><strong>${{ number_format($o->monto_total ?? 0, 2) }}</strong></td>
            <td>
              <strong>${{ number_format($totalCfdis, 2) }}</strong>
              @if($cfdis->where('discrepancia', '!=', null)->count() > 0)
              <br><small class="text-warning"><i class="fas fa-exclamation-triangle me-1"></i>Discrepancia</small>
              @endif
            </td>
            <td>
              <span class="badge badge-status {{ $estadoColors[$estadoPrincipal] ?? 'badge-pending' }}">{{ $estadoPrincipal }}</span>
              <br>
              @if($tieneXml)<span class="badge bg-primary me-1" style="font-size:9px;">XML</span>@endif
              @if($tienePdf)<span class="badge bg-danger" style="font-size:9px;">PDF</span>@endif
            </td>
            <td class="text-center" @click.stop>
              @if($estadoPrincipal === 'PENDIENTE' && auth()->user()->hasPermission('finance', 'full'))
              <button type="button" class="act-btn text-success" title="Validar"
                      onclick="validarCfdi({{ $o->id ?? 0 }})">
                <i class="fas fa-check"></i>
              </button>
              <button type="button" class="act-btn text-danger" title="Rechazar"
                      onclick="rechazarCfdi({{ $o->id ?? 0 }})">
                <i class="fas fa-times"></i>
              </button>
              @endif
            </td>
          </tr>
          {{-- Detalle expandido --}}
          <tr x-show="expandido === {{ $o->id ?? $loop->index }}" x-cloak>
            <td colspan="7" style="background:#f8fafc;padding:16px 24px;">
              @foreach($cfdis as $cfdi)
              <div class="row g-4 p-3 mb-2 bg-white rounded-3 border">
                <div class="col-md-4">
                  <p class="fw-bold mb-1" style="color:var(--mk-primary);">{{ $cfdi->proveedor_nombre ?? '—' }}</p>
                  <p class="text-muted mb-1" style="font-size:10px;text-transform:uppercase;letter-spacing:1px;">Folio Fiscal (UUID)</p>
                  <p class="font-monospace" style="font-size:11px;word-break:break-all;">{{ $cfdi->folio_fiscal ?? '—' }}</p>
                  <div class="row g-2 mt-1">
                    <div class="col-6">
                      <p class="text-muted mb-0" style="font-size:10px;">RFC Emisor</p>
                      <p class="font-monospace mb-0">{{ $cfdi->rfc_emisor ?? '—' }}</p>
                    </div>
                    <div class="col-6">
                      <p class="text-muted mb-0" style="font-size:10px;">Fecha Emisión</p>
                      <p class="mb-0">{{ $cfdi->fecha_emision ?? '—' }}</p>
                    </div>
                  </div>
                </div>
                <div class="col-md-4">
                  <p class="text-muted mb-2" style="font-size:10px;text-transform:uppercase;letter-spacing:1px;">Desglose</p>
                  <div class="d-flex justify-content-between mb-1"><span class="text-muted">Subtotal</span><span>{{ $cfdi->subtotal ?? '—' }}</span></div>
                  <div class="d-flex justify-content-between mb-1"><span class="text-muted">IVA</span><span>{{ $cfdi->iva ?? '—' }}</span></div>
                  <div class="d-flex justify-content-between fw-bold border-top pt-1"><span>Total CFDI</span><span>{{ $cfdi->total_cfdi ?? '—' }}</span></div>
                </div>
                <div class="col-md-2">
                  <div class="mb-2">
                    @php $ec = ['PENDIENTE'=>'badge-pending','VALIDADO'=>'badge-active','RECHAZADO'=>'badge-inactive']; @endphp
                    <span class="badge badge-status {{ $ec[$cfdi->estado_cfdi ?? ''] ?? 'badge-pending' }}">{{ $cfdi->estado_cfdi ?? '—' }}</span>
                  </div>
                  @if(!empty($cfdi->tiene_xml))
                  <a href="{{ route('ADM.ValidacionCfdi.archivo', [$cfdi->id ?? 0, 'xml']) }}" target="_blank" class="btn btn-sm btn-outline-primary d-block mb-1">XML</a>
                  @endif
                  @if(!empty($cfdi->tiene_pdf))
                  <a href="{{ route('ADM.ValidacionCfdi.archivo', [$cfdi->id ?? 0, 'pdf']) }}" target="_blank" class="btn btn-sm btn-outline-danger d-block">PDF</a>
                  @endif
                </div>
                @if(($cfdi->estado_cfdi ?? '') === 'PENDIENTE' && auth()->user()->hasPermission('finance', 'full'))
                <div class="col-md-2 d-flex flex-column gap-2 justify-content-center">
                  <form method="POST" action="{{ route('ADM.ValidacionCfdi.validar', $cfdi->id ?? 0) }}">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn btn-sm btn-success w-100"><i class="fas fa-check me-1"></i>Validar</button>
                  </form>
                  <form method="POST" action="{{ route('ADM.ValidacionCfdi.rechazar', $cfdi->id ?? 0) }}">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn btn-sm btn-danger w-100"><i class="fas fa-times me-1"></i>Rechazar</button>
                  </form>
                </div>
                @endif
              </div>
              @endforeach
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="7" class="text-center py-5 text-muted">
              <i class="fas fa-file-check fa-2x mb-2 d-block opacity-25"></i>No hay órdenes en este estado
            </td>
          </tr>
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
