@extends('layouts.clinical')
@section('title', 'Agendar Citas')
@section('page-title', 'Agenda de Citas')

@push('styles')
<style>
[x-cloak] { display: none !important; }
:root {
  --cit-success: #3E8E5E;
  --cit-warning: #C88A3A;
  --cit-danger:  #B6364A;
  --cit-walkin:  #7A5230;
  --cit-walkin-light: rgba(122,82,48,.10);
}

/* ── KPI accent: top border, no side-stripe ── */
.kpi-card.kp-primary { border-top: 2px solid var(--mk-primary); }
.kpi-card.kp-success { border-top: 2px solid var(--cit-success); }
.kpi-card.kp-warning { border-top: 2px solid var(--cit-warning); }

/* ── Main layout grid ── */
.cal-grid { display: grid; grid-template-columns: 290px 1fr; gap: 14px; align-items: flex-start; }
.cal-grid.has-detail { grid-template-columns: 290px 1fr 340px; }

/* ── Mini calendar ── */
.mini-cal-head { display: flex; align-items: center; justify-content: space-between; padding: 4px 2px 10px; }
.mini-cal-title { font-size: 14px; font-weight: 600; color: var(--mk-text); }
.mini-cal-title small {
  display: block; font-size: 10px; color: var(--mk-text-secondary);
  font-weight: 500; text-transform: uppercase; letter-spacing: 1.2px; margin-top: 2px;
}
.mini-nav { display: flex; gap: 4px; }
.nav-btn {
  width: 26px; height: 26px; border-radius: 7px; border: 1px solid #DEE2E6;
  background: #fff; cursor: pointer; display: flex; align-items: center; justify-content: center;
  color: var(--mk-text-secondary); transition: all .15s;
}
.nav-btn:hover { background: var(--mk-primary); color: #fff; border-color: var(--mk-primary); }
.mini-cal-dows { display: grid; grid-template-columns: repeat(7,1fr); gap: 3px; padding: 4px 2px 6px; }
.mini-cal-dow { font-size: 9px; font-weight: 700; letter-spacing: .8px; text-align: center; color: var(--mk-text-secondary); text-transform: uppercase; }
.mini-cal-days { display: grid; grid-template-columns: repeat(7,1fr); gap: 3px; }
.mini-cal-day {
  aspect-ratio: 1; border-radius: 8px;
  display: flex; flex-direction: column; align-items: center; justify-content: center;
  font-size: 12px; font-weight: 500; color: var(--mk-text); cursor: pointer;
  border: 1px solid transparent; transition: all .15s; padding: 3px 0 5px;
}
.mini-cal-day:hover { background: var(--mk-bg); border-color: #DEE2E6; }
.mini-cal-day.other { color: var(--mk-text-light); pointer-events: none; }
.mini-cal-day.today { border-color: var(--mk-accent); background: rgba(196,168,130,.12); font-weight: 700; }
.mini-cal-day.selected {
  background: var(--mk-primary); color: #fff; font-weight: 700;
  border-color: var(--mk-primary); box-shadow: 0 4px 10px rgba(139,26,43,.3);
}
.mini-cal-day.past:not(.today):not(.selected) { opacity: .5; }
.mini-cal-day.past:not(.today):not(.selected):hover { background: transparent; border-color: transparent; }
.mini-cal-day:focus-visible { outline: 2px solid var(--mk-primary); outline-offset: 2px; }
.workload-bar:focus-visible { outline: 2px solid var(--mk-primary); outline-offset: 2px; }
.sr-only { position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0,0,0,0); white-space: nowrap; border: 0; }
.dot-row { display: flex; gap: 2px; margin-top: 3px; min-height: 4px; }
.dot-row .dot { width: 4px; height: 4px; border-radius: 50%; }
.d-agendada { background: var(--mk-primary); }
.d-terminada { background: var(--cit-success); }
.d-cancelada { background: var(--cit-danger); }
.d-reprogramada { background: var(--cit-warning); }
.d-noasistio { background: var(--mk-text-light); }
.d-acuerdo   { background: #6F42C1; }
.mini-cal-day.selected .dot { background: rgba(255,255,255,.85) !important; }

.legend {
  margin-top: 12px; padding-top: 12px; border-top: 1px dashed #DEE2E6;
  display: grid; grid-template-columns: 1fr 1fr; gap: 7px 10px;
}
.legend-item { display: flex; align-items: center; gap: 7px; font-size: 11px; color: var(--mk-text-secondary); font-weight: 500; }
.legend-item .bullet { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }

/* ── Workload bars ── */
.workload { padding: 12px 16px; border-top: 1px solid #F0F0F0; }
.workload-title {
  font-size: 11px; font-weight: 600;
  color: var(--mk-text-secondary); margin-bottom: 9px;
  display: flex; align-items: center; justify-content: space-between;
}
.workload-bars { display: flex; align-items: flex-end; gap: 4px; height: 50px; padding: 0 2px; }
.workload-bar {
  flex: 1; background: linear-gradient(180deg, var(--mk-accent-light), var(--mk-accent));
  border-radius: 3px 3px 0 0; transition: all .2s; cursor: pointer; min-height: 4px;
}
.workload-bar.active { background: linear-gradient(180deg, var(--mk-primary-light), var(--mk-primary)); }
.workload-labels { display: flex; gap: 4px; margin-top: 5px; }
.workload-label { flex: 1; text-align: center; font-size: 9px; font-weight: 600; color: var(--mk-text-light); letter-spacing: .5px; text-transform: uppercase; }
.workload-label span { display: block; font-size: 11px; font-weight: 700; margin-top: 2px; }

/* ── Day Timeline ── */
.timeline-head {
  display: flex; align-items: flex-end; justify-content: space-between;
  padding: 15px 20px; border-bottom: 1px solid #F0F0F0; flex-wrap: wrap; gap: 10px;
}
.tl-date-num { font-size: 40px; font-weight: 800; line-height: 1; color: var(--mk-primary-dark); }
.tl-weekday { font-size: 14px; font-weight: 600; color: var(--mk-text); text-transform: capitalize; }
.tl-month { font-size: 11px; color: var(--mk-text-secondary); font-weight: 500; margin-top: 2px; }
.tl-meta { display: flex; gap: 8px; margin-top: 6px; flex-wrap: wrap; }
.meta-pill {
  display: inline-flex; align-items: center; gap: 5px;
  font-size: 11px; font-weight: 600; padding: 3px 9px;
  border-radius: 20px; background: var(--mk-bg); color: var(--mk-text-secondary);
}
.meta-pill.busy { background: rgba(139,26,43,.08); color: var(--mk-primary); }

.view-switcher {
  display: inline-flex; background: var(--mk-bg);
  border: 1px solid #DEE2E6; border-radius: var(--mk-radius); padding: 3px;
}
.view-btn {
  padding: 6px 13px; border: 0; background: transparent;
  font-size: 12px; font-weight: 600; color: var(--mk-text-secondary);
  cursor: pointer; border-radius: var(--mk-radius-sm); font-family: inherit; transition: all .15s;
}
.view-btn.active { background: #fff; color: var(--mk-primary-dark); box-shadow: var(--mk-shadow-sm); }

.timeline-body { padding: 8px 0 12px; max-height: 620px; overflow-y: auto; position: relative; }
.tl-row { display: grid; grid-template-columns: 60px 1fr; height: 56px; }
.tl-hour {
  padding: 7px 8px 0 14px; font-size: 11px; color: var(--mk-text-light);
  font-weight: 600; text-align: right; border-right: 1px solid #F0F0F0; letter-spacing: .5px;
}
.tl-hour span { background: #fff; padding: 0 4px; }
.tl-slot { padding: 5px 12px 5px 10px; border-bottom: 1px dashed #F0F0F0; display: flex; flex-direction: column; gap: 4px; }
.tl-row:last-child .tl-slot { border-bottom: 0; }
.tl-slot.empty:hover { background: rgba(196,168,130,.05); cursor: pointer; }
.tl-slot.empty:hover .add-ghost { opacity: 1; }
.add-ghost {
  opacity: 0; transition: opacity .15s; font-size: 11px; font-weight: 600;
  color: var(--mk-accent-dark); display: flex; align-items: center; gap: 5px; padding: 4px 0;
}

.now-line {
  position: absolute; left: 48px; right: 12px; height: 0;
  border-top: 2px solid var(--mk-primary); z-index: 2; pointer-events: none;
}
.now-line::before {
  content: ''; position: absolute; left: -7px; top: -5px;
  width: 10px; height: 10px; border-radius: 50%;
  background: var(--mk-primary); box-shadow: 0 0 0 3px rgba(139,26,43,.2);
}
.now-line::after {
  content: 'AHORA'; position: absolute; right: -2px; top: -18px;
  font-size: 9px; font-weight: 700; letter-spacing: 1.5px; color: var(--mk-primary);
  background: #fff; padding: 1px 5px; border-radius: 4px;
  border: 1px solid rgba(139,26,43,.2);
}

/* ── Appointment chip ── */
.appt {
  display: flex; gap: 10px; padding: 9px 11px; border-radius: var(--mk-radius);
  border: 1px solid rgba(139,26,43,0.14);
  background: rgba(139,26,43,0.04);
  cursor: pointer; transition: all .15s;
  overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.05);
}
.appt:hover { background: rgba(139,26,43,0.07); transform: translateX(2px); box-shadow: 0 3px 10px rgba(0,0,0,0.09); }
.appt.selected { border-color: rgba(139,26,43,0.28); background: rgba(139,26,43,0.08); box-shadow: 0 4px 14px rgba(139,26,43,0.12); }
.appt.st-terminada   { border-color: rgba(62,142,94,0.22); background: rgba(62,142,94,0.05); }
.appt.st-terminada:hover { background: rgba(62,142,94,0.09); }
.appt.st-cancelada   { border-color: rgba(182,54,74,0.18); background: rgba(182,54,74,0.04); opacity: .75; }
.appt.st-reprogramada{ border-color: rgba(200,138,58,0.22); background: rgba(200,138,58,0.06); }
.appt.st-noasistio   { border-color: rgba(173,181,189,0.35); background: rgba(173,181,189,0.06); opacity: .7; }

.appt-avatar {
  width: 36px; height: 36px; border-radius: 50%; flex-shrink: 0;
  display: flex; align-items: center; justify-content: center;
  font-size: 12px; font-weight: 700; color: #fff;
  background: linear-gradient(135deg, var(--mk-primary) 0%, var(--mk-primary-light) 100%);
  box-shadow: 0 2px 6px rgba(139,26,43,.2); border: 2px solid #fff;
}
.appt-main { flex: 1; min-width: 0; }
.appt-top { display: flex; align-items: center; gap: 7px; margin-bottom: 2px; flex-wrap: wrap; }
.appt-time { font-size: 11px; font-weight: 700; color: var(--mk-primary-dark); letter-spacing: .3px; }
.appt-dur  { font-size: 10px; color: var(--mk-text-secondary); font-weight: 500; }
.appt-patient { font-size: 13px; font-weight: 600; color: var(--mk-text); line-height: 1.2; }
.appt-meta { font-size: 11px; color: var(--mk-text-secondary); margin-top: 3px; display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
.appt-badge {
  display: inline-flex; align-items: center;
  font-size: 11px; font-weight: 600; padding: 2px 8px;
  border-radius: 10px; letter-spacing: 0.2px;
}
.b-agendada    { background: rgba(139,26,43,.1);    color: var(--mk-primary); }
.b-terminada   { background: rgba(62,142,94,.12);   color: var(--cit-success); }
.b-cancelada   { background: rgba(182,54,74,.1);    color: var(--cit-danger); }
.b-reprogramada{ background: rgba(200,138,58,.12);  color: #9e6a1f; }
.b-noasistio   { background: rgba(168,155,160,.18); color: var(--mk-text-secondary); }
.b-confirmada  { background: rgba(13,110,253,.12);  color: #0d6efd; }
.appt.st-confirmada { border-color: rgba(13,110,253,0.2); background: rgba(13,110,253,0.05); }
.appt.st-confirmada:hover { background: rgba(13,110,253,0.09); }
.d-confirmada { background: #0d6efd; }
.bitacora-dot.dot-confirmada { background: #0d6efd; }

.tl-empty { padding: 48px 20px; text-align: center; color: var(--mk-text-secondary); }
.tl-empty i { font-size: 40px; color: var(--mk-accent); margin-bottom: 12px; display: block; opacity: .6; }
.tl-empty h4 { font-size: 16px; font-weight: 700; color: var(--mk-text); margin-bottom: 6px; }

/* ── Detail drawer ── */
.detail-hero {
  padding: 18px;
  background: linear-gradient(135deg, var(--mk-primary-dark) 0%, var(--mk-primary) 100%);
  color: #fff; position: relative; overflow: hidden;
}
.detail-hero::before {
  content: ''; position: absolute; top: 0; right: 0; width: 160px; height: 100%;
  background: repeating-linear-gradient(-45deg, transparent 0 12px, rgba(196,168,130,.1) 12px 24px);
}
.detail-hero-row { display: flex; align-items: center; gap: 12px; position: relative; z-index: 1; }
.detail-hero-avatar {
  width: 52px; height: 52px; border-radius: 50%;
  background: rgba(255,255,255,.15); border: 2px solid rgba(255,255,255,.3); flex-shrink: 0;
  display: flex; align-items: center; justify-content: center; font-size: 18px; font-weight: 700;
}
.detail-hero-name { font-size: 16px; font-weight: 700; line-height: 1.2; }
.detail-hero-id { font-size: 11px; opacity: .8; margin-top: 3px; letter-spacing: .8px; text-transform: uppercase; }
.detail-hero-when {
  margin-top: 12px; padding-top: 12px; border-top: 1px solid rgba(255,255,255,.15);
  display: flex; justify-content: space-between; align-items: flex-end;
  position: relative; z-index: 1; gap: 10px;
}
.detail-hero-time { font-size: 22px; font-weight: 700; line-height: 1; }
.detail-hero-time small { font-size: 11px; font-weight: 500; opacity: .85; display: block; margin-top: 3px; }
.detail-hero-badge {
  background: rgba(255,255,255,.22); border: 1px solid rgba(255,255,255,.3);
  padding: 4px 11px; border-radius: 20px; font-size: 10px;
  font-weight: 700; letter-spacing: 1px; text-transform: uppercase;
}
.detail-body { padding: 14px 16px; display: flex; flex-direction: column; gap: 12px; }
.detail-field { display: flex; justify-content: space-between; gap: 10px; padding-bottom: 10px; border-bottom: 1px dashed #DEE2E6; }
.detail-field:last-child { border-bottom: 0; padding-bottom: 0; }
.detail-field-label { font-size: 11px; font-weight: 600; color: var(--mk-text-light); flex-shrink: 0; padding-top: 2px; }
.detail-field-value { font-size: 13px; color: var(--mk-text); font-weight: 500; text-align: right; }
.detail-field-value small { display: block; font-size: 11px; color: var(--mk-text-secondary); font-weight: 400; margin-top: 2px; }
.detail-actions { padding: 10px 16px 16px; display: grid; grid-template-columns: 1fr 1fr; gap: 7px; }
.detail-actions .btn { font-size: 12px; }
.detail-actions .btn.wide { grid-column: 1 / -1; }

/* ── Tipo tags ── */
.tipo-tags { display: flex; flex-wrap: wrap; gap: 5px; justify-content: flex-end; }
.tipo-tag {
  font-size: 10px; font-weight: 600; padding: 2px 8px; border-radius: 10px;
  background: rgba(139,26,43,.08); color: var(--mk-primary);
  border: 1px solid rgba(139,26,43,.15); white-space: nowrap;
}

/* ── Bitácora timeline ── */
.bitacora-section {
  padding: 12px 16px 14px; border-top: 1px solid #F0F0F0;
}
.bitacora-title {
  font-size: 11px; font-weight: 700;
  color: var(--mk-text-light); margin-bottom: 10px;
  display: flex; align-items: center; gap: 6px;
}
.bitacora-list { display: flex; flex-direction: column; gap: 0; }
.bitacora-item {
  display: flex; gap: 10px; padding: 7px 0; position: relative;
}
.bitacora-item:not(:last-child)::before {
  content: ''; position: absolute; left: 11px; top: 24px; bottom: -7px;
  width: 1px; background: #E8E8E8;
}
.bitacora-dot {
  width: 23px; height: 23px; border-radius: 50%; flex-shrink: 0;
  display: flex; align-items: center; justify-content: center;
  font-size: 9px; color: #fff; margin-top: 1px;
  background: var(--mk-primary);
}
.bitacora-dot.dot-atendida    { background: var(--cit-success); }
.bitacora-dot.dot-cancelada   { background: var(--cit-danger); }
.bitacora-dot.dot-reprogramada{ background: var(--cit-warning); }
.bitacora-dot.dot-no_asistio  { background: var(--mk-text-light); }
.bitacora-dot.dot-reagendada  { background: var(--mk-accent-dark); }
.bitacora-info { flex: 1; min-width: 0; }
.bitacora-accion { font-size: 12px; font-weight: 600; color: var(--mk-text); text-transform: capitalize; }
.bitacora-meta   { font-size: 10px; color: var(--mk-text-secondary); margin-top: 2px; }

/* ── Visitas sin cita section ── */
.visitas-section { margin-top: 16px; }
.visitas-tabs { display: flex; gap: 0; border-bottom: 2px solid #F0F0F0; margin-bottom: 14px; }
.visita-tab {
  padding: 8px 16px; font-size: 12px; font-weight: 600; cursor: pointer;
  color: var(--mk-text-secondary); border-bottom: 2px solid transparent; margin-bottom: -2px;
  transition: all .15s; background: none; border-top: 0; border-left: 0; border-right: 0;
  font-family: inherit;
}
.visita-tab.active { color: var(--cit-walkin); border-bottom-color: var(--cit-walkin); }
.visita-row {
  display: flex; align-items: flex-start; gap: 12px; padding: 12px 14px;
  background: #fff; border: 1px solid #E9ECEF;
  border-radius: var(--mk-radius); box-shadow: 0 1px 3px rgba(0,0,0,.04);
  margin-bottom: 8px; transition: box-shadow .15s;
}
.visita-row:hover { box-shadow: 0 3px 8px rgba(0,0,0,.08); }
.visita-row:last-child { margin-bottom: 0; }
.visita-icon {
  width: 36px; height: 36px; border-radius: 50%; flex-shrink: 0;
  display: flex; align-items: center; justify-content: center; font-size: 13px;
  box-shadow: 0 2px 5px rgba(0,0,0,.08);
}
.vi-info      { background: rgba(139,26,43,.1);  color: var(--mk-primary); }
.vi-educativa { background: rgba(62,142,94,.12); color: var(--cit-success); }
.visita-body { flex: 1; min-width: 0; }
.visita-nombre { font-size: 13px; font-weight: 600; color: var(--mk-text); }
.visita-meta   { font-size: 11px; color: var(--mk-text-secondary); margin-top: 2px; display: flex; gap: 10px; flex-wrap: wrap; }
.visita-hora   { font-size: 12px; font-weight: 700; color: var(--cit-walkin); }
.visita-actions { display: flex; gap: 6px; align-items: center; flex-shrink: 0; }
.salida-btn {
  font-size: 11px; font-weight: 600; padding: 5px 12px; border-radius: var(--mk-radius);
  border: 1px solid var(--cit-walkin); color: var(--cit-walkin); background: transparent;
  cursor: pointer; transition: all .15s; white-space: nowrap;
}
.salida-btn:hover { background: var(--cit-walkin); color: #fff; }
.salida-badge {
  font-size: 10px; font-weight: 600; padding: 3px 8px; border-radius: 20px;
  background: var(--cit-walkin-light); color: var(--cit-walkin);
}
.visita-empty { padding: 40px 20px; text-align: center; color: var(--mk-text-secondary); font-size: 13px; }

/* ── Tipo badge on visita rows ── */
.visita-tipo-badge {
  display: inline-flex; align-items: center; gap: 4px;
  font-size: 10px; font-weight: 600; padding: 1px 7px; border-radius: 8px; flex-shrink: 0;
}
.vtb-info      { background: rgba(139,26,43,.1);   color: var(--mk-primary); }
.vtb-educativa { background: rgba(62,142,94,.12);  color: var(--cit-success); }

/* ── Main section tabs ── */
.section-tabs {
  display: flex; gap: 6px; padding: 6px;
  background: #fff; border-radius: var(--mk-radius-lg);
  box-shadow: var(--mk-shadow); margin-bottom: 12px;
}
.section-tab {
  flex: 1; display: flex; align-items: center; justify-content: center; gap: 8px;
  padding: 11px 16px; border: 0; border-radius: var(--mk-radius);
  font-size: 13px; font-weight: 600; font-family: inherit; cursor: pointer;
  color: var(--mk-text-secondary); background: transparent; transition: all .2s;
}
.section-tab:hover:not(.active) { background: var(--mk-bg); color: var(--mk-text); }
.section-tab.active {
  color: #fff;
  box-shadow: 0 2px 8px rgba(0,0,0,.12);
}
.section-tab.active.tab-citas { background: var(--mk-primary); }
.section-tab.active.tab-visitas { background: var(--cit-walkin); box-shadow: 0 2px 8px rgba(122,82,48,.22); }
.section-tab .tab-badge {
  font-size: 11px; font-weight: 700; padding: 2px 8px;
  border-radius: 20px; min-width: 22px; text-align: center;
  background: rgba(0,0,0,.07);
}
.section-tab.active .tab-badge { background: rgba(255,255,255,.25); }
.section-tab .tab-icon { font-size: 14px; }

/* ── Checkbox group for tipo ── */
.tipo-check-group {
  display: grid; grid-template-columns: 1fr 1fr; gap: 7px;
}
.tipo-check-item {
  display: flex; align-items: flex-start; gap: 8px; padding: 9px 10px;
  border: 1px solid #DEE2E6; border-radius: var(--mk-radius); cursor: pointer;
  transition: all .15s; background: #fff;
}
.tipo-check-item:hover { border-color: var(--mk-primary); background: rgba(139,26,43,.03); }
.tipo-check-item input[type=checkbox] { margin-top: 1px; accent-color: var(--mk-primary); flex-shrink: 0; }
.tipo-check-item.checked { border-color: var(--mk-primary); background: rgba(139,26,43,.06); }
.tipo-check-label { font-size: 12px; font-weight: 600; color: var(--mk-text); line-height: 1.3; }

@media (max-width: 1200px) {
  .cal-grid.has-detail { grid-template-columns: 270px 1fr; }
  .detail-rail { display: none; }
}
@media (max-width: 768px) {
  .cal-grid, .cal-grid.has-detail { grid-template-columns: 1fr; }
}

/* ── Avisos panel ── */
.avisos-panel {
  background: #fff;
  border: 1px solid #DEE2E6;
  border-radius: var(--mk-radius);
  margin-bottom: 14px;
  overflow: hidden;
  box-shadow: var(--mk-shadow-sm);
}
.avisos-head {
  display: flex; align-items: center; justify-content: space-between;
  padding: 10px 16px; cursor: pointer;
  background: linear-gradient(90deg, rgba(139,26,43,.04), transparent);
  border-bottom: 1px solid #F0F0F0;
}
.avisos-panel.collapsed .avisos-head { border-bottom: 0; }
.avisos-title { display: flex; align-items: center; gap: 10px; font-size: 13px; font-weight: 700; color: var(--mk-text); }
.avisos-count {
  font-size: 10px; font-weight: 700; padding: 2px 8px;
  border-radius: 10px; letter-spacing: 0.2px;
}
.avisos-body { padding: 12px 16px 14px; }
.avisos-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 12px; }
.avisos-col-head {
  font-size: 11px; font-weight: 700;
  margin-bottom: 8px; display: flex; align-items: center; gap: 6px;
}
.aviso-card {
  display: flex; gap: 10px; padding: 10px 12px; margin-bottom: 8px;
  border-radius: var(--mk-radius); background: #fff;
  border: 1px solid #E9ECEF; box-shadow: 0 1px 3px rgba(0,0,0,0.04);
}
.aviso-card.vencido  { border-color: rgba(182,54,74,.22); background: rgba(182,54,74,.03); }
.aviso-card.proximo  { border-color: rgba(139,26,43,.16); background: rgba(139,26,43,.03); }
.aviso-icon {
  width: 32px; height: 32px; border-radius: 50%; flex-shrink: 0;
  display: flex; align-items: center; justify-content: center; font-size: 13px;
}
.aviso-body { flex: 1; min-width: 0; }
.aviso-nombre { font-size: 13px; font-weight: 600; color: var(--mk-text); line-height: 1.2; }
.aviso-meta {
  font-size: 11px; color: var(--mk-text-secondary); margin-top: 3px;
  display: flex; gap: 6px; flex-wrap: wrap; align-items: center;
}
.aviso-tipo { font-weight: 600; }
.aviso-vencido { color: var(--cit-danger); font-weight: 700; }
.aviso-prox { color: var(--mk-primary); font-weight: 700; }
.aviso-sugerencia {
  font-size: 11px; color: var(--mk-text-secondary); margin-top: 4px;
  display: flex; align-items: center; gap: 4px; font-style: italic;
}
.aviso-actions { display: flex; gap: 6px; margin-top: 8px; }
.aviso-btn {
  font-size: 11px; font-weight: 600; padding: 4px 10px; border-radius: 6px;
  border: 0; cursor: pointer; display: inline-flex; align-items: center; gap: 4px;
  text-decoration: none; line-height: 1.4;
}
.aviso-btn.primary { background: var(--mk-primary); color: #fff; }
.aviso-btn.primary:hover { background: var(--mk-primary-dark); }
.aviso-btn.ghost { background: #fff; color: var(--mk-text-secondary); border: 1px solid #DEE2E6; }
.aviso-btn.ghost:hover { background: var(--mk-bg); color: var(--mk-text); }

/* ── Acuerdos en timeline ── */
.acuerdos-row {
  margin: 8px 12px 14px; padding: 10px 12px;
  background: rgba(111,66,193,.05);
  border: 1px dashed rgba(111,66,193,.3);
  border-radius: var(--mk-radius);
}
.acuerdos-row-head {
  font-size: 11px; font-weight: 700;
  color: #6F42C1; margin-bottom: 8px; display: flex; align-items: center; gap: 6px;
}
.acuerdos-count {
  background: #6F42C1; color: #fff; font-size: 9px; padding: 1px 6px;
  border-radius: 8px; margin-left: auto; letter-spacing: .3px;
}
.acuerdos-chips { display: flex; flex-wrap: wrap; gap: 6px; }
.acuerdo-chip {
  display: flex; align-items: center; gap: 8px;
  background: #fff; border: 1px solid rgba(111,66,193,.25);
  border-radius: var(--mk-radius); padding: 6px 8px; min-width: 200px;
}
.acuerdo-chip .ac-ic {
  width: 26px; height: 26px; border-radius: 50%; flex-shrink: 0;
  background: rgba(111,66,193,.12); color: #6F42C1;
  display: flex; align-items: center; justify-content: center; font-size: 11px;
}
.ac-body { flex: 1; min-width: 0; }
.ac-name { font-size: 12px; font-weight: 600; color: var(--mk-text); line-height: 1.2; }
.ac-tipo { font-size: 10px; color: var(--mk-text-secondary); }
.ac-actions { display: flex; gap: 3px; }
.ac-btn {
  width: 24px; height: 24px; border-radius: 5px; border: 0;
  background: transparent; color: var(--mk-text-secondary); cursor: pointer;
  display: inline-flex; align-items: center; justify-content: center;
  font-size: 11px; text-decoration: none;
}
.ac-btn:hover { background: rgba(111,66,193,.10); color: #6F42C1; }

/* ── Toggle solo míos ── */
.solo-mios-toggle { display: inline-flex; align-items: center; gap: 6px; cursor: pointer; font-size: 11px; font-weight: 600; color: var(--mk-text-secondary); user-select: none; padding: 4px 10px; border-radius: 12px; background: var(--mk-bg); border: 1px solid #DEE2E6; }
.solo-mios-toggle.active { background: var(--mk-primary); color: #fff; border-color: var(--mk-primary); }
.solo-mios-toggle input { display: none; }

/* ── Cards compactas (próximos) ── */
.aviso-cards-grid { display: grid; gap: 8px; }
.aviso-card-compact {
  display: flex; align-items: center; gap: 10px;
  padding: 8px 10px; min-height: 0;
  background: #fff;
  border: 1px solid rgba(139,26,43,.16);
  border-radius: var(--mk-radius);
  box-shadow: 0 1px 3px rgba(0,0,0,.04);
}
.aviso-icon-sm {
  width: 28px; height: 28px; border-radius: 50%; flex-shrink: 0;
  display: flex; align-items: center; justify-content: center; font-size: 11px;
}
.aviso-body-sm { flex: 1; min-width: 0; }
.aviso-nombre-sm {
  font-size: 12px; font-weight: 600; color: var(--mk-text);
  line-height: 1.2; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.aviso-meta-sm {
  font-size: 10px; color: var(--mk-text-secondary);
  display: flex; gap: 6px; flex-wrap: wrap; align-items: center; margin-top: 2px;
}
.aviso-meta-sm .aviso-tipo { font-weight: 600; }
.aviso-meta-sm .aviso-prox { color: var(--mk-primary); font-weight: 700; }
.aviso-actions-sm { display: flex; gap: 4px; flex-shrink: 0; }
.aviso-btn-icon {
  width: 26px; height: 26px; border-radius: 6px; border: 0; cursor: pointer;
  display: inline-flex; align-items: center; justify-content: center;
  font-size: 11px; text-decoration: none;
}
.aviso-btn-icon.primary { background: var(--mk-primary); color: #fff; }
.aviso-btn-icon.primary:hover { background: var(--mk-primary-dark); }
.aviso-btn-icon.ghost { background: #fff; color: var(--mk-text-secondary); border: 1px solid #DEE2E6; }
.aviso-btn-icon.ghost:hover { background: var(--mk-bg); color: var(--mk-text); }

@media (max-width: 700px) {
  .aviso-cards-grid { grid-template-columns: 1fr !important; }
}
</style>
@endpush

@section('content')
<div x-data="citasApp({{ $citasJson }}, {{ $visitasJson }}, {{ $acuerdosJson }}, {{ $avisosJson }}, '{{ $hoy }}', {{ $anio }}, {{ $mes - 1 }}, '{{ route('ADS.Citas.index') }}', '{{ route('ADS.Visitas.salida', ['visita' => '__ID__']) }}', '{{ route('ADS.Citas.reprogramar', ['cita' => '__ID__']) }}', '{{ route('ADS.Citas.acuerdoCumplido', ['idLlamada' => '__ID__']) }}', '{{ addslashes($usuarioNombre ?? '') }}')"
     x-init="init()"
     @keydown.escape.window="modalNuevaCita = false; modalVisita = false">

  <div role="status" aria-live="polite" aria-atomic="true" class="sr-only" x-text="liveMsg"></div>

  <form x-ref="statusForm" method="POST" style="display:none">
    @csrf
    <input type="hidden" name="_method" value="PATCH">
    <input type="hidden" name="status" :value="statusFormValue">
    <input type="hidden" name="motivo" :value="statusFormMotivo">
  </form>

  <form x-ref="reprogramarForm" method="POST" style="display:none">
    @csrf
    <input type="hidden" name="_method" value="PATCH">
    <input type="hidden" name="fecha"       :value="reprogramarFecha">
    <input type="hidden" name="hora_inicio" :value="reprogramarHora">
    <input type="hidden" name="motivo"      :value="reprogramarMotivo">
  </form>

  {{-- ── Page Header ── --}}
  <div class="page-header">
    <div class="d-flex justify-content-end align-items-center flex-wrap gap-3">
      @canWrite
      <template x-if="activeTab === 'visitas'">
        <button class="btn btn-primary-mk" @click="modalVisita = true; visitaTab = 'informacion'" type="button"
          style="background:var(--cit-walkin);border-color:var(--cit-walkin);">
          <i class="fas fa-plus me-2"></i>Registrar llegada
        </button>
      </template>
      <template x-if="activeTab === 'citas'">
        <button class="btn btn-primary-mk" @click="!isPastDate && (modalNuevaCita = true)" type="button"
          :disabled="isPastDate"
          :title="isPastDate ? 'No se pueden agendar citas en fechas pasadas' : 'Agendar nueva cita'">
          <i class="fas fa-plus me-2"></i>Nueva cita
        </button>
      </template>
      @endcanWrite
    </div>
  </div>

  {{-- ── Form oculto para marcar acuerdo cumplido ── --}}
  <form x-ref="acuerdoForm" method="POST" style="display:none">
    @csrf
    <input type="hidden" name="_method" value="PATCH">
    <input type="hidden" name="tipo"     :value="acuerdoFormTipo">
    <input type="hidden" name="cumplido" :value="acuerdoFormCumplido">
  </form>

  {{-- ── KPI Cards (solo jefe de admisiones) ── --}}
  @if($esJefe ?? false)
  <div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
      <div class="kpi-card kp-primary animate-in">
        <div class="d-flex justify-content-between align-items-start mb-3">
          <div class="kpi-icon icon-primary"><i class="fas fa-calendar-check"></i></div>
          <span style="font-size:10px;font-weight:700;letter-spacing:.8px;color:var(--mk-text-secondary);">HOY</span>
        </div>
        <div class="kpi-value">{{ $kpis['hoy'] }}</div>
        <div class="kpi-label">Citas · {{ \Carbon\Carbon::today()->isoFormat('D MMM') }}</div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card kp-success animate-in animate-delay-1">
        <div class="d-flex justify-content-between align-items-start mb-3">
          <div class="kpi-icon icon-success"><i class="fas fa-check-circle"></i></div>
          <span style="font-size:10px;font-weight:700;letter-spacing:.8px;color:var(--mk-success);">ATENDIDAS</span>
        </div>
        <div class="kpi-value">{{ $kpis['atendidas'] }}<small style="font-size:13px;font-weight:500;color:var(--mk-text-secondary);">/{{ $kpis['hoy'] }}</small></div>
        <div class="kpi-label">Atendidas Hoy</div>
        <div style="font-size:11px;font-weight:600;color:var(--mk-text-secondary);margin-top:4px;">
          @if($kpis['hoy'] > 0){{ round($kpis['atendidas'] / $kpis['hoy'] * 100) }}% asistencia@else—@endif
        </div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card kp-warning animate-in animate-delay-2">
        <div class="d-flex justify-content-between align-items-start mb-3">
          <div class="kpi-icon icon-accent"><i class="fas fa-clock"></i></div>
          <span style="font-size:10px;font-weight:700;letter-spacing:.8px;color:var(--mk-accent-dark);">SEMANA</span>
        </div>
        <div class="kpi-value">{{ $kpis['pendientes'] }}</div>
        <div class="kpi-label">Pendientes Esta Semana</div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="kpi-card animate-in animate-delay-3">
        <div class="d-flex justify-content-between align-items-start mb-3">
          <div class="kpi-icon icon-accent"><i class="fas fa-chart-pie"></i></div>
          <span style="font-size:10px;font-weight:700;letter-spacing:.8px;color:var(--mk-accent-dark);">ESTIM.</span>
        </div>
        <div class="kpi-value">{{ $kpis['ocupacion'] }}<small style="font-size:16px;font-weight:500;color:var(--mk-text-secondary);">%</small></div>
        <div class="kpi-label">Ocupación del Día</div>
      </div>
    </div>
  </div>
  @endif

  {{-- ── Avisos: solo acuerdos próximos (vencidos = vista del jefe) ── --}}
  <template x-if="avisosFiltrados(avisos.proximos).length > 0">
    <div class="avisos-panel" :class="{ 'collapsed': !avisosOpen }">
      <div class="avisos-head">
        <div class="avisos-title" @click="avisosOpen = !avisosOpen" style="cursor:pointer">
          <i class="fas fa-bell" style="color:var(--mk-primary);"></i>
          <span>Avisos de seguimiento</span>
          <span class="avisos-count"
            x-text="avisosFiltrados(avisos.proximos).length + ' aviso' + (avisosFiltrados(avisos.proximos).length !== 1 ? 's' : '')"
            style="background:var(--mk-primary);color:#fff"></span>
        </div>
        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
          @if($esJefe ?? false)
          <a href="{{ route('ADS.AvisosPasados.index') }}" class="aviso-btn ghost" style="font-size:11px;padding:5px 11px;text-decoration:none">
            <i class="fas fa-history"></i> Ver avisos pasados
          </a>
          @endif
          <label class="solo-mios-toggle" :class="{ active: soloMisAvisos }" x-show="usuarioNombre">
            <input type="checkbox" x-model="soloMisAvisos">
            <i class="fas fa-user" style="font-size:9px"></i> Solo míos
          </label>
          <i class="fas" :class="avisosOpen ? 'fa-chevron-up' : 'fa-chevron-down'"
             style="color:var(--mk-text-secondary);cursor:pointer"
             @click="avisosOpen = !avisosOpen"></i>
        </div>
      </div>
      <div class="avisos-body" x-show="avisosOpen" x-transition style="display:none">
        <div class="avisos-col-head" style="color:var(--mk-primary)">
          <i class="fas fa-clock"></i> Próximos 4 días
        </div>
        <div class="aviso-cards-grid"
             :style="cardsGridStyle(avisosFiltrados(avisos.proximos).length)">
          <template x-for="a in avisosFiltrados(avisos.proximos)" :key="a.id_llamada + '-' + a.tipo">
            <div class="aviso-card-compact proximo">
              <div class="aviso-icon-sm" style="background:rgba(139,26,43,.10);color:var(--mk-primary)">
                <i class="fas" :class="'fa-' + a.icon"></i>
              </div>
              <div class="aviso-body-sm">
                <div class="aviso-nombre-sm" x-text="a.nombre"></div>
                <div class="aviso-meta-sm">
                  <span class="aviso-tipo" x-text="a.tipoLabel"></span>
                  <span class="aviso-prox" x-text="a.diasRestantes === 0 ? 'hoy' : (a.diasRestantes === 1 ? 'mañana' : 'en ' + a.diasRestantes + ' d')"></span>
                </div>
              </div>
              <div class="aviso-actions-sm">
                <button type="button" class="aviso-btn-icon primary" aria-label="Marcar cumplido" @click="marcarCumplido(a, true)">
                  <i class="fas fa-check"></i>
                </button>
                <a class="aviso-btn-icon ghost" aria-label="Ver registro" :href="rutaEditar(a.id_llamada)">
                  <i class="fas fa-eye"></i>
                </a>
              </div>
            </div>
          </template>
        </div>
      </div>
    </div>
  </template>

  {{-- ── Main grid ── --}}
  <div class="cal-grid" :class="{ 'has-detail': citaSeleccionada && activeTab === 'citas' }">

    {{-- ── Mini Calendar ── --}}
    <div class="content-card">
      <div class="card-header-custom">
        <h5><i class="fas fa-calendar me-2" style="color:var(--mk-primary);"></i>Calendario mensual</h5>
      </div>
      <div class="card-body">
        <div class="mini-cal-head">
          <div class="mini-cal-title">
            <span x-text="MONTHS[curMonth]"></span>&nbsp;<span x-text="curYear"></span>
            <small>Vista mensual</small>
          </div>
          <div class="mini-nav">
            <button class="nav-btn" @click="navMes(-1)" type="button"><i class="fas fa-chevron-left" style="font-size:10px;"></i></button>
            <button class="nav-btn" @click="navMes(1)" type="button"><i class="fas fa-chevron-right" style="font-size:10px;"></i></button>
          </div>
        </div>

        <div class="mini-cal-dows">
          <template x-for="d in DOWS"><div class="mini-cal-dow" x-text="d"></div></template>
        </div>
        <div class="mini-cal-days" role="grid" :aria-label="MONTHS[curMonth] + ' ' + curYear">
          <template x-for="cell in calCells()">
            <div class="mini-cal-day"
              role="button"
              :tabindex="cell.other ? '-1' : '0'"
              :class="{ 'other': cell.other, 'today': cell.dateStr === hoy, 'selected': cell.dateStr === selectedDate, 'past': cell.past }"
              :aria-label="labelFecha(cell)"
              :aria-current="cell.dateStr === hoy ? 'date' : null"
              :aria-pressed="cell.dateStr === selectedDate"
              @click="seleccionarFecha(cell.dateStr)"
              @keydown.enter.prevent="seleccionarFecha(cell.dateStr)"
              @keydown.space.prevent="seleccionarFecha(cell.dateStr)">
              <span x-text="cell.d" aria-hidden="true"></span>
              <div class="dot-row" aria-hidden="true">
                <template x-for="s in cell.dots"><span class="dot" :class="'d-' + s"></span></template>
              </div>
            </div>
          </template>
        </div>

        <div class="legend">
          <div class="legend-item"><span class="bullet" style="background:var(--mk-primary)"></span>Agendada</div>
          <div class="legend-item"><span class="bullet" style="background:#0d6efd"></span>Confirmada</div>
          <div class="legend-item"><span class="bullet" style="background:var(--cit-success)"></span>Terminada</div>
          <div class="legend-item"><span class="bullet" style="background:var(--cit-danger)"></span>Cancelada</div>
          <div class="legend-item"><span class="bullet" style="background:var(--cit-warning)"></span>Reprog.</div>
          <div class="legend-item"><span class="bullet" style="background:var(--mk-text-light)"></span>No asistió</div>
          <div class="legend-item"><span class="bullet" style="background:#6F42C1"></span>Acuerdo</div>
        </div>
      </div>

      <div class="workload">
        <div class="workload-title">
          <span>Carga semanal</span>
          <span style="color:var(--mk-primary);font-weight:700" x-text="'Sem. ' + semanaNum()"></span>
        </div>
        <div class="workload-bars">
          <template x-for="(bar, i) in weekBars()">
            <div class="workload-bar" :class="{ 'active': bar.dateStr === selectedDate }"
              role="button"
              tabindex="0"
              :aria-label="'Día ' + bar.day + ', ' + bar.count + ' cita' + (bar.count !== 1 ? 's' : '')"
              :aria-pressed="bar.dateStr === selectedDate"
              :style="'height: ' + bar.pct + '%'"
              @click="seleccionarFecha(bar.dateStr)"
              @keydown.enter.prevent="seleccionarFecha(bar.dateStr)"
              @keydown.space.prevent="seleccionarFecha(bar.dateStr)"></div>
          </template>
        </div>
        <div class="workload-labels">
          <template x-for="(bar, i) in weekBars()">
            <div class="workload-label">
              <span x-text="DOWS[i]"></span>
              <span x-text="bar.day" :style="bar.dateStr === selectedDate ? 'color:var(--mk-primary)' : ''"></span>
            </div>
          </template>
        </div>
      </div>
    </div>

    {{-- ── Tab switcher + main content ── --}}
    <div>

    {{-- Tab bar --}}
    <div class="section-tabs">
      <button class="section-tab tab-citas" :class="{ active: activeTab === 'citas' }"
        @click="activeTab = 'citas'" type="button">
        <i class="fas fa-calendar-check tab-icon"></i>
        Agenda
        <span class="tab-badge" x-text="citasDelDia.length"></span>
      </button>
      <button class="section-tab tab-visitas" :class="{ active: activeTab === 'visitas' }"
        @click="activeTab = 'visitas'; citaSeleccionada && (selectedId = null)" type="button">
        <i class="fas fa-walking tab-icon"></i>
        Llegadas sin cita
        <span class="tab-badge" x-text="visitasDelDia.length"></span>
      </button>
    </div>

    {{-- ── Tab: Citas (timeline) ── --}}
    <div x-show="activeTab === 'citas'" style="display:none">
    <div class="content-card">
      <div class="timeline-head">
        <div class="d-flex align-items-center gap-3">
          <div class="tl-date-num" x-text="selectedDay()"></div>
          <div>
            <div class="tl-weekday" x-text="selectedWeekday()"></div>
            <div class="tl-month" x-text="MONTHS[parseInt(selectedDate.split('-')[1]) - 1] + ' ' + selectedDate.split('-')[0]"></div>
            <div class="tl-meta">
              <span class="meta-pill busy">
                <i class="fas fa-calendar-alt" style="font-size:10px;"></i>
                <span x-text="citasDelDia.length + ' citas'"></span>
              </span>
              <span class="meta-pill">
                <i class="fas fa-clock" style="font-size:10px;"></i>
                <span x-text="agendaMinutos() + ' min'"></span>
              </span>
              <span class="meta-pill">
                <i class="fas fa-hourglass-half" style="font-size:10px;"></i>
                <span x-text="citasPendientesHoy() + ' pendientes'"></span>
              </span>
            </div>
          </div>
        </div>
        <div class="view-switcher">
          <button class="view-btn active" type="button">Día</button>
          <button class="view-btn" type="button" disabled title="Próximamente" style="opacity:.4;cursor:not-allowed">Semana</button>
          <button class="view-btn" type="button" disabled title="Próximamente" style="opacity:.4;cursor:not-allowed">Mes</button>
        </div>
      </div>

      <div class="timeline-body">

        {{-- Acuerdos del día (sin hora) --}}
        <template x-if="acuerdosDelDia(selectedDate).length > 0">
          <div class="acuerdos-row">
            <div class="acuerdos-row-head">
              <i class="fas fa-handshake"></i>
              Acuerdos del día
              <span class="acuerdos-count" x-text="acuerdosDelDia(selectedDate).length"></span>
            </div>
            <div class="acuerdos-chips">
              <template x-for="a in acuerdosDelDia(selectedDate)" :key="a.id_llamada + '-' + a.tipo">
                <div class="acuerdo-chip" :class="'ac-' + a.tipo">
                  <span class="ac-ic"><i class="fas" :class="'fa-' + a.icon"></i></span>
                  <div class="ac-body">
                    <div class="ac-name" x-text="a.nombre"></div>
                    <div class="ac-tipo" x-text="a.tipoLabel"></div>
                  </div>
                  <div class="ac-actions">
                    <button type="button" class="ac-btn" aria-label="Marcar cumplido" @click="marcarCumplido(a, true)">
                      <i class="fas fa-check"></i>
                    </button>
                    <a class="ac-btn" aria-label="Ver registro" :href="rutaEditar(a.id_llamada)">
                      <i class="fas fa-eye"></i>
                    </a>
                  </div>
                </div>
              </template>
            </div>
          </div>
        </template>

        <template x-if="citasDelDia.length === 0 && acuerdosDelDia(selectedDate).length === 0">
          <div class="tl-empty">
            <i class="fas fa-calendar-times"></i>
            <h4>Sin citas agendadas</h4>
            <p style="font-size:12px;">No hay citas programadas para este día.</p>
          </div>
        </template>

        <template x-if="citasDelDia.length > 0">
          <div style="position:relative">

            {{-- Línea de hora actual --}}
            <div class="now-line"
                 x-show="selectedDate === hoy && nowTopPx >= 0"
                 style="display:none"
                 :style="'top: ' + nowTopPx + 'px'"></div>

            {{-- Cuadrícula de horas --}}
            <template x-for="h in HOURS">
              <div class="tl-row">
                <div class="tl-hour"><span x-text="fmt12h(h)"></span></div>
                <div class="tl-slot" :class="{ 'empty': !horaOcupada(h) }"
                     @click="!horaOcupada(h) && !isPastDate && abrirModalEnHora(h)">
                  <div class="add-ghost">
                    <i class="fas fa-plus" style="font-size:10px;"></i>Agendar en este horario
                  </div>
                </div>
              </div>
            </template>

            {{-- Citas superpuestas: ocupan visualmente 2 horas --}}
            <template x-for="c in citasDelDia">
              <div class="appt"
                   :class="['st-' + c.status, selectedId === c.id ? 'selected' : '']"
                   :style="'position:absolute; top:' + apptTopPx(c) + 'px; height:108px; left:70px; right:12px; z-index:5;'"
                   @click.stop="seleccionarCita(c.id)">
                <div class="appt-avatar" x-text="initials(c.paciente)"></div>
                <div class="appt-main">
                  <div class="appt-top">
                    <span class="appt-time" x-text="fmt12(c.start) + ' — ' + fmt12(c.end)"></span>
                    <span class="appt-dur">· 2 hrs</span>
                    <span class="appt-badge" :class="'b-' + c.status" x-text="STATUS_LABELS[c.status]"></span>
                  </div>
                  <div class="appt-patient" x-text="c.paciente"></div>
                  <div class="appt-meta">
                    <span x-show="c.profesional && c.profesional !== 'Sin asignar'">
                      <i class="fas fa-user me-1"></i><span x-text="c.profesional"></span>
                    </span>
                    <span x-show="c.tipo && c.tipo.length > 0">
                      <i class="fas fa-tag me-1"></i>
                      <span x-text="tiposLabel(c.tipo)"></span>
                    </span>
                  </div>
                </div>
              </div>
            </template>

          </div>
        </template>
      </div>
    </div>
    </div>{{-- /tab: citas --}}

    {{-- ── Tab: Visitas sin cita ── --}}
    <div x-show="activeTab === 'visitas'" style="display:none">
    <div class="content-card">
      <div class="timeline-head" style="padding:14px 20px;">
        <div class="d-flex align-items-center gap-3">
          <div class="tl-date-num" style="color:var(--cit-walkin)" x-text="selectedDay()"></div>
          <div>
            <div class="tl-weekday" x-text="selectedWeekday()"></div>
            <div class="tl-month" x-text="MONTHS[parseInt(selectedDate.split('-')[1]) - 1] + ' ' + selectedDate.split('-')[0]"></div>
            <div class="tl-meta" style="margin-top:6px">
              <span class="meta-pill" style="background:var(--cit-walkin-light);color:var(--cit-walkin)">
                <i class="fas fa-walking" style="font-size:10px;"></i>
                <span x-text="visitasDelDia.length + ' llegada' + (visitasDelDia.length !== 1 ? 's' : '')"></span>
              </span>
              <span class="meta-pill">
                <i class="fas fa-user-plus" style="font-size:10px;"></i>
                <span x-text="visitasDelDia.filter(v=>v.tipo==='informacion').length + ' información'"></span>
              </span>
              <span class="meta-pill">
                <i class="fas fa-graduation-cap" style="font-size:10px;"></i>
                <span x-text="visitasDelDia.filter(v=>v.tipo==='educativa').length + ' educativas'"></span>
              </span>
            </div>
          </div>
        </div>
        @canWrite
        <button class="btn btn-sm" style="background:var(--cit-walkin);color:#fff;font-size:12px;font-weight:600;"
          @click="modalVisita = true; visitaTab = 'informacion'" type="button">
          <i class="fas fa-plus me-1"></i>Registrar llegada
        </button>
        @endcanWrite
      </div>

      <div style="padding:0 0 8px">
        <div class="visitas-tabs" style="padding:0 20px">
          <button class="visita-tab" :class="{ active: visitaVista === 'todas' }" @click="visitaVista = 'todas'" type="button">
            Todas (<span x-text="visitasDelDia.length"></span>)
          </button>
          <button class="visita-tab" :class="{ active: visitaVista === 'informacion' }" @click="visitaVista = 'informacion'" type="button">
            <i class="fas fa-user-plus me-1"></i>Información (<span x-text="visitasDelDia.filter(v=>v.tipo==='informacion').length"></span>)
          </button>
          <button class="visita-tab" :class="{ active: visitaVista === 'educativa' }" @click="visitaVista = 'educativa'" type="button">
            <i class="fas fa-graduation-cap me-1"></i>Educativas (<span x-text="visitasDelDia.filter(v=>v.tipo==='educativa').length"></span>)
          </button>
        </div>
      </div>

      <div class="timeline-body" style="padding:10px 20px 16px">
        <template x-if="visitasFiltradas.length === 0">
          <div class="tl-empty">
            <i class="fas fa-door-open" style="font-size:36px;color:var(--cit-walkin);opacity:.4;"></i>
            <h4>Sin llegadas registradas</h4>
            <p style="font-size:12px;">No hay visitas sin cita para este día.</p>
            @canWrite
            <button class="btn btn-sm" style="background:var(--cit-walkin);color:#fff;font-size:12px;font-weight:600;margin-top:8px;"
              @click="modalVisita = true; visitaTab = 'informacion'" type="button">
              <i class="fas fa-plus me-1"></i>Registrar primera llegada
            </button>
            @endcanWrite
          </div>
        </template>

        <template x-for="v in visitasFiltradas">
          <div class="visita-row">
            <div class="visita-icon" :class="v.tipo === 'educativa' ? 'vi-educativa' : 'vi-info'">
              <i class="fas" :class="v.tipo === 'educativa' ? 'fa-graduation-cap' : 'fa-user-plus'"></i>
            </div>
            <div class="visita-body">
              <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:2px">
                <div class="visita-nombre" x-text="v.tipo === 'educativa' ? v.institucion : v.nombre"></div>
                <span class="visita-tipo-badge" :class="v.tipo === 'educativa' ? 'vtb-educativa' : 'vtb-info'"
                  x-text="v.tipo === 'educativa' ? 'Educativa' : 'Información'"></span>
              </div>
              <div class="visita-meta">
                <span class="visita-hora">
                  <i class="fas fa-sign-in-alt me-1"></i>
                  <span x-text="fmt12(v.horaLlegada)"></span>
                  <template x-if="v.horaSalida">
                    <span x-text="' → ' + fmt12(v.horaSalida)"></span>
                  </template>
                </span>
                <span x-show="v.tipo === 'informacion' && v.telefonoAspirante">
                  <i class="fas fa-phone me-1"></i><span x-text="v.telefonoAspirante"></span>
                </span>
                <span x-show="v.tipo === 'educativa'">
                  <i class="fas fa-users me-1"></i><span x-text="v.numVisitantes + ' visitantes'"></span>
                </span>
                <span x-show="v.tipo === 'educativa' && v.nombreResponsable" style="color:var(--mk-text);">
                  Resp: <strong x-text="v.nombreResponsable"></strong>
                </span>
                <span x-show="v.motivo" style="font-style:italic;" x-text="v.motivo"></span>
                <span style="color:var(--mk-text-light);">
                  Registró: <span x-text="v.registradoPor"></span>
                </span>
              </div>
              <div x-show="v.notas" style="font-size:11px;color:var(--mk-text-secondary);margin-top:3px;font-style:italic;" x-text="v.notas"></div>
            </div>
            <div class="visita-actions">
              <template x-if="!v.horaSalida">
                <button type="button" class="salida-btn" @click="registrarSalida(v.id)">
                  <i class="fas fa-sign-out-alt me-1"></i>Registrar salida
                </button>
              </template>
              <template x-if="v.horaSalida">
                <span class="salida-badge"><i class="fas fa-check me-1"></i>Salió</span>
              </template>
            </div>
          </div>
        </template>
      </div>
    </div>
    </div>{{-- /tab: visitas --}}

    </div>{{-- /tab container --}}

    {{-- ── Detail Drawer ── --}}
    <div class="detail-rail" x-show="citaSeleccionada && activeTab === 'citas'" style="display:none">
      <template x-if="citaSeleccionada">
        <div class="content-card" style="overflow:hidden">

          {{-- Hero --}}
          <div class="detail-hero">
            <div class="detail-hero-row">
              <div class="detail-hero-avatar" x-text="initials(citaSeleccionada.paciente)"></div>
              <div>
                <div class="detail-hero-name" x-text="citaSeleccionada.paciente"></div>
                <div class="detail-hero-id" x-text="citaSeleccionada.aspiranteId ? 'Aspirante · ' + citaSeleccionada.aspiranteId.substring(0,8).toUpperCase() : 'Sin expediente'"></div>
              </div>
            </div>
            <div class="detail-hero-when">
              <div>
                <div class="detail-hero-time">
                  <span x-text="fmt12(citaSeleccionada.start)"></span>
                  <small x-text="'2 hrs · termina ' + fmt12(citaSeleccionada.end)"></small>
                </div>
              </div>
              <div class="detail-hero-badge" x-text="STATUS_LABELS[citaSeleccionada.status]"></div>
            </div>
          </div>

          {{-- Detail fields --}}
          <div class="detail-body">
            <div class="detail-field">
              <div class="detail-field-label">Tipo(s)</div>
              <div class="detail-field-value">
                <div class="tipo-tags">
                  <template x-for="t in (citaSeleccionada.tipo || [])">
                    <span class="tipo-tag" x-text="TIPO_LABELS[t] || t"></span>
                  </template>
                  <span x-show="!citaSeleccionada.tipo || citaSeleccionada.tipo.length === 0" style="color:var(--mk-text-secondary);font-size:12px;">—</span>
                </div>
              </div>
            </div>
            <div class="detail-field" x-show="citaSeleccionada.telefonoAspirante">
              <div class="detail-field-label">Tel. Aspirante</div>
              <div class="detail-field-value">
                <a :href="'tel:' + citaSeleccionada.telefonoAspirante" x-text="citaSeleccionada.telefonoAspirante"
                   style="color:var(--mk-primary);text-decoration:none;font-weight:600;"></a>
              </div>
            </div>
            <div class="detail-field" x-show="citaSeleccionada.telefonoAval">
              <div class="detail-field-label">Tel. Aval</div>
              <div class="detail-field-value">
                <a :href="'tel:' + citaSeleccionada.telefonoAval" x-text="citaSeleccionada.telefonoAval"
                   style="color:var(--mk-primary);text-decoration:none;font-weight:600;"></a>
              </div>
            </div>
            <div class="detail-field" x-show="citaSeleccionada.profesional && citaSeleccionada.profesional !== 'Sin asignar'">
              <div class="detail-field-label">Profesional</div>
              <div class="detail-field-value" x-text="citaSeleccionada.profesional"></div>
            </div>
          </div>

          {{-- Actions --}}
          @canWrite
          <div class="detail-actions">

            {{-- Locked: past date OR terminal state --}}
            <template x-if="citaSeleccionada.fecha < hoy || ['terminada','cancelada','noasistio'].includes(citaSeleccionada.status)">
              <div style="grid-column:1/-1;display:flex;align-items:center;gap:8px;padding:10px 12px;background:rgba(0,0,0,.04);border-radius:var(--mk-radius);color:var(--mk-text-secondary);font-size:12px;font-weight:600;">
                <i class="fas fa-lock" style="color:var(--mk-text-light);font-size:14px;"></i>
                <span x-text="['terminada','cancelada','noasistio'].includes(citaSeleccionada.status) ? 'Estado final — sin acciones disponibles' : 'Cita en fecha pasada — solo lectura'"></span>
              </div>
            </template>

            {{-- AGENDADA --}}
            <template x-if="citaSeleccionada.fecha >= hoy && citaSeleccionada.status === 'agendada'">
              <div style="display:contents">
                <button class="btn btn-primary-mk" type="button" @click="submitStatus(6)">
                  <i class="fas fa-calendar-check me-1"></i>Confirmar cita
                </button>
                <button class="btn btn-outline-mk" type="button"
                        @click="reprogramarPanel = !reprogramarPanel; motivoPanel = false; reprogramarFecha = citaSeleccionada.fecha; reprogramarHora = citaSeleccionada.start">
                  <i class="fas fa-calendar-alt me-1"></i>Reagendar
                </button>
                <button class="btn btn-outline-secondary wide" type="button" @click="abrirMotivoPanel(3)">
                  <i class="fas fa-times me-1"></i>Cancelar cita
                </button>
              </div>
            </template>

            {{-- CONFIRMADA --}}
            <template x-if="citaSeleccionada.fecha >= hoy && citaSeleccionada.status === 'confirmada'">
              <div style="display:contents">
                <button class="btn btn-primary-mk" type="button"
                        @click="puedoMarcarAsistida() && submitStatus(2)"
                        :disabled="!puedoMarcarAsistida()"
                        :style="!puedoMarcarAsistida() ? 'opacity:.45;cursor:not-allowed;' : ''">
                  <i class="fas fa-check me-1"></i>
                  <span x-text="puedoMarcarAsistida() ? 'Marcar atendida' : 'Aún no llega la hora'"></span>
                </button>
                <button class="btn btn-outline-mk" type="button" @click="abrirMotivoPanel(5)">
                  <i class="fas fa-user-times me-1"></i>No asistió
                </button>
                <button class="btn btn-outline-secondary wide" type="button" @click="abrirMotivoPanel(3)">
                  <i class="fas fa-times me-1"></i>Cancelar cita
                </button>
              </div>
            </template>

            {{-- REPROGRAMADA --}}
            <template x-if="citaSeleccionada.fecha >= hoy && citaSeleccionada.status === 'reprogramada'">
              <div style="display:contents">
                <button class="btn btn-primary-mk wide" type="button" @click="submitStatus(6)">
                  <i class="fas fa-calendar-check me-1"></i>Confirmar nueva fecha
                </button>
                <button class="btn btn-outline-secondary wide" type="button" @click="abrirMotivoPanel(3)">
                  <i class="fas fa-times me-1"></i>Cancelar cita
                </button>
              </div>
            </template>

            {{-- Panel inline: motivo requerido (cancelar / no asistió) --}}
            <template x-if="motivoPanel && citaSeleccionada.fecha >= hoy">
              <div style="grid-column:1/-1;background:#fff;border:1px solid rgba(182,54,74,.25);
                          border-radius:10px;padding:14px;margin-top:4px;">
                <div style="font-size:13px;font-weight:700;margin-bottom:10px;"
                     :style="motivoPanelTarget === 3 ? 'color:var(--cit-danger)' : 'color:var(--mk-text-secondary)'">
                  <i class="fas me-2" :class="motivoPanelTarget === 3 ? 'fa-times-circle' : 'fa-user-times'"></i>
                  <span x-text="motivoPanelTarget === 3 ? 'Motivo de cancelación' : 'Motivo — no asistió'"></span>
                </div>
                <textarea x-model="motivoPanelTexto" rows="2"
                          class="form-control"
                          :placeholder="motivoPanelTarget === 3 ? 'Ej: El familiar decidió no proceder por ahora…' : 'Ej: No se presentó, se intentó contactar sin respuesta…'"
                          style="font-size:13px;margin-bottom:10px;resize:none;"></textarea>
                <div x-show="motivoPanelError" style="font-size:11px;color:var(--cit-danger);margin-bottom:8px;">
                  <i class="fas fa-exclamation-circle me-1"></i>El motivo es obligatorio.
                </div>
                <div class="d-flex gap-2">
                  <button type="button" class="btn btn-sm"
                          :style="motivoPanelTarget === 3 ? 'background:var(--cit-danger);color:#fff;' : 'background:var(--mk-text-secondary);color:#fff;'"
                          style="font-size:12px;font-weight:600;"
                          @click="confirmarMotivoPanel()">
                    <i class="fas fa-check me-1"></i>Confirmar
                  </button>
                  <button type="button" class="btn btn-outline-secondary btn-sm" style="font-size:12px;"
                          @click="motivoPanel = false; motivoPanelTexto = ''; motivoPanelError = false;">
                    Cancelar
                  </button>
                </div>
              </div>
            </template>

            {{-- Panel de reagendar (inline) --}}
            <template x-if="reprogramarPanel && citaSeleccionada.fecha >= hoy && ['agendada','confirmada','reprogramada'].includes(citaSeleccionada.status)">
              <div style="grid-column:1/-1;background:#fff;border:1px solid rgba(139,26,43,.2);
                          border-radius:10px;padding:16px;margin-top:4px;">
                <div style="font-size:13px;font-weight:700;color:var(--mk-primary);margin-bottom:12px;">
                  <i class="fas fa-calendar-alt me-2"></i>Nueva fecha y hora
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:10px;">
                  <div>
                    <label style="font-size:11px;font-weight:700;color:var(--mk-text-secondary);
                                  letter-spacing:.5px;text-transform:uppercase;display:block;margin-bottom:4px;">
                      Fecha
                    </label>
                    <input type="date" x-model="reprogramarFecha"
                           :min="hoy"
                           class="form-control" style="font-size:13px;">
                  </div>
                  <div>
                    <label style="font-size:11px;font-weight:700;color:var(--mk-text-secondary);
                                  letter-spacing:.5px;text-transform:uppercase;display:block;margin-bottom:4px;">
                      Hora
                    </label>
                    <input type="time" x-model="reprogramarHora"
                           class="form-control" style="font-size:13px;">
                  </div>
                </div>
                <div style="margin-bottom:10px;">
                  <label style="font-size:11px;font-weight:700;color:var(--mk-text-secondary);
                                letter-spacing:.5px;text-transform:uppercase;display:block;margin-bottom:4px;">
                    Motivo (opcional)
                  </label>
                  <textarea x-model="reprogramarMotivo" rows="1" class="form-control"
                            placeholder="Ej: Solicitud del familiar, conflicto de horario…"
                            style="font-size:13px;resize:none;"></textarea>
                </div>
                <div class="d-flex gap-2">
                  <button type="button" class="btn btn-primary-mk"
                          style="font-size:12px;"
                          :disabled="!reprogramarFecha || !reprogramarHora"
                          @click="submitReprogramar()">
                    <i class="fas fa-check me-1"></i>Confirmar reagendamiento
                  </button>
                  <button type="button" class="btn btn-outline-secondary"
                          style="font-size:12px;"
                          @click="reprogramarPanel = false; reprogramarMotivo = '';">
                    Cancelar
                  </button>
                </div>
              </div>
            </template>

          </div>
          @endcanWrite

          {{-- Bitácora --}}
          <div class="bitacora-section">
            <div class="bitacora-title">
              <i class="fas fa-history" style="font-size:10px;"></i>
              Historial de acciones
              <span style="margin-left:auto;font-weight:500;font-size:10px;letter-spacing:0;text-transform:none;color:var(--mk-text-secondary);"
                    x-text="(citaSeleccionada.bitacora || []).length + ' registro' + ((citaSeleccionada.bitacora||[]).length !== 1 ? 's' : '')"></span>
            </div>

            {{-- Sin registros --}}
            <div x-show="!citaSeleccionada.bitacora || citaSeleccionada.bitacora.length === 0"
                 style="font-size:12px;color:var(--mk-text-secondary);padding:8px 0;font-style:italic;">
              Sin actividad registrada
            </div>

            <div class="bitacora-list">
              <template x-for="(entrada, idx) in (citaSeleccionada.bitacora || [])">
                <div class="bitacora-item">
                  <div class="bitacora-dot" :class="'dot-' + entrada.accion">
                    <i class="fas" :class="ACCION_ICONS[entrada.accion] || 'fa-circle'" style="font-size:8px;"></i>
                  </div>
                  <div class="bitacora-info">
                    <div class="bitacora-accion" x-text="ACCION_LABELS[entrada.accion] || entrada.accion"></div>
                    <div class="bitacora-meta">
                      <i class="fas fa-user" style="font-size:9px;margin-right:3px;"></i>
                      <span x-text="entrada.usuario || 'Usuario desconocido'"></span>
                      &nbsp;·&nbsp;
                      <i class="fas fa-clock" style="font-size:9px;margin-right:3px;"></i>
                      <span x-text="entrada.fecha + ' ' + entrada.hora"></span>
                    </div>
                    <div x-show="entrada.notas" style="font-size:11px;color:var(--mk-text-secondary);margin-top:3px;font-style:italic;" x-text="entrada.notas"></div>
                  </div>
                </div>
              </template>
            </div>
          </div>

        </div>
      </template>
    </div>

  </div>{{-- /cal-grid --}}

  {{-- ── Modal: Nueva Cita ── --}}
  @canWrite
  <div x-show="modalNuevaCita"
       x-transition:enter="transition ease-out duration-200"
       x-transition:enter-start="opacity-0"
       x-transition:enter-end="opacity-100"
       x-transition:leave="transition ease-in duration-150"
       x-transition:leave-start="opacity-100"
       x-transition:leave-end="opacity-0"
       style="display:none;background:rgba(0,0,0,.45);z-index:1055;position:fixed;inset:0;overflow-y:auto"
       @click.self="modalNuevaCita = false; nuevaCita = { nombre: '', idAspirante: null, etapa: 0, hora: '09:00', tipos: [], telefonoAspirante: '', telefonoAval: '' }"
       x-init="$watch('modalNuevaCita', v => { if (!v) nuevaCita = { nombre: '', idAspirante: null, etapa: 0, hora: '09:00', tipos: [], telefonoAspirante: '', telefonoAval: '' }; tipoError = false; horaError = false; })">
    <div class="modal-dialog modal-dialog-centered" style="max-width:540px"
         role="dialog" aria-modal="true" aria-labelledby="modal-nueva-cita-title"
         x-trap="modalNuevaCita">
      <div class="modal-content" style="border-radius:var(--mk-radius-lg);overflow:hidden;border:0;background:#fff">
        <div style="background:linear-gradient(135deg,var(--mk-primary-dark),var(--mk-primary));padding:18px 20px;color:#fff">
          <div class="d-flex align-items-center justify-content-between">
            <h5 id="modal-nueva-cita-title" style="font-weight:700;font-size:17px;margin:0">
              <i class="fas fa-calendar-plus me-2"></i>Nueva Cita
            </h5>
            <button @click="modalNuevaCita = false" type="button" aria-label="Cerrar"
              style="background:rgba(255,255,255,.2);border:0;color:#fff;width:30px;height:30px;border-radius:50%;cursor:pointer;font-size:16px;display:flex;align-items:center;justify-content:center">&times;</button>
          </div>
          <p style="font-size:12px;opacity:.8;margin:4px 0 0">
            Agenda para el <span x-text="selectedDate"></span>
            &nbsp;·&nbsp;La cita tendrá una duración de <strong>2 horas</strong>
          </p>
        </div>

        <form action="{{ route('ADS.Citas.store') }}" method="POST" @submit="validarForm($event)">
          @csrf
          <input type="hidden" name="fecha_hora" :value="selectedDate">
          <input type="hidden" name="hora_inicio" :value="nuevaCita.hora">
          <input type="hidden" name="nombre_de" :value="nuevaCita.nombre">
          <input type="hidden" name="id_aspirante" :value="nuevaCita.idAspirante">

          <div class="mk-form" style="padding:20px;display:flex;flex-direction:column;gap:16px">

            {{-- Búsqueda de aspirante --}}
            <div x-data="aspiranteBuscador('{{ route('ADS.Admisiones.buscar') }}')"
                 style="position:relative;"
                 @aspirante-seleccionado.window="
                   nuevaCita.nombre            = $event.detail.nombre;
                   nuevaCita.idAspirante       = $event.detail.id_aspirante;
                   nuevaCita.etapa             = $event.detail.etapa;
                   nuevaCita.telefonoAspirante = $event.detail.telefono || '';
                   nuevaCita.telefonoAval      = $event.detail.telefonoAval || '';
                   const _etapa = $event.detail.etapa || 0;
                   const _next = TIPOS_OPCIONES.find(t => !_etapa || t.etapa > _etapa);
                   nuevaCita.tipos = $event.detail.id_aspirante && _next ? [_next.val] : []">
              <label class="form-label">
                Aspirante <span style="color:var(--mk-primary)">*</span>
              </label>

              {{-- Campo de búsqueda --}}
              <div style="position:relative;">
                <input type="text"
                       class="form-control"
                       placeholder="Escribe el nombre para buscar…"
                       x-model="query"
                       @input.debounce.300ms="buscar()"
                       @focus="buscar()"
                       @keydown.arrow-down.prevent="moverActivo(1)"
                       @keydown.arrow-up.prevent="moverActivo(-1)"
                       @keydown.enter.prevent="sugerencias.length ? seleccionarActivo() : null"
                       @keydown.escape="cerrarSugerencias()"
                       autocomplete="off"
                       role="combobox"
                       :aria-expanded="sugerencias.length > 0 && !seleccionado"
                       aria-autocomplete="list"
                       aria-haspopup="listbox"
                       :aria-activedescendant="activoIdx >= 0 ? 'asp-opt-' + activoIdx : null"
                       aria-controls="asp-listbox"
                       :value="seleccionado ? seleccionado.nombre : query">
                <span x-show="buscando" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);color:var(--mk-text-light);">
                  <i class="fas fa-spinner fa-spin" style="font-size:12px;"></i>
                </span>
                <button x-show="seleccionado" type="button"
                        @click="limpiar()"
                        style="position:absolute;right:8px;top:50%;transform:translateY(-50%);
                               background:none;border:none;color:#999;cursor:pointer;font-size:13px;padding:0;">
                  <i class="fas fa-times"></i>
                </button>
              </div>

              {{-- Tarjeta del aspirante seleccionado --}}
              <div x-show="seleccionado" x-cloak
                   style="margin-top:6px;padding:8px 12px;background:rgba(13,110,253,.06);
                          border:1px solid rgba(13,110,253,.2);border-radius:8px;font-size:12px;">
                <div style="font-weight:700;color:#0d6efd;" x-text="seleccionado && seleccionado.nombre"></div>
                <div x-show="seleccionado && seleccionado.folio" style="color:var(--mk-text-secondary);margin-top:2px;">
                  <span x-text="'Folio: ' + (seleccionado && seleccionado.folio)"></span>
                </div>
              </div>

              {{-- Resultados dropdown --}}
              <div x-show="sugerencias.length > 0 && !seleccionado" x-cloak
                   id="asp-listbox"
                   role="listbox"
                   style="position:absolute;top:100%;left:0;right:0;z-index:200;background:#fff;
                          border:1px solid #dee2e6;border-radius:8px;box-shadow:0 4px 12px rgba(0,0,0,.12);
                          margin-top:2px;max-height:220px;overflow-y:auto;">
                <template x-for="(asp, idx) in sugerencias" :key="asp.id_aspirante">
                  <div @click="seleccionar(asp)"
                       role="option"
                       :id="'asp-opt-' + idx"
                       :aria-selected="idx === activoIdx"
                       :style="'padding:9px 14px;cursor:pointer;border-bottom:1px solid #f5f5f5;transition:background .1s;' + (idx === activoIdx ? 'background:#f0f0f0;' : '')"
                       @mouseenter="activoIdx = idx"
                       @mouseleave="if (idx !== activoIdx) $el.style.background = ''">
                    <div style="font-weight:600;font-size:13px;color:var(--mk-text);" x-text="asp.nombre"></div>
                    <div style="font-size:11px;color:var(--mk-text-secondary);margin-top:2px;">
                      <span x-text="asp.folio ? 'Folio: ' + asp.folio + ' · ' : ''"></span>
                      <span x-text="'Etapa ' + asp.etapa + ': ' + etapaLabel(asp.etapa)"></span>
                      <template x-if="asp.redireccionado">
                        <span style="color:#dc3545;font-weight:700;"> · Redireccionado</span>
                      </template>
                    </div>
                  </div>
                </template>
              </div>

              {{-- Sin resultados --}}
              <div x-show="sinResultados && !seleccionado" x-cloak
                   style="margin-top:4px;font-size:12px;color:var(--mk-text-secondary);">
                <i class="fas fa-info-circle me-1"></i>
                No se encontró ningún aspirante. La cita se registrará sin vincular a un expediente.
              </div>
            </div>

            {{-- Hora inicio --}}
            <div>
              <label class="form-label">Hora de inicio <span style="color:var(--mk-primary)">*</span></label>
              <div class="d-flex align-items-center gap-3">
                <input type="time" class="form-control" style="max-width:140px"
                       x-model="nuevaCita.hora" @change="horaError = false" required>
                <span style="font-size:12px;color:var(--mk-text-secondary);">
                  Termina a las <strong x-text="horaFin(nuevaCita.hora)"></strong>
                </span>
              </div>
              <div x-show="horaError" style="font-size:12px;color:var(--cit-danger);margin-top:5px;">
                <i class="fas fa-exclamation-circle me-1"></i>Indica la hora de inicio.
              </div>
            </div>

            {{-- Tipo de cita (checkboxes, filtrados por etapa) --}}
            <div>
              <label class="form-label">
                Tipo de cita <span style="color:var(--mk-primary)">*</span>
                <small style="font-weight:400;color:var(--mk-text-secondary);margin-left:6px;">Selecciona al menos una</small>
              </label>
              <div class="tipo-check-group">
                <template x-for="t in tiposDisponibles" :key="t.val">
                  <label class="tipo-check-item" :class="{ 'checked': nuevaCita.tipos.includes(t.val) }">
                    <input type="checkbox" name="tipo[]" :value="t.val"
                           :checked="nuevaCita.tipos.includes(t.val)"
                           @change="toggleTipo(t.val)">
                    <span class="tipo-check-label" x-text="t.label"></span>
                  </label>
                </template>
              </div>
              <div x-show="nuevaCita.etapa > 0 && tiposDisponibles.length === 0"
                   style="font-size:12px;color:var(--mk-text-secondary);margin-top:4px;">
                <i class="fas fa-check-circle me-1" style="color:#15803d;"></i>
                Este aspirante ya completó todas las etapas con cita.
              </div>
              <div x-show="tipoError" style="font-size:12px;color:var(--cit-danger);margin-top:5px;">
                <i class="fas fa-exclamation-circle me-1"></i>Selecciona al menos un tipo de cita.
              </div>
            </div>

            {{-- Teléfonos --}}
            <div class="row g-3">
              <div class="col-6">
                <label class="form-label">Tel. del aspirante</label>
                <input type="tel" name="telefono_aspirante" class="form-control" placeholder="Ej: 55 1234 5678" x-model="nuevaCita.telefonoAspirante">
              </div>
              <div class="col-6">
                <label class="form-label">Tel. del aval</label>
                <input type="tel" name="telefono_aval" class="form-control" placeholder="Ej: 55 9876 5432" x-model="nuevaCita.telefonoAval">
              </div>
            </div>

          </div>

          <div style="padding:12px 20px 18px;display:flex;gap:8px;justify-content:flex-end;border-top:1px solid #F0F0F0">
            <button type="button" class="btn btn-outline-mk" @click="modalNuevaCita = false">Cancelar</button>
            <button type="submit" class="btn btn-primary-mk">
              <i class="fas fa-check me-1"></i>Guardar cita
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
  @endcanWrite

  {{-- ── Modal: Registrar Llegada Sin Cita ── --}}
  @canWrite
  <div x-show="modalVisita"
       x-transition:enter="transition ease-out duration-200"
       x-transition:enter-start="opacity-0"
       x-transition:enter-end="opacity-100"
       x-transition:leave="transition ease-in duration-150"
       x-transition:leave-start="opacity-100"
       x-transition:leave-end="opacity-0"
       style="display:none;background:rgba(0,0,0,.45);z-index:1055;position:fixed;inset:0;overflow-y:auto"
       @click.self="modalVisita = false">
    <div class="modal-dialog modal-dialog-centered" style="max-width:520px"
         role="dialog" aria-modal="true" aria-labelledby="modal-visita-title"
         x-trap="modalVisita">
      <div class="modal-content" style="border-radius:var(--mk-radius-lg);overflow:hidden;border:0;background:#fff">

        {{-- Header --}}
        <div style="background:linear-gradient(135deg,#4d3220,var(--cit-walkin));padding:18px 20px;color:#fff">
          <div class="d-flex align-items-center justify-content-between">
            <h5 id="modal-visita-title" style="font-weight:700;font-size:17px;margin:0">
              <i class="fas fa-walking me-2"></i>Registrar Llegada Sin Cita
            </h5>
            <button @click="modalVisita = false" type="button" aria-label="Cerrar"
              style="background:rgba(255,255,255,.2);border:0;color:#fff;width:30px;height:30px;border-radius:50%;cursor:pointer;font-size:16px;display:flex;align-items:center;justify-content:center">&times;</button>
          </div>
          {{-- Tipo tabs --}}
          <div style="display:flex;gap:4px;margin-top:12px;">
            <button type="button"
              :style="visitaTab==='informacion' ? 'background:rgba(255,255,255,.25);border-color:rgba(255,255,255,.5)' : 'background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.2)'"
              style="border:1px solid;color:#fff;padding:5px 14px;border-radius:20px;font-size:12px;font-weight:600;cursor:pointer;"
              @click="visitaTab = 'informacion'">
              <i class="fas fa-user-plus me-1"></i>Solicitud de información
            </button>
            <button type="button"
              :style="visitaTab==='educativa' ? 'background:rgba(255,255,255,.25);border-color:rgba(255,255,255,.5)' : 'background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.2)'"
              style="border:1px solid;color:#fff;padding:5px 14px;border-radius:20px;font-size:12px;font-weight:600;cursor:pointer;"
              @click="visitaTab = 'educativa'">
              <i class="fas fa-graduation-cap me-1"></i>Visita educativa
            </button>
          </div>
        </div>

        {{-- Formulario solicitud de información --}}
        <template x-if="visitaTab === 'informacion'">
          <form action="{{ route('ADS.Visitas.store') }}" method="POST">
            @csrf
            <input type="hidden" name="tipo" value="informacion">
            <input type="hidden" name="fecha" :value="selectedDate">
            <input type="hidden" name="hora_llegada" :value="horaActual()">
            <div class="mk-form" style="padding:20px;display:flex;flex-direction:column;gap:14px">
              <div>
                <label class="form-label">Nombre del aspirante <span style="color:var(--mk-primary)">*</span></label>
                <input type="text" name="nombre" class="form-control" placeholder="Nombre completo" required>
              </div>
              <div class="row g-3">
                <div class="col-6">
                  <label class="form-label">Teléfono del aspirante</label>
                  <input type="tel" name="telefono_aspirante" class="form-control" placeholder="55 1234 5678">
                </div>
                <div class="col-6">
                  <label class="form-label">Teléfono del aval</label>
                  <input type="tel" name="telefono_aval" class="form-control" placeholder="55 9876 5432">
                </div>
              </div>
              <div>
                <label class="form-label">¿Qué información solicitó?</label>
                <textarea name="motivo" class="form-control" rows="2" placeholder="Ej: Preguntó sobre costos, tipos de tratamiento, proceso de ingreso…"></textarea>
              </div>
              <div>
                <label class="form-label">Notas adicionales</label>
                <textarea name="notas" class="form-control" rows="2" placeholder="Observaciones, actitud, probabilidad de ingreso…"></textarea>
              </div>
            </div>
            <div style="padding:12px 20px 18px;display:flex;gap:8px;justify-content:flex-end;border-top:1px solid #F0F0F0">
              <button type="button" class="btn btn-outline-mk" @click="modalVisita = false">Cancelar</button>
              <button type="submit" class="btn" style="background:var(--cit-walkin);color:#fff;font-weight:600;">
                <i class="fas fa-check me-1"></i>Registrar llegada
              </button>
            </div>
          </form>
        </template>

        {{-- Formulario visita educativa --}}
        <template x-if="visitaTab === 'educativa'">
          <form action="{{ route('ADS.Visitas.store') }}" method="POST">
            @csrf
            <input type="hidden" name="tipo" value="educativa">
            <input type="hidden" name="fecha" :value="selectedDate">
            <input type="hidden" name="hora_llegada" :value="horaActual()">
            <div class="mk-form" style="padding:20px;display:flex;flex-direction:column;gap:14px">
              <div>
                <label class="form-label">Institución / Escuela <span style="color:var(--mk-primary)">*</span></label>
                <input type="text" name="institucion" class="form-control" placeholder="Ej: UNAM FES Iztacala, ITESM Campus Monterrey" required>
              </div>
              <div class="row g-3">
                <div class="col-7">
                  <label class="form-label">Responsable del grupo <span style="color:var(--mk-primary)">*</span></label>
                  <input type="text" name="nombre_responsable" class="form-control" placeholder="Nombre del maestro o coordinador" required>
                </div>
                <div class="col-5">
                  <label class="form-label">Número de visitantes <span style="color:var(--mk-primary)">*</span></label>
                  <input type="number" name="num_visitantes" class="form-control" min="1" max="9999" placeholder="25" required>
                </div>
              </div>
              <div>
                <label class="form-label">Propósito de la visita <span style="color:var(--mk-primary)">*</span></label>
                <textarea name="motivo" class="form-control" rows="2" placeholder="Ej: Visita de orientación, práctica estudiantil, taller preventivo…" required></textarea>
              </div>
              <div>
                <label class="form-label">Notas adicionales</label>
                <textarea name="notas" class="form-control" rows="2" placeholder="Áreas visitadas, dinámica realizada, seguimiento…"></textarea>
              </div>
            </div>
            <div style="padding:12px 20px 18px;display:flex;gap:8px;justify-content:flex-end;border-top:1px solid #F0F0F0">
              <button type="button" class="btn btn-outline-mk" @click="modalVisita = false">Cancelar</button>
              <button type="submit" class="btn" style="background:var(--cit-walkin);color:#fff;font-weight:600;">
                <i class="fas fa-check me-1"></i>Registrar visita
              </button>
            </div>
          </form>
        </template>

      </div>
    </div>
  </div>

  @endcanWrite

  {{-- Hidden forms for salida --}}
  <form x-ref="salidaForm" method="POST" style="display:none">
    @csrf
    <input type="hidden" name="_method" value="PATCH">
    <input type="hidden" name="hora_salida" :value="horaActual()">
  </form>

</div>{{-- /x-data --}}
@endsection

@push('scripts')
<script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/focus@3.x.x/dist/cdn.min.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script>
function citasApp(citas, visitas, acuerdos, avisos, hoy, anio, mes, citasBaseUrl, visitasSalidaUrlTemplate, reprogramarUrlTemplate, acuerdoCumplidoUrlTemplate, usuarioNombre) {
  return {
    citas,
    visitas,
    acuerdos,
    avisos,
    soloMisAvisos: false,
    usuarioNombre: usuarioNombre || '',
    avisosOpen: (avisos?.proximos?.length || 0) + (avisos?.vencidos?.length || 0) > 0,
    hoy,
    citasBaseUrl,
    visitasSalidaUrlTemplate,
    acuerdoCumplidoUrlTemplate,
    selectedDate: hoy,
    selectedId: null,
    curYear: anio,
    curMonth: mes,
    activeView: 'Día',
    busqueda: '',
    activeTab: 'citas',
    modalNuevaCita: false,
    modalVisita: false,
    visitaTab: 'informacion',
    visitaVista: 'todas',
    tipoError: false,
    horaError: false,
    liveMsg: '',
    nuevaCita: { nombre: '', idAspirante: null, etapa: 0, hora: '09:00', tipos: [], telefonoAspirante: '', telefonoAval: '' },
    statusFormValue: null,
    statusFormMotivo: '',
    reprogramarPanel: false,
    reprogramarFecha: '',
    reprogramarHora: '',
    reprogramarMotivo: '',
    motivoPanel: false,
    motivoPanelTarget: null,
    motivoPanelTexto: '',
    motivoPanelError: false,
    acuerdoFormTipo: '',
    acuerdoFormCumplido: '1',

    MONTHS: ['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
    WEEKDAYS: ['domingo','lunes','martes','miércoles','jueves','viernes','sábado'],
    DOWS: ['D','L','M','M','J','V','S'],
    HOURS: [8,9,10,11,12,13,14,15,16,17,18],

    STATUS_LABELS: {
      agendada: 'Agendada', confirmada: 'Confirmada', terminada: 'Terminada',
      cancelada: 'Cancelada', reprogramada: 'Reprogramada', noasistio: 'No asistió'
    },

    TIPO_LABELS: {
      'valoracion_primera_vez': 'Cita de primera vez',
      'valoracion_psicologica': 'Valoración Inicial',
      'estudio_socioeconomico': 'Estudio socioeconómico',
      'cita_ingreso':           'Cita de ingreso',
    },

    TIPOS_OPCIONES: [
      { val: 'valoracion_primera_vez', label: 'Cita de primera vez (Valoración diagnóstica)', etapa: 2 },
      { val: 'valoracion_psicologica', label: 'Valoración Inicial',                            etapa: 3 },
      { val: 'estudio_socioeconomico', label: 'Estudio socioeconómico',                       etapa: 4 },
      { val: 'cita_ingreso',           label: 'Cita de ingreso',                              etapa: 6 },
    ],

    get tiposDisponibles() {
      const etapa = this.nuevaCita.etapa || 0;
      if (!etapa) return this.TIPOS_OPCIONES;
      return this.TIPOS_OPCIONES.filter(t => t.etapa > etapa);
    },

    tiposDisponiblesParaEtapa(etapa) {
      if (!etapa) return this.TIPOS_OPCIONES.map(t => t.val);
      return this.TIPOS_OPCIONES.filter(t => t.etapa > etapa).map(t => t.val);
    },

    ACCION_LABELS: {
      agendada:     'Cita agendada',
      confirmada:   'Cita confirmada',
      reagendada:   'Cita reagendada',
      atendida:     'Marcada como atendida',
      cancelada:    'Cita cancelada',
      reprogramada: 'Cita reprogramada',
      no_asistio:   'No asistió',
    },

    ACCION_ICONS: {
      agendada:     'fa-calendar-check',
      confirmada:   'fa-calendar-check',
      reagendada:   'fa-redo',
      atendida:     'fa-check',
      cancelada:    'fa-times',
      reprogramada: 'fa-calendar-alt',
      no_asistio:   'fa-user-times',
    },

    init() {
      this._calcNowTop();
      this._nowTimer = setInterval(() => this._calcNowTop(), 60_000);
    },

    destroy() {
      clearInterval(this._nowTimer);
    },

    nowTopPx: -1,
    _nowTimer: null,

    _calcNowTop() {
      const now = new Date();
      const h = now.getHours();
      const m = now.getMinutes();
      this.nowTopPx = (h < 8 || h >= 19) ? -1 : Math.round(((h - 8) * 60 + m) * 56 / 60);
    },

    toggleTipo(val) {
      const idx = this.nuevaCita.tipos.indexOf(val);
      if (idx === -1) this.nuevaCita.tipos.push(val);
      else this.nuevaCita.tipos.splice(idx, 1);
      this.tipoError = false;
    },

    validarForm(e) {
      if (!this.nuevaCita.nombre.trim()) {
        e.preventDefault();
        return false;
      }
      if (!this.nuevaCita.hora) {
        e.preventDefault();
        this.horaError = true;
        return false;
      }
      if (this.tiposDisponibles.length > 0 && this.nuevaCita.tipos.length === 0) {
        e.preventDefault();
        this.tipoError = true;
        return false;
      }
      return true;
    },

    horaFin(horaInicio) {
      if (!horaInicio) return '—';
      const [h, m] = horaInicio.split(':').map(Number);
      const total = h * 60 + m + 120;
      const hh = Math.floor(total / 60) % 24;
      const mm = total % 60;
      const p = hh >= 12 ? 'PM' : 'AM';
      const d = ((hh + 11) % 12) + 1;
      return d + ':' + String(mm).padStart(2, '0') + ' ' + p;
    },

    tiposLabel(tipos) {
      if (!tipos || tipos.length === 0) return '';
      return tipos.map(t => this.TIPO_LABELS[t] || t).join(', ');
    },

    submitStatus(val, motivo = '') {
      this.statusFormValue = val;
      this.statusFormMotivo = motivo;
      this.$refs.statusForm.action = this.citasBaseUrl + '/' + this.citaSeleccionada.id + '/status';
      this.$nextTick(() => this.$refs.statusForm.submit());
    },

    abrirMotivoPanel(target) {
      this.motivoPanelTarget = target;
      this.motivoPanelTexto  = '';
      this.motivoPanelError  = false;
      this.motivoPanel       = true;
      this.reprogramarPanel  = false;
    },

    confirmarMotivoPanel() {
      if (!this.motivoPanelTexto.trim()) { this.motivoPanelError = true; return; }
      this.motivoPanel = false;
      this.submitStatus(this.motivoPanelTarget, this.motivoPanelTexto.trim());
    },

    submitReprogramar() {
      if (!this.reprogramarFecha || !this.reprogramarHora) return;
      this.$refs.reprogramarForm.action = reprogramarUrlTemplate.replace('__ID__', this.citaSeleccionada.id);
      this.$nextTick(() => this.$refs.reprogramarForm.submit());
    },

    get citasDelDia() {
      const q = this.busqueda.toLowerCase().trim();
      return [...this.citas]
        .filter(c => c.fecha === this.selectedDate)
        .filter(c => !q || c.paciente.toLowerCase().includes(q) || this.tiposLabel(c.tipo).toLowerCase().includes(q))
        .sort((a, b) => a.start.localeCompare(b.start));
    },

    get citaSeleccionada() {
      if (!this.selectedId) return null;
      return this.citas.find(c => c.id === this.selectedId && c.fecha === this.selectedDate) || null;
    },

    get citasSemana() {
      const d = new Date(this.selectedDate + 'T12:00:00');
      const sun = new Date(d); sun.setDate(d.getDate() - d.getDay());
      const sat = new Date(sun); sat.setDate(sun.getDate() + 6);
      return this.citas.filter(c => c.fecha >= this.dateStr(sun) && c.fecha <= this.dateStr(sat));
    },

    citasEnHora(h) {
      return this.citasDelDia.filter(c => parseInt(c.start.split(':')[0]) === h);
    },

    citasPendientesHoy() {
      return this.citasDelDia.filter(c => c.status === 'agendada' || c.status === 'confirmada').length;
    },

    agendaMinutos() {
      return this.citasDelDia.filter(c => c.status !== 'cancelada').length * 120;
    },

    get isPastDate() { return this.selectedDate < this.hoy; },

    seleccionarFecha(dateStr) {
      this.selectedDate = dateStr;
      this.selectedId = null;
      const [y, m, d] = dateStr.split('-');
      this.liveMsg = `Fecha seleccionada: ${parseInt(d)} de ${this.MONTHS[parseInt(m) - 1]} ${y}`;
    },

    labelFecha(cell) {
      const [y, m, d] = cell.dateStr.split('-');
      let label = `${parseInt(d)} de ${this.MONTHS[parseInt(m) - 1]} ${y}`;
      if (cell.dots.length) label += `, ${cell.dots.length} cita${cell.dots.length !== 1 ? 's' : ''}`;
      if (cell.dateStr === this.hoy) label += ', hoy';
      return label;
    },
    seleccionarCita(id) { this.selectedId = this.selectedId === id ? null : id; this.reprogramarPanel = false; },

    navMes(delta) {
      let m = this.curMonth + delta;
      let y = this.curYear;
      if (m < 0) { m = 11; y--; }
      if (m > 11) { m = 0; y++; }
      window.location.href = this.citasBaseUrl + '?anio=' + y + '&mes=' + (m + 1);
    },

    calCells() {
      const first = new Date(this.curYear, this.curMonth, 1);
      const startDow = first.getDay();
      const daysInMonth = new Date(this.curYear, this.curMonth + 1, 0).getDate();
      const daysPrev = new Date(this.curYear, this.curMonth, 0).getDate();
      const cells = [];
      for (let i = startDow - 1; i >= 0; i--) {
        const y = this.curMonth === 0 ? this.curYear - 1 : this.curYear;
        const m = this.curMonth === 0 ? 11 : this.curMonth - 1;
        cells.push({ d: daysPrev - i, other: true, dateStr: this.pad4(y) + '-' + this.pad2(m + 1) + '-' + this.pad2(daysPrev - i), dots: [] });
      }
      for (let d = 1; d <= daysInMonth; d++) {
        const dateStr = this.pad4(this.curYear) + '-' + this.pad2(this.curMonth + 1) + '-' + this.pad2(d);
        const dayCitas = this.citas.filter(c => c.fecha === dateStr);
        const statusSet = {};
        dayCitas.forEach(c => { statusSet[c.status] = true; });
        const hasAcuerdo = this.acuerdosDelDia(dateStr).length > 0;
        const dots = ['agendada','confirmada','terminada','cancelada','reprogramada','noasistio'].filter(s => statusSet[s]);
        if (hasAcuerdo) dots.push('acuerdo');
        cells.push({ d, other: false, dateStr, dots: dots.slice(0, 4), past: dateStr < this.hoy });
      }
      let extra = 1;
      while (cells.length < 42) {
        const y = this.curMonth === 11 ? this.curYear + 1 : this.curYear;
        const m = this.curMonth === 11 ? 0 : this.curMonth + 1;
        cells.push({ d: extra, other: true, dateStr: this.pad4(y) + '-' + this.pad2(m + 1) + '-' + this.pad2(extra), dots: [] });
        extra++;
      }
      return cells;
    },

    weekBars() {
      const d = new Date(this.selectedDate + 'T12:00:00');
      const sun = new Date(d); sun.setDate(d.getDate() - d.getDay());
      const bars = [];
      for (let i = 0; i < 7; i++) {
        const nd = new Date(sun); nd.setDate(sun.getDate() + i);
        const ds = this.dateStr(nd);
        const count = this.citas.filter(c => c.fecha === ds).length;
        bars.push({ dateStr: ds, count, day: nd.getDate() });
      }
      const maxC = Math.max(...bars.map(b => b.count), 1);
      return bars.map(b => ({ ...b, pct: Math.max(10, (b.count / maxC) * 100) }));
    },

    semanaNum() {
      const d = new Date(this.selectedDate + 'T12:00:00');
      const jan1 = new Date(d.getFullYear(), 0, 1);
      return Math.ceil(((d - jan1) / 86400000 + jan1.getDay() + 1) / 7);
    },

    selectedDay() { return parseInt(this.selectedDate.split('-')[2]); },

    selectedWeekday() {
      const d = new Date(this.selectedDate + 'T12:00:00');
      return this.WEEKDAYS[d.getDay()];
    },

    fmt12(hhmm) {
      if (!hhmm) return '—';
      const [h, m] = hhmm.split(':').map(Number);
      const p = h >= 12 ? 'PM' : 'AM';
      const hh = ((h + 11) % 12) + 1;
      return hh + ':' + String(m).padStart(2, '0') + ' ' + p;
    },

    fmt12h(h) {
      const p = h >= 12 ? 'PM' : 'AM';
      const hh = ((h + 11) % 12) + 1;
      return hh + ' ' + p;
    },

    durMin(s, e) {
      if (!s || !e) return 120;
      const [ah, am] = s.split(':').map(Number);
      const [bh, bm] = e.split(':').map(Number);
      return (bh * 60 + bm) - (ah * 60 + am);
    },

    initials(name) {
      if (!name) return '?';
      return name.split(' ').slice(0, 2).map(w => w[0]?.toUpperCase() || '').join('');
    },

    dateStr(d) {
      return this.pad4(d.getFullYear()) + '-' + this.pad2(d.getMonth() + 1) + '-' + this.pad2(d.getDate());
    },

    pad2(n) { return String(n).padStart(2, '0'); },
    pad4(n) { return String(n).padStart(4, '0'); },

    // ── Visitas ──────────────────────────────────────────────────────────────

    get visitasDelDia() {
      return this.visitas.filter(v => v.fecha === this.selectedDate)
        .sort((a, b) => a.horaLlegada.localeCompare(b.horaLlegada));
    },

    get visitasFiltradas() {
      if (this.visitaVista === 'todas') return this.visitasDelDia;
      return this.visitasDelDia.filter(v => v.tipo === this.visitaVista);
    },

    horaActual() {
      const now = new Date();
      return this.pad2(now.getHours()) + ':' + this.pad2(now.getMinutes());
    },

    puedoMarcarAsistida() {
      const c = this.citaSeleccionada;
      if (!c) return false;
      return c.fecha === this.hoy && c.start <= this.horaActual();
    },

    apptTopPx(c) {
      const [h, m] = c.start.split(':').map(Number);
      return (h - 8) * 56 + Math.round(m * 56 / 60);
    },

    horaOcupada(h) {
      return this.citasDelDia.some(c => {
        if (c.status === 'cancelada') return false;
        const startH = parseInt(c.start.split(':')[0]);
        return startH <= h && h < startH + 2;
      });
    },

    abrirModalEnHora(h) {
      this.nuevaCita.hora = this.pad2(h) + ':00';
      this.modalNuevaCita = true;
    },

    registrarSalida(id) {
      const url = this.visitasSalidaUrlTemplate.replace('__ID__', id);
      this.$refs.salidaForm.action = url;
      this.$nextTick(() => this.$refs.salidaForm.submit());
    },

    // ── Acuerdos / Avisos ────────────────────────────────────────────────────
    marcarCumplido(aviso, cumplido) {
      this.acuerdoFormTipo = aviso.tipo;
      this.acuerdoFormCumplido = cumplido ? '1' : '0';
      this.$refs.acuerdoForm.action = this.acuerdoCumplidoUrlTemplate.replace('__ID__', aviso.id_llamada);
      this.$nextTick(() => this.$refs.acuerdoForm.submit());
    },

    rutaEditar(idLlamada) {
      return '{{ url('ADS/Admisiones') }}/' + idLlamada + '/editar';
    },

    formatFecha(fecha) {
      if (!fecha) return '';
      const d = new Date(fecha + 'T12:00:00');
      return this.pad2(d.getDate()) + '/' + this.pad2(d.getMonth() + 1);
    },

    acuerdosDelDia(dateStr) {
      return this.acuerdos.filter(a => a.fecha === dateStr && !a.cumplido);
    },

    _esMio(a) {
      if (!this.usuarioNombre) return true;
      const u = this.usuarioNombre.toLowerCase().trim();
      const q = (a.quienAtendio || '').toLowerCase().trim();
      return q && q.includes(u);
    },

    avisosFiltrados(lista) {
      if (!this.soloMisAvisos) return lista;
      return lista.filter(a => this._esMio(a));
    },

    /**
     * Devuelve el estilo de grid según la cantidad de cards:
     * - 1 → 1 col (inevitable)
     * - 2 → 2 cols
     * - impar (3, 5, 7…) → 3 cols
     * - par ≥ 4 → 2 cols
     * Evita que una card quede sola en la última fila.
     */
    cardsGridStyle(n) {
      let cols = 1;
      if (n === 2)              cols = 2;
      else if (n >= 3 && n % 2) cols = 3;
      else if (n >= 4)          cols = 2;
      return `grid-template-columns: repeat(${cols}, minmax(0, 1fr));`;
    },
  };
}

function aspiranteBuscador(buscarUrl) {
  return {
    buscarUrl,
    query: '',
    sugerencias: [],
    seleccionado: null,
    buscando: false,
    sinResultados: false,
    activoIdx: -1,

    ETAPA_LABELS: {
      1: 'Solicitar información',
      2: 'Cita de primera vez',
      3: 'Valoración Inicial',
      4: 'Estudio socioeconómico',
      5: 'Laboratoriales',
      6: 'Cita de ingreso',
      7: 'Firma de documentos',
    },

    TIPO_ETAPA_MAP: {
      'valoracion_primera_vez': 2,
      'valoracion_psicologica': 3,
      'estudio_socioeconomico': 4,
      'cita_ingreso':           6,
    },

    etapaLabel(n) { return this.ETAPA_LABELS[n] || `Etapa ${n}`; },

    async buscar() {
      this.seleccionado = null;
      this.sinResultados = false;
      this.activoIdx = -1;
      if (this.query.trim().length < 2) {
        this.sugerencias = [];
        this.$dispatch('aspirante-seleccionado', { nombre: '', id_aspirante: null, etapa: 0, telefono: '', telefonoAval: '' });
        return;
      }
      this.buscando = true;
      try {
        const res = await fetch(`${this.buscarUrl}?nombre=${encodeURIComponent(this.query)}`);
        const data = await res.json();
        this.sugerencias = data;
        this.sinResultados = data.length === 0 && this.query.trim().length >= 2;
        if (this.sinResultados) {
          this.$dispatch('aspirante-seleccionado', { nombre: this.query.trim(), id_aspirante: null, etapa: 0, telefono: '', telefonoAval: '' });
        }
      } catch { this.sugerencias = []; }
      finally { this.buscando = false; }
    },

    seleccionar(asp) {
      this.seleccionado = asp;
      this.query = asp.nombre;
      this.sugerencias = [];
      this.sinResultados = false;
      this.activoIdx = -1;
      this.$dispatch('aspirante-seleccionado', {
        nombre:       asp.nombre,
        id_aspirante: asp.id_aspirante,
        etapa:        asp.etapa,
        telefono:     asp.telefono || asp.celular || '',
        telefonoAval: asp.tel_aval || asp.cel_aval || '',
      });
    },

    moverActivo(dir) {
      if (!this.sugerencias.length) return;
      this.activoIdx = Math.max(0, Math.min(this.sugerencias.length - 1, this.activoIdx + dir));
    },

    seleccionarActivo() {
      if (this.activoIdx >= 0 && this.sugerencias[this.activoIdx]) {
        this.seleccionar(this.sugerencias[this.activoIdx]);
      }
    },

    cerrarSugerencias() {
      this.sugerencias = [];
      this.activoIdx = -1;
    },

    limpiar() {
      this.seleccionado = null;
      this.query = '';
      this.sugerencias = [];
      this.sinResultados = false;
      this.activoIdx = -1;
      this.$dispatch('aspirante-seleccionado', { nombre: '', id_aspirante: null, etapa: 0, telefono: '', telefonoAval: '' });
    },
  };
}
</script>
@endpush
