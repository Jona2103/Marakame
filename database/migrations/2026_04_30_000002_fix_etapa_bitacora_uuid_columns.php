<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // aspirante.etapa_actualizado_por: bigint → char(36)
        DB::statement('ALTER TABLE aspirante MODIFY etapa_actualizado_por CHAR(36) NULL');

        // etapa_bitacora.id_user: bigint → char(36)
        DB::statement('ALTER TABLE etapa_bitacora MODIFY id_user CHAR(36) NOT NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE aspirante MODIFY etapa_actualizado_por BIGINT UNSIGNED NULL');
        DB::statement('ALTER TABLE etapa_bitacora MODIFY id_user BIGINT UNSIGNED NOT NULL');
    }
};
