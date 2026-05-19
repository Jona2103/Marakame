@extends('layouts.clinical')
@section('title', 'Admisiones')
@section('page-title', 'Ingresos y Egresos')

@push('styles')
<style>
.wx-diamond {
  display: inline-block; width: 6px; height: 6px;
  background: var(--mk-accent); transform: rotate(45deg);
  margin: 0 6px; vertical-align: middle;
}

/* ── Stats header pills ── */
.adm-stat-pill {
  display: inline-flex; align-items: center; gap: 8px;
  padding: 5px 14px; border-radius: 20px;
  background: var(--mk-bg); border: 1px solid #DEE2E6;
  font-size: 12px; font-weight: 600; color: var(--mk-text-secondary);
}
.adm-stat-pill .snum { font-size: 17px; font-weight: 800; color: var(--mk-text); line-height: 1; }
.adm-stat-pill.sp-success { background: rgba(62,142,94,.07); border-color: rgba(62,142,94,.2); }
.adm-stat-pill.sp-success .snum { color: var(--mk-success); }
.adm-stat-pill.sp-warning { background: rgba(200,138,58,.07); border-color: rgba(200,138,58,.22); }
.adm-stat-pill.sp-warning .snum { color: var(--mk-warning); }

/* ── Filter active chips ── */
.filter-chips-row {
  display: flex; align-items: center; gap: 6px; flex-wrap: wrap;
  padding: 8px 0 0; border-top: 1px solid #F0F0F0; margin-top: 10px;
}
.filter-chip-label {
  font-size: 11px; font-weight: 600; color: var(--mk-text-secondary);
}
.filter-chip {
  display: inline-flex; align-items: center; gap: 4px;
  padding: 2px 9px; border-radius: 20px;
  font-size: 11px; font-weight: 600;
  background: rgba(139,26,43,0.06);
  border: 1px solid rgba(139,26,43,0.18);
  color: var(--mk-primary); white-space: nowrap;
}

/* ── Search bar ── */
.adm-search {
  display: flex; align-items: center; gap: 8px;
  background: var(--mk-bg); border: 1px solid #DEE2E6;
  border-radius: var(--mk-radius); padding: 8px 12px; flex: 1; max-width: 380px;
}
.adm-search input {
  border: 0; background: transparent; outline: 0;
  font-size: 13px; flex: 1; font-family: inherit; color: var(--mk-text);
}
.adm-search input::placeholder { color: var(--mk-text-light); }

