@extends('layouts.clinical')
@section('title', 'Catálogo de Suministros')
@section('page-title', 'Catálogo de Suministros')

@section('content')
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1>Catálogo de Suministros</h1>
      <nav aria-label="breadcrumb"><ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
        <li class="breadcrumb-item active">Suministros</li>
      </ol></nav>
    </div>
  </div>
</div>

<div class="content-card mb-3">
  <div class="card-body">
    <form method="GET" class="row g-2 align-items-end">
      <div class="col-md-4">
        <label class="form-label small">Buscar</label>
        <input type="text" name="buscar" class="form-control form-control-sm"
               value="{{ request('buscar') }}" placeholder="Nombre o clave...">
      </div>
      <div class="col-md-3">
        <label class="form-label small">Categoría</label>
        <select name="categoria" class="form-select form-select-sm">
          <option value="">Todas</option>
          @foreach($categorias as $cat)
            <option value="{{ $cat }}" {{ request('categoria') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-auto">
        <button type="submit" class="btn btn-outline-mk btn-sm">Filtrar</button>
        <a href="{{ route('DIR.Suministros.index') }}" class="btn btn-outline-secondary btn-sm">Limpiar</a>
        <a href="{{ route('DIR.Suministros.index', array_merge(request()->query(), ['inactivos' => 1])) }}"
           class="btn btn-outline-secondary btn-sm {{ request('inactivos') ? 'active' : '' }}">
          Ver inactivos
        </a>
      </div>
    </form>
  </div>
</div>

@php $categoriaActual = null; @endphp
<div class="content-card">
  <div class="card-body p-0">
    <table class="table mk-table mb-0">
      <thead>
        <tr>
          <th style="width:120px;">Clave</th>
          <th>Nombre</th>
          <th style="width:130px;">Categoría</th>
          <th style="width:80px;">Unidad</th>
          <th class="text-end" style="width:130px;">Precio Ref.</th>
          <th style="width:70px;">Estado</th>
        </tr>
      </thead>
      <tbody>
        @forelse($suministros as $s)
          @if($s->categoria !== $categoriaActual)
            @php $categoriaActual = $s->categoria @endphp
            <tr style="background:var(--mk-bg);">
              <td colspan="6" style="font-size:11px;font-weight:700;letter-spacing:.5px;color:var(--mk-text-secondary);padding:6px 12px;">
                {{ strtoupper($s->categoria) }}
              </td>
            </tr>
          @endif
          @php $sinPrecio = !$s->precio_referencia || (float)$s->precio_referencia == 0; @endphp
          <tr class="{{ !$s->activo ? 'text-muted' : '' }} {{ $sinPrecio && $s->activo ? 'fila-sin-precio' : '' }}">
            <td><code style="font-size:11px;">{{ $s->clave }}</code></td>
            <td>
              {{ $s->nombre }}
              @if($s->descripcion)
                <div class="text-muted" style="font-size:11px;">{{ Str::limit($s->descripcion, 60) }}</div>
              @endif
            </td>
            <td>{{ $s->categoria }}</td>
            <td>{{ $s->unidad }}</td>
            <td class="text-end">
              @if($sinPrecio)
                <span class="badge bg-warning text-dark">Sin precio</span>
              @else
                ${{ number_format((float)$s->precio_referencia, 2) }}
              @endif
            </td>
            <td>
              <span class="badge bg-{{ $s->activo ? 'success' : 'secondary' }}">
                {{ $s->activo ? 'Activo' : 'Inactivo' }}
              </span>
            </td>
          </tr>
        @empty
          <tr><td colspan="6" class="text-center py-4 text-muted">Sin artículos en el catálogo.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="card-footer">{{ $suministros->links() }}</div>
</div>
@endsection

@push('styles')
<style>
  .fila-sin-precio { background: #fffbeb !important; }
  .fila-sin-precio:hover { background: #fef3c7 !important; }
</style>
@endpush
