@extends('layouts.clinical')
@section('title', 'Auditoría de Logs')
@section('page-title', 'Auditoría de Actividad')

@section('content')
<div class="page-header">
  <div class="d-flex justify-content-between align-items-center">
    <div>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('DIR.dashboard') }}">Dirección</a></li>
          <li class="breadcrumb-item active">Auditoría</li>
        </ol>
      </nav>
      <h1>Auditoría del Sistema</h1>
      <p class="text-muted" style="font-size: 13px;">Registro completo de las acciones realizadas por los usuarios.</p>
    </div>
  </div>
</div>

<div class="content-card">
  <div class="card-header-custom d-flex justify-content-between align-items-center">
    <h5><i class="fas fa-list me-2 text-primary"></i> Historial de Acciones</h5>
    
    <form method="GET" action="{{ route('DIR.logs.index') }}" class="d-flex gap-2">
      <select name="action" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
        <option value="">Todas las acciones</option>
        <option value="created" {{ request('action') == 'created' ? 'selected' : '' }}>Creación</option>
        <option value="updated" {{ request('action') == 'updated' ? 'selected' : '' }}>Actualización</option>
        <option value="deleted" {{ request('action') == 'deleted' ? 'selected' : '' }}>Eliminación</option>
      </select>
    </form>
  </div>
  
  <div class="card-body p-0">
    <div class="table-container">
      <table class="table mk-table mb-0">
        <thead>
          <tr>
            <th>Fecha y Hora</th>
            <th>Usuario</th>
            <th>Rol</th>
            <th>Acción</th>
            <th>Módulo/Entidad</th>
            <th>IP Address</th>
          </tr>
        </thead>
        <tbody>
          @forelse($logs as $log)
            <tr>
              <td style="font-size: 12px; color: var(--mk-text-secondary);">
                {{ $log->created_at->format('d M Y H:i:s') }}
              </td>
              <td>
                <strong>{{ $log->user ? $log->user->name : 'Sistema' }}</strong>
              </td>
              <td>
                <span class="badge bg-light text-dark border">{{ $log->user_role ?: 'N/A' }}</span>
              </td>
              <td>
                @if($log->action == 'created')
                  <span class="text-success"><i class="fas fa-plus-circle me-1"></i> Creó</span>
                @elseif($log->action == 'updated')
                  <span class="text-primary"><i class="fas fa-edit me-1"></i> Actualizó</span>
                @elseif($log->action == 'deleted')
                  <span class="text-danger"><i class="fas fa-trash-alt me-1"></i> Eliminó</span>
                @else
                  <span>{{ $log->action }}</span>
                @endif
              </td>
              <td>
                <code>{{ class_basename($log->model_type) }} #{{ $log->model_id }}</code>
              </td>
              <td style="font-size: 12px; color: var(--mk-text-secondary);">
                {{ $log->ip_address }}
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center py-4 text-muted">No se encontraron registros de auditoría.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
  @if($logs->hasPages())
  <div class="card-footer bg-white">
    {{ $logs->links() }}
  </div>
  @endif
</div>
@endsection
