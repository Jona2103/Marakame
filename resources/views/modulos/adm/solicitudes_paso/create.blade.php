@extends('layouts.app')
@section('title', 'Nueva Solicitud de Paso')
@section('page-title', 'Solicitudes de Paso')

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
    <div>
      <h1>Nueva Solicitud de Paso</h1>
      <p class="mb-0" style="color:var(--mk-text-secondary);font-size:14px;margin-top:2px;">
        Flujo: Auxiliar → Recursos Materiales firma → Dirección autoriza (CU-26)
      </p>
    </div>
    <a href="{{ route('ADM.SolicitudesPaso.index') }}" class="btn btn-outline-mk">
      <i class="fas fa-arrow-left me-2"></i>Regresar
    </a>
  </div>
</div>

@if($errors->any())
<div class="alert alert-danger alert-dismissible fade show">
  <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<form action="{{ route('ADM.SolicitudesPaso.store') }}" method="POST">
@csrf

<div class="content-card animate-in mb-4">
  <div class="card-header-custom">
    <h5 class="mb-0"><i class="fas fa-file-signature me-2" style="color:var(--mk-primary);"></i>Datos de la solicitud</h5>
  </div>
  <div class="card-body">
    <div class="row g-3">
      <div class="col-md-4">
        <label class="form-label fw-semibold" style="font-size:13px;">Tipo de material <span class="text-danger">*</span></label>
        <select name="tipo_material" class="form-select" required style="font-size:13px;">
          <option value="">— Seleccionar —</option>
          @foreach(\App\Models\SolicitudPaso::$tiposMaterial as $key => $label)
            <option value="{{ $key }}" {{ old('tipo_material') === $key ? 'selected' : '' }}>{{ $label }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label fw-semibold" style="font-size:13px;">Área de origen</label>
        <input type="text" name="area_origen" class="form-control" maxlength="100"
               value="{{ old('area_origen') }}" placeholder="Ej. Almacén general"
               style="font-size:13px;">
      </div>
      <div class="col-md-4">
        <label class="form-label fw-semibold" style="font-size:13px;">Área de destino <span class="text-danger">*</span></label>
        <input type="text" name="area_destino" class="form-control" required maxlength="100"
               value="{{ old('area_destino') }}" placeholder="Ej. Área médica / Unidad 1"
               style="font-size:13px;">
      </div>
      <div class="col-12">
        <label class="form-label fw-semibold" style="font-size:13px;">Descripción del material <span class="text-danger">*</span></label>
        <textarea name="descripcion" class="form-control" rows="4" required maxlength="2000"
                  placeholder="Especifique los materiales o medicamentos a trasladar, cantidad, unidad..."
                  style="font-size:13px;">{{ old('descripcion') }}</textarea>
      </div>
      <div class="col-12">
        <label class="form-label fw-semibold" style="font-size:13px;">Justificación</label>
        <textarea name="justificacion" class="form-control" rows="3" maxlength="2000"
                  placeholder="Motivo o necesidad del paso..."
                  style="font-size:13px;">{{ old('justificacion') }}</textarea>
      </div>
    </div>
  </div>
</div>

{{-- Flujo de autorización --}}
<div class="content-card animate-in mb-4">
  <div class="card-body">
    <div class="row text-center g-0">
      <div class="col">
        <div style="background:rgba(139,26,43,.08); border-radius:10px; padding:14px; margin:4px;">
          <i class="fas fa-user-edit fa-xl mb-2" style="color:var(--mk-primary); opacity:.7;"></i>
          <div class="fw-bold" style="font-size:12px;">1. Crear</div>
          <div style="font-size:11px; color:var(--mk-text-secondary);">Auxiliar / Solicitante</div>
        </div>
      </div>
      <div class="col-auto d-flex align-items-center px-2" style="color:var(--mk-text-secondary); font-size:18px;">→</div>
      <div class="col">
        <div style="background:#F0F4FF; border-radius:10px; padding:14px; margin:4px;">
          <i class="fas fa-signature fa-xl mb-2" style="color:#1D4ED8; opacity:.7;"></i>
          <div class="fw-bold" style="font-size:12px;">2. Firma</div>
          <div style="font-size:11px; color:var(--mk-text-secondary);">Recursos Materiales</div>
        </div>
      </div>
      <div class="col-auto d-flex align-items-center px-2" style="color:var(--mk-text-secondary); font-size:18px;">→</div>
      <div class="col">
        <div style="background:#F0FFF4; border-radius:10px; padding:14px; margin:4px;">
          <i class="fas fa-check-circle fa-xl mb-2" style="color:#065F46; opacity:.7;"></i>
          <div class="fw-bold" style="font-size:12px;">3. Autorizar</div>
          <div style="font-size:11px; color:var(--mk-text-secondary);">Dirección General</div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="d-flex gap-3 justify-content-end mb-5">
  <a href="{{ route('ADM.SolicitudesPaso.index') }}" class="btn btn-outline-mk">Cancelar</a>
  <button type="submit" class="btn btn-primary-mk">
    <i class="fas fa-paper-plane me-2"></i>Enviar solicitud
  </button>
</div>

</form>
@endsection
