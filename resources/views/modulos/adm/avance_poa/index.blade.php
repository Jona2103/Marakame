@extends('layouts.clinical')
@section('title', 'Avance POA')
@section('page-title', 'Monitoreo de Avance del POA')

@section('content')
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Monitoreo de Avance del POA {{ request('year', date('Y')) }}</h1>
      <p class="text-muted mb-0"><i class="fas fa-shield-alt me-1"></i>Auditoría Institucional — Presupuesto vs. Ejecución del periodo</p>
    </div>
    <a href="{{ route('ADM.AvancePOA.pdf', ['year' => request('year', date('Y')), 'month' => request('month', date('n'))]) }}"
       target="_blank" class="btn btn-primary-mk">
      <i class="fas fa-file-pdf me-2"></i>Exportar PDF
    </a>
  </div>
</div>

{{-- KPIs --}}
<div class="row g-3 mb-4">
  <div class="col-md-3">
    <div class="content-card h-100" style="border-left:4px solid var(--mk-primary);">
      <div class="card-body p-4">
        <p class="text-uppercase fw-bold text-muted" style="font-size:10px;letter-spacing:1px;">Presupuesto Total POA</p>
        <h3 class="fw-bold mb-1">${{ number_format($poaResumen['presupuesto_total_poa'] ?? 0, 2) }}</h3>
        <p class="text-muted mb-0" style="font-size:11px;">Datos vigentes al corte de {{ $periodoLabel ?? 'periodo actual' }}</p>
        @canWrite
        <button class="btn btn-sm btn-outline-secondary mt-2" data-bs-toggle="modal" data-bs-target="#modalPresupuesto">
          <i class="fas fa-edit me-1"></i>Editar
        </button>
        @endcanWrite
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="content-card h-100">
      <div class="card-body p-4">
        <p class="text-uppercase fw-bold text-muted" style="font-size:10px;letter-spacing:1px;">Total Ejecutado</p>
        <h3 class="fw-bold mb-1">${{ number_format($poaResumen['total_ejecutado'] ?? 0, 2) }}</h3>
        <div class="progress mt-2" style="height:6px;">
          <div class="progress-bar bg-success" style="width:{{ min(100, $poaResumen['porcentaje_ejecutado'] ?? 0) }}%"></div>
        </div>
        <p class="text-muted mt-1 mb-0" style="font-size:11px;">{{ number_format($poaResumen['porcentaje_ejecutado'] ?? 0, 1) }}% ejecutado</p>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="content-card h-100">
      <div class="card-body p-4">
        <p class="text-uppercase fw-bold text-muted" style="font-size:10px;letter-spacing:1px;">Remanente Disponible</p>
        <h3 class="fw-bold mb-1" style="color:var(--mk-primary);">${{ number_format($poaResumen['remanente_disponible'] ?? 0, 2) }}</h3>
        <p class="text-muted mb-0" style="font-size:11px;"><i class="fas fa-chart-line me-1"></i>{{ number_format(max(0, 100 - ($poaResumen['porcentaje_ejecutado'] ?? 0)), 2) }}% por asignar</p>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="content-card h-100" style="background:#fff5f5;border:1px solid #fecaca;">
      <div class="card-body p-4">
        <p class="text-uppercase fw-bold text-danger" style="font-size:10px;letter-spacing:1px;">Partidas con Alerta</p>
        <h3 class="fw-bold mb-1 text-danger">{{ $partidasConAlerta ?? 0 }}</h3>
        <p class="text-danger mb-0" style="font-size:11px;">Participación mayor al 90%</p>
      </div>
    </div>
  </div>
</div>

