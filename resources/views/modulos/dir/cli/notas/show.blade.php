@extends('layouts.clinical')
@section('title', 'Nota de Evolución')
@section('page-title', 'Nota de Evolución')

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
    <div>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item"><a href="{{ route('DIR.Notas.index') }}">Notas</a></li>
          <li class="breadcrumb-item active">Ver Nota</li>
        </ol>
      </nav>
      <h1>Nota de Evolución</h1>
    </div>
    <a href="{{ route('DIR.Notas.index', $nota->expediente_id ? ['expediente_id' => $nota->expediente_id] : []) }}"
       class="btn btn-outline-secondary">
      <i class="fas fa-arrow-left me-1"></i>Regresar
    </a>
  </div>
</div>

@php
  $tabColors = [
    'Psicología'   => '#E8534A',
    'Consejería'   => '#D77706',
    'Familia'      => '#2563EB',
    'Evaluaciones' => '#16A34A',
    'Seguimiento'  => '#9333EA',
  ];
  $color = $tabColors[$nota->tipo ?? ''] ?? 'var(--mk-primary)';
@endphp

{{-- Info general --}}
<div class="content-card animate-in mb-4">
  <div class="card-header-custom">
    <h5 class="mb-0"><i class="fas fa-file-medical me-2" style="color:var(--mk-primary);"></i>Datos de la Nota</h5>
    @if($nota->tipo)
      <span style="font-size:11px;font-weight:700;color:{{ $color }};background:{{ $color }}18;padding:3px 12px;border-radius:20px;border:1px solid {{ $color }}33;">
        {{ $nota->tipo }}
      </span>
    @endif
  </div>
  <div class="card-body">
    <div class="row g-3" style="font-size:13px;">
      <div class="col-md-4">
        <span style="color:var(--mk-text-secondary);font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:4px;">Fecha</span>
        <span class="fw-semibold">
          {{ $nota->fecha ? \Carbon\Carbon::parse($nota->fecha)->isoFormat('D [de] MMMM [de] YYYY') : '—' }}
        </span>
      </div>
      <div class="col-md-4">
        <span style="color:var(--mk-text-secondary);font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:4px;">Tipo</span>
        <span class="fw-semibold">{{ $nota->tipo ?? '—' }}</span>
      </div>
      <div class="col-md-4">
        <span style="color:var(--mk-text-secondary);font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:4px;">Terapeuta</span>
        <span class="fw-semibold">{{ $nota->terapeuta_nombre ?? '—' }}</span>
      </div>
    </div>
  </div>
</div>

{{-- Contenido de la nota --}}
@if(isset($nota->contenido) && $nota->contenido)
<div class="content-card animate-in mb-4">
  <div class="card-header-custom">
    <h5 class="mb-0"><i class="fas fa-align-left me-2" style="color:var(--mk-primary);"></i>Contenido</h5>
  </div>
  <div class="card-body" style="font-size:13px;line-height:1.7;white-space:pre-wrap;">{{ $nota->contenido }}</div>
</div>
@endif

@if(isset($nota->descripcion) && $nota->descripcion)
<div class="content-card animate-in mb-4">
  <div class="card-header-custom">
    <h5 class="mb-0"><i class="fas fa-align-left me-2" style="color:var(--mk-primary);"></i>Descripción</h5>
  </div>
  <div class="card-body" style="font-size:13px;line-height:1.7;white-space:pre-wrap;">{{ $nota->descripcion }}</div>
</div>
@endif

@if(isset($nota->observaciones) && $nota->observaciones)
<div class="content-card animate-in mb-4">
  <div class="card-header-custom">
    <h5 class="mb-0"><i class="fas fa-sticky-note me-2" style="color:var(--mk-primary);"></i>Observaciones</h5>
  </div>
  <div class="card-body" style="font-size:13px;line-height:1.7;white-space:pre-wrap;">{{ $nota->observaciones }}</div>
</div>
@endif

{{-- Campos adicionales si existen --}}
@if(isset($nota->objetivo) && $nota->objetivo)
<div class="content-card animate-in mb-4">
  <div class="card-header-custom">
    <h5 class="mb-0"><i class="fas fa-bullseye me-2" style="color:var(--mk-primary);"></i>Objetivo</h5>
  </div>
  <div class="card-body" style="font-size:13px;line-height:1.7;white-space:pre-wrap;">{{ $nota->objetivo }}</div>
</div>
@endif

@if(isset($nota->tarea) && $nota->tarea)
<div class="content-card animate-in mb-4">
  <div class="card-header-custom">
    <h5 class="mb-0"><i class="fas fa-tasks me-2" style="color:var(--mk-primary);"></i>Tarea / Compromiso</h5>
  </div>
  <div class="card-body" style="font-size:13px;line-height:1.7;white-space:pre-wrap;">{{ $nota->tarea }}</div>
</div>
@endif

{{-- Metadata footer --}}
<div class="content-card animate-in mb-5">
  <div class="card-body">
    <div class="d-flex gap-4 flex-wrap" style="font-size:12px;color:var(--mk-text-secondary);">
      <span><i class="fas fa-hashtag me-1"></i>ID: {{ $nota->id }}</span>
      @if(isset($nota->created_at) && $nota->created_at)
        <span><i class="fas fa-clock me-1"></i>Registrado: {{ \Carbon\Carbon::parse($nota->created_at)->format('d/m/Y H:i') }}</span>
      @endif
      @if(isset($nota->terapeuta_correo) && $nota->terapeuta_correo)
        <span><i class="fas fa-envelope me-1"></i>{{ $nota->terapeuta_correo }}</span>
      @endif
    </div>
  </div>
</div>

@endsection
