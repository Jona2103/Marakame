@extends('layouts.clinical')
@section('title', 'Notas de Evolución')
@section('page-title', 'Notas de Evolución')

@section('content')
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Notas de Evolución</h1>
      <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li><li class="breadcrumb-item active">Notas</li></ol></nav>
    </div>
    <a href="{{ route('CLI.Notas.create') }}" class="btn btn-primary-mk"><i class="fas fa-plus me-2"></i>Nueva Nota</a>
  </div>
</div>

<div class="content-card mb-3">
  <div class="card-body py-3">
    <form method="GET" class="row g-2 align-items-end">
      <div class="col-md-3">
        <select name="note_type" class="form-select">
          <option value="">Todos los tipos</option>
          <option value="psychiatric" {{ request('note_type') === 'psychiatric' ? 'selected' : '' }}>Psiquiátrica</option>
          <option value="psychological" {{ request('note_type') === 'psychological' ? 'selected' : '' }}>Psicológica</option>
          <option value="nursing" {{ request('note_type') === 'nursing' ? 'selected' : '' }}>Enfermería</option>
          <option value="nutritional" {{ request('note_type') === 'nutritional' ? 'selected' : '' }}>Nutricional</option>
          <option value="social_work" {{ request('note_type') === 'social_work' ? 'selected' : '' }}>Trabajo Social</option>
        </select>
      </div>
      <div class="col-md-2">
        <div class="form-check mt-2">
          <input class="form-check-input" type="checkbox" name="unsigned" value="1" id="unsignedCheck" {{ request('unsigned') ? 'checked' : '' }}>
          <label class="form-check-label" for="unsignedCheck" style="font-size:13px;">Solo sin firmar</label>
        </div>
      </div>
      <div class="col-md-2"><button type="submit" class="btn btn-outline-mk w-100">Filtrar</button></div>
    </form>
  </div>
</div>

<div class="content-card">
  <div class="card-body p-0">
    <div class="table-container">
      <table class="table mk-table mb-0">
        <thead><tr><th>Fecha</th><th>Paciente</th><th>Tipo</th><th>Autor</th><th>S (Subjetivo)</th><th>Firmada</th><th class="text-end">Acciones</th></tr></thead>
        <tbody>
          @forelse($notes as $note)
          <tr>
            <td>{{ $note->note_date->format('d/m/Y H:i') }}</td>
            <td>@if($note->patient)<a href="{{ route('ADS.Pacientes.show', $note->patient) }}" style="color:var(--mk-primary);text-decoration:none;">{{ $note->patient->full_name }}</a>@else<span class="text-muted">—</span>@endif</td>
            <td>{{ ucfirst(str_replace('_',' ',$note->note_type)) }}</td>
            <td>{{ $note->author->name }}</td>
            <td style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $note->subjective ?? '—' }}</td>
            <td>
              @if($note->is_signed)
                <span class="badge badge-status badge-active"><i class="fas fa-lock me-1"></i>Sí</span>
              @else
                <span class="badge badge-status badge-pending">No</span>
              @endif
            </td>
            <td class="text-end">
              <a href="{{ route('CLI.Notas.show', $note) }}" class="btn btn-sm btn-outline-mk"><i class="fas fa-eye"></i></a>
              @if(!$note->is_signed)
                <a href="{{ route('CLI.Notas.edit', $note) }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-pen"></i></a>
              @endif
            </td>
          </tr>
          @empty
          <tr><td colspan="7" class="text-center py-4 text-muted">Sin notas de evolución.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
<div class="d-flex justify-content-center mt-4">{{ $notes->withQueryString()->links() }}</div>
@endsection
