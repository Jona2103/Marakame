<?php

namespace App\Http\Controllers\Modulos;

use App\Http\Controllers\Controller;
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
        return $this->renderModule(
            module: 'CLI',
            title: 'Clínica',
            description: 'Seguimiento terapéutico, notas de evolución y planes de tratamiento.',
            links: [
                ['label' => 'Sesiones', 'route' => 'CLI.Sesiones.index', 'icon' => 'fa-calendar-check'],
                ['label' => 'Planes', 'route' => 'CLI.Planes.index', 'icon' => 'fa-list-check'],
                ['label' => 'Notas', 'route' => 'CLI.Notas.index', 'icon' => 'fa-file-lines'],
            ],
        );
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
