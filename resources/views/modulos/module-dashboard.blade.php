@extends('layouts.clinical')

@section('title', $title)
@section('page-title', $title)

@section('content')
<div class="page-header">
  <h1>{{ $title }}</h1>
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
      <li class="breadcrumb-item active">{{ $module }}</li>
    </ol>
  </nav>
</div>

<div class="content-card mb-4">
  <div class="card-body p-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
      <div>
        <div class="text-muted small mb-1">Módulo {{ $module }}</div>
        <h5 class="mb-2">Panel de {{ $title }}</h5>
        <p class="text-muted mb-0">{{ $description }}</p>
      </div>
    </div>
  </div>
</div>

<div class="row g-3">
  @foreach($links as $link)
    <div class="col-md-6 col-xl-4">
      <a href="{{ route($link['route']) }}" class="text-decoration-none">
        <div class="content-card h-100">
          <div class="card-body d-flex align-items-center gap-3">
            <div class="kpi-icon icon-primary">
              <i class="fas {{ $link['icon'] }}"></i>
            </div>
            <div>
              <div class="fw-bold" style="color:var(--mk-text);">{{ $link['label'] }}</div>
              <div class="text-muted small">Entrar a esta sección</div>
            </div>
          </div>
        </div>
      </a>
    </div>
  @endforeach
</div>
@endsection
