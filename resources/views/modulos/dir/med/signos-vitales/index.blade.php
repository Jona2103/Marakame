@extends('layouts.clinical')
@section('title', 'Signos Vitales')
@section('page-title', 'Monitor de Signos Vitales')

@section('content')
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Monitor de Signos Vitales</h1>
      <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li><li class="breadcrumb-item active">Signos Vitales</li></ol></nav>
    </div>
  </div>
</div>

<div class="content-card">
  <div class="card-body p-0">
    <div class="table-container">
      <table class="table mk-table mb-0">
        <thead><tr><th>Fecha</th><th>Paciente</th><th>Temp</th><th>PA</th><th>FC</th><th>FR</th><th>SpO2</th><th>Peso</th><th>Glucosa</th><th>Alerta</th><th>Registró</th><th class="text-end">Acciones</th></tr></thead>
        <tbody>
          @forelse($vitalSigns as $vs)
          <tr class="{{ $vs->is_alert_triggered ? 'table-danger' : '' }}">
            <td>{{ $vs->recorded_at->format('d/m H:i') }}</td>
            <td>@if($vs->patient)<a href="{{ route('DIR.Pacientes.show', $vs->patient) }}" style="color:var(--mk-primary);text-decoration:none;">{{ $vs->patient->full_name }}</a>@else<span class="text-muted">—</span>@endif</td>
            <td>{{ $vs->temperature }}°C</td>
            <td>{{ $vs->blood_pressure ?? '—' }}</td>
            <td>{{ $vs->heart_rate }} bpm</td>
            <td>{{ $vs->respiratory_rate }} rpm</td>
            <td>{{ $vs->oxygen_saturation }}%</td>
            <td>{{ $vs->weight }} kg</td>
            <td>{{ $vs->glucose_level }} mg/dL</td>
            <td>@if($vs->is_alert_triggered)<i class="fas fa-triangle-exclamation text-danger"></i>@else<i class="fas fa-check text-success"></i>@endif</td>
            <td>{{ $vs->recordedBy->name ?? '—' }}</td>
            <td class="text-end">
              <a href="{{ route('DIR.SignosVitales.show', $vs) }}" class="btn btn-outline-mk btn-sm">
                <i class="fas fa-eye me-1"></i>Ver
              </a>
            </td>
          </tr>
          @empty
          <tr><td colspan="12" class="text-center py-4 text-muted">Sin registros.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
<div class="d-flex justify-content-center mt-4">{{ $vitalSigns->withQueryString()->links() }}</div>
@endsection
