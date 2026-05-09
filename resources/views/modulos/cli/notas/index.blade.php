@extends('layouts.clinical')
@section('title', 'Notas de Evolución')
@section('page-title', 'Notas de Evolución')

@push('styles')
<style>
/* ── Session card grid ───────────────────────────── */
.session-grid {
  display: grid;
  grid-template-columns: repeat(6, 1fr);
  gap: 12px;
  padding: 18px 20px;
}
@media (max-width: 1400px) { .session-grid { grid-template-columns: repeat(5, 1fr); } }
@media (max-width: 1100px) { .session-grid { grid-template-columns: repeat(4, 1fr); } }
@media (max-width: 800px)  { .session-grid { grid-template-columns: repeat(3, 1fr); } }
@media (max-width: 500px)  { .session-grid { grid-template-columns: repeat(2, 1fr); } }

.session-card {
  border-radius: 9px;
  border: 1.5px solid;
  display: flex; flex-direction: column;
  overflow: hidden; transition: transform .14s, box-shadow .14s;
}
.session-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 5px 16px rgba(0,0,0,.11);
}
.session-card-head {
  display: flex; align-items: flex-start; justify-content: space-between;
  padding: 7px 9px 5px;
  font-size: 10px; font-weight: 700; line-height: 1.3;
}
.session-card-head .btn-hist {
  width: 20px; height: 20px; border-radius: 50%; border: none;
  background: rgba(255,255,255,.55); cursor: pointer;
  display: flex; align-items: center; justify-content: center;
  font-size: 10px; flex-shrink: 0; margin-left: 4px;
  text-decoration: none; transition: background .14s;
}
.session-card-head .btn-hist:hover { background: rgba(255,255,255,.9); }
.session-card-body {
  flex: 1; display: flex; flex-direction: column;
  align-items: center; justify-content: center;
  padding: 8px 8px 6px;
}
.session-card-icon {
  font-size: 26px; margin-bottom: 4px; position: relative; display: inline-block;
}
.session-card-icon .badge-check {
  position: absolute; bottom: 0; right: -4px;
  width: 13px; height: 13px; border-radius: 50%;
  background: #16A34A; color: #fff;
  display: flex; align-items: center; justify-content: center;
  font-size: 6px; border: 1.5px solid #fff;
}
.session-card-label {
  font-size: 10px; font-weight: 700; text-align: center;
  margin-bottom: 2px; line-height: 1.25;
}
.session-card-date {
  font-size: 9px; font-weight: 600; text-align: center;
  color: #555; margin-bottom: 1px;
}
.session-card-dur {
  font-size: 9px; color: #777; text-align: center;
}
.session-card-foot {
  display: flex; align-items: center; justify-content: space-between;
  padding: 5px 9px;
  border-top: 1px solid rgba(255,255,255,.4);
  background: rgba(255,255,255,.3);
}
.session-card-terapeuta {
  font-size: 9px; font-weight: 600; color: #444;
  overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
  max-width: 70px;
}
.session-foot-btns { display: flex; gap: 4px; flex-shrink: 0; }
.btn-card-action {
  width: 22px; height: 22px; border-radius: 50%;
  border: none; background: rgba(255,255,255,.7);
  display: flex; align-items: center; justify-content: center;
  font-size: 10px; cursor: pointer; transition: background .14s;
  text-decoration: none;
}
.btn-card-action:hover { background: #fff; }

/* ── Legend pills ────────────────────────────────── */
.legend-strip {
  display: flex; flex-wrap: wrap; gap: 8px;
  padding: 12px 20px; border-bottom: 1px solid #F0F0F0;
}
.legend-pill {
  display: inline-flex; align-items: center; gap: 5px;
  padding: 3px 10px; border-radius: 20px;
  font-size: 11px; font-weight: 600;
}

/* ── Grid header bar ─────────────────────────────── */
.grid-header {
  display: flex; align-items: center; justify-content: space-between;
  padding: 12px 20px; border-bottom: 1px solid #F0F0F0;
}
.grid-total-label { font-size: 12px; color: var(--mk-text-secondary); font-weight: 600; }

/* ── Empty state ─────────────────────────────────── */
.empty-tab {
  text-align: center; padding: 48px 20px;
  color: var(--mk-text-secondary); font-size: 13px;
}
.empty-tab i { font-size: 32px; color: #DEE2E6; display: block; margin-bottom: 12px; }

/* ── Patient selector ────────────────────────────── */
.paciente-select-wrap { max-width: 480px; }
.no-select-state { text-align: center; padding: 72px 20px; color: var(--mk-text-secondary); }
.no-select-state i { font-size: 48px; color: #DEE2E6; display: block; margin-bottom: 16px; }
.no-select-state h5 { font-size: 16px; font-weight: 700; color: var(--mk-text); margin-bottom: 6px; }

/* ── Status badge ────────────────────────────────── */
.status-pill {
  display: inline-flex; align-items: center; gap: 5px;
  padding: 3px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;
}
.status-sesion  { background: rgba(22,163,74,.1);  color: #16A34A; }
.status-espera  { background: rgba(234,179,8,.1);  color: #CA8A04; }
</style>
@endpush

@section('content')

{{-- ── Header ──────────────────────────────────────── --}}
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
    <div>
      <h1>Notas de Evolución</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
          <li class="breadcrumb-item"><a href="{{ route('CLI.dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item active">Notas</li>
          @if($expediente)
            <li class="breadcrumb-item active">{{ $expediente->nombre }}</li>
          @endif
        </ol>
      </nav>
    </div>
    @if($expediente)
    <a href="{{ route('CLI.Sesiones.create', ['expediente_id' => $expediente->UUID]) }}"
       class="btn btn-primary-mk">
      <i class="fas fa-plus me-2"></i>Nueva Sesión
    </a>
    @endif
  </div>
</div>

{{-- ── Selector de paciente ────────────────────────── --}}
<div class="content-card mb-4">
  <div class="card-body py-4 px-4">
    <form method="GET" action="{{ route('CLI.Notas.index') }}" class="d-flex align-items-end gap-3 flex-wrap">
      <div class="paciente-select-wrap flex-grow-1">
        <label class="form-label" style="font-size:11px;font-weight:700;letter-spacing:.6px;text-transform:uppercase;color:var(--mk-text-secondary);margin-bottom:6px;display:block;">
          Expediente / Paciente
        </label>
        <select name="expediente_id" class="form-select" onchange="this.form.submit()" style="font-size:14px;">
          <option value="">— Seleccionar paciente —</option>
          @foreach($expedientes as $exp)
            <option value="{{ $exp->UUID }}" {{ $expedienteId === $exp->UUID ? 'selected' : '' }}>
              {{ $exp->nombre }}
              @if($exp->STATUS_ATENCION === 'en_sesion') (En Tratamiento)
              @elseif($exp->STATUS_ATENCION === 'en_espera') (En Evaluación)
              @endif
            </option>
          @endforeach
        </select>
      </div>
      @if($expedienteId)
      <a href="{{ route('CLI.Notas.index') }}" class="btn btn-outline-mk" style="height:42px;line-height:1;">
        <i class="fas fa-times me-1"></i>Limpiar
      </a>
      @endif
    </form>
  </div>
</div>

@if(!$expediente)
<div class="content-card">
  <div class="no-select-state">
    <i class="fas fa-file-medical-alt"></i>
    <h5>Selecciona un paciente</h5>
    <span>Elige un expediente en el selector superior para ver sus sesiones terapéuticas.</span>
  </div>
</div>

@else
{{-- ── Cabecera de paciente ─────────────────────────── --}}
<div class="content-card mb-4" style="border-left: 4px solid var(--mk-primary);">
  <div class="card-body py-3 px-4 d-flex align-items-center justify-content-between flex-wrap gap-3">
    <div class="d-flex align-items-center gap-3">
      @php
        $iniciales = implode('', array_map(
          fn($w) => mb_strtoupper(mb_substr($w, 0, 1)),
          array_slice(preg_split('/\s+/', trim($expediente->nombre)), 0, 2)
        ));
      @endphp
      <div style="width:44px;height:44px;border-radius:50%;background:rgba(139,26,43,.1);color:var(--mk-primary);display:flex;align-items:center;justify-content:center;font-size:15px;font-weight:700;flex-shrink:0;">
        {{ $iniciales }}
      </div>
      <div>
        <div style="font-size:16px;font-weight:700;color:var(--mk-text);">{{ $expediente->nombre }}</div>
        <div style="font-size:11px;color:var(--mk-text-secondary);margin-top:2px;">
          <span class="status-pill {{ $expediente->STATUS_ATENCION === 'en_sesion' ? 'status-sesion' : 'status-espera' }}">
            <i class="fas fa-circle" style="font-size:7px;"></i>
            {{ $expediente->STATUS_ATENCION === 'en_sesion' ? 'En Tratamiento' : 'En Evaluación' }}
          </span>
        </div>
      </div>
    </div>
    <a href="{{ route('CLI.Expedientes.show', $expediente->UUID) }}" class="btn btn-outline-mk btn-sm">
      <i class="fas fa-folder-open me-2"></i>Ver expediente completo
    </a>
  </div>
</div>

{{-- ── Grid unificado de sesiones ───────────────────── --}}
@php
  $tabColors = [
    'Psicología'   => '#E8534A',
    'Consejería'   => '#D77706',
    'Familia'      => '#2563EB',
    'Evaluaciones' => '#16A34A',
    'Seguimiento'  => '#9333EA',
  ];
  $tabBg = [
    'Psicología'   => 'rgba(232,83,74,.12)',
    'Consejería'   => 'rgba(215,119,6,.12)',
    'Familia'      => 'rgba(37,99,235,.12)',
    'Evaluaciones' => 'rgba(22,163,74,.12)',
    'Seguimiento'  => 'rgba(147,51,234,.12)',
  ];

  // Merge all sessions into one flat collection with tab metadata
  $todasSesiones = collect();
  foreach ($tabNames as $tab) {
    foreach ($sesionesTab[$tab] as $s) {
      $s->_tab   = $tab;
      $s->_color = $tabColors[$tab];
      $s->_bg    = $tabBg[$tab];
      $todasSesiones->push($s);
    }
  }
  $todasSesiones = $todasSesiones->sortByDesc('FECHA');
  $totalSesiones = $todasSesiones->count();
@endphp

<div class="content-card">

  {{-- Legend --}}
  <div class="legend-strip">
    @foreach($tabNames as $tab)
      @php $cnt = $sesionesTab[$tab]->count(); @endphp
      <span class="legend-pill"
            style="background:{{ $tabBg[$tab] }};color:{{ $tabColors[$tab] }};border:1px solid {{ $tabColors[$tab] }};">
        <i class="fas fa-circle" style="font-size:7px;"></i>
        {{ $tab }}
        <strong>{{ $cnt }}</strong>
      </span>
    @endforeach
  </div>

  {{-- Header bar --}}
  <div class="grid-header">
    <span class="grid-total-label">
      <i class="fas fa-layer-group me-1" style="color:var(--mk-primary);"></i>
      {{ $totalSesiones }} sesión(es) en total
    </span>
    <a href="{{ route('CLI.Sesiones.create', ['expediente_id' => $expediente->UUID]) }}"
       class="btn btn-sm btn-primary-mk" style="font-size:12px;padding:5px 14px;">
      <i class="fas fa-plus me-1"></i>Nueva Sesión
    </a>
  </div>

  @if($totalSesiones > 0)
  <div class="session-grid">
    @foreach($todasSesiones as $i => $s)
      @php
        $fecha       = \Carbon\Carbon::parse($s->FECHA);
        $tipoRaw     = $s->TIPO_SESION;
        $tipoDisplay = str_contains($tipoRaw, ' — ')
          ? trim(explode(' — ', $tipoRaw, 2)[1])
          : $tipoRaw;
        $durStr = $s->DURACION_MINUTOS >= 60
          ? floor($s->DURACION_MINUTOS / 60) . 'h' . ($s->DURACION_MINUTOS % 60 > 0 ? ' ' . ($s->DURACION_MINUTOS % 60) . 'm' : '')
          : $s->DURACION_MINUTOS . ' min';
        $terapeuta = trim(($s->terapeuta_nombre ?? '') . ' ' . ($s->terapeuta_apellido ?? '')) ?: '—';
        $color = $s->_color;
        $bg    = $s->_bg;
      @endphp
      <div class="session-card" style="border-color:{{ $color }};background:{{ $bg }};">

        {{-- Head --}}
        <div class="session-card-head" style="color:{{ $color }};">
          <span>{{ $i + 1 }}. {{ $s->_tab }}</span>
          <a href="{{ route('CLI.Sesiones.show', $s->sesion_uuid) }}"
             class="btn-hist" style="color:{{ $color }};" title="Ver sesión">
            <i class="fas fa-history"></i>
          </a>
        </div>

        {{-- Body --}}
        <div class="session-card-body">
          <div class="session-card-icon" style="color:{{ $color }};">
            <i class="fas fa-file-medical"></i>
            <span class="badge-check"><i class="fas fa-check" style="font-size:6px;"></i></span>
          </div>
          <div class="session-card-label" style="color:{{ $color }};">{{ $tipoDisplay }}</div>
          <div class="session-card-date">{{ $fecha->format('d M Y') }}</div>
          <div class="session-card-dur">{{ $fecha->format('H:i') }} · {{ trim($durStr) }}</div>
        </div>

        {{-- Footer --}}
        <div class="session-card-foot">
          <span class="session-card-terapeuta" title="{{ $terapeuta }}">
            <i class="fas fa-user-circle" style="color:{{ $color }};margin-right:2px;font-size:9px;"></i>
            {{ $terapeuta }}
          </span>
          <div class="session-foot-btns">
            <a href="{{ route('CLI.Sesiones.show', $s->sesion_uuid) }}"
               class="btn-card-action" style="color:{{ $color }};" title="Ver">
              <i class="fas fa-eye"></i>
            </a>
            <a href="{{ route('CLI.Sesiones.show', $s->sesion_uuid) }}"
               class="btn-card-action" style="color:#16A34A;" title="Imprimir">
              <i class="fas fa-print"></i>
            </a>
          </div>
        </div>

      </div>
    @endforeach
  </div>
  @else
  <div class="empty-tab">
    <i class="fas fa-clipboard-list"></i>
    Sin sesiones registradas para este paciente.
  </div>
  @endif

</div>
@endif

@endsection
