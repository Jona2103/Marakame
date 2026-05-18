@extends('layouts.clinical')
@section('title', 'Dashboard de Dirección')
@section('page-title', 'Dashboard de Dirección')

@push('styles')
<style>
/* ── Wixárika stripe ── */
.wx-stripe {
  height: 3px;
  background: repeating-linear-gradient(90deg,
    var(--mk-primary) 0 8px, var(--mk-accent) 8px 16px,
    var(--mk-accent-light) 16px 24px, var(--mk-primary-dark) 24px 32px);
  margin: 0 -24px 20px;
}
.wx-diamond {
  display: inline-block; width: 6px; height: 6px;
  background: var(--mk-accent); transform: rotate(45deg);
  margin: 0 6px; vertical-align: middle;
}

/* ── Filter bar ── */
.dir-filter {
  display: flex; align-items: center; gap: 8px;
  background: var(--mk-bg); border: 1px solid #DEE2E6;
  border-radius: var(--mk-radius); padding: 6px 12px;
}
.dir-filter select {
  border: 0; background: transparent; outline: 0;
  font-size: 13px; font-weight: 600; color: var(--mk-text);
  cursor: pointer;
}

/* ── Authorizations (Capa 1) ── */
.auth-grid {
  display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 14px; margin-bottom: 24px;
}
.auth-card {
  padding: 18px; border-radius: var(--mk-radius-lg);
  background: #fff; border: 1px solid #DEE2E6; box-shadow: var(--mk-shadow-sm);
  display: flex; flex-direction: column; position: relative; overflow: hidden;
  transition: transform .2s, box-shadow .2s; text-decoration: none;
}
.auth-card:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(0,0,0,.08); border-color: var(--mk-primary); }
.auth-icon { width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px; margin-bottom: 12px; }
.ai-primary { background: rgba(139,26,43,.08); color: var(--mk-primary); }
.ai-accent { background: rgba(196,168,130,.15); color: var(--mk-accent-dark); }
.ai-info { background: rgba(59,110,143,.1); color: var(--mk-info); }
.auth-val { font-size: 32px; font-weight: 800; color: var(--mk-text); line-height: 1; }
.auth-val.pending { color: var(--mk-primary); }
.auth-lbl { font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; color: var(--mk-text-secondary); margin-top: 8px; }

/* ── KPI Sections (Capa 2) ── */
.section-title { font-size: 14px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; color: var(--mk-text-secondary); margin-bottom: 16px; border-bottom: 2px solid #F0F0F0; padding-bottom: 8px; }
.kpi-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px; margin-bottom: 24px; }
.dir-kpi {
  background: var(--mk-bg); padding: 16px; border-radius: var(--mk-radius);
  border-left: 3px solid var(--mk-accent);
}
.dir-kpi.financiero { border-left-color: var(--mk-success); }
.dir-kpi.rrhh { border-left-color: var(--mk-info); }
.dir-kpi .klbl { font-size: 11px; font-weight: 700; color: var(--mk-text-secondary); text-transform: uppercase; letter-spacing: .5px; margin-bottom: 6px; }
.dir-kpi .kval { font-size: 24px; font-weight: 800; color: var(--mk-text); }
.dir-kpi .ksub { font-size: 11px; color: var(--mk-text-light); margin-top: 4px; }

