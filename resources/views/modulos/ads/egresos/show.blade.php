@extends('layouts.clinical')
@section('title', 'Detalle Egreso')
@section('page-title', 'Detalle de Egreso')

@push('styles')
<style>
.egr-show-card {
  background: var(--mk-bg); border: 1px solid #E8E8E8;
  border-radius: var(--mk-radius-lg); padding: 24px 28px; margin-bottom: 20px;
}
.egr-show-card .section-title {
  font-size: 12px; font-weight: 700; text-transform: uppercase;
  letter-spacing: .6px; color: var(--mk-text-secondary);
  margin-bottom: 16px; padding-bottom: 8px;
  border-bottom: 1px solid #F0F0F0;
}
.detail-row { display: flex; flex-direction: column; margin-bottom: 12px; }
.detail-row .detail-label { font-size: 11px; color: var(--mk-text-light); font-weight: 600; text-transform: uppercase; letter-spacing: .4px; }
.detail-row .detail-val   { font-size: 14px; color: var(--mk-text); margin-top: 2px; }
.tipo-badge {
  display: inline-block; padding: 3px 12px; border-radius: 20px;
  font-size: 12px; font-weight: 700;
}
.tipo-alta_medica     { background: rgba(62,142,94,.1); color: var(--mk-success); }
.tipo-alta_voluntaria { background: rgba(13,110,253,.1); color: #0d6efd; }
.tipo-transferencia   { background: rgba(200,138,58,.1); color: var(--mk-warning); }
.tipo-defuncion       { background: rgba(108,117,125,.1); color: #6c757d; }
.tipo-desercion       { background: rgba(139,26,43,.1); color: var(--mk-primary); }
.tipo-fuga            { background: rgba(220,53,69,.1); color: #dc3545; }
</style>
@endpush

@section('content')
<div class="container-fluid" style="max-width:760px;">

  <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
    <a href="{{ route('ADS.Egresos.index') }}" class="btn btn-outline-secondary btn-sm">
      <i class="fas fa-arrow-left me-1"></i> Volver
    </a>

    @canWrite
    <form method="POST" action="{{ route('ADS.Egresos.readmitir', $egreso) }}"
          onsubmit="return confirm('¿Re-admitir a {{ $egreso->patient->full_name }} al pipeline de admisión?')">
      @csrf
      <button type="submit" class="btn btn-outline-primary btn-sm">
        <i class="fas fa-redo me-1"></i> Re-admitir paciente
      </button>
    </form>
    @endcanWrite
  </div>

  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
      {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif

  {{-- Paciente ─────────────────────────────────────────────── --}}
  <div class="egr-show-card">
    <p class="section-title">Paciente</p>
    <div class="row">
      <div class="col-sm-6">
        <div class="detail-row">
          <span class="detail-label">Nombre</span>
          <span class="detail-val fw-bold">{{ $egreso->patient->full_name }}</span>
        </div>
      </div>
      <div class="col-sm-3">
        <div class="detail-row">
          <span class="detail-label">Folio</span>
          <span class="detail-val" style="font-family:monospace;">{{ $egreso->patient->folio }}</span>
        </div>
      </div>
      <div class="col-sm-3">
        <div class="detail-row">
          <span class="detail-label">Estado actual</span>
          <span class="detail-val">
            <span class="badge bg-secondary">{{ $egreso->patient->status }}</span>
          </span>
        </div>
      </div>
    </div>

    @if($egreso->admission)
    <div class="row">
      <div class="col-sm-4">
        <div class="detail-row">
          <span class="detail-label">Fecha de ingreso</span>
          <span class="detail-val">{{ $egreso->admission->admission_date->format('d/m/Y') }}</span>
        </div>
      </div>
      <div class="col-sm-4">
        <div class="detail-row">
          <span class="detail-label">Días de estancia</span>
          <span class="detail-val fw-bold">{{ $egreso->admission->stay_days }} días</span>
        </div>
      </div>
      <div class="col-sm-4">
        <div class="detail-row">
          <span class="detail-label">Cama</span>
          <span class="detail-val">{{ $egreso->admission->bed_number ?? '—' }}</span>
        </div>
      </div>
    </div>
    @endif
  </div>

  {{-- Egreso ───────────────────────────────────────────────── --}}
  <div class="egr-show-card">
    <p class="section-title">Datos del Egreso</p>
    <div class="row">
      <div class="col-sm-4">
        <div class="detail-row">
          <span class="detail-label">Fecha de egreso</span>
          <span class="detail-val fw-bold">{{ $egreso->fecha_egreso->format('d/m/Y') }}</span>
        </div>
      </div>
      <div class="col-sm-4">
        <div class="detail-row">
          <span class="detail-label">Tipo de egreso</span>
          <span class="detail-val">
            <span class="tipo-badge tipo-{{ $egreso->tipo_egreso }}">{{ $egreso->tipo_label }}</span>
          </span>
        </div>
      </div>
      <div class="col-sm-4">
        <div class="detail-row">
          <span class="detail-label">Registrado por</span>
          <span class="detail-val">{{ $egreso->egresadoPor?->name ?? '—' }}</span>
        </div>
      </div>

      @if($egreso->destino_transferencia)
      <div class="col-12">
        <div class="detail-row">
          <span class="detail-label">Destino de transferencia</span>
          <span class="detail-val">{{ $egreso->destino_transferencia }}</span>
        </div>
      </div>
      @endif

      @if($egreso->motivo)
      <div class="col-12">
        <div class="detail-row">
          <span class="detail-label">Motivo</span>
          <span class="detail-val" style="white-space:pre-line;">{{ $egreso->motivo }}</span>
        </div>
      </div>
      @endif

      @if($egreso->recomendaciones)
      <div class="col-12">
        <div class="detail-row">
          <span class="detail-label">Recomendaciones</span>
          <span class="detail-val" style="white-space:pre-line;">{{ $egreso->recomendaciones }}</span>
        </div>
      </div>
      @endif
    </div>
  </div>

  {{-- Responsable familiar ─────────────────────────────────── --}}
  @if($egreso->responsable_familiar)
  <div class="egr-show-card">
    <p class="section-title">Responsable Familiar</p>
    <div class="row">
      <div class="col-sm-5">
        <div class="detail-row">
          <span class="detail-label">Nombre</span>
          <span class="detail-val">{{ $egreso->responsable_familiar }}</span>
        </div>
      </div>
      <div class="col-sm-3">
        <div class="detail-row">
          <span class="detail-label">Parentesco</span>
          <span class="detail-val">{{ $egreso->relacion_responsable ?? '—' }}</span>
        </div>
      </div>
      <div class="col-sm-4">
        <div class="detail-row">
          <span class="detail-label">Teléfono</span>
          <span class="detail-val">{{ $egreso->telefono_responsable ?? '—' }}</span>
        </div>
      </div>
    </div>
  </div>
  @endif

</div>
@endsection