{{-- Filtros --}}
<div class="content-card mb-4">
  <div class="card-body p-4">
    <form method="GET" action="{{ route('ADM.AvancePOA.index') }}" class="row g-3 align-items-end">
      <div class="col-md-3">
        <label class="form-label fw-bold text-uppercase" style="font-size:10px;letter-spacing:1px;">Año</label>
        <select name="year" class="form-select">
          @foreach($aniosDisponibles ?? [date('Y')] as $anio)
          <option value="{{ $anio }}" {{ request('year', date('Y')) == $anio ? 'selected' : '' }}>{{ $anio }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label fw-bold text-uppercase" style="font-size:10px;letter-spacing:1px;">Mes</label>
        <select name="month" class="form-select">
          @foreach(['1'=>'Enero','2'=>'Febrero','3'=>'Marzo','4'=>'Abril','5'=>'Mayo','6'=>'Junio','7'=>'Julio','8'=>'Agosto','9'=>'Septiembre','10'=>'Octubre','11'=>'Noviembre','12'=>'Diciembre'] as $num => $nombre)
          <option value="{{ $num }}" {{ request('month', date('n')) == $num ? 'selected' : '' }}>{{ $nombre }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2">
        <button type="submit" class="btn btn-primary-mk w-100"><i class="fas fa-filter me-2"></i>Aplicar</button>
      </div>
    </form>
  </div>
</div>

{{-- Tabla partidas --}}
<div class="content-card">
  <div class="card-header d-flex justify-content-between align-items-center py-3 px-4">
    <div>
      <h5 class="fw-bold mb-0">Partidas Presupuestales</h5>
      <p class="text-muted mb-0" style="font-size:11px;">Agrupadas por área solicitante en {{ $periodoLabel ?? 'periodo actual' }}</p>
    </div>
    <div class="d-flex gap-3" style="font-size:11px;">
      <span><span class="badge bg-success me-1">&nbsp;</span>Óptimo</span>
      <span><span class="badge bg-warning me-1">&nbsp;</span>Precaución</span>
      <span><span class="badge bg-danger me-1">&nbsp;</span>Crítico</span>
    </div>
  </div>
  <div class="card-body p-0">
    <div class="table-container">
      <table class="table mk-table mb-0">
        <thead>
          <tr>
            <th>Partida</th>
            <th>Descripción</th>
            <th>Presupuesto Asignado</th>
            <th>Órdenes</th>
            <th>Total Comprado</th>
            <th>Promedio / Orden</th>
            <th>Ejecución (%)</th>
          </tr>
        </thead>
        <tbody>
          @forelse($partidas ?? [] as $row)
          @php
            $pct = $row['participacion'] ?? 0;
            $tone = $pct >= 90 ? 'danger' : ($pct >= 60 ? 'warning' : 'success');
          @endphp
          <tr>
            <td><span class="cell-folio">{{ $row['partida'] ?? '—' }}</span></td>
            <td>{{ $row['nombre'] ?? 'Sin partida POA' }}</td>
            <td><strong>${{ number_format($row['presupuesto_asignado'] ?? 0, 2) }}</strong></td>
            <td>{{ $row['ordenes'] ?? 0 }}</td>
            <td><strong>${{ number_format($row['total_comprado'] ?? 0, 2) }}</strong></td>
            <td class="{{ $tone === 'danger' ? 'text-danger fw-bold' : '' }}">${{ number_format($row['promedio_orden'] ?? 0, 2) }}</td>
            <td>
              <span class="badge bg-{{ $tone }}">{{ number_format($pct, 1) }}%</span>
              @if($pct > 90)<i class="fas fa-exclamation-triangle text-danger ms-1"></i>@endif
            </td>
          </tr>
          @empty
          <tr><td colspan="7" class="text-center py-4 text-muted">No hay órdenes de compra autorizadas en el periodo seleccionado.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
  <div class="card-footer text-muted py-2 px-4" style="font-size:11px;font-style:italic;">
    Cifras expresadas en Pesos Mexicanos (MXN). Información actualizada según órdenes de compra autorizadas del periodo seleccionado.
  </div>
</div>

{{-- Modal editar presupuesto --}}
@canWrite
<div class="modal fade" id="modalPresupuesto" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Editar Presupuesto Total POA</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <form method="POST" action="{{ route('ADM.AvancePOA.presupuesto') }}">
        @csrf @method('PATCH')
        <input type="hidden" name="year" value="{{ request('year', date('Y')) }}">
        <input type="hidden" name="month" value="{{ request('month', date('n')) }}">
        <div class="modal-body">
          <label class="form-label fw-bold text-uppercase" style="font-size:10px;letter-spacing:1px;">Presupuesto Total POA</label>
          <input type="number" name="presupuesto" class="form-control" step="0.01" min="0"
                 value="{{ $poaResumen['presupuesto_total_poa'] ?? '' }}" required autofocus>
          @error('presupuesto')<div class="text-danger mt-1" style="font-size:12px;">{{ $message }}</div>@enderror
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary-mk">Guardar</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endcanWrite
@endsection
