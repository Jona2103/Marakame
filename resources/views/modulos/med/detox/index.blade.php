@extends('layouts.clinical')
@section('title', 'Protocolo de Desintoxicación')
@section('page-title', 'Departamento Médico')

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Protocolos de Desintoxicación</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item"><a href="{{ route('MED.dashboard') }}">Médico</a></li>
          <li class="breadcrumb-item active">Desintoxicación</li>
        </ol>
      </nav>
    </div>
    @canWrite
    <a href="{{ route('MED.Detox.create') }}" class="btn btn-primary-mk">
      <i class="fas fa-plus me-2"></i>Iniciar protocolo
    </a>
    @endcanWrite
  </div>
</div>

@if(session('success'))
<div class="alert alert-success mb-3">{{ session('success') }}</div>
@endif

{{-- ── Activos ──────────────────────────────────────────────── --}}
<div class="content-card mb-4">
  <div class="mk-section-header"><span class="mk-dot"></span>Pacientes en Dtox ahora</div>
  <div class="card-body p-0">
    <div class="table-container">
      <table class="table mk-table mb-0">
        <thead>
          <tr>
            <th>Paciente</th>
            <th>Unidad / Cama</th>
            <th>Inicio</th>
            <th>Horas</th>
            <th>Sustancias</th>
            <th>Nicotina</th>
            <th style="width:80px;text-align:center;">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @forelse($protocolos as $p)
          @php
            $horas = $p->horas_transcurridas;
            $cls   = $horas >= 24 ? 'text-success fw-bold' : ($horas >= 18 ? 'text-warning fw-semibold' : '');
          @endphp
          <tr>
            <td>
              <a href="{{ route('ADS.Pacientes.show', $p->patient) }}"
                 style="color:var(--mk-primary);text-decoration:none;font-weight:500;">
                {{ $p->patient->full_name }}
              </a>
              <div style="font-size:11px;color:#888;">Folio: {{ $p->patient->folio }}</div>
            </td>
            <td>
              <span class="unidad-badge">{{ \App\Models\ProtocoloDesintoxicacion::UNIDADES[$p->unidad] }}</span>
              @if($p->cama)<div style="font-size:11px;color:#888;">Cama: {{ $p->cama }}</div>@endif
            </td>
            <td style="font-size:12px;">
              {{ $p->inicio_detox->format('d/m/Y') }}<br>
              <span class="text-muted">{{ $p->inicio_detox->format('H:i') }}</span>
            </td>
            <td class="{{ $cls }}">
              {{ number_format($horas, 1) }} h
              @if($horas >= 24)
                <i class="fas fa-check-circle text-success ms-1" title="Supera 24 horas"></i>
              @endif
            </td>
            <td style="font-size:11px;max-width:160px;">
              {{ $p->sustancias_texto }}
            </td>
            <td class="text-center">
              @if($p->nicotina_contrato)
                <i class="fas fa-file-signature text-success" title="Contrato firmado"></i>
              @else
                <span class="text-muted">—</span>
              @endif
            </td>
            <td>
              <div class="act-row">
                <a href="{{ route('MED.Detox.show', $p) }}" class="act-btn" title="Ver protocolo">
                  <i class="fas fa-eye"></i>
                </a>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="7" class="text-center py-4 text-muted">
              <i class="fas fa-bed me-2"></i>No hay pacientes activos en Dtox.
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

{{-- ── Recientes completados ─────────────────────────────────── --}}
@if($completados->isNotEmpty())
<div class="content-card">
  <div class="mk-section-header"><span class="mk-dot"></span>Protocolos recientes cerrados</div>
  <div class="card-body p-0">
    <div class="table-container">
      <table class="table mk-table mb-0">
        <thead>
          <tr>
            <th>Paciente</th>
            <th>Inicio</th>
            <th>Cierre</th>
            <th>Horas</th>
            <th>Estado</th>
            <th style="width:80px;text-align:center;">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @foreach($completados as $p)
          <tr>
            <td>
              <a href="{{ route('ADS.Pacientes.show', $p->patient) }}"
                 style="color:var(--mk-primary);text-decoration:none;">
                {{ $p->patient->full_name }}
              </a>
            </td>
            <td style="font-size:12px;">{{ $p->inicio_detox->format('d/m/Y H:i') }}</td>
            <td style="font-size:12px;">{{ $p->fin_detox?->format('d/m/Y H:i') ?? '—' }}</td>
            <td>{{ number_format($p->horas_transcurridas, 1) }} h</td>
            <td>
              <span class="estado-badge estado-{{ $p->estado }}">{{ $p->etiqueta_estado }}</span>
            </td>
            <td>
              <div class="act-row">
                <a href="{{ route('MED.Detox.show', $p) }}" class="act-btn" title="Ver protocolo">
                  <i class="fas fa-eye"></i>
                </a>
              </div>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endif

@endsection

@push('styles')
<style>
  .mk-section-header {
    background: var(--mk-primary); color: #fff;
    padding: 0.6rem 1.1rem; font-size: 13px; font-weight: 500;
    display: flex; align-items: center; gap: 8px;
  }
  .mk-dot { width:7px;height:7px;border-radius:50%;background:#F4C0D1;flex-shrink:0;display:inline-block; }
  .mk-table th, .mk-table td { border:0.5px solid rgba(123,28,46,0.1);padding:7px 10px;vertical-align:middle;font-size:13px; }
  .mk-table thead th { border-bottom:1px solid rgba(123,28,46,0.2); }

  .unidad-badge {
    display:inline-block;font-size:11px;padding:2px 8px;border-radius:10px;
    background:var(--mk-light);color:var(--mk-primary);font-weight:500;
  }
  .estado-badge { display:inline-block;font-size:11px;padding:2px 9px;border-radius:12px;font-weight:600; }
  .estado-completado  { background:#e8f5e9;color:#2e7d32; }
  .estado-complicado  { background:#fce4ec;color:#c62828; }
  .estado-transferido { background:#fff8e1;color:#f57f17; }

  .act-row { display:flex;gap:4px;opacity:.45;transition:opacity .15s;justify-content:center; }
  tr:hover .act-row { opacity:1; }
  .act-btn {
    width:30px;height:30px;border-radius:8px;background:transparent;
    border:1px solid #E2E2E2;display:inline-flex;align-items:center;
    justify-content:center;color:var(--mk-text-secondary);cursor:pointer;
    transition:all .15s;text-decoration:none;font-size:12px;
  }
  .act-btn:hover { border-color:var(--mk-primary);color:var(--mk-primary);background:rgba(139,26,43,.05); }
</style>
@endpush