/* ── Action icon buttons ── */
.act-row { display: flex; gap: 4px; opacity: 1; justify-content: center; }
/* Secondary actions muted at rest; primary (eye, socio, pago) always full */
tr:not(:hover) .act-btn.ab-edit    { opacity: .45; }
tr:not(:hover) .act-btn.ab-overflow { opacity: .45; }
tr:hover .act-btn.ab-edit,
tr:hover .act-btn.ab-overflow      { opacity: 1; transition: opacity .15s; }
.act-btn {
  width: 30px; height: 30px; border-radius: 8px; background: transparent;
  border: 1px solid #E2E2E2; display: inline-flex; align-items: center;
  justify-content: center; color: var(--mk-text-secondary); cursor: pointer;
  transition: all .15s; text-decoration: none; font-size: 12px; flex-shrink: 0;
}
.act-btn:hover            { border-color: var(--mk-primary); color: var(--mk-primary); background: rgba(139,26,43,.05); }
.act-btn.ab-edit:hover    { border-color: #6c757d; color: #6c757d; background: rgba(108,117,125,.06); }
.act-btn.ab-socio:hover   { border-color: #0d6efd; color: #0d6efd; background: rgba(13,110,253,.05); }
.act-btn.ab-socio-ok:hover{ border-color: #0d6efd; color: #0d6efd; background: rgba(13,110,253,.05); }
.act-btn.ab-pdf:hover     { border-color: #dc3545; color: #dc3545; background: rgba(220,53,69,.05); }
.act-btn.ab-pdf-ok:hover  { border-color: var(--mk-success); color: var(--mk-success); background: rgba(25,135,84,.05); }
.act-btn.ab-off           { opacity: .28 !important; cursor: not-allowed; pointer-events: none; }
.act-btn.ab-paid          { border-color: var(--mk-success); color: var(--mk-success); background: rgba(21,128,61,.10); cursor: default; }
.act-btn.ab-paid:hover    { border-color: var(--mk-success); color: var(--mk-success); background: rgba(21,128,61,.18); }
.act-btn.ab-pending       { border-color: #d97706; color: #d97706; background: rgba(217,119,6,.10); cursor: default; }
.act-btn.ab-pending:hover { border-color: #d97706; color: #d97706; background: rgba(217,119,6,.18); }

/* ── Table cell helpers ── */
.cell-folio   { font-size: 13px; font-weight: 700; color: var(--mk-primary); letter-spacing: .3px; }
.cell-name    { font-size: 13px; font-weight: 600; color: var(--mk-text);
                display: block; max-width: 190px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.cell-sub     { font-size: 11px; color: var(--mk-text-secondary); margin-top: 2px; }
.cell-date    { font-size: 12px; color: var(--mk-text-secondary); font-weight: 500; }
.cell-author  { font-size: 12px; color: var(--mk-text-secondary); font-weight: 600;
                display: block; max-width: 130px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }

/* ── Responsive ── */
@media (max-width: 576px) {
  .adm-search { max-width: 100%; }
}

/* ── vf date-filter pills (shared with valoracion-medica) ── */
.vf-filter-bar { display:flex; flex-wrap:wrap; align-items:center; gap:10px; }
.vf-filter-label { font-size:12px; font-weight:600; color:#6C757D; letter-spacing:.2px; white-space:nowrap; }
.vf-pills { display:flex; border:1.5px solid #DEE2E6; border-radius:8px; overflow:hidden; }
.vf-pill { background:transparent; border:none; border-right:1.5px solid #DEE2E6; padding:5px 14px; font-size:13px; font-weight:500; color:#6C757D; cursor:pointer; line-height:1.5; transition:background .18s,color .18s; white-space:nowrap; }
.vf-pill:last-child { border-right:none; }
.vf-pill:hover:not(.vf-pill--active) { background:rgba(139,26,43,.05); color:#8B1A2B; }
.vf-pill--active { background:#8B1A2B; color:#fff; font-weight:600; }
.vf-divider { width:1px; height:22px; background:#DEE2E6; flex-shrink:0; }
.vf-inputs-row { display:flex; flex-wrap:wrap; align-items:center; gap:8px; }
.vf-date-input { border:1.5px solid #DEE2E6; border-radius:8px; padding:5px 10px; font-size:13px; color:#212529; background:#fff; outline:none; transition:border-color .2s,box-shadow .2s; cursor:pointer; }
.vf-date-input:focus { border-color:#8B1A2B; box-shadow:0 0 0 3px rgba(139,26,43,.12); }
.vf-range-dash { color:#ADB5BD; font-size:13px; font-weight:500; user-select:none; }
.vf-clear-chip { display:inline-flex; align-items:center; gap:5px; background:transparent; border:1.5px solid #DEE2E6; border-radius:20px; color:#6C757D; font-size:12px; font-weight:500; padding:4px 12px; cursor:pointer; line-height:1.5; transition:border-color .18s,color .18s,background .18s; white-space:nowrap; }
.vf-clear-chip:hover { border-color:#8B1A2B; color:#8B1A2B; background:rgba(139,26,43,.04); }

/* ── Etapa badge ── */
.etapa-badge {
  display: inline-flex; align-items: center; gap: 5px;
  padding: 3px 9px; border-radius: 20px;
  font-size: 11px; font-weight: 600; white-space: nowrap;
  border: 1px solid transparent; cursor: default;
}
.etapa-dot {
  width: 6px; height: 6px; border-radius: 50%; flex-shrink: 0;
}
[x-cloak] { display: none !important; }

/* ── Overflow action menu ── */
.act-overflow-menu {
  position: absolute; right: 0; top: calc(100% + 4px);
  z-index: 50; background: var(--mk-bg-card); border: 1px solid #E9ECEF;
  border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,.1);
  padding: 4px; min-width: 196px;
}
.overflow-item {
  display: flex; align-items: center;
  padding: 7px 12px; font-size: 12px; font-weight: 500; color: var(--mk-text);
  text-decoration: none; border-radius: 6px; white-space: nowrap; transition: background .12s;
}
.overflow-item:hover:not(.overflow-status) { background: var(--mk-bg); }
.overflow-status { cursor: default; color: var(--mk-text-secondary); }
</style>
@endpush

@php
// Grupos semánticos con paleta Marakame (4 grupos, no 7 colores individuales):
// Inicial (1-2): dorado wixárika — apertura institucional
// Evaluación (3-5): ámbar institucional — proceso activo, atención requerida
// Ingreso (6-7): guinda Marakame — la institución recibe
// Redireccionado: rojo semántico (fuera de este array)
$etapas = [
    1 => ['label' => 'Solicitar información',  'color' => '#7A5A2A', 'bg' => 'rgba(196,168,130,0.11)'],
    2 => ['label' => 'Cita de primera vez',    'color' => '#7A5A2A', 'bg' => 'rgba(196,168,130,0.11)'],
    3 => ['label' => 'Valoración médica',      'color' => '#92600A', 'bg' => 'rgba(217,119,6,0.10)'],
    4 => ['label' => 'Estudio socioeconómico', 'color' => '#92600A', 'bg' => 'rgba(217,119,6,0.10)'],
    5 => ['label' => 'Laboratoriales',         'color' => '#92600A', 'bg' => 'rgba(217,119,6,0.10)'],
    6 => ['label' => 'Cita de ingreso',        'color' => '#7A1524', 'bg' => 'rgba(139,26,43,0.08)'],
    7 => ['label' => 'Firma de documentos',    'color' => '#7A1524', 'bg' => 'rgba(139,26,43,0.08)'],
];
@endphp

@section('content')


{{-- ── Page Header ── --}}
<div class="page-header">
  <div class="wx-stripe"></div>
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
    <div>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item"><a href="{{ route('ADS.dashboard') }}">Admisiones</a></li>
          <li class="breadcrumb-item active">Ingresos y Egresos</li>
        </ol>
      </nav>
      <h1>Ingresos y Egresos <span class="wx-diamond" aria-hidden="true"></span></h1>
      <div class="d-flex gap-2 mt-2 flex-wrap">
        <div class="adm-stat-pill">
          <span class="snum">{{ $llamadas->total() }}</span>
          @if(request('search') || request('status') || request('etapa'))
            Resultados filtrados
          @else
            Registros totales
          @endif
        </div>
        <div class="adm-stat-pill sp-success">
          <span class="snum">{{ count($idsConSocio) }}</span>
          Con socioec.
        </div>
        <div class="adm-stat-pill sp-warning">
          <span class="snum">{{ $llamadas->total() - count($idsConSocio) }}</span>
          Sin socioec.
        </div>
      </div>
    </div>
    <div class="d-flex gap-2">
      @canmodule('admissions', 'full')
      <a href="{{ route('ADS.Estadisticas.index') }}" class="btn btn-outline-mk">
        <i class="fas fa-chart-bar me-2"></i>Estadísticas
      </a>
      @endcanmodule
      @canWrite
      <a href="{{ route('ADS.Admisiones.create') }}" class="btn btn-primary-mk">
        <i class="fas fa-plus me-2"></i>Nuevo Ingreso
      </a>
      @endcanWrite
    </div>
  </div>
</div>

@if($errors->any())
<div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
  <i class="fas fa-exclamation-triangle me-2"></i><strong>Errores de validación:</strong>
  <ul class="mb-0 mt-1">
    @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
  </ul>
  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

{{-- ── Filtros ── --}}
@php
  $fechaModoReq  = request('fecha_modo', '');
  $fechaDiaReq   = request('fecha_dia', '');
  $fechaDesdeReq = request('fecha_desde', '');
  $fechaHastaReq = request('fecha_hasta', '');
  $hayFiltroFecha = !empty($fechaModoReq);
  $hayFiltroOtro  = request('search') || request('status') || request('etapa');
  $hayFiltro      = $hayFiltroFecha || $hayFiltroOtro;
@endphp
<div class="content-card mb-3 animate-in"
     x-data="{
       modo:  '{{ $fechaModoReq ?: 'todos' }}',
       fecha: '{{ $fechaDiaReq }}',
       desde: '{{ $fechaDesdeReq }}',
       hasta: '{{ $fechaHastaReq }}',
       hoy:   new Date().toISOString().slice(0,10),
     }">
  <div class="card-body py-3">
    <form method="GET" action="{{ route('ADS.Admisiones.index') }}"
          class="d-flex flex-column gap-2">

      {{-- ── Barra de período ── --}}
      <div class="vf-filter-bar" style="padding:0 0 12px;border-bottom:1px solid #F0F0F0;">
        <span class="vf-filter-label">Período</span>
        <div class="vf-pills" role="group" aria-label="Filtro por período">
          <button type="button" class="vf-pill" :class="{'vf-pill--active': modo==='todos'}" @click="modo='todos'">Todos</button>
          <button type="button" class="vf-pill" :class="{'vf-pill--active': modo==='hoy'}"   @click="modo='hoy'">Hoy</button>
          <button type="button" class="vf-pill" :class="{'vf-pill--active': modo==='dia'}"   @click="modo='dia'">Día</button>
          <button type="button" class="vf-pill" :class="{'vf-pill--active': modo==='rango'}" @click="modo='rango'">Rango</button>
        </div>
        <div class="vf-divider" x-show="modo==='dia' || modo==='rango'" x-cloak></div>
        <div x-show="modo==='dia'" x-cloak class="vf-inputs-row">
          <input type="date" x-model="fecha" class="vf-date-input" :max="hoy">
        </div>
        <div x-show="modo==='rango'" x-cloak class="vf-inputs-row">
          <input type="date" x-model="desde" class="vf-date-input" :max="hoy">
          <span class="vf-range-dash">—</span>
          <input type="date" x-model="hasta" class="vf-date-input" :min="desde" :max="hoy">
        </div>
        <template x-if="modo !== 'todos'">
          <button type="button" @click="modo='todos'; fecha=''; desde=''; hasta=''" class="vf-clear-chip">
            <svg width="9" height="9" viewBox="0 0 9 9" fill="none" aria-hidden="true">
              <path d="M1 1l7 7M8 1L1 8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
            </svg>
            Limpiar período
          </button>
        </template>
        {{-- Hidden inputs — submitted with the form, bound to Alpine state --}}
        <input type="hidden" name="fecha_modo"  :value="modo === 'todos' ? '' : modo">
        <input type="hidden" name="fecha_dia"   :value="fecha">
        <input type="hidden" name="fecha_desde" :value="desde">
        <input type="hidden" name="fecha_hasta" :value="hasta">
      </div>

      {{-- ── Búsqueda + etapa + status ── --}}
      <div class="d-flex gap-2 align-items-center flex-wrap">
        <div class="adm-search">
          <i class="fas fa-search" style="color:var(--mk-text-light);font-size:13px;flex-shrink:0;"></i>
          <input type="text" name="search" value="{{ request('search') }}"
                 placeholder="Buscar por folio, nombre o solicitante…"
                 maxlength="120" autocomplete="off">
        </div>
        <div class="d-flex gap-2 align-items-center ms-auto flex-wrap">
          <select name="etapa" class="form-select"
                  style="width:auto;min-width:210px;font-size:13px;">
            <option value="">Todas las etapas</option>
            @foreach($etapas as $num => $e)
              <option value="{{ $num }}" {{ request('etapa') == $num ? 'selected' : '' }}>
                {{ $num }}. {{ $e['label'] }}
              </option>
            @endforeach
            <option value="redireccionado" {{ request('etapa') === 'redireccionado' ? 'selected' : '' }}>
              ↪ Redireccionados
            </option>
          </select>
          <select name="status" class="form-select"
                  style="width:auto;min-width:150px;font-size:13px;">
            <option value="">Todos los estados</option>
            <option value="activo"  {{ request('status') === 'activo'  ? 'selected' : '' }}>Activo</option>
            <option value="cerrado" {{ request('status') === 'cerrado' ? 'selected' : '' }}>Cerrado</option>
          </select>
          <button type="submit" class="btn btn-outline-mk">Filtrar</button>
          @if($hayFiltro)
            <a href="{{ route('ADS.Admisiones.index') }}"
               class="btn btn-outline-secondary" style="font-size:13px;">
              <i class="fas fa-times me-1"></i>Limpiar
            </a>
          @endif
        </div>
      </div>
    </form>

    {{-- ── Chips de filtros activos ── --}}
    @if($hayFiltro)
      @php
        $etapaVal = request('etapa');
        $etapaChipLabel = null;
        if ($etapaVal === 'redireccionado') {
            $etapaChipLabel = 'Redireccionados';
        } elseif ($etapaVal && isset($etapas[(int)$etapaVal])) {
            $etapaChipLabel = 'Etapa ' . $etapaVal . ': ' . $etapas[(int)$etapaVal]['label'];
        }
        $statusLabels = ['activo' => 'Activo', 'cerrado' => 'Cerrado'];
        $fechaModoLabels = ['hoy' => 'Hoy', 'dia' => 'Día: ' . $fechaDiaReq, 'rango' => 'Del ' . $fechaDesdeReq . ' al ' . $fechaHastaReq];
      @endphp
      <div class="filter-chips-row">
        <span class="filter-chip-label">Filtrando por:</span>
        @if($hayFiltroFecha && isset($fechaModoLabels[$fechaModoReq]))
          <span class="filter-chip">
            <i class="fas fa-calendar" style="font-size:9px;opacity:.6;"></i>
            {{ $fechaModoLabels[$fechaModoReq] }}
          </span>
        @endif
        @if(request('search'))
          <span class="filter-chip">
            <i class="fas fa-search" style="font-size:9px;opacity:.6;"></i>
            "{{ Str::limit(request('search'), 28) }}"
          </span>
        @endif
        @if($etapaChipLabel)
          <span class="filter-chip">{{ $etapaChipLabel }}</span>
        @endif
        @if(request('status') && isset($statusLabels[request('status')]))
          <span class="filter-chip">{{ $statusLabels[request('status')] }}</span>
        @endif
      </div>
    @endif
  </div>
</div>

{{-- ── Tabla ── --}}
<div class="content-card animate-in animate-delay-1">
  <div class="card-body p-0">
    <div class="table-container">
      <table class="table mk-table mb-0">
        <thead>
          <tr>
            <th style="width:110px;">Folio</th>
            <th>Solicitante</th>
            <th>Aspirante</th>
            <th style="width:100px;">Fecha</th>
            <th>Atendió</th>
            <th style="width:210px;">Etapa del proceso</th>
            <th style="width:140px;text-align:center;">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @forelse($llamadas as $llamada)
          @php
            $esRedireccionado = !empty($llamada->redireccionado);
            $etapaNum  = max(1, min(7, (int) ($llamada->etapa ?? 1)));
            $etapaInfo = $etapas[$etapaNum];
          @endphp
          <tr>
            <td><span class="cell-folio">{{ $llamada->folio }}</span></td>

            <td>
              <span class="cell-name" title="{{ $llamada->solicitante_nombre ?? '' }}">{{ $llamada->solicitante_nombre ?? '—' }}</span>
            </td>

            <td>
              <span class="cell-name" title="{{ $llamada->aspirante_nombre ?? '' }}">{{ $llamada->aspirante_nombre ?? '—' }}</span>
            </td>

            <td>
              <span class="cell-date">
                {{ $llamada->fecha
                    ? \Carbon\Carbon::parse($llamada->fecha)->format('d/m/Y')
                    : '—' }}
              </span>
            </td>

            <td>
              <span class="cell-author">{{ $llamada->quien_atendio ?? '—' }}</span>
            </td>

            {{-- ── Etapa (solo lectura) ── --}}
            <td>
              @if($llamada->id_aspirante)
                @if($esRedireccionado)
                  <span class="etapa-badge"
                        style="background:rgba(220,53,69,.10);color:#dc3545;border-color:#dc354544;cursor:default;">
                    <span class="etapa-dot" style="background:#dc3545"></span>
                    Redireccionado
                  </span>
                @else
                  <span class="etapa-badge"
                        style="background:{{ $etapaInfo['bg'] }};color:{{ $etapaInfo['color'] }};border-color:{{ $etapaInfo['color'] }}44;cursor:default;">
                    <span class="etapa-dot" style="background:{{ $etapaInfo['color'] }}"></span>
                    {{ $etapaNum }}. {{ $etapaInfo['label'] }}
                  </span>
                @endif
              @else
                <span class="cell-date" style="color:var(--mk-text-light);">—</span>
              @endif
            </td>

            <td style="position:relative;overflow:visible;">
              <div class="act-row">
                {{-- Ver detalle --}}
                <a href="{{ route('ADS.Admisiones.show', $llamada->id_llamada) }}"
                   class="act-btn" title="Ver detalle">
                  <i class="fas fa-eye"></i>
                </a>

                {{-- Editar --}}
                @canWrite
                <a href="{{ route('ADS.Admisiones.editLlamada', $llamada->id_llamada) }}"
                   class="act-btn ab-edit" title="Editar registro">
                  <i class="fas fa-pen"></i>
                </a>
                @endcanWrite

                {{-- Estudio socioeconómico (solo cuando aplica) --}}
                @canWrite
                @if(isset($idsConSocio[$llamada->id_llamada]))
                  <a href="{{ route('ADS.Admisiones.socioeconomico.editar', $llamada->id_llamada) }}"
                     class="act-btn ab-socio-ok" title="Editar estudio socioeconómico">
                    <i class="fas fa-clipboard-check"></i>
                  </a>
                @elseif($etapaNum >= 4 && !$esRedireccionado)
                  <a href="{{ route('ADS.Admisiones.socioeconomico.crear', $llamada->id_llamada) }}"
                     class="act-btn ab-socio" title="Crear estudio socioeconómico">
                    <i class="fas fa-clipboard-list"></i>
                  </a>
                @endif
                @endcanWrite

                {{-- Indicador de pago (display-only) --}}
                @if(isset($idsConReciboPagado[$llamada->id_llamada]))
                  <span class="act-btn ab-paid" title="Pago recibido"
                        aria-label="Pago recibido"
                        style="pointer-events:none;cursor:default;">
                    <i class="fas fa-check-circle" aria-hidden="true"></i>
                  </span>
                @elseif(isset($idsConReciboPendiente[$llamada->id_llamada]))
                  <span class="act-btn ab-pending" title="Pago pendiente"
                        aria-label="Pago pendiente"
                        style="pointer-events:none;cursor:default;">
                    <i class="fas fa-clock" aria-hidden="true"></i>
                  </span>
                @endif

                {{-- ⋯ PDFs (overflow) --}}
                <div x-data="{ open: false }" style="position:relative;">
                  <button @click="open = !open" @click.outside="open = false"
                          class="act-btn ab-overflow" type="button" title="Más opciones">
                    <i class="fas fa-ellipsis-v" style="font-size:11px;"></i>
                  </button>
                  <div x-show="open" x-cloak class="act-overflow-menu">
                    <a href="{{ route('ADS.Admisiones.pdf.llamada', $llamada->id_llamada) }}"
                       class="overflow-item" target="_blank" rel="noopener noreferrer">
                      <i class="fas fa-file-pdf me-2" style="color:#dc3545;font-size:12px;"></i>PDF Llamada
                    </a>
                    @if(isset($idsConSocio[$llamada->id_llamada]))
                      <a href="{{ route('ADS.Admisiones.pdf.socioeconomico', $llamada->id_llamada) }}"
                         class="overflow-item" target="_blank" rel="noopener noreferrer">
                        <i class="fas fa-file-invoice me-2" style="color:var(--mk-success);font-size:12px;"></i>PDF Socioeconómico
                      </a>
                    @endif
                  </div>
                </div>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="7" class="text-center py-5">
              <i class="fas fa-inbox fa-2x mb-3"
                 style="color:var(--mk-accent);opacity:.5;display:block;"></i>
              <div style="font-weight:600;color:var(--mk-text);margin-bottom:4px;">
                Sin registros de llamadas
              </div>
              <div style="font-size:12px;color:var(--mk-text-secondary);">
                Registra un nuevo ingreso para comenzar.
              </div>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

@if($llamadas->hasPages())
<div class="d-flex justify-content-center mt-4">
  {{ $llamadas->withQueryString()->links() }}
</div>
@endif

@endsection

{{-- Alpine corre via app.js (Vite bundle) — sin CDN adicional --}}
