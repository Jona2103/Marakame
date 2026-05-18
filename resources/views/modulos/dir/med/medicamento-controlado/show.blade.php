@extends('layouts.clinical')
@section('title', 'Medicamento Controlado — Detalle')
@section('page-title', 'Medicamento Controlado')

@push('styles')
<style>
  .mk-section-header { background:var(--mk-primary);color:#fff;padding:.6rem 1.1rem;font-size:13px;font-weight:500;display:flex;align-items:center;gap:8px;letter-spacing:.03em; }
  .mk-dot { width:7px;height:7px;border-radius:50%;background:#F4C0D1;flex-shrink:0;display:inline-block; }
  .mk-label { display:block;font-size:11px;color:#6B5555;margin-bottom:4px;text-transform:uppercase;letter-spacing:.04em; }
  .mk-divider { border:none;border-top:0.5px solid rgba(123,28,46,0.15);margin:12px 0; }
  .med-highlight { background:#faf7f7;border:0.5px solid rgba(123,28,46,0.15);border-radius:10px;padding:16px 20px; }
  .med-nombre { font-size:20px;font-weight:700;color:#3a1a20; }
  .med-cantidad { font-size:16px;font-weight:600;color:var(--mk-primary); }
  .clave-badge { display:inline-block;font-size:11px;font-weight:600;padding:2px 9px;border-radius:12px; }
  .clave-badge-lg { display:inline-block;font-size:13px;font-weight:700;padding:6px 16px;border-radius:20px; }
  .clave-1,.clave-badge-lg.clave-1 { background:#e8f5e9;color:#2e7d32; }
  .clave-2,.clave-badge-lg.clave-2 { background:#e3f2fd;color:#1565c0; }
  .clave-3,.clave-badge-lg.clave-3 { background:#fff8e1;color:#f57f17; }
  .clave-4,.clave-badge-lg.clave-4 { background:var(--mk-light);color:var(--mk-primary); }
  .clave-5,.clave-badge-lg.clave-5 { background:#f3e5f5;color:#6a1b9a; }
  .via-badge { display:inline-block;font-size:13px;font-weight:700;background:#f5f5f5;color:#444;padding:3px 10px;border-radius:6px;font-family:monospace; }
</style>
@endpush

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Registro de Medicamento</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item"><a href="{{ route('DIR.MedicamentoControlado.index') }}">Medicamento Controlado</a></li>
          <li class="breadcrumb-item active">#{{ $medicamentoControlado->id }}</li>
        </ol>
      </nav>
    </div>
    <span class="clave-badge-lg clave-{{ $medicamentoControlado->clave }}">
      {{ $medicamentoControlado->clave }} · {{ $medicamentoControlado->clave_texto }}
    </span>
  </div>
</div>

<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Identificación</div>
  <div class="card-body">
    <div class="row g-3">

      <div class="col-md-4">
        <span class="mk-label">Paciente</span>
        <div class="fw-semibold">
          @if($medicamentoControlado->patient)
            <a href="{{ route('DIR.Pacientes.show', $medicamentoControlado->patient) }}" style="color:var(--mk-primary);text-decoration:none;">
              {{ $medicamentoControlado->patient->full_name }}
            </a>
          @else
            <span class="text-muted">—</span>
          @endif
        </div>
      </div>

      <div class="col-md-2">
        <span class="mk-label">Fecha</span>
        <div>{{ $medicamentoControlado->fecha->format('d/m/Y') }}</div>
      </div>

      <div class="col-md-2">
        <span class="mk-label">Hora</span>
        <div>{{ \Carbon\Carbon::parse($medicamentoControlado->hora)->format('H:i') }}</div>
      </div>

      <div class="col-md-4">
        <span class="mk-label">Registrado por</span>
        <div>{{ $medicamentoControlado->registradoPor->name ?? '—' }}</div>
      </div>

      @if($medicamentoControlado->admission)
      <div class="col-md-4">
        <span class="mk-label">Ingreso vinculado</span>
        <div>{{ $medicamentoControlado->admission->admission_date?->format('d/m/Y') ?? '—' }} — {{ ucfirst($medicamentoControlado->admission->status) }}</div>
      </div>
      @endif

    </div>
  </div>
</div>

<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Datos del medicamento</div>
  <div class="card-body">

    <div class="med-highlight mb-3">
      <div class="med-nombre">{{ $medicamentoControlado->medicamento }}</div>
      <div class="d-flex flex-wrap gap-3 mt-2">

        <div>
          <span class="mk-label">Cantidad</span>
          <span class="med-cantidad">{{ $medicamentoControlado->cantidad }} {{ $medicamentoControlado->unidad_cantidad }}</span>
        </div>

        @if($medicamentoControlado->presentacion)
        <div>
          <span class="mk-label">Presentación</span>
          <span style="font-size:14px;">{{ $medicamentoControlado->presentacion }}</span>
        </div>
        @endif

        @if($medicamentoControlado->via_administracion)
        <div>
          <span class="mk-label">Vía</span>
          <span class="via-badge">{{ $medicamentoControlado->via_administracion }}</span>
        </div>
        @endif

      </div>
    </div>

    <div class="row g-3">
      <div class="col-md-3">
        <span class="mk-label">Procedencia</span>
        <div>
          <span class="clave-badge clave-{{ $medicamentoControlado->clave }}">
            {{ $medicamentoControlado->clave }} · {{ $medicamentoControlado->clave_texto }}
          </span>
        </div>
      </div>

      @if($medicamentoControlado->nombre_autorizo)
      <div class="col-md-4">
        <span class="mk-label">Autorizó</span>
        <div><i class="fas fa-user-check me-1 text-muted"></i>{{ $medicamentoControlado->nombre_autorizo }}</div>
      </div>
      @endif

      @if($medicamentoControlado->nombre_administro)
      <div class="col-md-4">
        <span class="mk-label">Administró</span>
        <div><i class="fas fa-syringe me-1 text-muted"></i>{{ $medicamentoControlado->nombre_administro }}</div>
      </div>
      @endif
    </div>

    @if($medicamentoControlado->observaciones)
    <hr class="mk-divider mt-3">
    <span class="mk-label">Observaciones</span>
    <p style="white-space:pre-wrap;font-size:13px;margin:0;">{{ $medicamentoControlado->observaciones }}</p>
    @endif

  </div>
</div>

<div class="d-flex gap-2 mb-4">
  <a href="{{ route('DIR.MedicamentoControlado.index', ['patient_id' => $medicamentoControlado->patient_id]) }}" class="btn btn-outline-mk">
    <i class="fas fa-arrow-left me-2"></i>Volver
  </a>
</div>

@endsection
