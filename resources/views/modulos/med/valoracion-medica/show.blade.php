@extends('layouts.clinical')
@section('title', 'Valoración Médica — Detalle')
@section('page-title', 'Valoraciones Médicas')

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Valoración Médica</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item"><a href="{{ route('MED.ValoracionMedica.index') }}">Valoraciones</a></li>
          <li class="breadcrumb-item active">Detalle #{{ $valoracion->id }}</li>
        </ol>
      </nav>
    </div>
    <div class="d-flex align-items-center gap-2">
      @if(is_null($valoracion->apto))
        <span class="badge" style="background:#fff8e1;color:#856404;padding:6px 14px;border-radius:20px;font-size:12px;border:1px solid #ffc107;">
          Pendiente de resolución
        </span>
      @elseif($valoracion->apto)
        <span class="badge" style="background:#f0fdf4;color:#198754;padding:6px 14px;border-radius:20px;font-size:12px;border:1px solid #b7e4c7;">
          <i class="fas fa-check me-1"></i> Apto para internamiento
        </span>
      @else
        <span class="badge" style="background:#fff5f5;color:#dc3545;padding:6px 14px;border-radius:20px;font-size:12px;border:1px solid #f5c6cb;">
          <i class="fas fa-times me-1"></i> No apto
        </span>
      @endif
    </div>
  </div>
</div>

@if(session('success'))
<div class="alert alert-success mb-3">{{ session('success') }}</div>
@endif

