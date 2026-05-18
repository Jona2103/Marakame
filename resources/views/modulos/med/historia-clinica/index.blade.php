@extends('layouts.clinical')
@section('title', 'Historias Clínicas')
@section('page-title', 'Historias Clínicas')

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Historias Clínicas</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item active">Historias Clínicas</li>
        </ol>
      </nav>
    </div>
    @canWrite
    <a href="{{ route('MED.HistoriaClinica.create') }}" class="btn btn-primary-mk">
      <i class="fas fa-plus me-2"></i>Nueva historia clínica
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
            <th>Paciente</th>
            <th>Admisión</th>
            <th>Diagnóstico principal</th>
            <th>Médico</th>
            <th style="width:110px;text-align:center;">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @forelse($historias as $hc)
          @php $dx = $hc->diagnosticos_array[0] ?? null; @endphp
          <tr>
            <td>{{ $hc->fecha->format('d/m/Y') }}</td>
            <td>
              <a href="{{ route('ADS.Pacientes.show', $hc->patient) }}"
                 style="color:var(--mk-primary);text-decoration:none;">
                {{ $hc->patient->full_name }}
              </a>
            </td>
            <td>
              @if($hc->admission_id)
                <span style="font-size:12px;">
                  {{ $hc->admission?->admission_date?->format('d/m/Y') ?? '#'.$hc->admission_id }}
                </span>
              @else
                <span class="text-muted" style="font-size:12px;">—</span>
              @endif
            </td>
            <td class="text-truncate" style="max-width:220px;">
              @if($dx)
                <span style="font-size:12px;background:var(--mk-light);color:var(--mk-primary);padding:2px 8px;border-radius:10px;">
                  {{ $dx['codigo'] ?? '' }}
                </span>
                {{ Str::limit($dx['descripcion'] ?? '', 40) }}
              @else
                <span class="text-muted">—</span>
              @endif
            </td>
            <td>{{ $hc->medico->name ?? '—' }}</td>
            <td>
              <div class="act-row">
                <a href="{{ route('MED.HistoriaClinica.show', $hc) }}"
                   class="act-btn" title="Ver historia clínica"><i class="fas fa-eye"></i></a>
                @canWrite
                <a href="{{ route('MED.HistoriaClinica.edit', $hc) }}"
                   class="act-btn ab-edit" title="Editar"><i class="fas fa-pen"></i></a>
                @endcanWrite
                <a href="{{ route('MED.HistoriaClinica.pdf', $hc) }}" target="_blank"
                   class="act-btn ab-pdf" title="Descargar PDF"><i class="fas fa-file-pdf"></i></a>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="6" class="text-center py-4 text-muted">Sin historias clínicas registradas.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="d-flex justify-content-center mt-4">
  {{ $historias->withQueryString()->links() }}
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
  .act-btn:hover         { border-color: var(--mk-primary); color: var(--mk-primary); background: rgba(139,26,43,.05); }
  .act-btn.ab-edit:hover { border-color: #6c757d; color: #6c757d; background: rgba(108,117,125,.06); }
  .act-btn.ab-pdf:hover  { border-color: #dc3545; color: #dc3545; background: rgba(220,53,69,.05); }
</style>
@endpush
