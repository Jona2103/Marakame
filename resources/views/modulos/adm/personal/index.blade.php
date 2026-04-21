@extends('layouts.clinical')
@section('title', 'Personal')
@section('page-title', 'Gestión de Personal')

@section('content')
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Gestión de Personal</h1>
      <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li><li class="breadcrumb-item"><a href="{{ route('ADM.dashboard') }}">ADM</a></li><li class="breadcrumb-item active">Personal</li></ol></nav>
    </div>
    <a href="{{ route('ADM.Personal.create') }}" class="btn btn-primary-mk"><i class="fas fa-plus me-2"></i>Nuevo Registro</a>
  </div>
</div>

@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

<div class="content-card mb-3">
  <div class="card-body">
    <form method="GET" class="row g-2 align-items-end">
      <div class="col-md-4">
        <label class="form-label small">Filtrar por área</label>
        <select name="area" class="form-select form-select-sm" onchange="this.form.submit()">
          <option value="">Todas las áreas</option>
          @foreach($areas as $a)
            <option value="{{ $a }}" {{ request('area') === $a ? 'selected' : '' }}>{{ $a }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-auto">
        <a href="{{ route('ADM.Personal.index') }}" class="btn btn-sm btn-outline-secondary">Limpiar</a>
      </div>
    </form>
  </div>
</div>

<div class="content-card">
  <div class="card-body p-0">
    <div class="table-container">
      <table class="table mk-table mb-0">
        <thead>
          <tr>
            <th>Nombre</th>
            <th>Área</th>
            <th>Puesto</th>
            <th>RFC</th>
            <th>Sueldo</th>
            <th>Fecha Ingreso</th>
            <th>Usuario Sistema</th>
            <th class="text-end">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @forelse($registros as $p)
          <tr>
            <td><strong>{{ $p->apellido }}, {{ $p->nombre }}</strong></td>
            <td>{{ $p->area }}</td>
            <td>{{ $p->puesto }}</td>
            <td><code>{{ $p->rfc }}</code></td>
            <td>${{ number_format((float)$p->sueldo, 2) }}</td>
            <td>{{ $p->fecha_ingreso?->format('d/m/Y') ?? '—' }}</td>
            <td>{{ $p->usuario?->name ?? '<span class="text-muted">Sin vincular</span>' }}</td>
            <td class="text-end">
              <a href="{{ route('ADM.Personal.show', $p) }}" class="btn btn-sm btn-outline-mk"><i class="fas fa-eye"></i></a>
              <a href="{{ route('ADM.Personal.edit', $p) }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-pen"></i></a>
            </td>
          </tr>
          @empty
          <tr><td colspan="8" class="text-center py-4 text-muted">Sin registros de personal.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
<div class="d-flex justify-content-center mt-4">{{ $registros->withQueryString()->links() }}</div>
@endsection
