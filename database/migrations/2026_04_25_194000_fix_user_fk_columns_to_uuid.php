<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // [table, column, constraint_name, nullable]
    private array $columns = [
        ['atenciones_personal',     'medico_id',       'fk_ap_medico',                                    false],
        ['facturas_globales',       'creado_por',      'facturas_globales_creado_por_foreign',             false],
        ['medicamentos_controlados','registrado_por',  'fk_mc_registrado',                                false],
        ['movimientos_bancarios',   'creado_por',      'movimientos_bancarios_creado_por_foreign',         false],
        ['movimientos_bancarios',   'conciliado_por',  'movimientos_bancarios_conciliado_por_foreign',     true],
        ['movimientos_inventario',  'creado_por',      'movimientos_inventario_creado_por_foreign',        false],
        ['nomina',                  'creado_por',      'nomina_creado_por_foreign',                       false],
        ['nomina',                  'autorizado_por',  'nomina_autorizado_por_foreign',                   true],
        ['ordenes_compra',          'creado_por',      'ordenes_compra_creado_por_foreign',               false],
        ['ordenes_compra',          'autorizado_por',  'ordenes_compra_autorizado_por_foreign',           true],
        ['proveedores',             'creado_por',      'proveedores_creado_por_foreign',                  false],
        ['receipts',                'verificado_por',  'receipts_verificado_por_foreign',                 true],
        ['recepciones_almacen',     'recibido_por',    'recepciones_almacen_recibido_por_foreign',        false],
        ['referencias_medicas',     'medico_id',       'fk_ref_medico',                                   false],
        ['requisiciones',           'creado_por',      'requisiciones_creado_por_foreign',                false],
        ['seguimientos_valoracion', 'medico_id',       'fk_segval_medico',                                false],
        ['transferencias_bancarias','creado_por',      'transferencias_bancarias_creado_por_foreign',     false],
        ['transferencias_bancarias','validado_por',    'transferencias_bancarias_validado_por_foreign',   true],
        ['transferencias_bancarias','autorizado_por',  'transferencias_bancarias_autorizado_por_foreign', true],
        ['valoraciones_medicas',    'medico_id',       'fk_valmed_medico',                                false],
    ];

    private function fkExists(string $table, string $fk): bool
    {
        $result = DB::select(
            "SELECT 1 FROM information_schema.TABLE_CONSTRAINTS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND CONSTRAINT_NAME = ? AND CONSTRAINT_TYPE = 'FOREIGN KEY'",
            [$table, $fk]
        );
        return !empty($result);
    }

    private function columnType(string $table, string $column): string
    {
        $result = DB::select(
            "SELECT COLUMN_TYPE FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?",
            [$table, $column]
        );
        return $result[0]->COLUMN_TYPE ?? '';
    }

    public function up(): void
    {
        foreach ($this->columns as [$table, $column, $fk, $nullable]) {
            if ($this->fkExists($table, $fk)) {
                DB::statement("ALTER TABLE `{$table}` DROP FOREIGN KEY `{$fk}`");
            }
            if (!str_starts_with($this->columnType($table, $column), 'char')) {
                $null = $nullable ? 'NULL' : 'NOT NULL';
                DB::statement("ALTER TABLE `{$table}` MODIFY `{$column}` CHAR(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci {$null}");
            }
        }
    }

    public function down(): void
    {
        foreach ($this->columns as [$table, $column, $fk, $nullable]) {
            $null = $nullable ? 'NULL' : 'NOT NULL';
            DB::statement("ALTER TABLE `{$table}` MODIFY `{$column}` BIGINT UNSIGNED {$null}");
        }
    }
};
