<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InventarioSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        DB::table('movimientos_inventario')->truncate();
        DB::table('articulos_recepcion')->update(['inventario_id' => null]);
        DB::table('inventario')->truncate();

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $now = now();
        $items = $this->items();

        foreach ($items as &$item) {
            $item['created_at'] = $now;
            $item['updated_at'] = $now;
        }

        DB::table('inventario')->insert($items);

        $this->command->info('inventario: ' . count($items) . ' artículos insertados.');
    }

    private function items(): array
    {
        return [
            ['sku' => 'LIM-001', 'nombre' => 'Jabón antibacterial líquido 1L',     'descripcion' => 'Para lavado de manos, aroma neutro',           'categoria' => 'Limpieza',        'unidad' => 'Pieza',   'stock_actual' => 25, 'stock_minimo' => 10, 'ubicacion' => 'Almacén A — Estante 1', 'ultima_fecha_restock' => '2026-05-10'],
            ['sku' => 'LIM-002', 'nombre' => 'Cloro desinfectante 1L',             'descripcion' => 'Hipoclorito de sodio al 6%',                   'categoria' => 'Limpieza',        'unidad' => 'Pieza',   'stock_actual' => 18, 'stock_minimo' => 15, 'ubicacion' => 'Almacén A — Estante 1', 'ultima_fecha_restock' => '2026-05-12'],
            ['sku' => 'LIM-003', 'nombre' => 'Detergente en polvo 1kg',            'descripcion' => 'Para lavado de ropa',                          'categoria' => 'Limpieza',        'unidad' => 'Kilo',    'stock_actual' => 30, 'stock_minimo' => 12, 'ubicacion' => 'Almacén A — Estante 2', 'ultima_fecha_restock' => '2026-05-05'],
            ['sku' => 'LIM-004', 'nombre' => 'Gel antibacterial 1L',               'descripcion' => 'Alcohol al 70%, sin enjuague',                 'categoria' => 'Limpieza',        'unidad' => 'Pieza',   'stock_actual' => 40, 'stock_minimo' => 20, 'ubicacion' => 'Almacén A — Estante 1', 'ultima_fecha_restock' => '2026-05-15'],
            ['sku' => 'LIM-005', 'nombre' => 'Papel higiénico doble hoja',         'descripcion' => 'Paquete de 4 rollos',                          'categoria' => 'Limpieza',        'unidad' => 'Paquete', 'stock_actual' => 60, 'stock_minimo' => 25, 'ubicacion' => 'Almacén A — Estante 3', 'ultima_fecha_restock' => '2026-05-08'],
            ['sku' => 'LIM-006', 'nombre' => 'Toallas de papel',                   'descripcion' => 'Paquete de 6 rollos para secado de manos',     'categoria' => 'Limpieza',        'unidad' => 'Paquete', 'stock_actual' => 22, 'stock_minimo' => 10, 'ubicacion' => 'Almacén A — Estante 3', 'ultima_fecha_restock' => '2026-05-08'],
            ['sku' => 'LIM-007', 'nombre' => 'Bolsas de basura 60L',               'descripcion' => 'Caja con 100 piezas, negras, calibre grueso',  'categoria' => 'Limpieza',        'unidad' => 'Caja',    'stock_actual' => 8,  'stock_minimo' => 5,  'ubicacion' => 'Almacén A — Estante 4', 'ultima_fecha_restock' => '2026-04-30'],
            ['sku' => 'LIM-008', 'nombre' => 'Trapeador de microfibra',            'descripcion' => 'Con escurridor incluido',                      'categoria' => 'Limpieza',        'unidad' => 'Pieza',   'stock_actual' => 6,  'stock_minimo' => 4,  'ubicacion' => 'Almacén A — Estante 4', 'ultima_fecha_restock' => '2026-04-22'],
            ['sku' => 'LIM-009', 'nombre' => 'Guantes de hule multiusos',          'descripcion' => 'Talla M, para limpieza general',               'categoria' => 'Limpieza',        'unidad' => 'Par',     'stock_actual' => 14, 'stock_minimo' => 6,  'ubicacion' => 'Almacén A — Estante 2', 'ultima_fecha_restock' => '2026-05-01'],

            ['sku' => 'PAP-001', 'nombre' => 'Resma papel bond carta 75g',         'descripcion' => '500 hojas, blanco',                            'categoria' => 'Papelería',       'unidad' => 'Resma',   'stock_actual' => 15, 'stock_minimo' => 6,  'ubicacion' => 'Oficina Administrativa', 'ultima_fecha_restock' => '2026-05-13'],
            ['sku' => 'PAP-002', 'nombre' => 'Folder manila carta',                'descripcion' => 'Paquete de 25 piezas',                         'categoria' => 'Papelería',       'unidad' => 'Paquete', 'stock_actual' => 12, 'stock_minimo' => 5,  'ubicacion' => 'Oficina Administrativa', 'ultima_fecha_restock' => '2026-05-13'],
            ['sku' => 'PAP-003', 'nombre' => 'Pluma bolígrafo azul',               'descripcion' => 'Caja de 12 piezas, punta media',               'categoria' => 'Papelería',       'unidad' => 'Caja',    'stock_actual' => 9,  'stock_minimo' => 3,  'ubicacion' => 'Oficina Administrativa', 'ultima_fecha_restock' => '2026-05-13'],
            ['sku' => 'PAP-004', 'nombre' => 'Tóner HP LaserJet',                  'descripcion' => 'Compatible con impresoras de oficina',         'categoria' => 'Papelería',       'unidad' => 'Pieza',   'stock_actual' => 3,  'stock_minimo' => 2,  'ubicacion' => 'Oficina Administrativa', 'ultima_fecha_restock' => '2026-04-25'],
            ['sku' => 'PAP-005', 'nombre' => 'Cartucho tinta negro',               'descripcion' => 'Para impresora multifuncional',                'categoria' => 'Papelería',       'unidad' => 'Pieza',   'stock_actual' => 4,  'stock_minimo' => 2,  'ubicacion' => 'Oficina Administrativa', 'ultima_fecha_restock' => '2026-04-25'],
            ['sku' => 'PAP-006', 'nombre' => 'Engrapadora estándar',               'descripcion' => 'Capacidad 20 hojas',                           'categoria' => 'Papelería',       'unidad' => 'Pieza',   'stock_actual' => 5,  'stock_minimo' => 2,  'ubicacion' => 'Oficina Administrativa', 'ultima_fecha_restock' => '2026-04-20'],
            ['sku' => 'PAP-007', 'nombre' => 'Cinta canela 48mm',                  'descripcion' => '48mm x 40m',                                   'categoria' => 'Papelería',       'unidad' => 'Pieza',   'stock_actual' => 10, 'stock_minimo' => 4,  'ubicacion' => 'Oficina Administrativa', 'ultima_fecha_restock' => '2026-05-02'],

            ['sku' => 'MED-001', 'nombre' => 'Guantes de látex desechables',       'descripcion' => 'Caja de 100, talla M, sin polvo',              'categoria' => 'Insumos Médicos', 'unidad' => 'Caja',    'stock_actual' => 12, 'stock_minimo' => 6,  'ubicacion' => 'Enfermería',             'ultima_fecha_restock' => '2026-05-14'],
            ['sku' => 'MED-002', 'nombre' => 'Guantes de nitrilo desechables',     'descripcion' => 'Caja de 100, talla M, sin polvo, azul',        'categoria' => 'Insumos Médicos', 'unidad' => 'Caja',    'stock_actual' => 8,  'stock_minimo' => 5,  'ubicacion' => 'Enfermería',             'ultima_fecha_restock' => '2026-05-14'],
            ['sku' => 'MED-003', 'nombre' => 'Cubrebocas desechable',              'descripcion' => 'Caja de 50, tricapa, con clip nasal',          'categoria' => 'Insumos Médicos', 'unidad' => 'Caja',    'stock_actual' => 20, 'stock_minimo' => 8,  'ubicacion' => 'Enfermería',             'ultima_fecha_restock' => '2026-05-14'],
            ['sku' => 'MED-004', 'nombre' => 'Alcohol isopropílico 1L',            'descripcion' => '70%, para antisepsia y desinfección',          'categoria' => 'Insumos Médicos', 'unidad' => 'Pieza',   'stock_actual' => 16, 'stock_minimo' => 8,  'ubicacion' => 'Enfermería',             'ultima_fecha_restock' => '2026-05-10'],
            ['sku' => 'MED-005', 'nombre' => 'Gasas estériles 10x10cm',            'descripcion' => 'Caja de 40, tejido plano, individuales',       'categoria' => 'Insumos Médicos', 'unidad' => 'Caja',    'stock_actual' => 7,  'stock_minimo' => 4,  'ubicacion' => 'Enfermería',             'ultima_fecha_restock' => '2026-05-10'],
            ['sku' => 'MED-006', 'nombre' => 'Vendas elásticas 10cm x 5m',         'descripcion' => '',                                             'categoria' => 'Insumos Médicos', 'unidad' => 'Pieza',   'stock_actual' => 14, 'stock_minimo' => 6,  'ubicacion' => 'Enfermería',             'ultima_fecha_restock' => '2026-05-10'],
            ['sku' => 'MED-007', 'nombre' => 'Jeringas desechables 5ml',           'descripcion' => 'Caja de 100, con aguja 21G, estériles',        'categoria' => 'Insumos Médicos', 'unidad' => 'Caja',    'stock_actual' => 6,  'stock_minimo' => 4,  'ubicacion' => 'Enfermería',             'ultima_fecha_restock' => '2026-05-10'],
            ['sku' => 'MED-008', 'nombre' => 'Termómetro digital axilar',          'descripcion' => 'Con alarma de fiebre',                         'categoria' => 'Insumos Médicos', 'unidad' => 'Pieza',   'stock_actual' => 5,  'stock_minimo' => 3,  'ubicacion' => 'Enfermería',             'ultima_fecha_restock' => '2026-04-28'],
            ['sku' => 'MED-009', 'nombre' => 'Paracetamol 500mg',                  'descripcion' => 'Caja de 20 tabletas, analgésico/antipirético', 'categoria' => 'Insumos Médicos', 'unidad' => 'Caja',    'stock_actual' => 25, 'stock_minimo' => 10, 'ubicacion' => 'Enfermería',             'ultima_fecha_restock' => '2026-05-14'],
            ['sku' => 'MED-010', 'nombre' => 'Ibuprofeno 400mg',                   'descripcion' => 'Caja de 20 tabletas, antiinflamatorio',        'categoria' => 'Insumos Médicos', 'unidad' => 'Caja',    'stock_actual' => 22, 'stock_minimo' => 10, 'ubicacion' => 'Enfermería',             'ultima_fecha_restock' => '2026-05-14'],
            ['sku' => 'MED-011', 'nombre' => 'Electrolitos orales',                'descripcion' => 'Sobre x 10, para hidratación oral',            'categoria' => 'Insumos Médicos', 'unidad' => 'Sobre',   'stock_actual' => 40, 'stock_minimo' => 20, 'ubicacion' => 'Enfermería',             'ultima_fecha_restock' => '2026-05-14'],
            ['sku' => 'MED-012', 'nombre' => 'Prueba de antidoping 5 paneles',     'descripcion' => 'Orina, detecta THC, COC, AMP, MET, OPI',       'categoria' => 'Insumos Médicos', 'unidad' => 'Pieza',   'stock_actual' => 30, 'stock_minimo' => 15, 'ubicacion' => 'Enfermería',             'ultima_fecha_restock' => '2026-05-06'],

            ['sku' => 'ALI-001', 'nombre' => 'Arroz blanco extra largo',           'descripcion' => '',                                             'categoria' => 'Alimentos',       'unidad' => 'Kilo',    'stock_actual' => 50, 'stock_minimo' => 20, 'ubicacion' => 'Cocina — Despensa',      'ultima_fecha_restock' => '2026-05-15'],
            ['sku' => 'ALI-002', 'nombre' => 'Frijol negro',                       'descripcion' => '',                                             'categoria' => 'Alimentos',       'unidad' => 'Kilo',    'stock_actual' => 35, 'stock_minimo' => 15, 'ubicacion' => 'Cocina — Despensa',      'ultima_fecha_restock' => '2026-05-15'],
            ['sku' => 'ALI-003', 'nombre' => 'Aceite vegetal 1L',                  'descripcion' => '',                                             'categoria' => 'Alimentos',       'unidad' => 'Pieza',   'stock_actual' => 18, 'stock_minimo' => 8,  'ubicacion' => 'Cocina — Despensa',      'ultima_fecha_restock' => '2026-05-15'],
            ['sku' => 'ALI-004', 'nombre' => 'Huevo blanco',                       'descripcion' => 'Caja con 30 piezas',                           'categoria' => 'Alimentos',       'unidad' => 'Caja',    'stock_actual' => 12, 'stock_minimo' => 6,  'ubicacion' => 'Cocina — Refrigerador',  'ultima_fecha_restock' => '2026-05-18'],
            ['sku' => 'ALI-005', 'nombre' => 'Leche entera 1L',                    'descripcion' => '',                                             'categoria' => 'Alimentos',       'unidad' => 'Litro',   'stock_actual' => 24, 'stock_minimo' => 12, 'ubicacion' => 'Cocina — Refrigerador',  'ultima_fecha_restock' => '2026-05-18'],
            ['sku' => 'ALI-006', 'nombre' => 'Tortillas de maíz',                  'descripcion' => 'Frescas, presentación por kilo',               'categoria' => 'Alimentos',       'unidad' => 'Kilo',    'stock_actual' => 10, 'stock_minimo' => 8,  'ubicacion' => 'Cocina — Despensa',      'ultima_fecha_restock' => '2026-05-19'],
            ['sku' => 'ALI-007', 'nombre' => 'Pan de caja blanco',                 'descripcion' => '680g',                                         'categoria' => 'Alimentos',       'unidad' => 'Pieza',   'stock_actual' => 8,  'stock_minimo' => 5,  'ubicacion' => 'Cocina — Despensa',      'ultima_fecha_restock' => '2026-05-18'],
            ['sku' => 'ALI-008', 'nombre' => 'Café molido 250g',                   'descripcion' => '',                                             'categoria' => 'Alimentos',       'unidad' => 'Pieza',   'stock_actual' => 6,  'stock_minimo' => 3,  'ubicacion' => 'Cocina — Despensa',      'ultima_fecha_restock' => '2026-05-12'],
            ['sku' => 'ALI-009', 'nombre' => 'Avena en hojuelas 1kg',              'descripcion' => '',                                             'categoria' => 'Alimentos',       'unidad' => 'Kilo',    'stock_actual' => 14, 'stock_minimo' => 6,  'ubicacion' => 'Cocina — Despensa',      'ultima_fecha_restock' => '2026-05-12'],
            ['sku' => 'ALI-010', 'nombre' => 'Agua purificada garrafón 20L',       'descripcion' => '',                                             'categoria' => 'Alimentos',       'unidad' => 'Pieza',   'stock_actual' => 16, 'stock_minimo' => 10, 'ubicacion' => 'Cocina — Despensa',      'ultima_fecha_restock' => '2026-05-19'],

            ['sku' => 'MAN-001', 'nombre' => 'Foco LED A19 9W',                    'descripcion' => 'Paquete de 4, base E27, luz blanca 6500K',     'categoria' => 'Mantenimiento',   'unidad' => 'Paquete', 'stock_actual' => 5,  'stock_minimo' => 3,  'ubicacion' => 'Almacén B — Mantenimiento', 'ultima_fecha_restock' => '2026-04-20'],
            ['sku' => 'MAN-002', 'nombre' => 'Pilas AA alcalinas',                 'descripcion' => 'Paquete de 4',                                 'categoria' => 'Mantenimiento',   'unidad' => 'Paquete', 'stock_actual' => 8,  'stock_minimo' => 4,  'ubicacion' => 'Almacén B — Mantenimiento', 'ultima_fecha_restock' => '2026-04-20'],
            ['sku' => 'MAN-003', 'nombre' => 'Cinta eléctrica aislante',           'descripcion' => '19mm x 9m',                                    'categoria' => 'Mantenimiento',   'unidad' => 'Pieza',   'stock_actual' => 6,  'stock_minimo' => 3,  'ubicacion' => 'Almacén B — Mantenimiento', 'ultima_fecha_restock' => '2026-04-15'],
            ['sku' => 'MAN-004', 'nombre' => 'Pintura vinílica blanca 4L',         'descripcion' => 'Para interiores',                              'categoria' => 'Mantenimiento',   'unidad' => 'Cubo',    'stock_actual' => 2,  'stock_minimo' => 1,  'ubicacion' => 'Almacén B — Mantenimiento', 'ultima_fecha_restock' => '2026-03-28'],

            ['sku' => 'LIT-001', 'nombre' => 'Libro Grande de AA',                 'descripcion' => 'Alcoholics Anonymous, 4ª edición en español',  'categoria' => 'Literatura',      'unidad' => 'Pieza',   'stock_actual' => 12, 'stock_minimo' => 6,  'ubicacion' => 'Depto. Clínico — Biblioteca', 'ultima_fecha_restock' => '2026-04-10'],
            ['sku' => 'LIT-002', 'nombre' => 'Doce Pasos y Doce Tradiciones',      'descripcion' => 'AA, edición oficial',                          'categoria' => 'Literatura',      'unidad' => 'Pieza',   'stock_actual' => 10, 'stock_minimo' => 5,  'ubicacion' => 'Depto. Clínico — Biblioteca', 'ultima_fecha_restock' => '2026-04-10'],
            ['sku' => 'LIT-003', 'nombre' => 'Libro Azul de NA',                   'descripcion' => 'Narcotics Anonymous, edición en español',      'categoria' => 'Literatura',      'unidad' => 'Pieza',   'stock_actual' => 8,  'stock_minimo' => 4,  'ubicacion' => 'Depto. Clínico — Biblioteca', 'ultima_fecha_restock' => '2026-04-10'],
            ['sku' => 'LIT-004', 'nombre' => 'Cuaderno de trabajo 12 pasos',       'descripcion' => 'Material terapéutico',                         'categoria' => 'Literatura',      'unidad' => 'Pieza',   'stock_actual' => 20, 'stock_minimo' => 10, 'ubicacion' => 'Depto. Clínico — Biblioteca', 'ultima_fecha_restock' => '2026-05-02'],

            ['sku' => 'REC-001', 'nombre' => 'Medalla recuperación 30 días',      'descripcion' => 'Metal dorado con escudo institucional',         'categoria' => 'Reconocimientos', 'unidad' => 'Pieza',   'stock_actual' => 25, 'stock_minimo' => 10, 'ubicacion' => 'Depto. Clínico — Reconocimientos', 'ultima_fecha_restock' => '2026-04-15'],
            ['sku' => 'REC-002', 'nombre' => 'Medalla recuperación 90 días',      'descripcion' => 'Metal dorado con relieve, 3 meses',             'categoria' => 'Reconocimientos', 'unidad' => 'Pieza',   'stock_actual' => 15, 'stock_minimo' => 6,  'ubicacion' => 'Depto. Clínico — Reconocimientos', 'ultima_fecha_restock' => '2026-04-15'],
            ['sku' => 'REC-003', 'nombre' => 'Medalla recuperación 1 año',        'descripcion' => 'Especial, con grabado de fecha',                'categoria' => 'Reconocimientos', 'unidad' => 'Pieza',   'stock_actual' => 8,  'stock_minimo' => 3,  'ubicacion' => 'Depto. Clínico — Reconocimientos', 'ultima_fecha_restock' => '2026-04-15'],
            ['sku' => 'REC-004', 'nombre' => 'Diploma de egreso',                 'descripcion' => 'Papel couché 200g, impresión a color, carta',   'categoria' => 'Reconocimientos', 'unidad' => 'Pieza',   'stock_actual' => 30, 'stock_minimo' => 12, 'ubicacion' => 'Depto. Clínico — Reconocimientos', 'ultima_fecha_restock' => '2026-05-01'],
        ];
    }
}
