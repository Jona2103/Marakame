@extends('layouts.clinical')
@section('title', 'Requisición ' . $requisicion->folio_requisicion)
@section('page-title', 'Detalle de Requisición')

@push('styles')
<style>
.req-status-pill {
  display:inline-flex; align-items:center; gap:6px;
  padding:5px 14px; border-radius:20px; font-size:12px; font-weight:700;
}
.pill-pendiente  { background:rgba(245,158,11,.12); color:#D97706; }
.pill-adm        { background:rgba(37,99,235,.12);  color:#2563EB; }
.pill-direccion  { background:rgba(124,58,237,.12); color:#7C3AED; }
.pill-aprobada   { background:rgba(22,163,74,.12);  color:#16A34A; }
.pill-rechazada  { background:rgba(239,68,68,.12);  color:#DC2626; }

.timeline-step { display:flex; align-items:flex-start; gap:14px; padding:14px 0; border-bottom:1px solid #F5F5F5; }
.timeline-step:last-child { border-bottom:none; }
.step-circle { width:32px; height:32px; border-radius:50%; display:flex; align-items:center; justify-content:center; flex-shrink:0; font-size:13px; }
.step-ok   { background:rgba(22,163,74,.12);  color:#16A34A; }
.step-wait { background:rgba(245,158,11,.12); color:#D97706; }
.step-no   { background:#F5F5F5; color:#CCC; }
.step-err  { background:rgba(239,68,68,.12);  color:#DC2626; }
.step-text { font-size:13px; font-weight:600; color:var(--mk-text); }
.step-meta { font-size:11px; color:var(--mk-text-secondary); margin-top:2px; line-height:1.4; }

.action-panel { border-radius:12px; border:2px solid #D97706; background:rgba(245,158,11,.04); padding:20px; }
</style>
@endpush

@section('content')

@php
  $statusMap = [
    'pendiente_jefe'           => ['cls'=>'pill-pendiente', 'label'=>'Pendiente revisión',         'icon'=>'fa-clock'],
    'pendiente_administracion' => ['cls'=>'pill-adm',       'label'=>'En Recursos Materiales',      'icon'=>'fa-hourglass-half'],
    'pendiente_direccion'      => ['cls'=>'pill-direccion',  'label'=>'En Dirección',               'icon'=>'fa-building'],
    'aprobada'                 => ['cls'=>'pill-aprobada',   'label'=>'Aprobada',                   'icon'=>'fa-check-circle'],
    'rechazada'                => ['cls'=>'pill-rechazada',  'label'=>'Rechazada',                  'icon'=>'fa-times-circle'],
  ];
  $si = $statusMap[$requisicion->estatus] ?? ['cls'=>'pill-pendiente','label'=>$requisicion->estatus,'icon'=>'fa-circle'];
  $solicitante = $requisicion->creadoPor?->name ?: 'Terapeuta';
  $esPendienteJefe = $requisicion->estatus === 'pendiente_jefe';
@endphp

{{-- Breadcrumb --}}
<div class="page-header">
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
    <nav style="font-size:12px;color:var(--mk-text-secondary);">
      <a href="{{ route('CLI.Requisiciones.index') }}" style="color:var(--mk-text-secondary);text-decoration:none;">
        <i class="fas fa-clipboard-list me-1"></i>Requisiciones Clínicas
      </a>
      <span class="mx-2">›</span>
      <span style="color:var(--mk-text);font-weight:600;">{{ $requisicion->folio_requisicion }}</span>
    </nav>
    <span class="req-status-pill {{ $si['cls'] }}">
      <i class="fas {{ $si['icon'] }}"></i>{{ $si['label'] }}
    </span>
  </div>
</div>

<div class="row g-4">

  {{-- ── Columna principal ── --}}
  <div class="col-lg-8">

    {{-- Header info --}}
    <div class="content-card animate-in mb-4">
      <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
          <div>
            <div style="font-size:26px;font-weight:800;color:var(--mk-primary);letter-spacing:-.5px;">
              {{ $requisicion->folio_requisicion }}
            </div>
            <div style="font-size:13px;color:var(--mk-text-secondary);margin-top:6px;display:flex;gap:16px;flex-wrap:wrap;">
              <span><i class="fas fa-calendar me-1"></i>
                {{ \Carbon\Carbon::parse($requisicion->fecha_solicitud)->isoFormat('D [de] MMMM [de] YYYY') }}
              </span>
              <span><i class="fas fa-tag me-1"></i>Área Clínica</span>
              <span><i class="fas fa-user me-1"></i>Solicitado por <strong>{{ $solicitante }}</strong></span>
            </div>
          </div>
        </div>

        @if($requisicion->justificacion)
        <div class="p-3" style="background:#F9FAFB;border-radius:10px;border-left:3px solid var(--mk-primary);">
          <div style="font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:var(--mk-text-secondary);margin-bottom:6px;">
            Justificación
          </div>
          <div style="font-size:13px;line-height:1.75;color:var(--mk-text);">{{ $requisicion->justificacion }}</div>
        </div>
        @endif
      </div>
    </div>

    {{-- Artículos solicitados --}}
    <div class="content-card animate-in animate-delay-1">
      <div class="card-header-custom">
        <h5 class="mb-0">
          <i class="fas fa-boxes me-2" style="color:var(--mk-primary);"></i>
          Artículos Solicitados
        </h5>
        <span style="font-size:12px;color:var(--mk-text-secondary);">
          {{ $requisicion->articulos->count() }} artículo(s)
        </span>
      </div>
      <div class="card-body p-0">
        @if($requisicion->articulos->isEmpty())
          <div class="text-center py-5" style="color:var(--mk-text-secondary);font-size:13px;">
            <i class="fas fa-box-open d-block mb-2" style="font-size:28px;opacity:.4;"></i>
            Sin artículos registrados.
          </div>
        @else
        <table class="table mk-table mb-0">
          <thead>
            <tr>
              <th style="width:40px">#</th>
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
              <td style="color:var(--mk-text-secondary);font-size:12px;font-weight:600;">{{ $i + 1 }}</td>
              <td>
                <div style="font-weight:600;font-size:13px;">{{ $art->descripcion }}</div>
                @if($art->suministro)
                  <div style="font-size:11px;color:var(--mk-text-secondary);margin-top:2px;">
                    <i class="fas fa-link me-1"></i>{{ $art->suministro->clave }} — {{ $art->suministro->nombre }}
                  </div>
                @endif
              </td>
              <td style="font-size:13px;">{{ $art->unidad }}</td>
              <td class="text-end" style="font-weight:700;font-size:15px;">{{ $art->cantidad_solicitada }}</td>
              @if($requisicion->estatus === 'aprobada')
                <td class="text-end" style="font-weight:700;font-size:15px;color:#16A34A;">
                  {{ $art->cantidad_aprobada ?? '—' }}
                </td>
              @endif
            </tr>
            @endforeach
          </tbody>
        </table>
        @endif
      </div>
    </div>

  </div>

  {{-- ── Sidebar derecho ── --}}
  <div class="col-lg-4">

    {{-- Panel aprobar/rechazar (solo si pendiente_jefe) --}}
    @if($esPendienteJefe)
    <div class="action-panel mb-4 animate-in">
      <div style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:.8px;color:#D97706;margin-bottom:10px;">
        <i class="fas fa-user-tie me-2"></i>Revisión — Jefe Clínico
      </div>
      <p style="font-size:13px;color:var(--mk-text-secondary);margin-bottom:16px;line-height:1.6;">
        <strong>{{ $solicitante }}</strong> envió esta solicitud para tu revisión.
        Al aprobarla pasará directamente a <strong>Recursos Materiales</strong>.
      </p>

      <form method="POST" action="{{ route('CLI.Requisiciones.approve', $requisicion) }}" class="mb-2">
        @csrf
        <button type="submit" class="btn btn-primary-mk w-100">
          <i class="fas fa-check me-2"></i>Aprobar y enviar a Recursos Materiales
        </button>
      </form>

      <form method="POST" action="{{ route('CLI.Requisiciones.reject', $requisicion) }}">
        @csrf
        <button type="submit"
                class="btn w-100"
                style="border:1.5px solid #DC2626;color:#DC2626;background:transparent;border-radius:8px;font-size:13px;font-weight:600;padding:8px;">
          <i class="fas fa-times me-2"></i>Rechazar solicitud
        </button>
      </form>
    </div>
    @endif

    {{-- Timeline de aprobación --}}
    <div class="content-card animate-in animate-delay-1 mb-3">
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
              'label'   => 'Solicitud enviada',
              'meta'    => 'Área Clínica · ' . \Carbon\Carbon::parse($requisicion->fecha_solicitud)->format('d M Y'),
              'estado'  => 'ok',
              'icon'    => 'fa-paper-plane',
            ],
            [
              'label'   => 'Jefe Clínico',
              'meta'    => $requisicion->aprobacion_jefe_area
                            ? 'Aprobado el ' . ($requisicion->jefe_area_aprobado_en?->format('d M Y') ?? '—')
                            : ($requisicion->estatus === 'rechazada' ? 'Rechazada' : ($esPendienteJefe ? 'En revisión' : 'Pendiente')),
              'estado'  => $requisicion->aprobacion_jefe_area ? 'ok'
                          : ($requisicion->estatus === 'rechazada' ? 'err'
                          : ($esPendienteJefe ? 'wait' : 'no')),
              'icon'    => 'fa-user-tie',
            ],
            [
              'label'   => 'Recursos Materiales',
              'meta'    => $requisicion->aprobacion_administracion
                            ? 'Aprobado el ' . ($requisicion->administracion_aprobado_en?->format('d M Y') ?? '—')
                            : ($requisicion->estatus === 'pendiente_administracion' ? 'En revisión' : 'Pendiente'),
              'estado'  => $requisicion->aprobacion_administracion ? 'ok'
                          : ($requisicion->estatus === 'pendiente_administracion' ? 'wait' : 'no'),
              'icon'    => 'fa-boxes',
            ],
            [
              'label'   => 'Dirección',
              'meta'    => $requisicion->aprobacion_direccion
                            ? 'Aprobado el ' . ($requisicion->direccion_aprobado_en?->format('d M Y') ?? '—')
                            : ($requisicion->estatus === 'pendiente_direccion' ? 'En revisión' : 'Pendiente'),
              'estado'  => $requisicion->aprobacion_direccion ? 'ok'
                          : ($requisicion->estatus === 'pendiente_direccion' ? 'wait' : 'no'),
              'icon'    => 'fa-building',
            ],
          ];

          $iconMap  = ['ok'=>'fa-check','wait'=>'fa-hourglass-half','err'=>'fa-times','no'=>null];
          $classMap = ['ok'=>'step-ok','wait'=>'step-wait','err'=>'step-err','no'=>'step-no'];
        @endphp

        @foreach($pasos as $paso)
        <div class="timeline-step">
          <div class="step-circle {{ $classMap[$paso['estado']] }}">
            <i class="fas {{ $iconMap[$paso['estado']] ?? $paso['icon'] }}"></i>
          </div>
          <div>
            <div class="step-text">{{ $paso['label'] }}</div>
            <div class="step-meta">{{ $paso['meta'] }}</div>
          </div>
        </div>
        @endforeach

      </div>
    </div>

    <a href="{{ route('CLI.Requisiciones.index') }}" class="btn btn-outline-mk w-100">
      <i class="fas fa-arrow-left me-2"></i>Volver a Requisiciones
    </a>

  </div>
</div>

@endsection
