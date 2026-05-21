@extends('layouts.clinical')
@section('title', 'Valoración Médica — Detalle')
@section('page-title', 'Valoraciones Médicas')

@push('styles')
<style>
  .mk-section-header { background:var(--mk-primary);color:#fff;padding:.6rem 1.1rem;font-size:13px;font-weight:500;display:flex;align-items:center;gap:8px;letter-spacing:.03em; }
  .mk-dot { width:7px;height:7px;border-radius:50%;background:#F4C0D1;flex-shrink:0;display:inline-block; }
  .mk-label { display:block;font-size:11px;color:#6B5555;margin-bottom:4px;text-transform:uppercase;letter-spacing:.04em; }
  .mk-divider { border:none;border-top:.5px solid rgba(123,28,46,.15);margin:12px 0; }
  .vs-card { background:#faf7f7;border:.5px solid rgba(123,28,46,.12);border-radius:10px;padding:16px 8px;display:flex;flex-direction:column;align-items:center;gap:4px; }
  .vs-icon { font-size:18px;color:var(--mk-primary);margin-bottom:4px; }
  .vs-label { font-size:10px;color:#6B5555;text-transform:uppercase;letter-spacing:.06em;font-weight:600; }
  .vs-value { font-size:22px;font-weight:700;color:#3a1a20;line-height:1; }
  .vs-unit { font-size:10px;color:#999; }
</style>
@endpush

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Valoración Médica</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item"><a href="{{ route('DIR.ValoracionMedica.index') }}">Valoraciones</a></li>
          <li class="breadcrumb-item active">Detalle #{{ $valoracion_medica->id }}</li>
        </ol>
      </nav>
    </div>
    <div class="d-flex align-items-center gap-2">
      @if(is_null($valoracion_medica->apto))
        <span class="badge" style="background:#fff8e1;color:#856404;padding:6px 14px;border-radius:20px;font-size:12px;border:1px solid #ffc107;">Pendiente de resolución</span>
      @elseif($valoracion_medica->apto)
        <span class="badge" style="background:#f0fdf4;color:#198754;padding:6px 14px;border-radius:20px;font-size:12px;border:1px solid #b7e4c7;"><i class="fas fa-check me-1"></i> Apto para internamiento</span>
      @else
        <span class="badge" style="background:#fff5f5;color:#dc3545;padding:6px 14px;border-radius:20px;font-size:12px;border:1px solid #f5c6cb;"><i class="fas fa-times me-1"></i> No apto</span>
      @endif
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
          @if($valoracion_medica->patient)
          <a href="{{ route('DIR.Pacientes.show', $valoracion_medica->patient) }}" style="color:var(--mk-primary);text-decoration:none;">{{ $valoracion_medica->patient->full_name }}</a>
          @else<span class="text-muted">—</span>@endif
        </div>
      </div>
      <div class="col-md-3"><span class="mk-label">Fecha y hora</span><div>{{ $valoracion_medica->fecha_hora?->format('d/m/Y H:i') ?? '—' }}</div></div>
      <div class="col-md-2"><span class="mk-label">Tipo</span><div>{{ ucfirst($valoracion_medica->tipo_valoracion) }}</div></div>
      <div class="col-md-3"><span class="mk-label">Médico</span><div>{{ $valoracion_medica->medico->name ?? '—' }}@if($valoracion_medica->cedula_profesional)<small class="text-muted"> Céd. {{ $valoracion_medica->cedula_profesional }}</small>@endif</div></div>
      <div class="col-md-2"><span class="mk-label">Edad</span><div>{{ $valoracion_medica->edad ? $valoracion_medica->edad.' años' : '—' }}</div></div>
      <div class="col-md-2"><span class="mk-label">Sexo</span><div>{{ $valoracion_medica->sexo ?? '—' }}</div></div>
      <div class="col-md-2"><span class="mk-label">Estado civil</span><div>{{ $valoracion_medica->estado_civil ?? '—' }}</div></div>
      <div class="col-md-2"><span class="mk-label">Escolaridad</span><div>{{ $valoracion_medica->escolaridad ?? '—' }}</div></div>
      <div class="col-md-2">
        <span class="mk-label">Originario</span>
        <div>
          @if(!empty($valoracion_medica->originario_ciudad) || !empty($valoracion_medica->originario_estado))
            {{ trim(implode(', ', array_filter([$valoracion_medica->originario_ciudad ?? '', $valoracion_medica->originario_estado ?? '']))) }}
          @else
            {{ $valoracion_medica->originario ?? '—' }}
          @endif
        </div>
      </div>
      <div class="col-md-2">
        <span class="mk-label">Residente</span>
        <div>
          @if(!empty($valoracion_medica->residente_ciudad) || !empty($valoracion_medica->residente_estado))
            {{ trim(implode(', ', array_filter([$valoracion_medica->residente_ciudad ?? '', $valoracion_medica->residente_estado ?? '']))) }}
          @else
            {{ $valoracion_medica->residente ?? '—' }}
          @endif
        </div>
      </div>
    </div>
  </div>
</div>

<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Motivo de consulta y padecimiento</div>
  <div class="card-body">
    <div class="row g-3">
      <div class="col-12"><span class="mk-label">Motivo de consulta</span><p class="mb-0">{{ $valoracion_medica->motivo_consulta ?: '—' }}</p></div>
      <div class="col-12"><hr class="mk-divider"></div>
      <div class="col-12"><span class="mk-label">Padecimiento actual</span><p class="mb-0" style="white-space:pre-wrap;">{{ $valoracion_medica->padecimiento_actual ?: '—' }}</p></div>
      <div class="col-12"><hr class="mk-divider"></div>
      <div class="col-md-6"><span class="mk-label">Síntomas generales</span><p class="mb-0" style="white-space:pre-wrap;">{{ $valoracion_medica->sintomas_generales ?: '—' }}</p></div>
      <div class="col-md-6"><span class="mk-label">Tratamientos previos</span><p class="mb-0" style="white-space:pre-wrap;">{{ $valoracion_medica->tratamientos_previos ?: '—' }}</p></div>
    </div>
  </div>
</div>

<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Signos vitales</div>
  <div class="card-body">
    <div class="row g-3 text-center">
      @php
        $signos = [
          ['label'=>'T.A.',  'value'=> $valoracion_medica->ta_sistolica && $valoracion_medica->ta_diastolica ? "{$valoracion_medica->ta_sistolica}/{$valoracion_medica->ta_diastolica}" : '—', 'unit'=>'mmHg', 'icon'=>'fa-heart-pulse'],
          ['label'=>'F.C.',  'value'=> $valoracion_medica->frecuencia_cardiaca ?? '—',     'unit'=>'bpm', 'icon'=>'fa-heart'],
          ['label'=>'F.R.',  'value'=> $valoracion_medica->frecuencia_respiratoria ?? '—', 'unit'=>'rpm', 'icon'=>'fa-lungs'],
          ['label'=>'Temp.', 'value'=> $valoracion_medica->temperatura ? $valoracion_medica->temperatura.'°' : '—', 'unit'=>'C', 'icon'=>'fa-thermometer-half'],
          ['label'=>'Peso',  'value'=> $valoracion_medica->peso ?? '—', 'unit'=>'kg', 'icon'=>'fa-weight-scale'],
          ['label'=>'Talla', 'value'=> $valoracion_medica->talla ?? '—', 'unit'=>'m', 'icon'=>'fa-ruler-vertical'],
        ];
      @endphp
      @foreach($signos as $signo)
      <div class="col-4 col-md-2">
        <div class="vs-card"><i class="fas {{ $signo['icon'] }} vs-icon"></i><div class="vs-label">{{ $signo['label'] }}</div><div class="vs-value">{{ $signo['value'] }}</div><div class="vs-unit">{{ $signo['unit'] }}</div></div>
      </div>
      @endforeach
    </div>
  </div>
</div>

<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Exploración física y examen del estado mental</div>
  <div class="card-body">
    @if($valoracion_medica->exploracion_fisica)
    <span class="mk-label">Exploración física</span>
    <p style="white-space:pre-wrap;">{{ $valoracion_medica->exploracion_fisica }}</p>
    <hr class="mk-divider">
    @endif
    @php $em = $valoracion_medica->examen_mental_array ?? []; @endphp
    @if(array_filter($em))
    <span class="mk-label mb-2">Examen del estado mental</span>
    <div class="row g-2">
      @php $labelsEM = ['orientacion'=>'Orientación','lenguaje'=>'Lenguaje','afecto'=>'Afecto','pensamiento'=>'Pensamiento','sensoperceptivo'=>'Alteraciones sensoperceptivas','juicio'=>'Juicio','memoria'=>'Memoria','cognicion'=>'Cognición']; @endphp
      @foreach($labelsEM as $key => $label)
        @if(!empty($em[$key]))
        <div class="col-md-6">
          <div style="background:#faf7f7;border:.5px solid rgba(123,28,46,.12);border-radius:8px;padding:10px 14px;">
            <span style="font-size:10px;text-transform:uppercase;letter-spacing:.05em;color:#6B5555;font-weight:600;">{{ $label }}</span>
            <div style="font-size:13px;margin-top:3px;">{{ $em[$key] }}</div>
          </div>
        </div>
        @endif
      @endforeach
    </div>
    @endif
  </div>
</div>

<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Diagnóstico y plan</div>
  <div class="card-body">
    <div class="row g-3">
      <div class="col-12"><span class="mk-label">Diagnóstico</span><p style="white-space:pre-wrap;">{{ $valoracion_medica->diagnostico ?: '—' }}</p></div>
      <div class="col-md-6"><span class="mk-label">Pronóstico</span><p>{{ $valoracion_medica->pronostico ?: '—' }}</p></div>
      <div class="col-md-6"><span class="mk-label">Tratamiento sugerido</span><p>{{ $valoracion_medica->tratamiento_sugerido ?: '—' }}</p></div>
      @if($valoracion_medica->observaciones)
      <div class="col-12"><span class="mk-label">Observaciones</span><p style="white-space:pre-wrap;">{{ $valoracion_medica->observaciones }}</p></div>
      @endif
    </div>
  </div>
</div>

@if($valoracion_medica->seguimientos?->count())
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Seguimientos médicos</div>
  <div class="card-body">
    @foreach($valoracion_medica->seguimientos as $seg)
    <div class="mb-3 pb-3" style="border-bottom:.5px solid rgba(123,28,46,.1);">
      <div class="d-flex justify-content-between mb-1">
        <span style="font-size:12px;font-weight:600;color:var(--mk-primary);">{{ $seg->fecha?->format('d/m/Y H:i') ?? '—' }}</span>
        <span style="font-size:11px;color:#999;">{{ $seg->medico->name ?? '—' }}</span>
      </div>
      <p class="mb-0" style="font-size:13px;white-space:pre-wrap;">{{ $seg->nota }}</p>
    </div>
    @endforeach
  </div>
</div>
@endif

<div class="mb-4">
  <a href="{{ route('DIR.ValoracionMedica.index') }}" class="btn btn-outline-mk">
    <i class="fas fa-arrow-left me-2"></i>Volver a Valoraciones
  </a>
</div>

@endsection
