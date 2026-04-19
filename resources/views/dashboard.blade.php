@extends('layouts.clinical')

@section('title', 'Inicio')
@section('page-title', 'Inicio')

@section('content')
<div class="page-header">
  <h1>Bienvenido, {{ $user->name }}</h1>
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item active">Inicio</li>
    </ol>
  </nav>
</div>

<div class="content-card mb-4">
  <div class="card-body p-4">
    <div class="row g-3 align-items-center">
      <div class="col-lg-8">
        <h5 class="mb-2">Accesos disponibles para tu perfil</h5>
        <p class="text-muted mb-0">
          Este espacio queda como inicio general. El contenido operativo vive dentro de cada módulo según los permisos de tu rol.
        </p>
      </div>
      <div class="col-lg-4 text-lg-end">
        <a href="{{ route($user->homeRoute()) }}" class="btn btn-outline-mk">Ir a mi módulo principal</a>
      </div>
    </div>
  </div>
</div>

<div class="row g-3">
  @forelse($availableModules as $module)
    <div class="col-md-6 col-xl-4">
      <a href="{{ route($module['route_name']) }}" class="text-decoration-none">
        <div class="content-card h-100">
          <div class="card-body d-flex align-items-center gap-3">
            <div class="kpi-icon icon-primary">
              <i class="fas fa-folder-open"></i>
            </div>
            <div>
              <div class="fw-bold" style="color:var(--mk-text);">{{ $module['label'] }}</div>
              <div class="text-muted small">Sección habilitada para tu usuario</div>
            </div>
          </div>
        </div>
      </a>
    </div>
  @empty
    <div class="col-12">
      <div class="content-card">
        <div class="card-body text-center py-5 text-muted">
          <i class="fas fa-lock fa-2x mb-3"></i>
          <p class="mb-0">No hay módulos habilitados para este usuario.</p>
        </div>
      </div>
    </div>
  @endforelse
</div>
@endsection
