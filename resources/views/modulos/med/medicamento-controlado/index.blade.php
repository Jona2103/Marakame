@extends('layouts.clinical')
@section('title', 'Medicamento Controlado')
@section('page-title', 'Medicamento Controlado')

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Registro de Medicamento Controlado</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item active">Medicamento Controlado</li>
        </ol>
      </nav>
    </div>
    @canWrite
    <a href="{{ route('MED.MedicamentoControlado.create') }}" class="btn btn-primary-mk">
      <i class="fas fa-plus me-2"></i>Nuevo registro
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
        <label class="mk-label">Fecha</label>
        <input type="date" name="fecha" class="form-control form-control-sm"
          value="{{ request('fecha') }}">
      </div>
      <div class="col-md-3">
        <label class="mk-label">Procedencia</label>
        <select name="clave" class="form-select form-select-sm">
          <option value="">Todas</option>
          @foreach(\App\Models\MedicamentoControlado::CLAVES as $k => $v)
            <option value="{{ $k }}" {{ request('clave') == $k ? 'selected' : '' }}>
              {{ $k }} — {{ $v }}
            </option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2">
        <button type="submit" class="btn btn-sm btn-outline-mk w-100">Filtrar</button>
      </div>
      @if(request()->hasAny(['fecha','clave','patient_id']))
      <div class="col-md-2">
        <a href="{{ route('MED.MedicamentoControlado.index') }}" class="btn btn-sm btn-link text-muted">
          Limpiar filtros
        </a>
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
            <th>Fecha / Hora</th>
            <th>Paciente</th>
            <th>Medicamento</th>
            <th>Clave</th>
            <th>Presentación</th>
            <th>Cantidad</th>
            <th>Vía</th>
            <th>Autorizó / Administró</th>
            <th style="width:70px;text-align:center;">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @forelse($registros as $reg)
          <tr>
            <td>
              <div>{{ $reg->fecha->format('d/m/Y') }}</div>
              <small class="text-muted">{{ \Carbon\Carbon::parse($reg->hora)->format('H:i') }}</small>
            </td>
            <td>
              <a href="{{ route('ADS.Pacientes.show', $reg->patient) }}"
                 style="color:var(--mk-primary);text-decoration:none;">
                {{ $reg->patient->full_name }}
              </a>
            </td>
            <td class="fw-semibold">{{ $reg->medicamento }}</td>
            <td>
              <span class="clave-badge clave-{{ $reg->clave }}">
                {{ $reg->clave }} · {{ $reg->clave_texto }}
              </span>
            </td>
            <td>{{ $reg->presentacion ?: '—' }}</td>
            <td>{{ $reg->cantidad }} {{ $reg->unidad_cantidad }}</td>
            <td>
              @if($reg->via_administracion)
                <span class="via-badge">{{ $reg->via_administracion }}</span>
              @else
                <span class="text-muted">—</span>
              @endif
            </td>
            <td style="font-size:12px;">
              @if($reg->nombre_autorizo)
                <div><i class="fas fa-user-check me-1 text-muted" style="font-size:10px;"></i>{{ $reg->nombre_autorizo }}</div>
              @endif
              @if($reg->nombre_administro && $reg->nombre_administro !== $reg->nombre_autorizo)
                <div><i class="fas fa-syringe me-1 text-muted" style="font-size:10px;"></i>{{ $reg->nombre_administro }}</div>
              @endif
              @if(!$reg->nombre_autorizo && !$reg->nombre_administro)
                <span class="text-muted">—</span>
              @endif
            </td>
            <td>
              <div class="act-row">
                <a href="{{ route('MED.MedicamentoControlado.show', $reg) }}"
                   class="act-btn" title="Ver detalle"><i class="fas fa-eye"></i></a>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="9" class="text-center py-4 text-muted">Sin registros.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="d-flex justify-content-center mt-4">
  {{ $registros->withQueryString()->links() }}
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

  .clave-badge {
    display: inline-block; font-size: 11px; font-weight: 600;
    padding: 2px 9px; border-radius: 12px;
  }
  .clave-1 { background:#e8f5e9; color:#2e7d32; }
  .clave-2 { background:#e3f2fd; color:#1565c0; }
  .clave-3 { background:#fff8e1; color:#f57f17; }
  .clave-4 { background:var(--mk-light); color:var(--mk-primary); }
  .clave-5 { background:#f3e5f5; color:#6a1b9a; }

  .via-badge {
    display: inline-block; font-size: 11px; font-weight: 600;
    background: #f5f5f5; color: #444;
    padding: 2px 8px; border-radius: 6px; font-family: monospace;
  }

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
