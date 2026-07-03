@extends('layouts.clinical')
@section('title', 'Consentimiento Informado')
@section('page-title', 'Consentimiento Informado')

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
    <div>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item"><a href="{{ route('ADS.dashboard') }}">Admisiones</a></li>
          <li class="breadcrumb-item"><a href="{{ route('ADS.Admisiones.index') }}">Ingresos</a></li>
          <li class="breadcrumb-item"><a href="{{ route('ADS.Admisiones.show', $llamada->id_llamada) }}">{{ $llamada->folio ?? '--' }}</a></li>
          <li class="breadcrumb-item active">Consentimiento</li>
        </ol>
      </nav>
      <h1>Consentimiento Informado</h1>
      <p class="text-muted" style="font-size:13px;">NOM-004-SSA3-2012 §7.1 · Etapa 7 — Firma de documentos</p>
    </div>
    <a href="{{ route('ADS.Admisiones.show', $llamada->id_llamada) }}" class="btn btn-outline-secondary">
      <i class="fas fa-arrow-left me-1"></i>Regresar
    </a>
  </div>
</div>

@if($errors->any())
<div class="alert alert-danger mb-3">
  <ul class="mb-0">
    @foreach($errors->all() as $error)
      <li>{{ $error }}</li>
    @endforeach
  </ul>
</div>
@endif

<div class="content-card mb-3">
  <div class="card-header-custom">
    <h5><i class="fas fa-user me-2" style="color:var(--mk-primary);"></i>Datos del expediente</h5>
  </div>
  <div class="card-body">
    <div class="data-grid">
      <div>
        <div class="dg-label">Folio</div>
        <div class="dg-value" style="color:var(--mk-primary);">{{ $llamada->folio ?? '--' }}</div>
      </div>
      <div>
        <div class="dg-label">Paciente</div>
        <div class="dg-value">{{ $personaAspirante->nombre ?? '--' }}</div>
      </div>
      <div>
        <div class="dg-label">Edad</div>
        <div class="dg-value">{{ $personaAspirante->edad ? $personaAspirante->edad . ' años' : '--' }}</div>
      </div>
      <div>
        <div class="dg-label">Solicitante</div>
        <div class="dg-value">{{ $personaSolicitante->nombre ?? '--' }}</div>
      </div>
    </div>
  </div>
</div>

<form method="POST" action="{{ route('ADS.Admisiones.consentimiento.store', $llamada->id_llamada) }}">
  @csrf

  {{-- Texto del consentimiento --}}
  <div class="content-card mb-3">
    <div class="card-header-custom">
      <h5><i class="fas fa-file-contract me-2" style="color:var(--mk-primary);"></i>Texto del Consentimiento</h5>
      <span style="font-size:11px;color:var(--mk-text-light);">Versión 1.0</span>
    </div>
    <div class="card-body">
      <div style="background:#f8f8f8;border:1px dashed #ccc;border-radius:8px;padding:18px;
                  font-size:13px;line-height:1.7;color:var(--mk-text);user-select:none;">
        {{ $textoConsentimiento }}
      </div>
    </div>
  </div>

  {{-- Datos del firmante --}}
  <div class="content-card mb-3">
    <div class="card-header-custom">
      <h5><i class="fas fa-pen me-2" style="color:var(--mk-primary);"></i>Datos del Firmante</h5>
    </div>
    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label" style="font-size:12px;font-weight:700;color:var(--mk-text-light);">
            Nombre completo del firmante <span class="text-danger">*</span>
          </label>
          <input type="text" name="firmante" class="form-control @error('firmante') is-invalid @enderror"
                 value="{{ old('firmante') }}" placeholder="Nombre completo" maxlength="255" required>
          @error('firmante')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="col-md-3">
          <label class="form-label" style="font-size:12px;font-weight:700;color:var(--mk-text-light);">
            Parentesco con el paciente <span class="text-danger">*</span>
          </label>
          <input type="text" name="parentesco" class="form-control @error('parentesco') is-invalid @enderror"
                 value="{{ old('parentesco') }}" placeholder="Ej. Madre, Hermano, Paciente…" maxlength="100" required>
          @error('parentesco')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="col-md-3">
          <label class="form-label" style="font-size:12px;font-weight:700;color:var(--mk-text-light);">
            Tipo de firmante <span class="text-danger">*</span>
          </label>
          <select name="tipo_firmante" class="form-select @error('tipo_firmante') is-invalid @enderror" required>
            <option value="">— Seleccionar —</option>
            <option value="paciente" {{ old('tipo_firmante') === 'paciente' ? 'selected' : '' }}>Paciente</option>
            <option value="familiar" {{ old('tipo_firmante') === 'familiar' ? 'selected' : '' }}>Familiar</option>
            <option value="representante_legal" {{ old('tipo_firmante') === 'representante_legal' ? 'selected' : '' }}>Representante legal</option>
          </select>
          @error('tipo_firmante')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="col-md-3">
          <label class="form-label" style="font-size:12px;font-weight:700;color:var(--mk-text-light);">
            Fecha de firma <span class="text-danger">*</span>
          </label>
          <input type="date" name="fecha_firma" class="form-control @error('fecha_firma') is-invalid @enderror"
                 value="{{ old('fecha_firma', now()->toDateString()) }}"
                 max="{{ now()->toDateString() }}" required>
          @error('fecha_firma')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
      </div>
    </div>
  </div>

  {{-- Confirmaciones --}}
  <div class="content-card mb-4">
    <div class="card-header-custom">
      <h5><i class="fas fa-check-square me-2" style="color:var(--mk-primary);"></i>Confirmaciones obligatorias</h5>
    </div>
    <div class="card-body">
      <div class="form-check mb-3">
        <input class="form-check-input @error('confirmacion1') is-invalid @enderror"
               type="checkbox" name="confirmacion1" id="confirmacion1" value="1"
               {{ old('confirmacion1') ? 'checked' : '' }} required>
        <label class="form-check-label" for="confirmacion1" style="font-size:13px;cursor:pointer;">
          El firmante ha leído, entiende y acepta el programa de tratamiento residencial descrito en el texto anterior.
        </label>
        @error('confirmacion1')
          <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
      </div>
      <div class="form-check">
        <input class="form-check-input @error('confirmacion2') is-invalid @enderror"
               type="checkbox" name="confirmacion2" id="confirmacion2" value="1"
               {{ old('confirmacion2') ? 'checked' : '' }} required>
        <label class="form-check-label" for="confirmacion2" style="font-size:13px;cursor:pointer;">
          Los datos del firmante capturados en este formulario son verídicos y corresponden a la persona que otorga el consentimiento.
        </label>
        @error('confirmacion2')
          <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
      </div>
    </div>
  </div>

  <div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary-mk">
      <i class="fas fa-file-signature me-2"></i>Registrar Consentimiento
    </button>
    <a href="{{ route('ADS.Admisiones.show', $llamada->id_llamada) }}" class="btn btn-outline-secondary">
      Cancelar
    </a>
  </div>
</form>

@endsection
