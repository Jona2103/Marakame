@extends('layouts.clinical')
@section('title', 'Referencias Médicas')
@section('page-title', 'Referencias y Contrarreferencias')

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Referencias y Contrarreferencias</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item active">Referencias Médicas</li>
        </ol>
      </nav>
    </div>
    @canWrite
    <a href="{{ route('MED.ReferenciaMedica.create') }}" class="btn btn-primary-mk">
      <i class="fas fa-plus me-2"></i>Nueva referencia
    </a>
    @endcanWrite
  </div>
</div>

@if(session('success'))
<div class="alert alert-success mb-3">{{ session('success') }}</div>
@endif

{{-- Filtros ────────────────────────────────────────────────────── --}}
<div class="content-card mb-3">
  <div class="card-body py-2">
    <form method="GET" class="row g-2 align-items-end">
      <div class="col-md-3">
        <label class="mk-label">Tipo</label>
        <select name="tipo" class="form-select form-select-sm">
          <option value="">Todos</option>
          <option value="referencia"         {{ request('tipo') === 'referencia'         ? 'selected' : '' }}>Referencia</option>
          <option value="contrarreferencia"  {{ request('tipo') === 'contrarreferencia'  ? 'selected' : '' }}>Contrarreferencia</option>
        </select>
      </div>
      <div class="col-md-3">
        <div class="form-check mt-3">
          <input type="checkbox" name="urgencias" value="1" class="form-check-input"
            id="chk-urgencias" {{ request('urgencias') ? 'checked' : '' }}>
          <label class="form-check-label" for="chk-urgencias" style="font-size:13px;">
            Solo urgencias
          </label>
        </div>
      </div>
      <div class="col-md-2">
        <button type="submit" class="btn btn-sm btn-outline-mk w-100">Filtrar</button>
      </div>
      @if(request()->hasAny(['tipo','urgencias','patient_id']))
      <div class="col-md-2">
        <a href="{{ route('MED.ReferenciaMedica.index') }}" class="btn btn-sm btn-link text-muted">Limpiar</a>
      </div>
      @endif
    </form>
  </div>
</div>

<div class="content-card">
  <div class="card-body p-0">
    <div class="table-container">
      <table class="table mk-table mb-0">
        <thead>
          <tr>
            <th>Fecha</th>
            <th>Tipo</th>
            <th>Urgencia</th>
            <th>Paciente</th>
            <th>Motivo</th>
            <th>Establecimiento receptor</th>
            <th>Médico</th>
            <th style="width:70px;text-align:center;">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @forelse($referencias as $ref)
          <tr class="{{ $ref->es_urgencia ? 'table-danger' : '' }}">
            <td>{{ $ref->fecha->format('d/m/Y H:i') }}</td>
            <td>
              <span class="tipo-badge tipo-{{ $ref->tipo }}">
                {{ $ref->tipo === 'referencia' ? 'Referencia' : 'Contrarreferencia' }}
              </span>
            </td>
            <td class="text-center">
              @if($ref->es_urgencia)
                <i class="fas fa-triangle-exclamation text-danger" title="Urgencia"></i>
              @else
                <span class="text-muted">—</span>
              @endif
            </td>
            <td>
              <a href="{{ route('ADS.Pacientes.show', $ref->patient) }}"
                 style="color:var(--mk-primary);text-decoration:none;">
                {{ $ref->patient->full_name }}
              </a>
            </td>
            <td class="text-truncate" style="max-width:180px;" title="{{ $ref->motivo_envio }}">
              {{ Str::limit($ref->motivo_envio, 45) }}
            </td>
            <td>{{ Str::limit($ref->establecimiento_nombre, 35) ?: '—' }}</td>
            <td>{{ $ref->medico->name ?? '—' }}</td>
            <td>
              <div class="act-row">
                <a href="{{ route('MED.ReferenciaMedica.show', $ref) }}"
                   class="act-btn" title="Ver detalle"><i class="fas fa-eye"></i></a>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="8" class="text-center py-4 text-muted">Sin referencias registradas.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="d-flex justify-content-center mt-4">
  {{ $referencias->withQueryString()->links() }}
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
  .mk-label { display:block;font-size:11px;color:#6B5555;margin-bottom:3px;text-transform:uppercase;letter-spacing:.04em; }
  .tipo-badge {
    display:inline-block;font-size:11px;font-weight:600;padding:2px 10px;border-radius:12px;
  }
  .tipo-referencia       { background:#e3f2fd; color:#1565c0; }
  .tipo-contrarreferencia { background:#f3e5f5; color:#6a1b9a; }
  .form-control:focus, .form-select:focus {
    border-color: var(--mk-primary) !important;
    box-shadow: 0 0 0 3px rgba(123,28,46,0.12) !important;
  }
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
