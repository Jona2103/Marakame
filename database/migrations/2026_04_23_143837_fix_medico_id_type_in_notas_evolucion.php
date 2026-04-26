<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Cambiar tipo y collation para coincidir con usuarios.id_usuario (CHAR(36) utf8mb4_unicode_ci)
        DB::statement("ALTER TABLE notas_evolucion MODIFY medico_id CHAR(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL");
        // Agregar FK apuntando a usuarios.id_usuario
        DB::statement('ALTER TABLE notas_evolucion ADD CONSTRAINT fk_ne_medico FOREIGN KEY (medico_id) REFERENCES usuarios(id_usuario)');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE notas_evolucion DROP FOREIGN KEY fk_ne_medico');
        DB::statement('ALTER TABLE notas_evolucion MODIFY medico_id BIGINT UNSIGNED NOT NULL');
    }
};
