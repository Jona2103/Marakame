@extends('layouts.clinical')
@section('title', 'Requisiciones')
@section('page-title', 'Recursos Materiales — Requisiciones')

@push('styles')
<style>
.req-badge {
  display:inline-flex;align-items:center;gap:5px;
  padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;letter-spacing:.3px;
}
.rb-borrador    { background:#F5F5F5; color:#999; }
.rb-p-jefe      { background:rgba(245,158,11,.12); color:#D97706; }
.rb-p-admin     { background:rgba(249,115,22,.14); color:#EA580C; }
.rb-p-dir       { background:rgba(37,99,235,.12);  color:#2563EB; }
.rb-aprobada    { background:rgba(22,163,74,.12);  color:#16A34A; }
.rb-rechazada   { background:rgba(239,68,68,.12);  color:#DC2626; }

.filter-tab {
  padding:6px 16px;border-radius:20px;font-size:12px;font-weight:600;
  background:transparent;border:none;color:var(--mk-text-secondary);cursor:pointer;transition:all .15s;
}
.filter-tab.active,
.filter-tab:hover { background:var(--mk-bg);color:var(--mk-primary);font-weight:700; }
.filter-tab.active { box-shadow:var(--mk-shadow-sm); }

tr.highlight-row { background:rgba(249,115,22,.04); }
tr.highlight-row:hover { background:rgba(249,115,22,.08) !important; }
</style>
@endpush

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
    <div>
      <h1>Requisiciones</h1>
      <p class="mb-0" style="color:var(--mk-text-secondary);font-size:14px;margin-top:2px;">
        Solicitudes de materiales de todos los departamentos
      </p>
    </div>
    <a href="{{ route('ADM.Requisiciones.create') }}" class="btn btn-primary-mk">
      <i class="fas fa-plus me-2"></i>Nueva Requisición
    </a>
  </div>
</div>

@if(session('success'))
  <div class="alert alert-success mt-3" style="border-radius:10px;font-size:13px;">
    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
  </div>
@endif
@if(session('error'))
  <div class="alert alert-danger mt-3" style="border-radius:10px;font-size:13px;">
    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
  </div>
@endif

{{-- KPI Cards --}}
<div class="row g-3 mb-4">
  <div class="col-6 col-xl-3">
    <div class="kpi-card animate-in">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div class="kpi-icon icon-primary"><i class="fas fa-clipboard-list"></i></div>
        <span style="font-size:10px;font-weight:700;color:var(--mk-text-secondary);letter-spacing:.8px;">TOTAL</span>
      </div>
      <div class="kpi-value">{{ $total }}</div>
      <div class="kpi-label">Requisiciones</div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="kpi-card animate-in animate-delay-1" style="border-top:3px solid #EA580C;">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div class="kpi-icon" style="background:rgba(249,115,22,.12);color:#EA580C;"><i class="fas fa-hourglass-half"></i></div>
        <span style="font-size:10px;font-weight:700;color:#EA580C;background:rgba(249,115,22,.1);padding:2px 8px;border-radius:10px;">PENDIENTES</span>
      </div>
      <div class="kpi-value" style="color:#EA580C;">{{ str_pad($pendientes, 2, '0', STR_PAD_LEFT) }}</div>
      <div class="kpi-label">Requieren acción</div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="kpi-card animate-in animate-delay-2">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div class="kpi-icon icon-success"><i class="fas fa-check-circle"></i></div>
        <span style="font-size:10px;font-weight:700;color:var(--mk-success);letter-spacing:.8px;">OK</span>
      </div>
      <div class="kpi-value" style="color:var(--mk-success);">{{ $aprobadas }}</div>
      <div class="kpi-label">Aprobadas</div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="kpi-card animate-in animate-delay-3">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div class="kpi-icon" style="background:rgba(239,68,68,.1);color:#DC2626;"><i class="fas fa-times-circle"></i></div>
        <span style="font-size:10px;font-weight:700;color:#DC2626;letter-spacing:.8px;">RECHAZ.</span>
      </div>
      <div class="kpi-value" style="color:#DC2626;">{{ $rechazadas }}</div>
      <div class="kpi-label">Rechazadas</div>
    </div>
  </div>
</div>

{{-- Table --}}
<div class="content-card animate-in">
  <div class="card-header-custom">
    <h5 class="mb-0">
      <i class="fas fa-list-ul me-2" style="color:var(--mk-primary);"></i>
      Listado de Solicitudes
    </h5>
    <div style="background:#F5F0E8;border-radius:20px;padding:3px;display:flex;gap:2px;">
      <a href="{{ route('ADM.Requisiciones.index') }}"
         class="filter-tab {{ !request('estatus') ? 'active' : '' }}">Todas</a>
      <a href="{{ route('ADM.Requisiciones.index', ['estatus'=>'pendiente_administracion']) }}"
         class="filter-tab {{ request('estatus')==='pendiente_administracion' ? 'active' : '' }}">
        Mis pendientes
        @if($pendientes > 0)
          <span style="background:#EA580C;color:#fff;border-radius:10px;padding:1px 6px;font-size:10px;margin-left:2px;">{{ $pendientes }}</span>
        @endif
      </a>
      <a href="{{ route('ADM.Requisiciones.index', ['estatus'=>'aprobada']) }}"
         class="filter-tab {{ request('estatus')==='aprobada' ? 'active' : '' }}">Aprobadas</a>
      <a href="{{ route('ADM.Requisiciones.index', ['estatus'=>'rechazada']) }}"
         class="filter-tab {{ request('estatus')==='rechazada' ? 'active' : '' }}">Rechazadas</a>
    </div>
  </div>

  <div class="card-body p-0">
    <div class="table-container">
      <table class="table mk-table mb-0">
        <thead>
          <tr>
            <th>FOLIO</th>
            <th>ÁREA</th>
            <th>FECHA</th>
            <th>ARTÍCULOS</th>
            <th class="text-center">JEFE</th>
            <th class="text-center">RECURSOS MAT.</th>
            <th class="text-center">DIRECCIÓN</th>
            <th>ESTADO</th>
            <th class="text-end">ACCIONES</th>
          </tr>
        </thead>
        <tbody>
          @forelse($requisiciones as $r)
          @php
            $isPendingAdmin = $r->estatus === 'pendiente_administracion';
            $statusInfo = match($r->estatus) {
              'borrador'                => ['cls'=>'rb-borrador',  'label'=>'Borrador'],
              'pendiente_jefe'          => ['cls'=>'rb-p-jefe',    'label'=>'Pend. Jefe'],
              'pendiente_administracion'=> ['cls'=>'rb-p-admin',   'label'=>'Pend. Rec. Mat.'],
              'pendiente_direccion'     => ['cls'=>'rb-p-dir',     'label'=>'Pend. Dirección'],
              'aprobada'                => ['cls'=>'rb-aprobada',  'label'=>'Aprobada'],
              'rechazada'               => ['cls'=>'rb-rechazada', 'label'=>'Rechazada'],
              default                   => ['cls'=>'rb-borrador',  'label'=>$r->estatus],
            };
          @endphp
          <tr class="{{ $isPendingAdmin ? 'highlight-row' : '' }}">
            <td>
              <span style="font-weight:700;color:var(--mk-primary);font-size:13px;">{{ $r->folio_requisicion }}</span>
              @if($isPendingAdmin)
                <span style="display:block;font-size:10px;color:#EA580C;font-weight:700;margin-top:2px;">
                  <i class="fas fa-circle" style="font-size:7px;"></i> Requiere tu revisión
                </span>
              @endif
            </td>
            <td style="font-size:13px;">{{ $r->area_solicitante }}</td>
            <td style="font-size:13px;">{{ $r->fecha_solicitud?->format('d/m/Y') ?? '—' }}</td>
            <td style="font-size:13px;">{{ $r->articulos_count ?? 0 }}</td>
            <td class="text-center">
              {!! $r->aprobacion_jefe_area
                ? '<i class="fas fa-check-circle" style="color:#16A34A;"></i>'
                : '<i class="fas fa-minus-circle" style="color:#D1D5DB;"></i>' !!}
            </td>
            <td class="text-center">
              {!! $r->aprobacion_administracion
                ? '<i class="fas fa-check-circle" style="color:#16A34A;"></i>'
                : ($isPendingAdmin ? '<i class="fas fa-hourglass-half" style="color:#EA580C;"></i>' : '<i class="fas fa-minus-circle" style="color:#D1D5DB;"></i>') !!}
            </td>
            <td class="text-center">
              {!! $r->aprobacion_direccion
                ? '<i class="fas fa-check-circle" style="color:#16A34A;"></i>'
                : '<i class="fas fa-minus-circle" style="color:#D1D5DB;"></i>' !!}
            </td>
            <td>
              <span class="req-badge {{ $statusInfo['cls'] }}">{{ $statusInfo['label'] }}</span>
            </td>
            <td class="text-end">
              <a href="{{ route('ADM.Requisiciones.show', $r) }}"
                 class="btn btn-sm {{ $isPendingAdmin ? 'btn-primary-mk' : 'btn-outline-mk' }}">
                <i class="fas fa-{{ $isPendingAdmin ? 'check' : 'eye' }} me-1"></i>
                {{ $isPendingAdmin ? 'Revisar' : 'Ver' }}
              </a>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="9" class="text-center py-5" style="color:var(--mk-text-secondary);font-size:13px;">
              <i class="fas fa-inbox d-block mb-2" style="font-size:28px;color:#DEE2E6;"></i>
              No hay requisiciones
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

@push('styles')
<style>
  .act-row { display: flex; gap: 4px; opacity: .45; transition: opacity .15s; justify-content: center; }
  tr:hover .act-row { opacity: 1; }
  .act-btn {
    width: 30px; height: 30px; border-radius: 8px; background: transparent;
    border: 1px solid #E2E2E2; display: inline-flex; align-items: center;
    justify-content: center; color: var(--mk-text-secondary); cursor: pointer;
    transition: all .15s; text-decoration: none; font-size: 12px; flex-shrink: 0;
  }
  .act-btn:hover { border-color: var(--mk-primary); color: var(--mk-primary); background: rgba(139,26,43,.05); }
  .cell-folio { font-size: 13px; font-weight: 700; color: var(--mk-primary); letter-spacing: .3px; }
</style>
@endpush
