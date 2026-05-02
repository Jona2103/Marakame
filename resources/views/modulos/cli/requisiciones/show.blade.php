@extends('layouts.clinical')
@section('title', 'Requisición ' . $requisicion->folio_requisicion)
@section('page-title', 'Detalle de Requisición')

@push('styles')
<style>
.req-status-pill {
  display: inline-flex; align-items: center; gap: 6px;
  padding: 5px 14px; border-radius: 20px; font-size: 12px; font-weight: 700;
}
.pill-pendiente  { background:rgba(245,158,11,.12); color:#D97706; }
.pill-direccion  { background:rgba(37,99,235,.12);  color:#2563EB; }
.pill-aprobada   { background:rgba(22,163,74,.12);  color:#16A34A; }
.pill-rechazada  { background:rgba(239,68,68,.12);  color:#DC2626; }

.timeline-step {
  display: flex; align-items: flex-start; gap: 14px;
  padding: 14px 0; border-bottom: 1px solid #F5F5F5;
}
.timeline-step:last-child { border-bottom: none; }
.step-circle {
  width: 32px; height: 32px; border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  flex-shrink: 0; font-size: 13px;
}
.step-ok   { background:rgba(22,163,74,.12);  color:#16A34A; }
.step-wait { background:rgba(245,158,11,.12); color:#D97706; }
.step-no   { background:#F5F5F5;              color:#CCC; }
.step-text { font-size:13px; font-weight:600; }
.step-meta { font-size:11px; color:var(--mk-text-secondary); margin-top:2px; }
</style>
@endpush

@section('content')

<div class="page-header">
  <nav style="font-size:12px;color:var(--mk-text-secondary);">
    <a href="{{ route('CLI.Requisiciones.index') }}" style="color:var(--mk-text-secondary);text-decoration:none;">Mis Requisiciones</a>
    <span class="mx-2">›</span>
    <span style="color:var(--mk-text);font-weight:600;">{{ $requisicion->folio_requisicion }}</span>
  </nav>
</div>

@php
  $statusMap = [
    'pendiente_jefe'           => ['cls' => 'pill-pendiente', 'label' => 'Pendiente', 'icon' => 'fa-clock'],
    'pendiente_administracion' => ['cls' => 'pill-pendiente', 'label' => 'En Recursos Materiales', 'icon' => 'fa-hourglass-half'],
    'pendiente_direccion'      => ['cls' => 'pill-direccion',  'label' => 'En Dirección', 'icon' => 'fa-building'],
    'aprobada'                 => ['cls' => 'pill-aprobada',   'label' => 'Aprobada', 'icon' => 'fa-check-circle'],
    'rechazada'                => ['cls' => 'pill-rechazada',  'label' => 'Rechazada', 'icon' => 'fa-times-circle'],
  ];
  $si = $statusMap[$requisicion->estatus] ?? ['cls' => 'pill-pendiente', 'label' => $requisicion->estatus, 'icon' => 'fa-circle'];
@endphp

<div class="row g-4">

  {{-- ── Encabezado + artículos ── --}}
  <div class="col-lg-8">

    {{-- Header card --}}
    <div class="content-card animate-in mb-4">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
          <div>
            <div style="font-size:22px;font-weight:800;color:var(--mk-primary);">
              {{ $requisicion->folio_requisicion }}
            </div>
            <div style="font-size:13px;color:var(--mk-text-secondary);margin-top:4px;">
              <i class="fas fa-calendar me-1"></i>
              {{ \Carbon\Carbon::parse($requisicion->fecha_solicitud)->isoFormat('D [de] MMMM YYYY') }}
              &nbsp;·&nbsp;
              <i class="fas fa-tag me-1"></i> Área Clínica
            </div>
          </div>
          <span class="req-status-pill {{ $si['cls'] }}">
            <i class="fas {{ $si['icon'] }}"></i>{{ $si['label'] }}
          </span>
        </div>

        @if($requisicion->justificacion)
        <div class="mt-4 p-3" style="background:#F9F9F9;border-radius:10px;border-left:3px solid var(--mk-primary);">
          <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--mk-text-secondary);margin-bottom:6px;">
            Justificación
          </div>
          <div style="font-size:13px;line-height:1.7;">{{ $requisicion->justificacion }}</div>
        </div>
        @endif
      </div>
    </div>

    {{-- Artículos --}}
    <div class="content-card animate-in animate-delay-1">
      <div class="card-header-custom">
        <h5 class="mb-0">
          <i class="fas fa-boxes me-2" style="color:var(--mk-primary);"></i>
          Artículos Solicitados
        </h5>
        <span style="font-size:12px;color:var(--mk-text-secondary);">{{ $requisicion->articulos->count() }} artículo(s)</span>
      </div>
      <div class="card-body p-0">
        <table class="table mk-table mb-0">
          <thead>
            <tr>
              <th>#</th>
              <th>DESCRIPCIÓN</th>
              <th>UNIDAD</th>
              <th class="text-end">CANT. SOLICITADA</th>
              @if($requisicion->estatus === 'aprobada')
                <th class="text-end">CANT. APROBADA</th>
              @endif
            </tr>
          </thead>
          <tbody>
            @foreach($requisicion->articulos as $i => $art)
            <tr>
              <td style="color:var(--mk-text-secondary);font-size:12px;">{{ $i + 1 }}</td>
              <td>
                <div style="font-weight:600;font-size:13px;">{{ $art->descripcion }}</div>
                @if($art->suministro)
                  <div style="font-size:11px;color:var(--mk-text-secondary);">
                    <i class="fas fa-link me-1"></i>{{ $art->suministro->clave }} — {{ $art->suministro->nombre }}
                  </div>
                @endif
              </td>
              <td style="font-size:13px;">{{ $art->unidad }}</td>
              <td class="text-end" style="font-weight:700;font-size:14px;">{{ $art->cantidad_solicitada }}</td>
              @if($requisicion->estatus === 'aprobada')
                <td class="text-end" style="font-weight:700;font-size:14px;color:#16A34A;">
                  {{ $art->cantidad_aprobada ?? '—' }}
                </td>
              @endif
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>

  </div>

  {{-- ── Sidebar: Timeline de aprobación ── --}}
  <div class="col-lg-4">
    <div class="content-card animate-in animate-delay-1">
      <div class="card-header-custom">
        <h5 class="mb-0">
          <i class="fas fa-route me-2" style="color:var(--mk-primary);"></i>
          Estado de Aprobación
        </h5>
      </div>
      <div class="card-body">

        @php
          $pasos = [
            [
              'label'    => 'Solicitud enviada',
              'meta'     => 'Área Clínica · ' . \Carbon\Carbon::parse($requisicion->fecha_solicitud)->format('d M Y'),
              'aprobado' => true,
              'icon'     => 'fa-paper-plane',
            ],
            [
              'label'    => 'Recursos Materiales',
              'meta'     => $requisicion->administracion
                              ? 'Aprobado por ' . $requisicion->administracion->name . ' · ' . $requisicion->administracion_aprobado_en?->format('d M Y')
                              : ($requisicion->estatus === 'rechazada' ? 'Rechazada' : 'Pendiente de revisión'),
              'aprobado' => $requisicion->aprobacion_administracion,
              'icon'     => 'fa-boxes',
              'waiting'  => in_array($requisicion->estatus, ['pendiente_administracion']),
              'rejected' => $requisicion->estatus === 'rechazada',
            ],
            [
              'label'    => 'Dirección',
              'meta'     => $requisicion->direccion
                              ? 'Aprobado por ' . $requisicion->direccion->name . ' · ' . $requisicion->direccion_aprobado_en?->format('d M Y')
                              : 'Pendiente',
              'aprobado' => $requisicion->aprobacion_direccion,
              'icon'     => 'fa-building',
              'waiting'  => $requisicion->estatus === 'pendiente_direccion',
            ],
          ];
        @endphp

        @foreach($pasos as $paso)
        <div class="timeline-step">
          <div class="step-circle {{ $paso['aprobado'] ? 'step-ok' : ($paso['waiting'] ?? false ? 'step-wait' : ($paso['rejected'] ?? false ? '' : 'step-no')) }}"
               style="{{ $paso['rejected'] ?? false ? 'background:rgba(239,68,68,.12);color:#DC2626;' : '' }}">
            <i class="fas {{ $paso['aprobado'] ? 'fa-check' : ($paso['waiting'] ?? false ? 'fa-hourglass-half' : ($paso['rejected'] ?? false ? 'fa-times' : $paso['icon'])) }}"></i>
          </div>
          <div>
            <div class="step-text">{{ $paso['label'] }}</div>
            <div class="step-meta">{{ $paso['meta'] }}</div>
          </div>
        </div>
        @endforeach

      </div>
    </div>

    {{-- Panel de aprobación cuando está pendiente_jefe --}}
    @if($requisicion->estatus === 'pendiente_jefe')
    <div class="content-card mb-3 animate-in"
         style="border-left:3px solid #D97706;background:rgba(245,158,11,.04);">
      <div class="card-body">
        <div style="font-size:12px;font-weight:800;text-transform:uppercase;letter-spacing:.5px;color:#D97706;margin-bottom:12px;">
          <i class="fas fa-user-tie me-2"></i>Revisión del Jefe Clínico
        </div>
        <p style="font-size:12px;color:var(--mk-text-secondary);margin-bottom:14px;">
          Esta solicitud fue enviada por {{ $requisicion->creadoPor?->name ?? 'un terapeuta' }}.
          Al aprobarla pasará directamente a Recursos Materiales.
        </p>
        <form method="POST"
              action="{{ route('ADM.Requisiciones.approve', [$requisicion, 'jefe_area']) }}">
          @csrf
          <button class="btn btn-primary-mk w-100 mb-2">
            <i class="fas fa-check me-2"></i>Aprobar y enviar a Recursos Materiales
          </button>
        </form>
        <form method="POST" action="{{ route('ADM.Requisiciones.reject', $requisicion) }}">
          @csrf
          <button type="submit"
                  class="btn w-100"
                  style="border:1.5px solid #DC2626;color:#DC2626;background:transparent;border-radius:8px;font-size:13px;font-weight:600;padding:8px;"
                  onclick="return confirm('¿Rechazar esta solicitud?')">
            <i class="fas fa-times me-2"></i>Rechazar
          </button>
        </form>
      </div>
    </div>
    @endif

    <div class="mt-3">
      <a href="{{ route('CLI.Requisiciones.index') }}" class="btn btn-outline-mk w-100">
        <i class="fas fa-arrow-left me-2"></i>Volver a Mis Requisiciones
      </a>
    </div>
  </div>

</div>

@endsection
