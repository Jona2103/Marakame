@extends('layouts.clinical')
@section('title', 'Registrar Nómina')
@section('page-title', 'Recursos Humanos — Nómina')

@section('content')
<div class="page-header">
  <div>
    <h1>Registrar Nómina</h1>
    <nav aria-label="breadcrumb"><ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('ADM.Nomina.index') }}">Nómina</a></li>
      <li class="breadcrumb-item active">Registrar</li>
    </ol></nav>
  </div>
</div>

@if($errors->any())
  <div class="alert alert-danger mt-3" style="border-radius:10px;font-size:13px;">
    <i class="fas fa-exclamation-circle me-2"></i>{{ $errors->first() }}
  </div>
@endif

<form method="POST" action="{{ route('ADM.Nomina.store') }}" class="mk-form" enctype="multipart/form-data">
  @csrf
  <div class="row g-3">
    <div class="col-lg-8">

      <div class="content-card mb-3">
        <div class="card-header-custom">
          <h5><i class="fas fa-calendar-alt me-2 text-muted"></i>Período de Nómina</h5>
        </div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label">Quincena *</label>
              <select name="tipo_periodo" class="form-select @error('tipo_periodo') is-invalid @enderror" required>
                <option value="primera_quincena" {{ old('tipo_periodo') === 'primera_quincena' ? 'selected' : '' }}>1ª Quincena (1–15)</option>
                <option value="segunda_quincena" {{ old('tipo_periodo') === 'segunda_quincena' ? 'selected' : '' }}>2ª Quincena (16–fin)</option>
              </select>
              @error('tipo_periodo')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
              <label class="form-label">Fecha inicio *</label>
              <input type="date" name="periodo_inicio" class="form-control @error('periodo_inicio') is-invalid @enderror"
                     value="{{ old('periodo_inicio') }}" required>
              @error('periodo_inicio')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
              <label class="form-label">Fecha fin *</label>
              <input type="date" name="periodo_fin" class="form-control @error('periodo_fin') is-invalid @enderror"
                     value="{{ old('periodo_fin') }}" required>
              @error('periodo_fin')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
          </div>
        </div>
      </div>

      <div class="content-card mb-3">
        <div class="card-header-custom">
          <h5><i class="fas fa-file-upload me-2 text-muted"></i>Archivo de Nómina</h5>
        </div>
        <div class="card-body">
          <p class="text-muted small mb-3">
            <i class="fas fa-info-circle me-1"></i>
            Sube el archivo generado por <strong>Nomipaq</strong>. Se aceptan PDF, Excel (.xlsx, .xls) y CSV. Máximo 20 MB.
          </p>

          <div id="dropZone" style="border:2px dashed #D1D5DB;border-radius:10px;padding:40px 20px;text-align:center;cursor:pointer;transition:all .2s;" onclick="document.getElementById('archivoInput').click()">
            <i class="fas fa-cloud-upload-alt" style="font-size:36px;color:#9CA3AF;" id="dropIcon"></i>
            <p class="mt-3 mb-1" style="font-weight:600;color:var(--mk-text-secondary);" id="dropText">Haz clic o arrastra el archivo aquí</p>
            <p class="mb-0 small text-muted" id="dropSub">PDF, XLSX, XLS, CSV — máx. 20 MB</p>
          </div>

          <input type="file" id="archivoInput" name="archivo_nomina"
                 accept=".pdf,.xlsx,.xls,.csv" class="d-none @error('archivo_nomina') is-invalid @enderror"
                 required>
          @error('archivo_nomina')<div class="invalid-feedback d-block mt-2">{{ $message }}</div>@enderror

          <div id="archivoPreview" class="mt-3 d-none p-3" style="background:#F0FDF4;border-radius:8px;border:1px solid #BBF7D0;">
            <i class="fas fa-file-check me-2 text-success"></i>
            <span id="archivoNombre" style="font-weight:600;font-size:13px;"></span>
            <span id="archivoTamano" class="text-muted small ms-2"></span>
            <button type="button" class="btn btn-sm btn-outline-danger ms-2 float-end" id="btnQuitarArchivo">
              <i class="fas fa-times"></i>
            </button>
          </div>
        </div>
      </div>

      <div class="content-card mb-3">
        <div class="card-header-custom">
          <h5><i class="fas fa-sticky-note me-2 text-muted"></i>Notas (opcional)</h5>
        </div>
        <div class="card-body">
          <textarea name="notas" class="form-control" rows="2"
                    placeholder="Observaciones sobre esta nómina...">{{ old('notas') }}</textarea>
        </div>
      </div>

    </div>

    <div class="col-lg-4">
      <div class="content-card mb-3">
        <div class="card-header-custom"><h6>Flujo de Autorización</h6></div>
        <div class="card-body">
          <div class="workflow-stepper">
            <div class="step step-active"><div class="step-icon">1</div><div class="step-label">Subir archivo</div></div>
            <div class="step step-pending"><div class="step-icon">2</div><div class="step-label">Validar Horas</div></div>
            <div class="step step-pending"><div class="step-icon">3</div><div class="step-label">Solicitar Subsidio</div></div>
            <div class="step step-pending"><div class="step-icon">4</div><div class="step-label">Recibir Subsidio</div></div>
            <div class="step step-pending"><div class="step-icon">5</div><div class="step-label">Autorizar Pago</div></div>
            <div class="step step-pending"><div class="step-icon">6</div><div class="step-label">Firmar</div></div>
          </div>
          <p class="text-muted small mt-3 mb-0">
            El archivo de Nomipaq queda adjunto al expediente de nómina para consulta y auditoría.
          </p>
        </div>
      </div>
      <div class="d-grid gap-2">
        <button type="submit" class="btn btn-primary-mk btn-lg">
          <i class="fas fa-upload me-2"></i>Registrar Nómina
        </button>
        <a href="{{ route('ADM.Nomina.index') }}" class="btn btn-outline-secondary">Cancelar</a>
      </div>
    </div>
  </div>
