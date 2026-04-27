<?php

/*
|--------------------------------------------------------------------------
| MK-Clinical — Roles & Permissions Configuration
|--------------------------------------------------------------------------
| Definición centralizada de roles, permisos por módulo, y visibilidad
| del sidebar. Este archivo es la fuente de verdad para todo el RBAC.
|
| Niveles de acceso:
|   'full' = CRUD completo (crear, leer, editar, eliminar)
|   'read' = Solo lectura (ver datos, no modificar)
|   'none' = Sin acceso (no ve el módulo)
*/

return [

    /*
    |--------------------------------------------------------------
    | Roles del Sistema
    |--------------------------------------------------------------
    */
    'roles' => [
        'director' => [
            'label'   => 'Director General',
            'modules' => [
                'admissions' => 'full', 'clinical' => 'full', 'medical' => 'full',
                'warehouse'  => 'full', 'finance'  => 'full', 'legal'   => 'full',
                'management' => 'full', 'docs'     => 'full',
                'purchases'  => 'full', 'treasury' => 'full', 'hr'      => 'full',
            ],
        ],
        'doctor' => [
            'label'   => 'Médico Psiquiatra',
            'modules' => [
                'admissions' => 'read', 'clinical' => 'full', 'medical' => 'full',
                'warehouse'  => 'none', 'finance'  => 'none', 'legal'   => 'none',
                'management' => 'none', 'docs'     => 'full',
                'purchases'  => 'none', 'treasury' => 'none', 'hr'      => 'none',
            ],
        ],
        'psicologo' => [
            'label'   => 'Psicóloga Clínica',
            'modules' => [
                'admissions' => 'read', 'clinical' => 'full', 'medical' => 'read',
                'warehouse'  => 'none', 'finance'  => 'none', 'legal'   => 'none',
                'management' => 'none', 'docs'     => 'full',
                'purchases'  => 'none', 'treasury' => 'none', 'hr'      => 'none',
            ],
        ],
        'nurse' => [
            'label'   => 'Enfermería',
            'modules' => [
                'admissions' => 'none', 'clinical' => 'read', 'medical' => 'full',
                'warehouse'  => 'read', 'finance'  => 'none', 'legal'   => 'none',
                'management' => 'none', 'docs'     => 'full',
                'purchases'  => 'none', 'treasury' => 'none', 'hr'      => 'none',
            ],
        ],
        'social_worker' => [
            'label'   => 'Trabajo Social',
            'modules' => [
                'admissions' => 'full', 'clinical' => 'read', 'medical' => 'none',
                'warehouse'  => 'none', 'finance'  => 'read', 'legal'   => 'full',
                'management' => 'none', 'docs'     => 'read',
                'purchases'  => 'none', 'treasury' => 'none', 'hr'      => 'none',
            ],
        ],
        'nutritionist' => [
            'label'   => 'Nutrición',
            'modules' => [
                'admissions' => 'none', 'clinical' => 'none', 'medical' => 'full',
                'warehouse'  => 'none', 'finance'  => 'none', 'legal'   => 'none',
                'management' => 'none', 'docs'     => 'full',
                'purchases'  => 'none', 'treasury' => 'none', 'hr'      => 'none',
            ],
        ],
        'receptionist' => [
            'label'   => 'Recepcionista',
            'modules' => [
                'admissions' => 'full', 'clinical' => 'none', 'medical' => 'none',
                'warehouse'  => 'none', 'finance'  => 'read', 'legal'   => 'none',
                'management' => 'none', 'docs'     => 'none',
                'purchases'  => 'none', 'treasury' => 'none', 'hr'      => 'none',
            ],
        ],
        'finance' => [
            'label'   => 'Recursos Financieros',
            'modules' => [
                'admissions' => 'read', 'clinical' => 'none', 'medical' => 'none',
                'warehouse'  => 'full', 'finance'  => 'full', 'legal'   => 'none',
                'management' => 'none', 'docs'     => 'none',
                'purchases'  => 'full', 'treasury' => 'full', 'hr'      => 'read',
            ],
        ],
        'legal' => [
            'label'   => 'Jurídica',
            'modules' => [
                'admissions' => 'none', 'clinical' => 'none', 'medical' => 'none',
                'warehouse'  => 'none', 'finance'  => 'none', 'legal'   => 'full',
                'management' => 'none', 'docs'     => 'read',
                'purchases'  => 'none', 'treasury' => 'none', 'hr'      => 'none',
            ],
        ],
        'admin' => [
            'label'   => 'Administrador Sistema',
            'modules' => [
                'admissions' => 'read', 'clinical' => 'read', 'medical' => 'read',
                'warehouse'  => 'read', 'finance'  => 'read', 'legal'   => 'read',
                'management' => 'full', 'docs'     => 'read',
                'purchases'  => 'read', 'treasury' => 'read', 'hr'      => 'read',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------
    | Sidebar Visibility por Rol
    |--------------------------------------------------------------
    */
    'sidebar_sections' => [
        'principal'         => ['director', 'doctor', 'psychologist', 'nurse', 'social_worker', 'nutritionist', 'receptionist', 'finance', 'legal', 'admin'],
        'admisiones'        => ['director', 'social_worker', 'receptionist'],
        'clinica'           => ['director', 'doctor', 'psicologo', 'nurse', 'social_worker'],
        'medico'            => ['director', 'doctor', 'nurse', 'nutritionist'],
        'finanzas'          => ['director', 'finance', 'social_worker'],
        'recursos_materiales'=> ['director', 'finance'],
        'almacen'           => ['director', 'finance'],
        'tesoreria'         => ['director', 'finance'],
        'rrhh'              => ['director', 'finance'],
        'juridica'          => ['director', 'legal', 'social_worker'],
        'direccion'         => ['director', 'admin'],
        'docs'              => ['director', 'doctor', 'psychologist', 'nurse', 'nutritionist'],
    ],

    /*
    |--------------------------------------------------------------
    | Role Labels (para UI)
    |--------------------------------------------------------------
    */
    'labels' => [
        'director'      => 'Director General',
        'doctor'        => 'Médico Psiquiatra',
        'psychologist'  => 'Psicóloga Clínica',
        'nurse'         => 'Enfermería',
        'social_worker' => 'Trabajo Social',
        'nutritionist'  => 'Nutrición',
        'receptionist'  => 'Recepcionista',
        'finance'       => 'Recursos Financieros',
        'legal'         => 'Jurídica',
        'admin'         => 'Administrador',
    ],

    /*
    |--------------------------------------------------------------
    | Sidebar Menu Items
    |--------------------------------------------------------------
    */
    'sidebar_menu' => [
        [
            'key'   => 'principal',
            'items' => [
                ['label' => 'Inicio', 'route' => 'dashboard', 'icon' => 'icon-dashboard.png', 'prefix' => 'dashboard'],
            ],
        ],
        [
            'key'   => 'admisiones',
            'items' => [
                ['label' => 'Pacientes',  'route' => 'ADS.Pacientes.index',  'icon' => 'icon-pacientes.png',  'prefix' => 'ADS.Pacientes'],
                ['label' => 'Admisiones', 'route' => 'ADS.Admisiones.index', 'icon' => 'icon-admisiones.png', 'prefix' => 'ADS.Admisiones'],
                ['label' => 'Citas',      'route' => 'ADS.Citas.index',      'icon' => 'icon-citas.png',      'prefix' => 'ADS.Citas'],
            ],
        ],
        [
            'key'   => 'clinica',
            'items' => [
                ['label' => 'Expediente Clínico', 'route' => 'CLI.Expedientes.index', 'icon' => 'icon-documentos.png', 'prefix' => 'CLI.Expedientes'],
                ['label' => 'Planes Tratamiento', 'route' => 'CLI.Planes.index',      'icon' => 'icon-valoracion.png', 'prefix' => 'CLI.Planes'],
                ['label' => 'Notas Evolución',    'route' => 'CLI.Notas.index',       'icon' => 'icon-documentos.png', 'prefix' => 'CLI.Notas'],
            ],
        ],
        [
            'key'   => 'medico',
            'items' => [
                ['label' => 'Signos Vitales',     'route' => 'MED.SignosVitales.index',         'icon' => 'icon-medico.png',      'prefix' => 'MED.SignosVitales'],
                ['label' => 'Valoración Médica',  'route' => 'MED.ValoracionMedica.index',      'icon' => 'icon-valoracion.png',  'prefix' => 'MED.ValoracionMedica'],
                ['label' => 'Historia Clínica',   'route' => 'MED.HistoriaClinica.index',       'icon' => 'icon-documentos.png',  'prefix' => 'MED.HistoriaClinica'],
                ['label' => 'Nota de Evolución',  'route' => 'MED.NotaEvolucion.index',         'icon' => 'icon-documentos.png',  'prefix' => 'MED.NotaEvolucion'],
                ['label' => 'Medicamentos',       'route' => 'MED.MedicamentoControlado.index', 'icon' => 'icon-medico.png',      'prefix' => 'MED.MedicamentoControlado'],
                ['label' => 'Referencias',        'route' => 'MED.ReferenciaMedica.index',      'icon' => 'icon-documentos.png',  'prefix' => 'MED.ReferenciaMedica'],
                ['label' => 'Atención Personal',  'route' => 'MED.AtencionPersonal.index',      'icon' => 'icon-medico.png',      'prefix' => 'MED.AtencionPersonal'],
            ],
        ],
        [
            'key'   => 'finanzas',
            'items' => [
                ['label' => 'Recibos',         'route' => 'ADM.Recibos.index',          'icon' => 'icon-finanzas.png',    'prefix' => 'ADM.Recibos'],
                ['label' => 'Factura Global',  'route' => 'ADM.FacturasGlobales.index', 'icon' => 'icon-finanzas.png',    'prefix' => 'ADM.FacturasGlobales'],
                ['label' => 'Conciliación',    'route' => 'ADM.Conciliacion.index',     'icon' => 'icon-finanzas.png',    'prefix' => 'ADM.Conciliacion'],
            ],
        ],
        [
            'key'   => 'recursos_materiales',
            'items' => [
                ['label' => 'Requisiciones',  'route' => 'ADM.Requisiciones.index',  'icon' => 'icon-documentos.png', 'prefix' => 'ADM.Requisiciones'],
                ['label' => 'Órdenes Compra', 'route' => 'ADM.OrdenesCompra.index',  'icon' => 'icon-documentos.png', 'prefix' => 'ADM.OrdenesCompra'],
                ['label' => 'Suministros',    'route' => 'ADM.Suministros.index',    'icon' => 'icon-almacen.png',    'prefix' => 'ADM.Suministros'],
            ],
        ],
        [
            'key'   => 'almacen',
            'items' => [
                ['label' => 'Recepciones',  'route' => 'ADM.RecepcionesAlmacen.index', 'icon' => 'icon-almacen.png',    'prefix' => 'ADM.RecepcionesAlmacen'],
                ['label' => 'Inventario',   'route' => 'ADM.Inventario.index',         'icon' => 'icon-almacen.png',    'prefix' => 'ADM.Inventario'],
            ],
        ],
        [
            'key'   => 'tesoreria',
            'items' => [
                ['label' => 'Transferencias', 'route' => 'ADM.TransferenciasBancarias.index', 'icon' => 'icon-finanzas.png', 'prefix' => 'ADM.TransferenciasBancarias'],
            ],
        ],
        [
            'key'   => 'rrhh',
            'items' => [
                ['label' => 'Nómina', 'route' => 'ADM.Nomina.index', 'icon' => 'icon-direccion.png', 'prefix' => 'ADM.Nomina'],
            ],
        ],
        [
            'key'   => 'juridica',
            'items' => [
                // Reservado para módulo jurídico futuro
            ],
        ],
        [
            'key'   => 'direccion',
            'items' => [
                ['label' => 'Usuarios', 'route' => 'DIR.Usuarios.index', 'icon' => 'icon-direccion.png', 'prefix' => 'DIR.Usuarios'],
            ],
        ],
    ],

];
