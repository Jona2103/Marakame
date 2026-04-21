@extends('layouts.clinical')
@section('title', 'Panel de Admisiones')
@section('page-title', 'Panel de Admisiones')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&display=swap" rel="stylesheet">
<style>
/* ── Design tokens ─────────────────────────────────────── */
:root {
  --mk-primary:#8B1A2B; --mk-primary-dark:#6E1422; --mk-primary-light:#A52338;
  --mk-primary-rgb:139,26,43;
  --mk-accent:#C4A882; --mk-accent-dark:#A68B65; --mk-accent-light:#D4BFA0;
  --mk-bg:#F5F0E8; --mk-bg-card:#FFFFFF;
  --mk-ink:#1A1113; --mk-text:#2C2024; --mk-text-secondary:#6C6168; --mk-text-light:#A89BA0;
  --mk-line:#E8DFD2; --mk-line-soft:#F0E8DB;
  --mk-success:#3E8E5E; --mk-warning:#C88A3A; --mk-danger:#B6364A; --mk-info:#3B6E8F;
  --mk-shadow-sm:0 1px 2px rgba(74,15,26,.06);
  --mk-shadow:0 2px 10px rgba(74,15,26,.07);
  --mk-radius:10px; --mk-radius-lg:14px; --mk-radius-sm:6px;
}
*, *::before, *::after { box-sizing: border-box; }
body { font-family: 'Inter', sans-serif; color: var(--mk-text); background: var(--mk-bg); }
svg { fill: none; stroke: currentColor; stroke-width: 1.75; stroke-linecap: round; stroke-linejoin: round; }

/* ── Wixárika stripe ── */
.wx-stripe { height: 3px; background: repeating-linear-gradient(90deg, var(--mk-primary) 0 8px, var(--mk-accent) 8px 16px, var(--mk-accent-light) 16px 24px, var(--mk-primary-dark) 24px 32px); }
.wx-diamond { display: inline-block; width: 6px; height: 6px; background: var(--mk-accent); transform: rotate(45deg); margin: 0 6px; vertical-align: middle; }

