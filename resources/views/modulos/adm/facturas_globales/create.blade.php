@extends('layouts.clinical')
@section('title', 'Generar Factura Global')
@section('page-title', 'Generar Factura Global Mensual')

@section('content')
<div class="page-header">
  <div>
    <h1>Generar Factura Global</h1>
    <nav aria-label="breadcrumb"><ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('ADM.FacturasGlobales.index') }}">Facturas Globales</a></li>
      <li class="breadcrumb-item active">Generar</li>
    </ol></nav>
  </div>
</div>

@if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

<form method="POST" action="{{ route('ADM.FacturasGlobales.store') }}" class="mk-form">
  @csrf
  <div class="row g-3">
    <div class="col-lg-7">
      <div class="content-card">
        <div class="card-header-custom"><h5><i class="fas fa-calendar-alt me-2 text-muted"></i>Período a Facturar</h5></div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Mes *</label>
              <select name="mes_cubierto" class="form-select" required>
                @foreach(['1'=>'Enero','2'=>'Febrero','3'=>'Marzo','4'=>'Abril','5'=>'Mayo','6'=>'Junio','7'=>'Julio','8'=>'Agosto','9'=>'Septiembre','10'=>'Octubre','11'=>'Noviembre','12'=>'Diciembre'] as $m=>$nm)
                  <option value="{{ $m }}" {{ old('mes_cubierto', $mes) == $m ? 'selected' : '' }}>{{ $nm }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Año *</label>
              <select name="anio_cubierto" class="form-select" required>
                @for($y = now()->year; $y >= 2024; $y--)
                  <option value="{{ $y }}" {{ old('anio_cubierto', $anio) == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">ID Recibo Inicial *</label>
              <input type="number" name="recibo_inicio_id" class="form-control @error('recibo_inicio_id') is-invalid @enderror" value="{{ old('recibo_inicio_id') }}" min="1" required>
              @error('recibo_inicio_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">ID Recibo Final *</label>
              <input type="number" name="recibo_fin_id" class="form-control" value="{{ old('recibo_fin_id') }}" min="1" required>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-5">
      <div class="content-card">
        <div class="card-body">
          <p class="text-muted small">La factura global agrupa todos los recibos <strong>pagados</strong> en el rango indicado.</p>
          <p class="text-muted small">El folio se genera automáticamente: <strong>FG-{AÑO}-{MES}-###</strong></p>
          <hr>
          <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary-mk btn-lg"><i class="fas fa-file-invoice me-2"></i>Generar Factura</button>
            <a href="{{ route('ADM.FacturasGlobales.index') }}" class="btn btn-outline-secondary">Cancelar</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</form>
@endsection
