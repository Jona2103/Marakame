@extends('layouts.clinical')
@section('title', 'Usuarios')
@section('page-title', 'Gestión de Usuarios')

@section('content')
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Gestión de Usuarios</h1>
      <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li><li class="breadcrumb-item active">Usuarios</li></ol></nav>
    </div>
    <a href="{{ route('DIR.Usuarios.create') }}" class="btn btn-primary-mk"><i class="fas fa-plus me-2"></i>Nuevo Usuario</a>
  </div>
</div>

<div class="content-card mb-3">
  <div class="card-body py-3">
    <form method="GET" class="row g-2 align-items-end">
      <div class="col-md-4">
        <div class="input-group">
          <span class="input-group-text"><i class="fas fa-search"></i></span>
          <input type="text" name="search" class="form-control" placeholder="Buscar por nombre o email..." value="{{ request('search') }}">
        </div>
      </div>
      <div class="col-md-3">
        <select name="role" class="form-select">
          <option value="">Todos los roles</option>
          @foreach($roleLabels as $key => $label)
            <option value="{{ $key }}" {{ request('role') === $key ? 'selected' : '' }}>{{ $label }}</option>
          @endforeach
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
        <thead><tr><th>Usuario</th><th>Email</th><th>Rol</th><th>Departamento</th><th>Cédula</th><th>Estado</th><th class="text-end">Acciones</th></tr></thead>
        <tbody>
          @forelse($users as $u)
          <tr>
            <td>
              <div class="d-flex align-items-center gap-2">
                <div class="user-avatar" style="width:32px;height:32px;font-size:11px;background:linear-gradient(135deg,var(--mk-primary-light),var(--mk-accent));">{{ strtoupper(substr($u->name, 0, 2)) }}</div>
                <strong>{{ $u->name }}</strong>
              </div>
            </td>
            <td>{{ $u->email }}</td>
            <td><span class="badge bg-primary-subtle text-primary">{{ $roleLabels[$u->role] ?? $u->role }}</span></td>
            <td>{{ $u->department ?? '—' }}</td>
            <td>{{ $u->professional_license ?? '—' }}</td>
            <td><span class="badge badge-status {{ $u->status === 'active' ? 'badge-active' : 'badge-critical' }}">{{ ucfirst($u->status) }}</span></td>
            <td class="text-end">
              <a href="{{ route('DIR.Usuarios.edit', $u) }}" class="btn btn-sm btn-outline-mk"><i class="fas fa-pen"></i></a>
            </td>
          </tr>
          @empty
          <tr><td colspan="7" class="text-center py-4 text-muted">Sin usuarios.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
<div class="d-flex justify-content-center mt-4">{{ $users->withQueryString()->links() }}</div>
@endsection
