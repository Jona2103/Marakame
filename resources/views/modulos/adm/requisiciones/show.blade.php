@extends('layouts.clinical')
@section('title', 'Requisición ' . $requisicion->folio_requisicion)
@section('page-title', 'Detalle de Requisición')

@push('styles')
<style>
/* ── Stepper ─────────────────────────────────────── */
.approval-stepper {
  display: flex; align-items: flex-start; gap: 0;
  position: relative; padding: 8px 0;
}
.approval-stepper::before {
  content:''; position:absolute; top:20px; left:20px; right:20px;
  height:2px; background:#EBEBEB; z-index:0;
}
.step-item {
  flex:1; text-align:center; position:relative; z-index:1;
}
.step-circle {
  width:40px; height:40px; border-radius:50%; margin:0 auto 8px;
  display:flex;align-items:center;justify-content:center;
  font-size:15px; font-weight:700; border:2px solid;
}
.step-done  { background:#16A34A; border-color:#16A34A; color:#fff; }
.step-active{ background:#EA580C; border-color:#EA580C; color:#fff; }
.step-idle  { background:#fff;    border-color:#D1D5DB; color:#9CA3AF; }
.step-reject{ background:#DC2626; border-color:#DC2626; color:#fff; }
.step-label { font-size:11px; font-weight:700; color:var(--mk-text-secondary); letter-spacing:.3px; }
.step-meta  { font-size:10px; color:var(--mk-text-secondary); margin-top:2px; line-height:1.4; }

/* ── Action panel ───────────────────────────────── */
.action-panel {
  background:linear-gradient(135deg,rgba(249,115,22,.06) 0%,rgba(234,88,12,.04) 100%);
  border:1.5px solid rgba(249,115,22,.25); border-radius:14px; padding:20px;
}
.action-panel-approve {
  background:linear-gradient(135deg,rgba(22,163,74,.06) 0%,rgba(16,185,129,.04) 100%);
  border:1.5px solid rgba(22,163,74,.25);
}
.action-panel-title {
  font-size:12px; font-weight:800; letter-spacing:.4px;
  margin-bottom:14px;
  display:flex; align-items:center; gap:8px;
}
.qty-input {
  width:72px; text-align:center;
  border:1px solid #E5E5E5; border-radius:6px;
  padding:4px 8px; font-size:12px; font-weight:600;
}
.qty-input:focus { outline:none; border-color:var(--mk-primary); }
</style>
@endpush

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
    <nav style="font-size:12px;color:var(--mk-text-secondary);">
      <a href="{{ route('ADM.Requisiciones.index') }}" style="color:var(--mk-text-secondary);text-decoration:none;">Requisiciones</a>
      <span class="mx-2">›</span>
      <span style="color:var(--mk-text);font-weight:600;">{{ $requisicion->folio_requisicion }}</span>
    </nav>
    <button onclick="window.print()" class="btn btn-outline-mk btn-sm d-print-none">
      <i class="fas fa-print me-1"></i>Imprimir
    </button>
  </div>
</div>

@if(session('success'))
<div class="content-card animate-in mt-3 mb-0 d-print-none"
     style="border:1.5px solid rgba(22,163,74,.25);background:rgba(22,163,74,.04);">
  <div class="card-body" style="padding:14px 20px;">
    <div class="d-flex align-items-start gap-3">
      <div style="width:38px;height:38px;border-radius:50%;background:rgba(22,163,74,.12);
                  display:flex;align-items:center;justify-content:center;flex-shrink:0;">
        <i class="fas fa-check-circle" style="color:#16A34A;font-size:17px;"></i>
      </div>
      <div>
        <div style="font-size:13px;font-weight:700;color:#16A34A;margin-bottom:2px;">
          Requisición enviada exitosamente
        </div>
        <div style="font-size:12px;color:var(--mk-text-secondary);">
          {{ session('success') }}.
          El Jefe de Área recibirá la solicitud para su revisión.
        </div>
      </div>
    </div>
  </div>
</div>
@endif
@if(session('error'))
  <div class="alert alert-danger mt-3 d-print-none" style="border-radius:10px;font-size:13px;">
    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
  </div>
@endif

@php
  $esRechazada = $requisicion->estatus === 'rechazada';
  $esAprobada  = $requisicion->estatus === 'aprobada';

  $pasos = [
    ['label'=>'Jefe de Área',   'aprobado'=>$requisicion->aprobacion_jefe_area,   'activo'=>$requisicion->estatus==='pendiente_jefe',   'ts'=>$requisicion->jefe_area_aprobado_en,   'icon'=>'fa-user-tie'],
    ['label'=>'Rec. Materiales','aprobado'=>$requisicion->aprobacion_administracion,'activo'=>$requisicion->estatus==='pendiente_administracion','ts'=>$requisicion->administracion_aprobado_en,'icon'=>'fa-boxes'],
    ['label'=>'Dirección',      'aprobado'=>$requisicion->aprobacion_direccion,   'activo'=>$requisicion->estatus==='pendiente_direccion',  'ts'=>$requisicion->direccion_aprobado_en,   'icon'=>'fa-building'],
  ];
@endphp

{{-- ── Stepper ── --}}
<div class="content-card animate-in mb-4 d-print-none">
  <div class="card-body">
    <div class="approval-stepper">
      @foreach($pasos as $paso)
      <div class="step-item">
        <div class="step-circle {{ $esRechazada && !$paso['aprobado'] ? 'step-idle' : ($paso['aprobado'] ? 'step-done' : ($paso['activo'] ? 'step-active' : 'step-idle')) }}">
          <i class="fas {{ $paso['aprobado'] ? 'fa-check' : ($paso['activo'] ? 'fa-hourglass-half' : $paso['icon']) }}"></i>
        </div>
        <div class="step-label">{{ $paso['label'] }}</div>
        @if($paso['ts'])
          <div class="step-meta">{{ $paso['ts']->format('d/m/Y H:i') }}</div>
        @elseif($paso['activo'])
          <div class="step-meta" style="color:#EA580C;">En revisión</div>
        @endif
      </div>
      @endforeach
    </div>
    @if($esRechazada)
      <div class="text-center mt-3" style="color:#DC2626;font-size:13px;font-weight:600;">
        <i class="fas fa-times-circle me-1"></i>Requisición rechazada
      </div>
    @elseif($esAprobada)
      <div class="text-center mt-3" style="color:#16A34A;font-size:13px;font-weight:600;">
        <i class="fas fa-check-circle me-1"></i>Requisición aprobada — lista para generar orden de compra
      </div>
    @endif
  </div>
</div>

<div class="row g-4">

  {{-- ══ Columna principal ══ --}}
  <div class="col-lg-8">

    {{-- Header card --}}
    <div class="content-card animate-in mb-4">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
          <div>
            <div style="font-size:24px;font-weight:800;color:var(--mk-primary);">{{ $requisicion->folio_requisicion }}</div>
            <div style="font-size:13px;color:var(--mk-text-secondary);margin-top:4px;">
              <i class="fas fa-building me-1"></i>{{ $requisicion->area_solicitante }}
              &nbsp;·&nbsp;
              <i class="fas fa-calendar me-1"></i>{{ $requisicion->fecha_solicitud?->isoFormat('D [de] MMMM YYYY') ?? '—' }}
              &nbsp;·&nbsp;
              <i class="fas fa-user me-1"></i>{{ $requisicion->creadoPor?->name ?? 'N/A' }}
            </div>
          </div>
        </div>
        @if($requisicion->justificacion)
        <div class="mt-3 p-3" style="background:#F9F9F9;border-radius:10px;border:1px solid #EBEBEB;">
          <div style="font-size:11px;font-weight:700;letter-spacing:.3px;color:var(--mk-text-secondary);margin-bottom:6px;">Justificación</div>
          <div style="font-size:13px;line-height:1.7;">{{ $requisicion->justificacion }}</div>
        </div>
        @endif
      </div>
    </div>

    {{-- ── Formulario de aprobación (Recursos Materiales) ── --}}
    @if($requisicion->canBeApproved('administracion'))
    <form method="POST" action="{{ route('ADM.Requisiciones.approve', [$requisicion, 'administracion']) }}" id="approveForm">
      @csrf
      <div class="content-card animate-in animate-delay-1 mb-4">
        <div class="card-header-custom">
          <h5 class="mb-0">
            <i class="fas fa-boxes me-2" style="color:var(--mk-primary);"></i>
            Artículos Solicitados
            <span style="font-size:11px;font-weight:500;color:var(--mk-text-secondary);margin-left:8px;">
              — Ajusta las cantidades aprobadas antes de confirmar
            </span>
          </h5>
        </div>
        <div class="card-body p-0">
          <table class="table mk-table mb-0">
            <thead>
              <tr>
                <th>#</th>
                <th>DESCRIPCIÓN</th>
                <th>UNIDAD</th>
                <th class="text-center">CANT. SOLICITADA</th>
                <th class="text-center">CANT. APROBADA</th>
              </tr>
            </thead>
            <tbody>
              @foreach($requisicion->articulos as $i => $art)
              <tr>
                <td style="color:var(--mk-text-secondary);font-size:12px;">{{ $i + 1 }}</td>
                <td>
                  <div style="font-weight:600;font-size:13px;">{{ $art->descripcion }}</div>
                  @if($art->suministro)
                    <div style="font-size:11px;color:var(--mk-text-secondary);">
                      <i class="fas fa-link me-1"></i>{{ $art->suministro->clave }}
                    </div>
                  @endif
                </td>
                <td style="font-size:13px;">{{ $art->unidad }}</td>
                <td class="text-center" style="font-weight:700;font-size:14px;">{{ $art->cantidad_solicitada }}</td>
                <td class="text-center">
                  <input type="number"
                         name="cantidades[{{ $art->id }}]"
                         class="qty-input"
                         value="{{ $art->cantidad_aprobada ?? $art->cantidad_solicitada }}"
                         min="0"
                         max="{{ $art->cantidad_solicitada }}">
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    @else
    {{-- Vista de solo lectura --}}
    <div class="content-card animate-in animate-delay-1 mb-4">
      <div class="card-header-custom">
        <h5 class="mb-0">
          <i class="fas fa-boxes me-2" style="color:var(--mk-primary);"></i>
          Artículos Solicitados
        </h5>
        <span style="font-size:12px;color:var(--mk-text-secondary);">{{ $requisicion->articulos->count() }} artículo(s)</span>
      </div>
      <div class="card-body p-0">
        <table class="table mk-table mb-0">
          <thead>
            <tr>
              <th>#</th>
              <th>DESCRIPCIÓN</th>
              <th>UNIDAD</th>
              <th class="text-center">CANT. SOLICITADA</th>
              <th class="text-center">CANT. APROBADA</th>
            </tr>
          </thead>
          <tbody>
            @foreach($requisicion->articulos as $i => $art)
            <tr>
              <td style="color:var(--mk-text-secondary);font-size:12px;">{{ $i + 1 }}</td>
              <td>
                <div style="font-weight:600;font-size:13px;">{{ $art->descripcion }}</div>
                @if($art->suministro)
                  <div style="font-size:11px;color:var(--mk-text-secondary);">
                    <i class="fas fa-link me-1"></i>{{ $art->suministro->clave }}
                  </div>
                @endif
              </td>
              <td style="font-size:13px;">{{ $art->unidad }}</td>
              <td class="text-center" style="font-weight:700;font-size:14px;">{{ $art->cantidad_solicitada }}</td>
              <td class="text-center" style="font-weight:700;font-size:14px;color:{{ $art->cantidad_aprobada !== null ? '#16A34A' : '#9CA3AF' }};">
                {{ $art->cantidad_aprobada ?? '—' }}
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
    @endif

  </div>{{-- /col-lg-8 --}}

  {{-- ══ Sidebar ══ --}}
  <div class="col-lg-4 d-print-none">

    {{-- Panel de acción principal (Recursos Materiales) --}}
    @if($requisicion->canBeApproved('administracion'))
      <div class="action-panel mb-4">
        <div class="action-panel-title" style="color:#EA580C;">
          <i class="fas fa-boxes"></i> Tu revisión es requerida
        </div>
        <p style="font-size:12px;color:var(--mk-text-secondary);margin-bottom:16px;">
          Ajusta las cantidades aprobadas en la tabla y confirma para avanzar al siguiente nivel.
        </p>
        <button type="submit" form="approveForm" class="btn btn-primary-mk w-100 mb-2">
          <i class="fas fa-check me-2"></i>Aprobar Requisición
        </button>
        <form method="POST" action="{{ route('ADM.Requisiciones.reject', $requisicion) }}">
          @csrf
          <button type="submit" class="btn w-100"
                  style="border:1.5px solid #DC2626;color:#DC2626;background:transparent;border-radius:8px;font-size:13px;font-weight:600;padding:8px;"
                  onclick="return confirm('¿Seguro que deseas rechazar esta requisición?')">
            <i class="fas fa-times me-2"></i>Rechazar
          </button>
        </form>
      </div>
    @elseif($requisicion->canBeApproved('jefe_area'))
      <div class="action-panel mb-4">
        <div class="action-panel-title" style="color:#D97706;">
          <i class="fas fa-user-tie"></i> Aprobación Jefe de Área
        </div>
        <form method="POST" action="{{ route('ADM.Requisiciones.approve', [$requisicion, 'jefe_area']) }}">
          @csrf
          <button class="btn btn-primary-mk w-100 mb-2">
            <i class="fas fa-check me-2"></i>Aprobar como Jefe de Área
          </button>
        </form>
        <form method="POST" action="{{ route('ADM.Requisiciones.reject', $requisicion) }}">
          @csrf
          <button type="submit" class="btn w-100"
                  style="border:1.5px solid #DC2626;color:#DC2626;background:transparent;border-radius:8px;font-size:13px;font-weight:600;padding:8px;"
                  onclick="return confirm('¿Seguro que deseas rechazar esta requisición?')">
            <i class="fas fa-times me-2"></i>Rechazar
          </button>
        </form>
      </div>
    @elseif($requisicion->canBeApproved('direccion'))
      <div class="action-panel mb-4">
        <div class="action-panel-title" style="color:#2563EB;">
          <i class="fas fa-building"></i> Autorización Dirección
        </div>
        <form method="POST" action="{{ route('ADM.Requisiciones.approve', [$requisicion, 'direccion']) }}">
          @csrf
          <button class="btn btn-primary-mk w-100 mb-2">
            <i class="fas fa-check-double me-2"></i>Autorizar
          </button>
        </form>
        <form method="POST" action="{{ route('ADM.Requisiciones.reject', $requisicion) }}">
          @csrf
          <button type="submit" class="btn w-100"
                  style="border:1.5px solid #DC2626;color:#DC2626;background:transparent;border-radius:8px;font-size:13px;font-weight:600;padding:8px;"
                  onclick="return confirm('¿Seguro que deseas rechazar esta requisición?')">
            <i class="fas fa-times me-2"></i>Rechazar
          </button>
        </form>
      </div>
    @elseif($esAprobada)
      <div class="action-panel action-panel-approve mb-4">
        <div class="action-panel-title" style="color:#16A34A;">
          <i class="fas fa-check-circle"></i> Aprobada completa
        </div>
        <a href="{{ route('ADM.OrdenesCompra.create', ['requisicion_id' => $requisicion->id]) }}"
           class="btn btn-primary-mk w-100">
          <i class="fas fa-shopping-cart me-2"></i>Generar Orden de Compra
        </a>
      </div>
    @elseif($esRechazada)
      <div class="content-card mb-4" style="background:rgba(220,53,69,.05);border:1.5px solid rgba(220,53,69,.25);">
        <div class="card-body text-center" style="color:#DC2626;">
          <i class="fas fa-times-circle mb-2" style="font-size:28px;"></i>
          <div style="font-size:13px;font-weight:700;">Requisición Rechazada</div>
        </div>
      </div>
    @endif

    {{-- Info card --}}
    <div class="content-card mb-4">
      <div class="card-header-custom">
        <h5 class="mb-0" style="font-size:13px;">
          <i class="fas fa-info-circle me-2" style="color:var(--mk-primary);"></i>
          Información
        </h5>
      </div>
      <div class="card-body" style="font-size:13px;">
        <div class="d-flex justify-content-between py-2" style="border-bottom:1px solid #F5F5F5;">
          <span style="color:var(--mk-text-secondary);">Folio</span>
          <strong>{{ $requisicion->folio_requisicion }}</strong>
        </div>
        <div class="d-flex justify-content-between py-2" style="border-bottom:1px solid #F5F5F5;">
          <span style="color:var(--mk-text-secondary);">Área</span>
          <span>{{ $requisicion->area_solicitante }}</span>
        </div>
        <div class="d-flex justify-content-between py-2" style="border-bottom:1px solid #F5F5F5;">
          <span style="color:var(--mk-text-secondary);">Consecutivo</span>
          <span>#{{ $requisicion->numero_consecutivo }}</span>
        </div>
        <div class="d-flex justify-content-between py-2" style="border-bottom:1px solid #F5F5F5;">
          <span style="color:var(--mk-text-secondary);">Solicitante</span>
          <span>{{ $requisicion->creadoPor?->name ?? 'N/A' }}</span>
        </div>
        <div class="d-flex justify-content-between py-2">
          <span style="color:var(--mk-text-secondary);">Artículos</span>
          <span>{{ $requisicion->articulos->count() }}</span>
        </div>
      </div>
    </div>

    <a href="{{ route('ADM.Requisiciones.index') }}" class="btn btn-outline-mk w-100">
      <i class="fas fa-arrow-left me-2"></i>Volver a Requisiciones
    </a>

  </div>{{-- /col-lg-4 --}}

</div>

{{-- Close the approve form tag if it was opened --}}
@if($requisicion->canBeApproved('administracion'))
    </form>
@endif

@endsection
