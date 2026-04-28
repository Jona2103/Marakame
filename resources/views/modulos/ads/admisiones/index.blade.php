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

/* ── Table cell helpers ── */
.cell-folio  { font-size: 13px; font-weight: 700; color: var(--mk-primary); letter-spacing: .3px; }
.cell-name   { font-size: 13px; font-weight: 600; color: var(--mk-text); }
.cell-sub    { font-size: 11px; color: var(--mk-text-secondary); margin-top: 2px; }
.cell-date   { font-size: 12px; color: var(--mk-text-secondary); font-weight: 500; }
</style>
@endpush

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
    <a href="{{ route('ADS.Admisiones.create') }}" class="btn btn-primary-mk">
      <i class="fas fa-plus me-2"></i>Nuevo Ingreso
    </a>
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
        <select name="status" class="form-select"
                style="width:auto;min-width:170px;font-size:13px;">
          <option value="">Todos los estados</option>
          <option value="activo"  {{ request('status') === 'activo'  ? 'selected' : '' }}>Activo</option>
          <option value="cerrado" {{ request('status') === 'cerrado' ? 'selected' : '' }}>Cerrado</option>
        </select>
        <button type="submit" class="btn btn-outline-mk">Filtrar</button>
        @if(request('search') || request('status'))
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
            <th style="width:100px;">Estado</th>
            <th style="width:174px;text-align:center;">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @forelse($llamadas as $llamada)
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

            <td>
              @php $st = strtolower($llamada->status ?? ''); @endphp
              @if($st === 'cerrado')
                <span class="mk-badge"
                  style="background:rgba(108,117,125,.12);color:#6c757d;">Cerrado</span>
              @elseif(in_array($st, ['activo', '']))
                <span class="mk-badge b-activo">Activo</span>
              @else
                <span class="mk-badge b-referido">{{ ucfirst($llamada->status) }}</span>
              @endif
            </td>

            <td>
              <div class="act-row">
                {{-- Ver detalle --}}
                <a href="{{ route('ADS.Admisiones.show', $llamada->id_llamada) }}"
                   class="act-btn" title="Ver detalle">
                  <i class="fas fa-eye"></i>
                </a>

                {{-- Editar llamada --}}
                <a href="{{ route('ADS.Admisiones.editLlamada', $llamada->id_llamada) }}"
                   class="act-btn ab-edit" title="Editar registro">
                  <i class="fas fa-pen"></i>
                </a>

                {{-- Socioeconómico --}}
                @if(isset($idsConSocio[$llamada->id_llamada]))
                  <a href="{{ route('ADS.Admisiones.socioeconomico.editar', $llamada->id_llamada) }}"
                     class="act-btn ab-socio-ok" title="Editar estudio socioeconómico">
                    <i class="fas fa-clipboard-check"></i>
                  </a>
                @else
                  <a href="{{ route('ADS.Admisiones.socioeconomico.crear', $llamada->id_llamada) }}"
                     class="act-btn ab-socio" title="Crear estudio socioeconómico">
                    <i class="fas fa-clipboard-list"></i>
                  </a>
                @endif

                {{-- PDF Llamada --}}
                <a href="{{ route('ADS.Admisiones.pdf.llamada', $llamada->id_llamada) }}"
                   class="act-btn ab-pdf" title="PDF de la llamada" target="_blank">
                  <i class="fas fa-file-pdf"></i>
                </a>

                {{-- PDF Socioeconómico --}}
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
