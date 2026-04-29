@extends('layouts.clinical')
@section('title', 'Requisición ' . $requisicion->folio_requisicion)
@section('page-title', 'Requisición')

@section('content')
<div class="page-header d-print-none">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <nav aria-label="breadcrumb"><ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('ADS.dashboard') }}">Admisiones</a></li>
        <li class="breadcrumb-item"><a href="{{ route('ADS.Requisiciones.index') }}">Requisiciones</a></li>
        <li class="breadcrumb-item active">{{ $requisicion->folio_requisicion }}</li>
      </ol></nav>
      <h1>{{ $requisicion->folio_requisicion }}</h1>
      <p class="text-muted small">Admisiones · {{ $requisicion->fecha_solicitud?->format('d/m/Y') ?? '—' }}</p>
    </div>
    <button onclick="window.print()" class="btn btn-outline-secondary btn-sm d-print-none">
      <i class="fas fa-print me-1"></i>Imprimir
    </button>
  </div>
</div>

@if(session('success'))<div class="alert alert-success d-print-none">{{ session('success') }}</div>@endif

{{-- Estado de aprobación --}}
<div class="content-card mb-3 d-print-none">
  <div class="card-body">
    @php
      $etiquetas = ['pendiente_administracion' => 'En revisión por Administración', 'pendiente_direccion' => 'En revisión por Dirección', 'aprobada' => 'Aprobada', 'rechazada' => 'Rechazada'];
      $iconos    = ['pendiente_administracion' => 'fa-hourglass-half text-warning', 'pendiente_direccion' => 'fa-hourglass-half text-warning', 'aprobada' => 'fa-check-circle text-success', 'rechazada' => 'fa-times-circle text-danger'];
    @endphp
    <div class="d-flex align-items-center gap-3">
      <div style="width:46px;height:46px;border-radius:50%;background:var(--mk-bg);border:2px solid #DEE2E6;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
        <i class="fas {{ $iconos[$requisicion->estatus] ?? 'fa-circle text-muted' }}" style="font-size:20px;"></i>
      </div>
      <div>
        <div style="font-size:14px;font-weight:700;color:var(--mk-text);">
          {{ $etiquetas[$requisicion->estatus] ?? $requisicion->estatus }}
        </div>
        <div style="font-size:12px;color:var(--mk-text-secondary);margin-top:2px;">
          @if($requisicion->estatus === 'pendiente_administracion')
            Tu requisición fue enviada y está en espera de revisión por Administración.
          @elseif($requisicion->estatus === 'pendiente_direccion')
            Administración aprobó la requisición, pendiente de autorización por Dirección.
          @elseif($requisicion->estatus === 'aprobada')
            La requisición ha sido aprobada por Dirección.
          @elseif($requisicion->estatus === 'rechazada')
            La requisición fue rechazada.
          @endif
        </div>
      </div>
    </div>

    {{-- Progreso visual --}}
    <div class="workflow-stepper mt-4">
      <div class="step step-completed">
        <div class="step-icon"><i class="fas fa-check" style="font-size:12px;"></i></div>
        <div class="step-label">Enviada</div>
        <div class="step-meta">Admisiones</div>
      </div>
      <div class="step {{ $requisicion->aprobacion_administracion ? 'step-completed' : ($requisicion->estatus === 'pendiente_administracion' ? 'step-active' : 'step-pending') }}">
        <div class="step-icon">{{ $requisicion->aprobacion_administracion ? '✓' : '2' }}</div>
        <div class="step-label">Administración</div>
        @if($requisicion->administracion)
          <div class="step-meta">{{ $requisicion->administracion->name }}<br>{{ $requisicion->administracion_aprobado_en?->format('d/m/Y') }}</div>
        @endif
      </div>
      <div class="step {{ $requisicion->aprobacion_direccion ? 'step-completed' : ($requisicion->estatus === 'pendiente_direccion' ? 'step-active' : 'step-pending') }}">
        <div class="step-icon">{{ $requisicion->aprobacion_direccion ? '✓' : '3' }}</div>
        <div class="step-label">Dirección</div>
        @if($requisicion->direccion)
          <div class="step-meta">{{ $requisicion->direccion->name }}<br>{{ $requisicion->direccion_aprobado_en?->format('d/m/Y') }}</div>
        @endif
      </div>
    </div>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-8">
    {{-- Artículos --}}
    <div class="content-card mb-3">
      <div class="card-header-custom">
        <h5><i class="fas fa-list me-2 text-muted"></i>Artículos Solicitados</h5>
      </div>
      <div class="card-body p-0">
        <table class="table mk-table mb-0">
          <thead>
            <tr>
              <th>#</th>
              <th>Descripción</th>
              <th>Unidad</th>
              <th class="text-center">Cant. Solicitada</th>
              <th class="text-center">Cant. Aprobada</th>
            </tr>
          </thead>
          <tbody>
            @foreach($requisicion->articulos as $i => $art)
            <tr>
              <td>{{ $i + 1 }}</td>
              <td>{{ $art->descripcion }}</td>
              <td>{{ $art->unidad }}</td>
              <td class="text-center">{{ $art->cantidad_solicitada }}</td>
              <td class="text-center">{{ $art->cantidad_aprobada ?? '—' }}</td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>

    {{-- Justificación --}}
    <div class="content-card mb-3">
      <div class="card-header-custom"><h5>Justificación</h5></div>
      <div class="card-body"><p class="mb-0">{{ $requisicion->justificacion }}</p></div>
    </div>
  </div>

  <div class="col-lg-4">
    {{-- Info --}}
    <div class="content-card mb-3">
      <div class="card-body">
        <table class="table table-sm table-borderless mb-0" style="font-size:13px;">
          <tr><td class="text-muted">Folio:</td><td><strong>{{ $requisicion->folio_requisicion }}</strong></td></tr>
          <tr><td class="text-muted">Área:</td><td>{{ $requisicion->area_solicitante }}</td></tr>
          <tr><td class="text-muted">Consecutivo:</td><td>{{ $requisicion->numero_consecutivo }}</td></tr>
          <tr><td class="text-muted">Fecha:</td><td>{{ $requisicion->fecha_solicitud?->format('d/m/Y') ?? '—' }}</td></tr>
          <tr><td class="text-muted">Solicitante:</td><td>{{ $requisicion->creadoPor->name ?? '—' }}</td></tr>
        </table>
      </div>
    </div>
    <a href="{{ route('ADS.Requisiciones.index') }}" class="btn btn-outline-secondary w-100 d-print-none">
      <i class="fas fa-arrow-left me-2"></i>Volver a Requisiciones
    </a>
  </div>
</div>
@endsection
