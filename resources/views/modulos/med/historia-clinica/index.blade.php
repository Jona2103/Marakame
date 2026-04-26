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
    <a href="{{ route('MED.HistoriaClinica.create') }}" class="btn btn-primary-mk">
      <i class="fas fa-plus me-2"></i>Nueva historia clínica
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
            <th>Admisión</th>
            <th>Diagnóstico principal</th>
            <th>Médico</th>
            <th></th>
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
              <div class="d-flex gap-1">
                <a href="{{ route('MED.HistoriaClinica.show', $hc) }}"
                   class="btn btn-sm btn-outline-mk">Ver</a>
                <a href="{{ route('MED.HistoriaClinica.edit', $hc) }}"
                   class="btn btn-sm btn-outline-mk"><i class="fas fa-pen"></i></a>
                <a href="{{ route('MED.HistoriaClinica.pdf', $hc) }}" target="_blank"
                   class="btn btn-sm btn-outline-mk"><i class="fas fa-file-pdf"></i></a>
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
  .mk-table { border-collapse: separate; border-spacing: 0; }
  .mk-table th, .mk-table td {
    border: 0.5px solid rgba(123,28,46,0.1);
    padding: 6px 10px; vertical-align: middle; font-size: 13px;
  }
  .mk-table thead th { border-bottom: 1px solid rgba(123,28,46,0.2); }
</style>
@endpush
