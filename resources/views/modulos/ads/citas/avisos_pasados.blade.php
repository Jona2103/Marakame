@extends('layouts.clinical')
@section('title', 'Avisos Pasados')
@section('page-title', 'Avisos Pasados de Seguimiento')

@push('styles')
<style>
[x-cloak] { display: none !important; }
:root {
  --cit-danger:  #B6364A;
  --cit-success: #3E8E5E;
}

.ap-header {
  background: linear-gradient(135deg, var(--mk-primary-dark) 0%, var(--mk-primary) 100%);
  color: #fff; padding: 18px 22px; border-radius: var(--mk-radius);
  margin-bottom: 18px; position: relative; overflow: hidden;
}
.ap-header::before {
  content: ''; position: absolute; top: 0; right: 0; width: 200px; height: 100%;
  background: repeating-linear-gradient(-45deg, transparent 0 12px, rgba(196,168,130,.1) 12px 24px);
}
.ap-header h2 { font-size: 18px; font-weight: 700; margin: 0; position: relative; z-index: 1; display: flex; align-items: center; gap: 10px; }
.ap-header p  { font-size: 12px; opacity: .9; margin: 6px 0 0; position: relative; z-index: 1; }

.ap-toolbar {
  display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap;
  gap: 12px; padding: 12px 16px; background: #fff;
  border: 1px solid #DEE2E6; border-radius: var(--mk-radius);
  margin-bottom: 14px; box-shadow: var(--mk-shadow-sm);
}
.ap-toolbar-left { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
.ap-summary { font-size: 13px; color: var(--mk-text-secondary); font-weight: 600; }
.ap-summary strong { color: var(--cit-danger); font-size: 16px; }

.rango-group { display: inline-flex; align-items: center; gap: 4px; padding: 2px 4px 2px 10px; background: var(--mk-bg); border: 1px solid #DEE2E6; border-radius: 14px; }
.rango-label { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; color: var(--mk-text-secondary); display: inline-flex; align-items: center; gap: 4px; }
.rango-select { font-size: 11px; font-weight: 600; padding: 4px 22px 4px 10px; border-radius: 10px; border: 0; background-color: transparent; color: var(--mk-text); cursor: pointer; appearance: none;
  background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='10' height='10' viewBox='0 0 10 10'><path d='M2 4l3 3 3-3' stroke='%236B5555' fill='none' stroke-width='1.5'/></svg>");
  background-repeat: no-repeat; background-position: right 6px center; }
.rango-select:focus { outline: 0; background-color: #fff; border-radius: 6px; }
.rango-reset { width: 22px; height: 22px; border: 0; background: transparent; color: var(--mk-text-secondary); cursor: pointer; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 10px; }
.rango-reset:hover { background: rgba(182,54,74,.1); color: var(--cit-danger); }

.solo-mios-toggle { display: inline-flex; align-items: center; gap: 6px; cursor: pointer; font-size: 11px; font-weight: 600; color: var(--mk-text-secondary); user-select: none; padding: 4px 10px; border-radius: 12px; background: var(--mk-bg); border: 1px solid #DEE2E6; }
.solo-mios-toggle.active { background: var(--mk-primary); color: #fff; border-color: var(--mk-primary); }
.solo-mios-toggle input { display: none; }

.ap-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(340px, 1fr)); gap: 12px; }

.aviso-card {
  display: flex; gap: 12px; padding: 12px 14px; background: #fff;
  border: 1px solid #DEE2E6; border-left: 3px solid var(--cit-danger);
  border-radius: var(--mk-radius); box-shadow: var(--mk-shadow-sm);
  transition: all .15s;
}
.aviso-card:hover { box-shadow: var(--mk-shadow); transform: translateY(-1px); }
.aviso-icon { width: 38px; height: 38px; border-radius: 50%; flex-shrink: 0; display: flex; align-items: center; justify-content: center; font-size: 14px; background: rgba(182,54,74,.12); color: var(--cit-danger); }
.aviso-body { flex: 1; min-width: 0; }
.aviso-nombre { font-size: 14px; font-weight: 700; color: var(--mk-text); line-height: 1.2; }
.aviso-meta { font-size: 11px; color: var(--mk-text-secondary); margin-top: 4px; display: flex; gap: 6px; flex-wrap: wrap; align-items: center; }
.aviso-tipo { font-weight: 600; }
.aviso-vencido { color: var(--cit-danger); font-weight: 700; }
.aviso-fecha { color: var(--mk-text-secondary); }
.aviso-quien { font-size: 11px; color: var(--mk-text-secondary); margin-top: 4px; font-style: italic; }
.aviso-quien i { font-size: 9px; margin-right: 4px; }
.aviso-sugerencia { font-size: 11px; color: var(--mk-text-secondary); margin-top: 4px; display: flex; align-items: center; gap: 4px; font-style: italic; }
.aviso-actions { display: flex; gap: 6px; margin-top: 10px; }
.aviso-btn { font-size: 11px; font-weight: 600; padding: 5px 11px; border-radius: 6px; border: 0; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; text-decoration: none; line-height: 1.4; }
.aviso-btn.primary { background: var(--mk-primary); color: #fff; }
.aviso-btn.primary:hover { background: var(--mk-primary-dark); }
.aviso-btn.ghost { background: var(--mk-bg); color: var(--mk-text-secondary); border: 1px solid #DEE2E6; }
.aviso-btn.ghost:hover { background: #fff; color: var(--mk-text); }

.ap-empty {
  padding: 50px 20px; text-align: center; background: #fff;
  border: 1px dashed #DEE2E6; border-radius: var(--mk-radius);
}
.ap-empty i { font-size: 44px; color: var(--cit-success); opacity: .6; margin-bottom: 14px; display: block; }
.ap-empty h4 { font-size: 16px; font-weight: 700; color: var(--mk-text); margin-bottom: 6px; }
.ap-empty p  { font-size: 12px; color: var(--mk-text-secondary); margin: 0; }
</style>
@endpush

@section('content')
<div x-data="avisosPasadosApp({{ $vencidosJson }}, '{{ $hoy }}', '{{ addslashes($usuarioNombre ?? '') }}')"
     x-init="init()">

  <div class="ap-toolbar">
    <div class="ap-toolbar-left">
      <div class="ap-summary">
        <strong x-text="vencidosFiltrados().length"></strong>
        <span x-text="vencidosFiltrados().length === 1 ? 'aviso' : 'avisos'"></span>
        <span x-show="filtroActivo" class="text-muted" style="font-weight:500;">
          (de <span x-text="totalSegunMios()"></span> totales)
        </span>
      </div>
    </div>
    <div class="ap-toolbar-left">
      <div class="rango-group">
        <span class="rango-label"><i class="fas fa-calendar-alt" style="font-size:9px"></i> Período</span>
        <select class="rango-select" x-model="anio" @change="onAnioChange()">
          <option value="todos">Todos los años</option>
          <template x-for="y in aniosDisponibles()" :key="y">
            <option :value="y" x-text="y"></option>
          </template>
        </select>
        <select class="rango-select" x-model="mes">
          <option value="todos">Todos los meses</option>
          <template x-for="m in mesesDisponibles()" :key="m.val">
            <option :value="m.val" x-text="m.label"></option>
          </template>
        </select>
        <button type="button" class="rango-reset" title="Resetear filtro"
          @click="anio = 'todos'; mes = 'todos'"
          x-show="anio !== 'todos' || mes !== 'todos'">
          <i class="fas fa-times"></i>
        </button>
      </div>

      <label class="solo-mios-toggle" :class="{ active: soloMios }" x-show="usuarioNombre">
        <input type="checkbox" x-model="soloMios">
        <i class="fas fa-user" style="font-size:9px"></i> Solo míos
      </label>
    </div>
  </div>

  <template x-if="vencidos.length === 0">
    <div class="ap-empty">
      <i class="fas fa-check-circle"></i>
      <h4>Sin avisos pasados</h4>
      <p>No hay acuerdos vencidos sin acción. Excelente seguimiento.</p>
    </div>
  </template>

  <template x-if="vencidos.length > 0 && vencidosFiltrados().length === 0">
    <div class="ap-empty">
      <i class="fas fa-search"></i>
      <h4>Sin resultados en el período</h4>
      <p>No hay avisos que coincidan con el filtro seleccionado.</p>
      <button type="button" class="aviso-btn ghost" style="margin-top:12px"
        @click="anio = 'todos'; mes = 'todos'; soloMios = false">
        Limpiar filtros
      </button>
    </div>
  </template>

  <template x-if="vencidosFiltrados().length > 0">
    <div class="ap-grid">
      <template x-for="a in vencidosFiltrados()" :key="a.id_llamada + '-' + a.tipo">
        <div class="aviso-card">
          <div class="aviso-icon">
            <i class="fas" :class="'fa-' + a.icon"></i>
          </div>
          <div class="aviso-body">
            <div class="aviso-nombre" x-text="a.nombre"></div>
            <div class="aviso-meta">
              <span class="aviso-tipo" x-text="a.tipoLabel"></span>
              <span class="aviso-fecha">· <span x-text="formatFechaLarga(a.fecha)"></span></span>
              <span class="aviso-vencido" x-text="'hace ' + a.diasVencido + ' día' + (a.diasVencido !== 1 ? 's' : '')"></span>
            </div>
            <div class="aviso-quien" x-show="a.quienAtendio">
              <i class="fas fa-user-tie"></i>
              <span>Atendió: </span><span x-text="a.quienAtendio"></span>
            </div>
            <div class="aviso-sugerencia" x-show="a.tipo === 'esperar_llamada' || a.tipo === 'esperar_visita'">
              <i class="fas fa-arrow-right" style="font-size:9px"></i>
              <span x-text="a.tipo === 'esperar_llamada' ? 'Sugerencia: llamarle' : 'Sugerencia: confirmar visita'"></span>
            </div>
            <div class="aviso-actions">
              <a class="aviso-btn ghost" :href="rutaEditar(a.id_llamada)">
                <i class="fas fa-eye"></i> Ver registro
              </a>
            </div>
          </div>
        </div>
      </template>
    </div>
  </template>
</div>
@endsection

@push('scripts')
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script>
function avisosPasadosApp(vencidos, hoy, usuarioNombre) {
  return {
    vencidos: vencidos || [],
    hoy,
    usuarioNombre: usuarioNombre || '',
    anio: 'todos',
    mes: 'todos',
    soloMios: false,

    MESES_NOMBRE: ['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],

    init() {
      // Default: mes y año actuales
      const ahora = new Date();
      this.anio = String(ahora.getFullYear());
      this.mes  = this.pad2(ahora.getMonth() + 1);
      // Si el mes default no tiene datos, dejar visible el filtro pero el estado vacío guiará al usuario.
    },

    pad2(n) { return String(n).padStart(2, '0'); },

    get filtroActivo() {
      return this.anio !== 'todos' || this.mes !== 'todos' || this.soloMios;
    },

    _esMio(a) {
      if (!this.usuarioNombre) return true;
      const u = this.usuarioNombre.toLowerCase().trim();
      const q = (a.quienAtendio || '').toLowerCase().trim();
      return q && q.includes(u);
    },

    totalSegunMios() {
      return this.soloMios ? this.vencidos.filter(a => this._esMio(a)).length : this.vencidos.length;
    },

    vencidosFiltrados() {
      let lista = this.soloMios ? this.vencidos.filter(a => this._esMio(a)) : this.vencidos;
      if (this.anio === 'todos' && this.mes === 'todos') return lista;
      return lista.filter(v => {
        if (!v.fecha) return false;
        const [yy, mm] = v.fecha.split('-');
        if (this.anio !== 'todos' && yy !== this.anio) return false;
        if (this.mes  !== 'todos' && mm !== this.mes)  return false;
        return true;
      });
    },

    aniosDisponibles() {
      const set = new Set();
      const hoyAnio = new Date().getFullYear();
      this.vencidos.forEach(v => { if (v.fecha) set.add(v.fecha.split('-')[0]); });
      set.add(String(hoyAnio));
      return [...set].sort((x, y) => parseInt(y) - parseInt(x));
    },

    mesesDisponibles() {
      const hoy     = new Date();
      const hoyAnio = hoy.getFullYear();
      const hoyMes  = hoy.getMonth() + 1;
      const sel     = parseInt(this.anio, 10);
      const limite  = (sel === hoyAnio) ? hoyMes : 12;
      const meses   = [];
      for (let i = 1; i <= limite; i++) {
        meses.push({ val: this.pad2(i), label: this.MESES_NOMBRE[i - 1] });
      }
      return meses;
    },

    onAnioChange() {
      if (this.mes === 'todos') return;
      const validos = this.mesesDisponibles().map(m => m.val);
      if (!validos.includes(this.mes)) this.mes = 'todos';
    },

    formatFechaLarga(fecha) {
      if (!fecha) return '';
      const d = new Date(fecha + 'T12:00:00');
      return d.getDate() + ' ' + this.MESES_NOMBRE[d.getMonth()].toLowerCase() + ' ' + d.getFullYear();
    },

    rutaEditar(idLlamada) {
      return '{{ url('ADS/Admisiones') }}/' + idLlamada + '/editar';
    },
  };
}
</script>
@endpush
