@extends('layouts.clinical')

@section('title', 'Pacientes')
@section('page-title', 'Directorio de Pacientes')

@section('content')
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Directorio de Pacientes</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item active">Pacientes</li>
        </ol>
      </nav>
    </div>
    <a href="{{ route('ADS.Pacientes.create') }}" class="btn btn-primary-mk">
      <i class="fas fa-plus me-2"></i>Nuevo Paciente
    </a>
  </div>
</div>

<!-- Search & Filters -->
<div class="content-card mb-4">
  <div class="card-body py-3">
    <form method="GET" action="{{ route('ADS.Pacientes.index') }}" class="row g-2 align-items-end">
      <div class="col-md-5">
        <div class="input-group">
          <span class="input-group-text"><i class="fas fa-search"></i></span>
          <input type="text" name="search" class="form-control" placeholder="Buscar por nombre, folio o CURP..." value="{{ request('search') }}">
        </div>
      </div>
      <div class="col-md-3">
        <select name="status" class="form-select">
          <option value="">Todos los estatus</option>
          <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Activos</option>
          <option value="lead" {{ request('status') === 'lead' ? 'selected' : '' }}>Prospectos</option>
          <option value="scheduled" {{ request('status') === 'scheduled' ? 'selected' : '' }}>Programados</option>
          <option value="discharged" {{ request('status') === 'discharged' ? 'selected' : '' }}>Dados de alta</option>
          <option value="follow_up" {{ request('status') === 'follow_up' ? 'selected' : '' }}>Seguimiento</option>
        </select>
      </div>
      <div class="col-md-2">
        <button type="submit" class="btn btn-outline-mk w-100">Filtrar</button>
      </div>
      @if(request('search') || request('status'))
      <div class="col-md-2">
        <a href="{{ route('ADS.Pacientes.index') }}" class="btn btn-outline-secondary w-100">Limpiar</a>
      </div>
      @endif
    </form>
  </div>
</div>

<!-- Patients Table -->
<div class="content-card">
  <div class="card-body p-0">
    <div class="table-container">
      <table class="table mk-table mb-0">
        <thead>
          <tr>
            <th>Folio</th>
            <th>Paciente</th>
            <th>Edad</th>
            <th>Diagnóstico</th>
            <th>Estatus</th>
            <th>Registrado</th>
            <th class="text-end">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @forelse($patients as $patient)
          <tr>
            <td><strong style="color:var(--mk-primary);">{{ $patient->folio }}</strong></td>
            <td>
              <div class="d-flex align-items-center gap-2">
                <div class="user-avatar" style="width:32px;height:32px;font-size:11px;background:linear-gradient(135deg,var(--mk-primary-light),var(--mk-accent));">
                  {{ strtoupper(substr($patient->first_name, 0, 1) . substr($patient->last_name, 0, 1)) }}
                </div>
                <div>
                  <div style="font-weight:600;font-size:13px;">{{ $patient->full_name }}</div>
                  <div style="font-size:11px;color:var(--mk-text-secondary);">{{ $patient->gender === 'M' ? 'Masculino' : ($patient->gender === 'F' ? 'Femenino' : 'NB') }}</div>
                </div>
              </div>
            </td>
            <td>{{ $patient->age }} años</td>
            <td>
              @if($patient->primary_diagnosis_cie10)
                <span class="badge bg-light text-dark">{{ $patient->primary_diagnosis_cie10 }}</span>
              @else
                <span class="text-muted">—</span>
              @endif
            </td>
            <td>
              @switch($patient->status)
                @case('active')
                  <span class="badge badge-status badge-active">Activo</span>
                  @break
                @case('lead')
                  <span class="badge badge-status badge-pending">Prospecto</span>
                  @break
                @case('scheduled')
                  <span class="badge badge-status" style="background:rgba(13,202,240,0.12);color:#0AA2C0;">Programado</span>
                  @break
                @case('discharged')
                  <span class="badge badge-status badge-discharged">Alta</span>
                  @break
                @case('follow_up')
                  <span class="badge badge-status" style="background:rgba(111,66,193,0.12);color:#6F42C1;">Seguimiento</span>
                  @break
              @endswitch
            </td>
            <td><span class="text-muted">{{ $patient->created_at->format('d/m/Y') }}</span></td>
            <td class="text-end">
              <a href="{{ route('ADS.Pacientes.show', $patient) }}" class="btn btn-sm btn-outline-mk me-1" title="Ver expediente">
                <i class="fas fa-eye"></i>
              </a>
              <a href="{{ route('ADS.Pacientes.edit', $patient) }}" class="btn btn-sm btn-outline-secondary" title="Editar">
                <i class="fas fa-pen"></i>
              </a>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="7" class="text-center py-4">
              <i class="fas fa-users fa-2x text-muted mb-2"></i>
              <p class="text-muted mb-0">No se encontraron pacientes.</p>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Pagination -->
<div class="d-flex justify-content-center mt-4">
  {{ $patients->withQueryString()->links() }}
</div>
@endsection
