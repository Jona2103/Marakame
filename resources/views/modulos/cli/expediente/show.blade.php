@extends('layouts.clinical')
@section('title', 'Expediente — ' . $expediente->nombre)
@section('page-title', 'Expediente Clínico')

@push('styles')
<style>
  /* ── Header del paciente ──────────────────────────── */
  .patient-header {
    background: var(--mk-primary);
    border-radius: 16px;
    padding: 28px 32px;
    color: #fff;
    margin-bottom: 24px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.15);
  }
  .patient-avatar-lg {
    width: 72px; height: 72px; border-radius: 50%;
    background: rgba(255,255,255,0.18);
    color: #fff;
    display: flex; align-items: center; justify-content: center;
    font-size: 24px; font-weight: 700; flex-shrink: 0;
    border: 2px solid rgba(255,255,255,0.3);
  }
  .patient-name { font-size: 28px; font-weight: 700; line-height: 1.2; margin-bottom: 6px; }
  .id-badge {
    display: inline-block;
    background: rgba(255,255,255,0.2);
    border: 1px solid rgba(255,255,255,0.35);
    color: #fff;
    font-size: 11px; font-weight: 700; letter-spacing: 0.6px;
    padding: 4px 12px; border-radius: 20px;
    backdrop-filter: blur(4px);
  }
  .patient-meta-item { text-align: center; }
  .patient-meta-label {
    font-size: 10px; font-weight: 700; letter-spacing: 0.8px;
    opacity: 0.7; text-transform: uppercase; display: block; margin-bottom: 4px;
  }
  .patient-meta-value { font-size: 15px; font-weight: 600; }
  .meta-divider { width: 1px; background: rgba(255,255,255,0.25); height: 36px; }
  .estado-badge {
    display: inline-block;
    padding: 4px 14px; border-radius: 20px;
    font-size: 12px; font-weight: 600;
    background: rgba(255,255,255,0.18);
    border: 1px solid rgba(255,255,255,0.3);
  }
  .estado-alerta { background: rgba(220,53,69,0.3); border-color: rgba(220,53,69,0.5); }

  /* ── Diagnóstico cards ────────────────────────────── */
  .dx-card {
    border: 1px solid #EEE;
    border-radius: 12px;
    padding: 16px 18px;
    position: relative;
    overflow: hidden;
    flex: 1;
    min-width: 0;
  }
  .dx-card::before {
    content: '';
    position: absolute; left: 0; top: 0; bottom: 0;
    width: 4px;
    background: var(--mk-primary);
    border-radius: 4px 0 0 4px;
  }
  .dx-card.secondary::before { background: var(--mk-accent); }
  .dx-card-title { font-weight: 700; font-size: 14px; color: var(--mk-text); margin-bottom: 4px; }
  .dx-card-sub { font-size: 12px; color: var(--mk-text-secondary); margin-bottom: 10px; line-height: 1.5; }
  .dx-cie { font-size: 11px; font-weight: 600; letter-spacing: 0.5px; padding: 3px 10px; border-radius: 10px; }
  .dx-cie-primary { background: rgba(var(--mk-primary-rgb), 0.1); color: var(--mk-primary); }
  .dx-cie-secondary { background: rgba(var(--mk-accent-rgb, 180,120,60), 0.12); color: var(--mk-accent); }

  /* ── Medicación table ─────────────────────────────── */
  .med-table td { font-size: 13px; vertical-align: middle; padding: 10px 14px; }
  .med-name { font-weight: 600; font-size: 13px; }
  .med-type { font-size: 11px; color: var(--mk-text-secondary); }
  .badge-activo { background: rgba(25,135,84,0.12); color: #198754; font-size: 11px; font-weight: 600; padding: 3px 10px; border-radius: 10px; }
  .badge-prn    { background: rgba(var(--mk-accent-rgb,180,120,60),0.12); color: var(--mk-accent); font-size: 11px; font-weight: 600; padding: 3px 10px; border-radius: 10px; }

  /* ── Acciones Rápidas ─────────────────────────────── */
  .accion-btn {
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    gap: 8px; padding: 16px 10px;
    background: var(--mk-primary);
    border: none; border-radius: 12px;
    color: #fff; font-size: 11px; font-weight: 700;
    letter-spacing: 0.4px; text-transform: uppercase;
    cursor: pointer; transition: var(--mk-transition);
    text-decoration: none; width: 100%;
  }
  .accion-btn:hover { opacity: 0.85; color: #fff; transform: translateY(-1px); }
  .accion-btn i { font-size: 18px; }

  /* ── Evolución timeline ───────────────────────────── */
  .evo-item { position: relative; padding-left: 28px; padding-bottom: 20px; }
  .evo-item:last-child { padding-bottom: 0; }
  .evo-item::before {
    content: '';
    position: absolute; left: 7px; top: 20px; bottom: 0;
    width: 2px; background: #EEE;
  }
  .evo-item:last-child::before { display: none; }
  .evo-dot {
    position: absolute; left: 0; top: 4px;
    width: 16px; height: 16px; border-radius: 50%;
    background: var(--mk-primary);
    border: 2px solid #fff;
    box-shadow: 0 0 0 2px rgba(var(--mk-primary-rgb), 0.25);
    display: flex; align-items: center; justify-content: center;
  }
  .evo-dot i { font-size: 7px; color: #fff; }
  .evo-date { font-size: 10px; font-weight: 700; letter-spacing: 0.4px; color: var(--mk-text-secondary); text-transform: uppercase; }
  .evo-title { font-size: 13px; font-weight: 600; color: var(--mk-text); margin: 2px 0; }
  .evo-desc { font-size: 12px; color: var(--mk-text-secondary); line-height: 1.4; }

  /* ── Empty states ─────────────────────────────────── */
  .empty-state-sm {
    text-align: center; padding: 28px 16px;
    color: var(--mk-text-secondary); font-size: 13px;
  }
  .empty-state-sm i { font-size: 28px; color: #DEE2E6; display: block; margin-bottom: 10px; }
</style>
@endpush

@section('content')

@php
  $iniciales = implode('', array_map(
    fn($w) => mb_strtoupper(mb_substr($w, 0, 1)),
    array_slice(preg_split('/\s+/', trim($expediente->nombre)), 0, 2)
  ));
  $clave = 'EXP-' . strtoupper(substr($expediente->id_paciente, 0, 8));
  $fechaIngreso = $expediente->fecha_de_ingreso
    ? \Carbon\Carbon::parse($expediente->fecha_de_ingreso)->format('d M Y')
    : ($expediente->FECHA_APERTURA ? \Carbon\Carbon::parse($expediente->FECHA_APERTURA)->format('d M Y') : '—');
  $estadoMap = ['en_espera' => 'En Evaluación', 'en_sesion' => 'En Tratamiento', 'completado' => 'Alta Completada'];
  $estadoLabel = $estadoMap[$expediente->STATUS_ATENCION] ?? $expediente->STATUS_ATENCION;
@endphp

{{-- ── Breadcrumb ── --}}
<div class="page-header" style="padding-bottom: 0;">
  <nav style="font-size:12px;color:var(--mk-text-secondary);">
    <a href="{{ route('CLI.dashboard') }}" style="color:var(--mk-text-secondary);text-decoration:none;">Dashboard</a>
    <span class="mx-2">›</span>
    <a href="{{ route('CLI.Expedientes.index') }}" style="color:var(--mk-text-secondary);text-decoration:none;">Expedientes</a>
    <span class="mx-2">›</span>
    <span style="color:var(--mk-text);font-weight:600;">{{ $expediente->nombre }}</span>
  </nav>
</div>

{{-- ── Header del Paciente ── --}}
<div class="patient-header mt-3">
  <div class="d-flex align-items-start gap-4 flex-wrap">

    <div class="patient-avatar-lg">{{ $iniciales ?: 'XX' }}</div>

    <div class="flex-grow-1">
      <div class="d-flex align-items-center gap-3 flex-wrap mb-2">
        <div class="patient-name">{{ $expediente->nombre }}</div>
        <span class="id-badge">ID: {{ $clave }}</span>
      </div>

      <div class="d-flex align-items-center gap-4 flex-wrap mt-3">
        <div class="patient-meta-item">
          <span class="patient-meta-label">Edad</span>
          <span class="patient-meta-value">{{ $expediente->edad ? $expediente->edad . ' años' : '—' }}</span>
        </div>
        <div class="meta-divider"></div>
        <div class="patient-meta-item">
          <span class="patient-meta-label">Sexo</span>
          <span class="patient-meta-value">{{ $expediente->sexo === 'M' ? 'Masculino' : ($expediente->sexo === 'F' ? 'Femenino' : '—') }}</span>
        </div>
        <div class="meta-divider"></div>
        <div class="patient-meta-item">
          <span class="patient-meta-label">Fecha Ingreso</span>
          <span class="patient-meta-value">{{ $fechaIngreso }}</span>
        </div>
        <div class="meta-divider"></div>
        <div class="patient-meta-item">
          <span class="patient-meta-label">Estado</span>
          <span class="estado-badge {{ $expediente->STATUS_ATENCION === 'completado' ? '' : ($expediente->STATUS_ATENCION === 'en_espera' ? 'estado-alerta' : '') }}">
            {{ $estadoLabel }}
          </span>
        </div>
        @if($expediente->lugar)
        <div class="meta-divider"></div>
        <div class="patient-meta-item">
          <span class="patient-meta-label">Procedencia</span>
          <span class="patient-meta-value" style="font-size:13px;">{{ $expediente->lugar }}</span>
        </div>
        @endif
      </div>
    </div>

    <div class="text-end" style="opacity:0.8;font-size:12px;">
      <div style="font-weight:700;">{{ $totalSesiones }}</div>
      <div>sesiones</div>
    </div>

  </div>
</div>

{{-- ── Cuerpo principal 8/4 ── --}}
<div class="row g-4">

  {{-- ══ Columna izquierda ══ --}}
  <div class="col-lg-8">

    {{-- Diagnóstico / Área de Atención --}}
    <div class="content-card animate-in mb-4">
      <div class="card-header-custom">
        <h5 class="mb-0">
          <i class="fas fa-stethoscope me-2" style="color:var(--mk-primary);"></i>
          Diagnóstico Principal
        </h5>
        <a href="{{ route('CLI.Planes.create') }}?patient={{ $expediente->id_paciente }}"
           class="btn btn-sm btn-outline-mk" style="font-size:12px;">
          <i class="fas fa-plus me-1"></i>Plan de Tratamiento
        </a>
      </div>
      <div class="card-body">
        @if($tiposSesion->count() > 0)
          <div class="d-flex gap-3 flex-wrap">
            @foreach($tiposSesion as $i => $tipo)
              @php
                $partes = explode(' - ', $tipo->TIPO_SESION, 2);
                $tipoNombre = $partes[0] ?? $tipo->TIPO_SESION;
                $tipoArea   = $partes[1] ?? null;
              @endphp
              <div class="dx-card {{ $i > 0 ? 'secondary' : '' }}">
                <div class="dx-card-title">{{ $tipoNombre }}</div>
                <div class="dx-card-sub">
                  {{ $tipoArea ? 'Área: ' . $tipoArea . ' · ' : '' }}{{ $tipo->total }} sesión(es) registrada(s)
                </div>
                <span class="dx-cie {{ $i > 0 ? 'dx-cie-secondary' : 'dx-cie-primary' }}">
                  {{ $tipo->total }} sesiones
                </span>
              </div>
            @endforeach
          </div>
          <p class="mb-0 mt-3" style="font-size:12px;color:var(--mk-text-secondary);">
            <i class="fas fa-info-circle me-1"></i>
            Para registrar diagnósticos formales con código CIE-10, crea un
            <a href="{{ route('CLI.Planes.create') }}" style="color:var(--mk-primary);">Plan de Tratamiento</a>.
          </p>
        @else
          <div class="empty-state-sm">
            <i class="fas fa-clipboard-list"></i>
            Sin diagnóstico formal registrado.<br>
            <a href="{{ route('CLI.Planes.create') }}" class="btn btn-sm btn-primary-mk mt-3">
              <i class="fas fa-plus me-1"></i>Crear Plan de Tratamiento
            </a>
          </div>
        @endif
      </div>
    </div>

    {{-- Medicación Actual --}}
    <div class="content-card animate-in animate-delay-1 mb-4">
      <div class="card-header-custom">
        <h5 class="mb-0">
          <i class="fas fa-pills me-2" style="color:var(--mk-primary);"></i>
          Medicación Actual
        </h5>
        <a href="{{ route('CLI.Recetas.create', ['expediente_id' => $expediente->UUID]) }}"
           class="btn btn-sm btn-primary-mk" style="font-size:12px;">
          <i class="fas fa-plus me-1"></i>Recetar
        </a>
      </div>
      <div class="card-body p-0">
        @if(isset($recetas) && $recetas->count() > 0)
          <table class="table mk-table mb-0">
            <thead>
              <tr>
                <th>FÁRMACO</th>
                <th>DOSIS / FRECUENCIA</th>
                <th>VÍA</th>
                <th>ESTADO</th>
                <th class="text-end">ACCIÓN</th>
              </tr>
            </thead>
            <tbody>
              @foreach($recetas as $rec)
              <tr style="{{ $rec->detalle_estado === 'suspendido' ? 'opacity:.5;' : '' }}">
                <td>
                  <div class="med-name">{{ $rec->medicamento }}</div>
                  @if($rec->presentacion)
                    <div class="med-type">{{ $rec->presentacion }}</div>
                  @endif
                </td>
                <td style="font-size:13px;">
                  {{ $rec->dosis }}<br>
                  <span style="color:var(--mk-text-secondary);font-size:12px;">{{ $rec->frecuencia }}</span>
                </td>
                <td style="font-size:12px;color:var(--mk-text-secondary);">{{ $rec->via_admin }}</td>
                <td>
                  @if($rec->detalle_estado === 'activo')
                    <span class="badge-activo">ACTIVO</span>
                  @else
                    <span style="font-size:11px;font-weight:600;color:#6c757d;">SUSPENDIDO</span>
                  @endif
                </td>
                <td class="text-end">
                  @if($rec->detalle_estado === 'activo')
                    <form method="POST"
                          action="{{ route('CLI.Recetas.destroy', $rec->detalle_id) }}"
                          onsubmit="return confirm('¿Suspender este medicamento?')"
                          style="display:inline;">
                      @csrf @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-outline-secondary" title="Suspender">
                        <i class="fas fa-ban"></i>
                      </button>
                    </form>
                  @endif
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        @else
          <div class="empty-state-sm">
            <i class="fas fa-pills"></i>
            Sin medicación registrada.<br>
            <a href="{{ route('CLI.Recetas.create', ['expediente_id' => $expediente->UUID]) }}"
               class="btn btn-sm btn-primary-mk mt-3">
              <i class="fas fa-plus me-1"></i>Agregar medicamento
            </a>
          </div>
        @endif
      </div>
    </div>

    {{-- Resumen de Ingreso --}}
    <div class="content-card animate-in animate-delay-2">
      <div class="card-header-custom">
        <h5 class="mb-0">
          <i class="fas fa-file-medical me-2" style="color:var(--mk-primary);"></i>
          Resumen de Ingreso Clínico
        </h5>
      </div>
      <div class="card-body">
        <div class="row g-3 mb-3">
          <div class="col-sm-4">
            <div style="font-size:11px;font-weight:700;letter-spacing:0.5px;color:var(--mk-text-secondary);text-transform:uppercase;margin-bottom:4px;">Origen</div>
            <div style="font-size:14px;font-weight:600;">{{ $expediente->ORIGEN ?? '—' }}</div>
          </div>
          <div class="col-sm-4">
            <div style="font-size:11px;font-weight:700;letter-spacing:0.5px;color:var(--mk-text-secondary);text-transform:uppercase;margin-bottom:4px;">Tipo de Ingreso</div>
            <div style="font-size:14px;font-weight:600;">{{ $expediente->tipo_de_ingreso ?? '—' }}</div>
          </div>
          <div class="col-sm-4">
            <div style="font-size:11px;font-weight:700;letter-spacing:0.5px;color:var(--mk-text-secondary);text-transform:uppercase;margin-bottom:4px;">Tiempo de espera inicial</div>
            <div style="font-size:14px;font-weight:600;">{{ $expediente->TIEMPO_ESPERA_MIN ? $expediente->TIEMPO_ESPERA_MIN . ' min' : '—' }}</div>
          </div>
        </div>
        @if($sesiones->count() > 0)
          @php $primera = $sesiones->last(); @endphp
          <div style="background:#FAFAFA;border-radius:10px;padding:16px;border:1px solid #EEE;font-size:13px;color:var(--mk-text);line-height:1.6;">
            <div style="font-size:11px;font-weight:700;color:var(--mk-text-secondary);letter-spacing:0.4px;text-transform:uppercase;margin-bottom:6px;">
              Nota de primera sesión · {{ \Carbon\Carbon::parse($primera->FECHA)->format('d M Y') }}
            </div>
            "{{ Str::limit($primera->DESCRIPCION, 280) }}"
          </div>
        @else
          <p style="font-size:13px;color:var(--mk-text-secondary);" class="mb-0">
            <i class="fas fa-info-circle me-1"></i>
            El resumen clínico se generará al registrar la primera sesión.
          </p>
        @endif
      </div>
    </div>

  </div>{{-- /col-lg-8 --}}

  {{-- ══ Columna derecha ══ --}}
  <div class="col-lg-4">

    {{-- Acciones Rápidas --}}
    <div class="content-card animate-in mb-4">
      <div class="card-header-custom">
        <h5 class="mb-0">
          <i class="fas fa-bolt me-2" style="color:var(--mk-primary);"></i>
          Acciones Rápidas
        </h5>
      </div>
      <div class="card-body">
        <div class="row g-2">
          <div class="col-6">
            <a href="{{ route('CLI.Sesiones.create', ['expediente_id' => $expediente->UUID]) }}"
               class="accion-btn">
              <i class="fas fa-pen-to-square"></i>
              NOTA RÁPIDA
            </a>
          </div>
          <div class="col-6">
            <a href="{{ route('CLI.Notas.create') }}?patient={{ $expediente->id_paciente }}"
               class="accion-btn" style="background:var(--mk-accent, #8B6914);">
              <i class="fas fa-paperclip"></i>
              ADJUNTAR
            </a>
          </div>
          <div class="col-6">
            <a href="{{ route('CLI.Recetas.create', ['expediente_id' => $expediente->UUID]) }}"
               class="accion-btn" style="background:var(--mk-accent, #8B6914);">
              <i class="fas fa-prescription-bottle-medical"></i>
              RECETAR
            </a>
          </div>
          <div class="col-6">
            <button class="accion-btn" style="background:#555;" onclick="window.print()">
              <i class="fas fa-print"></i>
              IMPRIMIR
            </button>
          </div>
        </div>
      </div>
    </div>

    {{-- Evolución Reciente --}}
    <div class="content-card animate-in animate-delay-1">
      <div class="card-header-custom">
        <h5 class="mb-0">
          <i class="fas fa-clock-rotate-left me-2" style="color:var(--mk-primary);"></i>
          Evolución Reciente
        </h5>
        @if($totalSesiones > 5)
          <a href="{{ route('CLI.Sesiones.index', ['expediente_id' => $expediente->UUID]) }}"
             style="font-size:12px;color:var(--mk-primary);text-decoration:none;font-weight:600;">
            Ver historial
          </a>
        @endif
      </div>
      <div class="card-body">
        @forelse($sesiones as $ses)
          @php
            $fecha = \Carbon\Carbon::parse($ses->FECHA);
            $isHoy = $fecha->isToday();
            $label = $isHoy ? 'HOY, ' . $fecha->format('g:i A') : $fecha->format('d M Y, g:i A');
          @endphp
          <div class="evo-item">
            <div class="evo-dot">
              <i class="fas fa-circle" style="font-size:4px;"></i>
            </div>
            <div class="evo-date">{{ strtoupper($label) }}</div>
            <div class="evo-title">{{ $ses->TIPO_SESION ?? 'Sesión Clínica' }}</div>
            @if($ses->DESCRIPCION)
              <div class="evo-desc">{{ Str::limit($ses->DESCRIPCION, 80) }}</div>
            @endif
          </div>
        @empty
          <div class="empty-state-sm">
            <i class="fas fa-history"></i>
            Sin sesiones registradas aún.
          </div>
        @endforelse
      </div>

      @if($sesiones->count() > 0)
      <div class="px-4 pb-3 text-end">
        <a href="{{ route('CLI.Sesiones.create', ['expediente_id' => $expediente->UUID]) }}"
           class="btn btn-sm btn-primary-mk">
          <i class="fas fa-plus me-1"></i>Nueva Sesión
        </a>
      </div>
      @endif
    </div>

  </div>{{-- /col-lg-4 --}}

</div>{{-- /row --}}

@endsection
