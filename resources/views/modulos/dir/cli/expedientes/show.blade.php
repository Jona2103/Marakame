@extends('layouts.clinical')
@section('title', 'Expediente — ' . $expediente->nombre)
@section('page-title', 'Expediente Clínico')

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
    <div>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item"><a href="{{ route('DIR.Expedientes.index') }}">Expedientes</a></li>
          <li class="breadcrumb-item active">{{ $expediente->nombre }}</li>
        </ol>
      </nav>
      <h1>Expediente Clínico</h1>
    </div>
    <a href="{{ route('DIR.Expedientes.index') }}" class="btn btn-outline-secondary">
      <i class="fas fa-arrow-left me-1"></i>Regresar
    </a>
  </div>
</div>

@php
  $clave = 'EXP-' . strtoupper(substr($expediente->id_paciente ?? $expediente->UUID, 0, 8));
  $iniciales = implode('', array_map(
    fn($w) => mb_strtoupper(mb_substr($w, 0, 1)),
    array_slice(preg_split('/\s+/', trim($expediente->nombre)), 0, 2)
  ));
@endphp

{{-- Patient header --}}
<div class="content-card animate-in mb-4" style="background:var(--mk-primary);border-radius:16px;color:#fff;">
  <div class="card-body p-4">
    <div class="d-flex align-items-center gap-4">
      <div style="width:64px;height:64px;border-radius:50%;background:rgba(255,255,255,.18);color:#fff;display:flex;align-items:center;justify-content:center;font-size:22px;font-weight:700;flex-shrink:0;border:2px solid rgba(255,255,255,.3);">
        {{ $iniciales ?: 'XX' }}
      </div>
      <div class="flex-grow-1">
        <div style="font-size:22px;font-weight:700;line-height:1.2;margin-bottom:6px;">{{ $expediente->nombre }}</div>
        <div class="d-flex align-items-center gap-3 flex-wrap">
          <span style="background:rgba(255,255,255,.2);border:1px solid rgba(255,255,255,.35);color:#fff;font-size:11px;font-weight:700;letter-spacing:.6px;padding:3px 10px;border-radius:20px;">
            {{ $clave }}
          </span>
          @if($expediente->ORIGEN)
            <span style="font-size:13px;opacity:.85;">
              <i class="fas fa-map-marker-alt me-1"></i>{{ $expediente->ORIGEN }}
            </span>
          @endif
        </div>
      </div>
      <div class="text-end">
        @if($expediente->STATUS_ATENCION === 'en_espera')
          <span style="background:rgba(255,255,255,.18);border:1px solid rgba(255,255,255,.3);color:#fff;padding:4px 14px;border-radius:20px;font-size:12px;font-weight:600;">En Espera</span>
        @elseif($expediente->STATUS_ATENCION === 'en_sesion')
          <span style="background:rgba(255,255,255,.18);border:1px solid rgba(255,255,255,.3);color:#fff;padding:4px 14px;border-radius:20px;font-size:12px;font-weight:600;">En Sesión</span>
        @elseif($expediente->STATUS_ATENCION === 'completado')
          <span style="background:rgba(255,255,255,.18);border:1px solid rgba(255,255,255,.3);color:#fff;padding:4px 14px;border-radius:20px;font-size:12px;font-weight:600;">Completado</span>
        @elseif($expediente->STATUS_ATENCION)
          <span style="background:rgba(255,255,255,.18);border:1px solid rgba(255,255,255,.3);color:#fff;padding:4px 14px;border-radius:20px;font-size:12px;font-weight:600;">{{ $expediente->STATUS_ATENCION }}</span>
        @endif
      </div>
    </div>
  </div>
</div>

{{-- General info --}}
<div class="content-card animate-in mb-4">
  <div class="card-header-custom">
    <h5 class="mb-0"><i class="fas fa-info-circle me-2" style="color:var(--mk-primary);"></i>Datos del Expediente</h5>
  </div>
  <div class="card-body">
    <div class="row g-3" style="font-size:13px;">
      <div class="col-md-4">
        <span style="color:var(--mk-text-secondary);font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:4px;">ID Expediente</span>
        <code style="font-size:12px;background:#F5F0E8;padding:4px 10px;border-radius:6px;color:var(--mk-primary);font-weight:700;">{{ $clave }}</code>
      </div>
      <div class="col-md-4">
        <span style="color:var(--mk-text-secondary);font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:4px;">Fecha de Apertura</span>
        <span class="fw-semibold">
          {{ $expediente->FECHA_APERTURA ? \Carbon\Carbon::parse($expediente->FECHA_APERTURA)->isoFormat('D [de] MMMM [de] YYYY') : '—' }}
        </span>
      </div>
      <div class="col-md-4">
        <span style="color:var(--mk-text-secondary);font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:4px;">Origen</span>
        <span class="fw-semibold">{{ $expediente->ORIGEN ?? '—' }}</span>
      </div>
      <div class="col-md-4">
        <span style="color:var(--mk-text-secondary);font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:4px;">Estado</span>
        <span class="fw-semibold">{{ $expediente->STATUS ?? '—' }}</span>
      </div>
      <div class="col-md-4">
        <span style="color:var(--mk-text-secondary);font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:4px;">Estado de Atención</span>
        <span class="fw-semibold">{{ $expediente->STATUS_ATENCION ?? '—' }}</span>
      </div>
    </div>
  </div>
</div>

{{-- Quick links to related DIR views --}}
<div class="content-card animate-in mb-4">
  <div class="card-header-custom">
    <h5 class="mb-0"><i class="fas fa-link me-2" style="color:var(--mk-primary);"></i>Módulos Relacionados</h5>
  </div>
  <div class="card-body">
    <div class="row g-3">
      <div class="col-md-4">
        <a href="{{ route('DIR.Notas.index', ['expediente_id' => $expediente->UUID]) }}"
           class="btn btn-outline-mk w-100" style="font-size:13px;padding:10px;">
          <i class="fas fa-file-medical me-2"></i>Notas de Evolución
        </a>
      </div>
      <div class="col-md-4">
        <a href="{{ route('DIR.Sesiones.index') }}"
           class="btn btn-outline-mk w-100" style="font-size:13px;padding:10px;">
          <i class="fas fa-comments me-2"></i>Sesiones de Terapia
        </a>
      </div>
      <div class="col-md-4">
        <a href="{{ route('DIR.InventarioPertenencias.index') }}"
           class="btn btn-outline-mk w-100" style="font-size:13px;padding:10px;">
          <i class="fas fa-box-open me-2"></i>Inventario de Pertenencias
        </a>
      </div>
    </div>
  </div>
</div>

@endsection
