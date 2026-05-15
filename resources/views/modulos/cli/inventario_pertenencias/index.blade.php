@extends('layouts.clinical')
@section('title', 'Inventario de Pertenencias')
@section('page-title', 'Inventario de Pertenencias')

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
    <div>
      <h1>Inventario de Pertenencias</h1>
      <p class="mb-0" style="color:var(--mk-text-secondary);font-size:14px;margin-top:2px;">
        Registro de pertenencias de pacientes al ingreso · Departamento Clínico
      </p>
    </div>
    @canWrite
    <a href="{{ route('CLI.InventarioPertenencias.create') }}" class="btn btn-primary-mk">
      <i class="fas fa-plus me-2"></i>Nuevo Inventario
    </a>
    @endcanWrite
  </div>
</div>

@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif

<div class="content-card animate-in">
  <div class="card-header-custom">
    <h5 class="mb-0"><i class="fas fa-box-open me-2" style="color:var(--mk-primary);"></i>Registros</h5>
  </div>
  <div class="card-body p-0">
    @if($inventarios->isEmpty())
      <div class="text-center py-5" style="color:var(--mk-text-secondary);">
        <i class="fas fa-box-open fa-3x mb-3" style="opacity:.3;"></i>
        <p class="mb-0">No hay inventarios registrados aún.</p>
      </div>
    @else
      <div class="table-responsive">
        <table class="table table-hover mb-0" style="font-size:13px;">
          <thead style="background:var(--mk-bg);font-size:11px;text-transform:uppercase;letter-spacing:.5px;">
            <tr>
              <th class="ps-4">Paciente</th>
              <th>Fecha</th>
              <th>Terapeuta de Campo</th>
              <th class="text-end pe-4">Acciones</th>
            </tr>
          </thead>
          <tbody>
            @foreach($inventarios as $inv)
            <tr>
              <td class="ps-4 fw-semibold">{{ $inv->paciente_nombre ?? '—' }}</td>
              <td>{{ \Carbon\Carbon::parse($inv->fecha)->format('d/m/Y') }}</td>
              <td>{{ $inv->terapeuta_nombre ?? '—' }}</td>
              <td class="text-end pe-4">
                <a href="{{ route('CLI.InventarioPertenencias.show', $inv->id) }}"
                   class="btn btn-outline-mk btn-sm">
                  <i class="fas fa-eye me-1"></i>Ver
                </a>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <div class="px-4 py-3">
        {{ $inventarios->links() }}
      </div>
    @endif
  </div>
</div>

@endsection
