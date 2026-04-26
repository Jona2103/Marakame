@extends('layouts.clinical')
@section('title', 'Planes de Tratamiento')
@section('page-title', 'Planes de Tratamiento')

@section('content')
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Planes de Tratamiento</h1>
      <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li><li class="breadcrumb-item active">Planes</li></ol></nav>
    </div>
    <a href="{{ route('CLI.Planes.create') }}" class="btn btn-primary-mk"><i class="fas fa-plus me-2"></i>Nuevo Plan</a>
  </div>
</div>

<div class="content-card mb-3">
  <div class="card-body py-3">
    <form method="GET" class="row g-2 align-items-end">
      <div class="col-md-3">
        <select name="status" class="form-select">
          <option value="">Todos</option>
          <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Activos</option>
          <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Borrador</option>
          <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completados</option>
        </select>
      </div>
      <div class="col-md-2">
        <div class="form-check mt-2">
          <input class="form-check-input" type="checkbox" name="needs_review" value="1" id="reviewCheck" {{ request('needs_review') ? 'checked' : '' }}>
          <label class="form-check-label" for="reviewCheck" style="font-size:13px;">Requiere revisión</label>
        </div>
      </div>
      <div class="col-md-2"><button type="submit" class="btn btn-outline-mk w-100">Filtrar</button></div>
    </form>
  </div>
</div>

<div class="content-card">
  <div class="card-body p-0">
    <div class="table-container">
      <table class="table mk-table mb-0">
        <thead><tr><th>Paciente</th><th>Fecha Plan</th><th>Estancia Est.</th><th>Creado por</th><th>Aprobado por</th><th>Revisión</th><th>Estado</th><th class="text-end">Acciones</th></tr></thead>
        <tbody>
          @forelse($plans as $plan)
          <tr>
            <td>@if($plan->patient)<a href="{{ route('ADS.Pacientes.show', $plan->patient) }}" style="color:var(--mk-primary);text-decoration:none;">{{ $plan->patient->full_name }}</a>@else<span class="text-muted">—</span>@endif</td>
            <td>{{ $plan->plan_date->format('d/m/Y') }}</td>
            <td>{{ $plan->estimated_stay_days ?? '—' }} días</td>
            <td>{{ $plan->createdBy->name ?? '—' }}</td>
            <td>{{ $plan->approvedBy->name ?? '— Pendiente' }}</td>
            <td>
              @if($plan->needs_review)
                <span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i>Revisar</span>
              @else
                <span class="text-muted">{{ $plan->next_review_date?->format('d/m') ?? '—' }}</span>
              @endif
            </td>
            <td>
              @switch($plan->status)
                @case('active')<span class="badge badge-status badge-active">Activo</span>@break
                @case('draft')<span class="badge badge-status badge-pending">Borrador</span>@break
                @default<span class="badge badge-status badge-discharged">{{ ucfirst($plan->status) }}</span>
              @endswitch
            </td>
            <td class="text-end">
              <a href="{{ route('CLI.Planes.show', $plan) }}" class="btn btn-sm btn-outline-mk"><i class="fas fa-eye"></i></a>
              <a href="{{ route('CLI.Planes.edit', $plan) }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-pen"></i></a>
            </td>
          </tr>
          @empty
          <tr><td colspan="8" class="text-center py-4 text-muted">Sin planes registrados.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
<div class="d-flex justify-content-center mt-4">{{ $plans->withQueryString()->links() }}</div>
@endsection
