@extends('layouts.clinical')
@section('title', 'Dispensar Material - Inventario Médico')
@section('page-title', 'Inventario Médico')

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Dispensar Material</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('MED.dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item"><a href="{{ route('MED.InventarioMedico.index') }}">Inventario Médico</a></li>
          <li class="breadcrumb-item active">Dispensar</li>
        </ol>
      </nav>
    </div>
  </div>
</div>

@if($errors->any())
<div class="alert alert-danger mb-3">
  <ul class="mb-0">
    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
  </ul>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger mb-3">{{ session('error') }}</div>
@endif

<form method="POST" action="{{ route('MED.InventarioMedico.dispense.store') }}">
@csrf

<div class="content-card mb-3">
  <div class="mk-section-header"><span class="mk-dot"></span>Registro de Dispensación (Salida Manual)</div>
  <div class="card-body">
    <div class="row g-3">

      <div class="col-md-6">
        <label class="mk-label">Material / Ítem <span class="text-danger">*</span></label>
        <select name="inventario_medico_id" class="form-select" required>
          <option value="">-- Seleccionar material a dispensar --</option>
          @foreach($items as $item)
            <option value="{{ $item->id }}" {{ old('inventario_medico_id') == $item->id ? 'selected' : '' }}>
              {{ $item->nombre }} (Stock: {{ $item->stock_actual }}) - {{ $item->tipo === 'medicamento' ? 'Medicamento' : 'Material Médico' }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="col-md-3">
        <label class="mk-label">Cantidad a descontar <span class="text-danger">*</span></label>
        <input type="number" name="cantidad" class="form-control" min="1" step="1"
          placeholder="Ej. 2" value="{{ old('cantidad', 1) }}" required>
      </div>

      <div class="col-md-6">
        <label class="mk-label">Paciente Asignado (Opcional)</label>
        <select name="patient_id" class="form-select">
          <option value="">-- Ninguno / Uso General --</option>
          @foreach($patients as $p)
            <option value="{{ $p->id }}" {{ old('patient_id') == $p->id ? 'selected' : '' }}>
              {{ $p->full_name }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="col-md-12">
        <label class="mk-label">Notas / Razón de uso</label>
        <textarea name="notas" class="form-control" rows="2" placeholder="Ej. Curación, limpieza de área, reposición de botiquín...">{{ old('notas') }}</textarea>
      </div>

    </div>
  </div>
</div>

<div class="d-flex justify-content-end gap-2 mb-4">
  <a href="{{ route('MED.InventarioMedico.index') }}" class="btn btn-outline-mk">Cancelar</a>
  <button type="submit" class="btn btn-primary-mk" style="background: var(--mk-danger); border-color: var(--mk-danger);">
    <i class="fas fa-hand-holding-medical me-2"></i>Registrar Salida
  </button>
</div>

</form>
@endsection

@push('styles')
<style>
  .mk-section-header {
    background: var(--mk-primary); color: #fff;
    padding: 0.6rem 1.1rem; font-size: 13px; font-weight: 500;
    display: flex; align-items: center; gap: 8px; letter-spacing: 0.03em;
  }
  .mk-dot {
    width: 7px; height: 7px; border-radius: 50%;
    background: #F4C0D1; flex-shrink: 0; display: inline-block;
  }
  .mk-label {
    display: block; font-size: 11px; color: #6B5555;
    margin-bottom: 4px; text-transform: uppercase; letter-spacing: 0.04em;
  }
  .form-control:focus, .form-select:focus {
    border-color: var(--mk-primary) !important;
    box-shadow: 0 0 0 3px rgba(123,28,46,0.12) !important;
  }
</style>
@endpush
