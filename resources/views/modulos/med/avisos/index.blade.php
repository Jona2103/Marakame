@extends('layouts.clinical')
@section('title', 'Avisos de Valoración Médica')
@section('page-title', 'Valoraciones Médicas Pendientes')

@push('styles')
<style>
.aviso-badge {
  display: inline-flex; align-items: center; gap: 5px;
  padding: 3px 10px; border-radius: 20px;
  font-size: 11px; font-weight: 700; white-space: nowrap;
}
.aviso-badge.pendiente  { background: rgba(217,119,6,.12); color: #d97706; border: 1px solid rgba(217,119,6,.25); }
.aviso-badge.en_espera  { background: rgba(13,110,253,.10); color: #0d6efd; border: 1px solid rgba(13,110,253,.25); }
.aviso-badge.aprobado   { background: rgba(5,150,105,.10); color: #059669; border: 1px solid rgba(5,150,105,.22); }
.aviso-badge.rechazado  { background: rgba(220,53,69,.10);  color: #dc3545; border: 1px solid rgba(220,53,69,.22); }

.act-row { display: flex; gap: 4px; opacity: .45; transition: opacity .15s; justify-content: center; }
tr:hover .act-row { opacity: 1; }
.act-btn {
  width: 30px; height: 30px; border-radius: 8px; background: transparent;
  border: 1px solid #E2E2E2; display: inline-flex; align-items: center;
  justify-content: center; color: var(--mk-text-secondary); cursor: pointer;
  transition: all .15s; text-decoration: none; font-size: 12px; flex-shrink: 0;
}
.act-btn.ab-ok:hover  { border-color: #059669; color: #059669; background: rgba(5,150,105,.06); }
.act-btn.ab-no:hover  { border-color: #dc3545; color: #dc3545; background: rgba(220,53,69,.05); }

.resolve-panel {
  background: #fff; border: 1px solid #dee2e6; border-radius: 10px;
  box-shadow: 0 4px 16px rgba(0,0,0,.12); padding: 16px; min-width: 320px;
  position: absolute; z-index: 200; top: calc(100% + 6px); right: 0;
}
[x-cloak] { display: none !important; }
</style>
@endpush

@section('content')

<div class="page-header">
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
    <div>
      <p style="color:var(--mk-text-secondary);font-size:13px;margin:4px 0 0;">
        Aspirantes en espera de valoración médica para continuar su proceso de admisión.
      </p>
    </div>
  </div>
</div>

<!-- Cajas de alerta removidas para usar Toasts globales -->

<div class="content-card animate-in">
  <div class="card-body p-0">
    <div class="table-container">
      <table class="table mk-table mb-0">
        <thead>
          <tr>
            <th>Aspirante</th>
            <th style="width:80px;">Folio</th>
            <th style="width:140px;">Cita agendada</th>
            <th style="width:100px;">Tipo</th>
            <th style="width:120px;">Estado</th>
            <th>Notas / Resultado</th>
            <th style="width:110px;text-align:center;">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @forelse($avisos as $aviso)
          <tr>
            <td>
              <span style="font-size:13px;font-weight:600;color:var(--mk-text);">
                {{ $aviso->aspirante_nombre ?? '—' }}
              </span>
              <div style="font-size:11px;color:var(--mk-text-secondary);margin-top:2px;">
                Etapa {{ $aviso->etapa }}
              </div>
            </td>

            <td>
              @if($aviso->id_llamada)
                <a href="{{ route('ADS.Admisiones.show', $aviso->id_llamada) }}"
                   style="font-size:13px;font-weight:700;color:var(--mk-primary);text-decoration:none;">
                  {{ $aviso->folio ?? '—' }}
                </a>
              @else
                <span style="font-size:13px;color:var(--mk-text-secondary);">—</span>
              @endif
            </td>

            <td>
              @if($aviso->fecha_hora_cita)
                @php $fhc = \Carbon\Carbon::parse($aviso->fecha_hora_cita); @endphp
                <span style="font-size:12px;font-weight:700;color:var(--mk-text);">
                  {{ $fhc->format('d/m/Y') }}
                </span>
                <div style="font-size:11px;color:var(--mk-text-secondary);">
                  {{ $fhc->format('H:i') }} hrs
                </div>
                @if($aviso->status === 'pendiente')
                  <div style="font-size:10px;color:#d97706;margin-top:2px;">
                    {{ $fhc->diffForHumans() }}
                  </div>
                @endif
              @else
                <span style="font-size:12px;color:var(--mk-text-light);">—</span>
              @endif
            </td>

            <td>
              @if($aviso->tipo === 'valoracion_medica')
                <span style="font-size:11px;font-weight:600;color:#0891b2;">
                  <i class="fas fa-user-md me-1"></i>Médico
                </span>
              @elseif($aviso->tipo === 'valoracion_clinica')
                <span style="font-size:11px;font-weight:600;color:#7c3aed;">
                  <i class="fas fa-brain me-1"></i>Clínico
                </span>
              @else
                <span style="font-size:11px;color:var(--mk-text-secondary);">{{ $aviso->tipo }}</span>
              @endif
            </td>

            <td>
              <span class="aviso-badge {{ str_replace('_', '-', $aviso->status) }}"
                    style="@if($aviso->status==='en_espera') background:rgba(13,110,253,.10);color:#0d6efd;border:1px solid rgba(13,110,253,.25); @endif">
                @if($aviso->status === 'pendiente')
                  <i class="fas fa-clock"></i> Citado
                @elseif($aviso->status === 'en_espera')
                  <i class="fas fa-user-clock"></i> Esperando
                @elseif($aviso->status === 'aprobado')
                  <i class="fas fa-check"></i> Aprobado
                @else
                  <i class="fas fa-times"></i> Rechazado
                @endif
              </span>
              @if($aviso->resuelto_en)
                <div style="font-size:10px;color:var(--mk-text-light);margin-top:3px;">
                  {{ \Carbon\Carbon::parse($aviso->resuelto_en)->format('d/m/Y H:i') }}
                </div>
              @endif
            </td>

            <td>
              @if($aviso->notas)
                <span style="font-size:12px;color:var(--mk-text-secondary);">
                  {{ Str::limit($aviso->notas, 80) }}
                </span>
              @else
                <span style="font-size:12px;color:var(--mk-text-light);">—</span>
              @endif
            </td>

            <td>
              @if(in_array($aviso->status, ['pendiente', 'en_espera']))
              <div class="act-row" style="opacity:1;">
                {{-- Aprobar --}}
                <div x-data="{ open: false, confirmado: false }" style="position:relative;">
                  <button @click="open = !open; confirmado = false" class="act-btn ab-ok" title="Aprobar — aspirante apto">
                    <i class="fas fa-check"></i>
                  </button>
                  <div x-show="open" x-cloak class="resolve-panel">
                    <form method="POST"
                          action="{{ route('MED.AvisosMedicos.resolver', $aviso->id_aviso) }}">
                      @csrf
                      <input type="hidden" name="resolucion" value="aprobado">
                      <div style="font-size:13px;font-weight:700;color:#059669;margin-bottom:8px;">
                        <i class="fas fa-check-circle me-1"></i>Marcar como apto
                      </div>
                      <div style="font-size:12px;color:#555;margin-bottom:8px;">
                        El aspirante avanzará automáticamente a <strong>Estudio socioeconómico</strong>.
                      </div>
                      <textarea name="notas" rows="2" class="form-control"
                                style="font-size:12px;margin-bottom:10px;"
                                placeholder="Observaciones médicas (opcional)…"></textarea>
                      <div class="form-check mb-2 text-start">
                        <input class="form-check-input" type="checkbox" id="confirmAprobar-{{ $aviso->id_aviso }}" x-model="confirmado" style="cursor:pointer;">
                        <label class="form-check-label text-muted" for="confirmAprobar-{{ $aviso->id_aviso }}" style="font-size:11px;cursor:pointer;user-select:none;">
                          Confirmo la aptitud médica del aspirante.
                        </label>
                      </div>
                      <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success btn-sm" :disabled="!confirmado">
                          <i class="fas fa-check me-1"></i>Confirmar
                        </button>
                        <button type="button" @click="open = false; confirmado = false"
                                class="btn btn-outline-secondary btn-sm">Cancelar</button>
                      </div>
                    </form>
                  </div>
                </div>

                {{-- Rechazar --}}
                <div x-data="{ open: false, confirmado: false }" style="position:relative;">
                  <button @click="open = !open; confirmado = false" class="act-btn ab-no" title="Rechazar — no apto por ahora">
                    <i class="fas fa-times"></i>
                  </button>
                  <div x-show="open" x-cloak class="resolve-panel">
                    <form method="POST"
                          action="{{ route('MED.AvisosMedicos.resolver', $aviso->id_aviso) }}">
                      @csrf
                      <input type="hidden" name="resolucion" value="rechazado">
                      <div style="font-size:13px;font-weight:700;color:#dc3545;margin-bottom:8px;">
                        <i class="fas fa-times-circle me-1"></i>No apto por ahora
                      </div>
                      <div style="font-size:12px;color:#555;margin-bottom:8px;">
                        El aspirante permanecerá en etapa 3. Podrá intentarlo nuevamente después.
                      </div>
                      <textarea name="notas" rows="2" class="form-control"
                                style="font-size:12px;margin-bottom:10px;"
                                placeholder="Motivo del rechazo (requerido)…" required></textarea>
                      <div class="form-check mb-2 text-start">
                        <input class="form-check-input" type="checkbox" id="confirmRechazar-{{ $aviso->id_aviso }}" x-model="confirmado" style="cursor:pointer;">
                        <label class="form-check-label text-muted" for="confirmRechazar-{{ $aviso->id_aviso }}" style="font-size:11px;cursor:pointer;user-select:none;">
                          Confirmo el rechazo temporal de valoración médica.
                        </label>
                      </div>
                      <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-danger btn-sm" :disabled="!confirmado">
                          <i class="fas fa-times me-1"></i>Confirmar
                        </button>
                        <button type="button" @click="open = false; confirmado = false"
                                class="btn btn-outline-secondary btn-sm">Cancelar</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
              @else
              <div style="text-align:center;">
                <span style="font-size:11px;color:var(--mk-text-light);">
                  {{ $aviso->resuelto_por ?? '—' }}
                </span>
              </div>
              @endif
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="8" class="text-center py-5">
              <i class="fas fa-inbox fa-2x mb-3"
                 style="color:var(--mk-accent);opacity:.5;display:block;"></i>
              <div style="font-weight:600;color:var(--mk-text);margin-bottom:4px;">
                Sin avisos pendientes
              </div>
              <div style="font-size:12px;color:var(--mk-text-secondary);">
                Cuando un aspirante llegue a valoración médica aparecerá aquí.
              </div>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

@if($avisos->hasPages())
<div class="d-flex justify-content-center mt-4">
  {{ $avisos->links() }}
</div>
@endif

@endsection

@push('scripts')
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
@endpush
