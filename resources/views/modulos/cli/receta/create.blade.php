@extends('layouts.clinical')
@section('title', 'Nueva Receta — ' . $expediente->nombre)
@section('page-title', 'Nueva Receta')

@push('styles')
<style>
  .context-bar {
    background: var(--mk-primary);
    color: #fff;
    border-radius: 12px;
    padding: 14px 22px;
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    gap: 14px;
    font-size: 14px;
  }
  .context-bar i { font-size: 18px; opacity: .8; }
  .context-bar strong { font-weight: 700; }
  .context-bar span { opacity: .8; font-size: 12px; }

  .section-title {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.7px;
    text-transform: uppercase;
    color: var(--mk-text-secondary);
    margin-bottom: 12px;
    padding-bottom: 8px;
    border-bottom: 1px solid #F0F0F0;
  }
  .form-label-mk {
    font-size: 12px;
    font-weight: 600;
    color: var(--mk-text-secondary);
    letter-spacing: 0.3px;
    margin-bottom: 6px;
    display: block;
  }
  .form-control-mk, .form-select-mk {
    border: 1.5px solid #E5E5E5;
    border-radius: 10px;
    padding: 10px 14px;
    font-size: 13px;
    color: var(--mk-text);
    transition: border-color .2s;
    width: 100%;
    background: #fff;
  }
  .form-control-mk:focus, .form-select-mk:focus {
    border-color: var(--mk-primary);
    outline: none;
    box-shadow: 0 0 0 3px rgba(var(--mk-primary-rgb), .1);
  }
  textarea.form-control-mk { resize: vertical; min-height: 90px; }

  .pill-group { display: flex; flex-wrap: wrap; gap: 8px; }
  .pill-option { display: none; }
  .pill-option + label {
    padding: 7px 16px;
    border-radius: 20px;
    border: 1.5px solid #E5E5E5;
    font-size: 12px;
    font-weight: 500;
    color: var(--mk-text-secondary);
    cursor: pointer;
    transition: all .15s;
    user-select: none;
  }
  .pill-option:checked + label {
    background: var(--mk-primary);
    border-color: var(--mk-primary);
    color: #fff;
    font-weight: 600;
  }

  .badge-activo { background: rgba(25,135,84,.12); color: #198754; font-size: 11px; font-weight:600; padding: 3px 10px; border-radius: 10px; }
</style>
@endpush

@section('content')

{{-- Barra de contexto --}}
<div class="context-bar">
  <i class="fas fa-prescription-bottle-medical"></i>
  <div>
    <strong>{{ $expediente->nombre }}</strong><br>
    <span>EXP-{{ strtoupper(substr($expediente->id_paciente, 0, 8)) }} · Nueva prescripción médica</span>
  </div>
  <a href="{{ route('CLI.Expedientes.show', $expediente->UUID) }}"
     class="btn btn-sm ms-auto"
     style="background:rgba(255,255,255,.2);color:#fff;border:1px solid rgba(255,255,255,.35);font-size:12px;">
    <i class="fas fa-arrow-left me-1"></i>Volver al Expediente
  </a>
</div>

@if($errors->any())
<div class="alert alert-danger mb-4" style="border-radius:12px;font-size:13px;">
  <i class="fas fa-circle-exclamation me-2"></i>
  <strong>Errores de validación:</strong>
  <ul class="mb-0 mt-1 ps-3">
    @foreach($errors->all() as $error)
      <li>{{ $error }}</li>
    @endforeach
  </ul>
</div>
@endif

<form action="{{ route('CLI.Recetas.store') }}" method="POST">
@csrf
<input type="hidden" name="expediente_id" value="{{ $expediente->UUID }}">

<div class="row g-4">

  {{-- ══ Columna principal ══ --}}
  <div class="col-lg-8">

    {{-- Medicamento --}}
    <div class="content-card mb-4">
      <div class="card-body">
        <div class="section-title">Medicamento</div>
        <div class="row g-3">

          <div class="col-12">
            <label class="form-label-mk">Nombre del medicamento <span style="color:#dc3545;">*</span></label>
            <input type="text" name="medicamento" class="form-control-mk"
                   placeholder="Ej. Sertralina, Clonazepam, Haloperidol…"
                   value="{{ old('medicamento') }}" required autocomplete="off">
          </div>

          <div class="col-sm-6">
            <label class="form-label-mk">Presentación</label>
            <select name="presentacion" class="form-select-mk">
              <option value="">— Seleccionar —</option>
              @foreach(['Tabletas','Cápsulas','Solución oral','Suspensión','Jarabe','Inyectable','Ampolleta','Parche transdérmico','Gotas','Crema','Gel','Supositorios'] as $pres)
                <option value="{{ $pres }}" {{ old('presentacion') === $pres ? 'selected' : '' }}>{{ $pres }}</option>
              @endforeach
            </select>
          </div>

          <div class="col-sm-6">
            <label class="form-label-mk">Dosis <span style="color:#dc3545;">*</span></label>
            <input type="text" name="dosis" class="form-control-mk"
                   placeholder="Ej. 50mg, 0.5mg, 500mg/5ml"
                   value="{{ old('dosis') }}" required>
          </div>

        </div>
      </div>
    </div>

    {{-- Posología --}}
    <div class="content-card mb-4">
      <div class="card-body">
        <div class="section-title">Posología</div>
        <div class="row g-3">

          <div class="col-12">
            <label class="form-label-mk">Frecuencia <span style="color:#dc3545;">*</span></label>
            <div class="pill-group mb-2">
              @foreach(['1 vez al día','Cada 8 horas','Cada 12 horas','Cada 24 horas','En caso necesario (PRN)','Antes de dormir'] as $frec)
                <input class="pill-option" type="radio" name="frecuencia_preset"
                       id="frec_{{ $loop->index }}" value="{{ $frec }}"
                       onclick="document.getElementById('frecuencia').value = this.value">
                <label for="frec_{{ $loop->index }}">{{ $frec }}</label>
              @endforeach
            </div>
            <input type="text" name="frecuencia" id="frecuencia" class="form-control-mk"
                   placeholder="O escribe la frecuencia personalizada…"
                   value="{{ old('frecuencia') }}" required>
          </div>

          <div class="col-sm-6">
            <label class="form-label-mk">Vía de administración</label>
            <select name="via_admin" class="form-select-mk">
              @foreach(['Oral','Intravenosa (IV)','Intramuscular (IM)','Subcutánea','Sublingual','Tópica','Inhalatoria','Rectal'] as $via)
                <option value="{{ $via }}" {{ old('via_admin', 'Oral') === $via ? 'selected' : '' }}>{{ $via }}</option>
              @endforeach
            </select>
          </div>

          <div class="col-sm-6">
            <label class="form-label-mk">Duración del tratamiento</label>
            <input type="text" name="duracion" class="form-control-mk"
                   placeholder="Ej. 30 días, 1 mes, Indefinido"
                   value="{{ old('duracion') }}">
          </div>

        </div>
      </div>
    </div>

    {{-- Indicaciones --}}
    <div class="content-card">
      <div class="card-body">
        <div class="section-title">Indicaciones especiales</div>
        <textarea name="indicaciones" class="form-control-mk"
                  placeholder="Tomar con alimentos, evitar alcohol, no manejar maquinaria pesada…">{{ old('indicaciones') }}</textarea>
      </div>
    </div>

  </div>

  {{-- ══ Columna lateral ══ --}}
  <div class="col-lg-4">

    <div class="content-card mb-4">
      <div class="card-body">
        <div class="section-title">Fecha de prescripción</div>
        <input type="date" name="fecha_prescripcion" class="form-control-mk"
               value="{{ old('fecha_prescripcion', date('Y-m-d')) }}" required>
      </div>
    </div>

    <div class="content-card mb-4" style="background:rgba(var(--mk-primary-rgb),.04);border:1px dashed rgba(var(--mk-primary-rgb),.25);">
      <div class="card-body" style="font-size:12px;color:var(--mk-text-secondary);line-height:1.6;">
        <i class="fas fa-circle-info me-1" style="color:var(--mk-primary);"></i>
        <strong style="color:var(--mk-text);">Nota clínica</strong><br>
        Esta prescripción quedará registrada como medicación activa en el expediente del paciente y podrá ser suspendida en cualquier momento.
      </div>
    </div>

    <div class="d-grid gap-2">
      <button type="submit" class="btn btn-primary-mk" style="padding:12px;">
        <i class="fas fa-prescription-bottle-medical me-2"></i>Guardar Receta
      </button>
      <a href="{{ route('CLI.Expedientes.show', $expediente->UUID) }}"
         class="btn btn-outline-mk" style="padding:12px;">
        Cancelar
      </a>
    </div>

  </div>

</div>
</form>

@endsection