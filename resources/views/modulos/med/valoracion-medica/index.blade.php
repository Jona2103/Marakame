@extends('layouts.clinical')
@section('title', 'Valoraciones Médicas')
@section('page-title', 'Valoraciones Médicas')

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Valoraciones Médicas</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item active">Valoraciones Médicas</li>
        </ol>
      </nav>
    </div>
    <a href="{{ route('MED.ValoracionMedica.create') }}" class="btn btn-primary-mk">
      <i class="fas fa-plus me-2"></i>Nueva valoración
    </a>
  </div>
</div>

@if(session('success'))
<div class="alert alert-success mb-3">{{ session('success') }}</div>
@endif

<div class="content-card">
  <div class="card-body p-0">
    <div class="table-container">
      <table class="table mk-table mb-0">
        <thead>
          <tr>
            <th>Fecha</th>
            <th>Paciente</th>
            <th>Tipo</th>
            <th>T.A.</th>
            <th>F.C.</th>
            <th>Temp.</th>
            <th>Diagnóstico</th>
            <th>Apto</th>
            <th>Médico</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @forelse($valoraciones as $val)
          <tr>
            <td>{{ $val->fecha_hora->format('d/m/Y H:i') }}</td>
            <td>
              @if($val->patient)
              <a href="{{ route('ADS.Pacientes.show', $val->patient) }}"
                 style="color:var(--mk-primary);text-decoration:none;">
                {{ $val->patient->full_name }}
              </a>
              @else<span class="text-muted">—</span>@endif
            </td>
            <td>
              <span class="badge" style="background:{{ $val->tipo_valoracion === 'presencial' ? 'var(--mk-light)' : '#f0f4ff' }};color:{{ $val->tipo_valoracion === 'presencial' ? 'var(--mk-primary)' : '#3b5bdb' }};font-size:11px;border-radius:12px;padding:3px 10px;">
                {{ ucfirst($val->tipo_valoracion) }}
              </span>
            </td>
            <td>{{ $val->ta_sistolica && $val->ta_diastolica ? "{$val->ta_sistolica}/{$val->ta_diastolica}" : '—' }}</td>
            <td>{{ $val->frecuencia_cardiaca ? $val->frecuencia_cardiaca.' bpm' : '—' }}</td>
            <td>{{ $val->temperatura ? $val->temperatura.'°C' : '—' }}</td>
            <td class="text-truncate" style="max-width:160px;" title="{{ $val->diagnostico }}">
              {{ Str::limit($val->diagnostico, 40) ?: '—' }}
            </td>
            <td>
              @if(is_null($val->apto))
                <span class="text-muted" style="font-size:12px;">Pendiente</span>
              @elseif($val->apto)
                <i class="fas fa-check-circle text-success"></i>
              @else
                <i class="fas fa-times-circle text-danger"></i>
              @endif
            </td>
            <td>{{ $val->medico->name ?? '—' }}</td>
            <td>
              <a href="{{ route('MED.ValoracionMedica.show', $val) }}"
                 class="btn btn-sm btn-outline-mk">Ver</a>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="10" class="text-center py-4 text-muted">Sin valoraciones registradas.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="d-flex justify-content-center mt-4">
  {{ $valoraciones->withQueryString()->links() }}
</div>

@endsection

@push('styles')
<style>
  .mk-table { border-collapse: separate; border-spacing: 0; }
  .mk-table th, .mk-table td {
    border: 0.5px solid rgba(123,28,46,0.1);
    padding: 6px 10px;
    vertical-align: middle;
    font-size: 13px;
  }
  .mk-table thead th { border-bottom: 1px solid rgba(123,28,46,0.2); }
</style>
@endpush
