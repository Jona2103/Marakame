@extends('layouts.clinical')
@section('title', 'Admisiones')
@section('page-title', 'Ingresos y Egresos')

@section('content')
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Ingresos y Egresos</h1>
      <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li><li class="breadcrumb-item active">Admisiones</li></ol></nav>
    </div>
    <a href="{{ route('ADS.Admisiones.create') }}" class="btn btn-primary-mk"><i class="fas fa-plus me-2"></i>Nuevo Ingreso</a>
  </div>
</div>

<div class="content-card mb-3">
  <div class="card-body py-3">
    <form method="GET" class="row g-2 align-items-end">
      <div class="col-md-3">
        <select name="status" class="form-select">
          <option value="">Activas</option>
          <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Internados</option>
          <option value="discharged" {{ request('status') === 'discharged' ? 'selected' : '' }}>Dados de alta</option>
        </select>
      </div>
      <div class="col-md-2"><button type="submit" class="btn btn-outline-mk w-100">Filtrar</button></div>
    </form>
  </div>
</div>

<div class="content-card">
  <div class="card-body p-0">
    <div class="table-container">
      <table class="table mk-table mb-0">
        <thead><tr><th>Paciente</th><th>Cama</th><th>Ingreso</th><th>Días</th><th>Tipo</th><th>Admitido por</th><th>Estado</th><th class="text-end">Acciones</th></tr></thead>
        <tbody>
          @forelse($admissions as $adm)
          <tr>
            <td><a href="{{ route('ADS.Pacientes.show', $adm->patient) }}" style="color:var(--mk-primary);text-decoration:none;font-weight:600;">{{ $adm->patient->full_name }}</a></td>
            <td><strong>{{ $adm->bed_number ?? '—' }}</strong></td>
            <td>{{ $adm->admission_date->format('d/m/Y') }}</td>
            <td>{{ $adm->stay_days }} días</td>
            <td>{{ ucfirst($adm->admission_type) }}</td>
            <td>{{ $adm->admittedBy->name ?? '—' }}</td>
            <td><span class="badge badge-status {{ $adm->status === 'active' ? 'badge-active' : 'badge-discharged' }}">{{ $adm->status === 'active' ? 'Internado' : 'Alta' }}</span></td>
            <td class="text-end"><a href="{{ route('ADS.Admisiones.show', $adm) }}" class="btn btn-sm btn-outline-mk"><i class="fas fa-eye"></i></a></td>
          </tr>
          @empty
          <tr><td colspan="8" class="text-center py-4 text-muted">Sin admisiones registradas.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
<div class="d-flex justify-content-center mt-4">{{ $admissions->withQueryString()->links() }}</div>


@endsection

