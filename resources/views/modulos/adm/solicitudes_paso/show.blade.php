@extends('layouts.app')
@section('title', 'Solicitud de Paso #' . $solicitud->id)
@section('page-title', 'Solicitudes de Paso')

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
    <div>
      <h1>Solicitud de Paso #{{ $solicitud->id }}</h1>
      <p class="mb-0" style="color:var(--mk-text-secondary);font-size:14px;margin-top:2px;">
        {{ $solicitud->created_at->isoFormat('D [de] MMMM [de] YYYY') }}
      </p>
    </div>
    <a href="{{ route('ADM.SolicitudesPaso.index') }}" class="btn btn-outline-mk">
      <i class="fas fa-arrow-left me-2"></i>Regresar
    </a>
  </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">
  {{ session('success') }}
  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
@endif
@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show">
  {{ session('error') }}
  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

{{-- Flujo de estados --}}
@php
  $pasos = [
    ['key' => 'pendiente',          'label' => 'Creada',        'icon' => 'user-edit',    'color' => 'var(--mk-primary)'],
    ['key' => 'firmado_materiales', 'label' => 'Firmada',       'icon' => 'signature',    'color' => '#1D4ED8'],
    ['key' => 'autorizado',         'label' => 'Autorizada',    'icon' => 'check-circle', 'color' => '#065F46'],
  ];
  $orden = ['pendiente' => 0, 'firmado_materiales' => 1, 'autorizado' => 2, 'rechazado' => 99];
  $nivelActual = $orden[$solicitud->estatus] ?? 0;
@endphp

<div class="content-card animate-in mb-4">
  <div class="card-body">
    @if($solicitud->estatus === 'rechazado')
    <div class="alert alert-danger mb-0">
      <i class="fas fa-times-circle me-2"></i>
      <strong>Solicitud rechazada.</strong>
      @if($solicitud->motivo_rechazo) Motivo: {{ $solicitud->motivo_rechazo }}@endif
    </div>
    @else
    <div class="row text-center g-0">
      @foreach($pasos as $i => $paso)
      @php $activo = $nivelActual >= $i; @endphp
      @if($i > 0)
      <div class="col-auto d-flex align-items-center px-2" style="color:{{ $activo ? $pasos[$i-1]['color'] : '#CCC' }}; font-size:18px;">→</div>
      @endif
      <div class="col">
        <div style="background:{{ $activo ? 'rgba(0,0,0,.05)' : '#F9F9F9' }}; border-radius:10px; padding:14px; margin:4px; border:1.5px solid {{ $activo ? $paso['color'] : '#E5E5E5' }};">
          <i class="fas fa-{{ $paso['icon'] }} fa-xl mb-2" style="color:{{ $activo ? $paso['color'] : '#CCC' }};"></i>
          <div class="fw-bold" style="font-size:12px; color:{{ $activo ? $paso['color'] : 'var(--mk-text-secondary)' }};">{{ $paso['label'] }}</div>
        </div>
      </div>
      @endforeach
    </div>
    @endif
  </div>
</div>

