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
    @canWrite
    <a href="{{ route('MED.NotaEvolucion.create') }}" class="btn btn-primary-mk">
      <i class="fas fa-plus me-2"></i>Nueva nota
    </a>
    @endcanWrite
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
            <th style="width:90px;text-align:center;">Acciones</th>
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
            <td>
              <div class="act-row">
                <a href="{{ route('MED.NotaEvolucion.show', ['nota' => $nota->id]) }}"
                   class="act-btn" title="Ver nota"><i class="fas fa-eye"></i></a>
                <a href="{{ route('MED.NotaEvolucion.pdf', ['nota' => $nota->id]) }}"
                   target="_blank" class="act-btn ab-pdf" title="Generar PDF"><i class="fas fa-file-pdf"></i></a>
              </div>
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
  .act-row { display: flex; gap: 4px; opacity: .45; transition: opacity .15s; justify-content: center; }
  tr:hover .act-row { opacity: 1; }
  .act-btn {
    width: 30px; height: 30px; border-radius: 8px; background: transparent;
    border: 1px solid #E2E2E2; display: inline-flex; align-items: center;
    justify-content: center; color: var(--mk-text-secondary); cursor: pointer;
    transition: all .15s; text-decoration: none; font-size: 12px; flex-shrink: 0;
  }
  .act-btn:hover        { border-color: var(--mk-primary); color: var(--mk-primary); background: rgba(139,26,43,.05); }
  .act-btn.ab-pdf:hover { border-color: #dc3545; color: #dc3545; background: rgba(220,53,69,.05); }
  .sesion-badge {
    display: inline-block;
    background: var(--mk-light); color: var(--mk-primary);
    font-size: 11px; font-weight: 700;
    padding: 2px 10px; border-radius: 12px;
  }
</style>
@endpush