/* ── Page header ── */
.ads-page-header { background: #fff; border-bottom: 1px solid var(--mk-line); padding: 18px 32px 0; }
.ads-page-header h1 { font-family: 'Fraunces', serif; font-weight: 600; font-size: 28px; color: var(--mk-primary-dark); letter-spacing: -.3px; line-height: 1.1; }
.ads-crumb { display: flex; align-items: center; gap: 6px; font-size: 12px; color: var(--mk-text-secondary); margin-bottom: 6px; font-weight: 500; }
.ads-crumb a { color: var(--mk-text-secondary); text-decoration: none; }
.ads-crumb a:hover { color: var(--mk-primary); }
.ads-crumb .sep { color: var(--mk-text-light); }
.ads-subtitle { font-size: 13px; color: var(--mk-text-secondary); margin-top: 4px; }
.ads-header-row { display: flex; align-items: flex-start; justify-content: space-between; gap: 24px; flex-wrap: wrap; padding-bottom: 18px; }
.ads-header-actions { display: flex; gap: 8px; align-items: center; }

/* ── Search & buttons ── */
.ads-search { display: flex; align-items: center; gap: 8px; background: var(--mk-bg); border: 1px solid var(--mk-line); border-radius: 10px; padding: 8px 12px; min-width: 260px; }
.ads-search input { border: 0; background: transparent; outline: 0; font-size: 13px; flex: 1; font-family: inherit; color: var(--mk-text); }
.ads-search svg { width: 16px; height: 16px; color: var(--mk-text-light); flex-shrink: 0; }
.ads-icon-btn { width: 38px; height: 38px; border-radius: 10px; background: #fff; border: 1px solid var(--mk-line); display: flex; align-items: center; justify-content: center; cursor: pointer; color: var(--mk-text-secondary); transition: all .2s; position: relative; }
.ads-icon-btn:hover { background: var(--mk-bg); color: var(--mk-primary); border-color: var(--mk-accent); }
.ads-icon-btn svg { width: 17px; height: 17px; }
.ads-icon-btn .ndot { position: absolute; top: 6px; right: 7px; width: 7px; height: 7px; background: var(--mk-danger); border-radius: 50%; border: 2px solid #fff; }
.ads-btn { display: inline-flex; align-items: center; gap: 8px; padding: 10px 18px; border-radius: 10px; font-size: 13px; font-weight: 600; font-family: inherit; cursor: pointer; transition: all .2s; border: 1.5px solid transparent; white-space: nowrap; }
.ads-btn-primary { background: var(--mk-primary); color: #fff; border-color: var(--mk-primary); box-shadow: 0 2px 8px rgba(139,26,43,.25); }
.ads-btn-primary:hover { background: var(--mk-primary-dark); box-shadow: 0 4px 14px rgba(139,26,43,.35); transform: translateY(-1px); color: #fff; text-decoration: none; }
.ads-btn-ghost { background: transparent; color: var(--mk-text); border-color: var(--mk-line); }
.ads-btn-ghost:hover { border-color: var(--mk-primary); color: var(--mk-primary); background: #fff; text-decoration: none; }
.ads-btn-sm { padding: 6px 12px; font-size: 12px; border-radius: 8px; }

/* ── Page tabs ── */
.ads-tabs { display: flex; gap: 2px; border-top: 1px solid var(--mk-line-soft); margin: 0 -32px; padding: 0 32px; }
.ads-tab { padding: 12px 18px; font-size: 13px; font-weight: 500; color: var(--mk-text-secondary); cursor: pointer; border-bottom: 2px solid transparent; margin-bottom: -1px; transition: all .15s; display: flex; align-items: center; gap: 8px; }
.ads-tab:hover { color: var(--mk-primary); }
.ads-tab.active { color: var(--mk-primary-dark); border-bottom-color: var(--mk-primary); font-weight: 600; }
.ads-tab .count { font-size: 10px; font-weight: 700; background: var(--mk-bg); color: var(--mk-text-secondary); padding: 2px 7px; border-radius: 10px; }
.ads-tab.active .count { background: rgba(139,26,43,.1); color: var(--mk-primary); }
.ads-tab svg { width: 14px; height: 14px; flex-shrink: 0; }

/* ── Page body ── */
.ads-body { padding: 22px 32px 40px; display: flex; flex-direction: column; gap: 16px; }

/* ── Cards base ── */
.ads-card { background: #fff; border: 1px solid var(--mk-line); border-radius: var(--mk-radius-lg); box-shadow: var(--mk-shadow-sm); overflow: hidden; }
.ads-card-head { padding: 14px 18px; border-bottom: 1px solid var(--mk-line-soft); display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; }
.ads-card-head h3 { font-family: 'Fraunces', serif; font-weight: 600; font-size: 15px; color: var(--mk-ink); display: flex; align-items: center; gap: 8px; }
.ads-card-head h3 svg { width: 16px; height: 16px; color: var(--mk-primary); }
.ads-card-head .head-meta { font-size: 11px; color: var(--mk-text-secondary); font-weight: 500; display: flex; align-items: center; gap: 10px; }

/* ── KPI hero row ── */
.kpi-hero-row { display: grid; grid-template-columns: 1.5fr 1fr 1fr 1fr 1fr; gap: 12px; }

.kpi-lead { padding: 18px 20px; position: relative; overflow: hidden; background: linear-gradient(135deg, #fff 0%, #FFFDF8 100%); border: 1px solid var(--mk-line); border-radius: var(--mk-radius-lg); }
.kpi-lead::before { content: ''; position: absolute; top: 0; right: 0; width: 160px; height: 100%; background: repeating-linear-gradient(-45deg, transparent 0 10px, rgba(196,168,130,.08) 10px 20px); }
.kpi-lead-top { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px; position: relative; z-index: 1; }
.kpi-lead-label { font-size: 10px; font-weight: 700; letter-spacing: 1.4px; text-transform: uppercase; color: var(--mk-text-secondary); }
.kpi-lead-period { display: inline-flex; align-items: center; gap: 4px; font-size: 10px; font-weight: 600; color: var(--mk-accent-dark); background: rgba(196,168,130,.14); padding: 3px 8px; border-radius: 10px; text-transform: uppercase; letter-spacing: .8px; }
.kpi-lead-body { display: flex; gap: 20px; align-items: center; position: relative; z-index: 1; }
.kpi-lead-number { font-family: 'Fraunces', serif; font-weight: 600; font-size: 54px; line-height: 1; color: var(--mk-primary-dark); }
.kpi-lead-number small { font-size: 18px; color: var(--mk-text-secondary); font-weight: 500; font-family: 'Inter'; margin-left: 4px; }
.kpi-lead-split { flex: 1; display: flex; flex-direction: column; gap: 8px; }
.kpi-split-row { display: flex; justify-content: space-between; align-items: center; padding: 6px 10px; border-radius: 8px; background: var(--mk-bg); border: 1px solid var(--mk-line-soft); }
.kpi-split-row.ingresos { background: rgba(62,142,94,.06); border-color: rgba(62,142,94,.18); }
.kpi-split-row.egresos { background: rgba(139,26,43,.05); border-color: rgba(139,26,43,.15); }
.kpi-split-row .lbl { font-size: 11px; color: var(--mk-text-secondary); font-weight: 600; display: flex; align-items: center; gap: 6px; text-transform: uppercase; letter-spacing: .6px; }
.kpi-split-row .lbl svg { width: 12px; height: 12px; }
.kpi-split-row .val { font-family: 'Fraunces', serif; font-size: 22px; font-weight: 600; color: var(--mk-ink); }
.kpi-split-row.ingresos .val { color: var(--mk-success); }
.kpi-split-row.egresos .val { color: var(--mk-primary); }

.kpi-card { background: #fff; border: 1px solid var(--mk-line); border-radius: var(--mk-radius-lg); padding: 16px 16px 14px; display: flex; flex-direction: column; gap: 8px; position: relative; overflow: hidden; transition: all .2s; }
.kpi-card:hover { transform: translateY(-2px); box-shadow: var(--mk-shadow); }
.kpi-card::after { content: ''; position: absolute; left: 0; right: 0; bottom: 0; height: 3px; background: var(--mk-accent); opacity: .7; }
.kpi-card.kc-primary::after { background: var(--mk-primary); }
.kpi-card.kc-success::after { background: var(--mk-success); }
.kpi-card.kc-warning::after { background: var(--mk-warning); }
.kpi-card.kc-info::after { background: var(--mk-info); }
.kpi-card-head { display: flex; justify-content: space-between; align-items: center; }
.kpi-card-label { font-size: 10px; font-weight: 700; letter-spacing: 1.4px; text-transform: uppercase; color: var(--mk-text-secondary); }
.kpi-card-icon { width: 30px; height: 30px; border-radius: 8px; background: var(--mk-bg); display: flex; align-items: center; justify-content: center; color: var(--mk-primary); }
.kpi-card-icon svg { width: 15px; height: 15px; }
.kpi-card-value { font-family: 'Fraunces', serif; font-size: 34px; font-weight: 600; line-height: 1; color: var(--mk-ink); }
.kpi-card-value small { font-size: 13px; color: var(--mk-text-secondary); font-weight: 500; font-family: 'Inter'; margin-left: 4px; }
.kpi-card-trend { font-size: 11px; font-weight: 600; display: flex; align-items: center; gap: 4px; }
.kpi-card-trend svg { width: 12px; height: 12px; }
.kpi-card-trend.up { color: var(--mk-success); }
.kpi-card-trend.down { color: var(--mk-danger); }
.kpi-card-trend.neutral { color: var(--mk-text-secondary); }

/* ── Charts row ── */
.charts-row { display: grid; grid-template-columns: 1.5fr 1fr; gap: 14px; }

/* Visits chart */
.visits-body { padding: 18px 22px 22px; }
.visits-plot { display: grid; grid-template-columns: repeat(7, 1fr); gap: 14px; align-items: end; height: 200px; margin-bottom: 14px; padding-bottom: 6px; border-bottom: 1px solid var(--mk-line-soft); }
.visits-col { display: flex; flex-direction: column; align-items: center; gap: 4px; height: 100%; justify-content: flex-end; position: relative; cursor: pointer; }
.visits-bars { display: flex; gap: 3px; width: 100%; height: 100%; align-items: flex-end; justify-content: center; }
.visits-bar { width: 14px; border-radius: 4px 4px 0 0; transition: all .2s; }
.visits-bar.am { background: linear-gradient(180deg, var(--mk-accent-light), var(--mk-accent)); }
.visits-bar.pm { background: linear-gradient(180deg, var(--mk-primary-light), var(--mk-primary)); }
.visits-col:hover .visits-bar { transform: scaleY(1.03); transform-origin: bottom; }
.visits-col.today .visits-bar.pm { background: linear-gradient(180deg, var(--mk-primary), var(--mk-primary-dark)); box-shadow: 0 0 0 2px rgba(139,26,43,.15); }
.visits-col.today::after { content: 'HOY'; position: absolute; top: -22px; left: 50%; transform: translateX(-50%); font-size: 9px; font-weight: 700; color: var(--mk-primary); background: rgba(139,26,43,.1); padding: 2px 6px; border-radius: 4px; letter-spacing: 1px; }
.visits-tooltip { position: absolute; bottom: 100%; left: 50%; transform: translateX(-50%) translateY(-6px); background: var(--mk-ink); color: #fff; padding: 6px 10px; border-radius: 6px; font-size: 10px; white-space: nowrap; font-weight: 600; opacity: 0; pointer-events: none; transition: opacity .15s; z-index: 2; }
.visits-col:hover .visits-tooltip { opacity: 1; }
.visits-dows { display: grid; grid-template-columns: repeat(7, 1fr); gap: 14px; margin-bottom: 12px; }
.visits-dow { text-align: center; font-size: 11px; font-weight: 600; color: var(--mk-text-secondary); text-transform: uppercase; letter-spacing: .5px; }
.visits-dow .dow-count { display: block; font-family: 'Fraunces', serif; font-size: 15px; color: var(--mk-ink); font-weight: 600; margin-top: 2px; }
.visits-legend { display: flex; gap: 16px; justify-content: center; font-size: 11px; color: var(--mk-text-secondary); font-weight: 500; border-top: 1px dashed var(--mk-line); padding-top: 12px; }
.visits-legend span { display: flex; align-items: center; gap: 6px; }
.visits-legend .swatch { width: 14px; height: 4px; border-radius: 2px; }
.chip-toggle { display: inline-flex; background: var(--mk-bg); border: 1px solid var(--mk-line); border-radius: 8px; padding: 3px; }
.chip-toggle button { padding: 4px 10px; border: 0; background: transparent; font-size: 11px; font-weight: 600; color: var(--mk-text-secondary); cursor: pointer; border-radius: 6px; font-family: inherit; transition: all .15s; }
.chip-toggle button.active { background: #fff; color: var(--mk-primary-dark); box-shadow: 0 1px 3px rgba(0,0,0,.06); }

/* Occupancy donut */
.occupancy-body { padding: 18px; display: flex; flex-direction: column; gap: 14px; align-items: center; }
.donut-wrap { position: relative; width: 200px; height: 200px; }
.donut-center { position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; }
.donut-center .dpct { font-family: 'Fraunces', serif; font-size: 40px; font-weight: 600; color: var(--mk-primary-dark); line-height: 1; }
.donut-center .dlbl { font-size: 10px; font-weight: 700; letter-spacing: 1.4px; text-transform: uppercase; color: var(--mk-text-secondary); margin-top: 4px; }
.occupancy-legend { display: flex; gap: 20px; width: 100%; padding-top: 12px; border-top: 1px dashed var(--mk-line); }
.occ-legend-item { flex: 1; display: flex; flex-direction: column; gap: 3px; }
.occ-legend-item .orow { display: flex; align-items: center; gap: 6px; font-size: 11px; font-weight: 600; color: var(--mk-text-secondary); text-transform: uppercase; letter-spacing: .5px; }
.occ-legend-item .orow .bullet { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
.occ-legend-item .onum { font-family: 'Fraunces', serif; font-size: 22px; font-weight: 600; color: var(--mk-ink); }
.occupancy-units { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; width: 100%; margin-top: 4px; }
.unit-cell { padding: 8px 10px; background: var(--mk-bg); border-radius: 8px; border-left: 3px solid var(--mk-primary); }
.unit-cell.accent { border-left-color: var(--mk-accent); }
.unit-cell.info { border-left-color: var(--mk-info); }
.unit-cell .unit-name { font-size: 10px; font-weight: 700; letter-spacing: .8px; color: var(--mk-text-secondary); text-transform: uppercase; }
.unit-cell .unit-cap { font-family: 'Fraunces', serif; font-size: 16px; font-weight: 600; color: var(--mk-ink); margin-top: 2px; }
.unit-cell .unit-cap small { font-size: 11px; color: var(--mk-text-secondary); font-family: 'Inter'; font-weight: 500; }

/* ── Bottom row ── */
.bottom-row { display: grid; grid-template-columns: 1.7fr 1fr; gap: 14px; }

/* Table */
table.mk-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.mk-table thead th { background: var(--mk-bg); text-align: left; padding: 10px 18px; font-size: 10px; text-transform: uppercase; letter-spacing: 1px; color: var(--mk-text-secondary); font-weight: 700; border-bottom: 1px solid var(--mk-line); }
.mk-table tbody td { padding: 12px 18px; border-bottom: 1px solid var(--mk-line-soft); vertical-align: middle; }
.mk-table tbody tr:last-child td { border-bottom: 0; }
.mk-table tbody tr:hover { background: rgba(196,168,130,.06); cursor: pointer; }
.patient-cell { display: flex; align-items: center; gap: 10px; }
.patient-avatar { width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 12px; font-weight: 700; flex-shrink: 0; border: 2px solid #fff; box-shadow: 0 2px 4px rgba(0,0,0,.08); }
.av-c1 { background: linear-gradient(135deg, #8B1A2B, #A52338); }
.av-c2 { background: linear-gradient(135deg, #A68B65, #C4A882); }
.av-c3 { background: linear-gradient(135deg, #3E8E5E, #5AA87A); }
.av-c4 { background: linear-gradient(135deg, #3B6E8F, #5A8AAD); }
.av-c5 { background: linear-gradient(135deg, #6E1422, #A52338); }
.av-c6 { background: linear-gradient(135deg, #C88A3A, #D4A05A); }
.patient-info strong { font-size: 13px; color: var(--mk-ink); font-weight: 600; line-height: 1.2; display: block; }
.patient-info small { font-size: 11px; color: var(--mk-text-secondary); margin-top: 2px; display: block; }
.mk-badge { display: inline-flex; align-items: center; gap: 4px; font-size: 10px; font-weight: 700; padding: 3px 9px; border-radius: 12px; text-transform: uppercase; letter-spacing: .6px; white-space: nowrap; }
.b-voluntario { background: rgba(62,142,94,.12); color: var(--mk-success); }
.b-referido { background: rgba(59,110,143,.12); color: var(--mk-info); }
.b-intervencion { background: rgba(200,138,58,.14); color: #9e6a1f; }
.b-activo { background: rgba(139,26,43,.1); color: var(--mk-primary); }
.b-dtox { background: rgba(182,54,74,.1); color: var(--mk-danger); }
.row-actions { display: flex; gap: 4px; opacity: .4; transition: opacity .15s; }
tr:hover .row-actions { opacity: 1; }
.row-action-btn { width: 28px; height: 28px; border-radius: 7px; background: transparent; border: 1px solid var(--mk-line); display: flex; align-items: center; justify-content: center; color: var(--mk-text-secondary); cursor: pointer; transition: all .15s; }
.row-action-btn:hover { border-color: var(--mk-primary); color: var(--mk-primary); background: #fff; }
.row-action-btn svg { width: 13px; height: 13px; }

/* Activity feed */
.activity-body { padding: 6px 0; }
.activity-item { display: flex; gap: 12px; padding: 12px 18px; border-bottom: 1px solid var(--mk-line-soft); position: relative; }
.activity-item:last-child { border-bottom: 0; }
.activity-timeline { flex-shrink: 0; width: 32px; display: flex; flex-direction: column; align-items: center; }
.activity-dot { width: 26px; height: 26px; border-radius: 50%; background: #fff; border: 2px solid var(--mk-accent); display: flex; align-items: center; justify-content: center; color: var(--mk-accent-dark); z-index: 1; }
.activity-dot svg { width: 12px; height: 12px; }
.activity-dot.primary { border-color: var(--mk-primary); color: var(--mk-primary); background: rgba(139,26,43,.06); }
.activity-dot.success { border-color: var(--mk-success); color: var(--mk-success); background: rgba(62,142,94,.06); }
.activity-dot.warn { border-color: var(--mk-warning); color: var(--mk-warning); background: rgba(200,138,58,.08); }
.activity-item:not(:last-child) .activity-timeline::after { content: ''; position: absolute; top: 38px; bottom: -12px; width: 2px; background: var(--mk-line); left: 30px; }
.activity-content { flex: 1; min-width: 0; }
.activity-title { font-size: 13px; color: var(--mk-ink); line-height: 1.4; }
.activity-meta { font-size: 11px; color: var(--mk-text-secondary); margin-top: 3px; }
.activity-meta .pill { display: inline-flex; align-items: center; gap: 4px; padding: 2px 7px; background: var(--mk-bg); border-radius: 10px; font-weight: 600; }
.activity-time { font-size: 10px; color: var(--mk-text-light); font-weight: 600; text-transform: uppercase; letter-spacing: .8px; white-space: nowrap; flex-shrink: 0; }

/* Referral sources */
.sources-body { padding: 12px 18px 16px; }
.source-row { display: flex; align-items: center; gap: 10px; padding: 10px 0; border-bottom: 1px dashed var(--mk-line-soft); }
.source-row:last-child { border-bottom: 0; }
.source-name { flex: 1; font-size: 12px; font-weight: 500; color: var(--mk-ink); }
.source-bar { flex: 2; height: 8px; background: var(--mk-bg); border-radius: 4px; overflow: hidden; }
.source-bar-fill { height: 100%; background: linear-gradient(90deg, var(--mk-accent), var(--mk-primary)); border-radius: 4px; }
.source-count { font-family: 'Fraunces', serif; font-size: 15px; font-weight: 600; color: var(--mk-primary-dark); width: 40px; text-align: right; }

/* Right column stack */
.right-col { display: flex; flex-direction: column; gap: 14px; }

/* Scrollbar */
::-webkit-scrollbar { width: 6px; height: 6px; }
::-webkit-scrollbar-track { background: transparent; }
::-webkit-scrollbar-thumb { background: var(--mk-line); border-radius: 3px; }
::-webkit-scrollbar-thumb:hover { background: var(--mk-accent); }

/* Responsive */
@media (max-width: 1280px) {
  .kpi-hero-row { grid-template-columns: 1fr 1fr 1fr; }
  .kpi-lead { grid-column: 1 / -1; }
  .charts-row, .bottom-row { grid-template-columns: 1fr; }
}
@media (max-width: 768px) {
  .ads-body { padding: 14px 16px 32px; }
  .ads-page-header { padding: 14px 16px 0; }
  .ads-tabs { margin: 0 -16px; padding: 0 16px; }
  .kpi-hero-row { grid-template-columns: 1fr 1fr; }
}
</style>
@endpush

@section('content')
<div x-data="adsDash()" x-init="init()">

  {{-- ── Page Header ── --}}
  <header class="ads-page-header">
    <div class="wx-stripe"></div>
    <div class="ads-header-row" style="padding-top:14px">
      <div>
        <nav class="ads-crumb" aria-label="Breadcrumb">
          <a href="{{ route('dashboard') }}">Inicio</a>
          <span class="sep">›</span>
          <span style="color:var(--mk-primary);font-weight:600">Panel de Admisiones</span>
        </nav>
        <h1>Panel de Admisiones<span class="wx-diamond" aria-hidden="true"></span></h1>
        <p class="ads-subtitle">Pulso diario del Departamento de Admisiones · {{ \Carbon\Carbon::now()->isoFormat('MMMM YYYY') }}</p>
      </div>
      <div class="ads-header-actions">
        <div class="ads-search" role="search">
          <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          <input type="text" placeholder="Buscar paciente, folio, unidad…" aria-label="Buscar">
        </div>
        <button class="ads-icon-btn" title="Notificaciones" type="button">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
          <span class="ndot"></span>
        </button>
        <button class="ads-icon-btn" title="Ajustes" type="button">
          <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9z"/></svg>
        </button>
        <a href="{{ route('ADS.Pacientes.create') }}" class="ads-btn ads-btn-primary">
          <svg viewBox="0 0 24 24" aria-hidden="true" style="width:14px;height:14px"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
          Nuevo paciente
        </a>
      </div>
    </div>

    <nav class="ads-tabs" role="tablist" aria-label="Secciones de admisiones">
      <div class="ads-tab active" role="tab" aria-selected="true">
        <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
        Vista general
      </div>
      <a href="{{ route('ADS.Admisiones.index') }}" class="ads-tab" role="tab" aria-selected="false">
        <svg viewBox="0 0 24 24"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
        Expedientes abiertos
        <span class="count">{{ $kpis['expedientes_abiertos'] }}</span>
      </a>
      <div class="ads-tab" role="tab" aria-selected="false">
        <svg viewBox="0 0 24 24"><path d="M6 2h12v4a6 6 0 0 1-3 5l-3 1-3-1a6 6 0 0 1-3-5V2z"/><path d="M6 22h12v-4a6 6 0 0 0-3-5l-3-1-3 1a6 6 0 0 0-3 5v4z"/></svg>
        Pre-diagnósticos
        <span class="count">{{ $kpis['prediagnosticos'] }}</span>
      </div>
      <a href="{{ route('ADS.Citas.index') }}" class="ads-tab" role="tab" aria-selected="false">
        <svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
        Registro de llamadas
      </a>
      <div class="ads-tab" role="tab" aria-selected="false">
        <svg viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
        Indicadores
      </div>
    </nav>
  </header>

  {{-- ── Page Body ── --}}
  <div class="ads-body">

    {{-- ── KPI Hero Row ── --}}
    <div class="kpi-hero-row">

      {{-- Lead card: Movimiento mensual --}}
      <div class="kpi-lead">
        <div class="kpi-lead-top">
          <div class="kpi-lead-label">Movimiento mensual · {{ \Carbon\Carbon::now()->isoFormat('MMMM YYYY') }}</div>
          <div class="kpi-lead-period">Mensual</div>
        </div>
        <div class="kpi-lead-body">
          <div>
            <div class="kpi-lead-number">{{ $kpis['neto'] }}<small>neto</small></div>
            <div style="font-size:11px;color:var(--mk-text-secondary);font-weight:600;text-transform:uppercase;letter-spacing:.8px;margin-top:6px">Balance del mes</div>
          </div>
          <div class="kpi-lead-split">
            <div class="kpi-split-row ingresos">
              <div class="lbl">
                <svg viewBox="0 0 24 24"><polyline points="18 15 12 9 6 15"/></svg>
                Ingresos
              </div>
              <div class="val">{{ $kpis['ingresos'] }}</div>
            </div>
            <div class="kpi-split-row egresos">
              <div class="lbl">
                <svg viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
                Egresos
              </div>
              <div class="val">{{ $kpis['egresos'] }}</div>
            </div>
          </div>
        </div>
      </div>

      {{-- Citas pendientes --}}
      <div class="kpi-card kc-warning">
        <div class="kpi-card-head">
          <span class="kpi-card-label">Citas pendientes</span>
          <div class="kpi-card-icon">
            <svg viewBox="0 0 24 24"><path d="M6 2h12v4a6 6 0 0 1-3 5l-3 1-3-1a6 6 0 0 1-3-5V2z"/><path d="M6 22h12v-4a6 6 0 0 0-3-5l-3-1-3 1a6 6 0 0 0-3 5v4z"/></svg>
          </div>
        </div>
        <div class="kpi-card-value">{{ $kpis['citas_hoy'] }}<small>hoy</small></div>
        <div class="kpi-card-trend neutral">Próxima: {{ $kpis['proxima_cita'] ?? '—' }}</div>
      </div>

      {{-- Voluntarios --}}
      <div class="kpi-card kc-success">
        <div class="kpi-card-head">
          <span class="kpi-card-label">Voluntarios</span>
          <div class="kpi-card-icon" style="background:rgba(62,142,94,.1);color:var(--mk-success)">
            <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          </div>
        </div>
        <div class="kpi-card-value">{{ $kpis['voluntarios'] }}</div>
        <div class="kpi-card-trend up">
          <svg viewBox="0 0 24 24"><polyline points="18 15 12 9 6 15"/></svg>
          +3 vs. mes anterior
        </div>
      </div>

      {{-- Referidos --}}
      <div class="kpi-card kc-info">
        <div class="kpi-card-head">
          <span class="kpi-card-label">Referidos</span>
          <div class="kpi-card-icon" style="background:rgba(59,110,143,.1);color:var(--mk-info)">
            <svg viewBox="0 0 24 24"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/></svg>
          </div>
        </div>
        <div class="kpi-card-value">{{ $kpis['referidos'] }}</div>
        <div class="kpi-card-trend neutral">2 externos · 2 hospitales</div>
      </div>

      {{-- Intervención --}}
      <div class="kpi-card kc-primary">
        <div class="kpi-card-head">
          <span class="kpi-card-label">Intervención</span>
          <div class="kpi-card-icon" style="background:rgba(139,26,43,.1);color:var(--mk-primary)">
            <svg viewBox="0 0 24 24"><path d="M12 2a4.5 4.5 0 0 0-4.5 4.5c0 .26.02.5.07.75A3.5 3.5 0 0 0 4 10.5c0 1 .4 1.9 1 2.55A3 3 0 0 0 6 18c0 1.5 1.5 3 3 3v0c1.65 0 3-1 3-3V4.5A2.5 2.5 0 0 0 12 2z"/></svg>
          </div>
        </div>
        <div class="kpi-card-value">{{ $kpis['intervenciones'] }}</div>
        <div class="kpi-card-trend up">
          <svg viewBox="0 0 24 24"><polyline points="18 15 12 9 6 15"/></svg>
          +2 esta semana
        </div>
      </div>
    </div>

    {{-- ── Charts Row ── --}}
    <div class="charts-row">

      {{-- Visits Chart --}}
      <div class="ads-card">
        <div class="ads-card-head">
          <h3>
            <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            Visitas esta semana
          </h3>
          <div class="head-meta">
            <span>Total: <strong style="color:var(--mk-ink);font-family:'Fraunces',serif;font-size:14px" x-text="totalVisitas()"></strong></span>
            <div class="chip-toggle">
              <template x-for="p in ['Semana','Mes','Trimestre']">
                <button :class="p === period ? 'active' : ''" @click="period = p" x-text="p" type="button"></button>
              </template>
            </div>
          </div>
        </div>
        <div class="visits-body">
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

      {{-- Occupancy Donut --}}
      <div class="ads-card">
        <div class="ads-card-head">
          <h3>
            <svg viewBox="0 0 24 24"><path d="M2 9V6a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v3"/><path d="M2 18h20"/><path d="M2 22V9h20v13"/><circle cx="7" cy="13" r="1.5"/></svg>
            Ocupación de camas
          </h3>
          <a href="{{ route('ADS.Admisiones.index') }}" class="ads-btn ads-btn-sm ads-btn-ghost" style="display:inline-flex;align-items:center;gap:6px;">
            Ver detalle
            <svg viewBox="0 0 24 24" style="width:12px;height:12px"><polyline points="9 18 15 12 9 6"/></svg>
          </a>
        </div>
        <div class="occupancy-body">
          @php
            $donutR    = 89;
            $donutC    = round(2 * M_PI * $donutR, 1);   // ≈559.2
            $pctFilled = max(0, min(100, $kpis['ocupacion']));
            $dashFill  = round($pctFilled / 100 * $donutC, 1);
            $dashEmpty = round($donutC - $dashFill, 1);
          @endphp
          <div class="donut-wrap">
            <svg width="200" height="200" style="transform:rotate(-90deg)">
              <circle cx="100" cy="100" r="{{ $donutR }}" stroke="#E8DFD2" stroke-width="22" fill="none"/>
              @if($dashEmpty > 0)
              <circle cx="100" cy="100" r="{{ $donutR }}" stroke="#C4A882" stroke-width="22" fill="none"
                stroke-dasharray="{{ $dashEmpty }} {{ $dashFill }}"
                stroke-dashoffset="-{{ $dashFill }}" stroke-linecap="round"/>
              @endif
              @if($dashFill > 0)
              <circle cx="100" cy="100" r="{{ $donutR }}" stroke="url(#donutGrad)" stroke-width="22" fill="none"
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
              <div class="orow">
                <span class="bullet" style="background:var(--mk-primary)"></span>Ocupadas
              </div>
              <div class="onum">{{ $kpis['camas_ocupadas'] }}<small style="font-size:12px;color:var(--mk-text-secondary);font-family:'Inter';font-weight:500;margin-left:4px">/ {{ $kpis['camas_total'] }}</small></div>
            </div>
            <div class="occ-legend-item">
              <div class="orow">
                <span class="bullet" style="background:var(--mk-accent)"></span>Disponibles
              </div>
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
    </div>

    {{-- ── Bottom Row ── --}}
    <div class="bottom-row">

      {{-- Ingresos recientes table --}}
      <div class="ads-card">
        <div class="ads-card-head">
          <h3>
            <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            Ingresos recientes
          </h3>
          <div class="head-meta">
            <a href="{{ route('ADS.Admisiones.index') }}" style="color:var(--mk-primary);font-weight:600;text-decoration:none;font-size:12px;display:inline-flex;align-items:center;gap:4px">
              Ver todos ({{ $kpis['total_ingresos'] }})
              <svg viewBox="0 0 24 24" style="width:12px;height:12px"><polyline points="9 18 15 12 9 6"/></svg>
            </a>
          </div>
        </div>
        <div>
          <table class="mk-table">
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
                  <div style="font-size:13px;font-weight:600;color:var(--mk-ink)">{{ $p['unidad'] }}</div>
                  <div style="font-size:11px;color:var(--mk-text-secondary);font-family:'Fraunces',serif;font-weight:600;margin-top:2px">Cama {{ $p['cama'] }}</div>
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
                      <svg viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                    <button class="row-action-btn" title="Más opciones" type="button">
                      <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="1"/><circle cx="12" cy="5" r="1"/><circle cx="12" cy="19" r="1"/></svg>
                    </button>
                  </div>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>

      {{-- Right column: Activity + Sources --}}
      <div class="right-col">

        {{-- Activity feed --}}
        <div class="ads-card">
          <div class="ads-card-head">
            <h3>
              <svg viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
              Actividad reciente
            </h3>
          </div>
          <div class="activity-body">

            <div class="activity-item">
              <div class="activity-timeline">
                <div class="activity-dot success">
                  <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                </div>
              </div>
              <div class="activity-content">
                <div class="activity-title"><strong>Dra. Karla González</strong> aprobó valoración de <strong>Axel Rivera</strong>.</div>
                <div class="activity-meta"><span class="pill">MK-2026-050 · Valoración inicial</span></div>
              </div>
              <div class="activity-time">hace 8 min</div>
            </div>

            <div class="activity-item">
              <div class="activity-timeline">
                <div class="activity-dot primary">
                  <svg viewBox="0 0 24 24"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
                </div>
              </div>
              <div class="activity-content">
                <div class="activity-title">Nuevo <strong>estudio socioeconómico</strong> cargado para <strong>Valeria Ortiz</strong>.</div>
                <div class="activity-meta"><span class="pill">MK-2026-048 · Trabajo Social</span></div>
              </div>
              <div class="activity-time">hace 24 min</div>
            </div>

            <div class="activity-item">
              <div class="activity-timeline">
                <div class="activity-dot warn">
                  <svg viewBox="0 0 24 24"><path d="M2 9V6a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v3"/><path d="M2 18h20"/><path d="M2 22V9h20v13"/><circle cx="7" cy="13" r="1.5"/></svg>
                </div>
              </div>
              <div class="activity-content">
                <div class="activity-title">Cama <strong>U1-12</strong> reasignada. Traslado de <strong>H. Medina</strong> a Unidad 1.</div>
                <div class="activity-meta"><span class="pill">Unidad 1 · Ocupación 83%</span></div>
              </div>
              <div class="activity-time">hace 1h</div>
            </div>

            <div class="activity-item">
              <div class="activity-timeline">
                <div class="activity-dot primary">
                  <svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                </div>
              </div>
              <div class="activity-content">
                <div class="activity-title">Llamada registrada: familia de <strong>R. Santana</strong> confirma intervención.</div>
                <div class="activity-meta"><span class="pill">Admisiones · Intervención</span></div>
              </div>
              <div class="activity-time">hace 2h</div>
            </div>

            <div class="activity-item">
              <div class="activity-timeline">
                <div class="activity-dot warn">
                  <svg viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12" y2="17.01"/></svg>
                </div>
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
        <div class="ads-card">
          <div class="ads-card-head">
            <h3>
              <svg viewBox="0 0 24 24"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
              Fuentes de referencia
            </h3>
            <span class="head-meta">{{ \Carbon\Carbon::now()->isoFormat('MMMM') }}</span>
          </div>
          <div class="sources-body">
            @php
            $sources = [
              ['name' => 'Autorreferida / Familia', 'count' => 15],
              ['name' => 'Clínica Sierra Madre',   'count' =>  8],
              ['name' => 'Hospital Regional Tepic', 'count' =>  6],
              ['name' => 'Centros de integración A.C.', 'count' => 4],
              ['name' => 'A.A. Grupo Esperanza',   'count' =>  3],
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

  </div>{{-- /ads-body --}}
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
