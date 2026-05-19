@extends('layouts.clinical')
@section('title', 'Pagarés')
@section('page-title', 'Garantías Legales — Pagarés')

@section('content')
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Garantías Legales — Pagarés</h1>
      <p class="text-muted mb-0">Gestión de instrumentos crediticios para servicios institucionales</p>
    </div>
    @canWrite
    <a href="{{ route('ADM.Pagares.create') }}" class="btn btn-primary-mk">
      <i class="fas fa-plus me-2"></i>Nueva Garantía
    </a>
    @endcanWrite
  </div>
</div>

{{-- KPIs --}}
<div class="row g-3 mb-4">
  <div class="col-md-3">
    <div class="content-card">
      <div class="card-body p-4" style="background:#dfebe4;border-radius:12px;">
        <p class="text-uppercase fw-bold text-muted mb-1" style="font-size:9px;letter-spacing:1px;">Garantías Activas</p>
        <h3 class="fw-bold mb-0" style="color:#005245;">{{ $garantiasActivas ?? 0 }}</h3>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="content-card">
      <div class="card-body p-4" style="background:#dfebe4;border-radius:12px;">
        <p class="text-uppercase fw-bold text-muted mb-1" style="font-size:9px;letter-spacing:1px;">Monto Global</p>
        <h3 class="fw-bold mb-0" style="color:#005245;">${{ number_format($montoGlobal ?? 0, 2) }}</h3>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="content-card">
      <div class="card-body p-4">
        <p class="text-uppercase fw-bold text-muted mb-1" style="font-size:9px;letter-spacing:1px;">Vencidos</p>
        <h3 class="fw-bold mb-0 text-danger">{{ $vencidos ?? 0 }}</h3>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="content-card">
      <div class="card-body p-4">
        <p class="text-uppercase fw-bold text-muted mb-1" style="font-size:9px;letter-spacing:1px;">Por Vencer (30 días)</p>
        <h3 class="fw-bold mb-0 text-warning">{{ $porVencer ?? 0 }}</h3>
      </div>
    </div>
  </div>
</div>

<div class="content-card">
  <div class="card-body p-0">
    <div class="table-container">
      <table class="table mk-table mb-0">
        <thead>
          <tr>
            <th>Folio</th>
            <th>Paciente</th>
            <th>Responsable Legal</th>
            <th>Monto</th>
            <th>Fecha Emisión</th>
            <th>Fecha Vencimiento</th>
            <th>Estado</th>
            <th style="width:70px;"></th>
          </tr>
        </thead>
        <tbody>
          @forelse($pagares ?? [] as $p)
          @php
            $hoy = now();
            $vence = $p->fecha_vencimiento ? \Carbon\Carbon::parse($p->fecha_vencimiento) : null;
            $diasRest = $vence ? $hoy->diffInDays($vence, false) : null;
            $vencido = $diasRest !== null && $diasRest < 0;
            $proximo = $diasRest !== null && $diasRest >= 0 && $diasRest <= 30;
            $estadoColor = $vencido ? 'badge-inactive' : ($proximo ? 'badge-pending' : 'badge-active');
            $estadoLabel = $vencido ? 'Vencido' : ($proximo ? 'Por vencer' : 'Vigente');
          @endphp
          <tr>
            <td><span class="cell-folio">{{ $p->folio }}</span></td>
            <td>{{ $p->paciente->nombre_completo ?? '—' }}</td>
            <td>{{ $p->responsable->nombre ?? '—' }}</td>
            <td><strong>${{ number_format($p->monto ?? 0, 2) }}</strong></td>
            <td>{{ $p->fecha_firma ? \Carbon\Carbon::parse($p->fecha_firma)->format('d/m/Y') : '—' }}</td>
            <td>
              {{ $vence ? $vence->format('d/m/Y') : '—' }}
              @if($diasRest !== null)
              <br><small class="{{ $vencido ? 'text-danger' : ($proximo ? 'text-warning' : 'text-muted') }}">
                {{ $vencido ? 'Venció hace ' . abs($diasRest) . ' días' : $diasRest . ' días restantes' }}
              </small>
              @endif
            </td>
            <td><span class="badge badge-status {{ $estadoColor }}">{{ $estadoLabel }}</span></td>
            <td>
              <div class="act-row">
                <a href="{{ route('ADM.Pagares.pdf', $p->id) }}" target="_blank" class="act-btn" title="Descargar PDF">
                  <i class="fas fa-file-pdf"></i>
                </a>
              </div>
            </td>
          </tr>
          @empty
          <tr><td colspan="8" class="text-center py-4 text-muted">Sin garantías registradas.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

@if(isset($pagares) && method_exists($pagares, 'links'))
<div class="d-flex justify-content-center mt-4">{{ $pagares->links() }}</div>
@endif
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
  .act-btn:hover { border-color: var(--mk-primary); color: var(--mk-primary); }
</style>
@endpush