/* ── Logs & Audits ── */
.logs-grid { display: block; }
.activity-item { display: flex; gap: 12px; padding: 12px 0; border-bottom: 1px solid #F0F0F0; }
.activity-item:last-child { border-bottom: 0; }
.act-icon { width: 32px; height: 32px; border-radius: 50%; background: #F8F9FA; display: flex; align-items: center; justify-content: center; color: var(--mk-text-secondary); font-size: 12px; flex-shrink: 0; }
.act-body { flex: 1; }
.act-title { font-size: 13px; color: var(--mk-text); }
.act-meta { font-size: 11px; color: var(--mk-text-secondary); margin-top: 3px; }

/* ── Donut Chart ── */
.donut-wrap { position: relative; width: 140px; height: 140px; margin: 0 auto; }
.donut-center { position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; }
.donut-center .dpct { font-size: 28px; font-weight: 800; color: var(--mk-primary-dark); line-height: 1; }
.donut-center .dlbl { font-size: 9px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; color: var(--mk-text-secondary); margin-top: 2px; }

/* ── Progress/Comparative Bars ── */
.fin-bar-wrap { height: 10px; background: #E9ECEF; border-radius: 5px; overflow: hidden; display: flex; margin-top: 8px; }
.fin-bar-ingreso { background: linear-gradient(90deg, #3E8E5E, #5AA87A); }
.fin-bar-gasto { background: linear-gradient(90deg, #A52338, #8B1A2B); }
.fin-legend { display: flex; gap: 12px; font-size: 11px; font-weight: 600; color: var(--mk-text-secondary); margin-top: 6px; }
.fin-legend span { display: flex; align-items: center; gap: 4px; }
.fin-legend .dot { width: 8px; height: 8px; border-radius: 50%; }
</style>
@endpush

@section('content')
<div>
  {{-- ── Page Header ── --}}
  <div class="page-header">
    <div class="wx-stripe"></div>
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
      <div>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
            <li class="breadcrumb-item active">Dirección</li>
          </ol>
        </nav>
        <h1>Panel de Dirección <span class="wx-diamond" aria-hidden="true"></span></h1>
        <p class="mb-0" style="color:var(--mk-text-secondary);font-size:13px;margin-top:2px;">
          Visión ejecutiva, autorizaciones pendientes y KPIs operativos.
        </p>
      </div>
      
      <form method="GET" action="{{ route('DIR.dashboard') }}" class="d-flex gap-2">
        <div class="dir-filter">
          <i class="fas fa-calendar-alt text-muted"></i>
          <select name="mes" onchange="this.form.submit()">
            @foreach([1=>'Enero',2=>'Febrero',3=>'Marzo',4=>'Abril',5=>'Mayo',6=>'Junio',7=>'Julio',8=>'Agosto',9=>'Septiembre',10=>'Octubre',11=>'Noviembre',12=>'Diciembre'] as $m => $name)
              <option value="{{ $m }}" {{ $mes == $m ? 'selected' : '' }}>{{ $name }}</option>
            @endforeach
          </select>
          <select name="anio" onchange="this.form.submit()">
            @for($y = date('Y'); $y >= 2024; $y--)
              <option value="{{ $y }}" {{ $anio == $y ? 'selected' : '' }}>{{ $y }}</option>
            @endfor
          </select>
        </div>
        <a href="{{ route('DIR.logs.index') }}" class="btn btn-outline-mk" title="Ver Auditoría">
          <i class="fas fa-clipboard-list me-1"></i> Auditoría
        </a>
      </form>
    </div>
  </div>

  {{-- ── Capa 1: Bandeja de Autorizaciones Pendientes ── --}}
  <h4 class="section-title"><i class="fas fa-signature me-2"></i> Pendiente de Firma / Autorización</h4>
  <div class="auth-grid">
    
    <a href="{{ route('DIR.RequisicionesADS.index') }}" class="auth-card">
      <div class="auth-icon ai-primary"><i class="fas fa-clipboard-list"></i></div>
      <div class="auth-val {{ $pendientes['requisiciones'] > 0 ? 'pending' : '' }}">{{ $pendientes['requisiciones'] }}</div>
      <div class="auth-lbl">Requisiciones</div>
    </a>

    <a href="{{ route('ADM.OrdenesCompra.index') }}" class="auth-card">
      <div class="auth-icon ai-accent"><i class="fas fa-shopping-cart"></i></div>
      <div class="auth-val {{ $pendientes['ordenes_compra'] > 0 ? 'pending' : '' }}">{{ $pendientes['ordenes_compra'] }}</div>
      <div class="auth-lbl">Órdenes de Compra</div>
    </a>

    <a href="{{ route('ADM.TransferenciasBancarias.index') }}" class="auth-card">
      <div class="auth-icon ai-info"><i class="fas fa-money-bill-transfer"></i></div>
      <div class="auth-val {{ $pendientes['transferencias'] > 0 ? 'pending' : '' }}">{{ $pendientes['transferencias'] }}</div>
      <div class="auth-lbl">Pago a Proveedores</div>
    </a>

    <a href="{{ route('ADM.Nomina.index') }}" class="auth-card">
      <div class="auth-icon ai-primary"><i class="fas fa-users"></i></div>
      <div class="auth-val {{ $pendientes['nomina'] > 0 ? 'pending' : '' }}">{{ $pendientes['nomina'] }}</div>
      <div class="auth-lbl">Nómina Quincenal</div>
    </a>

    <a href="{{ route('ADM.Nomina.index') }}" class="auth-card">
      <div class="auth-icon ai-accent"><i class="fas fa-file-signature"></i></div>
      <div class="auth-val {{ $pendientes['subsidio'] > 0 ? 'pending' : '' }}">{{ $pendientes['subsidio'] }}</div>
      <div class="auth-lbl">Oficios de Subsidio</div>
    </a>

  </div>

  {{-- ── Capa 2: KPIs de Supervisión ── --}}
  <h4 class="section-title mt-4"><i class="fas fa-chart-pie me-2"></i> Rendimiento Operativo (Mes)</h4>
  
  <div class="row">
    <!-- Clínico -->
    <div class="col-md-4 mb-4">
      <div class="content-card h-100">
        <div class="card-header-custom border-bottom-0 pb-0">
          <h5><i class="fas fa-user-md me-2" style="color:var(--mk-accent);"></i> Clínico y Admisiones</h5>
        </div>
        <div class="card-body">
          <div class="d-flex align-items-center mb-3">
            <div class="flex-fill">
              <div class="dir-kpi mb-0" style="background:transparent; padding:0; border:0;">
                <div class="klbl">Pacientes / Ocupación</div>
                <div class="kval">{{ $kpis['clinico']['activos'] }} <small style="font-size:14px;color:var(--mk-text-secondary);font-weight:600;">/ {{ $kpis['clinico']['ocupacion'] }}%</small></div>
                <div class="ksub">Ocupación sobre total de 24 camas</div>
              </div>
            </div>
            
            @php
              $donutR    = 60;
              $donutC    = round(2 * M_PI * $donutR, 1);
              $pctFilled = max(0, min(100, $kpis['clinico']['ocupacion']));
              $dashFill  = round($pctFilled / 100 * $donutC, 1);
              $dashEmpty = round($donutC - $dashFill, 1);
            @endphp
            <div class="donut-wrap">
              <svg width="140" height="140" style="transform:rotate(-90deg)" fill="none">
                <circle cx="70" cy="70" r="{{ $donutR }}" stroke="#E9ECEF" stroke-width="14"/>
                @if($dashEmpty > 0)
                <circle cx="70" cy="70" r="{{ $donutR }}" stroke="#C4A882" stroke-width="14"
                  stroke-dasharray="{{ $dashEmpty }} {{ $dashFill }}"
                  stroke-dashoffset="-{{ $dashFill }}" stroke-linecap="round"/>
                @endif
                @if($dashFill > 0)
                <circle cx="70" cy="70" r="{{ $donutR }}" stroke="url(#donutGrad)" stroke-width="14"
                  stroke-dasharray="{{ $dashFill }} {{ $dashEmpty }}" stroke-linecap="round"/>
                @endif
                <defs>
                  <linearGradient id="donutGrad" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0%" stop-color="#A52338"/>
                    <stop offset="100%" stop-color="#6E1422"/>
                  </linearGradient>
                </defs>
              </svg>
              <div class="donut-center">
                <div class="dpct">{{ $kpis['clinico']['ocupacion'] }}%</div>
                <div class="dlbl">Ocupado</div>
              </div>
            </div>

          </div>

          <div class="d-flex gap-3">
            <div class="dir-kpi flex-fill" style="padding: 12px;">
              <div class="klbl">Ingresos Mes</div>
              <div class="kval">{{ $kpis['clinico']['nuevos_ingresos'] }}</div>
            </div>
            <div class="dir-kpi flex-fill" style="padding: 12px; border-left-color: var(--mk-warning);">
              <div class="klbl">Tasa Abandono</div>
              <div class="kval">{{ $kpis['clinico']['tasa_abandono'] }}%</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Financiero -->
    <div class="col-md-4 mb-4">
      <div class="content-card h-100">
        <div class="card-header-custom border-bottom-0 pb-0">
          <h5><i class="fas fa-chart-line me-2" style="color:var(--mk-success);"></i> Financiero</h5>
        </div>
        <div class="card-body">
          <div class="dir-kpi financiero mb-3">
            <div class="klbl">Ingresos (Recibos Pagados)</div>
            <div class="kval text-success">${{ number_format($kpis['financiero']['ingresos_mes'], 2) }}</div>
          </div>
          <div class="d-flex gap-3 mb-3">
            <div class="dir-kpi financiero flex-fill" style="padding: 12px;">
              <div class="klbl">Total Facturado</div>
              <div class="kval" style="font-size: 18px;">${{ number_format($kpis['financiero']['total_facturado'], 2) }}</div>
            </div>
            <div class="dir-kpi flex-fill" style="padding: 12px; border-left-color: var(--mk-danger);">
              <div class="klbl">Compras Autoriz.</div>
              <div class="kval text-danger" style="font-size: 18px;">${{ number_format($kpis['financiero']['compras_autorizadas'], 2) }}</div>
            </div>
          </div>

          {{-- Gráfico Comparativo Ingresos vs Compras --}}
          @php
            $ing = $kpis['financiero']['ingresos_mes'];
            $comp = $kpis['financiero']['compras_autorizadas'];
            $tot = $ing + $comp > 0 ? $ing + $comp : 1;
            $pctIng = round(($ing / $tot) * 100);
            $pctComp = 100 - $pctIng;
          @endphp
          <div class="mt-2">
            <div class="klbl" style="font-size:10px;">Flujo de Capital (Ingresos vs Compras)</div>
            <div class="fin-bar-wrap">
              <div class="fin-bar-ingreso" style="width: {{ $pctIng }}%"></div>
              <div class="fin-bar-gasto" style="width: {{ $pctComp }}%"></div>
            </div>
            <div class="fin-legend justify-content-between">
              <span><div class="dot" style="background:var(--mk-success);"></div> {{ $pctIng }}% Ingresos</span>
              <span><div class="dot" style="background:var(--mk-danger);"></div> {{ $pctComp }}% Compras</span>
            </div>
          </div>

        </div>
      </div>
    </div>

    <!-- RRHH -->
    <div class="col-md-4 mb-4">
      <div class="content-card h-100">
        <div class="card-header-custom border-bottom-0 pb-0">
          <h5><i class="fas fa-id-badge me-2" style="color:var(--mk-info);"></i> Recursos Humanos</h5>
        </div>
        <div class="card-body">
          <div class="dir-kpi rrhh mb-3">
            <div class="klbl">Total Nómina Pagada</div>
            <div class="kval">${{ number_format($kpis['rrhh']['total_nomina'], 2) }}</div>
          </div>
          <div class="d-flex gap-3">
            <div class="dir-kpi rrhh flex-fill">
              <div class="klbl">Subsidio Solicitado</div>
              <div class="kval">${{ number_format($kpis['rrhh']['subsidio'], 2) }}</div>
            </div>
            <div class="dir-kpi rrhh flex-fill">
              <div class="klbl">Incidencias</div>
              <div class="kval">{{ $kpis['rrhh']['incidencias'] }}</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- ── Capa 3: Demografía ── --}}
  <h4 class="section-title mt-4"><i class="fas fa-users me-2"></i> Demografía (Total Histórico)</h4>
  <div class="row">
    <!-- Orientación Sexual -->
    <div class="col-md-6 mb-4">
      <div class="content-card h-100">
        <div class="card-header-custom border-bottom-0 pb-0">
          <h5><i class="fas fa-venus-mars me-2" style="color:var(--mk-accent);"></i> Orientación Sexual</h5>
        </div>
        <div class="card-body">
          @if(empty($demografia['orientacion_sexual']))
            <p class="text-muted small">No hay datos registrados.</p>
          @else
            <ul class="list-group list-group-flush">
              @foreach($demografia['orientacion_sexual'] as $orientacion => $total)
                <li class="list-group-item d-flex justify-content-between align-items-center bg-transparent px-0 border-light">
                  <span style="font-size: 14px; color: var(--mk-text);">{{ ucfirst($orientacion) }}</span>
                  <span class="badge" style="background-color: var(--mk-accent); color: #fff; font-size: 13px;">{{ $total }}</span>
                </li>
              @endforeach
            </ul>
          @endif
        </div>
      </div>
    </div>

    <!-- Pueblos Originarios -->
    <div class="col-md-6 mb-4">
      <div class="content-card h-100">
        <div class="card-header-custom border-bottom-0 pb-0">
          <h5><i class="fas fa-globe-americas me-2" style="color:var(--mk-info);"></i> Pueblos Originarios</h5>
        </div>
        <div class="card-body">
          <div class="dir-kpi mb-3" style="border-left-color: var(--mk-info);">
            <div class="klbl">Total Pertenece a Pueblo Originario</div>
            <div class="kval text-info">{{ $demografia['total_pueblos'] }}</div>
          </div>
          
          @if(!empty($demografia['pueblos_originarios']))
            <div class="klbl mb-2" style="font-size: 10px;">Desglose por Pueblo</div>
            <ul class="list-group list-group-flush">
              @foreach($demografia['pueblos_originarios'] as $pueblo => $total)
                <li class="list-group-item d-flex justify-content-between align-items-center bg-transparent px-0 border-light">
                  <span style="font-size: 14px; color: var(--mk-text);">{{ ucfirst($pueblo) }}</span>
                  <span class="badge" style="background-color: var(--mk-info); color: #fff; font-size: 13px;">{{ $total }}</span>
                </li>
              @endforeach
            </ul>
          @endif
        </div>
      </div>
    </div>
  </div>

  {{-- ── Auditoría y Transparencia ── --}}
  <div class="logs-grid">
    <div class="content-card">
      <div class="card-header-custom d-flex justify-content-between align-items-center">
        <h5><i class="fas fa-history me-2"></i> Auditoría de Actividad Reciente</h5>
        <a href="{{ route('DIR.logs.index') }}" class="btn btn-sm btn-outline-mk">Ver Historial</a>
      </div>
      <div class="card-body">
        @forelse($recentLogs as $log)
          <div class="activity-item">
            <div class="act-icon"><i class="fas fa-user-circle"></i></div>
            <div class="act-body">
              <div class="act-title">
                <strong>{{ $log->user ? $log->user->name : 'Sistema' }}</strong> 
                [{{ $log->user_role }}] ejecutó <em>{{ $log->action }}</em> 
                en <code>{{ class_basename($log->model_type) }} #{{ $log->model_id }}</code>.
              </div>
              <div class="act-meta">
                <i class="far fa-clock"></i> {{ $log->created_at->diffForHumans() }} 
                &nbsp;·&nbsp; IP: {{ $log->ip_address }}
              </div>
            </div>
          </div>
        @empty
          <p class="text-muted text-center py-3">No hay actividad reciente.</p>
        @endforelse
      </div>
    </div>
  </div>

</div>
@endsection
