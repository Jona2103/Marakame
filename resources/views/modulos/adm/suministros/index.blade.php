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
    @canWrite
    <a href="{{ route('ADM.Suministros.create') }}" class="btn btn-primary-mk btn-sm">
      <i class="fas fa-plus me-1"></i>Nuevo Artículo
    </a>
    @endcanWrite
  </div>
</div>

@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

{{-- Filtros --}}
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
        <a href="{{ route('ADM.Suministros.index') }}" class="btn btn-outline-secondary btn-sm">Limpiar</a>
        <a href="{{ route('ADM.Suministros.index', array_merge(request()->query(), ['inactivos' => 1])) }}"
           class="btn btn-outline-secondary btn-sm {{ request('inactivos') ? 'active' : '' }}">
          Ver inactivos
        </a>
      </div>
    </form>
  </div>
</div>

{{-- Tabla agrupada por categoría --}}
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
          <th class="text-end" style="width:110px;">Precio Ref.</th>
          <th style="width:70px;">Estado</th>
          <th style="width:80px;text-align:center;">Acciones</th>
        </tr>
      </thead>
      <tbody>
        @forelse($suministros as $s)
          @if($s->categoria !== $categoriaActual)
            @php $categoriaActual = $s->categoria @endphp
            <tr style="background:var(--mk-bg);">
              <td colspan="7" style="font-size:11px;font-weight:700;letter-spacing:.5px;color:var(--mk-text-secondary);padding:6px 12px;">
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
            <td class="text-end"
                x-data="{ open: false }"
                style="min-width:140px;">
              {{-- Precio visible --}}
              <span x-show="!open" @click="open=true"
                    title="Clic para editar precio"
                    style="cursor:pointer;">
                @if($sinPrecio)
                  <span class="badge bg-warning text-dark">Sin precio</span>
                @else
                  ${{ number_format((float)$s->precio_referencia, 2) }}
                @endif
              </span>
              {{-- Inline edit --}}
              <form x-show="open" x-cloak
                    method="POST"
                    action="{{ route('ADM.Suministros.updatePrecio', $s) }}"
                    class="d-flex gap-1 justify-content-end align-items-center">
                @csrf @method('PATCH')
                <div class="input-group input-group-sm" style="width:120px;">
                  <span class="input-group-text">$</span>
                  <input type="number" name="precio_referencia"
                         class="form-control form-control-sm"
                         step="0.01" min="0"
                         value="{{ number_format((float)$s->precio_referencia, 2, '.', '') }}"
                         required x-ref="inp"
                         @keydown.escape="open=false">
                </div>
                <button type="submit" class="btn btn-success btn-sm px-2" title="Guardar">
                  <i class="fas fa-check"></i>
                </button>
                <button type="button" class="btn btn-outline-secondary btn-sm px-2"
                        title="Cancelar" @click="open=false">
                  <i class="fas fa-times"></i>
                </button>
              </form>
            </td>
            <td>
              <span class="badge bg-{{ $s->activo ? 'success' : 'secondary' }}">
                {{ $s->activo ? 'Activo' : 'Inactivo' }}
              </span>
            </td>
            <td>
              <div class="act-row">
                @canWrite
                <a href="{{ route('ADM.Suministros.edit', $s) }}" class="act-btn ab-edit" title="Editar">
                  <i class="fas fa-pen"></i>
                </a>
                <form method="POST" action="{{ route('ADM.Suministros.toggleActivo', $s) }}" style="display:contents;">
                  @csrf @method('PATCH')
                  <button type="submit" class="act-btn" title="{{ $s->activo ? 'Desactivar' : 'Activar' }}" style="background:transparent;">
                    <i class="fas fa-{{ $s->activo ? 'eye-slash' : 'eye' }}"></i>
                  </button>
                </form>
                @endcanWrite
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="7" class="text-center py-4 text-muted">Sin artículos en el catálogo.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="card-footer">{{ $suministros->links() }}</div>
</div>
@endsection

@push('styles')
<style>
  [x-cloak] { display: none !important; }
  .fila-sin-precio { background: #fffbeb !important; }
  .fila-sin-precio:hover { background: #fef3c7 !important; }
  .act-row { display: flex; gap: 4px; opacity: .45; transition: opacity .15s; justify-content: center; }
  tr:hover .act-row { opacity: 1; }
  .act-btn {
    width: 30px; height: 30px; border-radius: 8px; background: transparent;
    border: 1px solid #E2E2E2; display: inline-flex; align-items: center;
    justify-content: center; color: var(--mk-text-secondary); cursor: pointer;
    transition: all .15s; text-decoration: none; font-size: 12px; flex-shrink: 0;
  }
  .act-btn:hover         { border-color: var(--mk-primary); color: var(--mk-primary); background: rgba(139,26,43,.05); }
  .act-btn.ab-edit:hover { border-color: #6c757d; color: #6c757d; background: rgba(108,117,125,.06); }
</style>
@endpush
