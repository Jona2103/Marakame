@extends('layouts.clinical')
@section('title', 'Historia Clínica')
@section('page-title', 'Historias Clínicas')

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Historia Clínica</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item"><a href="{{ route('MED.HistoriaClinica.index') }}">Historias Clínicas</a></li>
          <li class="breadcrumb-item active">Expediente #{{ $historia->id }}</li>
        </ol>
      </nav>
    </div>
    <div style="font-size:11px;color:#6B5555;text-align:right;">
      <div>NOM-004-SSA3-2012</div>
      <div style="font-weight:600;">{{ $historia->fecha->format('d/m/Y H:i') }}</div>
    </div>
  </div>
</div>

@if(session('success'))
<div class="alert alert-success mb-3">{{ session('success') }}</div>
@endif

{{-- ── Identificación ────────────────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Identificación del expediente</div>
  <div class="card-body">
    <div class="row g-3">
      <div class="col-md-4">
        <span class="mk-label">Paciente</span>
        <div class="fw-semibold">
          <a href="{{ route('ADS.Pacientes.show', $historia->patient) }}"
             style="color:var(--mk-primary);text-decoration:none;">
            {{ $historia->patient->full_name }}
          </a>
        </div>
      </div>
      <div class="col-md-3">
        <span class="mk-label">Fecha</span>
        <div>{{ $historia->fecha->format('d/m/Y H:i') }}</div>
      </div>
      <div class="col-md-3">
        <span class="mk-label">Médico</span>
        <div>{{ $historia->medico->name ?? '—' }}
          @if($historia->cedula_profesional)
            <small class="text-muted"> · Céd. {{ $historia->cedula_profesional }}</small>
          @endif
        </div>
      </div>
      <div class="col-md-2">
        <span class="mk-label">Religión</span>
        <div>{{ $historia->religion ?: '—' }}</div>
      </div>
      @if($historia->admission)
      <div class="col-md-4">
        <span class="mk-label">Ingreso vinculado</span>
        <div>{{ $historia->admission->admission_date->format('d/m/Y') }} — {{ ucfirst($historia->admission->status) }}</div>
      </div>
      @endif
    </div>
  </div>
</div>

{{-- ── Historia de consumo ───────────────────────────────────────── --}}
@if($historia->historia_consumo)
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Historia de consumo</div>
  <div class="card-body">
    <p style="white-space:pre-wrap;margin:0;">{{ $historia->historia_consumo }}</p>
  </div>
</div>
@endif

{{-- ── Antecedentes personales ──────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Antecedentes personales</div>
  <div class="card-body">
    <div class="row g-3">
      @php
        $antPersonales = [
          ['label'=>'Alergias',           'value'=>$historia->ant_alergias],
          ['label'=>'Antecedentes médicos','value'=>$historia->ant_medicos],
          ['label'=>'Quirúrgicos',         'value'=>$historia->ant_quirurgicos],
          ['label'=>'Transfusiones',       'value'=>$historia->ant_transfusiones],
          ['label'=>'Historia sexual / VIH','value'=>$historia->ant_sexuales],
          ['label'=>'Antecedentes suicidas','value'=>$historia->ant_suicidas],
        ];
      @endphp
      @foreach($antPersonales as $ant)
      <div class="col-md-6">
        <span class="mk-label">{{ $ant['label'] }}</span>
        <p style="white-space:pre-wrap;font-size:13px;margin:0;">{{ $ant['value'] ?: '—' }}</p>
      </div>
      @endforeach
    </div>
  </div>
</div>

{{-- ── Antecedentes familiares ──────────────────────────────────── --}}
@php $fam = $historia->ant_familiares_array; @endphp
@if(array_filter($fam))
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Antecedentes familiares</div>
  <div class="card-body">
    <div class="row g-3">
      @php
        $labFam = ['padre'=>'Padre','madre'=>'Madre','hermanos'=>'Hermanos','conyuge'=>'Cónyuge','hijos'=>'Hijos'];
      @endphp
      @foreach($labFam as $key => $label)
        @if(!empty($fam[$key]))
        <div class="col-md-4">
          <div class="fam-card">
            <span class="mk-label">{{ $label }}</span>
            <p style="font-size:13px;margin:0;">{{ $fam[$key] }}</p>
          </div>
        </div>
        @endif
      @endforeach
    </div>
  </div>
</div>
@endif

{{-- ── Interrogatorio por sistemas ──────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Interrogatorio por aparatos y sistemas</div>
  <div class="card-body">
    <div class="row g-3">
      @php
        $sistemas = [
          ['label'=>'Cabeza y cuello',            'value'=>$historia->int_cabeza],
          ['label'=>'Cardiorrespiratorio',         'value'=>$historia->int_cardiorespiratorio],
          ['label'=>'Gastrointestinal',            'value'=>$historia->int_gastrointestinal],
          ['label'=>'Genitourinario',              'value'=>$historia->int_genitourinario],
          ['label'=>'Endocrino / Neuropsiquiátrico','value'=>$historia->int_neuropsiquiatrico],
        ];
      @endphp
      @foreach($sistemas as $sis)
      <div class="col-md-6">
        <span class="mk-label">{{ $sis['label'] }}</span>
        <p style="white-space:pre-wrap;font-size:13px;margin:0;">{{ $sis['value'] ?: '—' }}</p>
      </div>
      @endforeach
    </div>
  </div>
</div>

{{-- ── Exploración física ────────────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Exploración física</div>
  <div class="card-body">

    {{-- Signos vitales --}}
    <div class="row g-3 text-center mb-3">
      @php
        $svs = [
          ['label'=>'T.A.',  'value'=>$historia->exp_ta_sistolica && $historia->exp_ta_diastolica ? "{$historia->exp_ta_sistolica}/{$historia->exp_ta_diastolica}" : '—', 'unit'=>'mmHg', 'icon'=>'fa-heart-pulse'],
          ['label'=>'F.C.',  'value'=>$historia->exp_frecuencia_cardiaca ?? '—', 'unit'=>'bpm',  'icon'=>'fa-heart'],
          ['label'=>'F.R.',  'value'=>$historia->exp_frecuencia_respiratoria ?? '—', 'unit'=>'rpm', 'icon'=>'fa-lungs'],
          ['label'=>'Temp.', 'value'=>$historia->exp_temperatura ? $historia->exp_temperatura.'°' : '—', 'unit'=>'C', 'icon'=>'fa-thermometer-half'],
          ['label'=>'Peso',  'value'=>$historia->exp_peso ?? '—', 'unit'=>'kg', 'icon'=>'fa-weight-scale'],
          ['label'=>'Talla', 'value'=>$historia->exp_talla ?? '—', 'unit'=>'m',  'icon'=>'fa-ruler-vertical'],
        ];
      @endphp
      @foreach($svs as $sv)
      <div class="col-4 col-md-2">
        <div class="vs-card">
          <i class="fas {{ $sv['icon'] }} vs-icon"></i>
          <div class="vs-label">{{ $sv['label'] }}</div>
          <div class="vs-value">{{ $sv['value'] }}</div>
          <div class="vs-unit">{{ $sv['unit'] }}</div>
        </div>
      </div>
      @endforeach
    </div>

    {{-- Por regiones --}}
    <hr class="mk-divider">
    <div class="row g-3">
      @php
        $regiones = [
          ['label'=>'Cabeza',       'value'=>$historia->exp_cabeza],
          ['label'=>'Cuello',       'value'=>$historia->exp_cuello],
          ['label'=>'Tórax',        'value'=>$historia->exp_torax],
          ['label'=>'Abdomen',      'value'=>$historia->exp_abdomen],
          ['label'=>'Extremidades', 'value'=>$historia->exp_extremidades],
        ];
      @endphp
      @foreach($regiones as $reg)
      <div class="col-md-4">
        <span class="mk-label">{{ $reg['label'] }}</span>
        <p style="font-size:13px;margin:0;">{{ $reg['value'] ?: '—' }}</p>
      </div>
      @endforeach
    </div>

  </div>
</div>

{{-- ── Examen del estado mental ──────────────────────────────────── --}}
@php $em = $historia->examen_mental_array; @endphp
@if(array_filter($em))
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Examen del estado mental</div>
  <div class="card-body">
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
          <div class="em-card">
            <span class="mk-label">{{ $label }}</span>
            <div style="font-size:13px;margin-top:3px;">{{ $em[$key] }}</div>
          </div>
        </div>
        @endif
      @endforeach
    </div>
  </div>
</div>
@endif

{{-- ── Diagnósticos ─────────────────────────────────────────────── --}}
@php $dxArr = $historia->diagnosticos_array; @endphp
@if(count($dxArr))
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Diagnósticos CIE-10</div>
  <div class="card-body">
    <ol class="mb-0" style="padding-left:18px;">
      @foreach($dxArr as $dx)
      <li style="margin-bottom:6px;">
        @if(!empty($dx['codigo']))
          <span class="dx-badge">{{ $dx['codigo'] }}</span>
        @endif
        {{ $dx['descripcion'] ?? '' }}
      </li>
      @endforeach
    </ol>
  </div>
</div>
@endif

{{-- ── Recomendaciones ──────────────────────────────────────────── --}}
@if($historia->recomendaciones)
<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Recomendaciones y plan de tratamiento</div>
  <div class="card-body">
    <p style="white-space:pre-wrap;margin:0;">{{ $historia->recomendaciones }}</p>
  </div>
</div>
@endif

<div class="d-flex gap-2 mb-4">
  <a href="{{ route('MED.HistoriaClinica.index', ['patient_id' => $historia->patient_id]) }}"
     class="btn btn-outline-mk">
    <i class="fas fa-arrow-left me-2"></i>Volver
  </a>
  <a href="{{ route('MED.HistoriaClinica.create', ['patient_id' => $historia->patient_id]) }}"
     class="btn btn-primary-mk">
    <i class="fas fa-plus me-2"></i>Nueva historia clínica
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
  .mk-divider { border: none; border-top: 0.5px solid rgba(123,28,46,0.15); margin: 12px 0; }
  .vs-card {
    background: #faf7f7; border: 0.5px solid rgba(123,28,46,0.12);
    border-radius: 10px; padding: 14px 8px;
    display: flex; flex-direction: column; align-items: center; gap: 3px;
  }
  .vs-icon  { font-size: 16px; color: var(--mk-primary); margin-bottom: 4px; }
  .vs-label { font-size: 9px; color: #6B5555; text-transform: uppercase; letter-spacing: 0.06em; font-weight: 600; }
  .vs-value { font-size: 18px; font-weight: 700; color: #3a1a20; line-height: 1; }
  .vs-unit  { font-size: 9px; color: #999; }
  .em-card, .fam-card {
    background: #faf7f7; border: 0.5px solid rgba(123,28,46,0.12);
    border-radius: 8px; padding: 10px 14px;
  }
  .dx-badge {
    display: inline-block; background: var(--mk-light); color: var(--mk-primary);
    font-size: 11px; font-weight: 600; padding: 2px 8px;
    border-radius: 10px; margin-right: 6px; font-family: monospace;
  }
</style>
@endpush
