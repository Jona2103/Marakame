@extends('layouts.clinical')
@section('title', 'Medicamento Controlado')
@section('page-title', 'Medicamento Controlado')

@push('styles')
<style>
  .act-row { display:flex;gap:4px;opacity:.45;transition:opacity .15s;justify-content:center; }
  tr:hover .act-row { opacity:1; }
  .act-btn { width:30px;height:30px;border-radius:8px;background:transparent;border:1px solid #E2E2E2;display:inline-flex;align-items:center;justify-content:center;color:var(--mk-text-secondary);cursor:pointer;transition:all .15s;text-decoration:none;font-size:12px;flex-shrink:0; }
  .act-btn:hover { border-color:var(--mk-primary);color:var(--mk-primary);background:rgba(139,26,43,.05); }
  .mk-label { display:block;font-size:11px;color:#6B5555;margin-bottom:3px;text-transform:uppercase;letter-spacing:.04em; }
  .clave-badge { display:inline-block;font-size:11px;font-weight:600;padding:2px 9px;border-radius:12px; }
  .clave-1 { background:#e8f5e9;color:#2e7d32; }
  .clave-2 { background:#e3f2fd;color:#1565c0; }
  .clave-3 { background:#fff8e1;color:#f57f17; }
  .clave-4 { background:var(--mk-light);color:var(--mk-primary); }
  .clave-5 { background:#f3e5f5;color:#6a1b9a; }
  .via-badge { display:inline-block;font-size:11px;font-weight:600;background:#f5f5f5;color:#444;padding:2px 8px;border-radius:6px;font-family:monospace; }
</style>
@endpush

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
  </div>
</div>

<div class="content-card mb-3">
  <div class="card-body py-2">
    <form method="GET" class="row g-2 align-items-end">
      <div class="col-md-3">
        <label class="mk-label">Fecha</label>
        <input type="date" name="fecha" class="form-control form-control-sm" value="{{ request('fecha') }}">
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
        <a href="{{ route('DIR.MedicamentoControlado.index') }}" class="btn btn-sm btn-link text-muted">Limpiar</a>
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
          @forelse($medicamentos as $med)
          <tr>
            <td>
              <div>{{ $med->fecha->format('d/m/Y') }}</div>
              <small class="text-muted">{{ \Carbon\Carbon::parse($med->hora)->format('H:i') }}</small>
            </td>
            <td>
              @if($med->patient)
                <a href="{{ route('DIR.Pacientes.show', $med->patient) }}" style="color:var(--mk-primary);text-decoration:none;">
                  {{ $med->patient->full_name }}
                </a>
              @else
                <span class="text-muted">—</span>
              @endif
            </td>
            <td class="fw-semibold">{{ $med->medicamento }}</td>
            <td>
              <span class="clave-badge clave-{{ $med->clave }}">
                {{ $med->clave }} · {{ $med->clave_texto }}
              </span>
            </td>
            <td>{{ $med->presentacion ?: '—' }}</td>
            <td>{{ $med->cantidad }} {{ $med->unidad_cantidad }}</td>
            <td>
              @if($med->via_administracion)
                <span class="via-badge">{{ $med->via_administracion }}</span>
              @else
                <span class="text-muted">—</span>
              @endif
            </td>
            <td style="font-size:12px;">
              @if($med->nombre_autorizo)
                <div><i class="fas fa-user-check me-1 text-muted" style="font-size:10px;"></i>{{ $med->nombre_autorizo }}</div>
              @endif
              @if($med->nombre_administro && $med->nombre_administro !== $med->nombre_autorizo)
                <div><i class="fas fa-syringe me-1 text-muted" style="font-size:10px;"></i>{{ $med->nombre_administro }}</div>
              @endif
              @if(!$med->nombre_autorizo && !$med->nombre_administro)
                <span class="text-muted">—</span>
              @endif
            </td>
            <td>
              <div class="act-row">
                <a href="{{ route('DIR.MedicamentoControlado.show', $med) }}" class="act-btn" title="Ver detalle">
                  <i class="fas fa-eye"></i>
                </a>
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
  {{ $medicamentos->withQueryString()->links() }}
</div>

@endsection
