@extends('layouts.clinical')
@section('title', 'Notas de Evolución')
@section('page-title', 'Notas de Evolución')

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Notas de Evolución</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item active">Notas de Evolución</li>
        </ol>
      </nav>
    </div>
    <a href="{{ route('MED.NotaEvolucion.create') }}" class="btn btn-primary-mk">
      <i class="fas fa-plus me-2"></i>Nueva nota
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
            <th>Sesión</th>
            <th>Fecha / Hora</th>
            <th>Paciente</th>
            <th>T.A.</th>
            <th>F.C.</th>
            <th>Temp.</th>
            <th>Diagnóstico</th>
            <th>Próx. sesión</th>
            <th>Médico</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @forelse($notas as $nota)
          <tr>
            <td class="text-center">
              <span class="sesion-badge">#{{ $nota->no_sesion }}</span>
            </td>
            <td>
              <div>{{ $nota->fecha?->format('d/m/Y') ?? '—' }}</div>
              <small class="text-muted">{{ $nota->hora ? \Carbon\Carbon::parse($nota->hora)->format('H:i') : '—' }}</small>
            </td>
            <td>
              @if($nota->patient)
                <a href="{{ route('ADS.Pacientes.show', $nota->patient) }}"
                   style="color:var(--mk-primary);text-decoration:none;">
                  {{ $nota->patient->full_name }}
                </a>
              @else
                <span class="text-muted">—</span>
              @endif
            </td>
            <td>{{ $nota->tension_arterial ?? '—' }}</td>
            <td>{{ $nota->frecuencia_cardiaca ? $nota->frecuencia_cardiaca.' bpm' : '—' }}</td>
            <td>{{ $nota->temperatura ? $nota->temperatura.'°C' : '—' }}</td>
            <td class="text-truncate" style="max-width:160px;" title="{{ $nota->diagnostico }}">
              {{ Str::limit($nota->diagnostico, 35) ?: '—' }}
            </td>
            <td>
              @if($nota->proxima_sesion)
                <span style="font-size:12px;">{{ $nota->proxima_sesion->format('d/m/Y') }}</span>
              @else
                <span class="text-muted">—</span>
              @endif
            </td>
            <td>{{ $nota->medico->name ?? '—' }}</td>
            <td class="text-nowrap">
              <a href="{{ route('MED.NotaEvolucion.show', ['nota' => $nota->id]) }}"
                 class="btn btn-sm btn-outline-mk me-1" title="Ver nota">
                <i class="fas fa-eye"></i>
              </a>
              <a href="{{ route('MED.NotaEvolucion.pdf', ['nota' => $nota->id]) }}"
                 target="_blank" class="btn btn-sm btn-outline-mk" title="Generar PDF">
                <i class="fas fa-file-pdf"></i>
              </a>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="10" class="text-center py-4 text-muted">Sin notas de evolución registradas.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="d-flex justify-content-center mt-4">
  {{ $notas->withQueryString()->links() }}
</div>

@endsection

@push('styles')
<style>
  .mk-table { border-collapse: separate; border-spacing: 0; }
  .mk-table th, .mk-table td {
    border: 0.5px solid rgba(123,28,46,0.1);
    padding: 6px 10px; vertical-align: middle; font-size: 13px;
  }
  .mk-table thead th { border-bottom: 1px solid rgba(123,28,46,0.2); }
  .sesion-badge {
    display: inline-block;
    background: var(--mk-light); color: var(--mk-primary);
    font-size: 11px; font-weight: 700;
    padding: 2px 10px; border-radius: 12px;
  }
</style>
@endpush
