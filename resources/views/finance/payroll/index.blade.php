@extends('layouts.clinical')
@section('title', 'Panel de Nómina')
@section('page-title', 'Panel de Nómina')

@section('content')

<!-- Header Form/Actions Box -->
<div class="content-card mb-4">
  <div class="card-body py-3">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
      <div class="d-flex align-items-center gap-2">
        <label for="periodSelect" class="form-label mb-0" style="font-size: 11px; color: var(--mk-text-secondary); font-weight: 600;">PERÍODO:</label>
        <select class="form-select form-select-sm" id="periodSelect" style="width: auto; min-width: 250px;">
          <option selected>1ra Quincena - Marzo 2025</option>
          <option>2da Quincena - Febrero 2025</option>
        </select>
      </div>
      <div class="d-flex align-items-center gap-2">
        <button class="btn btn-primary-mk">Calcular Nómina</button>
        <button class="btn btn-outline-dark bg-white" style="border-color: #dee2e6;">Exportar</button>
      </div>
    </div>
  </div>
</div>

@php
  $payrollList = $payrolls ?? collect([]);
  $totalEmpleados = $payrollList->count();
  $totalNomina = $payrollList->sum('total_percepciones');
  $totalDeducciones = $payrollList->sum('total_deducciones');
  $netoPagar = $payrollList->sum('neto');
@endphp

<!-- 4 KPIs -->
<div class="row g-3 mb-4 kpi-section">
  <div class="col-md-3">
    <div class="kpi-card animate-in">
      <div class="kpi-icon icon-primary" style="background-color: #fcf1f1; color: var(--mk-primary);"><i class="fas fa-users"></i></div>
      <div class="kpi-value" style="color: var(--mk-primary);">{{ $totalEmpleados }}</div>
      <div class="kpi-label">Empleados</div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="kpi-card animate-in animate-delay-1">
      <div class="kpi-icon icon-accent" style="background-color: #fdfaf6; color: var(--mk-accent);"><i class="fas fa-money-check-alt"></i></div>
      <div class="kpi-value">${{ number_format($totalNomina, 2) }}</div>
      <div class="kpi-label">Total Nómina</div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="kpi-card animate-in">
      <div class="kpi-icon icon-danger" style="background-color: #fcf1f1; color: var(--mk-danger);"><i class="fas fa-minus-circle"></i></div>
      <div class="kpi-value">${{ number_format($totalDeducciones, 2) }}</div>
      <div class="kpi-label">Deducciones</div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="kpi-card animate-in animate-delay-1" style="border: 3px solid #3b82f6; box-shadow: 0 4px 12px rgba(59, 130, 246, 0.15);">
      <div class="kpi-icon icon-success" style="background-color: #f0fdf4; color: #10b981;"><i class="fas fa-hand-holding-usd"></i></div>
      <div class="kpi-value">${{ number_format($netoPagar, 2) }}</div>
      <div class="kpi-label">Neto a Pagar</div>
    </div>
  </div>
</div>

<!-- First Table Box -->
<div class="content-card mb-4">
  <div class="card-header-custom">
    <h5 style="font-size: 18px; font-weight: 700; color: #111827;">Detalle de Nómina Quincenal</h5>
  </div>
  <div class="card-body p-0">
    <div class="table-container">
      <table class="table mk-table mb-0">
        <thead><tr><th>Codigo</th><th>Empleado</th><th>Sueldo</th><th>Compensasion</th><th>Total percepciones</th><th>total deducciones</th><th>neto</th><th>Impuesto 2%</th><th class="text-end">Acciones</th></tr></thead>
        <tbody>
          @forelse($payrollList as $payroll)
          <tr>
            <td><strong>{{ $payroll->codigo }}</strong></td>
            <td>{{ $payroll->empleado }}</td>
            <td>${{ number_format($payroll->sueldo, 2) }}</td>
            <td>${{ number_format($payroll->compensasion, 2) }}</td>
            <td>${{ number_format($payroll->total_percepciones, 2) }}</td>
            <td>${{ number_format($payroll->total_deducciones, 2) }}</td>
            <td style="color: var(--mk-primary);"><strong>${{ number_format($payroll->neto, 2) }}</strong></td>
            <td>${{ number_format($payroll->impuesto_dos_porciento, 2) }}</td>
            <td class="text-end">
              <button class="btn btn-sm btn-outline-mk"><i class="fas fa-eye"></i></button>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="9" class="text-center py-4 text-muted">Sin Nomina registrada en este período.</td>
          </tr>
          @endforelse
          
          @if($payrollList->isNotEmpty())
          <tr class="fw-bold bg-light">
            <td colspan="4" class="text-end">TOTALES:</td>
            <td>${{ number_format($totalNomina, 2) }}</td>
            <td>${{ number_format($totalDeducciones, 2) }}</td>
            <td style="color: var(--mk-primary);">${{ number_format($netoPagar, 2) }}</td>
            <td colspan="2"></td>
          </tr>
          @endif
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Second Table Box -->
<div class="content-card mt-4">
  <div class="card-header-custom d-flex justify-content-between align-items-center py-2">
    <div class="d-flex align-items-center gap-2">
      <i class="fas fa-list-ul text-muted fs-5"></i>
      <h5 style="font-size: 16px; font-weight: 700; color: #111827; margin-bottom: 0;">Incidencias del Período</h5>
    </div>
    <button class="btn btn-sm bg-white text-dark" style="border: 1px solid #dee2e6; color: #111827; display: flex; align-items: center; gap: 8px; border-radius: 6px; padding: 4px 12px;">
      <i class="fas fa-plus fa-sm" style="color: var(--mk-primary);"></i> Registrar
    </button>
  </div>
  <div class="card-body p-0">
    <div class="table-container">
      <table class="table mk-table mb-0 align-middle text-center" style="font-size: 12px;">
        <thead>
          <tr>
            <th class="text-start" style="width: 25%;">EMPLEADO</th>
            <th style="width: 15%;">TIPO</th>
            <th style="width: 15%;">FECHA.</th>
            <th class="text-start" style="width: 30%;">DETALLE</th>
            <th style="width: 15%;">IMPACTO</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td class="text-start text-muted">Lic. Torres M.</td>
            <td><span class="badge" style="background-color: #ef4444; color: white; border-radius: 12px; padding: 4px 10px; font-weight: 500;">Falta</span></td>
            <td class="text-muted">10 Mar</td>
            <td class="text-start text-muted">Falta Injustificada</td>
            <td class="text-muted">-$933.33</td>
          </tr>
          <tr>
            <td class="text-start text-muted">Enf. Sanchez R.</td>
            <td><span class="badge" style="background-color: #3b82f6; color: white; border-radius: 12px; padding: 4px 10px; font-weight: 500;">Hrs Extra</span></td>
            <td class="text-muted">10 Mar</td>
            <td class="text-start text-muted">Guardia Nocturna fin de semana</td>
            <td class="text-muted">-$933.33</td>
          </tr>
          <tr>
            <td class="text-start text-muted">Psic. Hernández L.</td>
            <td><span class="badge" style="background-color: #f59e0b; color: white; border-radius: 12px; padding: 4px 10px; font-weight: 500;">Deducción</span></td>
            <td class="text-muted">10 Mar</td>
            <td class="text-start text-muted">Préstamo personal - Pago 3/6</td>
            <td class="text-muted">-$933.33</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>

@endsection
