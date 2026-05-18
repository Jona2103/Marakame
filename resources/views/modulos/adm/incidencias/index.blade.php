@extends('layouts.clinical')
@section('title', 'Incidencias')
@section('page-title', 'Recursos Humanos — Incidencias')

@push('styles')
<style>
.inc-badge {
  display:inline-flex;align-items:center;gap:5px;
  padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;letter-spacing:.3px;
}
.ib-retardo          { background:rgba(245,158,11,.14); color:#D97706; }
.ib-falta_justificada   { background:rgba(37,99,235,.12);  color:#2563EB; }
.ib-falta_injustificada { background:rgba(239,68,68,.12);  color:#DC2626; }
.ib-ausencia_temporal   { background:rgba(249,115,22,.14); color:#EA580C; }
</style>
@endpush

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
    <div>
      <h1>Incidencias</h1>
      <p class="mb-0" style="color:var(--mk-text-secondary);font-size:14px;margin-top:2px;">
        Registro de retardos y faltas del personal
      </p>
    </div>
    @canWrite
    <a href="{{ route('ADM.Incidencias.create') }}" class="btn btn-primary-mk">
      <i class="fas fa-plus me-2"></i>Registrar Incidencia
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
        <div class="kpi-icon icon-primary"><i class="fas fa-clipboard-list"></i></div>
        <span style="font-size:10px;font-weight:700;color:var(--mk-text-secondary);letter-spacing:.8px;">TOTAL</span>
      </div>
      <div class="kpi-value">{{ $total }}</div>
      <div class="kpi-label">Incidencias</div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="kpi-card animate-in animate-delay-1" style="border-left:3px solid #D97706;">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div class="kpi-icon" style="background:rgba(245,158,11,.12);color:#D97706;"><i class="fas fa-clock"></i></div>
        <span style="font-size:10px;font-weight:700;color:#D97706;letter-spacing:.8px;">RETARDOS</span>
      </div>
      <div class="kpi-value" style="color:#D97706;">{{ $retardos }}</div>
      <div class="kpi-label">Retardos</div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="kpi-card animate-in animate-delay-2" style="border-left:3px solid #2563EB;">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div class="kpi-icon" style="background:rgba(37,99,235,.12);color:#2563EB;"><i class="fas fa-check-circle"></i></div>
        <span style="font-size:10px;font-weight:700;color:#2563EB;letter-spacing:.8px;">JUSTIF.</span>
      </div>
      <div class="kpi-value" style="color:#2563EB;">{{ $faltasJustificadas }}</div>
      <div class="kpi-label">Faltas justificadas</div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="kpi-card animate-in animate-delay-3" style="border-left:3px solid #DC2626;">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div class="kpi-icon" style="background:rgba(239,68,68,.1);color:#DC2626;"><i class="fas fa-times-circle"></i></div>
        <span style="font-size:10px;font-weight:700;color:#DC2626;letter-spacing:.8px;">INJUSTIF.</span>
      </div>
      <div class="kpi-value" style="color:#DC2626;">{{ $faltasInjustificadas }}</div>
      <div class="kpi-label">Faltas injustificadas</div>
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
          <option value="">Todos los empleados</option>
          @foreach($empleados as $emp)
            <option value="{{ $emp->id }}" {{ request('personal_id') == $emp->id ? 'selected' : '' }}>
              {{ $emp->apellido }}, {{ $emp->nombre }}
            </option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label small text-muted">Tipo</label>
        <select name="tipo" class="form-select form-select-sm">
          <option value="">Todos</option>
          <option value="retardo" {{ request('tipo') === 'retardo' ? 'selected' : '' }}>Retardo</option>
          <option value="falta_justificada" {{ request('tipo') === 'falta_justificada' ? 'selected' : '' }}>Falta Justificada</option>
          <option value="falta_injustificada" {{ request('tipo') === 'falta_injustificada' ? 'selected' : '' }}>Falta Injustificada</option>
          <option value="ausencia_temporal" {{ request('tipo') === 'ausencia_temporal' ? 'selected' : '' }}>Ausencia Temporal</option>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label small text-muted">Desde</label>
        <input type="date" name="fecha_desde" class="form-control form-control-sm" value="{{ request('fecha_desde') }}">
      </div>
      <div class="col-md-2">
        <label class="form-label small text-muted">Hasta</label>
        <input type="date" name="fecha_hasta" class="form-control form-control-sm" value="{{ request('fecha_hasta') }}">
      </div>
      <div class="col-auto">
        <button type="submit" class="btn btn-sm btn-primary-mk">Filtrar</button>
        <a href="{{ route('ADM.Incidencias.index') }}" class="btn btn-sm btn-outline-mk ms-1">Limpiar</a>
      </div>
    </form>
  </div>
</div>

{{-- Tabla --}}
<div class="content-card animate-in">
  <div class="card-header-custom">
    <h5 class="mb-0">
      <i class="fas fa-list-ul me-2" style="color:var(--mk-primary);"></i>
      Listado de Incidencias
    </h5>
  </div>
  <div class="card-body p-0">
    <div class="table-container">
      <table class="table mk-table mb-0">
        <thead>
          <tr>
            <th>FECHA</th>
            <th>EMPLEADO</th>
            <th>TIPO</th>
            <th>JUSTIFICADA</th>
            <th>REGISTRADO POR</th>
            <th>DESCRIPCIÓN</th>
            <th class="text-end">ACCIONES</th>
          </tr>
        </thead>
        <tbody>
          @forelse($incidencias as $inc)
          @php
            $tipoLabel = match($inc->tipo) {
              'retardo'             => ['cls' => 'ib-retardo',             'label' => 'Retardo'],
              'falta_justificada'   => ['cls' => 'ib-falta_justificada',   'label' => 'Falta Justificada'],
              'falta_injustificada' => ['cls' => 'ib-falta_injustificada', 'label' => 'Falta Injustificada'],
              'ausencia_temporal'   => ['cls' => 'ib-ausencia_temporal',   'label' => 'Ausencia Temporal'],
              default               => ['cls' => 'ib-retardo',             'label' => $inc->tipo],
            };
            $justificada = (bool) $inc->justificada;
            $registrador = $inc->registradoPor;
            $registradorNombre = $registrador?->personal
                ? trim(($registrador->personal->nombre ?? '') . ' ' . ($registrador->personal->apellido ?? ''))
                : ($registrador?->correo ?? '—');
          @endphp
          <tr>
            <td style="font-size:13px;white-space:nowrap;">{{ $inc->fecha?->format('d/m/Y') }}</td>
            <td>
              <span style="font-weight:600;font-size:13px;">
                {{ $inc->personal?->apellido }}, {{ $inc->personal?->nombre }}
              </span>
            </td>
            <td>
              <span class="inc-badge {{ $tipoLabel['cls'] }}">{{ $tipoLabel['label'] }}</span>
            </td>
            <td>
              @if($justificada)
                <span class="inc-badge" style="background:rgba(22,163,74,.12);color:#16A34A;">
                  <i class="fas fa-check-circle"></i> JUSTIFICADO
                </span>
              @else
                <span class="inc-badge" style="background:rgba(220,38,38,.10);color:#DC2626;">
                  <i class="fas fa-times-circle"></i> NO JUSTIFICADO
                </span>
              @endif
            </td>
            <td style="font-size:13px;">
              <span style="font-weight:600;">{{ $registradorNombre ?: '—' }}</span>
              @if($registrador?->personal?->rol_clave)
                <br><span style="font-size:11px;color:var(--mk-text-secondary);">
                  {{ config('roles.labels')[$registrador->personal->rol_clave] ?? $registrador->personal->rol_clave }}
                </span>
              @endif
            </td>
            <td style="font-size:13px;color:var(--mk-text-secondary);">
              {{ $inc->descripcion ? Str::limit($inc->descripcion, 60) : '—' }}
            </td>
            <td class="text-end">
              <a href="{{ route('ADM.Incidencias.show', $inc) }}" class="btn btn-sm btn-outline-mk me-1">
                <i class="fas fa-eye me-1"></i>Ver
              </a>
              @canWrite
              <form method="POST" action="{{ route('ADM.Incidencias.destroy', $inc) }}" class="d-inline"
                    onsubmit="return confirm('¿Eliminar esta incidencia?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-sm" style="border:1px solid #DC2626;color:#DC2626;border-radius:6px;">
                  <i class="fas fa-trash"></i>
                </button>
              </form>
              @endcanWrite
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="7" class="text-center py-5" style="color:var(--mk-text-secondary);font-size:13px;">
              <i class="fas fa-inbox d-block mb-2" style="font-size:28px;color:#DEE2E6;"></i>
              No hay incidencias registradas
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
  @if($incidencias->hasPages())
  <div class="px-4 py-3" style="border-top:1px solid #F0F0F0;">
    {{ $incidencias->appends(request()->query())->links() }}
  </div>
  @endif
</div>

@endsection
