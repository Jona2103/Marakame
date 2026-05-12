<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProveedorSuministroSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('proveedor_suministro')->truncate();

        $now = now();

        // Proveedor 1 — Distribuidora Farmacéutica del Centro SA de CV
        // Categoría: Insumos Médicos (+8% sobre precio_referencia)
        $insumosMedicos = [48,49,50,51,52,53,54,55,56,57,58,59,60,61,62,63,64,65,66,67];

        // Proveedor 2 — Alimentos y Nutrición MX SA de CV
        // Categoría: Alimentos (+6%)
        $alimentos = [68,69,70,71,72,73,74,75,76,77,78,79,80,81,82,83,84,85,86,87];

        // Proveedor 3 — Material Médico Especializado SC
        // Categoría: Insumos Médicos (especializado, +12%) + Reconocimientos (+10%)
        $insumosMedicosEsp  = [48,49,50,51,52,53,54,55,56,57,58,59,60,61,62,63,64,65,66,67];
        $reconocimientos    = [111,112,113,114,115,116,117,118];

        // Proveedor 4 — Papelería y Oficina Central SA
        // Categoría: Papelería (+7%) + Literatura (+5%)
        $papeleria  = [24,25,26,27,28,29,30,31,32,33,34,35,36,37,38,39,40,41,42,43,44,45,46,47];
        $literatura = [103,104,105,106,107,108,109,110];

        // Proveedor 5 — Limpieza Industrial del Norte SA de CV
        // Categoría: Limpieza (+9%) + Mantenimiento (+7%)
        $limpieza      = [1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23];
        $mantenimiento = [88,89,90,91,92,93,94,95,96,97,98,99,100,101,102];

        $asignaciones = [
            1 => ['ids' => $insumosMedicos,                    'markup' => 1.08],
            2 => ['ids' => $alimentos,                         'markup' => 1.06],
            3 => ['ids' => array_merge($insumosMedicosEsp, $reconocimientos), 'markup' => 1.12],
            4 => ['ids' => array_merge($papeleria, $literatura),              'markup' => 1.07],
            5 => ['ids' => array_merge($limpieza, $mantenimiento),            'markup' => 1.09],
        ];

        $suministros = DB::table('suministros')
            ->whereIn('id', array_unique(array_merge(
                $insumosMedicos, $alimentos, $reconocimientos,
                $papeleria, $literatura, $limpieza, $mantenimiento
            )))
            ->pluck('precio_referencia', 'id');

        $rows = [];
        foreach ($asignaciones as $proveedorId => $cfg) {
            foreach ($cfg['ids'] as $sumId) {
                $precioBase = (float) ($suministros[$sumId] ?? 0);
                $rows[] = [
                    'proveedor_id'  => $proveedorId,
                    'suministro_id' => $sumId,
                    'precio'        => round($precioBase * $cfg['markup'], 2),
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ];
            }
        }

        DB::table('proveedor_suministro')->insert($rows);

        $this->command->info('proveedor_suministro: ' . count($rows) . ' registros insertados.');
    }
}
