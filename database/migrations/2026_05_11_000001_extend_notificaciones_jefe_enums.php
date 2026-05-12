<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        \Illuminate\Support\Facades\DB::statement(
            "ALTER TABLE `notificaciones_jefe`
             MODIFY COLUMN `tipo`
             ENUM('sesion_individual','consejero_solicitado','solicitud_eliminacion','sesion_eliminada')
             NOT NULL DEFAULT 'sesion_individual'"
        );

        \Illuminate\Support\Facades\DB::statement(
            "ALTER TABLE `notificaciones_jefe`
             MODIFY COLUMN `estatus`
             ENUM('pendiente','aprobado','rechazado','informativo')
             NOT NULL DEFAULT 'pendiente'"
        );
    }

    public function down(): void
    {
        \Illuminate\Support\Facades\DB::statement(
            "ALTER TABLE `notificaciones_jefe`
             MODIFY COLUMN `tipo`
             ENUM('sesion_individual','consejero_solicitado')
             NOT NULL DEFAULT 'sesion_individual'"
        );

        \Illuminate\Support\Facades\DB::statement(
            "ALTER TABLE `notificaciones_jefe`
             MODIFY COLUMN `estatus`
             ENUM('pendiente','aprobado','rechazado')
             NOT NULL DEFAULT 'pendiente'"
        );
    }
};
