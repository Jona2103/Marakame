@extends('layouts.clinical')
@section('title', 'Sesiones de Terapia')
@section('page-title', 'Sesiones de Terapia')

@section('content')
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Sesiones de Terapia</h1>
      <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li><li class="breadcrumb-item active">Sesiones</li></ol></nav>
    </div>
    <a href="{{ route('CLI.Sesiones.create') }}" class="btn btn-primary-mk"><i class="fas fa-plus me-2"></i>Nueva Sesión</a>
  </div>
</div>

<div class="content-card mb-3">
  <div class="card-body py-3">
    <form method="GET" class="row g-2 align-items-end">
      <div class="col-md-3">
        <select name="status" class="form-select">
          <option value="">Todos</option>
          <option value="scheduled" {{ request('status') === 'scheduled' ? 'selected' : '' }}>Programadas</option>
          <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completadas</option>
          <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Canceladas</option>
        </select>
      </div>
      <div class="col-md-2"><button type="submit" class="btn btn-outline-mk w-100">Filtrar</button></div>
      <div class="col-md-2"><a href="{{ route('CLI.Sesiones.index', ['today' => 1]) }}" class="btn btn-accent-mk w-100"><i class="fas fa-calendar-day me-1"></i>Hoy</a></div>
    </form>
  </div>
</div>

<div class="content-card">
  <div class="card-body p-0">
    <div class="table-container">
      <table class="table mk-table mb-0">
        <thead><tr><th>Fecha/Hora</th><th>Paciente</th><th>Tipo</th><th>Terapeuta</th><th>Duración</th><th>Estado</th><th style="width:80px;text-align:center;">Acciones</th></tr></thead>
        <tbody>
          @forelse($sessions as $s)
          <tr>
            <td>{{ $s->session_date->format('d/m/Y H:i') }}</td>
            <td>@if($s->patient)<a href="{{ route('ADS.Pacientes.show', $s->patient) }}" style="color:var(--mk-primary);text-decoration:none;">{{ $s->patient->full_name }}</a>@else<span class="text-muted">—</span>@endif</td>
            <td>{{ ucfirst($s->session_type) }}</td>
            <td>{{ $s->therapist->name ?? '—' }}</td>
            <td>{{ $s->duration_minutes }} min</td>
            <td>
              @switch($s->status)
                @case('completed')<span class="badge badge-status badge-active">Completada</span>@break
                @case('scheduled')<span class="badge badge-status badge-pending">Programada</span>@break
                @case('cancelled')<span class="badge badge-status badge-discharged">Cancelada</span>@break
                @default<span class="badge badge-status badge-critical">{{ ucfirst($s->status) }}</span>
              @endswitch
            </td>
            <td>
              <div class="act-row">
                <a href="{{ route('CLI.Sesiones.show', $s) }}" class="act-btn" title="Ver sesión"><i class="fas fa-eye"></i></a>
                <a href="{{ route('CLI.Sesiones.edit', $s) }}" class="act-btn ab-edit" title="Editar"><i class="fas fa-pen"></i></a>
              </div>
            </td>
          </tr>
          @empty
          <tr><td colspan="7" class="text-center py-4 text-muted">Sin sesiones registradas.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
<div class="d-flex justify-content-center mt-4">{{ $sessions->withQueryString()->links() }}</div>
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
  .act-btn:hover         { border-color: var(--mk-primary); color: var(--mk-primary); background: rgba(139,26,43,.05); }
  .act-btn.ab-edit:hover { border-color: #6c757d; color: #6c757d; background: rgba(108,117,125,.06); }
</style>
@endpush
