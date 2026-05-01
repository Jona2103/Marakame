@extends('layouts.clinical')
@section('title', 'Solicitud ' . $requisicion->folio_requisicion)
@section('page-title', 'Detalle de Solicitud')

@push('styles')
<style>
.timeline-step { display:flex;align-items:flex-start;gap:14px;padding:14px 0;border-bottom:1px solid #F5F5F5; }
.timeline-step:last-child { border-bottom:none; }
.step-circle { width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:13px; }
.step-ok   { background:rgba(22,163,74,.12);  color:#16A34A; }
.step-wait { background:rgba(245,158,11,.12); color:#D97706; }
.step-no   { background:#F5F5F5; color:#CCC; }
.step-rej  { background:rgba(239,68,68,.12); color:#DC2626; }
</style>
@endpush

@section('content')

<div class="page-header">
  <nav style="font-size:12px;color:var(--mk-text-secondary);">
    <a href="{{ route('CLI.TerRequisiciones.index') }}" style="color:var(--mk-text-secondary);text-decoration:none;">Mis Solicitudes</a>
    <span class="mx-2">›</span>
    <span style="color:var(--mk-text);font-weight:600;">{{ $requisicion->folio_requisicion }}</span>
  </nav>
</div>

<div class="row g-4">

  {{-- Encabezado + artículos --}}
  <div class="col-lg-8">

    <div class="content-card animate-in mb-4">
      <div class="card-body">
        <div style="font-size:22px;font-weight:800;color:var(--mk-primary);">{{ $requisicion->folio_requisicion }}</div>
        <div style="font-size:13px;color:var(--mk-text-secondary);margin-top:4px;">
          <i class="fas fa-calendar me-1"></i>
          {{ $requisicion->fecha_solicitud?->isoFormat('D [de] MMMM YYYY') ?? '—' }}
        </div>
        @if($requisicion->justificacion)
        <div class="mt-4 p-3" style="background:#F9F9F9;border-radius:10px;border-left:3px solid var(--mk-primary);">
          <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--mk-text-secondary);margin-bottom:6px;">Justificación</div>
          <div style="font-size:13px;line-height:1.7;">{{ $requisicion->justificacion }}</div>
        </div>
        @endif
      </div>
    </div>

    <div class="content-card animate-in animate-delay-1">
      <div class="card-header-custom">
        <h5 class="mb-0"><i class="fas fa-boxes me-2" style="color:var(--mk-primary);"></i>Artículos Solicitados</h5>
        <span style="font-size:12px;color:var(--mk-text-secondary);">{{ $requisicion->articulos->count() }} artículo(s)</span>
      </div>
      <div class="card-body p-0">
        <table class="table mk-table mb-0">
          <thead>
            <tr>
              <th>#</th><th>DESCRIPCIÓN</th><th>UNIDAD</th>
              <th class="text-end">SOLICITADA</th>
              @if($requisicion->estatus === 'aprobada') <th class="text-end">APROBADA</th> @endif
            </tr>
          </thead>
          <tbody>
            @foreach($requisicion->articulos as $i => $art)
            <tr>
              <td style="color:var(--mk-text-secondary);font-size:12px;">{{ $i + 1 }}</td>
              <td>
                <div style="font-weight:600;font-size:13px;">{{ $art->descripcion }}</div>
                @if($art->suministro)
                  <div style="font-size:11px;color:var(--mk-text-secondary);"><i class="fas fa-link me-1"></i>{{ $art->suministro->clave }}</div>
                @endif
              </td>
              <td style="font-size:13px;">{{ $art->unidad }}</td>
              <td class="text-end" style="font-weight:700;">{{ $art->cantidad_solicitada }}</td>
              @if($requisicion->estatus === 'aprobada')
                <td class="text-end" style="font-weight:700;color:#16A34A;">{{ $art->cantidad_aprobada ?? '—' }}</td>
              @endif
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>

  </div>

  {{-- Sidebar --}}
  <div class="col-lg-4">

    <div class="content-card animate-in animate-delay-1 mb-4">
      <div class="card-header-custom">
        <h5 class="mb-0"><i class="fas fa-route me-2" style="color:var(--mk-primary);"></i>Estado de tu Solicitud</h5>
      </div>
      <div class="card-body">
        @php
          $esRechazada = $requisicion->estatus === 'rechazada';
          $pasos = [
            ['label'=>'Solicitud enviada',     'icon'=>'fa-paper-plane', 'ok'=>true, 'wait'=>false, 'meta'=>$requisicion->fecha_solicitud?->format('d M Y') ?? ''],
            ['label'=>'Revisión Jefe Clínico', 'icon'=>'fa-user-tie',   'ok'=>$requisicion->aprobacion_jefe_area,
             'wait'=>$requisicion->estatus==='pendiente_jefe',
             'meta'=>$requisicion->aprobacion_jefe_area ? ($requisicion->jefe_area_aprobado_en?->format('d M Y') ?? 'Aprobado') : ($esRechazada ? 'Rechazada' : 'Pendiente')],
            ['label'=>'Recursos Materiales',   'icon'=>'fa-boxes',       'ok'=>$requisicion->aprobacion_administracion,
             'wait'=>$requisicion->estatus==='pendiente_administracion',
             'meta'=>$requisicion->aprobacion_administracion ? ($requisicion->administracion_aprobado_en?->format('d M Y') ?? 'Aprobado') : 'Pendiente'],
            ['label'=>'Dirección',             'icon'=>'fa-building',    'ok'=>$requisicion->aprobacion_direccion,
             'wait'=>$requisicion->estatus==='pendiente_direccion',
             'meta'=>$requisicion->aprobacion_direccion ? ($requisicion->direccion_aprobado_en?->format('d M Y') ?? 'Aprobado') : 'Pendiente'],
          ];
        @endphp

        @foreach($pasos as $paso)
        <div class="timeline-step">
          <div class="step-circle
            {{ $paso['ok'] ? 'step-ok' : ($paso['wait'] ? 'step-wait' : ($esRechazada ? 'step-rej' : 'step-no')) }}">
            <i class="fas {{ $paso['ok'] ? 'fa-check' : ($paso['wait'] ? 'fa-hourglass-half' : ($esRechazada ? 'fa-times' : $paso['icon'])) }}"></i>
          </div>
          <div>
            <div style="font-size:13px;font-weight:600;">{{ $paso['label'] }}</div>
            <div style="font-size:11px;color:var(--mk-text-secondary);margin-top:2px;">{{ $paso['meta'] }}</div>
          </div>
        </div>
        @endforeach

        @if($esRechazada)
          <div class="mt-3 text-center" style="color:#DC2626;font-size:13px;font-weight:600;">
            <i class="fas fa-times-circle me-1"></i>Solicitud rechazada
          </div>
        @elseif($requisicion->estatus === 'aprobada')
          <div class="mt-3 text-center" style="color:#16A34A;font-size:13px;font-weight:600;">
            <i class="fas fa-check-circle me-1"></i>¡Solicitud aprobada!
          </div>
        @endif
      </div>
    </div>

    <a href="{{ route('CLI.TerRequisiciones.index') }}" class="btn btn-outline-mk w-100">
      <i class="fas fa-arrow-left me-2"></i>Volver a Mis Solicitudes
    </a>

  </div>

</div>

@endsection