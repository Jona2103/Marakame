@extends('layouts.clinical')
@section('title', 'Referencia Médica')
@section('page-title', 'Referencias y Contrarreferencias')

@push('styles')
<style>
  .mk-section-header { background:var(--mk-primary);color:#fff;padding:.6rem 1.1rem;font-size:13px;font-weight:500;display:flex;align-items:center;gap:8px;letter-spacing:.03em; }
  .mk-dot { width:7px;height:7px;border-radius:50%;background:#F4C0D1;flex-shrink:0;display:inline-block; }
  .mk-label { display:block;font-size:11px;color:#6B5555;margin-bottom:4px;text-transform:uppercase;letter-spacing:.04em; }
  .mk-divider { border:none;border-top:0.5px solid rgba(123,28,46,0.15);margin:12px 0; }
  .tipo-badge-lg { display:inline-block;font-size:13px;font-weight:700;padding:6px 16px;border-radius:20px; }
  .tipo-referencia        { background:#e3f2fd;color:#1565c0; }
  .tipo-contrarreferencia { background:#f3e5f5;color:#6a1b9a; }
  .estab-card { display:flex;align-items:flex-start;gap:14px;background:#faf7f7;border:0.5px solid rgba(123,28,46,0.12);border-radius:10px;padding:16px 20px; }
  .estab-icon { font-size:28px;color:var(--mk-primary);margin-top:2px;flex-shrink:0; }
</style>
@endpush

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>{{ $referenciaMedica->tipo === 'referencia' ? 'Hoja de Referencia' : 'Hoja de Contrarreferencia' }}</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item"><a href="{{ route('DIR.ReferenciaMedica.index') }}">Referencias</a></li>
          <li class="breadcrumb-item active">#{{ $referenciaMedica->id }}</li>
        </ol>
      </nav>
    </div>
    <div class="d-flex align-items-center gap-2">
      @if($referenciaMedica->es_urgencia)
        <span class="badge" style="background:#fff5f5;color:#dc3545;padding:6px 14px;border-radius:20px;font-size:12px;font-weight:700;border:1px solid #f5c6cb;">
          <i class="fas fa-triangle-exclamation me-1"></i>URGENCIA
        </span>
      @endif
      <span class="tipo-badge-lg tipo-{{ $referenciaMedica->tipo }}">
        {{ $referenciaMedica->tipo === 'referencia' ? 'Referencia' : 'Contrarreferencia' }}
      </span>
    </div>
  </div>
</div>

<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Datos generales</div>
  <div class="card-body">
    <div class="row g-3">

      <div class="col-md-4">
        <span class="mk-label">Paciente</span>
        <div class="fw-semibold">
          @if($referenciaMedica->patient)
            <a href="{{ route('DIR.Pacientes.show', $referenciaMedica->patient) }}" style="color:var(--mk-primary);text-decoration:none;">
              {{ $referenciaMedica->patient->full_name }}
            </a>
          @else
            <span class="text-muted">—</span>
          @endif
        </div>
      </div>

      <div class="col-md-3">
        <span class="mk-label">Fecha y hora</span>
        <div>{{ $referenciaMedica->fecha->format('d/m/Y H:i') }}</div>
      </div>

      <div class="col-md-3">
        <span class="mk-label">Médico</span>
        <div>{{ $referenciaMedica->medico->name ?? '—' }}
          @if($referenciaMedica->cedula_profesional)
            <small class="text-muted"> · Céd. {{ $referenciaMedica->cedula_profesional }}</small>
          @endif
        </div>
      </div>

      <div class="col-md-2">
        <span class="mk-label">Urgencia</span>
        <div>
          @if($referenciaMedica->es_urgencia)
            <span style="color:#dc3545;font-weight:700;font-size:13px;">
              <i class="fas fa-triangle-exclamation me-1"></i>Sí
            </span>
          @else
            <span class="text-muted">No</span>
          @endif
        </div>
      </div>

      @if($referenciaMedica->admission)
      <div class="col-md-4">
        <span class="mk-label">Ingreso vinculado</span>
        <div>{{ $referenciaMedica->admission->admission_date?->format('d/m/Y') ?? '—' }} — {{ ucfirst($referenciaMedica->admission->status) }}</div>
      </div>
      @endif

    </div>
  </div>
</div>

<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Motivo y diagnóstico</div>
  <div class="card-body">
    <div class="row g-3">

      <div class="col-12">
        <span class="mk-label">Motivo del envío</span>
        <p style="white-space:pre-wrap;margin:0;">{{ $referenciaMedica->motivo_envio }}</p>
      </div>

      @if($referenciaMedica->diagnostico)
      <div class="col-12">
        <hr class="mk-divider">
        <span class="mk-label">Diagnóstico</span>
        <p style="white-space:pre-wrap;margin:0;">{{ $referenciaMedica->diagnostico }}</p>
      </div>
      @endif

      @if($referenciaMedica->condicion_paciente)
      <div class="col-12">
        <hr class="mk-divider">
        <span class="mk-label">Condición del paciente al momento del traslado</span>
        <p style="white-space:pre-wrap;margin:0;">{{ $referenciaMedica->condicion_paciente }}</p>
      </div>
      @endif

    </div>
  </div>
</div>

@if($referenciaMedica->establecimiento_nombre || $referenciaMedica->establecimiento_domicilio)
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Establecimiento receptor</div>
  <div class="card-body">
    <div class="estab-card">
      <i class="fas fa-hospital estab-icon"></i>
      <div>
        <div style="font-size:16px;font-weight:700;color:#3a1a20;">
          {{ $referenciaMedica->establecimiento_nombre ?: '—' }}
        </div>
        @if($referenciaMedica->establecimiento_domicilio)
        <div style="font-size:13px;color:#6B5555;margin-top:4px;">
          <i class="fas fa-location-dot me-1"></i>{{ $referenciaMedica->establecimiento_domicilio }}
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
@endif

@if($referenciaMedica->nombre_traslado)
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Personal de traslado</div>
  <div class="card-body">
    <div class="row g-3">
      <div class="col-md-5">
        <span class="mk-label">Nombre</span>
        <div class="fw-semibold">{{ $referenciaMedica->nombre_traslado }}</div>
      </div>
      @if($referenciaMedica->cargo_traslado)
      <div class="col-md-3">
        <span class="mk-label">Cargo</span>
        <div>{{ $referenciaMedica->cargo_traslado }}</div>
      </div>
      @endif
    </div>
  </div>
</div>
@endif

@if($referenciaMedica->indicaciones || $referenciaMedica->observaciones)
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Indicaciones y observaciones</div>
  <div class="card-body">
    <div class="row g-3">
      @if($referenciaMedica->indicaciones)
      <div class="col-12">
        <span class="mk-label">Indicaciones para la institución receptora</span>
        <p style="white-space:pre-wrap;margin:0;">{{ $referenciaMedica->indicaciones }}</p>
      </div>
      @endif
      @if($referenciaMedica->observaciones)
      <div class="col-12">
        @if($referenciaMedica->indicaciones)<hr class="mk-divider">@endif
        <span class="mk-label">Observaciones</span>
        <p style="white-space:pre-wrap;margin:0;">{{ $referenciaMedica->observaciones }}</p>
      </div>
      @endif
    </div>
  </div>
</div>
@endif

<div class="d-flex gap-2 mb-4">
  <a href="{{ route('DIR.ReferenciaMedica.index', ['patient_id' => $referenciaMedica->patient_id]) }}" class="btn btn-outline-mk">
    <i class="fas fa-arrow-left me-2"></i>Volver
  </a>
</div>

@endsection
