<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // [table, column, fk_constraint_name, nullable]
    private array $columns = [
        ['treatment_plans',  'created_by',  'treatment_plans_created_by_foreign',  false],
        ['treatment_plans',  'approved_by', 'treatment_plans_approved_by_foreign', true],
        ['vital_signs',      'recorded_by', 'vital_signs_recorded_by_foreign',     false],
        ['receipts',         'created_by',  'receipts_created_by_foreign',         false],
        ['evolution_notes',  'author_id',   'evolution_notes_author_id_foreign',   false],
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
            "SELECT COLUMN_TYPE FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?",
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
                DB::statement(
                    "ALTER TABLE `{$table}` MODIFY `{$column}` CHAR(36)
                     CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci {$null}"
                );
            }
        }
    }

    public function down(): void
    {
        foreach ($this->columns as [$table, $column, $fk, $nullable]) {
            if ($this->fkExists($table, $fk)) {
                DB::statement("ALTER TABLE `{$table}` DROP FOREIGN KEY `{$fk}`");
            }
            $null = $nullable ? 'NULL' : 'NOT NULL';
            DB::statement("ALTER TABLE `{$table}` MODIFY `{$column}` BIGINT UNSIGNED {$null}");
        }
    }
};
