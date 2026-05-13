@extends('layouts.clinical')
@section('title', 'Solicitud')
@section('page-title', 'Detalle de Solicitud')
@section('content')
<div class="content-card animate-in">
  <div class="card-body text-center py-5">
    <i class="fas fa-tools d-block mb-3" style="font-size:48px;color:var(--mk-accent);opacity:.5;"></i>
    <h5 class="fw-bold" style="color:var(--mk-text);">Módulo en construcción</h5>
    <p style="color:var(--mk-text-secondary);font-size:13px;">Las solicitudes del terapeuta estarán disponibles próximamente.</p>
    <a href="{{ route('CLI.TerRequisiciones.index') }}" class="btn btn-primary-mk mt-2">
      <i class="fas fa-arrow-left me-2"></i>Volver a mis solicitudes
    </a>
  </div>
</div>
@endsection
