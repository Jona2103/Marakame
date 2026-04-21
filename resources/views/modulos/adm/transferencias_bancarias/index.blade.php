@extends('layouts.clinical')
@section('title', 'Transferencias Bancarias')
@section('page-title', 'Transferencias Bancarias')

@section('content')
<div class="page-header">
  <div class="d-flex justify-content-between align-items-start">
    <div><h1>Transferencias Bancarias</h1></div>
    <a href="{{ route('ADM.TransferenciasBancarias.create') }}" class="btn btn-primary-mk"><i class="fas fa-plus me-2"></i>Nueva Transferencia</a>
  </div>
</div>

<div class="content-card">
  <div class="card-body p-0">
    <div class="table-container">
      <table class="table mk-table mb-0">
        <thead><tr><th>Folio</th><th>Beneficiario</th><th>RFC Ben.</th><th>CLABE</th><th>Monto</th><th>Fecha</th><th>Expediente</th><th>Estado</th><th class="text-end">Acciones</th></tr></thead>
        <tbody>
          @forelse($transferencias as $t)
          @php
            $colores = ['pendiente_validacion'=>'badge-pending','validada'=>'badge-pending','autorizada'=>'badge-active','transferida'=>'badge-active','rechazada'=>'badge-inactive'];
            $etiquetas = ['pendiente_validacion'=>'Pend. Validación','validada'=>'Validada','autorizada'=>'Autorizada','transferida'=>'Transferida','rechazada'=>'Rechazada'];
          @endphp
          <tr>
            <td><strong style="color:var(--mk-primary);">{{ $t->folio_transferencia }}</strong></td>
            <td>{{ $t->razon_social_beneficiario }}</td>
            <td><code>{{ $t->rfc_beneficiario }}</code></td>
            <td><code>{{ substr($t->clabe_beneficiario, 0, 6) }}...{{ substr($t->clabe_beneficiario, -4) }}</code></td>
            <td><strong>${{ number_format((float)$t->monto_transferencia, 2) }}</strong></td>
            <td>{{ $t->fecha_transferencia->format('d/m/Y') }}</td>
            <td class="text-center">
              @php $exp = $t->expedienteCompleto(); @endphp
              <span class="{{ $exp ? 'text-success' : 'text-danger' }}" title="{{ $exp ? 'Expediente completo' : 'Expediente incompleto' }}">
                <i class="fas {{ $exp ? 'fa-check-circle' : 'fa-times-circle' }}"></i>
              </span>
            </td>
            <td><span class="badge badge-status {{ $colores[$t->estatus] ?? 'badge-pending' }}">{{ $etiquetas[$t->estatus] ?? $t->estatus }}</span></td>
            <td class="text-end">
              <a href="{{ route('ADM.TransferenciasBancarias.show', $t) }}" class="btn btn-sm btn-outline-mk"><i class="fas fa-eye"></i></a>
            </td>
          </tr>
          @empty
          <tr><td colspan="9" class="text-center py-4 text-muted">Sin transferencias registradas.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
<div class="d-flex justify-content-center mt-4">{{ $transferencias->links() }}</div>
@endsection
