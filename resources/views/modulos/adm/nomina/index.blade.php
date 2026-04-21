@extends('layouts.clinical')
@section('title', 'Nómina')
@section('page-title', 'Nómina Quincenal')

@section('content')
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div><h1>Nómina Quincenal</h1><p class="text-muted small mb-0">Sistema: Nomipaq · Regímenes: Confianza / Lista de Raya</p></div>
    <a href="{{ route('ADM.Nomina.create') }}" class="btn btn-primary-mk"><i class="fas fa-plus me-2"></i>Capturar Nómina</a>
  </div>
</div>

<div class="content-card">
  <div class="card-body p-0">
    <div class="table-container">
      <table class="table mk-table mb-0" style="font-size:13px;">
        <thead><tr><th>Folio</th><th>Empleado</th><th>Período</th><th>Percepciones</th><th>Deducciones</th><th>Neto</th><th>Subsidio</th><th>Estado</th><th class="text-end">Acciones</th></tr></thead>
        <tbody>
          @forelse($registros as $r)
          @php
            $colores = ['borrador'=>'badge-pending','horas_validadas'=>'badge-pending','subsidio_solicitado'=>'badge-pending','subsidio_recibido'=>'badge-pending','autorizado'=>'badge-active','pagado'=>'badge-active','firmado'=>'badge-active'];
            $etiquetas = ['borrador'=>'Borrador','horas_validadas'=>'Horas OK','subsidio_solicitado'=>'Subsidio Sol.','subsidio_recibido'=>'Subsidio Recib.','autorizado'=>'Autorizado','pagado'=>'Pagado','firmado'=>'Firmado'];
          @endphp
          <tr>
            <td><strong style="color:var(--mk-primary);">{{ $r->folio_nomina }}</strong></td>
            <td>{{ $r->empleado->name }}</td>
            <td>{{ $r->periodo_inicio->format('d/m') }}–{{ $r->periodo_fin->format('d/m/Y') }}<br>
              <small class="text-muted">{{ $r->tipo_periodo === 'primera_quincena' ? '1ª Quincena' : '2ª Quincena' }}</small></td>
            <td>${{ number_format((float)$r->total_percepciones, 2) }}</td>
            <td>${{ number_format((float)$r->total_deducciones, 2) }}</td>
            <td><strong>${{ number_format((float)$r->sueldo_neto, 2) }}</strong></td>
            <td>{{ $r->subsidio_recibido ? '$' . number_format((float)$r->monto_subsidio, 2) : '—' }}</td>
            <td><span class="badge badge-status {{ $colores[$r->estatus] ?? 'badge-pending' }}">{{ $etiquetas[$r->estatus] ?? $r->estatus }}</span></td>
            <td class="text-end">
              <a href="{{ route('ADM.Nomina.show', $r) }}" class="btn btn-sm btn-outline-mk"><i class="fas fa-eye"></i></a>
            </td>
          </tr>
          @empty
          <tr><td colspan="9" class="text-center py-4 text-muted">Sin registros de nómina.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
<div class="d-flex justify-content-center mt-4">{{ $registros->links() }}</div>
@endsection
