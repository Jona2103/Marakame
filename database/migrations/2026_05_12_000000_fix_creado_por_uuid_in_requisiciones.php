<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Drop the legacy FK to users.id (bigint) — may not exist if table was created via SQL
        try {
            Schema::table('requisiciones', function ($table) {
                $table->dropForeign('requisiciones_creado_por_foreign');
            });
        } catch (\Throwable) {
            // FK may not exist (manual SQL setup or already dropped), continue
        }

        // Change column type to CHAR(36) to accept UUID values.
        // No FK added here: existing rows may contain old bigint data; app-layer
        // enforces referential integrity (auth user always exists when store() runs).
        DB::statement('ALTER TABLE requisiciones MODIFY creado_por CHAR(36) NOT NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE requisiciones MODIFY creado_por BIGINT UNSIGNED NOT NULL');
    }
};
