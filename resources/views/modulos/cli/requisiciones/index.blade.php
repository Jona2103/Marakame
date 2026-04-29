@extends('layouts.clinical')
@section('title', 'Mis Requisiciones')
@section('page-title', 'Requisiciones Clínicas')

@push('styles')
<style>
.req-status {
  display: inline-flex; align-items: center; gap: 5px;
  padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 700;
  letter-spacing: .3px;
}
.req-status-pendiente { background: rgba(245,158,11,.12); color: #D97706; }
.req-status-direccion  { background: rgba(37,99,235,.12);  color: #2563EB; }
.req-status-aprobada   { background: rgba(22,163,74,.12);  color: #16A34A; }
.req-status-rechazada  { background: rgba(239,68,68,.12);  color: #DC2626; }
</style>
@endpush

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
    <div>
      <h1>Mis Requisiciones</h1>
      <p class="mb-0" style="color:var(--mk-text-secondary);font-size:14px;margin-top:2px;">
        Solicitudes de materiales enviadas a Recursos Materiales
      </p>
    </div>
    <a href="{{ route('CLI.Requisiciones.create') }}" class="btn btn-primary-mk">
      <i class="fas fa-plus me-2"></i>Nueva Requisición
    </a>
  </div>
</div>

@if(session('success'))
  <div class="alert alert-success mt-3" style="border-radius:10px;font-size:13px;">
    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
  </div>
@endif

<div class="content-card animate-in">
  <div class="card-header-custom">
    <h5 class="mb-0">
      <i class="fas fa-clipboard-list me-2" style="color:var(--mk-primary);"></i>
      Historial de Solicitudes
    </h5>
  </div>

  <div class="card-body p-0">
    <div class="table-container">
      <table class="table mk-table mb-0">
        <thead>
          <tr>
            <th>FOLIO</th>
            <th>FECHA</th>
            <th>ARTÍCULOS</th>
            <th>ESTADO</th>
            <th class="text-end">ACCIONES</th>
          </tr>
        </thead>
        <tbody>
          @forelse($requisiciones as $req)
          <tr>
            <td>
              <span style="font-weight:700;font-size:13px;color:var(--mk-primary);">{{ $req->folio_requisicion }}</span>
            </td>
            <td style="font-size:13px;">
              {{ \Carbon\Carbon::parse($req->fecha_solicitud)->format('d M Y') }}
            </td>
            <td>
              <span style="font-size:13px;">{{ $req->articulos_count }} artículo(s)</span>
            </td>
            <td>
              @php
                $map = [
                  'pendiente_jefe'           => ['cls' => 'req-status-pendiente', 'label' => 'Pendiente', 'icon' => 'fa-clock'],
                  'pendiente_administracion' => ['cls' => 'req-status-pendiente', 'label' => 'En Recursos Materiales', 'icon' => 'fa-hourglass-half'],
                  'pendiente_direccion'      => ['cls' => 'req-status-direccion',  'label' => 'En Dirección', 'icon' => 'fa-building'],
                  'aprobada'                 => ['cls' => 'req-status-aprobada',   'label' => 'Aprobada', 'icon' => 'fa-check-circle'],
                  'rechazada'                => ['cls' => 'req-status-rechazada',  'label' => 'Rechazada', 'icon' => 'fa-times-circle'],
                ];
                $info = $map[$req->estatus] ?? ['cls' => 'req-status-pendiente', 'label' => $req->estatus, 'icon' => 'fa-circle'];
              @endphp
              <span class="req-status {{ $info['cls'] }}">
                <i class="fas {{ $info['icon'] }}"></i>
                {{ $info['label'] }}
              </span>
            </td>
            <td class="text-end">
              <a href="{{ route('CLI.Requisiciones.show', $req) }}"
                 class="btn btn-sm btn-outline-mk">
                <i class="fas fa-eye me-1"></i>Ver
              </a>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="5" class="text-center py-5" style="color:var(--mk-text-secondary);font-size:13px;">
              <i class="fas fa-clipboard d-block mb-2" style="font-size:28px;color:#DEE2E6;"></i>
              No has enviado ninguna requisición todavía
              <div class="mt-3">
                <a href="{{ route('CLI.Requisiciones.create') }}" class="btn btn-sm btn-primary-mk">
                  <i class="fas fa-plus me-1"></i>Crear primera requisición
                </a>
              </div>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  @if($requisiciones->hasPages())
  <div class="px-4 py-3" style="border-top:1px solid #F0F0F0;">
    {{ $requisiciones->links() }}
  </div>
  @endif
</div>

@endsection
