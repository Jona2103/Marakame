@extends('layouts.clinical')
@section('title', 'Signos Vitales — Detalle')
@section('page-title', 'Signos Vitales')

@push('styles')
<style>
  .mk-section-header { background:var(--mk-primary);color:#fff;padding:.6rem 1.1rem;font-size:13px;font-weight:500;display:flex;align-items:center;gap:8px;letter-spacing:.03em; }
  .mk-dot { width:7px;height:7px;border-radius:50%;background:#F4C0D1;flex-shrink:0;display:inline-block; }
  .mk-label { display:block;font-size:11px;color:#6B5555;margin-bottom:4px;text-transform:uppercase;letter-spacing:.04em; }
  .mk-divider { border:none;border-top:.5px solid rgba(123,28,46,.15);margin:12px 0; }
  .vs-card { background:#faf7f7;border:.5px solid rgba(123,28,46,.12);border-radius:10px;padding:16px 8px;display:flex;flex-direction:column;align-items:center;gap:4px;transition:box-shadow .15s; }
  .vs-card.vs-alert { background:#fff5f5;border-color:rgba(220,53,69,.35); }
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
      <h1>Detalle de Signos Vitales</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item"><a href="{{ route('DIR.SignosVitales.index') }}">Signos Vitales</a></li>
          <li class="breadcrumb-item active">Detalle</li>
        </ol>
      </nav>
    </div>
    @if($vitalSign->is_alert_triggered)
      <span class="badge" style="background:#fff5f5;color:#dc3545;padding:6px 14px;border-radius:20px;font-size:12px;font-weight:600;border:1px solid #f5c6cb;">
        <i class="fas fa-triangle-exclamation me-1"></i> Alerta activa
      </span>
    @else
      <span class="badge" style="background:#f0fdf4;color:#198754;padding:6px 14px;border-radius:20px;font-size:12px;font-weight:500;border:1px solid #b7e4c7;">
        <i class="fas fa-check me-1"></i> Valores normales
      </span>
    @endif
  </div>
</div>

<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Datos generales</div>
  <div class="card-body">
    <div class="row g-3">
      <div class="col-md-4">
        <span class="mk-label">Paciente</span>
        <div class="fw-semibold">
          @if($vitalSign->patient)
          <a href="{{ route('DIR.Pacientes.show', $vitalSign->patient) }}" style="color:var(--mk-primary);text-decoration:none;">
            {{ $vitalSign->patient->full_name }}
          </a>
          @else<span class="text-muted">—</span>@endif
        </div>
      </div>
      <div class="col-md-3">
        <span class="mk-label">Fecha y hora</span>
        <div>{{ $vitalSign->recorded_at->format('d/m/Y H:i') }}</div>
      </div>
      <div class="col-md-2">
        <span class="mk-label">Escala de dolor</span>
        <div>{{ $vitalSign->pain_scale ?? '—' }} / 10</div>
      </div>
      <div class="col-md-3">
        <span class="mk-label">Registró</span>
        <div>{{ $vitalSign->recordedBy->name ?? '—' }}
          <small class="text-muted">({{ $vitalSign->author_role ?? '—' }})</small>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Signos vitales</div>
  <div class="card-body">
    <div class="row g-3 text-center">
      @php
        $signos = [
          ['label' => 'T.A.',    'value' => $vitalSign->blood_pressure ?? '—',                              'unit' => 'mmHg',  'icon' => 'fa-heart-pulse',       'alert' => $vitalSign->systolic_bp > 180 || $vitalSign->diastolic_bp > 110],
          ['label' => 'F.C.',    'value' => $vitalSign->heart_rate ? $vitalSign->heart_rate : '—',           'unit' => 'bpm',   'icon' => 'fa-heart',             'alert' => $vitalSign->heart_rate && ($vitalSign->heart_rate < 50 || $vitalSign->heart_rate > 150)],
          ['label' => 'F.R.',    'value' => $vitalSign->respiratory_rate ?? '—',                             'unit' => 'rpm',   'icon' => 'fa-lungs',             'alert' => $vitalSign->respiratory_rate && ($vitalSign->respiratory_rate < 8 || $vitalSign->respiratory_rate > 30)],
          ['label' => 'Temp.',   'value' => $vitalSign->temperature ? $vitalSign->temperature.'°' : '—',     'unit' => 'C',     'icon' => 'fa-thermometer-half',  'alert' => $vitalSign->temperature > 39],
          ['label' => 'SpO₂',   'value' => $vitalSign->oxygen_saturation ?? '—',                            'unit' => '%',     'icon' => 'fa-droplet',           'alert' => $vitalSign->oxygen_saturation && $vitalSign->oxygen_saturation < 90],
          ['label' => 'Peso',    'value' => $vitalSign->weight ?? '—',                                       'unit' => 'kg',    'icon' => 'fa-weight-scale',      'alert' => false],
          ['label' => 'Talla',   'value' => $vitalSign->height ?? '—',                                       'unit' => 'm',     'icon' => 'fa-ruler-vertical',    'alert' => false],
          ['label' => 'Glucosa', 'value' => $vitalSign->glucose_level ?? '—',                                'unit' => 'mg/dL', 'icon' => 'fa-vial',              'alert' => $vitalSign->glucose_level && ($vitalSign->glucose_level > 300 || $vitalSign->glucose_level < 50)],
        ];
      @endphp
      @foreach($signos as $signo)
      <div class="col-6 col-md-3">
        <div class="vs-card {{ $signo['alert'] ? 'vs-alert' : '' }}">
          <i class="fas {{ $signo['icon'] }} vs-icon {{ $signo['alert'] ? 'text-danger' : '' }}"></i>
          <div class="vs-label">{{ $signo['label'] }}</div>
          <div class="vs-value {{ $signo['alert'] ? 'text-danger' : '' }}">{{ $signo['value'] }}</div>
          <div class="vs-unit">{{ $signo['unit'] }}</div>
        </div>
      </div>
      @endforeach
    </div>
    @if($vitalSign->observations)
    <hr class="mk-divider mt-3">
    <div class="mt-2">
      <span class="mk-label">Observaciones</span>
      <p class="mb-0" style="white-space:pre-wrap;">{{ $vitalSign->observations }}</p>
    </div>
    @endif
  </div>
</div>

<div class="mb-4">
  <a href="{{ route('DIR.SignosVitales.index', ['patient_id' => $vitalSign->patient_id]) }}"
     class="btn btn-outline-mk">
    <i class="fas fa-arrow-left me-2"></i>Volver al paciente
  </a>
</div>

@endsection
