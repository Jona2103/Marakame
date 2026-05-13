@extends('layouts.clinical')
@section('title', 'Redirección de paciente no apto')
@section('page-title', 'Valoraciones Médicas')

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Redirección del paciente</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item"><a href="{{ route('MED.ValoracionMedica.index') }}">Valoraciones</a></li>
          <li class="breadcrumb-item"><a href="{{ route('MED.ValoracionMedica.show', $valoracion_medica) }}">Detalle #{{ $valoracion_medica->id }}</a></li>
          <li class="breadcrumb-item active">Redirección</li>
        </ol>
      </nav>
    </div>
    <span class="badge" style="background:#fff5f5;color:#dc3545;padding:6px 14px;border-radius:20px;font-size:12px;border:1px solid #f5c6cb;">
      <i class="fas fa-times me-1"></i> No apto para internamiento
    </span>
  </div>
</div>

@if(session('success'))
<div class="alert alert-success mb-3">{{ session('success') }}</div>
@endif

<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Paciente valorado</div>
  <div class="card-body">
    <div class="row g-3">
      <div class="col-md-5">
        <span class="mk-label">Nombre</span>
        <div class="fw-semibold">{{ $valoracion_medica->patient?->full_name ?? '—' }}</div>
      </div>
      <div class="col-md-3">
        <span class="mk-label">Folio</span>
        <div>{{ $valoracion_medica->patient?->folio ?? '—' }}</div>
      </div>
      <div class="col-md-2">
        <span class="mk-label">Edad</span>
        <div>{{ $valoracion_medica->edad ? $valoracion_medica->edad.' años' : '—' }}</div>
      </div>
      <div class="col-md-2">
        <span class="mk-label">Sexo</span>
        <div>{{ $valoracion_medica->sexo ?? '—' }}</div>
      </div>
    </div>
  </div>
</div>

<div class="alert alert-warning mb-3" style="font-size:13px;">
  <i class="fas fa-circle-info me-2"></i>
  El paciente fue marcado como <strong>no apto</strong> para el tratamiento residencial en Marakame.
  A continuación se sugieren instituciones de Tepic y el estado de Nayarit donde podría recibir atención adecuada.
</div>

<div class="row g-3">
  @foreach($instituciones as $inst)
  <div class="col-md-6">
    <div class="content-card h-100 institucion-card">
      <div class="card-body">
        <div class="d-flex align-items-start gap-3 mb-2">
          <div class="institucion-icon">
            <i class="fas {{ $inst['icono'] }}"></i>
          </div>
          <div class="flex-grow-1">
            <h5 class="mb-1" style="font-size:15px;color:var(--mk-primary);font-weight:600;">
              {{ $inst['nombre'] }}
            </h5>
            <p class="mb-2" style="font-size:13px;color:#555;">
              {{ $inst['descripcion'] }}
            </p>
            <div class="institucion-meta">
              <div><i class="fas fa-location-dot me-1 text-muted"></i>{{ $inst['ubicacion'] }}</div>
              <div><i class="fas fa-phone me-1 text-muted"></i>{{ $inst['telefono'] }}</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  @endforeach
</div>

<div class="d-flex gap-2 mt-4 mb-4">
  <a href="{{ route('MED.ValoracionMedica.show', $valoracion_medica) }}" class="btn btn-outline-mk">
    <i class="fas fa-arrow-left me-2"></i>Volver a la valoración
  </a>
  <a href="{{ route('MED.ValoracionMedica.index') }}" class="btn btn-primary-mk">
    <i class="fas fa-list me-2"></i>Ir al listado de valoraciones
  </a>
</div>

@endsection

@push('styles')
<style>
  .mk-section-header {
    background: var(--mk-primary); color: #fff;
    padding: 0.6rem 1.1rem; font-size: 13px; font-weight: 500;
    display: flex; align-items: center; gap: 8px; letter-spacing: 0.03em;
  }
  .mk-dot {
    width: 7px; height: 7px; border-radius: 50%;
    background: #F4C0D1; flex-shrink: 0; display: inline-block;
  }
  .mk-label {
    display: block; font-size: 11px; color: #6B5555;
    margin-bottom: 4px; text-transform: uppercase; letter-spacing: 0.04em;
  }
  .institucion-card {
    transition: all 0.15s ease;
    border: 0.5px solid rgba(123,28,46,0.12);
  }
  .institucion-card:hover {
    border-color: var(--mk-primary);
    box-shadow: 0 4px 12px rgba(123,28,46,0.08);
    transform: translateY(-2px);
  }
  .institucion-icon {
    width: 42px; height: 42px;
    border-radius: 50%;
    background: var(--mk-light, #fbeef2);
    color: var(--mk-primary);
    display: flex; align-items: center; justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
  }
  .institucion-meta {
    font-size: 11.5px; color: #777;
    display: flex; flex-direction: column; gap: 3px;
    border-top: 0.5px solid rgba(123,28,46,0.08);
    padding-top: 8px; margin-top: 6px;
  }
</style>
@endpush
