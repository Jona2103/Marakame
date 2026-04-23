@extends('layouts.clinical')
@section('title', 'Admisiones')
@section('page-title', 'Ingresos y Egresos')

@section('content')
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Ingresos y Egresos</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
          <li class="breadcrumb-item active">Admisiones</li>
        </ol>
      </nav>
    </div>
    <a href="{{ route('ADS.Admisiones.create') }}" class="btn btn-primary-mk">
      <i class="fas fa-plus me-2"></i>Nuevo Ingreso
    </a>
  </div>
</div>

{{-- El mensaje de éxito ya lo muestra el layout (clinical.blade.php) --}}

@if($errors->any())
<div class="alert alert-danger mb-3">
  <ul class="mb-0">
    @foreach($errors->all() as $error)
      <li>{{ $error }}</li>
    @endforeach
  </ul>
</div>
@endif

<div class="content-card mb-3">
  <div class="card-body py-3">
    <form method="GET" class="row g-2 align-items-end">
      <div class="col-md-3">
        <select name="status" class="form-select">
          <option value="">Todos los estados</option>
          <option value="activo" {{ request('status') === 'activo' ? 'selected' : '' }}>Activo</option>
          <option value="cerrado" {{ request('status') === 'cerrado' ? 'selected' : '' }}>Cerrado</option>
        </select>
      </div>
      <div class="col-md-2">
        <button type="submit" class="btn btn-outline-mk w-100">Filtrar</button>
      </div>
    </form>
  </div>
</div>

<div class="content-card">
  <div class="card-body p-0">
    <div class="table-container">
      <table class="table mk-table mb-0">
        <thead>
          <tr>
            <th>Folio</th>
            <th>Solicitante</th>
            <th>Paciente (Aspirante)</th>
            <th>Fecha</th>
            <th>Atendió</th>
            <th>Status</th>
            <th class="text-end">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @forelse($llamadas as $llamada)
          <tr>
            <td>
              <strong style="color:var(--mk-primary);">{{ $llamada->folio }}</strong>
            </td>
            <td>{{ $llamada->solicitante_nombre ?? '—' }}</td>
            <td>{{ $llamada->aspirante_nombre ?? '—' }}</td>
            <td>{{ $llamada->fecha ? \Carbon\Carbon::parse($llamada->fecha)->format('d/m/Y') : '—' }}</td>
            <td>{{ $llamada->quien_atendio ?? '—' }}</td>
            <td>
              <span class="badge"
                style="background:{{ $llamada->status ? 'rgba(123,28,46,0.1)' : 'rgba(40,167,69,0.1)' }};
                       color:{{ $llamada->status ? 'var(--mk-primary)' : '#155724' }};
                       padding:3px 10px;border-radius:12px;font-size:11px;">
                {{ $llamada->status ?: 'Activo' }}
              </span>
            </td>
            <td class="text-end">
              <div class="d-flex gap-1 justify-content-end flex-wrap">
                {{-- Ver --}}
                <a href="{{ route('ADS.Admisiones.show', $llamada->id_llamada) }}"
                   class="btn btn-sm btn-outline-mk"
                   title="Ver detalle">
                  <i class="fas fa-eye"></i>
                </a>

                {{-- Editar llamada --}}
                <a href="{{ route('ADS.Admisiones.editLlamada', $llamada->id_llamada) }}"
                   class="btn btn-sm"
                   style="background:#6c757d;color:#fff;font-size:11px;"
                   title="Editar registro de llamada">
                  <i class="fas fa-edit"></i> Editar
                </a>

                {{-- Socioeconómico: crear o editar --}}
                @if(isset($idsConSocio[$llamada->id_llamada]))
                  <a href="{{ route('ADS.Admisiones.socioeconomico.editar', $llamada->id_llamada) }}"
                     class="btn btn-sm"
                     style="background:#0d6efd;color:#fff;font-size:11px;"
                     title="Editar estudio socioeconómico">
                    Editar Socioec.
                  </a>
                @else
                  <a href="{{ route('ADS.Admisiones.socioeconomico.crear', $llamada->id_llamada) }}"
                     class="btn btn-sm"
                     style="background:#0d6efd;color:#fff;font-size:11px;"
                     title="Nuevo estudio socioeconómico">
                    Socioeconómico
                  </a>
                @endif

                {{-- PDF Llamada --}}
                <a href="{{ route('ADS.Admisiones.pdf.llamada', $llamada->id_llamada) }}"
                   class="btn btn-sm"
                   style="background:#dc3545;color:#fff;font-size:11px;"
                   target="_blank"
                   title="Descargar PDF de la llamada">
                  PDF Llamada
                </a>

                {{-- PDF Socioeconómico --}}
                @if(isset($idsConSocio[$llamada->id_llamada]))
                  <a href="{{ route('ADS.Admisiones.pdf.socioeconomico', $llamada->id_llamada) }}"
                     class="btn btn-sm"
                     style="background:#198754;color:#fff;font-size:11px;"
                     target="_blank"
                     title="Descargar PDF socioeconómico">
                    PDF Socioec.
                  </a>
                @else
                  <button type="button" class="btn btn-sm"
                    style="background:#e0e0e0;color:#999;font-size:11px;cursor:not-allowed;"
                    disabled title="No hay estudio socioeconómico guardado">
                    PDF Socioec.
                  </button>
                @endif
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="7" class="text-center py-4 text-muted">Sin registros de llamadas.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

@if($llamadas->hasPages())
<div class="d-flex justify-content-center mt-4">
  {{ $llamadas->withQueryString()->links() }}
</div>
@endif

@endsection