{{-- ── Datos generales ───────────────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Datos generales</div>
  <div class="card-body">
    <div class="row g-3">
      <div class="col-md-4">
        <span class="mk-label">Paciente</span>
        <div class="fw-semibold">
          @if($valoracion->patient)
          <a href="{{ route('ADS.Pacientes.show', $valoracion->patient) }}"
             style="color:var(--mk-primary);text-decoration:none;">
            {{ $valoracion->patient->full_name }}
          </a>
          @else
            <span class="text-muted">—</span>
          @endif
        </div>
      </div>
      <div class="col-md-3">
        <span class="mk-label">Fecha y hora</span>
        <div>{{ $valoracion->fecha_hora?->format('d/m/Y H:i') ?? '—' }}</div>
      </div>
      <div class="col-md-2">
        <span class="mk-label">Tipo</span>
        <div>{{ ucfirst($valoracion->tipo_valoracion) }}</div>
      </div>
      <div class="col-md-3">
        <span class="mk-label">Médico</span>
        <div>{{ $valoracion->medico->name ?? '—' }}
          @if($valoracion->cedula_profesional)
            <small class="text-muted">Céd. {{ $valoracion->cedula_profesional }}</small>
          @endif
        </div>
      </div>

      <div class="col-md-2"><span class="mk-label">Edad</span><div>{{ $valoracion->edad ? $valoracion->edad.' años' : '—' }}</div></div>
      <div class="col-md-2"><span class="mk-label">Sexo</span><div>{{ $valoracion->sexo ?? '—' }}</div></div>
      <div class="col-md-2"><span class="mk-label">Estado civil</span><div>{{ $valoracion->estado_civil ?? '—' }}</div></div>
      <div class="col-md-2"><span class="mk-label">Escolaridad</span><div>{{ $valoracion->escolaridad ?? '—' }}</div></div>
      <div class="col-md-2">
        <span class="mk-label">Originario</span>
        <div>
          @if(!empty($valoracion->originario_ciudad) || !empty($valoracion->originario_estado))
            {{ trim(implode(', ', array_filter([$valoracion->originario_ciudad ?? '', $valoracion->originario_estado ?? '']))) }}
          @else
            {{ $valoracion->originario ?? '—' }}
          @endif
        </div>
      </div>
      <div class="col-md-2">
        <span class="mk-label">Residente</span>
        <div>
          @if(!empty($valoracion->residente_ciudad) || !empty($valoracion->residente_estado))
            {{ trim(implode(', ', array_filter([$valoracion->residente_ciudad ?? '', $valoracion->residente_estado ?? '']))) }}
          @else
            {{ $valoracion->residente ?? '—' }}
          @endif
        </div>
      </div>
    </div>
  </div>
</div>

{{-- ── Motivo y padecimiento ─────────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Motivo de consulta y padecimiento</div>
  <div class="card-body">
    <div class="row g-3">
      <div class="col-12">
        <span class="mk-label">Motivo de consulta</span>
        <p class="mb-0">{{ $valoracion->motivo_consulta ?: '—' }}</p>
      </div>
      <div class="col-12"><hr class="mk-divider"></div>
      <div class="col-12">
        <span class="mk-label">Padecimiento actual</span>
        <p class="mb-0" style="white-space:pre-wrap;">{{ $valoracion->padecimiento_actual ?: '—' }}</p>
      </div>
      <div class="col-12"><hr class="mk-divider"></div>
      <div class="col-md-6">
        <span class="mk-label">Síntomas generales</span>
        <p class="mb-0" style="white-space:pre-wrap;">{{ $valoracion->sintomas_generales ?: '—' }}</p>
      </div>
      <div class="col-md-6">
        <span class="mk-label">Tratamientos previos</span>
        <p class="mb-0" style="white-space:pre-wrap;">{{ $valoracion->tratamientos_previos ?: '—' }}</p>
      </div>
    </div>
  </div>
</div>

{{-- ── Signos vitales ────────────────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Signos vitales</div>
  <div class="card-body">
    <div class="row g-3 text-center">
      @php
        $signos = [
          ['label'=>'T.A.',     'value'=> $valoracion->ta_sistolica && $valoracion->ta_diastolica ? "{$valoracion->ta_sistolica}/{$valoracion->ta_diastolica}" : '—', 'unit'=>'mmHg', 'icon'=>'fa-heart-pulse'],
          ['label'=>'F.C.',     'value'=> $valoracion->frecuencia_cardiaca ?? '—',     'unit'=>'bpm',   'icon'=>'fa-heart'],
          ['label'=>'F.R.',     'value'=> $valoracion->frecuencia_respiratoria ?? '—', 'unit'=>'rpm',   'icon'=>'fa-lungs'],
          ['label'=>'Temp.',    'value'=> $valoracion->temperatura ? $valoracion->temperatura.'°' : '—', 'unit'=>'C', 'icon'=>'fa-thermometer-half'],
          ['label'=>'Peso',     'value'=> $valoracion->peso ?? '—',     'unit'=>'kg', 'icon'=>'fa-weight-scale'],
          ['label'=>'Talla',    'value'=> $valoracion->talla ?? '—',    'unit'=>'m',  'icon'=>'fa-ruler-vertical'],
        ];
      @endphp
      @foreach($signos as $signo)
      <div class="col-4 col-md-2">
        <div class="vs-card">
          <i class="fas {{ $signo['icon'] }} vs-icon"></i>
          <div class="vs-label">{{ $signo['label'] }}</div>
          <div class="vs-value">{{ $signo['value'] }}</div>
          <div class="vs-unit">{{ $signo['unit'] }}</div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</div>

{{-- ── Exploración y examen mental ──────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Exploración física y examen del estado mental</div>
  <div class="card-body">
    @if($valoracion->exploracion_fisica)
    <span class="mk-label">Exploración física</span>
    <p style="white-space:pre-wrap;">{{ $valoracion->exploracion_fisica }}</p>
    <hr class="mk-divider">
    @endif

    @php $em = $valoracion->examen_mental_array; @endphp
    @if(array_filter($em))
    <span class="mk-label mb-2">Examen del estado mental</span>
    <div class="row g-2">
      @php
        $labelsEM = [
          'orientacion'=>'Orientación','lenguaje'=>'Lenguaje','afecto'=>'Afecto',
          'pensamiento'=>'Pensamiento','sensoperceptivo'=>'Alteraciones sensoperceptivas',
          'juicio'=>'Juicio','memoria'=>'Memoria','cognicion'=>'Cognición',
        ];
      @endphp
      @foreach($labelsEM as $key => $label)
        @if(!empty($em[$key]))
        <div class="col-md-6">
          <div style="background:#faf7f7;border:0.5px solid rgba(123,28,46,0.12);border-radius:8px;padding:10px 14px;">
            <span style="font-size:10px;text-transform:uppercase;letter-spacing:0.05em;color:#6B5555;font-weight:600;">{{ $label }}</span>
            <div style="font-size:13px;margin-top:3px;">{{ $em[$key] }}</div>
          </div>
        </div>
        @endif
      @endforeach
    </div>
    @endif
  </div>
</div>

{{-- ── Diagnóstico y resolución ──────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Diagnóstico y plan</div>
  <div class="card-body">
    <div class="row g-3">
      <div class="col-12">
        <span class="mk-label">Diagnóstico</span>
        <p style="white-space:pre-wrap;">{{ $valoracion->diagnostico ?: '—' }}</p>
      </div>
      <div class="col-md-6">
        <span class="mk-label">Pronóstico</span>
        <p>{{ $valoracion->pronostico ?: '—' }}</p>
      </div>
      <div class="col-md-6">
        <span class="mk-label">Tratamiento sugerido</span>
        <p>{{ $valoracion->tratamiento_sugerido ?: '—' }}</p>
      </div>
      @if($valoracion->observaciones)
      <div class="col-12">
        <span class="mk-label">Observaciones</span>
        <p style="white-space:pre-wrap;">{{ $valoracion->observaciones }}</p>
      </div>
      @endif
      @if($valoracion->apto === false)
      <div class="col-12">
        <div class="alert alert-warning mb-0 d-flex justify-content-between align-items-center" style="font-size:13px;">
          <span>
            <i class="fas fa-share-from-square me-2"></i>
            El paciente fue marcado como no apto. Consulta las instituciones sugeridas para su redirección.
          </span>
          <a href="{{ route('MED.ValoracionMedica.redireccion', $valoracion) }}" class="btn btn-sm btn-warning">
            Ver instituciones
          </a>
        </div>
      </div>
      @endif
    </div>
  </div>
</div>

{{-- ── Seguimientos médicos ─────────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Seguimientos médicos</div>
  <div class="card-body">

    @forelse($valoracion->seguimientos as $seg)
    <div class="seguimiento-item mb-3 pb-3" style="border-bottom:0.5px solid rgba(123,28,46,0.1);">
      <div class="d-flex justify-content-between mb-1">
        <span style="font-size:12px;font-weight:600;color:var(--mk-primary);">
          {{ $seg->fecha?->format('d/m/Y H:i') ?? '—' }}
        </span>
        <span style="font-size:11px;color:#999;">{{ $seg->medico->name ?? '—' }}</span>
      </div>
      <p class="mb-0" style="font-size:13px;white-space:pre-wrap;">{{ $seg->observaciones }}</p>
    </div>
    @empty
    <p class="text-muted mb-3" style="font-size:13px;">Sin seguimientos registrados.</p>
    @endforelse

    <form method="POST"
      action="{{ route('MED.ValoracionMedica.seguimiento.store', ['valoracion_medica' => $valoracion->id]) }}"
      class="mt-2">
      @csrf
      <span class="mk-label mb-2">Agregar seguimiento</span>
      <div class="row g-2 align-items-end">
        <div class="col-md-3">
          <label class="mk-label">Fecha y hora</label>
          <input type="datetime-local" name="fecha" class="form-control"
            value="{{ now()->format('Y-m-d\TH:i') }}" required>
        </div>
        <div class="col-md-7">
          <label class="mk-label">Observaciones</label>
          <input type="text" name="observaciones" class="form-control"
            placeholder="Observaciones de este seguimiento..." required>
        </div>
        <div class="col-md-2">
          <button type="submit" class="btn btn-primary-mk w-100">
            <i class="fas fa-plus me-1"></i>Agregar
          </button>
        </div>
      </div>
    </form>

  </div>
</div>

<div class="d-flex gap-2 mb-4">
  <a href="{{ route('MED.ValoracionMedica.index', ['patient_id' => $valoracion->patient_id]) }}"
     class="btn btn-outline-mk">
    <i class="fas fa-arrow-left me-2"></i>Volver
  </a>
  <a href="{{ route('MED.ValoracionMedica.create', ['patient_id' => $valoracion->patient_id]) }}"
     class="btn btn-primary-mk">
    <i class="fas fa-plus me-2"></i>Nueva valoración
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
  .mk-divider {
    border: none; border-top: 0.5px solid rgba(123,28,46,0.15); margin: 12px 0;
  }
  .vs-card {
    background: #faf7f7; border: 0.5px solid rgba(123,28,46,0.12);
    border-radius: 10px; padding: 14px 8px;
    display: flex; flex-direction: column; align-items: center; gap: 3px;
  }
  .vs-icon { font-size: 16px; color: var(--mk-primary); margin-bottom: 4px; }
  .vs-label { font-size: 9px; color: #6B5555; text-transform: uppercase; letter-spacing: 0.06em; font-weight: 600; }
  .vs-value { font-size: 18px; font-weight: 700; color: #3a1a20; line-height: 1; }
  .vs-unit  { font-size: 9px; color: #999; }
  .form-control:focus { border-color: var(--mk-primary) !important; box-shadow: 0 0 0 3px rgba(123,28,46,0.12) !important; }
</style>
@endpush
