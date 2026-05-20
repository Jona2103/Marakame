@extends('layouts.clinical')
@section('title', 'Bitácora Médica — Detalle')
@section('page-title', 'Bitácora Médica')

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
    <div>
      <h1>Nota de Bitácora #{{ $bitacoraMedica->id }}</h1>
      <p class="mb-0" style="color:var(--mk-text-secondary);font-size:14px;margin-top:2px;">
        {{ $bitacoraMedica->fecha->isoFormat('D [de] MMMM [de] YYYY') }}
        &nbsp;·&nbsp; {{ substr($bitacoraMedica->hora, 0, 5) }}
        &nbsp;·&nbsp;
        <strong>{{ \App\Models\BitacoraMedica::$tipos[$bitacoraMedica->tipo] ?? $bitacoraMedica->tipo }}</strong>
      </p>
    </div>
    <div class="d-flex gap-2">
      @canWrite('medical')
      <a href="{{ route('MED.BitacoraMedica.edit', $bitacoraMedica->id) }}" class="btn btn-outline-mk">
        <i class="fas fa-edit me-2"></i>Editar
      </a>
      @endcanWrite
      <a href="{{ route('MED.BitacoraMedica.index') }}" class="btn btn-outline-mk">
        <i class="fas fa-arrow-left me-2"></i>Regresar
      </a>
    </div>
  </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">
  {{ session('success') }}
  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="row g-4">
  <div class="col-md-4">
    <div class="content-card animate-in h-100">
      <div class="card-header-custom">
        <h6 class="mb-0 fw-bold" style="font-size:13px;">Información</h6>
      </div>
      <div class="card-body" style="font-size:13px;">
        <div class="mb-3">
          <span style="font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.5px; color:var(--mk-text-secondary); display:block;">Paciente</span>
          <span class="fw-semibold">{{ $bitacoraMedica->patient?->full_name ?? '—' }}</span>
        </div>
        <div class="mb-3">
          <span style="font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.5px; color:var(--mk-text-secondary); display:block;">Tipo</span>
          <span class="badge" style="background:rgba(139,26,43,.1); color:var(--mk-primary); font-size:11px; font-weight:700;">
            {{ \App\Models\BitacoraMedica::$tipos[$bitacoraMedica->tipo] ?? $bitacoraMedica->tipo }}
          </span>
        </div>
        <div class="mb-3">
          <span style="font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.5px; color:var(--mk-text-secondary); display:block;">Fecha y hora</span>
          <span>{{ $bitacoraMedica->fecha->format('d/m/Y') }} {{ substr($bitacoraMedica->hora, 0, 5) }}</span>
        </div>
        <div class="mb-3">
          <span style="font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.5px; color:var(--mk-text-secondary); display:block;">Registrado por</span>
          <span>{{ $bitacoraMedica->firmado_por ?? $bitacoraMedica->medico?->name ?? '—' }}</span>
        </div>
        @if($bitacoraMedica->admission)
        <div class="mb-3">
          <span style="font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.5px; color:var(--mk-text-secondary); display:block;">Admisión</span>
          <span>#{{ $bitacoraMedica->admission_id }}</span>
        </div>
        @endif
        <div>
          <span style="font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.5px; color:var(--mk-text-secondary); display:block;">Creado</span>
          <span>{{ $bitacoraMedica->created_at->format('d/m/Y H:i') }}</span>
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-8">
    <div class="content-card animate-in">
      <div class="card-header-custom">
        <h6 class="mb-0 fw-bold" style="font-size:13px;">Nota</h6>
      </div>
      <div class="card-body" style="font-size:14px; line-height:1.7; white-space:pre-wrap;">{{ $bitacoraMedica->descripcion }}</div>
    </div>
  </div>
</div>

@endsection
