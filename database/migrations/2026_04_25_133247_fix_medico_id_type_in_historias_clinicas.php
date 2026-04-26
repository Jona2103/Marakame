<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Eliminar FK existente antes de cambiar el tipo de columna
        DB::statement('ALTER TABLE historias_clinicas DROP FOREIGN KEY fk_hc_medico');
        // Cambiar tipo para coincidir con usuarios.id_usuario (CHAR(36) utf8mb4_unicode_ci)
        DB::statement("ALTER TABLE historias_clinicas MODIFY medico_id CHAR(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL");
        DB::statement('ALTER TABLE historias_clinicas ADD CONSTRAINT fk_hc_medico FOREIGN KEY (medico_id) REFERENCES usuarios(id_usuario)');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE historias_clinicas DROP FOREIGN KEY fk_hc_medico');
        DB::statement('ALTER TABLE historias_clinicas MODIFY medico_id BIGINT UNSIGNED NULL');
    }
};
