@extends('layouts.clinical')
@section('title', 'Usuarios')
@section('page-title', 'Gestión de Usuarios')

@section('content')
<div class="page-header d-flex justify-content-between align-items-end mb-4">
  <div>
    <h1 class="fw-bold mb-1" style="color: var(--mk-primary-dark); letter-spacing: -0.5px;">Gestión de Usuarios</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none" style="color: var(--mk-accent);">Inicio</a></li>
        <li class="breadcrumb-item active text-muted">Usuarios</li>
      </ol>
    </nav>
  </div>
  @canWrite
  <a href="{{ route('DIR.Usuarios.create') }}" class="btn btn-primary-mk shadow-sm px-4 rounded-pill">
    <i class="fas fa-plus me-2"></i>Nuevo Usuario
  </a>
  @endcanWrite
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert" style="border-left: 4px solid var(--mk-success) !important; background: rgba(25,135,84,0.05);">
  <i class="fas fa-check-circle me-2 text-success"></i>{{ session('success') }}
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<!-- Filters -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: var(--mk-radius-lg); overflow: hidden;">
  <div class="card-body p-4 bg-white">
    <form method="GET" class="row gx-3 gy-2 align-items-end">
      <div class="col-md-5 col-sm-12">
        <label class="form-label text-uppercase fw-bold text-muted" style="font-size: 0.75rem; letter-spacing: 0.5px;"><i class="fas fa-search me-1"></i> Buscar</label>
        <div class="input-group" style="height: 42px;">
          <input type="text" name="search" class="form-control shadow-none border-light bg-light" placeholder="Buscar por nombre o email..." value="{{ request('search') }}" style="border-radius: 8px 0 0 8px;">
          <button type="submit" class="btn btn-primary-mk shadow-sm" style="border-radius: 0 8px 8px 0;"><i class="fas fa-search"></i></button>
        </div>
      </div>
      <div class="col-md-4 col-sm-8 mt-3 mt-md-0">
        <label class="form-label text-uppercase fw-bold text-muted" style="font-size: 0.75rem; letter-spacing: 0.5px;"><i class="fas fa-filter me-1"></i> Filtrar por rol</label>
        <select name="role" class="form-select shadow-none border-light bg-light" style="height: 42px; border-radius: 8px;" onchange="this.form.submit()">
          <option value="">Todos los roles</option>
          @foreach($roleLabels as $key => $label)
            <option value="{{ $key }}" {{ request('role') === $key ? 'selected' : '' }}>{{ $label }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-auto mt-3 mt-md-0">
        <a href="{{ route('DIR.Usuarios.index') }}" class="btn btn-light shadow-sm d-flex align-items-center justify-content-center" style="height: 42px; border-radius: 8px; color: var(--mk-text-secondary); padding: 0 1rem;">
          <i class="fas fa-eraser me-2"></i> Limpiar
        </a>
      </div>
    </form>
  </div>
</div>

<!-- Catalog Table -->
<div class="card border-0 shadow-sm" style="border-radius: var(--mk-radius-lg); overflow: hidden; background: #fff;">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0 mk-table">
      <thead style="background: rgba(var(--mk-primary-rgb), 0.05);">
        <tr>
          <th class="py-3 px-4 text-uppercase text-muted fw-bold" style="font-size: 0.75rem; letter-spacing: 0.5px; border-bottom: 2px solid var(--mk-primary-light);">Usuario</th>
          <th class="py-3 px-4 text-uppercase text-muted fw-bold" style="font-size: 0.75rem; letter-spacing: 0.5px; border-bottom: 2px solid var(--mk-primary-light);">Rol y Departamento</th>
          <th class="py-3 px-4 text-uppercase text-muted fw-bold" style="font-size: 0.75rem; letter-spacing: 0.5px; border-bottom: 2px solid var(--mk-primary-light);">Cédula</th>
          <th class="py-3 px-4 text-uppercase text-muted fw-bold text-center" style="font-size: 0.75rem; letter-spacing: 0.5px; border-bottom: 2px solid var(--mk-primary-light);">Estatus</th>
          <th class="py-3 px-4 text-uppercase text-muted fw-bold text-end" style="font-size: 0.75rem; letter-spacing: 0.5px; border-bottom: 2px solid var(--mk-primary-light);">Acciones</th>
        </tr>
      </thead>
      <tbody>
        @forelse($users as $u)
        <tr style="transition: all 0.2s ease;">
          <td class="py-3 px-4">
            <div class="d-flex align-items-center">
              <div class="avatar-circle me-3 d-flex align-items-center justify-content-center text-white fw-bold shadow-sm" 
                   style="width: 45px; height: 45px; border-radius: 50%; background: linear-gradient(135deg, var(--mk-primary-light), var(--mk-primary-dark)); font-size: 1rem; flex-shrink: 0;">
                {{ Str::upper(substr($u->name, 0, 2)) }}
              </div>
              <div>
                <h6 class="mb-0 fw-bold text-dark">{{ $u->name }}</h6>
                <small class="text-muted"><i class="fas fa-envelope me-1"></i>{{ $u->email }}</small>
              </div>
            </div>
          </td>
          <td class="py-3 px-4">
            <div class="mb-1">
              <span class="badge" style="background: rgba(var(--mk-accent-rgb), 0.15); color: var(--mk-accent-dark);">
                <i class="fas fa-user-tag me-1"></i> {{ $roleLabels[$u->role] ?? $u->role }}
              </span>
            </div>
            <small class="text-dark fw-medium">{{ $u->department ?? 'Sin departamento' }}</small>
          </td>
          <td class="py-3 px-4">
            <div class="text-dark font-monospace mb-1" style="font-size: 0.9rem;">{{ $u->professional_license ?? 'N/A' }}</div>
          </td>
          <td class="py-3 px-4 text-center">
            @if($u->status === 'active')
              <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1 rounded-pill">
                <i class="fas fa-check-circle me-1"></i>Activo
              </span>
            @else
              <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-2 py-1 rounded-pill">
                <i class="fas fa-times-circle me-1"></i>Inactivo
              </span>
            @endif
          </td>
          <td class="py-3 px-4 text-end">
            @canWrite
            <div class="btn-group shadow-sm" role="group">
              <a href="{{ route('DIR.Usuarios.edit', $u) }}" class="btn btn-light btn-sm text-secondary" title="Editar">
                <i class="fas fa-pen"></i>
              </a>
            </div>
            @endcanWrite
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="5" class="text-center py-5">
            <div class="d-inline-flex align-items-center justify-content-center bg-light rounded-circle mb-3" style="width: 80px; height: 80px;">
              <i class="fas fa-users-slash text-muted fa-2x"></i>
            </div>
            <h5 class="text-dark fw-bold">Sin registros de usuarios</h5>
            <p class="text-muted mb-4">No se encontraron usuarios que coincidan con los filtros.</p>
            @canWrite
            <a href="{{ route('DIR.Usuarios.create') }}" class="btn btn-primary-mk shadow-sm rounded-pill px-4">
              <i class="fas fa-plus me-2"></i>Registrar el primero
            </a>
            @endcanWrite
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<div class="d-flex justify-content-center mt-5 mb-4">
  {{ $users->withQueryString()->links() }}
</div>

<style>
  .card-hover-effect:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.08) !important;
  }
  .hover-bg-light {
    transition: background-color 0.2s ease;
  }
  .hover-bg-light:hover {
    background-color: rgba(0,0,0,0.04);
  }
  .page-item.active .page-link {
    background-color: var(--mk-primary);
    border-color: var(--mk-primary);
  }
  .page-link {
    color: var(--mk-primary);
  }
  .page-link:hover {
    color: var(--mk-primary-dark);
  }
  
  /* Additional responsiveness and aesthetic tweaks */
  .icon-box {
    transition: all 0.2s ease;
  }
  .card-hover-effect:hover .icon-box {
    background-color: rgba(var(--mk-primary-rgb), 0.1) !important;
  }
  .card-hover-effect:hover .icon-box i {
    color: var(--mk-primary) !important;
  }
</style>
@endsection
