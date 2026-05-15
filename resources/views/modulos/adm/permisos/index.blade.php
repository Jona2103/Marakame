@extends('layouts.clinical')
@section('title', 'Permisos')
@section('page-title', 'Recursos Humanos — Permisos')

@push('styles')
<style>
.perm-badge {
  display:inline-flex;align-items:center;gap:5px;
  padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;letter-spacing:.3px;
}
.pb-pendiente  { background:rgba(245,158,11,.14); color:#D97706; }
.pb-aprobado   { background:rgba(22,163,74,.12);  color:#16A34A; }
.pb-rechazado  { background:rgba(239,68,68,.12);  color:#DC2626; }

tr.row-pendiente { background:rgba(245,158,11,.04); }
tr.row-pendiente:hover { background:rgba(245,158,11,.08) !important; }
</style>
@endpush

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
    <div>
      <h1>Permisos del Personal</h1>
      <p class="mb-0" style="color:var(--mk-text-secondary);font-size:14px;margin-top:2px;">
        Solicitudes de permisos, vacaciones y licencias
      </p>
    </div>
    @canWrite
    <a href="{{ route('ADM.Permisos.create') }}" class="btn btn-primary-mk">
      <i class="fas fa-plus me-2"></i>Nuevo Permiso
    </a>
    @endcanWrite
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
    <div class="kpi-card animate-in" style="border-left:3px solid #8B1A2B;">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div class="kpi-icon icon-primary"><i class="fas fa-calendar-alt"></i></div>
        <span style="font-size:10px;font-weight:700;color:var(--mk-text-secondary);letter-spacing:.8px;">TOTAL</span>
      </div>
      <div class="kpi-value">{{ $total }}</div>
      <div class="kpi-label">Permisos</div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="kpi-card animate-in animate-delay-1" style="border-left:3px solid #D97706;">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div class="kpi-icon" style="background:rgba(245,158,11,.12);color:#D97706;"><i class="fas fa-hourglass-half"></i></div>
        <span style="font-size:10px;font-weight:700;color:#D97706;letter-spacing:.8px;">PENDIENTES</span>
      </div>
      <div class="kpi-value" style="color:#D97706;">{{ str_pad($pendientes, 2, '0', STR_PAD_LEFT) }}</div>
      <div class="kpi-label">Requieren revisión</div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="kpi-card animate-in animate-delay-2" style="border-left:3px solid #16A34A;">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div class="kpi-icon icon-success"><i class="fas fa-check-circle"></i></div>
        <span style="font-size:10px;font-weight:700;color:var(--mk-success);letter-spacing:.8px;">OK</span>
      </div>
      <div class="kpi-value" style="color:var(--mk-success);">{{ $aprobados }}</div>
      <div class="kpi-label">Aprobados</div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="kpi-card animate-in animate-delay-3" style="border-left:3px solid #DC2626;">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div class="kpi-icon" style="background:rgba(239,68,68,.1);color:#DC2626;"><i class="fas fa-times-circle"></i></div>
        <span style="font-size:10px;font-weight:700;color:#DC2626;letter-spacing:.8px;">RECHAZ.</span>
      </div>
      <div class="kpi-value" style="color:#DC2626;">{{ $rechazados }}</div>
      <div class="kpi-label">Rechazados</div>
    </div>
  </div>
</div>

{{-- Filtros --}}
<div class="content-card mb-4 animate-in">
  <div class="card-body">
    <form method="GET" class="row g-2 align-items-end">
      <div class="col-md-3">
        <label class="form-label small text-muted">Empleado</label>
        <select name="personal_id" class="form-select form-select-sm">
          <option value="">Todos</option>
          @foreach($empleados as $emp)
            <option value="{{ $emp->id }}" {{ request('personal_id') == $emp->id ? 'selected' : '' }}>
              {{ $emp->apellido }}, {{ $emp->nombre }}
            </option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label small text-muted">Estatus</label>
        <select name="estatus" class="form-select form-select-sm">
          <option value="">Todos</option>
          <option value="pendiente" {{ request('estatus') === 'pendiente' ? 'selected' : '' }}>Pendiente</option>
          <option value="aprobado" {{ request('estatus') === 'aprobado' ? 'selected' : '' }}>Aprobado</option>
          <option value="rechazado" {{ request('estatus') === 'rechazado' ? 'selected' : '' }}>Rechazado</option>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label small text-muted">Tipo</label>
        <select name="tipo" class="form-select form-select-sm">
          <option value="">Todos</option>
          <option value="permiso_economico" {{ request('tipo') === 'permiso_economico' ? 'selected' : '' }}>Permiso Económico</option>
          <option value="permiso_medico" {{ request('tipo') === 'permiso_medico' ? 'selected' : '' }}>Permiso Médico</option>
          <option value="vacaciones" {{ request('tipo') === 'vacaciones' ? 'selected' : '' }}>Vacaciones</option>
          <option value="licencia_sin_goce" {{ request('tipo') === 'licencia_sin_goce' ? 'selected' : '' }}>Licencia sin Goce</option>
          <option value="otro" {{ request('tipo') === 'otro' ? 'selected' : '' }}>Otro</option>
        </select>
      </div>
      <div class="col-auto">
        <button type="submit" class="btn btn-sm btn-primary-mk">Filtrar</button>
        <a href="{{ route('ADM.Permisos.index') }}" class="btn btn-sm btn-outline-mk ms-1">Limpiar</a>
      </div>
    </form>
  </div>
</div>

{{-- Tabla --}}
<div class="content-card animate-in">
  <div class="card-header-custom">
    <h5 class="mb-0">
      <i class="fas fa-list-ul me-2" style="color:var(--mk-primary);"></i>
      Listado de Permisos
    </h5>
  </div>
  <div class="card-body p-0">
    <div class="table-container">
      <table class="table mk-table mb-0">
        <thead>
          <tr>
            <th>EMPLEADO</th>
            <th>TIPO</th>
            <th>FECHA INICIO</th>
            <th>FECHA FIN</th>
            <th class="text-center">DÍAS</th>
            <th>ESTATUS</th>
            <th class="text-end">ACCIONES</th>
          </tr>
        </thead>
        <tbody>
          @forelse($permisos as $perm)
          @php
            $isPending = $perm->estatus === 'pendiente';
            $statusInfo = match($perm->estatus) {
              'pendiente' => ['cls' => 'pb-pendiente', 'label' => 'Pendiente'],
              'aprobado'  => ['cls' => 'pb-aprobado',  'label' => 'Aprobado'],
              'rechazado' => ['cls' => 'pb-rechazado', 'label' => 'Rechazado'],
              default     => ['cls' => 'pb-pendiente', 'label' => $perm->estatus],
            };
            $tipoLabel = match($perm->tipo) {
              'permiso_economico' => 'Económico',
              'permiso_medico'    => 'Médico',
              'vacaciones'        => 'Vacaciones',
              'licencia_sin_goce' => 'Lic. sin Goce',
              default             => 'Otro',
            };
          @endphp
          <tr class="{{ $isPending ? 'row-pendiente' : '' }}">
            <td>
              <span style="font-weight:600;font-size:13px;">
                {{ $perm->personal?->apellido }}, {{ $perm->personal?->nombre }}
              </span>
              @if($isPending)
                <span style="display:block;font-size:10px;color:#D97706;font-weight:700;margin-top:2px;">
                  <i class="fas fa-circle" style="font-size:7px;"></i> Requiere revisión
                </span>
              @endif
            </td>
            <td style="font-size:13px;">{{ $tipoLabel }}</td>
            <td style="font-size:13px;white-space:nowrap;">{{ $perm->fecha_inicio?->format('d/m/Y') }}</td>
            <td style="font-size:13px;white-space:nowrap;">{{ $perm->fecha_fin?->format('d/m/Y') }}</td>
            <td class="text-center" style="font-weight:700;font-size:13px;">{{ $perm->dias_solicitados }}</td>
            <td><span class="perm-badge {{ $statusInfo['cls'] }}">{{ $statusInfo['label'] }}</span></td>
            <td class="text-end">
              <a href="{{ route('ADM.Permisos.show', $perm) }}"
                 class="btn btn-sm {{ $isPending ? 'btn-primary-mk' : 'btn-outline-mk' }}">
                <i class="fas fa-{{ $isPending ? 'check' : 'eye' }} me-1"></i>
                {{ $isPending ? 'Revisar' : 'Ver' }}
              </a>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="7" class="text-center py-5" style="color:var(--mk-text-secondary);font-size:13px;">
              <i class="fas fa-inbox d-block mb-2" style="font-size:28px;color:#DEE2E6;"></i>
              No hay permisos registrados
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
  @if($permisos->hasPages())
  <div class="px-4 py-3" style="border-top:1px solid #F0F0F0;">
    {{ $permisos->appends(request()->query())->links() }}
  </div>
  @endif
</div>

@endsection
