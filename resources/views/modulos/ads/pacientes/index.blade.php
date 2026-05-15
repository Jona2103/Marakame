@extends('layouts.clinical')
@section('title', 'Pacientes')
@section('page-title', 'Directorio de Pacientes')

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
.adm-stat-pill {
  display: inline-flex; align-items: center; gap: 8px;
  padding: 5px 14px; border-radius: 20px;
  background: var(--mk-bg); border: 1px solid #DEE2E6;
  font-size: 12px; font-weight: 600; color: var(--mk-text-secondary);
}
.adm-stat-pill .snum { font-size: 17px; font-weight: 800; color: var(--mk-text); line-height: 1; }
.adm-stat-pill.sp-success { background: rgba(62,142,94,.07); border-color: rgba(62,142,94,.2); }
.adm-stat-pill.sp-success .snum { color: var(--mk-success); }
.adm-stat-pill.sp-info { background: rgba(13,110,253,.06); border-color: rgba(13,110,253,.2); }
.adm-stat-pill.sp-info .snum { color: #0d6efd; }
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
.act-row { display: flex; gap: 4px; opacity: .45; transition: opacity .15s; justify-content: center; }
tr:hover .act-row { opacity: 1; }
.act-btn {
  width: 30px; height: 30px; border-radius: 8px; background: transparent;
  border: 1px solid #E2E2E2; display: inline-flex; align-items: center;
  justify-content: center; color: var(--mk-text-secondary); cursor: pointer;
  transition: all .15s; text-decoration: none; font-size: 12px; flex-shrink: 0;
}
.act-btn:hover         { border-color: var(--mk-primary); color: var(--mk-primary); background: rgba(139,26,43,.05); }
.act-btn.ab-edit:hover { border-color: #6c757d; color: #6c757d; background: rgba(108,117,125,.06); }
.pat-avatar {
  width: 34px; height: 34px; border-radius: 50%; flex-shrink: 0;
  background: linear-gradient(135deg, var(--mk-primary-light), var(--mk-accent));
  display: flex; align-items: center; justify-content: center;
  font-size: 11px; font-weight: 800; color: #fff; letter-spacing: .5px;
}
.cell-name  { font-size: 13px; font-weight: 600; color: var(--mk-text); }
.cell-sub   { font-size: 11px; color: var(--mk-text-secondary); margin-top: 1px; }
.cell-folio { font-size: 13px; font-weight: 700; color: var(--mk-primary); letter-spacing: .3px; }
.cell-date  { font-size: 12px; color: var(--mk-text-secondary); font-weight: 500; }
</style>
@endpush

@section('content')

{{-- Page Header --}}
<div class="page-header">
  <div class="wx-stripe"></div>
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
    <div>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item"><a href="{{ route('ADS.dashboard') }}">Admisiones</a></li>
          <li class="breadcrumb-item active">Pacientes</li>
        </ol>
      </nav>
      <h1>Directorio de Pacientes <span class="wx-diamond" aria-hidden="true"></span></h1>
      <div class="d-flex gap-2 mt-2 flex-wrap">
        <div class="adm-stat-pill">
          <span class="snum">{{ $patients->total() }}</span>
          Registros totales
        </div>
        @php
          $activos   = $patients->getCollection()->where('status', 'active')->count();
          $prospectos = $patients->getCollection()->where('status', 'lead')->count();
        @endphp
        <div class="adm-stat-pill sp-success">
          <span class="snum">{{ $activos }}</span>
          Internados
        </div>
        <div class="adm-stat-pill sp-info">
          <span class="snum">{{ $prospectos }}</span>
          Prospectos
        </div>
      </div>
    </div>
    @canWrite
    <a href="{{ route('ADS.Pacientes.create') }}" class="btn btn-primary-mk">
      <i class="fas fa-plus me-2"></i>Nuevo Paciente
    </a>
    @endcanWrite
  </div>
</div>

{{-- Filtros --}}
<div class="content-card mb-3 animate-in">
  <div class="card-body py-3">
    <form method="GET" action="{{ route('ADS.Pacientes.index') }}"
          class="d-flex gap-2 align-items-center flex-wrap">
      <div class="adm-search">
        <i class="fas fa-search" style="color:var(--mk-text-light);font-size:13px;flex-shrink:0;"></i>
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Buscar por nombre, folio o CURP...">
      </div>
      <select name="status" class="form-select" style="width:auto;min-width:180px;font-size:13px;">
        <option value="">Todos los estatus</option>
        <option value="active"     {{ request('status') === 'active'     ? 'selected' : '' }}>Activos</option>
        <option value="lead"       {{ request('status') === 'lead'       ? 'selected' : '' }}>Prospectos</option>
        <option value="scheduled"  {{ request('status') === 'scheduled'  ? 'selected' : '' }}>Programados</option>
        <option value="discharged" {{ request('status') === 'discharged' ? 'selected' : '' }}>Dados de alta</option>
        <option value="follow_up"  {{ request('status') === 'follow_up'  ? 'selected' : '' }}>Seguimiento</option>
      </select>
      <button type="submit" class="btn btn-outline-mk">Filtrar</button>
      @if(request('search') || request('status'))
        <a href="{{ route('ADS.Pacientes.index') }}"
           class="btn btn-outline-secondary" style="font-size:13px;">
          <i class="fas fa-times me-1"></i>Limpiar
        </a>
      @endif
    </form>
  </div>
</div>

{{-- Tabla --}}
<div class="content-card animate-in animate-delay-1">
  <div class="card-body p-0">
    <div class="table-container">
      <table class="table mk-table mb-0">
        <thead>
          <tr>
            <th style="width:110px;">Folio</th>
            <th>Paciente</th>
            <th style="width:70px;">Edad</th>
            <th style="width:110px;">Diagnostico</th>
            <th style="width:110px;">Estatus</th>
            <th style="width:100px;">Registrado</th>
            <th style="width:90px;text-align:center;">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @forelse($patients as $patient)
          <tr>
            <td><span class="cell-folio">{{ $patient->folio }}</span></td>

            <td>
              <div class="d-flex align-items-center gap-2">
                <div class="pat-avatar">
                  {{ strtoupper(substr($patient->first_name, 0, 1) . substr($patient->last_name, 0, 1)) }}
                </div>
                <div>
                  <div class="cell-name">{{ $patient->full_name }}</div>
                  <div class="cell-sub">
                    {{ $patient->gender === 'M' ? 'Masculino' : ($patient->gender === 'F' ? 'Femenino' : 'NB') }}
                  </div>
                </div>
              </div>
            </td>

            <td><span class="cell-date">{{ $patient->age }} a.</span></td>

            <td>
              @if($patient->primary_diagnosis_cie10)
                <span class="mk-badge" style="background:rgba(108,117,125,.1);color:#495057;font-variant-numeric:tabular-nums;letter-spacing:0.3px;">
                  {{ $patient->primary_diagnosis_cie10 }}
                </span>
              @else
                <span style="color:var(--mk-text-light);font-size:12px;">--</span>
              @endif
            </td>

            <td>
              @switch($patient->status)
                @case('active')
                  <span class="mk-badge b-activo">Activo</span>
                  @break
                @case('lead')
                  <span class="mk-badge b-pendiente">Prospecto</span>
                  @break
                @case('scheduled')
                  <span class="mk-badge" style="background:rgba(13,202,240,.12);color:#0AA2C0;">Programado</span>
                  @break
                @case('discharged')
                  <span class="mk-badge" style="background:rgba(108,117,125,.1);color:#6c757d;">Alta</span>
                  @break
                @case('follow_up')
                  <span class="mk-badge" style="background:rgba(111,66,193,.12);color:#6F42C1;">Seguimiento</span>
                  @break
                @default
                  <span class="mk-badge">{{ ucfirst($patient->status) }}</span>
              @endswitch
            </td>

            <td><span class="cell-date">{{ $patient->created_at->format('d/m/Y') }}</span></td>

            <td>
              <div class="act-row">
                <a href="{{ route('ADS.Pacientes.show', $patient) }}"
                   class="act-btn" title="Ver expediente">
                  <i class="fas fa-eye"></i>
                </a>
                @canWrite
                <a href="{{ route('ADS.Pacientes.edit', $patient) }}"
                   class="act-btn ab-edit" title="Editar">
                  <i class="fas fa-pen"></i>
                </a>
                @endcanWrite
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="7" class="text-center py-5">
              <i class="fas fa-users fa-2x mb-3"
                 style="color:var(--mk-accent);opacity:.5;display:block;"></i>
              <div style="font-weight:600;color:var(--mk-text);margin-bottom:4px;">
                Sin pacientes registrados
              </div>
              <div style="font-size:12px;color:var(--mk-text-secondary);">
                Registra un nuevo paciente para comenzar.
              </div>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

@if($patients->hasPages())
<div class="d-flex justify-content-center mt-4">
  {{ $patients->withQueryString()->links() }}
</div>
@endif

@endsection
