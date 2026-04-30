<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // cita_bitacora is already correct (id_user CHAR(36) -> usuarios.id_usuario).
    // Only visitas_sin_cita needs fixing: drop wrong FK, fix column type, add correct FK.
    public function up(): void
    {
        DB::unprepared('ALTER TABLE visitas_sin_cita
            DROP FOREIGN KEY visitas_sin_cita_id_user_foreign');

        DB::unprepared('ALTER TABLE visitas_sin_cita
            MODIFY id_user CHAR(36) NOT NULL');

        DB::unprepared('ALTER TABLE visitas_sin_cita
            ADD CONSTRAINT visitas_sin_cita_id_user_fk
            FOREIGN KEY (id_user) REFERENCES usuarios(id_usuario)
            ON DELETE RESTRICT ON UPDATE CASCADE');
    }

    public function down(): void {}
};
