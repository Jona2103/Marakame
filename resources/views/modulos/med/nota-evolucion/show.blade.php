@extends('layouts.clinical')
@section('title', 'Nota de Evolución')
@section('page-title', 'Notas de Evolución')

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Nota de Evolución</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item"><a href="{{ route('MED.NotaEvolucion.index') }}">Notas de Evolución</a></li>
          <li class="breadcrumb-item active">Sesión #{{ $nota->no_sesion }}</li>
        </ol>
      </nav>
    </div>
    <span class="sesion-badge-lg">Sesión #{{ $nota->no_sesion }}</span>
  </div>
</div>

{{-- ── Datos generales ───────────────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Datos de la sesión</div>
  <div class="card-body">
    <div class="row g-3">

      <div class="col-md-4">
        <span class="mk-label">Paciente</span>
        <div class="fw-semibold">
          @if($nota->patient)
            <a href="{{ route('ADS.Pacientes.show', $nota->patient) }}"
               style="color:var(--mk-primary);text-decoration:none;">
              {{ $nota->patient->full_name }}
            </a>
          @else
            <span class="text-muted">—</span>
          @endif
        </div>
      </div>

      <div class="col-md-2">
        <span class="mk-label">Fecha</span>
        <div>{{ $nota->fecha?->format('d/m/Y') ?? '—' }}</div>
      </div>

      <div class="col-md-2">
        <span class="mk-label">Hora</span>
        <div>{{ $nota->hora ? \Carbon\Carbon::parse($nota->hora)->format('H:i') : '—' }}</div>
      </div>

      <div class="col-md-4">
        <span class="mk-label">Médico</span>
        <div>{{ $nota->medico->name ?? '—' }}
          @if($nota->cedula_profesional)
            <small class="text-muted"> · Céd. {{ $nota->cedula_profesional }}</small>
          @endif
        </div>
      </div>

      @if($nota->admission)
      <div class="col-md-4">
        <span class="mk-label">Ingreso vinculado</span>
        <div>{{ $nota->admission->admission_date?->format('d/m/Y') ?? '—' }} — {{ ucfirst($nota->admission->status) }}</div>
      </div>
      @endif

      @if($nota->proxima_sesion)
      <div class="col-md-4">
        <span class="mk-label">Próxima sesión</span>
        <div style="color:var(--mk-primary);font-weight:600;">
          <i class="fas fa-calendar-check me-1"></i>{{ $nota->proxima_sesion->format('d/m/Y') }}
        </div>
      </div>
      @endif

    </div>
  </div>
</div>

{{-- ── Signos vitales ────────────────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Signos vitales</div>
  <div class="card-body">
    <div class="row g-3 text-center">
      @php
        $svs = [
          ['label'=>'F.C.',    'value'=>$nota->frecuencia_cardiaca ?? '—',      'unit'=>'bpm',  'icon'=>'fa-heart',           'alert'=> $nota->frecuencia_cardiaca && ($nota->frecuencia_cardiaca < 50 || $nota->frecuencia_cardiaca > 150)],
          ['label'=>'F.R.',    'value'=>$nota->frecuencia_respiratoria ?? '—',  'unit'=>'rpm',  'icon'=>'fa-lungs',           'alert'=> $nota->frecuencia_respiratoria && ($nota->frecuencia_respiratoria < 8 || $nota->frecuencia_respiratoria > 30)],
          ['label'=>'Temp.',   'value'=>$nota->temperatura ? $nota->temperatura.'°' : '—', 'unit'=>'C', 'icon'=>'fa-thermometer-half', 'alert'=>$nota->temperatura && $nota->temperatura > 39],
          ['label'=>'T.A.',    'value'=>$nota->tension_arterial ?? '—',         'unit'=>'mmHg', 'icon'=>'fa-heart-pulse',     'alert'=> $nota->ta_sistolica > 180 || $nota->ta_diastolica > 110],
          ['label'=>'Talla',   'value'=>$nota->talla ?? '—',                    'unit'=>'m',    'icon'=>'fa-ruler-vertical',  'alert'=>false],
          ['label'=>'Peso',    'value'=>$nota->peso ?? '—',                     'unit'=>'kg',   'icon'=>'fa-weight-scale',    'alert'=>false],
        ];
      @endphp
      @foreach($svs as $sv)
      <div class="col-4 col-md-2">
        <div class="vs-card {{ $sv['alert'] ? 'vs-alert' : '' }}">
          <i class="fas {{ $sv['icon'] }} vs-icon {{ $sv['alert'] ? 'text-danger' : '' }}"></i>
          <div class="vs-label">{{ $sv['label'] }}</div>
          <div class="vs-value {{ $sv['alert'] ? 'text-danger' : '' }}">{{ $sv['value'] }}</div>
          <div class="vs-unit">{{ $sv['unit'] }}</div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</div>

{{-- ── Contenido clínico ────────────────────────────────────────── --}}
@php
  $secciones = [
    ['label'=>'Evolución y actualización del cuadro clínico', 'value'=>$nota->evolucion_cuadro,         'full'=>true],
    ['label'=>'Exploración física',                            'value'=>$nota->exploracion_fisica,        'full'=>true],
    ['label'=>'Resultados de estudios auxiliares',             'value'=>$nota->estudios_auxiliares,       'full'=>true],
    ['label'=>'Diagnóstico o problemas clínicos',              'value'=>$nota->diagnostico,               'full'=>false],
    ['label'=>'Pronóstico',                                    'value'=>$nota->pronostico,                'full'=>false],
    ['label'=>'Tratamiento e indicaciones médicas',            'value'=>$nota->tratamiento_indicaciones,  'full'=>false],
    ['label'=>'Observaciones',                                 'value'=>$nota->observaciones,             'full'=>false],
  ];
  $tieneContenido = collect($secciones)->filter(fn($s) => !empty($s['value']))->isNotEmpty();
@endphp

@if($tieneContenido)
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Registro clínico</div>
  <div class="card-body">
    <div class="row g-3">
      @foreach($secciones as $sec)
        @if(!empty($sec['value']))
        <div class="{{ $sec['full'] ? 'col-12' : 'col-md-6' }}">
          <span class="mk-label">{{ $sec['label'] }}</span>
          <p style="white-space:pre-wrap;font-size:13px;margin:0;">{{ $sec['value'] }}</p>
        </div>
        @if(!$loop->last && !$sec['full'])
        @endif
        @endif
      @endforeach
    </div>
  </div>
</div>
@endif

<div class="d-flex gap-2 mb-4">
  <a href="{{ route('MED.NotaEvolucion.index', ['patient_id' => $nota->patient_id]) }}"
     class="btn btn-outline-mk">
    <i class="fas fa-arrow-left me-2"></i>Volver
  </a>
  @canWrite
  <a href="{{ route('MED.NotaEvolucion.create', ['patient_id' => $nota->patient_id]) }}"
     class="btn btn-primary-mk">
    <i class="fas fa-plus me-2"></i>Nueva nota
  </a>
  @endcanWrite
  <a href="{{ route('MED.NotaEvolucion.pdf', ['nota' => $nota->id]) }}"
     target="_blank" class="btn btn-outline-mk ms-auto">
    <i class="fas fa-file-pdf me-2"></i>Generar PDF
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
  .sesion-badge-lg {
    background: var(--mk-primary); color: #fff;
    font-size: 13px; font-weight: 700;
    padding: 6px 18px; border-radius: 20px;
  }
  .vs-card {
    background: #faf7f7; border: 0.5px solid rgba(123,28,46,0.12);
    border-radius: 10px; padding: 14px 8px;
    display: flex; flex-direction: column; align-items: center; gap: 3px;
  }
  .vs-card.vs-alert {
    background: #fff5f5; border-color: rgba(220,53,69,0.35);
  }
  .vs-icon  { font-size: 16px; color: var(--mk-primary); margin-bottom: 4px; }
  .vs-label { font-size: 9px; color: #6B5555; text-transform: uppercase; letter-spacing: 0.06em; font-weight: 600; }
  .vs-value { font-size: 18px; font-weight: 700; color: #3a1a20; line-height: 1; }
  .vs-unit  { font-size: 9px; color: #999; }
</style>
@endpush
