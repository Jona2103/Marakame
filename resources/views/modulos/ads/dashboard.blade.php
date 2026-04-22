@extends('layouts.clinical')
@section('title', 'Panel de Admisiones')
@section('page-title', 'Panel de Admisiones')

@push('styles')
<style>
/* ── Wixárika stripe ── */
.wx-stripe {
  height: 3px;
  background: repeating-linear-gradient(90deg,
    var(--mk-primary) 0 8px, var(--mk-accent) 8px 16px,
    var(--mk-accent-light) 16px 24px, var(--mk-primary-dark) 24px 32px);
  margin: 0 -24px 20px;
}
.wx-diamond {
  display: inline-block; width: 6px; height: 6px;
  background: var(--mk-accent); transform: rotate(45deg);
  margin: 0 6px; vertical-align: middle;
}

/* ── Search bar ── */
.ads-search {
  display: flex; align-items: center; gap: 8px;
  background: var(--mk-bg); border: 1px solid #DEE2E6;
  border-radius: var(--mk-radius); padding: 8px 12px; min-width: 250px;
}
.ads-search input {
  border: 0; background: transparent; outline: 0;
  font-size: 13px; flex: 1; font-family: inherit; color: var(--mk-text);
}

/* ── KPI hero grid ── */
.kpi-hero-row { display: grid; grid-template-columns: 1.5fr 1fr 1fr 1fr 1fr; gap: 12px; margin-bottom: 16px; }

