@extends('layouts.app')
@section('title', 'Solicitudes de Paso')
@section('page-title', 'Solicitudes de Paso')

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
    <div>
      <h1>Solicitudes de Paso</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item active">Solicitudes de Paso</li>
        </ol>
      </nav>
    </div>
    @canWrite('warehouse')
    <a href="{{ route('ADM.SolicitudesPaso.create') }}" class="btn btn-primary-mk">
      <i class="fas fa-plus me-2"></i>Nueva solicitud
    </a>
    @endcanWrite
  </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">
  {{ session('success') }}
  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

{{-- Filtros por estatus --}}
<div class="mb-3 d-flex gap-2 flex-wrap">
  @php $estatusActual = request('estatus'); @endphp
  <a href="{{ route('ADM.SolicitudesPaso.index') }}"
     class="btn btn-sm {{ !$estatusActual ? 'btn-primary-mk' : 'btn-outline-mk' }}">Todas</a>
  @foreach(\App\Models\SolicitudPaso::$estatusLabels as $key => $label)
  <a href="{{ route('ADM.SolicitudesPaso.index', ['estatus' => $key]) }}"
     class="btn btn-sm {{ $estatusActual === $key ? 'btn-primary-mk' : 'btn-outline-mk' }}">{{ $label }}</a>
  @endforeach
</div>

<div class="content-card">
  <div class="table-responsive">
    <table class="table table-hover mb-0" style="font-size:13px;">
      <thead style="background:var(--mk-bg);">
        <tr>
          <th style="padding:10px 16px; font-weight:700; font-size:11px; text-transform:uppercase; letter-spacing:.4px; color:var(--mk-text-secondary);">#</th>
          <th style="padding:10px 16px; font-weight:700; font-size:11px; text-transform:uppercase; letter-spacing:.4px; color:var(--mk-text-secondary);">Tipo de material</th>
          <th style="padding:10px 16px; font-weight:700; font-size:11px; text-transform:uppercase; letter-spacing:.4px; color:var(--mk-text-secondary);">Área destino</th>
          <th style="padding:10px 16px; font-weight:700; font-size:11px; text-transform:uppercase; letter-spacing:.4px; color:var(--mk-text-secondary);">Solicitante</th>
          <th style="padding:10px 16px; font-weight:700; font-size:11px; text-transform:uppercase; letter-spacing:.4px; color:var(--mk-text-secondary);">Estatus</th>
          <th style="padding:10px 16px; font-weight:700; font-size:11px; text-transform:uppercase; letter-spacing:.4px; color:var(--mk-text-secondary);">Fecha</th>
          <th style="padding:10px 16px;"></th>
        </tr>
      </thead>
      <tbody>
        @forelse($solicitudes as $s)
        @php
          $badgeColor = match($s->estatus) {
            'pendiente'           => 'background:#FEF3C7; color:#92400E;',
            'firmado_materiales'  => 'background:#DBEAFE; color:#1D4ED8;',
            'autorizado'          => 'background:#D1FAE5; color:#065F46;',
            'rechazado'           => 'background:#FEE2E2; color:#991B1B;',
            default               => '',
          };
        @endphp
        <tr>
          <td style="padding:10px 16px; vertical-align:middle; color:var(--mk-text-secondary);">#{{ $s->id }}</td>
          <td style="padding:10px 16px; vertical-align:middle; font-weight:600;">
            {{ \App\Models\SolicitudPaso::$tiposMaterial[$s->tipo_material] ?? $s->tipo_material }}
          </td>
          <td style="padding:10px 16px; vertical-align:middle;">{{ $s->area_destino }}</td>
          <td style="padding:10px 16px; vertical-align:middle;">{{ $s->solicitante?->name ?? '—' }}</td>
          <td style="padding:10px 16px; vertical-align:middle;">
            <span class="badge" style="{{ $badgeColor }} font-size:11px; font-weight:700; border-radius:20px; padding:3px 10px;">
              {{ \App\Models\SolicitudPaso::$estatusLabels[$s->estatus] ?? $s->estatus }}
            </span>
          </td>
          <td style="padding:10px 16px; vertical-align:middle; white-space:nowrap; color:var(--mk-text-secondary);">
            {{ $s->created_at->format('d/m/Y') }}
          </td>
          <td style="padding:10px 16px; vertical-align:middle; text-align:right;">
            <a href="{{ route('ADM.SolicitudesPaso.show', $s->id) }}"
               class="btn btn-sm btn-outline-mk" style="font-size:12px;">Ver</a>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="7" class="text-center py-5" style="color:var(--mk-text-secondary);">
            <i class="fas fa-file-signature fa-2x mb-2 d-block" style="opacity:.2;"></i>
            Sin solicitudes de paso registradas.
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($solicitudes->hasPages())
  <div class="card-body border-top">{{ $solicitudes->links() }}</div>
  @endif
</div>

@endsection
