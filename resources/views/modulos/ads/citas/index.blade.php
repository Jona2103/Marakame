@extends('layouts.clinical')
@section('title', 'Agendar Citas')
@section('page-title', 'Agenda de Citas')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&display=swap" rel="stylesheet">
<style>
/* ── Citas page tokens ─────────────────────────────── */
:root {
  --cit-success: #3E8E5E;
  --cit-warning: #C88A3A;
  --cit-danger: #B6364A;
  --cit-radius: 10px;
  --cit-radius-lg: 14px;
}

/* ── Wixárika header stripe ── */
.wx-stripe {
  height: 3px;
  background: repeating-linear-gradient(90deg,
    var(--mk-primary) 0 8px,
    var(--mk-accent) 8px 16px,
    var(--mk-accent-light) 16px 24px,
    var(--mk-primary-dark) 24px 32px);
}
.wx-diamond {
  display: inline-block; width: 6px; height: 6px;
  background: var(--mk-accent); transform: rotate(45deg);
  margin: 0 6px; vertical-align: middle;
}

/* ── Page header override ── */
.cit-page-header {
  background: #fff;
  border-bottom: 1px solid var(--mk-line, #E8DFD2);
  padding: 18px 28px 0;
}
.cit-page-header h1 {
  font-family: 'Fraunces', serif;
  font-weight: 600;
  font-size: 26px;
  color: var(--mk-primary-dark);
  letter-spacing: -.3px;
  line-height: 1.1;
}
.cit-crumb {
  display: flex; align-items: center; gap: 6px;
  font-size: 12px; color: var(--mk-text-secondary, #6C6168);
  margin-bottom: 5px; font-weight: 500;
}
.cit-crumb a { color: var(--mk-text-secondary); text-decoration: none; }
.cit-crumb a:hover { color: var(--mk-primary); }
.cit-subtitle { font-size: 12px; color: var(--mk-text-secondary); margin-top: 3px; }

.cit-header-row {
  display: flex; align-items: flex-start; justify-content: space-between;
  gap: 20px; flex-wrap: wrap; padding-bottom: 16px;
}
.cit-header-actions { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; }

.cit-search {
  display: flex; align-items: center; gap: 8px;
  background: var(--mk-bg, #F5F0E8);
  border: 1px solid var(--mk-line, #E8DFD2);
  border-radius: 10px; padding: 8px 12px; min-width: 220px;
}
.cit-search input {
  border: 0; background: transparent; outline: 0;
  font-size: 13px; flex: 1; font-family: inherit;
  color: var(--mk-text);
}
.cit-icon-btn {
  width: 36px; height: 36px; border-radius: 10px;
  background: #fff; border: 1px solid var(--mk-line, #E8DFD2);
  display: flex; align-items: center; justify-content: center;
  cursor: pointer; color: var(--mk-text-secondary);
  transition: all .2s; position: relative;
}
.cit-icon-btn:hover { background: var(--mk-bg); color: var(--mk-primary); }
.cit-icon-btn .dot {
  position: absolute; top: 6px; right: 7px;
  width: 7px; height: 7px; background: var(--cit-danger);
  border-radius: 50%; border: 2px solid #fff;
}
.cit-btn {
  display: inline-flex; align-items: center; gap: 8px;
  padding: 9px 16px; border-radius: 10px;
  font-size: 13px; font-weight: 600; font-family: inherit;
  cursor: pointer; transition: all .2s; border: 1.5px solid transparent;
  white-space: nowrap; text-decoration: none;
}
.cit-btn-primary {
  background: var(--mk-primary); color: #fff; border-color: var(--mk-primary);
  box-shadow: 0 2px 8px rgba(139,26,43,.2);
}
.cit-btn-primary:hover {
  background: var(--mk-primary-dark);
  box-shadow: 0 4px 14px rgba(139,26,43,.3);
  transform: translateY(-1px); color: #fff;
}
.cit-btn-ghost {
  background: transparent; color: var(--mk-text);
  border-color: var(--mk-line, #E8DFD2);
}
.cit-btn-ghost:hover { border-color: var(--mk-primary); color: var(--mk-primary); background: #fff; }
.cit-btn-accent {
  background: var(--mk-accent); color: #fff; border-color: var(--mk-accent);
}
.cit-btn-accent:hover { background: var(--mk-accent-dark); color: #fff; }

/* Page tabs */
.cit-tabs {
  display: flex; gap: 2px;
  border-top: 1px solid #F0E8DB;
  margin: 0 -28px; padding: 0 28px;
}
.cit-tab {
  padding: 11px 16px; font-size: 13px; font-weight: 500;
  color: var(--mk-text-secondary); cursor: pointer;
  border-bottom: 2px solid transparent; margin-bottom: -1px;
  transition: all .15s; display: flex; align-items: center; gap: 8px;
}
.cit-tab:hover { color: var(--mk-primary); }
.cit-tab.active {
  color: var(--mk-primary-dark);
  border-bottom-color: var(--mk-primary); font-weight: 600;
}
.cit-tab .count {
  font-size: 10px; font-weight: 700; background: var(--mk-bg);
  color: var(--mk-text-secondary); padding: 2px 7px; border-radius: 10px;
}
.cit-tab.active .count {
  background: rgba(139,26,43,.1); color: var(--mk-primary);
}
svg.cit-ico { width: 15px; height: 15px; fill: none; stroke: currentColor; stroke-width: 1.75; stroke-linecap: round; stroke-linejoin: round; vertical-align: middle; flex-shrink: 0; }

/* ── Page body ── */
.cit-body { padding: 20px 28px 40px; display: flex; flex-direction: column; gap: 16px; }

/* ── KPI row ── */
.kpi-row { display: grid; grid-template-columns: repeat(4,1fr); gap: 12px; }
.kpi-card {
  background: #fff; border: 1px solid var(--mk-line, #E8DFD2);
  border-radius: var(--cit-radius-lg); padding: 15px 16px;
  display: flex; align-items: center; gap: 12px;
  position: relative; overflow: hidden;
}
.kpi-card::before {
  content: ''; position: absolute; left: 0; top: 0; bottom: 0;
  width: 3px; background: var(--mk-accent);
}
.kpi-card.kp-primary::before { background: var(--mk-primary); }
.kpi-card.kp-success::before { background: var(--cit-success); }
.kpi-card.kp-warning::before { background: var(--cit-warning); }
.kpi-icon {
  width: 40px; height: 40px; border-radius: 10px;
  display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.kpi-icon svg { width: 19px; height: 19px; fill: none; stroke: currentColor; stroke-width: 1.75; stroke-linecap: round; stroke-linejoin: round; }
.kpi-value {
  font-size: 22px; font-weight: 700; color: #1A1113;
  line-height: 1; font-family: 'Fraunces', serif;
}
.kpi-value small {
  font-size: 12px; color: var(--mk-text-secondary);
  font-weight: 500; font-family: 'Inter', sans-serif; margin-left: 3px;
}
.kpi-label {
  font-size: 10px; text-transform: uppercase; letter-spacing: .8px;
  color: var(--mk-text-secondary); font-weight: 600; margin-top: 3px;
}
.kpi-trend { font-size: 11px; font-weight: 600; margin-top: 2px; }
.kpi-trend.up { color: var(--cit-success); }
.kpi-trend.neutral { color: var(--mk-text-secondary); }

/* ── Main grid ── */
.cal-grid { display: grid; grid-template-columns: 300px 1fr; gap: 14px; align-items: flex-start; }
.cal-grid.has-detail { grid-template-columns: 300px 1fr 330px; }

/* ── Card shell ── */
.cit-card {
  background: #fff; border: 1px solid var(--mk-line, #E8DFD2);
  border-radius: var(--cit-radius-lg);
  box-shadow: 0 1px 2px rgba(74,15,26,.06); overflow: hidden;
}
.cit-card-head {
  padding: 13px 16px; border-bottom: 1px solid #F0E8DB;
  display: flex; align-items: center; justify-content: space-between; gap: 10px;
}
.cit-card-head h3 {
  font-family: 'Fraunces', serif; font-weight: 600; font-size: 14px;
  color: #1A1113; display: flex; align-items: center; gap: 8px;
}
.cit-card-head h3 svg { width: 15px; height: 15px; color: var(--mk-primary); }
.cit-card-body { padding: 14px 16px; }

/* ── Mini calendar ── */
.mini-cal-head {
  display: flex; align-items: center; justify-content: space-between; padding: 4px 2px 10px;
}
.mini-cal-title {
  font-family: 'Fraunces', serif; font-weight: 600; font-size: 14px; color: #1A1113;
}
.mini-cal-title small {
  display: block; font-family: 'Inter', sans-serif; font-size: 10px;
  color: var(--mk-text-secondary); font-weight: 500;
  text-transform: uppercase; letter-spacing: 1.2px; margin-top: 2px;
}
.mini-nav { display: flex; gap: 4px; }
.nav-btn {
  width: 26px; height: 26px; border-radius: 7px; border: 1px solid var(--mk-line, #E8DFD2);
  background: #fff; cursor: pointer; display: flex; align-items: center; justify-content: center;
  color: var(--mk-text-secondary); transition: all .15s;
}
.nav-btn:hover { background: var(--mk-primary); color: #fff; border-color: var(--mk-primary); }
.nav-btn svg { width: 12px; height: 12px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

.mini-cal-dows {
  display: grid; grid-template-columns: repeat(7,1fr);
  gap: 3px; padding: 4px 2px 6px;
}
.mini-cal-dow {
  font-size: 9px; font-weight: 700; letter-spacing: .8px;
  text-align: center; color: var(--mk-text-light, #A89BA0);
  text-transform: uppercase;
}
.mini-cal-days { display: grid; grid-template-columns: repeat(7,1fr); gap: 3px; }
.mini-cal-day {
  aspect-ratio: 1; border-radius: 8px;
  display: flex; flex-direction: column; align-items: center; justify-content: center;
  font-size: 12px; font-weight: 500; color: var(--mk-text); cursor: pointer;
  border: 1px solid transparent; transition: all .15s; padding: 3px 0 5px;
}
.mini-cal-day:hover { background: var(--mk-bg); border-color: var(--mk-line, #E8DFD2); }
.mini-cal-day.other { color: var(--mk-text-light); opacity: .45; pointer-events: none; }
.mini-cal-day.today { border-color: var(--mk-accent); background: rgba(196,168,130,.12); font-weight: 700; }
.mini-cal-day.selected {
  background: var(--mk-primary); color: #fff; font-weight: 700;
  border-color: var(--mk-primary); box-shadow: 0 4px 10px rgba(139,26,43,.3);
}
.dot-row { display: flex; gap: 2px; margin-top: 3px; min-height: 4px; }
.dot-row .dot { width: 4px; height: 4px; border-radius: 50%; }
.d-agendada { background: var(--mk-primary); }
.d-terminada { background: var(--cit-success); }
.d-cancelada { background: var(--cit-danger); }
.d-reprogramada { background: var(--cit-warning); }
.d-noasistio { background: var(--mk-text-light); }
.mini-cal-day.selected .dot { background: rgba(255,255,255,.85) !important; }

.legend {
  margin-top: 12px; padding-top: 12px;
  border-top: 1px dashed var(--mk-line, #E8DFD2);
  display: grid; grid-template-columns: 1fr 1fr; gap: 7px 10px;
}
.legend-item {
  display: flex; align-items: center; gap: 7px;
  font-size: 11px; color: var(--mk-text-secondary); font-weight: 500;
}
.legend-item .bullet { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }

/* ── Workload bars ── */
.workload { padding: 12px 16px; border-top: 1px solid #F0E8DB; }
.workload-title {
  font-size: 10px; font-weight: 600; text-transform: uppercase;
  letter-spacing: 1px; color: var(--mk-text-secondary); margin-bottom: 9px;
  display: flex; align-items: center; justify-content: space-between;
}
.workload-bars { display: flex; align-items: flex-end; gap: 4px; height: 50px; padding: 0 2px; }
.workload-bar {
  flex: 1; background: linear-gradient(180deg, var(--mk-accent-light, #D4BFA0), var(--mk-accent));
  border-radius: 3px 3px 0 0; position: relative; transition: all .2s;
  cursor: pointer; min-height: 4px;
}
.workload-bar.active { background: linear-gradient(180deg, var(--mk-primary-light, #A52338), var(--mk-primary)); }
.workload-labels { display: flex; gap: 4px; margin-top: 5px; }
.workload-label { flex: 1; text-align: center; font-size: 9px; font-weight: 600; color: var(--mk-text-light); letter-spacing: .5px; text-transform: uppercase; }
.workload-label span { display: block; font-size: 11px; font-weight: 700; margin-top: 2px; }

/* ── Day Timeline ── */
.timeline-head {
  display: flex; align-items: flex-end; justify-content: space-between;
  padding: 15px 18px; border-bottom: 1px solid #F0E8DB; flex-wrap: wrap; gap: 10px;
}
.tl-date-num {
  font-family: 'Fraunces', serif; font-size: 42px; font-weight: 600;
  line-height: 1; color: var(--mk-primary-dark);
}
.tl-date-info { display: flex; flex-direction: column; }
.tl-weekday { font-size: 14px; font-weight: 600; color: #1A1113; text-transform: capitalize; }
.tl-month { font-size: 11px; color: var(--mk-text-secondary); text-transform: uppercase; letter-spacing: 1px; font-weight: 500; margin-top: 2px; }
.tl-meta { display: flex; gap: 8px; margin-top: 6px; flex-wrap: wrap; }
.meta-pill {
  display: inline-flex; align-items: center; gap: 5px;
  font-size: 11px; font-weight: 600; padding: 3px 9px;
  border-radius: 20px; background: var(--mk-bg); color: var(--mk-text-secondary);
}
.meta-pill svg { width: 11px; height: 11px; }
.meta-pill.busy { background: rgba(139,26,43,.08); color: var(--mk-primary); }

.view-switcher {
  display: inline-flex; background: var(--mk-bg);
  border: 1px solid var(--mk-line, #E8DFD2); border-radius: 10px; padding: 3px;
}
.view-btn {
  padding: 6px 13px; border: 0; background: transparent;
  font-size: 12px; font-weight: 600; color: var(--mk-text-secondary);
  cursor: pointer; border-radius: 7px; font-family: inherit; transition: all .15s;
}
.view-btn.active { background: #fff; color: var(--mk-primary-dark); box-shadow: 0 1px 3px rgba(0,0,0,.06); }

.timeline-body { padding: 8px 0 12px; max-height: 680px; overflow-y: auto; position: relative; }
.tl-row { display: grid; grid-template-columns: 66px 1fr; min-height: 58px; position: relative; }
.tl-hour {
  padding: 7px 8px 0 16px; font-size: 11px; color: var(--mk-text-light);
  font-weight: 600; text-align: right; border-right: 1px solid #F0E8DB;
  letter-spacing: .5px; position: relative;
}
.tl-hour span { background: #fff; padding: 0 4px; position: relative; top: -7px; }
.tl-slot {
  padding: 5px 12px 5px 10px; border-bottom: 1px dashed #F0E8DB;
  display: flex; flex-direction: column; gap: 4px;
}
.tl-row:last-child .tl-slot { border-bottom: 0; }
.tl-slot.empty:hover { background: rgba(196,168,130,.06); cursor: pointer; }
.tl-slot.empty:hover .add-ghost { opacity: 1; }
.add-ghost {
  opacity: 0; transition: opacity .15s; font-size: 11px; font-weight: 600;
  color: var(--mk-accent-dark); display: flex; align-items: center; gap: 5px; padding: 4px 0;
}
.add-ghost svg { width: 12px; height: 12px; }

/* NOW line */
.now-line {
  position: absolute; left: 54px; right: 12px; height: 0;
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

/* Appointment chip */
.appt {
  display: flex; gap: 10px; padding: 9px 11px; border-radius: 10px;
  border-left: 3px solid var(--mk-primary);
  background: linear-gradient(90deg, rgba(139,26,43,.06) 0%, rgba(139,26,43,.02) 100%);
  cursor: pointer; transition: all .15s; position: relative;
}
.appt:hover { background: linear-gradient(90deg, rgba(139,26,43,.1) 0%, rgba(139,26,43,.04) 100%); transform: translateX(2px); box-shadow: 0 2px 8px rgba(0,0,0,.08); }
.appt.selected { background: linear-gradient(90deg, rgba(139,26,43,.14) 0%, rgba(196,168,130,.08) 100%); box-shadow: 0 4px 14px rgba(139,26,43,.15); }
.appt.st-terminada { border-left-color: var(--cit-success); background: linear-gradient(90deg, rgba(62,142,94,.06) 0%, transparent 100%); }
.appt.st-terminada:hover { background: linear-gradient(90deg, rgba(62,142,94,.12) 0%, rgba(62,142,94,.04) 100%); }
.appt.st-cancelada { border-left-color: var(--cit-danger); background: linear-gradient(90deg, rgba(182,54,74,.05) 0%, transparent 100%); opacity: .75; }
.appt.st-reprogramada { border-left-color: var(--cit-warning); background: linear-gradient(90deg, rgba(200,138,58,.07) 0%, transparent 100%); }
.appt.st-noasistio { border-left-color: var(--mk-text-light); background: repeating-linear-gradient(135deg, transparent 0 6px, rgba(168,155,160,.08) 6px 12px); opacity: .7; }

.appt-avatar {
  width: 36px; height: 36px; border-radius: 50%; flex-shrink: 0;
  display: flex; align-items: center; justify-content: center;
  font-size: 12px; font-weight: 700; color: #fff; letter-spacing: .3px;
  background: linear-gradient(135deg, var(--mk-primary) 0%, var(--mk-primary-light) 100%);
  box-shadow: 0 2px 6px rgba(139,26,43,.2); border: 2px solid #fff;
}
.appt-main { flex: 1; min-width: 0; }
.appt-top { display: flex; align-items: center; gap: 7px; margin-bottom: 2px; flex-wrap: wrap; }
.appt-time { font-size: 11px; font-weight: 700; color: var(--mk-primary-dark); letter-spacing: .3px; }
.appt-dur { font-size: 10px; color: var(--mk-text-secondary); font-weight: 500; }
.appt-patient { font-size: 13px; font-weight: 600; color: #1A1113; line-height: 1.2; }
.appt-meta { font-size: 11px; color: var(--mk-text-secondary); margin-top: 3px; display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.appt-meta span { display: inline-flex; align-items: center; gap: 4px; }
.appt-meta svg { width: 11px; height: 11px; }

.appt-badge {
  display: inline-flex; align-items: center; gap: 4px;
  font-size: 9px; font-weight: 700; padding: 2px 7px;
  border-radius: 10px; text-transform: uppercase; letter-spacing: .6px;
}
.b-agendada    { background: rgba(139,26,43,.1);    color: var(--mk-primary); }
.b-terminada   { background: rgba(62,142,94,.12);   color: var(--cit-success); }
.b-cancelada   { background: rgba(182,54,74,.1);    color: var(--cit-danger); }
.b-reprogramada{ background: rgba(200,138,58,.12);  color: #9e6a1f; }
.b-noasistio   { background: rgba(168,155,160,.18); color: var(--mk-text-secondary); }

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
  background: rgba(255,255,255,.15);
  display: flex; align-items: center; justify-content: center;
  font-size: 18px; font-weight: 700;
  border: 2px solid rgba(255,255,255,.3); flex-shrink: 0;
}
.detail-hero-name { font-family: 'Fraunces', serif; font-size: 17px; font-weight: 600; line-height: 1.2; }
.detail-hero-id { font-size: 11px; opacity: .8; margin-top: 3px; letter-spacing: .8px; text-transform: uppercase; }
.detail-hero-when {
  margin-top: 12px; padding-top: 12px; border-top: 1px solid rgba(255,255,255,.15);
  display: flex; justify-content: space-between; align-items: flex-end;
  position: relative; z-index: 1; gap: 10px;
}
.detail-hero-time { font-family: 'Fraunces', serif; font-size: 22px; font-weight: 600; line-height: 1; }
.detail-hero-time small {
  font-family: 'Inter', sans-serif; font-size: 11px; font-weight: 500;
  opacity: .85; display: block; margin-top: 3px; text-transform: uppercase; letter-spacing: 1px;
}
.detail-hero-badge {
  background: rgba(255,255,255,.22); border: 1px solid rgba(255,255,255,.3);
  padding: 4px 11px; border-radius: 20px; font-size: 10px;
  font-weight: 700; letter-spacing: 1px; text-transform: uppercase;
}

.detail-body { padding: 14px 16px; display: flex; flex-direction: column; gap: 12px; }
.detail-field {
  display: flex; justify-content: space-between; gap: 10px;
  padding-bottom: 10px; border-bottom: 1px dashed var(--mk-line, #E8DFD2);
}
.detail-field:last-child { border-bottom: 0; padding-bottom: 0; }
.detail-field-label {
  font-size: 10px; font-weight: 700; text-transform: uppercase;
  letter-spacing: 1px; color: var(--mk-text-light); flex-shrink: 0; padding-top: 2px;
}
.detail-field-value { font-size: 13px; color: #1A1113; font-weight: 500; text-align: right; }
.detail-field-value small { display: block; font-size: 11px; color: var(--mk-text-secondary); font-weight: 400; margin-top: 2px; }
.detail-notes {
  background: var(--mk-bg); border-radius: var(--mk-radius);
  padding: 10px 13px; font-size: 12px; color: var(--mk-text);
  line-height: 1.6; font-style: italic; border-left: 3px solid var(--mk-accent);
}
.detail-actions {
  padding: 10px 16px 16px; display: grid; grid-template-columns: 1fr 1fr; gap: 7px;
}
.detail-actions .cit-btn { padding: 9px 11px; justify-content: center; font-size: 12px; }
.detail-actions .cit-btn.wide { grid-column: 1 / -1; }

/* ── Empty timeline ── */
.tl-empty {
  padding: 48px 20px; text-align: center; color: var(--mk-text-secondary);
}
.tl-empty svg { width: 48px; height: 48px; color: var(--mk-accent); margin-bottom: 12px; opacity: .7; stroke: currentColor; fill: none; stroke-width: 1.5; stroke-linecap: round; stroke-linejoin: round; }
.tl-empty h4 { font-family: 'Fraunces', serif; font-size: 16px; color: #1A1113; margin-bottom: 6px; }

/* Scrollbar */
::-webkit-scrollbar { width: 5px; height: 5px; }
::-webkit-scrollbar-track { background: transparent; }
::-webkit-scrollbar-thumb { background: var(--mk-line); border-radius: 3px; }
::-webkit-scrollbar-thumb:hover { background: var(--mk-accent); }

@media (max-width: 1200px) {
  .cal-grid.has-detail { grid-template-columns: 280px 1fr; }
  .detail-rail { display: none; }
  .kpi-row { grid-template-columns: repeat(2,1fr); }
}
@media (max-width: 768px) {
  .cal-grid, .cal-grid.has-detail { grid-template-columns: 1fr; }
  .kpi-row { grid-template-columns: 1fr 1fr; }
}
</style>
@endpush

@section('content')
<div x-data="citasApp({{ $citasJson }}, '{{ $hoy }}', {{ $anio }}, {{ $mes - 1 }}, '{{ route('ADS.Citas.index') }}')"
     x-init="init()"
     @keydown.escape.window="modalNuevaCita = false">

  {{-- Hidden form for status PATCH actions --}}
  <form x-ref="statusForm" method="POST" style="display:none">
    @csrf
    <input type="hidden" name="_method" value="PATCH">
    <input type="hidden" name="status" :value="statusFormValue">
  </form>

  {{-- ── Page Header ── --}}
  <div class="cit-page-header">
    <div class="wx-stripe"></div>
    <div class="cit-header-row" style="padding-top:14px">
      <div>
        <div class="cit-crumb">
          <a href="{{ route('dashboard') }}">Inicio</a>
          <span style="color:var(--mk-text-light)">›</span>
          <a href="{{ route('ADS.dashboard') }}">Admisiones</a>
          <span style="color:var(--mk-text-light)">›</span>
          <span style="color:var(--mk-primary);font-weight:600">Agenda de Citas</span>
        </div>
        <h1>Agendar Citas<span class="wx-diamond"></span></h1>
        <p class="cit-subtitle">Coordina valoraciones, consultas y sesiones terapéuticas del Instituto Marakame.</p>
      </div>
      <div class="cit-header-actions">
        <div class="cit-search">
          <svg class="cit-ico" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          <input type="text" placeholder="Buscar paciente, cita…" x-model="busqueda">
        </div>
        <button class="cit-icon-btn" title="Notificaciones">
          <svg class="cit-ico" viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
          <span class="dot"></span>
        </button>
        <button class="cit-btn cit-btn-primary" @click="modalNuevaCita = true">
          <svg class="cit-ico" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
          Nueva cita
        </button>
      </div>
    </div>
    <div class="cit-tabs">
      <div class="cit-tab active">
        <svg class="cit-ico" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        Calendario
        <span class="count" x-text="citasSemana.length"></span>
      </div>
      <div class="cit-tab">
        <svg class="cit-ico" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        Por profesional
      </div>
      <div class="cit-tab">
        <svg class="cit-ico" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
        Lista de espera
        <span class="count">—</span>
      </div>
      <div class="cit-tab">
        <svg class="cit-ico" viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
        Reportes
      </div>
    </div>
  </div>

  {{-- ── Page Body ── --}}
  <div class="cit-body">

    {{-- KPI cards --}}
    <div class="kpi-row">
      <div class="kpi-card kp-primary">
        <div class="kpi-icon" style="background:rgba(139,26,43,.1);color:var(--mk-primary)">
          <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        </div>
        <div>
          <div class="kpi-value">{{ $kpis['hoy'] }}<small>citas</small></div>
          <div class="kpi-label">Hoy · {{ \Carbon\Carbon::today()->isoFormat('D MMM') }}</div>
          <div class="kpi-trend neutral">Día en curso</div>
        </div>
      </div>
      <div class="kpi-card kp-success">
        <div class="kpi-icon" style="background:rgba(62,142,94,.1);color:var(--cit-success)">
          <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
        </div>
        <div>
          <div class="kpi-value">{{ $kpis['atendidas'] }}<small>/{{ $kpis['hoy'] }}</small></div>
          <div class="kpi-label">Atendidas hoy</div>
          <div class="kpi-trend neutral">
            @if($kpis['hoy'] > 0){{ round($kpis['atendidas'] / $kpis['hoy'] * 100) }}% asistencia@else—@endif
          </div>
        </div>
      </div>
      <div class="kpi-card kp-warning">
        <div class="kpi-icon" style="background:rgba(200,138,58,.1);color:var(--cit-warning)">
          <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
        <div>
          <div class="kpi-value">{{ $kpis['pendientes'] }}<small>por atender</small></div>
          <div class="kpi-label">Esta semana</div>
          <div class="kpi-trend neutral">Agendadas</div>
        </div>
      </div>
      <div class="kpi-card">
        <div class="kpi-icon" style="background:rgba(196,168,130,.15);color:var(--mk-accent-dark)">
          <svg viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
        </div>
        <div>
          <div class="kpi-value">{{ $kpis['ocupacion'] }}<small>%</small></div>
          <div class="kpi-label">Ocupación del día</div>
          <div class="kpi-trend up">Estimado</div>
        </div>
      </div>
    </div>

    {{-- Main 2/3-col grid --}}
    <div class="cal-grid" :class="{ 'has-detail': citaSeleccionada }">

      {{-- ── Mini Calendar ── --}}
      <div class="cit-card">
        <div class="cit-card-body">
          <div class="mini-cal-head">
            <div class="mini-cal-title">
              <span x-text="MONTHS[curMonth]"></span>&nbsp;<span x-text="curYear"></span>
              <small>Vista mensual</small>
            </div>
            <div class="mini-nav">
              <button class="nav-btn" @click="navMes(-1)" type="button">
                <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
              </button>
              <button class="nav-btn" @click="navMes(1)" type="button">
                <svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
              </button>
            </div>
          </div>

          <div class="mini-cal-dows">
            <template x-for="d in DOWS"><div class="mini-cal-dow" x-text="d"></div></template>
          </div>

          <div class="mini-cal-days">
            <template x-for="cell in calCells()">
              <div class="mini-cal-day"
                :class="{
                  'other': cell.other,
                  'today': cell.dateStr === hoy,
                  'selected': cell.dateStr === selectedDate
                }"
                @click="seleccionarFecha(cell.dateStr)">
                <span x-text="cell.d"></span>
                <div class="dot-row">
                  <template x-for="s in cell.dots">
                    <span class="dot" :class="'d-' + s"></span>
                  </template>
                </div>
              </div>
            </template>
          </div>

          <div class="legend">
            <div class="legend-item"><span class="bullet" style="background:var(--mk-primary)"></span>Agendada</div>
            <div class="legend-item"><span class="bullet" style="background:var(--cit-success)"></span>Terminada</div>
            <div class="legend-item"><span class="bullet" style="background:var(--cit-danger)"></span>Cancelada</div>
            <div class="legend-item"><span class="bullet" style="background:var(--cit-warning)"></span>Reprogramada</div>
            <div class="legend-item"><span class="bullet" style="background:var(--mk-text-light)"></span>No asistió</div>
          </div>
        </div>

        {{-- Workload bars --}}
        <div class="workload">
          <div class="workload-title">
            <span>Carga semanal</span>
            <span style="color:var(--mk-primary);font-weight:700" x-text="'Sem. ' + semanaNum()"></span>
          </div>
          <div class="workload-bars">
            <template x-for="(bar, i) in weekBars()">
              <div class="workload-bar" :class="{ 'active': bar.dateStr === selectedDate }"
                :style="'height: ' + bar.pct + '%'"
                @click="seleccionarFecha(bar.dateStr)"></div>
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

      {{-- ── Day Timeline ── --}}
      <div class="cit-card">
        <div class="timeline-head">
          <div style="display:flex;align-items:center;gap:14px">
            <div class="tl-date-num" x-text="selectedDay()"></div>
            <div class="tl-date-info">
              <div class="tl-weekday" x-text="selectedWeekday()"></div>
              <div class="tl-month" x-text="MONTHS[parseInt(selectedDate.split('-')[1]) - 1] + ' ' + selectedDate.split('-')[0]"></div>
              <div class="tl-meta">
                <span class="meta-pill busy">
                  <svg class="cit-ico" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                  <span x-text="citasDelDia.length + ' citas'"></span>
                </span>
                <span class="meta-pill">
                  <svg class="cit-ico" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                  <span x-text="agendaMinutos() + ' min agenda'"></span>
                </span>
                <span class="meta-pill">
                  <svg class="cit-ico" viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                  <span x-text="citasPendientesHoy() + ' pendientes'"></span>
                </span>
              </div>
            </div>
          </div>
          <div class="view-switcher">
            <template x-for="v in ['Día','Semana','Mes']">
              <button class="view-btn" :class="{ 'active': v === activeView }" @click="activeView = v" x-text="v" type="button"></button>
            </template>
          </div>
        </div>

        <div class="timeline-body" style="position:relative">

          {{-- Now line (solo si el día seleccionado es hoy y la hora está en rango 8–18) --}}
          <div class="now-line"
               x-show="selectedDate === hoy && nowTopPx >= 0"
               style="display:none"
               :style="'top: ' + nowTopPx + 'px'"></div>

          {{-- Empty state --}}
          <template x-if="citasDelDia.length === 0">
            <div class="tl-empty">
              <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
              <h4>Sin citas agendadas</h4>
              <p style="font-size:12px">No hay citas programadas para este día.</p>
              <button class="cit-btn cit-btn-primary" style="margin-top:14px;display:inline-flex" @click="modalNuevaCita = true" type="button">
                <svg class="cit-ico" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Agendar cita
              </button>
            </div>
          </template>

          {{-- Hour rows --}}
          <template x-if="citasDelDia.length > 0">
            <div>
              <template x-for="h in HOURS">
                <div class="tl-row">
                  <div class="tl-hour">
                    <span x-text="fmt12h(h)"></span>
                  </div>
                  <div class="tl-slot" :class="{ 'empty': citasEnHora(h).length === 0 }" @click="citasEnHora(h).length === 0 && (modalNuevaCita = true)">
                    <div class="add-ghost">
                      <svg class="cit-ico" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                      Agendar en este horario
                    </div>
                    <template x-for="c in citasEnHora(h)">
                      <div class="appt" :class="['st-' + c.status, selectedId === c.id ? 'selected' : '']"
                        @click.stop="seleccionarCita(c.id)">
                        <div class="appt-avatar" x-text="c.profIni"></div>
                        <div class="appt-main">
                          <div class="appt-top">
                            <span class="appt-time" x-text="fmt12(c.start) + ' — ' + fmt12(c.end)"></span>
                            <span class="appt-dur" x-text="'· ' + durMin(c.start, c.end) + ' min'"></span>
                            <span class="appt-badge" :class="'b-' + c.status" x-text="STATUS_LABELS[c.status]"></span>
                          </div>
                          <div class="appt-patient" x-text="c.paciente"></div>
                          <div class="appt-meta">
                            <span>
                              <svg class="cit-ico" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                              <span x-text="c.profesional"></span>
                            </span>
                            <span x-show="c.sala && c.sala !== '—'">
                              <svg class="cit-ico" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                              <span x-text="c.sala"></span>
                            </span>
                            <span>
                              <svg class="cit-ico" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                              <span x-text="TIPO_LABELS[c.tipo] || c.tipo"></span>
                            </span>
                          </div>
                        </div>
                      </div>
                    </template>
                  </div>
                </div>
              </template>
            </div>
          </template>
        </div>
      </div>

      {{-- ── Detail Drawer ── --}}
      <div class="detail-rail" x-show="citaSeleccionada" style="display:none">
        <template x-if="citaSeleccionada">
          <div class="cit-card">
            <div class="detail-hero">
              <div class="detail-hero-row">
                <div class="detail-hero-avatar" x-text="initials(citaSeleccionada.paciente)"></div>
                <div>
                  <div class="detail-hero-name" x-text="citaSeleccionada.paciente"></div>
                  <div class="detail-hero-id" x-text="'Expediente · ' + (citaSeleccionada.patientId || '—')"></div>
                </div>
              </div>
              <div class="detail-hero-when">
                <div>
                  <div class="detail-hero-time">
                    <span x-text="fmt12(citaSeleccionada.start)"></span>
                    <small x-text="durMin(citaSeleccionada.start, citaSeleccionada.end) + ' min · termina ' + fmt12(citaSeleccionada.end)"></small>
                  </div>
                </div>
                <div class="detail-hero-badge" x-text="STATUS_LABELS[citaSeleccionada.status]"></div>
              </div>
            </div>

            <div class="detail-body">
              <div class="detail-field">
                <div class="detail-field-label">Tipo</div>
                <div class="detail-field-value" x-text="TIPO_LABELS[citaSeleccionada.tipo] || citaSeleccionada.tipo"></div>
              </div>
              <div class="detail-field">
                <div class="detail-field-label">Profesional</div>
                <div class="detail-field-value" x-text="citaSeleccionada.profesional"></div>
              </div>
              <div class="detail-field" x-show="citaSeleccionada.sala && citaSeleccionada.sala !== '—'">
                <div class="detail-field-label">Ubicación</div>
                <div class="detail-field-value">
                  <span x-text="citaSeleccionada.sala"></span>
                  <small x-text="citaSeleccionada.unidad"></small>
                </div>
              </div>
              <div class="detail-field" x-show="citaSeleccionada.motivo">
                <div class="detail-field-label">Motivo</div>
                <div class="detail-field-value" x-text="citaSeleccionada.motivo"></div>
              </div>
            </div>

            {{-- Context-aware actions --}}
            <div class="detail-actions">
              <template x-if="citaSeleccionada.status === 'agendada'">
                <div style="display:contents">
                  <button class="cit-btn cit-btn-primary" type="button" @click="submitStatus(2)">
                    <svg class="cit-ico" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                    Marcar asistida
                  </button>
                  <button class="cit-btn cit-btn-ghost" type="button" @click="submitStatus(4)">
                    <svg class="cit-ico" viewBox="0 0 24 24"><polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/></svg>
                    Reprogramar
                  </button>
                  <button class="cit-btn cit-btn-ghost wide" type="button" @click="submitStatus(3)">
                    <svg class="cit-ico" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    Cancelar cita
                  </button>
                </div>
              </template>
              <template x-if="citaSeleccionada.status === 'terminada'">
                <div style="display:contents">
                  <button class="cit-btn cit-btn-primary wide" type="button">
                    <svg class="cit-ico" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    Ver nota clínica
                  </button>
                  <button class="cit-btn cit-btn-ghost wide" type="button" @click="modalNuevaCita = true">
                    <svg class="cit-ico" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    Agendar seguimiento
                  </button>
                </div>
              </template>
              <template x-if="citaSeleccionada.status === 'cancelada'">
                <button class="cit-btn cit-btn-primary wide" type="button" @click="submitStatus(1)">
                  <svg class="cit-ico" viewBox="0 0 24 24"><polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/></svg>
                  Reagendar
                </button>
              </template>
              <template x-if="citaSeleccionada.status === 'reprogramada'">
                <div style="display:contents">
                  <button class="cit-btn cit-btn-primary" type="button" @click="submitStatus(1)">
                    <svg class="cit-ico" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                    Confirmar
                  </button>
                  <button class="cit-btn cit-btn-ghost" type="button">
                    <svg class="cit-ico" viewBox="0 0 24 24"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                    Recordar
                  </button>
                </div>
              </template>
              <template x-if="citaSeleccionada.status === 'noasistio'">
                <div style="display:contents">
                  <button class="cit-btn cit-btn-primary wide" type="button" @click="submitStatus(5)">
                    <svg class="cit-ico" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    Contactar paciente
                  </button>
                  <button class="cit-btn cit-btn-ghost wide" type="button" @click="submitStatus(1)">
                    <svg class="cit-ico" viewBox="0 0 24 24"><polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/></svg>
                    Reagendar
                  </button>
                </div>
              </template>
            </div>
          </div>
        </template>
      </div>

    </div>{{-- /cal-grid --}}
  </div>{{-- /cit-body --}}

  {{-- ── Modal: Nueva Cita ── --}}
  <div x-show="modalNuevaCita"
       x-transition:enter="transition ease-out duration-200"
       x-transition:enter-start="opacity-0"
       x-transition:enter-end="opacity-100"
       x-transition:leave="transition ease-in duration-150"
       x-transition:leave-start="opacity-100"
       x-transition:leave-end="opacity-0"
       style="display:none;background:rgba(0,0,0,.45);z-index:1050;position:fixed;inset:0;overflow-y:auto"
       tabindex="-1" @click.self="modalNuevaCita = false">
    <div class="modal-dialog modal-dialog-centered" style="max-width:520px">
      <div class="modal-content" style="border-radius:14px;overflow:hidden;border:0;background:#fff">
        <div style="background:linear-gradient(135deg,var(--mk-primary-dark),var(--mk-primary));padding:18px 20px;color:#fff">
          <div style="display:flex;align-items:center;justify-content:space-between">
            <h5 style="font-family:'Fraunces',serif;font-weight:600;font-size:18px;margin:0">Nueva Cita</h5>
            <button @click="modalNuevaCita = false" type="button" style="background:rgba(255,255,255,.2);border:0;color:#fff;width:30px;height:30px;border-radius:50%;cursor:pointer;font-size:16px;display:flex;align-items:center;justify-content:center">&times;</button>
          </div>
          <p style="font-size:12px;opacity:.8;margin:4px 0 0">Agenda una cita para el <span x-text="selectedDate"></span></p>
        </div>
        <form action="{{ route('ADS.Citas.store') }}" method="POST">
          @csrf
          <input type="hidden" name="fecha_hora" :value="selectedDate + ' ' + (nuevaCita.hora || '08:00') + ':00'">
          <div style="padding:20px;display:flex;flex-direction:column;gap:14px">
            <div>
              <label style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:var(--mk-text-secondary);display:block;margin-bottom:5px">Nombre / Paciente</label>
              <input type="text" name="nombre_de" class="form-control" placeholder="Nombre del paciente" required x-model="nuevaCita.nombre">
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
              <div>
                <label style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:var(--mk-text-secondary);display:block;margin-bottom:5px">Hora inicio</label>
                <input type="time" name="hora" class="form-control" x-model="nuevaCita.hora" required>
              </div>
              <div>
                <label style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:var(--mk-text-secondary);display:block;margin-bottom:5px">Hora fin</label>
                <input type="time" name="hora_fin" class="form-control" x-model="nuevaCita.horaFin">
              </div>
            </div>
            <div>
              <label style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:var(--mk-text-secondary);display:block;margin-bottom:5px">Tipo de cita</label>
              <select name="tipo" class="form-select" x-model="nuevaCita.tipo">
                <option value="valoracion">Valoración diagnóstica</option>
                <option value="consulta">Consulta médica</option>
                <option value="terapia">Terapia individual</option>
                <option value="grupal">Sesión grupal</option>
                <option value="nutricion">Evaluación nutricional</option>
                <option value="ingreso">Entrevista de ingreso</option>
                <option value="familiar">Terapia familiar</option>
              </select>
            </div>
            <div>
              <label style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:var(--mk-text-secondary);display:block;margin-bottom:5px">Motivo</label>
              <textarea name="motivo" class="form-control" rows="2" placeholder="Motivo de la cita…" required></textarea>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
              <div>
                <label style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:var(--mk-text-secondary);display:block;margin-bottom:5px">Sala / Consultorio</label>
                <input type="text" name="sala" class="form-control" placeholder="Consultorio 1">
              </div>
              <div>
                <label style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:var(--mk-text-secondary);display:block;margin-bottom:5px">Unidad</label>
                <input type="text" name="unidad" class="form-control" placeholder="Unidad 1">
              </div>
            </div>
          </div>
          <div style="padding:12px 20px 18px;display:flex;gap:8px;justify-content:flex-end;border-top:1px solid var(--mk-line)">
            <button type="button" class="cit-btn cit-btn-ghost" @click="modalNuevaCita = false">Cancelar</button>
            <button type="submit" class="cit-btn cit-btn-primary">
              <svg class="cit-ico" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
              Guardar cita
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

</div>{{-- /x-data --}}
@endsection

@push('scripts')
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script>
function citasApp(citas, hoy, anio, mes, citasBaseUrl) {
  return {
    citas,
    hoy,
    citasBaseUrl,
    selectedDate: hoy,
    selectedId: null,
    curYear: anio,
    curMonth: mes,
    activeView: 'Día',
    busqueda: '',
    modalNuevaCita: false,
    nuevaCita: { nombre: '', hora: '09:00', horaFin: '10:00', tipo: 'consulta' },
    statusFormValue: null,

    MONTHS: ['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
    WEEKDAYS: ['domingo','lunes','martes','miércoles','jueves','viernes','sábado'],
    DOWS: ['D','L','M','M','J','V','S'],
    HOURS: [8,9,10,11,12,13,14,15,16,17,18],
    STATUS_LABELS: {
      agendada: 'Agendada', terminada: 'Terminada', cancelada: 'Cancelada',
      reprogramada: 'Reprogramada', noasistio: 'No asistió'
    },
    TIPO_LABELS: {
      valoracion: 'Valoración diagnóstica', consulta: 'Consulta médica',
      terapia: 'Terapia individual', grupal: 'Sesión grupal',
      nutricion: 'Evaluación nutricional', ingreso: 'Entrevista de ingreso',
      familiar: 'Terapia familiar'
    },

    init() {
      this._calcNowTop();
      this._nowTimer = setInterval(() => this._calcNowTop(), 60_000);
    },

    nowTopPx: -1,
    _nowTimer: null,

    _calcNowTop() {
      const now = new Date();
      const h = now.getHours();
      const m = now.getMinutes();
      this.nowTopPx = (h < 8 || h >= 19) ? -1 : Math.round(((h - 8) * 60 + m) * 58 / 60);
    },

    submitStatus(val) {
      this.statusFormValue = val;
      this.$refs.statusForm.action = this.citasBaseUrl + '/' + this.citaSeleccionada.id + '/status';
      this.$nextTick(() => this.$refs.statusForm.submit());
    },

    get citasDelDia() {
      const q = this.busqueda.toLowerCase().trim();
      return [...this.citas]
        .filter(c => c.fecha === this.selectedDate)
        .filter(c => !q || c.paciente.toLowerCase().includes(q) || (c.tipo || '').toLowerCase().includes(q) || (c.motivo || '').toLowerCase().includes(q))
        .sort((a, b) => a.start.localeCompare(b.start));
    },

    get citaSeleccionada() {
      if (!this.selectedId) return null;
      return this.citas.find(c => c.id === this.selectedId && c.fecha === this.selectedDate) || null;
    },

    get citasSemana() {
      const d = new Date(this.selectedDate + 'T12:00:00');
      const sun = new Date(d); sun.setDate(d.getDate() - d.getDay());       // domingo inicio
      const sat = new Date(sun); sat.setDate(sun.getDate() + 6);            // sábado fin
      return this.citas.filter(c => c.fecha >= this.dateStr(sun) && c.fecha <= this.dateStr(sat));
    },

    citasEnHora(h) {
      return this.citasDelDia.filter(c => parseInt(c.start.split(':')[0]) === h);
    },

    citasPendientesHoy() {
      return this.citasDelDia.filter(c => c.status === 'agendada').length;
    },

    agendaMinutos() {
      return this.citasDelDia
        .filter(c => c.status !== 'cancelada')
        .reduce((sum, c) => sum + this.durMin(c.start, c.end), 0);
    },

    seleccionarFecha(dateStr) {
      this.selectedDate = dateStr;
      this.selectedId = null;
    },

    seleccionarCita(id) {
      this.selectedId = this.selectedId === id ? null : id;
    },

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
        const dots = ['agendada','terminada','cancelada','reprogramada','noasistio'].filter(s => statusSet[s]).slice(0, 3);
        cells.push({ d, other: false, dateStr, dots });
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
      const sun = new Date(d); sun.setDate(d.getDate() - d.getDay());      // domingo inicio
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

    selectedDay() {
      return parseInt(this.selectedDate.split('-')[2]);
    },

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
      if (!s || !e) return 45;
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
  };
}
</script>
@endpush