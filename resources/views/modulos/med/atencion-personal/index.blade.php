@extends('layouts.clinical')
@section('title', 'Atención Médica a Personal')
@section('page-title', 'Atención Médica a Personal')

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Atención Médica a Personal</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item active">Atención a Personal</li>
        </ol>
      </nav>
    </div>
    @canWrite
    <a href="{{ route('MED.AtencionPersonal.create') }}" class="btn btn-primary-mk">
      <i class="fas fa-plus me-2"></i>Registrar atención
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
            <th>Fecha</th>
            <th>Empleado</th>
            <th>Área</th>
            <th>T.A.</th>
            <th>F.C.</th>
            <th>Temp.</th>
            <th>Motivo</th>
            <th>Diagnóstico</th>
            <th>Médico</th>
            <th style="width:70px;text-align:center;">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @forelse($atenciones as $at)
          <tr>
            <td>{{ $at->fecha->format('d/m/Y H:i') }}</td>
            <td class="fw-semibold">{{ $at->personal->name ?? '—' }}</td>
            <td>{{ $at->area ?: '—' }}</td>
            <td>{{ $at->tension_arterial ?? '—' }}</td>
            <td>{{ $at->frecuencia_cardiaca ? $at->frecuencia_cardiaca.' bpm' : '—' }}</td>
            <td>{{ $at->temperatura ? $at->temperatura.'°C' : '—' }}</td>
            <td class="text-truncate" style="max-width:160px;" title="{{ $at->motivo_atencion }}">
              {{ Str::limit($at->motivo_atencion, 40) }}
            </td>
            <td class="text-truncate" style="max-width:140px;" title="{{ $at->diagnostico }}">
              {{ Str::limit($at->diagnostico, 35) ?: '—' }}
            </td>
            <td>{{ $at->medico->name ?? '—' }}</td>
            <td>
              <div class="act-row">
                <a href="{{ route('MED.AtencionPersonal.show', $at) }}"
                   class="act-btn" title="Ver detalle"><i class="fas fa-eye"></i></a>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="10" class="text-center py-4 text-muted">Sin atenciones registradas.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="d-flex justify-content-center mt-4">
  {{ $atenciones->withQueryString()->links() }}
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
  .act-btn:hover { border-color: var(--mk-primary); color: var(--mk-primary); background: rgba(139,26,43,.05); }
</style>
@endpush
