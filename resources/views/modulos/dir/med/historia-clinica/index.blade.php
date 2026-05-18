@extends('layouts.clinical')
@section('title', 'Historias Clínicas')
@section('page-title', 'Historias Clínicas')

@push('styles')
<style>
  .act-row { display:flex;gap:4px;opacity:.45;transition:opacity .15s;justify-content:center; }
  tr:hover .act-row { opacity:1; }
  .act-btn { width:30px;height:30px;border-radius:8px;background:transparent;border:1px solid #E2E2E2;display:inline-flex;align-items:center;justify-content:center;color:var(--mk-text-secondary);cursor:pointer;transition:all .15s;text-decoration:none;font-size:12px;flex-shrink:0; }
  .act-btn:hover { border-color:var(--mk-primary);color:var(--mk-primary);background:rgba(139,26,43,.05); }
</style>
@endpush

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
  </div>
</div>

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
            <th style="width:70px;text-align:center;">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @forelse($historias as $hc)
          @php $dx = $hc->diagnosticos_array[0] ?? null; @endphp
          <tr>
            <td>{{ $hc->fecha->format('d/m/Y') }}</td>
            <td>
              <a href="{{ route('DIR.Pacientes.show', $hc->patient) }}" style="color:var(--mk-primary);text-decoration:none;">
                {{ $hc->patient->full_name }}
              </a>
            </td>
            <td>
              @if($hc->admission_id)
                <span style="font-size:12px;">{{ $hc->admission?->admission_date?->format('d/m/Y') ?? '#'.$hc->admission_id }}</span>
              @else
                <span class="text-muted">—</span>
              @endif
            </td>
            <td class="text-truncate" style="max-width:200px;" title="{{ $dx }}">{{ Str::limit($dx, 45) ?: '—' }}</td>
            <td>{{ $hc->medico->name ?? '—' }}</td>
            <td>
              <div class="act-row">
                <a href="{{ route('DIR.HistoriaClinica.show', $hc) }}" class="act-btn" title="Ver historia"><i class="fas fa-eye"></i></a>
              </div>
            </td>
          </tr>
          @empty
          <tr><td colspan="6" class="text-center py-4 text-muted">Sin historias clínicas registradas.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
<div class="d-flex justify-content-center mt-4">{{ $historias->withQueryString()->links() }}</div>

@endsection