/* Lead KPI card — movimiento mensual */
.kpi-lead {
  padding: 18px 20px; position: relative; overflow: hidden;
  background: linear-gradient(135deg, #fff 0%, #FFFDF8 100%);
  border: 1px solid #DEE2E6; border-radius: var(--mk-radius-lg);
  box-shadow: var(--mk-shadow-sm);
}
.kpi-lead::before {
  content: ''; position: absolute; top: 0; right: 0; width: 160px; height: 100%;
  background: repeating-linear-gradient(-45deg, transparent 0 10px, rgba(196,168,130,.08) 10px 20px);
}
.kpi-lead-top { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px; position: relative; z-index: 1; }
.kpi-lead-label { font-size: 10px; font-weight: 700; letter-spacing: 1.4px; text-transform: uppercase; color: var(--mk-text-secondary); }
.kpi-lead-period {
  display: inline-flex; align-items: center; gap: 4px; font-size: 10px; font-weight: 600;
  color: var(--mk-accent-dark); background: rgba(196,168,130,.14); padding: 3px 8px;
  border-radius: 10px; text-transform: uppercase; letter-spacing: .8px;
}
.kpi-lead-body { display: flex; gap: 20px; align-items: center; position: relative; z-index: 1; }
.kpi-lead-number { font-size: 52px; font-weight: 800; line-height: 1; color: var(--mk-primary-dark); }
.kpi-lead-number small { font-size: 18px; color: var(--mk-text-secondary); font-weight: 500; margin-left: 4px; }
.kpi-lead-split { flex: 1; display: flex; flex-direction: column; gap: 8px; }
.kpi-split-row {
  display: flex; justify-content: space-between; align-items: center;
  padding: 6px 10px; border-radius: 8px; background: var(--mk-bg); border: 1px solid #E9ECEF;
}
.kpi-split-row.ingresos { background: rgba(62,142,94,.06); border-color: rgba(62,142,94,.18); }
.kpi-split-row.egresos  { background: rgba(139,26,43,.05); border-color: rgba(139,26,43,.15); }
.kpi-split-row .lbl {
  font-size: 11px; color: var(--mk-text-secondary); font-weight: 600;
  display: flex; align-items: center; gap: 6px; text-transform: uppercase; letter-spacing: .6px;
}
.kpi-split-row .val { font-size: 22px; font-weight: 800; color: var(--mk-text); }
.kpi-split-row.ingresos .val { color: var(--mk-success); }
.kpi-split-row.egresos  .val { color: var(--mk-primary); }

/* KPI card accent borders (extends standard .kpi-card) */
.kpi-card.kc-primary { border-left: 3px solid var(--mk-primary); }
.kpi-card.kc-success { border-left: 3px solid var(--mk-success); }
.kpi-card.kc-warning { border-left: 3px solid var(--mk-warning); }
.kpi-card.kc-info    { border-left: 3px solid var(--mk-info); }

/* ── Layout grids ── */
.charts-row { display: grid; grid-template-columns: 1.5fr 1fr; gap: 14px; margin-bottom: 16px; }
.bottom-row { display: grid; grid-template-columns: 1.7fr 1fr; gap: 14px; }
.right-col  { display: flex; flex-direction: column; gap: 14px; }

/* ── Visits bar chart ── */
.visits-plot {
  display: grid; grid-template-columns: repeat(7, 1fr); gap: 14px;
  align-items: end; height: 200px; margin-bottom: 14px; padding-bottom: 6px;
  border-bottom: 1px solid #F0F0F0;
}
.visits-col { display: flex; flex-direction: column; align-items: center; gap: 4px; height: 100%; justify-content: flex-end; position: relative; cursor: pointer; }
.visits-bars { display: flex; gap: 3px; width: 100%; height: 100%; align-items: flex-end; justify-content: center; }
.visits-bar { width: 14px; border-radius: 4px 4px 0 0; transition: all .2s; }
.visits-bar.am { background: linear-gradient(180deg, var(--mk-accent-light), var(--mk-accent)); }
.visits-bar.pm { background: linear-gradient(180deg, var(--mk-primary-light), var(--mk-primary)); }
.visits-col:hover .visits-bar { transform: scaleY(1.03); transform-origin: bottom; }
.visits-col.today .visits-bar.pm { background: linear-gradient(180deg, var(--mk-primary), var(--mk-primary-dark)); box-shadow: 0 0 0 2px rgba(139,26,43,.15); }
.visits-col.today::after {
  content: 'HOY'; position: absolute; top: -22px; left: 50%; transform: translateX(-50%);
  font-size: 9px; font-weight: 700; color: var(--mk-primary);
  background: rgba(139,26,43,.1); padding: 2px 6px; border-radius: 4px; letter-spacing: 1px;
}
.visits-tooltip {
  position: absolute; bottom: 100%; left: 50%; transform: translateX(-50%) translateY(-6px);
  background: var(--mk-text); color: #fff; padding: 6px 10px; border-radius: 6px;
  font-size: 10px; white-space: nowrap; font-weight: 600; opacity: 0; pointer-events: none;
  transition: opacity .15s; z-index: 2;
}
.visits-col:hover .visits-tooltip { opacity: 1; }
.visits-dows { display: grid; grid-template-columns: repeat(7, 1fr); gap: 14px; margin-bottom: 12px; }
.visits-dow { text-align: center; font-size: 11px; font-weight: 600; color: var(--mk-text-secondary); text-transform: uppercase; letter-spacing: .5px; }
.visits-dow .dow-count { display: block; font-size: 15px; font-weight: 700; color: var(--mk-text); margin-top: 2px; }
.visits-legend { display: flex; gap: 16px; justify-content: center; font-size: 11px; color: var(--mk-text-secondary); font-weight: 500; border-top: 1px dashed #DEE2E6; padding-top: 12px; }
.visits-legend span { display: flex; align-items: center; gap: 6px; }
.visits-legend .swatch { width: 14px; height: 4px; border-radius: 2px; }

.chip-toggle { display: inline-flex; background: var(--mk-bg); border: 1px solid #DEE2E6; border-radius: 8px; padding: 3px; }
.chip-toggle button { padding: 4px 10px; border: 0; background: transparent; font-size: 11px; font-weight: 600; color: var(--mk-text-secondary); cursor: pointer; border-radius: 6px; font-family: inherit; transition: all .15s; }
.chip-toggle button.active { background: #fff; color: var(--mk-primary-dark); box-shadow: 0 1px 3px rgba(0,0,0,.06); }

/* ── Donut / occupancy ── */
.occupancy-body { padding: 18px; display: flex; flex-direction: column; gap: 14px; align-items: center; }
.donut-wrap { position: relative; width: 200px; height: 200px; }
.donut-center { position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; }
.donut-center .dpct { font-size: 40px; font-weight: 800; color: var(--mk-primary-dark); line-height: 1; }
.donut-center .dlbl { font-size: 10px; font-weight: 700; letter-spacing: 1.4px; text-transform: uppercase; color: var(--mk-text-secondary); margin-top: 4px; }
.occupancy-legend { display: flex; gap: 20px; width: 100%; padding-top: 12px; border-top: 1px dashed #DEE2E6; }
.occ-legend-item { flex: 1; display: flex; flex-direction: column; gap: 3px; }
.occ-legend-item .orow { display: flex; align-items: center; gap: 6px; font-size: 11px; font-weight: 600; color: var(--mk-text-secondary); text-transform: uppercase; letter-spacing: .5px; }
.occ-legend-item .orow .bullet { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
.occ-legend-item .onum { font-size: 22px; font-weight: 700; color: var(--mk-text); }
.occupancy-units { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; width: 100%; margin-top: 4px; }
.unit-cell { padding: 8px 10px; background: var(--mk-bg); border-radius: 8px; border-left: 3px solid var(--mk-primary); }
.unit-cell.accent { border-left-color: var(--mk-accent); }
.unit-cell.info   { border-left-color: var(--mk-info); }
.unit-cell .unit-name { font-size: 10px; font-weight: 700; letter-spacing: .8px; color: var(--mk-text-secondary); text-transform: uppercase; }
.unit-cell .unit-cap { font-size: 16px; font-weight: 700; color: var(--mk-text); margin-top: 2px; }
.unit-cell .unit-cap small { font-size: 11px; color: var(--mk-text-secondary); font-weight: 500; }

/* ── Table extras (patient cells, badges) ── */
.patient-cell { display: flex; align-items: center; gap: 10px; }
.patient-avatar {
  width: 36px; height: 36px; border-radius: 50%; flex-shrink: 0;
  display: flex; align-items: center; justify-content: center; color: #fff;
  font-size: 12px; font-weight: 700; border: 2px solid #fff; box-shadow: var(--mk-shadow-sm);
}
.av-c1 { background: linear-gradient(135deg, #8B1A2B, #A52338); }
.av-c2 { background: linear-gradient(135deg, #A68B65, #C4A882); }
.av-c3 { background: linear-gradient(135deg, #3E8E5E, #5AA87A); }
.av-c4 { background: linear-gradient(135deg, #3B6E8F, #5A8AAD); }
.av-c5 { background: linear-gradient(135deg, #6E1422, #A52338); }
.av-c6 { background: linear-gradient(135deg, #C88A3A, #D4A05A); }
.patient-info strong { font-size: 13px; color: var(--mk-text); font-weight: 600; line-height: 1.2; display: block; }
.patient-info small  { font-size: 11px; color: var(--mk-text-secondary); margin-top: 2px; display: block; }

.mk-badge { display: inline-flex; align-items: center; font-size: 10px; font-weight: 700; padding: 3px 9px; border-radius: 12px; text-transform: uppercase; letter-spacing: .6px; white-space: nowrap; }
.b-voluntario  { background: rgba(62,142,94,.12);   color: var(--mk-success); }
.b-referido    { background: rgba(59,110,143,.12);  color: var(--mk-info); }
.b-intervencion{ background: rgba(200,138,58,.14);  color: #9e6a1f; }
.b-activo      { background: rgba(139,26,43,.10);   color: var(--mk-primary); }
.b-dtox        { background: rgba(182,54,74,.10);   color: var(--mk-danger); }

.row-actions { display: flex; gap: 4px; opacity: .4; transition: opacity .15s; }
tr:hover .row-actions { opacity: 1; }
.row-action-btn {
  width: 28px; height: 28px; border-radius: 7px; background: transparent;
  border: 1px solid #DEE2E6; display: flex; align-items: center; justify-content: center;
  color: var(--mk-text-secondary); cursor: pointer; transition: all .15s;
}
.row-action-btn:hover { border-color: var(--mk-primary); color: var(--mk-primary); background: #fff; }

/* ── Activity feed ── */
.activity-item {
  display: flex; gap: 12px; padding: 12px 20px;
  border-bottom: 1px solid #F0F0F0; position: relative;
}
.activity-item:last-child { border-bottom: 0; }
.activity-timeline { flex-shrink: 0; width: 32px; display: flex; flex-direction: column; align-items: center; }
.activity-dot {
  width: 26px; height: 26px; border-radius: 50%; background: #fff;
  border: 2px solid var(--mk-accent); display: flex; align-items: center;
  justify-content: center; color: var(--mk-accent-dark); z-index: 1; font-size: 11px;
}
.activity-dot.primary { border-color: var(--mk-primary); color: var(--mk-primary); background: rgba(139,26,43,.06); }
.activity-dot.success { border-color: var(--mk-success); color: var(--mk-success); background: rgba(62,142,94,.06); }
.activity-dot.warn    { border-color: var(--mk-warning); color: var(--mk-warning); background: rgba(200,138,58,.08); }
.activity-item:not(:last-child) .activity-timeline::after {
  content: ''; position: absolute; top: 38px; bottom: -12px;
  width: 2px; background: #E9ECEF; left: 30px;
}
.activity-content { flex: 1; min-width: 0; }
.activity-title { font-size: 13px; color: var(--mk-text); line-height: 1.4; }
.activity-meta { font-size: 11px; color: var(--mk-text-secondary); margin-top: 3px; }
.activity-meta .pill { display: inline-flex; align-items: center; gap: 4px; padding: 2px 7px; background: var(--mk-bg); border-radius: 10px; font-weight: 600; }
.activity-time { font-size: 10px; color: var(--mk-text-light); font-weight: 600; text-transform: uppercase; letter-spacing: .8px; white-space: nowrap; flex-shrink: 0; }

/* ── Referral sources ── */
.sources-body { padding: 12px 20px 16px; }
.source-row { display: flex; align-items: center; gap: 10px; padding: 10px 0; border-bottom: 1px dashed #E9ECEF; }
.source-row:last-child { border-bottom: 0; }
.source-name { flex: 1; font-size: 12px; font-weight: 500; color: var(--mk-text); }
.source-bar { flex: 2; height: 8px; background: var(--mk-bg); border-radius: 4px; overflow: hidden; }
.source-bar-fill { height: 100%; background: linear-gradient(90deg, var(--mk-accent), var(--mk-primary)); border-radius: 4px; }
.source-count { font-size: 15px; font-weight: 700; color: var(--mk-primary-dark); width: 40px; text-align: right; }

@media (max-width: 1280px) {
  .kpi-hero-row { grid-template-columns: 1fr 1fr 1fr; }
  .kpi-lead { grid-column: 1 / -1; }
  .charts-row, .bottom-row { grid-template-columns: 1fr; }
}
@media (max-width: 768px) {
  .kpi-hero-row { grid-template-columns: 1fr 1fr; }
  .kpi-lead { grid-column: 1 / -1; }
}
</style>
@endpush

@section('content')
<div x-data="adsDash()" x-init="init()">

  {{-- ── Page Header ── --}}
  <div class="page-header">
    <div class="wx-stripe"></div>
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
      <div>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
            <li class="breadcrumb-item active">Panel de Admisiones</li>
          </ol>
        </nav>
        <h1>Panel de Admisiones <span class="wx-diamond" aria-hidden="true"></span></h1>
        <p class="mb-0" style="color:var(--mk-text-secondary);font-size:13px;margin-top:2px;">
          Gestión de ingresos, egresos y ocupación institucional.
        </p>
      </div>
      <div class="d-flex gap-2 align-items-center flex-wrap">
        <div class="ads-search" role="search">
          <i class="fas fa-search" style="color:var(--mk-text-light);font-size:13px;flex-shrink:0;"></i>
          <input type="text" placeholder="Buscar paciente, folio, unidad…" aria-label="Buscar">
        </div>
        <button class="btn btn-outline-mk position-relative" title="Notificaciones" type="button">
          <i class="fas fa-bell"></i>
          <span class="notification-dot"></span>
        </button>
        <button class="btn btn-outline-mk" title="Ajustes" type="button">
          <i class="fas fa-cog"></i>
        </button>
        <a href="{{ route('ADS.Pacientes.create') }}" class="btn btn-primary-mk">
          <i class="fas fa-plus me-2"></i>Nuevo paciente
        </a>
      </div>
    </div>
  </div>

  {{-- ── KPI Hero Row ── --}}
  <div class="kpi-hero-row">

    {{-- Lead card: Movimiento mensual --}}
    <div class="kpi-lead animate-in">
      <div class="kpi-lead-top">
        <div class="kpi-lead-label">Movimiento mensual · {{ \Carbon\Carbon::now()->isoFormat('MMMM YYYY') }}</div>
        <div class="kpi-lead-period"><i class="fas fa-calendar-alt me-1"></i>Mensual</div>
      </div>
      <div class="kpi-lead-body">
        <div>
          <div class="kpi-lead-number">{{ $kpis['neto'] }}<small>neto</small></div>
          <div style="font-size:11px;color:var(--mk-text-secondary);font-weight:600;text-transform:uppercase;letter-spacing:.8px;margin-top:6px">Balance del mes</div>
        </div>
        <div class="kpi-lead-split">
          <div class="kpi-split-row ingresos">
            <div class="lbl"><i class="fas fa-arrow-up"></i>Ingresos</div>
            <div class="val">{{ $kpis['ingresos'] }}</div>
          </div>
          <div class="kpi-split-row egresos">
            <div class="lbl"><i class="fas fa-arrow-down"></i>Egresos</div>
            <div class="val">{{ $kpis['egresos'] }}</div>
          </div>
        </div>
      </div>
    </div>

    {{-- Citas pendientes --}}
    <div class="kpi-card kc-warning animate-in animate-delay-1">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div class="kpi-icon icon-accent"><i class="fas fa-calendar-check"></i></div>
        <span style="font-size:10px;font-weight:700;letter-spacing:.8px;color:var(--mk-accent-dark);">HOY</span>
      </div>
      <div class="kpi-value">{{ $kpis['citas_hoy'] }}</div>
      <div class="kpi-label">Citas Pendientes</div>
      <div class="kpi-trend neutral" style="margin-top:4px;">Próxima: {{ $kpis['proxima_cita'] ?? '—' }}</div>
    </div>

    {{-- Voluntarios --}}
    <div class="kpi-card kc-success animate-in animate-delay-2">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div class="kpi-icon icon-success"><i class="fas fa-users"></i></div>
        <span style="font-size:10px;font-weight:700;letter-spacing:.8px;color:var(--mk-success);">ACTIVO</span>
      </div>
      <div class="kpi-value">{{ $kpis['voluntarios'] }}</div>
      <div class="kpi-label">Voluntarios</div>
      <div class="kpi-trend up" style="margin-top:4px;"><i class="fas fa-arrow-up me-1"></i>+3 vs. mes anterior</div>
    </div>

    {{-- Referidos --}}
    <div class="kpi-card kc-info animate-in animate-delay-3">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div class="kpi-icon" style="background:rgba(59,110,143,.1);color:var(--mk-info);width:44px;height:44px;border-radius:var(--mk-radius);display:flex;align-items:center;justify-content:center;font-size:18px;">
          <i class="fas fa-inbox"></i>
        </div>
        <span style="font-size:10px;font-weight:700;letter-spacing:.8px;color:var(--mk-info);">ENTRADA</span>
      </div>
      <div class="kpi-value">{{ $kpis['referidos'] }}</div>
      <div class="kpi-label">Referidos</div>
      <div class="kpi-trend neutral" style="margin-top:4px;">2 externos · 2 hospitales</div>
    </div>

    {{-- Intervención --}}
    <div class="kpi-card kc-primary animate-in animate-delay-4">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div class="kpi-icon icon-primary"><i class="fas fa-hand-holding-heart"></i></div>
        <span style="font-size:10px;font-weight:700;letter-spacing:.8px;color:var(--mk-primary);">SEMANA</span>
      </div>
      <div class="kpi-value">{{ $kpis['intervenciones'] }}</div>
      <div class="kpi-label">Intervención</div>
      <div class="kpi-trend up" style="margin-top:4px;"><i class="fas fa-arrow-up me-1"></i>+2 esta semana</div>
    </div>

  </div>

  {{-- ── Charts Row ── --}}
  <div class="charts-row">

    {{-- Visits bar chart --}}
    <div class="content-card">
      <div class="card-header-custom">
        <h5><i class="fas fa-calendar-alt me-2" style="color:var(--mk-primary);"></i>Visitas esta semana</h5>
        <div class="d-flex align-items-center gap-3">
          <span style="font-size:12px;color:var(--mk-text-secondary);">
            Total: <strong style="color:var(--mk-text);font-weight:700;font-size:14px;" x-text="totalVisitas()"></strong>
          </span>
          <div class="chip-toggle">
            <template x-for="p in ['Semana','Mes','Trimestre']">
              <button :class="p === period ? 'active' : ''" @click="period = p" x-text="p" type="button"></button>
            </template>
          </div>
        </div>
      </div>
      <div class="card-body">
        <div class="visits-plot">
          <template x-for="(d, i) in visitsData" :key="i">
            <div class="visits-col" :class="d.today ? 'today' : ''">
              <div class="visits-tooltip" x-text="'AM: ' + d.am + ' · PM: ' + d.pm"></div>
              <div class="visits-bars">
                <div class="visits-bar am" :style="'height: ' + Math.round((d.am / maxVisits) * 100) + '%'"></div>
                <div class="visits-bar pm" :style="'height: ' + Math.round((d.pm / maxVisits) * 100) + '%'"></div>
              </div>
            </div>
          </template>
        </div>
        <div class="visits-dows">
          <template x-for="(d, i) in visitsData" :key="'dow-' + i">
            <div class="visits-dow">
              <span x-text="d.dow"></span>
              <span class="dow-count" x-text="d.am + d.pm"></span>
            </div>
          </template>
        </div>
        <div class="visits-legend">
          <span>
            <span class="swatch" style="background:linear-gradient(90deg,#D4BFA0,#C4A882)"></span>
            Turno matutino · 10:00–12:00
          </span>
          <span>
            <span class="swatch" style="background:linear-gradient(90deg,#A52338,#8B1A2B)"></span>
            Turno vespertino · 14:00–16:00
          </span>
        </div>
      </div>
    </div>

    {{-- Occupancy donut --}}
    <div class="content-card">
      <div class="card-header-custom">
        <h5><i class="fas fa-bed me-2" style="color:var(--mk-primary);"></i>Ocupación de camas</h5>
        <a href="{{ route('ADS.Admisiones.index') }}" class="btn btn-sm btn-outline-mk">
          Ver detalle <i class="fas fa-chevron-right ms-1" style="font-size:10px;"></i>
        </a>
      </div>
      <div class="occupancy-body">
        @php
          $donutR    = 89;
          $donutC    = round(2 * M_PI * $donutR, 1);
          $pctFilled = max(0, min(100, $kpis['ocupacion']));
          $dashFill  = round($pctFilled / 100 * $donutC, 1);
          $dashEmpty = round($donutC - $dashFill, 1);
        @endphp
        <div class="donut-wrap">
          <svg width="200" height="200" style="transform:rotate(-90deg)" fill="none">
            <circle cx="100" cy="100" r="{{ $donutR }}" stroke="#E9ECEF" stroke-width="22"/>
            @if($dashEmpty > 0)
            <circle cx="100" cy="100" r="{{ $donutR }}" stroke="#C4A882" stroke-width="22"
              stroke-dasharray="{{ $dashEmpty }} {{ $dashFill }}"
              stroke-dashoffset="-{{ $dashFill }}" stroke-linecap="round"/>
            @endif
            @if($dashFill > 0)
            <circle cx="100" cy="100" r="{{ $donutR }}" stroke="url(#donutGrad)" stroke-width="22"
              stroke-dasharray="{{ $dashFill }} {{ $dashEmpty }}" stroke-linecap="round"/>
            @endif
            <defs>
              <linearGradient id="donutGrad" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0%" stop-color="#A52338"/>
                <stop offset="100%" stop-color="#6E1422"/>
              </linearGradient>
            </defs>
          </svg>
          <div class="donut-center">
            <div class="dpct">{{ $kpis['ocupacion'] }}%</div>
            <div class="dlbl">Ocupación</div>
          </div>
        </div>

        <div class="occupancy-legend">
          <div class="occ-legend-item">
            <div class="orow"><span class="bullet" style="background:var(--mk-primary)"></span>Ocupadas</div>
            <div class="onum">{{ $kpis['camas_ocupadas'] }}<small style="font-size:12px;color:var(--mk-text-secondary);font-weight:500;margin-left:4px">/ {{ $kpis['camas_total'] }}</small></div>
          </div>
          <div class="occ-legend-item">
            <div class="orow"><span class="bullet" style="background:var(--mk-accent)"></span>Disponibles</div>
            <div class="onum" style="color:var(--mk-accent-dark)">{{ $kpis['camas_disponibles'] }}</div>
          </div>
        </div>

        <div class="occupancy-units">
          <div class="unit-cell">
            <div class="unit-name">Dtox</div>
            <div class="unit-cap">{{ $kpis['dtox_ocupadas'] }}<small>/{{ $kpis['dtox_total'] }}</small></div>
          </div>
          <div class="unit-cell accent">
            <div class="unit-name">Unidad 1 ♂</div>
            <div class="unit-cap">{{ $kpis['u1_ocupadas'] }}<small>/{{ $kpis['u1_total'] }}</small></div>
          </div>
          <div class="unit-cell info">
            <div class="unit-name">Unidad 2 ♀</div>
            <div class="unit-cap">{{ $kpis['u2_ocupadas'] }}<small>/{{ $kpis['u2_total'] }}</small></div>
          </div>
        </div>
      </div>
    </div>

  </div>{{-- /charts-row --}}

  {{-- ── Bottom Row ── --}}
  <div class="bottom-row">

    {{-- Ingresos recientes --}}
    <div class="content-card">
      <div class="card-header-custom">
        <h5><i class="fas fa-users me-2" style="color:var(--mk-primary);"></i>Ingresos recientes</h5>
        <a href="{{ route('ADS.Admisiones.index') }}" style="color:var(--mk-primary);font-weight:600;text-decoration:none;font-size:12px;display:inline-flex;align-items:center;gap:4px">
          Ver todos ({{ $kpis['total_ingresos'] }}) <i class="fas fa-chevron-right" style="font-size:10px;"></i>
        </a>
      </div>
      <div class="card-body p-0">
        <div class="table-container">
          <table class="table mk-table mb-0">
            <thead>
              <tr>
                <th>Paciente</th>
                <th>Unidad / Cama</th>
                <th>Tipo</th>
                <th>Estado</th>
                <th>Ingreso</th>
                <th style="width:70px"></th>
              </tr>
            </thead>
            <tbody>
              @foreach($ingresos as $p)
              <tr>
                <td>
                  <div class="patient-cell">
                    <div class="patient-avatar av-{{ $p['color'] }}">{{ $p['init'] }}</div>
                    <div class="patient-info">
                      <strong>{{ $p['name'] }}</strong>
                      <small>{{ $p['id'] }} · {{ $p['age'] }} años · {{ $p['referente'] }}</small>
                    </div>
                  </div>
                </td>
                <td>
                  <div style="font-size:13px;font-weight:600;color:var(--mk-text)">{{ $p['unidad'] }}</div>
                  <div style="font-size:11px;color:var(--mk-text-secondary);font-weight:600;margin-top:2px">Cama {{ $p['cama'] }}</div>
                </td>
                <td><span class="mk-badge b-{{ $p['tipo'] }}">{{ $p['tipo'] }}</span></td>
                <td>
                  <span class="mk-badge b-{{ $p['estado'] }}">
                    {{ $p['estado'] === 'dtox' ? 'En Dtox' : 'Activo' }}
                  </span>
                </td>
                <td style="font-size:12px;color:var(--mk-text-secondary);font-weight:500">{{ $p['fecha'] }}</td>
                <td>
                  <div class="row-actions">
                    <button class="row-action-btn" title="Ver expediente" type="button">
                      <i class="fas fa-eye" style="font-size:12px;"></i>
                    </button>
                    <button class="row-action-btn" title="Más opciones" type="button">
                      <i class="fas fa-ellipsis-v" style="font-size:12px;"></i>
                    </button>
                  </div>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>

    {{-- Right column --}}
    <div class="right-col">

      {{-- Activity feed --}}
      <div class="content-card">
        <div class="card-header-custom">
          <h5><i class="fas fa-chart-line me-2" style="color:var(--mk-primary);"></i>Actividad reciente</h5>
        </div>
        <div>
          <div class="activity-item">
            <div class="activity-timeline">
              <div class="activity-dot success"><i class="fas fa-check"></i></div>
            </div>
            <div class="activity-content">
              <div class="activity-title"><strong>Dra. Karla González</strong> aprobó valoración de <strong>Axel Rivera</strong>.</div>
              <div class="activity-meta"><span class="pill">MK-2026-050 · Valoración inicial</span></div>
            </div>
            <div class="activity-time">hace 8 min</div>
          </div>

          <div class="activity-item">
            <div class="activity-timeline">
              <div class="activity-dot primary"><i class="fas fa-file-alt"></i></div>
            </div>
            <div class="activity-content">
              <div class="activity-title">Nuevo <strong>estudio socioeconómico</strong> cargado para <strong>Valeria Ortiz</strong>.</div>
              <div class="activity-meta"><span class="pill">MK-2026-048 · Trabajo Social</span></div>
            </div>
            <div class="activity-time">hace 24 min</div>
          </div>

          <div class="activity-item">
            <div class="activity-timeline">
              <div class="activity-dot warn"><i class="fas fa-bed"></i></div>
            </div>
            <div class="activity-content">
              <div class="activity-title">Cama <strong>U1-12</strong> reasignada. Traslado de <strong>H. Medina</strong> a Unidad 1.</div>
              <div class="activity-meta"><span class="pill">Unidad 1 · Ocupación 83%</span></div>
            </div>
            <div class="activity-time">hace 1h</div>
          </div>

          <div class="activity-item">
            <div class="activity-timeline">
              <div class="activity-dot primary"><i class="fas fa-phone"></i></div>
            </div>
            <div class="activity-content">
              <div class="activity-title">Llamada registrada: familia de <strong>R. Santana</strong> confirma intervención.</div>
              <div class="activity-meta"><span class="pill">Admisiones · Intervención</span></div>
            </div>
            <div class="activity-time">hace 2h</div>
          </div>

          <div class="activity-item">
            <div class="activity-timeline">
              <div class="activity-dot warn"><i class="fas fa-exclamation-triangle"></i></div>
            </div>
            <div class="activity-content">
              <div class="activity-title">Recordatorio: <strong>firma pendiente</strong> del consentimiento informado.</div>
              <div class="activity-meta"><span class="pill">MK-2026-046 · Daniela Peña</span></div>
            </div>
            <div class="activity-time">hace 3h</div>
          </div>
        </div>
      </div>

      {{-- Referral sources --}}
      <div class="content-card">
        <div class="card-header-custom">
          <h5><i class="fas fa-chart-bar me-2" style="color:var(--mk-primary);"></i>Fuentes de referencia</h5>
          <span style="font-size:11px;color:var(--mk-text-secondary);font-weight:500;">{{ \Carbon\Carbon::now()->isoFormat('MMMM') }}</span>
        </div>
        <div class="sources-body">
          @php
          $sources = [
            ['name' => 'Autorreferida / Familia',       'count' => 15],
            ['name' => 'Clínica Sierra Madre',           'count' =>  8],
            ['name' => 'Hospital Regional Tepic',        'count' =>  6],
            ['name' => 'Centros de integración A.C.',    'count' =>  4],
            ['name' => 'A.A. Grupo Esperanza',           'count' =>  3],
          ];
          $maxSrc = max(array_column($sources, 'count'));
          @endphp
          @foreach($sources as $s)
          <div class="source-row">
            <div class="source-name">{{ $s['name'] }}</div>
            <div class="source-bar">
              <div class="source-bar-fill" style="width:{{ round(($s['count'] / $maxSrc) * 100) }}%"></div>
            </div>
            <div class="source-count">{{ $s['count'] }}</div>
          </div>
          @endforeach
        </div>
      </div>

    </div>{{-- /right-col --}}
  </div>{{-- /bottom-row --}}

</div>{{-- /x-data --}}
@endsection

@push('scripts')
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script>
function adsDash() {
  return {
    period: 'Semana',
    visitsData: @json($visitsData),

    get maxVisits() {
      return Math.max(...this.visitsData.flatMap(d => [d.am, d.pm]), 1);
    },

    totalVisitas() {
      return this.visitsData.reduce((s, d) => s + d.am + d.pm, 0);
    },

    init() {},
  };
}
</script>
@endpush
