@extends('layouts.clinical')
@section('title', 'Bitácora Médica')
@section('page-title', 'Bitácora Médica')

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
    <div>
      <h1>Bitácora Médica</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item active">Bitácora Médica</li>
        </ol>
      </nav>
    </div>
    @canWrite('medical')
    <a href="{{ route('MED.BitacoraMedica.create') }}" class="btn btn-primary-mk">
      <i class="fas fa-plus me-2"></i>Nueva nota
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

{{-- Filtros --}}
<form method="GET" class="content-card mb-3">
  <div class="card-body">
    <div class="row g-2 align-items-end">
      <div class="col-md-5">
        <label class="form-label fw-semibold" style="font-size:12px;">Paciente</label>
        <select name="patient_id" class="form-select" style="font-size:13px;">
          <option value="">Todos los pacientes</option>
          @foreach($pacientes as $p)
            <option value="{{ $p->id }}" {{ request('patient_id') == $p->id ? 'selected' : '' }}>
              {{ $p->full_name }}
            </option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label fw-semibold" style="font-size:12px;">Tipo</label>
        <select name="tipo" class="form-select" style="font-size:13px;">
          <option value="">Todos los tipos</option>
          @foreach(\App\Models\BitacoraMedica::$tipos as $key => $label)
            <option value="{{ $key }}" {{ request('tipo') === $key ? 'selected' : '' }}>{{ $label }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2">
        <button type="submit" class="btn btn-outline-mk w-100">Filtrar</button>
      </div>
      @if(request()->hasAny(['patient_id', 'tipo']))
      <div class="col-md-2">
        <a href="{{ route('MED.BitacoraMedica.index') }}" class="btn btn-outline-secondary w-100">Limpiar</a>
      </div>
      @endif
    </div>
  </div>
</form>

<div class="content-card">
  <div class="table-responsive">
    <table class="table table-hover mb-0" style="font-size:13px;">
      <thead style="background:var(--mk-bg);">
        <tr>
          <th style="padding:10px 16px; font-weight:700; font-size:11px; text-transform:uppercase; letter-spacing:.4px; color:var(--mk-text-secondary);">Fecha / Hora</th>
          <th style="padding:10px 16px; font-weight:700; font-size:11px; text-transform:uppercase; letter-spacing:.4px; color:var(--mk-text-secondary);">Paciente</th>
          <th style="padding:10px 16px; font-weight:700; font-size:11px; text-transform:uppercase; letter-spacing:.4px; color:var(--mk-text-secondary);">Tipo</th>
          <th style="padding:10px 16px; font-weight:700; font-size:11px; text-transform:uppercase; letter-spacing:.4px; color:var(--mk-text-secondary);">Descripción</th>
          <th style="padding:10px 16px; font-weight:700; font-size:11px; text-transform:uppercase; letter-spacing:.4px; color:var(--mk-text-secondary);">Médico</th>
          <th style="padding:10px 16px;"></th>
        </tr>
      </thead>
      <tbody>
        @forelse($bitacoras as $b)
        <tr>
          <td style="padding:10px 16px; vertical-align:middle; white-space:nowrap;">
            {{ $b->fecha->format('d/m/Y') }}<br>
            <small style="color:var(--mk-text-secondary);">{{ substr($b->hora, 0, 5) }}</small>
          </td>
          <td style="padding:10px 16px; vertical-align:middle; font-weight:600;">
            {{ $b->patient?->full_name ?? '—' }}
          </td>
          <td style="padding:10px 16px; vertical-align:middle;">
            <span class="badge" style="background:rgba(139,26,43,.1); color:var(--mk-primary); font-size:11px; font-weight:700;">
              {{ \App\Models\BitacoraMedica::$tipos[$b->tipo] ?? $b->tipo }}
            </span>
          </td>
          <td style="padding:10px 16px; vertical-align:middle; color:var(--mk-text-secondary);">
            {{ Str::limit($b->descripcion, 80) }}
          </td>
          <td style="padding:10px 16px; vertical-align:middle;">
            {{ $b->firmado_por ?? '—' }}
          </td>
          <td style="padding:10px 16px; vertical-align:middle; text-align:right;">
            <a href="{{ route('MED.BitacoraMedica.show', $b->id) }}"
               class="btn btn-sm btn-outline-mk" style="font-size:12px;">Ver</a>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="6" class="text-center py-5" style="color:var(--mk-text-secondary);">
            <i class="fas fa-book-medical fa-2x mb-2 d-block" style="opacity:.2;"></i>
            Sin notas de bitácora registradas.
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($bitacoras->hasPages())
  <div class="card-body border-top">{{ $bitacoras->links() }}</div>
  @endif
</div>

@endsection