<div class="row g-4">
  <div class="col-md-5">
    <div class="content-card animate-in">
      <div class="card-header-custom">
        <h6 class="mb-0 fw-bold" style="font-size:13px;">Detalle</h6>
      </div>
      <div class="card-body" style="font-size:13px;">
        <div class="mb-3">
          <span style="font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.5px; color:var(--mk-text-secondary); display:block;">Tipo de material</span>
          <span class="fw-semibold">{{ \App\Models\SolicitudPaso::$tiposMaterial[$solicitud->tipo_material] ?? $solicitud->tipo_material }}</span>
        </div>
        <div class="mb-3">
          <span style="font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.5px; color:var(--mk-text-secondary); display:block;">Origen</span>
          <span>{{ $solicitud->area_origen ?: '—' }}</span>
        </div>
        <div class="mb-3">
          <span style="font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.5px; color:var(--mk-text-secondary); display:block;">Destino</span>
          <span class="fw-semibold">{{ $solicitud->area_destino }}</span>
        </div>
        <div class="mb-3">
          <span style="font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.5px; color:var(--mk-text-secondary); display:block;">Solicitante</span>
          <span>{{ $solicitud->solicitante?->name ?? '—' }}</span>
        </div>
        @if($solicitud->firmado_por)
        <div class="mb-3">
          <span style="font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.5px; color:var(--mk-text-secondary); display:block;">Firmado por</span>
          <span>{{ $solicitud->firmante?->name ?? '—' }} — {{ $solicitud->firmado_at?->format('d/m/Y H:i') }}</span>
        </div>
        @endif
        @if($solicitud->autorizado_por)
        <div class="mb-3">
          <span style="font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.5px; color:var(--mk-text-secondary); display:block;">Autorizado por</span>
          <span>{{ $solicitud->autorizante?->name ?? '—' }} — {{ $solicitud->autorizado_at?->format('d/m/Y H:i') }}</span>
        </div>
        @endif
      </div>
    </div>
  </div>

  <div class="col-md-7">
    <div class="content-card animate-in mb-4">
      <div class="card-header-custom">
        <h6 class="mb-0 fw-bold" style="font-size:13px;">Descripción del material</h6>
      </div>
      <div class="card-body" style="font-size:13px; line-height:1.7; white-space:pre-wrap;">{{ $solicitud->descripcion }}</div>
    </div>

    @if($solicitud->justificacion)
    <div class="content-card animate-in mb-4">
      <div class="card-header-custom">
        <h6 class="mb-0 fw-bold" style="font-size:13px;">Justificación</h6>
      </div>
      <div class="card-body" style="font-size:13px; line-height:1.7; white-space:pre-wrap;">{{ $solicitud->justificacion }}</div>
    </div>
    @endif

    {{-- Acciones de firma / autorización --}}
    @canWrite('warehouse')
    @if($solicitud->estatus === 'pendiente')
    <div class="content-card animate-in">
      <div class="card-header-custom">
        <h6 class="mb-0 fw-bold" style="font-size:13px;"><i class="fas fa-signature me-2"></i>Firma — Recursos Materiales</h6>
      </div>
      <div class="card-body d-flex gap-2">
        <form action="{{ route('ADM.SolicitudesPaso.firmar', $solicitud->id) }}" method="POST">
          @csrf
          <button type="submit" class="btn btn-primary-mk"
                  onclick="return confirm('¿Firmar esta solicitud de paso?')">
            <i class="fas fa-signature me-2"></i>Firmar solicitud
          </button>
        </form>
        <button type="button" class="btn btn-outline-danger" data-bs-toggle="collapse" data-bs-target="#collapseRechazar">
          <i class="fas fa-times me-2"></i>Rechazar
        </button>
      </div>
      <div id="collapseRechazar" class="collapse">
        <div class="card-body border-top">
          <form action="{{ route('ADM.SolicitudesPaso.rechazar', $solicitud->id) }}" method="POST">
            @csrf
            <div class="mb-3">
              <label class="form-label fw-semibold" style="font-size:13px;">Motivo del rechazo <span class="text-danger">*</span></label>
              <textarea name="motivo_rechazo" class="form-control" rows="3" required maxlength="500" style="font-size:13px;"></textarea>
            </div>
            <button type="submit" class="btn btn-danger btn-sm">Confirmar rechazo</button>
          </form>
        </div>
      </div>
    </div>
    @endif
    @endcanWrite

    @canWrite('management')
    @if($solicitud->estatus === 'firmado_materiales')
    <div class="content-card animate-in">
      <div class="card-header-custom">
        <h6 class="mb-0 fw-bold" style="font-size:13px;"><i class="fas fa-check-circle me-2"></i>Autorización — Dirección</h6>
      </div>
      <div class="card-body d-flex gap-2">
        <form action="{{ route('ADM.SolicitudesPaso.autorizar', $solicitud->id) }}" method="POST">
          @csrf
          <button type="submit" class="btn btn-primary-mk"
                  onclick="return confirm('¿Autorizar esta solicitud de paso?')">
            <i class="fas fa-check me-2"></i>Autorizar
          </button>
        </form>
        <button type="button" class="btn btn-outline-danger" data-bs-toggle="collapse" data-bs-target="#collapseRechazar">
          <i class="fas fa-times me-2"></i>Rechazar
        </button>
      </div>
      <div id="collapseRechazar" class="collapse">
        <div class="card-body border-top">
          <form action="{{ route('ADM.SolicitudesPaso.rechazar', $solicitud->id) }}" method="POST">
            @csrf
            <div class="mb-3">
              <label class="form-label fw-semibold" style="font-size:13px;">Motivo del rechazo <span class="text-danger">*</span></label>
              <textarea name="motivo_rechazo" class="form-control" rows="3" required maxlength="500" style="font-size:13px;"></textarea>
            </div>
            <button type="submit" class="btn btn-danger btn-sm">Confirmar rechazo</button>
          </form>
        </div>
      </div>
    </div>
    @endif
    @endcanWrite
  </div>
</div>

@endsection
