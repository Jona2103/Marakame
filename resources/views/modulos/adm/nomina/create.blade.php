@extends('layouts.clinical')
@section('title', 'Capturar Nómina')
@section('page-title', 'Captura de Nómina')

@section('content')
<div class="page-header">
  <div>
    <h1>Captura de Nómina</h1>
    <nav aria-label="breadcrumb"><ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('ADM.Nomina.index') }}">Nómina</a></li>
      <li class="breadcrumb-item active">Capturar</li>
    </ol></nav>
  </div>
</div>

<form method="POST" action="{{ route('ADM.Nomina.store') }}" class="mk-form">
  @csrf
  <div class="row g-3">
    <div class="col-lg-8">
      <div class="content-card mb-3">
        <div class="card-header-custom"><h5><i class="fas fa-calendar me-2 text-muted"></i>Período</h5></div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Quincena *</label>
              <select name="tipo_periodo" class="form-select" required>
                <option value="primera_quincena" {{ old('tipo_periodo') === 'primera_quincena' ? 'selected' : '' }}>1ª Quincena (1–15)</option>
                <option value="segunda_quincena" {{ old('tipo_periodo') === 'segunda_quincena' ? 'selected' : '' }}>2ª Quincena (16–fin)</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">Inicio *</label>
              <input type="date" name="periodo_inicio" class="form-control" value="{{ old('periodo_inicio') }}" required>
            </div>
            <div class="col-md-3">
              <label class="form-label">Fin *</label>
              <input type="date" name="periodo_fin" class="form-control" value="{{ old('periodo_fin') }}" required>
            </div>
          </div>
        </div>
      </div>

      <div class="content-card mb-3">
        <div class="card-header-custom"><h5><i class="fas fa-user-tie me-2 text-muted"></i>Empleado</h5></div>
        <div class="card-body">
          <div class="row g-3">
            @error('empleado_id')
              <div class="col-12"><div class="alert alert-danger py-2">{{ $message }}</div></div>
            @enderror
            <div class="col-md-6">
              <label class="form-label">Empleado *</label>
              <select name="empleado_id" id="empleadoSelect"
                      class="form-select @error('empleado_id') is-invalid @enderror"
                      data-personal="{{ json_encode($personalData) }}" required>
                <option value="">Seleccionar...</option>
                @foreach($empleados as $emp)
                  <option value="{{ $emp->id }}" {{ old('empleado_id') == $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">Código Empleado *</label>
              <input type="text" name="codigo_empleado" class="form-control" value="{{ old('codigo_empleado') }}" required>
            </div>
            <div class="col-md-3">
              <label class="form-label">Régimen *</label>
              <select name="regimen" class="form-select" required>
                <option value="confianza" {{ old('regimen') === 'confianza' ? 'selected' : '' }}>Confianza</option>
                <option value="lista_raya" {{ old('regimen') === 'lista_raya' ? 'selected' : '' }}>Lista de Raya</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Departamento *</label>
              <input type="text" name="departamento" id="departamento" class="form-control" value="{{ old('departamento') }}" required>
            </div>
            <div class="col-md-3">
              <label class="form-label">Retardos</label>
              <input type="number" name="retardos" class="form-control" value="{{ old('retardos', 0) }}" min="0">
            </div>
            <div class="col-md-3">
              <label class="form-label">Faltas</label>
              <input type="number" name="faltas" class="form-control" value="{{ old('faltas', 0) }}" min="0">
            </div>
          </div>
        </div>
      </div>

      <div class="content-card mb-3">
        <div class="card-header-custom"><h5><i class="fas fa-calculator me-2 text-muted"></i>Cálculo de Nómina</h5></div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label">Sueldo Bruto *</label>
              <div class="input-group"><span class="input-group-text">$</span>
                <input type="number" name="sueldo_bruto" class="form-control" value="{{ old('sueldo_bruto', 0) }}" step="0.01" min="0" required id="sueldoBruto">
              </div>
            </div>
            <div class="col-md-4">
              <label class="form-label">Compensación</label>
              <div class="input-group"><span class="input-group-text">$</span>
                <input type="number" name="compensacion" class="form-control" value="{{ old('compensacion', 0) }}" step="0.01" min="0" id="compensacion">
              </div>
            </div>
            <div class="col-md-4">
              <label class="form-label">ISR</label>
              <div class="input-group"><span class="input-group-text">$</span>
                <input type="number" name="isr" class="form-control" value="{{ old('isr', 0) }}" step="0.01" min="0" id="isr">
              </div>
            </div>
            <div class="col-md-4">
              <label class="form-label">Imp. Estatal 2%</label>
              <div class="input-group"><span class="input-group-text">$</span>
                <input type="number" name="impuesto_estatal_2pct" class="form-control" value="{{ old('impuesto_estatal_2pct', 0) }}" step="0.01" min="0" id="imp2pct">
              </div>
            </div>
            <div class="col-md-4">
              <label class="form-label">Total Deducciones *</label>
              <div class="input-group"><span class="input-group-text">$</span>
                <input type="number" name="total_deducciones" class="form-control" value="{{ old('total_deducciones', 0) }}" step="0.01" min="0" required id="totalDed">
              </div>
            </div>
            <div class="col-md-4">
              <label class="form-label">Sueldo Neto (calculado)</label>
              <div class="input-group"><span class="input-group-text">$</span>
                <input type="text" class="form-control" id="sueldoNeto" readonly value="0.00" style="background:var(--mk-bg);font-weight:700;color:var(--mk-primary);">
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      {{-- Timeline flujo nómina --}}
      <div class="content-card mb-3">
        <div class="card-header-custom"><h6>Flujo de Nómina</h6></div>
        <div class="card-body">
          <div class="workflow-stepper">
            <div class="step step-active"><div class="step-icon">1</div><div class="step-label">Captura</div></div>
            <div class="step step-pending"><div class="step-icon">2</div><div class="step-label">Validar Horas</div></div>
            <div class="step step-pending"><div class="step-icon">3</div><div class="step-label">Solicitar Subsidio</div></div>
            <div class="step step-pending"><div class="step-icon">4</div><div class="step-label">Recibir Subsidio</div></div>
            <div class="step step-pending"><div class="step-icon">5</div><div class="step-label">Autorizar Pago</div></div>
            <div class="step step-pending"><div class="step-icon">6</div><div class="step-label">Firmar</div></div>
          </div>
          <p class="text-muted small mt-3 mb-0">Los datos de horas se capturan manualmente desde el reloj checador y Nomipaq.</p>
        </div>
      </div>
      <div class="d-grid gap-2">
        <button type="submit" class="btn btn-primary-mk btn-lg"><i class="fas fa-save me-2"></i>Guardar Nómina</button>
        <a href="{{ route('ADM.Nomina.index') }}" class="btn btn-outline-secondary">Cancelar</a>
      </div>
    </div>
  </div>
</form>

@push('scripts')
<script>
function calcNeto() {
  const bruto = parseFloat(document.getElementById('sueldoBruto').value) || 0;
  const comp  = parseFloat(document.getElementById('compensacion').value) || 0;
  const ded   = parseFloat(document.getElementById('totalDed').value) || 0;
  const neto  = (bruto + comp) - ded;
  document.getElementById('sueldoNeto').value = neto.toFixed(2);
}
['sueldoBruto','compensacion','totalDed'].forEach(id => {
  document.getElementById(id).addEventListener('input', calcNeto);
});

const empleadoSelect = document.getElementById('empleadoSelect');
empleadoSelect.addEventListener('change', function () {
  const personal = JSON.parse(this.dataset.personal || '{}');
  const data = personal[this.value] || {};
  document.getElementById('departamento').value = data.area || '';
  document.getElementById('sueldoBruto').value  = data.sueldo ? data.sueldo.toFixed(2) : '0.00';
  calcNeto();
});
</script>
@endpush
@endsection
