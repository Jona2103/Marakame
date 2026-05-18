@extends('layouts.clinical')
@section('title', 'Atención a Personal — Detalle')
@section('page-title', 'Atención Médica a Personal')

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Atención Médica a Personal</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item"><a href="{{ route('MED.AtencionPersonal.index') }}">Atención a Personal</a></li>
          <li class="breadcrumb-item active">#{{ $atencion->id }}</li>
        </ol>
      </nav>
    </div>
    <div style="font-size:11px;color:#6B5555;text-align:right;">
      <div>Instituto Marakame</div>
      <div style="font-weight:600;">{{ $atencion->fecha->format('d/m/Y H:i') }}</div>
    </div>
  </div>
</div>

{{-- ── Datos del trabajador ──────────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Datos del trabajador</div>
  <div class="card-body">
    <div class="row g-3">

      <div class="col-md-4">
        <span class="mk-label">Trabajador</span>
        <div class="fw-semibold" style="font-size:15px;">{{ $atencion->personal->name ?? '—' }}</div>
        @if($atencion->personal?->role)
          <small class="text-muted">{{ ucfirst(str_replace('_',' ',$atencion->personal->role)) }}</small>
        @endif
      </div>

      <div class="col-md-3">
        <span class="mk-label">Área</span>
        <div>{{ $atencion->area ?: '—' }}</div>
      </div>

      <div class="col-md-3">
        <span class="mk-label">Fecha y hora</span>
        <div>{{ $atencion->fecha->format('d/m/Y H:i') }}</div>
      </div>

      <div class="col-md-2">
        <span class="mk-label">Médico tratante</span>
        <div>{{ $atencion->medico->name ?? '—' }}</div>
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
        $svs = [
          ['label'=>'T.A.',   'value'=> $atencion->tension_arterial ?? '—',             'unit'=>'mmHg', 'icon'=>'fa-heart-pulse',     'alert'=> $atencion->ta_sistolica > 180 || $atencion->ta_diastolica > 110],
          ['label'=>'F.C.',   'value'=> $atencion->frecuencia_cardiaca ?? '—',          'unit'=>'bpm',  'icon'=>'fa-heart',            'alert'=> $atencion->frecuencia_cardiaca && ($atencion->frecuencia_cardiaca < 50 || $atencion->frecuencia_cardiaca > 150)],
          ['label'=>'F.R.',   'value'=> $atencion->frecuencia_respiratoria ?? '—',      'unit'=>'rpm',  'icon'=>'fa-lungs',            'alert'=> $atencion->frecuencia_respiratoria && ($atencion->frecuencia_respiratoria < 8 || $atencion->frecuencia_respiratoria > 30)],
          ['label'=>'Temp.',  'value'=> $atencion->temperatura ? $atencion->temperatura.'°' : '—', 'unit'=>'C', 'icon'=>'fa-thermometer-half', 'alert'=> $atencion->temperatura && $atencion->temperatura > 39],
        ];
      @endphp
      @foreach($svs as $sv)
      <div class="col-6 col-md-3">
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

{{-- ── Antecedentes ──────────────────────────────────────────────── --}}
@php
  $tieneAnt = $atencion->alergias || $atencion->enfermedades_cronicas || $atencion->cirugias;
@endphp
@if($tieneAnt)
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Antecedentes relevantes</div>
  <div class="card-body">
    <div class="row g-3">
      @if($atencion->alergias)
      <div class="col-md-4">
        <span class="mk-label">Alergias</span>
        <p style="font-size:13px;margin:0;">{{ $atencion->alergias }}</p>
      </div>
      @endif
      @if($atencion->enfermedades_cronicas)
      <div class="col-md-4">
        <span class="mk-label">Enfermedades crónicas</span>
        <p style="font-size:13px;margin:0;">{{ $atencion->enfermedades_cronicas }}</p>
      </div>
      @endif
      @if($atencion->cirugias)
      <div class="col-md-4">
        <span class="mk-label">Cirugías previas</span>
        <p style="font-size:13px;margin:0;">{{ $atencion->cirugias }}</p>
      </div>
      @endif
    </div>
  </div>
</div>
@endif

{{-- ── Motivo y tratamiento ──────────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Motivo de atención y tratamiento</div>
  <div class="card-body">
    <div class="row g-3">

      <div class="col-12">
        <span class="mk-label">Motivo de atención</span>
        <p style="white-space:pre-wrap;margin:0;">{{ $atencion->motivo_atencion }}</p>
      </div>

      @if($atencion->diagnostico || $atencion->tratamiento)
      <div class="col-12"><hr class="mk-divider"></div>
      @endif

      @if($atencion->diagnostico)
      <div class="col-md-6">
        <span class="mk-label">Diagnóstico</span>
        <p style="white-space:pre-wrap;font-size:13px;margin:0;">{{ $atencion->diagnostico }}</p>
      </div>
      @endif

      @if($atencion->tratamiento)
      <div class="col-md-6">
        <span class="mk-label">Tratamiento otorgado</span>
        <p style="white-space:pre-wrap;font-size:13px;margin:0;">{{ $atencion->tratamiento }}</p>
      </div>
      @endif

    </div>
  </div>
</div>

<div class="d-flex gap-2 mb-4">
  <a href="{{ route('MED.AtencionPersonal.index') }}" class="btn btn-outline-mk">
    <i class="fas fa-arrow-left me-2"></i>Volver
  </a>
  @canWrite
  <a href="{{ route('MED.AtencionPersonal.create') }}" class="btn btn-primary-mk">
    <i class="fas fa-plus me-2"></i>Nueva atención
  </a>
  @endcanWrite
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
  .mk-divider { border: none; border-top: 0.5px solid rgba(123,28,46,0.15); margin: 4px 0; }
  .vs-card {
    background: #faf7f7; border: 0.5px solid rgba(123,28,46,0.12);
    border-radius: 10px; padding: 16px 8px;
    display: flex; flex-direction: column; align-items: center; gap: 3px;
  }
  .vs-card.vs-alert { background: #fff5f5; border-color: rgba(220,53,69,0.35); }
  .vs-icon  { font-size: 18px; color: var(--mk-primary); margin-bottom: 4px; }
  .vs-label { font-size: 10px; color: #6B5555; text-transform: uppercase; letter-spacing: 0.06em; font-weight: 600; }
  .vs-value { font-size: 20px; font-weight: 700; color: #3a1a20; line-height: 1; }
  .vs-unit  { font-size: 10px; color: #999; }
</style>
@endpush