</form>

@push('scripts')
<script>
const input    = document.getElementById('archivoInput');
const dropZone = document.getElementById('dropZone');
const preview  = document.getElementById('archivoPreview');

function mostrarArchivo(file) {
  document.getElementById('archivoNombre').textContent = file.name;
  document.getElementById('archivoTamano').textContent = (file.size / 1024 / 1024).toFixed(2) + ' MB';
  document.getElementById('dropIcon').className = 'fas fa-file-check';
  document.getElementById('dropIcon').style.color = '#16A34A';
  document.getElementById('dropText').textContent = 'Archivo seleccionado';
  document.getElementById('dropSub').textContent = '';
  preview.classList.remove('d-none');
}

input.addEventListener('change', function() {
  if (this.files[0]) mostrarArchivo(this.files[0]);
});

dropZone.addEventListener('dragover', e => { e.preventDefault(); dropZone.style.borderColor = 'var(--mk-primary)'; dropZone.style.background = 'rgba(139,26,43,.04)'; });
dropZone.addEventListener('dragleave', () => { dropZone.style.borderColor = '#D1D5DB'; dropZone.style.background = ''; });
dropZone.addEventListener('drop', e => {
  e.preventDefault();
  dropZone.style.borderColor = '#D1D5DB';
  dropZone.style.background = '';
  const file = e.dataTransfer.files[0];
  if (file) {
    const dt = new DataTransfer();
    dt.items.add(file);
    input.files = dt.files;
    mostrarArchivo(file);
  }
});

document.getElementById('btnQuitarArchivo').addEventListener('click', function() {
  input.value = '';
  preview.classList.add('d-none');
  document.getElementById('dropIcon').className = 'fas fa-cloud-upload-alt';
  document.getElementById('dropIcon').style.color = '#9CA3AF';
  document.getElementById('dropText').textContent = 'Haz clic o arrastra el archivo aquí';
  document.getElementById('dropSub').textContent = 'PDF, XLSX, XLS, CSV — máx. 20 MB';
});
</script>
@endpush
@endsection
