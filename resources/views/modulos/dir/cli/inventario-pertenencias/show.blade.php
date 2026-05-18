@extends('layouts.clinical')
@section('title', 'Inventario de Pertenencias')
@section('page-title', 'Inventario de Pertenencias')

@push('styles')
<style>
.nav-tabs .nav-link         { font-size:12px; font-weight:600; color:var(--mk-text-secondary); border:none; border-bottom:2px solid transparent; padding:10px 18px; }
.nav-tabs .nav-link.active  { color:var(--mk-primary); border-bottom-color:var(--mk-primary); background:transparent; }
.nav-tabs .nav-link:hover:not(.active) { color:var(--mk-text); border-bottom-color:#DEE2E6; }
.nav-tabs { border-bottom:1px solid #E5E5E5; padding:0 16px; }
.inv-table th { font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.4px;
  color:var(--mk-text-secondary); background:var(--mk-bg); padding:8px 16px; border-bottom:1px solid #E5E5E5; }
.inv-table td { padding:8px 16px; font-size:13px; vertical-align:middle; border-bottom:1px solid #F5F5F5; }
.inv-table tbody tr:last-child td { border-bottom:none; }
.inv-table tr.has-items { font-weight:600; }
.qty-badge { display:inline-flex; align-items:center; justify-content:center; min-width:28px;
  background:var(--mk-primary); color:#fff; border-radius:20px; font-size:11px; font-weight:700; padding:2px 9px; }
.warn-pill { font-size:10px; font-weight:700; color:#92400E; background:#FEF3C7; border:1px solid #F59E0B;
  border-radius:20px; padding:1px 8px; margin-right:4px; }
.firma-box { border:1.5px dashed #CCC; border-radius:10px; padding:18px 16px; min-height:90px; background:#FAFAFA; }
.empty-tab { padding:40px 20px; text-align:center; color:var(--mk-text-secondary); font-size:13px; }
</style>
@endpush

@section('content')

@php $inv = $inventarioPertenencia; @endphp

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
    <div>
      <h1>Inventario de Pertenencias</h1>
      <p class="mb-0" style="color:var(--mk-text-secondary);font-size:14px;margin-top:2px;">
        {{ $inv->paciente_nombre ?? '—' }}
        &nbsp;·&nbsp;
        {{ $inv->fecha ? \Carbon\Carbon::parse($inv->fecha)->isoFormat('D [de] MMMM [de] YYYY') : '—' }}
      </p>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('CLI.InventarioPertenencias.pdf', $inv->id) }}"
         target="_blank" class="btn btn-outline-mk">
        <i class="fas fa-file-pdf me-2"></i>Generar PDF
      </a>
      <a href="{{ route('DIR.InventarioPertenencias.index') }}" class="btn btn-outline-mk">
        <i class="fas fa-arrow-left me-2"></i>Regresar
      </a>
    </div>
  </div>
</div>

{{-- Datos generales --}}
<div class="content-card animate-in mb-4">
  <div class="card-header-custom">
    <h5 class="mb-0"><i class="fas fa-user me-2" style="color:var(--mk-primary);"></i>Datos Generales</h5>
  </div>
  <div class="card-body">
    <div class="row g-3" style="font-size:13px;">
      <div class="col-md-4">
        <span style="color:var(--mk-text-secondary);font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;display:block;">Paciente</span>
        <span class="fw-semibold">{{ $inv->paciente_nombre ?? '—' }}</span>
      </div>
      <div class="col-md-3">
        <span style="color:var(--mk-text-secondary);font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;display:block;">Fecha</span>
        <span class="fw-semibold">{{ $inv->fecha ? \Carbon\Carbon::parse($inv->fecha)->format('d/m/Y') : '—' }}</span>
      </div>
      <div class="col-md-4">
        <span style="color:var(--mk-text-secondary);font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;display:block;">Consejero</span>
        <span class="fw-semibold">{{ $inv->terapeuta_nombre ?? '—' }}</span>
      </div>
    </div>
  </div>
</div>

{{-- Artículos en pestañas --}}
<div class="content-card animate-in mb-4">

  <ul class="nav nav-tabs" role="tablist">
    <li class="nav-item">
      <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabRopa" type="button">
        <i class="fas fa-tshirt me-2"></i>Ropa de Uso Diario
      </button>
    </li>
    <li class="nav-item">
      <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabCalzado" type="button">
        <i class="fas fa-shoe-prints me-2"></i>Calzado
      </button>
    </li>
    <li class="nav-item">
      <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabHigiene" type="button">
        <i class="fas fa-pump-soap me-2"></i>Higiene y Accesorios
      </button>
    </li>
  </ul>

  @php
    $ropaItems = [
      'playeras' => 'Playeras', 'pantalones' => 'Pantalones', 'shorts' => 'Shorts',
      'calzoncillos' => 'Calzoncillos / Bragas', 'calcetines' => 'Calcetines',
      'sudaderas' => 'Sudaderas', 'chamarras' => 'Chamarras', 'pijamas' => 'Pijamas',
    ];
    $calzadoItems = [
      'tenis' => 'Tenis', 'sandalias' => 'Sandalias', 'botas' => 'Botas', 'otros' => 'Otros',
    ];
    $higieneItems = [
      'cepillo_dentes' => 'Cepillo de dientes', 'pasta_dientes' => 'Pasta dental',
      'shampoo' => 'Shampoo', 'jabon' => 'Jabón', 'desodorante' => 'Desodorante (SIN ALCOHOL ⚠️)',
      'rasuradora' => 'Rasuradora', 'enjuague_bucal' => 'Enjuague bucal (SIN ALCOHOL ⚠️)',
      'reloj_pulso' => 'Reloj de pulso (sin ostentación)',
    ];

    $renderTabRows = function(array $items, ?array $data) {
      $data = $data ?? [];
      $rows = [];
      foreach ($items as $key => $label) {
        $row = $data[$key] ?? [];
        $qty = (int) ($row['cantidad'] ?? 0);
        $obs = $row['observaciones'] ?? '';
        if ($qty > 0 || $obs) $rows[] = compact('key','label','qty','obs');
      }
      return $rows;
    };
  @endphp

  <div class="tab-content">

    {{-- Tab: Ropa --}}
    @php $rows = $renderTabRows($ropaItems, $inv->ropa); @endphp
    <div class="tab-pane fade show active" id="tabRopa" role="tabpanel">
      @if(empty($rows))
        <div class="empty-tab"><i class="fas fa-inbox fa-2x mb-2 d-block" style="opacity:.2;"></i>Sin artículos registrados.</div>
      @else
        <div class="table-responsive">
          <table class="table inv-table mb-0">
            <thead><tr><th style="width:52%">Artículo</th><th style="width:14%">Cantidad</th><th>Observaciones</th></tr></thead>
            <tbody>
              @foreach($rows as $r)
              <tr class="has-items">
                <td>{{ $r['label'] }}</td>
                <td><span class="qty-badge">{{ $r['qty'] }}</span></td>
                <td style="color:var(--mk-text-secondary);">{{ $r['obs'] ?: '—' }}</td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </div>

    {{-- Tab: Calzado --}}
    @php $rows = $renderTabRows($calzadoItems, $inv->calzado); @endphp
    <div class="tab-pane fade" id="tabCalzado" role="tabpanel">
      @if(empty($rows))
        <div class="empty-tab"><i class="fas fa-inbox fa-2x mb-2 d-block" style="opacity:.2;"></i>Sin artículos registrados.</div>
      @else
        <div class="table-responsive">
          <table class="table inv-table mb-0">
            <thead><tr><th style="width:52%">Artículo</th><th style="width:14%">Cantidad</th><th>Observaciones</th></tr></thead>
            <tbody>
              @foreach($rows as $r)
              <tr class="has-items">
                <td>{{ $r['label'] }}</td>
                <td><span class="qty-badge">{{ $r['qty'] }}</span></td>
                <td style="color:var(--mk-text-secondary);">{{ $r['obs'] ?: '—' }}</td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </div>

    {{-- Tab: Higiene --}}
    @php $rows = $renderTabRows($higieneItems, $inv->higiene); @endphp
    <div class="tab-pane fade" id="tabHigiene" role="tabpanel">
      @if(empty($rows))
        <div class="empty-tab"><i class="fas fa-inbox fa-2x mb-2 d-block" style="opacity:.2;"></i>Sin artículos registrados.</div>
      @else
        <div class="table-responsive">
          <table class="table inv-table mb-0">
            <thead><tr><th style="width:52%">Artículo</th><th style="width:14%">Cantidad</th><th>Observaciones</th></tr></thead>
            <tbody>
              @foreach($rows as $r)
              <tr class="has-items">
                <td>
                  @if(in_array($r['key'], ['desodorante', 'enjuague_bucal']))<span class="warn-pill">SIN ALCOHOL</span>@endif
                  @if($r['key'] === 'reloj_pulso')<span class="warn-pill">NO OSTENTOSO</span>@endif
                  {{ str_replace([' (SIN ALCOHOL ⚠️)', ' (sin ostentación)'], '', $r['label']) }}
                </td>
                <td><span class="qty-badge">{{ $r['qty'] }}</span></td>
                <td style="color:var(--mk-text-secondary);">{{ $r['obs'] ?: '—' }}</td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </div>

  </div>
</div>

@if($inv->observaciones)
<div class="content-card animate-in mb-4">
  <div class="card-header-custom">
    <h5 class="mb-0"><i class="fas fa-sticky-note me-2" style="color:var(--mk-primary);"></i>Observaciones Generales</h5>
  </div>
  <div class="card-body" style="font-size:13px;">{{ $inv->observaciones }}</div>
</div>
@endif

<div class="content-card animate-in mb-5">
  <div class="card-header-custom">
    <h5 class="mb-0"><i class="fas fa-signature me-2" style="color:var(--mk-primary);"></i>Validación y Firmas</h5>
  </div>
  <div class="card-body">
    <div class="row g-4">
      <div class="col-md-6">
        <p class="fw-semibold mb-2" style="font-size:13px;">Paciente</p>
        <div class="firma-box">
          <p class="mb-1 fw-bold" style="font-size:14px;">{{ $inv->paciente_nombre ?? '—' }}</p>
          <hr style="border-style:dashed; margin:12px 0 8px;">
          <p class="mb-0" style="font-size:11px;color:var(--mk-text-secondary);">Firma del paciente (documento físico)</p>
        </div>
      </div>
      <div class="col-md-6">
        <p class="fw-semibold mb-2" style="font-size:13px;">Consejero de Campo</p>
        <div class="firma-box">
          <p class="mb-1 fw-bold" style="font-size:14px;">{{ $inv->terapeuta_nombre ?? '—' }}</p>
          <hr style="border-style:dashed; margin:12px 0 8px;">
          <p class="mb-0" style="font-size:11px;color:var(--mk-text-secondary);">Firma del consejero (documento físico)</p>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection
