<?php

namespace App\Http\Controllers\Modulos;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ModuleDashboardController extends Controller
{
    public function ads(): View
    {
        return $this->renderModule(
            module: 'ADS',
            title: 'Admisiones',
            description: 'Gestión de pacientes, ingresos y seguimiento administrativo.',
            links: [
                ['label' => 'Pacientes', 'route' => 'ADS.Pacientes.index', 'icon' => 'fa-user-injured'],
                ['label' => 'Admisiones', 'route' => 'ADS.Admisiones.index', 'icon' => 'fa-door-open'],
                ['label' => 'Nuevo paciente', 'route' => 'ADS.Pacientes.create', 'icon' => 'fa-user-plus'],
            ],
        );
    }

    public function cli(): View
    {
        $base = fn() => DB::table('EXPEDIENTE')
            ->join('pacientes', 'EXPEDIENTE.ID_PACIENTE_FK', '=', 'pacientes.id_paciente')
            ->join('aspirante', 'pacientes.id_aspirante',    '=', 'aspirante.id_aspirante')
            ->join('persona',   'aspirante.id_persona',      '=', 'persona.id_persona');

        $pacientesHoy    = DB::table('EXPEDIENTE')->whereDate('FECHA_APERTURA', today())->count();
        $enConsulta      = DB::table('EXPEDIENTE')->where('STATUS_ATENCION', 'en_sesion')->count();
        $esperando       = DB::table('EXPEDIENTE')->where('STATUS_ATENCION', 'en_espera')->count();
        $altasPendientes = DB::table('EXPEDIENTE')->where('STATUS_ATENCION', 'completado')->count();

        $pacientesLista = $base()
            ->whereIn('EXPEDIENTE.STATUS_ATENCION', ['en_espera', 'en_sesion', 'completado'])
            ->select(
                'EXPEDIENTE.UUID as id',
                'persona.nombre as nombre',
                'pacientes.id_paciente as clave',
                'EXPEDIENTE.ORIGEN as origen',
                'EXPEDIENTE.TIEMPO_ESPERA_MIN as tiempo_espera_min',
                'EXPEDIENTE.STATUS_ATENCION as estado_slug'
            )
            ->orderByRaw("FIELD(EXPEDIENTE.STATUS_ATENCION, 'en_espera', 'en_sesion', 'completado')")
            ->get()
            ->map(function ($p) {
                $words    = preg_split('/\s+/', trim((string) $p->nombre));
                $iniciales = implode('', array_map(
                    fn($w) => mb_strtoupper(mb_substr($w, 0, 1)),
                    array_slice($words, 0, 2)
                ));
                return [
                    'id'           => $p->id,
                    'nombre'       => $p->nombre,
                    'iniciales'    => $iniciales ?: 'XX',
                    'clave'        => 'EXP-' . strtoupper(substr($p->clave, 0, 8)),
                    'origen'       => $p->origen ?? '—',
                    'tiempo_espera'=> ($p->tiempo_espera_min ?? 0) . ' min',
                    'estado_slug'  => $p->estado_slug,
                ];
            });

        return view('modulos.cli.home', compact(
            'pacientesHoy', 'enConsulta', 'esperando', 'altasPendientes', 'pacientesLista'
        ));
    }

    public function med(): View
    {
        return $this->renderModule(
            module: 'MED',
            title: 'Médico',
            description: 'Monitoreo clínico y captura de signos vitales.',
            links: [
                ['label' => 'Signos vitales', 'route' => 'MED.SignosVitales.index', 'icon' => 'fa-heart-pulse'],
            ],
        );
    }

    public function adm(): View
    {
        return $this->renderModule(
            module: 'ADM',
            title: 'Administración',
            description: 'Finanzas, compras, almacén, nómina y recursos humanos.',
            links: [
                ['label' => 'Recibos',                'route' => 'ADM.Recibos.index',                'icon' => 'fa-file-invoice-dollar'],
                ['label' => 'Facturas Globales',      'route' => 'ADM.FacturasGlobales.index',       'icon' => 'fa-file-alt'],
                ['label' => 'Requisiciones',          'route' => 'ADM.Requisiciones.index',          'icon' => 'fa-clipboard-list'],
                ['label' => 'Órdenes de Compra',      'route' => 'ADM.OrdenesCompra.index',          'icon' => 'fa-shopping-cart'],
                ['label' => 'Recepciones Almacén',    'route' => 'ADM.RecepcionesAlmacen.index',     'icon' => 'fa-boxes'],
                ['label' => 'Inventario',             'route' => 'ADM.Inventario.index',             'icon' => 'fa-warehouse'],
                ['label' => 'Transferencias',         'route' => 'ADM.TransferenciasBancarias.index','icon' => 'fa-money-bill-transfer'],
                ['label' => 'Nómina',                 'route' => 'ADM.Nomina.index',                 'icon' => 'fa-users'],
                ['label' => 'Personal',               'route' => 'ADM.Personal.index',               'icon' => 'fa-id-badge'],
                ['label' => 'Proveedores',            'route' => 'ADM.Proveedores.index',            'icon' => 'fa-truck'],
            ],
        );
    }

    public function dir(): View
    {
        return $this->renderModule(
            module: 'DIR',
            title: 'Dirección',
            description: 'Administración de usuarios y supervisión operativa.',
            links: [
                ['label' => 'Usuarios', 'route' => 'DIR.Usuarios.index', 'icon' => 'fa-users-gear'],
            ],
        );
    }

    private function renderModule(string $module, string $title, string $description, array $links): View
    {
        return view('modulos.module-dashboard', compact('module', 'title', 'description', 'links'));
    }
}
