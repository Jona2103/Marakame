@extends('layouts.clinical')
@section('title', 'Expediente — ' . $expediente->nombre)
@section('page-title', 'Expediente Clínico')

@push('styles')
<style>
/* ── Patient header ─────────────────────────────── */
.patient-header {
  background: var(--mk-primary); border-radius: 16px;
  padding: 24px 28px; color: #fff; margin-bottom: 20px;
  box-shadow: 0 4px 20px rgba(0,0,0,.15);
}
.patient-avatar-lg {
  width: 64px; height: 64px; border-radius: 50%;
  background: rgba(255,255,255,.18); color: #fff;
  display: flex; align-items: center; justify-content: center;
  font-size: 22px; font-weight: 700; flex-shrink: 0;
  border: 2px solid rgba(255,255,255,.3);
}
.patient-name { font-size: 22px; font-weight: 700; line-height: 1.2; margin-bottom: 4px; }
.id-badge {
  display: inline-block; background: rgba(255,255,255,.2);
  border: 1px solid rgba(255,255,255,.35); color: #fff;
  font-size: 11px; font-weight: 700; letter-spacing: .6px;
  padding: 3px 10px; border-radius: 20px;
}
.id-badge-ext { background: rgba(168,85,247,.5) !important; border-color: rgba(168,85,247,.7) !important; }
.patient-meta-label { font-size: 10px; font-weight: 700; letter-spacing: .8px; opacity: .7; text-transform: uppercase; display: block; margin-bottom: 3px; }
.patient-meta-value { font-size: 14px; font-weight: 600; }
.meta-divider { width: 1px; background: rgba(255,255,255,.25); height: 32px; }
.estado-badge {
  display: inline-block; padding: 3px 12px; border-radius: 20px;
  font-size: 12px; font-weight: 600;
  background: rgba(255,255,255,.18); border: 1px solid rgba(255,255,255,.3);
}

