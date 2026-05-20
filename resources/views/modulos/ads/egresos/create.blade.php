@extends('layouts.clinical')
@section('title', 'Registrar Egreso')
@section('page-title', 'Registrar Egreso de Paciente')

@push('styles')
<style>
.egr-form-card {
  background: var(--mk-bg); border: 1px solid #E8E8E8;
  border-radius: var(--mk-radius-lg); padding: 24px 28px; margin-bottom: 20px;
}
.egr-form-card .section-title {
  font-size: 12px; font-weight: 700; text-transform: uppercase;
  letter-spacing: .6px; color: var(--mk-text-secondary);
  margin-bottom: 16px; padding-bottom: 8px;
  border-bottom: 1px solid #F0F0F0;
}
.patient-preview {
  background: rgba(139,26,43,.04); border: 1px solid rgba(139,26,43,.15);
  border-radius: 10px; padding: 14px 18px; margin-bottom: 16px;
}
.patient-preview .pt-name { font-size: 16px; font-weight: 700; color: var(--mk-text); }
.patient-preview .pt-meta { font-size: 12px; color: var(--mk-text-secondary); margin-top: 2px; }
.search-spinner { display: none; }
</style>
@endpush

@section('content')
<div class="container-fluid" style="max-width:760px;">

  <div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('ADS.Egresos.index') }}" class="btn btn-outline-secondary btn-sm">
      <i class="fas fa-arrow-left me-1"></i> Volver
    </a>
  </div>

  @if($errors->any())
    <div class="alert alert-danger mb-3">
      <ul class="mb-0 ps-3">
        @foreach($errors->all() as $error)
          <li style="font-size:13px;">{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="{{ route('ADS.Egresos.store') }}" id="egresoForm">
    @csrf

    {{-- 1. Búsqueda de paciente ──────────────────────────── --}}
    <div class="egr-form-card">
      <p class="section-title">Paciente a Egresar</p>

      {{-- Si viene con patient_id pre-seleccionado --}}
      @if($patient)
        <div class="patient-preview">
          <div class="pt-name">{{ $patient->full_name }}</div>
          <div class="pt-meta">
            Folio: <strong>{{ $patient->folio }}</strong>
            @if($patient->activeAdmission)
              &nbsp;·&nbsp; Ingreso: {{ $patient->activeAdmission->admission_date->format('d/m/Y') }}
              &nbsp;·&nbsp; Cama: {{ $patient->activeAdmission->bed_number ?? '—' }}
            @endif
          </div>
        </div>
        <input type="hidden" name="patient_id"   value="{{ $patient->id }}">
        <input type="hidden" name="admission_id" value="{{ $patient->activeAdmission?->id }}">
        <a href="{{ route('ADS.Egresos.create') }}" class="btn btn-outline-secondary btn-sm">
          <i class="fas fa-times me-1"></i> Cambiar paciente
        </a>
      @else
        <div class="mb-3">
          <label class="form-label fw-semibold" style="font-size:13px;">Buscar paciente activo</label>
          <div class="input-group">
            <span class="input-group-text"><i class="fas fa-search"></i></span>
            <input type="text" id="pacienteSearch" class="form-control"
                   placeholder="Nombre o folio…" autocomplete="off">
            <span class="input-group-text search-spinner" id="searchSpinner">
              <i class="fas fa-spinner fa-spin"></i>
            </span>
          </div>
          <div id="searchResults" class="list-group mt-1" style="position:absolute;z-index:999;width:calc(100% - 56px);display:none;"></div>
        </div>

        <div id="patientPreviewBox" class="patient-preview" style="display:none;"></div>
        <input type="hidden" name="patient_id"   id="hiddenPatientId">
        <input type="hidden" name="admission_id" id="hiddenAdmissionId">
      @endif
    </div>

    {{-- 2. Datos del egreso ───────────────────────────────── --}}
    <div class="egr-form-card">
      <p class="section-title">Datos del Egreso</p>

      <div class="row g-3">
        <div class="col-sm-6">
          <label class="form-label fw-semibold" style="font-size:13px;">Fecha de egreso <span class="text-danger">*</span></label>
          <input type="date" name="fecha_egreso" class="form-control @error('fecha_egreso') is-invalid @enderror"
                 value="{{ old('fecha_egreso', now()->toDateString()) }}"
                 max="{{ now()->toDateString() }}" required>
          @error('fecha_egreso')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-sm-6">
          <label class="form-label fw-semibold" style="font-size:13px;">Tipo de egreso <span class="text-danger">*</span></label>
          <select name="tipo_egreso" id="tipoEgreso" class="form-select @error('tipo_egreso') is-invalid @enderror" required>
            <option value="">Seleccionar…</option>
            @foreach(\App\Models\Egreso::$tiposEgreso as $valor => $etiqueta)
              <option value="{{ $valor }}" {{ old('tipo_egreso') === $valor ? 'selected' : '' }}>
                {{ $etiqueta }}
              </option>
            @endforeach
          </select>
          @error('tipo_egreso')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-12" id="destinoRow" style="{{ old('tipo_egreso') === 'transferencia' ? '' : 'display:none;' }}">
          <label class="form-label fw-semibold" style="font-size:13px;">Destino de transferencia <span class="text-danger">*</span></label>
          <input type="text" name="destino_transferencia"
                 class="form-control @error('destino_transferencia') is-invalid @enderror"
                 value="{{ old('destino_transferencia') }}"
                 placeholder="Institución o unidad receptora">
          @error('destino_transferencia')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-12">
          <label class="form-label fw-semibold" style="font-size:13px;">Motivo del egreso</label>
          <textarea name="motivo" rows="3"
                    class="form-control @error('motivo') is-invalid @enderror"
                    placeholder="Descripción del motivo del egreso…">{{ old('motivo') }}</textarea>
          @error('motivo')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-12">
          <label class="form-label fw-semibold" style="font-size:13px;">Recomendaciones al egreso</label>
          <textarea name="recomendaciones" rows="3"
                    class="form-control @error('recomendaciones') is-invalid @enderror"
                    placeholder="Indicaciones para el paciente y familia…">{{ old('recomendaciones') }}</textarea>
          @error('recomendaciones')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
      </div>
    </div>

    {{-- 3. Responsable familiar ───────────────────────────── --}}
    <div class="egr-form-card">
      <p class="section-title">Responsable Familiar</p>

      <div class="row g-3">
        <div class="col-sm-5">
          <label class="form-label fw-semibold" style="font-size:13px;">Nombre completo</label>
          <input type="text" name="responsable_familiar"
                 class="form-control @error('responsable_familiar') is-invalid @enderror"
                 value="{{ old('responsable_familiar') }}"
                 placeholder="Quién recibe al paciente">
          @error('responsable_familiar')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-sm-4">
          <label class="form-label fw-semibold" style="font-size:13px;">Parentesco</label>
          <input type="text" name="relacion_responsable"
                 class="form-control @error('relacion_responsable') is-invalid @enderror"
                 value="{{ old('relacion_responsable') }}"
                 placeholder="ej. Madre, Cónyuge">
          @error('relacion_responsable')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-sm-3">
          <label class="form-label fw-semibold" style="font-size:13px;">Teléfono</label>
          <input type="tel" name="telefono_responsable"
                 class="form-control @error('telefono_responsable') is-invalid @enderror"
                 value="{{ old('telefono_responsable') }}"
                 placeholder="10 dígitos">
          @error('telefono_responsable')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
      </div>
    </div>

    {{-- Submit ─────────────────────────────────────────────── --}}
    <div class="d-flex justify-content-end gap-2 mt-2 mb-5">
      <a href="{{ route('ADS.Egresos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
      <button type="submit" class="btn btn-danger px-4" id="submitBtn" {{ $patient ? '' : 'disabled' }}>
        <i class="fas fa-sign-out-alt me-2"></i> Registrar Egreso
      </button>
    </div>
  </form>
</div>
@endsection

@push('scripts')
<script>
(function () {
  // Mostrar/ocultar campo destino según tipo
  const tipoSelect = document.getElementById('tipoEgreso');
  const destinoRow = document.getElementById('destinoRow');
  if (tipoSelect) {
    tipoSelect.addEventListener('change', () => {
      destinoRow.style.display = tipoSelect.value === 'transferencia' ? '' : 'none';
      destinoRow.querySelector('input').required = tipoSelect.value === 'transferencia';
    });
  }

  // AJAX búsqueda de paciente
  const searchInput   = document.getElementById('pacienteSearch');
  const searchResults = document.getElementById('searchResults');
  const previewBox    = document.getElementById('patientPreviewBox');
  const hiddenPatient = document.getElementById('hiddenPatientId');
  const hiddenAdm     = document.getElementById('hiddenAdmissionId');
  const submitBtn     = document.getElementById('submitBtn');
  const spinner       = document.getElementById('searchSpinner');

  if (!searchInput) return; // ya viene pre-seleccionado

  let debounceTimer;

  searchInput.addEventListener('input', () => {
    clearTimeout(debounceTimer);
    const q = searchInput.value.trim();
    if (q.length < 2) { searchResults.style.display = 'none'; return; }

    debounceTimer = setTimeout(async () => {
      spinner.style.display = 'block';
      try {
        const resp = await fetch(`/ADS/Egresos/buscar?q=${encodeURIComponent(q)}`, {
          headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        const data = await resp.json();

        if (!data.length) {
          searchResults.innerHTML = '<div class="list-group-item text-muted small">Sin resultados</div>';
        } else {
          searchResults.innerHTML = data.map(p =>
            `<button type="button" class="list-group-item list-group-item-action small"
               data-id="${p.id}" data-adm="${p.admission_id ?? ''}" data-text="${p.text}">
               <i class="fas fa-user-circle me-2 text-muted"></i>${p.text}
             </button>`
          ).join('');

          searchResults.querySelectorAll('button').forEach(btn => {
            btn.addEventListener('click', () => {
              hiddenPatient.value = btn.dataset.id;
              hiddenAdm.value     = btn.dataset.adm;
              searchInput.value   = '';
              searchResults.style.display = 'none';
              previewBox.innerHTML =
                `<div class="pt-name"><i class="fas fa-check-circle text-success me-2"></i>${btn.dataset.text}</div>`;
              previewBox.style.display = 'block';
              if (submitBtn) submitBtn.disabled = false;
            });
          });
        }
        searchResults.style.display = 'block';
      } finally {
        spinner.style.display = 'none';
      }
    }, 300);
  });

  document.addEventListener('click', e => {
    if (!searchResults.contains(e.target) && e.target !== searchInput) {
      searchResults.style.display = 'none';
    }
  });
})();
</script>
@endpush
