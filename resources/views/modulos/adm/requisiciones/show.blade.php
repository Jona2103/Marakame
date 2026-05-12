@extends('layouts.clinical')
@section('title', 'Requisición ' . $requisicion->folio_requisicion)
@section('page-title', 'Detalle de Requisición')

@push('styles')
<style>
.approval-stepper { display:flex; align-items:flex-start; gap:0; position:relative; padding:8px 0; }
.approval-stepper::before {
  content:''; position:absolute; top:20px; left:20px; right:20px;
  height:2px; background:#EBEBEB; z-index:0;
}
.step-item { flex:1; text-align:center; position:relative; z-index:1; }
.step-circle {
  width:40px; height:40px; border-radius:50%; margin:0 auto 8px;
  display:flex;align-items:center;justify-content:center;
  font-size:15px; font-weight:700; border:2px solid;
}
.step-done  { background:#16A34A; border-color:#16A34A; color:#fff; }
.step-active{ background:#EA580C; border-color:#EA580C; color:#fff; }
.step-idle  { background:#fff;    border-color:#D1D5DB; color:#9CA3AF; }
.step-reject{ background:#DC2626; border-color:#DC2626; color:#fff; }
.step-label { font-size:11px; font-weight:700; color:var(--mk-text-secondary); letter-spacing:.3px; }
.step-meta  { font-size:10px; color:var(--mk-text-secondary); margin-top:2px; line-height:1.4; }

.action-panel {
  background:linear-gradient(135deg,rgba(249,115,22,.06) 0%,rgba(234,88,12,.04) 100%);
  border:1.5px solid rgba(249,115,22,.25); border-radius:14px; padding:20px;
}
.action-panel-approve {
  background:linear-gradient(135deg,rgba(22,163,74,.06) 0%,rgba(16,185,129,.04) 100%);
  border:1.5px solid rgba(22,163,74,.25);
}
.action-panel-title {
  font-size:12px; font-weight:800; letter-spacing:.4px;
  margin-bottom:14px;
  display:flex; align-items:center; gap:8px;
}
.qty-input {
  width:72px; text-align:center;
  border:1px solid #E5E5E5; border-radius:6px;
  padding:4px 8px; font-size:12px; font-weight:600;
}
.qty-input:focus { outline:none; border-color:var(--mk-primary); }
.qty-input.is-invalid { border-color:#DC2626; }
.rechazo-card {
  background:rgba(220,38,38,.04);
  border:1.5px solid rgba(220,38,38,.25);
  border-radius:12px; padding:16px;
}
</style>
@endpush

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
    <nav style="font-size:12px;color:var(--mk-text-secondary);">
      <a href="{{ route('ADM.Requisiciones.index') }}" style="color:var(--mk-text-secondary);text-decoration:none;">Requisiciones</a>
      <span class="mx-2">›</span>
      <span style="color:var(--mk-text);font-weight:600;">{{ $requisicion->folio_requisicion }}</span>
    </nav>
    <a href="{{ route('ADM.Requisiciones.print', $requisicion) }}" target="_blank" class="btn btn-outline-mk btn-sm d-print-none">
      <i class="fas fa-print me-1"></i>Imprimir
    </a>
  </div>
</div>

@if(session('success'))
<div class="alert alert-success mt-3 d-print-none" style="border-radius:10px;font-size:13px;">
  <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
</div>
@endif
@if(session('error'))
<div class="alert alert-danger mt-3 d-print-none" style="border-radius:10px;font-size:13px;">
  <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
</div>
@endif

@php
  $esRechazada = $requisicion->estatus === 'rechazada';
  $esAprobada  = $requisicion->estatus === 'aprobada';

  $pasos = [
    ['label'=>'Jefe de Área',    'aprobado'=>$requisicion->aprobacion_jefe_area,      'activo'=>$requisicion->estatus==='pendiente_jefe',           'ts'=>$requisicion->jefe_area_aprobado_en,      'user'=>$requisicion->jefeArea,        'icon'=>'fa-user-tie'],
    ['label'=>'Rec. Materiales', 'aprobado'=>$requisicion->aprobacion_administracion, 'activo'=>$requisicion->estatus==='pendiente_administracion', 'ts'=>$requisicion->administracion_aprobado_en, 'user'=>$requisicion->administracion,  'icon'=>'fa-boxes'],
    ['label'=>'Dirección',       'aprobado'=>$requisicion->aprobacion_direccion,      'activo'=>$requisicion->estatus==='pendiente_direccion',      'ts'=>$requisicion->direccion_aprobado_en,      'user'=>$requisicion->direccion,       'icon'=>'fa-building'],
  ];
@endphp

{{-- Stepper --}}
<div class="content-card animate-in mb-4 d-print-none">
  <div class="card-body">
    <div class="approval-stepper">
      @foreach($pasos as $paso)
      <div class="step-item">
        <div class="step-circle {{ $esRechazada && !$paso['aprobado'] ? 'step-idle' : ($paso['aprobado'] ? 'step-done' : ($paso['activo'] ? 'step-active' : 'step-idle')) }}">
          <i class="fas {{ $paso['aprobado'] ? 'fa-check' : ($paso['activo'] ? 'fa-hourglass-half' : $paso['icon']) }}"></i>
        </div>
        <div class="step-label">{{ $paso['label'] }}</div>
        @if($paso['ts'])
          <div class="step-meta">{{ $paso['ts']->format('d/m/Y H:i') }}</div>
          @if($paso['user'])
            <div class="step-meta" style="font-weight:600;">{{ $paso['user']->name ?? '—' }}</div>
          @endif
        @elseif($paso['activo'])
          <div class="step-meta" style="color:#EA580C;">En revisión</div>
        @endif
      </div>
      @endforeach
    </div>
    @if($esRechazada)
      <div class="text-center mt-3" style="color:#DC2626;font-size:13px;font-weight:600;">
        <i class="fas fa-times-circle me-1"></i>Requisición rechazada
      </div>
    @elseif($esAprobada)
      <div class="text-center mt-3" style="color:#16A34A;font-size:13px;font-weight:600;">
        <i class="fas fa-check-circle me-1"></i>Aprobada — lista para generar orden de compra
      </div>
    @endif
  </div>
</div>

{{-- Motivo de rechazo (si aplica) --}}
@if($esRechazada && $requisicion->motivo_rechazo)
<div class="rechazo-card mb-4 d-print-none">
  <div style="font-size:12px; font-weight:800; color:#DC2626; margin-bottom:6px;">
    <i class="fas fa-ban me-1"></i>MOTIVO DE RECHAZO
  </div>
  <div style="font-size:13px; line-height:1.6;">{{ $requisicion->motivo_rechazo }}</div>
</div>
@endif

<div class="row g-4">

  <div class="col-lg-8">

    {{-- Header card --}}
    <div class="content-card animate-in mb-4">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
          <div>
            <div style="font-size:24px;font-weight:800;color:var(--mk-primary);">{{ $requisicion->folio_requisicion }}</div>
            <div style="font-size:13px;color:var(--mk-text-secondary);margin-top:4px;">
              <i class="fas fa-building me-1"></i>{{ $requisicion->area_solicitante }}
              &nbsp;·&nbsp;
              <i class="fas fa-calendar me-1"></i>{{ $requisicion->fecha_solicitud?->isoFormat('D [de] MMMM YYYY') ?? '—' }}
              @if($requisicion->fecha_necesaria)
                &nbsp;·&nbsp;
                <i class="fas fa-clock me-1"></i>Necesaria: {{ $requisicion->fecha_necesaria->isoFormat('D MMM YYYY') }}
              @endif
              &nbsp;·&nbsp;
              <i class="fas fa-user me-1"></i>{{ $requisicion->creadoPor?->name ?? 'N/A' }}
            </div>
          </div>
          @if($requisicion->total_estimado)
          <div class="text-end">
            <div style="font-size:11px;color:var(--mk-text-secondary);">Total estimado</div>
            <div style="font-size:18px;font-weight:800;color:var(--mk-primary);">
              ${{ number_format((float) $requisicion->total_estimado, 2) }}
            </div>
          </div>
          @endif
        </div>
        @if($requisicion->justificacion)
        <div class="mt-3 p-3" style="background:#F9F9F9;border-radius:10px;border:1px solid #EBEBEB;">
          <div style="font-size:11px;font-weight:700;letter-spacing:.3px;color:var(--mk-text-secondary);margin-bottom:6px;">Justificación</div>
          <div style="font-size:13px;line-height:1.7;">{{ $requisicion->justificacion }}</div>
        </div>
        @endif
      </div>
    </div>

    {{-- Tabla: con o sin formulario de aprobación según nivel --}}
    @if($requisicion->canBeApproved('administracion'))
    <form method="POST" action="{{ route('ADM.Requisiciones.approve', [$requisicion, 'administracion']) }}" id="approveForm">
      @csrf
      <div class="content-card animate-in animate-delay-1 mb-4">
        <div class="card-header-custom">
          <h5 class="mb-0">
            <i class="fas fa-boxes me-2" style="color:var(--mk-primary);"></i>
            Artículos Solicitados
            <span style="font-size:11px;font-weight:500;color:var(--mk-text-secondary);margin-left:8px;">
              — Ajusta cantidades aprobadas (máx. = cantidad solicitada)
            </span>
          </h5>
        </div>
        <div class="card-body p-0">
          <table class="table mk-table mb-0">
            <thead>
              <tr>
                <th>#</th>
                <th>DESCRIPCIÓN</th>
                <th>UNIDAD</th>
                <th class="text-center">CANT. SOLICITADA</th>
                <th class="text-center">CANT. APROBADA</th>
                <th class="text-end">PRECIO U.</th>
                <th class="text-end">SUBTOTAL</th>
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
                      <i class="fas fa-link me-1"></i>{{ $art->suministro->clave }}
                    </div>
                  @endif
                </td>
                <td style="font-size:13px;">{{ $art->unidad }}</td>
                <td class="text-center" style="font-weight:700;font-size:14px;">{{ $art->cantidad_solicitada }}</td>
                <td class="text-center">
                  <input type="number" name="cantidades[{{ $art->id }}]"
                         class="qty-input"
                         value="{{ $art->cantidad_aprobada ?? $art->cantidad_solicitada }}"
                         min="0" max="{{ $art->cantidad_solicitada }}"
                         data-max="{{ $art->cantidad_solicitada }}">
                </td>
                <td class="text-end" style="font-size:13px;">${{ number_format((float) ($art->precio_unitario ?? 0), 2) }}</td>
                <td class="text-end" style="font-weight:600;">${{ $art->subtotal ?? '0.00' }}</td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    @else
    <div class="content-card animate-in animate-delay-1 mb-4">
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
              <th class="text-center">CANT. SOL.</th>
              <th class="text-center">CANT. APR.</th>
              <th class="text-end">PRECIO U.</th>
              <th class="text-end">SUBTOTAL</th>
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
                    <i class="fas fa-link me-1"></i>{{ $art->suministro->clave }}
                  </div>
                @endif
              </td>
              <td style="font-size:13px;">{{ $art->unidad }}</td>
              <td class="text-center" style="font-weight:700;font-size:14px;">{{ $art->cantidad_solicitada }}</td>
              <td class="text-center" style="font-weight:700;font-size:14px;color:{{ $art->cantidad_aprobada !== null ? '#16A34A' : '#9CA3AF' }};">
                {{ $art->cantidad_aprobada ?? '—' }}
              </td>
              <td class="text-end" style="font-size:13px;">${{ number_format((float) ($art->precio_unitario ?? 0), 2) }}</td>
              <td class="text-end" style="font-weight:600;">${{ $art->subtotal ?? '0.00' }}</td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
    @endif

  </div>

  <div class="col-lg-4 d-print-none">

    {{-- Panel de acción según nivel --}}
    @if($requisicion->canBeApproved('administracion'))
      <div class="action-panel mb-4">
        <div class="action-panel-title" style="color:#EA580C;">
          <i class="fas fa-boxes"></i> Tu revisión es requerida
        </div>
        <p style="font-size:12px;color:var(--mk-text-secondary);margin-bottom:16px;">
          Ajusta las cantidades aprobadas en la tabla y confirma para avanzar al siguiente nivel.
        </p>
        <button type="submit" form="approveForm" class="btn btn-primary-mk w-100 mb-2">
          <i class="fas fa-check me-2"></i>Aprobar Requisición
        </button>
        <button type="button" class="btn w-100" data-bs-toggle="modal" data-bs-target="#modalRechazar"
                style="border:1.5px solid #DC2626;color:#DC2626;background:transparent;border-radius:8px;font-size:13px;font-weight:600;padding:8px;">
          <i class="fas fa-times me-2"></i>Rechazar
        </button>
      </div>
    @elseif($requisicion->canBeApproved('jefe_area'))
      <div class="action-panel mb-4">
        <div class="action-panel-title" style="color:#D97706;">
          <i class="fas fa-user-tie"></i> Aprobación Jefe de Área
        </div>
        <form method="POST" action="{{ route('ADM.Requisiciones.approve', [$requisicion, 'jefe_area']) }}">
          @csrf
          <button class="btn btn-primary-mk w-100 mb-2">
            <i class="fas fa-check me-2"></i>Aprobar como Jefe de Área
          </button>
        </form>
        <button type="button" class="btn w-100" data-bs-toggle="modal" data-bs-target="#modalRechazar"
                style="border:1.5px solid #DC2626;color:#DC2626;background:transparent;border-radius:8px;font-size:13px;font-weight:600;padding:8px;">
          <i class="fas fa-times me-2"></i>Rechazar
        </button>
      </div>
    @elseif($requisicion->canBeApproved('direccion'))
      <div class="action-panel mb-4">
        <div class="action-panel-title" style="color:#2563EB;">
          <i class="fas fa-building"></i> Autorización Dirección
        </div>
        <form method="POST" action="{{ route('ADM.Requisiciones.approve', [$requisicion, 'direccion']) }}">
          @csrf
          <button class="btn btn-primary-mk w-100 mb-2">
            <i class="fas fa-check-double me-2"></i>Autorizar
          </button>
        </form>
        <button type="button" class="btn w-100" data-bs-toggle="modal" data-bs-target="#modalRechazar"
                style="border:1.5px solid #DC2626;color:#DC2626;background:transparent;border-radius:8px;font-size:13px;font-weight:600;padding:8px;">
          <i class="fas fa-times me-2"></i>Rechazar
        </button>
      </div>
    @elseif($esAprobada)
      <div class="action-panel action-panel-approve mb-4">
        <div class="action-panel-title" style="color:#16A34A;">
          <i class="fas fa-check-circle"></i> Aprobada completa
        </div>
        <a href="{{ route('ADM.OrdenesCompra.create', ['requisicion_id' => $requisicion->id]) }}"
           class="btn btn-primary-mk w-100">
          <i class="fas fa-shopping-cart me-2"></i>Generar Orden de Compra
        </a>
      </div>
    @elseif($esRechazada)
      <div class="content-card mb-4" style="background:rgba(220,53,69,.05);border:1.5px solid rgba(220,53,69,.25);">
        <div class="card-body text-center" style="color:#DC2626;">
          <i class="fas fa-times-circle mb-2" style="font-size:28px;"></i>
          <div style="font-size:13px;font-weight:700;">Requisición Rechazada</div>
        </div>
      </div>
    @endif

    {{-- Info card --}}
    <div class="content-card mb-4">
      <div class="card-header-custom">
        <h5 class="mb-0" style="font-size:13px;">
          <i class="fas fa-info-circle me-2" style="color:var(--mk-primary);"></i>Información
        </h5>
      </div>
      <div class="card-body" style="font-size:13px;">
        <div class="d-flex justify-content-between py-2" style="border-bottom:1px solid #F5F5F5;">
          <span style="color:var(--mk-text-secondary);">Folio</span><strong>{{ $requisicion->folio_requisicion }}</strong>
        </div>
        <div class="d-flex justify-content-between py-2" style="border-bottom:1px solid #F5F5F5;">
          <span style="color:var(--mk-text-secondary);">Área</span><span>{{ $requisicion->area_solicitante }}</span>
        </div>
        <div class="d-flex justify-content-between py-2" style="border-bottom:1px solid #F5F5F5;">
          <span style="color:var(--mk-text-secondary);">Consecutivo</span><span>#{{ $requisicion->numero_consecutivo }}</span>
        </div>
        <div class="d-flex justify-content-between py-2" style="border-bottom:1px solid #F5F5F5;">
          <span style="color:var(--mk-text-secondary);">Solicitante</span><span>{{ $requisicion->creadoPor?->name ?? 'N/A' }}</span>
        </div>
        <div class="d-flex justify-content-between py-2" style="border-bottom:1px solid #F5F5F5;">
          <span style="color:var(--mk-text-secondary);">Artículos</span><span>{{ $requisicion->articulos->count() }}</span>
        </div>
        @if($requisicion->total_estimado)
        <div class="d-flex justify-content-between py-2">
          <span style="color:var(--mk-text-secondary);">Total estimado</span>
          <strong>${{ number_format((float) $requisicion->total_estimado, 2) }}</strong>
        </div>
        @endif
      </div>
    </div>

    <a href="{{ route('ADM.Requisiciones.index') }}" class="btn btn-outline-mk w-100">
      <i class="fas fa-arrow-left me-2"></i>Volver a Requisiciones
    </a>

  </div>

</div>

@if($requisicion->canBeApproved('administracion'))
    </form>
@endif

{{-- Modal de rechazo con motivo --}}
@if(in_array($requisicion->estatus, ['pendiente_jefe', 'pendiente_administracion', 'pendiente_direccion']))
<div class="modal fade" id="modalRechazar" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" action="{{ route('ADM.Requisiciones.reject', $requisicion) }}" class="modal-content">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title"><i class="fas fa-times-circle me-2 text-danger"></i>Rechazar Requisición</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <label class="form-label">Motivo del rechazo <span class="text-danger">*</span></label>
        <textarea name="motivo_rechazo" class="form-control" rows="4" maxlength="500" required
                  placeholder="Explica claramente la razón. Esto quedará registrado y visible para el solicitante."></textarea>
        <small class="text-muted">Máximo 500 caracteres.</small>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="submit" class="btn btn-danger">
          <i class="fas fa-times me-1"></i>Confirmar Rechazo
        </button>
      </div>
    </form>
  </div>
</div>
@endif

@push('scripts')
<script>
// Validación cliente: cantidad aprobada no puede exceder cantidad solicitada
document.querySelectorAll('.qty-input').forEach(function(inp) {
  inp.addEventListener('input', function() {
    var max = parseInt(this.dataset.max) || 0;
    var val = parseInt(this.value) || 0;
    this.classList.toggle('is-invalid', val > max);
  });
});
</script>
@endpush

@endsection
