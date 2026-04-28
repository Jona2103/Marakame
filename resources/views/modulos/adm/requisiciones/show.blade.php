@extends('layouts.clinical')
@section('title', 'Requisición ' . $requisicion->folio_requisicion)
@section('page-title', 'Requisición')

@section('content')
<div class="page-header d-print-none">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>{{ $requisicion->folio_requisicion }}</h1>
      <p class="text-muted small">{{ $requisicion->area_solicitante }} · {{ $requisicion->fecha_solicitud?->format('d/m/Y') ?? '—' }}</p>
    </div>
    <button onclick="window.print()" class="btn btn-outline-secondary btn-sm"><i class="fas fa-print me-1"></i>Imprimir</button>
  </div>
</div>

@if(session('success'))<div class="alert alert-success d-print-none">{{ session('success') }}</div>@endif
@if(session('error'))<div class="alert alert-danger d-print-none">{{ session('error') }}</div>@endif

{{-- Stepper de aprobación --}}
<div class="content-card mb-3 d-print-none">
  <div class="card-body">
    <div class="workflow-stepper">
      <div class="step {{ $requisicion->aprobacion_jefe_area ? 'step-completed' : ($requisicion->estatus === 'pendiente_jefe' ? 'step-active' : 'step-pending') }}">
        <div class="step-icon">{{ $requisicion->aprobacion_jefe_area ? '✓' : '1' }}</div>
        <div class="step-label">Jefe de Área</div>
        @if($requisicion->jefeArea) <div class="step-meta">{{ $requisicion->jefeArea->name }}<br>{{ $requisicion->jefe_area_aprobado_en?->format('d/m/Y') }}</div> @endif
      </div>
      <div class="step {{ $requisicion->aprobacion_administracion ? 'step-completed' : ($requisicion->estatus === 'pendiente_administracion' ? 'step-active' : 'step-pending') }}">
        <div class="step-icon">{{ $requisicion->aprobacion_administracion ? '✓' : '2' }}</div>
        <div class="step-label">Administración</div>
        @if($requisicion->administracion) <div class="step-meta">{{ $requisicion->administracion->name }}<br>{{ $requisicion->administracion_aprobado_en?->format('d/m/Y') }}</div> @endif
      </div>
      <div class="step {{ $requisicion->aprobacion_direccion ? 'step-completed' : ($requisicion->estatus === 'pendiente_direccion' ? 'step-active' : 'step-pending') }}">
        <div class="step-icon">{{ $requisicion->aprobacion_direccion ? '✓' : '3' }}</div>
        <div class="step-label">Dirección</div>
        @if($requisicion->direccion) <div class="step-meta">{{ $requisicion->direccion->name }}<br>{{ $requisicion->direccion_aprobado_en?->format('d/m/Y') }}</div> @endif
      </div>
    </div>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-8">
    {{-- Artículos --}}
    <div class="content-card mb-3">
      <div class="card-header-custom"><h5><i class="fas fa-list me-2 text-muted"></i>Artículos Solicitados</h5></div>
      <div class="card-body p-0">
        <table class="table mk-table mb-0">
          <thead><tr><th>#</th><th>Descripción</th><th>Unidad</th><th class="text-center">Cant. Solicitada</th><th class="text-center">Cant. Aprobada</th></tr></thead>
          <tbody>
            @foreach($requisicion->articulos as $i => $art)
            <tr>
              <td>{{ $i + 1 }}</td>
              <td>{{ $art->descripcion }}</td>
              <td>{{ $art->unidad }}</td>
              <td class="text-center">{{ $art->cantidad_solicitada }}</td>
              <td class="text-center">{{ $art->cantidad_aprobada ?? '—' }}</td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
    {{-- Justificación --}}
    <div class="content-card mb-3">
      <div class="card-header-custom"><h5>Justificación</h5></div>
      <div class="card-body"><p class="mb-0">{{ $requisicion->justificacion }}</p></div>
    </div>
  </div>
  <div class="col-lg-4">
    {{-- Info --}}
    <div class="content-card mb-3">
      <div class="card-body">
        <table class="table table-sm table-borderless mb-0" style="font-size:13px;">
          <tr><td class="text-muted">Folio:</td><td><strong>{{ $requisicion->folio_requisicion }}</strong></td></tr>
          <tr><td class="text-muted">Área:</td><td>{{ $requisicion->area_solicitante }}</td></tr>
          <tr><td class="text-muted">Consecutivo:</td><td>{{ $requisicion->numero_consecutivo }}</td></tr>
          <tr><td class="text-muted">Fecha:</td><td>{{ $requisicion->fecha_solicitud?->format('d/m/Y') ?? '—' }}</td></tr>
          <tr><td class="text-muted">Solicitante:</td><td>{{ $requisicion->creadoPor->name ?? '—' }}</td></tr>
        </table>
      </div>
    </div>

    {{-- Botones de aprobación --}}
    @if($requisicion->canBeApproved('jefe_area'))
    <div class="content-card mb-3">
      <div class="card-body">
        <form method="POST" action="{{ route('ADM.Requisiciones.approve', [$requisicion, 'jefe_area']) }}">
          @csrf
          <button class="btn btn-success w-100"><i class="fas fa-check me-2"></i>Aprobar como Jefe de Área</button>
        </form>
      </div>
    </div>
    @endif
    @if($requisicion->canBeApproved('administracion'))
    <div class="content-card mb-3">
      <div class="card-body">
        <form method="POST" action="{{ route('ADM.Requisiciones.approve', [$requisicion, 'administracion']) }}">
          @csrf
          <button class="btn btn-success w-100"><i class="fas fa-check me-2"></i>Aprobar — Administración</button>
        </form>
      </div>
    </div>
    @endif
    @if($requisicion->canBeApproved('direccion'))
    <div class="content-card mb-3">
      <div class="card-body">
        <form method="POST" action="{{ route('ADM.Requisiciones.approve', [$requisicion, 'direccion']) }}">
          @csrf
          <button class="btn btn-success w-100"><i class="fas fa-check me-2"></i>Autorizar — Dirección</button>
        </form>
      </div>
    </div>
    @endif
    @if(in_array($requisicion->estatus, ['pendiente_jefe','pendiente_administracion','pendiente_direccion']))
    <div class="content-card mb-3">
      <div class="card-body">
        <form method="POST" action="{{ route('ADM.Requisiciones.reject', $requisicion) }}">
          @csrf
          <button class="btn btn-danger w-100"><i class="fas fa-times me-2"></i>Rechazar</button>
        </form>
      </div>
    </div>
    @endif

    @if($requisicion->estatus === 'aprobada')
    <a href="{{ route('ADM.OrdenesCompra.create', ['requisicion_id' => $requisicion->id]) }}" class="btn btn-primary-mk w-100">
      <i class="fas fa-shopping-cart me-2"></i>Generar Orden de Compra
    </a>
    @endif
  </div>
</div>
@endsection
