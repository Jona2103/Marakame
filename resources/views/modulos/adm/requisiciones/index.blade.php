@extends('layouts.clinical')
@section('title', 'Requisiciones')
@section('page-title', 'Recursos Materiales — Requisiciones')

@push('styles')
<style>
.filter-toggle-group { display:flex; gap:4px; }
.filter-toggle {
    padding:5px 12px; font-size:12px; font-weight:600; border-radius:6px;
    border:1px solid #E2E8F0; background:transparent; color:var(--mk-text-secondary);
    cursor:pointer; text-decoration:none; transition:all .15s; white-space:nowrap;
    line-height:1.4; display:inline-flex; align-items:center; gap:5px;
}
.filter-toggle:hover { border-color:var(--mk-primary); color:var(--mk-primary); background:rgba(139,26,43,.04); }
.filter-toggle.active { background:var(--mk-primary); border-color:var(--mk-primary); color:#fff; }
.filter-toggle .fc { display:inline-flex; align-items:center; justify-content:center;
    min-width:16px; height:16px; padding:0 4px; border-radius:8px;
    font-size:10px; font-weight:700; }
.filter-toggle.active .fc { background:rgba(255,255,255,.25); color:#fff; }
.filter-toggle:not(.active) .fc { background:rgba(239,68,68,.12); color:#DC2626; }

.act-row { display:flex; gap:4px; opacity:.45; transition:opacity .15s; justify-content:center; }
tr:hover .act-row { opacity:1; }
.act-btn {
    width:30px; height:30px; border-radius:8px; background:transparent;
    border:1px solid #E2E2E2; display:inline-flex; align-items:center;
    justify-content:center; color:var(--mk-text-secondary); cursor:pointer;
    transition:all .15s; text-decoration:none; font-size:12px; flex-shrink:0;
}
.act-btn:hover { border-color:var(--mk-primary); color:var(--mk-primary); background:rgba(139,26,43,.05); }

.cell-folio { font-size:13px; font-weight:700; color:var(--mk-primary); letter-spacing:.3px; }
.date-badge-warn { background:rgba(245,158,11,.12); color:#D97706; border-radius:4px; padding:1px 6px; font-size:11px; font-weight:600; white-space:nowrap; }
.date-badge-err  { background:rgba(239,68,68,.12);  color:#DC2626;  border-radius:4px; padding:1px 6px; font-size:11px; font-weight:600; white-space:nowrap; }
</style>
@endpush

@section('content')

<div class="page-header">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
        <div>
            <nav aria-label="breadcrumb"><ol class="breadcrumb mb-1">
                <li class="breadcrumb-item active">Requisiciones</li>
            </ol></nav>
            <h1 class="mb-0">Requisiciones</h1>
        </div>
        <a href="{{ route('ADM.Requisiciones.create') }}" class="btn btn-primary-mk">
            <i class="fas fa-plus me-2"></i>Nueva Requisición
        </a>
    </div>
</div>

{{-- KPIs --}}
<div class="row g-3 mb-4">
  <div class="col-6 col-xl-3">
    <div class="kpi-card animate-in">
      <div class="kpi-icon icon-primary"><i class="fas fa-clipboard-list"></i></div>
      <div class="kpi-value">{{ $total }}</div>
      <div class="kpi-label">Total</div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="kpi-card animate-in animate-delay-1">
      <div class="kpi-icon" style="background:rgba(249,115,22,.12);color:#EA580C;"><i class="fas fa-hourglass-half"></i></div>
      <div class="kpi-value" style="color:#EA580C;">{{ str_pad($pendientes, 2, '0', STR_PAD_LEFT) }}</div>
      <div class="kpi-label">Pendientes</div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="kpi-card animate-in animate-delay-2">
      <div class="kpi-icon icon-success"><i class="fas fa-check-circle"></i></div>
      <div class="kpi-value" style="color:var(--mk-success);">{{ $aprobadas }}</div>
      <div class="kpi-label">Aprobadas</div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="kpi-card animate-in animate-delay-3">
      <div class="kpi-icon" style="background:rgba(239,68,68,.1);color:#DC2626;"><i class="fas fa-times-circle"></i></div>
      <div class="kpi-value" style="color:#DC2626;">{{ $rechazadas }}</div>
      <div class="kpi-label">Rechazadas</div>
    </div>
  </div>
</div>

<div class="content-card animate-in">
    <div class="card-header-custom">
        <div class="d-flex align-items-center gap-2">
            <h5 class="mb-0">
                <i class="fas fa-list-ul me-2" style="color:var(--mk-primary);"></i>
                Listado de Solicitudes
            </h5>
            @if($requisiciones->total() > 0)
            <span style="font-size:12px;color:var(--mk-text-secondary);font-weight:500;">
                {{ $requisiciones->total() }}
            </span>
            @endif
        </div>
        <div class="filter-toggle-group">
            <a href="{{ route('ADM.Requisiciones.index') }}"
               class="filter-toggle {{ !request('estatus') ? 'active' : '' }}"
               title="Todas las requisiciones">
                <i class="fas fa-layer-group" style="font-size:11px;"></i>Todas
            </a>
            <a href="{{ route('ADM.Requisiciones.index', ['estatus' => $miPendienteEstatus]) }}"
               class="filter-toggle {{ request('estatus') === $miPendienteEstatus ? 'active' : '' }}"
               title="Requisiciones pendientes de mi aprobación">
                <i class="fas fa-user-tie" style="font-size:11px;"></i>Mis pendientes
                @if($pendientes > 0)
                <span class="fc">{{ $pendientes > 99 ? '99+' : $pendientes }}</span>
                @endif
            </a>
            <a href="{{ route('ADM.Requisiciones.index', ['estatus' => 'aprobada']) }}"
               class="filter-toggle {{ request('estatus') === 'aprobada' ? 'active' : '' }}"
               title="Requisiciones aprobadas">
                <i class="fas fa-check-circle" style="font-size:11px;"></i>Aprobadas
            </a>
            <a href="{{ route('ADM.Requisiciones.index', ['estatus' => 'rechazada']) }}"
               class="filter-toggle {{ request('estatus') === 'rechazada' ? 'active' : '' }}"
               title="Requisiciones rechazadas">
                <i class="fas fa-times-circle" style="font-size:11px;"></i>Rechazadas
            </a>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-container">
            <table class="table mk-table mb-0">
                <caption class="sr-only">Lista de requisiciones</caption>
                <thead>
                    <tr>
                        <th scope="col">Folio</th>
                        <th scope="col">Área</th>
                        <th scope="col">Fecha</th>
                        <th scope="col">Artículos</th>
                        <th scope="col" class="text-center">Jefe</th>
                        <th scope="col" class="text-center">Rec. Mat.</th>
                        <th scope="col" class="text-center">Jefa Adm.</th>
                        <th scope="col" class="text-center">Dirección</th>
                        <th scope="col">Estado</th>
                        <th scope="col" style="width:60px;text-align:center;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($requisiciones as $r)
                <tr>
                    <td><span class="cell-folio">{{ $r->folio_requisicion }}</span></td>
                    <td style="font-size:13px;">{{ $r->area_solicitante }}</td>
                    <td style="font-size:13px;">{{ $r->fecha_solicitud?->format('d M Y') ?? '—' }}</td>
                    <td style="font-size:13px;">{{ $r->articulos_count ?? 0 }}</td>
                    <td class="text-center">
                        @if($r->aprobacion_jefe_area)
                            <i class="fas fa-check-circle text-success"></i>
                        @elseif($r->estatus === 'pendiente_jefe')
                            <i class="fas fa-hourglass-half" style="color:#D97706;"></i>
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($r->aprobacion_administracion)
                            <i class="fas fa-check-circle text-success"></i>
                        @elseif($r->estatus === 'pendiente_administracion')
                            <i class="fas fa-hourglass-half" style="color:#EA580C;"></i>
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($r->aprobacion_jefa_adm)
                            <i class="fas fa-check-circle text-success"></i>
                        @elseif($r->estatus === 'pendiente_jefa_adm')
                            <i class="fas fa-hourglass-half" style="color:#2563EB;"></i>
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($r->aprobacion_direccion)
                            <i class="fas fa-check-circle text-success"></i>
                        @elseif($r->estatus === 'pendiente_direccion')
                            <i class="fas fa-hourglass-half" style="color:#7C3AED;"></i>
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td><x-mk-status-pill :status="$r->estatus" :rechazadaEnNivel="$r->rechazada_en_nivel" /></td>
                    <td>
                        <div class="act-row">
                            <a href="{{ route('ADM.Requisiciones.show', $r) }}" class="act-btn" title="Ver detalle">
                                <i class="fas fa-eye"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="text-center py-5" style="color:var(--mk-text-secondary);font-size:13px;">
                        <i class="fas fa-clipboard-list d-block mb-3" style="font-size:36px;opacity:.18;color:var(--mk-text);"></i>
                        @if(request('estatus') === $miPendienteEstatus)
                            No hay requisiciones esperando tu aprobación.
                        @elseif(request('estatus') === 'aprobada')
                            No hay requisiciones aprobadas.
                        @elseif(request('estatus') === 'rechazada')
                            No hay requisiciones rechazadas.
                        @else
                            Sin requisiciones registradas.
                        @endif
                    </td>
                </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($requisiciones->hasPages())
    <div class="px-4 py-3" style="border-top:1px solid #F0F0F0;">
        {{ $requisiciones->appends(request()->query())->links() }}
    </div>
    @endif
</div>

@endsection
