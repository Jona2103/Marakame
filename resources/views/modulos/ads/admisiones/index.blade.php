@extends('layouts.clinical')
@section('title', 'Admisiones')
@section('page-title', 'Ingresos y Egresos')

@push('styles')
<style>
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
.act-row { display: flex; gap: 4px; opacity: .45; transition: opacity .15s; justify-content: center; }
tr:hover .act-row { opacity: 1; }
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
.cell-folio  { font-size: 13px; font-weight: 700; color: var(--mk-primary); letter-spacing: .3px; }
.cell-name   { font-size: 13px; font-weight: 600; color: var(--mk-text); }
.cell-sub    { font-size: 11px; color: var(--mk-text-secondary); margin-top: 2px; }
.cell-date   { font-size: 12px; color: var(--mk-text-secondary); font-weight: 500; }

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
</style>
@endpush

@php
$etapas = [
    1 => ['label' => 'Solicitar información',    'color' => '#6c757d', 'bg' => 'rgba(108,117,125,.12)'],
    2 => ['label' => 'Cita de primera vez',      'color' => '#0d6efd', 'bg' => 'rgba(13,110,253,.10)'],
    3 => ['label' => 'Valoración médica',        'color' => '#0891b2', 'bg' => 'rgba(8,145,178,.10)'],
    4 => ['label' => 'Estudio socioeconómico',   'color' => '#7c3aed', 'bg' => 'rgba(124,58,237,.10)'],
    5 => ['label' => 'Laboratoriales',           'color' => '#d97706', 'bg' => 'rgba(217,119,6,.10)'],
    6 => ['label' => 'Cita de ingreso',          'color' => '#059669', 'bg' => 'rgba(5,150,105,.10)'],
    7 => ['label' => 'Firma de documentos',      'color' => '#15803d', 'bg' => 'rgba(21,128,61,.14)'],
];
@endphp

@section('content')


{{-- ── Page Header ── --}}
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
    <div>
      <div class="d-flex gap-2 mt-2 flex-wrap">
        <div class="adm-stat-pill">
          <span class="snum">{{ $llamadas->total() }}</span>
          Registros totales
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
      <a href="{{ route('ADS.Admisiones.estadisticas') }}" class="btn btn-outline-mk">
        <i class="fas fa-chart-bar me-2"></i>Estadísticas
      </a>
      @endcanmodule
      <a href="{{ route('ADS.Admisiones.create') }}" class="btn btn-primary-mk">
        <i class="fas fa-plus me-2"></i>Nuevo Ingreso
      </a>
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
<div class="content-card mb-3 animate-in">
  <div class="card-body py-3">
    <form method="GET" action="{{ route('ADS.Admisiones.index') }}"
          class="d-flex gap-2 align-items-center flex-wrap">
      <div class="adm-search">
        <i class="fas fa-search" style="color:var(--mk-text-light);font-size:13px;flex-shrink:0;"></i>
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Buscar por folio, nombre o solicitante…">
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
        @if(request('search') || request('status') || request('etapa'))
          <a href="{{ route('ADS.Admisiones.index') }}"
             class="btn btn-outline-secondary" style="font-size:13px;">
            <i class="fas fa-times me-1"></i>Limpiar
          </a>
        @endif
      </div>
    </form>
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
            <th style="width:206px;text-align:center;">Acciones</th>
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
              <span class="cell-name">{{ $llamada->solicitante_nombre ?? '—' }}</span>
            </td>

            <td>
              <span class="cell-name">{{ $llamada->aspirante_nombre ?? '—' }}</span>
            </td>

            <td>
              <span class="cell-date">
                {{ $llamada->fecha
                    ? \Carbon\Carbon::parse($llamada->fecha)->format('d/m/Y')
                    : '—' }}
              </span>
            </td>

            <td>
              <span class="cell-date">{{ $llamada->quien_atendio ?? '—' }}</span>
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

            <td>
              <div class="act-row">
                <a href="{{ route('ADS.Admisiones.show', $llamada->id_llamada) }}"
                   class="act-btn" title="Ver detalle">
                  <i class="fas fa-eye"></i>
                </a>
                <a href="{{ route('ADS.Admisiones.editLlamada', $llamada->id_llamada) }}"
                   class="act-btn ab-edit" title="Editar registro">
                  <i class="fas fa-pen"></i>
                </a>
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
                @else
                  <span class="act-btn ab-off" title="Disponible a partir de la etapa 4 (Estudio socioeconómico)">
                    <i class="fas fa-clipboard-list"></i>
                  </span>
                @endif
                <a href="{{ route('ADS.Admisiones.pdf.llamada', $llamada->id_llamada) }}"
                   class="act-btn ab-pdf" title="PDF de la llamada" target="_blank">
                  <i class="fas fa-file-pdf"></i>
                </a>
                @if(isset($idsConSocio[$llamada->id_llamada]))
                  <a href="{{ route('ADS.Admisiones.pdf.socioeconomico', $llamada->id_llamada) }}"
                     class="act-btn ab-pdf-ok" title="PDF estudio socioeconómico" target="_blank">
                    <i class="fas fa-file-invoice"></i>
                  </a>
                @else
                  <span class="act-btn ab-off" title="Sin estudio socioeconómico">
                    <i class="fas fa-file-invoice"></i>
                  </span>
                @endif
                @if(isset($idsConReciboPagado[$llamada->id_llamada]))
                  <span class="act-btn ab-paid" title="Costo de tratamiento pagado">
                    <i class="fas fa-check-circle"></i>
                  </span>
                @elseif(isset($idsConReciboPendiente[$llamada->id_llamada]))
                  <span class="act-btn ab-pending" title="Pago de tratamiento pendiente">
                    <i class="fas fa-clock"></i>
                  </span>
                @endif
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

@push('scripts')
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
@endpush
