@extends('layouts.clinical')
@section('title', 'Requisiciones — Admisiones')
@section('page-title', 'Requisiciones de Admisiones')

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
                <li class="breadcrumb-item"><a href="{{ route('ADS.dashboard') }}">Admisiones</a></li>
                <li class="breadcrumb-item active">Requisiciones</li>
            </ol></nav>
            <h1 class="mb-0">Requisiciones</h1>
        </div>
        @if(auth()->user()->hasPermission('admissions', 'full'))
        <a href="{{ route('ADS.Requisiciones.create') }}" class="btn btn-primary-mk">
            <i class="fas fa-plus me-2"></i>Nueva Requisición
        </a>
        @endif
    </div>
</div>

@if($errors->has('_jefe'))
<div class="mb-3" role="alert"
     style="background:rgba(220,38,38,.05);border:1px solid rgba(220,38,38,.22);border-radius:8px;padding:12px 16px;font-size:13px;color:#B91C1C;">
    <i class="fas fa-exclamation-triangle me-2"></i>{{ $errors->first('_jefe') }}
</div>
@endif

<div class="content-card animate-in">
    <div class="card-header-custom">
        <div class="d-flex align-items-center gap-2">
            <h5 class="mb-0">
                <i class="fas fa-clipboard-list me-2" style="color:var(--mk-primary);"></i>
                Requisiciones
            </h5>
            @if($requisiciones->total() > 0)
            <span style="font-size:12px;color:var(--mk-text-secondary);font-weight:500;">
                {{ $requisiciones->total() }}
            </span>
            @endif
        </div>
        <div class="filter-toggle-group">
            <a href="{{ route('ADS.Requisiciones.index', ['tab' => 'mias']) }}"
               class="filter-toggle {{ $tab === 'mias' ? 'active' : '' }}"
               title="Solo mis requisiciones">
                <i class="fas fa-user" style="font-size:11px;"></i>Mías
            </a>
            @if($esJefa)
            <a href="{{ route('ADS.Requisiciones.index', ['tab' => 'pendientes']) }}"
               class="filter-toggle {{ $tab === 'pendientes' ? 'active' : '' }}"
               title="Requisiciones pendientes de mi aprobación">
                <i class="fas fa-user-tie" style="font-size:11px;"></i>Aprobar
                @if($pendientesCount > 0)
                <span class="fc">{{ $pendientesCount > 99 ? '99+' : $pendientesCount }}</span>
                @endif
            </a>
            @endif
            @if($puedeVerTodas)
            <a href="{{ route('ADS.Requisiciones.index', ['tab' => 'todas']) }}"
               class="filter-toggle {{ $tab === 'todas' ? 'active' : '' }}"
               title="Todas las requisiciones del departamento">
                <i class="fas fa-layer-group" style="font-size:11px;"></i>Depto.
            </a>
            @endif
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-container">
            <table class="table mk-table mb-0">
                <caption class="sr-only">Lista de requisiciones de admisiones</caption>
                <thead>
                    <tr>
                        <th scope="col">Folio</th>
                        <th scope="col">Solicitante</th>
                        <th scope="col">Fecha solicitud</th>
                        <th scope="col">Fecha necesaria</th>
                        <th scope="col">Total estimado</th>
                        <th scope="col">Estado</th>
                        <th scope="col" style="width:60px;text-align:center;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($requisiciones as $req)
                @php
                    $hoy = now()->startOfDay();
                    $fnec = $req->fecha_necesaria;
                    $diasRestantes = $fnec ? $hoy->diffInDays($fnec, false) : null;
                @endphp
                <tr>
                    <td><span class="cell-folio">{{ $req->folio_requisicion }}</span></td>
                    <td style="font-size:13px;">
                        @php $nombre = $req->creadoPor?->name ?: 'Sin nombre'; @endphp
                        <div style="font-weight:600;max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="{{ $nombre }}">{{ $nombre }}</div>
                        @if($req->creadoPor?->personal?->puesto)
                            <div style="font-size:11px;color:var(--mk-text-secondary);">{{ $req->creadoPor->personal->puesto }}</div>
                        @endif
                    </td>
                    <td style="font-size:13px;">{{ \Carbon\Carbon::parse($req->fecha_solicitud)->format('d M Y') }}</td>
                    <td style="font-size:13px;">
                        @if($fnec)
                            {{ $fnec->format('d M Y') }}
                            @if(! in_array($req->estatus, ['aprobada','rechazada']))
                                @if($diasRestantes !== null && $diasRestantes < 0)
                                    <span class="date-badge-err ms-1">Vencida</span>
                                @elseif($diasRestantes !== null && $diasRestantes <= 3)
                                    <span class="date-badge-warn ms-1">{{ $diasRestantes === 0 ? 'Hoy' : "En {$diasRestantes}d" }}</span>
                                @endif
                            @endif
                        @else
                            <span style="color:var(--mk-text-secondary);">Sin especificar</span>
                        @endif
                    </td>
                    <td style="font-size:13px;font-variant-numeric:tabular-nums;">
                        @if($req->total_estimado !== null)
                            ${{ number_format((float) $req->total_estimado, 2) }}
                        @else
                            <span style="color:var(--mk-text-secondary);">Por cotizar</span>
                        @endif
                    </td>
                    <td><x-mk-status-pill :status="$req->estatus" :rechazadaEnNivel="$req->rechazada_en_nivel" /></td>
                    <td>
                        <div class="act-row">
                            <a href="{{ route('ADS.Requisiciones.show', $req) }}"
                               class="act-btn" title="Ver detalle">
                                <i class="fas fa-eye"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5" style="color:var(--mk-text-secondary);font-size:13px;">
                        <i class="fas fa-clipboard-list d-block mb-3" style="font-size:36px;opacity:.18;color:var(--mk-text);"></i>
                        @if($tab === 'pendientes')
                            No hay requisiciones esperando tu aprobación.
                        @elseif($tab === 'todas')
                            No hay requisiciones registradas en el departamento.
                        @else
                            Aún no has creado ninguna requisición.
                            @if(auth()->user()->hasPermission('admissions', 'full'))
                                <a href="{{ route('ADS.Requisiciones.create') }}" class="d-block mt-2" style="color:var(--mk-primary);">
                                    Crear primera requisición
                                </a>
                            @endif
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
        {{ $requisiciones->links() }}
    </div>
    @endif
</div>

@endsection
