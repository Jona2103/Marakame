@extends('layouts.clinical')
@section('title', 'Notas de Evolución')
@section('page-title', 'Notas de Evolución')

@push('styles')
<style>
.paciente-select-wrap { max-width: 480px; }
.no-select-state { text-align:center;padding:72px 20px;color:var(--mk-text-secondary); }
.no-select-state i { font-size:48px;color:#DEE2E6;display:block;margin-bottom:16px; }
.no-select-state h5 { font-size:16px;font-weight:700;color:var(--mk-text);margin-bottom:6px; }
.tab-tipo-bar { display:flex;gap:6px;flex-wrap:wrap;padding:14px 20px;border-bottom:1px solid #F0F0F0; }
.tab-tipo-btn { padding:6px 16px;border-radius:20px;font-size:12px;font-weight:600;cursor:pointer;text-decoration:none;border:1.5px solid #E5E7EB;color:var(--mk-text-secondary);background:#FAFAFA;transition:all .15s; }
.tab-tipo-btn.active { background:var(--mk-primary);color:#fff;border-color:var(--mk-primary); }
.tab-tipo-btn:hover:not(.active) { border-color:var(--mk-primary);color:var(--mk-primary);background:rgba(139,26,43,.05); }
.status-pill { display:inline-flex;align-items:center;gap:5px;padding:3px 12px;border-radius:20px;font-size:12px;font-weight:600; }
.status-sesion { background:rgba(22,163,74,.1);color:#16A34A; }
.status-espera { background:rgba(234,179,8,.1);color:#CA8A04; }
</style>
@endpush

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
    <div>
      <h1>Notas de Evolución</h1>
      <nav aria-label="breadcrumb" class="mb-0">
        <ol class="breadcrumb mb-0">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item active">Notas</li>
        </ol>
      </nav>
    </div>
  </div>
</div>

{{-- Selector de expediente --}}
<div class="content-card animate-in mb-4">
  <div class="card-body py-4 px-4">
    <form method="GET" action="{{ route('DIR.Notas.index') }}" class="d-flex align-items-end gap-3 flex-wrap">
      <div class="paciente-select-wrap flex-grow-1">
        <label class="form-label" style="font-size:11px;font-weight:700;letter-spacing:.6px;text-transform:uppercase;color:var(--mk-text-secondary);margin-bottom:6px;display:block;">
          Expediente / Paciente
        </label>
        <select name="expediente_id" class="form-select" onchange="this.form.submit()" style="font-size:14px;">
          <option value="">— Seleccionar paciente —</option>
          @foreach($expedientes as $exp)
            <option value="{{ $exp->UUID }}" {{ $expedienteId === $exp->UUID ? 'selected' : '' }}>
              {{ $exp->nombre }}
              @if($exp->STATUS_ATENCION === 'en_sesion') (En Tratamiento)
              @elseif($exp->STATUS_ATENCION === 'en_espera') (En Evaluación)
              @endif
            </option>
          @endforeach
        </select>
      </div>
      <input type="hidden" name="tab" value="{{ $tabActivo }}">
      @if($expedienteId)
      <a href="{{ route('DIR.Notas.index') }}" class="btn btn-outline-mk" style="height:42px;line-height:1;">
        <i class="fas fa-times me-1"></i>Limpiar
      </a>
      @endif
    </form>
  </div>
</div>

@if(!$expedienteId)

<div class="content-card animate-in">
  <div class="no-select-state">
    <i class="fas fa-file-medical-alt"></i>
    <h5>Selecciona un paciente</h5>
    <span>Elige un expediente en el selector superior para ver sus notas de evolución.</span>
  </div>
</div>

@else

@php
  $tabNames = ['Psicología', 'Consejería', 'Familia', 'Evaluaciones', 'Seguimiento'];
  $tabColors = [
    'Psicología'   => '#E8534A',
    'Consejería'   => '#D77706',
    'Familia'      => '#2563EB',
    'Evaluaciones' => '#16A34A',
    'Seguimiento'  => '#9333EA',
  ];
@endphp

{{-- Cabecera del paciente seleccionado --}}
@php
  $expActivo = $expedientes->firstWhere('UUID', $expedienteId);
  $iniciales = $expActivo ? implode('', array_map(
    fn($w) => mb_strtoupper(mb_substr($w, 0, 1)),
    array_slice(preg_split('/\s+/', trim($expActivo->nombre)), 0, 2)
  )) : 'XX';
@endphp
@if($expActivo)
<div class="content-card animate-in mb-4" style="border-left:4px solid var(--mk-primary);">
  <div class="card-body py-3 px-4 d-flex align-items-center justify-content-between flex-wrap gap-3">
    <div class="d-flex align-items-center gap-3">
      <div style="width:44px;height:44px;border-radius:50%;background:rgba(139,26,43,.1);color:var(--mk-primary);display:flex;align-items:center;justify-content:center;font-size:15px;font-weight:700;flex-shrink:0;">
        {{ $iniciales }}
      </div>
      <div>
        <div style="font-size:16px;font-weight:700;color:var(--mk-text);">{{ $expActivo->nombre }}</div>
        <div style="font-size:11px;color:var(--mk-text-secondary);margin-top:2px;">
          <span class="status-pill {{ $expActivo->STATUS_ATENCION === 'en_sesion' ? 'status-sesion' : 'status-espera' }}">
            <i class="fas fa-circle" style="font-size:7px;"></i>
            {{ $expActivo->STATUS_ATENCION === 'en_sesion' ? 'En Tratamiento' : 'En Evaluación' }}
          </span>
        </div>
      </div>
    </div>
    <a href="{{ route('DIR.Expedientes.show', $expActivo->UUID) }}" class="btn btn-outline-mk btn-sm">
      <i class="fas fa-folder-open me-2"></i>Ver expediente completo
    </a>
  </div>
</div>
@endif

{{-- Tabs de tipo --}}
<div class="content-card animate-in">

  <div class="tab-tipo-bar">
    @foreach($tabNames as $tab)
      <a href="{{ route('DIR.Notas.index', ['expediente_id' => $expedienteId, 'tab' => $tab]) }}"
         class="tab-tipo-btn {{ $tabActivo === $tab ? 'active' : '' }}"
         style="{{ $tabActivo === $tab ? '' : 'color:' . ($tabColors[$tab] ?? 'var(--mk-text-secondary)') . ';border-color:' . ($tabColors[$tab] ?? '#E5E7EB') . '33;' }}">
        {{ $tab }}
      </a>
    @endforeach
  </div>

  @if($notas instanceof \Illuminate\Pagination\LengthAwarePaginator && $notas->isEmpty())

    <div class="text-center py-5" style="color:var(--mk-text-secondary);font-size:13px;">
      <i class="fas fa-clipboard-list d-block mb-2" style="font-size:28px;color:#DEE2E6;"></i>
      Sin notas de {{ $tabActivo }} registradas para este paciente.
    </div>

  @elseif($notas instanceof \Illuminate\Support\Collection && $notas->isEmpty())

    <div class="text-center py-5" style="color:var(--mk-text-secondary);font-size:13px;">
      <i class="fas fa-clipboard-list d-block mb-2" style="font-size:28px;color:#DEE2E6;"></i>
      Sin notas de {{ $tabActivo }} registradas para este paciente.
    </div>

  @else

    <div class="table-responsive">
      <table class="table table-hover mb-0" style="font-size:13px;">
        <thead style="background:var(--mk-bg);font-size:11px;text-transform:uppercase;letter-spacing:.5px;">
          <tr>
            <th class="ps-4">Fecha</th>
            <th>Tipo</th>
            <th>Terapeuta</th>
            <th class="text-end pe-4">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @foreach($notas as $nota)
          <tr>
            <td class="ps-4">
              <span class="fw-semibold">
                {{ $nota->fecha ? \Carbon\Carbon::parse($nota->fecha)->format('d/m/Y') : '—' }}
              </span>
            </td>
            <td>
              @php $color = $tabColors[$nota->tipo] ?? 'var(--mk-text-secondary)'; @endphp
              <span style="font-size:11px;font-weight:600;color:{{ $color }};background:{{ $color }}18;padding:2px 10px;border-radius:20px;border:1px solid {{ $color }}33;">
                {{ $nota->tipo }}
              </span>
            </td>
            <td style="color:var(--mk-text-secondary);">{{ $nota->terapeuta_nombre ?? '—' }}</td>
            <td class="text-end pe-4">
              <a href="{{ route('DIR.Notas.show', $nota->id) }}" class="btn btn-outline-mk btn-sm">
                <i class="fas fa-eye me-1"></i>Ver
              </a>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    @if(method_exists($notas, 'hasPages') && $notas->hasPages())
    <div class="px-4 py-3" style="border-top:1px solid #F0F0F0;">
      {{ $notas->appends(['expediente_id' => $expedienteId, 'tab' => $tabActivo])->links() }}
    </div>
    @endif

  @endif

</div>

@endif

@endsection