/* ── Full calendar ───────────────────────────────── */
.cal-wrapper {
  background: #fff; border: 1px solid #E5E5E5; border-radius: 16px;
  padding: 22px 26px; margin-bottom: 24px;
  box-shadow: 0 2px 8px rgba(0,0,0,.04);
}
.cal-top-bar {
  display: flex; justify-content: space-between; align-items: center;
  margin-bottom: 20px; flex-wrap: wrap; gap: 12px;
}
.cal-top-left { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
.cal-top-title {
  font-size: 13px; font-weight: 700; letter-spacing: .4px;
  text-transform: uppercase; color: var(--mk-text-secondary);
}
.cal-top-badge {
  font-size: 14px; font-weight: 800; color: var(--mk-primary);
  background: rgba(var(--mk-primary-rgb),.08); padding: 4px 14px; border-radius: 20px;
}
.cal-top-badge.extended { color: #9333EA; background: rgba(147,51,234,.08); }
.btn-extender {
  display: flex; align-items: center; gap: 6px;
  padding: 7px 16px; border-radius: 8px; font-size: 12px; font-weight: 600;
  cursor: pointer; transition: all .15s; border: 1.5px solid;
}
.btn-extender-add {
  background: transparent; color: var(--mk-primary);
  border-color: rgba(var(--mk-primary-rgb),.4);
}
.btn-extender-add:hover { background: rgba(var(--mk-primary-rgb),.06); }
.btn-extender-rem {
  background: transparent; color: #9333EA; border-color: rgba(147,51,234,.4);
}
.btn-extender-rem:hover { background: rgba(147,51,234,.06); }

/* 3 columns fixed on desktop */
.cal-months-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 18px; margin-bottom: 20px;
}
@media (max-width: 992px) { .cal-months-grid { grid-template-columns: repeat(2,1fr); } }
@media (max-width: 576px)  { .cal-months-grid { grid-template-columns: 1fr; } }

.cal-month-card {
  border: 1px solid #EBEBEB; border-radius: 14px; padding: 18px 14px;
  background: #FAFAFA;
}
.cal-month-name {
  text-align: center; font-size: 12px; font-weight: 800; letter-spacing: .8px;
  color: var(--mk-primary); text-transform: uppercase; margin-bottom: 14px;
}
.cal-month-grid { display: grid; grid-template-columns: repeat(7,1fr); gap: 3px; }
.cal-hdr {
  text-align: center; font-size: 10px; font-weight: 700;
  color: var(--mk-text-secondary); padding: 5px 0; letter-spacing: .3px;
}
.cal-cell {
  aspect-ratio: 1; display: flex; flex-direction: column;
  align-items: center; justify-content: center;
  border-radius: 8px; font-size: 12px; font-weight: 500;
  color: var(--mk-text); position: relative; cursor: default;
  transition: transform .1s, box-shadow .1s; min-width: 0;
}
.cal-cell:hover:not(:empty) { transform: scale(1.1); z-index: 2; box-shadow: 0 3px 10px rgba(0,0,0,.12); }
.cal-cell.weekend { color: var(--mk-text-secondary); }
.cal-cell.out-of-treatment { opacity: .25; }
.cal-cell.is-today .cal-num-wrap {
  width: 32px; height: 32px; border-radius: 50%;
  background: #16A34A; color: #fff; display: flex;
  align-items: center; justify-content: center;
  font-size: 13px; font-weight: 800;
}
.cal-num-wrap { font-size: 12px; font-weight: 600; line-height: 1; }
.cal-dots {
  display: flex; gap: 2px; flex-wrap: wrap; justify-content: center;
  position: absolute; bottom: 3px; left: 0; right: 0; padding: 0 3px;
}
.cal-ev-dot { width: 6px; height: 6px; border-radius: 50%; flex-shrink: 0; }
/* Phase backgrounds */
.ph-bg-1 { background: rgba(232,83,74,.14); }
.ph-bg-2 { background: rgba(215,119,6,.14); }
.ph-bg-3 { background: rgba(37,99,235,.14); }
.ph-bg-4 { background: rgba(22,163,74,.14); }
.ph-bg-5 { background: rgba(147,51,234,.14); }
.ph-bg-6 { background: rgba(147,51,234,.06); outline: 1px dashed rgba(147,51,234,.3); }
/* Legend */
.cal-legend { display: flex; flex-wrap: wrap; gap: 8px 18px; padding-top: 14px; border-top: 1px solid #F0F0F0; }
.legend-item { display: flex; align-items: center; gap: 5px; font-size: 11px; color: var(--mk-text-secondary); }
.legend-dot { width: 9px; height: 9px; border-radius: 50%; flex-shrink: 0; }
.legend-sq  { width: 14px; height: 10px; border-radius: 3px; flex-shrink: 0; }

/* ── Clinical tabs ──────────────────────────────── */
.tab-nav {
  display: flex; gap: 2px; padding: 6px;
  background: #F5F5F5; border-radius: 10px; overflow-x: auto;
}
.tab-btn {
  flex: 1; min-width: 0; padding: 9px 10px;
  background: transparent; border: none; border-radius: 8px;
  font-size: 12px; font-weight: 600; color: var(--mk-text-secondary);
  cursor: pointer; transition: all .15s; white-space: nowrap;
  display: flex; align-items: center; justify-content: center; gap: 5px;
}
.tab-btn:hover { background: rgba(255,255,255,.7); color: var(--mk-text); }
.tab-btn.active { background: #fff; color: var(--mk-primary); box-shadow: 0 1px 4px rgba(0,0,0,.1); }
.tab-count {
  display: inline-flex; align-items: center; justify-content: center;
  width: 18px; height: 18px; border-radius: 50%;
  background: rgba(var(--mk-primary-rgb),.1);
  color: var(--mk-primary); font-size: 10px; font-weight: 700;
}
.tab-btn.active .tab-count { background: var(--mk-primary); color: #fff; }
.tab-pane { display: none; }
.tab-pane.active { display: block; }

/* ── Session rows ───────────────────────────────── */
.session-row {
  display: grid; grid-template-columns: 80px 1fr 110px 55px 44px;
  align-items: start; gap: 10px; padding: 13px 20px;
  border-bottom: 1px solid #F5F5F5; transition: background .1s;
}
.session-row:last-child { border-bottom: none; }
.session-row:hover { background: #FAFAFA; }
.session-date-col { font-size: 11px; font-weight: 700; color: var(--mk-text-secondary); text-transform: uppercase; line-height: 1.5; }
.session-main-col { min-width: 0; }
.session-tipo { font-size: 12px; font-weight: 700; color: var(--mk-primary); margin-bottom: 2px; }
.session-objetivo { font-size: 12px; color: var(--mk-text); margin-bottom: 2px; }
.session-desc { font-size: 11px; color: var(--mk-text-secondary); line-height: 1.5; }
.session-terapeuta { font-size: 11px; color: var(--mk-text-secondary); line-height: 1.5; }
.session-dur { font-size: 11px; color: var(--mk-text-secondary); text-align: right; }
.session-actions { text-align: right; }
.empty-tab { text-align: center; padding: 40px 16px; color: var(--mk-text-secondary); font-size: 13px; }
.empty-tab i { font-size: 28px; color: #DEE2E6; display: block; margin-bottom: 10px; }

/* ── KPI mini grid (Resumen) ────────────────────── */
.kpi-mini-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
.kpi-mini {
  background: #F7F7F7; border-radius: 10px; padding: 12px 10px;
  text-align: center; border: 1px solid #EFEFEF;
}
.kpi-mini-val { font-size: 20px; font-weight: 800; color: var(--mk-text); line-height: 1; margin-bottom: 3px; }
.kpi-mini-lbl { font-size: 9px; font-weight: 700; letter-spacing: .5px; text-transform: uppercase; color: var(--mk-text-secondary); }

/* Print */
@media print {
  .no-print { display: none !important; }
  .patient-header { background: #333 !important; -webkit-print-color-adjust: exact; }
}
</style>
@endpush

@section('content')

@php
  $iniciales = implode('', array_map(
    fn($w) => mb_strtoupper(mb_substr($w, 0, 1)),
    array_slice(preg_split('/\s+/', trim($expediente->nombre)), 0, 2)
  ));
  $clave = 'EXP-' . strtoupper(substr($expediente->id_paciente, 0, 8));
  $fechaIngreso = $expediente->fecha_de_ingreso
    ? \Carbon\Carbon::parse($expediente->fecha_de_ingreso)->format('d M Y')
    : ($expediente->FECHA_APERTURA ? \Carbon\Carbon::parse($expediente->FECHA_APERTURA)->format('d M Y') : '—');
  $estadoMap = ['en_espera' => 'En Evaluación', 'en_sesion' => 'En Tratamiento', 'completado' => 'Alta Completada'];
  $estadoLabel = $estadoMap[$expediente->STATUS_ATENCION] ?? $expediente->STATUS_ATENCION;

  // Build calendar events map
  $tabEventColors = [
    'Psicología'   => '#9333EA',
    'Consejería'   => '#2563EB',
    'Familia'      => '#16A34A',
    'Evaluaciones' => '#D97706',
    'Seguimiento'  => '#0D9488',
  ];
  $calEvents = [];
  foreach ($tabNames as $_tab) {
    foreach ($sesionesTab[$_tab] as $_s) {
      $_d = \Carbon\Carbon::parse($_s->FECHA)->format('Y-m-d');
      $calEvents[$_d][] = ['tab' => $_tab, 'color' => $tabEventColors[$_tab]];
    }
  }
  $diasActuales = $diasTratamiento ? min($diasTratamiento, $maxDiasTratamiento) : null;
@endphp

{{-- Breadcrumb --}}
<div class="page-header no-print" style="padding-bottom:0;">
  <nav style="font-size:12px;color:var(--mk-text-secondary);">
    <a href="{{ route('CLI.dashboard') }}" style="color:var(--mk-text-secondary);text-decoration:none;">Dashboard</a>
    <span class="mx-2">›</span>
    <a href="{{ route('CLI.Expedientes.index') }}" style="color:var(--mk-text-secondary);text-decoration:none;">Expedientes</a>
    <span class="mx-2">›</span>
    <span style="color:var(--mk-text);font-weight:600;">{{ $expediente->nombre }}</span>
  </nav>
</div>

{{-- ── Patient Header ── --}}
<div class="patient-header mt-3">
  <div class="d-flex align-items-center gap-4 flex-wrap">
    <div class="patient-avatar-lg">{{ $iniciales ?: 'XX' }}</div>
    <div class="flex-grow-1">
      <div class="d-flex align-items-center gap-3 flex-wrap mb-2">
        <div class="patient-name">{{ $expediente->nombre }}</div>
        <span class="id-badge">{{ $clave }}</span>
        @if($diasActuales)
          <span class="id-badge {{ $extendido ? 'id-badge-ext' : '' }}">
            DÍA {{ $diasActuales }} / {{ $maxDiasTratamiento }}
            @if($extendido) · EXTENDIDO @endif
          </span>
        @endif
      </div>
      <div class="d-flex align-items-center gap-4 flex-wrap">
        <div>
          <span class="patient-meta-label">Edad</span>
          <span class="patient-meta-value">{{ $expediente->edad ? $expediente->edad . ' años' : '—' }}</span>
        </div>
        <div class="meta-divider"></div>
        <div>
          <span class="patient-meta-label">Sexo</span>
          <span class="patient-meta-value">{{ $expediente->sexo === 'M' ? 'Masculino' : ($expediente->sexo === 'F' ? 'Femenino' : '—') }}</span>
        </div>
        <div class="meta-divider"></div>
        <div>
          <span class="patient-meta-label">Ingreso</span>
          <span class="patient-meta-value">{{ $fechaIngreso }}</span>
        </div>
        <div class="meta-divider"></div>
        <div>
          <span class="patient-meta-label">Estado</span>
          <span class="estado-badge">{{ $estadoLabel }}</span>
        </div>
        @if($expediente->ORIGEN)
        <div class="meta-divider"></div>
        <div>
          <span class="patient-meta-label">Origen</span>
          <span class="patient-meta-value" style="font-size:13px;">{{ $expediente->ORIGEN }}</span>
        </div>
        @endif
      </div>
    </div>
    {{-- Right: sesiones + terapeuta asignado --}}
    <div class="d-flex align-items-center gap-4 no-print" style="flex-shrink:0;">

      {{-- Sesiones count --}}
      <div class="text-end" style="opacity:.8;font-size:12px;line-height:1.6;">
        <div style="font-size:22px;font-weight:800;">{{ $totalSesiones }}</div>
        <div>sesiones</div>
      </div>

      {{-- Divider --}}
      <div style="width:1px;background:rgba(255,255,255,.25);height:52px;"></div>

      {{-- Terapeuta Asignado --}}
      <div>
        <div style="font-size:10px;font-weight:700;letter-spacing:.8px;opacity:.65;text-transform:uppercase;margin-bottom:6px;">
          Terapeuta Asignado
        </div>
        @if($terapeutaAsignado)
          <div class="d-flex align-items-center gap-2 mb-2">
            <div style="width:32px;height:32px;border-radius:50%;background:rgba(255,255,255,.2);color:#fff;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;border:1.5px solid rgba(255,255,255,.35);flex-shrink:0;">
              {{ mb_strtoupper(mb_substr($terapeutaAsignado->nombre, 0, 1)) }}{{ mb_strtoupper(mb_substr($terapeutaAsignado->apellido ?? '', 0, 1)) }}
            </div>
            <div style="font-size:13px;font-weight:700;">{{ $terapeutaAsignado->nombre }} {{ $terapeutaAsignado->apellido ?? '' }}</div>
          </div>
        @else
          <div style="font-size:12px;opacity:.55;margin-bottom:8px;">
            <i class="fas fa-user-slash me-1"></i>Sin asignar
          </div>
        @endif

        @if(in_array(auth()->user()->personal?->rol_clave ?? '', ['jefe_clinico', 'director', 'psicologo']))
        <form method="POST" action="{{ route('CLI.Expedientes.asignar', $expediente->UUID) }}" class="d-flex gap-2 align-items-center">
          @csrf
          <select name="terapeuta_id"
                  style="border:1px solid rgba(255,255,255,.35);border-radius:8px;padding:4px 10px;font-size:12px;background:rgba(255,255,255,.14);color:#fff;outline:none;max-width:160px;">
            <option value="" style="color:#333;">— Cambiar —</option>
            @foreach($todoPersonal as $p)
              <option value="{{ $p->id }}" style="color:#333;"
                      {{ $terapeutaAsignado && $terapeutaAsignado->id == $p->id ? 'selected' : '' }}>
                {{ $p->nombre }} {{ $p->apellido ?? '' }}
              </option>
            @endforeach
            @if($todoPersonal->isEmpty())
              <option disabled style="color:#999;">Sin terapeutas registrados</option>
            @endif
          </select>
          <button type="submit"
                  style="background:rgba(255,255,255,.18);border:1.5px solid rgba(255,255,255,.35);border-radius:8px;padding:5px 13px;font-size:12px;font-weight:600;color:#fff;cursor:pointer;white-space:nowrap;transition:background .15s;"
                  onmouseover="this.style.background='rgba(255,255,255,.3)'"
                  onmouseout="this.style.background='rgba(255,255,255,.18)'">
            <i class="fas fa-user-check me-1"></i>Asignar
          </button>
        </form>
        @endif
      </div>

      {{-- Divider --}}
      <div style="width:1px;background:rgba(255,255,255,.25);height:52px;"></div>

      {{-- Consejero Asignado --}}
      <div>
        <div style="font-size:10px;font-weight:700;letter-spacing:.8px;opacity:.65;text-transform:uppercase;margin-bottom:6px;">
          Consejero Asignado
        </div>
        @if($consejeroAsignado)
          <div class="d-flex align-items-center gap-2 mb-2">
            <div style="width:32px;height:32px;border-radius:50%;background:rgba(255,255,255,.2);color:#fff;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;border:1.5px solid rgba(255,255,255,.35);flex-shrink:0;">
              {{ mb_strtoupper(mb_substr($consejeroAsignado->nombre, 0, 1)) }}{{ mb_strtoupper(mb_substr($consejeroAsignado->apellido ?? '', 0, 1)) }}
            </div>
            <div style="font-size:13px;font-weight:700;">{{ $consejeroAsignado->nombre }} {{ $consejeroAsignado->apellido ?? '' }}</div>
          </div>
        @else
          <div style="font-size:12px;opacity:.55;margin-bottom:8px;">
            <i class="fas fa-user-slash me-1"></i>Sin asignar
          </div>
        @endif

        @if(in_array(auth()->user()->personal?->rol_clave ?? '', ['jefe_clinico', 'director', 'psicologo']))
        <form method="POST" action="{{ route('CLI.Expedientes.asignarConsejero', $expediente->UUID) }}" class="d-flex gap-2 align-items-center">
          @csrf
          <select name="consejero_id"
                  style="border:1px solid rgba(255,255,255,.35);border-radius:8px;padding:4px 10px;font-size:12px;background:rgba(255,255,255,.14);color:#fff;outline:none;max-width:160px;">
            <option value="" style="color:#333;">— Cambiar —</option>
            @foreach($todosConsejeros as $c)
              <option value="{{ $c->id }}" style="color:#333;"
                      {{ $consejeroAsignado && $consejeroAsignado->id == $c->id ? 'selected' : '' }}>
                {{ $c->nombre }} {{ $c->apellido ?? '' }}
              </option>
            @endforeach
            @if($todosConsejeros->isEmpty())
              <option disabled style="color:#999;">Sin consejeros registrados</option>
            @endif
          </select>
          <button type="submit"
                  style="background:rgba(255,255,255,.18);border:1.5px solid rgba(255,255,255,.35);border-radius:8px;padding:5px 13px;font-size:12px;font-weight:600;color:#fff;cursor:pointer;white-space:nowrap;transition:background .15s;"
                  onmouseover="this.style.background='rgba(255,255,255,.3)'"
                  onmouseout="this.style.background='rgba(255,255,255,.18)'">
            <i class="fas fa-user-check me-1"></i>Asignar
          </button>
        </form>
        @endif
      </div>

    </div>
  </div>
</div>

{{-- ── Full Monthly Calendar ── --}}
<div class="cal-wrapper animate-in">
  <div class="cal-top-bar">
    <div class="cal-top-left">
      <span class="cal-top-title">
        <i class="fas fa-calendar-days me-2" style="color:var(--mk-primary);"></i>
        Cronograma Marakame
      </span>
      @if($diasActuales)
        <span class="cal-top-badge {{ $extendido ? 'extended' : '' }}">
          Día {{ $diasActuales }} de {{ $maxDiasTratamiento }}
        </span>
      @endif
    </div>
    {{-- Extender / Reducir button --}}
    <div class="no-print">
      <form method="POST" action="{{ route('CLI.Expedientes.extender', $expediente->UUID) }}">
        @csrf
        @if($extendido)
          <button type="submit" class="btn-extender btn-extender-rem">
            <i class="fas fa-compress-alt"></i>
            Reducir a 35 días
          </button>
        @else
          <button type="submit" class="btn-extender btn-extender-add">
            <i class="fas fa-expand-alt"></i>
            Extender a 45 días
          </button>
        @endif
      </form>
    </div>
  </div>

  {{-- Calendar months rendered by JS --}}
  <div class="cal-months-grid" id="fullCalendar"></div>

  {{-- Legend --}}
  <div class="cal-legend">
    <div class="legend-item"><div class="legend-sq" style="background:rgba(232,83,74,.2);border:1px solid #E8534A;"></div>Ingreso (1-5)</div>
    <div class="legend-item"><div class="legend-sq" style="background:rgba(215,119,6,.2);border:1px solid #D97706;"></div>Historia Clínica (6-10)</div>
    <div class="legend-item"><div class="legend-sq" style="background:rgba(37,99,235,.2);border:1px solid #2563EB;"></div>Evaluaciones (11-20)</div>
    <div class="legend-item"><div class="legend-sq" style="background:rgba(22,163,74,.2);border:1px solid #16A34A;"></div>Habilidades (21-28)</div>
    <div class="legend-item"><div class="legend-sq" style="background:rgba(147,51,234,.2);border:1px solid #9333EA;"></div>Egreso (29-{{ $maxDiasTratamiento }})</div>
    <span style="width:1px;background:#E5E5E5;height:14px;flex-shrink:0;align-self:center;"></span>
    <div class="legend-item"><div class="legend-dot" style="background:#16A34A;"></div>Hoy</div>
    @foreach($tabEventColors as $_t => $_c)
      <div class="legend-item"><div class="legend-dot" style="background:{{ $_c }};"></div>{{ $_t }}</div>
    @endforeach
  </div>
</div>

{{-- ── Content: Tabs + Sidebar ── --}}
<div class="row g-4">

  {{-- ══ Clinical Tabs (left 8) ══ --}}
  <div class="col-lg-8">
    <div class="content-card animate-in" style="overflow:hidden;">

      {{-- Tab nav --}}
      <div style="padding:16px 16px 0;">
        <div class="tab-nav" id="clinicalTabNav">
          @foreach($tabNames as $tab)
            @php $count = $sesionesTab[$tab]->count(); @endphp
            <button class="tab-btn {{ $loop->first ? 'active' : '' }}"
                    data-target="tab-{{ Str::slug($tab) }}"
                    onclick="switchTab(this)">
              {{ $tab }}
              <span class="tab-count">{{ $count }}</span>
            </button>
          @endforeach
        </div>
      </div>

      {{-- Tab panes --}}
      @foreach($tabNames as $tab)
        @php $sesiones = $sesionesTab[$tab]; $slug = Str::slug($tab); @endphp
        <div id="tab-{{ $slug }}" class="tab-pane {{ $loop->first ? 'active' : '' }}">

          {{-- Pane header --}}
          <div class="d-flex justify-content-between align-items-center px-4 py-3"
               style="border-bottom:1px solid #F0F0F0;border-top:1px solid #F0F0F0;margin-top:12px;">
            <span style="font-size:12px;font-weight:600;color:var(--mk-text-secondary);">
              {{ $sesiones->count() }} sesión(es) registrada(s)
            </span>
            @canWrite
            <a href="{{ route('CLI.Sesiones.create', ['expediente_id' => $expediente->UUID, 'tab' => $tab]) }}"
               class="btn btn-sm btn-primary-mk no-print">
              <i class="fas fa-plus me-1"></i>Nueva Sesión
            </a>
            @endcanWrite
          </div>

          {{-- Session list --}}
          @forelse($sesiones as $s)
            @php
              $partes      = explode(' — ', $s->TIPO_SESION, 2);
              $tipoLabel   = $partes[1] ?? $partes[0];
              $fechaSesion = \Carbon\Carbon::parse($s->FECHA);
            @endphp
            <div class="session-row">
              <div class="session-date-col">
                {{ $fechaSesion->format('d M Y') }}<br>
                <span style="opacity:.65;font-weight:500;">{{ $fechaSesion->format('H:i') }}</span>
              </div>
              <div class="session-main-col">
                <div class="session-tipo">{{ $tipoLabel ?: 'Sesión' }}</div>
                @if($s->OBSERVACIONES)
                  <div class="session-objetivo">
                    <i class="fas fa-bullseye me-1" style="font-size:9px;color:var(--mk-text-secondary);"></i>
                    {{ \Illuminate\Support\Str::limit($s->OBSERVACIONES, 100) }}
                  </div>
                @endif
                @if($s->DESCRIPCION)
                  <div class="session-desc">{{ \Illuminate\Support\Str::limit($s->DESCRIPCION, 140) }}</div>
                @endif
              </div>
              <div class="session-terapeuta">
                @if($s->terapeuta_nombre)
                  <i class="fas fa-user-circle me-1" style="font-size:10px;"></i>
                  {{ $s->terapeuta_nombre }} {{ $s->terapeuta_apellido ?? '' }}
                @else
                  <span style="opacity:.4;">—</span>
                @endif
              </div>
              <div class="session-dur">
                @if($s->DURACION_MINUTOS)
                  {{ $s->DURACION_MINUTOS }} min
                @endif
              </div>
              <div class="session-actions no-print">
                <a href="{{ route('CLI.Sesiones.pdf', $s->sesion_uuid) }}"
                   class="btn btn-sm btn-outline-secondary" title="Ver PDF de sesión" target="_blank">
                  <i class="fas fa-file-pdf"></i>
                </a>
              </div>
            </div>
          @empty
            <div class="empty-tab">
              <i class="fas fa-file-medical-alt"></i>
              Sin sesiones de <strong>{{ $tab }}</strong> registradas.
            </div>
          @endforelse

        </div>
      @endforeach

    </div>
  </div>{{-- /col-lg-8 --}}

  {{-- ══ Sidebar (right 4) ══ --}}
  <div class="col-lg-4">

    {{-- KPI Resumen --}}
    <div class="content-card animate-in mb-4">
      <div class="card-header-custom">
        <h5 class="mb-0">
          <i class="fas fa-chart-bar me-2" style="color:var(--mk-primary);"></i>
          Resumen del Expediente
        </h5>
      </div>
      <div class="card-body">
        <div class="kpi-mini-grid mb-3">
          <div class="kpi-mini">
            <div class="kpi-mini-val">{{ $totalSesiones }}</div>
            <div class="kpi-mini-lbl">Total Sesiones</div>
          </div>
          <div class="kpi-mini">
            <div class="kpi-mini-val" style="color:{{ $extendido ? '#9333EA' : 'var(--mk-primary)' }};">
              {{ $diasActuales ?? '—' }}/{{ $maxDiasTratamiento }}
            </div>
            <div class="kpi-mini-lbl">Día Tratamiento</div>
          </div>
          @foreach($tabNames as $tab)
            @php $cnt = $sesionesTab[$tab]->count(); @endphp
            <div class="kpi-mini">
              <div class="kpi-mini-val" style="font-size:18px;">{{ $cnt }}</div>
              <div class="kpi-mini-lbl">{{ $tab }}</div>
            </div>
          @endforeach
        </div>
        @if($expediente->FECHA_APERTURA)
          <div style="font-size:11px;color:var(--mk-text-secondary);text-align:center;border-top:1px solid #F0F0F0;padding-top:10px;">
            <i class="fas fa-calendar me-1"></i>
            Apertura: {{ \Carbon\Carbon::parse($expediente->FECHA_APERTURA)->format('d M Y') }}
          </div>
        @endif
      </div>
    </div>

  </div>{{-- /col-lg-4 --}}
</div>

@endsection

@push('scripts')
<script>
/* ── Clinical tab switcher ── */
function switchTab(btn) {
  document.querySelectorAll('#clinicalTabNav .tab-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  const target = btn.dataset.target;
  document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
  document.getElementById(target)?.classList.add('active');
}

/* ── Full monthly calendar renderer ── */
(function () {
  const FECHA_APERTURA = '{{ $fechaApertura ? $fechaApertura->format("Y-m-d") : "" }}';
  const TODAY          = '{{ now()->format("Y-m-d") }}';
  const EVENTS         = @json($calEvents);
  const MAX_DIAS       = {{ $maxDiasTratamiento }};

  const PHASE_BG = { 1:'ph-bg-1', 2:'ph-bg-2', 3:'ph-bg-3', 4:'ph-bg-4', 5:'ph-bg-5', 6:'ph-bg-6' };
  const MONTH_NAMES = ['Enero','Febrero','Marzo','Abril','Mayo','Junio',
                       'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];
  const DAY_HEADERS = ['D','L','M','M','J','V','S'];

  function toLocal(str) {
    const [y, m, d] = str.split('-').map(Number);
    return new Date(y, m - 1, d);
  }

  function getPhase(dateStr) {
    if (!FECHA_APERTURA) return null;
    const start = toLocal(FECHA_APERTURA);
    const dt    = toLocal(dateStr);
    const diff  = Math.round((dt - start) / 86400000) + 1;
    if (diff < 1 || diff > MAX_DIAS) return null;
    if (diff <= 5)  return 1;
    if (diff <= 10) return 2;
    if (diff <= 20) return 3;
    if (diff <= 28) return 4;
    if (diff <= 35) return 5;
    return 6; // Extended days (36-45)
  }

  function renderMonth(year, month) {
    const firstDay  = new Date(year, month, 1).getDay();
    const totalDays = new Date(year, month + 1, 0).getDate();
    const title     = `${MONTH_NAMES[month].toUpperCase()} ${year}`;

    let html = `<div class="cal-month-name">${title}</div><div class="cal-month-grid">`;
    DAY_HEADERS.forEach(h => { html += `<div class="cal-hdr">${h}</div>`; });
    for (let i = 0; i < firstDay; i++) { html += `<div class="cal-cell"></div>`; }

    for (let day = 1; day <= totalDays; day++) {
      const dateStr = `${year}-${String(month+1).padStart(2,'0')}-${String(day).padStart(2,'0')}`;
      const isToday = dateStr === TODAY;
      const phase   = getPhase(dateStr);
      const evs     = EVENTS[dateStr] || [];
      const dow     = new Date(year, month, day).getDay();
      const isWkend = dow === 0 || dow === 6;

      let cls = 'cal-cell';
      if (isToday)           cls += ' is-today';
      if (isWkend && !isToday) cls += ' weekend';
      if (!phase && !isToday)  cls += ' out-of-treatment';
      if (phase)               cls += ' ' + PHASE_BG[phase];

      const numHtml = isToday
        ? `<div class="cal-num-wrap"><span>${day}</span></div>`
        : `<div class="cal-num-wrap">${day}</div>`;

      let dotsHtml = '';
      if (evs.length) {
        const maxDots = Math.min(evs.length, 5);
        dotsHtml = '<div class="cal-dots">';
        for (let e = 0; e < maxDots; e++) {
          dotsHtml += `<span class="cal-ev-dot" style="background:${evs[e].color};" title="${evs[e].tab}"></span>`;
        }
        if (evs.length > 5) {
          dotsHtml += `<span class="cal-ev-dot" style="background:#999;"></span>`;
        }
        dotsHtml += '</div>';
      }

      const tip = [
        dateStr,
        phase ? `Fase ${phase}${phase === 6 ? ' (Extendido)' : ''}` : null,
        evs.length ? evs.map(e => e.tab).join(', ') : null,
      ].filter(Boolean).join(' · ');

      html += `<div class="${cls}" title="${tip}">${numHtml}${dotsHtml}</div>`;
    }

    html += '</div>';
    return `<div class="cal-month-card">${html}</div>`;
  }

  function buildCalendar() {
    const container = document.getElementById('fullCalendar');
    if (!container) return;

    const start  = FECHA_APERTURA ? toLocal(FECHA_APERTURA) : toLocal(TODAY);
    const end    = new Date(start);
    end.setDate(end.getDate() + MAX_DIAS + 6); // +6 buffer to show end of month

    const months = [];
    let cur = new Date(start.getFullYear(), start.getMonth(), 1);
    const endM = new Date(end.getFullYear(), end.getMonth(), 1);
    while (cur <= endM) {
      months.push({ y: cur.getFullYear(), m: cur.getMonth() });
      cur.setMonth(cur.getMonth() + 1);
    }
    if (months.length < 2) {
      const last = months[months.length - 1];
      months.push({ y: last.y, m: last.m + 1 });
    }
    // Pad to multiple of 3 for clean grid
    while (months.length % 3 !== 0) {
      const last = months[months.length - 1];
      const next = new Date(last.y, last.m + 1, 1);
      months.push({ y: next.getFullYear(), m: next.getMonth() });
    }

    container.innerHTML = months.map(({ y, m }) => renderMonth(y, m)).join('');
  }

  buildCalendar();
})();
</script>
@endpush
